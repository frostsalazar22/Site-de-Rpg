// O servidor cria as salas e autoriza o ingresso antes de mostrar personagens.
let state = { role: null, mode: null, session: null, character: null, targetRoom: null, characters: [] };
let roomsRequest = 0;
const ROLE_STORAGE_KEY = 'arena-user-role';
const $ = id => document.getElementById(id);
function showScreen(id) {
  document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
  $(id).classList.add('active');
}
function goBack(target) { showScreen(target); }
function showToast(message) {
  $('toast').textContent = message;
  $('toast').classList.add('show');
  setTimeout(() => $('toast').classList.remove('show'), 3500);
}
async function post(endpoint, payload) {
  const response = await fetch(endpoint, { method: 'POST', credentials: 'same-origin',
    headers: { Accept: 'application/json', 'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
    body: JSON.stringify(payload),
  });
  const data = await response.json().catch(() => ({}));
  if (!response.ok) throw new Error(Object.values(data.errors || {}).flat().join(' ') || data.message || `HTTP ${response.status}`);
  return data;
}
function selectRole(role) {
  state.role = role;
  document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
  document.querySelector(`.role-card[onclick*="'${role}'"]`)?.classList.add('selected');
  $('btn-continue-role').disabled = false;
}
function goToRoleFlow() {
  if (state.role === 'master') showScreen('screen-master');
  else { showScreen('screen-player'); renderSessionList(); }
}
function selectMode(mode) {
  state.mode = mode;
  document.querySelectorAll('.mode-option').forEach(o => o.classList.remove('selected'));
  $('mode-' + mode).classList.add('selected');
  validateMasterForm();
}
function validateMasterForm() { $('btn-create-session').disabled = !($('session-name').value.trim() && state.mode); }
async function createSession() {
  $('btn-create-session').disabled = true;
  try {
    const data = await post(window.ARENA_ROUTES.create, { name: $('session-name').value.trim(), mode: state.mode });
    state.session = data.room;
    $('created-session-name').textContent = data.room.name;
    $('created-session-number').textContent = data.room.number;
    $('created-session-mode').textContent = state.mode === 'alone' ? 'Individual' : 'Código obrigatório';
    $('session-code').textContent = data.room.code;
    $('code-box').style.display = state.mode === 'alone' ? 'none' : 'block';
    showScreen('screen-master-done');
  } catch (error) { showToast(error.message); }
  finally { validateMasterForm(); }
}
function copyCode() { window.ArenaSession.copyText(state.session.code).then(ok => { if (ok) showToast('Código copiado'); }); }
function enterSession() { showSuccess('Sessão criada', 'Você é o mestre desta mesa', 'Mestre'); }
async function renderSessionList() {
  const requestId = ++roomsRequest;
  const list = $('session-list');
  try {
    const response = await fetch(window.ARENA_ROUTES.rooms, { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const data = await response.json();
    if (requestId !== roomsRequest) return;
    list.replaceChildren();
    if (!data.rooms.length) list.textContent = 'Nenhuma mesa criada. Peça ao mestre para criar uma sessão.';
    data.rooms.forEach(room => {
      const item = document.createElement('button');
      item.type = 'button'; item.className = 'session-item';
      item.textContent = `${room.name} · ${room.number} · ${room.players} participante(s) · Código obrigatório`;
      if (state.targetRoom?.id === room.id) item.classList.add('selected');
      item.onclick = () => selectSession(room, item);
      list.appendChild(item);
    });
  } catch (error) { if (requestId === roomsRequest) list.textContent = `Não foi possível consultar as salas (${error.message}).`; }
}
function selectSession(room, el) {
  state.targetRoom = room; state.session = null; state.character = null;
  document.querySelectorAll('.session-item').forEach(i => i.classList.remove('selected'));
  el.classList.add('selected');
  $('session-code-input').value = '';
  $('session-code-input').placeholder = `Código fornecido pelo mestre de ${room.name}`;
  $('btn-join-session').disabled = true;
  $('session-code-input').focus();
  showToast('Informe o código dessa sessão para entrar.');
}
async function joinByCode() {
  const code = $('session-code-input').value.trim().toUpperCase();
  if (!/^[A-Z0-9_-]{2,50}$/.test(code)) { showToast('Código inválido'); return; }
  $('btn-join-session').disabled = true;
  try {
    const invitedRoom = new URLSearchParams(window.location.search).get('room');
    const data = await post(window.ARENA_ROUTES.join, { code, room_id: state.targetRoom?.id || invitedRoom || null });
    state.session = data.room; state.characters = data.characters || []; state.character = null;
    state.role = data.role === 'master' ? 'master' : 'player';
    if (state.role === 'master') {
      showSuccess('Sessao do mestre', 'Esta conta criou a mesa e entrara como mestre, controlando o simulador.', 'Mestre');
      return;
    }
    goToCharacterSelect();
  } catch (error) { showToast(error.message); }
  finally { $('btn-join-session').disabled = false; }
}
$('session-code-input').addEventListener('input', function () {
  $('btn-join-session').disabled = !/^[A-Za-z0-9_-]{2,50}$/.test(this.value.trim());
});
function goToCharacterSelect() {
  $('current-session-name').textContent = state.session.name;
  renderCharacters(); showScreen('screen-character');
}
function renderCharacters() {
  const grid = $('char-grid'); grid.replaceChildren();
  $('btn-select-char').disabled = true;
  $('characters-empty').hidden = state.characters.length > 0;
  state.characters.forEach(character => {
    const card = document.createElement('button'); card.type = 'button'; card.className = 'char-card';
    [['char-avatar', character.name.slice(0, 1)], ['char-name', character.name],
      ['char-class', `${character.class} · Nv.${character.level}`],
      ['char-stats', `FOR ${character.str} · DES ${character.dex} · INT ${character.int}`]].forEach(([className, text]) => {
      const part = document.createElement('div'); part.className = className; part.textContent = text; card.appendChild(part);
    });
    card.onclick = () => pickCharacter(character, card); grid.appendChild(card);
  });
}
function pickCharacter(character, card) {
  state.character = character;
  document.querySelectorAll('.char-card').forEach(c => c.classList.remove('selected'));
  card.classList.add('selected'); $('btn-select-char').disabled = false;
}
async function selectCharacter() {
  if (!state.session) return;
  $('btn-select-char').disabled = true;
  try {
    const data = await post(window.ARENA_ROUTES.character, { room_id: state.session.id, character: state.character?.id || null });
    if (data.role === 'master') {
      state.role = 'master'; state.character = null;
      showSuccess('Sessao do mestre', 'Esta conta criou a mesa e entrara como mestre, controlando o simulador.', 'Mestre');
      return;
    }
    showSuccess(state.character ? 'Personagem selecionado' : 'Acesso autorizado',
      state.character ? 'Você está pronto para a aventura' : 'Aguarde o mestre atribuir seu personagem na mesa', 'Jogador');
  } catch (error) { showToast(error.message); }
  finally { $('btn-select-char').disabled = !state.character; }
}
function enterWithoutCharacter() { state.character = null; return selectCharacter(); }
function showSuccess(title, message, role) {
  $('success-title').textContent = title; $('success-message').textContent = message;
  $('final-session').textContent = `${state.session.name} ${state.session.number}`;
  $('final-role').textContent = role;
  $('final-char-row').style.display = state.character ? 'flex' : 'none';
  $('final-character').textContent = state.character?.name || '';
  showScreen('screen-success'); prepareEnterArenaButton();
}
function resolveArenaTarget() { return new URL(window.ARENA_ROUTES.arena, window.location.origin); }
function enterArena() {
  if (!state.session) return;
  const role = state.role === 'master' ? 'master' : 'player';
  try { localStorage.setItem(ROLE_STORAGE_KEY, role); } catch (_) {}
  const target = resolveArenaTarget();
  target.searchParams.set('sessionCode', state.session.code); target.searchParams.set('role', role);
  window.location.href = target.href;
}
function prepareEnterArenaButton() {
  const button = document.querySelector('#screen-success .btn.btn-primary');
  button.disabled = false; button.textContent = 'Entrar na Arena'; button.onclick = enterArena;
}
function resetAll() {
  state = { role: null, mode: null, session: null, character: null, targetRoom: null, characters: [] };
  $('session-name').value = ''; $('session-code-input').value = '';
  document.querySelectorAll('.selected').forEach(e => e.classList.remove('selected'));
  showScreen('screen-role');
}
window.setInterval(() => {
  if ($('screen-player')?.classList.contains('active') && document.visibilityState !== 'hidden') renderSessionList();
}, 5000);

// Uma sala já autorizada reabre diretamente a escolha de personagem.
if (window.ARENA_RESUME) {
  state.role = 'player';
  state.session = window.ARENA_RESUME.room;
  state.characters = window.ARENA_RESUME.characters;
  goToCharacterSelect();
}

let refreshingCharacters = false;
async function refreshCharacters() {
  if (refreshingCharacters || !state.session || !window.ARENA_ROUTES.characters) return;
  const roomId = state.session.id;
  refreshingCharacters = true;
  try {
    const url = new URL(window.ARENA_ROUTES.characters, window.location.origin);
    url.searchParams.set('room_id', roomId);
    const response = await fetch(url, {credentials: 'same-origin', cache: 'no-store', headers: {Accept: 'application/json'}});
    const data = await response.json();
    if (!response.ok) throw new Error(data.message || 'Não foi possível atualizar os personagens.');
    if (state.session?.id !== roomId) return;
    if (JSON.stringify(state.characters) === JSON.stringify(data.characters)) return;
    const selectedId = state.character?.id;
    state.characters = data.characters;
    state.character = null;
    renderCharacters();
    const index = state.characters.findIndex(c => c.id === selectedId);
    if (index >= 0) pickCharacter(state.characters[index], $('char-grid').children[index]);
  } catch (error) { showToast(error.message); }
  finally { refreshingCharacters = false; }
}
window.setInterval(() => {
  if ($('screen-character')?.classList.contains('active') && document.visibilityState !== 'hidden') refreshCharacters();
}, 3000);
