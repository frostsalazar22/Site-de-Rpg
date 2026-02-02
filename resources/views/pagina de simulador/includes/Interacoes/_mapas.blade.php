<!-- ===================================================== -->
<!-- 🗺️ ABA DE MAPAS — Frost RPG System -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-mapa.css') }}">

<div class="tab-content mapas-tab" id="aba-mapas">
  <div class="mapas-container">

    <!-- Cabeçalho -->
    <div class="mapas-header">
      <h2><i class="fa-solid fa-draw-polygon"></i> Controles do Mapa</h2>
      <button class="import-map-btn" title="Importar novo mapa">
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
            <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Mapa Atual">
            <div>
              <strong>Câmara Antiga</strong>
              <p>1200x800 • Grid 30px</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Camadas -->
      <div class="map-section-card">
        <h3><span>Camadas</span></h3>
        <div class="map-section-card-content">
          <ul class="map-layers">
            <li><span><i class="fa-solid fa-layer-group"></i> Terreno Base</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-box"></i> Objetos</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-cloud"></i> Névoa de Guerra</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-border-all"></i> Grid</span> <input type="checkbox" checked data-control="grid-toggle" onchange="window.toggleMapGrid && window.toggleMapGrid()"></li>
            <li><span><i class="fa-solid fa-user-group"></i> Tokens</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Iluminação -->
      <div class="map-section-card">
        <h3><span>Iluminação</span></h3>
        <div class="map-section-card-content">
          <ul class="map-lights">
            <li><span><i class="fa-solid fa-sun"></i> Luz do Dia</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-fire"></i> Tocha</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-moon"></i> Escuridão</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-lightbulb"></i> Luz de Vela</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>

      <!-- Ferramentas -->
      <div class="map-section-card">
        <h3><span>Ferramentas</span></h3>
        <div class="map-section-card-content">
          <div class="tools-grid">
            <button><i class="fa-solid fa-arrow-pointer"></i> Selecionar</button>
            <button><i class="fa-solid fa-pen"></i> Desenhar</button>
            <button><i class="fa-solid fa-eraser"></i> Apagar</button>
            <button><i class="fa-solid fa-ruler"></i> Medir</button>
            <button><i class="fa-solid fa-user-plus"></i> Add Token</button>
            <button><i class="fa-solid fa-cloud-moon"></i> Névoa</button>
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
          <select>
            <option>20px</option>
            <option selected>30px</option>
            <option>40px</option>
          </select>

          <label>Cor do Grid:</label>
          <div class="color-options">
            <span class="color-swatch blue" title="Azul"></span>
            <span class="color-swatch gray" title="Cinza"></span>
            <span class="color-swatch white" title="Branco"></span>
          </div>

          <label>Zoom:</label>
          <div class="zoom-controls">
            <button class="zoom-btn">−</button>
            <span>100%</span>
            <button class="zoom-btn">+</button>
          </div>
        </div>
      </div>

      <!-- Sessão -->
      <div class="map-section-card">
        <h3><span>Sessão</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Som Ambiente</span> <input type="checkbox" checked></li>
            <li><span>Rolagens Automáticas</span> <input type="checkbox"></li>
            <li><span>Notificações</span> <input type="checkbox" checked></li>
            <li><span>Snap to Grid</span> <input type="checkbox"></li>
            <li><span>Mostrar Coordenadas</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>

      <!-- Visibilidade -->
      <div class="map-section-card">
        <h3><span>Visibilidade</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Visão dos Jogadores</span> <input type="checkbox" checked></li>
            <li><span>Linha de Visão</span> <input type="checkbox"></li>
            <li><span>Alcance de Movimento</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Dados -->
      <div class="map-section-card">
        <h3><span>Dados</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Animação de Rolagem</span> <input type="checkbox"></li>
            <li><span>Som dos Dados</span> <input type="checkbox" checked></li>
            <li><span>Rolagens Públicas</span> <input type="checkbox"></li>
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
          <select>
            <option selected>Circular</option>
            <option>Quadrado</option>
            <option>Hexágono</option>
            <option>Estrela</option>
          </select>

          <label>Borda:</label>
          <select>
            <option selected>Dupla Anel</option>
            <option>Simples</option>
            <option>Sem Borda</option>
            <option>Neon</option>
          </select>
        </div>
      </div>

      <!-- Tamanho dos Totems -->
      <div class="map-section-card">
        <h3><span>Tamanho</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho dos Totems:</label>
          <select>
            <option>Pequeno (80px)</option>
            <option selected>Médio (140px)</option>
            <option>Grande (180px)</option>
            <option>Gigante (220px)</option>
          </select>

          <ul style="margin-top: 12px;">
            <li><span>Redimensionar Automaticamente</span> <input type="checkbox" checked></li>
            <li><span>Escalar com Zoom</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Cores dos Totems -->
      <div class="map-section-card">
        <h3><span>Cores</span></h3>
        <div class="map-section-card-content">
          <label>Jogadores:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #10b981;" title="Verde"></span>
            <span class="color-swatch" style="background: #3b82f6;" title="Azul"></span>
            <span class="color-swatch" style="background: #8b5cf6;" title="Roxo"></span>
            <span class="color-swatch" style="background: #f59e0b;" title="Laranja"></span>
          </div>

          <label style="margin-top: 12px;">Inimigos:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #ef4444;" title="Vermelho"></span>
            <span class="color-swatch" style="background: #dc2626;" title="Vermelho Escuro"></span>
            <span class="color-swatch" style="background: #7f1d1d;" title="Vinho"></span>
          </div>

          <label style="margin-top: 12px;">Neutros:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #64748b;" title="Cinza"></span>
            <span class="color-swatch" style="background: #78716c;" title="Bege"></span>
            <span class="color-swatch" style="background: #e2e8f0;" title="Claro"></span>
          </div>
        </div>
      </div>

      <!-- Efeitos dos Totems -->
      <div class="map-section-card">
        <h3><span>Efeitos</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Glow/Brilho</span> <input type="checkbox" checked></li>
            <li><span>Sombra Dinâmica</span> <input type="checkbox" checked></li>
            <li><span>Animação ao Ativo</span> <input type="checkbox" checked></li>
            <li><span>Mostrar Nível</span> <input type="checkbox" checked></li>
            <li><span>Indicador de HP</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="mapas-footer">
      <span><i class="fa-solid fa-circle-check"></i> Mapa Carregado</span>
      <span>Grid: 30x40</span>
      <span>Zoom: 100%</span>
    </div>

  </div>
</div>
