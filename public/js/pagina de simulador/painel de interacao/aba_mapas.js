// ======================= ABA DE MAPAS — Frost RPG =======================
document.addEventListener('DOMContentLoaded', () => {
  const mapasTabRoot = document.getElementById('aba-mapas');
  const mapEl = document.querySelector('.map');
  const vttEl = document.querySelector('.vtt');
  const mapImage = document.getElementById('map-image');
  const gridEl = document.querySelector('.grid');
  const lightingOverlay = document.getElementById('lightingOverlay');
  const paintLayer = document.getElementById('paintLayer');
  const fogLayer = document.getElementById('fogLayer');
  const measureLayer = document.getElementById('measureLayer');
  const coordsHud = document.getElementById('coordsHud');
  const rangeIndicator = document.getElementById('rangeIndicator');

  if (!mapasTabRoot || !mapEl || !vttEl || !mapImage || !gridEl || !lightingOverlay || !paintLayer || !fogLayer || !measureLayer) return;

  const state = {
    zoom: 1,
    currentTool: 'select',
    gridSize: parseInt(getComputedStyle(vttEl).getPropertyValue('--cell-size'), 10) || 50,
    notifications: true,
    snapToGrid: true,
    showCoords: false,
    autoRoll: false,
    diceAnimation: true,
    diceSound: true,
    dicePublic: true,
    ambientSound: true,
    visibilityRange: true,
    visibilityLos: false,
    totemScaleWithZoom: true,
    totemAutoResize: true,
    tokenShape: 'circle',
    tokenBorderStyle: 'double',
    totemSizeScale: 1,
    tokenColors: {
      player: '#10b981',
      enemy: '#ef4444',
      neutral: '#64748b'
    },
    effects: {
      glow: true,
      shadow: true,
      activeAnim: true,
      showLevel: true,
      showHp: true
    }
  };

  const toolState = {
    isDrawing: false,
    drawPrev: null,
    measureStart: null
  };

  const paintCtx = paintLayer.getContext('2d');
  const fogCtx = fogLayer.getContext('2d');
  const measureCtx = measureLayer.getContext('2d');

  function notify(text, tipo = 'move') {
    if (!state.notifications) return;
    window.addTimelineEvent?.({ tipo, texto: text });
  }

  function getTokens() {
    return Array.from(document.querySelectorAll('.token'));
  }

  function getTokenCategory(token) {
    if (token.classList.contains('enemy')) return 'enemy';
    if (token.classList.contains('neutral')) return 'neutral';
    return 'player';
  }

  function resizeLayers() {
    const rect = mapEl.getBoundingClientRect();
    [paintLayer, fogLayer, measureLayer].forEach((canvas) => {
      canvas.width = Math.max(1, Math.floor(rect.width));
      canvas.height = Math.max(1, Math.floor(rect.height));
    });
  }

  function getMapPoint(event) {
    const rect = mapEl.getBoundingClientRect();
    return {
      x: event.clientX - rect.left,
      y: event.clientY - rect.top,
      rect
    };
  }

  function getCellFromPoint(pointX, pointY) {
    const x = state.snapToGrid ? Math.floor(pointX / state.gridSize) + 1 : (pointX / state.gridSize) + 1;
    const y = state.snapToGrid ? Math.floor(pointY / state.gridSize) + 1 : (pointY / state.gridSize) + 1;
    return {
      x: Math.max(1, x),
      y: Math.max(1, y)
    };
  }

  function updateMapMeta() {
    const preview = document.getElementById('map-current-preview');
    const nameEl = document.getElementById('map-current-name');
    const metaEl = document.getElementById('map-current-meta');
    const gridMeta = document.querySelector('[data-state="grid"]');

    if (preview) preview.src = mapImage.src;

    if (nameEl) {
      const src = mapImage.getAttribute('src') || '';
      const mapName = src.split('/').pop() || 'Mapa Principal';
      nameEl.textContent = decodeURIComponent(mapName);
    }

    if (metaEl) {
      const w = mapImage.naturalWidth || Math.round(mapEl.clientWidth);
      const h = mapImage.naturalHeight || Math.round(mapEl.clientHeight);
      metaEl.textContent = `${w}x${h} • Grid ${state.gridSize}px`;
    }

    if (gridMeta) {
      gridMeta.textContent = `Grid: ${state.gridSize}px`;
    }
  }

  function setZoom(nextZoom) {
    state.zoom = Math.min(2, Math.max(0.5, nextZoom));
    vttEl.style.setProperty('--map-zoom', String(state.zoom));

    const zoomPct = `${Math.round(state.zoom * 100)}%`;
    const zoomDisplay = document.querySelector('[data-state="zoom"]');
    const zoomFooter = document.querySelector('[data-state="zoom-footer"]');

    if (zoomDisplay) zoomDisplay.textContent = zoomPct;
    if (zoomFooter) zoomFooter.textContent = `Zoom: ${zoomPct}`;

    if (state.totemScaleWithZoom) {
      vttEl.style.setProperty('--token-zoom-scale', '1');
    } else {
      vttEl.style.setProperty('--token-zoom-scale', String(1 / state.zoom));
    }
  }

  function applyLighting(mode) {
    lightingOverlay.classList.remove('is-day', 'is-torch', 'is-dark', 'is-candle');
    lightingOverlay.classList.add(mode);
  }

  function applyTotemVisuals() {
    const tokens = getTokens();

    vttEl.style.setProperty('--token-size-scale', String(state.totemSizeScale));

    tokens.forEach((token) => {
      token.classList.remove('shape-square', 'shape-hex', 'shape-star', 'border-simple', 'border-none', 'border-neon');
      token.classList.remove('effect-glow', 'effect-shadow', 'effect-active-anim');

      if (state.tokenShape === 'square') token.classList.add('shape-square');
      if (state.tokenShape === 'hex') token.classList.add('shape-hex');
      if (state.tokenShape === 'star') token.classList.add('shape-star');

      if (state.tokenBorderStyle === 'simple') token.classList.add('border-simple');
      if (state.tokenBorderStyle === 'none') token.classList.add('border-none');
      if (state.tokenBorderStyle === 'neon') token.classList.add('border-neon');

      if (state.effects.glow) token.classList.add('effect-glow');
      if (state.effects.shadow) token.classList.add('effect-shadow');
      if (state.effects.activeAnim) token.classList.add('effect-active-anim');

      const category = getTokenCategory(token);
      const color = state.tokenColors[category] || state.tokenColors.player;
      token.style.borderColor = color;
      token.style.color = color;

      const levelValue = token.dataset.level || '1';
      let levelEl = token.querySelector('.token-level');

      if (state.effects.showLevel) {
        if (!levelEl) {
          levelEl = document.createElement('div');
          levelEl.className = 'token-level';
          token.appendChild(levelEl);
        }
        levelEl.textContent = `Lv ${levelValue}`;
      } else if (levelEl) {
        levelEl.remove();
      }

      const hpValue = Math.max(0, Math.min(100, parseInt(token.dataset.hp || '100', 10) || 100));
      let hpBar = token.querySelector('.token-hp');

      if (state.effects.showHp) {
        if (!hpBar) {
          hpBar = document.createElement('div');
          hpBar.className = 'token-hp';
          hpBar.innerHTML = '<span></span>';
          token.appendChild(hpBar);
        }
        const inner = hpBar.querySelector('span');
        if (inner) inner.style.setProperty('--hp-value', `${hpValue}%`);
      } else if (hpBar) {
        hpBar.remove();
      }
    });
  }

  function rollD20(reason) {
    if (!state.autoRoll) return;
    const result = Math.floor(Math.random() * 20) + 1;

    if (state.diceSound && window.AudioContext) {
      try {
        const audioCtx = new AudioContext();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'triangle';
        osc.frequency.value = 420;
        gain.gain.value = 0.025;
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.08);
      } catch (_) {
        // sem áudio disponível
      }
    }

    const text = `Rolagem d20 (${reason}): ${result}`;
    if (state.dicePublic) {
      notify(text, 'magic');
    } else {
      console.log('[rolagem privada]', text);
    }
  }

  function drawLineOnCanvas(ctx, from, to, options = {}) {
    ctx.beginPath();
    ctx.moveTo(from.x, from.y);
    ctx.lineTo(to.x, to.y);
    ctx.lineCap = 'round';
    ctx.lineWidth = options.size || 4;
    ctx.strokeStyle = options.color || '#38bdf8';
    ctx.globalCompositeOperation = options.mode || 'source-over';
    ctx.stroke();
  }

  function addTokenAt(cellX, cellY) {
    const token = document.createElement('div');
    token.className = 'token player';
    token.dataset.id = `new-${Date.now()}`;
    token.dataset.name = 'Novo Token';
    token.dataset.draggable = '1';
    token.dataset.x = String(Math.round(cellX));
    token.dataset.y = String(Math.round(cellY));
    token.dataset.hp = '100';
    token.dataset.level = '1';
    token.setAttribute('role', 'button');
    token.setAttribute('aria-label', 'Novo Token');
    token.style.left = `calc((${Math.round(cellX)} - 0.5) * var(--cell-size))`;
    token.style.top = `calc((${Math.round(cellY)} - 0.5) * var(--cell-size))`;

    const image = document.createElement('img');
    image.src = mapImage.src;
    image.alt = 'Novo Token';
    image.draggable = false;
    token.appendChild(image);

    mapEl.appendChild(token);
    applyTotemVisuals();
    notify(`Novo token adicionado em (${Math.round(cellX)}, ${Math.round(cellY)})`, 'move');
  }

  function clearMeasure() {
    measureCtx.clearRect(0, 0, measureLayer.width, measureLayer.height);
  }

  function updateRangeIndicator() {
    if (!state.visibilityRange) {
      rangeIndicator.classList.remove('visible');
      return;
    }

    const selected = document.querySelector('.token.selected');
    if (!selected) {
      rangeIndicator.classList.remove('visible');
      return;
    }

    const x = parseFloat(selected.dataset.x || '1');
    const y = parseFloat(selected.dataset.y || '1');
    const radiusCells = 6;
    const diameter = radiusCells * 2 * state.gridSize;

    rangeIndicator.style.width = `${diameter}px`;
    rangeIndicator.style.height = `${diameter}px`;
    rangeIndicator.style.left = `calc((${x} - ${radiusCells + 0.5}) * var(--cell-size))`;
    rangeIndicator.style.top = `calc((${y} - ${radiusCells + 0.5}) * var(--cell-size))`;
    rangeIndicator.classList.add('visible');
  }

  function updateLosOverlay() {
    if (!state.visibilityLos) {
      lightingOverlay.style.clipPath = '';
      return;
    }

    const selected = document.querySelector('.token.selected');
    if (!selected) return;

    const x = parseFloat(selected.dataset.x || '1');
    const y = parseFloat(selected.dataset.y || '1');
    const px = (x - 0.5) * state.gridSize;
    const py = (y - 0.5) * state.gridSize;
    lightingOverlay.style.clipPath = `circle(${state.gridSize * 6}px at ${px}px ${py}px)`;
  }

  function handleToolPointerDown(event) {
    if (state.currentTool === 'select') return;

    const point = getMapPoint(event);
    const cell = getCellFromPoint(point.x, point.y);

    if (state.currentTool === 'add-token') {
      addTokenAt(cell.x, cell.y);
      event.preventDefault();
      event.stopImmediatePropagation();
      return;
    }

    if (state.currentTool === 'measure') {
      if (!toolState.measureStart) {
        toolState.measureStart = point;
        clearMeasure();
      } else {
        clearMeasure();
        drawLineOnCanvas(measureCtx, toolState.measureStart, point, { color: '#fbbf24', size: 3 });
        const dx = (point.x - toolState.measureStart.x) / state.gridSize;
        const dy = (point.y - toolState.measureStart.y) / state.gridSize;
        const distance = Math.sqrt(dx * dx + dy * dy).toFixed(1);
        notify(`Medição concluída: ${distance} células`, 'move');
        toolState.measureStart = null;
      }
      event.preventDefault();
      event.stopImmediatePropagation();
      return;
    }

    if (state.currentTool === 'draw' || state.currentTool === 'erase' || state.currentTool === 'fog') {
      toolState.isDrawing = true;
      toolState.drawPrev = point;
      event.preventDefault();
      event.stopImmediatePropagation();
    }
  }

  function handleToolPointerMove(event) {
    const point = getMapPoint(event);

    if (state.showCoords && coordsHud) {
      const cell = getCellFromPoint(point.x, point.y);
      coordsHud.hidden = false;
      coordsHud.textContent = `(${Math.round(cell.x)}, ${Math.round(cell.y)})`;
    }

    if (!toolState.isDrawing || !toolState.drawPrev) return;

    if (state.currentTool === 'draw') {
      drawLineOnCanvas(paintCtx, toolState.drawPrev, point, {
        color: '#38bdf8',
        size: Math.max(2, Math.floor(state.gridSize * 0.12)),
        mode: 'source-over'
      });
    }

    if (state.currentTool === 'erase') {
      drawLineOnCanvas(paintCtx, toolState.drawPrev, point, {
        size: Math.max(8, Math.floor(state.gridSize * 0.4)),
        mode: 'destination-out'
      });
    }

    if (state.currentTool === 'fog') {
      fogLayer.classList.add('visible');
      drawLineOnCanvas(fogCtx, toolState.drawPrev, point, {
        color: 'rgba(2, 6, 23, 0.72)',
        size: Math.max(12, Math.floor(state.gridSize * 0.9)),
        mode: event.buttons === 2 ? 'destination-out' : 'source-over'
      });
    }

    toolState.drawPrev = point;
    event.preventDefault();
    event.stopImmediatePropagation();
  }

  function handleToolPointerUp() {
    if (toolState.isDrawing) {
      notify(`Ferramenta ${state.currentTool} aplicada`, 'move');
    }

    toolState.isDrawing = false;
    toolState.drawPrev = null;
  }

  function initTabsAndCards() {
    const tabButtons = document.querySelectorAll('.mapas-tab-btn');
    const sections = document.querySelectorAll('.mapas-section');
    const cardHeaders = document.querySelectorAll('.map-section-card h3');

    tabButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.dataset.target;
        tabButtons.forEach((b) => b.classList.remove('active'));
        sections.forEach((s) => s.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById(`mapas-${target}`)?.classList.add('active');
      });
    });

    cardHeaders.forEach((header) => {
      const card = header.closest('.map-section-card');
      if (!card) return;

      if (header !== cardHeaders[0]) card.classList.add('collapsed');
      header.addEventListener('click', () => card.classList.toggle('collapsed'));
    });
  }

  function bindImportActions() {
    const openSelectorBtn = document.querySelector('[data-action="open-map-selector"]');
    if (!openSelectorBtn) return;

    openSelectorBtn.addEventListener('click', () => {
      if (typeof window.openMapSelectorPanel === 'function') {
        window.openMapSelectorPanel('biblioteca');
      }
    });

    window.addEventListener('map:apply-selected', (event) => {
      const payload = event.detail || {};
      const src = payload.src;
      const name = payload.name || 'Mapa';
      const origin = payload.origin || 'biblioteca';

      if (!src) return;

      const previewName = document.getElementById('map-current-name');
      if (previewName) previewName.textContent = name;

      mapImage.src = src;
      mapImage.onload = () => {
        updateMapMeta();
        notify(`Mapa alterado para "${name}" (${origin})`, 'magic');
        const panel = document.getElementById('subpainelMapas');
        if (panel) panel.removeAttribute('aria-busy');
      };

      mapImage.onerror = () => {
        notify(`Falha ao carregar mapa: ${name}`, 'miss');
        const panel = document.getElementById('subpainelMapas');
        if (panel) panel.removeAttribute('aria-busy');
      };
    });
  }

  function bindLayerControls() {
    document.querySelector('[data-control="layer-terrain"]')?.addEventListener('change', (event) => {
      mapImage.style.opacity = event.target.checked ? '1' : '0';
    });

    document.querySelector('[data-control="layer-objects"]')?.addEventListener('change', (event) => {
      document.querySelectorAll('.map-object').forEach((el) => {
        el.style.display = event.target.checked ? '' : 'none';
      });
      notify(event.target.checked ? 'Camada de objetos exibida' : 'Camada de objetos ocultada');
    });

    document.querySelector('[data-control="layer-fog"]')?.addEventListener('change', (event) => {
      fogLayer.classList.toggle('visible', event.target.checked);
      if (!event.target.checked) fogCtx.clearRect(0, 0, fogLayer.width, fogLayer.height);
    });

    document.querySelector('[data-control="layer-grid"]')?.addEventListener('change', (event) => {
      gridEl.style.display = event.target.checked ? '' : 'none';
    });

    document.querySelector('[data-control="layer-tokens"]')?.addEventListener('change', (event) => {
      getTokens().forEach((token) => {
        token.style.display = event.target.checked ? '' : 'none';
      });
    });
  }

  function bindLightControls() {
    const lightControls = [
      { key: 'light-day', cls: 'is-day' },
      { key: 'light-torch', cls: 'is-torch' },
      { key: 'light-dark', cls: 'is-dark' },
      { key: 'light-candle', cls: 'is-candle' }
    ];

    lightControls.forEach(({ key, cls }) => {
      document.querySelector(`[data-control="${key}"]`)?.addEventListener('change', (event) => {
        if (!event.target.checked) {
          if (key === 'light-day') {
            event.target.checked = true;
            return;
          }
          return;
        }

        lightControls.forEach(({ key: otherKey }) => {
          const input = document.querySelector(`[data-control="${otherKey}"]`);
          if (input) input.checked = otherKey === key;
        });

        applyLighting(cls);
      });
    });

    applyLighting('is-day');
  }

  function bindToolControls() {
    const toolButtons = Array.from(document.querySelectorAll('[data-tool]'));

    toolButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const tool = button.dataset.tool;
        if (!tool) return;

        state.currentTool = tool;
        toolButtons.forEach((btn) => btn.classList.remove('active'));
        button.classList.add('active');

        if (tool !== 'measure') {
          toolState.measureStart = null;
          clearMeasure();
        }

        notify(`Ferramenta ativa: ${button.textContent.trim()}`, 'move');
      });
    });

    mapEl.addEventListener('mousedown', handleToolPointerDown, true);
    mapEl.addEventListener('mousemove', handleToolPointerMove, true);
    document.addEventListener('mouseup', handleToolPointerUp, true);

    mapEl.addEventListener('contextmenu', (event) => {
      if (state.currentTool === 'fog') event.preventDefault();
    });
  }

  function bindInterfaceControls() {
    const gridSizeSelect = document.querySelector('[data-control="grid-size"]');
    if (gridSizeSelect) {
      gridSizeSelect.value = String(state.gridSize);
      gridSizeSelect.addEventListener('change', (event) => {
        state.gridSize = parseInt(event.target.value, 10) || 50;
        vttEl.style.setProperty('--cell-size', `${state.gridSize}px`);
        if (!state.totemAutoResize) {
          vttEl.style.setProperty('--token-size-scale', '1');
        }
        updateMapMeta();
        updateRangeIndicator();
      });
    }

    document.querySelectorAll('[data-grid-color]').forEach((swatch) => {
      swatch.addEventListener('click', () => {
        document.querySelectorAll('[data-grid-color]').forEach((item) => item.classList.remove('selected'));
        swatch.classList.add('selected');
        const color = swatch.dataset.gridColor || 'rgba(0, 0, 0, 0.35)';
        vttEl.style.setProperty('--grid-line-color', color);
      });
    });

    document.querySelector('[data-action="zoom-out"]')?.addEventListener('click', () => setZoom(state.zoom - 0.1));
    document.querySelector('[data-action="zoom-in"]')?.addEventListener('click', () => setZoom(state.zoom + 0.1));
  }

  function bindSessionControls() {
    document.querySelector('[data-control="session-ambient-sound"]')?.addEventListener('change', (event) => {
      state.ambientSound = event.target.checked;
      notify(state.ambientSound ? 'Som ambiente ativado' : 'Som ambiente desativado', 'magic');
    });

    document.querySelector('[data-control="session-auto-roll"]')?.addEventListener('change', (event) => {
      state.autoRoll = event.target.checked;
      notify(state.autoRoll ? 'Rolagens automáticas ativadas (tecla R)' : 'Rolagens automáticas desativadas', 'magic');
    });

    document.querySelector('[data-control="session-notifications"]')?.addEventListener('change', (event) => {
      state.notifications = event.target.checked;
    });

    document.querySelector('[data-control="session-snap-grid"]')?.addEventListener('change', (event) => {
      state.snapToGrid = event.target.checked;
      window.mapPanelState = { ...(window.mapPanelState || {}), snapToGrid: state.snapToGrid };
      notify(state.snapToGrid ? 'Snap to Grid ativado' : 'Snap to Grid desativado');
    });

    document.querySelector('[data-control="session-show-coords"]')?.addEventListener('change', (event) => {
      state.showCoords = event.target.checked;
      if (!state.showCoords && coordsHud) coordsHud.hidden = true;
    });
  }

  function bindVisibilityControls() {
    document.querySelector('[data-control="visibility-player"]')?.addEventListener('change', (event) => {
      const enabled = event.target.checked;
      mapEl.style.filter = enabled ? '' : 'saturate(0.5) brightness(0.8)';
    });

    document.querySelector('[data-control="visibility-los"]')?.addEventListener('change', (event) => {
      state.visibilityLos = event.target.checked;
      updateLosOverlay();
    });

    document.querySelector('[data-control="visibility-range"]')?.addEventListener('change', (event) => {
      state.visibilityRange = event.target.checked;
      updateRangeIndicator();
    });
  }

  function bindDiceControls() {
    document.querySelector('[data-control="dice-animation"]')?.addEventListener('change', (event) => {
      state.diceAnimation = event.target.checked;
    });

    document.querySelector('[data-control="dice-sound"]')?.addEventListener('change', (event) => {
      state.diceSound = event.target.checked;
    });

    document.querySelector('[data-control="dice-public"]')?.addEventListener('change', (event) => {
      state.dicePublic = event.target.checked;
    });

    window.addEventListener('keydown', (event) => {
      if (event.key.toLowerCase() !== 'r') return;
      rollD20('tecla R');
    });
  }

  function bindTotemControls() {
    document.querySelector('[data-control="totem-shape"]')?.addEventListener('change', (event) => {
      state.tokenShape = event.target.value;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-border-style"]')?.addEventListener('change', (event) => {
      state.tokenBorderStyle = event.target.value;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-size"]')?.addEventListener('change', (event) => {
      state.totemSizeScale = parseFloat(event.target.value) || 1;
      if (!state.totemAutoResize) return;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-auto-resize"]')?.addEventListener('change', (event) => {
      state.totemAutoResize = event.target.checked;
      vttEl.style.setProperty('--token-size-scale', state.totemAutoResize ? String(state.totemSizeScale) : '1');
    });

    document.querySelector('[data-control="totem-scale-with-zoom"]')?.addEventListener('change', (event) => {
      state.totemScaleWithZoom = event.target.checked;
      setZoom(state.zoom);
    });

    document.querySelectorAll('[data-totem-color]').forEach((swatch) => {
      swatch.addEventListener('click', () => {
        const payload = swatch.dataset.totemColor;
        if (!payload || !payload.includes(':')) return;

        const [category, color] = payload.split(':');
        state.tokenColors[category] = color;
        swatch.closest('.color-options')?.querySelectorAll('.color-swatch').forEach((item) => item.classList.remove('selected'));
        swatch.classList.add('selected');
        applyTotemVisuals();
      });
    });

    document.querySelector('[data-control="totem-effect-glow"]')?.addEventListener('change', (event) => {
      state.effects.glow = event.target.checked;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-effect-shadow"]')?.addEventListener('change', (event) => {
      state.effects.shadow = event.target.checked;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-effect-active-anim"]')?.addEventListener('change', (event) => {
      state.effects.activeAnim = event.target.checked;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-effect-show-level"]')?.addEventListener('change', (event) => {
      state.effects.showLevel = event.target.checked;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-effect-show-hp"]')?.addEventListener('change', (event) => {
      state.effects.showHp = event.target.checked;
      applyTotemVisuals();
    });
  }

  mapImage.addEventListener('load', updateMapMeta);
  document.addEventListener('click', () => {
    setTimeout(() => {
      updateRangeIndicator();
      updateLosOverlay();
    }, 0);
  });

  window.addEventListener('resize', () => {
    resizeLayers();
    updateMapMeta();
    updateRangeIndicator();
  });

  initTabsAndCards();
  bindImportActions();
  bindLayerControls();
  bindLightControls();
  bindToolControls();
  bindInterfaceControls();
  bindSessionControls();
  bindVisibilityControls();
  bindDiceControls();
  bindTotemControls();

  resizeLayers();
  setZoom(1);
  updateMapMeta();
  applyTotemVisuals();
  updateRangeIndicator();
});

