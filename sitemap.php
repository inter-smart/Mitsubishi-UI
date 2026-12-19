<?php
/* XML sitemap for go-live. Needs SITE_URL in .env (e.g. https://www.example.com); until then it answers 404.
   After launch: add "Sitemap: <SITE_URL>/sitemap.php" to robots.txt (or rewrite it to /sitemap.xml). */
declare(strict_types=1);
require __DIR__ . '/includes/form-guard.php';

$base = rtrim(mmk_env()['SITE_URL'] ?? '', '/');
if ($base === '') {
    http_response_code(404);
    exit;
}
$pages = ['index', 'about', 'vehicles', 'destinator', 'l200', 'outlander', 'outlander-sport', 'xpander', 'pajero-sport', 'montero-sport', 'parts', 'fleet', 'compare', 'media', 'blog', 'contact', 'brochures',
    'privacy-policy', 'terms-and-conditions', 'data-protection', 'legal-disclaimer'];
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $p) {
    $loc = $base . ($p === 'index' ? '/' : '/' . $p);
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc><lastmod>' . date('Y-m-d', (int) filemtime(__DIR__ . '/' . $p . '.php')) . "</lastmod></url>\n";
}
echo '</urlset>' . "\n";
