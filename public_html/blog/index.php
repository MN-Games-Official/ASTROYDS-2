<?php
$title = "Astroyds Blog";
$description = "Read the latest news, updates, and thoughts from Astroyds.";
require '../partials/header.php';
?>

<section class="py-24 px-6 md:px-12 bg-gray-50 dark:bg-[#0a0a0a]">
    <div class="max-w-5xl mx-auto">
        <h1 class="font-serif text-5xl md:text-7xl font-bold mb-8 text-center text-black dark:text-white">The Log</h1>
        <p class="text-xl md:text-3xl font-light text-center text-gray-600 dark:text-gray-400 leading-relaxed mb-20">
            Thoughts, dispatches, and updates from the vanguard of progress.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Sample Post 1 -->
            <a href="/blog/posts/sample-post-1.php" class="flex flex-col bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-shadow group">
                <!-- DRAFT Placeholder Image -->
                <div class="h-48 bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-gray-400 font-serif italic">[ Blog Image ]</div>
                <div class="p-8 flex-1 flex flex-col">
                    <span class="text-sm font-semibold text-blue-600 uppercase tracking-wide mb-2">Company News</span>
                    <h2 class="font-serif font-bold text-2xl mb-4 text-black dark:text-white group-hover:text-blue-600 transition-colors">The Genesis of BulletPROOF</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 flex-1 text-base leading-relaxed">
                        Why physical and digital security are two sides of the same coin, and how we're merging them into a unified field of protection.
                    </p>
                    <span class="text-black dark:text-white font-semibold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Read Article <span aria-hidden="true">&rarr;</span></span>
                </div>
            </a>

            <!-- Sample Post 2 -->
            <a href="/blog/posts/sample-post-2.php" class="flex flex-col bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-shadow group">
                <!-- DRAFT Placeholder Image -->
                <div class="h-48 bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-gray-400 font-serif italic">[ Blog Image ]</div>
                <div class="p-8 flex-1 flex flex-col">
                    <span class="text-sm font-semibold text-blue-600 uppercase tracking-wide mb-2">Engineering</span>
                    <h2 class="font-serif font-bold text-2xl mb-4 text-black dark:text-white group-hover:text-blue-600 transition-colors">Bridging the Atmosphere</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 flex-1 text-base leading-relaxed">
                        RIFT's latest milestone in tensile composites pushes us closer to economically viable near-Earth orbits.
                    </p>
                    <span class="text-black dark:text-white font-semibold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Read Article <span aria-hidden="true">&rarr;</span></span>
                </div>
            </a>

            <!-- Sample Post 3 -->
            <a href="/blog/posts/sample-post-3.php" class="flex flex-col bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-800 hover:shadow-xl transition-shadow group">
                <!-- DRAFT Placeholder Image -->
                <div class="h-48 bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-gray-400 font-serif italic">[ Blog Image ]</div>
                <div class="p-8 flex-1 flex flex-col">
                    <span class="text-sm font-semibold text-blue-600 uppercase tracking-wide mb-2">Philosophy</span>
                    <h2 class="font-serif font-bold text-2xl mb-4 text-black dark:text-white group-hover:text-blue-600 transition-colors">The Architecture of Silence</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 flex-1 text-base leading-relaxed">
                        A meditation on IDLE's commitment to silent operation, and why progress shouldn't have to announce itself.
                    </p>
                    <span class="text-black dark:text-white font-semibold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Read Article <span aria-hidden="true">&rarr;</span></span>
                </div>
            </a>
        </div>
    </div>
</section>

<?php require '../partials/footer.php'; ?>
