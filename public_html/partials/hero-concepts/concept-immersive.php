<!-- Immersive Animated Hero Concept -->
<section class="relative w-full h-screen flex flex-col items-center justify-center overflow-hidden bg-black text-white px-4">
    <!-- Particles / Canvas container -->
    <canvas id="hero-particles" class="absolute inset-0 z-0 opacity-80"></canvas>

    <!-- Lottie overlay fallback or addition -->
    <div id="lottie-container" class="absolute inset-0 z-0 opacity-50 flex justify-center items-center mix-blend-screen pointer-events-none"></div>

    <div class="relative z-10 text-center max-w-4xl">
        <h1 class="font-serif text-5xl md:text-7xl lg:text-8xl font-bold mb-6 tracking-tight leading-tight">
            Building the future,<br>so you don't have to.
        </h1>
        <p class="font-sans text-xl md:text-2xl text-gray-300 font-light mb-12">
            Moving humanity forward for a better future.
        </p>
        <a href="/about.php" class="inline-block bg-white text-black px-8 py-4 rounded-full font-bold hover:bg-gray-200 transition-colors duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
            Discover Our Vision
        </a>
    </div>
</section>

<!-- Deferred JS for particles/lottie -->
<script type="module" src="/assets/js/hero-particles.js" defer></script>
