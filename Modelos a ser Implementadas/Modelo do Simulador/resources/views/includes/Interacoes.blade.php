<section class="interaction-panel">
  <!-- Abas -->
  <div class="tabs">
    <button class="tab active">💬 Chat</button>
    <button class="tab">📜 Fichas</button>
    <button class="tab">🎵 Música</button>
    <button class="tab">🗺️ Mapas</button>
    <button class="tab">⚙️ Config</button>
  </div>

  <!-- CONTEÚDO ABA: CHAT -->
  <div class="tab-content chat-window">
    <!-- Mensagens -->
    <div class="chat-messages">
      <div class="message">
        <div class="avatar" style="background:#3b82f6;">MC</div>
        <div class="bubble player">
          <div class="name">Marcus Chen</div>
          <div class="text">Vou tentar hackear o sistema de segurança do prédio.</div>
          <div class="time">14:23</div>
        </div>
      </div>

      <div class="message">
        <div class="avatar" style="background:#22c55e;">ZN</div>
        <div class="bubble player">
          <div class="name">Zara Nakamura</div>
          <div class="text">Boa ideia! Eu vou ficar de vigia enquanto você trabalha.</div>
          <div class="time">14:24</div>
        </div>
      </div>

      <div class="message">
        <div class="avatar" style="background:#6366f1;">GM</div>
        <div class="bubble gm">
          <div class="name">Game Master</div>
          <div class="text">Faça um teste de Hacking (Inteligência + Tecnologia). Dificuldade 15.</div>
          <div class="time">14:25</div>
        </div>
      </div>

      <div class="message dice-roll">
        <div class="bubble dice">
          <div class="name">🎲 Rolagem de Dados</div>
          <div class="text">Marcus Chen rolou 1d20+8: <strong>19 (Sucesso!)</strong></div>
          <div class="time">14:26</div>
        </div>
      </div>
    </div>

    <!-- Campo de entrada DENTRO da aba Chat -->
    <div class="chat-input">
      <div class="input-row">
        <input type="text" placeholder="Digite sua mensagem..." id="chatInput">
        <button class="send-btn" id="sendBtn">➤</button>
      </div>
      <div class="icons">
        <button title="Rolagem de Dados">🎲</button>
        <button title="Enviar Ficha">📄</button>
        <button title="Enviar Imagem">🖼️</button>
      </div>
    </div>
  </div>

  <!-- CONTEÚDO ABA: FICHAS -->
  <!-- =========================
     ABA DE FICHAS DE PERSONAGENS
     ========================= -->
  <div class="tab-content fichas-aba" id="tab-fichas" style="display:none">

    <!-- Cabeçalho -->
    <div class="fichas-header">
      <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
      <button class="btn-nova-ficha">
        <i class="fa-solid fa-plus"></i> Nova Ficha
      </button>
    </div>

    <!-- Filtros -->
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

    <!-- Lista de Fichas -->
    <div class="lista-fichas">

      <!-- Ficha 1 -->
      <div class="card-ficha em-uso" data-type="em-uso">
        <div class="ficha-avatar">
          <img src="https://via.placeholder.com/50" alt="Thorin Forjaferro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Thorin Forjaferro</div>
          <div class="ficha-desc">Guerreiro • Nível 5</div>
        </div>

        <div class="ficha-status em-uso">
          <i class="fa-solid fa-bolt"></i> Em Uso
        </div>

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
      <div class="card-ficha em-uso" data-type="em-uso">
        <div class="ficha-avatar">
          <img src="https://via.placeholder.com/50" alt="Lyralei Luaverde">
        </div>
        <div class="ficha-info">
          <div class="ficha-nome">Lyralei Luaverde</div>
          <div class="ficha-desc">Mago • Nível 4</div>
        </div>
        <div class="ficha-status em-uso">
          <i class="fa-solid fa-bolt"></i> Em Uso
        </div>
        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha 3 -->
      <div class="card-ficha em-uso" data-type="em-uso">
        <div class="ficha-avatar">
          <img src="https://via.placeholder.com/50" alt="Pip Dedosligeiros">
        </div>
        <div class="ficha-info">
          <div class="ficha-nome">Pip Dedosligeiros</div>
          <div class="ficha-desc">Ladino • Nível 4</div>
        </div>
        <div class="ficha-status em-uso">
          <i class="fa-solid fa-bolt"></i> Em Uso
        </div>
        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha 4 -->
      <div class="card-ficha manual" data-type="manual">
        <div class="ficha-avatar">
          <img src="https://via.placeholder.com/50" alt="Orc Guerreiro">
        </div>
        <div class="ficha-info">
          <div class="ficha-nome">Orc Guerreiro</div>
          <div class="ficha-desc">Monstro • ND 1/2</div>
        </div>
        <div class="ficha-status manual">
          <i class="fa-solid fa-scroll"></i> Manual
        </div>
        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

    </div>

    <!-- Rodapé de Resumo -->
    <div class="fichas-footer">
      <span class="jogadores">3 Jogadores</span> •
      <span class="monstros">2 Monstros</span> •
      <span class="total">5 Fichas no Total</span>
    </div>

  </div>

  <!-- CONTEÚDO ABA: MÚSICA -->
  <div class="tab-content musica-tab" style="display:none">

    <!-- Player principal -->
    <div class="music-player">
      <div class="music-cover">
        <img id="cover" src="https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg" alt="Capa da música">
      </div>

      <div class="music-info">
        <h3 id="music-title"><i class="fa-solid fa-music"></i> Trilha da Taverna Antiga</h3>
        <p id="music-artist"><i class="fa-solid fa-user"></i> Compositor: Desconhecido</p>
      </div>

      <!-- Controles -->
      <div class="music-controls">
        <button id="prev-btn" class="control-btn" title="Música anterior">
          <i class="fa-solid fa-backward"></i>
        </button>

        <button id="play-btn" class="control-btn play" title="Reproduzir / Pausar">
          <i class="fa-solid fa-stop"></i>
        </button>

        <button id="next-btn" class="control-btn" title="Próxima música">
          <i class="fa-solid fa-forward"></i>
        </button>
      </div>
    </div>

    <!-- Lista de músicas -->
    <div class="music-list">
      <div class="list-header">
        <h4><i class="fa-solid fa-list-music"></i> Lista de Músicas</h4>
        <button id="add-music" class="add-btn" title="Adicionar nova música">
          <i class="fa-solid fa-plus"></i>
        </button>
      </div>

      <ul id="music-items">
        <li class="music-item active">
          <img src="https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg" alt="Capa">
          <span><i class="fa-solid fa-headphones"></i> Trilha da Taverna Antiga</span>
        </li>
        <li class="music-item">
          <img src="https://i.pinimg.com/736x/7b/f5/4a/7bf54affb0386e44cea30b2c83cca649.jpg" alt="Capa">
          <span><i class="fa-solid fa-drum"></i> Batalha nas Montanhas</span>
        </li>
        <li class="music-item">
          <img src="https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg" alt="Capa">
          <span><i class="fa-solid fa-wand-magic-sparkles"></i> Canção dos Espíritos</span>
        </li>
      </ul>
    </div>
  </div>


  <!-- CONTEÚDO ABA: MAPAS -->
  <div class="tab-content" style="display:none">
    <p>Mapas adicionais aqui.</p>
  </div>

  <!-- CONTEÚDO ABA: CONFIG -->
  <div class="tab-content" style="display:none">
    <p>Configurações do painel aqui.</p>
  </div>
</section>

<!-- JS do Painel de Interações -->
<script src="{{ asset('js/interacoes.js') }}"></script>
<!-- Importa o JS do player -->
<script src="{{ asset('js/player-musica.js') }}"></script>