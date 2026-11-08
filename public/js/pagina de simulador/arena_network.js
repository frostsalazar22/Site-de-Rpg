// Estado autoritativo por sala. Funciona em HTTP/Wi-Fi, sem WebSocket ou serviço adicional.
(() => {
  'use strict';
  const GSM = window.GameStateManager;
  if (!GSM || !window.ARENA_ROUTES?.board) return;
  const context = window.ARENA_CONTEXT;
  const original = Object.fromEntries(['addEntity', 'updateEntity', 'moveEntity', 'removeEntity',
    'setInitiativeOrder', 'importMapTokens', 'enrichEntity'].map(key => [key, GSM[key].bind(GSM)]));
  let board = null;
  let version = -1;
  let ready = false;
  let isMaster = false;
  let applying = false;
  let connected = false;
  let lastContact = 0;
  let polling = false;
  let sending = false;
  let queue = [];
  let pumpTimer;
  let panel;
  let monitoringPanelVisible = true;
  let status;
  let ownership;
  let roster = [];
  let rosterSignature = '';
  const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const notice = text => window.addTimelineEvent?.({ tipo: 'info', texto: text });
  const alive = () => ready && connected && Date.now() - lastContact < 5000;
  const shareImage = value => {
    if (!value) return value;
    try {
      const url = new URL(value, window.location.origin);
      return url.origin === window.location.origin ? url.pathname + url.search : value;
    } catch (_) { return value; }
  };
  const wireEntity = entity => ({ ...entity,
    portraitImage: shareImage(entity.portraitImage), tokenIconImage: shareImage(entity.tokenIconImage) });
  const isOwner = entity => entity?.sourceType === 'personagem' && entity?.enemyType === 'player' && Number(entity?.ownerUserId) === Number(context.userId);
  const canMove = id => {
    const entity = GSM.getEntity(id);
    return Boolean(alive() && entity?.inUse && entity.movable &&
      (isMaster || (isOwner(entity) && board?.activeId === id)));
  };

  function setStatus(text, error = false) {
    if (status) { status.textContent = text; status.style.color = error ? '#fca5a5' : '#d1fae5'; }
  }

  function renderControls() {
    if (!board) return;
    const active = GSM.getEntity(board.activeId);
    const canEnd = alive() && (isMaster || isOwner(active));
    const next = document.getElementById('nextTurn');
    const prev = document.getElementById('prevTurn');
    if (next) { next.disabled = !canEnd; next.title = canEnd ? 'Encerrar turno' : 'Aguarde sua vez'; }
    if (prev) prev.disabled = !alive() || !isMaster;
    document.querySelectorAll('.map .token').forEach(el => {
      const permitted = canMove(el.dataset.id);
      el.dataset.draggable = permitted ? '1' : '0';
      el.setAttribute('aria-disabled', permitted ? 'false' : 'true');
      el.title = `${el.dataset.name || 'Totem'} — ${permitted ? 'Pode mover' : 'Somente visualização'}`;
    });
    if (connected) setStatus(`Mapa conectado · Vez de ${active?.name || 'nenhum totem'}${isMaster ? ' · Mestre' : ''}`);
    if (!ownership) return;
    ownership.hidden = !isMaster;
    const signature = JSON.stringify([board.order, Object.values(board.entities).map(e => [e.id, e.name, e.ownerUserId]), roster]);
    if (signature === rosterSignature) return;
    rosterSignature = signature;
    ownership.replaceChildren();
    const hint = document.createElement('p');
    hint.textContent = 'Controle dos totens: atribua cada personagem à conta do jogador.';
    ownership.appendChild(hint);
    Object.values(board.entities).forEach(entity => {
      const label = document.createElement('label');
      label.style.cssText = 'display:flex;gap:10px;align-items:center;margin:8px 0;flex-wrap:wrap';
      const name = document.createElement('span');
      name.textContent = entity.name;
      if (entity.sourceType !== 'personagem' || entity.enemyType !== 'player') {
        label.append(name, document.createTextNode(' — Inimigo: controlado pelo mestre'));
        ownership.appendChild(label);
        return;
      }
      const select = document.createElement('select');
      select.style.cssText = 'color:#fff;background:#1e293b;padding:6px;border:1px solid #64748b;border-radius:6px;max-width:100%';
      select.add(new Option('Livre para escolha dos jogadores', ''));
      const seen = new Set();
      roster.forEach(player => {
        if (!player.user_id || seen.has(Number(player.user_id))) return;
        seen.add(Number(player.user_id));
        select.add(new Option(player.account_name || player.name, String(player.user_id)));
      });
      if (entity.ownerUserId && !seen.has(Number(entity.ownerUserId))) {
        select.add(new Option(`Conta #${entity.ownerUserId} (fora da sala)`, String(entity.ownerUserId)));
      }
      select.value = entity.ownerUserId ? String(entity.ownerUserId) : '';
      select.onchange = () => enqueue({ action: 'assign', id: entity.id, ownerUserId: select.value ? Number(select.value) : null });
      label.append(name, select);
      ownership.appendChild(label);
    });
  }

  function accept(data) {
    lastContact = Date.now();
    connected = true;
    if (data.unchanged) { renderControls(); return; }
    if (!data.state || data.version < version) return;
    board = data.state;
    version = data.version;
    isMaster = data.isMaster;
    ready = board.initialized;
    applying = true;
    try {
      const preserve = new Set(queue.filter(op => op.action === 'move' && op.turnNumber === board.turnNumber).map(op => op.id));
      GSM.applySnapshot(board, preserve);
      window.ArenaMapView?.apply(board.map);
    } finally { applying = false; }
    renderControls();
    window.dispatchEvent(new CustomEvent('arena:board', { detail: { activeId: board.activeId, turnNumber: board.turnNumber } }));
  }

  async function request(method, payload) {
    const url = new URL(window.ARENA_ROUTES.board, window.location.origin);
    url.searchParams.set('session_code', context.sessionCode);
    if (method === 'GET') url.searchParams.set('since', String(version));
    const controller = new AbortController();
    const timeout = window.setTimeout(() => controller.abort(), 8000);
    try {
      const response = await fetch(url, { method, signal: controller.signal, cache: 'no-store', credentials: 'same-origin',
        headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
        ...(method === 'POST' ? { body: JSON.stringify({ ...payload, session_code: context.sessionCode, version }) } : {}),
      });
      const data = await response.json();
      if (!response.ok) {
        const error = new Error(Object.values(data.errors || {}).flat().join(' ') || data.message || `HTTP ${response.status}`);
        error.data = data;
        error.status = response.status;
        throw error;
      }
      return data;
    } finally { window.clearTimeout(timeout); }
  }

  async function poll() {
    if (polling || sending) return;
    polling = true;
    try {
      const data = await request('GET');
      // O mestre importa os totens iniciais uma única vez. Entrar depois nunca reseta a mesa.
      if (data.state && !data.state.initialized && data.isMaster) {
        version = data.version;
        accept(await request('POST', { action: 'initialize', entities: [] }));
      } else accept(data);
      if (!ready) setStatus('Aguardando o mestre preparar o mapa...');
    } catch (error) {
      connected = false;
      setStatus(`Mapa sem conexão: ${error.message}. Reconectando...`, true);
      renderControls();
    } finally { polling = false; if (queue.length) schedulePump(0); }
  }

  function schedulePump(delay) {
    if (pumpTimer) return;
    pumpTimer = window.setTimeout(() => { pumpTimer = null; pump(); }, delay);
  }

  function enqueue(op) {
    if (!alive()) { notice('Aguarde a conexão com o mapa antes de alterar a mesa.'); return false; }
    if (['turn', 'move'].includes(op.action)) op.turnNumber = board.turnNumber;
    if (op.action === 'move') {
      // Envia a posição mais recente, no máximo a cada 100 ms; não acumula o caminho inteiro.
      const previous = queue.find(item => item.action === 'move' && item.id === op.id && item.turnNumber === op.turnNumber);
      if (previous) Object.assign(previous, op); else queue.push(op);
    } else queue.push(op);
    schedulePump(op.action === 'move' ? 100 : 0);
    return true;
  }

  async function pump() {
    if (sending || polling || !queue.length) return;
    if (!alive()) {
      queue = [];
      if (board) accept({ version, state: board, isMaster });
      connected = false;
      await poll();
      return;
    }
    sending = true;
    const op = queue.shift();
    try {
      if (['move', 'turn'].includes(op.action) && op.turnNumber !== board.turnNumber) {
        queue = [];
        accept({ version, state: board, isMaster });
        notice('O turno mudou; o movimento anterior foi cancelado.');
        return;
      }
      let result;
      try {
        result = await request('POST', op);
      } catch (conflict) {
        if (conflict.status !== 409 || !conflict.data?.state) throw conflict;
        accept(conflict.data);
        // Uma atualização concorrente de posição não deve impedir uma ação ainda válida.
        // Nunca reapresentar um movimento/avanço pertencente a um turno anterior.
        const retryMove = op.action === 'move' && op.turnNumber === board.turnNumber && canMove(op.id);
        const retryTurn = op.action === 'turn' && op.turnNumber === board.turnNumber;
        const retryMap = op.action === 'map' && isMaster;
        const retryAssign = op.action === 'assign' && isMaster;
        if (!retryMove && !retryTurn && !retryMap && !retryAssign) throw conflict;
        if (retryMap) op.map = { ...board.map, ...op.mapPatch };
        result = await request('POST', op); // Uma única nova tentativa, com a versão atual.
      }
      accept(result);
    } catch (error) {
      queue = [];
      if (error.data?.state) accept(error.data);
      else if (board) accept({ version, state: board, isMaster });
      if (!error.status || error.status >= 500) connected = false;
      notice(error.message);
      setStatus(`Ação não confirmada: ${error.message}`, true);
    } finally {
      sending = false;
      renderControls();
      if (queue.length) schedulePump(100);
    }
  }

  // Todas as alterações usam o servidor; painéis existentes continuam lendo o mesmo GSM.
  GSM.addEntity = input => {
    if (!ready) { notice('Aguarde o mapa conectar.'); return null; }
    if (!alive()) { notice('Mapa sem conexão. Aguarde reconectar.'); return null; }
    if (!isMaster && input.sourceOrigin !== 'usuario') {
      notice('Escolha uma ficha de personagem da sua conta; o mestre controla os exemplos.'); return null;
    }
    const entity = original.addEntity(input);
    enqueue({ action: 'upsert', entity: wireEntity(entity) });
    return entity;
  };
  GSM.updateEntity = (id, patch) => {
    if (!alive() || !isMaster) { notice('Somente o mestre altera as fichas da mesa.'); return null; }
    const entity = original.updateEntity(id, patch);
    if (entity) enqueue({ action: 'upsert', entity: wireEntity(entity) });
    return entity;
  };
  GSM.moveEntity = (id, x, y, options) => {
    if (!canMove(id)) return null;
    const entity = original.moveEntity(id, x, y, options);
    if (entity) enqueue({ action: 'move', id, x: Math.round(entity.x), y: Math.round(entity.y) });
    return entity;
  };
  GSM.removeEntity = id => {
    if (!isMaster) { notice('Somente o mestre remove totens.'); return false; }
    return enqueue({ action: 'remove', id });
  };
  GSM.setInitiativeOrder = order => {
    if (isMaster) enqueue({ action: 'order', order });
    return GSM.getInitiativeOrder();
  };
  GSM.enrichEntity = async id => GSM.getEntity(id); // Não sobrescrever estado remoto com referência local.
  GSM.importMapTokens = options => ready ? [] : original.importMapTokens(options);

  window.ArenaNetwork = Object.freeze({
    get ready() { return ready; }, get activeId() { return board?.activeId; },
    get applying() { return applying; }, get isMaster() { return isMaster; },
    canMove,
    nextTurn(direction = 1) {
      if (!isMaster && (direction !== 1 || !isOwner(GSM.getEntity(board?.activeId)))) {
        notice('Aguarde sua vez.'); return;
      }
      enqueue({ action: 'turn', direction });
    },
    selectTurn(id) {
      if (!isMaster) { notice('Somente o mestre escolhe o turno ativo.'); return; }
      enqueue({ action: 'turn', id });
    },
    changeMap(patch) {
      if (!isMaster || !board) { notice('Somente o mestre altera o mapa.'); return; }
      const mapPatch = { ...patch };
      if (mapPatch.src) mapPatch.src = shareImage(mapPatch.src);
      enqueue({ action: 'map', map: { ...board.map, ...mapPatch }, mapPatch });
    },
  });

  document.addEventListener('DOMContentLoaded', () => {
    panel = document.createElement('details');
    panel.id = 'arena-network-panel';
    panel.hidden = !monitoringPanelVisible;
    panel.style.cssText = 'position:fixed;right:12px;bottom:12px;z-index:9000;max-width:min(420px,90vw);max-height:45vh;overflow:auto;background:#0f172a;color:#e2e8f0;border:1px solid #64748b;border-radius:10px;padding:10px;font:13px Inter,Arial,sans-serif;box-shadow:0 4px 20px #0006';
    const summary = document.createElement('summary');
    status = document.createElement('span');
    status.textContent = 'Conectando mapa compartilhado...';
    summary.appendChild(status);
    ownership = document.createElement('div');
    ownership.hidden = true;
    panel.append(summary, ownership);
    document.body.appendChild(panel);
    // Espera as importações iniciais das views, inclusive callbacks com setTimeout(0).
    window.setTimeout(poll, 0);
    window.setInterval(poll, 300);
  });
  window.addEventListener('arena:presence', event => {
    roster = event.detail || [];
    renderControls();
  });
  window.addEventListener('arena:monitoring-panel-visibility', event => {
    monitoringPanelVisible = event.detail?.visible !== false;
    if (panel) panel.hidden = !monitoringPanelVisible;
  });
  window.addEventListener('online', poll);
  window.addEventListener('offline', () => {
    queue = [];
    if (board) accept({ version, state: board, isMaster });
    connected = false; renderControls(); setStatus('Mapa sem conexão. Movimentos bloqueados.', true);
  });
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
})();
