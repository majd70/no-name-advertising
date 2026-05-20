/**
 * Scramble-text reveal.
 *
 * Eyebrow / overline labels marked `data-anim-scramble` get their text
 * scrambled through a burst of random glyphs before settling on the real
 * characters when they enter the viewport.
 *
 * CSS hides `[data-anim-scramble]:not(.is-scrambled)` at first paint so
 * there's no flash of real text before JS swaps it to spaces. The
 * `.is-scrambled` class is added by this module (or directly in
 * reduced-motion mode) to release the element back to `visibility: visible`.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

const GLYPHS = '!<>-_\\/[]{}—=+*^?#________';

function scrambleTo(el, finalText, duration = 0.7) {
    const obj = { progress: 0 };
    const length = finalText.length;

    gsap.to(obj, {
        progress: 1,
        duration,
        ease: 'power3.out',
        onUpdate: () => {
            const settled = Math.floor(obj.progress * length);
            let out = '';
            for (let i = 0; i < length; i++) {
                if (i < settled || finalText[i] === ' ') {
                    out += finalText[i];
                } else {
                    out += GLYPHS[Math.floor(Math.random() * GLYPHS.length)];
                }
            }
            el.textContent = out;
        },
        onComplete: () => { el.textContent = finalText; },
    });
}

export function initScramble(scope = document) {
    const els = scope.querySelectorAll('[data-anim-scramble]:not(.is-scrambled)');
    if (!els.length) return;

    // Reduced motion: skip the scramble effect entirely but still mark
    // elements as "scrambled" so the CSS visibility:hidden rule releases.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        els.forEach((el) => el.classList.add('is-scrambled'));
        return;
    }

    els.forEach((el) => {
        const finalText = el.textContent.trim();
        if (!finalText) { el.classList.add('is-scrambled'); return; }

        // Pre-stage: replace text with same-length placeholder so layout
        // stays put while we wait for the scroll trigger. Mark + reveal
        // the element so the CSS pre-hide releases.
        el.textContent = ' '.repeat(finalText.length);
        el.classList.add('is-scrambled');

        ScrollTrigger.create({
            trigger: el,
            start: 'top 95%',
            once: true,
            onEnter: () => scrambleTo(el, finalText, 0.7),
        });
    });
}
