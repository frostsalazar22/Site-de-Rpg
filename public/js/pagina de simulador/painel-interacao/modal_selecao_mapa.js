(function () {
  'use strict';

  const STORAGE_KEY = 'frost-rpg-current-map';
  const MANUAL_MAPS = [
    {
      id: 'mundo-generica',
      title: 'Mundo de Generica',
      type: 'Mundo',
      description: 'Mapa mundi completo com reinos, oceanos e territórios desconhecidos.',
      image: 'https://i.pinimg.com/736x/08/ea/d1/08ead1b97c2491215b4a5fd7c9eaf207.jpg'
    },
    {
      id: 'reino-aetheria',
      title: 'Reino de Aetheria',
      type: 'Reino',
      description: 'Mapa regional detalhado com cidades, rios e pontos de interesse.',
      image: 'https://i.pinimg.com/736x/11/27/22/11272262ef2ea95a88634238e2048583.jpg'
    },
    {
      id: 'dungeon-ruinas',
      title: 'Dungeon das Ruínas',
      type: 'Dungeon',
      description: 'Mapa de masmorra com corredores, salas e armadilhas mortais.',
      image: 'https://i.pinimg.com/736x/4f/21/64/4f21646bf512f20e8798e7da9b563cc2.jpg'
    },
    {
      id: 'floresta-proibida',
      title: 'Floresta Proibida',
      type: 'Floresta',
      description: 'Mapa de terreno com árvores, rios e caminhos ocultos na mata.',
      image: 'https://i.pinimg.com/736x/b6/aa/dc/b6aadc415b0b7b2bb50e8083f95b9546.jpg'
    },
    {
      id: 'templo-podridao',
      title: 'Templo da Podridão',
      type: 'Templo',
      description: 'Mapa isométrico de templo antigo com múltiplos níveis e segredos.',
      image: 'https://i.pinimg.com/736x/cd/05/13/cd051398deeeac138096cc96df3c90fb.jpg'
    },
    {
      id: 'caverna-magica',
      title: 'Caverna Mágica',
      type: 'Caverna',
      description: 'Mapa subterrâneo com cristais mágicos, lagos e passagens secretas.',
      image: '/images/map.jpg'
    }
  ];

  let selectedId = null;
  let lastFocusedElement = null;
  let activeSource = 'usuario';

  function getMaps(source = activeSource) {
    if (source === 'manual') {
      const scenarios = window.REFERENCE_DATABASE?.cenario || [];
      return scenarios.length ? scenarios.map((scenario) => ({
        id: `manual-cenario-${scenario.id}`,
        title: scenario.nome || scenario.name || 'Cenario sem nome',
        type: scenario.tipo || 'Cenario',
        description: scenario.descricao || scenario.descricao_fisica || 'Cenario do manual.',
        image: scenario.portraitImage || scenario.imagem_valor || scenario.image || '/images/map.jpg'
      })) : MANUAL_MAPS;
    }

    return (window.USER_DATABASE?.cenario || []).map((scenario) => ({
      id: `usuario-cenario-${scenario.id}`,
      title: scenario.nome || scenario.name || 'Cenario sem nome',
      type: scenario.tipo || 'Cenario',
      description: scenario.descricao || scenario.descricao_fisica || 'Cenario criado pelo usuario.',
      image: scenario.portraitImage || scenario.imagem_valor || scenario.image || '/images/map.jpg'
    }));
  }

  function allMaps() {
    return [...getMaps('manual'), ...getMaps('usuario')];
  }

  function getModalTemplate() {
    return `
      <section class="map-selector-modal" id="mapSelectorModal" aria-hidden="true" role="dialog" aria-labelledby="mapSelectorTitle">
        <div class="map-selector-backdrop" data-map-selector-close></div>
        <div class="map-selector-tab" role="document">
          <header class="map-selector-header">
            <div>
              <h2 id="mapSelectorTitle">🗺️ Seleção de Mapa</h2>
              <p>Escolha 1 mapa para substituir o mapa atual da arena.</p>
            </div>
            <button class="map-selector-close" data-map-selector-close type="button" aria-label="Fechar seleção de mapa">✕</button>
          </header>
          <nav class="map-selector-sources" aria-label="Origem dos mapas">
            <button class="map-selector-source is-active" type="button" data-map-source="usuario" aria-pressed="true">Usuario</button>
            <button class="map-selector-source" type="button" data-map-source="manual" aria-pressed="false">Manual</button>
          </nav>
          <div class="map-selector-body">
            <div class="map-selector-grid" id="mapSelectorGrid" aria-live="polite"></div>
          </div>
          <footer class="map-selector-footer">
            <div class="map-selector-info" id="mapSelectorInfo">Nenhum mapa selecionado</div>
            <button class="map-selector-confirm-btn" id="mapSelectorConfirm" type="button" disabled>Confirmar Mapa</button>
          </footer>
        </div>
      </section>`;
  }

  function ensureModal() {
    const modals = Array.from(document.querySelectorAll('#mapSelectorModal'));
    let modal = modals.find((item) => item.parentElement === document.body) || modals[0] || null;

    if (!modal) {
      document.body.insertAdjacentHTML('beforeend', getModalTemplate());
      modal = document.getElementById('mapSelectorModal');
    }

    // Garante que o modal nunca fique preso dentro do painel direito.
    // Quando um elemento com position: fixed fica dentro de um ancestral com transform,
    // ele pode parecer "preso" no painel. Por isso movemos para o body.
    if (modal && modal.parentElement !== document.body) {
      document.body.appendChild(modal);
    }

    modals.forEach((item) => {
      if (item !== modal) item.remove();
    });

    return modal;
  }

  function safeText(value) {
    return String(value ?? '').replace(/[&<>'"]/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      "'": '&#39;',
      '"': '&quot;'
    }[char]));
  }

  function normalizeUrl(src) {
    const anchor = document.createElement('a');
    anchor.href = src || '';
    return anchor.href;
  }

  function readSavedMap() {
    try {
      const raw = window.localStorage?.getItem(STORAGE_KEY);
      if (!raw) return null;
      const parsed = JSON.parse(raw);
      return allMaps().find((map) => map.id === parsed.id) || null;
    } catch (_) {
      return null;
    }
  }

  function saveMap(map) {
    try {
      window.localStorage?.setItem(STORAGE_KEY, JSON.stringify({
        id: map.id,
        title: map.title,
        type: map.type,
        image: map.image
      }));
    } catch (_) {
      // localStorage pode estar indisponível em alguns ambientes.
    }
  }

  function getCurrentMap() {
    const mapImage = document.getElementById('map-image');
    const currentId = mapImage?.dataset?.mapId;

    if (currentId) {
      const byId = allMaps().find((map) => map.id === currentId);
      if (byId) return byId;
    }

    const currentSrc = mapImage?.getAttribute('src') || '';
    const normalizedCurrent = normalizeUrl(currentSrc);
    const bySrc = allMaps().find((map) => normalizeUrl(map.image) === normalizedCurrent);
    return bySrc || readSavedMap() || null;
  }

  function renderCards() {
    const grid = document.getElementById('mapSelectorGrid');
    if (!grid) return;

    const maps = getMaps();
    grid.innerHTML = maps.length ? maps.map((map) => {
      const selected = map.id === selectedId;
      return `
        <button class="map-selector-card${selected ? ' is-selected' : ''}" type="button" data-map-id="${safeText(map.id)}" aria-pressed="${selected ? 'true' : 'false'}">
          <div class="map-selector-image-wrap">
            <img src="${safeText(map.image)}" alt="${safeText(map.title)}" loading="lazy">
          </div>
          <div class="map-selector-content">
            <span class="map-selector-type">${safeText(map.type)}</span>
            <h3 class="map-selector-title">${safeText(map.title)}</h3>
            <p class="map-selector-desc">${safeText(map.description)}</p>
          </div>
        </button>`;
    }).join('') : '<p class="map-selector-empty">Nenhum cenario encontrado nesta origem.</p>';

    document.querySelectorAll('[data-map-source]').forEach((button) => {
      const isActive = button.dataset.mapSource === activeSource;
      button.classList.toggle('is-active', isActive);
      button.setAttribute('aria-pressed', String(isActive));
    });
  }

  function updateSelectionInfo() {
    const info = document.getElementById('mapSelectorInfo');
    const confirmBtn = document.getElementById('mapSelectorConfirm');
    const selected = allMaps().find((map) => map.id === selectedId);

    if (!info || !confirmBtn) return;

    if (selected) {
      info.innerHTML = `Mapa selecionado: <span>${safeText(selected.title)}</span>`;
      confirmBtn.disabled = false;
      confirmBtn.textContent = `Confirmar: ${selected.title}`;
    } else {
      info.textContent = 'Nenhum mapa selecionado';
      confirmBtn.disabled = true;
      confirmBtn.textContent = 'Confirmar Mapa';
    }
  }

  function selectMap(id) {
    selectedId = id;
    renderCards();
    updateSelectionInfo();
  }

  function selectSource(source) {
    activeSource = source === 'manual' ? 'manual' : 'usuario';
    selectedId = null;
    renderCards();
    updateSelectionInfo();
  }

  function updateCurrentPreview(map) {
    const mapImage = document.getElementById('map-image');
    const preview = document.getElementById('map-current-preview');
    const name = document.getElementById('map-current-name');
    const meta = document.getElementById('map-current-meta');

    if (mapImage) {
      mapImage.dataset.mapId = map.id;
      mapImage.dataset.mapName = map.title;
      mapImage.dataset.mapType = map.type;
    }

    if (preview) {
      preview.src = map.image;
      preview.alt = `Mapa atual: ${map.title}`;
    }

    if (name) name.textContent = map.title;

    if (meta) {
      const width = mapImage?.naturalWidth || Math.round(document.getElementById('battleMap')?.clientWidth || 0);
      const height = mapImage?.naturalHeight || Math.round(document.getElementById('battleMap')?.clientHeight || 0);
      const grid = getComputedStyle(document.getElementById('vttRoot') || document.documentElement).getPropertyValue('--cell-size').trim() || '50px';
      meta.textContent = `${map.type} • ${width || 820}x${height || 820} • Grid ${grid}`;
    }
  }

  function applySelectedMap(map, origin = 'seleção') {
    if (!map) return;

    saveMap(map);
    updateCurrentPreview(map);

    window.dispatchEvent(new CustomEvent('map:apply-selected', {
      detail: {
        id: map.id,
        src: map.image,
        name: map.title,
        type: map.type,
        description: map.description,
        origin
      }
    }));
  }

  function openMapSelectorPanel(origin = 'seleção') {
    const modal = ensureModal();
    lastFocusedElement = document.activeElement;

    const current = getCurrentMap() || getMaps('usuario')[0] || getMaps('manual')[0];
    selectedId = current.id;
    modal.dataset.origin = origin;

    renderCards();
    updateSelectionInfo();

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('map-selector-open');

    window.setTimeout(() => {
      const selectedCard = modal.querySelector('.map-selector-card.is-selected') || modal.querySelector('.map-selector-card');
      selectedCard?.focus();
    }, 0);
  }

  function closeMapSelectorPanel() {
    const modal = document.getElementById('mapSelectorModal');
    if (!modal) return;

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('map-selector-open');

    if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
      lastFocusedElement.focus();
    }
  }

  function confirmSelection() {
    const modal = ensureModal();
    const map = allMaps().find((item) => item.id === selectedId);
    if (!map) return;

    applySelectedMap(map, modal.dataset.origin || 'seleção');
    closeMapSelectorPanel();
  }

  function bindModalEvents() {
    const modal = ensureModal();

    modal.addEventListener('click', (event) => {
      if (event.target.closest('[data-map-selector-close]')) {
        closeMapSelectorPanel();
        return;
      }

      const sourceButton = event.target.closest('[data-map-source]');
      if (sourceButton) {
        selectSource(sourceButton.dataset.mapSource);
        return;
      }

      const card = event.target.closest('[data-map-id]');
      if (card) {
        selectMap(card.dataset.mapId);
      }
    });

    modal.addEventListener('dblclick', (event) => {
      const card = event.target.closest('[data-map-id]');
      if (!card) return;
      selectMap(card.dataset.mapId);
      confirmSelection();
    });

    document.getElementById('mapSelectorConfirm')?.addEventListener('click', confirmSelection);

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-action="open-current-map-selector"], [data-action="open-map-selector"]');
      if (!trigger) return;
      event.preventDefault();
      event.stopPropagation();

      const origin = trigger.dataset.action === 'open-map-selector' ? 'biblioteca' : 'painel atual';
      openMapSelectorPanel(origin);
    });

    document.addEventListener('keydown', (event) => {
      const trigger = event.target.closest?.('[data-action="open-current-map-selector"], [data-action="open-map-selector"]');
      if (trigger && (event.key === 'Enter' || event.key === ' ')) {
        event.preventDefault();
        const origin = trigger.dataset.action === 'open-map-selector' ? 'biblioteca' : 'painel atual';
        openMapSelectorPanel(origin);
        return;
      }

      const isOpen = document.getElementById('mapSelectorModal')?.classList.contains('is-open');
      if (isOpen && event.key === 'Escape') {
        closeMapSelectorPanel();
      }
    });

    window.addEventListener('dadosUsuarioCarregados', () => {
      if (document.getElementById('mapSelectorModal')?.classList.contains('is-open')) {
        renderCards();
        updateSelectionInfo();
      }
    });
  }

  function restoreSavedMap() {
    const saved = readSavedMap();
    if (saved) applySelectedMap(saved, 'salvo');
  }

  window.FROST_RPG_MAPS = MANUAL_MAPS;
  window.openMapSelectorPanel = openMapSelectorPanel;
  window.closeMapSelectorPanel = closeMapSelectorPanel;
  window.applyArenaMap = applySelectedMap;
  window.importMap = function importMap() {
    openMapSelectorPanel('biblioteca');
  };

  document.addEventListener('DOMContentLoaded', () => {
    bindModalEvents();
    window.setTimeout(restoreSavedMap, 0);
  });
}());
