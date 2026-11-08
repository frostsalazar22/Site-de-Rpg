document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".view-btn");
  const cards = document.getElementById("cards");
  const modeLabel = document.getElementById("viewModeLabel");

  if (!cards) return;

  const modes = ["grid", "list", "compact"];

  function loadMode(mode) {
    const safeMode = modes.includes(mode) ? mode : "grid";
    const activeButton = document.querySelector(`.view-btn[data-view="${safeMode}"]`);

    // Remove todas as classes de visualização
    cards.classList.remove("grid", "list", "compact");

    // Adiciona a classe do modo selecionado
    cards.classList.add(safeMode);
    cards.dataset.viewMode = safeMode;

    if (modeLabel && activeButton) {
      modeLabel.textContent = activeButton.dataset.label || safeMode;
    }

    // Salva preferência
    localStorage.setItem("cardsViewMode", safeMode);
  }

  // Clique nos botões
  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const mode = btn.dataset.view;
      if (!modes.includes(mode)) return;

      loadMode(mode);

      buttons.forEach((button) => {
        const isActive = button === btn;
        button.classList.toggle("active", isActive);
        button.setAttribute("aria-pressed", String(isActive));
      });
    });
  });

  // Modo inicial (salvo ou grid)
  const storedMode = localStorage.getItem("cardsViewMode");
  const savedMode = modes.includes(storedMode) ? storedMode : "grid";

  const initialBtn = document.querySelector(
    `.view-btn[data-view="${savedMode}"]`
  );
  buttons.forEach((button) => {
    button.classList.remove("active");
    button.setAttribute("aria-pressed", "false");
  });
  buttons.forEach((button) => {
    const isActive = button === initialBtn;
    button.classList.toggle("active", isActive);
    button.setAttribute("aria-pressed", String(isActive));
  });

  loadMode(savedMode);
});
