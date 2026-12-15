# Frontend QA Report: Mitsubishi Motors Libya

Date: 2026-12-15. Branch: `dev-vishal` (QA fixes below are **uncommitted**). Scope: frontend only; the Brevo mail endpoint was exercised end to end because the forms depend on it.

## 1. Executive summary

| Item | Value |
| --- | --- |
| Verdict | **PASS WITH WARNINGS** for the tested scope. **Not go-live ready** until the production items in section 9 are done. |
| Project type | PHP page assembly (`main.php` + `includes/` + 21 page files), vanilla JS, GSAP, no build step |
| Routes identified / tested | 21 / 21 (static + responsive overflow), 8 with Lighthouse, 3 with interaction tests |
| Issues found | 22 |
| Fixed and verified | 15 |
| Fixed, not fully verified | 1 (response headers: modules disabled locally) |
| Open | 4 (1 design decision, 1 JS refactor, 2 minor) |
| Environment-blocked checks | W3C Nu validator, Firefox/Safari/Edge, throttled/field performance, response-header verification |

Highest outstanding items: (1) hero scroll cue overlaps the "Make an enquiry" button on desktop (P2, design call); (2) phone accordion on the home page uses tab roles with a panel inside the tablist (P2, mobile only, axe `aria-required-children`); (3) contrast on animated text on About (flagged, design decision).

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
| /index.php | mobile (before fixes 89, after) | 96 | 100 | 66* |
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
| QA-03 | P2 | Security | all | No security/cache/compression headers or `X-Robots-Tag`. | Fixed but not verified: rules added to `.htaccess`; `mod_headers/expires/deflate` are disabled in local WAMP, so responses could not be checked. |
| QA-04 | P2 | Security | forms | Honeypot is checked in the browser only and is not sent to the server; endpoint has no rate limit/CSRF/CAPTCHA. A direct POST can send mail (Brevo quota/spam). | Open: required before public launch. |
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
| QA-17 | **P2** | A11y | home (phones) | Phone accordion keeps `role=tablist/tab`, but `js/main.js` `place()` moves the `tabpanel` inside the tablist (axe `aria-required-children`, mobile 96). | **Open**: needs an accordion semantics refactor (buttons with `aria-expanded`, panel as region). Recommended, not applied: touches `aria-selected` state used by CSS/JS. |
| QA-18 | P2 | Visual | home, desktop ≥1024 | Vertical "SCROLL" cue overlaps the right edge of the "Make an enquiry" hero button (measured at 1440: both end at x=1365). Existed before the QA changes. | **Open: design decision** (move cue, or hide where it collides). |
| QA-19 | P3 | Code | home | 11 lazy-loaded images created in JS have no width/height (DevTools issue). | Open. |
| QA-20 | P3 | SEO | all | No canonical, Open Graph or sitemap. `article.php` has a static "Article" title (JS-driven). | Open: add for production (see 9). |
| QA-21 | P3 | Repo hygiene | repo | 61 `.playwright-mcp/` screenshots, `ctmp.html`, `scripts/`, `qa/` are in the project; some are web-reachable. | Open: exclude from the production upload. |
| QA-22 | P3 | Code | home | `js/config.js` still holds Kuwait data (service centres, socials). Rendered only where data hooks exist; none are on the current pages. | Open: confirm and clean. |

## 6. Security findings

- Confirmed and fixed: QA-01, QA-02. Fixed, not verified: QA-03. Open: QA-04.
- No `eval`, `new Function`, `document.write`, or `javascript:` URLs. `innerHTML` is used in 21 places in `js/` with static config/content data; URL parameters (`vehicle`, `id`, `k`, `m`, `v`) are only used to look up known entries, not inserted as HTML.
- No `http://` resources; the only external embed is the Google Map iframe (third-party cookies). External links use `rel="noopener"`.
- `npm audit --omit=dev`: 0 vulnerabilities. `composer audit`: clean after upgrade.
- No secrets in tracked files (`.env` is git-ignored). The SMTP key was pasted into a chat session, so **rotate it**.
- Response headers (CSP, HSTS, etc.) could not be verified on this machine (QA-03). No CSP is proposed until inline scripts are reduced.

## 7. Responsive and visual findings

No horizontal overflow on any page at any of the 12 tested widths. Mobile menu opens/closes correctly at 390px (aria-expanded toggles, 15 links, no overflow). Open: QA-18.

#### Contrast findings (flag only, colors unchanged)

| Route | Element / selector | Foreground | Background | Measured | Required | Suggested alternative |
| --- | --- | --- | --- | --- | --- | --- |
| /about.php | `section.stmt p.stmt__t span.sw` (56 nodes) | #2f2f30 (text at opacity .16) | #0b0b0c | 1.47:1 | 3:1 (large text) | Scroll-scrub reveal start state; start at a higher opacity (about .45) or rely on the final state. Flagged: design decision. |

## 8. Fixes implemented

Files modified: `send-mail.php`, `composer.json`, `composer.lock`, `.htaccess`, `index.php`, `contact.php`, `compare.php`, `404.php`, `destinator.php`, `l200.php`, `outlander.php`, `pajero-sport.php`, `xpander.php`, `includes/header.php`, `includes/footer.php`, `css/styles.css`, `css/inner.css`, `js/main.js`, `js/inner.js`.
Re-run after the changes: `html-validate` (only style rules remain: tel non-breaking space 149, inline style 106, `div role=region` 12, trailing whitespace 6), rendered heading outline on 21 pages (clean), Lighthouse on home desktop (100/100), l200 desktop (100/100), `composer audit`, real SMTP send (200), validation paths (422), interaction tests. Not re-run: Lighthouse on home mobile after QA-16 and QA-11, and on every other page.

## 9. Remaining issues, limitations and production requirements

Open: QA-04, 17, 18, 19, 20, 21, 22. Backend delivery (inbox placement, SPF/DKIM/DMARC) is unverified; three test emails were sent to the developer's own mailbox.

**Production changes (go-live checklist):** see the chat summary that accompanies this report; it is the authoritative list (indexing removal, secret relocation and rotation, recipient and sender, server modules/HTTPS, anti-spam, SEO tags, upload hygiene).

## 10. Final QA verdict

**PASS WITH WARNINGS.** No P0 issue was found; the P1 (exposed `.env` on non-Apache servers) is fixed and verified on Apache. Home, model, compare, vehicles and contact pages score 96-100 for accessibility and 100 for best practices (contact 77 from the third-party map), with no console errors on the home page, no overflow at 12 widths and working forms/menu/popup. Cross-browser, the W3C Nu validator, throttled performance and header verification could not be done, so those criteria are NOT TESTED rather than passed.
