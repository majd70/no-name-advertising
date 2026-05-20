/**
 * Testimonials section:
 *  - Title chars reveal
 *  - Swiper fade slider with autoplay + pause on hover + prev/next
 */
import { gsap } from 'gsap';
import Swiper from 'swiper';
import { EffectFade, Autoplay, Navigation, Pagination, Keyboard, A11y } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/pagination';

let swiper = null;

export function init(container) {
    const root = container || document;

    const ctx = gsap.context(() => {
        const chars = root.querySelectorAll('h1 .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            gsap.to(chars, { yPercent: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.02 });
        }
    }, root);

    const swiperEl = root.querySelector('[data-testimonials-swiper]');
    if (swiperEl) {
        if (swiper) { swiper.destroy(true, true); swiper = null; }
        swiper = new Swiper(swiperEl, {
            modules: [EffectFade, Autoplay, Navigation, Pagination, Keyboard, A11y],
            effect: 'fade',
            fadeEffect: { crossFade: true },
            loop: true,
            speed: 700,
            autoplay: { delay: 6000, disableOnInteraction: false, pauseOnMouseEnter: true },
            keyboard: { enabled: true },
            navigation: {
                nextEl: root.querySelector('.testimonials-next'),
                prevEl: root.querySelector('.testimonials-prev'),
            },
            pagination: {
                el: root.querySelector('.testimonials-pagination'),
                clickable: true,
                renderBullet: (_, className) =>
                    `<button class="${className} w-2 h-2 rounded-full bg-current opacity-30 hover:opacity-100 transition-opacity" aria-label="Slide"></button>`,
            },
            a11y: { enabled: true },
        });
    }

    return () => {
        ctx.revert();
        if (swiper) { swiper.destroy(true, true); swiper = null; }
    };
}
