/**
 * Clients section:
 *  - Title chars reveal
 *  - Grid items fade-in
 *  - (Marquees themselves are CSS + speed control in lib/marquee.js)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function init(container) {
    const root = container || document;

    const ctx = gsap.context(() => {
        const chars = root.querySelectorAll('h1 .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            gsap.to(chars, { yPercent: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.02 });
        }

        const cells = root.querySelectorAll('ul li');
        if (cells.length) {
            gsap.from(cells, {
                y: 30, autoAlpha: 0, duration: 0.7, ease: 'power3.out', stagger: 0.04,
                scrollTrigger: { trigger: cells[0], start: 'top 90%' },
            });
        }
    }, root);

    return () => ctx.revert();
}
