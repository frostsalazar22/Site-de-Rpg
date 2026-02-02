document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".view-btn");
  const cards = document.getElementById("cards");

  if (!cards) return;

  const modes = ["grid", "list", "compact"];

  function loadMode(mode) {
    // Remove todas as classes de visualização
    cards.classList.remove("grid", "list", "compact");

    // Adiciona a classe do modo selecionado
    cards.classList.add(mode);

    // Salva preferência
    localStorage.setItem("cardsViewMode", mode);
  }

  // Clique nos botões
  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const mode = btn.dataset.view;
      if (!modes.includes(mode)) return;

      buttons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      loadMode(mode);
    });
  });

  // Modo inicial (salvo ou grid)
  const savedMode = localStorage.getItem("cardsViewMode") || "grid";

  const initialBtn = document.querySelector(
    `.view-btn[data-view="${savedMode}"]`
  );
  if (initialBtn) initialBtn.classList.add("active");

  loadMode(savedMode);
});
