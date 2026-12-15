/* Builds one CSS bundle per page family from css/styles.css (+ css/inner.css for inner pages).
 *   node scripts/split-css.js            writes css/bundle-<family>.min.css (needs php on PATH and npx for esbuild)
 *   node scripts/split-css.js --report   also prints per-family sizes
 *
 * A rule is kept for a family when every class / id / attribute name in at least one of its selectors can occur on that family:
 *   - a token that appears in the rendered HTML of any page belongs to the pages that contain it;
 *   - a token that never appears in static HTML (created or toggled by JavaScript) is kept when the page's scripts or the
 *     <head> script mention it (or share its prefix, for names built in JS such as 'is-' + state).
 * Kept rules stay in their original order, so the cascade is identical to loading styles.css + inner.css. */
const fs = require('fs'), path = require('path'), { execFileSync, execSync } = require('child_process');
const root = path.join(__dirname, '..');
const R = f => fs.readFileSync(path.join(root, f), 'utf8');

const FAMILIES = {
  home: { pages: ['index'], css: ['css/styles.css'], js: ['js/config.js', 'js/data.js', 'js/main.js', 'js/megacar.js', 'js/enquire.js'] },
  vehicles: { pages: ['vehicles'] }, brochures: { pages: ['brochures'] }, notfound: { pages: ['404'] },
  model: { pages: ['destinator', 'l200', 'outlander', 'xpander', 'pajero-sport'] },
  compare: { pages: ['compare'], extraJs: ['js/trail.js'] }, about: { pages: ['about'] }, parts: { pages: ['parts'] }, fleet: { pages: ['fleet'] },
  contact: { pages: ['contact'] }, media: { pages: ['media', 'blog'] }, article: { pages: ['article'] },
  legal: { pages: ['privacy-policy', 'terms-and-conditions', 'data-protection', 'legal-disclaimer'] }
};
const INNER_JS = ['js/config.js', 'js/inner.js', 'js/megacar.js', 'js/enquire.js'];
for (const f of Object.values(FAMILIES)) { f.css = f.css || ['css/styles.css', 'css/inner.css']; f.js = (f.js || INNER_JS).concat(f.extraJs || []); }

/* ---------- minimal CSS parser: rules, groups (@media/@supports) and raw at-rules (@font-face, @keyframes) ---------- */
function parse(css) {
  let i = 0; const n = css.length;
  const skip = () => { for (;;) { while (i < n && /\s/.test(css[i])) i++; if (css.startsWith('/*', i)) { const e = css.indexOf('*/', i + 2); i = e < 0 ? n : e + 2; } else break; } };
  const str = q => { i++; while (i < n && css[i] !== q) { if (css[i] === '\\') i++; i++; } i++; };
  const prelude = () => { const s = i; let d = 0; while (i < n) { const c = css[i]; if (c === '"' || c === "'") { str(c); continue; } if (c === '(') d++; else if (c === ')') d--; else if (d <= 0 && (c === '{' || c === ';' || c === '}')) break; i++; } return css.slice(s, i).trim(); };
  const body = () => { const s = i; let d = 1; while (i < n) { const c = css[i]; if (c === '"' || c === "'") { str(c); continue; } if (css.startsWith('/*', i)) { const e = css.indexOf('*/', i + 2); i = e < 0 ? n : e + 2; continue; } if (c === '{') d++; else if (c === '}') { d--; if (!d) break; } i++; } const b = css.slice(s, i); i++; return b; };
  const block = () => {
    const out = [];
    for (;;) {
      skip(); if (i >= n) return out; if (css[i] === '}') { i++; return out; }
      const p = prelude();
      if (css[i] === ';') { i++; out.push({ t: 'raw', text: p + ';' }); continue; }
      if (css[i] !== '{') { i++; continue; }
      i++;
      if (p[0] === '@') {
        if (/^@(media|supports|layer|container)\b/.test(p)) out.push({ t: 'group', p, kids: block() });
        else out.push({ t: 'at', name: (p.match(/^@[\w-]+\s*([\w-]*)/) || [])[1], text: p + '{' + body() + '}', isFont: /^@font-face/.test(p) });
      } else out.push({ t: 'rule', sel: p, text: p + '{' + body() + '}' });
    }
  };
  return block();
}

/* ---------- selector tokens ---------- */
function selectors(sel) { const out = []; let d = 0, s = 0; for (let k = 0; k < sel.length; k++) { const c = sel[k]; if (c === '(' || c === '[') d++; else if (c === ')' || c === ']') d--; else if (c === ',' && !d) { out.push(sel.slice(s, k)); s = k + 1; } } out.push(sel.slice(s)); return out; }
function tokens(sel) {
  const attrs = []; let s = sel.replace(/\[([^\]]*)\]/g, (m, a) => { attrs.push(a.split(/[~|^$*]?=/)[0].trim()); return ''; });
  let prev; do { prev = s; s = s.replace(/:(not|is|where|has|nth-[a-z-]+|lang|dir|host|slotted)\([^()]*\)/g, ''); } while (s !== prev);
  s = s.replace(/::?[\w-]+/g, '');
  return { cls: [...s.matchAll(/\.(-?[_a-zA-Z][\w-]*)/g)].map(m => m[1]), ids: [...s.matchAll(/#([_a-zA-Z][\w-]*)/g)].map(m => m[1]), attrs };
}

/* ---------- corpora ---------- */
const pageHtml = {};
function html(page) { return pageHtml[page] || (pageHtml[page] = execFileSync('php', [page + '.php'], { cwd: root, encoding: 'utf8', maxBuffer: 1 << 26 })); }
const htmlTokens = h => { const t = new Set(); for (const m of h.matchAll(/class="([^"]*)"/g)) m[1].split(/\s+/).forEach(c => c && t.add(c)); for (const m of h.matchAll(/\sid="([^"]*)"/g)) t.add(m[1]); for (const m of h.matchAll(/\s([a-zA-Z_:][\w:.-]*)(?==|[\s>])/g)) t.add(m[1]); return t; };
const allPages = [...new Set(Object.values(FAMILIES).flatMap(f => f.pages))];
const htmlAll = new Set(); allPages.forEach(p => htmlTokens(html(p)).forEach(t => htmlAll.add(t)));
const headScript = R('main.php');

const STATE = /^(is|has|js|no)-/;
function familyFilter(fam) {
  const hF = new Set(); fam.pages.forEach(p => htmlTokens(html(p)).forEach(t => hF.add(t)));
  const jsText = fam.js.map(R).join('\n') + '\n' + headScript;
  const jsWords = new Set(jsText.match(/[A-Za-z_][\w-]*/g)); // every identifier-like word, including hyphenated class names
  const present = t => {
    if (hF.has(t) || jsWords.has(t)) return true; // on the page, or mentioned by a script the page loads (JS may create or toggle it)
    if (htmlAll.has(t)) return false;
    const cut = Math.max(t.lastIndexOf('-'), t.lastIndexOf('_')); // names assembled in JS ('is-' + state, 'btn--' + kind)
    return cut >= 4 && jsText.includes(t.slice(0, cut + 1));
  };
  const selOk = sel => { const k = tokens(sel); return k.cls.every(present) && k.ids.every(present) && k.attrs.every(a => !a || present(a)); };
  return { selOk, dropped: [] };
}

function filter(nodes, f) {
  const out = [];
  for (const nd of nodes) {
    if (nd.t === 'rule') { if (selectors(nd.sel).some(s => f.selOk(s))) out.push(nd); else f.dropped.push(nd.sel); }
    else if (nd.t === 'group') { const kids = filter(nd.kids, f); if (kids.length) out.push({ t: 'group', p: nd.p, kids }); }
    else out.push(nd);
  }
  return out;
}
const print = nodes => nodes.map(nd => nd.t === 'group' ? nd.p + '{' + print(nd.kids) + '}' : nd.text).join('\n');
/* @keyframes only when some kept rule mentions the name */
function dropUnusedKeyframes(nodes) {
  const text = print(nodes.filter(n => n.t !== 'at' || n.isFont || !/^@(-webkit-)?keyframes/.test(n.text)));
  const walk = ns => ns.map(nd => nd.t === 'group' ? { ...nd, kids: walk(nd.kids) } : nd).filter(nd => !(nd.t === 'at' && /^@(-webkit-)?keyframes/.test(nd.text)) || new RegExp('[\\s:,]' + nd.name + '[\\s;,}]').test(text));
  return walk(nodes);
}

const outDir = path.join(root, 'css'), tmp = path.join(root, 'css', '.bundle-src');
fs.mkdirSync(tmp, { recursive: true });
const report = {}, droppedAll = {};
for (const [name, fam] of Object.entries(FAMILIES)) {
  const f = familyFilter(fam);
  const nodes = dropUnusedKeyframes(filter(fam.css.flatMap(c => parse(R(c))), f));
  fs.writeFileSync(path.join(tmp, name + '.css'), print(nodes));
  droppedAll[name] = f.dropped;
}
const entries = Object.keys(FAMILIES).map(n => '"css/.bundle-src/' + n + '.css"').join(' ');
execSync('npx -y esbuild@0.24.2 ' + entries + ' --minify --outdir=css --entry-names=bundle-[name].min --log-level=warning', { cwd: root, stdio: 'inherit' });
fs.rmSync(tmp, { recursive: true, force: true });
for (const name of Object.keys(FAMILIES)) report[name] = fs.statSync(path.join(outDir, 'bundle-' + name + '.min.css')).size;
if (process.argv.includes('--dropped')) fs.writeFileSync(process.argv[process.argv.indexOf('--dropped') + 1], JSON.stringify(droppedAll));
const before = fs.statSync(path.join(root, 'css/styles.min.css')).size, inner = fs.statSync(path.join(root, 'css/inner.min.css')).size;
console.log('family      bundle bytes   (before: home ' + before + ', inner pages ' + (before + inner) + ')');
for (const [k, v] of Object.entries(report)) console.log(k.padEnd(11), String(v).padStart(8), (100 - Math.round(v / (k === 'home' ? before : before + inner) * 100)) + '% smaller');
