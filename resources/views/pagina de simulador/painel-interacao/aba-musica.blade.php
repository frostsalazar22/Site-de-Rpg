
<div class="panel-section" id="content-musica" style="display:none">

  <!-- ABA DE MÚSICA -->

  <div class="music-tab" id="aba-musicas">
    <div class="music-player-app" id="music-player-app">
      <audio id="music-audio" preload="metadata"></audio>

      <!-- Seleções / playlists -->
      <div class="music-playlist-bar">
        <div class="music-playlist-select-wrap">
          <select id="music-playlist-select" aria-label="Seleção de músicas"></select>
          <span class="music-select-arrow" aria-hidden="true">▼</span>
        </div>

        <button class="music-icon-btn" id="music-btn-new-playlist" type="button" title="Criar seleção" aria-label="Criar seleção">
          <span aria-hidden="true">＋</span>
        </button>

        <button class="music-icon-btn music-danger-btn" id="music-btn-del-playlist" type="button" title="Excluir seleção" aria-label="Excluir seleção">
          <span aria-hidden="true">🗑</span>
        </button>
      </div>

      <!-- Música atual -->
      <section class="music-album-section" aria-label="Música atual">
        <div class="music-album-art" id="music-album-art" aria-hidden="true">
          <span class="music-album-note">♫</span>
          <span class="music-playing-indicator" id="music-playing-indicator"></span>
        </div>

        <h2 class="music-track-title" id="music-track-title">Nenhuma Música</h2>
        <p class="music-track-artist" id="music-track-artist">Selecione uma faixa</p>
      </section>

      <!-- Progresso -->
      <section class="music-progress-section" aria-label="Progresso da música">
        <div class="music-time-labels">
          <span id="music-current-time">0:00</span>
          <span id="music-duration">0:00</span>
        </div>

        <div class="music-progress-container" id="music-progress-container" role="slider" aria-label="Progresso" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" tabindex="0">
          <div class="music-progress-bar" id="music-progress-bar">
            <div class="music-progress-thumb"></div>
          </div>
        </div>
      </section>

      <!-- Controles principais -->
      <div class="music-controls">
        <button class="music-ctrl-btn" id="music-btn-prev" type="button" title="Anterior" aria-label="Faixa anterior">⏮</button>
        <button class="music-play-btn" id="music-btn-play" type="button" title="Play/Pause" aria-label="Reproduzir">▶</button>
        <button class="music-ctrl-btn" id="music-btn-next" type="button" title="Próxima" aria-label="Próxima faixa">⏭</button>
      </div>

      <!-- Volume + importação -->
      <div class="music-bottom-bar">
        <span class="music-volume-icon" id="music-volume-icon" aria-hidden="true">🔊</span>
        <input
          type="range"
          class="music-volume-slider"
          id="music-volume-slider"
          min="0"
          max="1"
          step="0.01"
          value="0.8"
          aria-label="Volume"
        >

        <button class="music-import-btn" id="music-btn-import" type="button">
          <span aria-hidden="true">📤</span>
          <span>Importar</span>
        </button>
      </div>

      <input type="file" id="music-file-input" accept="audio/*" multiple hidden>

      <!-- Biblioteca da seleção atual -->
      <section class="music-library-section">
        <div class="music-library-header">
          <h3 class="music-library-title">Biblioteca</h3>
          <span class="music-library-count" id="music-playlist-count">0 faixas</span>
        </div>

        <div class="music-library" id="music-library">
          <div class="music-empty-state">Importe músicas para esta seleção.</div>
        </div>
      </section>
    </div>

    <!-- Modal de criação de seleção -->
    <div class="music-modal-overlay" id="music-modal-overlay" aria-hidden="true">
      <div class="music-modal-box" role="dialog" aria-modal="true" aria-labelledby="music-modal-title">
        <h3 class="music-modal-title" id="music-modal-title">Nova Seleção</h3>
        <input type="text" class="music-modal-input" id="music-new-playlist-name" maxlength="50" placeholder="Nome da seleção...">

        <div class="music-modal-actions">
          <button class="music-modal-btn music-modal-cancel" id="music-btn-cancel-modal" type="button">Cancelar</button>
          <button class="music-modal-btn music-modal-confirm" id="music-btn-confirm-modal" type="button">Criar</button>
        </div>
      </div>
    </div>
  </div>
</div>
