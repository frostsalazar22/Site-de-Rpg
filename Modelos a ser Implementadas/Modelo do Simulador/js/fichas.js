export function initFichas() {
  const filtroBotoes = document.querySelectorAll('.filtro-fichas button');
  const grupos = document.querySelectorAll('.lista-fichas .grupo-fichas');

  function aplicarFiltro(filtro) {
    grupos.forEach((grupo) => {
      grupo.style.display = 'none';
      if (filtro === 'Em Uso' && grupo.querySelector('.ficha-card.emuso')) grupo.style.display = 'flex';
      if (filtro === 'Usuário' && grupo.querySelector('.ficha-card.usuario')) grupo.style.display = 'flex';
      if (filtro === 'Manual' && grupo.querySelector('.ficha-card.manual')) grupo.style.display = 'flex';
    });
  }

  filtroBotoes.forEach((btn) => {
    btn.addEventListener('click', () => {
      filtroBotoes.forEach((b) =>
        b.classList.remove('ativo', 'ativo-usuario', 'ativo-manual', 'ativo-emuso')
      );

      let filtro = btn.textContent.trim();
      if (filtro === 'Em Uso') btn.classList.add('ativo-emuso');
      else if (filtro === 'Usuário') btn.classList.add('ativo-usuario');
      else if (filtro === 'Manual') btn.classList.add('ativo-manual');

      aplicarFiltro(filtro);
    });
  });

  aplicarFiltro('Em Uso');
}
