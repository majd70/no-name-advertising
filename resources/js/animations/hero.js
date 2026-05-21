/**
 * Home / Hero section animations.
 *
 * The hero supports two showcase treatments, switched server-side via the
 * `data-hero-mode` attribute on `[data-hero]`:
 *
 *   data-hero-mode="grid"   → 5-tile editorial collage, gentle float, parallax
 *   data-hero-mode="slider" → single-stage crossfade, ~4.5s/slide, pause on hover
 *
 * Shared between both modes:
 *   - eyebrow + headline split-char reveal + sub fade-up
 *   - showcase reveal AFTER the headline reveal completes
 *   - background dot-grid parallax (mouse-follow)
 *   - featured-work cards scale-in on scroll
 *   - prefers-reduced-motion disables ongoing motion (float / slider auto-cycle
 *     / mouse parallax). The initial reveal still plays so the page lands.
 *
 * The returned cleanup tears down listeners + intervals + GSAP context so a
 * Barba navigate-back to home re-inits cleanly with no leaks.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initHeroFx } from '../lib/hero-fx.js';

export function init(container) {
    const root = container || document;
    const hero = root.querySelector('[data-hero]');
    if (!hero) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isTouch        = window.matchMedia('(hover: none)').matches;
    const mode           = hero.dataset.heroMode === 'slider' ? 'slider' : 'grid';

    // Listeners / timers we need to clean up on Barba leave.
    const teardowns = [];

    const ctx = gsap.context(() => {
        const tl = gsap.timeline({ defaults: { ease: 'expo.out' } });

        // ── 1. Text reveal (shared) ─────────────────────────────────
        tl.from('[data-hero-eyebrow]', { y: 20, autoAlpha: 0, duration: 0.6 });

        const chars = hero.querySelectorAll('[data-hero-headline] .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            tl.to(chars, {
                yPercent: 0, opacity: 1,
                duration: 1,
                stagger: { each: 0.018, from: 'start' },
            }, '-=0.2');
        }

        tl.from('[data-hero-sub]', { y: 20, autoAlpha: 0, duration: 0.6 }, '-=0.6');

        // ── 2. Showcase reveal (per mode) ───────────────────────────
        if (mode === 'grid') {
            initGridReveal(hero, tl, prefersReduced, teardowns);
            init3dTilt(hero, prefersReduced, isTouch, teardowns);
        } else {
            initSliderReveal(hero, tl, prefersReduced, teardowns);
        }

        // ── 3. Background dot-grid parallax (shared) ────────────────
        const parallaxBg = hero.querySelector('[data-hero-parallax]');
        const collage    = hero.querySelector('[data-hero-collage]'); // grid mode only

        if (!isTouch && !prefersReduced && (parallaxBg || collage)) {
            const collageX = collage    ? gsap.quickTo(collage,    'x', { duration: 1.4, ease: 'power3.out' }) : null;
            const collageY = collage    ? gsap.quickTo(collage,    'y', { duration: 1.4, ease: 'power3.out' }) : null;
            const bgX      = parallaxBg ? gsap.quickTo(parallaxBg, 'x', { duration: 1.2, ease: 'power3.out' }) : null;
            const bgY      = parallaxBg ? gsap.quickTo(parallaxBg, 'y', { duration: 1.2, ease: 'power3.out' }) : null;

            const onMove = (e) => {
                const rect = hero.getBoundingClientRect();
                const nx = (e.clientX - rect.left) / rect.width  - 0.5;
                const ny = (e.clientY - rect.top)  / rect.height - 0.5;
                if (collageX) collageX(nx * -18);
                if (collageY) collageY(ny * -10);
                if (bgX)      bgX(nx * 30);
                if (bgY)      bgY(ny * 30);
            };
            hero.addEventListener('mousemove', onMove);
            teardowns.push(() => hero.removeEventListener('mousemove', onMove));
        }

        // ── 4. Featured-work cards (below the fold) — scroll reveal ─
        gsap.utils.toArray('[data-anim-image]').forEach((img) => {
            gsap.from(img, {
                scale: 1.15,
                duration: 1.2,
                ease: 'power3.out',
                scrollTrigger: { trigger: img, start: 'top 85%' },
            });
        });

        // ── 5. Ambient FX — meteors, dust, aurora ───────────────────
        const stopFx = initHeroFx(hero);
        teardowns.push(stopFx);
    }, root);

    return () => {
        teardowns.forEach((fn) => { try { fn(); } catch (_) { /* noop */ } });
        ctx.revert();
    };
}

/* =========================================================
   Version A — staggered grid
   ========================================================= */
function initGridReveal(hero, tl, prefersReduced, teardowns) {
    const allTiles = Array.from(hero.querySelectorAll('[data-hero-tile]'));
    // Skip tiles hidden at current breakpoint (tablet hides #2 / #4).
    const tiles    = allTiles.filter((el) => el.offsetParent !== null);
    if (!tiles.length) return;

    gsap.set(tiles, { autoAlpha: 0, y: 28, scale: 0.94 });
    tl.to(tiles, {
        autoAlpha: 1, y: 0, scale: 1,
        duration: 0.9,
        ease: 'expo.out',
        stagger: { each: 0.09, from: 'start' },
        onComplete: () => {
            if (prefersReduced) return;
            // Independent float loops — different range / period / phase
            // so the group never syncs into one bob.
            tiles.forEach((tile, i) => {
                const range    = 6 + (i % 3) * 2;          // 6, 8, 10, 6, 8 px
                const duration = 4.5 + (i * 0.7);          // staggered period
                const t = gsap.to(tile, {
                    y: `+=${range}`,
                    duration,
                    ease: 'sine.inOut',
                    repeat: -1,
                    yoyo: true,
                    delay: i * 0.18,
                });
                teardowns.push(() => t.kill());
            });
        },
    }, '-=0.45');
}

/* =========================================================
   3D tilt on hover — applies to grid tiles flagged with
   [data-tilt-3d]. The wrapper has CSS perspective; we rotate
   the inner <img> so the floating tile container can continue
   its yoyo y-translation independently without fighting us.
   ========================================================= */
function init3dTilt(hero, prefersReduced, isTouch, teardowns) {
    if (prefersReduced || isTouch) return;
    const tiles = hero.querySelectorAll('[data-tilt-3d]');
    if (!tiles.length) return;

    tiles.forEach((tile) => {
        const img = tile.querySelector('img');
        if (!img) return;

        // Single source of truth for the transform values. We tween THIS
        // plain object and write a composed `transform` string on every
        // frame. Doing it this way avoids the "scale not eligible for
        // reset" warning that GSAP throws when multiple quickTo's on the
        // same DOM target fight over the transform matrix.
        const state = { rotX: 0, rotY: 0, sc: 1, z: 0 };
        const applyTransform = () => {
            img.style.transform =
                `translateZ(${state.z}px) ` +
                `rotateX(${state.rotX}deg) rotateY(${state.rotY}deg) ` +
                `scale(${state.sc})`;
        };

        const MAX_ROT_Y = 14;   // ±14° around Y
        const MAX_ROT_X = 11;   // ±11° around X
        const LIFT_Z    = 36;   // px forward
        const HOVER_SC  = 1.05;

        let tween = null;
        const ease = 'power3.out';

        const onMove = (e) => {
            const r = tile.getBoundingClientRect();
            const nx = (e.clientX - r.left) / r.width  - 0.5;  // -0.5..0.5
            const ny = (e.clientY - r.top)  / r.height - 0.5;
            if (tween) tween.kill();
            tween = gsap.to(state, {
                rotY: nx * MAX_ROT_Y * 2,
                rotX: -ny * MAX_ROT_X * 2,
                sc:   HOVER_SC,
                z:    LIFT_Z,
                duration: 0.5,
                ease,
                onUpdate: applyTransform,
            });
        };

        const onLeave = () => {
            if (tween) tween.kill();
            tween = gsap.to(state, {
                rotX: 0, rotY: 0, sc: 1, z: 0,
                duration: 0.7,
                ease,
                onUpdate: applyTransform,
            });
        };

        tile.addEventListener('mousemove', onMove);
        tile.addEventListener('mouseleave', onLeave);
        teardowns.push(() => {
            tile.removeEventListener('mousemove', onMove);
            tile.removeEventListener('mouseleave', onLeave);
            if (tween) tween.kill();
        });
    });
}

/* =========================================================
   Version B — slow crossfade slider
   ========================================================= */
function initSliderReveal(hero, tl, prefersReduced, teardowns) {
    const stage = hero.querySelector('.hero-slider__stage');
    const slider = hero.querySelector('[data-hero-slider]');
    const slides = Array.from(hero.querySelectorAll('[data-hero-slide]'));
    const dots   = Array.from(hero.querySelectorAll('.hero-slider__dot'));
    const label  = hero.querySelector('[data-hero-slider-label]');
    if (!slider || !slides.length) return;

    // Background mode — the slider IS the canvas, so fade it in early and
    // quietly (no scale) so by the time the headline reveals, the imagery is
    // already painted behind. Starts at the timeline origin in parallel with
    // the eyebrow.
    gsap.set(slider, { autoAlpha: 0 });
    tl.to(slider, {
        autoAlpha: 1,
        duration: 1.4,
        ease: 'sine.out',
    }, 0);

    if (slides.length < 2 || prefersReduced) return; // static — first slide only

    // ── Crossfade rotation ─────────────────────────────────────────
    let idx       = 0;
    let timer     = null;
    const INTERVAL = 4500;   // ms per slide (visible time)
    const FADE     = 1.0;    // s crossfade duration

    function go(next) {
        if (next === idx) return;
        const cur = slides[idx];
        const nxt = slides[next];
        gsap.to(cur, { opacity: 0, duration: FADE, ease: 'sine.inOut', overwrite: 'auto' });
        gsap.to(nxt, { opacity: 1, duration: FADE, ease: 'sine.inOut', overwrite: 'auto' });
        cur.setAttribute('aria-hidden', 'true');
        nxt.setAttribute('aria-hidden', 'false');
        dots[idx]?.classList.remove('is-active');
        dots[next]?.classList.add('is-active');

        if (label) {
            const newLabel = nxt.dataset.slideLabel || '';
            // Quick blur-fade swap so the label change doesn't snap.
            gsap.to(label, {
                autoAlpha: 0,
                duration: 0.25,
                ease: 'sine.in',
                onComplete: () => {
                    label.textContent = newLabel;
                    gsap.to(label, { autoAlpha: 1, duration: 0.4, ease: 'sine.out', delay: 0.05 });
                },
            });
        }
        idx = next;
    }

    function tick() {
        go((idx + 1) % slides.length);
    }
    function start() {
        if (timer) return;
        timer = window.setInterval(tick, INTERVAL);
    }
    function stop() {
        if (!timer) return;
        clearInterval(timer);
        timer = null;
    }

    // Pause on hover and when the tab is hidden (battery + perf).
    if (stage) {
        stage.addEventListener('mouseenter', stop);
        stage.addEventListener('mouseleave', start);
        teardowns.push(() => stage.removeEventListener('mouseenter', stop));
        teardowns.push(() => stage.removeEventListener('mouseleave', start));
    }
    const onVis = () => (document.hidden ? stop() : start());
    document.addEventListener('visibilitychange', onVis);
    teardowns.push(() => document.removeEventListener('visibilitychange', onVis));

    // Wait until the reveal lands before starting the loop so the first
    // crossfade isn't competing with the scale-in.
    const startDelay = window.setTimeout(start, 1400);
    teardowns.push(() => clearTimeout(startDelay));
    teardowns.push(stop);
}
