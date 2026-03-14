<?php
// Fallback router for PHP built-in server to handle 404s properly
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $fullPath = __DIR__ . $path;

    // Serve existing files (including index.php) directly
    if (file_exists($fullPath) && is_file($fullPath)) {
        return false;
    }

    // For directories, serve index.php if it exists
    if (is_dir($fullPath) && file_exists($fullPath . '/index.php')) {
        include $fullPath . '/index.php';
        return true;
    }

    // Serve 404 for anything else
    include __DIR__ . '/404.php';
    return true;
}
