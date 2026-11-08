    /* ============================================================
       DADOS DE EXEMPLO
       ============================================================ */
    const entities = [
      { id: 1, name: "Aragorn", class: "Guerreiro Nv.5", img: "https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg", hp: 85, maxHp: 100, stamina: 45, maxStamina: 60, mana: 0, maxMana: 0, attrs: {FOR:16, DES:13, CON:14}, status: [{type:"buff", label:"Fúria", desc:"+2 de dano por 3 turnos"}] },
      { id: 2, name: "Gandalf", class: "Mago Nv.7", img: "https://i.pinimg.com/736x/92/b3/47/92b34724ec6cdfc7e71050008890c8b3.jpg", hp: 62, maxHp: 80, stamina: 30, maxStamina: 50, mana: 120, maxMana: 150, attrs: {INT:18, SAB:16, CAR:14}, status: [{type:"buff", label:"Escudo Arcano", desc:"+5 CA por 2 turnos"}] },
      { id: 3, name: "Legolas", class: "Arqueiro Nv.6", img: "https://i.pinimg.com/736x/ea/23/53/ea23532a2d468beb0bdbbb440deee4bd.jpg", hp: 70, maxHp: 85, stamina: 55, maxStamina: 70, mana: 0, maxMana: 0, attrs: {DES:18, FOR:12, SAB:14}, status: [] },
      { id: 4, name: "Gimli", class: "Guerreiro Nv.5", img: "https://i.pinimg.com/736x/2b/11/17/2b1117f30f630f13313ef4ac4094e97a.jpg", hp: 90, maxHp: 110, stamina: 40, maxStamina: 55, mana: 0, maxMana: 0, attrs: {FOR:17, CON:16, DES:10}, status: [{type:"freeze", label:"Congelado", desc:"Não pode agir por 1 turno"}] },
      { id: 5, name: "Frodo", class: "Ladino Nv.3", img: "https://i.pinimg.com/736x/94/72/f0/9472f00584ff084d2910ce1f5d600542.jpg", hp: 45, maxHp: 55, stamina: 35, maxStamina: 45, mana: 0, maxMana: 0, attrs: {DES:16, CAR:14, INT:12}, status: [{type:"debuff", label:"Envenenado", desc:"-5 HP por turno"}] },
    ];

    const actionsData = {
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
      ]
    };

    let currentTurn = 0;
    let timerInterval = null;
    let timerSeconds = 0;
    let timerRunning = false;

    /* ============================================================
       FUNÇÕES DE RENDER
       ============================================================ */
    function renderActiveEntity(idx) {
      const e = entities[idx];
      document.getElementById('activeImg').src = e.img;
      document.getElementById('activeName').textContent = e.name;
      document.getElementById('activeClass').textContent = e.class;

      // Barras
      document.getElementById('hpValue').textContent = `${e.hp} / ${e.maxHp}`;
      document.getElementById('hpFill').style.width = `${(e.hp/e.maxHp)*100}%`;

      document.getElementById('staminaValue').textContent = `${e.stamina} / ${e.maxStamina}`;
      document.getElementById('staminaFill').style.width = `${(e.stamina/e.maxStamina)*100}%`;

      const manaBar = document.getElementById('manaBar');
      if (e.maxMana > 0) {
        // Personagens com mana exibem a barra normalmente.
        manaBar.style.display = 'flex';
        manaBar.classList.remove('resource-placeholder');
        document.getElementById('manaValue').textContent = `${e.mana} / ${e.maxMana}`;
        document.getElementById('manaFill').style.width = `${(e.mana/e.maxMana)*100}%`;
      } else {
        // Mantém o espaço da mana reservado para o card não mudar de tamanho.
        manaBar.style.display = 'flex';
        manaBar.classList.add('resource-placeholder');
        document.getElementById('manaValue').textContent = '0 / 0';
        document.getElementById('manaFill').style.width = '0%';
      }

      // Atributos
      const attrStrip = document.getElementById('attributesStrip');
      attrStrip.innerHTML = '';
      Object.entries(e.attrs).forEach(([k,v]) => {
        const mod = Math.floor((v-10)/2);
        const sign = mod >= 0 ? '+' : '';
        const chip = document.createElement('span');
        chip.className = 'attr-chip';
        chip.innerHTML = `<strong>${k}</strong> ${v} <span style="color:var(--text-tertiary)">(${sign}${mod})</span>`;
        attrStrip.appendChild(chip);
      });

      // Status
      const statusList = document.getElementById('statusList');
      statusList.innerHTML = '';
      if (e.status.length === 0) {
        const empty = document.createElement('div');
        empty.style.cssText = 'font-size:0.75rem;color:var(--text-tertiary);padding:4px 0;';
        empty.textContent = 'Nenhum efeito ativo';
        statusList.appendChild(empty);
      } else {
        e.status.forEach(s => {
          const tag = document.createElement('div');
          tag.className = `status-tag ${s.type}`;
          tag.innerHTML = `<span class="status-icon"></span><span>${s.label}</span><span class="status-desc">${s.desc}</span>`;
          statusList.appendChild(tag);
        });
      }
    }

    function renderInitiativeTrack() {
      const track = document.getElementById('initiativeTrack');
      track.innerHTML = '';
      entities.forEach((e, i) => {
        const token = document.createElement('div');
        token.className = 'init-token' + (i === currentTurn ? ' active' : '') + (i < currentTurn ? ' turn-done' : '');
        token.title = `${e.name} — ${e.class}`;
        token.innerHTML = `<img src="${e.img}" alt="${e.name}">`;
        token.onclick = () => { currentTurn = i; renderAll(); };
        track.appendChild(token);
      });
    }

    function renderActions(cat) {
      const panel = document.getElementById('optionsPanel');
      panel.innerHTML = '';
      const list = actionsData[cat] || [];
      list.forEach(a => {
        const card = document.createElement('div');
        card.className = 'option-card' + (a.disabled ? ' disabled' : '');
        card.innerHTML = `<span class="option-name">${a.name}</span><span class="option-meta"><span>⏱ ${a.meta.split('•')[0].trim()}</span><span>📐 ${a.meta.split('•')[1]?.trim() || '-'}</span></span>`;
        if (!a.disabled) {
          card.onclick = () => {
            document.querySelectorAll('.option-card').forEach(c => c.style.borderColor = '');
            card.style.borderColor = 'var(--accent)';
          };
        }
        panel.appendChild(card);
      });
    }

    function renderAll() {
      renderActiveEntity(currentTurn);
      renderInitiativeTrack();
    }

    /* ============================================================
       CRONÔMETRO
       ============================================================ */
    function formatTime(s) {
      const m = Math.floor(s/60).toString().padStart(2,'0');
      const sec = (s%60).toString().padStart(2,'0');
      return `${m}:${sec}`;
    }

    function toggleTimer() {
      const btn = document.getElementById('playPause');
      if (timerRunning) {
        clearInterval(timerInterval);
        timerRunning = false;
        btn.textContent = '▶';
        btn.classList.remove('paused');
      } else {
        timerInterval = setInterval(() => {
          timerSeconds++;
          document.getElementById('time').textContent = formatTime(timerSeconds);
        }, 1000);
        timerRunning = true;
        btn.textContent = '⏸';
        btn.classList.add('paused');
      }
    }

    /* ============================================================
       EVENT LISTENERS
       ============================================================ */
    document.getElementById('playPause').onclick = toggleTimer;

    document.getElementById('prevTurn').onclick = () => {
      currentTurn = (currentTurn - 1 + entities.length) % entities.length;
      timerSeconds = 0;
      document.getElementById('time').textContent = '00:00';
      renderAll();
    };

    document.getElementById('nextTurn').onclick = () => {
      currentTurn = (currentTurn + 1) % entities.length;
      timerSeconds = 0;
      document.getElementById('time').textContent = '00:00';
      renderAll();
    };

    // Categorias
    document.querySelectorAll('.category-btn').forEach(btn => {
      btn.onclick = () => {
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        renderActions(btn.dataset.cat);
      };
    });

    // Popup avatar
    const popup = document.getElementById('playerPopup');
    const avatar = document.getElementById('playerAvatar');
    const closePopup = document.getElementById('closePopup');

    if (avatar && popup) {
      avatar.onclick = () => {
        popup.classList.toggle('active');
        popup.setAttribute('aria-hidden', !popup.classList.contains('active'));
      };
    }

    if (closePopup && popup) {
      closePopup.onclick = () => {
        popup.classList.remove('active');
        popup.setAttribute('aria-hidden', 'true');
      };
    }

    // Drag popup
    let isDragging = false, dragOffsetX = 0, dragOffsetY = 0;
    const dragHandle = document.getElementById('dragHandle');
    if (dragHandle && popup) {
      dragHandle.onmousedown = (e) => {
        isDragging = true;
        const rect = popup.getBoundingClientRect();
        dragOffsetX = e.clientX - rect.left;
        dragOffsetY = e.clientY - rect.top;
      };
      document.onmousemove = (e) => {
        if (!isDragging) return;
        popup.style.left = (e.clientX - dragOffsetX) + 'px';
        popup.style.top = (e.clientY - dragOffsetY) + 'px';
        popup.style.bottom = 'auto';
      };
      document.onmouseup = () => { isDragging = false; };
    }

    /* ============================================================
       INICIALIZAÇÃO
       ============================================================ */
    renderAll();
    renderActions('attack');