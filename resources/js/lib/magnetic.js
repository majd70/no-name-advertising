import { gsap } from 'gsap';

const STRENGTH = 0.35;   // 0..1 — how strongly button is pulled toward cursor
const RADIUS   = 80;     // px — outside this distance the effect is 0

export function initMagneticButtons(scope = document) {
    if (window.matchMedia('(hover: none)').matches) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    scope.querySelectorAll('.magnetic').forEach((el) => {
        if (el.__magneticBound) return;
        el.__magneticBound = true;

        const onMove = (e) => {
            const rect = el.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            const dx = e.clientX - cx;
            const dy = e.clientY - cy;
            const dist = Math.hypot(dx, dy);
            if (dist > rect.width / 2 + RADIUS) return;

            gsap.to(el, {
                x: dx * STRENGTH,
                y: dy * STRENGTH,
                duration: 0.4,
                ease: 'power3.out',
            });
        };

        const onLeave = () => gsap.to(el, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.5)' });

        el.addEventListener('mousemove', onMove);
        el.addEventListener('mouseleave', onLeave);
    });
}
