<?php
// Served at /robots.txt (see .htaccess).
require __DIR__ . '/includes/init.php';
header('Content-Type: text/plain; charset=utf-8');
?>
User-agent: *
Allow: /
Disallow: <?= url('api/') ?>

Disallow: <?= url('storage/') ?>


Sitemap: <?= abs_url('sitemap.xml') ?>

