/**
 * Animated cursor — a dot + a trailing ring.
 * Disabled on touch and small screens via CSS (.cursor-* { display: none }).
 */
import { gsap } from 'gsap';

export function initCursor() {
    const dot  = document.getElementById('cursor-dot');
    const ring = document.getElementById('cursor-ring');
    if (!dot || !ring) return;

    // Cheap feature-detect for touch.
    if (window.matchMedia('(hover: none)').matches) {
        dot.remove(); ring.remove();
        return;
    }

    const pos    = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
    const target = { x: pos.x, y: pos.y };

    window.addEventListener('mousemove', (e) => {
        target.x = e.clientX;
        target.y = e.clientY;
        // Dot follows immediately.
        gsap.set(dot, { x: target.x - 3, y: target.y - 3 });
    });

    gsap.ticker.add(() => {
        pos.x += (target.x - pos.x) * 0.18;
        pos.y += (target.y - pos.y) * 0.18;
        gsap.set(ring, { x: pos.x - 18, y: pos.y - 18 });
    });

    // Expand ring on hover over interactive elements.
    // Re-binds on every transition since new nodes appear (Barba swaps containers).
    const bind = () => {
        document.querySelectorAll('[data-cursor-hover], a, button').forEach((el) => {
            if (el.__cursorBound) return;
            el.__cursorBound = true;
            el.addEventListener('mouseenter', () => ring.classList.add('is-hover'));
            el.addEventListener('mouseleave', () => ring.classList.remove('is-hover'));
        });
    };
    bind();
    // Rebind after each Barba transition.
    document.addEventListener('barba:after', bind);
    window.addEventListener('page:ready', bind);
}
