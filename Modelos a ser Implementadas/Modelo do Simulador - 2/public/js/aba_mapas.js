// ======================= ABA DE MAPAS — Frost RPG =======================
document.addEventListener("DOMContentLoaded", () => {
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

  // Exemplo de ação: botão importar mapa
  const importBtn = document.querySelector(".import-map-btn");
  importBtn.addEventListener("click", () => {
    alert("Função de importação de mapa em desenvolvimento 🗺️");
  });
});
