/**
 * Home / Hero section animations.
 *  - Split-text character reveal on the headline
 *  - Fade-up for eyebrow + sub + CTA + scroll indicator
 *  - Mouse-parallax on the background dot pattern
 *  - Scroll-triggered fade for featured-work cards
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function init(container) {
    const root = container || document;
    const hero = root.querySelector('[data-hero]');
    if (!hero) return;

    const ctx = gsap.context(() => {
        const tl = gsap.timeline({ defaults: { ease: 'expo.out' } });

        // 1. Eyebrow
        tl.from('[data-hero-eyebrow]', { y: 20, autoAlpha: 0, duration: 0.6 });

        // 2. Headline — split-char reveal (Splitting wraps chars in .split-char span)
        const chars = hero.querySelectorAll('[data-hero-headline] .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            tl.to(chars, {
                yPercent: 0,
                opacity: 1,
                duration: 1,
                stagger: { each: 0.018, from: 'start' },
            }, '-=0.2');
        }

        // 3. Sub + CTA
        tl.from('[data-hero-sub]', { y: 20, autoAlpha: 0, duration: 0.6 }, '-=0.6')
          .from('[data-hero-scroll]', { y: 20, autoAlpha: 0, duration: 0.6 }, '-=0.3');

        // 4. Parallax background — gentle mouse-follow
        const parallax = hero.querySelector('[data-hero-parallax]');
        if (parallax && !window.matchMedia('(hover: none)').matches) {
            const onMove = (e) => {
                const rect = hero.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width  - 0.5;
                const y = (e.clientY - rect.top)  / rect.height - 0.5;
                gsap.to(parallax, { x: x * 30, y: y * 30, duration: 1.2, ease: 'power3.out' });
            };
            hero.addEventListener('mousemove', onMove);
        }

        // 5. Featured-work cards — scroll reveal
        gsap.utils.toArray('[data-anim-image]').forEach((img) => {
            gsap.from(img, {
                scale: 1.15,
                duration: 1.2,
                ease: 'power3.out',
                scrollTrigger: { trigger: img, start: 'top 85%' },
            });
        });
    }, root);

    return () => ctx.revert();
}
