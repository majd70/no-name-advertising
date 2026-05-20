import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

let lenis = null;

export function initLenis() {
    if (lenis) return lenis;

    const prefersReducedMotion =
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    lenis = new Lenis({
        duration: prefersReducedMotion ? 0.0 : 1.05,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: !prefersReducedMotion,
        // RTL inherits direction from <html dir>; Lenis handles axis automatically.
    });

    // Bridge Lenis -> GSAP ticker so ScrollTrigger updates in lockstep.
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    // Expose for other modules (mobile menu disables scroll).
    window.NoName = window.NoName || {};
    window.NoName.lenis = lenis;

    return lenis;
}

export function getLenis() { return lenis; }

export function destroyLenis() {
    if (lenis) {
        lenis.destroy();
        lenis = null;
    }
}
