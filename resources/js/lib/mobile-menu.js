import { gsap } from 'gsap';
import { getLenis } from '../lenis.js';

export function initMobileMenu() {
    const toggle = document.querySelector('[data-menu-toggle]');
    const panel  = document.querySelector('[data-mobile-menu]');
    const close  = document.querySelector('[data-menu-close]');
    const items  = document.querySelectorAll('[data-menu-item]');

    if (!toggle || !panel) return;

    let open = false;

    const openMenu = () => {
        open = true;
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        getLenis()?.stop();

        gsap.timeline({ defaults: { ease: 'expo.out' } })
            .to(panel, { autoAlpha: 1, duration: 0.35, pointerEvents: 'auto' })
            .to(items, { y: '0%', autoAlpha: 1, duration: 0.6, stagger: 0.06 }, '-=0.1');
    };

    const closeMenu = () => {
        open = false;
        panel.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
        getLenis()?.start();

        gsap.timeline({ defaults: { ease: 'power3.inOut' } })
            .to(items, { y: '100%', autoAlpha: 0, duration: 0.4, stagger: 0.03 })
            .to(panel, { autoAlpha: 0, duration: 0.3, pointerEvents: 'none' }, '-=0.2');
    };

    toggle.addEventListener('click', () => (open ? closeMenu() : openMenu()));
    close?.addEventListener('click', closeMenu);

    // Auto-close on link click (Barba will handle the navigation).
    items.forEach((a) => a.addEventListener('click', () => setTimeout(closeMenu, 80)));

    // ESC to close.
    document.addEventListener('keydown', (e) => {
        if (open && e.key === 'Escape') closeMenu();
    });
}
