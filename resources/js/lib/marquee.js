/**
 * Marquee speed control + pause-on-hover.
 * The actual scrolling is done by the CSS `@keyframes marquee` animation;
 * this module just sets a `--marquee-speed` based on track width so longer
 * content scrolls more slowly.
 */
export function initMarquees(scope = document) {
    scope.querySelectorAll('[data-marquee]').forEach((m) => {
        if (m.__marqueeBound) return;
        m.__marqueeBound = true;

        const track = m.querySelector('.marquee__track');
        if (!track) return;

        const update = () => {
            // ~80px per second feels right.
            const speed = Math.max(20, track.scrollWidth / 80);
            track.style.setProperty('--marquee-speed', speed + 's');
        };
        update();
        window.addEventListener('resize', update);

        m.addEventListener('mouseenter', () => {
            m.querySelectorAll('.marquee__track').forEach((t) => t.style.animationPlayState = 'paused');
        });
        m.addEventListener('mouseleave', () => {
            m.querySelectorAll('.marquee__track').forEach((t) => t.style.animationPlayState = 'running');
        });
    });
}
