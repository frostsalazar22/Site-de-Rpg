<div class="panel-section" id="content-fichas" style="display:none">
  <div class="tab-content fichas-aba" id="aba-fichas">
    <div class="fichas-header">
      <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
    </div>
    <div class="fichas-filtros">
      <button class="filtro active" data-filter="em-uso"><i class="fa-solid fa-swords"></i> Em Uso</button>
      <button class="filtro" data-filter="usuario"><i class="fa-solid fa-users"></i> Usuário</button>
      <button class="filtro" data-filter="manual"><i class="fa-solid fa-scroll"></i> Manual</button>
    </div>
    <div class="fichas-description active" id="fichas-description">
      <strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.
    </div>
    <div class="fichas-categorias" id="fichas-categorias" hidden aria-label="Tipo de ficha">
      <button class="categoria active" data-category="personagem" type="button"><i class="fa-solid fa-user-shield"></i> Personagens</button>
      <button class="categoria" data-category="inimigo" type="button"><i class="fa-solid fa-skull"></i> Inimigos</button>
      <button class="categoria" data-category="objeto" type="button"><i class="fa-solid fa-box-open"></i> Objetos</button>
    </div>
    <div class="fichas-search-bar">
      <input type="text" id="fichas-search" placeholder="Buscar por nome..." />
      <button class="fichas-clear-search" id="fichas-clear" style="display: none;">✕ Limpar</button>
    </div>
    <div class="lista-fichas">
      <div class="fichas-group" id="fichas-group-em-uso" data-group="em-uso">
        <div class="fichas-group-header">⚔️ Em uso</div>
        <div class="fichas-empty">Nenhuma ficha em uso. Adicione pelo painel de fichas usando o botão ADD.</div>
      </div>
      <div class="fichas-group" id="fichas-group-usuario" data-group="usuario">
        <div class="fichas-group-header">👤 Usuario</div>
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-origin-type="usuario" data-entity-type="personagem" data-ficha-id="1" data-name="thorin forjaférrea" data-portrait-src="{{ asset('images/player1.jpg') }}" data-token-src="{{ asset('images/player1.jpg') }}">
          <div class="ficha-avatar"><img src="{{ asset('images/player1.jpg') }}" alt="Thorin Forjaférrea"></div>
          <div class="ficha-info">
            <div class="ficha-nome">Thorin Forjaférrea</div>
            <div class="ficha-desc">Personagem</div>
          </div>
          <div class="ficha-acoes"><button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa"><i class="fa-solid fa-map"></i> ADD</button><button class="ficha-btn view" data-action="view" title="Visualizar"><i class="fa-solid fa-eye"></i> VIEW</button></div>
        </div>
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-origin-type="usuario" data-entity-type="personagem" data-ficha-id="2" data-name="lyralei luaverde" data-portrait-src="{{ asset('images/player2.jpg') }}" data-token-src="{{ asset('images/player2.jpg') }}">
          <div class="ficha-avatar"><img src="{{ asset('images/player2.jpg') }}" alt="Lyralei Luaverde"></div>
          <div class="ficha-info">
            <div class="ficha-nome">Lyralei Luaverde</div>
            <div class="ficha-desc">Personagem</div>
          </div>
          <div class="ficha-acoes"><button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa"><i class="fa-solid fa-map"></i> ADD</button><button class="ficha-btn view" data-action="view" title="Visualizar"><i class="fa-solid fa-eye"></i> VIEW</button></div>
        </div>
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-origin-type="usuario" data-entity-type="criatura" data-ficha-id="1" data-name="aranha gigante" data-portrait-src="{{ asset('images/enemy.jpg') }}" data-token-src="{{ asset('images/enemy.jpg') }}">
          <div class="ficha-avatar"><img src="{{ asset('images/enemy.jpg') }}" alt="Aranha Gigante"></div>
          <div class="ficha-info">
            <div class="ficha-nome">Aranha Gigante</div>
            <div class="ficha-desc">Criatura</div>
          </div>
          <div class="ficha-acoes"><button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa"><i class="fa-solid fa-map"></i> ADD</button><button class="ficha-btn view" data-action="view" title="Visualizar"><i class="fa-solid fa-eye"></i> VIEW</button></div>
        </div>
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-origin-type="usuario" data-entity-type="objeto" data-ficha-id="usuario-pedra" data-name="pedra grande" data-object-kind="pedra" data-object-icon="🪨">
          <div class="ficha-avatar objeto-avatar" aria-hidden="true">🪨</div>
          <div class="ficha-info">
            <div class="ficha-nome">Pedra Grande</div>
            <div class="ficha-desc">Objeto • Cenário</div>
          </div>
          <div class="ficha-acoes"><button class="ficha-btn add-map" data-action="add-map" title="Colocar no mapa"><i class="fa-solid fa-map"></i> ADD</button><button class="ficha-btn view" data-action="view" title="Visualizar"><i class="fa-solid fa-eye"></i> VIEW</button></div>
        </div>
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-origin-type="usuario" data-entity-type="objeto" data-ficha-id="usuario-armadilha" data-name="armadilha de espinhos" data-object-kind="armadilha" data-object-icon="⚠️">
          <div class="ficha-avatar objeto-avatar" aria-hidden="true">⚠️</div>
          <div class="ficha-info">
            <div class="ficha-nome">Armadilha de Espinhos</div>
            <div class="ficha-desc">Objeto • Armadilha</div>
          </div>
          <div class="ficha-acoes"><button class="ficha-btn add-map" data-action="add-map" title="Colocar no mapa"><i class="fa-solid fa-map"></i> ADD</button><button class="ficha-btn view" data-action="view" title="Visualizar"><i class="fa-solid fa-eye"></i> VIEW</button></div>
        </div>
      </div>
      <div class="fichas-group" id="fichas-group-manual" data-group="manual">
        <div class="fichas-group-header">📖 Manual</div>
        <div id="fichas-manual-body"></div>
      </div>
    </div>
    <div class="fichas-footer">
      <span class="em-uso">0 Em uso</span> •
      <span class="usuario">0 Usuario</span> •
      <span class="manual">0 Manual</span> •
      <span class="total">0 Fichas no Total</span>
    </div>
  </div>
</div>