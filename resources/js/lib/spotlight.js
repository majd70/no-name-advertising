/**
 * Cursor spotlight (with liquid lag).
 *
 * Any container marked `data-spotlight` gets a soft radial gradient that
 * trails the cursor with a damped follow, plus a smaller "secondary" orb
 * that drifts further behind — creating a dreamy, ghostly comet feel
 * rather than a rigid 1-to-1 cursor mirror.
 *
 *   <footer data-spotlight> ... </footer>
 *
 * The spotlight is rendered via CSS custom properties on the host:
 *   --spot-x / --spot-y   primary orb (subtle lag)
 *   --spot2-x / --spot2-y secondary orb (heavier lag)
 * A child `.spotlight-layer` reads them via radial-gradient(circle at …).
 *
 * Implementation note: we track numeric proxies and tween them with GSAP,
 * then write the CSS custom property in onUpdate. Going through a proxy
 * (vs. quickTo on the var directly) keeps the value as a plain number so
 * the easing curves stay smooth across browser implementations.
 */
import { gsap } from 'gsap';

export function initSpotlights(scope = document) {
    if (window.matchMedia('(hover: none)').matches) return; // touch devices: skip
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    scope.querySelectorAll('[data-spotlight]').forEach((el) => {
        if (el.__spotlightBound) return;
        el.__spotlightBound = true;

        // Ensure the container is positioned so the gradient overlay anchors.
        const computed = getComputedStyle(el).position;
        if (computed === 'static') el.style.position = 'relative';

        // Idle position: centered. Avoids a hard snap on first hover.
        const primary   = { x: 50, y: 50 };
        const secondary = { x: 50, y: 50 };
        const write = () => {
            el.style.setProperty('--spot-x',  primary.x   + '%');
            el.style.setProperty('--spot-y',  primary.y   + '%');
            el.style.setProperty('--spot2-x', secondary.x + '%');
            el.style.setProperty('--spot2-y', secondary.y + '%');
        };
        write();

        // Persistent tweens we can re-target on each mousemove. quickTo
        // returns a setter; we feed it the latest target from pointer.
        const primaryTween   = gsap.quickTo(primary,   'x', { duration: 0.55, ease: 'power3.out', onUpdate: write });
        const primaryTweenY  = gsap.quickTo(primary,   'y', { duration: 0.55, ease: 'power3.out', onUpdate: write });
        const secondaryTween = gsap.quickTo(secondary, 'x', { duration: 1.1,  ease: 'power3.out', onUpdate: write });
        const secondaryTweenY= gsap.quickTo(secondary, 'y', { duration: 1.1,  ease: 'power3.out', onUpdate: write });

        el.addEventListener('mousemove', (e) => {
            const rect = el.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width)  * 100;
            const y = ((e.clientY - rect.top)  / rect.height) * 100;
            primaryTween(x);   primaryTweenY(y);
            secondaryTween(x); secondaryTweenY(y);
        }, { passive: true });
    });
}
