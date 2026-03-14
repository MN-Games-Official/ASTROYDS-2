// hero-particles.js - Only executes for immersive hero concept
document.addEventListener('DOMContentLoaded', () => {
    // Check for prefers-reduced-motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return; // Exit if reduced motion requested

    const canvas = document.getElementById('hero-particles');
    if (!canvas) return; // Exit if canvas not present

    const ctx = canvas.getContext('2d');

    // Performance: Throttle based on visibility
    let isVisible = true;
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            isVisible = entries[0].isIntersecting;
        });
        observer.observe(canvas);
    }

    // Canvas setup
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    // Particle logic (simplified for demonstration)
    const particles = [];
    const numParticles = 100;

    for (let i = 0; i < numParticles; i++) {
        particles.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            vx: (Math.random() - 0.5) * 0.5,
            vy: (Math.random() - 0.5) * 0.5,
            size: Math.random() * 2 + 1,
            color: 'rgba(255, 255, 255, 0.5)'
        });
    }

    function animate() {
        if (!isVisible) {
            requestAnimationFrame(animate);
            return; // Skip drawing if not visible
        }

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        particles.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;

            if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
            if (p.y < 0 || p.y > canvas.height) p.vy *= -1;

            ctx.fillStyle = p.color;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fill();
        });

        requestAnimationFrame(animate);
    }

    // Use requestIdleCallback if available to defer start
    if ('requestIdleCallback' in window) {
        requestIdleCallback(() => {
            requestAnimationFrame(animate);
        });
    } else {
        requestAnimationFrame(animate);
    }
});
