/* ===================================================== */
/* CARD INFORMATIVO BÁSICO — abre ao dar duplo clique     */
/* em qualquer totem/entidade do mapa.                    */
/* Fecha apenas ao clicar fora do card ou pressionar Esc.  */
/* ===================================================== */
(function () {
  'use strict';

  const COMPONENT_ID = 'cardInfoOverlay';
  const DRAG_THRESHOLD = 8;
  let pointerStart = null;
  let suppressOpenUntil = 0;

  // Dados de exemplo/fallback para os tokens estáticos do mapa inicial.
  // Entidades adicionadas pelas fichas usam GameStateManager + REFERENCE_DATABASE.
  const CHARACTER_DATA = {
    'personagem-1': {
      name: 'Thorin Forjaférrea',
      subtitle: 'Anão Guerreiro',
      image: '/images/player1.jpg',
      hp: 85,
      maxHp: 100,
      stamina: 60,
      maxStamina: 100,
      mana: 18,
      maxMana: 40,
      attrs: { FOR: 16, DES: 13, CON: 14, INT: 12, SAB: 15, CAR: 10 },
      conditions: ['Alerta', 'Guardião']
    },
    'personagem-2': {
      name: 'Lyralei Luaverde',
      subtitle: 'Elfa Maga',
      image: '/images/player2.jpg',
      hp: 70,
      maxHp: 90,
      stamina: 42,
      maxStamina: 70,
      mana: 95,
      maxMana: 120,
      attrs: { FOR: 8, DES: 16, CON: 12, INT: 18, SAB: 15, CAR: 14 },
      conditions: ['Foco Arcano', 'Visão Noturna']
    },
    'criatura-1': {
      name: 'Aranha Gigante',
      subtitle: 'Inimigo Normal',
      image: '/images/enemy.jpg',
      hp: 60,
      maxHp: 100,
      stamina: 50,
      maxStamina: 80,
      mana: 0,
      maxMana: 0,
      attrs: { FOR: 14, DES: 16, CON: 12, INT: 3, SAB: 10, CAR: 4 },
      conditions: ['Escalada', 'Teia']
    },
    'boss-1': {
      name: 'Dragão Ancião',
      subtitle: 'Boss / Criatura Lendária',
      image: '/images/enemy.jpg',
      hp: 100,
      maxHp: 160,
      stamina: 120,
      maxStamina: 140,
      mana: 80,
      maxMana: 100,
      attrs: { FOR: 22, DES: 12, CON: 20, INT: 16, SAB: 15, CAR: 18 },
      conditions: ['Voo', 'Sopro Ígneo']
    }
  };

  function createMarkup() {
    const wrapper = document.createElement('div');
    wrapper.className = 'rpg-info-overlay';
    wrapper.id = COMPONENT_ID;
    wrapper.setAttribute('aria-hidden', 'true');
    wrapper.innerHTML = `
      <article class="rpg-info-card" role="dialog" aria-modal="true" aria-labelledby="cardInfoName">
        <div class="rpg-card-glow" aria-hidden="true"></div>
        <div class="rpg-card-border" aria-hidden="true"></div>
        <header class="rpg-card-header">
          <h2 id="cardInfoName">Personagem</h2>
          <p id="cardInfoSubtitle">Classe / Tipo</p>
        </header>
        <section class="rpg-card-top">
          <div class="rpg-card-image-frame">
            <img id="cardInfoImage" src="/images/player1.jpg" alt="Portrait do personagem">
          </div>
          <div class="rpg-card-attrs" id="cardInfoAttrs" aria-label="Atributos do personagem"></div>
        </section>
        <section class="rpg-card-bars" id="cardInfoBars" aria-label="Recursos do personagem"></section>
        <section class="rpg-card-conditions">
          <div class="rpg-card-section-title">Condições Ativas</div>
          <div class="rpg-card-tags" id="cardInfoConditions"></div>
        </section>
      </article>
    `;
    document.body.appendChild(wrapper);
    return wrapper;
  }

  function getOverlay() {
    return document.getElementById(COMPONENT_ID) || createMarkup();
  }

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>'"]/g, (char) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
    }[char]));
  }

  function firstValue(...values) {
    return values.find((value) => value !== undefined && value !== null && value !== '');
  }

  function firstNumber(...values) {
    for (const value of values) {
      const parsed = Number(value);
      if (Number.isFinite(parsed)) return parsed;
    }
    return 0;
  }

  function percent(value, max) {
    const safeMax = Number(max) || 1;
    return Math.max(0, Math.min(100, Math.round(((Number(value) || 0) / safeMax) * 100)));
  }

  function getTokenImage(token) {
    return token.querySelector('img')?.getAttribute('src') || '/images/player1.jpg';
  }

  function parseSourceFromTokenId(tokenId) {
    const match = String(tokenId || '').match(/^([a-zA-Z_-]+)-(\d+)$/);
    if (!match) return { sourceType: '', sourceId: '' };
    return { sourceType: match[1], sourceId: match[2] };
  }

  function normalizeSourceType(type) {
    const raw = String(type || '').toLowerCase();
    if (raw.includes('personagem') || raw.includes('player')) return 'personagem';
    if (raw.includes('criatura') || raw.includes('inimigo') || raw.includes('enemy') || raw.includes('boss')) return 'criatura';
    return raw;
  }

  function getReferenceByToken(token, entity) {
    const db = window.REFERENCE_DATABASE || {};
    const parsed = parseSourceFromTokenId(token.dataset.id);
    const sourceType = normalizeSourceType(firstValue(
      entity?.sourceType,
      entity?.type,
      token.dataset.sourceType,
      token.dataset.tokenType,
      parsed.sourceType
    ));
    const sourceId = firstValue(entity?.sourceId, token.dataset.sourceId, parsed.sourceId);

    if (sourceType && sourceId && Array.isArray(db[sourceType])) {
      const direct = db[sourceType].find((item) => String(item.id) === String(sourceId));
      if (direct) return direct;
    }

    const tokenName = String(token.dataset.name || entity?.name || entity?.nome || '').toLowerCase();
    for (const list of Object.values(db)) {
      if (!Array.isArray(list)) continue;
      const found = list.find((item) => {
        const sameId = sourceId && String(item.id) === String(sourceId);
        const sameName = tokenName && String(item.nome || item.name || '').toLowerCase() === tokenName;
        return sameId || sameName;
      });
      if (found) return found;
    }

    return null;
  }

  function getTokenSubtitle(token, entity, reference, level) {
    const race = firstValue(entity?.raca, reference?.raca);
    const klass = firstValue(entity?.classe, entity?.class, reference?.classe, reference?.tipo);

    if (race || klass) {
      return `${[race, klass].filter(Boolean).join(' ')}${level ? ` • Nv. ${level}` : ''}`;
    }

    const type = token.dataset.tokenType || entity?.enemyType || entity?.type || 'personagem';
    if (token.classList.contains('boss') || entity?.enemyType === 'boss') return `Boss / Criatura Lendária${level ? ` • Nv. ${level}` : ''}`;
    if (token.classList.contains('enemy') || entity?.enemyType === 'normal') return `Inimigo Normal${level ? ` • Nv. ${level}` : ''}`;
    if (type === 'personagem') return `Personagem Jogável${level ? ` • Nv. ${level}` : ''}`;
    return `${String(type).replace(/-/g, ' ')}${level ? ` • Nv. ${level}` : ''}`;
  }

  function readAttrValue(sources, keys) {
    for (const source of sources) {
      if (!source || typeof source !== 'object' || Array.isArray(source)) continue;
      for (const key of keys) {
        const parsed = Number(source[key]);
        if (Number.isFinite(parsed)) return parsed;
      }
    }
    return 10;
  }

  function normalizeAttrs(...sources) {
    return {
      FOR: readAttrValue(sources, ['FOR', 'For', 'for', 'forca', 'força', 'str', 'strength']),
      DES: readAttrValue(sources, ['DES', 'Des', 'des', 'destreza', 'dex', 'dexterity']),
      CON: readAttrValue(sources, ['CON', 'Con', 'con', 'constituicao', 'constituição', 'constitution']),
      INT: readAttrValue(sources, ['INT', 'Int', 'int', 'inteligencia', 'inteligência', 'intelligence']),
      SAB: readAttrValue(sources, ['SAB', 'Sab', 'sab', 'sabedoria', 'wis', 'wisdom']),
      CAR: readAttrValue(sources, ['CAR', 'Car', 'car', 'carisma', 'cha', 'charisma'])
    };
  }

  function normalizeConditions(...values) {
    for (const value of values) {
      if (Array.isArray(value) && value.length) {
        return value.map((item) => {
          if (typeof item === 'string') return item;
          return item?.nome || item?.name || item?.label || 'Condição';
        }).filter(Boolean);
      }

      if (typeof value === 'string' && value.trim()) {
        return value.split(',').map((item) => item.trim()).filter(Boolean);
      }
    }

    return ['Sem condição'];
  }

  function buildDataFromToken(token) {
    const stored = CHARACTER_DATA[token.dataset.id] || {};
    const entity = window.GameStateManager?.getEntity?.(token.dataset.id) || null;
    const reference = getReferenceByToken(token, entity);

    const level = firstNumber(entity?.level, entity?.nivel, reference?.nivel, stored.level, token.dataset.level, 1);
    const hp = firstNumber(entity?.hp, entity?.vidaAtual, entity?.vida_atual, stored.hp, token.dataset.hp, reference?.vida_atual, reference?.vida, 100);
    const maxHp = firstNumber(entity?.maxHp, entity?.vidaMaxima, entity?.vida_maxima, stored.maxHp, reference?.vida_maxima, reference?.vida, 100);
    const stamina = firstNumber(entity?.stamina, entity?.estamina, entity?.energy, stored.stamina, reference?.estamina, reference?.energia, 0);
    const maxStamina = firstNumber(entity?.maxStamina, entity?.estaminaMaxima, entity?.maxEnergy, stored.maxStamina, reference?.estamina_maxima, reference?.energia_maxima, stamina || 0);
    const mana = firstNumber(entity?.mana, stored.mana, reference?.mana, 0);
    const maxMana = firstNumber(entity?.maxMana, entity?.manaMaxima, stored.maxMana, reference?.mana_maxima, mana || 0);

    return {
      name: firstValue(entity?.name, entity?.nome, reference?.nome, reference?.name, stored.name, token.dataset.name, 'Entidade'),
      subtitle: firstValue(stored.subtitle, getTokenSubtitle(token, entity, reference, level)),
      image: firstValue(entity?.imageUrl, entity?.image, reference?.imagem_valor, stored.image, getTokenImage(token)),
      hp,
      maxHp,
      stamina,
      maxStamina,
      mana,
      maxMana,
      attrs: normalizeAttrs(entity?.attrs, entity?.atributos, entity, reference?.attrs, reference?.atributos, reference, stored.attrs),
      conditions: normalizeConditions(entity?.conditions, entity?.status, entity?.statusList, entity?.condicoes, reference?.conditions, reference?.status, reference?.condicoes, stored.conditions)
    };
  }

  function renderAttrs(attrs) {
    return Object.entries(attrs).map(([name, value]) => `
      <div class="rpg-card-attr" title="${escapeHtml(name)} ${escapeHtml(value)}">
        <span>${escapeHtml(name)}</span>
        <span>${escapeHtml(value)}</span>
      </div>
    `).join('');
  }

  function renderBar(key, icon, label, value, max) {
    const width = percent(value, max);
    return `
      <div class="rpg-card-bar">
        <div class="rpg-card-bar-head">
          <div class="rpg-card-bar-title"><span class="rpg-card-bar-icon ${key}">${icon}</span>${label}</div>
          <div class="rpg-card-bar-value">${Number(value) || 0} / ${Number(max) || 0}</div>
        </div>
        <div class="rpg-card-bar-track"><div class="rpg-card-bar-fill ${key}" style="--bar-width:${width}%"></div></div>
      </div>
    `;
  }

  function openCardFromToken(token) {
    if (!token) return;

    const overlay = getOverlay();
    const data = buildDataFromToken(token);

    overlay.querySelector('#cardInfoName').textContent = data.name;
    overlay.querySelector('#cardInfoSubtitle').textContent = data.subtitle;

    const image = overlay.querySelector('#cardInfoImage');
    image.src = data.image;
    image.alt = data.name;

    overlay.querySelector('#cardInfoAttrs').innerHTML = renderAttrs(data.attrs);
    overlay.querySelector('#cardInfoBars').innerHTML = [
      renderBar('hp', 'HP', 'Vida', data.hp, data.maxHp),
      renderBar('stamina', 'ST', 'Estamina', data.stamina, data.maxStamina),
      renderBar('mana', 'MP', 'Mana', data.mana, data.maxMana)
    ].join('');

    overlay.querySelector('#cardInfoConditions').innerHTML = data.conditions
      .map((condition) => `<span class="rpg-card-tag">${escapeHtml(condition)}</span>`)
      .join('');

    overlay.classList.add('active');
    overlay.setAttribute('aria-hidden', 'false');

    window.addTimelineEvent?.({
      tipo: token.classList.contains('enemy') ? 'attack' : 'info',
      texto: `Card informativo aberto: ${data.name}`
    });
  }

  function openCardByEntityId(entityId) {
    const token = document.querySelector(`.token[data-id="${CSS.escape(entityId)}"]`);
    if (token) openCardFromToken(token);
  }

  function closeCard() {
    const overlay = document.getElementById(COMPONENT_ID);
    if (!overlay) return;
    overlay.classList.remove('active');
    overlay.setAttribute('aria-hidden', 'true');
  }

  function bindOverlayEvents() {
    const overlay = getOverlay();

    overlay.addEventListener('click', (event) => {
      if (!event.target.closest('.rpg-info-card')) closeCard();
    });

    overlay.addEventListener('dblclick', (event) => {
      event.stopPropagation();
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeCard();
    });
  }

  function bindTokenEvents() {
    document.addEventListener('pointerdown', (event) => {
      const token = event.target.closest?.('.token');
      if (!token) return;
      pointerStart = { x: event.clientX, y: event.clientY, token };
    }, true);

    document.addEventListener('pointerup', (event) => {
      if (!pointerStart) return;
      const distance = Math.hypot(event.clientX - pointerStart.x, event.clientY - pointerStart.y);
      if (distance > DRAG_THRESHOLD) suppressOpenUntil = Date.now() + 350;
      pointerStart = null;
    }, true);

    document.addEventListener('dblclick', (event) => {
      const token = event.target.closest?.('.token');
      if (!token) return;
      if (Date.now() < suppressOpenUntil) return;
      if (event.button && event.button !== 0) return;

      event.preventDefault();
      event.stopPropagation();
      openCardFromToken(token);
    });
  }

  function init() {
    getOverlay();
    bindOverlayEvents();
    bindTokenEvents();

    window.CardInformativoBasico = {
      openFromToken: openCardFromToken,
      openByEntityId: openCardByEntityId,
      close: closeCard,
      data: CHARACTER_DATA
    };
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
