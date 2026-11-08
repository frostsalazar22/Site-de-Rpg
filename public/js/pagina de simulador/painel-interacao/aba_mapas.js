// ======================= ABA DE MAPAS — Frost RPG =======================
function initializeMapasTab() {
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

  if (!mapasTabRoot || mapasTabRoot.dataset.initialized === 'true' || !mapEl || !vttEl || !mapImage || !gridEl || !lightingOverlay || !paintLayer || !fogLayer || !measureLayer) return;
  mapasTabRoot.dataset.initialized = 'true';

  const MAP_SIZE_STORAGE_KEY = 'frost-rpg-map-size';
  const TOKEN_IMAGE_SOURCE_STORAGE_KEY = 'frost-rpg-token-image-source';
  const GENERIC_TOKEN_ICON = '/images/player1.jpg';

  const state = {
    zoom: 1,
    mapSize: readSavedMapSize(),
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
    tokenImageSource: readSavedTokenImageSource(),
    tokenShape: 'circle',
    tokenBorderStyle: 'double',
    totemSizeScale: .86,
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

  const dragState = {
    token: null,
    pointerId: null,
    offsetX: 0,
    offsetY: 0,
    startX: 0,
    startY: 0,
    moved: false
  };

  const paintCtx = paintLayer.getContext('2d');
  const fogCtx = fogLayer.getContext('2d');
  const measureCtx = measureLayer.getContext('2d');


  function clampMapSize(value) {
    const parsed = parseInt(value, 10);
    return Number.isFinite(parsed) ? Math.min(2200, Math.max(50, parsed)) : 820;
  }

  function readSavedMapSize() {
    try {
      const saved = window.localStorage?.getItem(MAP_SIZE_STORAGE_KEY);
      return saved ? clampMapSize(saved) : 820;
    } catch (_) {
      return 820;
    }
  }

  function saveMapSize(value) {
    try {
      window.localStorage?.setItem(MAP_SIZE_STORAGE_KEY, String(value));
    } catch (_) {
      // Ambiente sem localStorage disponível.
    }
  }

  function readSavedTokenImageSource() {
    try {
      const saved = window.localStorage?.getItem(TOKEN_IMAGE_SOURCE_STORAGE_KEY);
      return saved === 'portrait' || saved === 'icon' ? saved : 'icon';
    } catch (_) {
      return 'icon';
    }
  }

  function saveTokenImageSource(value) {
    try {
      window.localStorage?.setItem(TOKEN_IMAGE_SOURCE_STORAGE_KEY, value);
    } catch (_) {
      // Ambiente sem localStorage disponível.
    }
  }

  function firstFilled(...values) {
    return values.find((value) => typeof value === 'string' && value.trim()) || '';
  }

  function getTokenReference(token, entity) {
    const sourceType = entity?.sourceType || token.dataset.sourceType || token.dataset.tokenType || '';
    const sourceId = entity?.sourceId || token.dataset.sourceId || '';
    if (!sourceType || !sourceId) return null;

    const list = window.REFERENCE_DATABASE?.[sourceType] || [];
    return list.find((item) => String(item.id) === String(sourceId)) || null;
  }

  function syncTokenImageDataset(token) {
    if (!token) return;

    const entity = window.GameStateManager?.getEntity?.(token.dataset.id) || null;
    const reference = getTokenReference(token, entity);
    const img = token.querySelector('img');
    const currentSrc = img?.getAttribute('src') || '';

    const portraitSrc = firstFilled(
      entity?.portraitImage,
      entity?.portraitUrl,
      entity?.portrait,
      entity?.image,
      entity?.imageUrl,
      token.dataset.portraitSrc,
      reference?.portraitImage,
      reference?.portraitUrl,
      reference?.portrait,
      reference?.portrait_valor,
      reference?.imagem_portrait,
      reference?.imagem_ficha,
      currentSrc,
      GENERIC_TOKEN_ICON
    );

    const tokenSrc = firstFilled(
      entity?.tokenIconImage,
      entity?.tokenImage,
      entity?.tokenIcon,
      entity?.tokenIconUrl,
      token.dataset.tokenSrc,
      token.dataset.iconSrc,
      reference?.tokenIconImage,
      reference?.tokenImage,
      reference?.token_icon,
      reference?.token_imagem,
      currentSrc,
      GENERIC_TOKEN_ICON
    );

    token.dataset.portraitSrc = portraitSrc;
    token.dataset.tokenSrc = tokenSrc;
  }

  function resolveTokenImageSource(token) {
    syncTokenImageDataset(token);

    if (state.tokenImageSource === 'portrait') {
      return firstFilled(token.dataset.portraitSrc, token.dataset.tokenSrc, GENERIC_TOKEN_ICON);
    }

    return firstFilled(token.dataset.tokenSrc, GENERIC_TOKEN_ICON);
  }

  function updateTokenImageSourceLabel() {
    const label = state.tokenImageSource === 'portrait' ? 'Portrait da ficha' : 'Ícone genérico / Token';

    document.querySelectorAll('[data-state="token-image-source-label"]').forEach((element) => {
      element.textContent = label;
    });

    document.querySelectorAll('[data-control="token-image-source"]').forEach((select) => {
      select.value = state.tokenImageSource;
    });
  }

  function applyTokenImageSource(options = {}) {
    window.ARENA_TOKEN_IMAGE_SOURCE = state.tokenImageSource;
    saveTokenImageSource(state.tokenImageSource);
    updateTokenImageSourceLabel();

    getTokens().forEach((token) => {
      const image = token.querySelector('img');
      if (!image) return;

      const nextSrc = resolveTokenImageSource(token);
      if (nextSrc && image.getAttribute('src') !== nextSrc) {
        image.src = nextSrc;
      }
      image.alt = `${token.dataset.name || 'Entidade'} — Token`;
      image.draggable = false;
      image.onerror = () => {
        image.onerror = null;
        image.src = firstFilled(token.dataset.tokenSrc, GENERIC_TOKEN_ICON);
      };
    });

    if (!options.skipNotify) {
      const label = state.tokenImageSource === 'portrait' ? 'Portrait da ficha' : 'Ícone genérico / Token';
      notify(`Imagem dos tokens alterada para: ${label}`, 'info');
    }
  }

  window.ARENA_TOKEN_IMAGE_SOURCE = state.tokenImageSource;
  window.refreshArenaTokenImages = () => applyTokenImageSource({ skipNotify: true });

  function notify(text, tipo = 'move') {
    if (!state.notifications) return;
    window.addTimelineEvent?.({ tipo, texto: text });
  }

  function getTokens() {
    return Array.from(document.querySelectorAll('.token'));
  }

  function getTokenCategory(token) {
    if (token.classList.contains('enemy') || token.classList.contains('boss')) return 'enemy';
    if (token.classList.contains('neutral')) return 'neutral';
    return 'player';
  }

  function getTokenSize(token) {
    const size = parseInt(token.dataset.size || '', 10);
    if (Number.isFinite(size) && size > 1) return size;
    return token.classList.contains('boss') ? 2 : 1;
  }

  function getMapGridLimits(size = 1) {
    const columns = Math.max(1, Math.floor(mapEl.clientWidth / state.gridSize));
    const rows = Math.max(1, Math.floor(mapEl.clientHeight / state.gridSize));

    return {
      maxX: Math.max(1, columns - size + 1),
      maxY: Math.max(1, rows - size + 1)
    };
  }

  function clampCell(value, max) {
    return Math.min(max, Math.max(1, Math.round(Number(value) || 1)));
  }

  function cellToCssPosition(value, size = 1) {
    const safeValue = Math.round(Number(value) || 1);
    const offset = (size - 1) / 2;
    return `calc((${safeValue} - 0.5 + ${offset}) * var(--cell-size))`;
  }

  function selectToken(token) {
    if (!token) return;
    document.querySelectorAll('.token.selected').forEach((item) => item.classList.remove('selected'));
    token.classList.add('selected');
    updateRangeIndicator();
    updateLosOverlay();
  }

  function moveTokenToCell(token, cellX, cellY, options = {}) {
    if (!token) return;
    if (!options.skipStateUpdate && window.ArenaNetwork && !window.ArenaNetwork.canMove(token.dataset.id)) return;

    const size = getTokenSize(token);
    const limits = getMapGridLimits(size);
    const nextX = clampCell(cellX, limits.maxX);
    const nextY = clampCell(cellY, limits.maxY);

    token.dataset.x = String(nextX);
    token.dataset.y = String(nextY);
    token.dataset.size = String(size);
    token.style.left = cellToCssPosition(nextX, size);
    token.style.top = cellToCssPosition(nextY, size);

    if (!options.skipStateUpdate && window.GameStateManager?.moveEntity) {
      window.GameStateManager.moveEntity(token.dataset.id, nextX, nextY, { silent: true });
    }

    updateRangeIndicator();
    updateLosOverlay();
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
    const scaleX = rect.width ? mapEl.clientWidth / rect.width : 1;
    const scaleY = rect.height ? mapEl.clientHeight / rect.height : 1;

    return {
      x: (event.clientX - rect.left) * scaleX,
      y: (event.clientY - rect.top) * scaleY,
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
    const mapSizeFooter = document.querySelector('[data-state="map-size-footer"]');

    if (preview) {
      preview.hidden = !mapImage.getAttribute('src');
      if (mapImage.getAttribute('src')) preview.src = mapImage.src;
      else preview.removeAttribute('src');
      if (mapImage.dataset.mapName) preview.alt = `Mapa atual: ${mapImage.dataset.mapName}`;
    }

    if (nameEl) {
      const src = mapImage.getAttribute('src') || '';
      const fallbackName = decodeURIComponent(src.split('/').pop() || 'Somente grid');
      nameEl.textContent = mapImage.dataset.mapName || fallbackName;
    }

    if (metaEl) {
      const w = mapImage.naturalWidth || Math.round(mapEl.clientWidth);
      const h = mapImage.naturalHeight || Math.round(mapEl.clientHeight);
      const typePrefix = mapImage.dataset.mapType ? `${mapImage.dataset.mapType} • ` : '';
      metaEl.textContent = `${typePrefix}${w}x${h} • Grid ${state.gridSize}px • Mapa ${state.mapSize}px`;
    }

    if (gridMeta) {
      gridMeta.textContent = `Grid: ${state.gridSize}px`;
    }

    if (mapSizeFooter) {
      mapSizeFooter.textContent = `Mapa: ${state.mapSize}px`;
    }
  }

  function syncMapSizeControls() {
    const sizeText = String(state.mapSize);

    document.querySelectorAll('[data-control="map-size"]').forEach((select) => {
      const hasOption = Array.from(select.options).some((option) => option.value === sizeText);
      select.value = hasOption ? sizeText : 'custom';
    });

    document.querySelectorAll('[data-control="map-size-custom"]').forEach((input) => {
      input.value = sizeText;
    });
  }

  function setMapDisplaySize(nextSize) {
    if (nextSize === 'custom') {
      syncMapSizeControls();
      document.querySelector('[data-control="map-size-custom"]')?.focus();
      return;
    }

    const parsed = parseInt(nextSize, 10);
    if (window.ArenaNetwork?.ready && !window.ArenaNetwork.applying) {
      window.ArenaNetwork.changeMap({ size: clampMapSize(parsed) });
      return;
    }
    state.mapSize = clampMapSize(parsed);
    vttEl.style.setProperty('--map-size', `${state.mapSize}px`);
    saveMapSize(state.mapSize);
    syncMapSizeControls();

    resizeLayers();
    window.RegistroTemporal?.reposition?.();
    updateMapMeta();
    updateRangeIndicator();
    updateLosOverlay();
  }

  function applyCustomMapSize(source) {
    const scope = source?.closest?.('.map-size-custom-control') || document;
    const input = scope.querySelector('[data-control="map-size-custom"]') || document.querySelector('[data-control="map-size-custom"]');
    if (!input) return;

    const value = parseInt(input.value, 10);
    if (!Number.isFinite(value)) {
      input.value = String(state.mapSize);
      return;
    }

    setMapDisplaySize(value);
    notify(`Tamanho do mapa ajustado para ${state.mapSize}px`, 'info');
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

    window.RegistroTemporal?.reposition?.();
  }

  function applyLighting(mode) {
    lightingOverlay.classList.remove('is-day', 'is-torch', 'is-dark', 'is-candle');
    lightingOverlay.classList.add(mode);
  }

  function applyTotemVisuals() {
    const tokens = getTokens();

    vttEl.style.setProperty('--token-size-scale', String(state.totemSizeScale));

    tokens.forEach((token) => {
      syncTokenImageDataset(token);
      const tokenImage = token.querySelector('img');
      if (tokenImage) {
        const nextSrc = resolveTokenImageSource(token);
        if (nextSrc && tokenImage.getAttribute('src') !== nextSrc) tokenImage.src = nextSrc;
        tokenImage.alt = `${token.dataset.name || 'Entidade'} — Token`;
        tokenImage.draggable = false;
      }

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
    if (window.ArenaNetwork) {
      if (!window.ArenaNetwork.isMaster) { notify('Somente o mestre cria totens genéricos.', 'miss'); return; }
      window.GameStateManager.addEntity({ id: `new-${Date.now()}`, name: 'Novo Token',
        sourceType: 'personagem', x: Math.round(cellX), y: Math.round(cellY), tokenSize: 1 });
      return;
    }
    const token = document.createElement('div');
    token.className = 'token player';
    token.dataset.id = `new-${Date.now()}`;
    token.dataset.name = 'Novo Token';
    token.dataset.draggable = '1';
    token.dataset.tokenType = 'personagem';
    token.dataset.size = '1';
    token.dataset.x = String(Math.round(cellX));
    token.dataset.y = String(Math.round(cellY));
    token.dataset.hp = '100';
    token.dataset.level = '1';
    token.dataset.tokenSrc = GENERIC_TOKEN_ICON;
    token.dataset.portraitSrc = GENERIC_TOKEN_ICON;
    token.setAttribute('role', 'button');
    token.setAttribute('aria-label', 'Novo Token');
    token.style.left = `calc((${Math.round(cellX)} - 0.5) * var(--cell-size))`;
    token.style.top = `calc((${Math.round(cellY)} - 0.5) * var(--cell-size))`;

    const image = document.createElement('img');
    image.src = resolveTokenImageSource(token);
    image.alt = 'Novo Token — Token';
    image.draggable = false;
    token.appendChild(image);

    mapEl.appendChild(token);
    moveTokenToCell(token, cellX, cellY, { skipStateUpdate: true });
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

  function resetDragState() {
    dragState.token = null;
    dragState.pointerId = null;
    dragState.offsetX = 0;
    dragState.offsetY = 0;
    dragState.startX = 0;
    dragState.startY = 0;
    dragState.moved = false;
  }

  function handleTokenPointerDown(event) {
    const token = event.target.closest('.token');
    if (!token || !mapEl.contains(token) || state.currentTool !== 'select') return;

    selectToken(token);
    if (window.ArenaNetwork && !window.ArenaNetwork.canMove(token.dataset.id)) {
      notify('Aguarde sua vez. Você só controla o totem atribuído à sua conta.', 'miss');
      return;
    }

    if (token.dataset.draggable === '0') {
      notify(`${token.dataset.name || 'Token'} não pode ser movimentado.`, 'miss');
      return;
    }

    const point = getMapPoint(event);
    const size = getTokenSize(token);
    const tokenX = parseFloat(token.dataset.x || '1');
    const tokenY = parseFloat(token.dataset.y || '1');
    const centerX = (tokenX - 0.5 + ((size - 1) / 2)) * state.gridSize;
    const centerY = (tokenY - 0.5 + ((size - 1) / 2)) * state.gridSize;

    dragState.token = token;
    dragState.pointerId = event.pointerId;
    dragState.offsetX = point.x - centerX;
    dragState.offsetY = point.y - centerY;
    dragState.startX = tokenX;
    dragState.startY = tokenY;
    dragState.moved = false;

    token.classList.add('dragging');
    token.setPointerCapture?.(event.pointerId);
    event.preventDefault();
    event.stopPropagation();
  }

  function handleTokenPointerMove(event) {
    const token = dragState.token;
    if (!token || dragState.pointerId !== event.pointerId) return;

    const point = getMapPoint(event);
    const size = getTokenSize(token);
    const centerX = point.x - dragState.offsetX;
    const centerY = point.y - dragState.offsetY;
    const nextX = state.snapToGrid
      ? Math.round((centerX / state.gridSize) + 0.5 - (size / 2))
      : (centerX / state.gridSize) + 0.5 - (size / 2);
    const nextY = state.snapToGrid
      ? Math.round((centerY / state.gridSize) + 0.5 - (size / 2))
      : (centerY / state.gridSize) + 0.5 - (size / 2);

    const beforeX = token.dataset.x;
    const beforeY = token.dataset.y;
    moveTokenToCell(token, nextX, nextY);

    if (beforeX !== token.dataset.x || beforeY !== token.dataset.y) {
      dragState.moved = true;
    }

    event.preventDefault();
    event.stopPropagation();
  }

  function handleTokenPointerUp(event) {
    const token = dragState.token;
    if (!token || dragState.pointerId !== event.pointerId) return;

    token.classList.remove('dragging');
    token.releasePointerCapture?.(event.pointerId);

    const name = token.dataset.name || 'Token';
    const currentX = token.dataset.x || '1';
    const currentY = token.dataset.y || '1';

    if (dragState.moved) {
      notify(`${name} movido para (${currentX}, ${currentY})`, 'move');
    }

    resetDragState();
    event.preventDefault();
    event.stopPropagation();
  }

  function bindTokenMovement() {
    mapEl.addEventListener('pointerdown', handleTokenPointerDown);
    mapEl.addEventListener('pointermove', handleTokenPointerMove);
    mapEl.addEventListener('pointerup', handleTokenPointerUp);
    mapEl.addEventListener('pointercancel', handleTokenPointerUp);

    mapEl.addEventListener('click', (event) => {
      const token = event.target.closest('.token');
      if (!token || !mapEl.contains(token)) return;
      selectToken(token);
      event.stopPropagation();
    });
  }

  function handleToolPointerDown(event) {
    if (event.target.closest('.token, .timeline-toggle, .timeline-panel')) return;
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
    if (event.target.closest('.timeline-toggle, .timeline-panel')) return;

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
      if (window.ArenaNetwork && !window.ArenaNetwork.applying) {
        window.ArenaNetwork.changeMap({ src, name });
        return;
      }

      mapImage.hidden = false;
      mapImage.dataset.mapId = payload.id || '';
      mapImage.dataset.mapName = name;
      mapImage.dataset.mapType = payload.type || '';

      const previewName = document.getElementById('map-current-name');
      if (previewName) previewName.textContent = name;

      const preview = document.getElementById('map-current-preview');
      if (preview) {
        preview.src = src;
        preview.alt = `Mapa atual: ${name}`;
      }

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

      mapImage.src = src;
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
      notify(event.target.checked ? 'Objetos do mapa exibidos' : 'Objetos do mapa ocultados');
    });

    document.querySelector('[data-control="layer-fog"]')?.addEventListener('change', (event) => {
      fogLayer.classList.toggle('visible', event.target.checked);
      notify(event.target.checked ? 'Névoa ativada: visão dos jogadores desfocada' : 'Névoa de guerra desativada');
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

  function bindMonitoringControls() {
    const panelVisibility = document.querySelector('[data-control="monitoring-panel-visible"]');
    if (!panelVisibility) return;

    const updatePanelVisibility = () => {
      window.dispatchEvent(new CustomEvent('arena:monitoring-panel-visibility', {
        detail: { visible: panelVisibility.checked }
      }));
    };

    panelVisibility.addEventListener('change', updatePanelVisibility);
    updatePanelVisibility();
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
    const mapSizeSelects = document.querySelectorAll('[data-control="map-size"]');
    mapSizeSelects.forEach((select) => {
      select.addEventListener('change', (event) => {
        setMapDisplaySize(event.target.value);
        if (event.target.value !== 'custom') {
          notify(`Tamanho do mapa ajustado para ${state.mapSize}px`, 'info');
        }
      });
    });

    document.querySelectorAll('[data-action="map-size-apply"]').forEach((button) => {
      button.addEventListener('click', (event) => applyCustomMapSize(event.currentTarget));
    });

    document.querySelectorAll('[data-control="map-size-custom"]').forEach((input) => {
      input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
          event.preventDefault();
          applyCustomMapSize(event.currentTarget);
        }
      });
    });

    syncMapSizeControls();

    const gridSizeSelect = document.querySelector('[data-control="grid-size"]');
    if (gridSizeSelect) {
      gridSizeSelect.value = String(state.gridSize);
      gridSizeSelect.addEventListener('change', (event) => {
        if (window.ArenaNetwork) {
          window.ArenaNetwork.changeMap({ grid: parseInt(event.target.value, 10) || 50 });
          gridSizeSelect.value = String(state.gridSize);
          return;
        }
        state.gridSize = parseInt(event.target.value, 10) || 50;
        vttEl.style.setProperty('--cell-size', `${state.gridSize}px`);
        if (!state.totemAutoResize) {
          vttEl.style.setProperty('--token-size-scale', '1');
        }
        getTokens().forEach((token) => moveTokenToCell(token, token.dataset.x || 1, token.dataset.y || 1, { skipStateUpdate: true }));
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
    const tokenImageSelect = document.querySelector('[data-control="token-image-source"]');
    if (tokenImageSelect) {
      tokenImageSelect.value = state.tokenImageSource;
      tokenImageSelect.addEventListener('change', (event) => {
        state.tokenImageSource = event.target.value === 'portrait' ? 'portrait' : 'icon';
        applyTokenImageSource();
      });
    }

    updateTokenImageSourceLabel();

    document.querySelector('[data-control="totem-shape"]')?.addEventListener('change', (event) => {
      state.tokenShape = event.target.value;
      applyTotemVisuals();
    });

    document.querySelector('[data-control="totem-border-style"]')?.addEventListener('change', (event) => {
      state.tokenBorderStyle = event.target.value;
      applyTotemVisuals();
    });

    const totemSizeSelect = document.querySelector('[data-control="totem-size"]');
    if (totemSizeSelect) {
      totemSizeSelect.value = String(state.totemSizeScale);
      totemSizeSelect.addEventListener('change', (event) => {
        const nextScale = parseFloat(event.target.value);
        state.totemSizeScale = Number.isFinite(nextScale) ? Math.min(1, Math.max(0.5, nextScale)) : .86;
        if (!state.totemAutoResize) return;
        applyTotemVisuals();
      });
    }

    document.querySelector('[data-control="totem-auto-resize"]')?.addEventListener('change', (event) => {
      state.totemAutoResize = event.target.checked;
      vttEl.style.setProperty('--token-size-scale', state.totemAutoResize ? String(state.totemSizeScale) : '.86');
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
    window.RegistroTemporal?.reposition?.();
    updateMapMeta();
    updateRangeIndicator();
  });

  initTabsAndCards();
  bindImportActions();
  bindLayerControls();
  bindLightControls();
  bindMonitoringControls();
  bindToolControls();
  bindTokenMovement();
  bindInterfaceControls();
  bindSessionControls();
  bindVisibilityControls();
  bindDiceControls();
  bindTotemControls();

  window.GameStateManager?.on?.('entity:add', (entity) => {
    const token = document.querySelector(`.token[data-id="${CSS.escape(entity.id)}"]`);
    if (token) moveTokenToCell(token, entity.x, entity.y, { skipStateUpdate: true });
    applyTotemVisuals();
    applyTokenImageSource({ skipNotify: true });
  });

  window.GameStateManager?.on?.('entity:update', (entity) => {
    const token = document.querySelector(`.token[data-id="${CSS.escape(entity.id)}"]`);
    if (token) moveTokenToCell(token, entity.x, entity.y, { skipStateUpdate: true });
    applyTotemVisuals();
    applyTokenImageSource({ skipNotify: true });
  });

  window.GameStateManager?.on?.('entity:move', (entity) => {
    const token = document.querySelector(`.token[data-id="${CSS.escape(entity.id)}"]`);
    if (token) moveTokenToCell(token, entity.x, entity.y, { skipStateUpdate: true });
  });

  window.GameStateManager?.on?.('entity:remove', () => {
    applyTotemVisuals();
    updateRangeIndicator();
    updateLosOverlay();
  });

  window.ArenaMapView = {
    apply(map) {
      if (dragState.token && !window.ArenaNetwork?.canMove(dragState.token.dataset.id)) {
        dragState.token.classList.remove('dragging');
        resetDragState();
      }
      state.gridSize = map.grid;
      vttEl.style.setProperty('--cell-size', `${map.grid}px`);
      const select = document.querySelector('[data-control="grid-size"]');
      if (select) select.value = String(map.grid);
      if (state.mapSize !== map.size) setMapDisplaySize(map.size);
      mapImage.hidden = !map.src;
      if (!map.src) {
        mapImage.removeAttribute('src');
        mapImage.dataset.mapName = 'Somente grid';
        document.getElementById('map-current-preview')?.removeAttribute('src');
        const name = document.getElementById('map-current-name');
        if (name) name.textContent = 'Somente grid';
      }
      if (map.src && mapImage.getAttribute('src') !== map.src) {
        window.dispatchEvent(new CustomEvent('map:apply-selected', { detail: { src: map.src, name: map.name } }));
      }
      updateMapMeta();
      updateRangeIndicator();
      updateLosOverlay();
    }
  };

  setMapDisplaySize(state.mapSize);
  resizeLayers();
  setZoom(1);
  updateMapMeta();
  getTokens().forEach((token) => moveTokenToCell(token, token.dataset.x || 1, token.dataset.y || 1, { skipStateUpdate: true }));
  window.GameStateManager?.importMapTokens?.({ silent: false });
  applyTotemVisuals();
  applyTokenImageSource({ skipNotify: true });
  updateRangeIndicator();
}

document.addEventListener('DOMContentLoaded', initializeMapasTab);
window.addEventListener('arena:ready', initializeMapasTab);
