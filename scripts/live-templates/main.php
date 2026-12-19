<?php
/* Application shell (handbook ch. 05): doctype, <head>, opening <body>, shared header.
   A page sets $title, $desc, $active (and optionally $hdr, $bodyClass, $preload, $pageScripts, $home) before including this file. */
$home = !empty($home);
/* Content-Security-Policy: only this site's own files, inline scripts only with this request's nonce, Google Maps as the one framed site. Sent from PHP so it applies on Apache and Nginx alike. */
$mmkNonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$mmkNonce'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; media-src 'self'; connect-src 'self'; frame-src https://www.google.com https://maps.google.com; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
$title = $title ?? 'Mitsubishi Motors Libya';
$desc = $desc ?? '';
$active = $active ?? '';
$hdr = $hdr ?? 'dark';
$bodyClass = $bodyClass ?? '';
$preload = $preload ?? '';
$cssBundle = $cssBundle ?? ''; // page stylesheet family: assets/css/page-<family>.min.css (compiled from assets/sass/5-pages)
$baseHref = $baseHref ?? ''; // set only by 404.php on the live site: root-relative URLs so styles load at any missing-URL depth
$preloadSrcset = $preloadSrcset ?? ''; // optional srcset so phones preload the small hero, not the 2000px one
$pageScripts = $pageScripts ?? [];

require_once __DIR__ . '/includes/form-guard.php';
$env = mmk_env();
/* SITE_URL (in .env, e.g. https://www.example.com) switches on canonical and Open Graph tags; left empty while the domain is undecided */
$siteUrl = rtrim($env['SITE_URL'] ?? '', '/');
$canonical = '';
if ($siteUrl !== '') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $page = basename($path, '.php'); // clean URLs: /about, but the old /about.php still resolves
    $canonical = $siteUrl . ($home ? '/' : '/' . $page) . ($page === 'article' ? '?' . http_build_query(array_intersect_key($_GET, ['id' => 1, 'k' => 1])) : '');
}

/* local css/js get the file's modified time as a version so browsers never keep a stale copy */
function asset(string $path): string
{
    $file = __DIR__ . '/' . $path;
    return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php if ($baseHref !== '') : ?>
  <base href="<?= htmlspecialchars($baseHref, ENT_COMPAT) ?>">
<?php endif; ?>
  <title><?= htmlspecialchars($title, ENT_COMPAT | ENT_SUBSTITUTE) ?></title>
  <meta name="description" content="<?= htmlspecialchars($desc, ENT_COMPAT | ENT_SUBSTITUTE) ?>">
  <meta name="mmk-endpoint" content="send-mail.php">
  <meta name="robots" content="noindex, nofollow">
  <meta name="mmk-form-token" content="<?= htmlspecialchars(mmk_token(mmk_secret($env)), ENT_COMPAT) ?>">
<?php if ($canonical !== '') : ?>
  <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_COMPAT) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Mitsubishi Motors Libya">
  <meta property="og:title" content="<?= htmlspecialchars($title, ENT_COMPAT | ENT_SUBSTITUTE) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($desc, ENT_COMPAT | ENT_SUBSTITUTE) ?>">
  <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_COMPAT) ?>">
<?php endif; ?>
  <meta name="theme-color" content="#0b0b0c">
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
<?php if ($home) : ?>
  <script nonce="<?= $mmkNonce ?>">document.documentElement.classList.add('js');if(matchMedia('(min-width: 1024px) and (min-height: 600px)').matches)document.documentElement.classList.add('snap');</script>
<?php else : ?>
  <script nonce="<?= $mmkNonce ?>">document.documentElement.classList.add('js','ip');</script>
<?php endif; ?>
  <link rel="preload" href="assets/fonts/barlow-condensed-600.woff2" as="font" type="font/woff2" crossorigin>
<?php if ($preload !== '') : ?>
  <link rel="preload" href="<?= htmlspecialchars($preload, ENT_COMPAT) ?>" as="image"<?= $preloadSrcset !== '' ? ' imagesrcset="' . htmlspecialchars($preloadSrcset, ENT_COMPAT) . '" imagesizes="100vw"' : '' ?>>
<?php endif; ?>
  <link rel="stylesheet" href="<?= asset('assets/css/app.min.css') ?>">
<?php if ($cssBundle !== '') : ?>
  <link rel="stylesheet" href="<?= asset('assets/css/page-' . $cssBundle . '.min.css') ?>">
<?php endif; ?>
</head>
<body<?= $home ? '' : ' class="inner' . ($bodyClass !== '' ? ' ' . htmlspecialchars($bodyClass, ENT_COMPAT) : '') . '" data-header="' . htmlspecialchars($hdr, ENT_COMPAT) . '"' ?>>
<?php include __DIR__ . '/includes/header.php'; ?>
