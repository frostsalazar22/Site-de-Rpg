<!-- ===================================================== -->
<!-- 🗺️ ABA DE MAPAS — Frost RPG System -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/painel%20de%20interacao/aba-mapa.css') }}">

<div class="tab-content mapas-tab" id="aba-mapas">
  <div class="mapas-container">

    <!-- Cabeçalho -->
    <div class="mapas-header">
      <h2><i class="fa-solid fa-draw-polygon"></i> Controles do Mapa</h2>
      <button class="import-map-btn" title="Importar novo mapa" type="button" data-action="open-map-selector">
        <i class="fa-solid fa-upload"></i> Importar
      </button>
    </div>

    <!-- Alternador de seções -->
    <div class="mapas-tabs">
      <button class="mapas-tab-btn active" data-target="controles">Controles</button>
      <button class="mapas-tab-btn" data-target="configuracoes">Configurações</button>
      <button class="mapas-tab-btn" data-target="totems">Totems</button>
    </div>

    <!-- ==================== SEÇÃO CONTROLES ==================== -->
    <div class="mapas-section active" id="mapas-controles">

      <!-- Mapa Atual -->
      <div class="map-section-card">
        <h3><span>Mapa Atual</span></h3>
        <div class="map-section-card-content">
          <div class="map-current">
            <img id="map-current-preview" src="{{ asset('images/map.jpg') }}" alt="Mapa Atual">
            <div>
              <strong id="map-current-name">Mapa Principal</strong>
              <p id="map-current-meta">Carregando dimensões...</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Camadas -->
      <div class="map-section-card">
        <h3><span>Camadas</span></h3>
        <div class="map-section-card-content">
          <ul class="map-layers">
            <li><span><i class="fa-solid fa-layer-group"></i> Terreno Base</span> <input type="checkbox" checked data-control="layer-terrain"></li>
            <li><span><i class="fa-solid fa-box"></i> Objetos</span> <input type="checkbox" checked data-control="layer-objects"></li>
            <li><span><i class="fa-solid fa-cloud"></i> Névoa de Guerra</span> <input type="checkbox" data-control="layer-fog"></li>
            <li><span><i class="fa-solid fa-border-all"></i> Grid</span> <input type="checkbox" checked data-control="layer-grid"></li>
            <li><span><i class="fa-solid fa-user-group"></i> Tokens</span> <input type="checkbox" checked data-control="layer-tokens"></li>
          </ul>
        </div>
      </div>

      <!-- Iluminação -->
      <div class="map-section-card">
        <h3><span>Iluminação</span></h3>
        <div class="map-section-card-content">
          <ul class="map-lights">
            <li><span><i class="fa-solid fa-sun"></i> Luz do Dia</span> <input type="checkbox" checked data-control="light-day"></li>
            <li><span><i class="fa-solid fa-fire"></i> Tocha</span> <input type="checkbox" data-control="light-torch"></li>
            <li><span><i class="fa-solid fa-moon"></i> Escuridão</span> <input type="checkbox" data-control="light-dark"></li>
            <li><span><i class="fa-solid fa-lightbulb"></i> Luz de Vela</span> <input type="checkbox" data-control="light-candle"></li>
          </ul>
        </div>
      </div>

      <!-- Ferramentas -->
      <div class="map-section-card">
        <h3><span>Ferramentas</span></h3>
        <div class="map-section-card-content">
          <div class="tools-grid">
            <button type="button" class="active" data-tool="select"><i class="fa-solid fa-arrow-pointer"></i> Selecionar</button>
            <button type="button" data-tool="draw"><i class="fa-solid fa-pen"></i> Desenhar</button>
            <button type="button" data-tool="erase"><i class="fa-solid fa-eraser"></i> Apagar</button>
            <button type="button" data-tool="measure"><i class="fa-solid fa-ruler"></i> Medir</button>
            <button type="button" data-tool="add-token"><i class="fa-solid fa-user-plus"></i> Add Token</button>
            <button type="button" data-tool="fog"><i class="fa-solid fa-cloud-moon"></i> Névoa</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO CONFIGURAÇÕES ==================== -->
    <div class="mapas-section" id="mapas-configuracoes">

      <!-- Interface -->
      <div class="map-section-card">
        <h3><span>Interface</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho do Grid:</label>
          <select data-control="grid-size">
            <option value="20">20px</option>
            <option value="30">30px</option>
            <option value="40">40px</option>
            <option value="50" selected>50px</option>
          </select>

          <label>Cor do Grid:</label>
          <div class="color-options">
            <span class="color-swatch blue" title="Azul" data-grid-color="rgba(56, 189, 248, 0.45)"></span>
            <span class="color-swatch gray" title="Cinza" data-grid-color="rgba(100, 116, 139, 0.45)"></span>
            <span class="color-swatch white" title="Branco" data-grid-color="rgba(226, 232, 240, 0.45)"></span>
          </div>

          <label>Zoom:</label>
          <div class="zoom-controls">
            <button class="zoom-btn" type="button" data-action="zoom-out">−</button>
            <span data-state="zoom">100%</span>
            <button class="zoom-btn" type="button" data-action="zoom-in">+</button>
          </div>
        </div>
      </div>

      <!-- Sessão -->
      <div class="map-section-card">
        <h3><span>Sessão</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Som Ambiente</span> <input type="checkbox" checked data-control="session-ambient-sound"></li>
            <li><span>Rolagens Automáticas</span> <input type="checkbox" data-control="session-auto-roll"></li>
            <li><span>Notificações</span> <input type="checkbox" checked data-control="session-notifications"></li>
            <li><span>Snap to Grid</span> <input type="checkbox" checked data-control="session-snap-grid"></li>
            <li><span>Mostrar Coordenadas</span> <input type="checkbox" data-control="session-show-coords"></li>
          </ul>
        </div>
      </div>

      <!-- Visibilidade -->
      <div class="map-section-card">
        <h3><span>Visibilidade</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Visão dos Jogadores</span> <input type="checkbox" checked data-control="visibility-player"></li>
            <li><span>Linha de Visão</span> <input type="checkbox" data-control="visibility-los"></li>
            <li><span>Alcance de Movimento</span> <input type="checkbox" checked data-control="visibility-range"></li>
          </ul>
        </div>
      </div>

      <!-- Dados -->
      <div class="map-section-card">
        <h3><span>Dados</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Animação de Rolagem</span> <input type="checkbox" checked data-control="dice-animation"></li>
            <li><span>Som dos Dados</span> <input type="checkbox" checked data-control="dice-sound"></li>
            <li><span>Rolagens Públicas</span> <input type="checkbox" checked data-control="dice-public"></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO TOTEMS (NOVO) ==================== -->
    <div class="mapas-section" id="mapas-totems">

      <!-- Formato dos Totems -->
      <div class="map-section-card">
        <h3><span>Formato</span></h3>
        <div class="map-section-card-content">
          <label>Estilo:</label>
          <select data-control="totem-shape">
            <option value="circle" selected>Circular</option>
            <option value="square">Quadrado</option>
            <option value="hex">Hexágono</option>
            <option value="star">Estrela</option>
          </select>

          <label>Borda:</label>
          <select data-control="totem-border-style">
            <option value="double" selected>Dupla Anel</option>
            <option value="simple">Simples</option>
            <option value="none">Sem Borda</option>
            <option value="neon">Neon</option>
          </select>
        </div>
      </div>

      <!-- Tamanho dos Totems -->
      <div class="map-section-card">
        <h3><span>Tamanho</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho dos Totems:</label>
          <select data-control="totem-size">
            <option value="0.75">Pequeno (80px)</option>
            <option value="1" selected>Médio (140px)</option>
            <option value="1.2">Grande (180px)</option>
            <option value="1.45">Gigante (220px)</option>
          </select>

          <ul style="margin-top: 12px;">
            <li><span>Redimensionar Automaticamente</span> <input type="checkbox" checked data-control="totem-auto-resize"></li>
            <li><span>Escalar com Zoom</span> <input type="checkbox" checked data-control="totem-scale-with-zoom"></li>
          </ul>
        </div>
      </div>

      <!-- Cores dos Totems -->
      <div class="map-section-card">
        <h3><span>Cores</span></h3>
        <div class="map-section-card-content">
          <label>Jogadores:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #10b981;" title="Verde" data-totem-color="player:#10b981"></span>
            <span class="color-swatch" style="background: #3b82f6;" title="Azul" data-totem-color="player:#3b82f6"></span>
            <span class="color-swatch" style="background: #8b5cf6;" title="Roxo" data-totem-color="player:#8b5cf6"></span>
            <span class="color-swatch" style="background: #f59e0b;" title="Laranja" data-totem-color="player:#f59e0b"></span>
          </div>

          <label style="margin-top: 12px;">Inimigos:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #ef4444;" title="Vermelho" data-totem-color="enemy:#ef4444"></span>
            <span class="color-swatch" style="background: #dc2626;" title="Vermelho Escuro" data-totem-color="enemy:#dc2626"></span>
            <span class="color-swatch" style="background: #7f1d1d;" title="Vinho" data-totem-color="enemy:#7f1d1d"></span>
          </div>

          <label style="margin-top: 12px;">Neutros:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #64748b;" title="Cinza" data-totem-color="neutral:#64748b"></span>
            <span class="color-swatch" style="background: #78716c;" title="Bege" data-totem-color="neutral:#78716c"></span>
            <span class="color-swatch" style="background: #e2e8f0;" title="Claro" data-totem-color="neutral:#e2e8f0"></span>
          </div>
        </div>
      </div>

      <!-- Efeitos dos Totems -->
      <div class="map-section-card">
        <h3><span>Efeitos</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Glow/Brilho</span> <input type="checkbox" checked data-control="totem-effect-glow"></li>
            <li><span>Sombra Dinâmica</span> <input type="checkbox" checked data-control="totem-effect-shadow"></li>
            <li><span>Animação ao Ativo</span> <input type="checkbox" checked data-control="totem-effect-active-anim"></li>
            <li><span>Mostrar Nível</span> <input type="checkbox" checked data-control="totem-effect-show-level"></li>
            <li><span>Indicador de HP</span> <input type="checkbox" checked data-control="totem-effect-show-hp"></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="mapas-footer">
      <span><i class="fa-solid fa-circle-check"></i> Mapa Carregado</span>
      <span data-state="grid">Grid: 50px</span>
      <span data-state="zoom-footer">Zoom: 100%</span>
    </div>

    @include('pagina de simulador.painel de mapa.selectMap')

  </div>
</div>
