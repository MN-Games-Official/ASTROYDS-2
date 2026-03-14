<?php
$title = "About Us";
$description = "Learn more about Astroyds and our mission to move humanity forward.";
require 'partials/header.php';
?>

<section class="py-24 px-6 md:px-12 bg-white dark:bg-[#0a0a0a]">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="font-serif text-5xl md:text-7xl font-bold mb-8">About Astroyds</h1>
        <p class="text-xl md:text-3xl font-light text-gray-600 dark:text-gray-400 leading-relaxed mb-16">
            Building the future, so you don't have to.
        </p>
    </div>

    <div class="max-w-4xl mx-auto prose dark:prose-invert prose-lg">
        <!-- DRAFT COPY -->
        <p>Astroyds is a visionary parent-brand founded on a singular premise: to solve the complex problems of tomorrow so that humanity can focus on what matters today.</p>

        <h2 class="font-serif text-3xl mt-12 mb-6">Our Mission</h2>
        <p>Moving humanity forward for a better future. Through our subsidiaries—IDLE, RIFT, and BulletPROOF—we build uncompromising solutions that range from passive infrastructure to active security. We believe in design that is both minimal and powerful, much like our ethos.</p>

        <h2 class="font-serif text-3xl mt-12 mb-6">Our Vision</h2>
        <p>A future where technology is seamless, secure, and built with profound care for the human experience. We lead with confidence, visionary thinking, and a touch of poetry.</p>

        <div class="mt-16 p-8 bg-gray-50 dark:bg-gray-800 rounded-lg text-center">
            <h3 class="font-serif text-2xl mb-4">Join us in shaping the future.</h3>
            <a href="/contact.php" class="inline-block bg-black dark:bg-white text-white dark:text-black px-8 py-3 font-semibold rounded hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors">Contact Us</a>
        </div>
    </div>
</section>

<?php require 'partials/footer.php'; ?>
