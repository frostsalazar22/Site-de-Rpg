<!-- ===================================================== -->
<!-- 📜 ABA DE FICHAS DE PERSONAGENS — Frost RPG System    -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-ficha.css') }}">

<div class="tab-content fichas-aba" id="aba-fichas">

  <!-- ========================= -->
  <!-- 🧭 CABEÇALHO              -->
  <!-- ========================= -->
  <div class="fichas-header">
    <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
  </div>

  <!-- ========================= -->
  <!-- 🎯 FILTROS DE FICHAS       -->
  <!-- ========================= -->
  <div class="fichas-filtros">
    <button class="filtro active" data-filter="em-uso">
      <i class="fa-solid fa-swords"></i> Em Uso
    </button>
    <button class="filtro" data-filter="usuario">
      <i class="fa-solid fa-users"></i> Usuário
    </button>
    <button class="filtro" data-filter="manual">
      <i class="fa-solid fa-scroll"></i> Manual
    </button>
  </div>

  <!-- ========================= -->
  <!-- 📝 DESCRIÇÃO DA ABA ATIVA   -->
  <!-- ========================= -->
  <div class="fichas-description active" id="fichas-description">
    <strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.
  </div>

  <!-- ========================= -->
  <!-- 🔍 BARRA DE BUSCA          -->
  <!-- ========================= -->
  <div class="fichas-search-bar">
    <input type="text" id="fichas-search" placeholder="Buscar por nome..." />
    <button class="fichas-clear-search" id="fichas-clear" style="display: none;">✕ Limpar</button>
  </div>











  <!-- ========================= -->
  <!-- 🧾 LISTA DE FICHAS         -->
  <!-- ========================= -->
  <div class="lista-fichas">

    <!-- ===== GRUPO: JOGADORES ===== -->
    <div class="fichas-group" id="fichas-group-jogadores" data-group="jogadores">
      <div class="fichas-group-header">
        👥 Jogadores
      </div>

      <!-- Ficha 1 -->
      <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="thorin forjaferro">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/a8/ce/0a/a8ce0a901a64777caa15477ebf40e6b2.jpg" alt="Thorin Forjaferro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Thorin Forjaferro</div>
          <div class="ficha-desc">Guerreira • Nível 5</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver">
            <i class="fa-solid fa-eye"></i> Ver
          </button>
          <button class="btn-edit">
            <i class="fa-solid fa-pen"></i>
          </button>
        </div>
      </div>

      <!-- Ficha 2 -->
      <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="lyralei luaverde">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/14/0a/bc/140abc5cd7bf0dbe0ce2dcbe08759f3e.jpg" alt="Lyralei Luaverde">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Lyralei Luaverde</div>
          <div class="ficha-desc">Mago • Nível 4</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha 3 -->
      <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="pip dedosligeiros">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/ba/95/eb/ba95ebf882ca9ee0219e1b581fbfc27f.jpg" alt="Pip Dedosligeiros">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Pip Dedosligeiros</div>
          <div class="ficha-desc">Ladino • Nível 4</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>
    </div>

    <!-- ===== GRUPO: NPCS ===== -->
    <div class="fichas-group empty" id="fichas-group-npcs" data-group="npcs">
      <div class="fichas-group-header">
        🤖 NPCs
      </div>
    </div>

    <!-- ===== GRUPO: MONSTROS ===== -->
    <div class="fichas-group" id="fichas-group-monstros" data-group="monstros">
      <div class="fichas-group-header">
        👹 Monstros
      </div>

      <!-- Ficha 4 -->
      <div class="card-ficha manual" data-type="manual" data-group="monstros" data-name="orc guerreiro">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/87/ce/84/87ce8483cfeecd9c5365fdb75c2ff816.jpg" alt="Orc Guerreiro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Orc Guerreiro</div>
          <div class="ficha-desc">Monstro • ND 1/2</div>
        </div>

        <div class="ficha-status-led inactive"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>
    </div>

    <!-- ===== GRUPO: ALIADOS ===== -->
    <div class="fichas-group" id="fichas-group-aliados" data-group="aliados">
      <div class="fichas-group-header">
        🗡️ Aliados
      </div>

      <!-- Ficha 5 -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="sung jinwoo">
        <div class="ficha-avatar">
          <img src="https://static.wikia.nocookie.net/solo-leveling/images/8/8b/Jinwoo4.jpg" alt="Sung Jinwoo">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Sung Jinwoo</div>
          <div class="ficha-desc">Monarch of Shadows</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Rias Gremory -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="rias gremory">
        <div class="ficha-avatar">
          <img src="https://i1.sndcdn.com/artworks-XyTWJGhBuUiyZ8pf-9M2Pgw-t500x500.jpg" alt="Rias Gremory">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Rias Gremory</div>
          <div class="ficha-desc">Princesa dos Demônios • Clan Gremory</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Ren Yamashiro -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="ren yamashiro">
        <div class="ficha-avatar">
          <img src="https://cdn.polyspeak.ai/speakmaster/7950a2f7736ef45ebf7ab915e5f80c4d.webp" alt="Ren Yamashiro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Ren Yamashiro</div>
          <div class="ficha-desc">Espadachim Errante • Lâmina do Crepúsculo</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Kurumi Tokisaki -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="kurumi tokisaki">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/cf/8a/61/cf8a61e3acfd3811892b36d5bf193cc7.jpg" alt="Kurumi Tokisaki">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Kurumi Tokisaki</div>
          <div class="ficha-desc">Espírito do Tempo • Nightmare</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Carlotta -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="carlotta">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/8a/87/0f/8a870fe462166b414e13e12086c3aced.jpg" alt="Carlotta">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Carlotta</div>
          <div class="ficha-desc">Arcanista Imperial • Voz do Éter</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

    </div>

  </div>
















  <!-- ========================= -->
  <!-- 📊 RODAPÉ DE RESUMO        -->
  <!-- ========================= -->
  <div class="fichas-footer">
    <span class="jogadores">3 Jogadores</span> •
    <span class="monstros">2 Monstros</span> •
    <span class="total">5 Fichas no Total</span>
  </div>

</div>