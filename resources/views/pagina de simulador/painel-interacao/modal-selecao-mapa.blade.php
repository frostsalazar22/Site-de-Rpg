<section class="map-selector-modal" id="mapSelectorModal" aria-hidden="true" role="dialog" aria-labelledby="mapSelectorTitle">
  <div class="map-selector-backdrop" data-map-selector-close></div>
  <div class="map-selector-tab" role="document">
    <header class="map-selector-header">
      <div>
        <h2 id="mapSelectorTitle">🗺️ Seleção de Mapa</h2>
        <p>Escolha 1 mapa para substituir o mapa atual da arena.</p>
      </div>
      <button class="map-selector-close" data-map-selector-close type="button" aria-label="Fechar seleção de mapa">✕</button>
    </header>

    <nav class="map-selector-sources" aria-label="Origem dos mapas">
      <button class="map-selector-source is-active" type="button" data-map-source="usuario" aria-pressed="true">Usuario</button>
      <button class="map-selector-source" type="button" data-map-source="manual" aria-pressed="false">Manual</button>
    </nav>

    <div class="map-selector-body">
      <div class="map-selector-grid" id="mapSelectorGrid" aria-live="polite"></div>
    </div>

    <footer class="map-selector-footer">
      <div class="map-selector-info" id="mapSelectorInfo">Nenhum mapa selecionado</div>
      <button class="map-selector-confirm-btn" id="mapSelectorConfirm" type="button" disabled>Confirmar Mapa</button>
    </footer>
  </div>
</section>
