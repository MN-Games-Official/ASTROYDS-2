<?php
require_once __DIR__ . '/config.php';

function generateSitemap() {
    $baseUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'astroyds.com');
    $pages = [
        '/',
        '/about.php',
        '/contact.php',
        '/safety.php',
        '/privacy.php',
        '/terms.php',
        '/companies/',
        '/companies/idle.php',
        '/companies/rift.php',
        '/companies/bulletproof.php',
        '/research/',
        '/research/paper-sample.php',
        '/blog/',
        '/blog/posts/sample-post-1.php',
        '/blog/posts/sample-post-2.php',
        '/blog/posts/sample-post-3.php'
    ];

    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

    foreach ($pages as $page) {
        $url = $xml->addChild('url');
        $url->addChild('loc', htmlspecialchars($baseUrl . $page));
        // Add lastmod, changefreq, priority as needed
        $url->addChild('lastmod', date('Y-m-d'));
        if ($page === '/') {
            $url->addChild('priority', '1.0');
        } else {
             $url->addChild('priority', '0.8');
        }
    }

    return $xml->asXML();
}
