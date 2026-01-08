export function initInputCore(tokenCore) {

    window.addEventListener('keydown', (e) => {
        const token = tokenCore.selected;
        if (!token) return;

        let x = parseInt(token.dataset.x, 10);
        let y = parseInt(token.dataset.y, 10);

        // Fallback to 1 when values are missing/invalid
        if (!Number.isFinite(x)) x = 1;
        if (!Number.isFinite(y)) y = 1;

        switch (e.key) {
            case 'ArrowUp':    y = Math.max(1, y - 1); break;
            case 'ArrowDown':  y = y + 1; break;
            case 'ArrowLeft':  x = Math.max(1, x - 1); break;
            case 'ArrowRight': x = x + 1; break;
            default: return;
        }

        token.style.left = `calc((${x} - 0.5) * var(--cell-size))`;
        token.style.top  = `calc((${y} - 0.5) * var(--cell-size))`;
        token.dataset.x = x;
        token.dataset.y = y;

        e.preventDefault();
    });
}
