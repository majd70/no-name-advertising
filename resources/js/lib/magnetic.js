import { gsap } from 'gsap';

/**
 * Magnetic-button cursor pull.
 *
 *   .magnetic        — strong (CTAs, primary buttons)
 *   .magnetic-soft   — gentle (nav links, secondary buttons, arrows)
 *
 * Strength tapers with distance from the element's center. Outside the
 * radius the effect is zero, so hover feels intentional rather than jittery.
 */
const VARIANTS = {
    '.magnetic':      { strength: 0.35, radius: 80 },
    '.magnetic-soft': { strength: 0.18, radius: 50 },
};

export function initMagneticButtons(scope = document) {
    if (window.matchMedia('(hover: none)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    Object.entries(VARIANTS).forEach(([selector, { strength, radius }]) => {
        scope.querySelectorAll(selector).forEach((el) => {
            if (el.__magneticBound) return;
            el.__magneticBound = true;

            const onMove = (e) => {
                const rect = el.getBoundingClientRect();
                const cx = rect.left + rect.width / 2;
                const cy = rect.top + rect.height / 2;
                const dx = e.clientX - cx;
                const dy = e.clientY - cy;
                const dist = Math.hypot(dx, dy);
                if (dist > rect.width / 2 + radius) return;

                gsap.to(el, {
                    x: dx * strength,
                    y: dy * strength,
                    duration: 0.4,
                    ease: 'power3.out',
                });
            };
            const onLeave = () => gsap.to(el, {
                x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.5)',
            });

            el.addEventListener('mousemove', onMove);
            el.addEventListener('mouseleave', onLeave);
        });
    });
}
