<!-- ===================================================== -->
<!-- 🎵 ABA DE MÚSICAS — Frost RPG System                   -->
<!-- ===================================================== -->
<div class="tab-content musica-tab" id="aba-musicas">

    <!-- ========================= -->
    <!-- 🎧 PLAYER PRINCIPAL        -->
    <!-- ========================= -->
    <div class="music-player">

        <!-- Capa da música -->
        <div class="music-cover">
            <img id="cover"
                src="https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg"
                alt="Capa da música">
        </div>

        <!-- Informações da faixa -->
        <div class="music-info">
            <h3 id="music-title">
                <i class="fa-solid fa-music"></i> Trilha da Taverna Antiga
            </h3>
            <p id="music-artist">
                <i class="fa-solid fa-user"></i> Compositor: Desconhecido
            </p>
        </div>

        <!-- Controles de reprodução -->
        <div class="music-controls">
            <button id="prev-btn" class="control-btn" title="Música anterior">
                <x-iconpark-back-o class="icon" />
            </button>

            <button id="play-btn" class="control-btn play" title="Reproduzir / Pausar">
                <x-iconpark-play-o class="icon" id="play-icon" />
            </button>

            <button id="pause-btn" class="control-btn pause hidden" title="Pausar música">
                <x-iconpark-pause-o class="icon" id="pause-icon" />
            </button>

            <button id="next-btn" class="control-btn" title="Próxima música">
                <x-iconpark-next-o class="icon" />
            </button>
        </div>
    </div>


    <!-- ========================= -->
    <!-- 📜 LISTA DE MÚSICAS        -->
    <!-- ========================= -->
    <div class="music-list">

        <!-- Cabeçalho da lista -->
        <div class="list-header">
            <h4><x-iconpark-musiclist-o class="icon" /> Lista de Músicas</h4>
            <button id="add-music" class="add-btn" title="Adicionar nova música">
                <x-iconpark-add-o class="icon" />
            </button>
        </div>

        <!-- Itens da lista -->
        <ul id="music-items">
            <li class="music-item active">
                <img src="https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg" alt="Capa">
                <span><i class="fa-solid fa-headphones"></i> Trilha da Taverna Antiga</span>
            </li>
            <li class="music-item">
                <img src="https://i.pinimg.com/736x/7b/f5/4a/7bf54affb0386e44cea30b2c83cca649.jpg" alt="Capa">
                <span><i class="fa-solid fa-drum"></i> Batalha nas Montanhas</span>
            </li>
            <li class="music-item">
                <img src="https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg" alt="Capa">
                <span><i class="fa-solid fa-wand-magic-sparkles"></i> Canção dos Espíritos</span>
            </li>
        </ul>
    </div>

</div>
