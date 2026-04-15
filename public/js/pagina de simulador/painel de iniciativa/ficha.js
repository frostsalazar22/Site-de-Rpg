/* =======================================================
   app.js — Grimório Arcano Premium v5
   Tabs • Chart • Slots • Magias • Popup Drag
   Perícias + Especializações (SEM JSON)
======================================================= */

document.addEventListener("DOMContentLoaded", () => {

  /* =======================================================
     1) SISTEMA DE ABAS
  ======================================================= */
  const tabs = document.querySelectorAll(".tab");
  const panels = document.querySelectorAll(".tab-panel");

  const rightAside = document.querySelector('aside.panel.right');
  const originalRightHTML = rightAside ? rightAside.innerHTML : null;
  const inventoryTemplate = document.getElementById('inventory-details-template');
  const inventoryTemplateNode =
    inventoryTemplate ? inventoryTemplate.content.querySelector('.details-panel') : null;

  tabs.forEach(btn => {
    btn.addEventListener("click", () => {
      tabs.forEach(t => t.classList.remove("active"));
      btn.classList.add("active");

      panels.forEach(p => (p.style.display = "none"));
      const panel = document.getElementById(btn.dataset.tab);
      if (panel) panel.style.display = "block";

      if (window.radarChart) {
        setTimeout(() => window.radarChart.resize(), 120);
      }

      if (btn.dataset.tab === "tab-especializacoes") {
        renderSpecializations();
      }

      if (btn.dataset.tab === "tab-inventario") {
        if (rightAside && inventoryTemplateNode) {
          rightAside.innerHTML = "";
          rightAside.appendChild(inventoryTemplateNode.cloneNode(true));
          initInventoryControls();
        }
      } else {
        if (rightAside && originalRightHTML !== null) {
          rightAside.innerHTML = originalRightHTML;
        }
      }
    });
  });


  /* =======================================================
     2) CHART.js — Radar
  ======================================================= */
  const ctx = document.getElementById("radarChart").getContext("2d");

  const accent =
    getComputedStyle(document.documentElement)
      .getPropertyValue("--accent")
      .trim() || "#4ea3d6";

  window.radarChart = new Chart(ctx, {
    type: "radar",
    data: {
      labels: ["FOR", "DES", "CON", "INT", "SAB", "CAR"],
      datasets: [{
        label: "Atributos",
        data: [10, 14, 16, 12, 15, 18],
        borderColor: accent,
        backgroundColor: hexToRgba(accent, 0.08),
        pointBackgroundColor: accent,
        borderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        r: {
          beginAtZero: true,
          grid: { color: "rgba(30,50,60,0.6)" },
          angleLines: { color: "rgba(30,50,60,0.6)" },
          pointLabels: { color: "#9fb5c7", font: { size: 12 } },
          ticks: { display: false }
        }
      },
      plugins: { legend: { display: false } }
    }
  });


  /* =======================================================
     3) MAGIAS — LISTA COMPLETA
  ======================================================= */
  const SPELLS = [
    { name:"Bola de Fogo",level:3,school:"Evocação",concentration:false,cast:"1 ação",range:"45 metros",duration:"Instantânea",components:"V, S, M (enxofre)",description:"Um raio ardente explode causando 8d6 de dano de fogo.",thumb:"https://i.pinimg.com/736x/2a/d2/74/2ad274f1e5ea1131c839f5bede35de9a.jpg"},
    { name:"Mísseis Mágicos",level:1,school:"Evocação",concentration:false,cast:"1 ação",range:"36 metros",duration:"Instantânea",components:"V, S",description:"Três dardos mágicos atingem automaticamente.",thumb:"https://i.pinimg.com/736x/f7/87/64/f787649c19d3d8782fa0b3bd3cf77c66.jpg"},
    { name:"Escudo Arcano",level:1,school:"Abjuração",concentration:false,cast:"1 reação",range:"Pessoal",duration:"1 rodada",components:"V, S",description:"Sua CA aumenta em +5 até o próximo turno.",thumb:"img/spells/placeholder.jpg" },
    { name:"Sugestão",level:2,school:"Encantamento",concentration:true,cast:"1 ação",range:"9 metros",duration:"Até 8 horas",components:"V, M",description:"Induz uma criatura a seguir um comando razoável.",thumb:"img/spells/placeholder.jpg"}
  ];


  /* =======================================================
     4) SLOTS DE MAGIA
  ======================================================= */
  const SPELL_SLOTS = [
    { level: 1, total: 1, used: 1 },
    { level: 2, total: 1, used: 0 },
    { level: 3, total: 1, used: 1 },
    { level: 4, total: 1, used: 0 }
  ];

  const IMG_LOCKED =
    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPwyuYnrI-f5w3SzLZs9gZvnceXxnmFZa8iQ&s";
  const IMG_AVAILABLE =
    "https://i.pinimg.com/736x/27/39/f9/2739f9799aad5a854734807a1b0d7f6a.jpg";

  function renderSpellSlots() {
    const container = document.querySelector(".spell-slots");
    container.innerHTML = "";

    SPELL_SLOTS.forEach(slot => {
      for (let i = 1; i <= slot.total; i++) {
        const used = i <= slot.used;
        const img = used ? IMG_LOCKED : IMG_AVAILABLE;

        const card = document.createElement("div");
        card.classList.add("spell-slot-card");

        card.innerHTML = `
          <img src="${img}" alt="Slot">
          <div class="slot-label">Nv ${slot.level}</div>
        `;

        container.appendChild(card);
      }
    });
  }


  /* =======================================================
     5) LISTA DE MAGIAS — RENDER
  ======================================================= */
  function renderSpells() {
    const list = document.querySelector(".spell-list");
    list.innerHTML = "";

    SPELLS.forEach(spell => {
      const card = document.createElement("div");
      card.classList.add("spell-card");

      card.innerHTML = `
        <img class="thumb" src="${spell.thumb}" alt="${spell.name}">
        <div class="spell-info">
          <div class="spell-name">${spell.name}</div>
          <div class="spell-meta">
            <span>Nível ${spell.level}</span>
            <span>${spell.school}</span>
            ${spell.concentration ? "<span>Concentração</span>" : ""}
          </div>
        </div>
        <div class="arrow">▶</div>
      `;

      card.addEventListener("click", () => openSpellPopup(spell));
      list.appendChild(card);
    });
  }


  /* =======================================================
     6) POPUP ARCANO PREMIUM + DRAG
  ======================================================= */
  const popup = document.querySelector(".spell-popup");
  const backdrop = document.querySelector(".spell-backdrop");

  const pTitle = document.querySelector(".popup-title");
  const pThumb = document.querySelector(".popup-thumb");
  const pCast = document.getElementById("detail-cast");
  const pRange = document.getElementById("detail-range");
  const pDuration = document.getElementById("detail-duration");
  const pComponents = document.getElementById("detail-components");
  const pSchool = document.getElementById("detail-school");
  const pDesc = document.getElementById("detail-description");
  const pConc = document.getElementById("detail-concentration");
  const closeBtn = document.querySelector(".popup-close");

  function openSpellPopup(spell) {
    pTitle.textContent = `${spell.name} (Nível ${spell.level})`;
    pThumb.src = spell.thumb;
    pCast.textContent = spell.cast;
    pRange.textContent = spell.range;
    pDuration.textContent = spell.duration;
    pComponents.textContent = spell.components;
    pSchool.textContent = spell.school;
    pDesc.textContent = spell.description;
    pConc.textContent = spell.concentration ? "Concentração" : "—";

    popup.classList.add("show");
    backdrop.classList.add("show");
  }

  function closePopup() {
    popup.classList.remove("show");
    backdrop.classList.remove("show");
    popup.style.left = "50%";
    popup.style.top = "50%";
    popup.style.transform = "translate(-50%, -50%)";
  }

  closeBtn.addEventListener("click", closePopup);
  backdrop.addEventListener("click", closePopup);
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") closePopup();
  });

  const header = document.querySelector(".popup-header");
  let dragging = false, offsetX = 0, offsetY = 0;

  header.addEventListener("mousedown", e => {
    dragging = true;
    offsetX = e.clientX - popup.offsetLeft;
    offsetY = e.clientY - popup.offsetTop;
    header.style.cursor = "grabbing";
  });

  document.addEventListener("mousemove", e => {
    if (!dragging) return;
    popup.style.left = `${e.clientX - offsetX}px`;
    popup.style.top = `${e.clientY - offsetY}px`;
    popup.style.transform = "translate(0,0)";
  });

  document.addEventListener("mouseup", () => {
    dragging = false;
    header.style.cursor = "grab";
  });


  /* =======================================================
     7) ESPECIALIZAÇÕES — SISTEMA PREMIUM
  ======================================================= */
  function getSkillValue(text) {
    const match = text.match(/\+?(-?\d+)/);
    return match ? parseInt(match[1]) : 0;
  }

  function getSkills() {
    const rows = document.querySelectorAll("#tab-pericias .skill-card");
    const skills = {};
    rows.forEach(card => {
      const name = card.querySelector(".skill-name").textContent.trim().toLowerCase();
      const bonus = getSkillValue(card.querySelector(".skill-right").textContent);
      skills[name] = bonus;
    });
    return skills;
  }

  function renderSpecializations() {
    const cont = document.getElementById("spec-grid");
    cont.innerHTML = "";
    const s = getSkills();

    const specs = [
      { name:"Negociador",icon:"🎭",req:["enganação","persuasão"],min:10 },
      { name:"Investigador",icon:"🕵️‍♂️",req:["investigação","percepção"],min:10 },
      { name:"Erudito Arcano",icon:"📚",req:["arcanismo","história"],min:10 },
      { name:"Rastreador",icon:"🐾",req:["sobrevivência","natureza"],min:10 }
    ];

    specs.forEach(spec => {
      let total = 0;
      spec.req.forEach(r => total += s[r] || 0);

      const unlocked = total >= spec.min;
      const div = document.createElement("div");
      div.className = "spec-card " + (unlocked ? "unlocked" : "locked");

      div.innerHTML = `
        <div class="spec-icon">${spec.icon}</div>
        <div class="spec-content">
          <div class="spec-name">${spec.name}</div>
          <div class="spec-req">
            ${unlocked ? "Desbloqueado" : `Requer: ${spec.req.join(" + ")} ≥ ${spec.min}`}
          </div>
        </div>
      `;
      cont.appendChild(div);
    });
  }


  /* =======================================================
     8) INVENTÁRIO — SISTEMA PREMIUM
  ======================================================= */
  const inventory = {
    weightLimit: 100,
    currentWeight: 0,
    player: { str: 14, dex: 12, level: 4 }
  };

  let equipBtn = null;
  let consumeBtn = null;
  let selectedCard = null;

  function parseWeight(text) {
    return Number(String(text).replace(" lbs", "").trim()) || 0;
  }

  function getQuantity(card) {
    const qty = card.querySelector(".qty");
    return qty ? Number(qty.textContent.replace("x", "")) : 1;
  }

  function setQuantity(card, value) {
    let qty = card.querySelector(".qty");

    if (value <= 1) {
      qty?.remove();
      return;
    }
    if (!qty) {
      qty = document.createElement("span");
      qty.className = "qty";
      card.appendChild(qty);
    }
    qty.textContent = "x" + value;
  }

  function updateWeight() {
    let total = 0;
    document.querySelectorAll(".item-card").forEach(card => {
      total += parseWeight(card.dataset.weight) * getQuantity(card);
    });
    inventory.currentWeight = total;
    const weightEl = document.querySelector(".weight");
    if (weightEl) weightEl.textContent = `${total.toFixed(1)} / ${inventory.weightLimit} LBS`;
  }

  function meetsRequirements(card) {
    return (
      inventory.player.str >= (Number(card.dataset.reqStr) || 0) &&
      inventory.player.dex >= (Number(card.dataset.reqDex) || 0) &&
      inventory.player.level >= (Number(card.dataset.reqLvl) || 0)
    );
  }

  function getEquippedSlots() {
    return document.querySelectorAll(".equipped-grid .item-card, .equipped-grid .slot-empty");
  }

  function findEmptySlot() {
    return [...getEquippedSlots()].find(s => s.classList.contains("slot-empty")) || null;
  }

  function refreshCardEvents() {
    const cards = document.querySelectorAll(".item-card");
    cards.forEach(card => {
      card.onclick = () => {
        document.querySelectorAll(".item-card").forEach(c => c.classList.remove("active"));
        card.classList.add("active");
        selectedCard = card;

        // Extract all data from card attributes
        const name = card.dataset.name || "Item Desconhecido";
        const type = card.dataset.type || "-";
        const attack = card.dataset.attack || "-";
        const magic = card.dataset.magic || "-";
        const effectName = card.dataset.effectName || "-";
        const effectDesc = card.dataset.effectDesc || "-";
        const weight = card.dataset.weight || "-";
        const img = card.querySelector("img")?.src || "";
        const reqStr = card.dataset.str || "-";
        const reqDex = card.dataset.dex || "-";
        const reqLvl = card.dataset.level || "-";
        const desc = card.dataset.desc || "Selecione um item para ver detalhes...";
        const equipped = card.dataset.equipped === "true";

        // Update item header
        const itemNameEl = document.getElementById("item-name");
        const itemTypeEl = document.getElementById("item-type");
        const itemImageEl = document.getElementById("item-image");
        const itemDescEl = document.getElementById("item-desc");

        if (itemNameEl) itemNameEl.textContent = name;
        if (itemTypeEl) itemTypeEl.textContent = type || "-";
        if (itemImageEl) itemImageEl.src = img;
        if (itemDescEl) itemDescEl.textContent = desc;

        // Update properties grid
        const itemStatsEl = document.getElementById("item-stats");
        if (itemStatsEl) {
          let statsHtml = "";
          
          statsHtml += `<div class="property"><span class="prop-label">Tipo</span><span class="prop-value">${type}</span></div>`;
          statsHtml += `<div class="property"><span class="prop-label">Peso</span><span class="prop-value">${weight}</span></div>`;
          
          if (attack !== "-") {
            statsHtml += `<div class="property"><span class="prop-label">Ataque</span><span class="prop-value">${attack}</span></div>`;
          }
          if (magic !== "-") {
            statsHtml += `<div class="property"><span class="prop-label">Magia</span><span class="prop-value">${magic}</span></div>`;
          }
          
          itemStatsEl.innerHTML = statsHtml;
        }

        // Update effect section
        const effectSection = document.getElementById("effect-section");
        const effectNameEl = document.getElementById("effect-name");
        const effectDescEl = document.getElementById("effect-desc");
        
        if (effectName !== "-" && effectName !== "") {
          if (effectSection) effectSection.style.display = "flex";
          if (effectNameEl) effectNameEl.textContent = effectName;
          if (effectDescEl) effectDescEl.textContent = effectDesc;
        } else {
          if (effectSection) effectSection.style.display = "none";
        }

        // Update requirements section
        const reqSection = document.getElementById("req-section");
        const itemReqsEl = document.getElementById("item-reqs");
        
        if ((reqStr !== "-" && reqStr !== "0") || (reqDex !== "-" && reqDex !== "0") || (reqLvl !== "-" && reqLvl !== "0")) {
          if (reqSection) reqSection.style.display = "flex";
          if (itemReqsEl) {
            itemReqsEl.innerHTML = `
              <div class="req-item">STR: ${reqStr !== "-" ? reqStr : "—"}</div>
              <div class="req-item">DEX: ${reqDex !== "-" ? reqDex : "—"}</div>
              <div class="req-item">Nível: ${reqLvl !== "-" ? reqLvl : "—"}</div>
            `;
          }
        } else {
          if (reqSection) reqSection.style.display = "none";
        }

        // Update action buttons
        if (equipBtn) {
          equipBtn.disabled = false;
          equipBtn.textContent = equipped ? "Desequipar" : "Equipar";
        }

        if (consumeBtn) {
          consumeBtn.disabled = type !== "Consumable";
        }
      };
    });
  }

  function initInventoryControls() {
    equipBtn = document.getElementById("equip-btn");
    consumeBtn = document.getElementById("consume-btn");

    updateWeight();
    refreshCardEvents();

    if (equipBtn) {
      equipBtn.onclick = () => {
        if (!selectedCard) return;
        const equipped = selectedCard.dataset.equipped === "true";

        if (!equipped) {
          if (!meetsRequirements(selectedCard)) {
            alert("❌ Você não atende aos pré-requisitos deste item.");
            return;
          }

          const slot = findEmptySlot();
          if (!slot) {
            alert("❌ Nenhum slot disponível!");
            return;
          }

          slot.replaceWith(selectedCard);
          selectedCard.classList.add("equipped-item");
          selectedCard.dataset.equipped = "true";

          const badge = document.createElement("span");
          badge.className = "marker equipped";
          badge.textContent = "E";
          selectedCard.appendChild(badge);

          equipBtn.textContent = "Desequipar";
        } else {
          selectedCard.dataset.equipped = "false";
          selectedCard.classList.remove("equipped-item");
          selectedCard.querySelector(".marker")?.remove();

          const emptySlot = document.createElement("div");
          emptySlot.className = "slot-empty";
          emptySlot.textContent = "EMPTY";

          selectedCard.replaceWith(emptySlot);
          document.querySelector(".grid").appendChild(selectedCard);
          equipBtn.textContent = "Equipar";
        }

        refreshCardEvents();
        updateWeight();
      };
    }

    if (consumeBtn) {
      consumeBtn.onclick = () => {
        if (!selectedCard) return;

        const qty = getQuantity(selectedCard);
        if (qty > 1) setQuantity(selectedCard, qty - 1);
        else {
          selectedCard.remove();
          selectedCard = null;

          const itemNameEl = document.getElementById("item-name");
          const itemImageEl = document.getElementById("item-image");
          const itemRarityEl = document.getElementById("item-rarity");
          const itemDescEl = document.getElementById("item-desc");
          const itemStatsEl = document.getElementById("item-stats");

          if (itemNameEl) itemNameEl.textContent = "Selecione um item";
          if (itemImageEl) itemImageEl.src = "";
          if (itemRarityEl) itemRarityEl.textContent = "[ — ]";
          if (itemDescEl) itemDescEl.textContent = "Clique em um item para ver seus detalhes...";
          if (itemStatsEl)
            itemStatsEl.innerHTML = `
              <div class="stat"><span class="k">Tipo</span><span class="v">—</span></div>
              <div class="stat"><span class="k">Peso</span><span class="v">—</span></div>
            `;

          equipBtn.disabled = true;
          consumeBtn.disabled = true;
        }

        updateWeight();
      };
    }

    if (consumeBtn) consumeBtn.disabled = true;
  }


  /* =======================================================
     9) UTILS
  ======================================================= */
  function hexToRgba(hex, alpha) {
    hex = hex.replace("#", "");
    if (hex.length === 3) hex = hex.split("").map(c => c + c).join("");
    const r = parseInt(hex.substring(0, 2), 16);
    const g = parseInt(hex.substring(2, 4), 16);
    const b = parseInt(hex.substring(4, 6), 16);
    return `rgba(${r},${g},${b},${alpha})`;
  }


  /* =======================================================
     🔥 INICIALIZAÇÃO FINAL
  ======================================================= */
  renderSpellSlots();
  renderSpells();
  renderSpecializations();

});
