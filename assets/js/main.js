/**
 * High-Performance Animation & Interaction System
 * Optimized for 60fps scrolling and Core Web Vitals.
 */

document.addEventListener('DOMContentLoaded', () => {
    // Utility: Throttle function for scroll events
    const throttle = (callback, limit) => {
        let wait = false;
        return (...args) => {
            if (!wait) {
                callback.apply(null, args);
                wait = true;
                setTimeout(() => { wait = false; }, limit);
            }
        };
    };

    // 1. Optimized Header Scroll
    const header = document.getElementById('global-header');
    const handleScroll = () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    };
    window.addEventListener('scroll', throttle(handleScroll, 100));

    // 2. High-Performance Reveal Animations (using requestAnimationFrame)
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                requestAnimationFrame(() => {
                    entry.target.classList.add('active');
                });
                // Once revealed, stop observing for performance
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    // 3. Lottie Animation Optimization (Smart Play/Pause & Lazy Load)
    const lottieInstances = new Map();
    
    const lottieObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            const container = entry.target;
            const path = container.getAttribute('data-lottie-path');
            
            if (entry.isIntersecting) {
                if (!lottieInstances.has(container)) {
                    // Lazy load animation on first reveal
                    const anim = lottie.loadAnimation({
                        container: container,
                        renderer: 'svg',
                        loop: true,
                        autoplay: true,
                        path: path
                    });
                    lottieInstances.set(container, anim);
                } else {
                    // Play if already loaded
                    lottieInstances.get(container).play();
                }
            } else {
                // Pause when off-screen to save CPU/Battery
                if (lottieInstances.has(container)) {
                    lottieInstances.get(container).pause();
                }
            }
        });
    }, { threshold: 0.05 });

    document.querySelectorAll('[data-lottie-path]').forEach(el => lottieObserver.observe(el));

    // 4. Reduced Motion Support
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('active'));
        lottieInstances.forEach(anim => anim.pause());
    }

    // 5. Image Lazy Loading
    const images = document.querySelectorAll('img[data-src]');
    const imgObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.onload = () => img.classList.add('loaded');
                imgObserver.unobserve(img);
            }
        });
    });
    images.forEach(img => imgObserver.observe(img));
});
