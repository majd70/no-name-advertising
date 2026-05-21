/**
 * Marquee speed control + hover sparkles.
 *
 * - On init, sets a per-marquee --marquee-speed based on track width so
 *   longer content scrolls at a consistent visual pace.
 * - On hover, the marquee pauses (animation-play-state: paused) so the user
 *   can read the content, and a sparkle/star burst follows the cursor.
 *   The marquee also picks up a soft radial glow centred on the pointer.
 *
 * The CSS keyframes `marquee` / `marquee-rtl` in app.css use the
 * `--marquee-speed` custom property as the animation duration; the sparkle
 * layer (`.marquee__sparkles`) is injected here and individual sparkle
 * elements use the `sparklePop` keyframes for entrance/exit.
 *
 * Why: this is a polish layer the user asked for — it should feel playful
 * without harming readability, so sparkles auto-clean up after their
 * animation and the layer is pointer-events: none.
 */

const SPARKLE_SVG = `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M12 0 L13.6 8.4 L22 10 L13.6 11.6 L12 20 L10.4 11.6 L2 10 L10.4 8.4 Z" />
</svg>`;

const SHAPE_VARIANTS = [
    SPARKLE_SVG,
    // Tiny 4-point star (sharper, more "pop")
    `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2 L14 10 L22 12 L14 14 L12 22 L10 14 L2 12 L10 10 Z" />
    </svg>`,
    // Dot — fills the space between stars for a richer particle field
    `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <circle cx="12" cy="12" r="5" />
    </svg>`,
];

const prefersReducedMotion =
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function spawnSparkle(layer, x, y) {
    const el = document.createElement('span');
    el.className = 'marquee__sparkle';

    // Random size, drift direction, and duration so each burst looks organic.
    const size = 8 + Math.random() * 14;           // 8–22px
    const angle = Math.random() * Math.PI * 2;
    const distance = 18 + Math.random() * 38;      // 18–56px drift
    const dx = Math.cos(angle) * distance;
    const dy = Math.sin(angle) * distance - 10;    // bias upward
    const duration = 700 + Math.random() * 600;    // 700–1300ms

    el.style.left = `${x}px`;
    el.style.top = `${y}px`;
    el.style.setProperty('--s', `${size}px`);
    el.style.setProperty('--dx', `${dx}px`);
    el.style.setProperty('--dy', `${dy}px`);
    el.style.setProperty('--d', `${duration}ms`);

    el.innerHTML = SHAPE_VARIANTS[Math.floor(Math.random() * SHAPE_VARIANTS.length)];

    layer.appendChild(el);
    // Animation is forwards, so remove the node once it finishes to avoid
    // unbounded DOM growth during a long hover.
    el.addEventListener('animationend', () => el.remove(), { once: true });
}

function attachSparkles(m) {
    if (prefersReducedMotion) return () => {};

    const layer = document.createElement('div');
    layer.className = 'marquee__sparkles';
    layer.setAttribute('aria-hidden', 'true');
    m.appendChild(layer);

    let active = false;
    let lastSpawn = 0;
    // Throttle: at most one sparkle per ~40ms of pointer travel so a slow
    // hover still feels alive but a fast sweep doesn't carpet-bomb the DOM.
    const SPAWN_INTERVAL = 40;

    const onEnter = () => {
        active = true;
        m.classList.add('is-hovered');
    };
    const onLeave = () => {
        active = false;
        m.classList.remove('is-hovered');
    };
    const onMove = (e) => {
        const rect = m.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        m.style.setProperty('--mx', `${(x / rect.width) * 100}%`);
        m.style.setProperty('--my', `${(y / rect.height) * 100}%`);

        if (!active) return;
        const now = performance.now();
        if (now - lastSpawn < SPAWN_INTERVAL) return;
        lastSpawn = now;

        // Spawn 1–2 sparkles per tick, offset slightly so the burst has volume.
        const count = 1 + Math.floor(Math.random() * 2);
        for (let i = 0; i < count; i++) {
            const jx = x + (Math.random() - 0.5) * 24;
            const jy = y + (Math.random() - 0.5) * 24;
            spawnSparkle(layer, jx, jy);
        }
    };

    m.addEventListener('mouseenter', onEnter);
    m.addEventListener('mouseleave', onLeave);
    m.addEventListener('mousemove', onMove);

    return () => {
        m.removeEventListener('mouseenter', onEnter);
        m.removeEventListener('mouseleave', onLeave);
        m.removeEventListener('mousemove', onMove);
        layer.remove();
    };
}

export function initMarquees(scope = document) {
    scope.querySelectorAll('[data-marquee]').forEach((m) => {
        if (m.__marqueeBound) return;
        m.__marqueeBound = true;

        const tracks = m.querySelectorAll('.marquee__track');
        if (!tracks.length) return;

        const update = () => {
            const baseSpeed = Math.max(20, tracks[0].scrollWidth / 80);
            tracks.forEach((t) => t.style.setProperty('--marquee-speed', baseSpeed + 's'));
        };
        update();
        window.addEventListener('resize', update);

        m.addEventListener('mouseenter', () => {
            tracks.forEach((t) => { t.style.animationPlayState = 'paused'; });
        });
        m.addEventListener('mouseleave', () => {
            tracks.forEach((t) => { t.style.animationPlayState = 'running'; });
        });

        attachSparkles(m);
    });
}
