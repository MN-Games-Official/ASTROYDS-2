<?php
// Load environment variables (basic implementation without Composer)
function loadEnv($path) {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Try to load .env from root, then public_html (since the agent instructions said we can have it either place)
$envPathRoot = dirname(__DIR__, 3) . '/.env';
$envPathPublic = dirname(__DIR__, 2) . '/.env';
if (file_exists($envPathPublic)) {
    loadEnv($envPathPublic);
} else if (file_exists($envPathRoot)) {
    loadEnv($envPathRoot);
}

// Fallbacks from config.example.php if not set in .env
defined('HERO_CONCEPT') || define('HERO_CONCEPT', $_ENV['HERO_CONCEPT'] ?? 'immersive');
defined('CLARITY_ID') || define('CLARITY_ID', $_ENV['CLARITY_ID'] ?? '');
defined('ADMIN_TOKEN') || define('ADMIN_TOKEN', $_ENV['ADMIN_TOKEN'] ?? 'default_insecure_token_change_me');
defined('CONTACT_STORAGE') || define('CONTACT_STORAGE', $_ENV['CONTACT_STORAGE'] ?? 'sqlite');
defined('DB_PATH') || define('DB_PATH', $_ENV['DB_PATH'] ?? dirname(__DIR__, 2) . '/data/submissions.sqlite');
