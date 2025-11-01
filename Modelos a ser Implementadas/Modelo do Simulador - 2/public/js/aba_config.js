// Aba de Configurações — Frost RPG System
document.addEventListener("DOMContentLoaded", () => {
  const exportBtn = document.querySelector(".btn-primary");
  const importBtn = document.querySelector(".btn-success");

  exportBtn?.addEventListener("click", () => {
    alert("Exportação de campanha iniciada!");
  });

  importBtn?.addEventListener("click", () => {
    alert("Importação de campanha iniciada!");
  });
});
