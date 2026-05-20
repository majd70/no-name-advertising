/**
 * Barba.js v2 setup.
 *
 * The "signature transition": a black overlay sweeps up from the bottom to
 * cover the screen, the container is swapped underneath, then the overlay
 * sweeps off the top. Feels deliberate and matches the B&W aesthetic.
 *
 * After every transition we:
 *   1. Reset Lenis to scrollTop 0
 *   2. Kill all ScrollTriggers from the old container
 *   3. Re-run Splitting.js on new content
 *   4. Refresh AOS
 *   5. Dispatch the per-namespace `init()` for the new container
 *   6. Refresh ScrollTrigger so positions are recalculated
 */

import barba from '@barba/core';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Splitting from 'splitting';
import AOS from 'aos';

import { getLenis } from './lenis.js';

import * as homeAnim          from './animations/hero.js';
import * as aboutAnim         from './animations/about.js';
import * as portfolioAnim     from './animations/portfolio.js';
import * as teamAnim          from './animations/team.js';
import * as clientsAnim       from './animations/clients.js';
import * as testimonialsAnim  from './animations/testimonials.js';
import * as contactAnim       from './animations/contact.js';

import { initMarquees }       from './lib/marquee.js';
import { initMagneticButtons } from './lib/magnetic.js';
import { initImageFallback }  from './lib/img-fallback.js';

const ANIMATIONS = {
    home:         homeAnim,
    about:        aboutAnim,
    portfolio:    portfolioAnim,
    team:         teamAnim,
    clients:      clientsAnim,
    testimonials: testimonialsAnim,
    contact:      contactAnim,
};

let activeNamespace = null;
let activeCleanup   = null;

function runSectionInit(namespace, container) {
    activeNamespace = namespace;
    activeCleanup   = null;

    const mod = ANIMATIONS[namespace];
    if (mod && typeof mod.init === 'function') {
        activeCleanup = mod.init(container) || null;
    }

    // Cross-section helpers (marquees, magnetic buttons live on multiple pages).
    initMarquees(container);
    initMagneticButtons(container);
    initImageFallback(container);   // Rebind onerror to newly injected images.
}

function runSectionCleanup() {
    if (typeof activeCleanup === 'function') {
        try { activeCleanup(); } catch (e) { console.error('cleanup failed', e); }
    }
    activeCleanup = null;
}

function killScrollTriggers(container) {
    ScrollTrigger.getAll().forEach((st) => {
        if (!container || container.contains(st.trigger) || container === st.trigger) {
            st.kill();
        }
    });
}

function updateActiveNav(namespace) {
    document.querySelectorAll('[data-nav-link]').forEach((a) => {
        a.classList.toggle('is-active', a.dataset.route === namespace);
    });
}

export function initBarba() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    barba.init({
        prevent: ({ el }) => {
            // Skip Barba for: language switcher, external links, mailto:/tel:,
            // anchors with target=_blank, and anything we mark `data-no-barba`.
            if (!el) return false;
            if (el.hasAttribute('data-no-barba')) return true;
            if (el.target === '_blank') return true;
            const href = el.getAttribute('href') || '';
            if (href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('#')) return true;
            // Locale switcher: href contains a different /en/ or /ar/ prefix => external locale, full reload.
            const path = window.location.pathname;
            const enPrefix = path.startsWith('/en');
            const arPrefix = path.startsWith('/ar');
            if (enPrefix && href.includes('/ar/')) return true;
            if (arPrefix && href.includes('/en/')) return true;
            return false;
        },

        transitions: [
            {
                name: 'signature-sweep',

                // Cover the current container with a black panel from the bottom.
                async leave({ current }) {
                    runSectionCleanup();

                    const overlay = document.getElementById('barba-overlay');
                    if (!overlay || prefersReducedMotion) {
                        gsap.set(current.container, { autoAlpha: 0 });
                        return;
                    }

                    await gsap.timeline({ defaults: { ease: 'expo.inOut' } })
                        .set(overlay, { yPercent: 100 })
                        .to(overlay, { yPercent: 0, duration: 0.7 })
                        .set(current.container, { autoAlpha: 0 })
                        .then();
                },

                // Container swap happens between leave and enter.
                async enter({ next }) {
                    // Reset scroll position on the new container.
                    const lenis = getLenis();
                    if (lenis) lenis.scrollTo(0, { immediate: true });
                    else window.scrollTo(0, 0);

                    // Re-run Splitting so new [data-splitting] nodes get their chars.
                    Splitting();

                    // Refresh AOS for new [data-aos] elements.
                    AOS.refreshHard();

                    updateActiveNav(next.namespace);
                    runSectionInit(next.namespace, next.container);

                    // Refresh ScrollTrigger after content is in place.
                    ScrollTrigger.refresh();

                    const overlay = document.getElementById('barba-overlay');
                    if (!overlay || prefersReducedMotion) {
                        gsap.set(next.container, { autoAlpha: 1 });
                        return;
                    }

                    gsap.set(next.container, { autoAlpha: 1 });
                    await gsap.timeline({ defaults: { ease: 'expo.inOut' } })
                        .to(overlay, { yPercent: -100, duration: 0.7 })
                        .set(overlay, { yPercent: 100 })
                        .then();
                },
            },
        ],

        // First page load: just init the current namespace; no overlay needed.
        views: [],
    });

    // ── First-page bootstrapping ─────────────────────────────────────────
    // Barba doesn't fire `enter` on the initial page load (since nothing was
    // swapped), so we kick off the active section manually after `page:ready`.
    window.addEventListener('page:ready', () => {
        const container = document.querySelector('[data-barba="container"]');
        const namespace = container?.dataset.barbaNamespace || 'home';
        Splitting();
        updateActiveNav(namespace);
        runSectionInit(namespace, container);
        ScrollTrigger.refresh();
    });

    // Hook into back/forward popstate — Barba handles URL updates internally,
    // but we listen to update the body class so any global per-section CSS swap
    // can react too.
    barba.hooks.beforeEnter(({ next }) => {
        document.body.dataset.namespace = next.namespace || '';
    });

    barba.hooks.after(() => {
        ScrollTrigger.refresh();
        killScrollTriggersOutsideContainer();
    });
}

/**
 * Sweep up any orphaned ScrollTriggers whose trigger element is no longer in
 * the DOM (this happens when the previous container is removed by Barba).
 */
function killScrollTriggersOutsideContainer() {
    ScrollTrigger.getAll().forEach((st) => {
        if (st.trigger && !document.body.contains(st.trigger)) st.kill();
    });
}
