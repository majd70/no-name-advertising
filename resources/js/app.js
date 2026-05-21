/**
 * No Name Advertising — main JS entry.
 *
 * Wires up Barba.js (page transitions), Lenis (smooth scroll), GSAP global
 * plugins, persistent UI helpers (cursor, navbar, mobile menu), and the
 * page-loader fade-out.
 *
 * Per-section animation modules (resources/js/animations/<namespace>.js) are
 * dispatched from barba.js after each transition.
 */

import './bootstrap';

import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Splitting from 'splitting';
import AOS from 'aos';
import 'aos/dist/aos.css';

gsap.registerPlugin(ScrollTrigger);

import { initLenis } from './lenis.js';
import { initBarba } from './barba.js';
import { initNavbar } from './lib/navbar.js';
import { initMobileMenu } from './lib/mobile-menu.js';
import { initScrollProgress } from './lib/scroll-progress.js';
import { initImageFallback } from './lib/img-fallback.js';
import { initWordReveals } from './lib/word-reveal.js';
import { initParallax } from './lib/parallax.js';
import { initScramble } from './lib/scramble.js';
import { initSpotlights } from './lib/spotlight.js';
import { initMagneticButtons } from './lib/magnetic.js';
import { attachAmbientSparkles } from './lib/sparkles.js';

const prefersReducedMotion =
    typeof window !== 'undefined' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

window.NoName = {
    gsap,
    ScrollTrigger,
    prefersReducedMotion,
};

document.documentElement.classList.toggle('reduced-motion', prefersReducedMotion);

/**
 * Reveal the page after the first paint.
 *
 * Returns TWO promises:
 *   - readyAt:  resolves when section animations should START (mid-fade).
 *               The loader is still partially covering at this point, but
 *               kicking section anims here means their first frames are
 *               already painted when the loader becomes transparent.
 *   - doneAt:   resolves when the loader is fully gone (for cleanup).
 *
 * Sequence (~900ms total, was ~1.9s):
 *   0      letter reveals (0.55s)
 *   0.55   loader starts fading (0.4s)
 *   0.7    readyAt resolves → section animations begin
 *   0.95   doneAt resolves → loader removed
 */
function revealPage() {
    const loader  = document.getElementById('page-loader');
    const letter  = document.querySelector('[data-loader-letter]');
    const sub     = document.querySelector('[data-loader-sub]');

    if (!loader) return { readyAt: Promise.resolve(), doneAt: Promise.resolve() };

    if (prefersReducedMotion) {
        gsap.set(loader, { autoAlpha: 0 });
        loader.remove();
        return { readyAt: Promise.resolve(), doneAt: Promise.resolve() };
    }

    let resolveReady, resolveDone;
    const readyAt = new Promise((r) => { resolveReady = r; });
    const doneAt  = new Promise((r) => { resolveDone  = r; });

    const tl = gsap.timeline({
        defaults: { ease: 'expo.out' },
        onComplete: () => { loader.remove(); resolveDone(); },
    });

    if (letter) tl.to(letter, { y: '0%', autoAlpha: 1, duration: 0.55 });
    if (sub)    tl.to(sub,    { autoAlpha: 0.6, duration: 0.4 }, '<0.05');

    // Loader fade starts here; midway through, signal page:ready so
    // section animations overlap with the loader fadeout.
    tl.to(loader, { autoAlpha: 0, duration: 0.4 }, '+=0.05')
      .call(resolveReady, [], '-=0.25');

    return { readyAt, doneAt };
}

document.addEventListener('DOMContentLoaded', async () => {
    // Persistent UI — these live outside the barba wrapper and are init'd once.
    initLenis();
    initScrollProgress();
    initNavbar();
    initMobileMenu();
    initImageFallback();   // Bind onerror handler to every <img> on the page.
    initSpotlights();      // Cursor-following radial gradient on [data-spotlight].
    initMagneticButtons(); // Bind .magnetic / .magnetic-soft on the persistent navbar.

    // Site-wide ambient sparkles (lives in app.blade.php, persistent).
    // Initialized here directly — it's outside the Barba container so the
    // per-page init in barba.js wouldn't see it.
    const sparkleHost = document.querySelector('.site-sparkle-bg');
    if (sparkleHost) attachAmbientSparkles(sparkleHost, { intensity: 'default' });

    // Splitting is global — wraps text in <span class="split-char"> spans.
    Splitting();

    // AOS for light scroll reveals (homepage client strip, etc.)
    AOS.init({
        once: true,
        duration: 700,
        easing: 'ease-out-cubic',
        disable: () => prefersReducedMotion,
    });

    // Boot Barba.js (handles transitions + per-namespace animations).
    initBarba();

    // Start the loader fade. `readyAt` resolves mid-fade so section
    // animations start *during* the fadeout (no idle gap between
    // "loader gone" and "text starts moving").
    const { readyAt } = revealPage();
    await readyAt;
    window.dispatchEvent(new CustomEvent('page:ready'));
});
