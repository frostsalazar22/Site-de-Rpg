// Estado compartilhado entre fichas, mapa, painel de iniciativa e card informativo.
// A regra principal é: uma entidade ativa existe uma vez no GameStateManager e todos os painéis refletem essa mesma entidade.
(function () {
  'use strict';

  const entities = new Map();
  let initiativeOrder = [];
  const listeners = new Map();
  const GENERIC_TOKEN_ICON = '/images/player1.jpg';
  const GENERIC_PORTRAIT = '/images/player1.jpg';

  function emit(eventName, payload) {
    const callbacks = listeners.get(eventName) || [];
    callbacks.forEach((callback) => {
      try { callback(payload); } catch (error) { console.warn('[ArenaState]', error); }
    });
  }

  function emitAll(eventNames, payload) {
    eventNames.forEach((name) => emit(name, payload));
  }

  function clamp(value, min, max) {
    const parsed = Number(value);
    if (!Number.isFinite(parsed)) return min;
    return Math.max(min, Math.min(max, parsed));
  }

  function cellToCssPosition(value, size = 1) {
    const safeValue = Math.round(Number(value) || 1);
    const offset = (size - 1) / 2;
    return `calc((${safeValue} - 0.5 + ${offset}) * var(--cell-size))`;
  }

  function firstFilled(...values) {
    return values.find((value) => typeof value === 'string' && value.trim()) || '';
  }

  function firstNumber(...values) {
    for (const value of values) {
      const parsed = Number(value);
      if (Number.isFinite(parsed)) return parsed;
    }
    return 0;
  }

  function isLikelyTokenImage(src) {
    const value = String(src || '').toLowerCase();
    return value.includes('/tokens/') || value.includes('token-generico') || value.endsWith('/token-generico.svg');
  }

  function normalizeSourceType(type) {
    const raw = String(type || '').toLowerCase();
    if (raw.includes('personagem') || raw.includes('player') || raw === 'usuario') return 'personagem';
    if (raw.includes('criatura') || raw.includes('inimigo') || raw.includes('enemy') || raw.includes('boss') || raw === 'normal') return 'criatura';
    return raw || 'personagem';
  }

  function parseSourceFromId(id) {
    const raw = String(id || '');
    const direct = raw.match(/^([a-zA-Z_-]+)-(\d+)$/);
    if (!direct) return { sourceType: '', sourceId: '' };

    const prefix = direct[1].toLowerCase();
    if (prefix === 'boss') return { sourceType: 'criatura', sourceId: '' };
    return { sourceType: normalizeSourceType(prefix), sourceId: direct[2] };
  }

  function findReferenceEntity(sourceType, sourceId, fallbackName = '', sourceOrigin = '') {
    const databases = sourceOrigin === 'manual'
      ? [window.REFERENCE_DATABASE || {}]
      : sourceOrigin === 'usuario'
        ? [window.USER_DATABASE || {}]
        : [window.USER_DATABASE || {}, window.REFERENCE_DATABASE || {}];
    const normalized = normalizeSourceType(sourceType);

    for (const db of databases) {
      const list = db[normalized] || [];
      if (Array.isArray(list) && sourceId !== undefined && sourceId !== null && sourceId !== '') {
        const direct = list.find((item) => String(item.id) === String(sourceId));
        if (direct) return direct;
      }

      const wantedName = String(fallbackName || '').trim().toLowerCase();
      if (wantedName) {
        for (const items of Object.values(db)) {
          if (!Array.isArray(items)) continue;
          const byName = items.find((item) => String(item.nome || item.name || '').trim().toLowerCase() === wantedName);
          if (byName) return byName;
        }
      }
    }

    return null;
  }

  function getEnemyType(input, reference) {
    const raw = String(
      input.enemyType ||
      input.categoria_inimigo ||
      input.tokenType ||
      reference?.categoria_inimigo ||
      reference?.tipo ||
      input.type ||
      input.sourceType ||
      ''
    ).toLowerCase();

    if (raw.includes('boss') || raw.includes('chefe')) return 'boss';

    const sourceType = String(input.sourceType || input.type || '').toLowerCase();
    if (sourceType === 'criatura' || sourceType === 'enemy' || sourceType === 'inimigo' || raw === 'normal') return 'normal';

    return 'player';
  }

  function normalizeAttrs(...sources) {
    const aliases = {
      FOR: ['FOR', 'For', 'for', 'forca', 'força', 'str', 'strength'],
      DES: ['DES', 'Des', 'des', 'destreza', 'dex', 'dexterity'],
      CON: ['CON', 'Con', 'con', 'constituicao', 'constituição', 'constitution'],
      INT: ['INT', 'Int', 'int', 'inteligencia', 'inteligência', 'intelligence'],
      SAB: ['SAB', 'Sab', 'sab', 'sabedoria', 'wis', 'wisdom'],
      CAR: ['CAR', 'Car', 'car', 'carisma', 'cha', 'charisma']
    };

    const result = {};
    Object.entries(aliases).forEach(([key, keys]) => {
      let found = 10;
      for (const source of sources) {
        if (!source || typeof source !== 'object' || Array.isArray(source)) continue;
        for (const alias of keys) {
          const parsed = Number(source[alias]);
          if (Number.isFinite(parsed)) {
            found = parsed;
            break;
          }
        }
        if (found !== 10) break;
      }
      result[key] = found;
    });

    return result;
  }

  function normalizeStatus(...values) {
    for (const value of values) {
      if (Array.isArray(value) && value.length) {
        return value.map((item) => {
          if (typeof item === 'string') return { type: 'buff', label: item, desc: item };
          return {
            type: item?.type || item?.tipo || 'buff',
            label: item?.label || item?.nome || item?.name || 'Efeito',
            desc: item?.desc || item?.descricao || item?.description || item?.label || item?.nome || 'Efeito ativo'
          };
        }).filter((item) => item.label);
      }

      if (typeof value === 'string' && value.trim()) {
        return value.split(',').map((label) => ({ type: 'buff', label: label.trim(), desc: label.trim() })).filter((item) => item.label);
      }
    }

    return [];
  }

  function getClassLabel(input, reference, level) {
    const race = firstFilled(input.raca, reference?.raca);
    const klass = firstFilled(input.class, input.classe, input.role, reference?.classe, reference?.role, reference?.tipo);
    const type = normalizeSourceType(input.sourceType || input.type || reference?.tipo || 'personagem');

    if (klass) {
      const parts = [];
      if (race && type === 'personagem') parts.push(race);
      parts.push(String(klass).charAt(0).toUpperCase() + String(klass).slice(1));
      if (level) parts.push(`Nv.${level}`);
      return parts.join(' ');
    }

    return `${type === 'criatura' ? 'Criatura' : 'Personagem'}${level ? ` Nv.${level}` : ''}`;
  }

  function defaultStatsFor(enemyType) {
    if (enemyType === 'boss') return { hp: 160, maxHp: 160, stamina: 120, maxStamina: 140, mana: 80, maxMana: 100 };
    if (enemyType === 'normal') return { hp: 60, maxHp: 60, stamina: 40, maxStamina: 45, mana: 0, maxMana: 0 };
    return { hp: 100, maxHp: 100, stamina: 50, maxStamina: 60, mana: 0, maxMana: 0 };
  }

  function getSavedTokenImageSource() {
    const globalMode = window.ARENA_TOKEN_IMAGE_SOURCE;
    if (globalMode === 'portrait' || globalMode === 'icon') return globalMode;

    try {
      const stored = window.localStorage?.getItem('frost-rpg-token-image-source');
      if (stored === 'portrait' || stored === 'icon') return stored;
    } catch (_) {}

    return 'icon';
  }

  function getPreferredMapImage(entity) {
    const mode = getSavedTokenImageSource();
    const icon = firstFilled(entity?.tokenIconImage, entity?.tokenImage, entity?.tokenIconUrl, GENERIC_TOKEN_ICON);
    const portrait = firstFilled(entity?.portraitImage, entity?.portraitUrl, entity?.portrait, entity?.image, entity?.imageUrl);

    return mode === 'portrait' ? (portrait || icon || GENERIC_TOKEN_ICON) : (icon || GENERIC_TOKEN_ICON);
  }

  function normalizeEntity(input = {}) {
    const fallbackId = `entity-${Date.now()}-${Math.random().toString(36).slice(2)}`;
    const parsedSource = parseSourceFromId(input.id || input.entityId || '');
    const sourceType = normalizeSourceType(input.sourceType || input.type || parsedSource.sourceType || 'personagem');
    const sourceId = firstFilled(String(input.sourceId ?? ''), String(parsedSource.sourceId ?? ''));
    const reference = findReferenceEntity(sourceType, sourceId, input.name || input.nome || input.datasetName || '', input.sourceOrigin);
    const enemyType = getEnemyType({ ...input, sourceType }, reference);
    const defaults = defaultStatsFor(enemyType);
    const tokenSize = Number(input.tokenSize || input.size || input.tamanho_token || reference?.tamanho_token || (enemyType === 'boss' ? 2 : 1)) || 1;
    const referenceImage = firstFilled(reference?.imagem_valor, reference?.image, reference?.imageUrl);

    const portraitImage = firstFilled(
      input.portraitImage,
      input.portraitUrl,
      input.portrait,
      input.portrait_src,
      input.image,
      input.imageUrl,
      input.imagem_valor,
      reference?.portraitImage,
      reference?.portraitUrl,
      reference?.portrait,
      reference?.portrait_valor,
      reference?.imagem_portrait,
      reference?.imagem_ficha,
      isLikelyTokenImage(referenceImage) ? '' : referenceImage,
      GENERIC_PORTRAIT
    );

    const tokenIconImage = firstFilled(
      input.tokenIconImage,
      input.tokenImage,
      input.tokenIcon,
      input.tokenIconUrl,
      input.tokenSrc,
      reference?.tokenIconImage,
      reference?.tokenImage,
      reference?.token_icon,
      reference?.token_imagem,
      isLikelyTokenImage(referenceImage) ? referenceImage : '',
      isLikelyTokenImage(input.imagem_valor) ? input.imagem_valor : '',
      GENERIC_TOKEN_ICON
    );

    const name = input.name || input.nome || reference?.nome || 'Entidade';
    const level = Number(input.level || input.nivel || reference?.nivel) || 1;
    const maxHp = firstNumber(input.maxHp, input.vidaMaxima, input.vida_maxima, reference?.maxHp, reference?.vidaMaxima, reference?.vida_maxima, defaults.maxHp);
    const hp = clamp(firstNumber(input.hp, input.vidaAtual, input.vida_atual, reference?.hp, reference?.vidaAtual, reference?.vida_atual, defaults.hp), 0, maxHp || defaults.maxHp);
    const maxStamina = firstNumber(input.maxStamina, input.estaminaMaxima, input.maxEnergy, reference?.maxStamina, reference?.estamina_maxima, reference?.maxEnergy, defaults.maxStamina);
    const stamina = clamp(firstNumber(input.stamina, input.energy, input.estamina, reference?.stamina, reference?.estamina, reference?.energy, defaults.stamina), 0, maxStamina || defaults.maxStamina);
    const maxMana = firstNumber(input.maxMana, input.manaMaxima, reference?.maxMana, reference?.mana_maxima, defaults.maxMana);
    const mana = clamp(firstNumber(input.mana, reference?.mana, defaults.mana), 0, maxMana || defaults.maxMana);
    const attrs = normalizeAttrs(input.attrs, input.atributos, input, reference?.attrs, reference?.atributos, reference);
    const status = normalizeStatus(input.status, input.conditions, input.condicoes, reference?.status, reference?.conditions, reference?.condicoes);
    const classLabel = getClassLabel(input, reference, level);

    return {
      id: input.id || input.entityId || (sourceId ? `${sourceType}-${sourceId}` : fallbackId),
      name,
      ownerUserId: input.ownerUserId ?? null,
      nome: input.nome || input.name || reference?.nome || name,
      type: input.type || sourceType,
      sourceType,
      sourceId,
      sourceOrigin: input.sourceOrigin || '',
      sourceSheet: Object.prototype.hasOwnProperty.call(input, 'sourceSheet') ? input.sourceSheet : (reference || null),
      class: classLabel,
      classe: input.classe || input.class || reference?.classe || reference?.tipo || classLabel,
      role: input.role || reference?.role || '',
      raca: input.raca || reference?.raca || '',
      image: portraitImage,
      imageUrl: portraitImage,
      img: portraitImage,
      portraitImage,
      portraitUrl: portraitImage,
      tokenIconImage,
      tokenImage: tokenIconImage,
      x: Number(input.x) || 4,
      y: Number(input.y) || 4,
      hp,
      maxHp: maxHp || defaults.maxHp,
      stamina,
      maxStamina: maxStamina || defaults.maxStamina,
      energy: stamina,
      maxEnergy: maxStamina || defaults.maxStamina,
      mana,
      maxMana: maxMana || defaults.maxMana,
      attrs,
      atributos: attrs,
      status,
      conditions: status.map((item) => item.label),
      actions: input.actions || reference?.actions || null,
      level,
      nivel: level,
      inUse: input.inUse !== false,
      inInitiative: input.inInitiative !== false,
      movable: input.movable !== false,
      descricao: input.descricao || input.description || reference?.descricao || '',
      enemyType,
      tokenSize: Math.max(1, Math.min(4, tokenSize)),
      size: Math.max(1, Math.min(4, tokenSize))
    };
  }

  function isEnemyEntity(entity) {
    return entity.enemyType === 'normal' || entity.enemyType === 'boss' || ['criatura', 'enemy', 'inimigo', 'boss'].includes(String(entity.type).toLowerCase());
  }

  function createOrUpdateToken(entity) {
    const map = document.querySelector('.map');
    if (!map || !entity?.inUse) return;

    let token = map.querySelector(`.token[data-id="${CSS.escape(entity.id)}"]`);
    if (!token) {
      token = document.createElement('div');
      token.dataset.id = entity.id;
      token.setAttribute('role', 'button');
      const image = document.createElement('img');
      image.draggable = false;
      token.appendChild(image);
      map.appendChild(token);
    }

    if (!token._arenaStateClickBound) {
      token.addEventListener('click', (event) => {
        event.stopPropagation();
        document.querySelectorAll('.token.selected').forEach((item) => item.classList.remove('selected'));
        token.classList.add('selected');
        window.addTimelineEvent?.({ tipo: 'move', texto: `Token selecionado: ${entity.name}` });
      });
      token._arenaStateClickBound = true;
    }

    const wasSelected = token.classList.contains('selected');
    const isEnemy = isEnemyEntity(entity);
    const enemyClass = entity.enemyType === 'boss' || Number(entity.tokenSize) > 1 ? 'boss' : 'enemy-normal';
    token.className = `token ${isEnemy ? `enemy ${enemyClass}` : 'player'}${wasSelected ? ' selected' : ''}`;

    token.dataset.name = entity.name;
    token.dataset.sourceType = entity.sourceType || entity.type || '';
    token.dataset.sourceId = entity.sourceId || '';
    token.dataset.portraitSrc = entity.portraitImage || entity.portraitUrl || entity.image || '';
    token.dataset.tokenSrc = entity.tokenIconImage || entity.tokenImage || GENERIC_TOKEN_ICON;
    token.dataset.tokenType = isEnemy ? (enemyClass === 'boss' ? 'boss' : 'inimigo-normal') : 'personagem';
    token.dataset.draggable = entity.movable ? '1' : '0';
    token.dataset.x = String(entity.x);
    token.dataset.y = String(entity.y);
    token.dataset.size = String(entity.tokenSize || 1);
    token.dataset.hp = String(Math.max(0, Math.round((entity.hp / Math.max(1, entity.maxHp)) * 100)));
    token.dataset.level = String(entity.level || entity.nivel || 1);
    token.setAttribute('aria-label', entity.name);
    token.style.left = cellToCssPosition(entity.x, entity.tokenSize || 1);
    token.style.top = cellToCssPosition(entity.y, entity.tokenSize || 1);

    const image = token.querySelector('img');
    if (image) {
      image.src = getPreferredMapImage(entity);
      image.alt = `${entity.name} — Token`;
      image.draggable = false;
    }

    window.refreshArenaTokenImages?.();
  }

  function removeToken(entityId) {
    document.querySelector(`.token[data-id="${CSS.escape(entityId)}"]`)?.remove();
  }

  function addToInitiative(entityId) {
    if (!initiativeOrder.includes(entityId)) {
      initiativeOrder.push(entityId);
      emit('initiative:update', [...initiativeOrder]);
    }
  }

  function updateInitiativeMembership(entity) {
    if (!entity) return;
    if (entity.inInitiative !== false) addToInitiative(entity.id);
    else {
      initiativeOrder = initiativeOrder.filter((item) => item !== entity.id);
      emit('initiative:update', [...initiativeOrder]);
    }
  }

  function domTokenToEntity(token) {
    const id = token.dataset.id || `token-${Date.now()}-${Math.random().toString(36).slice(2)}`;
    const parsed = parseSourceFromId(id);
    const sourceType = normalizeSourceType(token.dataset.sourceType || parsed.sourceType || token.dataset.tokenType || 'personagem');
    let sourceId = firstFilled(token.dataset.sourceId, parsed.sourceId);
    let reference = findReferenceEntity(sourceType, sourceId, token.dataset.name || '');

    if (!sourceId && reference?.id) sourceId = String(reference.id);
    if (!reference) reference = findReferenceEntity(sourceType, sourceId, token.dataset.name || '');

    const defaultForReference = defaultStatsFor(getEnemyType({ sourceType, tokenType: token.dataset.tokenType }, reference));
    const maxHp = firstNumber(reference?.maxHp, reference?.vida_maxima, defaultForReference.maxHp);
    const hpPercent = Number(token.dataset.hp);
    const hp = Number.isFinite(hpPercent) && hpPercent <= 100
      ? Math.round((hpPercent / 100) * maxHp)
      : firstNumber(token.dataset.hp, reference?.hp, defaultForReference.hp);

    const imageSrc = token.querySelector('img')?.getAttribute('src') || '';

    return normalizeEntity({
      id,
      name: token.dataset.name || reference?.nome || 'Entidade',
      sourceType,
      sourceId,
      tokenType: token.dataset.tokenType,
      portraitImage: firstFilled(token.dataset.portraitSrc, reference?.portraitImage, isLikelyTokenImage(imageSrc) ? '' : imageSrc),
      tokenIconImage: firstFilled(token.dataset.tokenSrc, isLikelyTokenImage(imageSrc) ? imageSrc : '', reference?.tokenIconImage, GENERIC_TOKEN_ICON),
      x: token.dataset.x,
      y: token.dataset.y,
      size: token.dataset.size,
      tokenSize: token.dataset.size,
      hp,
      maxHp,
      level: token.dataset.level,
      movable: token.dataset.draggable !== '0',
      inUse: true,
      inInitiative: true
    });
  }

  const api = {
    // Uma fotografia do servidor é aplicada sem disparar comandos de volta à rede.
    applySnapshot(snapshot, preservePositions = new Set()) {
      const rows = Object.values(snapshot.entities || {});
      const ids = new Set(rows.map(row => row.id));
      for (const [id, old] of entities) {
        if (!ids.has(id)) {
          entities.delete(id);
          removeToken(id);
          emitAll(['entity:remove', 'entityRemoved'], old);
        }
      }
      rows.forEach(row => {
        const current = entities.get(row.id);
        // Nunca enriquecer uma ficha remota com dados privados de outra conta.
        const data = { ...row, sourceSheet: null, attrs: row.attrs || {}, status: [], actions: {} };
        if (current && preservePositions.has(row.id)) Object.assign(data, { x: current.x, y: current.y });
        const entity = normalizeEntity(data);
        const changed = !current || JSON.stringify(current) !== JSON.stringify(entity);
        entities.set(entity.id, entity);
        if (entity.inUse) createOrUpdateToken(entity); else removeToken(entity.id);
        if (changed) emitAll(current ? ['entity:update', 'entityUpdated'] : ['entity:add', 'entityAdded'], entity);
      });
      initiativeOrder = [...snapshot.order];
      emit('initiative:update', [...initiativeOrder]);
    },
    addEntity(input) {
      const entity = normalizeEntity(input || {});
      const existed = entities.has(entity.id);
      entities.set(entity.id, entity);
      createOrUpdateToken(entity);
      updateInitiativeMembership(entity);
      emitAll(existed ? ['entity:update', 'entityUpdated'] : ['entity:add', 'entityAdded'], entity);
      window.addTimelineEvent?.({ tipo: 'move', texto: `${entity.name} ${existed ? 'atualizado' : 'adicionado'} no mapa.` });
      return entity;
    },
    updateEntity(id, patch = {}) {
      const current = entities.get(id);
      if (!current) return null;
      const entity = normalizeEntity({ ...current, ...patch, id: current.id, sourceType: patch.sourceType || current.sourceType, sourceId: patch.sourceId ?? current.sourceId });
      entities.set(entity.id, entity);
      if (entity.inUse) createOrUpdateToken(entity);
      else removeToken(entity.id);
      updateInitiativeMembership(entity);
      emitAll(['entity:update', 'entityUpdated'], entity);
      return entity;
    },
    getEntity(id) {
      return entities.get(id) || null;
    },
    getEntityBySource(sourceType, sourceId) {
      const normalized = normalizeSourceType(sourceType);
      return Array.from(entities.values()).find((entity) => entity.sourceType === normalized && String(entity.sourceId) === String(sourceId)) || null;
    },
    moveEntity(id, x, y, options = {}) {
      const entity = entities.get(id);
      if (!entity) return null;

      entity.x = Number(x) || entity.x;
      entity.y = Number(y) || entity.y;
      entities.set(id, entity);

      if (!options.silent) createOrUpdateToken(entity);
      emitAll(['entity:move', 'entityMoved', 'entity:update', 'entityUpdated'], entity);
      return entity;
    },
    removeEntity(id) {
      const entity = entities.get(id);
      entities.delete(id);
      initiativeOrder = initiativeOrder.filter((item) => item !== id);
      removeToken(id);
      emitAll(['entity:remove', 'entityRemoved'], entity || { id });
      emit('initiative:update', [...initiativeOrder]);
      return true;
    },
    getAllEntities() {
      return Array.from(entities.values());
    },
    getInUseEntities() {
      return Array.from(entities.values()).filter((entity) => entity.inUse !== false);
    },
    getInitiativeOrder() {
      return [...initiativeOrder];
    },
    getInitiativeEntities() {
      const ordered = initiativeOrder.map((id) => entities.get(id)).filter(Boolean);
      const missing = Array.from(entities.values()).filter((entity) => entity.inInitiative !== false && !initiativeOrder.includes(entity.id));
      return [...ordered, ...missing];
    },
    setInitiativeOrder(order) {
      initiativeOrder = Array.isArray(order) ? [...new Set(order.filter((id) => entities.has(id)))] : [];
      emit('initiative:update', [...initiativeOrder]);
      return initiativeOrder;
    },
    async enrichEntity(id) {
      const entity = entities.get(id);
      if (!entity) return null;
      const reference = findReferenceEntity(entity.sourceType, entity.sourceId, entity.name, entity.sourceOrigin);
      if (reference) {
        const enriched = normalizeEntity({ ...reference, ...entity, id: entity.id, sourceType: entity.sourceType, sourceId: entity.sourceId });
        entities.set(id, enriched);
        createOrUpdateToken(enriched);
        updateInitiativeMembership(enriched);
        emitAll(['entity:update', 'entityUpdated'], enriched);
        return enriched;
      }
      return entity;
    },
    async fetchCharacterData(sourceId, sourceType) {
      return findReferenceEntity(sourceType, sourceId) || null;
    },
    importMapTokens(options = {}) {
      const tokens = Array.from(document.querySelectorAll('.map .token'));
      const imported = [];
      tokens.forEach((token) => {
        const entity = domTokenToEntity(token);
        const existed = entities.has(entity.id);
        entities.set(entity.id, entity);
        createOrUpdateToken(entity);
        updateInitiativeMembership(entity);
        imported.push(entity);
        if (!options.silent) emitAll(existed ? ['entity:update', 'entityUpdated'] : ['entity:add', 'entityAdded'], entity);
      });
      if (imported.length && !options.silent) emit('initiative:update', [...initiativeOrder]);
      return imported;
    },
    resolveReference(sourceType, sourceId, fallbackName = '', sourceOrigin = '') {
      return findReferenceEntity(sourceType, sourceId, fallbackName, sourceOrigin);
    },
    on(eventName, callback) {
      if (!listeners.has(eventName)) listeners.set(eventName, []);
      listeners.get(eventName).push(callback);
      return () => {
        listeners.set(eventName, (listeners.get(eventName) || []).filter((item) => item !== callback));
      };
    }
  };

  window.GameStateManager = api;

  window.addTimelineEvent = window.addTimelineEvent || function addTimelineEvent(event) {
    const text = typeof event === 'string' ? event : (event?.texto || 'Ação executada.');
    let box = document.getElementById('arena-toast');
    if (!box) {
      box = document.createElement('div');
      box.id = 'arena-toast';
      box.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:9998;background:rgba(15,23,42,.96);color:#fff;border:1px solid rgba(255,255,255,.16);border-radius:999px;padding:10px 16px;font:600 13px Inter,Arial,sans-serif;box-shadow:0 10px 30px rgba(0,0,0,.35);opacity:0;transition:opacity .2s ease;pointer-events:none;';
      document.body.appendChild(box);
    }
    box.textContent = text;
    box.style.opacity = '1';
    clearTimeout(box._timer);
    box._timer = setTimeout(() => { box.style.opacity = '0'; }, 1800);
  };
})();
