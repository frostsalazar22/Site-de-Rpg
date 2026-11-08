<div class="panel-section" id="content-mapas" style="display:none">
  <!-- ===================================================== -->
  <!-- ABA DE MAPAS -->
  <!-- ===================================================== -->
  <div class="tab-content mapas-tab" id="aba-mapas">
    <div class="mapas-container">
      <!-- Cabeçalho -->
      <div class="mapas-header">
        <h2><i class="fa-solid fa-draw-polygon"></i> Controles do Mapa</h2>
        <button class="import-map-btn" data-action="open-map-selector" title="Importar novo mapa" type="button">
          <i class="fa-solid fa-upload"></i> Importar
        </button>
      </div>
      <!-- Alternador de seções -->
      <div class="mapas-tabs">
        <button class="mapas-tab-btn active" data-target="controles">Controles</button>
        <button class="mapas-tab-btn" data-target="configuracoes">Configurações</button>
        <button class="mapas-tab-btn" data-target="totems">Tokens</button>
      </div>
      <!-- ==================== SEÇÃO CONTROLES ==================== -->
      <div class="mapas-section active" id="mapas-controles">
        <!-- Mapa Atual -->
        <div class="map-section-card">
          <h3><span>Mapa Atual</span></h3>
          <div class="map-section-card-content">
            <div class="map-current map-current-trigger" data-action="open-current-map-selector" role="button" tabindex="0" aria-haspopup="dialog" aria-controls="mapSelectorModal" title="Clique para trocar o mapa atual">
              <img alt="Mapa escolhido pelo mestre" id="map-current-preview" hidden />
              <div>
                <strong id="map-current-name">Mapa Principal</strong>
                <p id="map-current-meta">Carregando dimensões...</p>
                <span class="map-current-action"><i class="fa-solid fa-repeat"></i> Trocar mapa</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Camadas -->
        <div class="map-section-card">
          <h3><span>Camadas</span></h3>
          <div class="map-section-card-content">
            <ul class="map-layers">
              <li><span><i class="fa-solid fa-layer-group"></i> Terreno Base</span> <input checked="" data-control="layer-terrain" type="checkbox" /></li>
              <li title="Mostra ou esconde pedras, armas, armadilhas e demais objetos colocados pelo mestre"><span><i class="fa-solid fa-box"></i> Objetos</span> <input checked="" data-control="layer-objects" type="checkbox" /></li>
              <li title="Desfoca o terreno para dificultar a visão dos jogadores sem cobrir completamente o mapa"><span><i class="fa-solid fa-cloud"></i> Névoa de Guerra</span> <input data-control="layer-fog" type="checkbox" /></li>
              <li><span><i class="fa-solid fa-border-all"></i> Grid</span> <input checked="" data-control="layer-grid" type="checkbox" /></li>
              <li><span><i class="fa-solid fa-user-group"></i> Tokens</span> <input checked="" data-control="layer-tokens" type="checkbox" /></li>
            </ul>
          </div>
        </div>
        <!-- Iluminação -->
        <div class="map-section-card">
          <h3><span>Iluminação</span></h3>
          <div class="map-section-card-content">
            <ul class="map-lights">
              <li><span><i class="fa-solid fa-sun"></i> Luz do Dia</span> <input checked="" data-control="light-day" type="checkbox" /></li>
              <li><span><i class="fa-solid fa-fire"></i> Tocha</span> <input data-control="light-torch" type="checkbox" /></li>
              <li><span><i class="fa-solid fa-moon"></i> Escuridão</span> <input data-control="light-dark" type="checkbox" /></li>
              <li><span><i class="fa-solid fa-lightbulb"></i> Luz de Vela</span> <input data-control="light-candle" type="checkbox" /></li>
            </ul>
          </div>
        </div>
        <!-- Monitoramento -->
        <div class="map-section-card">
          <h3><span>Monitoramento</span></h3>
          <div class="map-section-card-content">
            <ul>
              <li title="Exibe o painel flutuante com o status da conexão e o turno atual.">
                <span><i class="fa-solid fa-tower-broadcast"></i> Mostrar painel de conexão</span>
                <input checked="" data-control="monitoring-panel-visible" type="checkbox" />
              </li>
            </ul>
          </div>
        </div>
        <!-- Ferramentas -->
        <div class="map-section-card">
          <h3><span>Ferramentas</span></h3>
          <div class="map-section-card-content">
            <div class="tools-grid">
              <button class="active" data-tool="select" type="button"><i class="fa-solid fa-arrow-pointer"></i> Selecionar</button>
              <button data-tool="draw" type="button"><i class="fa-solid fa-pen"></i> Desenhar</button>
              <button data-tool="erase" type="button"><i class="fa-solid fa-eraser"></i> Apagar</button>
              <button data-tool="measure" type="button"><i class="fa-solid fa-ruler"></i> Medir</button>
              <button data-tool="add-token" type="button"><i class="fa-solid fa-user-plus"></i> Add Token</button>
              <button data-tool="fog" type="button"><i class="fa-solid fa-cloud-moon"></i> Névoa</button>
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
              <option selected="" value="50">50px</option>
            </select>
            <label>Tamanho do Mapa:</label>
            <select data-control="map-size">
              <option value="50">50px</option>
              <option value="80">80px</option>
              <option value="130">130px</option>
              <option value="200">200px</option>
              <option value="220">220px</option>
              <option value="250">250px</option>
              <option value="280">280px</option>
              <option value="290">290px</option>
              <option value="520">Mini Arena (520px)</option>
              <option value="680">Pequeno (680px)</option>
              <option selected="" value="820">Normal (820px)</option>
              <option value="980">Grande (980px)</option>
              <option value="1120">Extra Grande (1120px)</option>
              <option value="custom">Personalizado...</option>
            </select>
            <div class="map-size-custom-control">
              <input aria-label="Tamanho personalizado do mapa em pixels" data-control="map-size-custom" max="2200" min="50" step="1" type="number" value="820" />
              <button data-action="map-size-apply" type="button">Aplicar</button>
            </div>
            <p class="control-hint">Escolha uma medida pronta ou digite qualquer valor em pixels, como 220, 260 ou 290.</p>

            <label>Cor do Grid:</label>
            <div class="color-options">
              <span class="color-swatch blue" data-grid-color="rgba(56, 189, 248, 0.45)" title="Azul"></span>
              <span class="color-swatch gray" data-grid-color="rgba(100, 116, 139, 0.45)" title="Cinza"></span>
              <span class="color-swatch white" data-grid-color="rgba(226, 232, 240, 0.45)" title="Branco"></span>
            </div>
            <label>Zoom:</label>
            <div class="zoom-controls">
              <button class="zoom-btn" data-action="zoom-out" type="button">−</button>
              <span data-state="zoom">100%</span>
              <button class="zoom-btn" data-action="zoom-in" type="button">+</button>
            </div>
          </div>
        </div>
        <!-- Sessão -->
        <div class="map-section-card">
          <h3><span>Sessão</span></h3>
          <div class="map-section-card-content">
            <ul>
              <li><span>Som Ambiente</span> <input checked="" data-control="session-ambient-sound" type="checkbox" /></li>
              <li><span>Rolagens Automáticas</span> <input data-control="session-auto-roll" type="checkbox" /></li>
              <li><span>Notificações</span> <input checked="" data-control="session-notifications" type="checkbox" /></li>
              <li><span>Snap to Grid</span> <input checked="" data-control="session-snap-grid" type="checkbox" /></li>
              <li><span>Mostrar Coordenadas</span> <input data-control="session-show-coords" type="checkbox" /></li>
            </ul>
          </div>
        </div>
        <!-- Registro Temporal -->
        <div class="map-section-card">
          <h3><span>⏳ Registro Temporal</span></h3>
          <div class="map-section-card-content">
            <ul>
              <li><span>Mostrar ícone no mapa</span> <input checked="" data-control="timeline-visible" type="checkbox" /></li>
            </ul>
            <div class="timeline-config-actions">
              <button data-action="timeline-open" type="button">Abrir Registro</button>
              <button data-action="timeline-clear" type="button">Limpar Registro</button>
            </div>
          </div>
        </div>
        <!-- Visibilidade -->
        <div class="map-section-card">
          <h3><span>Visibilidade</span></h3>
          <div class="map-section-card-content">
            <ul>
              <li><span>Visão dos Jogadores</span> <input checked="" data-control="visibility-player" type="checkbox" /></li>
              <li><span>Linha de Visão</span> <input data-control="visibility-los" type="checkbox" /></li>
              <li><span>Alcance de Movimento</span> <input checked="" data-control="visibility-range" type="checkbox" /></li>
            </ul>
          </div>
        </div>
        <!-- Dados -->
        <div class="map-section-card">
          <h3><span>Dados</span></h3>
          <div class="map-section-card-content">
            <ul>
              <li><span>Animação de Rolagem</span> <input checked="" data-control="dice-animation" type="checkbox" /></li>
              <li><span>Som dos Dados</span> <input checked="" data-control="dice-sound" type="checkbox" /></li>
              <li><span>Rolagens Públicas</span> <input checked="" data-control="dice-public" type="checkbox" /></li>
            </ul>
          </div>
        </div>
      </div>
      <!-- ==================== SEÇÃO TOKENS ==================== -->
      <div class="mapas-section" id="mapas-totems">
        <!-- Fonte visual dos Tokens -->
        <div class="map-section-card">
          <h3><span>Imagem do Token</span></h3>
          <div class="map-section-card-content">
            <label>Fonte visual:</label>
            <select data-control="token-image-source">
              <option selected="" value="icon">Ícone genérico / Token</option>
              <option value="portrait">Portrait da ficha</option>
            </select>
            <p class="control-hint token-term-note"><strong>Tokens</strong> são as imagens usadas no mapa. <strong>Portraits</strong> são as fotos/retratos usados na ficha e no painel de iniciativa.</p>
            <ul class="token-source-summary">
              <li><span>Modo atual</span> <strong data-state="token-image-source-label">Ícone genérico / Token</strong></li>
            </ul>
          </div>
        </div>
        <!-- Formato dos Tokens -->
        <div class="map-section-card">
          <h3><span>Formato</span></h3>
          <div class="map-section-card-content">
            <label>Estilo:</label>
            <select data-control="totem-shape">
              <option selected="" value="circle">Circular</option>
              <option value="square">Quadrado</option>
              <option value="hex">Hexágono</option>
              <option value="star">Estrela</option>
            </select>
            <label>Borda:</label>
            <select data-control="totem-border-style">
              <option selected="" value="double">Dupla Anel</option>
              <option value="simple">Simples</option>
              <option value="none">Sem Borda</option>
              <option value="neon">Neon</option>
            </select>
          </div>
        </div>
        <!-- Tamanho dos Tokens -->
        <div class="map-section-card">
          <h3><span>Tamanho</span></h3>
          <div class="map-section-card-content">
            <label>Tamanho dos Tokens:</label>
            <select data-control="totem-size">
              <option value="0.68">Pequeno</option>
              <option selected="" value="0.86">Normal</option>
              <option value="1">Grande — ocupa todo o quadrado</option>
            </select>
            <ul style="margin-top: 12px;">
              <li><span>Redimensionar Automaticamente</span> <input checked="" data-control="totem-auto-resize" type="checkbox" /></li>
              <li><span>Escalar com Zoom</span> <input checked="" data-control="totem-scale-with-zoom" type="checkbox" /></li>
            </ul>
          </div>
        </div>
        <!-- Cor da borda dos Tokens -->
        <div class="map-section-card">
          <h3><span>Cor da borda do Token</span></h3>
          <div class="map-section-card-content">
            <label>Borda dos jogadores:</label>
            <div class="color-options">
              <span class="color-swatch" data-totem-color="player:#10b981" style="background: #10b981;" title="Verde"></span>
              <span class="color-swatch" data-totem-color="player:#3b82f6" style="background: #3b82f6;" title="Azul"></span>
              <span class="color-swatch" data-totem-color="player:#8b5cf6" style="background: #8b5cf6;" title="Roxo"></span>
              <span class="color-swatch" data-totem-color="player:#f59e0b" style="background: #f59e0b;" title="Laranja"></span>
            </div>
            <label style="margin-top: 12px;">Borda dos inimigos:</label>
            <div class="color-options">
              <span class="color-swatch" data-totem-color="enemy:#ef4444" style="background: #ef4444;" title="Vermelho"></span>
              <span class="color-swatch" data-totem-color="enemy:#dc2626" style="background: #dc2626;" title="Vermelho Escuro"></span>
              <span class="color-swatch" data-totem-color="enemy:#7f1d1d" style="background: #7f1d1d;" title="Vinho"></span>
            </div>
            <label style="margin-top: 12px;">Borda dos neutros:</label>
            <div class="color-options">
              <span class="color-swatch" data-totem-color="neutral:#64748b" style="background: #64748b;" title="Cinza"></span>
              <span class="color-swatch" data-totem-color="neutral:#78716c" style="background: #78716c;" title="Bege"></span>
              <span class="color-swatch" data-totem-color="neutral:#e2e8f0" style="background: #e2e8f0;" title="Claro"></span>
            </div>
          </div>
        </div>
        <!-- Efeitos dos Tokens -->
        <div class="map-section-card">
          <h3><span>Efeitos dos Tokens</span></h3>
          <div class="map-section-card-content">
            <ul>
              <li><span>Glow/Brilho</span> <input checked="" data-control="totem-effect-glow" type="checkbox" /></li>
              <li><span>Sombra Dinâmica</span> <input checked="" data-control="totem-effect-shadow" type="checkbox" /></li>
              <li><span>Animação ao Ativo</span> <input checked="" data-control="totem-effect-active-anim" type="checkbox" /></li>
              <li><span>Mostrar Nível</span> <input checked="" data-control="totem-effect-show-level" type="checkbox" /></li>
              <li><span>Indicador de HP</span> <input checked="" data-control="totem-effect-show-hp" type="checkbox" /></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Modal de seleção de mapa é criado/movido pelo JS direto no <body>. -->

      <!-- Rodapé -->
      <div class="mapas-footer">
        <span><i class="fa-solid fa-circle-check"></i> Mapa Carregado</span>
        <span data-state="grid">Grid: 50px</span>
        <span data-state="zoom-footer">Zoom: 100%</span>
        <span data-state="map-size-footer">Mapa: 820px</span>
      </div>
    </div>
  </div>
</div>
