<?php
// Served at /sitemap.xml (see .htaccess). Lists every public page with its absolute URL.
require __DIR__ . '/includes/init.php';
header('Content-Type: application/xml; charset=utf-8');

$paths = ['', 'recipes/', 'about/', 'contact/', 'privacy-policy/', 'terms/', 'disclaimer/'];
foreach ($RECIPES as $r) {
    $paths[] = 'recipes/' . $r['slug'] . '/';
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($paths as $p) {
    $file = ROOT . '/' . ($p === '' ? 'index' : rtrim($p, '/')) . '.php';
    $lastmod = is_file($file) ? date('Y-m-d', filemtime($file)) : date('Y-m-d');
    echo '  <url><loc>' . e(abs_url($p)) . '</loc><lastmod>' . $lastmod . '</lastmod></url>' . "\n";
}
echo '</urlset>' . "\n";
