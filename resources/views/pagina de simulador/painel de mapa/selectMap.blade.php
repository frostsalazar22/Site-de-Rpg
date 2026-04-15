<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-SelectMap.css') }}">

<div class="map-selector-overlay" id="mapSelectorOverlay" hidden>
    <aside class="subpainel-mapas" id="subpainelMapas" role="dialog" aria-modal="true" aria-label="Selecionar mapa">

        <div class="map-selector-container">

            <div class="map-selector-header">
                <h1 class="titulo">Painel de Mapas</h1>
                <button type="button" class="map-selector-close" data-action="close-map-selector" aria-label="Fechar painel">✕</button>
            </div>

            <div class="tabs-content">

                <div class="map-tab-section active" id="biblioteca" data-tab-content>
                    @forelse(($mapasBiblioteca ?? []) as $mapa)
                        <div class="card" data-name="{{ $mapa['name'] }}" data-origin="biblioteca" data-map-src="{{ $mapa['src'] }}">
                            <img src="{{ $mapa['thumb'] }}" alt="{{ $mapa['name'] }}">
                            <div class="card-content">
                                <h2>{{ $mapa['name'] }}</h2>
                                <p>{{ $mapa['description'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="card card-empty" aria-disabled="true">
                            <div class="card-content">
                                <h2>Sem mapas</h2>
                                <p>Nenhum cenário com imagem foi encontrado na sua biblioteca.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="map-tab-section" id="manual" data-tab-content>
                    @forelse(($mapasManual ?? []) as $mapa)
                        <div class="card" data-name="{{ $mapa['name'] }}" data-origin="manual" data-map-src="{{ $mapa['src'] }}">
                            <img src="{{ $mapa['thumb'] }}" alt="{{ $mapa['name'] }}">
                            <div class="card-content">
                                <h2>{{ $mapa['name'] }}</h2>
                                <p>{{ $mapa['description'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="card card-empty" aria-disabled="true">
                            <div class="card-content">
                                <h2>Sem mapas</h2>
                                <p>Nenhum mapa local foi encontrado na pasta pública de imagens.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>

            <div class="apply-area">
                <button id="applyBtn" type="button">Selecionar Mapa</button>
            </div>

            <div class="tab-selector">
                <button type="button" class="active-btn" data-tab-target="biblioteca" id="btn-biblioteca">Biblioteca</button>
                <button type="button" data-tab-target="manual" id="btn-manual">Manual</button>
            </div>

        </div>

    </aside>
</div>

<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20mapa/mapa/selectMap.js') }}"></script>
