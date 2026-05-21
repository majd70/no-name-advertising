/**
 * Testimonials section.
 *
 * - Title char reveal (Splitting.js + GSAP)
 * - Swiper fade slider, autoplay 6s, pause on hover, prev/next, pagination
 * - Numeric counter "03 / 12" stays in sync with the active slide
 * - RTL-aware: Swiper auto-detects from <html dir>
 *
 * Swiper's default blue accent is overridden globally in app.css (see
 * `.testimonials-swiper { --swiper-theme-color: ... }`).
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

        const counterCurrent = root.querySelector('[data-testimonials-counter] [data-current]');
        const total          = root.querySelector('[data-testimonials-counter] [data-total]')?.textContent || '00';

        const updateCounter = (i1) => {
            if (counterCurrent) {
                counterCurrent.textContent = String(i1).padStart(2, '0');
            }
        };

        swiper = new Swiper(swiperEl, {
            modules: [EffectFade, Autoplay, Navigation, Pagination, Keyboard, A11y],
            effect: 'fade',
            fadeEffect: { crossFade: true },
            loop: true,
            speed: 700,
            // Resize the wrapper to the active slide's content height so
            // short quotes don't leave a giant empty band before the
            // pagination row. CSS transition on .swiper-wrapper height
            // (see app.css) smooths the resize.
            autoHeight: true,
            autoplay: {
                delay: 6500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            keyboard: { enabled: true },
            navigation: {
                nextEl: root.querySelector('.testimonials-next'),
                prevEl: root.querySelector('.testimonials-prev'),
            },
            pagination: {
                el: root.querySelector('.testimonials-pagination'),
                clickable: true,
                // Use Swiper's default bullet markup so app.css's
                // .swiper-pagination-bullet rules style it.
            },
            a11y: { enabled: true },
            on: {
                init(s)        { updateCounter(s.realIndex + 1); s.updateAutoHeight(0); },
                slideChange(s) { updateCounter(s.realIndex + 1); },
            },
        });
    }

    return () => {
        ctx.revert();
        if (swiper) { swiper.destroy(true, true); swiper = null; }
    };
}
