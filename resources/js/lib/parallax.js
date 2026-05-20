/**
 * Scroll parallax.
 *
 *   <div class="overflow-hidden">
 *     <img data-parallax data-parallax-speed="0.25" ...>
 *   </div>
 *
 * The image drifts upward at `speed` * scrolled-pixels relative to its parent.
 * Wrap the target in `overflow-hidden` so the over/undershoot is masked.
 *
 *   speed = 0.15 → very subtle (default)
 *   speed = 0.25 → noticeable
 *   speed = 0.4  → strong (use sparingly)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initParallax(scope = document) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    scope.querySelectorAll('[data-parallax]').forEach((el) => {
        if (el.__parallaxBound) return;
        el.__parallaxBound = true;

        const speed   = parseFloat(el.dataset.parallaxSpeed || '0.18');
        const wrapper = el.parentElement;
        if (!wrapper) return;

        // Pre-scale slightly so the parallax overshoot doesn't expose edges.
        gsap.set(el, { scale: 1 + speed * 0.6, transformOrigin: '50% 50%' });

        gsap.to(el, {
            yPercent: -speed * 100,
            ease: 'none',
            scrollTrigger: {
                trigger: wrapper,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 0.6,
            },
        });
    });
}
