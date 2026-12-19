/* Turns the plain local pages (main.php, includes/*.php, *.php pages: HTML plus <?php include ?> only) into the PHP the live site runs:
 * variables, $home conditions, asset() versioning, CSP nonce, form token, canonical tags. Used by build-live.js; nothing here touches the source tree.
 *   live main.php        = scripts/live-templates/main.php (the PHP logic) with its static <head> lines taken from the local main.php
 *   live header/footer   = the local includes with the PHP bits added back (active link, skip link, asset() versions, nonce); the footer picks the home or inner scripts with  if ($home)
 *   live pages           = $title/$desc/$active/... read from each page, plus its <main> content */
const fs = require('fs'), path = require('path');
const NONCE = '<script nonce="<?= $mmkNonce ?>">';
const asset = s => s.replace(/(<script src|<link rel="stylesheet" href)="(assets\/(?:js|css)\/[^"]+)"/g, (m, a, p) => a + '="<?= asset(\'' + p + '\') ?>"');
const nonce = s => s.replace(/<script>/g, NONCE);
const unesc = v => v.replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"').replace(/&amp;/g, '&'); // main.php escapes again (ENT_COMPAT)
const q = v => "'" + v.replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";

module.exports = function convert(root, rd, wr, must) {
  const local = f => rd(f);
  /* main.php */
  const keys = ['<meta charset', '<meta name="viewport"', '<meta name="mmk-endpoint"', '<meta name="robots"', '<meta name="theme-color"', '<link rel="icon"', '<link rel="preload" href="assets/fonts', '<link rel="stylesheet" href="assets/css/app'];
  let main = rd('scripts/live-templates/main.php').split('\n');
  const mine = local('main.php').split('\n').filter(l => l.trim() && !/^<!DOCTYPE|^<html|^<head>/.test(l));
  if (mine.length !== keys.length) throw new Error('live build: main.php must hold exactly these head lines: ' + keys.join(' | ') + '. A new line needs scripts/live-convert.js (and the live main.php template) updated.');
  for (const l of mine) {
    const k = keys.find(k => l.trim().startsWith(k)); if (!k) throw new Error('live build: unknown line in main.php: ' + l.trim());
    const at = main.findIndex(m => m.trim().startsWith(k) || (k.includes('assets/css/app') && m.includes("asset('assets/css/app.min.css')")));
    if (at < 0) throw new Error('live build: live main.php template has no line for ' + k);
    main[at] = asset(l);
  }
  const mainTxt = main.join('\n');

  /* header / footer / sprite */
  const act = t => t.replace(/data-nav="(\w+)"/g, (m, k) => m + '<?= $active === \'' + k + '\' ? \' class="is-active" aria-current="page"\' : \'\' ?>');
  const header = act(must(local('includes/header.php'), '<a class="skip" href="#main">', 'skip link')).replace('<a class="skip" href="#main">', '<a class="skip" href="<?= $baseHref !== \'\' ? htmlspecialchars($_SERVER[\'REQUEST_URI\'] ?? \'\', ENT_COMPAT) : \'\' ?>#main">')
    .replace('<?php include "includes/sprite.php"; ?>', "<?php include __DIR__ . '/sprite.php'; ?>");
  const tag = src => '<script src="<?= asset(\'' + src + '\') ?>"></script>\n';
  let homeScripts = null, innerScript = null; // the page-level scripts: home runs data+main, inner pages run inner (after their own page scripts)
  const sprite = '<?php /* SVG icon sprite, referenced as <use href="#i-name"> */ ?>\n' + local('includes/sprite.php');

  /* pages */
  const pages = {};
  for (const file of fs.readdirSync(root).filter(f => f.endsWith('.php') && !/^(send-mail|sitemap|main)\.php$/.test(f))) {
    const h = rd(file), name = file.slice(0, -4), one = (re, label) => { const m = h.match(re); if (!m) throw new Error(file + ': ' + label + ' not found'); return m[1]; };
    const home = !/<body class="inner/.test(h), vars = [];
    if (home) vars.push('$home = true;');
    vars.push('$title = ' + q(unesc(one(/<title>([^]*?)<\/title>/, '<title>'))) + ';', '$desc = ' + q(unesc(one(/<meta name="description" content="([^"]*)"/, 'meta description'))) + ';');
    vars.push('$active = ' + q((h.match(/<body[^>]* data-active="([^"]*)"/) || [])[1] || '') + ';');
    const css = h.match(/assets\/css\/page-([\w-]+)\.min\.css/); if (css) vars.push('$cssBundle = ' + q(css[1]) + ';');
    if (!home) {
      vars.push('$hdr = ' + q(one(/<body[^>]* data-header="([^"]*)"/, 'body data-header')) + ';');
      const bc = h.match(/<body class="inner ([^"]+)"/); if (bc) vars.push('$bodyClass = ' + q(unesc(bc[1])) + ';');
    }
    const pre = h.match(/<link rel="preload" href="([^"]+)" as="image"(?: imagesrcset="([^"]*)")?/);
    if (pre) { vars.push('$preload = ' + q(unesc(pre[1])) + ';'); if (pre[2]) vars.push('$preloadSrcset = ' + q(unesc(pre[2])) + ';'); }
    if (name === '404') vars.push("$baseHref = '/'; // live: site is served from the domain root, so use root-relative URLs");
    const a = h.match(/<\?php include "includes\/header\.php"; \?>\n/), b = h.indexOf('<?php include "includes/footer.php"; ?>\n'), e = h.indexOf('<?php include "includes/footer-end.php"; ?>');
    if (!a || b < 0 || e < b) throw new Error(file + ': header/footer include not found');
    const body = h.slice(a.index + a[0].length, b).replace(/\n$/, '');
    const tail = [...h.slice(b, e).matchAll(/<script src="([^"]+)"><\/script>/g)].map(m => m[1]);
    if (home) { if (homeScripts && homeScripts + '' !== tail + '') throw new Error(file + ': home scripts differ from the other home page'); homeScripts = tail; }
    else { const own = tail.pop(); if (innerScript && innerScript !== own) throw new Error(file + ': last script before footer-end.php must be ' + innerScript); innerScript = own; if (tail.length) vars.push('$pageScripts = [' + tail.map(q).join(', ') + '];'); }
    if (body.includes('<?')) throw new Error(file + ': PHP code in page content (pages are plain HTML)');
    pages[name + '.php'] = '<?php\n' + vars.join('\n') + '\ninclude "main.php"; ?>\n' + nonce(body) + '\n<?php include "./includes/footer.php"; ?>\n';
  }
  const foot = nonce(local('includes/footer.php')), at = foot.indexOf('assets/vendor/ScrollTrigger.min.js"></script>\n');
  if (at < 0 || !homeScripts || !innerScript) throw new Error('live build: footer.php must end with the ScrollTrigger script, and the pages need their scripts before footer-end.php');
  const cut = foot.indexOf('\n', at) + 1;
  const footer = asset(foot.slice(0, cut)) + '<?php if ($home) : ?>\n' + homeScripts.map(tag).join('') + '<?php else : ?>\n<?php foreach ($pageScripts as $src) : ?>\n<script src="<?= asset($src) ?>"></script>\n<?php endforeach; ?>\n' + tag(innerScript) + '<?php endif; ?>\n' + asset(nonce(local('includes/footer-end.php')));
  return { main: mainTxt, header, footer, sprite, pages };
};
