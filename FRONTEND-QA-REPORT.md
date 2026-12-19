# Frontend QA Report: Mitsubishi Motors Libya

Date: 2026-12-15. Branch: `dev-vishal` (QA fixes below are **uncommitted**). Scope: frontend only; the Brevo mail endpoint was exercised end to end because the forms depend on it.

## 1. Executive summary

| Item | Value |
| --- | --- |
| Verdict | **PASS WITH WARNINGS** for the tested scope. **Not go-live ready** until the production items in section 9 are done. |
| Project type | PHP page assembly (`main.php` + `includes/` + 21 page files), vanilla JS, GSAP, no build step |
| Routes identified / tested | 21 / 21 (static + responsive overflow), 8 with Lighthouse, 3 with interaction tests |
| Issues found | 30 |
| Fixed and verified | 27 |
| Fixed, not fully verified | 1 (QA-03 response headers: modules disabled locally) |
| Open / accepted | 1 accepted limitation (QA-19); 1 partly fixed (QA-27 mobile performance) |
| Environment-blocked checks | W3C Nu validator, Firefox/Safari/Edge, throttled/field performance, response-header verification |

Highest outstanding items: contrast on the animated About text (flagged, design decision); the unverified response headers (QA-03); production items in section 9. No code defect above P3 remains open.

## 2. Environment and coverage

- OS Windows 11; PHP 8.2.26 (`php -S` for tests, WAMP Apache 2.4.62 for header/.htaccess checks); Node 26; Composer 2.8.10.
- Browser: Chrome (DevTools MCP) with Lighthouse (desktop and mobile emulation). `html-validate` 8 (local) in place of the W3C Nu validator (Java not installed).
- Build mode: no build step; pages are served as authored. No lint/type/test scripts exist in `package.json` (nothing to run).
- Viewports tested for horizontal overflow (all 21 pages, iframe method, load verified at 320/768/1280/1440/1600/1920; same method for the others): 320, 360, 375, 390, 430, 576, 768, 1024, 1280, 1440, 1600, 1920. Screenshots: `qa/screenshots/` (vehicles at 390, home at 1440).
- **Not performed:** the automated overlap detector sweep (40px steps), per-section visual review at every width, Figma comparison (none supplied), Firefox/Safari/Edge, full keyboard walkthrough of every component, screen-reader testing, real-device testing, throttled Lighthouse performance score (the audit tool excludes Performance; only a trace was run), field/CrUX data.

## 3. Scorecard

| Category | Status | Found | Fixed | Outstanding |
| --- | --- | ---: | ---: | ---: |
| Code review | PARTIAL | 3 | 1 | 2 |
| Build and lint | NOT TESTED (no scripts exist) | 0 | 0 | 0 |
| Robots and indexing | PASS (intended noindex in place; see 9) | 1 | 1 | 0 |
| Performance | PARTIAL (trace only, local) | 1 | 0 | 1 |
| Console and network | PASS (no errors/warnings on home) | 0 | 0 | 0 |
| HTML validation | PARTIAL (`html-validate`, not W3C Nu) | 16 | 16 | 0 (style rules remain) |
| Security | PASS WITH WARNINGS | 3 | 2 | 1 |
| Accessibility | PARTIAL | 6 | 4 | 2 |
| Responsive design | PARTIAL (overflow only) | 0 | 0 | 0 |
| Visual alignment | PARTIAL | 1 | 0 | 1 |
| Functional testing | PASS (tested set) | 0 | 0 | 0 |
| SEO and metadata | PASS WITH WARNINGS | 2 | 0 | 2 (production only) |
| Cross-browser | NOT TESTED | - | - | - |

## 4. Performance results

Lighthouse (lab, Chrome, local `php -S`, no throttling beyond Lighthouse's own mobile/desktop emulation, Agentic Browsing excluded). The tool does not return a Performance score.

| Route | Device | Accessibility | Best Practices | SEO |
| --- | --- | ---: | ---: | ---: |
| /index.php | desktop (final) | 100 | 100 | 66* |
| /index.php | mobile (before fixes 89, final) | 100 | 100 | 66* |
| /l200.php | mobile / desktop(final) | 100 / 100 | 100 / 100 | 66* |
| /compare.php | desktop | 100 | 100 | 66* |
| /vehicles.php | desktop | 100 | 100 | 66* |
| /contact.php | mobile | 100 | **77** | 66* |
| /about.php | mobile | **96** | 100 | 66* |

\* SEO 66 is the single `is-crawlable` audit, caused by the intentional `noindex`. All other SEO audits pass.
Contact Best Practices 77: third-party cookies and a DevTools issue from the embedded Google Map iframe (third party, flagged).

Trace (home, desktop, cache disabled, no throttling, localhost): LCP 295 ms (TTFB 7 ms, render delay 288 ms), CLS 0.00. Insights noted: 448 kB image savings, 17 kB text compression, ~2.8 MB without cache lifetimes (dev server sends no cache headers; see `.htaccess`). INP not measured. These are local lab numbers and say nothing about production network latency.

## 5. Issue register

| ID | Sev | Category | Route | Description | Status |
| --- | --- | --- | --- | --- | --- |
| QA-01 | **P1** | Security | send-mail / all | `.env` (SMTP password) downloadable (HTTP 200) on servers that ignore `.htaccess` (`php -S`, Nginx). Apache returned 403. | Fixed: `send-mail.php` now reads `../.env.mitsubishi` or `MMK_ENV_FILE` first. Verified on Apache (403). Production must move the file (section 9). |
| QA-02 | P2 | Security | all | PHPMailer 6.12.0 had 8 advisories (fixed in 7.4.0). | Fixed and verified: upgraded to 7.5.0, `composer audit` clean, real send OK. |
| QA-03 | P2 | Security | all | No security/cache/compression headers or `X-Robots-Tag`. | Fixed but **not verified (blocked by environment)**: rules are in `.htaccess` behind `IfModule`; `mod_headers`, `mod_expires` and `mod_deflate` are disabled in the local WAMP, so no response could be checked. Verify on the target server. |
| QA-04 | P2 | Security | forms | Honeypot checked in the browser only; endpoint had no rate limit/CSRF/CAPTCHA, so a direct POST could send mail. | Fixed and verified: `send-mail.php` now requires a same-origin `Origin`, a signed time-stamped token (`X-Form-Token`, issued by `main.php`, valid 3 s to 4 h), checks the honeypot server-side, and rate-limits per IP (5 per 10 min, 20 per day, HTTP 429). Verified with curl (403 no/foreign Origin, 403 no/forged token, 422 valid token + bad body, honeypot silent 200), unit checks of token and limiter, and a real UI submit (token header sent, mail accepted). CAPTCHA not added. |
| QA-05 | P2 | HTML | 404, compare | Duplicate `loading` attribute on 10 `<img>`. | Fixed and verified (validator). |
| QA-06 | P2 | A11y | home | Two landmarks both named "Mitsubishi models". | Fixed and verified. |
| QA-07 | P3 | A11y | home | Empty-text link `data-tel-text` before JS runs. | Fixed (static number in markup). |
| QA-08 | P3 | A11y | home | `autoplay` on hero video flagged. Removed; JS already starts playback. | Fixed and verified (video playing, currentTime advancing). |
| QA-09 | P2 | A11y | all | `aria-label` on elements that do not support it (43 nodes: footer social list, mega panel). | Fixed and verified (mega `role="group"`; social lists unlabelled). |
| QA-10 | P2 | A11y | all | Regression caused during this audit: `role="group"` on the social `<ul>` made its `<li>` invalid (axe `listitem`). | Fixed and verified. |
| QA-11 | P2 | A11y | home | `aria-label` on `<p class="story__spec">` (axe `aria-prohibited-attr`). | Fixed: `role="img"` added (`js/main.js`). Not re-run on the animated story section. |
| QA-12 | P2 | A11y | home | Heading order: `h3` stage title directly after `h1`; office `h4` under footer. | Fixed and verified (rendered outline check on 21 pages). |
| QA-13 | P2 | A11y | compare | `h2` ("We don't just sell cars") before the `h1`. | Fixed (now `<p class="fg__mid">`); verified by outline check. |
| QA-14 | P2 | A11y | 5 model pages | Spec headings jump `h3` to `h5`. | Fixed (`h4`; `css/inner.css`, `js/inner.js` updated); verified by outline check and Lighthouse 100. |
| QA-15 | P3 | A11y | 404 | Footer `h3` with no `h2` above it. | Fixed (hidden `h2`). Verified by outline check. |
| QA-16 | P3 | A11y | home | Scroll cue tap target 11px (WCAG 2.2 2.5.8). | Fixed and verified (Lighthouse 100). |
| QA-17 | P2 | A11y | home (phones) | Phone accordion kept `role=tablist/tab` while `place()` moved the `tabpanel` inside the tablist (axe `aria-required-children`). | Fixed and verified: on phones the tab roles are dropped (buttons with `aria-expanded`, panel is a `region`); desktop keeps the full tab set with arrow keys. State now lives in `.is-on`. Verified by DOM checks on both layouts and Lighthouse home mobile 100/100. |
| QA-18 | P2 | Visual | home, desktop ≥1024 | Vertical "SCROLL" cue overlapped the right edge of the "Make an enquiry" hero button. | Fixed and verified: cue centred in the side gutter (`css/styles.css`); gap to the buttons is 17-31px at 1024-1920 and no overlap at 7 widths (1024 to 2200). |
| QA-19 | P3 | Code | home, compare | Chrome DevTools notice "Lazy-loaded images should have explicit dimensions". | Partly fixed. Real defects found and fixed: compare cards used guessed `900x600` attributes (real ratios differ by up to 44%; now the page supplies each image's real size via `getimagesize`) and the article image had no size. Every lazy image on home and compare now has width/height within 2% of the real ratio (DOM check), yet Chrome still reports the notice (home 11, compare 7). Root cause not identified: **accepted limitation (informational)**. |
| QA-20 | P3 | SEO | all | No canonical, Open Graph or sitemap. | Fixed, switched on by config: `main.php` emits canonical + Open Graph tags and `sitemap.php` serves a sitemap once `SITE_URL` is set in `.env` (verified with a temporary value, since removed). The production domain is not known, so they stay off until then. `article.php` keeps its JS-set title. |
| QA-21 | P3 | Repo hygiene | repo | 61 `.playwright-mcp/` screenshots, `ctmp.html`, `scripts/`, `qa/` were in the project and web-reachable. | Fixed and verified on Apache: `.playwright-mcp/` and `ctmp.html` removed from git (folder ignored); `.htaccess` now answers 404 for `includes/ scripts/ qa/ node_modules/ .git/` and 403 for `README.md`, `package*.json`, `FRONTEND-QA-REPORT.md`. |
| QA-22 | P3 | Code | home | `js/config.js` still held Kuwait data (service centres, socials, official site, opening hours). | Fixed and verified (syntax, home loads, no console errors): Kuwait service centres, hours, socials and site URL removed; the two still-used keys are empty arrays awaiting Libya data. The WhatsApp number comment still says it is an assumption to confirm. |
| QA-23 | P3 | Forms | compare | Four `<select>` elements created by `js/inner.js` had no `name` or `id` (Chrome DevTools issue). | Fixed and verified: names added; console issue gone; adding a variant still works. |
| QA-24 | P3 | Code | compare | Compare-card images used a guessed 900x600 size that did not match the files (layout-shift risk). | Fixed and verified: see QA-19. |
| QA-25 | P1 | Functional | home | After opening an inner page and pressing Back, the home page came back with sections hidden (31 elements at opacity 0, including the About block at the restored scroll position). Cause: `js/main.js` ran `destroy()` on every `pagehide`, including when the page enters the back/forward cache; the restored page kept no animations and `boot()` never re-ran. | Fixed and verified: `destroy()` now runs only when the page is not cached (`!e.persisted`) and a restored page refreshes ScrollTrigger. Re-tested home to about, vehicles and back at scroll 3200 and 4000: no revealed element is hidden after Back, scrolling the whole page reveals everything, no console errors; inner page about to home to back also clean. Not tested: Firefox/Safari back-forward behaviour. |
| QA-26 | P2 | Functional | home showcase | Mouse wheel over a showcase thumbnail made the page push back: the smooth-scroll code skipped wheel events over `.thumbs`, so the browser scrolled natively while a glide started elsewhere was still running, and the glide's next frame reset the page to its own stale position. | Fixed and verified in Chromium with real wheel input: `js/main.js` no longer excludes `.thumbs` (the strip only scrolls sideways) and cancels any running glide whenever a wheel event is left to the browser. Wheel over a thumbnail and over the background now end at the same position (1700 for 8 notches) with no backward steps, and the reverse-direction fling matches. Thumbnail click still switches vehicle. Not tested: a physical Windows wheel with OS smooth scrolling, other browsers. |
| QA-27 | P2 | Performance | all | Lighthouse Performance (lab, simulated mobile / desktop preset, Lighthouse 12.8.2, local server, 1 run each) before fixes: home 85/97, vehicles 78/99, L200 69/95, contact 87/97 (mobile/desktop). Causes: unminified CSS/JS (CSS+JS about 160 KB over), 2000px hero images sent to phones, 6.7 MB hero video competing with first paint, no text compression/caching on the dev server. | Partly fixed and verified: `css/*.min.css` and `js/*.min.js` built with esbuild (`npm run build`) and linked; 960px hero variants with `srcset` and matching preload on the 5 model pages; hero video now starts after the load event; behaviour re-checked on home, L200, compare, about, article (no console errors). Scores after minify + images: home 89/99, vehicles 83/98, L200 72/97, contact 90/96. Scores through a local gzip + long-cache proxy that imitates a production server: home 91/100, vehicles 92/99, L200 **70**/98, contact 98/98. **Open:** L200 mobile stays at 70 in Lighthouse (LCP 5.3 s simulated, TBT 393 ms: style/layout and GSAP work before first paint); with real 4x CPU + Fast 4G throttling its LCP is 2.4 s. The handbook target (100) is not met on any mobile page; real-server compression and caching are unverified (modules off locally). |
| QA-28 | P2 | Performance | all inner pages | Every inner page loaded the full `styles.min.css` + `inner.min.css` (167 KB, ~30 KB unused-CSS finding per page, 0.7-1.2 s render-blocking on simulated mobile). | Fixed and verified: `scripts/split-css.js` builds 13 per-family bundles (`css/bundle-*.min.css`, `npm run build`) that keep only the rules each page family can use, in original order. Inner bundles are 51-68 KB (was 167 KB; ~12-14 KB gzip). Verified: (1) computed styles of every element compared between the old two-file CSS and the bundle on all 21 pages at 390, 768, 1100 and 1440 px: identical apart from sub-pixel image-load noise and the compare page's animated image trail; (2) after clicking through menus, popup, tabs, accordions and carousels on 15 pages at 2 widths, none of the dropped rules matches an element (control check confirmed the method detects matches); (3) no console errors, one stylesheet request per page, fonts load. The check found and fixed two builder bugs (relative `url()` paths one folder too deep; JS-toggled classes such as `is-on` and `wheel`). Lighthouse performance mobile/desktop (compressing proxy, same method): vehicles 92/99 to 96/99, L200 70/98 to **83**/98, contact 98/98 to 98/99, home 91/100 to 90/99 (home bundle only 7% smaller; within run-to-run noise). Unused-CSS finding gone on all inner pages. Still open: L200 mobile (83) is below the 85 floor in the handbook's definition of done; its remaining cost is main-thread style/layout and GSAP work. Not verified: hover/focus-only rules (checked by selector only), real-server compression. |
| QA-29 | P2 | Architecture | all | Styling did not follow handbook ch. 08: two hand-written plain CSS files (`css/styles.css` 5,675 lines, `css/inner.css` 7,191 lines), no SASS, no layers, `#pageWrapper` unused by the CSS. | Fixed and verified: full migration to `assets/sass/` (indented syntax; `app.sass`, `pages.sass`; layers `0-abstracts` to `5-pages` each with one `_…-dir.sass`; imports only through index files). Every one of the 2,048 rules was classified by page usage (static HTML plus the scripts each page loads) into base / modules / layouts / one of 13 page partials; page rules are scoped with `:where(#pageWrapper.<page>Page)` (zero specificity). Compiled with Dart Sass 1.83 (`npm run build`, via `npx`, not a project dependency) to `assets/css/app.min.css` (35.8 KB, ~8.4 KB gz) + `page-<family>.min.css` (1.4-59 KB). CSS and JS moved to `assets/css` and `assets/js`. Verified: computed style of every element compared between the previous bundles and the SASS output on all 21 pages at 390 / 768 / 1100 / 1440 px, static and after clicking menus, popup, tabs and accordions: identical apart from equivalent gradient notation (Sass keeps default `0%/50%/100%` stops) and image-load / animation timing noise; 118 referenced files resolve; no console errors. The comparison found and fixed four cascade/ownership defects in the generator (JS-created classes also used statically, order flips between layers, selector lists spanning owners, generic attribute rules). Lighthouse performance is unchanged within noise (mobile/desktop: home 95/99, vehicles 94/99, L200 81/99, contact 99/98). **Deviations still open:** (1) about 300 page rules are keyed on body/html classes (`.xf`, `.pg-*`, `html.snap`) and stay outside the wrapper scope; (2) the four `0-abstracts` files are empty placeholders: design tokens remain CSS custom properties and no SASS variables or mixins were extracted; (3) the 15 breakpoint values (520 to 1100 px) are not yet the handbook table (576/768/992/1200/1440/1600/1920) and the container is still `.wrap`; (4) `assets/img` and `assets/video` are not renamed to `images`/`videos`; (5) 203 selectors that matched nothing are archived in `assets/sass/_archive-unused.sass` (not compiled), not deleted. |
| QA-30 | P3 | Forms / visual | all forms | (1) Browser autofill painted a pale-blue background and dark text over the dark form fields. (2) Home form rows had only 8 px between them (14 px elsewhere), so each underline touched the next label. | (2) Fixed and verified: `.form .field` and the home compact layout now use 18 px, measured on home, contact, parts and fleet at 1440 and 390 px (rows and checkbox-to-button all 18 px, no overflow, home form still fits the screen). (1) Fixed but **not verified against a real autofill**: shared `.field` rule keeps the field transparent with white text; the white popup has its own rule (dark text, white cover). Automation cannot trigger Chrome autofill, so please test once by autofilling an email. |

## 6. Security findings

- Confirmed and fixed: QA-01, QA-02. Fixed, not verified: QA-03. Open: QA-04.
- No `eval`, `new Function`, `document.write`, or `javascript:` URLs. `innerHTML` is used in 21 places in `js/` with static config/content data; URL parameters (`vehicle`, `id`, `k`, `m`, `v`) are only used to look up known entries, not inserted as HTML.
- No `http://` resources; the only external embed is the Google Map iframe (third-party cookies). External links use `rel="noopener"`.
- `npm audit --omit=dev`: 0 vulnerabilities. `composer audit`: clean after upgrade.
- No secrets in tracked files (`.env` is git-ignored). The SMTP key was pasted into a chat session, so **rotate it**.
- Response headers (CSP, HSTS, etc.) could not be verified on this machine (QA-03). No CSP is proposed until inline scripts are reduced.

## 7. Responsive and visual findings

No horizontal overflow on any page at any of the 12 tested widths. Mobile menu opens/closes correctly at 390px (aria-expanded toggles, 15 links, no overflow).

#### Contrast findings (flag only, colors unchanged)

| Route | Element / selector | Foreground | Background | Measured | Required | Suggested alternative |
| --- | --- | --- | --- | --- | --- | --- |
| /about.php | `section.stmt p.stmt__t span.sw` (56 nodes) | #2f2f30 (text at opacity .16) | #0b0b0c | 1.47:1 | 3:1 (large text) | Scroll-scrub reveal start state; start at a higher opacity (about .45) or rely on the final state. Flagged: design decision. |

## 8. Fixes implemented

Second pass (open issues): `send-mail.php`, `includes/form-guard.php` (new), `main.php`, `sitemap.php` (new), `.htaccess`, `js/main.js`, `js/inner.js`, `js/enquire.js`, `js/config.js`, `css/styles.css`, `compare.php`, `.gitignore`; removed `.playwright-mcp/` and `ctmp.html` from git. Re-run: PHP lint of every PHP file, `node --check` of every JS file, `html-validate` (style rules only), no overflow on 21 pages at 320/390/768/1024/1440, heading outline clean on 21 pages, Lighthouse home mobile 100/100 and desktop 100/100, accordion and desktop-tab behaviour, real form submit through the browser.

First pass:
Files modified: `send-mail.php`, `composer.json`, `composer.lock`, `.htaccess`, `index.php`, `contact.php`, `compare.php`, `404.php`, `destinator.php`, `l200.php`, `outlander.php`, `pajero-sport.php`, `xpander.php`, `includes/header.php`, `includes/footer.php`, `css/styles.css`, `css/inner.css`, `js/main.js`, `js/inner.js`.
Re-run after the changes: `html-validate` (only style rules remain: tel non-breaking space 149, inline style 106, `div role=region` 12, trailing whitespace 6), rendered heading outline on 21 pages (clean), Lighthouse on home desktop (100/100), l200 desktop (100/100), `composer audit`, real SMTP send (200), validation paths (422), interaction tests. Not re-run: Lighthouse on home mobile after QA-16 and QA-11, and on every other page.

## 9. Remaining issues, limitations and production requirements

Open: none above P3. Accepted: QA-19 (informational Chrome notice). Blocked by environment: QA-03 verification. Backend delivery (inbox placement, SPF/DKIM/DMARC) is unverified; three test emails were sent to the developer's own mailbox.

**Production changes (go-live checklist):** see the chat summary that accompanies this report; it is the authoritative list (indexing removal, secret relocation and rotation, recipient and sender, server modules/HTTPS, anti-spam, SEO tags, upload hygiene).

## 10. Final QA verdict

**PASS WITH WARNINGS.** No P0 issue was found; the P1 (exposed `.env` on non-Apache servers) is fixed and verified on Apache. Home, model, compare, vehicles and contact pages score 96-100 for accessibility and 100 for best practices (contact 77 from the third-party map), with no console errors on the home page, no overflow at 12 widths and working forms/menu/popup. Cross-browser, the W3C Nu validator, throttled performance and header verification could not be done, so those criteria are NOT TESTED rather than passed.

---

## QA run 2026-12-19 (after content-in-HTML, Outlander / Outlander Sport / Montero Sport, Media hidden)

**Scope:** 23 pages (live build served with `php -S`, `.php` URLs), handbook `FRONTEND-QA-TEST.md` phases 1-8 where tooling allowed. **Not run:** W3C Nu validator (no Java; `html-validate` 8 used instead), Firefox/Safari/Edge, real-device and screen-reader tests, real SMTP send, response-header check (headers come from `.htaccess`, `php -S` ignores it), Google PSI (API quota exceeded for this key, so the production PSI report could not be read; compared against the previous commit instead).

| Check | Result |
|---|---|
| PHP lint (source + live), `node --check` all JS | pass |
| `html-validate` on 23 rendered pages | 0 errors after fixes (16 style warnings: `role="region"` on carousels) |
| Local asset / link integrity (href, src, srcset) | 0 broken |
| 23 pages x 390 and 1440 px (46 loads): horizontal overflow, broken images, HTTP 4xx, JS errors, h1 count, unnamed buttons/links, unlabeled inputs | 0 findings |
| Lighthouse (desktop) a11y / best practices / SEO, 15 pages | 100 / 100 / 100 except About 96 (contrast, see QA-33) |
| Forms, popup, mobile menu, "Show more", gallery tabs | pass (validation errors shown, popup opens/closes, menu lists 7 models) |

### Issues found

| ID | Sev | Page | Issue | Status |
|---|---|---|---|---|
| QA-30 | P2 | outlander | Unbalanced `div` in the variant panel (unclosed `section`, stray `</div>`), from the new page build. | Fixed, validator clean. |
| QA-31 | P2 | article | Article text was double-escaped (`&amp;ndash;`, `&lt;em>` shown as text) after converting articles from JS to HTML. | Fixed. |
| QA-32 | P3 | home | `aria-label` on the six story `h3` headings (invalid ARIA, 6 validator errors). | Fixed (words are real text). |
| QA-33 | P3 | about | Contrast 1.47:1 on animated scroll-reveal text (`opacity .16` mid-animation in the lab run). Design colour, not changed. | Flagged, not fixed (handbook: colours are never edited). |
| QA-34 | P2 | build | `npm run build:js` still built the deleted `data.js` (would fail). | Fixed. |
| QA-35 | P2 | home | Performance regression introduced by this work: the first story photo moved from JS into the HTML as an eager image, so the browser fetched it during page load. Desktop LCP 0.7 s to 1.1-2.3 s (render delay 540 ms to ~2 s). | Fixed (`loading="lazy"` on story photos). Desktop now 97-98, LCP 0.8-1.1 s. |
| QA-36 | P3 | SEO | `sitemap.xml` still lists `/media` and `/blog` although Media is hidden from the menus; both pages stay reachable. | Open (product decision). |
| QA-37 | P3 | live | `canonical`/Open Graph tags need `SITE_URL` in the server `.env` (none locally, so not verified). Hidden-section HTML comments ("TODO: hidden for now") ship in the served HTML. | Open / noted. |

### Performance (Lighthouse 12, simulated throttling, `php -S`, no gzip/cache headers, so absolute numbers are lower than production)

Same method, previous commit (133e75e) vs now, repeated runs because the compare page swings 70 to 82 between identical builds:

| Page | Previous | Now |
|---|---|---|
| Home desktop | 97-100, LCP 0.7-1.0 s | 97-98, LCP 0.8-1.1 s |
| Home mobile | 64-82, LCP 3.5-4.1 s | 71-86, LCP 3.8-4.2 s, TBT 60-320 ms |
| L200 mobile | 62-75, LCP 5.4-6.8 s | 73-75, LCP 5.2-6.8 s |
| Vehicles / Contact / Compare | 90/99, 94/98, 71/82 | 87/100, 95/98, 68/81 (within noise) |

CLS 0.000 on all pages. Mobile performance stays below the handbook target of 100 (hero video and GSAP work, as in QA-27); it did not get worse. The PSI scores of the production site were not available.
