<?php
require_once __DIR__ . '/../src/php/config.php';
require_once __DIR__ . '/../src/php/headers.php';
require_once __DIR__ . '/../src/php/template_helpers.php';

setSecurityHeaders();

$pageTitle = isset($title) ? e($title) . " | Astroyds" : "Astroyds | Moving humanity forward for a better future.";
$pageDesc = isset($description) ? e($description) : "Building the future, so you don't have to.";
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <meta name="description" content="<?= $pageDesc ?>">

    <?php include 'meta.php'; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              serif: ['"Times New Roman"', 'Georgia', 'serif'],
              sans: ['Inter', 'system-ui', 'sans-serif'],
            }
          }
        }
      }
    </script>

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #fafafa; color: #111; }
        h1, h2, h3, h4, h5, h6 { font-family: '"Times New Roman"', Georgia, serif; }
        .dark body { background: #111; color: #fafafa; }
    </style>

    <link rel="stylesheet" href="/assets/css/main.css">

    <?php if (CLARITY_ID): ?>
    <script>
        window.CLARITY_ID = "<?= e(CLARITY_ID) ?>";
    </script>
    <?php endif; ?>
</head>
<body class="antialiased min-h-screen flex flex-col transition-colors duration-300">
    <a href="#main-content" class="sr-only focus:not-sr-only">Skip to main content</a>

    <header class="w-full py-4 px-6 md:px-12 flex items-center justify-between border-b border-gray-200 dark:border-gray-800">
        <a href="/" class="flex items-center gap-2">
            <img src="/assets/svg/logo-mono.svg" alt="Astroyds Logo" class="h-8 w-auto">
            <span class="font-serif font-bold text-xl tracking-wide">Astroyds</span>
        </a>
        <nav class="hidden md:flex gap-6">
            <a href="/about.php" class="hover:text-blue-600 transition">About</a>
            <a href="/companies/" class="hover:text-blue-600 transition">Companies</a>
            <a href="/research/" class="hover:text-blue-600 transition">Research</a>
            <a href="/blog/" class="hover:text-blue-600 transition">Blog</a>
            <a href="/contact.php" class="hover:text-blue-600 transition">Contact</a>
        </nav>
    </header>

    <main id="main-content" class="flex-grow">