<aside class="initiative-panel">

<!-- 🔙 Botão de Voltar -->
<div class="initiative-header">
    <button class="back-btn" title="Voltar">
        <x-iconpark-back-o class="w-6 h-6 text-purple-400" />
    </button>
</div>


  <h2>Ordem de Iniciativa</h2>

  <!-- Painel de turno aprimorado -->
  <div class="turn-info">
    <span class="turn-label">Turno Atual</span>
    <div class="turn-player">
      <strong>Thorin Forjaferro</strong>
      <div class="turn-controls">
        <button class="turn-btn pause" title="Pausar Turno">⏸</button>
        <span class="timer">00:20</span>
        <button class="turn-btn next" title="Próximo Turno">⏭</button>
      </div>
    </div>
    <span class="turn-remaining">Tempo Restante</span>
  </div>

  <!-- Lista de personagens -->
  <div class="character-list">
    <div class="character-card active">0
      <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Thorin Forjaferro">
      <div class="info">
        <h3>Thorin Forjaferro</h3>
        <div class="hp-bar"><span style="width:85%"></span></div>
        <p>85 / 100</p>
      </div>
      <div class="initiative">18</div>
    </div>

    <div class="character-card">
      <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Lyralei Luaverde">
      <div class="info">
        <h3>Lyralei Luaverde</h3>
        <div class="hp-bar"><span style="width:45%"></span></div>
        <p>27 / 60</p>
      </div>
      <div class="initiative">15</div>
    </div>

    <div class="character-card">
      <img src="https://i.pinimg.com/736x/87/ce/84/87ce8483cfeecd9c5365fdb75c2ff816.jpg" alt="Orc Guerreiro">
      <div class="info">
        <h3>Orc Guerreiro</h3>
        <div class="hp-bar"><span style="width:20%"></span></div>
        <p>12 / 60</p>
      </div>
      <div class="initiative">12</div>
    </div>

    <div class="character-card">
      <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Pip Dedosligeiros">
      <div class="info">
        <h3>Pip Dedosligeiros</h3>
        <div class="hp-bar"><span style="width:70%"></span></div>
        <p>46 / 50</p>
      </div>
      <div class="initiative">10</div>
    </div>
  </div>

  <!-- Ações rápidas -->
  <div class="quick-actions">
    <button class="btn danger" title="Atacar">⚔️</button>
    <button class="btn defense" title="Defender">🛡️</button>
    <button class="btn item" title="Usar Item">🧪</button>
    <button class="btn magic" title="Magia">🔮</button>
  </div>

  <!-- Alternador de Tema -->
  <div class="theme-toggle">
    <span>🌙</span>
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
    <span>☀️</span>
  </div>

  {{-- Avatar trigger --}}
  <div class="player-avatar" id="playerAvatar" role="button" aria-label="Abrir menu do jogador" tabindex="0">
    <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="João Silva">
    <span class="status-dot"></span>
  </div>

  {{-- Importar Card Avatar com Popup de informações --}}
  @include('includes.CardAvatar')

  {{-- Script (coloque antes do </body> ou no fim do template) --}}
  <script>
    (function() {
      const avatar = document.getElementById('playerAvatar');
      const popup = document.getElementById('playerInfo');
      const closeBtn = document.getElementById('closeInfo');
      const logoutBtn = document.getElementById('logoutBtn');
      const logoutForm = document.getElementById('logoutForm'); // pode ser null se rota não existir
      if (!avatar || !popup) {
        console.warn('playerAvatar ou playerInfo não encontrados.');
        return;
      }
      // Toggle do popup — também seta aria-hidden
      function togglePopup(force) {
        const isActive = popup.classList.contains('active');
        const shouldOpen = (typeof force === 'boolean') ? force : !isActive;
        popup.classList.toggle('active', shouldOpen);
        popup.setAttribute('aria-hidden', !shouldOpen);
        if (shouldOpen) {
          // foco acessível
          closeBtn?.focus();
          document.body.style.overflow = 'hidden';
        } else {
          document.body.style.overflow = '';
        }
      }
      // Abre/fecha ao clicar no avatar
      avatar.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePopup();
      });
      // Permitir abrir com Enter/Space quando em foco
      avatar.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          togglePopup(true);
        }
      });
      // Fecha com o X
      closeBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePopup(false);
      });
      // Fecha clicando fora do popup
      document.addEventListener('click', (e) => {
        if (!popup.contains(e.target) && !avatar.contains(e.target)) {
          togglePopup(false);
        }
      });
      // Fecha com ESC
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') togglePopup(false);
      });
      // Logout: se houver form (rota existe) envia POST; senão, fallback (ex: alert ou redirect manual)
      logoutBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        // Se existir form de logout -> submit (mais seguro para Laravel)
        if (logoutForm) {
          logoutForm.submit();
          return;
        }
        // fallback: aqui não usamos route('logout') para evitar erro; faça redirect manual para sua rota de logout
        // ex: window.location.href = '/logout'; // se sua rota GET existir
        // Por enquanto mostro exemplo:
        togglePopup(false);
        alert('Rota de logout não encontrada. Configure uma rota POST nomeada "logout" em web.php se desejar logout funcional.');
      });
      // Ajustes de z-index
      popup.style.zIndex = 1000;
      avatar.style.zIndex = 1100;
    })();
  </script>

</aside>