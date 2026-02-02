// ======================= ABA DE MAPAS — Frost RPG =======================
document.addEventListener("DOMContentLoaded", () => {
  // ========== TABS ==========
  const tabButtons = document.querySelectorAll(".mapas-tab-btn");
  const sections = document.querySelectorAll(".mapas-section");

  // Alternar entre seções
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.target;

      // Remover estado ativo
      tabButtons.forEach(b => b.classList.remove("active"));
      sections.forEach(s => s.classList.remove("active"));

      // Ativar a aba selecionada
      btn.classList.add("active");
      document.getElementById(`mapas-${target}`).classList.add("active");
    });
  });

  // ========== ACCORDION/DROPDOWNS ==========
  const cardHeaders = document.querySelectorAll(".map-section-card h3");
  
  cardHeaders.forEach(header => {
    // Adicionar classe 'collapsed' aos cards (começa fechado o segundo em diante)
    const card = header.closest(".map-section-card");
    if (header !== cardHeaders[0]) {
      card.classList.add("collapsed");
    }

    // Click para abrir/fechar
    header.addEventListener("click", () => {
      card.classList.toggle("collapsed");
    });
  });

  // ========== BOTÃO IMPORTAR MAPA ==========
  const importBtn = document.querySelector(".import-map-btn");
  if (importBtn) {
    importBtn.addEventListener("click", () => {
      alert("Função de importação de mapa em desenvolvimento 🗺️");
    });
  }

  // ========== CONTROLES DE ZOOM ==========
  const zoomBtns = document.querySelectorAll(".zoom-btn");
  let zoomLevel = 100;

  if (zoomBtns.length >= 2) {
    zoomBtns[0].addEventListener("click", () => {
      zoomLevel = Math.max(50, zoomLevel - 10);
      updateZoomDisplay();
    });

    zoomBtns[1].addEventListener("click", () => {
      zoomLevel = Math.min(200, zoomLevel + 10);
      updateZoomDisplay();
    });
  }

  function updateZoomDisplay() {
    const zoomDisplay = document.querySelector(".zoom-controls span");
    if (zoomDisplay) {
      zoomDisplay.textContent = zoomLevel + "%";
    }
  }

  // ========== CORES SELECIONÁVEIS ==========
  const colorSwatches = document.querySelectorAll(".color-swatch");
  colorSwatches.forEach(swatch => {
    swatch.addEventListener("click", (e) => {
      const color = window.getComputedStyle(swatch).backgroundColor;
      console.log("Cor selecionada:", color);
      // Aqui você pode adicionar lógica para aplicar a cor
    });
  });
});

