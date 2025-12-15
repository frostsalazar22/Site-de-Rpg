function createTotem(x, y) {
  const map = document.getElementById('map-area');
  const totem = document.createElement('div');
  totem.className = 'totem';

  const pos = snapToGrid(x, y);
  totem.style.left = pos.x + 'px';
  totem.style.top  = pos.y + 'px';

  enableDrag(totem);
  map.appendChild(totem);
}

function enableDrag(el) {
  let dragging = false;

  el.addEventListener('mousedown', e => {
    dragging = true;
    el.style.cursor = 'grabbing';
  });

  document.addEventListener('mousemove', e => {
    if (!dragging) return;
    const rect = document.getElementById('map-area').getBoundingClientRect();
    const pos = snapToGrid(e.clientX - rect.left, e.clientY - rect.top);
    el.style.left = pos.x + 'px';
    el.style.top  = pos.y + 'px';
  });

  document.addEventListener('mouseup', () => {
    dragging = false;
    el.style.cursor = 'grab';
  });
}

// Clique para criar totem
document.addEventListener('DOMContentLoaded', () => {
  const map = document.getElementById('map-area');
  map.addEventListener('dblclick', e => {
    const rect = map.getBoundingClientRect();
    createTotem(e.clientX - rect.left, e.clientY - rect.top);
  });
});
