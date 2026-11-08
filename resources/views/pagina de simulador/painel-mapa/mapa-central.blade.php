<main class="map-area">
  <div class="vtt" id="vttRoot">
    <div class="map" id="battleMap" aria-label="Mapa de batalha">
      <img id="map-image" alt="Mapa escolhido pelo mestre" hidden>
      <div id="mapObjectsLayer" class="map-objects-layer" aria-label="Objetos do mapa"></div>
      <div class="grid"></div>
      <div id="rangeIndicator"></div>
      <div id="lightingOverlay" class="is-day"></div>
      <canvas id="paintLayer"></canvas>
      <canvas id="fogLayer"></canvas>
      <canvas id="measureLayer"></canvas>
      <div id="coordsHud" hidden></div>

    </div>
  </div>

  <!-- =============================== -->
  <!-- ⏳ REGISTRO TEMPORAL DE AÇÕES   -->
  <!-- Fica fora do mapa, mas dentro da área central da arena. -->
  <!-- =============================== -->
  <div class="timeline-dock" id="timelineDock">
    <button class="timeline-toggle" id="timelineToggle" type="button" title="Registro Temporal" aria-controls="timelinePanel" aria-expanded="false">
      <span class="timeline-toggle-icon">⏳</span>
      <span class="timeline-toggle-text">Registro Temporal</span>
    </button>
  
    <aside class="timeline-panel" id="timelinePanel" aria-hidden="true">
      <header class="timeline-header">
        <span>⏳ Registro Temporal</span>
        <button id="timelineClose" type="button" aria-label="Fechar Registro Temporal">✕</button>
      </header>
  
      <div class="timeline-content" id="timelineContent">
        <div class="timeline-empty">Nenhuma ação registrada ainda.</div>
      </div>
    </aside>
  </div>
</main>
