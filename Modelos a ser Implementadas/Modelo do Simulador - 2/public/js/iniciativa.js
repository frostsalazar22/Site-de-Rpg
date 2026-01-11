/* ==================================================
   DADOS DO JOGO
   ================================================== */

const CHARACTERS = {
  frost: {
    id: "frost",
    name: "Frost",
    image: "https://i.pinimg.com/736x/e0/e5/26/e0e5268c4ba0777cb81875e8325dca9c.jpg",
    hp: 80,
    maxHp: 100,
    energy: 55,
    maxEnergy: 80,
    status: [
      {
        type: "freeze",
        label: "❄ Congelado",
        desc: "Não pode agir por 2 turnos."
      },
      {
        type: "buff",
        label: "🛡 Defesa ↑",
        desc: "Defesa aumentada por 3 turnos."
      }
    ],
    actions: {
      attack: [
        { name: "Arco de Gelo", desc: "Dano 10. Chance de lentidão.", cost: 5 },
        { name: "Lança de Gelo", desc: "Dano 12. Perfura inimigos.", cost: 8 }
      ],
      magic: [
        { name: "Congelar", desc: "Imobiliza o alvo.", cost: 15 }
      ],
      defense: [
        { name: "Armadura de Gelo", desc: "Reduz dano recebido.", cost: 10 }
      ],
      item: [
        { name: "Poção de Cura", desc: "Recupera 30% da vida.", cost: 0 }
      ]
    }
  },

  henrique: {
    id: "henrique",
    name: "Henrique",
    image: "https://i.pinimg.com/736x/f3/87/73/f38773d79af3886e8322b9bf3c317a6d.jpg",
    hp: 100,
    maxHp: 100,
    energy: 60,
    maxEnergy: 60,
    status: [],
    actions: {
      attack: [
        { name: "Golpe de Espada", desc: "Dano 12.", cost: 5 },
        { name: "Ataque Giratório", desc: "Dano em área.", cost: 10 }
      ],
      defense: [
        { name: "Postura Defensiva", desc: "Reduz dano por 1 turno.", cost: 6 }
      ],
      item: [
        { name: "Kit de Primeiros Socorros", desc: "Recupera 20% da vida.", cost: 0 }
      ]
    }
  },

  dragao: {
    id: "dragao",
    name: "Dragão de Fogo",
    image: "https://i.pinimg.com/736x/35/ed/2f/35ed2f5b09fcf9696bad5a888011ff3c.jpg",
    hp: 150,
    maxHp: 150,
    energy: 90,
    maxEnergy: 90,
    status: [
      {
        type: "burn",
        label: "🔥 Aura Flamejante",
        desc: "Causa dano contínuo em inimigos próximos."
      }
    ],
    actions: {
      attack: [
        { name: "Mordida Flamejante", desc: "Dano alto.", cost: 8 },
        { name: "Garras Incendiárias", desc: "Dano médio.", cost: 6 }
      ],
      magic: [
        { name: "Sopro de Fogo", desc: "Dano em área.", cost: 20 }
      ],
      defense: [
        { name: "Escamas Ardentes", desc: "Reduz dano recebido.", cost: 12 }
      ]
    }
  },

  orc: {
    id: "orc",
    name: "Orc de Guerra",
    image: "https://i.pinimg.com/736x/22/86/a1/2286a1c89eede57333538376274c96c0.jpg",
    hp: 120,
    maxHp: 120,
    energy: 40,
    maxEnergy: 40,
    status: [],
    actions: {
      attack: [
        { name: "Machadada Brutal", desc: "Dano alto.", cost: 6 },
        { name: "Ataque Selvagem", desc: "Dano médio com chance de crítico.", cost: 8 }
      ],
      defense: [
        { name: "Resistência Orc", desc: "Reduz dano por 1 turno.", cost: 5 }
      ],
      magic: [
        { name: "Grito de Guerra", desc: "Aumenta ataque.", cost: 10 }
      ]
    }
  }
};

/* ==================================================
   ESTADO GLOBAL
   ================================================== */

const gameState = {
  initiativeOrder: ["frost", "henrique", "dragao", "orc"],
  activeCharacter: "frost",
  selectedCategory: null
};

/* ==================================================
   ELEMENTOS DO DOM
   ================================================== */

const initiativeIcons = document.querySelectorAll(".init-icon");
const entityImage = document.querySelector(".entity-image img");
const entityName = document.querySelector(".entity-name");
const lifeFill = document.querySelector(".bar.life .fill");
const staminaFill = document.querySelector(".bar.stamina .fill");
const statusContainer = document.querySelector(".status-container");

const categoryButtons = document.querySelectorAll(".category-btn");
const optionsPanel = document.querySelector(".options-list-panel");

/* ==================================================
   RENDER DA ENTIDADE ATIVA
   ================================================== */

function renderActiveEntity() {
  const character = CHARACTERS[gameState.activeCharacter];

  entityImage.src = character.image;
  entityImage.alt = character.name;
  entityName.textContent = character.name;

  lifeFill.style.width = (character.hp / character.maxHp) * 100 + "%";
  staminaFill.style.width = (character.energy / character.maxEnergy) * 100 + "%";

  statusContainer.innerHTML = "";

  character.status.forEach(st => {
    const span = document.createElement("span");
    span.className = `status ${st.type}`;
    span.textContent = st.label;
    if (st.desc) span.dataset.desc = st.desc;
    statusContainer.appendChild(span);
  });
}

/* ==================================================
   INICIATIVA
   ================================================== */

function renderInitiative() {
  initiativeIcons.forEach(icon => {
    icon.classList.toggle(
      "active",
      icon.dataset.entity === gameState.activeCharacter
    );
  });
}

function nextTurn() {
  const order = gameState.initiativeOrder;
  order.push(order.shift());

  gameState.activeCharacter = order[0];
  gameState.selectedCategory = null;

  categoryButtons.forEach(b => b.classList.remove("active"));
  clearOptions();

  renderInitiative();
  renderActiveEntity();
}

/* ==================================================
   EXECUÇÃO DE AÇÃO
   ================================================== */

function executeAction(action) {
  const character = CHARACTERS[gameState.activeCharacter];

  character.energy -= action.cost;
  if (character.energy < 0) character.energy = 0;

  console.log(`${character.name} usou ${action.name}`);

  renderActiveEntity();
  clearOptions();

  setTimeout(nextTurn, 400);
}

/* ==================================================
   AÇÕES
   ================================================== */

function clearOptions() {
  optionsPanel.innerHTML = "";
  optionsPanel.classList.remove("active");
}

function renderOptions(category) {
  const character = CHARACTERS[gameState.activeCharacter];
  const actions = character.actions?.[category];

  clearOptions();

  if (!actions || actions.length === 0) {
    const empty = document.createElement("div");
    empty.className = "option-item disabled";
    empty.innerHTML = `
      <div class="option-name">Nenhuma ação disponível</div>
      <div class="option-desc">
        Este personagem não possui ações nesta categoria.
      </div>
    `;
    optionsPanel.appendChild(empty);
    optionsPanel.classList.add("active");
    return;
  }

  actions.forEach(action => {
    const item = document.createElement("div");
    item.className = "option-item";

    if (action.cost > character.energy) {
      item.classList.add("disabled");
    }

    item.innerHTML = `
      <div class="option-name">${action.name}</div>
      <div class="option-desc">
        ${action.desc}<br>
        <small>Custo: ${action.cost}</small>
      </div>
    `;

    item.addEventListener("click", () => {
      if (item.classList.contains("disabled")) return;
      executeAction(action);
    });

    optionsPanel.appendChild(item);
  });

  optionsPanel.classList.add("active");
}

/* ==================================================
   EVENTOS
   ================================================== */

categoryButtons.forEach(btn => {
  btn.addEventListener("click", () => {
    categoryButtons.forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    gameState.selectedCategory = btn.dataset.category;
    renderOptions(gameState.selectedCategory);
  });
});

/* ==================================================
   INIT
   ================================================== */

renderInitiative();
renderActiveEntity();
