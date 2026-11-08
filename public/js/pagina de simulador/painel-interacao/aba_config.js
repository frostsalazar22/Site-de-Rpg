document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('aba-config');
  if (!root) return;

  const PROFILE_KEY = `arena-config-profile:${window.ARENA_CONTEXT?.userId || 'guest'}`;
  // Uma conexão por documento: fechar uma aba não remove a presença das demais.
  const clientId = window.ArenaSession.uuid();
  const sessionCodeElement = root.querySelector('#session-code');
  const sessionCode = window.ARENA_CONTEXT.sessionCode;
  const heartbeatUrl = window.ARENA_ROUTES?.presenceHeartbeat;
  const leaveUrl = window.ARENA_ROUTES?.presenceLeave;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
  let heartbeatRunning = false;

  if (sessionCodeElement) sessionCodeElement.textContent = sessionCode;

  let stopped = false;
  let timer = null;
  let pending = null;
  const getClientId = () => clientId;

  function getCurrentUserName() {
    try {
      const profile = JSON.parse(localStorage.getItem(PROFILE_KEY) || 'null');
      return profile?.name?.trim() || document.querySelector('meta[name="user-name"]')?.content?.trim() || 'Visitante';
    } catch (_) {
      return document.querySelector('meta[name="user-name"]')?.content?.trim() || 'Visitante';
    }
  }

  function renderPlayers(players) {
    const list = root.querySelector('#players-list');
    const count = root.querySelector('#players-count');
    if (!list) return;
    if (count) count.textContent = String(players.length);
    if (!players.length) {
      list.innerHTML = '<li class="no-players"><i class="fa-solid fa-users-slash"></i><span>Nenhum jogador na sessao.</span><small>Aguardando participantes...</small></li>';
      return;
    }
    list.innerHTML = players.map((player) => `<li class="player-item"><div class="player-avatar player-avatar-fallback" aria-hidden="true">${escapeHtml(String(player.name || '?').trim().slice(0, 2).toUpperCase())}</div><div class="player-info"><div class="player-name">${escapeHtml(player.name || 'Jogador')}${player.account_name && player.account_name !== player.name ? ` (${escapeHtml(player.account_name)})` : ''}</div><div class="player-role">${player.role === 'mestre' ? 'Mestre' : 'Jogador'} • online</div></div><span class="status online" aria-label="Online"></span></li>`).join('');
  }

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>'"]/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[character]));
  }

  async function heartbeat() {
    if (stopped || heartbeatRunning || !heartbeatUrl) return;
    heartbeatRunning = true;
    const controller = new AbortController();
    const timeout = window.setTimeout(() => controller.abort(), 10000);
    try {
      pending = fetch(heartbeatUrl, {
        signal: controller.signal,
        method: 'POST', credentials: 'same-origin',
        headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({
          client_id: getClientId(),
          session_code: sessionCode,
          name: getCurrentUserName(),
        }),
      });
      const response = await pending;
      if (!response.ok) {
        const details = await response.json().catch(() => ({}));
        const message = Object.values(details.errors || {}).flat().join(' ') || details.message || '';
        throw new Error(`HTTP ${response.status}: ${message}`);
      }
      const data = await response.json();
      if (stopped) return;
      renderPlayers(Array.isArray(data.players) ? data.players : []);
      window.dispatchEvent(new CustomEvent('arena:presence', { detail: data.players || [] }));
      root.querySelector('#connection-status')?.replaceChildren(document.createTextNode('Online'));
      root.querySelector('#connection-status')?.setAttribute('data-state', 'ok');
    } catch (error) {
      if (stopped) return;
      console.error('Falha ao atualizar jogadores:', error);
      const list = root.querySelector('#players-list');
      if (list) list.innerHTML = `<li class="no-players"><i class="fa-solid fa-triangle-exclamation"></i><span>Não foi possível atualizar a presença.</span><small>${escapeHtml(error.message)}. Recarregue se a sessão expirou.</small></li>`;
      const count = root.querySelector('#players-count');
      if (count) count.textContent = '—';
      root.querySelector('#connection-status')?.replaceChildren(document.createTextNode('Sem conexão'));
      root.querySelector('#connection-status')?.setAttribute('data-state', 'error');
    } finally {
      window.clearTimeout(timeout);
      pending = null;
      heartbeatRunning = false;
    }
  }

  function leavePresence() {
    if (!leaveUrl) return;
    const payload = new FormData();
    payload.append('_token', csrfToken);
    payload.append('client_id', getClientId());
    payload.append('session_code', sessionCode);
    if (!navigator.sendBeacon?.(leaveUrl, payload)) {
      fetch(leaveUrl, { method: 'POST', body: payload, credentials: 'same-origin', keepalive: true }).catch(() => {});
    }
  }

  async function exitSession(redirectUrl = window.ARENA_ROUTES.session) {
    stopped = true;
    window.clearInterval(timer);
    // Finaliza o heartbeat antes de remover, evitando reinscrição após sair.
    if (pending) await pending.catch(() => {});
    leavePresence();
    window.ArenaSession.clear();
    window.location.href = redirectUrl;
  }

  function openTab(target) {
    root.querySelectorAll('.config-tab-btn').forEach((button) => {
      const active = button.dataset.target === target;
      button.classList.toggle('active', active);
      button.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    root.querySelectorAll('.config-section').forEach((section) => {
      const active = section.id === `config-${target}`;
      section.classList.toggle('active', active);
      section.style.display = active ? 'flex' : 'none';
    });
  }

  root.querySelectorAll('.config-tab-btn').forEach((button) => button.addEventListener('click', () => openTab(button.dataset.target)));
  const profileModal = root.querySelector('#profile-edit-modal');
  const closeProfileModal = () => { profileModal.style.display = 'none'; };
  root.querySelector('#edit-profile-btn')?.addEventListener('click', () => {
    let profile = { name: getCurrentUserName(), avatar: '' };
    try { profile = JSON.parse(localStorage.getItem(PROFILE_KEY) || 'null') || profile; } catch (_) {}
    root.querySelector('#profile-name').value = profile.name;
    root.querySelector('#profile-avatar').value = profile.avatar || '';
    root.querySelector('#avatar-preview-img').src = profile.avatar || 'https://via.placeholder.com/300x300?text=Avatar';
    profileModal.style.display = 'flex';
  });
  root.querySelector('#close-profile-modal')?.addEventListener('click', closeProfileModal);
  root.querySelector('#cancel-profile-edit')?.addEventListener('click', closeProfileModal);
  root.querySelector('.modal-overlay')?.addEventListener('click', closeProfileModal);
  root.querySelector('#profile-avatar')?.addEventListener('input', (event) => {
    root.querySelector('#avatar-preview-img').src = event.target.value.trim() || 'https://via.placeholder.com/300x300?text=Avatar';
  });
  root.querySelector('#save-profile-changes')?.addEventListener('click', () => {
    const name = root.querySelector('#profile-name')?.value.trim() || 'Visitante';
    const avatar = root.querySelector('#profile-avatar')?.value.trim() || '';
    if (name.length < 2 || name.length > 50) return;
    try {
      localStorage.setItem(PROFILE_KEY, JSON.stringify({ name, avatar }));
      localStorage.setItem('arena-current-user', name);
    } catch (_) {}
    root.querySelector('#profile-name-display, .user-details strong').textContent = name;
    const profileImage = root.querySelector('.user-avatar');
    if (profileImage && avatar) profileImage.src = avatar;
    closeProfileModal();
    heartbeat();
  });

  root.querySelector('#copy-session-code')?.addEventListener('click', async () => {
    const inviteUrl = `${window.location.origin}/sessao?room=${encodeURIComponent(window.ARENA_CONTEXT.publicRoomId || '')}`;
    await window.ArenaSession.copyText(`Codigo da sessao: ${sessionCode}\n${inviteUrl}`);
  });
  root.querySelector('#refresh-session-code')?.addEventListener('click', () => {
    heartbeat();
  });
  root.querySelector('[data-action="invite-players"]')?.addEventListener('click', () => root.querySelector('#copy-session-code')?.click());
  root.querySelector('[data-action="leave-session"]')?.addEventListener('click', exitSession);
  root.querySelector('[data-action="end-session"]')?.addEventListener('click', () => {
    if (window.confirm('Sair desta sessão neste dispositivo? Os demais participantes continuarão conectados.')) {
      exitSession('/opcoes');
    }
  });
  root.querySelector('[data-action="export-campaign"]')?.addEventListener('click', () => { window.location.href = '/historico/exportar'; });
  root.querySelector('[data-action="import-campaign"]')?.addEventListener('click', () => {
    const input = root.querySelector('#campaign-import-input');
    if (input) input.click();
  });
  root.querySelector('#campaign-import-input')?.addEventListener('change', async (event) => {
    const file = event.target.files?.[0];
    if (!file) return;
    const formData = new FormData();
    formData.append('_token', csrfToken);
    formData.append('arquivo', file);
    await fetch('/historico/importar', { method: 'POST', body: formData, credentials: 'same-origin' });
  });
  root.querySelector('[data-action="save-preferences"]')?.addEventListener('click', () => {
    localStorage.setItem('arena-config-preferences', JSON.stringify({
      notifications: root.querySelector('#pref-notifications')?.checked,
      sounds: root.querySelector('#pref-sounds')?.checked,
      dark_mode: root.querySelector('#pref-darkmode')?.checked,
    }));
  });
  root.querySelector('[data-action="change-password"]')?.addEventListener('click', () => { window.location.href = '/recover'; });
  root.querySelector('[data-action="enable-2fa"]')?.addEventListener('click', () => { window.location.href = '/2fa/setup'; });

  try {
    const preferences = JSON.parse(localStorage.getItem('arena-config-preferences') || '{}');
    ['notifications', 'sounds', 'dark_mode'].forEach((name) => {
      const input = root.querySelector(`#pref-${name.replace('_', '')}`);
      if (typeof preferences[name] === 'boolean' && input) input.checked = preferences[name];
    });
  } catch (_) {}
  window.addEventListener('pagehide', () => { stopped = true; leavePresence(); });
  window.addEventListener('pageshow', (event) => { if (event.persisted) { stopped = false; heartbeat(); } });
  window.addEventListener('online', heartbeat);
  document.addEventListener('visibilitychange', () => document.visibilityState === 'visible' && heartbeat());

  window.ConfigManager = { openTab, refreshPlayers: heartbeat };
  window.SessionManager = { testTabs: () => openTab('sessao'), forceOpenTab: openTab, refreshPlayers: heartbeat };
  openTab(root.querySelector('.config-tab-btn.active')?.dataset.target || 'conta');
  heartbeat();
  timer = window.setInterval(heartbeat, 2000);
});
