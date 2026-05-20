import { gsap } from 'gsap';

export function initNavbar() {
    const navbar = document.getElementById('site-navbar');
    if (!navbar) return;

    const border = navbar.querySelector('[data-navbar-border]');
    let lastY    = 0;

    const update = () => {
        const y = window.scrollY;
        const scrolled = y > 24;

        navbar.classList.toggle('is-scrolled', scrolled);
        if (border) gsap.to(border, { autoAlpha: scrolled ? 1 : 0, duration: 0.3 });

        // Glassy backdrop + size shrink
        if (scrolled) {
            navbar.style.backdropFilter   = 'blur(14px) saturate(150%)';
            navbar.style.backgroundColor  = 'rgba(255,255,255,0.7)';
            navbar.style.paddingBlock     = '';
        } else {
            navbar.style.backdropFilter   = '';
            navbar.style.backgroundColor  = '';
            navbar.style.paddingBlock     = '';
        }

        // Hide on scroll-down, reveal on scroll-up (only past the hero).
        if (y > 120 && y > lastY) {
            gsap.to(navbar, { y: '-100%', duration: 0.4, ease: 'power3.out' });
        } else {
            gsap.to(navbar, { y: '0%',    duration: 0.4, ease: 'power3.out' });
        }
        lastY = y;
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
}
