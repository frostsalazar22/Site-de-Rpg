/* ========== MODAL DE AÇÕES ========== */

document.addEventListener("DOMContentLoaded", function () {
  const btnFormActions = document.getElementById("btnFormActions");
  const modalOverlay = document.getElementById("modalAcoesOverlay");
  const modalClose = document.querySelector(".modal-acoes-close");

  if (!btnFormActions || !modalOverlay) return;

  // Abrir modal ao clicar no botão
  btnFormActions.addEventListener("click", function (e) {
    e.preventDefault();
    modalOverlay.classList.add("active");
  });

  // Fechar modal ao clicar no X
  if (modalClose) {
    modalClose.addEventListener("click", function () {
      modalOverlay.classList.remove("active");
    });
  }

  // Fechar modal ao clicar fora do conteúdo
  modalOverlay.addEventListener("click", function (e) {
    if (e.target === modalOverlay) {
      modalOverlay.classList.remove("active");
    }
  });

  // Fechar modal ao clicar em um botão de ação
  const actionButtons = document.querySelectorAll(
    ".modal-acoes-body .acao-btn"
  );
  actionButtons.forEach((btn) => {
    btn.addEventListener("click", function () {
      // Se for um link, permite navegação natural
      if (this.tagName === "A") {
        return;
      }
      // Se for um formulário, deixa submeter naturalmente
      setTimeout(() => {
        modalOverlay.classList.remove("active");
      }, 100);
    });
  });

  // Fechar com ESC
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && modalOverlay.classList.contains("active")) {
      modalOverlay.classList.remove("active");
    }
  });
});
