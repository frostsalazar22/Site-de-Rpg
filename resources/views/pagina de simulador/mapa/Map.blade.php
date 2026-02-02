<div class="painel-mapa">
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Mapa.css') }}">
    
    <div class="map-area" id="map-area">

        <div class="vtt" style="--cell-size: {{ $gridSize ?? 50 }}px;">
            <div class="map">

                <!-- MAPA -->
                <img
                    src="{{ asset('images/map.jpg') }}"
                    class="map-image"
                    alt="Mapa"
                    draggable="false"
                >

                <!-- GRID -->
                <div class="grid" aria-hidden="true"></div>

                <!-- DESTAQUE -->
                <div class="cell-highlight" aria-hidden="true"></div>

                <!-- TOTENS -->
                @include('pagina de simulador.includes.Totens.Totens')

                {{-- TIMELINE --}}
                @include('pagina de simulador.includes.mapa._timeline')

            </div>
        </div>

    </div>
</div>
