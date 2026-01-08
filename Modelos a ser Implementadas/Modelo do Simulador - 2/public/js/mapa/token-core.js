export function initTokenCore(map) {

    let selected = null;
    let dragging = null;

    function updatePosition(token, x, y) {
        // ensure x/y are integers and fallback to 1 if invalid
        x = Number.isFinite(Number(x)) ? parseInt(x, 10) : 1;
        y = Number.isFinite(Number(y)) ? parseInt(y, 10) : 1;
        token.dataset.x = x;
        token.dataset.y = y;
        token.style.left = `calc((${x} - 0.5) * var(--cell-size))`;
        token.style.top  = `calc((${y} - 0.5) * var(--cell-size))`;
    }

    map.mapEl.addEventListener('click', (e) => {
        const token = e.target.closest('.token');

        if (token) {
            if (selected) selected.classList.remove('selected');
            selected = token;
            token.classList.add('selected');
            return;
        }

        if (!selected || dragging) return;

        const { x, y } = map.getCellFromEvent(e);
        updatePosition(selected, x, y);
        map.showHighlight(x, y);
        setTimeout(map.hideHighlight, 250);
    });

    map.mapEl.addEventListener('mousedown', (e) => {
        const token = e.target.closest('.token');
        if (!token || token.dataset.draggable !== '1') return;

        e.preventDefault();
        dragging = token;
        token.classList.add('dragging');

        function move(ev) {
            const { x, y } = map.getCellFromEvent(ev);
            updatePosition(token, x, y);
            map.showHighlight(x, y);
        }

        function up() {
            document.removeEventListener('mousemove', move);
            document.removeEventListener('mouseup', up);
            token.classList.remove('dragging');
            map.hideHighlight();
            dragging = null;
        }

        document.addEventListener('mousemove', move);
        document.addEventListener('mouseup', up);
    });

    return {
        get selected() {
            return selected;
        }
    };
}
