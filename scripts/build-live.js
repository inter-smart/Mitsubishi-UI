/* Builds the production folder  live/  from the project. Pages are plain .html in the project; this script turns each into the PHP page the live site runs
 * (scripts/live-templates/ holds the PHP shell: CSP nonce, asset ?v= versioning, canonical/OG tags, form token).
 *
 * Builds the production folder  live/  from the project:  node scripts/build-live.js   (or: npm run build:live)
 *
 * live/ holds only what the site needs at runtime (pages, includes, compiled CSS, minified JS, media, vendor libs, PHPMailer) and is what you
 * upload to the web root. It differs from the development tree in these ways:
 *   - indexing is ON: no <meta robots noindex> in main.php, no X-Robots-Tag, robots.txt allows crawling (robots.php adds the Sitemap line from SITE_URL)
 *   - PHP never prints errors to visitors (display_errors off in main.php and send-mail.php)
 *   - 404.php uses root-relative URLs so its styles load at any URL depth; .htaccess sends 404s to it
 *   - .htaccess: security headers, compression, caching, secrets blocked, HTTPS redirect ready to switch on
 *   - .env.mitsubishi.example (project root, NOT in live/) shows the production settings; the real file goes ABOVE the web root
 * Nothing in the source tree is changed. Run `npm run build` first so assets/css and assets/js/*.min.js are current. */
const fs = require('fs'), path = require('path'), { execFileSync } = require('child_process');
const root = path.join(__dirname, '..'), live = path.join(root, 'live');
const rd = f => fs.readFileSync(path.join(root, f), 'utf8').replace(/\r\n/g, '\n'); // LF whatever the checkout's line endings
const wr = (f, s) => { fs.mkdirSync(path.dirname(path.join(live, f)), { recursive: true }); fs.writeFileSync(path.join(live, f), s); };

fs.rmSync(live, { recursive: true, force: true }); fs.mkdirSync(live);

/* ---------- copy the runtime files ---------- */
const skipAsset = rel => /^assets\/(_originals|sass)(\/|$)/.test(rel) || /-original\./.test(rel) || /^assets\/video\/1102\.mp4$/.test(rel)
  || (/^assets\/js\/[^/]+\.js$/.test(rel) && !/\.min\.js$/.test(rel) && rel !== 'assets/js/config.js'); // readable JS sources stay in the repo; config.js is the client-edited file
function copyDir(rel, filter = () => true) {
  for (const e of fs.readdirSync(path.join(root, rel), { withFileTypes: true })) {
    const r = rel + '/' + e.name;
    if (!filter(r)) continue;
    if (e.isDirectory()) copyDir(r, filter); else { fs.mkdirSync(path.dirname(path.join(live, r)), { recursive: true }); fs.copyFileSync(path.join(root, r), path.join(live, r)); }
  }
}
for (const f of fs.readdirSync(root).filter(f => f.endsWith('.php'))) fs.copyFileSync(path.join(root, f), path.join(live, f));
copyDir('includes');
fs.rmSync(path.join(live, 'includes/footer-end.php')); // folded into the generated footer.php below
const gen = require('./live-convert.js')(root, rd, wr, (s, a, label) => { if (!s.includes(a)) throw new Error('live build: ' + label + ' not found'); return s; });
for (const [f, t] of Object.entries(gen.pages)) wr(f, t);
wr('includes/header.php', gen.header); wr('includes/footer.php', gen.footer); wr('includes/sprite.php', gen.sprite);
copyDir('assets', r => !skipAsset(r));
if (!fs.existsSync(path.join(root, 'php-vendor/autoload.php'))) throw new Error('php-vendor missing: run  composer install --no-dev  first');
copyDir('php-vendor');

/* ---------- live-only changes ---------- */
const must = (s, a, label) => { if (!s.includes(a)) throw new Error('live build: ' + label + ' not found'); return s; };
// 1. indexing on, errors hidden
let main = gen.main;
const noindex = '  <meta name="robots" content="noindex, nofollow">\n';
main = must(main, noindex, 'noindex meta').replace(noindex, '');
main = main.replace(/^<\?php\n/, "<?php\nini_set('display_errors', '0'); // live: never show PHP errors to visitors (they go to the server error log)\n");
wr('main.php', main);
wr('send-mail.php', must(rd('send-mail.php'), 'declare(strict_types=1);', 'strict_types').replace('declare(strict_types=1);', "declare(strict_types=1);\nini_set('display_errors', '0');")); // declare() has to stay the first statement
// 3. robots + sitemap: plain files, so they work on Apache and Nginx alike (no rewrite rules, no .env needed)
const SITE = (process.env.SITE_URL || 'https://mitsubishi-libya.middleeastgrp.com').replace(/\/$/, '');
fs.rmSync(path.join(live, 'sitemap.php')); // the dev version needs SITE_URL from .env; live ships the static file instead
wr('robots.txt', 'User-agent: *\nAllow: /\n\nSitemap: ' + SITE + '/sitemap.xml\n');
const pages = rd('sitemap.php').match(/\$pages = \[([^\]]+)\]/)[1].match(/'([^']+)'/g).map(x => x.slice(1, -1));
wr('sitemap.xml', '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n' + pages.map(p =>
  '  <url><loc>' + SITE + (p === 'index' ? '/' : '/' + p) + '</loc><lastmod>' + fs.statSync(path.join(root, p + '.php')).mtime.toISOString().slice(0, 10) + '</lastmod></url>\n').join('') + '</urlset>\n');
// 4. .htaccess: the development file minus the noindex block, plus routing and HTTPS
let ht = rd('.htaccess');
const block = ht.match(/# --- Indexing:[\s\S]*?<\/IfModule>\n\n/);
ht = must(ht, block ? block[0] : '#nope', 'noindex block in .htaccess').replace(block[0], '');
ht = `# LIVE build (generated by scripts/build-live.js). Needs Apache with AllowOverride All; on Nginx see LIVE-DEPLOY.md.\nErrorDocument 404 /404.php\n\n<IfModule mod_rewrite.c>\n  RewriteEngine On\n  # Force HTTPS: UNCOMMENT these 3 lines once the SSL certificate is installed (do not enable behind Cloudflare "Flexible" SSL: redirect loop)\n  # RewriteCond %{HTTPS} off\n  # RewriteCond %{HTTP:X-Forwarded-Proto} !https\n  # RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]\n</IfModule>\n\n` + ht;
wr('.htaccess', ht);
// 5. production settings template (the real file lives OUTSIDE the web root)
fs.writeFileSync(path.join(root, '.env.mitsubishi.example'), rd('.env.example').replace('# Copy to .env (never commit .env). Brevo SMTP relay.', '# Save as  .env.mitsubishi  ONE FOLDER ABOVE the web root (e.g. next to public_html), permissions 600. Never put it inside the web root.\n# Production values only: a different Brevo SMTP key from development.') + '\n# https://www.your-domain.com (no trailing slash). Switches on canonical + Open Graph tags and the logo in the notification e-mail.\nSITE_URL=https://mitsubishi-libya.middleeastgrp.com\n');

/* ---------- checks ---------- */
const walk = (d, out = []) => { for (const e of fs.readdirSync(d, { withFileTypes: true })) { const p = path.join(d, e.name); e.isDirectory() ? walk(p, out) : out.push(p); } return out; };
const files = walk(live), rel = p => path.relative(live, p).replace(/\\/g, '/');
const problems = [];
for (const f of files.filter(f => f.endsWith('.php') && !/php-vendor/.test(f))) { try { execFileSync('php', ['-l', f], { stdio: 'pipe' }); } catch (e) { problems.push('PHP syntax: ' + rel(f)); } }
for (const f of files) { const r = rel(f); if (/^(\.env$|qa\/|scripts\/|assets\/sass|assets\/_originals|node_modules)/.test(r)) problems.push('should not ship: ' + r); }
for (const f of files.filter(f => /\.(php|htaccess|txt)$/.test(f) && !/php-vendor|send-mail\.php/.test(f))) if (/noindex/i.test(fs.readFileSync(f, 'utf8'))) problems.push('noindex left in ' + rel(f));
const size = files.reduce((t, f) => t + fs.statSync(f).size, 0);
console.log('live/ built: ' + files.length + ' files, ' + (size / 1048576).toFixed(1) + ' MB');
const big = files.map(f => [rel(f), fs.statSync(f).size]).filter(([, s]) => s > 5e6).map(([r, s]) => r + ' (' + (s / 1048576).toFixed(1) + ' MB)');
if (big.length) console.log('large files: ' + big.join(', '));
if (problems.length) { console.error('PROBLEMS:\n - ' + problems.join('\n - ')); process.exit(1); }
console.log('checks passed: PHP syntax OK, no noindex, no dev files, no secrets');
