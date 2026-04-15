<!-- ===================================================== -->
<!-- 🎵 ABA DE MÚSICAS — Frost RPG System                   -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/painel%20de%20interacao/aba-music.css') }}">

<div class="tab-content musica-tab" id="aba-musicas">
    <!-- Música Atual -->
    <div class="current-music">
        <audio id="music-audio" preload="none"></audio>
        <div class="cover-frame">
            <img src="https://i.redd.it/vr2tnfgqaeif1.jpeg" class="cover" alt="Capa da Música">
        </div>

        <h2 class="music-title">Nome da Música</h2>
        <p class="music-artist">Artista</p>

        <div class="controls">
            <button class="ctrl-btn" type="button" title="Anterior" aria-label="Anterior">
                ⏮
            </button>
            <button class="ctrl-btn play" type="button" title="Play/Pause" aria-label="Play/Pause">
                ▶
            </button>
            <button class="ctrl-btn" type="button" title="Próxima" aria-label="Próxima">
                ⏭
            </button>
        </div>

        <div class="music-progress" aria-label="Progresso da musica">
            <div class="music-progress__labels">
                <span class="music-progress__current">0:00</span>
                <span class="music-progress__duration">0:00</span>
            </div>
            <div class="music-progress__bar">
                <div class="music-progress__fill" style="width:0%;"></div>
            </div>
            <input class="music-progress__input" type="range" min="0" max="0" step="0.1" value="0" aria-label="Barra de progresso">
        </div>

        <button class="import-btn" id="music-import-btn" type="button">
            📤 Importar Música
        </button>
        <input id="music-import-file" type="file" accept="audio/*" style="display:none;" />
    </div>

    <!-- Lista de Músicas -->
    <div class="music-list">
        <h3 class="list-title">Biblioteca</h3>

        <ul id="music-library">
        </ul>
    </div>
</div>
