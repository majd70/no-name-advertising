/**
 * Cursor-trailing sparkle burst.
 *
 * Reusable across any container that wants a playful particle layer:
 *   - marquees (long pause-on-hover strips)
 *   - portfolio / featured-work image cards (tight bursts on art)
 *
 * Spawns short-lived <span> nodes with random size + drift + duration so
 * each burst looks organic. The layer is `pointer-events: none` so it
 * never blocks underlying links. Sparkles self-clean on `animationend`.
 *
 *   const detach = attachSparkles(element, { intensity: 'low' });
 *   detach(); // teardown if needed
 *
 * Honors prefers-reduced-motion (returns a no-op) and skips touch devices
 * via hover media query, since particle trails on tap aren't meaningful.
 */

const SHAPE_VARIANTS = [
    // 5-point sparkle
    `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 0 L13.6 8.4 L22 10 L13.6 11.6 L12 20 L10.4 11.6 L2 10 L10.4 8.4 Z" />
    </svg>`,
    // 4-point star
    `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2 L14 10 L22 12 L14 14 L12 22 L10 14 L2 12 L10 10 Z" />
    </svg>`,
    // Dot — fills the gaps for a richer field
    `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <circle cx="12" cy="12" r="5" />
    </svg>`,
];

const PRESETS = {
    // Long pause-on-hover surfaces (marquees): generous burst, full size.
    default: { interval: 40, perTick: [1, 2], size: [8, 22], distance: [18, 56], duration: [700, 1300] },
    // Smaller targets (cards): fewer, smaller particles so they don't
    // overwhelm the visual content underneath.
    low:     { interval: 70, perTick: [1, 1], size: [6, 14], distance: [14, 36], duration: [600, 1000] },
};

// Ambient mode: a sparkle softly fades in/out somewhere in the container
// every N ms. No cursor required — it's atmosphere. Tuned so the eye
// catches occasional glints without ever being distracted.
const AMBIENT_PRESETS = {
    // Sparse, large twinkles spread across a wide section background.
    default: { spawnEvery: [1800, 4200], size: [6, 14], duration: [2200, 3800] },
    // Even sparser for very visible sections that shouldn't compete with content.
    soft:    { spawnEvery: [3500, 7000], size: [4, 10], duration: [2600, 4200] },
};

function spawnSparkle(layer, x, y, preset) {
    const el = document.createElement('span');
    el.className = 'marquee__sparkle'; // shared sparkle styling lives under this class

    const size     = preset.size[0]     + Math.random() * (preset.size[1]     - preset.size[0]);
    const distance = preset.distance[0] + Math.random() * (preset.distance[1] - preset.distance[0]);
    const duration = preset.duration[0] + Math.random() * (preset.duration[1] - preset.duration[0]);

    const angle = Math.random() * Math.PI * 2;
    const dx = Math.cos(angle) * distance;
    const dy = Math.sin(angle) * distance - 10; // bias upward so they "rise"

    el.style.left = `${x}px`;
    el.style.top  = `${y}px`;
    el.style.setProperty('--s',  `${size}px`);
    el.style.setProperty('--dx', `${dx}px`);
    el.style.setProperty('--dy', `${dy}px`);
    el.style.setProperty('--d',  `${duration}ms`);

    el.innerHTML = SHAPE_VARIANTS[Math.floor(Math.random() * SHAPE_VARIANTS.length)];

    layer.appendChild(el);
    el.addEventListener('animationend', () => el.remove(), { once: true });
}

/**
 * Bind sparkle behavior to an element. Returns a teardown function.
 *
 * Options:
 *   intensity   'default' | 'low'      — preset bundle (see PRESETS).
 *   setGlowVars boolean                — also write --mx/--my custom props
 *                                         on the host (used by CSS radial glow).
 *                                         Default true.
 */
export function attachSparkles(host, { intensity = 'default', setGlowVars = true } = {}) {
    if (typeof window === 'undefined') return () => {};
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return () => {};
    if (window.matchMedia('(hover: none)').matches) return () => {};
    if (host.__sparklesBound) return () => {};
    host.__sparklesBound = true;

    const preset = PRESETS[intensity] || PRESETS.default;

    const layer = document.createElement('div');
    layer.className = 'marquee__sparkles';
    layer.setAttribute('aria-hidden', 'true');
    host.appendChild(layer);

    // Make sure layer can anchor. We don't override existing positioning if
    // the host is already non-static.
    if (getComputedStyle(host).position === 'static') {
        host.style.position = 'relative';
    }

    let active = false;
    let lastSpawn = 0;

    const onEnter = () => {
        active = true;
        host.classList.add('is-hovered');
    };
    const onLeave = () => {
        active = false;
        host.classList.remove('is-hovered');
    };
    const onMove = (e) => {
        const rect = host.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        if (setGlowVars) {
            host.style.setProperty('--mx', `${(x / rect.width)  * 100}%`);
            host.style.setProperty('--my', `${(y / rect.height) * 100}%`);
        }

        if (!active) return;
        const now = performance.now();
        if (now - lastSpawn < preset.interval) return;
        lastSpawn = now;

        const count = preset.perTick[0] + Math.floor(Math.random() * (preset.perTick[1] - preset.perTick[0] + 1));
        for (let i = 0; i < count; i++) {
            const jx = x + (Math.random() - 0.5) * 24;
            const jy = y + (Math.random() - 0.5) * 24;
            spawnSparkle(layer, jx, jy, preset);
        }
    };

    host.addEventListener('mouseenter', onEnter);
    host.addEventListener('mouseleave', onLeave);
    host.addEventListener('mousemove', onMove);

    return () => {
        host.removeEventListener('mouseenter', onEnter);
        host.removeEventListener('mouseleave', onLeave);
        host.removeEventListener('mousemove', onMove);
        layer.remove();
        host.__sparklesBound = false;
    };
}

/**
 * Spawn a single ambient twinkle inside `host` — slow fade-in,
 * pause, slow fade-out. Uses the same `.marquee__sparkle` element so
 * styling is shared; only the animation differs (heroAmbientTwinkle
 * vs. sparklePop), driven by the `.is-ambient` modifier class in CSS.
 */
function spawnAmbientSparkle(host, preset) {
    const el = document.createElement('span');
    el.className = 'marquee__sparkle is-ambient';

    const rect     = host.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    const size     = preset.size[0]     + Math.random() * (preset.size[1]     - preset.size[0]);
    const duration = preset.duration[0] + Math.random() * (preset.duration[1] - preset.duration[0]);
    const x        = Math.random() * rect.width;
    const y        = Math.random() * rect.height;

    el.style.left = `${x}px`;
    el.style.top  = `${y}px`;
    el.style.setProperty('--s', `${size}px`);
    el.style.setProperty('--d', `${duration}ms`);

    el.innerHTML = SHAPE_VARIANTS[Math.floor(Math.random() * SHAPE_VARIANTS.length)];

    host.appendChild(el);
    el.addEventListener('animationend', () => el.remove(), { once: true });
}

/**
 * Bind ambient sparkle behavior to a host. No cursor / hover needed —
 * sparkles appear and fade out on their own at random positions inside
 * the host. Pauses when the tab is hidden so it doesn't burn CPU.
 *
 * Returns a teardown function.
 */
export function attachAmbientSparkles(host, { intensity = 'default' } = {}) {
    if (typeof window === 'undefined') return () => {};
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return () => {};
    if (host.__ambientSparklesBound) return () => {};
    host.__ambientSparklesBound = true;

    const preset = AMBIENT_PRESETS[intensity] || AMBIENT_PRESETS.default;

    if (getComputedStyle(host).position === 'static') {
        host.style.position = 'relative';
    }

    let timer = null;
    let paused = false;

    const scheduleNext = () => {
        if (paused) return;
        const delay = preset.spawnEvery[0] + Math.random() * (preset.spawnEvery[1] - preset.spawnEvery[0]);
        timer = window.setTimeout(() => {
            spawnAmbientSparkle(host, preset);
            scheduleNext();
        }, delay);
    };

    const onVis = () => {
        paused = document.hidden;
        if (!paused) scheduleNext();
        else if (timer) { clearTimeout(timer); timer = null; }
    };
    document.addEventListener('visibilitychange', onVis);

    // Stagger an initial sparkle so visitors see one shortly after landing.
    timer = window.setTimeout(() => {
        spawnAmbientSparkle(host, preset);
        scheduleNext();
    }, 600 + Math.random() * 1200);

    return () => {
        document.removeEventListener('visibilitychange', onVis);
        if (timer) clearTimeout(timer);
        host.__ambientSparklesBound = false;
    };
}

/**
 * Convenience helper: apply sparkles to every match within `scope`.
 * Skips elements already bound (so re-init after Barba swap is safe).
 *
 *   data-sparkles                          → cursor-trailing (default)
 *   data-sparkles="ambient"                → ambient auto-spawn (default preset)
 *   data-sparkles="ambient"
 *     data-sparkles-intensity="soft"       → ambient, sparser
 *   data-sparkles-intensity="low"          → cursor-trailing, small targets
 */
export function initSparkles(scope = document, selector = '[data-sparkles]') {
    scope.querySelectorAll(selector).forEach((el) => {
        const mode      = el.dataset.sparkles;        // 'ambient' if set, else default to cursor
        const intensity = el.dataset.sparklesIntensity || 'default';

        if (mode === 'ambient') {
            attachAmbientSparkles(el, { intensity });
        } else {
            attachSparkles(el, { intensity });
        }
    });
}
