/**
 * Barba.js v2 — smooth fade + subtle slide transition.
 *
 * Transition timeline (total ~1100ms):
 *
 *   leave   (500ms, power3.inOut)
 *     - Lenis scrolls to top simultaneously (during the fade, not after)
 *     - current container fades 1 → 0 + translateY 0 → -30px
 *     - section's animation cleanup runs
 *
 *   [Barba swaps the <div data-barba="container">]
 *
 *   enter   (600ms, power3.out)
 *     - new container starts at opacity 0, translateY +30px
 *     - container fades to 1 + translateY 0
 *     - direct children (headings, paragraphs, images, sections) reveal with
 *       a small stagger so content unfolds progressively rather than landing
 *       all at once
 *     - section init() runs, ScrollTrigger refreshes, image fallback rebinds
 *
 * prefers-reduced-motion users get a 200ms opacity-only fade with no slide
 * and no child stagger.
 *
 * GPU-friendly: only `opacity` and `transform` (via GSAP autoAlpha + y).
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
import { initWordReveals }    from './lib/word-reveal.js';
import { initParallax }       from './lib/parallax.js';
import { initScramble }       from './lib/scramble.js';
import { initSparkles }       from './lib/sparkles.js';

const ANIMATIONS = {
    home:         homeAnim,
    about:        aboutAnim,
    portfolio:    portfolioAnim,
    team:         teamAnim,
    clients:      clientsAnim,
    testimonials: testimonialsAnim,
    contact:      contactAnim,
};

let activeCleanup = null;

function runSectionInit(namespace, container) {
    activeCleanup = null;
    const mod = ANIMATIONS[namespace];
    if (mod && typeof mod.init === 'function') {
        activeCleanup = mod.init(container) || null;
    }
    initMarquees(container);
    initMagneticButtons(container);
    initImageFallback(container);
    initWordReveals(container);
    initParallax(container);
    initScramble(container);
    initSparkles(container);
}

function runSectionCleanup() {
    if (typeof activeCleanup === 'function') {
        try { activeCleanup(); } catch (e) { console.error('cleanup failed', e); }
    }
    activeCleanup = null;
}

function killScrollTriggersOutsideContainer() {
    ScrollTrigger.getAll().forEach((st) => {
        if (st.trigger && !document.body.contains(st.trigger)) st.kill();
    });
}

function updateActiveNav(namespace) {
    document.querySelectorAll('[data-nav-link]').forEach((a) => {
        a.classList.toggle('is-active', a.dataset.route === namespace);
    });
}

/**
 * Pick a handful of representative top-level elements inside the new
 * container to stagger on enter. Limited to ~8 nodes so even a long page
 * doesn't slow down the reveal.
 */
function pickRevealTargets(container) {
    if (!container) return [];
    const candidates = container.querySelectorAll(
        ':scope > section, :scope > div > section, :scope > [data-anim-fade], :scope h1, :scope p.eyebrow'
    );
    return Array.from(candidates).slice(0, 8);
}

export function initBarba() {
    const prefersReducedMotion =
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    barba.init({
        prevent: ({ el }) => {
            if (!el) return false;
            if (el.hasAttribute('data-no-barba')) return true;
            if (el.target === '_blank') return true;
            const href = el.getAttribute('href') || '';
            if (href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('#')) return true;

            // Locale switcher (full reload across /en <-> /ar).
            const path = window.location.pathname;
            const enPrefix = path.startsWith('/en');
            const arPrefix = path.startsWith('/ar');
            if (enPrefix && href.includes('/ar/')) return true;
            if (arPrefix && href.includes('/en/')) return true;
            return false;
        },

        transitions: [
            {
                name: 'fade-slide',

                async leave({ current }) {
                    // Tear down old section's GSAP context, Swiper, GLightbox, etc.
                    runSectionCleanup();

                    // Scroll to top WHILE the leave animation plays (not after).
                    // Lenis handles this smoothly; if Lenis isn't ready, fall back.
                    const lenis = getLenis();
                    if (lenis) lenis.scrollTo(0, { duration: 0.4, immediate: false });
                    else window.scrollTo({ top: 0, behavior: 'smooth' });

                    if (prefersReducedMotion) {
                        await gsap.to(current.container, {
                            autoAlpha: 0, duration: 0.18, ease: 'power2.out',
                        }).then();
                        return;
                    }

                    await gsap.to(current.container, {
                        autoAlpha: 0,
                        y: -30,
                        duration: 0.5,
                        ease: 'power3.inOut',
                    }).then();
                },

                async enter({ next }) {
                    // Snap scroll to absolute zero immediately on the new
                    // container so the enter animation starts from the top.
                    const lenis = getLenis();
                    if (lenis) lenis.scrollTo(0, { immediate: true });
                    else window.scrollTo(0, 0);

                    // Re-run Splitting + AOS on the freshly injected DOM.
                    Splitting();
                    AOS.refreshHard();

                    updateActiveNav(next.namespace);
                    runSectionInit(next.namespace, next.container);
                    ScrollTrigger.refresh();

                    if (prefersReducedMotion) {
                        gsap.set(next.container, { y: 0, autoAlpha: 0 });
                        await gsap.to(next.container, {
                            autoAlpha: 1, duration: 0.22, ease: 'power2.out',
                        }).then();
                        return;
                    }

                    // Set the new container's pre-animation state, then animate.
                    gsap.set(next.container, { autoAlpha: 0, y: 30 });

                    const targets = pickRevealTargets(next.container);
                    gsap.set(targets, { autoAlpha: 0, y: 18 });

                    const tl = gsap.timeline();

                    tl.to(next.container, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.6,
                        ease: 'power3.out',
                    });

                    if (targets.length) {
                        tl.to(targets, {
                            autoAlpha: 1,
                            y: 0,
                            duration: 0.55,
                            stagger: 0.07,
                            ease: 'power3.out',
                            // Section-level animation modules also tween some of
                            // these elements; clearing the props ensures their
                            // tweens land on the natural baseline.
                            clearProps: 'opacity,visibility,transform',
                        }, '-=0.35');
                    }

                    await tl.then();
                },
            },
        ],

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
        // Init layout-level sparkles (lives in app.blade.php, outside
        // the swapped Barba container so it must be initialized against
        // the document, once). The internal __ambientSparklesBound guard
        // makes a second call a no-op if this ever fires again.
        initSparkles(document);
        ScrollTrigger.refresh();
    });

    barba.hooks.beforeEnter(({ next }) => {
        document.body.dataset.namespace = next.namespace || '';
    });

    barba.hooks.after(() => {
        ScrollTrigger.refresh();
        killScrollTriggersOutsideContainer();
    });
}
