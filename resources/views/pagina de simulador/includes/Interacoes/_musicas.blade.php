<!-- ===================================================== -->
<!-- 🎵 ABA DE MÚSICAS — Frost RPG System                   -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-music.css') }}">

<div class="tab-content musica-tab" id="aba-musicas">
    <!-- Música Atual -->
    <div class="current-music">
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

        <button class="import-btn" type="button">
            📤 Importar Música
        </button>
    </div>

    <!-- Lista de Músicas -->
    <div class="music-list">
        <h3 class="list-title">Biblioteca</h3>

        <ul>
            <li>
                <span>
                    <strong>Dragons Rising</strong>
                    <p>Arkanix</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Frozen Flames</strong>
                    <p>Luminor</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Golden Breath</strong>
                    <p>Mythrial</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Storm's Requiem</strong>
                    <p>Celestius</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Shadow Dance</strong>
                    <p>Nocturna</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>
        </ul>
    </div>
</div>
