export function initMapCore() {

    const mapEl = document.querySelector('.map');
    const highlight = document.querySelector('.cell-highlight');
    const vtt = document.querySelector('.vtt');

    if (!mapEl || !highlight || !vtt) {
        console.warn('[map-core] elementos não encontrados');
        return null;
    }

    mapEl.tabIndex = 0;
    mapEl.focus();

    function getCellSize() {
        return parseFloat(getComputedStyle(vtt).getPropertyValue('--cell-size')) || 50;
    }

    function getCellFromEvent(evt) {
        const rect = mapEl.getBoundingClientRect();
        const cell = getCellSize();

        return {
            x: Math.floor((evt.clientX - rect.left) / cell) + 1,
            y: Math.floor((evt.clientY - rect.top) / cell) + 1
        };
    }

    function showHighlight(x, y) {
        highlight.style.left = `calc((${x} - 1) * var(--cell-size))`;
        highlight.style.top  = `calc((${y} - 1) * var(--cell-size))`;
        highlight.classList.add('visible');
    }

    function hideHighlight() {
        highlight.classList.remove('visible');
    }

    return {
        mapEl,
        getCellFromEvent,
        showHighlight,
        hideHighlight
    };
}
