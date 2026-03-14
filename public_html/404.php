<?php
http_response_code(404);
$title = "404 Not Found";
$description = "The page you are looking for could not be found.";
require 'partials/header.php';
?>

<section class="py-32 px-6 md:px-12 flex items-center justify-center min-h-[70vh] bg-white dark:bg-[#0a0a0a]">
    <div class="text-center max-w-2xl mx-auto">
        <h1 class="font-serif text-8xl md:text-9xl font-bold mb-8 text-gray-200 dark:text-gray-800">404</h1>
        <h2 class="font-serif text-3xl md:text-4xl font-bold mb-6 text-black dark:text-white">Page Not Found</h2>
        <p class="text-xl text-gray-600 dark:text-gray-400 mb-12">
            The page you are looking for does not exist, has been removed, or is temporarily unavailable.
        </p>
        <a href="/" class="inline-block bg-black dark:bg-white text-white dark:text-black px-8 py-4 font-semibold rounded hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors">
            Return Home
        </a>
    </div>
</section>

<?php require 'partials/footer.php'; ?>
