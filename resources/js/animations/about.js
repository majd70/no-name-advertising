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

        // Counters
        root.querySelectorAll('[data-counter]').forEach((el) => {
            const target = parseInt(el.dataset.counterTarget || el.textContent, 10) || 0;
            const obj    = { v: 0 };
            ScrollTrigger.create({
                trigger: el,
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(obj, {
                        v: target,
                        duration: 1.6,
                        ease: 'power3.out',
                        onUpdate: () => { el.textContent = Math.round(obj.v); },
                    });
                },
            });
        });
    }, root);

    return () => ctx.revert();
}
