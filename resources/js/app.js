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
 * Reveal the page after the first paint:
 *   - Animate the loader letter
 *   - Fade the loader out
 *   - Hand control to Barba.js
 */
function revealPage() {
    const loader  = document.getElementById('page-loader');
    const letter  = document.querySelector('[data-loader-letter]');
    const sub     = document.querySelector('[data-loader-sub]');

    if (!loader) return Promise.resolve();

    return new Promise((resolve) => {
        const tl = gsap.timeline({
            defaults: { ease: 'expo.out' },
            onComplete: () => {
                loader.remove();
                resolve();
            },
        });

        if (prefersReducedMotion) {
            gsap.set(loader, { autoAlpha: 0 });
            loader.remove();
            return resolve();
        }

        if (letter) tl.to(letter, { y: '0%', autoAlpha: 1, duration: 0.9 });
        if (sub)    tl.to(sub,    { autoAlpha: 0.6, duration: 0.6 }, '<0.1');
        tl.to(loader, { autoAlpha: 0, duration: 0.6, delay: 0.4 });
    });
}

document.addEventListener('DOMContentLoaded', async () => {
    // Persistent UI — these live outside the barba wrapper and are init'd once.
    initLenis();
    initScrollProgress();
    initNavbar();
    initMobileMenu();
    initImageFallback();   // Bind onerror handler to every <img> on the page.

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

    // Fade out loader & kick off the first section's enter animation.
    await revealPage();
    window.dispatchEvent(new CustomEvent('page:ready'));
});
