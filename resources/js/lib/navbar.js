/**
 * Persistent sticky navbar.
 *
 * - Always visible (no hide-on-scroll). The header is `position: fixed` in
 *   the Blade partial and lives outside the Barba.js wrapper, so it never
 *   reloads on route changes.
 * - Backdrop blur + translucent white background applied at all times via
 *   Tailwind utility classes on the <header>.
 * - Past 50px of scroll: adds `.is-compact` class which triggers a CSS
 *   transition to reduce the vertical padding by ~35% and reveals a
 *   bottom hairline border. CSS handles the actual property changes so
 *   this stays GPU-friendly and respects the 300ms duration the spec asks
 *   for.
 */
import { gsap } from 'gsap';

const SCROLL_THRESHOLD = 50;

export function initNavbar() {
    const navbar = document.getElementById('site-navbar');
    if (!navbar) return;

    const border = navbar.querySelector('[data-navbar-border]');
    const inner  = navbar.querySelector('[data-navbar-inner]');

    const update = () => {
        const compact = window.scrollY > SCROLL_THRESHOLD;

        navbar.classList.toggle('is-compact', compact);
        navbar.classList.toggle('is-scrolled', compact); // legacy alias

        if (border) {
            // GSAP only for the border fade — the rest is CSS-driven.
            gsap.to(border, { autoAlpha: compact ? 1 : 0, duration: 0.3, overwrite: true });
        }

        if (inner) {
            // Tighten vertical padding while compact. CSS handles the
            // transition (transition-[padding] duration-300 on the inner nav).
            inner.style.paddingBlock = compact ? '0.65rem' : '';
        }
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
}
