export function initInputCore(tokenCore) {

    window.addEventListener('keydown', (e) => {
        const token = tokenCore.selected;
        if (!token) return;

        let x = parseInt(token.dataset.x, 10) || 1;
        let y = parseInt(token.dataset.y, 10) || 1;

        let moved = false;

        switch (e.key) {
            case 'ArrowUp':    y--; moved = true; break;
            case 'ArrowDown':  y++; moved = true; break;
            case 'ArrowLeft':  x--; moved = true; break;
            case 'ArrowRight': x++; moved = true; break;
            default: return;
        }

        if (!moved) return;

        // Garantir que não saia dos limites do mapa (mínimo 1)
        x = Math.max(1, x);
        y = Math.max(1, y);

        token.dataset.x = x;
        token.dataset.y = y;

        token.style.left = `calc((${x} - 0.5) * var(--cell-size))`;
        token.style.top  = `calc((${y} - 0.5) * var(--cell-size))`;

        // ⏳ LOG
        window.addTimelineEvent?.({
            tipo: 'move',
            texto: `${token.dataset.name || 'Entidade'} se moveu via teclado`
        });

        e.preventDefault();
    });
}
