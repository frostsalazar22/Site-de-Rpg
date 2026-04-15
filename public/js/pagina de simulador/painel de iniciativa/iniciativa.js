/* ==================================================
   INICIATIVA SYSTEM - Integrado com GameStateManager
   Sincronizado com Totens do Mapa
   ================================================== */

const GSM = window.GameStateManager;

if (!GSM) {
  console.error('[Iniciativa] GameStateManager não encontrado!');
  console.warn('[Iniciativa] Sistema de iniciativa operando em modo degradado');
}

/* ==================================================
   ESTADO GLOBAL
   ================================================== */

const gameState = {
  activeCharacter: null,
  selectedCategory: null,
  entidadesNoMapa: new Map() // Referência dos totens carregados
};

/* ==================================================
   SINCRONIZAR TOTENS DO MAPA COM INICIATIVA
   ================================================== */

function sincronizarTotensDoMapa() {
  // Buscar todos os totens no mapa
  const totensElement = document.querySelectorAll('.token');
  
  if (!GSM) {
    console.warn('[Iniciativa] GSM não está disponível!');
    return;
  }

  console.log(`[Iniciativa] Sincronizando ${totensElement.length} totens...`);

  totensElement.forEach((token, idx) => {
    const id = token.dataset.id || `token-${Date.now()}-${Math.random()}`;
    const nome = token.dataset.name || 'Token sem nome';
    const imagem = token.querySelector('img')?.src || '';
    
    // Registrar no GSM se ainda não estiver
    const existing = GSM.getEntity(id);
    if (!existing) {
      console.log(`[Iniciativa] Registrando novo totem: ${nome} (${id})`);
      GSM.addEntity({
        id: id,
        name: nome,
        image: imagem,
        type: 'token',
        x: parseFloat(token.dataset.x) || 1,
        y: parseFloat(token.dataset.y) || 1,
        border: token.style.borderColor || '#38bdf8',
        movable: token.dataset.draggable === '1',
        inInitiative: true,
        hp: 100,
        maxHp: 100,
        energy: 50,
        maxEnergy: 50
      });
      
      // Adicionar à ordem de iniciativa
      const order = GSM.getInitiativeOrder();
      if (!order.includes(id)) {
        order.push(id);
        GSM.setInitiativeOrder(order);
        console.log(`[Iniciativa] Totem ${nome} adicionado à iniciativa. Nova ordem:`, order);
      }

      // ✅ NOVO: Enriquecer entidade para carregar ações
      GSM.enrichEntity(id).then(enriched => {
        if (enriched) {
          console.log(`[Iniciativa] ✨ Entidade enriquecida com ações:`, {
            nome: enriched.nome,
            ataques: enriched.habilidades_ativas ? enriched.habilidades_ativas.length : 0,
            magias: enriched.magias_preparadas ? enriched.magias_preparadas.length : 0,
            itens: enriched.itens_utilizaveis ? enriched.itens_utilizaveis.length : 0
          });
        }
      }).catch(err => {
        console.log(`[Iniciativa] Nenhuma ficha encontrada para ${nome} (será genérico)`);
      });
    } else {
      console.log(`[Iniciativa] Totem já existe: ${nome} (${id})`);
      
      // ✅ Se já existe e ainda não foi enriquecido, tentar enriquecer
      if (!existing.habilidades_ativas && GSM) {
        GSM.enrichEntity(id).catch(() => {
          console.log(`[Iniciativa] Totem existente ${nome} não tem ficha associada`);
        });
      }
    }
    
    // Guardar referência
    gameState.entidadesNoMapa.set(id, {
      id: id,
      name: nome,
      image: imagem,
      element: token
    });
  });
}

/* ==================================================
   ELEMENTOS DO DOM
   ================================================== */

const initiativeTrack = document.querySelector(".initiative-track");
const entityImage = document.querySelector(".entity-image img");
const entityName = document.querySelector(".entity-name");
const entityClass = document.querySelector(".entity-class");
const lifeFill = document.querySelector(".bar.life .fill");
const staminaFill = document.querySelector(".bar.stamina .fill");
const manaFill = document.querySelector(".bar.mana .fill");
const hpValue = document.getElementById("hp-value");
const staminaValue = document.getElementById("stamina-value");
const manaValue = document.getElementById("mana-value");
const manaGroup = document.getElementById("mana-group");
const attributesContainer = document.querySelector(".attributes-container");
const statusContainer = document.querySelector(".status-container");

const categoryButtons = document.querySelectorAll(".category-btn");
const optionsPanel = document.querySelector(".options-list-panel");

/* ==================================================
   BUSCAR DADOS DO GSM
   ================================================== */

function getEntityById(id) {
  if (!GSM) return null;
  return GSM.getEntity(id);
}

function getInitiativeOrder() {
  if (!GSM) return [];
  return GSM.getInitiativeOrder();
}

function getAllEntitiesInInitiative() {
  if (!GSM) return [];
  const order = getInitiativeOrder();
  return order.map(id => getEntityById(id)).filter(e => e !== null);
}

/* ==================================================
   RENDER DA ORDEM DE INICIATIVA
   ================================================== */

function renderInitiativeTrack() {
  if (!initiativeTrack) return;

  // Limpar track atual
  initiativeTrack.innerHTML = '';

  const order = getInitiativeOrder();
  const activeId = GSM?.getActiveEntityId();

  if (order.length === 0) {
    initiativeTrack.innerHTML = '<p style="color: #94a3b8; font-size: 0.85rem; text-align: center; padding: 20px;">Nenhuma entidade na iniciativa</p>';
    return;
  }

  order.forEach((entityId, index) => {
    const entity = getEntityById(entityId);
    if (!entity) return;

    const icon = document.createElement('div');
    icon.className = 'init-icon';
    icon.dataset.entity = entity.id;
    
    // ✅ NOVO: Usar dados completos da ficha (nome, classe, nível)
    const displayName = entity.nome || entity.name || 'Token';
    const displayClass = entity.classe ? ` [${entity.classe}]` : '';
    const displayLevel = entity.nivel ? ` Nv.${entity.nivel}` : '';
    const displayTurno = `, ${index + 1}º turno`;
    
    icon.title = `${displayName}${displayClass}${displayLevel}${displayTurno}`;

    if (entity.id === activeId) {
      icon.classList.add('active');
    }

    const img = document.createElement('img');
    // Usar imagem da entidade ou placeholder
    img.src = entity.imageUrl || (entity.image && entity.image.trim() !== '' 
      ? entity.image 
      : 'https://via.placeholder.com/50?text=No+Image');
    img.alt = displayName;
    img.onerror = function() {
      this.src = 'https://via.placeholder.com/50?text=No+Image';
    };

    icon.appendChild(img);
    
    // Permitir clicar no ícone para mudar entidade ativa manualmente
    icon.addEventListener('click', () => {
      if (GSM) {
        GSM.setActiveEntity(entity.id);
      }
    });

    initiativeTrack.appendChild(icon);
  });
}

/* ==================================================
   RENDER DA ENTIDADE ATIVA
   ================================================== */

function renderActiveEntity() {
  const activeId = GSM?.getActiveEntityId();
  
  if (!activeId) {
    // Estado vazio
    if (entityImage) {
      entityImage.src = '';
      entityImage.alt = 'Nenhuma entidade ativa';
      entityImage.onerror = null;
    }
    if (entityName) entityName.textContent = 'Nenhuma entidade';
    if (entityClass) entityClass.textContent = 'Sem classe';
    if (lifeFill) lifeFill.style.width = '0%';
    if (staminaFill) staminaFill.style.width = '0%';
    if (manaFill) manaFill.style.width = '0%';
    if (hpValue) hpValue.textContent = '0/0';
    if (staminaValue) staminaValue.textContent = '0/0';
    if (manaValue) manaValue.textContent = '0/0';
    if (manaGroup) manaGroup.style.display = 'none';
    if (attributesContainer) attributesContainer.innerHTML = '';
    if (statusContainer) statusContainer.innerHTML = '';
    return;
  }

  const entity = getEntityById(activeId);
  if (!entity) return;

  gameState.activeCharacter = activeId;

  // Atualizar imagem com fallback
  if (entityImage) {
    const imageUrl = entity.imageUrl || (entity.image && entity.image.trim() !== '' 
      ? entity.image 
      : 'https://via.placeholder.com/120x200?text=Sem+Imagem');
    
    entityImage.src = imageUrl;
    entityImage.alt = entity.nome || entity.name;
    entityImage.onerror = function() {
      this.src = 'https://via.placeholder.com/120x200?text=Sem+Imagem';
    };
  }

  // ✅ ATUALIZAR NOME (SEPARADO DA CLASSE)
  if (entityName) {
    const displayName = entity.nome || entity.name || 'Sem nome';
    entityName.textContent = displayName;
  }

  // ✅ ATUALIZAR CLASSE E NÍVEL (SEPARADO)
  if (entityClass) {
    let classList = entity.classe || 'Sem classe';
    if (entity.nivel) {
      classList += ` - Nv.${entity.nivel}`;
    }
    entityClass.textContent = classList;
  }

  // ✅ ATUALIZAR HP COM VALOR NO FORMATO XX/YY
  if (lifeFill && entity.maxHp > 0) {
    const hpPercent = Math.max(0, Math.min(100, (entity.hp / entity.maxHp) * 100));
    lifeFill.style.width = hpPercent + '%';
  }
  if (hpValue) {
    const currentHp = Math.max(0, entity.hp || 0);
    const maxHp = entity.maxHp || 0;
    hpValue.textContent = `${currentHp}/${maxHp}`;
  }

  // ✅ ATUALIZAR ESTAMINA COM VALOR NO FORMATO XX/YY
  if (staminaFill && entity.maxEnergy > 0) {
    const energyPercent = Math.max(0, Math.min(100, (entity.energy / entity.maxEnergy) * 100));
    staminaFill.style.width = energyPercent + '%';
  }
  if (staminaValue) {
    const currentEnergy = Math.max(0, entity.energy || 0);
    const maxEnergy = entity.maxEnergy || 0;
    staminaValue.textContent = `${currentEnergy}/${maxEnergy}`;
  }

  // ✅ ATUALIZAR MANA (SE EXISTIR) COM VALOR NO FORMATO XX/YY
  if (entity.mana !== undefined && entity.maxMana !== undefined) {
    if (manaGroup) manaGroup.style.display = 'flex';
    if (manaFill && entity.maxMana > 0) {
      const manaPercent = Math.max(0, Math.min(100, (entity.mana / entity.maxMana) * 100));
      manaFill.style.width = manaPercent + '%';
    }
    if (manaValue) {
      const currentMana = Math.max(0, entity.mana || 0);
      const maxMana = entity.maxMana || 0;
      manaValue.textContent = `${currentMana}/${maxMana}`;
    }
  } else {
    if (manaGroup) manaGroup.style.display = 'none';
  }

  // ✅ ATUALIZAR ATRIBUTOS (FOR, DES, CON, INT, SAB, CAR)
  if (attributesContainer) {
    attributesContainer.innerHTML = '';

    const attributes = [
      { label: 'FOR', value: entity.forca },
      { label: 'DES', value: entity.destreza },
      { label: 'CON', value: entity.constituicao },
      { label: 'INT', value: entity.inteligencia },
      { label: 'SAB', value: entity.sabedoria },
      { label: 'CAR', value: entity.carisma }
    ];

    attributes.forEach(attr => {
      if (attr.value !== undefined) {
        const item = document.createElement('div');
        item.className = 'attribute-item';
        item.innerHTML = `<strong>${attr.label}:</strong> ${attr.value}`;
        attributesContainer.appendChild(item);
      }
    });
  }

  // ✅ ATUALIZAR STATUS/EFEITOS
  if (statusContainer) {
    const statusItems = [];

    // Mostrar status/efeitos se existirem
    if (entity.status && Array.isArray(entity.status) && entity.status.length > 0) {
      entity.status.forEach(st => {
        const span = document.createElement('span');
        span.className = `status ${st.type || ''}`;
        span.textContent = st.label || st.name || 'Status';
        if (st.desc || st.description) {
          span.dataset.desc = st.desc || st.description;
        }
        statusItems.push(span);
      });
    }

    // Se não havia status já, limpar container
    if (statusItems.length === 0) {
      statusContainer.innerHTML = '';
    } else {
      statusContainer.innerHTML = '';
      statusItems.forEach(item => statusContainer.appendChild(item));
    }
  }
}

/* ==================================================
   PRÓXIMO TURNO
   ================================================== */

function nextTurn() {
  if (!GSM) return;

  const nextId = GSM.nextTurn();
  
  if (nextId) {
    gameState.activeCharacter = nextId;
    gameState.selectedCategory = null;
    
    // Limpar seleção de categoria
    categoryButtons.forEach(b => b.classList.remove('active'));
    clearOptions();
    
    renderInitiativeTrack();
    renderActiveEntity();
  }
}

/* ==================================================
   EXECUÇÃO DE AÇÃO
   ================================================== */

function getEntityTeam(entity) {
  const rawType = (entity?.sourceType || entity?.type || '').toLowerCase();
  if (rawType === 'personagem' || rawType === 'player') return 'ally';
  if (rawType === 'criatura' || rawType === 'enemy') return 'enemy';
  return 'neutral';
}

function getDistanceBetweenEntities(fromEntity, toEntity) {
  const fromX = Number(fromEntity?.x);
  const fromY = Number(fromEntity?.y);
  const toX = Number(toEntity?.x);
  const toY = Number(toEntity?.y);

  if (!Number.isFinite(fromX) || !Number.isFinite(fromY) || !Number.isFinite(toX) || !Number.isFinite(toY)) {
    return Number.POSITIVE_INFINITY;
  }

  return Math.hypot(fromX - toX, fromY - toY);
}

function inferActionIntent(action, category) {
  const text = `${action?.name || ''} ${action?.desc || action?.description || ''}`.toLowerCase();

  if (/cura|curar|healing|heal|regener|restaur|recuper|poc[aã]o/.test(text)) {
    return 'heal';
  }
  if (category === 'defense' || /escudo|defes|resist|barreira|armadura|prote/.test(text)) {
    return 'defense';
  }
  if (/buff|fortal|aument|inspir|bonus/.test(text)) {
    return 'buff';
  }
  return 'damage';
}

function getActionRange(action, category) {
  const text = `${action?.name || ''} ${action?.desc || action?.description || ''}`;
  const explicitRange = text.match(/(alcance|range)\s*[:\-]?\s*(\d+)/i);
  if (explicitRange) {
    return Math.max(1, Number(explicitRange[2]));
  }

  if (category === 'attack') return 1.5;
  if (category === 'defense') return 0;
  if (category === 'magic') return 4;
  return 2;
}

function getActionPower(action, category) {
  const basePower = {
    attack: 12,
    magic: 10,
    defense: 8,
    item: 8
  }[category] || 8;

  const text = `${action?.name || ''} ${action?.desc || action?.description || ''}`;
  const diceMatch = text.match(/(\d+)d(\d+)/i);
  if (diceMatch) {
    const qtd = Number(diceMatch[1]);
    const faces = Number(diceMatch[2]);
    if (qtd > 0 && faces > 0) {
      return Math.max(1, Math.round(qtd * ((faces + 1) / 2)));
    }
  }

  const plainNumber = text.match(/(\d{1,3})/);
  if (plainNumber) {
    const numeric = Number(plainNumber[1]);
    if (numeric > 0 && numeric <= 999) return numeric;
  }

  return basePower;
}

function getNearbyEntities(sourceEntity, range) {
  const allEntities = GSM?.getAllEntities?.() || [];
  return allEntities
    .filter(candidate => candidate && candidate.id !== sourceEntity.id)
    .map(candidate => ({
      entity: candidate,
      distance: getDistanceBetweenEntities(sourceEntity, candidate)
    }))
    .filter(item => item.distance <= range)
    .sort((a, b) => a.distance - b.distance)
    .map(item => item.entity);
}

function pickBestTarget(sourceEntity, action, category, intent, range) {
  const nearby = getNearbyEntities(sourceEntity, range);
  const sourceTeam = getEntityTeam(sourceEntity);

  if (intent === 'heal' || intent === 'buff' || intent === 'defense') {
    const allyTarget = nearby.find(candidate => getEntityTeam(candidate) === sourceTeam);
    return allyTarget || sourceEntity;
  }

  const enemyTarget = nearby.find(candidate => {
    const candidateTeam = getEntityTeam(candidate);
    return candidateTeam !== 'neutral' && candidateTeam !== sourceTeam;
  });

  return enemyTarget || null;
}

function applyShieldToEntity(entity, shieldValue) {
  const existingShield = Number(entity.tempShield || 0);
  const newShield = Math.max(0, existingShield + shieldValue);
  const status = Array.isArray(entity.status) ? [...entity.status] : [];

  const shieldStatus = {
    type: 'buff',
    name: 'Defendendo',
    label: `Escudo +${shieldValue}`,
    desc: `Reduz o próximo dano recebido em até ${newShield}.`
  };

  status.push(shieldStatus);
  GSM.updateEntity(entity.id, { tempShield: newShield, status });
}

function applyDamageToTarget(target, amount) {
  const currentHp = Number(target.hp || 0);
  const maxHp = Number(target.maxHp || currentHp || 1);
  const currentShield = Number(target.tempShield || 0);

  const effectiveDamage = Math.max(0, amount - currentShield);
  const remainingShield = Math.max(0, currentShield - amount);
  const finalHp = Math.max(0, currentHp - effectiveDamage);

  GSM.updateEntity(target.id, {
    hp: finalHp,
    maxHp,
    tempShield: remainingShield
  });

  return { effectiveDamage, finalHp, remainingShield };
}

function applyHealToTarget(target, amount) {
  const currentHp = Number(target.hp || 0);
  const maxHp = Number(target.maxHp || currentHp || 1);
  const healedHp = Math.min(maxHp, currentHp + amount);
  const effectiveHeal = Math.max(0, healedHp - currentHp);

  GSM.updateEntity(target.id, { hp: healedHp, maxHp });
  return { effectiveHeal, healedHp };
}

function logActionToTimeline(tipo, texto) {
  window.addTimelineEvent?.({ tipo, texto });
}

function executeAction(action, category = gameState.selectedCategory) {
  const entity = getEntityById(gameState.activeCharacter);
  if (!entity) return;

  // Reduzir energia
  const newEnergy = Math.max(0, entity.energy - action.cost);
  
  // Atualizar no GSM
  if (GSM) {
    GSM.updateEntity(entity.id, {
      energy: newEnergy
    });
  }

  const actionIntent = inferActionIntent(action, category);
  const actionRange = getActionRange(action, category);
  const actionPower = getActionPower(action, category);

  if (actionIntent === 'defense') {
    applyShieldToEntity(entity, actionPower);
    logActionToTimeline('buff', `${entity.name} usou ${action.name} e ganhou escudo (${actionPower}).`);
  } else {
    const target = pickBestTarget(entity, action, category, actionIntent, actionRange);

    if (!target) {
      logActionToTimeline('miss', `${entity.name} usou ${action.name}, mas não havia alvo no alcance (${actionRange}).`);
      console.warn(`[Iniciativa] Sem alvo em alcance para ${action.name}`);
    } else if (actionIntent === 'heal' || actionIntent === 'buff') {
      const { effectiveHeal, healedHp } = applyHealToTarget(target, actionPower);
      logActionToTimeline('magic', `${entity.name} usou ${action.name} em ${target.name} e curou ${effectiveHeal} HP (${healedHp}/${target.maxHp || healedHp}).`);
    } else {
      const { effectiveDamage, finalHp } = applyDamageToTarget(target, actionPower);
      logActionToTimeline('attack', `${entity.name} usou ${action.name} em ${target.name} e causou ${effectiveDamage} dano (${finalHp}/${target.maxHp || finalHp} HP).`);
    }
  }

  console.log(`${entity.name} usou ${action.name}`);

  renderActiveEntity();
  clearOptions();

  // Próximo turno após executar ação
  setTimeout(nextTurn, 400);
}

/* ==================================================
   AÇÕES
   ================================================== */

function clearOptions() {
  if (!optionsPanel) return;
  optionsPanel.innerHTML = '';
  optionsPanel.classList.remove('active');
}

function renderOptions(category) {
  const entity = getEntityById(gameState.activeCharacter);
  if (!entity) return;

  clearOptions();

  // ✅ NOVO: Buscar ações reais do GSM
  let actions = [];
  if (GSM) {
    actions = GSM.getActionsByCategory(entity.id, category);
    console.log(`[Iniciativa] Ações de ${category} para ${entity.name}:`, actions);
  } else {
    console.warn('[Iniciativa] GSM não disponível para buscar ações');
  }

  if (!actions || actions.length === 0) {
    const empty = document.createElement('div');
    empty.className = 'option-item disabled';
    empty.innerHTML = `
      <div class="option-name">Nenhuma ação disponível</div>
      <div class="option-desc">
        Esta entidade não possui ações nesta categoria.
      </div>
    `;
    optionsPanel.appendChild(empty);
    optionsPanel.classList.add('active');
    return;
  }

  actions.forEach(action => {
    const item = document.createElement('div');
    item.className = 'option-item';

    // Verificar se pode executar (tem energia suficiente)
    const currentEnergy = entity.energy || 0;
    const actionCost = action.cost || 0;
    const canExecute = actionCost <= currentEnergy;

    if (!canExecute) {
      item.classList.add('disabled');
    }

    // ✅ NOVO: Exibir descrição real da ficha
    const displayDesc = action.desc || action.description || 'Nenhuma descrição';
    const energyDisplay = action.cost ? `<small>Custo: ${action.cost} | Disponível: ${currentEnergy}/${entity.maxEnergy || 100}</small>` : '';

    item.innerHTML = `
      <div class="option-name">${action.name}</div>
      <div class="option-desc">
        ${displayDesc}<br>
        ${energyDisplay}
      </div>
    `;

    item.addEventListener('click', () => {
      if (!canExecute) {
        console.warn(`[Iniciativa] Ação desabilitada: energia insuficiente (${currentEnergy}/${actionCost})`);
        return;
      }
      executeAction(action, category);
    });

    optionsPanel.appendChild(item);
  });

  optionsPanel.classList.add('active');
}

/* ==================================================
   EVENTOS DOS BOTÕES
   ================================================== */

// Botões de categoria
if (categoryButtons) {
  categoryButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      categoryButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      gameState.selectedCategory = btn.dataset.category;
      renderOptions(gameState.selectedCategory);
    });
  });
}

// Botões de navegação (anterior/próximo)
const prevBtn = document.querySelector('.btn-icon[aria-label="Voltar"]');
const nextBtn = document.querySelector('.btn-icon[aria-label="Avançar"]');

if (nextBtn) {
  nextBtn.addEventListener('click', nextTurn);
}

if (prevBtn) {
  prevBtn.addEventListener('click', () => {
    // Implementar lógica de voltar turno se necessário
    console.log('Voltar turno ainda não implementado');
  });
}

/* ==================================================
   CRONÔMETRO
   ================================================== */

let isRunning = false;
let seconds = 0;
let timerInterval = null;

const timeDisplay = document.getElementById('time');
const playPauseBtn = document.getElementById('playPause');

if (playPauseBtn && timeDisplay) {
  playPauseBtn.addEventListener('click', () => {
    isRunning = !isRunning;
    
    if (isRunning) {
      playPauseBtn.textContent = '⏸';
      timerInterval = setInterval(() => {
        seconds++;
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        timeDisplay.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      }, 1000);
    } else {
      playPauseBtn.textContent = '▶';
      if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
      }
    }
  });
}

/* ==================================================
   ESCUTAR EVENTOS DO GSM
   ================================================== */

if (GSM) {
  // Quando uma entidade for adicionada
  GSM.on('entityAdded', (entity) => {
    console.log('[Iniciativa] Entidade adicionada:', entity.name);
    
    // Se a entidade tem inInitiative = true, adicionar à ordem automaticamente
    if (entity.inInitiative && !getInitiativeOrder().includes(entity.id)) {
      const order = getInitiativeOrder();
      order.push(entity.id);
      GSM.setInitiativeOrder(order);
    }
    
    renderInitiativeTrack();
    
    // Se é a primeira entidade, defini-la como ativa
    if (getInitiativeOrder().length === 1 && !GSM.getActiveEntity()) {
      GSM.setActiveEntity(entity.id);
      renderActiveEntity();
    }
  });

  // Quando uma entidade for removida
  GSM.on('entityRemoved', (entity) => {
    console.log('[Iniciativa] Entidade removida:', entity.name);
    renderInitiativeTrack();
    
    // Se a entidade ativa foi removida, selecionar a próxima
    if (gameState.activeCharacter === entity.id) {
      const nextOrder = getInitiativeOrder();
      if (nextOrder.length > 0) {
        GSM.setActiveEntity(nextOrder[0]);
      } else {
        GSM.setActiveEntity(null);
      }
      renderActiveEntity();
    }
  });

  // Quando uma entidade for atualizada
  GSM.on('entityUpdated', (entity) => {
    // Se for a entidade ativa, atualizar display
    if (entity.id === gameState.activeCharacter) {
      renderActiveEntity();
    }
  });

  // Quando a ordem de iniciativa mudar
  GSM.on('initiativeChanged', (order) => {
    console.log('[Iniciativa] Ordem de iniciativa atualizada:', order);
    renderInitiativeTrack();
  });

  // Quando a entidade ativa mudar
  GSM.on('activeEntityChanged', (entityId) => {
    console.log('[Iniciativa] Entidade ativa mudou para:', entityId);
    gameState.activeCharacter = entityId;
    renderActiveEntity();
    renderInitiativeTrack();
  });
}

/* ==================================================
   INIT
   ================================================== */

// Aguardar um pouco para garantir que GSM foi inicializado e totens foram registrados
setTimeout(() => {
  console.log('[Iniciativa] ⏳ Iniciando sincronização de totens...');
  console.log('[Iniciativa] Total de totens no DOM:', document.querySelectorAll('.token').length);
  console.log('[Iniciativa] GSM disponível?', !!GSM);
  console.log('[Iniciativa] Entidades no GSM:', GSM?.getAllEntities().length || 0);
  
  // Se existem totens no DOM mas não estão no GSM ainda, registrar agora
  sincronizarTotensDoMapa();

  console.log('[Iniciativa] Após sincronizar - Ordem de iniciativa:', GSM?.getInitiativeOrder());

  // Se não houver entidade ativa, definir a primeira da iniciativa
  if (!GSM?.getActiveEntityId() && GSM?.getInitiativeOrder().length > 0) {
    const firstEntity = GSM.getInitiativeOrder()[0];
    console.log('[Iniciativa] Definindo entidade ativa:', firstEntity);
    GSM.setActiveEntity(firstEntity);
  }

  // Renderizar estado inicial
  renderInitiativeTrack();
  renderActiveEntity();
  
  console.log('[Iniciativa] ✅ Sincronização completa. Iniciativa:', GSM?.getInitiativeOrder());
}, 500); // Aguardar 500ms para garantir que token-core terminou

// ===========================
// OBSERVAR NOVOS TOTENS PERIODICAMENTE
// ===========================
let lastTokenCount = document.querySelectorAll('.token').length;
const syncInterval = setInterval(() => {
  const currentTokenCount = document.querySelectorAll('.token').length;
  
  // Se novos totens foram adicionados, sincronizar
  if (currentTokenCount !== lastTokenCount) {
    console.log('[Iniciativa] Novos totens detectados, sincronizando...');
    sincronizarTotensDoMapa();
    renderInitiativeTrack();
    
    // Se a iniciativa estava vazia, definir a primeira como ativa
    if (!GSM?.getActiveEntityId() && GSM?.getInitiativeOrder().length > 0) {
      const firstEntity = GSM.getInitiativeOrder()[0];
      GSM.setActiveEntity(firstEntity);
      renderActiveEntity();
    }
    
    lastTokenCount = currentTokenCount;
  }
}, 300); // Checar a cada 300ms

// Observador de mutação para o container dos totens
const mapContainer = document.querySelector('.vtt') || document.querySelector('.map');
if (mapContainer) {
  const observer = new MutationObserver(() => {
    // Re-sincronizar quando o DOM muda
    const currentTokenCount = document.querySelectorAll('.token').length;
    if (currentTokenCount !== lastTokenCount) {
      console.log('[Iniciativa] DOM alterado, sincronizando totens...');
      sincronizarTotensDoMapa();
      renderInitiativeTrack();
      lastTokenCount = currentTokenCount;
    }
  });
  
  observer.observe(mapContainer, {
    childList: true,
    subtree: true
  });
  
  console.log('[Iniciativa] MutationObserver ativado para sincronização em tempo real');
}

console.log('[Iniciativa] Sistema inicializado e pronto para sincronizar com totens do mapa');
