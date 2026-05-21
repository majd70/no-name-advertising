/**
 * Portfolio:
 *  - Split-char reveal on the title
 *  - Filter buttons with animated underline (CSS handles the visual; JS toggles active class)
 *  - FLIP-style filter: snapshots positions, hides non-matching items, animates layout shift
 *  - GLightbox on portfolio thumbnails
 *  - B&W → color + zoom on image hover (CSS .img-mono handles it)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Flip } from 'gsap/Flip';
import GLightbox from 'glightbox';
import 'glightbox/dist/css/glightbox.min.css';
import { initSpin360 } from '../lib/spin360.js';

gsap.registerPlugin(Flip);

let lightbox = null;

export function init(container) {
    const root = container || document;
    const grid = root.querySelector('[data-portfolio-grid]');

    const ctx = gsap.context(() => {
        // Title chars
        const chars = root.querySelectorAll('h1 .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            gsap.to(chars, { yPercent: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.02 });
        }

        // Grid item entrance
        gsap.from(root.querySelectorAll('[data-portfolio-item]'), {
            y: 40, autoAlpha: 0, duration: 0.7, ease: 'power3.out', stagger: 0.06,
            scrollTrigger: { trigger: grid || root, start: 'top 85%' },
        });

        // Filter buttons
        const buttons = root.querySelectorAll('[data-portfolio-filter]');
        const items   = root.querySelectorAll('[data-portfolio-item]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const filter = btn.dataset.filter;

                // Update URL (without full reload) so deep-linking works.
                const url = new URL(window.location.href);
                if (filter && filter !== 'all') url.searchParams.set('category', filter);
                else url.searchParams.delete('category');
                history.replaceState({}, '', url.toString());

                // Active state
                buttons.forEach((b) => {
                    b.classList.toggle('is-active', b === btn);
                    b.classList.toggle('bg-[var(--color-ink)]', b === btn);
                    b.classList.toggle('text-[var(--color-paper)]', b === btn);
                    b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                });

                // Tactile feedback: a pulse ring radiates from the clicked
                // pill so the user has visual confirmation the filter "took"
                // before the grid begins to re-flow.
                emitFilterPulse(btn);

                // FLIP: capture state, toggle, animate to new layout
                const state = Flip.getState(items);
                items.forEach((item) => {
                    const matches = filter === 'all' || !filter || item.dataset.category === filter;
                    item.style.display = matches ? '' : 'none';
                });
                Flip.from(state, {
                    duration: 0.6,
                    ease: 'power3.inOut',
                    absolute: true,
                    onComplete: () => ScrollTrigger.refresh(),
                });
            });
        });
    }, root);

    // Lightbox — destroy previous before initializing new (Barba swaps content).
    if (lightbox) { lightbox.destroy(); lightbox = null; }
    lightbox = GLightbox({
        selector: '.glightbox-trigger',
        touchNavigation: true,
        loop: false,
        openEffect: 'fade',
        closeEffect: 'fade',
    });

    // 360° spinner — initialise any [data-spin360] viewers in the new
    // container. The lib internally guards against double-binding so a
    // Barba re-enter on the same page won't double-attach handlers.
    initSpin360(root);

    return () => {
        ctx.revert();
        if (lightbox) { lightbox.destroy(); lightbox = null; }
    };
}

/**
 * Inject a single pulse ring + dot burst that scales outward from the
 * clicked filter pill. Self-cleans on animationend.
 */
function emitFilterPulse(btn) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (getComputedStyle(btn).position === 'static') btn.style.position = 'relative';

    const ring = document.createElement('span');
    ring.className = 'pulse-ring';
    ring.setAttribute('aria-hidden', 'true');
    btn.appendChild(ring);
    ring.addEventListener('animationend', () => ring.remove(), { once: true });
}
