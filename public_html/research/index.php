<?php
$title = "Research";
$description = "Astroyds Research Lab and Whitepapers.";
require '../partials/header.php';
?>

<section class="py-24 px-6 md:px-12 bg-white dark:bg-[#0a0a0a]">
    <div class="max-w-5xl mx-auto">
        <h1 class="font-serif text-5xl md:text-7xl font-bold mb-8 text-center text-black dark:text-white">Research & Publications</h1>
        <p class="text-xl md:text-3xl font-light text-center text-gray-600 dark:text-gray-400 leading-relaxed mb-20">
            Exploring the bleeding edge of science, technology, and human progress.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Sample Paper -->
            <a href="/research/paper-sample.php" class="block p-8 border border-gray-200 dark:border-gray-800 rounded-lg hover:shadow-xl transition-shadow bg-gray-50 dark:bg-gray-900 group">
                <div class="text-sm font-semibold text-blue-600 mb-2 uppercase tracking-wide">Whitepaper</div>
                <h3 class="font-serif font-bold text-3xl mb-4 group-hover:text-blue-600 transition-colors">Quantum Entropy in Passive Systems</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6 text-lg leading-relaxed">
                    An exploration into how IDLE uses stochastic thermal models to generate passive energy gradients in zero-emission architecture.
                </p>
                <span class="text-black dark:text-white font-semibold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Read Paper <span aria-hidden="true">&rarr;</span></span>
            </a>

            <!-- Placeholder for future papers -->
            <div class="block p-8 border border-gray-200 dark:border-gray-800 rounded-lg bg-gray-50 dark:bg-gray-900 opacity-60">
                <div class="text-sm font-semibold text-gray-500 mb-2 uppercase tracking-wide">Upcoming Study</div>
                <h3 class="font-serif font-bold text-3xl mb-4 text-gray-800 dark:text-gray-300">Materials for Orbital Corridors</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6 text-lg leading-relaxed">
                    Forthcoming research from RIFT on tensile strength scaling in vacuum environments.
                </p>
                <span class="text-gray-500 font-semibold italic">Expected Q3 <?= date('Y') ?></span>
            </div>
        </div>
    </div>
</section>

<?php require '../partials/footer.php'; ?>
