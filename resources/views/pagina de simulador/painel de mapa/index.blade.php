<div class="painel-mapa">
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Mapa.css') }}">
    
    <div class="map-area" id="map-area">

        <div class="vtt" style="--cell-size: {{ $gridSize ?? 50 }}px;">
            <div class="map">

                <!-- MAPA -->
                <img
                    src="{{ asset('images/map.jpg') }}"
                    id="map-image"
                    class="map-image"
                    alt="Mapa"
                    draggable="false"
                >

                <!-- LUZ / EFEITOS -->
                <div class="lighting-overlay" id="lightingOverlay" aria-hidden="true"></div>

                <!-- GRID -->
                <div class="grid" aria-hidden="true"></div>

                <!-- CAMADAS DE FERRAMENTAS -->
                <canvas class="paint-layer" id="paintLayer" aria-hidden="true"></canvas>
                <canvas class="fog-layer" id="fogLayer" aria-hidden="true"></canvas>
                <canvas class="measure-layer" id="measureLayer" aria-hidden="true"></canvas>

                <!-- DESTAQUE -->
                <div class="cell-highlight" aria-hidden="true"></div>

                <!-- HUD -->
                <div class="coords-hud" id="coordsHud" hidden>(1, 1)</div>
                <div class="range-indicator" id="rangeIndicator" aria-hidden="true"></div>

                <!-- TOTENS -->
                @include('pagina de simulador.Totens.Totens')

                {{-- TIMELINE --}}
                @include('pagina de simulador.painel de mapa._timeline')

            </div>
        </div>

    </div>
</div>
