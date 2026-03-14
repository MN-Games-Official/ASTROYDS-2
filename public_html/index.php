<?php
$title = "Home";
$description = "Astroyds - Moving humanity forward for a better future.";
require 'partials/header.php';

// Include the selected hero concept
$heroConcept = defined('HERO_CONCEPT') ? HERO_CONCEPT : 'immersive';
if ($heroConcept === 'serif') {
    include 'partials/hero-concepts/concept-serif.php';
} else {
    include 'partials/hero-concepts/concept-immersive.php';
}
?>

<section class="py-24 px-6 md:px-12 bg-white dark:bg-gray-900 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-5xl font-serif font-bold mb-6">Our Companies</h2>
        <p class="text-lg md:text-xl text-gray-600 dark:text-gray-400 mb-12">
            Astroyds is the parent brand to pioneering organizations dedicated to innovation, safety, and progress.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <a href="/companies/idle.php" class="block p-8 border border-gray-200 dark:border-gray-800 rounded-lg hover:shadow-xl transition-shadow bg-gray-50 dark:bg-gray-800">
                <h3 class="font-serif font-bold text-2xl mb-2">IDLE</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4 text-sm leading-relaxed">
                    <!-- DRAFT: Short description for IDLE -->
                    Innovating passive systems for active futures.
                </p>
                <span class="text-blue-600 font-semibold text-sm group-hover:underline">Explore IDLE &rarr;</span>
            </a>

            <a href="/companies/rift.php" class="block p-8 border border-gray-200 dark:border-gray-800 rounded-lg hover:shadow-xl transition-shadow bg-gray-50 dark:bg-gray-800">
                <h3 class="font-serif font-bold text-2xl mb-2">RIFT</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4 text-sm leading-relaxed">
                    <!-- DRAFT: Short description for RIFT -->
                    Bridging the gaps in modern infrastructure and space.
                </p>
                <span class="text-blue-600 font-semibold text-sm group-hover:underline">Explore RIFT &rarr;</span>
            </a>

            <a href="/companies/bulletproof.php" class="block p-8 border border-gray-200 dark:border-gray-800 rounded-lg hover:shadow-xl transition-shadow bg-gray-50 dark:bg-gray-800">
                <h3 class="font-serif font-bold text-2xl mb-2">BulletPROOF</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4 text-sm leading-relaxed">
                    <!-- DRAFT: Short description for BulletPROOF -->
                    Unyielding security and reliability solutions.
                </p>
                <span class="text-blue-600 font-semibold text-sm group-hover:underline">Explore BulletPROOF &rarr;</span>
            </a>
        </div>
    </div>
</section>

<!-- Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Astroyds",
  "url": "https://astroyds.com",
  "logo": "https://astroyds.com/assets/svg/logo-mono.svg",
  "contactPoint": {
    "@type": "ContactPoint",
    "email": "letstalk@astroyds.com",
    "contactType": "customer support"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "WebSite",
  "name": "Astroyds",
  "url": "https://astroyds.com"
}
</script>

<?php require 'partials/footer.php'; ?>
