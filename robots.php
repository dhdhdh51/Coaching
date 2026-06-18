<?php
/** robots.php - dynamically generated robots.txt. */
require_once __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');
?>
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /uploads/files/
Disallow: /config.php
Disallow: /functions.php

Sitemap: <?= url('sitemap.php') . "\n" ?>
