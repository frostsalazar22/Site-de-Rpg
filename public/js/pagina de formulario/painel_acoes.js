document.addEventListener("DOMContentLoaded", () => {
  const painel = document.getElementById("painelAcoes");
  const header = document.querySelector(".painel-header");
  const minimizeBtn = document.getElementById("minimizeBtn");
  const closeBtn = document.getElementById("closeBtn");

  if (!painel) return;

  // Otimizar performance
  painel.style.willChange = "transform";

  // ==================== ESTADO PERSISTIDO ====================
  const STORAGE_KEY = "painelAcoes_state";

  function saveState() {
    const transform = painel.style.transform;
    const state = {
      minimized: painel.classList.contains("minimized"),
      hidden: painel.style.display === "none",
      transform: transform || "translate(0, 0)"
    };
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  }

  function restoreState() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (!saved) return;

    const state = JSON.parse(saved);

    if (state.minimized) {
      painel.classList.add("minimized");
    }
    if (state.hidden) {
      painel.style.display = "none";
    }
    // Não restaurar transform - deixar na posição padrão
  }

  // ==================== MINIMIZE ====================
  if (minimizeBtn) {
    minimizeBtn.addEventListener("click", () => {
      painel.classList.toggle("minimized");
      minimizeBtn.textContent = painel.classList.contains("minimized")
        ? "+"
        : "−";
      saveState();
    });
  }

  // ==================== CLOSE ====================
  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      painel.style.display = "none";
      saveState();
    });
  }

  // ==================== DRAGGABLE FLUIDO ====================
  let isDragging = false;
  let dragOffset = { x: 0, y: 0 };
  let lastX = 0;
  let lastY = 0;
  let animationFrameId = null;

  if (header) {
    header.addEventListener("mousedown", (e) => {
      isDragging = true;
      const rect = painel.getBoundingClientRect();

      // Calcular offset do clique em relação ao painel
      dragOffset.x = e.clientX - rect.left;
      dragOffset.y = e.clientY - rect.top;

      lastX = rect.left;
      lastY = rect.top;

      header.style.cursor = "grabbing";
      painel.style.transition = "none"; // Desabilitar transição durante drag
    });

    document.addEventListener("mousemove", (e) => {
      if (!isDragging) return;

      e.preventDefault();

      // Cancelar frame anterior se houver
      if (animationFrameId) {
        cancelAnimationFrame(animationFrameId);
      }

      // Calcular nova posição
      const newX = e.clientX - dragOffset.x;
      const newY = e.clientY - dragOffset.y;

      // Usar requestAnimationFrame para performance
      animationFrameId = requestAnimationFrame(() => {
        // Limitar movimento dentro da viewport
        const maxX = window.innerWidth - painel.offsetWidth;
        const maxY = window.innerHeight - painel.offsetHeight;

        const clampedX = Math.max(0, Math.min(newX, maxX));
        const clampedY = Math.max(0, Math.min(newY, maxY));

        painel.style.left = clampedX + "px";
        painel.style.top = clampedY + "px";
        painel.style.right = "auto";
        painel.style.bottom = "auto";

        lastX = clampedX;
        lastY = clampedY;
      });
    });

    document.addEventListener("mouseup", () => {
      if (isDragging) {
        isDragging = false;
        header.style.cursor = "grab";
        painel.style.transition = ""; // Restaurar transição
        saveState();
      }
    });

    header.style.cursor = "grab";
  }

  // ==================== DINÂMICO - ATUALIZAR CONTADORES ====================
  window.painelAcoes = {
    // Atualizar badge de um item
    updateBadge(selector, value) {
      const badge = document.querySelector(`.acao-btn${selector} .acao-badge`);
      if (badge) {
        badge.textContent = value;
      }
    },

    // Atualizar todos os badges de um tipo
    updateAllBadges(type, value) {
      document
        .querySelectorAll(`.acao-btn[data-type="${type}"] .acao-badge`)
        .forEach((badge) => {
          badge.textContent = value;
        });
    },

    // Mostrar painel
    show() {
      painel.style.display = "flex";
      saveState();
    },

    // Ocultar painel
    hide() {
      painel.style.display = "none";
      saveState();
    },

    // Minimizar painel
    minimize() {
      painel.classList.add("minimized");
      minimizeBtn.textContent = "+";
      saveState();
    },

    // Expandir painel
    expand() {
      painel.classList.remove("minimized");
      minimizeBtn.textContent = "−";
      saveState();
    }
  };

  // ==================== INICIALIZAR ====================
  restoreState();
});
