/**
 * Marquee speed control + hover sparkles.
 *
 * - On init, sets a per-marquee --marquee-speed based on track width so
 *   longer content scrolls at a consistent visual pace.
 * - On hover, the marquee pauses (animation-play-state: paused) so the user
 *   can read the content, and a sparkle/star burst follows the cursor
 *   (delegated to lib/sparkles.js so the same effect can be reused on cards).
 *
 * The CSS keyframes `marquee` / `marquee-rtl` in app.css use the
 * `--marquee-speed` custom property as the animation duration.
 */
import { attachSparkles } from './sparkles.js';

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

        attachSparkles(m, { intensity: 'default' });
    });
}
