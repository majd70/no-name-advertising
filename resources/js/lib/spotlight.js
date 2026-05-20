/**
 * Cursor spotlight.
 *
 * Any container marked `data-spotlight` gets a soft radial gradient that
 * follows the cursor as it moves over the element. Used on the dark footer
 * to add depth and interactivity without changing the layout.
 *
 *   <footer data-spotlight> ... </footer>
 *
 * The spotlight is rendered via a CSS custom property (--spot-x, --spot-y)
 * that an absolute child element reads via radial-gradient(circle at
 * var(--spot-x) var(--spot-y), ...). All animation is GPU-friendly.
 */
export function initSpotlights(scope = document) {
    if (window.matchMedia('(hover: none)').matches) return; // touch devices: skip
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    scope.querySelectorAll('[data-spotlight]').forEach((el) => {
        if (el.__spotlightBound) return;
        el.__spotlightBound = true;

        // Ensure the container is positioned so the gradient overlay anchors.
        const computed = getComputedStyle(el).position;
        if (computed === 'static') el.style.position = 'relative';

        // Default to center while idle so it doesn't snap on first hover.
        el.style.setProperty('--spot-x', '50%');
        el.style.setProperty('--spot-y', '50%');

        el.addEventListener('mousemove', (e) => {
            const rect = el.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width)  * 100;
            const y = ((e.clientY - rect.top)  / rect.height) * 100;
            el.style.setProperty('--spot-x', x + '%');
            el.style.setProperty('--spot-y', y + '%');
        }, { passive: true });
    });
}
