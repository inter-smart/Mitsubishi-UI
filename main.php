<?php
/* Application shell (handbook ch. 05): doctype, <head>, opening <body>, shared header.
   A page sets $title, $desc, $active (and optionally $hdr, $bodyClass, $preload, $pageScripts, $home) before including this file. */
$home = !empty($home);
$title = $title ?? 'Mitsubishi Motors Libya';
$desc = $desc ?? '';
$active = $active ?? '';
$hdr = $hdr ?? 'dark';
$bodyClass = $bodyClass ?? '';
$preload = $preload ?? '';
$pageScripts = $pageScripts ?? [];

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
  <title><?= htmlspecialchars($title, ENT_COMPAT | ENT_SUBSTITUTE) ?></title>
  <meta name="description" content="<?= htmlspecialchars($desc, ENT_COMPAT | ENT_SUBSTITUTE) ?>">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#0b0b0c">
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
<?php if ($home) : ?>
  <script>document.documentElement.classList.add('js');if(matchMedia('(min-width: 1024px) and (min-height: 600px)').matches)document.documentElement.classList.add('snap');</script>
<?php else : ?>
  <script>document.documentElement.classList.add('js','ip');</script>
<?php endif; ?>
  <link rel="preload" href="assets/fonts/barlow-condensed-600.woff2" as="font" type="font/woff2" crossorigin>
<?php if ($preload !== '') : ?>
  <link rel="preload" href="<?= htmlspecialchars($preload, ENT_COMPAT) ?>" as="image">
<?php endif; ?>
  <link rel="stylesheet" href="<?= asset('css/styles.css') ?>">
<?php if (!$home) : ?>
  <link rel="stylesheet" href="<?= asset('css/inner.css') ?>">
<?php endif; ?>
</head>
<body<?= $home ? '' : ' class="inner' . ($bodyClass !== '' ? ' ' . htmlspecialchars($bodyClass, ENT_COMPAT) : '') . '" data-header="' . htmlspecialchars($hdr, ENT_COMPAT) . '"' ?>>
<?php include __DIR__ . '/includes/header.php'; ?>
