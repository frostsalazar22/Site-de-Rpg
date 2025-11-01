<!-- ===================================================== -->
<!-- 🗺️ ABA DE MAPAS — Frost RPG System -->
<!-- ===================================================== -->
<div class="tab-content mapas-tab" id="aba-mapas">
  <div class="mapas-container">

    <!-- Cabeçalho -->
    <div class="mapas-header">
      <h2><i class="fa-solid fa-draw-polygon icon"></i> Controles do Mapa</h2>
      <button class="import-map-btn" title="Importar novo mapa">
        <i class="fa-solid fa-upload icon"></i> Importar Mapa
      </button>
    </div>

    <!-- Alternador de seções -->
    <div class="mapas-tabs">
      <button class="mapas-tab-btn active" data-target="controles">Controles</button>
      <button class="mapas-tab-btn" data-target="configuracoes">Configurações</button>
    </div>

    <!-- ==================== SEÇÃO CONTROLES ==================== -->
    <div class="mapas-section active" id="mapas-controles">

      <!-- Mapa Atual -->
      <div class="map-section-card">
        <h3>Mapa Atual</h3>
        <div class="map-current">
          <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Mapa Atual">
          <div>
            <strong>Câmara Antiga</strong>
            <p>1200x800 • Grid 30px</p>
          </div>
        </div>
      </div>

      <!-- Camadas -->
      <div class="map-section-card">
        <h3>Camadas</h3>
        <ul class="map-layers">
          <li><i class="fa-solid fa-layer-group icon"></i> Terreno Base <input type="checkbox" checked></li>
          <li><i class="fa-solid fa-box icon"></i> Objetos <input type="checkbox" checked></li>
          <li><i class="fa-solid fa-cloud icon"></i> Névoa de Guerra <input type="checkbox"></li>
          <li><i class="fa-solid fa-border-all icon"></i> Grid <input type="checkbox" checked></li>
          <li><i class="fa-solid fa-user-group icon"></i> Tokens <input type="checkbox" checked></li>
        </ul>
      </div>

      <!-- Iluminação -->
      <div class="map-section-card">
        <h3>Iluminação</h3>
        <ul class="map-lights">
          <li><i class="fa-solid fa-sun icon"></i> Luz do Dia</li>
          <li><i class="fa-solid fa-fire icon"></i> Tocha</li>
          <li><i class="fa-solid fa-moon icon"></i> Escuridão</li>
          <li><i class="fa-solid fa-lightbulb icon"></i> Luz de Vela</li>
        </ul>
      </div>

      <!-- Ferramentas -->
      <div class="map-section-card">
        <h3>Ferramentas</h3>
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

    <!-- ==================== SEÇÃO CONFIGURAÇÕES ==================== -->
    <div class="mapas-section" id="mapas-configuracoes">

      <!-- Interface -->
      <div class="map-section-card">
        <h3>Interface</h3>
        <label>Tamanho do Grid:</label>
        <select>
          <option>20px</option>
          <option selected>30px</option>
          <option>40px</option>
        </select>

        <label>Cor do Grid:</label>
        <div class="color-options">
          <span class="color-swatch blue"></span>
          <span class="color-swatch gray"></span>
          <span class="color-swatch white"></span>
        </div>

        <label>Zoom:</label>
        <div class="zoom-controls">
          <button class="zoom-btn">−</button>
          <span>100%</span>
          <button class="zoom-btn">+</button>
        </div>
      </div>

      <!-- Sessão -->
      <div class="map-section-card">
        <h3>Sessão</h3>
        <ul>
          <li><input type="checkbox" checked> Som Ambiente</li>
          <li><input type="checkbox"> Rolagens Automáticas</li>
          <li><input type="checkbox" checked> Notificações</li>
          <li><input type="checkbox"> Snap to Grid</li>
          <li><input type="checkbox"> Mostrar Coordenadas</li>
        </ul>
      </div>

      <!-- Visibilidade -->
      <div class="map-section-card">
        <h3>Visibilidade</h3>
        <ul>
          <li><input type="checkbox" checked> Visão dos Jogadores</li>
          <li><input type="checkbox"> Linha de Visão</li>
          <li><input type="checkbox" checked> Alcance de Movimento</li>
        </ul>
      </div>

      <!-- Dados -->
      <div class="map-section-card">
        <h3>Dados</h3>
        <ul>
          <li><input type="checkbox"> Animação de Rolagem</li>
          <li><input type="checkbox" checked> Som dos Dados</li>
          <li><input type="checkbox"> Rolagens Públicas</li>
        </ul>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="mapas-footer">
      <span><i class="fa-solid fa-circle-check text-green-400"></i> Mapa Carregado</span>
      <span>Grid: 30x40</span>
      <span>Zoom: 100%</span>
    </div>

  </div>
</div>
