# Going live: Mitsubishi Motors Libya

`live/` is the production build. Create or refresh it with `npm run build && npm run build:live` (generated, not committed).
Upload the **contents** of `live/` to the domain's web root. Nothing else from the project goes on the server.

## What the live build changes (compared with the development tree)

| Area | Development | Live |
| --- | --- | --- |
| Search engines | `noindex, nofollow` meta, `X-Robots-Tag`, `Disallow: /` | all three removed; robots allows crawling; `robots.txt` and `sitemap.xml` are plain files with the Sitemap line (built for the live domain; they need no server rewrite) |
| PHP errors | shown | never shown (`display_errors` off in `main.php` and `send-mail.php`; they go to the server error log) |
| 404 page | relative URLs | root-relative (`<base href="/">`) so it is styled at any URL depth; `.htaccess` sends 404s to it |
| `.htaccess` | dev rules | security headers, gzip, 1-year caching, secrets/`includes`/`php-vendor` blocked, HTTPS redirect ready (commented) |
| Files | whole project | pages, `includes/`, compiled CSS, minified JS (+ `config.js`), media, `vendor/`, `php-vendor/` (PHPMailer) only. No `qa/`, `scripts/`, `assets/sass`, `assets/_originals`, readable JS sources, `.env`, `node_modules` |

## You still have to do (in this order)

### 1. Decide / confirm first
- [ ] **Domain and www/non-www choice.** The live build assumes the site sits in the domain root. For a sub-folder, edit `ErrorDocument` in `.htaccess` and remove the `$baseHref` line in `404.php`.
- [ ] **Indexing is ON in `live/`.** Only upload when you are ready for search engines to see it.
- [ ] **Two very large files** ship in `assets/`: `video/hero.mp4` (34.7 MB) and `brochures/l200-brochure.pdf` (32.8 MB). Check the host's upload/bandwidth limits. Compressing the hero video (about 4 to 6 MB is realistic) is the single biggest remaining speed win; it was not changed because it alters the media.
- [ ] **Content sign-off** (the pages (phone, WhatsApp and address are written directly in the HTML)): the WhatsApp number is still an assumption in the code comment, phone numbers, office addresses, social links, brochure PDFs (only L200 and Outlander exist), values shown as "On request", and the four legal pages (client/legal review). The Google Map on the contact page sets third-party cookies, so the Privacy Policy should say so.

### 2. Hosting requirements
- [ ] **Clean URLs (no `.php`).** Apache does this through `.htaccess`. **On Nginx add this to the `server` block** (301 from the old `.php` URL, then serve the extensionless one; `send-mail.php` and `404.php` stay as they are):
  ```nginx
  location ~ ^/(?!index\.php$|send-mail\.php$|404\.php$)(.+)\.php$ { if ($request_method = GET) { return 301 /$1$is_args$args; } include fastcgi_params; fastcgi_pass <php-fpm>; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; }
  location / { try_files $uri $uri/ $uri.php$is_args$args; }
  ```
  (Keep your existing `fastcgi_pass` line/socket; this only adds the redirect and the `try_files` fallback.) After deploying, re-submit `sitemap.xml` in Search Console: it now lists the extensionless URLs.
- [ ] Apache with `AllowOverride All` and modules `mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires`. **On Nginx the `.htaccess` is ignored**: you must add the equivalents (deny `/.env*`, `composer.*`, `/php-vendor`, `/includes`; `error_page 404 /404.php`; the security headers; gzip; long cache for css/js/images/fonts/video).
- [ ] PHP 8.0 or newer with `openssl`, `mbstring`, `json`. Outbound port **587** must be open (SMTP to Brevo). PHP must be able to write to the system temp folder (the form rate limiter uses it).
- [ ] Upload `live/` contents. Typical permissions: folders 755, files 644.

### 3. Secrets (never inside the web root)
- [ ] Copy `.env.mitsubishi.example` (project root) to **`.env.mitsubishi` one folder above the web root** (next to `public_html`), permissions 600, and fill in:
  - `MAIL_USERNAME` / `MAIL_PASSWORD`: a **new** Brevo SMTP key for production. **Rotate the development key**: it was pasted into a chat during development.
  - `MAIL_FROM_ADDRESS`: a sender validated in Brevo.
  - `MAIL_TO`: the **client's** enquiry mailbox (development points at a developer mailbox).
  - `SITE_URL`: `https://mitsubishi-libya.middleeastgrp.com` (no trailing slash). This switches on canonical and Open Graph tags (the live `robots.txt` and `sitemap.xml` are already static files for the domain; rebuild with `SITE_URL=... npm run build:live` if the domain changes).
- [ ] If the host cannot place files above the web root: put the file in the web root as `.env` (Apache then blocks it with 403; verify that) or set the `MMK_ENV_FILE` environment variable to its path.

### 4. HTTPS and DNS
- [ ] Install the SSL certificate, then **uncomment the 3 HTTPS-redirect lines in `.htaccess`**. HSTS is already on in the live `.htaccess` (ignored over HTTP). Do not enable them behind Cloudflare "Flexible" SSL (redirect loop).
- [ ] Point the domain's DNS at the host and set up the www/non-www redirect. Coordinate any MX/SPF/DKIM/DMARC change with the domain owner; do not change them as a side effect of the deploy.

### 5. Email deliverability (Brevo)
- [ ] Authenticate the sender domain in Brevo; add the SPF include (keep a single SPF record), DKIM and a DMARC record.
- [ ] Submit every form once on the live site (home, contact, parts, fleet, the Enquire popup). Check inbox **and spam**, the `Reply-To` (visitor) and the subject. Watch the Brevo daily quota.
- [ ] **Rate limit behind a proxy:** ask the host whether `REMOTE_ADDR` is the real visitor IP. If a proxy/CDN is in front, set `TRUSTED_PROXIES` (its IPs) in `.env.mitsubishi`. A Content-Security-Policy is sent from `main.php` (allows only the site and the Google Map; if you add a new third-party script, font or embed, add its host there).
- [ ] Optional hardening: add a CAPTCHA if spam appears (the form already has a signed token, honeypot and a per-IP rate limit of 5 per 10 minutes).

### 6. Verify on the live domain
- [ ] `curl -I https://your-domain/` shows `Content-Encoding: gzip`, the security headers and **no** `X-Robots-Tag`; `/.env`, `/composer.json` return 403/404, `/includes/` and `/php-vendor/` return 404.
- [ ] `/robots.txt` shows `Allow: /` and the `Sitemap:` line; `/sitemap.xml` lists the pages; the page source has a canonical tag.
- [ ] A made-up nested URL such as `/a/b/c` shows the styled 404 page.
- [ ] Run Lighthouse on production (mobile) and a real phone. **Not yet tested anywhere:** Firefox, Safari, Edge, real devices, screen readers, the W3C Nu validator, header/compression behaviour (the local Apache has those modules off).
- [ ] Submit `https://your-domain/sitemap.xml` in Google Search Console and Bing Webmaster Tools.

### 7. Ongoing
- [ ] Backups and uptime monitoring; find where the server's PHP error log is.
- [ ] Redeploy: `npm run build && npm run build:live`, then upload the changed files. CSS/JS cache-busting (`?v=`) is automatic.
