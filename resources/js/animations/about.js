/**
 * About section:
 *  - Split-char reveal on the title
 *  - Fade-up on body paragraphs
 *  - Animated number counters when stats enter the viewport
 *  - Image clip-path mask reveal on scroll
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function init(container) {
    const root = container || document;

    const ctx = gsap.context(() => {
        // Title split-chars
        const chars = root.querySelectorAll('h1 .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            gsap.to(chars, {
                yPercent: 0, opacity: 1, duration: 0.9, ease: 'expo.out',
                stagger: 0.02, delay: 0.1,
            });
        }

        // Fade-up
        gsap.utils.toArray('[data-anim-fade]').forEach((el) => {
            gsap.from(el, {
                y: 30, autoAlpha: 0, duration: 0.8, ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 90%' },
            });
        });

        // Image mask reveal — animates clip-path from full hidden to visible
        gsap.utils.toArray('[data-anim-mask]').forEach((wrap) => {
            const img = wrap.querySelector('img');
            gsap.fromTo(wrap,
                { clipPath: 'inset(0 0 100% 0)' },
                {
                    clipPath: 'inset(0 0 0% 0)',
                    duration: 1.2,
                    ease: 'expo.out',
                    scrollTrigger: { trigger: wrap, start: 'top 80%' },
                });
            if (img) {
                gsap.from(img, {
                    scale: 1.2,
                    duration: 1.4,
                    ease: 'power3.out',
                    scrollTrigger: { trigger: wrap, start: 'top 80%' },
                });
            }
        });

        // Counters — count up with a scramble/flicker pre-roll so each digit
        // settles in turn. Visually: the number shows random glyphs first,
        // then the true value rolls in from 0 → target with the digit count
        // expanding as the number grows.
        const SCRAMBLE_GLYPHS = '0123456789';
        root.querySelectorAll('[data-counter]').forEach((el) => {
            const target = parseInt(el.dataset.counterTarget || el.textContent, 10) || 0;
            const targetStr = String(target);
            const digitCount = targetStr.length;
            const obj = { v: 0 };

            // Pre-stage with a same-width run of glyphs so the row doesn't
            // jump as the number grows during the count-up.
            el.textContent = SCRAMBLE_GLYPHS.slice(0, digitCount);

            ScrollTrigger.create({
                trigger: el,
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    // Brief scramble flicker before the real count begins.
                    const scrambleTween = gsap.to({}, {
                        duration: 0.5,
                        ease: 'none',
                        onUpdate: () => {
                            let out = '';
                            for (let i = 0; i < digitCount; i++) {
                                out += SCRAMBLE_GLYPHS[Math.floor(Math.random() * 10)];
                            }
                            el.textContent = out;
                        },
                    });

                    gsap.to(obj, {
                        v: target,
                        duration: 1.6,
                        delay: 0.5,
                        ease: 'power3.out',
                        onUpdate: () => {
                            const current = Math.round(obj.v);
                            // Pad so the width matches the scramble pre-roll;
                            // once the real digits exceed pad count, drop padding.
                            const s = String(current);
                            el.textContent = s.length < digitCount
                                ? SCRAMBLE_GLYPHS.slice(0, digitCount - s.length).replace(/./g, () => SCRAMBLE_GLYPHS[Math.floor(Math.random() * 10)]) + s
                                : s;
                        },
                        onComplete: () => { el.textContent = targetStr; },
                    });

                    // Make the element itself "punch" forward as the count starts.
                    gsap.fromTo(el,
                        { scale: 0.94, opacity: 0.6 },
                        { scale: 1, opacity: 1, duration: 0.7, ease: 'back.out(1.6)' });
                },
            });
        });
    }, root);

    return () => ctx.revert();
}
