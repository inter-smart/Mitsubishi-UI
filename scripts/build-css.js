/* Compiles the SASS (handbook ch. 08) into assets/css:
 *   app.min.css          shared bundle: abstracts, base, plugins, modules, layouts   (assets/sass/app.sass)
 *   page-<family>.min.css one stylesheet per page family, loaded after app.min.css   (assets/sass/5-pages/_<family>Page.sass)
 *   pages.min.css        all page partials in one file, as in the handbook's two-bundle layout (assets/sass/pages.sass)
 * Usage: node scripts/build-css.js      (runs Dart Sass through npx; no dependency is added to the project) */
const { execSync } = require('child_process'), fs = require('fs'), path = require('path');
const root = path.join(__dirname, '..'), sassDir = 'assets/sass', out = 'assets/css';
const PAGES = { home: 'homePage', vehicles: 'vehiclesPage', model: 'modelPage', compare: 'comparePage', about: 'aboutPage', parts: 'partsPage', fleet: 'fleetPage', contact: 'contactPage', media: 'mediaPage', article: 'articlePage', brochures: 'brochuresPage', legal: 'legalPage', notfound: 'notFoundPage' };
fs.mkdirSync(path.join(root, out), { recursive: true });
const sass = (src, dest) => execSync(`npx -y sass@1.83.0 --style=compressed --no-source-map --quiet "${src}" "${dest}"`, { cwd: root, stdio: 'inherit' });
sass(sassDir + '/app.sass', out + '/app.min.css');
for (const [family, partial] of Object.entries(PAGES)) sass(`${sassDir}/5-pages/_${partial}.sass`, `${out}/page-${family}.min.css`);
sass(sassDir + '/pages.sass', out + '/pages.min.css');
for (const f of fs.readdirSync(path.join(root, out)).filter(f => f.endsWith('.css')).sort()) console.log(f.padEnd(24), String(fs.statSync(path.join(root, out, f)).size).padStart(7), 'bytes');
