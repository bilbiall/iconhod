/* Custom cursor: a small gold ring that grows over links and images (desktop only) */
export function init() {
    const cursor = document.querySelector('.cursor');
    if (!cursor) return;
    const label = cursor.querySelector('.cursor-label');
    let x = -100, y = -100, cx = x, cy = y;

    window.addEventListener('mousemove', (e) => {
        x = e.clientX;
        y = e.clientY;
        cursor.classList.add('is-visible');
    }, { passive: true });
    document.addEventListener('mouseleave', () => cursor.classList.remove('is-visible'));

    document.addEventListener('mouseover', (e) => {
        const media = e.target.closest('[data-cursor="media"]');
        const link = e.target.closest('a, button, [data-cursor="link"], input[type="range"], label, select');
        cursor.classList.toggle('is-media', !!media);
        cursor.classList.toggle('is-link', !media && !!link);
        label.textContent = media?.dataset.cursorLabel || '';
    });

    const tick = () => {
        cx += (x - cx) * 0.2;
        cy += (y - cy) * 0.2;
        cursor.style.transform = `translate3d(${cx}px, ${cy}px, 0)`;
        requestAnimationFrame(tick);
    };
    tick();
}
