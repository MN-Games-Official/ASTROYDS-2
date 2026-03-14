<?php
$title = "The Architecture of Silence";
$description = "Astroyds Blog: The Architecture of Silence.";
require '../../partials/header.php';
?>

<article class="py-24 px-6 md:px-12 bg-white dark:bg-[#0a0a0a]">
    <div class="max-w-3xl mx-auto prose dark:prose-invert prose-lg">
        <div class="mb-12">
            <span class="text-blue-600 font-bold uppercase tracking-widest text-sm mb-4 block">Philosophy</span>
            <h1 class="font-serif text-5xl md:text-7xl font-bold mb-6 leading-tight text-black dark:text-white">The Architecture of Silence</h1>
            <p class="text-xl text-gray-500 dark:text-gray-400 font-light italic">By The Astroyds Team</p>
            <p class="text-sm text-gray-400 mt-2">Published: <?= date('F d, Y', strtotime('-3 months')) ?></p>
        </div>

        <p>In an increasingly noisy world, silence is not merely the absence of sound; it is an active accomplishment, a deliberate design choice that speaks volumes about what a technology values.</p>

        <h2 class="font-serif text-3xl font-bold mt-12 mb-6 text-black dark:text-white">The Cost of Progress</h2>
        <p>The industrial era brought progress at a deafening volume. Factories roared, combustion engines thundered, and the mechanical heartbeat of cities became an inescapable hum. We accepted this cacophony as the price of advancement.</p>

        <h2 class="font-serif text-3xl font-bold mt-12 mb-6 text-black dark:text-white">IDLE's Commitment to Quiet</h2>
        <p>At IDLE, we reject the notion that progress must announce itself. Our commitment to passive systems and energy-efficient design is fundamentally a commitment to a quieter existence.</p>

        <p>When a system operates silently, it is not competing with human activity; it is supporting it invisibly. We believe that the highest form of technology is one that is felt in its results, not heard in its operation. This is the architecture of silence.</p>

        <div class="mt-16 pt-8 border-t border-gray-200 dark:border-gray-800 text-center">
            <p class="font-semibold text-gray-600 dark:text-gray-400 mb-4">Discover IDLE's quiet innovation.</p>
            <a href="/companies/idle.php" class="inline-block bg-black dark:bg-white text-white dark:text-black px-8 py-3 rounded hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors">Explore IDLE</a>
        </div>
    </div>
</article>

<?php require '../../partials/footer.php'; ?>
