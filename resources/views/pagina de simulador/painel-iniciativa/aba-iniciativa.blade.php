<aside class="initiative-panel">
  <div class="panel-content">
    <!-- HEADER -->
    <div class="panel-header">
      <button class="back-btn" title="Voltar">←</button>
      <span class="panel-title">Ordem de Iniciativa</span>
    </div>
    <!-- TOP BAR -->
    <div class="top-bar">
      <button class="nav-btn" id="prevTurn" title="Iniciativa Anterior">←</button>
      <div class="chronometer">
        <button class="play-btn" id="playPause" title="Play/Pause">▶</button>
        <span class="time-display" id="time">00:00</span>
      </div>
      <button class="nav-btn" id="nextTurn" title="Iniciativa Posterior">→</button>
    </div>
    <!-- ENTIDADE ATIVA -->
    <div class="active-entity" id="activeEntity">
      <div class="entity-card">
        <div class="entity-image">
          <img alt="Entidade ativa" id="activeImg" src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" />
        </div>
        <div class="entity-info">
          <div class="entity-header">
            <span class="entity-name" id="activeName">Nenhuma entidade</span>
            <span class="entity-class" id="activeClass">Sem classe</span>
          </div>
          <div class="resource-bar bar-hp">
            <div class="resource-header">
              <span class="resource-label">Vida</span>
              <span class="resource-value" id="hpValue">0 / 0</span>
            </div>
            <div class="bar-track">
              <div class="bar-fill" id="hpFill" style="width: 0%"></div>
            </div>
          </div>
          <div class="resource-bar bar-stamina">
            <div class="resource-header">
              <span class="resource-label">Estamina</span>
              <span class="resource-value" id="staminaValue">0 / 0</span>
            </div>
            <div class="bar-track">
              <div class="bar-fill" id="staminaFill" style="width: 0%"></div>
            </div>
          </div>
          <div class="resource-bar bar-mana" id="manaBar" style="display:none">
            <div class="resource-header">
              <span class="resource-label">Mana</span>
              <span class="resource-value" id="manaValue">0 / 0</span>
            </div>
            <div class="bar-track">
              <div class="bar-fill" id="manaFill" style="width: 0%"></div>
            </div>
          </div>
          <div class="attributes-strip" id="attributesStrip"></div>
          <div class="status-list" id="statusList"></div>
        </div>
      </div>
    </div>
    <!-- ORDEM DE INICIATIVA -->
    <div class="initiative-section">
      <span class="section-label">Ordem do Turno</span>
      <div class="initiative-track" id="initiativeTrack"></div>
    </div>
    <!-- AÇÕES -->
    <div class="actions-section">
      <div class="category-list">
        <button class="category-btn active" data-cat="attack"><span class="cat-emoji">⚔️</span> Ataque</button>
        <button class="category-btn" data-cat="magic"><span class="cat-emoji">✨</span> Magia</button>
        <button class="category-btn" data-cat="defense"><span class="cat-emoji">🛡️</span> Defesa</button>
        <button class="category-btn" data-cat="item"><span class="cat-emoji">🧪</span> Item</button>
      </div>
      <div class="options-panel" id="optionsPanel"></div>
    </div>
    <!-- FOOTER -->
    <div class="panel-footer">
      <!-- Botão de troca de tema -->
      <button class="theme-toggle-btn" id="themeToggleBtn" title="Alternar tema">
        <span class="theme-icon" id="themeIcon">🌙</span>
        <span id="themeLabel">DarkBlue</span>
      </button>

    </div>
  </div>
</aside>