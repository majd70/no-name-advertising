/**
 * 360° product viewer — an image-sequence player.
 *
 * Markup contract:
 *
 *   <div data-spin360
 *        data-spin360-base="/storage/360/"
 *        data-spin360-pattern="frame_{NN}_{DDD}deg.png"
 *        data-spin360-frames="24">
 *      <div class="spin360__stage" data-spin360-stage>
 *        <img data-spin360-img alt="...">
 *        <div data-spin360-hint>Drag to rotate</div>
 *        <div data-spin360-loader>...</div>
 *      </div>
 *   </div>
 *
 * The init function:
 *   - resolves the per-frame URLs in rotational order
 *   - preloads every frame (so the spin is jank-free on first drag)
 *   - swaps the visible <img> src based on cursor drag distance OR
 *     touch swipe OR a slow auto-rotate timer
 *
 * Loops seamlessly (frame 24 → frame 1 and back) via modulo.
 * Pure vanilla JS — no 3D libs, no GSAP needed here.
 */

const FRAME_PIXELS = 28; // px of horizontal drag per frame (higher = slower / more controlled)
const AUTO_ROTATE_ENABLED = false; // viewer only rotates when the user drags

/**
 * Build the array of frame URLs in rotational order.
 *   pattern uses {NN}  (zero-padded 2-digit frame number, 01..NN)
 *                {DDD} (zero-padded 3-digit angle in degrees, 000, 015, …)
 */
function buildFrameUrls(base, pattern, count) {
    const urls = [];
    const step = 360 / count;
    for (let i = 0; i < count; i++) {
        const nn  = String(i + 1).padStart(2, '0');
        const deg = String(Math.round(i * step)).padStart(3, '0');
        urls.push(base + pattern.replace('{NN}', nn).replace('{DDD}', deg));
    }
    return urls;
}

/**
 * Preload every frame URL. Resolves with a count of how many succeeded
 * so the caller can decide whether to enable interaction even on partial
 * failure (we currently require all).
 */
function preloadFrames(urls, onProgress) {
    let loaded = 0;
    return Promise.all(urls.map((url) =>
        new Promise((resolve) => {
            const img = new Image();
            img.onload = img.onerror = () => {
                loaded += 1;
                if (onProgress) onProgress(loaded, urls.length);
                resolve();
            };
            img.src = url;
        })
    )).then(() => loaded);
}

export function initSpin360(scope = document) {
    if (typeof window === 'undefined') return;

    scope.querySelectorAll('[data-spin360]').forEach((host) => {
        if (host.__spin360Bound) return;
        host.__spin360Bound = true;

        const base      = host.dataset.spin360Base   || '/storage/360/';
        const pattern   = host.dataset.spin360Pattern || 'frame_{NN}_{DDD}deg.png';
        const frames    = parseInt(host.dataset.spin360Frames || '24', 10);
        const stage     = host.querySelector('[data-spin360-stage]');
        const seedImg   = host.querySelector('[data-spin360-img]');
        const hint      = host.querySelector('[data-spin360-hint]');
        const loader    = host.querySelector('[data-spin360-loader]');
        const progress  = host.querySelector('[data-spin360-progress]');
        if (!stage || !seedImg) return;

        const urls = buildFrameUrls(base, pattern, frames);
        let current = 0;

        // Build the frame stack — all 24 <img> elements live in the DOM
        // at once, absolutely stacked on top of each other. Only the
        // active one has `.is-active` (= opacity: 1); the rest sit at
        // opacity: 0. This eliminates the flicker you get when swapping
        // a single <img>'s src — every frame is already decoded and
        // GPU-uploaded, so changing the active one is a compositor-only
        // change, indistinguishable from a continuous rotation.
        const altText = seedImg.getAttribute('alt') || '';
        const frameNodes = urls.map((url, i) => {
            const el = document.createElement('img');
            el.className = 'spin360__frame';
            el.src = url;
            el.alt = i === 0 ? altText : ''; // only the visible-by-default frame carries alt
            el.draggable = false;
            el.setAttribute('aria-hidden', i === 0 ? 'false' : 'true');
            return el;
        });
        // Replace the seed <img> with the stack.
        seedImg.replaceWith(...frameNodes);
        frameNodes[0].classList.add('is-active');

        // Show frame index `idx` (wraps in both directions).
        const show = (idx) => {
            const next = ((idx % frames) + frames) % frames;
            if (next === current) return;
            frameNodes[current].classList.remove('is-active');
            frameNodes[next].classList.add('is-active');
            current = next;
        };

        // Auto-rotate intentionally disabled — the spinner only moves
        // when the user grabs it.

        // ── Drag / swipe interaction ─────────────────────────────────
        let dragging = false;
        let startX = 0;
        let startFrame = 0;
        let hintHidden = false;

        const hideHint = () => {
            if (hintHidden || !hint) return;
            hintHidden = true;
            hint.classList.add('is-hidden');
        };

        const onPointerDown = (clientX) => {
            dragging = true;
            startX = clientX;
            startFrame = current;
            stage.classList.add('is-dragging');
            hideHint();
        };
        const onPointerMove = (clientX) => {
            if (!dragging) return;
            const delta = clientX - startX;
            const advance = Math.round(delta / FRAME_PIXELS);
            // Drag right → rotate FORWARD (frame index up). Many viewers
            // prefer the inverse; flip the sign here if your art rotates
            // the wrong way for the seeded frames.
            show(startFrame + advance);
        };
        const onPointerUp = () => {
            if (!dragging) return;
            dragging = false;
            stage.classList.remove('is-dragging');
        };

        // Mouse
        stage.addEventListener('mousedown', (e) => {
            e.preventDefault();
            onPointerDown(e.clientX);
            // Track move/up at window level so dragging continues
            // even if the cursor exits the stage.
            const moveHandler = (ev) => onPointerMove(ev.clientX);
            const upHandler = () => {
                onPointerUp();
                window.removeEventListener('mousemove', moveHandler);
                window.removeEventListener('mouseup', upHandler);
            };
            window.addEventListener('mousemove', moveHandler);
            window.addEventListener('mouseup', upHandler);
        });

        // Touch
        stage.addEventListener('touchstart', (e) => {
            if (!e.touches[0]) return;
            onPointerDown(e.touches[0].clientX);
        }, { passive: true });
        stage.addEventListener('touchmove', (e) => {
            if (!e.touches[0]) return;
            onPointerMove(e.touches[0].clientX);
            // Prevent the page from scrolling while the user is
            // intentionally swiping the spinner.
            if (dragging) e.preventDefault();
        }, { passive: false });
        stage.addEventListener('touchend', onPointerUp);
        stage.addEventListener('touchcancel', onPointerUp);

        // Disable native image drag-ghost on every stacked frame.
        frameNodes.forEach((node) => {
            node.addEventListener('dragstart', (e) => e.preventDefault());
        });

        // ── Preload all frames before fully enabling ────────────────
        if (loader) loader.classList.remove('is-hidden');
        stage.classList.add('is-loading');

        preloadFrames(urls, (loaded, total) => {
            if (progress) progress.textContent = `${Math.round((loaded / total) * 100)}%`;
        }).then(() => {
            stage.classList.remove('is-loading');
            if (loader) loader.classList.add('is-hidden');
        });
    });
}
