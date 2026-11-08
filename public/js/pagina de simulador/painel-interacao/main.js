(function () {
  "use strict";

  const ROLE_STORAGE_KEY = "arena-user-role";
  const ROLE_MASTER = "master";
  const ROLE_PLAYER = "player";
  const restrictedLeftKeysForPlayer = new Set(["inimigos-left", "personagens"]);

  const leftKeys = new Map([
    ["iniciativa", "content-iniciativa"],
    ["inimigos-left", "content-inimigos-left"],
    ["personagens", "content-personagens"],
  ]);

  const rightKeys = new Map([
    ["chat", "content-chat"],
    ["musica", "content-musica"],
    ["manual", "content-fichas"],
    ["fichas", "content-fichas"],
    ["mapas", "content-mapas"],
    ["config", "content-config"],
  ]);


  function normalizeRole(rawRole) {
    const value = String(rawRole || "").trim().toLowerCase();
    if (value === ROLE_MASTER || value === ROLE_PLAYER) return value;
    return "";
  }

  function getStoredRole() {
    try {
      return normalizeRole(localStorage.getItem(ROLE_STORAGE_KEY));
    } catch (_) {
      return "";
    }
  }

  function getServerRole() {
    return normalizeRole(window.ARENA_SERVER_ROLE);
  }

  function getRoleFromUrl() {
    try {
      const params = new URLSearchParams(window.location.search);
      const role = normalizeRole(params.get("role"));
      if (!role) return "";

      localStorage.setItem(ROLE_STORAGE_KEY, role);
      params.delete("role");
      const query = params.toString();
      const cleanUrl = `${window.location.pathname}${query ? `?${query}` : ""}${window.location.hash || ""}`;
      window.history.replaceState({}, "", cleanUrl);
      return role;
    } catch (_) {
      return "";
    }
  }

  function ensureRoleSelected() {
    const role = getServerRole() || getRoleFromUrl() || getStoredRole();
    if (role) return role;

    window.location.href = "/";
    return "";
  }

  function isRestrictedPanelForRole(role, side, key) {
    return role === ROLE_PLAYER && side === "left" && restrictedLeftKeysForPlayer.has(key);
  }

  function applyRolePermissions(role) {
    if (role !== ROLE_PLAYER) return;

    const sidebarButtons = document.querySelectorAll(".sidebar-left .icon-btn");
    sidebarButtons.forEach((button) => {
      const onclickAttr = String(button.getAttribute("onclick") || "");
      const title = String(button.getAttribute("title") || "").toLowerCase();
      const shouldHide = onclickAttr.includes("inimigos-left") || onclickAttr.includes("personagens") || title.includes("inimigos") || title.includes("personagens");
      if (shouldHide) button.style.display = "none";
    });

    ["content-inimigos-left", "content-personagens"].forEach((sectionId) => {
      const section = document.getElementById(sectionId);
      if (!section) return;
      section.style.display = "none";
      section.classList.remove("active");
      section.setAttribute("aria-hidden", "true");
    });
  }

  function clearButtons(side) {
    const selector = side === "left" ? ".sidebar-left .icon-btn" : ".sidebar-right .icon-btn";
    document.querySelectorAll(selector).forEach((button) => button.classList.remove("active"));
  }

  function hideSections(containerSelector) {
    document.querySelectorAll(`${containerSelector} .panel-section`).forEach((section) => {
      section.style.display = "none";
      section.classList.remove("active");
      section.setAttribute("aria-hidden", "true");
    });
  }

  function setPanelVisibility(panel, isOpen) {
    if (!panel) return;
    panel.classList.toggle("open", isOpen);
    panel.setAttribute("aria-hidden", isOpen ? "false" : "true");
  }

  function initializeEnemyTabs() {
    document.querySelectorAll("#content-inimigos-left .enemy-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        const panel = tab.closest("#content-inimigos-left");
        if (!panel) return;

        panel.querySelectorAll(".enemy-tab").forEach((item) => item.classList.remove("active"));
        panel.querySelectorAll(".enemy-tab-content").forEach((item) => item.classList.remove("active"));

        tab.classList.add("active");
        const target = panel.querySelector(`#tab-${tab.dataset.tab}`);
        target?.classList.add("active");
      });
    });
  }

  function initializeCharacterTabs() {
    document.querySelectorAll("#content-personagens .char-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        const panel = tab.closest("#content-personagens");
        if (!panel) return;

        panel.querySelectorAll(".char-tab").forEach((item) => item.classList.remove("active"));
        panel.querySelectorAll(".char-tab-content").forEach((item) => item.classList.remove("active"));

        tab.classList.add("active");
        const target = panel.querySelector(`#tab-${tab.dataset.tab}`);
        target?.classList.add("active");
      });
    });
  }

  function initializeInitiativePanel() {
    const root = document.getElementById("content-iniciativa");
    if (!root) return;

    const GSM = window.GameStateManager;
    if (GSM?.importMapTokens) {
      GSM.importMapTokens({ silent: true });
    }

    const defaultActionsData = {
      attack: [
        { name: "Ataque Corpo a Corpo", meta: "1 ação • Alcance 1,5m", disabled: false },
        { name: "Ataque à Distância", meta: "1 ação • Alcance 30m", disabled: false },
        { name: "Ataque Duplo", meta: "2 ações • Requer 40 ST", disabled: true },
        { name: "Golpe Preciso", meta: "1 ação • +5 de acerto", disabled: false },
      ],
      magic: [
        { name: "Bola de Fogo", meta: "2 ações • 3d6 dano de fogo", disabled: false },
        { name: "Raio Arcano", meta: "1 ação • 1d10 dano elétrico", disabled: false },
        { name: "Cura Leve", meta: "1 ação • 1d8+3 HP", disabled: false },
        { name: "Escudo Mágico", meta: "Reação • +5 CA", disabled: false },
      ],
      defense: [
        { name: "Postura Defensiva", meta: "1 ação • +2 CA", disabled: false },
        { name: "Esquiva", meta: "Reação • Desvantagem no ataque", disabled: false },
        { name: "Bloqueio", meta: "Reação • Reduz dano pela metade", disabled: false },
      ],
      item: [
        { name: "Poção de Cura", meta: "Ação bônus • +20 HP", disabled: false },
        { name: "Poção de Mana", meta: "Ação bônus • +30 MP", disabled: true },
        { name: "Antídoto", meta: "1 ação • Remove veneno", disabled: false },
        { name: "Granada de Fumaça", meta: "1 ação • Área de 3m cega", disabled: false },
      ],
    };

    const q = (selector) => root.querySelector(selector);
    let currentTurn = 0;
    let currentCategory = "attack";
    let timerInterval = null;
    let timerSeconds = 0;
    let timerRunning = false;

    function getInitiativeEntities() {
      if (GSM?.getInitiativeEntities) return GSM.getInitiativeEntities();
      return [];
    }

    function getEntityImage(entity) {
      return entity?.portraitImage || entity?.imageUrl || entity?.image || entity?.img || '/images/player1.jpg';
    }

    function setEmptyActiveEntity() {
      const activeImg = q("#activeImg");
      const activeName = q("#activeName");
      const activeClass = q("#activeClass");
      if (activeImg) activeImg.src = '/images/player1.jpg';
      if (activeName) activeName.textContent = "Nenhuma entidade em uso";
      if (activeClass) activeClass.textContent = "Adicione uma ficha ao mapa";
      if (q("#hpValue")) q("#hpValue").textContent = "0 / 0";
      if (q("#hpFill")) q("#hpFill").style.width = "0%";
      if (q("#staminaValue")) q("#staminaValue").textContent = "0 / 0";
      if (q("#staminaFill")) q("#staminaFill").style.width = "0%";
      const manaBar = q("#manaBar");
      if (manaBar) manaBar.style.display = "none";
      if (q("#attributesStrip")) q("#attributesStrip").innerHTML = "";
      if (q("#statusList")) q("#statusList").innerHTML = '<div style="font-size:0.75rem;color:var(--text-tertiary);padding:4px 0;">Nenhuma ficha ativa no mapa.</div>';
    }

    function resourceWidth(value, max) {
      return `${Math.max(0, Math.min(100, ((Number(value) || 0) / Math.max(1, Number(max) || 1)) * 100))}%`;
    }

    function renderActiveEntity(idx) {
      const entities = getInitiativeEntities();
      if (!entities.length) {
        setEmptyActiveEntity();
        return;
      }

      if (idx >= entities.length) currentTurn = 0;
      if (idx < 0) currentTurn = entities.length - 1;
      const e = entities[currentTurn] || entities[0];

      const activeImg = q("#activeImg");
      const activeName = q("#activeName");
      const activeClass = q("#activeClass");
      if (!activeImg || !activeName || !activeClass) return;

      activeImg.src = getEntityImage(e);
      activeImg.alt = `${e.name || e.nome || 'Entidade'} — Portrait`;
      activeName.textContent = e.name || e.nome || 'Entidade';
      activeClass.textContent = e.class || e.classe || `${e.sourceType || e.type || 'Ficha'} Nv.${e.level || e.nivel || 1}`;

      q("#hpValue").textContent = `${Number(e.hp) || 0} / ${Number(e.maxHp) || 0}`;
      q("#hpFill").style.width = resourceWidth(e.hp, e.maxHp);

      q("#staminaValue").textContent = `${Number(e.stamina ?? e.energy) || 0} / ${Number(e.maxStamina ?? e.maxEnergy) || 0}`;
      q("#staminaFill").style.width = resourceWidth(e.stamina ?? e.energy, e.maxStamina ?? e.maxEnergy);

      const manaBar = q("#manaBar");
      if (Number(e.maxMana) > 0) {
        manaBar.style.display = "flex";
        manaBar.classList.remove('resource-placeholder');
        q("#manaValue").textContent = `${Number(e.mana) || 0} / ${Number(e.maxMana) || 0}`;
        q("#manaFill").style.width = resourceWidth(e.mana, e.maxMana);
      } else {
        manaBar.style.display = "flex";
        manaBar.classList.add('resource-placeholder');
        q("#manaValue").textContent = '0 / 0';
        q("#manaFill").style.width = '0%';
      }

      const attrStrip = q("#attributesStrip");
      attrStrip.innerHTML = "";
      Object.entries(e.attrs || e.atributos || {}).forEach(([k, v]) => {
        const mod = Math.floor(((Number(v) || 10) - 10) / 2);
        const sign = mod >= 0 ? "+" : "";
        const chip = document.createElement("span");
        chip.className = "attr-chip";
        chip.innerHTML = `<strong>${k}</strong> ${v} <span style="color:var(--text-tertiary)">(${sign}${mod})</span>`;
        attrStrip.appendChild(chip);
      });

      const statusList = q("#statusList");
      statusList.innerHTML = "";
      const statuses = Array.isArray(e.status) ? e.status : [];
      if (!statuses.length) {
        const empty = document.createElement("div");
        empty.style.cssText = "font-size:0.75rem;color:var(--text-tertiary);padding:4px 0;";
        empty.textContent = "Nenhum efeito ativo";
        statusList.appendChild(empty);
      } else {
        statuses.forEach((s) => {
          const tag = document.createElement("div");
          tag.className = `status-tag ${s.type || 'buff'}`;
          tag.innerHTML = `<span class="status-icon"></span><span>${s.label || s.nome || 'Efeito'}</span><span class="status-desc">${s.desc || s.descricao || s.label || 'Efeito ativo'}</span>`;
          statusList.appendChild(tag);
        });
      }
    }

    function renderInitiativeTrack() {
      const track = q("#initiativeTrack");
      if (!track) return;

      const entities = getInitiativeEntities();
      track.innerHTML = "";

      if (!entities.length) {
        const empty = document.createElement('div');
        empty.style.cssText = 'font-size:0.75rem;color:var(--text-tertiary);padding:2px 0;';
        empty.textContent = 'Nenhuma ficha em iniciativa.';
        track.appendChild(empty);
        return;
      }

      entities.forEach((e, i) => {
        const token = document.createElement("div");
        token.className = `init-token${i === currentTurn ? " active" : ""}${i < currentTurn ? " turn-done" : ""}`;
        token.title = `${e.name || e.nome} — ${e.class || e.classe || 'Ficha'}`;
        const portrait = document.createElement('img');
        portrait.src = getEntityImage(e);
        portrait.alt = e.name || e.nome || 'Totem';
        token.appendChild(portrait);
        token.onclick = () => {
          if (window.ArenaNetwork) { window.ArenaNetwork.selectTurn(e.id); return; }
          currentTurn = i;
          document.querySelectorAll('.token.selected').forEach((item) => item.classList.remove('selected'));
          document.querySelector(`.token[data-id="${CSS.escape(e.id)}"]`)?.classList.add('selected');
          renderAll();
        };
        track.appendChild(token);
      });
    }

    function getActionsForCategory(entity, category) {
      if (entity?.actions && Array.isArray(entity.actions[category])) {
        return entity.actions[category];
      }
      return defaultActionsData[category] || [];
    }

    function renderActions(cat) {
      currentCategory = cat || currentCategory;
      const panel = q("#optionsPanel");
      if (!panel) return;

      const entities = getInitiativeEntities();
      const active = entities[currentTurn] || null;
      panel.innerHTML = "";
      const list = getActionsForCategory(active, currentCategory);

      if (!list.length) {
        panel.innerHTML = '<div class="option-card disabled"><span class="option-name">Sem ações cadastradas</span><span class="option-meta"><span>Adicione ações na ficha</span></span></div>';
        return;
      }

      list.forEach((a) => {
        const card = document.createElement("div");
        card.className = `option-card${a.disabled ? " disabled" : ""}`;
        const metaParts = String(a.meta || '1 ação • Alcance variável').split("•");
        card.innerHTML = `<span class="option-name">${a.name}</span><span class="option-meta"><span>⏱ ${metaParts[0].trim()}</span><span>📐 ${metaParts[1]?.trim() || "-"}</span></span>`;

        if (!a.disabled) {
          card.onclick = () => {
            root.querySelectorAll(".option-card").forEach((item) => { item.style.borderColor = ""; });
            card.style.borderColor = "var(--accent)";
            if (active) window.addTimelineEvent?.({ tipo: 'action', texto: `${active.name || active.nome} preparou: ${a.name}` });
          };
        }

        panel.appendChild(card);
      });
    }

    function renderAll() {
      const entities = getInitiativeEntities();
      if (window.ArenaNetwork?.ready) {
        currentTurn = Math.max(0, entities.findIndex(entity => entity.id === window.ArenaNetwork.activeId));
      }
      if (currentTurn >= entities.length) currentTurn = Math.max(0, entities.length - 1);
      renderActiveEntity(currentTurn);
      renderInitiativeTrack();
      renderActions(currentCategory);
    }

    function formatTime(seconds) {
      const m = Math.floor(seconds / 60).toString().padStart(2, "0");
      const s = (seconds % 60).toString().padStart(2, "0");
      return `${m}:${s}`;
    }

    function resetTimer() {
      timerSeconds = 0;
      const timer = q("#time");
      if (timer) timer.textContent = "00:00";
    }

    function toggleTimer() {
      const btn = q("#playPause");
      const timer = q("#time");
      if (!btn || !timer) return;

      if (timerRunning) {
        clearInterval(timerInterval);
        timerRunning = false;
        btn.textContent = "▶";
        btn.classList.remove("paused");
      } else {
        timerInterval = setInterval(() => {
          timerSeconds += 1;
          timer.textContent = formatTime(timerSeconds);
        }, 1000);
        timerRunning = true;
        btn.textContent = "⏸";
        btn.classList.add("paused");
      }
    }

    const prevTurn = q("#prevTurn");
    const nextTurn = q("#nextTurn");
    const playPause = q("#playPause");
    if (playPause) playPause.onclick = toggleTimer;

    if (prevTurn) {
      prevTurn.onclick = () => {
        if (window.ArenaNetwork) { window.ArenaNetwork.nextTurn(-1); return; }
        const entities = getInitiativeEntities();
        if (!entities.length) return;
        currentTurn = (currentTurn - 1 + entities.length) % entities.length;
        resetTimer();
        renderAll();
      };
    }

    if (nextTurn) {
      nextTurn.onclick = () => {
        if (window.ArenaNetwork) { window.ArenaNetwork.nextTurn(1); return; }
        const entities = getInitiativeEntities();
        if (!entities.length) return;
        currentTurn = (currentTurn + 1) % entities.length;
        resetTimer();
        renderAll();
      };
    }

    root.querySelectorAll(".category-btn").forEach((btn) => {
      btn.onclick = () => {
        root.querySelectorAll(".category-btn").forEach((item) => item.classList.remove("active"));
        btn.classList.add("active");
        renderActions(btn.dataset.cat);
      };
    });

    if (GSM?.on) {
      ['entity:add', 'entity:update', 'entity:remove', 'entity:move', 'initiative:update'].forEach((eventName) => {
        GSM.on(eventName, () => renderAll());
      });
    }

    window.addEventListener('arena:board', renderAll);
    renderAll();
  }

  function initializeEnemyPanel() {
    const root = document.getElementById("content-inimigos-left");
    if (!root) return;

    const GSM = window.GameStateManager;
    const q = (selector) => root.querySelector(selector);
    let currentEnemyId = null;

    const isEnemy = (entity) => entity && (
      entity.enemyType === "normal" || entity.enemyType === "boss" ||
      ["criatura", "enemy", "inimigo", "boss"].includes(String(entity.sourceType || entity.type || "").toLowerCase())
    );

    function getReference(entity) {
      return GSM?.resolveReference?.(entity?.sourceType || "criatura", entity?.sourceId, entity?.name || entity?.nome) ||
        (window.REFERENCE_DATABASE?.criatura || []).find((item) => String(item.id) === String(entity?.sourceId) || item.nome === entity?.name) || {};
    }

    function fallbackEnemy(reference) {
      return {
        id: `criatura-${reference.id}`,
        sourceType: "criatura",
        sourceId: reference.id,
        name: reference.nome,
        nome: reference.nome,
        role: reference.role || reference.tipo,
        enemyType: reference.categoria_inimigo || reference.tipo,
        portraitImage: reference.portraitImage || reference.imagem_valor,
        attrs: reference.attrs || {},
        gm: reference.gm || {}
      };
    }

    function getEnemies() {
      const active = (GSM?.getInUseEntities?.() || []).filter(isEnemy);
      if (active.length) return active;
      return (window.REFERENCE_DATABASE?.criatura || []).map(fallbackEnemy);
    }

    function getCharacters() {
      const db = window.REFERENCE_DATABASE?.personagem || [];
      const active = (GSM?.getInUseEntities?.() || []).filter((entity) => !isEnemy(entity));
      const bySource = new Map(active.map((entity) => [String(entity.sourceId), entity]));
      return db.map((reference) => bySource.get(String(reference.id)) || {
        id: `personagem-${reference.id}`,
        sourceType: "personagem",
        sourceId: reference.id,
        name: reference.nome,
        attrs: reference.attrs || {},
        role: reference.role || reference.classe,
        portraitImage: reference.portraitImage || reference.imagem_valor
      });
    }

    function gmFor(entity) {
      return entity?.gm || getReference(entity)?.gm || {};
    }

    function attrsFor(character) {
      const reference = GSM?.resolveReference?.(character?.sourceType || "personagem", character?.sourceId, character?.name) ||
        (window.REFERENCE_DATABASE?.personagem || []).find((item) => String(item.id) === String(character?.sourceId));
      return character?.attrs || character?.atributos || reference?.attrs || {};
    }

    function saveReading(character, test) {
      const ability = String(test?.ability || "").toUpperCase();
      const score = Number(attrsFor(character)?.[ability]) || 10;
      const modifier = Math.floor((score - 10) / 2);
      const needed = Number(test.dc || 10) - modifier;
      let level = "Baixo";
      let color = "var(--success)";
      if (needed >= 16) { level = "Crítico"; color = "var(--danger)"; }
      else if (needed >= 13) { level = "Alto"; color = "var(--danger)"; }
      else if (needed >= 9) { level = "Médio"; color = "var(--warning)"; }
      return { ability, modifier, needed, level, color };
    }

    function enemyRiskRows(enemy) {
      const gm = gmFor(enemy);
      const tests = Array.isArray(gm.tests) ? gm.tests : [];
      const characters = getCharacters();
      if (!tests.length || !characters.length) return [];

      return tests.flatMap((test) => characters.map((character) => {
        const reading = saveReading(character, test);
        return { character, test, reading };
      }));
    }

    function mostExposed(enemy) {
      const rank = { Baixo: 1, Médio: 2, Alto: 3, Crítico: 4 };
      return enemyRiskRows(enemy).sort((a, b) => (rank[b.reading.level] || 0) - (rank[a.reading.level] || 0) || b.reading.needed - a.reading.needed)[0] || null;
    }

    root.querySelectorAll(".enemy-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        root.querySelectorAll(".enemy-tab").forEach((item) => item.classList.remove("active"));
        root.querySelectorAll(".enemy-tab-content").forEach((item) => item.classList.remove("active"));
        tab.classList.add("active");
        q(`#tab-${tab.dataset.tab}`)?.classList.add("active");
      });
    });

    function renderEnemySummary() {
      const panel = q("#tab-resumo");
      if (!panel) return;
      const enemies = getEnemies();
      const grouped = new Map();
      enemies.forEach((enemy) => {
        const name = enemy.name || enemy.nome || "Inimigo";
        grouped.set(name, (grouped.get(name) || 0) + 1);
      });
      const composition = Array.from(grouped, ([name, count]) => `${name} ×${count}`).join(" • ") || "Nenhum inimigo ativo";
      const exposed = enemies.map((enemy) => ({ enemy, row: mostExposed(enemy) })).filter((item) => item.row)
        .sort((a, b) => (Number(b.row?.reading?.needed) || 0) - (Number(a.row?.reading?.needed) || 0))[0];
      const boss = enemies.find((enemy) => enemy.enemyType === "boss") || enemies[0];
      const bossGm = gmFor(boss);

      panel.innerHTML = `
        <div class="enemy-quick-stats">
          <div class="enemy-stat-mini"><span class="label">Em campo</span><span class="value">${enemies.length}</span><span class="sub">${composition}</span></div>
          <div class="enemy-stat-mini warning"><span class="label">Foco</span><span class="value">Decisão</span><span class="sub">Use comportamento, não ficha</span></div>
          <div class="enemy-stat-mini danger"><span class="label">Maior risco</span><span class="value">${exposed ? (exposed.row?.reading?.level || "—") : "—"}</span><span class="sub">${exposed ? `${exposed.row?.character?.name || exposed.row?.character?.nome || "Personagem"} vs ${exposed.enemy?.name || exposed.enemy?.nome || "Inimigo"}` : "Sem teste crítico mapeado"}</span></div>
          <div class="enemy-stat-mini success"><span class="label">Estado</span><span class="value">Pronto</span><span class="sub">Leitura tática da sessão</span></div>
        </div>
        <div class="enemy-card">
          <div class="enemy-card-title">Leitura do Encontro</div>
          <div class="enemy-objective"><span class="obj-tag">Ameaça</span><span class="obj-title">${boss?.name || boss?.nome || "Sem ameaça ativa"}</span><p class="obj-desc">${bossGm.objetivo || "Selecione um inimigo para consultar como ele tende a agir."}</p></div>
          <div class="enemy-objective"><span class="obj-tag">Brecha</span><span class="obj-title">O que reduz a eficiência inimiga</span><p class="obj-desc">${bossGm.ruimContra || "Espalhe o grupo, use terreno e explore as fraquezas comportamentais de cada criatura."}</p></div>
        </div>
        <div class="enemy-card">
          <div class="enemy-card-title">Quem está mais exposto?</div>
          <ul class="enemy-info-list">
            ${enemies.map((enemy) => {
              const row = mostExposed(enemy);
              if (!row) return `<li><strong>${enemy.name || enemy.nome}:</strong> sem teste de resistência cadastrado.</li>`;
              return `<li><strong>${enemy.name || enemy.nome}:</strong> ${row.character?.name || row.character?.nome || "Personagem"} — ${row.test?.name || "Teste"}, ${row.test?.ability || "—"} CD ${row.test?.dc ?? "—"}; precisa ${row.reading?.needed ?? "—"}+ no d20.</li>`;
            }).join("")}
          </ul>
        </div>
        <div class="enemy-alert"><div class="alert-title">⚠️ Regra do painel</div><p class="alert-text">Aqui não é a ficha. Use esta leitura para decidir alvo, comportamento, teste provável e consequência durante a sessão.</p></div>
      `;
    }

    function renderEnemyProfile() {
      const enemies = getEnemies();
      if (!enemies.length) return;
      let enemy = enemies.find((item) => String(item.id) === String(currentEnemyId));
      if (!enemy) enemy = enemies[0];
      currentEnemyId = enemy.id;
      const gm = gmFor(enemy);
      const profile = q("#enemyProfile");
      if (!profile) return;
      const exposed = mostExposed(enemy);
      const testBlocks = (gm.tests || []).map((test) => {
        const rows = getCharacters().map((character) => {
          const reading = saveReading(character, test);
          return `<div style="margin-top:5px"><strong>${character.name || character.nome}:</strong> <span style="color:${reading.color};font-weight:700">${reading.level}</span> — precisa ${reading.needed}+ (${test.ability} CD ${test.dc})</div>`;
        }).join("");
        return `<div style="margin-top:8px"><strong>${test.name}</strong> — ${test.consequence || "Teste relevante do inimigo."}${rows}</div>`;
      }).join("") || "Nenhum teste operacional cadastrado.";

      profile.innerHTML = `
        <div class="enemy-card">
          <div class="enemy-profile-header">
            <div class="enemy-profile-avatar">${enemy.portraitImage ? `<img src="${enemy.portraitImage}" alt="${enemy.name || enemy.nome}">` : "👹"}</div>
            <div class="enemy-profile-info"><div class="enemy-profile-name">${enemy.name || enemy.nome}</div><div class="enemy-profile-role">${gm.funcao || enemy.role || "Ameaça do encontro"}</div></div>
          </div>
          <div class="enemy-profile-grid">
            <div class="enemy-profile-box"><div class="box-label">Objetivo</div><p class="box-text">${gm.objetivo || "Pressionar o grupo conforme sua função."}</p></div>
            <div class="enemy-profile-box"><div class="box-label">É atraído por</div><p class="box-text">${gm.atrai || "Alvos expostos ou que interfiram no objetivo."}</p></div>
            <div class="enemy-profile-box"><div class="box-label">Melhor contra</div><p class="box-text">${gm.melhorContra || "Situações favoráveis à sua função."}</p></div>
            <div class="enemy-profile-box"><div class="box-label">Ruim contra</div><p class="box-text">${gm.ruimContra || "Jogadores que neguem sua função tática."}</p></div>
            <div class="enemy-profile-box"><div class="box-label">Sozinho</div><p class="box-text">${gm.sozinho || "Age de forma conservadora."}</p></div>
            <div class="enemy-profile-box"><div class="box-label">Em grupo</div><p class="box-text">${gm.emGrupo || "Coopera com aliados para criar vantagem."}</p></div>
            <div class="enemy-profile-box full-width"><div class="box-label">Maior risco no grupo atual</div><p class="box-text">${exposed ? `<strong>${exposed.row?.character?.name || exposed.row?.character?.nome || "Personagem"}</strong> contra <strong>${exposed.row?.test?.name || "Teste"}</strong>: ${exposed.row?.test?.ability || "—"} CD ${exposed.row?.test?.dc ?? "—"}, precisa ${exposed.row?.reading?.needed ?? "—"}+ no d20.` : "Sem comparação disponível."}</p></div>
            <div class="enemy-profile-box full-width"><div class="box-label">Testes rápidos</div><p class="box-text">${testBlocks}</p></div>
            <div class="enemy-profile-box full-width"><div class="box-label">Moral / recuo</div><p class="box-text">${gm.moral || "Recua quando o objetivo deixa de compensar o risco."}</p></div>
          </div>
        </div>
      `;
    }

    function renderEnemyTrack() {
      const track = q("#enemyTrack");
      if (!track) return;
      const enemies = getEnemies();
      if (!enemies.some((item) => String(item.id) === String(currentEnemyId))) currentEnemyId = enemies[0]?.id || null;
      track.innerHTML = "";
      enemies.forEach((enemy) => {
        const token = document.createElement("div");
        token.className = `enemy-token${String(enemy.id) === String(currentEnemyId) ? " active" : ""}`;
        token.title = `${enemy.name || enemy.nome} — ${gmFor(enemy).funcao || enemy.role || "Inimigo"}`;
        token.innerHTML = enemy.portraitImage ? `<img src="${enemy.portraitImage}" alt="${enemy.name || enemy.nome}">` : "👹";
        token.onclick = () => { currentEnemyId = enemy.id; renderEnemyTrack(); renderEnemyProfile(); };
        track.appendChild(token);
      });
    }

    function renderConditionalScript() {
      const panel = q("#tab-roteiro .enemy-timeline");
      if (!panel) return;
      const enemies = getEnemies();
      panel.innerHTML = enemies.map((enemy) => {
        const gm = gmFor(enemy);
        const triggers = gm.triggers || [];
        return `<div class="enemy-timeline-item${enemy.enemyType === "boss" ? " danger" : ""}"><span class="enemy-timeline-badge">${enemy.name || enemy.nome}</span><div class="enemy-timeline-title">Roteiro condicional</div><ul class="enemy-timeline-list">${triggers.map((trigger) => `<li>${trigger}</li>`).join("") || `<li>Reaja ao posicionamento dos jogadores; não siga rodadas fixas.</li>`}</ul></div>`;
      }).join("");
    }

    function renderTelegraphs() {
      const card = q("#tab-narracao .enemy-card");
      if (!card) return;
      const enemies = getEnemies();
      card.innerHTML = `<div class="enemy-card-title">Narração e Telegraph</div>` + enemies.map((enemy) => `<div class="enemy-quote"><div class="quote-tag">${enemy.name || enemy.nome} — sinal antes da ação</div><p class="quote-text">“${gmFor(enemy).telegraph || "A criatura muda a postura e deixa sua intenção perceptível por um instante."}”</p></div>`).join("");
    }

    const notesTextarea = q("#enemyNotes");
    const notesStatus = q("#notesStatus");
    const clearBtn = q("#clearNotes");
    if (notesTextarea) {
      const savedNotes = localStorage.getItem("arena-enemy-notes");
      if (savedNotes) notesTextarea.value = savedNotes;
      notesTextarea.addEventListener("input", () => {
        localStorage.setItem("arena-enemy-notes", notesTextarea.value);
        if (notesStatus) { notesStatus.textContent = "Salvo ✓"; setTimeout(() => { notesStatus.textContent = "Notas salvas localmente."; }, 1400); }
      });
    }
    if (clearBtn && notesTextarea) clearBtn.addEventListener("click", () => { notesTextarea.value = ""; localStorage.removeItem("arena-enemy-notes"); if (notesStatus) notesStatus.textContent = "Limpo"; });

    function renderAllEnemySupport() {
      renderEnemySummary();
      renderEnemyTrack();
      renderEnemyProfile();
      renderConditionalScript();
      renderTelegraphs();
    }

    if (GSM?.on) ["entity:add", "entity:update", "entity:remove"].forEach((eventName) => GSM.on(eventName, renderAllEnemySupport));
    renderAllEnemySupport();
  }

  function initializeCharacterPanel() {
    const root = document.getElementById("content-personagens");
    if (!root) return;

    const GSM = window.GameStateManager;
    const q = (selector) => root.querySelector(selector);
    let currentCharId = null;

    const isEnemy = (entity) => entity && (
      entity.enemyType === "normal" || entity.enemyType === "boss" ||
      ["criatura", "enemy", "inimigo", "boss"].includes(String(entity.sourceType || entity.type || "").toLowerCase())
    );

    function getCharacters() {
      const db = window.REFERENCE_DATABASE?.personagem || [];
      const active = (GSM?.getInUseEntities?.() || []).filter((entity) => !isEnemy(entity));
      const activeBySource = new Map(active.map((entity) => [String(entity.sourceId), entity]));
      return db.map((reference) => ({
        ...reference,
        ...(activeBySource.get(String(reference.id)) || {}),
        id: activeBySource.get(String(reference.id))?.id || `personagem-${reference.id}`,
        sourceId: reference.id,
        sourceType: "personagem",
        name: activeBySource.get(String(reference.id))?.name || reference.nome,
        role: activeBySource.get(String(reference.id))?.role || reference.role || reference.classe,
        portraitImage: activeBySource.get(String(reference.id))?.portraitImage || reference.portraitImage || reference.imagem_valor,
        attrs: activeBySource.get(String(reference.id))?.attrs || reference.attrs || {},
        gm: reference.gm || {}
      }));
    }

    function getEnemies() {
      const active = (GSM?.getInUseEntities?.() || []).filter(isEnemy);
      return active.map((enemy) => ({ ...enemy, gm: enemy.gm || GSM?.resolveReference?.(enemy.sourceType || "criatura", enemy.sourceId, enemy.name)?.gm || {} }));
    }

    function abilityModifier(score) {
      return Math.floor(((Number(score) || 10) - 10) / 2);
    }

    function testRisk(character, test, enemy) {
      const ability = String(test?.ability || "").toUpperCase();
      const mod = abilityModifier(character.attrs?.[ability]);
      const needed = Number(test.dc || 10) - mod;
      let level = "Baixo", color = "var(--success)", rank = 1;
      if (needed >= 16) { level = "Crítico"; color = "var(--danger)"; rank = 4; }
      else if (needed >= 13) { level = "Alto"; color = "var(--danger)"; rank = 3; }
      else if (needed >= 9) { level = "Médio"; color = "var(--warning)"; rank = 2; }
      return { enemy, test, ability, mod, needed, level, color, rank };
    }

    function risksFor(character) {
      return getEnemies().flatMap((enemy) => (enemy.gm?.tests || []).map((test) => testRisk(character, test, enemy)))
        .sort((a, b) => b.rank - a.rank || b.needed - a.needed);
    }

    function abilitySummary(character, direction = "high") {
      const pairs = Object.entries(character.attrs || {}).map(([ability, score]) => ({ ability, score: Number(score) || 10, mod: abilityModifier(score) }));
      pairs.sort((a, b) => direction === "high" ? b.score - a.score : a.score - b.score);
      return pairs.slice(0, 2).map((item) => `${item.ability} ${item.mod >= 0 ? "+" : ""}${item.mod}`).join(" • ") || "—";
    }

    root.querySelectorAll(".char-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        root.querySelectorAll(".char-tab").forEach((item) => item.classList.remove("active"));
        root.querySelectorAll(".char-tab-content").forEach((item) => item.classList.remove("active"));
        tab.classList.add("active");
        q(`#tab-${tab.dataset.tab}`)?.classList.add("active");
      });
    });

    function renderCharacterSummary() {
      const panel = q("#tab-resumo");
      if (!panel) return;
      const characters = getCharacters();
      const enemies = getEnemies();
      const exposures = characters.map((character) => ({ character, risk: risksFor(character)[0] })).filter((item) => item.risk).sort((a, b) => b.risk.rank - a.risk.rank || b.risk.needed - a.risk.needed);
      const top = exposures[0];
      panel.innerHTML = `
        <div class="char-quick-stats">
          <div class="char-stat-mini"><span class="label">Dossiês</span><span class="value">${characters.length}</span><span class="sub">${characters.map((c) => c.name).join(", ")}</span></div>
          <div class="char-stat-mini warning"><span class="label">Ameaças</span><span class="value">${enemies.length}</span><span class="sub">Cruzadas com o grupo</span></div>
          <div class="char-stat-mini danger"><span class="label">Mais exposto</span><span class="value">${top ? top.risk.level : "—"}</span><span class="sub">${top ? `${top.character?.name || top.character?.nome || "Personagem"} vs ${top.risk?.enemy?.name || top.risk?.enemy?.nome || "Inimigo"}` : "Sem ameaça ativa"}</span></div>
          <div class="char-stat-mini success"><span class="label">Uso</span><span class="value">Mestre</span><span class="sub">Decisão rápida em sessão</span></div>
        </div>
        <div class="char-card"><div class="char-card-title">Leitura rápida do grupo</div>
          ${characters.map((character) => {
            const risk = risksFor(character)[0];
            return `<div class="char-note"><strong>${character.name} — ${character.gm?.funcao || character.role}</strong><p>${risk ? `Maior pressão atual: ${risk.enemy.name} / ${risk.test.name} (${risk.level}; precisa ${risk.needed}+).` : character.gm?.leitura || "Sem ameaça ativa mapeada."}</p></div>`;
          }).join("")}
        </div>
        <div class="char-card"><div class="char-card-title">O que o mestre precisa lembrar</div><div class="char-note"><strong>Não consulte a ficha por aqui.</strong><p>O Dossiê transforma atributos em leitura: onde pressionar, onde o personagem é confiável e qual inimigo representa o maior risco agora.</p></div></div>
      `;
    }

    function renderCharProfile() {
      const characters = getCharacters();
      if (!characters.length) return;
      let character = characters.find((item) => String(item.id) === String(currentCharId));
      if (!character) character = characters[0];
      currentCharId = character.id;
      const profile = q("#charProfile");
      if (!profile) return;
      const risks = risksFor(character);
      const mainRisk = risks[0];
      const gm = character.gm || {};
      const currentThreats = risks.length ? risks.slice(0, 4).map((risk) => `<div style="margin-top:5px"><strong>${risk.enemy.name} / ${risk.test.name}:</strong> <span style="color:${risk.color};font-weight:700">${risk.level}</span> — ${risk.ability} CD ${risk.test.dc}, precisa ${risk.needed}+.</div>`).join("") : "Nenhum inimigo ativo com teste mapeado.";

      profile.innerHTML = `
        <div class="char-card">
          <div class="char-profile-header">
            <div class="char-profile-avatar">${character.portraitImage ? `<img src="${character.portraitImage}" alt="${character.name}">` : "🧙"}</div>
            <div class="char-profile-info"><div class="char-profile-name">${character.name}</div><div class="char-profile-role">${gm.funcao || character.role || character.classe || "Personagem"}</div></div>
          </div>
          <div class="char-profile-grid">
            <div class="char-profile-box"><div class="box-label">Papel na sessão</div><p class="box-text">${gm.leitura || character.descricao || "Observe como este personagem altera as decisões do encontro."}</p></div>
            <div class="char-profile-box"><div class="box-label">Confiável em</div><p class="box-text">${abilitySummary(character, "high")}</p></div>
            <div class="char-profile-box"><div class="box-label">Pressione com</div><p class="box-text">${gm.pressioneCom || "Situações que atinjam seus testes menos confiáveis."}</p></div>
            <div class="char-profile-box"><div class="box-label">Testes vulneráveis</div><p class="box-text">${abilitySummary(character, "low")}</p></div>
            <div class="char-profile-box full-width"><div class="box-label">Funciona bem contra</div><p class="box-text">${gm.forteContra || "Situações que valorizem sua função."}</p></div>
            <div class="char-profile-box full-width"><div class="box-label">Risco no encontro atual</div><p class="box-text">${mainRisk ? `<strong style="color:${mainRisk.color}">${mainRisk.level}</strong> — maior ameaça: <strong>${mainRisk.enemy.name}</strong>, ${mainRisk.test.name}. Precisa ${mainRisk.needed}+ no d20 para ${mainRisk.ability} CD ${mainRisk.test.dc}.` : "Sem ameaça ativa com teste operacional cadastrado."}</p></div>
            <div class="char-profile-box full-width"><div class="box-label">Comparação com as ameaças</div><p class="box-text">${currentThreats}</p></div>
            <div class="char-profile-box full-width"><div class="box-label">Oportunidade para o Mestre</div><p class="box-text">${gm.oportunidade || "Crie uma decisão que destaque a função deste personagem sem neutralizá-lo gratuitamente."}</p></div>
          </div>
        </div>
      `;
    }

    function renderCharTrack() {
      const track = q("#charTrack");
      if (!track) return;
      const characters = getCharacters();
      if (!characters.some((item) => String(item.id) === String(currentCharId))) currentCharId = characters[0]?.id || null;
      track.innerHTML = "";
      characters.forEach((character) => {
        const token = document.createElement("div");
        token.className = `char-token${String(character.id) === String(currentCharId) ? " active" : ""}`;
        token.title = `${character.name} — ${character.gm?.funcao || character.role || "Personagem"}`;
        token.innerHTML = character.portraitImage ? `<img src="${character.portraitImage}" alt="${character.name}">` : "🧙";
        token.onclick = () => { currentCharId = character.id; renderCharTrack(); renderCharProfile(); };
        track.appendChild(token);
      });
    }

    const notesTextarea = q("#charNotes");
    const notesStatus = q("#notesStatusChar");
    const clearBtn = q("#clearNotesChar");
    if (notesTextarea) {
      const savedNotes = localStorage.getItem("arena-char-notes");
      if (savedNotes) notesTextarea.value = savedNotes;
      notesTextarea.addEventListener("input", () => {
        localStorage.setItem("arena-char-notes", notesTextarea.value);
        if (notesStatus) { notesStatus.textContent = "Salvo ✓"; setTimeout(() => { notesStatus.textContent = "Notas salvas localmente."; }, 1400); }
      });
    }
    if (clearBtn && notesTextarea) clearBtn.addEventListener("click", () => { notesTextarea.value = ""; localStorage.removeItem("arena-char-notes"); if (notesStatus) notesStatus.textContent = "Limpo"; });

    function renderAllCharacterSupport() { renderCharacterSummary(); renderCharTrack(); renderCharProfile(); }
    if (GSM?.on) ["entity:add", "entity:update", "entity:remove"].forEach((eventName) => GSM.on(eventName, renderAllCharacterSupport));
    renderAllCharacterSupport();
  }

  function buildChessBoard() {
    const board = (document.getElementById("chessBoard") || document.querySelector(".map"));
    if (!board || board.children.length) return;

    const tokens = new Map([
      ["B2", "P1"],
      ["C3", "P2"],
      ["D2", "P3"],
      ["F6", "I1"],
      ["G5", "I2"],
      ["E7", "B"],
    ]);

    const letters = ["A", "B", "C", "D", "E", "F", "G", "H"];
    for (let row = 8; row >= 1; row -= 1) {
      for (let col = 0; col < 8; col += 1) {
        const coord = `${letters[col]}${row}`;
        const cell = document.createElement("div");
        cell.className = "board-cell";
        cell.textContent = coord;

        if (tokens.has(coord)) {
          cell.classList.add("has-token");
          cell.dataset.token = tokens.get(coord);
        }

        board.appendChild(cell);
      }
    }
  }

  window.closePanelSide = function closePanelSide(side) {
    const normalizedSide = side === "right" ? "right" : "left";
    const panelId = normalizedSide === "left" ? "panel-left" : "panel-right";
    const sectionsSelector = normalizedSide === "left" ? "#panel-left-sections" : "#panel-right-sections";

    const panel = document.getElementById(panelId);
    setPanelVisibility(panel, false);
    panel?.classList.remove("ficha-expanded");
    hideSections(sectionsSelector);
    clearButtons(normalizedSide);
  };

  window.closeAllPanels = function closeAllPanels() {
    window.closePanelSide("left");
    window.closePanelSide("right");
  };

  window.togglePanel = function togglePanel(key, side, event) {
    const normalizedSide = side === "right" ? "right" : "left";
    const role = getStoredRole();
    if (isRestrictedPanelForRole(role, normalizedSide, key)) return;

    const panel = document.getElementById(normalizedSide === "left" ? "panel-left" : "panel-right");
    if (!panel) return;

    const sectionsSelector = normalizedSide === "left" ? "#panel-left-sections" : "#panel-right-sections";
    const targetId = normalizedSide === "left" ? leftKeys.get(key) : rightKeys.get(key);
    const target = targetId ? document.getElementById(targetId) : null;

    if (!target) return;

    const alreadyOpen = panel.classList.contains("open") && target.classList.contains("active");

    hideSections(sectionsSelector);
    clearButtons(normalizedSide);

    if (alreadyOpen) {
      setPanelVisibility(panel, false);
      panel.classList.remove("ficha-expanded");
      return;
    }

    panel.classList.remove("ficha-expanded");
    setPanelVisibility(panel, true);
    target.style.display = "flex";
    target.classList.add("active");
    target.setAttribute("aria-hidden", "false");
    event?.currentTarget?.classList.add("active");
  };

  window.toggleAccordion = function toggleAccordion(header) {
    const accordion = header?.closest(".accordion");
    if (!accordion) return;
    accordion.classList.toggle("open");
  };

  window.switchMapTab = function switchMapTab(tab, event) {
    document.querySelectorAll("#content-mapas .panel-tabs .panel-tab").forEach((btn) => {
      btn.classList.remove("active");
    });
    event?.currentTarget?.classList.add("active");

    ["controles", "configuracoes", "totens"].forEach((key) => {
      const panel = document.getElementById(`map-tab-${key}`);
      if (!panel) return;
      panel.style.display = key === tab ? "block" : "none";
    });
  };

  window.toggleSecret = function toggleSecret(header) {
    const body = header?.nextElementSibling;
    if (!body) return;

    body.classList.toggle("open");
    const toggle = header.querySelector(".enemy-secret-toggle");
    if (toggle) {
      toggle.textContent = body.classList.contains("open") ? "▲" : "▼";
    }
  };

  function toast(message) {
    let box = document.getElementById("arena-toast");
    if (!box) {
      box = document.createElement("div");
      box.id = "arena-toast";
      box.style.cssText = "position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:9998;background:rgba(15,23,42,.96);color:#fff;border:1px solid rgba(255,255,255,.16);border-radius:999px;padding:10px 16px;font:600 13px Inter,Arial,sans-serif;box-shadow:0 10px 30px rgba(0,0,0,.35);opacity:0;transition:opacity .2s ease;pointer-events:none;";
      document.body.appendChild(box);
    }
    box.textContent = message;
    box.style.opacity = "1";
    clearTimeout(box._timer);
    box._timer = setTimeout(() => { box.style.opacity = "0"; }, 1800);
  }

  window.addTimelineEvent = window.addTimelineEvent || function addTimelineEvent(event) {
    toast(typeof event === "string" ? event : (event?.texto || "Ação executada."));
  };

  window.importMap = function importMap() {
    toast("Importação de mapa ainda é visual nesta versão.");
  };

  window.applyGridSettings = function applyGridSettings() {
    toast("Configurações do grid aplicadas visualmente.");
  };

  window.selectToken = function selectToken(type, name, icon, pos) {
    toast(`Token selecionado: ${name} (${pos})`);
    document.querySelectorAll(".token-card.selected").forEach((card) => card.classList.remove("selected"));
    const safeName = String(name).replace(/"/g, '\"');
    const card = Array.from(document.querySelectorAll(".token-card")).find((item) => item.textContent.includes(safeName));
    card?.classList.add("selected");
    console.log("Token selecionado:", { type, name, icon, pos });
  };

  async function initializeMainPage() {
    try {
      const role = ensureRoleSelected();
      if (!role) return;

      // Todos os painéis são renderizados pelo Blade no servidor.
      // Nenhum fragmento HTML é buscado pelo navegador.
      if (!document.getElementById("content-iniciativa") || !document.getElementById("content-chat")) {
        throw new Error("Os componentes Blade obrigatórios não foram renderizados.");
      }

      window.closeAllPanels();

      document.querySelectorAll(".back-btn, .enemy-back-btn, .char-back-btn").forEach((button) => {
        button.addEventListener("click", () => window.closePanelSide("left"));
      });

      document.querySelectorAll(".close-panel").forEach((button) => {
        button.addEventListener("click", () => {
          const side = button.closest("#panel-right") ? "right" : "left";
          window.closePanelSide(side);
        });
      });

      const safeInit = (label, fn) => {
        try {
          fn();
        } catch (error) {
          console.warn(`[Arena Startup] ${label} falhou:`, error);
        }
      };

      safeInit("Enemy tabs", initializeEnemyTabs);
      safeInit("Character tabs", initializeCharacterTabs);
      safeInit("Initiative panel", initializeInitiativePanel);
      safeInit("Enemy panel", initializeEnemyPanel);
      safeInit("Character panel", initializeCharacterPanel);
      safeInit("Chess board", buildChessBoard);
      safeInit("Role permissions", () => applyRolePermissions(role));
      window.dispatchEvent(new CustomEvent("arena:ready", { detail: { role } }));
    } catch (error) {
      console.error(error);
      showStartupError(error);
    }
  }

  document.addEventListener("DOMContentLoaded", initializeMainPage);
})();
