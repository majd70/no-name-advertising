/**
 * Word-by-word scroll reveal.
 *
 * Body paragraphs marked `data-anim-words` are split into <span class="word">
 * spans (Splitting.js 'words' mode) and faded up with a small stagger when
 * the element scrolls into view.
 *
 * CSS hides `[data-anim-words]:not(.is-word-revealed)` at first paint so
 * there's no flash of fully-painted text before JS stages the words. The
 * `.is-word-revealed` class is added (always, even in reduced-motion mode)
 * to release the element back to `visibility: visible`.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Splitting from 'splitting';

export function initWordReveals(scope = document) {
    const nodes = scope.querySelectorAll('[data-anim-words]:not(.is-word-revealed)');
    if (!nodes.length) return;

    // Reduced motion: skip the stagger, just reveal each paragraph as-is so
    // the CSS visibility:hidden rule releases.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        nodes.forEach((el) => el.classList.add('is-word-revealed'));
        return;
    }

    // Split into words.
    Splitting({ target: Array.from(nodes), by: 'words' });

    nodes.forEach((el) => {
        const words = el.querySelectorAll('.word');
        if (!words.length) { el.classList.add('is-word-revealed'); return; }

        // Stage the words BEFORE making the paragraph visible, so the user
        // never sees fully-painted words flash before they're hidden.
        gsap.set(words, { yPercent: 100, opacity: 0 });
        el.classList.add('is-word-revealed');

        ScrollTrigger.create({
            trigger: el,
            start: 'top 95%',
            once: true,
            onEnter: () => {
                gsap.to(words, {
                    yPercent: 0,
                    opacity: 1,
                    duration: 0.7,
                    stagger: 0.025,
                    ease: 'power3.out',
                });
            },
        });
    });
}
