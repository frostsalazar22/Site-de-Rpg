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
    <div class="character-card active">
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

  {{-- Popup de informações --}}
  <div class="player-info" id="playerInfo" role="dialog" aria-hidden="true" aria-labelledby="playerName">
    <div class="info-header">
      <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="João Silva">
      <div>
        <h3 id="playerName">João Silva</h3>
        <p><span class="online-dot" aria-hidden="true"></span> Online • Jogador</p>
      </div>

      <button class="close-info" id="closeInfo" aria-label="Fechar">✖</button>
    </div>

    <div class="info-body">
      <p><strong>Personagem:</strong> Aragorn - Guerreiro Nível 5</p>

      <div class="stats-summary">
        <div class="stat hp"><strong>HP</strong><span>85/100</span></div>
        <div class="stat ca"><strong>CA</strong><span>18</span></div>
        <div class="stat nivel"><strong>Nível</strong><span>5</span></div>
      </div>

      <div class="attributes">
        <div><strong>STR</strong><span>16 (+3)</span></div>
        <div><strong>DEX</strong><span>13 (+1)</span></div>
        <div><strong>CON</strong><span>14 (+2)</span></div>
        <div><strong>INT</strong><span>12 (+1)</span></div>
        <div><strong>WIS</strong><span>15 (+2)</span></div>
        <div><strong>CHA</strong><span>10 (0)</span></div>
      </div>

      <div class="info-actions">
        {{-- Link para a rota 'ficha' (certifique-se que exista -> name("ficha")) --}}
        <a href="{{ route('ficha') }}" class="perfil-btn" id="openFicha">👤 Ficha</a>

        {{-- Logout seguro: só usa route('logout') se existir (evita exceção) --}}
        @if(Route::has('logout'))
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
          @csrf
        </form>
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @else
        {{-- fallback: rota logout não definida --}}
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @endif
      </div>
    </div>
  </div>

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

  {{-- CSS necessário resumido (garanta que seu CSS atual tenha algo parecido) --}}
  <style>
    .player-info {
      display: none;
      /* ou use opacity/visibility */
    }

    .player-info.active {
      display: block;
    }
  </style>

</aside>