export function initDropdown() {
  const categoriaHeaders = document.querySelectorAll('.categoria-header');

  categoriaHeaders.forEach((header) => {
    header.addEventListener('click', () => {
      const targetId = header.dataset.toggle;
      const conteudo = document.getElementById(targetId);
      header.classList.toggle('ativo');
      conteudo.classList.toggle('ativo');
    });
  });
}
