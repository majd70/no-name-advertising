/**
 * Global image-load resilience.
 *
 *   - Every <img> on the page gets a one-shot `error` listener that swaps to
 *     /images/placeholder.svg if the original URL fails to load.
 *   - Native loading="lazy" handles deferred loading; we re-bind after each
 *     Barba transition because new <img> nodes injected into the DOM by Barba
 *     never received the listener attached at page load.
 *
 * The bind is idempotent — each node tracks whether it's already been bound
 * (via a __imgFallbackBound flag) so re-running this on the same DOM is safe.
 */
const FALLBACK_SRC = '/images/placeholder.svg';

export function initImageFallback(scope = document) {
    scope.querySelectorAll('img').forEach((img) => {
        if (img.__imgFallbackBound) return;
        img.__imgFallbackBound = true;

        img.addEventListener('error', function handleError() {
            // Avoid infinite loop if the placeholder itself fails.
            if (img.src.endsWith('placeholder.svg')) return;
            img.removeEventListener('error', handleError);

            // Strip any heavy transforms so the placeholder reads cleanly.
            img.classList.remove('img-mono');
            img.classList.add('is-fallback');
            img.src = FALLBACK_SRC;
            img.removeAttribute('srcset');
        }, { passive: true });
    });
}
