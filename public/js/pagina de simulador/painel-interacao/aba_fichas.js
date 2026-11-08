// Aba Fichas — espelho entre painel de fichas, mapa e painel de iniciativa.
function initializeFichasTab() {
  const GSM = window.GameStateManager;
  const fichasFilters = document.querySelectorAll('.fichas-filtros button.filtro');
  let fichasCards = [];
  const fichasSearchInput = document.getElementById('fichas-search');
  const fichasClearBtn = document.getElementById('fichas-clear');
  const fichasDescriptionEl = document.getElementById('fichas-description');
  const fichasCategoriasEl = document.getElementById('fichas-categorias');
  const fichasCategoryButtons = Array.from(document.querySelectorAll('.fichas-categorias .categoria'));
  const fichasGroups = document.querySelectorAll('.fichas-group');
  const fichasManualBody = document.getElementById('fichas-manual-body');
  const fichasFooter = {
    emUso: document.querySelector('.fichas-footer .em-uso'),
    usuario: document.querySelector('.fichas-footer .usuario'),
    manual: document.querySelector('.fichas-footer .manual'),
    total: document.querySelector('.fichas-footer .total')
  };

  const fichasRoot = document.getElementById('aba-fichas');
  if (!fichasRoot || fichasRoot.dataset.initialized === 'true') return;
  fichasRoot.dataset.initialized = 'true';

  const GENERIC_PORTRAIT = '/images/player1.jpg';
  const GENERIC_TOKEN = '/images/player1.jpg';
  const savedFilter = localStorage.getItem('fichas-filter') || 'em-uso';
  let activeCategory = localStorage.getItem('fichas-category') || 'personagem';
  const filterDescriptions = {
    'em-uso': '<strong>Em Uso:</strong> fichas ativas no mapa e presentes na ordem de iniciativa.',
    'usuario': '<strong>Usuário:</strong> fichas criadas ou importadas diretamente pelo usuário.',
    'manual': '<strong>Manual:</strong> fichas pré-carregadas do sistema para referência.'
  };
  const fichaTypes = ['personagem', 'criatura', 'equipamento'];

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>'"]/g, (char) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
    }[char]));
  }

  function firstFilled(...values) {
    return values.find((value) => typeof value === 'string' && value.trim()) || '';
  }

  function normalizeType(type) {
    const raw = String(type || '').toLowerCase();
    if (raw.includes('personagem') || raw.includes('player') || raw === 'usuario') return 'personagem';
    if (raw.includes('criatura') || raw.includes('inimigo') || raw.includes('enemy') || raw.includes('boss') || raw === 'normal') return 'criatura';
    if (raw.includes('equipamento')) return 'equipamento';
    if (raw.includes('objeto') || raw.includes('item') || raw.includes('cenario') || raw.includes('cenário') || raw.includes('arma') || raw.includes('armadilha')) return 'objeto';
    return raw || 'personagem';
  }

  function categoryForType(type) {
    const normalized = normalizeType(type);
    if (normalized === 'criatura') return 'inimigo';
    if (normalized === 'objeto' || normalized === 'equipamento') return 'objeto';
    return 'personagem';
  }

  function labelType(type) {
    const labels = {
      personagem: 'Personagem',
      criatura: 'Criatura',
      objeto: 'Objeto',
      equipamento: 'Equipamento',
      magia: 'Magia',
      habilidade: 'Habilidade',
      cenario: 'Cenário'
    };
    return labels[normalizeType(type)] || String(type || 'Ficha');
  }

  function getFichaReference(sourceType, sourceId, fallbackName = '', sourceOrigin = '') {
    const origin = sourceOrigin === 'manual' ? 'manual' : 'usuario';
    if (GSM?.resolveReference) return GSM.resolveReference(sourceType, sourceId, fallbackName, origin);
    const database = origin === 'usuario' ? window.USER_DATABASE : window.REFERENCE_DATABASE;
    const list = database?.[normalizeType(sourceType)] || [];
    const byId = list.find(item => String(item.id) === String(sourceId));
    if (byId) return byId;
    const wanted = String(fallbackName || '').trim().toLowerCase();
    if (!wanted) return null;
    return list.find(item => String(item.nome || item.name || '').trim().toLowerCase() === wanted) || null;
  }

  function getReferencePortrait(reference, fallback = GENERIC_PORTRAIT) {
    return firstFilled(
      reference?.portraitImage,
      reference?.portraitUrl,
      reference?.portrait,
      reference?.portrait_valor,
      reference?.imagem_portrait,
      reference?.imagem_ficha,
      reference?.imagem_valor,
      fallback
    );
  }

  function getReferenceToken(reference, fallback = GENERIC_TOKEN) {
    return firstFilled(
      reference?.tokenIconImage,
      reference?.tokenImage,
      reference?.token_icon,
      reference?.token_imagem,
      fallback
    );
  }

  function refreshCardsCache() {
    fichasCards = Array.from(document.querySelectorAll('.card-ficha'));
  }

  function getActiveFilter() {
    const activeButton = Array.from(fichasFilters).find(btn => btn.classList.contains('active'));
    return activeButton ? activeButton.dataset.filter : savedFilter;
  }

  function applyFilter(filter) {
    refreshCardsCache();
    const searchTerm = fichasSearchInput?.value?.toLowerCase().trim() || '';

    fichasCards.forEach(card => {
      const cardType = card.dataset.type;
      const cardName = card.dataset.name || '';
      const cardEntityType = card.dataset.entityType || '';
      const matchesFilter = filter === 'all' || cardType === filter;
      const matchesCategory = !['usuario', 'manual'].includes(filter) || categoryForType(cardEntityType) === activeCategory;
      const matchesSearch = !searchTerm || cardName.includes(searchTerm) || cardEntityType.includes(searchTerm);

      if (matchesFilter && matchesCategory && matchesSearch) {
        card.style.display = 'grid';
        card.classList.remove('fade-out');
        card.classList.add('fade-in');
      } else {
        card.classList.remove('fade-in');
        card.classList.add('fade-out');
        card.style.display = 'none';
      }
    });

    updateGroupVisibility(filter);
    if (fichasCategoriasEl) fichasCategoriasEl.hidden = !['usuario', 'manual'].includes(filter);
    updateFooterCounts();
  }

  function updateDescription(filter) {
    if (fichasDescriptionEl && filterDescriptions[filter]) {
      fichasDescriptionEl.innerHTML = filterDescriptions[filter];
      fichasDescriptionEl.classList.add('active');
    }
  }

  function updateGroupVisibility(filter) {
    const activeFilter = filter || getActiveFilter();
    fichasGroups.forEach(group => {
      const groupType = group.dataset.group;
      const shouldMatchGroup = activeFilter === 'all' || groupType === activeFilter;
      const visibleCards = Array.from(group.querySelectorAll('.card-ficha')).filter(card => card.style.display !== 'none');
      const hasVisibleCards = shouldMatchGroup && visibleCards.length > 0;

      group.classList.toggle('empty', !hasVisibleCards);
      group.style.display = hasVisibleCards ? 'flex' : 'none';
      if (hasVisibleCards) {
        group.style.flexDirection = 'column';
        group.style.gap = '8px';
      }
    });
  }

  function updateFooterCounts() {
    refreshCardsCache();
    const counts = { 'em-uso': 0, usuario: 0, manual: 0 };

    fichasCards.forEach(card => {
      const type = card.dataset.type;
      if (counts[type] !== undefined) counts[type] += 1;
    });

    const total = counts['em-uso'] + counts.usuario + counts.manual;
    if (fichasFooter.emUso) fichasFooter.emUso.textContent = `${counts['em-uso']} Em uso`;
    if (fichasFooter.usuario) fichasFooter.usuario.textContent = `${counts.usuario} Usuário`;
    if (fichasFooter.manual) fichasFooter.manual.textContent = `${counts.manual} Manual`;
    if (fichasFooter.total) fichasFooter.total.textContent = `${total} Fichas no Total`;
  }

  function getMapCenterPosition() {
    const mapEl = document.querySelector('.map');
    const vttEl = document.querySelector('.vtt');
    if (!mapEl) return { x: 10, y: 10 };

    const rect = mapEl.getBoundingClientRect();
    const cellSize = parseFloat(getComputedStyle(vttEl || mapEl).getPropertyValue('--cell-size')) || 50;
    const cols = Math.max(1, Math.floor(rect.width / cellSize));
    const rows = Math.max(1, Math.floor(rect.height / cellSize));
    return { x: Math.max(1, Math.ceil(cols / 2)), y: Math.max(1, Math.ceil(rows / 2)) };
  }

  function createActionButtons(mode) {
    if (mode === 'em-uso') {
      return `
        <button class="ficha-btn remove" data-action="remove" title="Remover do mapa e da iniciativa">
          <i class="fa-solid fa-trash"></i> RMV
        </button>
        <button class="ficha-btn view" data-action="view" title="Visualizar ficha">
          <i class="fa-solid fa-eye"></i> VIEW
        </button>
      `;
    }

    return `
      <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa e à iniciativa">
        <i class="fa-solid fa-map"></i> ADD
      </button>
      <button class="ficha-btn view" data-action="view" title="Visualizar ficha">
        <i class="fa-solid fa-eye"></i> VIEW
      </button>
    `;
  }

  function updateCardVisual(card, entityOrData, mode = card.dataset.type || 'usuario') {
    const isEntity = Boolean(entityOrData?.id && (entityOrData?.sourceType || entityOrData?.sourceId || entityOrData?.inUse !== undefined));
    const sourceType = normalizeType(entityOrData?.sourceType || entityOrData?.type || card.dataset.entityType || 'personagem');
    const sourceId = String(entityOrData?.sourceId ?? card.dataset.fichaId ?? '');
    const name = entityOrData?.name || entityOrData?.nome || card.querySelector('.ficha-nome')?.textContent?.trim() || 'Ficha';
    const portrait = firstFilled(entityOrData?.portraitImage, entityOrData?.portraitUrl, entityOrData?.imageUrl, entityOrData?.image, entityOrData?.img, GENERIC_PORTRAIT);
    const level = entityOrData?.level || entityOrData?.nivel || '';
    const desc = `${labelType(sourceType)}${level ? ` • Nv.${level}` : ''}`;
    const sourceOrigin = entityOrData?.sourceOrigin || entityOrData?.originType || card.dataset.sourceOrigin || card.dataset.originType || (mode === 'manual' ? 'manual' : 'usuario');

    card.dataset.type = mode;
    card.dataset.group = mode;
    card.dataset.entityType = sourceType;
    card.dataset.fichaId = sourceId;
    card.dataset.sourceOrigin = sourceOrigin;
    card.dataset.originType = sourceOrigin;
    card.dataset.name = String(name).toLowerCase();
    if (isEntity) card.dataset.entityId = entityOrData.id;

    card.classList.remove('usuario', 'manual', 'em-uso');
    card.classList.add(mode);

    const img = card.querySelector('.ficha-avatar img');
    if (img) {
      img.src = portrait;
      img.alt = name;
      img.onerror = () => { img.onerror = null; img.src = GENERIC_PORTRAIT; };
    }
    const nameEl = card.querySelector('.ficha-nome');
    if (nameEl) nameEl.textContent = name;
    const descEl = card.querySelector('.ficha-desc');
    if (descEl) descEl.textContent = desc;
    const actions = card.querySelector('.ficha-acoes');
    if (actions) actions.innerHTML = createActionButtons(mode === 'em-uso' ? 'em-uso' : 'default');
  }

  function createFichaCard(data, mode = 'manual') {
    const sourceType = normalizeType(data.sourceType || data.type || data.entityType || 'personagem');
    const sourceId = String(data.sourceId ?? data.id ?? '');
    const name = data.name || data.nome || 'Sem nome';
    const portrait = firstFilled(data.portraitImage, data.portraitUrl, data.image, data.imageUrl, data.imagem_valor, GENERIC_PORTRAIT);

    const card = document.createElement('div');
    card.className = `card-ficha ${mode}`;
    card.dataset.type = mode;
    card.dataset.group = mode;
    card.dataset.originType = data.sourceOrigin || data.originType || mode;
    card.dataset.sourceOrigin = data.sourceOrigin || data.originType || mode;
    card.dataset.entityType = sourceType;
    card.dataset.fichaId = sourceId;
    card.dataset.name = String(name).toLowerCase();
    if (data.entityId) card.dataset.entityId = data.entityId;

    const objectIcon = data.objectIcon || data.object_icon || '📦';
    card.dataset.objectIcon = objectIcon;
    card.dataset.objectKind = data.objectKind || data.tipo || 'objeto';
    card.innerHTML = `
      ${sourceType === 'objeto' || sourceType === 'equipamento'
        ? `<div class="ficha-avatar objeto-avatar" aria-hidden="true">${escapeHtml(objectIcon)}</div>`
        : `<div class="ficha-avatar"><img src="${escapeHtml(portrait)}" alt="${escapeHtml(name)}"></div>`}
      <div class="ficha-info">
        <div class="ficha-nome">${escapeHtml(name)}</div>
        <div class="ficha-desc">${escapeHtml(labelType(sourceType))}${data.nivel || data.level ? ` • Nv.${escapeHtml(data.nivel || data.level)}` : ''}</div>
      </div>
      <div class="ficha-acoes">${createActionButtons(mode === 'em-uso' ? 'em-uso' : 'default')}</div>
    `;

    return card;
  }

  function buildManualCards() {
    if (!fichasManualBody || !window.REFERENCE_DATABASE) return;

    const manualItems = [];
    Object.entries(window.REFERENCE_DATABASE).forEach(([type, list]) => {
      if (!fichaTypes.includes(type)) return;
      if (!Array.isArray(list)) return;
      list.forEach(item => {
        manualItems.push({
          id: item?.id || null,
          sourceId: item?.id || null,
          name: item?.nome || item?.name || 'Sem nome',
          image: getReferencePortrait(item),
          portraitImage: getReferencePortrait(item),
          tokenIconImage: getReferenceToken(item),
          type,
          sourceType: type,
          nivel: item?.nivel || item?.level || '',
          objectIcon: item?.objectIcon || '📦',
          sourceOrigin: 'manual'
        });
      });
    });

    if (!manualItems.length) {
      fichasManualBody.innerHTML = '<div class="fichas-empty">Nenhuma ficha encontrada no manual.</div>';
      return;
    }

    fichasManualBody.innerHTML = '';
    fichasManualBody.style.display = 'flex';
    fichasManualBody.style.flexDirection = 'column';
    fichasManualBody.style.gap = '8px';

    manualItems.forEach(item => {
      const card = createFichaCard({ ...item, originType: 'manual' }, 'manual');
      fichasManualBody.appendChild(card);
    });

    syncCardsFromState();
  }

  function buildUserCards() {
    const userGroup = document.querySelector('#fichas-group-usuario');
    const userDatabase = window.USER_DATABASE || {};
    if (!userGroup) return;

    const items = fichaTypes.flatMap((type) => (
      Array.isArray(userDatabase[type])
        ? userDatabase[type].map((item) => ({
          ...item,
          sourceType: type,
          sourceOrigin: 'usuario',
          originType: 'usuario',
          type
        }))
        : []
    ));

    userGroup.querySelectorAll('.card-ficha').forEach((card) => card.remove());
    if (!items.length) {
      refreshCardsCache();
      applyFilter(getActiveFilter());
      return;
    }

    items.forEach((item) => userGroup.appendChild(createFichaCard(item, 'usuario')));
    normalizeInitialUserCards();
    refreshCardsCache();
    applyFilter(getActiveFilter());
  }

  function normalizeInitialUserCards() {
    document.querySelectorAll('#fichas-group-usuario .card-ficha').forEach(card => {
      const sourceType = normalizeType(card.dataset.entityType || 'personagem');
      const sourceId = card.dataset.fichaId || '';
      const name = card.querySelector('.ficha-nome')?.textContent?.trim() || '';
      const reference = getFichaReference(sourceType, sourceId, name, card.dataset.sourceOrigin || 'usuario');
      const img = card.querySelector('.ficha-avatar img');
      if (reference && img) {
        img.src = getReferencePortrait(reference, img.getAttribute('src') || GENERIC_PORTRAIT);
      }
      card.dataset.originType = card.dataset.originType || 'usuario';
      card.dataset.entityType = sourceType;
      card.dataset.name = String(name).toLowerCase();
    });
  }

  function getOriginGroupElement(originType) {
    if (originType === 'usuario') return document.querySelector('#fichas-group-usuario');
    if (originType === 'manual') return document.querySelector('#fichas-group-manual #fichas-manual-body') || document.querySelector('#fichas-group-manual');
    return null;
  }

  function findCardByEntity(entityId) {
    return document.querySelector(`.card-ficha[data-entity-id="${CSS.escape(entityId)}"]`);
  }

  function findOriginCardForEntity(entity) {
    const sourceType = normalizeType(entity.sourceType || entity.type);
    const sourceId = String(entity.sourceId ?? '');
    return Array.from(document.querySelectorAll('.card-ficha:not(.em-uso)')).find(card => {
      return normalizeType(card.dataset.entityType) === sourceType &&
        String(card.dataset.fichaId ?? '') === sourceId &&
        (card.dataset.sourceOrigin || card.dataset.originType) === entity.sourceOrigin;
    });
  }

  function moveEntityToEmUso(entity) {
    if (!entity) return;
    const emUsoGroup = document.querySelector('#fichas-group-em-uso');
    if (!emUsoGroup) return;

    let card = findCardByEntity(entity.id) || findOriginCardForEntity(entity);
    if (!card) {
      card = createFichaCard({
        entityId: entity.id,
        id: entity.sourceId,
        sourceId: entity.sourceId,
        sourceType: entity.sourceType,
        sourceOrigin: entity.sourceOrigin,
        name: entity.name || entity.nome,
        portraitImage: entity.portraitImage || entity.image,
        nivel: entity.level || entity.nivel,
        originType: entity.sourceOrigin || 'usuario'
      }, 'em-uso');
    }

    if (!card.dataset.originType) card.dataset.originType = entity.sourceOrigin || card.dataset.type || 'usuario';
    updateCardVisual(card, entity, 'em-uso');

    const emptyMsg = emUsoGroup.querySelector('.fichas-empty');
    if (emptyMsg) emptyMsg.remove();
    emUsoGroup.appendChild(card);
  }

  function restoreCardToOrigin(card) {
    const originType = card.dataset.originType || 'usuario';
    const originGroup = getOriginGroupElement(originType);
    if (!originGroup) {
      card.remove();
      return false;
    }

    card.dataset.entityId = '';
    updateCardVisual(card, {
      sourceType: card.dataset.entityType,
      sourceId: card.dataset.fichaId,
      name: card.querySelector('.ficha-nome')?.textContent?.trim(),
      portraitImage: card.querySelector('.ficha-avatar img')?.getAttribute('src') || GENERIC_PORTRAIT
    }, originType);
    card.removeAttribute('data-entity-id');
    originGroup.appendChild(card);
    return true;
  }

  function removeEntityFromFichas(entity) {
    const entityId = entity?.id || entity?.entityId;
    if (!entityId) return;
    const card = findCardByEntity(entityId);
    if (!card) return;
    restoreCardToOrigin(card);
  }

  function syncCardsFromState() {
    if (!GSM?.getInUseEntities) return;
    GSM.getInUseEntities().forEach(entity => moveEntityToEmUso(entity));
    refreshCardsCache();
    applyFilter(getActiveFilter());
  }

  function buildFichaDataFromCard(card) {
    const sourceType = normalizeType(card.dataset.entityType || 'personagem');
    const sourceId = card.dataset.fichaId || '';
    const displayName = card.querySelector('.ficha-nome')?.textContent?.trim() || card.dataset.name || 'Entidade';
    const reference = getFichaReference(sourceType, sourceId, displayName, card.dataset.sourceOrigin || card.dataset.originType || 'usuario');
    const centerPos = getMapCenterPosition();
    const portraitImage = firstFilled(card.querySelector('.ficha-avatar img')?.getAttribute('src'), getReferencePortrait(reference), GENERIC_PORTRAIT);
    const tokenIconImage = getReferenceToken(reference);

    return {
      id: sourceId ? `${card.dataset.type}-${sourceType}-${sourceId}` : (card.dataset.entityId || `ficha-${Date.now()}-${Math.random().toString(36).slice(2, 9)}`),
      name: displayName,
      type: sourceType,
      sourceType,
      sourceId,
      sourceOrigin: card.dataset.sourceOrigin || card.dataset.originType || (card.dataset.type === 'usuario' ? 'usuario' : 'manual'),
      portraitImage,
      portraitUrl: portraitImage,
      image: portraitImage,
      imageUrl: portraitImage,
      tokenIconImage,
      tokenImage: tokenIconImage,
      x: centerPos.x,
      y: centerPos.y,
      hp: reference?.hp,
      maxHp: reference?.maxHp,
      stamina: reference?.stamina,
      maxStamina: reference?.maxStamina,
      mana: reference?.mana,
      maxMana: reference?.maxMana,
      attrs: reference?.attrs,
      status: reference?.status,
      actions: reference?.actions,
      level: reference?.nivel || reference?.level,
      tokenSize: reference?.tamanho_token,
      movable: true,
      inUse: true,
      inInitiative: true
    };
  }

  function addObjectToMap(card) {
    const map = document.querySelector('.map');
    const layer = document.getElementById('mapObjectsLayer') || map;
    if (!map || !layer) return null;

    const objectEl = document.createElement('button');
    const name = card.querySelector('.ficha-nome')?.textContent?.trim() || 'Objeto';
    const icon = card.dataset.objectIcon || '📦';
    const rect = map.getBoundingClientRect();
    const index = document.querySelectorAll('.map-object').length;
    objectEl.type = 'button';
    objectEl.className = 'map-object';
    objectEl.dataset.objectId = `object-${Date.now()}-${index}`;
    objectEl.dataset.name = name;
    objectEl.dataset.kind = card.dataset.objectKind || 'objeto';
    objectEl.style.left = `${50 + ((index % 3) - 1) * 7}%`;
    objectEl.style.top = `${50 + (Math.floor(index / 3) % 3) * 7}%`;
    objectEl.title = `${name} — arraste para mover; clique duas vezes para remover`;
    objectEl.setAttribute('aria-label', objectEl.title);
    objectEl.innerHTML = `<span aria-hidden="true">${escapeHtml(icon)}</span><span class="map-object-label">${escapeHtml(name)}</span>`;

    let dragging = false;
    objectEl.addEventListener('pointerdown', (event) => {
      dragging = true;
      objectEl.setPointerCapture?.(event.pointerId);
      event.stopPropagation();
    });
    objectEl.addEventListener('pointermove', (event) => {
      if (!dragging) return;
      const currentRect = map.getBoundingClientRect();
      const x = Math.max(0, Math.min(currentRect.width, event.clientX - currentRect.left));
      const y = Math.max(0, Math.min(currentRect.height, event.clientY - currentRect.top));
      objectEl.style.left = `${(x / currentRect.width) * 100}%`;
      objectEl.style.top = `${(y / currentRect.height) * 100}%`;
      event.stopPropagation();
    });
    const stopDragging = () => { dragging = false; };
    objectEl.addEventListener('pointerup', stopDragging);
    objectEl.addEventListener('pointercancel', stopDragging);
    objectEl.addEventListener('dblclick', () => {
      objectEl.remove();
      showNotification(`${name} removido do mapa.`);
    });
    layer.appendChild(objectEl);
    return { name, element: objectEl, width: rect.width };
  }

  function handleFichaAction(e) {
    const actionEl = e.target.closest('[data-action]');
    const action = actionEl?.dataset?.action;
    const card = e.target.closest('.card-ficha');
    if (!card || !action) return;

    e.preventDefault();
    e.stopPropagation();

    if (!GSM) {
      console.warn('GameStateManager não disponível');
      return;
    }

    switch (action) {
      case 'add-map': {
        if (['objeto', 'equipamento'].includes(normalizeType(card.dataset.entityType))) {
          const placedObject = addObjectToMap(card);
          if (placedObject) showNotification(`${placedObject.name} colocado no mapa.`);
          break;
        }
        const fichaData = buildFichaDataFromCard(card);
        const entity = GSM.addEntity(fichaData);
        if (entity) {
          GSM.enrichEntity?.(entity.id);
          moveEntityToEmUso(entity);
          showNotification(`${entity.name} adicionado ao mapa e à iniciativa.`);
        }
        break;
      }

      case 'remove': {
        const entityId = card.dataset.entityId;
        if (window.ArenaNetwork) {
          if (entityId && GSM.removeEntity(entityId)) showNotification('Remoção solicitada ao servidor.');
          break; // O evento confirmado do servidor remove a ficha da interface.
        }
        if (entityId) GSM.removeEntity(entityId);
        restoreCardToOrigin(card);
        showNotification('Ficha removida do mapa e da iniciativa.');
        break;
      }

      case 'view': {
        const entityId = card.dataset.entityId;
        const entity = entityId ? GSM.getEntity(entityId) : null;
        if (entity) {
          showFichaDetails(card, entity);
          break;
        }

        const sourceType = normalizeType(card.dataset.entityType || 'personagem');
        const sourceId = card.dataset.fichaId || '';
        const name = card.querySelector('.ficha-nome')?.textContent?.trim() || '';
        showFichaDetails(card, getFichaReference(sourceType, sourceId, name));
        break;
      }
    }

    refreshCardsCache();
    applyFilter(getActiveFilter());
  }

  function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'ficha-notification';
    notification.textContent = message;
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: rgba(56, 189, 248, 0.9);
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      z-index: 10000;
      animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(notification);
    setTimeout(() => {
      notification.style.animation = 'slideOut 0.3s ease';
      setTimeout(() => notification.remove(), 300);
    }, 2500);
  }

  function formatAttrs(attrs = {}) {
    return Object.entries(attrs).map(([key, value]) => `<span class="modal-attr"><strong>${escapeHtml(key)}</strong> ${escapeHtml(value)}</span>`).join('');
  }

  function showFichaDetails(card, data = null) {
    const sourceType = normalizeType(data?.sourceType || card.dataset.entityType || data?.type || 'personagem');
    const sourceId = data?.sourceId || card.dataset.fichaId || data?.id || '';
    const name = data?.name || data?.nome || card.querySelector('.ficha-nome')?.textContent?.trim() || 'Ficha';
    const portrait = firstFilled(data?.portraitImage, data?.portraitUrl, data?.imageUrl, data?.image, data?.img, card.querySelector('.ficha-avatar img')?.getAttribute('src'), GENERIC_PORTRAIT);
    const attrs = data?.attrs || data?.atributos || {};
    const statuses = Array.isArray(data?.status) ? data.status : [];

    const detailsModal = document.createElement('div');
    detailsModal.className = 'ficha-details-modal';
    detailsModal.innerHTML = `
      <div class="modal-content">
        <div class="modal-header">
          <h3>${escapeHtml(name)}</h3>
          <button class="close-modal" type="button">&times;</button>
        </div>
        <div class="modal-body">
          <img src="${escapeHtml(portrait)}" alt="${escapeHtml(name)}" style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px; border:1px solid rgba(56,189,248,.35);">
          <div class="character-details">
            <p><strong>Origem:</strong> ${escapeHtml(card.dataset.type === 'em-uso' ? 'Em uso no mapa/iniciativa' : card.dataset.type || 'Ficha')}</p>
            <p><strong>Tipo:</strong> ${escapeHtml(labelType(sourceType))}</p>
            ${sourceId ? `<p><strong>ID da ficha:</strong> ${escapeHtml(sourceId)}</p>` : ''}
            ${data?.classe || data?.class ? `<p><strong>Classe:</strong> ${escapeHtml(data.classe || data.class)}</p>` : ''}
            ${data?.raca ? `<p><strong>Raça:</strong> ${escapeHtml(data.raca)}</p>` : ''}
            ${data?.level || data?.nivel ? `<p><strong>Nível:</strong> ${escapeHtml(data.level || data.nivel)}</p>` : ''}
            ${data?.hp !== undefined ? `<p><strong>Vida:</strong> ${escapeHtml(data.hp)} / ${escapeHtml(data.maxHp)}</p>` : ''}
            ${data?.stamina !== undefined ? `<p><strong>Estamina:</strong> ${escapeHtml(data.stamina)} / ${escapeHtml(data.maxStamina)}</p>` : ''}
            ${data?.mana !== undefined ? `<p><strong>Mana:</strong> ${escapeHtml(data.mana)} / ${escapeHtml(data.maxMana)}</p>` : ''}
            ${Object.keys(attrs).length ? `<div class="modal-attrs">${formatAttrs(attrs)}</div>` : ''}
            ${statuses.length ? `<p><strong>Efeitos:</strong> ${escapeHtml(statuses.map(s => s.label || s.nome || s).join(', '))}</p>` : ''}
            ${data?.descricao ? `<p><strong>Descrição:</strong> ${escapeHtml(data.descricao)}</p>` : ''}
          </div>
        </div>
      </div>
    `;
    detailsModal.querySelector('.close-modal').onclick = () => detailsModal.remove();
    detailsModal.onclick = (event) => { if (event.target === detailsModal) detailsModal.remove(); };
    document.body.appendChild(detailsModal);
  }

  function initializeFilters() {
    fichasFilters.forEach(btn => btn.classList.toggle('active', btn.dataset.filter === savedFilter));
    updateDescription(savedFilter);
    applyFilter(savedFilter);
  }

  fichasFilters.forEach(button => {
    button.addEventListener('click', (event) => {
      const filter = event.currentTarget.dataset.filter;
      fichasFilters.forEach(btn => btn.classList.remove('active'));
      event.currentTarget.classList.add('active');
      localStorage.setItem('fichas-filter', filter);
      updateDescription(filter);
      if (fichasSearchInput) fichasSearchInput.value = '';
      if (fichasClearBtn) fichasClearBtn.style.display = 'none';
      applyFilter(filter);
    });
  });

  fichasCategoryButtons.forEach(button => {
    button.addEventListener('click', () => {
      activeCategory = button.dataset.category || 'personagem';
      localStorage.setItem('fichas-category', activeCategory);
      fichasCategoryButtons.forEach(item => item.classList.toggle('active', item === button));
      applyFilter(getActiveFilter());
    });
  });

  if (fichasSearchInput) {
    fichasSearchInput.addEventListener('input', () => {
      if (fichasClearBtn) fichasClearBtn.style.display = fichasSearchInput.value.trim() ? 'block' : 'none';
      applyFilter(getActiveFilter());
    });
  }

  if (fichasClearBtn) {
    fichasClearBtn.addEventListener('click', () => {
      fichasSearchInput.value = '';
      fichasClearBtn.style.display = 'none';
      applyFilter(getActiveFilter());
    });
  }

  document.addEventListener('click', (e) => {
    if (e.target.closest('.ficha-btn')) handleFichaAction(e);
  });

  window.addEventListener('dadosCarregados', () => {
    buildManualCards();
    normalizeInitialUserCards();
    syncCardsFromState();
  });

  window.addEventListener('dadosUsuarioCarregados', buildUserCards);

  if (GSM?.on) {
    ['entity:add', 'entityAdded'].forEach((eventName) => GSM.on(eventName, (entity) => { moveEntityToEmUso(entity); applyFilter(getActiveFilter()); }));
    ['entity:update', 'entityUpdated'].forEach((eventName) => GSM.on(eventName, (entity) => { moveEntityToEmUso(entity); applyFilter(getActiveFilter()); }));
    ['entity:move', 'entityMoved'].forEach((eventName) => GSM.on(eventName, (entity) => { moveEntityToEmUso(entity); applyFilter(getActiveFilter()); }));
    ['entity:remove', 'entityRemoved'].forEach((eventName) => GSM.on(eventName, (entity) => { removeEntityFromFichas(entity); applyFilter(getActiveFilter()); }));
  }

  normalizeInitialUserCards();
  if (window.REFERENCE_DATABASE) buildManualCards();
  if (window.USER_DATABASE && Object.keys(window.USER_DATABASE).length) buildUserCards();
  fichasCategoryButtons.forEach(button => button.classList.toggle('active', button.dataset.category === activeCategory));
  initializeFilters();

  setTimeout(() => {
    GSM?.importMapTokens?.({ silent: false });
    syncCardsFromState();
  }, 0);

  window.debugFichas = function debugFichas() {
    console.log('🔍 [Fichas] Cards:', document.querySelectorAll('.card-ficha').length);
    console.log('🔍 [Fichas] Entidades em uso:', GSM?.getInUseEntities?.() || []);
  };
}

document.addEventListener('DOMContentLoaded', initializeFichasTab);
window.addEventListener('arena:ready', initializeFichasTab);
