# Mitsubishi Motors Kuwait: website redesign

A premium, responsive, single-page homepage with a cinematic hero film and an interactive vehicle showcase in which the
wheels roll as the car drives in. Static HTML/CSS/JS (GSAP + ScrollTrigger), no build step.

## Run it

```bash
npm install        # optional: only needed to refresh vendor files (gsap + fonts are already copied into /assets/vendor and /assets/fonts)
npm start          # php -S localhost:8080 (needs PHP on PATH) -> http://localhost:8080/index.php
```

Any static host works (the site is plain files). The local server adds HTTP range support so the hero video can seek.

## Structure

```
*.php pages             plain HTML: `<?php include "main.php"; ?>`, the page's own title/description/css, `<body>`, `<?php include "includes/header.php"; ?>`, one #pageWrapper, `<?php include "includes/footer.php"; ?>`. No PHP variables, conditions or functions. Every page (home included) uses the same header.php and footer.php; each page lists its own scripts between footer.php and footer-end.php; the active menu item is `<body data-active="...">`
main.php                shared <head> lines (doctype, meta, icon, font preload, app css)
includes/               header.php, footer.php, footer-end.php, sprite.php (shared markup); form-guard.php, mail-template.php (used by send-mail.php)
scripts/live-convert.js, scripts/live-templates/main.php   `npm run build:live` turns the above into the live PHP (variables, $home conditions, asset() versions, CSP nonce, form token, canonical/OG) automatically
index.php               home page content (13 sections, in order)
assets/sass/           SASS source (handbook ch. 08): app.sass, pages.sass, layers 0-abstracts ... 5-pages
assets/css/            compiled CSS: app.min.css + page-<family>.min.css (generated, committed)
assets/js/config.js    EDIT ME: phone, WhatsApp, service centres, hours, address, socials, enquiry destination
assets/js/data.js      the 9 showcase vehicles: specs, image, wheel geometry
assets/js/main.js      showcase, GSAP motion system, nav, fleet selector, form, teardown
assets/cars/*.webp      transparent vehicle cutouts (+ wheel geometry in data.js)
assets/img, assets/video, assets/fonts, assets/icons
assets/vendor/             gsap.min.js, ScrollTrigger.min.js
scripts/vendor.js       copies vendor files out of node_modules
robots.txt              blocks crawlers until go-live (remove with the noindex meta in main.php)
```

## Page order

Header, cinematic hero, trust strip, **interactive car showcase**, featured vehicle + specifications (editorial, syncs to the
showcase), About, Why us (USPs), Fleet (interactive selector), Genuine parts, Media/news/offers, Contact + enquiry form,
Footer, floating WhatsApp / Call / Enquire controls (a bottom bar at tablet and mobile widths so it never covers content).

## Design system

| | |
|---|---|
| Colour | ink `#0b0b0c`, graphite `#141416`, paper `#eeede9`, Mitsubishi red `#ed0000` (with AA-safe `#c40000` on light and `#ff4545` on dark for small text) |
| Type | Headings: Avant Garde Gothic Condensed Demi, falling back to **Barlow Condensed 600** (see "Fonts"). Text: Barlow |
| Space | 8px base; fluid gutter `--pad` (20 to 72px); section rhythm `--sec` (88 to 176px) |
| Lines | 1px hairlines; no shadows, rounded boxes or decorative gradients (the only gradient is the hero legibility scrim) |
| Motion | one easing language (power3/power4 out), opacity+transform reveals, masked image reveals, controlled horizontal movement |
| Breakpoints | 1440+ desktop, 1024 to 1439 laptop, 768 to 1023 tablet, 320 to 767 mobile |

## The vehicle showcase

* 9 vehicles, large transparent cutouts, name + intro, key specs, **Explore details** (jumps to the featured section, which
  updates to the same model) and **Enquire now** (pre-selects the vehicle in the form).
* Horizontally scrollable thumbnail strip with an active state; arrows, keyboard (arrow keys on the stage and thumbs) and
  swipe. Swipe uses `touch-action: pan-y`, so vertical page scroll is never hijacked.
* Controlled auto-rotation (7s): pauses on hover/focus, off-screen and in a hidden tab; has a Pause/Play button; stops for good
  once the visitor navigates manually; off by default for `prefers-reduced-motion`.
* **Rolling wheels.** Each cutout is a flat side-view image, so there are no separate wheel assets. The wheel is cut from
  the same image as a circular disc and rotated independently about its measured centre. Rotation is driven by the car's
  travel (angle = distance / radius), so the wheels roll correctly as the car drives in and out and settle when it stops.
  Hub centres (front and rear separately) were located by a rotational-symmetry search and checked against the logo caps, then verified by rotating each disc and confirming the hub stays put. **Limitation:** the shading/highlights baked into the disc
  rotate with it, which looks right at this scale but is an approximation of a true 3D wheel.

## Content and verification

All text, prices, specs, contacts and links come from https://www.mitsubishi-motors.com.kw/en (and the trim listing at
https://dev18.intersmarthosting.in/mitsubishi/vehicle/ for the L200). Nothing technical was invented. Where a model page
lists no usable figure, the site shows fewer specs rather than guessing. Please confirm these with the client:

* **Price conflicts on the source site.** The homepage selector lists Outlander "From KWD 7,999" but the Outlander page's
  lowest trim is KWD 9,000; it lists Eclipse Cross "From KWD 7,349" but the model page shows a Base Line from KWD 5,999. The build uses
  the homepage selector prices. Edit `price` in `assets/js/data.js` once confirmed.
* **No public enquiry e-mail** and **no dated news items** exist on the source. The Media section therefore links the real
  items that do exist (Sales Offers, Press Releases, Brand/Philosophy, Heritage, mobile app) and invents no articles.
* "100+ years" and the 1982 / 2009 / 2013 milestones come from the source Philosophy page. "Al Mulla service garages" and the
  manufacturer's warranty on genuine parts come from the source Parts page.

## Enquiry form and integrations (`assets/js/config.js`)

Fields: name, phone, email, vehicle, message, consent. Validation is inline (`aria-invalid`, `role=alert`) with a polite
live status region. Destination, in priority order:

1. `enquiry.endpoint`: JSON `POST` to your CRM / form service / WordPress REST route (the reference site is WordPress with
   Contact Form 7, so a CF7 or custom REST route fits).
2. `enquiry.email` / `enquiry.fleetEmail`: opens a pre-filled `mailto:`.
3. Neither set (current state): opens WhatsApp with the enquiry pre-filled to +965 2205 5888.

The header call button, the Contact section and the WhatsApp links (including the form's WhatsApp fallback) now use the Libya office: `phone`, `whatsapp` and `address` in `config.js`. The Libya page lists no WhatsApp number, so `whatsapp.number` is set to the first Libya mobile (+218 918 804 961); confirm it is WhatsApp-enabled. The Kuwait showroom hours and service centres were removed from the Contact section (`hours` and `serviceCentres` remain in the config, unused); the Parts section still shows the Kuwait parts number.

Phone numbers, WhatsApp number, service-centre lines, hours, address, and social links are all read from `config.js`. The footer's two offices (Libya and Dubai) come from `footerOffices` in the same file, copied from https://middleeastgrp.com/mitsubishi-libya-automotives-vehicle/.

## Assets: what could not be used, and why

* **Hero film.** The supplied 21e9a61d….mp4 is a Porsche 911 interface recording, not Mitsubishi footage, so it was not used.
  The hero now uses `1102.mp4` (Mitsubishi L200 film, 1920x1080, 87s, 110 MB, in `assets/video/`). It has subtitles burned into the bottom ~10%,
  which are cropped out by scaling the film from its top edge (`.hero__media` in the CSS). It is streamed on desktop (1024px and up) only;
  phones, tablets, Save-Data and reduced-motion visitors get the poster still (`assets/img/l200-ext.webp`).
* **`logo.svg` (supplied)** reads "Mitsubishi Motors **Libya**". The site uses the official Kuwait/Global logo
  (`assets/img/logo-kw.svg`). Both supplied files are untouched in the project root and can be deleted.
* **Vehicle images and details (Choose your Mitsubishi).** The whole showcase now uses the supplied `New folder (2)` set: Destinator M Line and P Line, L200 2WD GL, L200 4WD GL, L200 GL Single Cabin, L200 GLS Petrol, L200 GLX Diesel, Outlander Sport H Line and M Line. Images were cut out with transparency (white-background files flood-filled) and resized to WebP. The only details shown are those readable from the file names (model, trim, drivetrain, fuel, body); no prices or technical specs were supplied, so every card says Price upon enquiry. Notes: (1) three supplied files, `L200 4WD GL Diesel Double Cabin`, `L200 4WD GL Petrol Double Cabin` and `L200 Sportero Diesel Double Cabin`, are byte-identical, so only one slide (`L200 4WD GL`, fuel not stated) is used; (2) by the file names `Destinator P Line` looks like an Xpander and `Outlander Sport M Line` looks like an XForce, and they are labelled as named; (3) the 4WD GL (800px) and GLS (811px) sources are low resolution and were upscaled. The old Kuwait model images and specs were removed.
* **Fonts.** *Avant Garde Gothic Condensed Demi* is a licensed commercial font and was not available. Headings use Barlow
  Condensed 600 (open licence) as the closest free match. To switch, add the licensed webfont and an `@font-face` (the
  `@font-face` rules are in `assets/sass/1-base/_fonts.sass`); it is already first in the `--display` stack.
* **Stock photography** was not needed; every image is from the source site.
* **Not included:** Arabic/RTL, an online parts shop (per brief), the configure/finance/compare tools (link to the official site).

## Performance and QA

* Desktop streams the 110 MB hero film (range requests, so playback starts at once); mobile first load is about 1 MB. Re-encode the film to roughly 8 to 12 MB for production (`ffmpeg -i 1102.mp4 -vf scale=1920:-2 -c:v libx264 -crf 28 -preset slow -an -movflags +faststart hero.mp4`; `ffmpeg` was not available here), then point `data-src` on `#heroVideo` at it.
* Cars are WebP (about 50 to 100 KB each), lazy-loaded thumbnails, first car preloaded, others warmed when idle; video plays
  only while on screen and is skipped for `prefers-reduced-motion` and Save-Data.
* Verified in headless Chrome at 1440, 820 and 390 widths: no horizontal overflow, no console errors, menu / swipe /
  keyboard / forms / deep links behave. **axe-core (WCAG 2.1 A/AA + best-practice): 0 violations.**
* All GSAP/ScrollTrigger instances live in one `gsap.context`; DOM listeners share one `AbortController`;
  `MMK_destroy()` (also run on `pagehide`) leaves 0 tweens and 0 triggers.
* Not tested: real devices, Safari/Firefox, screen readers (NVDA/VoiceOver).

## Styling (SASS) and minified assets

The styles follow the handbook's SASS architecture (chapter 08): indented `.sass`, ITCSS layers, imports only through directory index files.

```
assets/sass/
  app.sass            shared bundle: @use of the five layer index files, in order
  pages.sass          page bundle: @use "5-pages/pages-dir"
  0-abstracts/        variables, functions, mixins, helpers (no CSS output)
  1-base/             fonts, global (design tokens as :root custom properties), reset, typography
  2-plugins/          none: GSAP ships no CSS
  3-modules/          buttons, forms, popup, hero, cta, motion, components (shared by 2+ pages)
  4-layouts/          layout, header, navigation (+ cars mega menu), footer (+ dock)
  5-pages/            one partial per page family: _homePage, _modelPage, _comparePage, ...
  _archive-unused.sass  NOT imported: rules from the old stylesheets that matched no page or script
```

* Page partials scope their rules with `:where(#pageWrapper.<name>Page)`, which adds no specificity, so a page can never
  out-rank a shared module by accident. Each wrapper carries a unique class (`l200Page`) and, for grouped pages, a family
  class (`modelPage`, `legalPage`, `mediaPage`). Rules that style `html`, `body`, the header or other elements outside the wrapper stay unscoped.
* Each page loads `assets/css/app.min.css` (shared, cached across pages) and one `assets/css/page-<family>.min.css`, chosen by
  `$cssBundle` at the top of the page file. `pages.min.css` (all page partials in one file, the handbook's `pages.css`) is built too but not linked.
* `npm run build` compiles the SASS (Dart Sass through `npx`, no project dependency) and minifies the scripts with esbuild. Run it after
  editing anything in `assets/sass` or `assets/js/{main,inner,data,megacar,enquire,trail}.js`, and commit the regenerated `.min` files
  (`npm run build:css` / `npm run build:js` do one half). A new page needs a partial in `5-pages`, an entry in `5-pages/_pages-dir.sass`
  and in `PAGES` in `scripts/build-css.js`.
* `assets/js/config.js` is intentionally not minified (it is the file clients edit).
* There is no `lang.sass` (single-language site, no RTL).

## Production build (live/)

`npm run build && npm run build:live` writes `live/`: the folder to upload to the web root (indexing on, errors hidden, dev files removed). The manual server steps are in `LIVE-DEPLOY.md`.

## Inner pages

The inner pages are hand-maintained .php files. Styles: `assets/sass/5-pages/`; behaviour: `assets/js/inner.js`. Page copy lives in each page file; the shared header and footer live in `includes/`. Brochure PDF links go in `assets/js/config.js` (`brochures`). Anything unconfirmed is shown as "On request".
