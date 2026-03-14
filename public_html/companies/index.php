<?php
$title = "Our Companies";
$description = "Astroyds companies: IDLE, RIFT, and BulletPROOF.";
require '../partials/header.php';
?>

<section class="py-24 px-6 md:px-12 bg-gray-50 dark:bg-[#0a0a0a]">
    <div class="max-w-5xl mx-auto text-center">
        <h1 class="font-serif text-5xl md:text-7xl font-bold mb-8">Companies</h1>
        <p class="text-xl md:text-3xl font-light text-gray-600 dark:text-gray-400 leading-relaxed mb-20">
            Pioneering organizations dedicated to innovation, safety, and progress.
        </p>

        <div class="space-y-16 text-left">
            <!-- IDLE -->
            <div class="bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col md:flex-row items-center">
                <div class="w-full md:w-1/2 p-8 md:p-16">
                    <h2 class="font-serif text-4xl font-bold mb-4">IDLE</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                        Innovating passive systems for active futures. IDLE focuses on self-sustaining architectures and energy-efficient designs that operate seamlessly in the background.
                    </p>
                    <a href="/companies/idle.php" class="text-blue-600 font-semibold text-lg hover:underline inline-flex items-center gap-2">Explore IDLE &rarr;</a>
                </div>
                <!-- DRAFT Placeholder Image -->
                <div class="w-full md:w-1/2 bg-gray-200 dark:bg-gray-800 h-64 md:h-full min-h-[300px] flex items-center justify-center">
                    <span class="text-gray-400 font-serif italic">[ IDLE Hero Image ]</span>
                </div>
            </div>

            <!-- RIFT -->
            <div class="bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col md:flex-row-reverse items-center">
                <div class="w-full md:w-1/2 p-8 md:p-16">
                    <h2 class="font-serif text-4xl font-bold mb-4">RIFT</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                        Bridging the gaps in modern infrastructure and space. RIFT develops advanced material science applications for extreme environments on Earth and beyond.
                    </p>
                    <a href="/companies/rift.php" class="text-blue-600 font-semibold text-lg hover:underline inline-flex items-center gap-2">Explore RIFT &rarr;</a>
                </div>
                <!-- DRAFT Placeholder Image -->
                <div class="w-full md:w-1/2 bg-gray-200 dark:bg-gray-800 h-64 md:h-full min-h-[300px] flex items-center justify-center">
                    <span class="text-gray-400 font-serif italic">[ RIFT Hero Image ]</span>
                </div>
            </div>

            <!-- BulletPROOF -->
            <div class="bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-800 flex flex-col md:flex-row items-center">
                <div class="w-full md:w-1/2 p-8 md:p-16">
                    <h2 class="font-serif text-4xl font-bold mb-4">BulletPROOF</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                        Unyielding security and reliability solutions. BulletPROOF provides physical and digital security frameworks designed to withstand unprecedented threats.
                    </p>
                    <a href="/companies/bulletproof.php" class="text-blue-600 font-semibold text-lg hover:underline inline-flex items-center gap-2">Explore BulletPROOF &rarr;</a>
                </div>
                <!-- DRAFT Placeholder Image -->
                <div class="w-full md:w-1/2 bg-gray-200 dark:bg-gray-800 h-64 md:h-full min-h-[300px] flex items-center justify-center">
                    <span class="text-gray-400 font-serif italic">[ BulletPROOF Hero Image ]</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require '../partials/footer.php'; ?>
