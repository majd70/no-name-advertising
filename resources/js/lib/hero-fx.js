/**
 * Hero ambient FX — drifting dust + smoke wisps.
 *
 * Spawns short-lived DOM nodes into:
 *   [data-hero-fx-smoke]  → a thick wisp crosses every ~0.8-2 s
 *   [data-hero-fx-dust]   → a mote spawns every ~600-1400 ms
 *
 * All visuals come from CSS keyframes; this module only:
 *   - picks per-instance start point / size / duration
 *   - writes them as CSS custom properties on the new element
 *   - removes the node on `animationend` so DOM never grows unbounded
 *
 * Aurora + the persistent fog source are pure CSS (no JS needed).
 *
 * Honors prefers-reduced-motion and pauses while the tab is hidden so we
 * don't burn cycles on background tabs.
 *
 *   const stop = initHeroFx(heroElement);
 *   stop(); // teardown on barba leave
 */

function rand(min, max) {
    return min + Math.random() * (max - min);
}

function spawnSmoke(layer) {
    const el = document.createElement('span');
    el.className = 'hero-smoke';

    // Vertical position — full hero range so the smoke fills the area
    // around AND across the headline, not just the gap above it.
    const startY   = rand(5, 90);          // % of hero height
    const width    = rand(560, 960);       // px — long elliptical shape, large
    const height   = rand(240, 420);       // taller too, so it engulfs text
    const duration = rand(12, 20) * 1000;  // 12-20s — slow enough to feel atmospheric
    const blur     = rand(28, 50);
    const inkAlpha = rand(0.20, 0.38);     // dense; CSS multiplies into the page
    const driftY   = rand(-50, 50);        // px vertical wobble end-to-end
    const scaleIn  = rand(0.7, 1.05);
    const scaleOut = rand(1.4, 1.9);

    el.style.setProperty('--start-y',   startY + '%');
    el.style.setProperty('--w',         width + 'px');
    el.style.setProperty('--h',         height + 'px');
    el.style.setProperty('--duration',  duration + 'ms');
    el.style.setProperty('--blur',      blur + 'px');
    el.style.setProperty('--ink-alpha', inkAlpha);
    el.style.setProperty('--drift-y',   driftY + 'px');
    el.style.setProperty('--scale-in',  scaleIn);
    el.style.setProperty('--scale-out', scaleOut);

    layer.appendChild(el);
    el.addEventListener('animationend', () => el.remove(), { once: true });
}

function spawnDust(layer) {
    const el = document.createElement('span');
    el.className = 'hero-dust';

    const size       = rand(2, 4);
    const startX     = rand(0, 100);    // %
    const startY     = rand(85, 110);   // start below the fold, drift up
    const duration   = rand(11, 18);    // seconds (slow drift)
    const driftX     = rand(-40, 40);
    const driftY     = rand(-220, -120);
    const maxOpacity = rand(0.18, 0.40);

    el.style.setProperty('--size',       size + 'px');
    el.style.setProperty('--start-x',    startX + '%');
    el.style.setProperty('--start-y',    startY + '%');
    el.style.setProperty('--duration',   duration + 's');
    el.style.setProperty('--drift-x',    driftX + 'px');
    el.style.setProperty('--drift-y',    driftY + 'px');
    el.style.setProperty('--max-opacity', maxOpacity);

    layer.appendChild(el);
    el.addEventListener('animationend', () => el.remove(), { once: true });
}

export function initHeroFx(hero) {
    if (!hero) return () => {};
    if (typeof window === 'undefined') return () => {};
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return () => {};

    const dustLayer  = hero.querySelector('[data-hero-fx-dust]');
    const smokeLayer = hero.querySelector('[data-hero-fx-smoke]');
    if (!dustLayer && !smokeLayer) return () => {};

    let dustTimer  = null;
    let smokeTimer = null;
    let paused     = false;

    // Dust cadence: light continuous stream so the air always feels alive.
    const scheduleDust = () => {
        if (paused || !dustLayer) return;
        const delay = rand(600, 1400);
        dustTimer = window.setTimeout(() => {
            spawnDust(dustLayer);
            scheduleDust();
        }, delay);
    };

    // Smoke cadence: a new wisp launches every 0.8-2s so 6-10 are always
    // in flight (each lives 12-20s). They start from the text side and
    // drift across toward the imagery — a thick continuous flow rather
    // than discrete puffs.
    const scheduleSmoke = () => {
        if (paused || !smokeLayer) return;
        const delay = rand(800, 2000);
        smokeTimer = window.setTimeout(() => {
            spawnSmoke(smokeLayer);
            scheduleSmoke();
        }, delay);
    };

    // Kick off after the text reveal lands. Seed a thick initial cloud so
    // the layer is already saturated by the time visitors finish reading.
    const initialDelay = window.setTimeout(() => {
        scheduleDust();
        scheduleSmoke();
        if (smokeLayer) {
            for (let i = 0; i < 5; i++) {
                window.setTimeout(() => spawnSmoke(smokeLayer), i * 500);
            }
        }
    }, 900);

    // Tab visibility: pause spawning when hidden (saves CPU + battery).
    const onVis = () => {
        paused = document.hidden;
        if (!paused) {
            scheduleDust();
            scheduleSmoke();
        } else {
            if (dustTimer)  clearTimeout(dustTimer);
            if (smokeTimer) clearTimeout(smokeTimer);
            dustTimer  = null;
            smokeTimer = null;
        }
    };
    document.addEventListener('visibilitychange', onVis);

    return () => {
        clearTimeout(initialDelay);
        if (dustTimer)  clearTimeout(dustTimer);
        if (smokeTimer) clearTimeout(smokeTimer);
        document.removeEventListener('visibilitychange', onVis);
        if (dustLayer)  dustLayer.innerHTML  = '';
        if (smokeLayer) smokeLayer.innerHTML = '';
    };
}
