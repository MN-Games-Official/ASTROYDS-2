<?php
require_once __DIR__ . '/src/php/sitemap_generator.php';

header('Content-Type: application/xml; charset=utf-8');
echo generateSitemap();
