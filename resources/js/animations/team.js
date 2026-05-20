/**
 * Team:
 *  - Title chars reveal
 *  - Staggered card grid entrance
 *  - 3D tilt on cards (vanilla-tilt)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import VanillaTilt from 'vanilla-tilt';

export function init(container) {
    const root = container || document;

    const ctx = gsap.context(() => {
        const chars = root.querySelectorAll('h1 .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            gsap.to(chars, { yPercent: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.02 });
        }

        const cards = root.querySelectorAll('[data-team-card]');
        if (cards.length) {
            gsap.from(cards, {
                y: 60, autoAlpha: 0, duration: 0.8, ease: 'power3.out', stagger: 0.08,
                scrollTrigger: { trigger: cards[0], start: 'top 85%' },
            });
        }

        // Tilt — disabled on touch / reduced motion
        if (!window.matchMedia('(hover: none)').matches &&
            !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            VanillaTilt.init(Array.from(cards), {
                max: 6,
                speed: 600,
                glare: false,
                perspective: 1200,
                reset: true,
            });
        }
    }, root);

    return () => {
        ctx.revert();
        root.querySelectorAll('[data-team-card]').forEach((c) => c.vanillaTilt?.destroy());
    };
}
