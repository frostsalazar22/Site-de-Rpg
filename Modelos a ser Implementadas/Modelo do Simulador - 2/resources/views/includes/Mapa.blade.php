<!-- ===================================================== -->
<!-- 🗺️ MAPA ARENA — Frost RPG System                      -->
<!-- ===================================================== -->
<main class="map-panel">

    <!-- Cabeçalho do mapa (configurações rápidas) -->
    <div class="map-header">
        <div class="map-info">
            <span class="map-label">🔍 Zoom:</span>
            <span class="map-value">100%</span>
        </div>
        <div class="map-info">
            <span class="map-label">📏 Grid:</span>
            <span class="map-value">30px</span>
        </div>
        <div class="map-controls">
            <button class="map-btn">＋</button>
            <button class="map-btn">－</button>
            <button class="map-btn">🎯 Centralizar</button>
        </div>
    </div>

    <!-- Área do mapa -->
    <div class="map-area">
        <img src="https://i.pinimg.com/736x/f0/f9/b1/f0f9b1102da85b5f4a82b4c109d6ecec.jpg" alt="Mapa de RPG">

        <!-- Importa o arquivo de totens -->
        @include('includes.Totens.Totens')
    </div>

    <!-- Legenda de status flutuante -->
    <div class="status-legend floating">
        <h4>🧩 Legenda de Status</h4>
        <ul>
            <li><span class="status red"></span>🔥 Queimando</li>
            <li><span class="status green"></span>☠️ Envenenado</li>
            <li><span class="status yellow"></span>✨ Concentração</li>
            <li><span class="status gray"></span>👻 Invisível</li>
        </ul>
    </div>

</main>
