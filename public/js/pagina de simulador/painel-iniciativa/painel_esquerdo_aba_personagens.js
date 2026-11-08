(function () {
  'use strict';

  const root = document.getElementById('content-personagens') || document.querySelector('.char-panel');
  if (!root) return;
  const characters = window.REFERENCE_DATABASE?.personagem || [];
  const track = root.querySelector('#charTrack');
  const profile = root.querySelector('#charProfile');
  let current = 0;

  root.querySelectorAll('.char-tab').forEach((tab) => tab.addEventListener('click', () => {
    root.querySelectorAll('.char-tab').forEach((item) => item.classList.remove('active'));
    root.querySelectorAll('.char-tab-content').forEach((item) => item.classList.remove('active'));
    tab.classList.add('active');
    root.querySelector(`#tab-${tab.dataset.tab}`)?.classList.add('active');
  }));

  const mod = (score) => Math.floor(((Number(score) || 10) - 10) / 2);
  const abilitySummary = (character, high) => Object.entries(character.attrs || {}).map(([ability, score]) => ({ ability, score: Number(score) || 10, mod: mod(score) })).sort((a, b) => high ? b.score - a.score : a.score - b.score).slice(0, 2).map((item) => `${item.ability} ${item.mod >= 0 ? '+' : ''}${item.mod}`).join(' • ');

  function renderProfile() {
    if (!profile || !characters[current]) return;
    const character = characters[current];
    const gm = character.gm || {};
    profile.innerHTML = `<div class="char-card"><div class="char-profile-header"><div class="char-profile-avatar">${character.portraitImage ? `<img src="${character.portraitImage}" alt="${character.nome}">` : '🧙'}</div><div class="char-profile-info"><div class="char-profile-name">${character.nome}</div><div class="char-profile-role">${gm.funcao || character.role || character.classe}</div></div></div><div class="char-profile-grid"><div class="char-profile-box"><div class="box-label">Papel na sessão</div><p class="box-text">${gm.leitura || character.descricao}</p></div><div class="char-profile-box"><div class="box-label">Confiável em</div><p class="box-text">${abilitySummary(character, true)}</p></div><div class="char-profile-box"><div class="box-label">Pressione com</div><p class="box-text">${gm.pressioneCom || 'Situações ligadas aos testes menos confiáveis.'}</p></div><div class="char-profile-box"><div class="box-label">Testes vulneráveis</div><p class="box-text">${abilitySummary(character, false)}</p></div><div class="char-profile-box full-width"><div class="box-label">Funciona bem contra</div><p class="box-text">${gm.forteContra || 'Situações que valorizem sua função.'}</p></div><div class="char-profile-box full-width"><div class="box-label">Oportunidade para o Mestre</div><p class="box-text">${gm.oportunidade || 'Crie escolhas que valorizem a função sem neutralizar o personagem.'}</p></div></div></div>`;
  }

  function renderTrack() {
    if (!track) return;
    track.innerHTML = '';
    characters.forEach((character, index) => {
      const token = document.createElement('div');
      token.className = `char-token${index === current ? ' active' : ''}`;
      token.title = character.nome;
      token.innerHTML = character.portraitImage ? `<img src="${character.portraitImage}" alt="${character.nome}">` : '🧙';
      token.addEventListener('click', () => { current = index; renderTrack(); renderProfile(); });
      track.appendChild(token);
    });
  }

  const notes = root.querySelector('#charNotes');
  const status = root.querySelector('#notesStatusChar');
  const clear = root.querySelector('#clearNotesChar');
  if (notes) { notes.value = localStorage.getItem('arena-char-notes') || ''; notes.addEventListener('input', () => { localStorage.setItem('arena-char-notes', notes.value); if (status) status.textContent = 'Salvo ✓'; }); }
  clear?.addEventListener('click', () => { if (notes) notes.value = ''; localStorage.removeItem('arena-char-notes'); if (status) status.textContent = 'Limpo'; });
  renderTrack();
  renderProfile();
})();
