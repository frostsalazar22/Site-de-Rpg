(function () {
  'use strict';

  const root = document.getElementById('content-inimigos-left') || document.querySelector('.enemy-panel');
  if (!root) return;

  const db = window.REFERENCE_DATABASE?.criatura || [];
  const enemies = db.length ? db : [
    { id: 1, nome: 'Aranha Gigante', portraitImage: null, gm: { funcao: 'Caçadora / controle', objetivo: 'Isolar e capturar uma presa.', atrai: 'Alvos isolados.', melhorContra: 'Baixa mobilidade.', ruimContra: 'Grupo unido e fogo.', sozinho: 'Tenta capturar.', emGrupo: 'Uma prende enquanto as outras cercam.', moral: 'Recua se perder a rota do ninho.' } },
    { id: 3, nome: 'Dragão Ancião', portraitImage: null, gm: { funcao: 'Chefe / pressão em área', objetivo: 'Dominar o espaço.', atrai: 'Personagens agrupados.', melhorContra: 'Grupos concentrados.', ruimContra: 'Grupo espalhado.', sozinho: 'Controla o campo.', emGrupo: 'Aliados empurram alvos para sua área.', moral: 'Recua apenas se o objetivo deixar de valer o risco.' } }
  ];

  const track = root.querySelector('#enemyTrack');
  const profile = root.querySelector('#enemyProfile');
  let current = 0;

  root.querySelectorAll('.enemy-tab').forEach((tab) => tab.addEventListener('click', () => {
    root.querySelectorAll('.enemy-tab').forEach((item) => item.classList.remove('active'));
    root.querySelectorAll('.enemy-tab-content').forEach((item) => item.classList.remove('active'));
    tab.classList.add('active');
    root.querySelector(`#tab-${tab.dataset.tab}`)?.classList.add('active');
  }));

  function renderProfile() {
    if (!profile || !enemies[current]) return;
    const enemy = enemies[current];
    const gm = enemy.gm || {};
    profile.innerHTML = `<div class="enemy-card"><div class="enemy-profile-header"><div class="enemy-profile-avatar">${enemy.portraitImage ? `<img src="${enemy.portraitImage}" alt="${enemy.nome}">` : '👹'}</div><div class="enemy-profile-info"><div class="enemy-profile-name">${enemy.nome}</div><div class="enemy-profile-role">${gm.funcao || 'Ameaça'}</div></div></div><div class="enemy-profile-grid"><div class="enemy-profile-box"><div class="box-label">Objetivo</div><p class="box-text">${gm.objetivo || 'Pressionar o grupo.'}</p></div><div class="enemy-profile-box"><div class="box-label">É atraído por</div><p class="box-text">${gm.atrai || 'Alvos expostos.'}</p></div><div class="enemy-profile-box"><div class="box-label">Melhor contra</div><p class="box-text">${gm.melhorContra || 'Situações favoráveis à sua função.'}</p></div><div class="enemy-profile-box"><div class="box-label">Ruim contra</div><p class="box-text">${gm.ruimContra || 'Quem negue sua função.'}</p></div><div class="enemy-profile-box"><div class="box-label">Sozinho</div><p class="box-text">${gm.sozinho || 'Age de forma conservadora.'}</p></div><div class="enemy-profile-box"><div class="box-label">Em grupo</div><p class="box-text">${gm.emGrupo || 'Coopera com aliados.'}</p></div><div class="enemy-profile-box full-width"><div class="box-label">Moral / recuo</div><p class="box-text">${gm.moral || 'Recua quando o objetivo não compensa o risco.'}</p></div></div></div>`;
  }

  function renderTrack() {
    if (!track) return;
    track.innerHTML = '';
    enemies.forEach((enemy, index) => {
      const token = document.createElement('div');
      token.className = `enemy-token${index === current ? ' active' : ''}`;
      token.title = enemy.nome;
      token.innerHTML = enemy.portraitImage ? `<img src="${enemy.portraitImage}" alt="${enemy.nome}">` : '👹';
      token.addEventListener('click', () => { current = index; renderTrack(); renderProfile(); });
      track.appendChild(token);
    });
  }

  const notes = root.querySelector('#enemyNotes');
  const status = root.querySelector('#notesStatus');
  const clear = root.querySelector('#clearNotes');
  if (notes) { notes.value = localStorage.getItem('arena-enemy-notes') || ''; notes.addEventListener('input', () => { localStorage.setItem('arena-enemy-notes', notes.value); if (status) status.textContent = 'Salvo ✓'; }); }
  clear?.addEventListener('click', () => { if (notes) notes.value = ''; localStorage.removeItem('arena-enemy-notes'); if (status) status.textContent = 'Limpo'; });
  window.toggleSecret = window.toggleSecret || function toggleSecret(header) { const body = header?.nextElementSibling; if (!body) return; body.classList.toggle('open'); const btn = header.querySelector('.enemy-secret-toggle'); if (btn) btn.textContent = body.classList.contains('open') ? '▲' : '▼'; };
  renderTrack();
  renderProfile();
})();
