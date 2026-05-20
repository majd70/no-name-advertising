/**
 * Marquee speed control + pause-on-hover.
 *
 * - On init, sets a per-marquee --marquee-speed based on track width so
 *   longer content scrolls at a consistent visual pace.
 * - On hover, the marquee pauses (animation-play-state: paused) so the user
 *   can read the content. Resumes on mouseleave.
 *
 * The CSS keyframes `marquee` / `marquee-rtl` in app.css use the
 * `--marquee-speed` custom property as the animation duration.
 */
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
    });
}
