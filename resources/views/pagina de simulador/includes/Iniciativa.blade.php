<aside class="painel-Iniciativa initiative-panel">

  <!-- 🔙 Botão de Voltar -->
  <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Iniciativa.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/components/user-avatar-card.css') }}">

  <div class="initiative-header">
    <a href="{{ route('modosimulador') }}" class="back-btn" title="Voltar" style="display: flex; align-items: center; justify-content: center; text-decoration: none;">
      <i class="fa-solid fa-arrow-left"></i>
    </a>
  </div>

  <h2>Ordem de Iniciativa</h2>

  <!-- ================= TOP BAR ================= -->
  <div class="panel-top">
    <button class="btn-icon" aria-label="Voltar">←</button>

    <div class="chronometer">
      <button class="btn-icon" id="playPause">▶</button>
      <span id="time">00:00</span>
    </div>

    <button class="btn-icon" aria-label="Avançar">→</button>
  </div>

  <!-- ================= ENTIDADE ATIVA ================= -->
  <div class="active-entity" aria-label="Entidade ativa">
    <div class="entity-card">

      <!-- IMAGEM PRINCIPAL -->
      <div class="entity-image">
        <img src="https://i.pinimg.com/736x/e0/e5/26/e0e5268c4ba0777cb81875e8325dca9c.jpg" alt="Frost">
      </div>

      <!-- INFORMAÇÕES -->
      <div class="entity-info">

        <!-- NOME -->
        <div class="entity-name-box">
          <span class="entity-name">Frost</span>
        </div>

        <!-- VIDA -->
        <div class="bar-group">
          <span class="bar-label">Vida</span>
          <div class="bar life">
            <div class="fill" style="width: 80%"></div>
          </div>
        </div>

        <!-- ESTAMINA -->
        <div class="bar-group">
          <span class="bar-label">Estamina</span>
          <div class="bar stamina">
            <div class="fill" style="width: 55%"></div>
          </div>
        </div>

        <!-- STATUS / EFEITOS -->
        <div class="status-container">
          <span class="status freeze" data-desc="O jogador está congelado. Não pode agir e sofre redução de velocidade por 2 turnos.">
            ❄ Congelado
          </span>

          <span class="status buff" data-desc="A defesa do jogador está aumentada em 20% por 3 turnos.">
            🛡 Defesa ↑
          </span>
        </div>

      </div>
    </div>
  </div>

  <!-- ================= ORDEM DE INICIATIVA ================= -->
  <div class="initiative" aria-label="Ordem de iniciativa">
    <div class="initiative-track">

      <div class="init-icon active" data-entity="frost" title="Frost">
        <img src="https://i.pinimg.com/736x/e0/e5/26/e0e5268c4ba0777cb81875e8325dca9c.jpg" alt="Frost">
      </div>

      <div class="init-icon" data-entity="henrique" title="Henrique">
        <img src="https://i.pinimg.com/736x/f3/87/73/f38773d79af3886e8322b9bf3c317a6d.jpg" alt="Henrique">
      </div>

      <div class="init-icon" data-entity="dragao" title="Dragão de Fogo">
        <img src="https://i.pinimg.com/736x/35/ed/2f/35ed2f5b09fcf9696bad5a888011ff3c.jpg" alt="Dragão de Fogo">
      </div>

      <div class="init-icon" data-entity="orc" title="Orc de Guerra">
        <img src="https://i.pinimg.com/736x/22/86/a1/2286a1c89eede57333538376274c96c0.jpg" alt="Orc de Guerra">
      </div>

    </div>
  </div>

  <!-- ================= AÇÕES ================= -->
  <div class="action-container">

    <!-- CATEGORIAS -->
    <div class="actions-vertical" aria-label="Categorias de ação">
      <button class="category-btn" data-category="attack">Ataque 🔥</button>
      <button class="category-btn" data-category="magic">Magia ✨</button>
      <button class="category-btn" data-category="defense">Defesa 🛡</button>
      <button class="category-btn" data-category="item">Item 🧪</button>
    </div>

    <!-- OPÇÕES -->
    <div id="options-panel" class="options-list-panel" aria-label="Ações disponíveis">
      <!-- JS injeta aqui -->
    </div>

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
  @php
    $user = session('user');
    $userName = $user['name'] ?? 'Usuário';
    $userAvatar = $user['avatar'] ?? 'https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg';
  @endphp
  
  <div class="player-avatar" id="playerAvatar" role="button" aria-label="Abrir menu do jogador" tabindex="0">
    <img src="{{ $userAvatar }}" alt="{{ $userName }}">
    <span class="status-dot"></span>
  </div>

  {{-- Importar Card Avatar com Popup de informações --}}
  @include('pagina de simulador.includes.CardAvatar')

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
{{-- Scripts --}}
<script src="{{ asset('js/pagina%20de%20simulador/iniciativa.js') }}"></script>
