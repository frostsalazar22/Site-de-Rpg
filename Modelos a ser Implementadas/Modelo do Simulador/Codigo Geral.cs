Projeto\
-------> Pagina.html
-------> Pagina Base.css
-------> Style - Área Central (Mapa).css
-------> Style - Sidebar Painel de Ferramentas.css
-------> Style - Sidebar Painel de Iniciativa.css
-------> Style - Sidebar Painel de Interação.css
-------> aragorn.png
-------> legolas.png
-------> goblin.png
-------> Icone 1.png
-------> Icone 2.png




Pagina.html
(
    <!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mesa de RPG</title>
  <!-- Estilos -->
  <link rel="stylesheet" href="Pagina Base.css">
  <link rel="stylesheet" href="Style - Sidebar Painel de Ferramentas.css">
  <link rel="stylesheet" href="Style - Área Central (Mapa).css">
  <link rel="stylesheet" href="Style - Sidebar Painel de Iniciativa.css">
  <link rel="stylesheet" href="Style - Sidebar Painel de Interação.css">
  <!-- Ícones (Remixicon) -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
</head>
<body>
  <div class="container-geral">

    <!-- Painel de Ferramentas (Esquerda) -->
    <aside class="sidebar-esquerda">
      <div class="secao">
        <h2>Ferramentas</h2>
        <button class="sidebar-btn ativo"><i class="ri-pencil-line"></i><span>Desenhar</span></button>
        <button class="sidebar-btn"><i class="ri-eraser-line"></i><span>Apagar</span></button>
        <button class="sidebar-btn"><i class="ri-ruler-line"></i><span>Régua</span></button>
        <button class="sidebar-btn"><i class="ri-user-line"></i><span>Token</span></button>
      </div>

      <div class="separador"></div>

      <div class="secao">
        <h2>Controles</h2>
        <div class="zoom">
          <p class="zoom-label">Zoom</p>
          <div class="zoom-controls">
            <button>+</button>
            <span class="zoom-value">100%</span>
            <button>-</button>
          </div>
        </div>
        <button class="sidebar-btn"><i class="ri-map-line"></i><span>Mapas</span></button>
      </div>

      <div class="separador"></div>

      <div class="secao">
        <h2>Camadas</h2>
        <button class="sidebar-btn ativo"><i class="ri-map-line"></i><span>Mapa</span></button>
        <button class="sidebar-btn"><i class="ri-user-line"></i><span>Tokens</span></button>
        <button class="sidebar-btn"><i class="ri-magic-line"></i><span>Efeitos</span></button>
        <button class="sidebar-btn"><i class="ri-grid-line"></i><span>Grade</span></button>
      </div>
    </aside>

    <!-- Área Central: Mapa -->
    <main class="mapa-central">
      <div class="mapa-header">Camada Ativa: Mapa</div>
      <div class="mapa">
        <div class="mapa-grid"></div>
        <div class="token" style="left:150px; top:200px;">
          <img src="aragorn.png" alt="Aragorn">
        </div>
        <div class="token" style="left:400px; top:300px;">
          <img src="goblin.png" alt="Goblin">
        </div>
      </div>
      <div class="mapa-zoom">Zoom: 100%</div>
    </main>

    <!-- Painel de Iniciativa -->
    <aside class="sidebar-direita iniciativa">
    <!-- Header -->
    <div class="painel-header">
        <h2>Ordem de Iniciativa</h2>
        <div class="acoes">
            <button class="btn-primario" id="btn-proximo-turno">Próximo Turno</button>
            <button class="btn-secundario" id="btn-embaralhar" title="Embaralhar Iniciativa">
                <img src="Icone 1.png" alt="Embaralhar" class="icon-img" />
            </button>
            <button class="btn-secundario" id="btn-minimizar" title="Minimizar Painel">
                <img src="Icone 2.png" alt="Menu" class="icon-img" />
            </button>
        </div>
    </div>

    <!-- Lista de Personagens -->
    <div class="personagens">
        <!-- Exemplo Aragorn -->
        <div class="personagem ativo jogador">
        <div class="avatar">
            <img src="aragorn.png" alt="Aragorn" />
        </div>
        <div class="info">
            <div class="topo">
            <div class="esquerda">
                <span class="nome">Aragorn</span>
                <span class="classe">(Ranger)</span>
                <span class="tendencia positivo" title="Vantagem">🔺</span>
            </div>
            <span class="iniciativa">18</span>
            </div>

            <div class="linha2">
            <div class="hp">
                <button class="hp-btn menos">-5</button>
                <span class="hp-valor">85/100</span>
                <button class="hp-btn mais">+5</button>
            </div>
            <div class="condicoes">
                <span title="Abençoado">✨</span>
                <button class="cond-add" title="Gerenciar Condições"><i class="ri-add-line"></i></button>
            </div>
            </div>

            <div class="acoes">
            <button title="Atacar">🗡️</button>
            <button title="Curar">💖</button>
            <button title="Defender">🛡️</button>
            <button title="Magia">✨</button>
            <button title="Adicionar Notas"><i class="ri-sticky-note-line"></i></button>
            </div>

            <div class="hp-bar">
            <div class="hp-fill verde" style="width:85%"></div>
            </div>
        </div>
        </div>

        <!-- Legolas -->
        <div class="personagem jogador">
        <div class="avatar">
            <img src="legolas.png" alt="Legolas" />
        </div>
        <div class="info">
            <div class="topo">
            <div class="esquerda">
                <span class="nome">Legolas</span>
                <span class="classe">(Archer)</span>
                <span class="tendencia neutro" title="Neutro">⚪</span>
            </div>
            <span class="iniciativa">16</span>
            </div>
            <div class="linha2">
            <div class="hp">
                <button class="hp-btn menos">-5</button>
                <span class="hp-valor">72/80</span>
                <button class="hp-btn mais">+5</button>
            </div>
            <div class="condicoes">
                <button class="cond-add"><i class="ri-add-line"></i></button>
            </div>
            </div>
            <div class="acoes">
            <button>🗡️</button><button>💖</button><button>🛡️</button><button>✨</button>
            <button><i class="ri-sticky-note-line"></i></button>
            </div>
            <div class="hp-bar"><div class="hp-fill verde" style="width:90%"></div></div>
        </div>
        </div>

        <!-- Goblin -->
        <div class="personagem inimigo">
        <div class="avatar"><img src="goblin.png" alt="Goblin" /></div>
        <div class="info">
            <div class="topo">
            <div class="esquerda">
                <span class="nome">Goblin Arqueiro</span>
                <span class="classe">(Monstro)</span>
                <span class="tendencia perigo" title="Perigo">🔻</span>
            </div>
            <span class="iniciativa">14</span>
            </div>
            <div class="linha2">
            <div class="hp">
                <button class="hp-btn menos">-5</button>
                <span class="hp-valor">25/40</span>
                <button class="hp-btn mais">+5</button>
            </div>
            <div class="condicoes">
                <span>🧪</span>
                <button class="cond-add"><i class="ri-add-line"></i></button>
            </div>
            </div>
            <div class="acoes">
            <button>🗡️</button><button>💖</button><button>🛡️</button><button>✨</button>
            <button><i class="ri-sticky-note-line"></i></button>
            </div>
            <div class="hp-bar"><div class="hp-fill vermelho" style="width:62%"></div></div>
        </div>
        </div>
    </div>

    <!-- Rodapé -->
    <div class="painel-footer"><b>Rodada 3</b> • Turno de Aragorn</div>
    </aside>

    <!-- Painel de Interações -->
    <aside class="sidebar-direita interacoes">
      <!-- Cabeçalho -->
      <header class="painel-header">
        <h2>Painel de Interação</h2>
      </header>

      <!-- Abas -->
      <nav class="abas">
        <button class="aba ativa" data-tab="chat">
          <i class="ri-chat-3-line"></i>
          <span>Chat</span>
        </button>
        <button class="aba" data-tab="sheets">
          <i class="ri-file-list-line"></i>
          <span>Fichas</span>
        </button>
        <button class="aba" data-tab="music">
          <i class="ri-music-line"></i>
          <span>Música</span>
        </button>
        <button class="aba" data-tab="maps">
          <i class="ri-map-line"></i>
          <span>Mapas</span>
        </button>
        <button class="aba" data-tab="config">
          <i class="ri-settings-line"></i>
          <span>Config</span>
        </button>
      </nav>

      <!-- === ABA: Chat === -->
      <section class="conteudo-aba aba chat ativo" data-tab="chat">
        <div class="mensagens">
          <div class="msg mestre">
            <div class="msg-header">
              <span class="user">Mestre</span>
              <span class="hora">10:45</span>
            </div>
            <p>O goblin se esconde atrás da árvore...</p>
          </div>

          <div class="msg jogador">
            <div class="msg-header">
              <span class="user">Aragorn</span>
              <span class="hora">10:44</span>
            </div>
            <p>Vou tentar um ataque furtivo</p>
          </div>

          <div class="msg sistema">
            <div class="msg-header">
              <span class="user">Sistema</span>
              <span class="hora">10:44</span>
            </div>
            <p>Aragorn rolou 1d20+5 = 18 (Ataque)</p>
          </div>
        </div>

        <div class="chat-footer">
          <!-- Botões de Rolagens -->
          <div class="rolagens">
            <button>d20</button>
            <button>d12</button>
            <button>d10</button>
            <button>d8</button>
            <button>d6</button>
            <button>d4</button>
          </div>

          <!-- Seleção de Ficha -->
          <div class="ficha-selecao">
            <select id="ficha-enviar">
              <option value="" disabled selected>Enviar Ficha...</option>
              <option value="aragorn">Aragorn</option>
              <option value="legolas">Legolas</option>
              <option value="gandalf">Gandalf</option>
            </select>
            <button class="enviar-ficha" title="Enviar ficha selecionada">
              <i class="ri-upload-2-line"></i>
            </button>
          </div>

          <!-- Área de Input -->
          <div class="input-area">
            <button class="voz" title="Ativar voz do mestre">
              <i class="ri-mic-line"></i>
            </button>
            <input type="text" placeholder="Digite sua mensagem..." />
            <button class="enviar" title="Enviar mensagem">
              <i class="ri-send-plane-line"></i>
            </button>
          </div>
        </div>
      </section>




















      <!-- === ABA: Fichas === -->
      <section class="conteudo-aba aba ficha" data-tab="sheets">
        <div class="fichas-header">
          <h3>Fichas das Entidades</h3>
          <div class="filtro-fichas">
            <button class="ativo">Em Uso</button>
            <button>Usuário</button>
            <button>Manual</button>
          </div>
        </div>

        <!-- === Lista de Fichas === -->
        <div class="lista-fichas">

          <!-- === Em Uso === -->
          <div class="grupo-fichas">
            <h4 class="separador">Em Uso</h4>

            <!-- Aragorn -->
            <div class="ficha-card emuso">
              <div class="ficha-info">
                <img src="aragorn.png" alt="Aragorn">
                <div class="info">
                  <h4>Aragorn</h4>
                  <p>Ranger • Nível 5</p>
                </div>
              </div>
              <div class="ficha-actions">
                <span class="tag emuso"><i class="fas fa-check"></i> Em Uso</span>
                <button class="btn">Ver Completo</button>
                <button class="edit"><i class="fas fa-pen"></i></button>
              </div>
            </div>
          </div>

          <!-- === Usuário === -->
          <div class="grupo-fichas">
            <h4 class="separador">Usuário</h4>

            <div class="ficha-card usuario">
              <div class="ficha-info">
                <img src="legolas.png" alt="Legolas">
                <div class="info">
                  <h4>Legolas</h4>
                  <p>Archer • Nível 5</p>
                </div>
              </div>
              <div class="ficha-actions">
                <span class="tag usuario"><i class="fas fa-user"></i> Usuário</span>
                <button class="btn">Ver Completo</button>
                <button class="edit"><i class="fas fa-pen"></i></button>
              </div>
            </div>
          </div>

          <!-- === Manual === -->
          <div class="grupo-fichas">
            <h4 class="separador">Manual</h4>

            <!-- === NPC === -->
            <h5 class="sub-separador">NPC</h5>
            <div class="ficha-card manual">
              <div class="ficha-info">
                <img src="tales.png" alt="Tales">
                <div class="info">
                  <h4>Tales</h4>
                  <p>Warrior • Nível 4</p>
                </div>
              </div>
              <div class="ficha-actions">
                <span class="tag manual"><i class="fas fa-book"></i> Manual</span>
                <button class="btn">Ver Completo</button>
                <button class="edit"><i class="fas fa-pen"></i></button>
              </div>
            </div>

            <!-- === Equipamento === -->
            <h5 class="sub-separador">Equipamento</h5>
            <div class="ficha-card manual">
              <div class="ficha-info">
                <img src="espada.png" alt="Espada de Madeira">
                <div class="info">
                  <h4>Espada de Madeira</h4>
                  <p>Item • Comum</p>
                </div>
              </div>
              <div class="ficha-actions">
                <span class="tag manual"><i class="fas fa-book"></i> Manual</span>
                <button class="btn">Ver Completo</button>
                <button class="edit"><i class="fas fa-pen"></i></button>
              </div>
            </div>

            <!-- === Criatura === -->
            <h5 class="sub-separador">Criatura</h5>
            <div class="ficha-card manual">
              <div class="ficha-info">
                <img src="goblin.png" alt="Goblin">
                <div class="info">
                  <h4>Goblin</h4>
                  <p>Monster • ND 1/2</p>
                </div>
              </div>
              <div class="ficha-actions">
                <span class="tag manual"><i class="fas fa-book"></i> Manual</span>
                <button class="btn">Ver Completo</button>
                <button class="edit"><i class="fas fa-pen"></i></button>
              </div>
            </div>
          </div>
        </div>
      </section>





























      <!-- === ABA: Música === -->
      <section class="conteudo-aba aba music" data-tab="music">
        <div class="musica-header">
          <h3>Controle de Música</h3>
          <p>Tocando Agora:</p>
          <div class="player">
            <span>Música de Taverna Élfica</span>
            <progress value="30" max="100"></progress>
          </div>
        </div>
        <div class="playlist">
          <h4>Playlist de Ambiente</h4>
          <ul>
            <li>Combate Épico</li>
            <li>Exploração de Dungeon</li>
            <li>Cidade Movimentada</li>
            <li>Floresta Misteriosa</li>
            <li>Descanso no Acampamento</li>
          </ul>
        </div>
      </section>

      <!-- === ABA: Mapas === -->
      <section class="conteudo-aba aba map" data-tab="maps">
        <div class="mapas-header">
          <h3>Gerenciador de Mapas</h3>
          <div class="mapa-ativo">
            <p><strong>Mapa Ativo:</strong> Floresta Sombria</p>
            <img src="mapa.png" alt="Mapa Floresta">
          </div>
        </div>
        <div class="mapas-salvos">
          <h4>Mapas Salvos</h4>
          <ul>
            <li>Taverna do Javali</li>
            <li>Ruínas Antigas</li>
            <li>Porto de Pedravale</li>
            <li>Cavernas Cristalinas</li>
          </ul>
        </div>
        <div class="ferramentas">
          <button>Grade</button>
          <button>Medição</button>
          <button>Fog of War</button>
          <button>Iluminação</button>
        </div>
      </section>

      <!-- === ABA: Configurações === -->
      <section class="conteudo-aba aba config" data-tab="config">
        <div class="config">
          <h3>Configurações</h3>
          <div class="grupo">
            <label>Nome da Campanha</label>
            <input type="text" value="A Queda do Reino Sombrio">
          </div>
          <div class="grupo">
            <label>Sistema de Jogo</label>
            <select>
              <option>D&D 5e</option>
              <option>Pathfinder</option>
            </select>
          </div>
          <div class="grupo">
            <label><input type="checkbox" checked> Tema Escuro</label>
            <label><input type="checkbox" checked> Som de Notificações</label>
            <label><input type="checkbox"> Auto-rolagem do Chat</label>
          </div>
          <div class="botoes">
            <button class="salvar">Salvar Configurações</button>
            <button class="exportar">Exportar Sessão</button>
            <button class="encerrar">Encerrar Sessão</button>
          </div>
        </div>
      </section>
    </aside>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // =============================
    // === SISTEMA DE ABAS (já existente)
    // =============================
    const botoes = document.querySelectorAll('.abas .aba');
    const telas = document.querySelectorAll('.conteudo-aba');
    const mensagens = document.querySelector('.conteudo-aba[data-tab="chat"] .mensagens');
    const input = document.querySelector('.input-area input');
    const enviarBtn = document.querySelector('.input-area .enviar');
    const selectFicha = document.querySelector('#ficha-enviar');
    const enviarFichaBtn = document.querySelector('.ficha-selecao .enviar-ficha');

    // === Trocar abas ===
    function ativarAba(alvo) {
      botoes.forEach((b) => b.classList.remove('ativa'));
      telas.forEach((t) => t.classList.remove('ativo'));

      const btn = document.querySelector(`.abas .aba[data-tab="${alvo}"]`);
      if (btn) btn.classList.add('ativa');

      const conteudo = document.querySelector(`.conteudo-aba[data-tab="${alvo}"]`);
      if (conteudo) conteudo.classList.add('ativo');

      if (alvo === 'chat') scrollToBottom();
    }

    botoes.forEach((b) => b.addEventListener('click', () => ativarAba(b.dataset.tab)));

    // === Scroll sempre no final do chat ===
    function scrollToBottom() {
      if (mensagens) mensagens.scrollTop = mensagens.scrollHeight;
    }

    // === Criar mensagens no chat ===
    function criarMensagem(usuario, conteudo, tipo = 'jogador') {
      const novaMsg = document.createElement('div');
      novaMsg.classList.add('msg', tipo);
      novaMsg.innerHTML = `
        <div class="msg-header">
          <span class="user">${usuario}</span>
          <span class="hora">${new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
          })}</span>
        </div>
        <p>${conteudo}</p>
      `;
      mensagens.appendChild(novaMsg);
      scrollToBottom();
    }

    // === Enviar mensagens comuns ===
    function enviarMensagem() {
      const texto = input.value.trim();
      if (!texto) return;
      criarMensagem('Você', texto, 'jogador');
      input.value = '';
    }

    enviarBtn.addEventListener('click', enviarMensagem);
    input.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') enviarMensagem();
    });

    // === Enviar fichas ===
    function enviarFicha() {
      const fichaSelecionada = selectFicha.value;
      if (!fichaSelecionada) return;

      const nomeFicha = selectFicha.options[selectFicha.selectedIndex].text;
      criarMensagem('Sistema', `📄 Ficha <strong>${nomeFicha}</strong> enviada.`, 'sistema');
      selectFicha.selectedIndex = 0;
    }

    enviarFichaBtn.addEventListener('click', enviarFicha);

    // Abre com chat ativo
    ativarAba('chat');

    // =============================
    // === NOVO: FILTRO DE FICHAS ===
    // =============================
    const filtroBotoes = document.querySelectorAll('.filtro-fichas button');
    const grupos = document.querySelectorAll('.lista-fichas .grupo-fichas');

    function aplicarFiltro(filtro) {
      grupos.forEach((grupo) => {
        grupo.style.display = 'none';

        if (filtro === 'Em Uso' && grupo.querySelector('.ficha-card.emuso')) {
          grupo.style.display = 'flex';
        }
        if (filtro === 'Usuário' && grupo.querySelector('.ficha-card.usuario')) {
          grupo.style.display = 'flex';
        }
        if (filtro === 'Manual' && grupo.querySelector('.ficha-card.manual')) {
          grupo.style.display = 'flex';
        }
      });
    }

    filtroBotoes.forEach((btn) => {
      btn.addEventListener('click', () => {
        // Remove estados antigos
        filtroBotoes.forEach((b) => b.classList.remove('ativo', 'ativo-usuario', 'ativo-manual', 'ativo-emuso'));

        // Marca o botão atual
        let filtro = btn.textContent.trim();
        if (filtro === 'Em Uso') {
          btn.classList.add('ativo-emuso');
        } else if (filtro === 'Usuário') {
          btn.classList.add('ativo-usuario');
        } else if (filtro === 'Manual') {
          btn.classList.add('ativo-manual');
        }

        aplicarFiltro(filtro);
      });
    });

    // Inicia mostrando "Em Uso"
    aplicarFiltro('Em Uso');
  });
</script>



</body>
</html>
)
Pagina Base.css
(
    /* === Reset Básico === */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  background: #1b1c30;
  color: #fff;
}

/* === Layout Geral === */
.container-geral {
  display: grid;
  grid-template-columns: 90px 1fr 320px 320px; /* 🔹 Sidebar esquerda reduzida */
  grid-template-rows: 100vh;
  height: 100vh;
  overflow: hidden;
}

/* Todas as abas ficam ocultas por padrão */
.conteudo-aba {
  display: none;
  flex-direction: column;
  height: 100%;
  overflow: hidden;
}

/* Apenas a aba ativa aparece e usa layout flex */
.conteudo-aba.ativo {
  display: flex;
}

/* Força o CHAT a obedecer ao .ativo (corrige a regra que o deixava sempre visível) */
.conteudo-aba[data-tab="chat"] { display: none; }
.conteudo-aba.ativo[data-tab="chat"] { display: flex; }

)
Style - Área Central (Mapa).css
(
    
/* === Área Central (Mapa do Jogo) === */
.mapa-central {
  position: relative;
  flex: 1;
  background: #111827; /* bg-gray-900 */
  overflow: hidden;
}

/* Cabeçalho (Camada Ativa) */
.mapa-header {
  position: absolute;
  top: 1rem;   /* top-4 */
  left: 1rem;  /* left-4 */
  z-index: 10;
  background: rgba(31, 41, 55, 0.9); /* bg-gray-800/90 */
  border: 1px solid #374151; /* border-gray-700 */
  border-radius: 8px;
  padding: 6px 12px;
  color: #fff;
  font-size: 14px; /* text-sm */
  font-weight: 500;
}

/* Área do Mapa */
.mapa {
  width: 100%;
  height: 100%;
  position: relative;
  background-image: url("https://readdy.ai/api/search-image?query=Fantasy%20forest%20battlemap%20with%20trees%20rocks%20and%20natural%20terrain%2C%20top-down%20view%2C%20grid%20overlay%2C%20detailed%20environment%20for%20tabletop%20RPG%20combat%2C%20dark%20green%20tones%2C%20atmospheric%20lighting&width=1200&height=800&seq=forest-map-001&orientation=landscape");
  background-size: cover;
  background-position: center;
  transform: scale(1); /* será ajustado pelo zoom */
  transform-origin: center center;
  overflow: hidden;
}

/* Grid Overlay */
.mapa-grid {
  position: absolute;
  inset: 0;
  opacity: 0.3;
  background-image: 
    linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

/* Tokens */

.token {
  position: absolute;
  width: 64px;
  height: 64px;
  border-radius: 50%;
  overflow: hidden;
  border: 2px solid #374151;
  box-shadow: 0 2px 6px rgba(0,0,0,0.4);
}
.token img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Indicador de Zoom */
.mapa-zoom {
  position: absolute;
  bottom: 1rem; /* bottom-4 */
  left: 1rem;   /* left-4 */
  background: rgba(31, 41, 55, 0.9); /* bg-gray-800/90 */
  border: 1px solid #374151; /* border-gray-700 */
  border-radius: 6px;
  padding: 6px 10px;
  color: #fff;
  font-size: 14px; /* text-sm */
}



)
Style - Sidebar Painel de Ferramentas.css
(
    
/* === Sidebar Esquerda (Ferramentas, Camadas, Zoom, Mapas) === */
.sidebar-esquerda {
  width: 80px; /* Tailwind w-20 */
  background: #1f2937; /* bg-gray-800 */
  border-right: 1px solid #374151; /* border-gray-700 */
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  height: 100vh;
  font-family: Arial, sans-serif;
  box-sizing: border-box;
}

/* === Seções === */
.secao {
  padding: 8px; /* Tailwind p-2 */
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
}

.separador {
  border-top: 1px solid #374151; /* border-gray-700 */
  margin: 8px 0; /* my-2 */
}

/* === Títulos === */
.secao h2 {
  font-size: 12px; /* text-xs */
  color: #9ca3af; /* text-gray-400 */
  margin-bottom: 6px;
  text-align: center;
  font-weight: normal;
}

/* === Botões Gerais === */
.sidebar-btn {
  width: 100%; /* w-full */
  padding: 12px; /* p-3 */
  margin-bottom: 6px; /* mb-2 */
  background: #374151; /* bg-gray-700 */
  color: #d1d5db; /* text-gray-300 */
  border-radius: 8px; /* rounded-lg */
  font-size: 12px; /* text-xs */
  display: flex;
  flex-direction: column;
  align-items: center;
  transition: background 0.3s;
  cursor: pointer;
  border: none;
}

.sidebar-btn:hover {
  background: #4b5563; /* hover:bg-gray-600 */
}

.sidebar-btn.ativo {
  background: #2563eb; /* bg-blue-600 */
  color: #fff;
}

.sidebar-btn i {
  font-size: 14px; /* text-sm */
  margin-bottom: 4px;
}

/* === Zoom === */
.zoom {
  text-align: center;
  margin-bottom: 12px;
}

.zoom-label {
  font-size: 12px; /* text-xs */
  color: #9ca3af; /* text-gray-400 */
  margin-bottom: 4px;
}

.zoom-controls {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
}

.zoom-controls button {
  width: 32px; /* w-8 */
  height: 32px; /* h-8 */
  background: #374151; /* bg-gray-700 */
  color: #d1d5db; /* text-gray-300 */
  border-radius: 6px; /* rounded */
  border: none;
  font-size: 12px; /* text-xs */
  cursor: pointer;
  transition: background 0.3s;
}

.zoom-controls button:hover {
  background: #4b5563; /* hover:bg-gray-600 */
}

.zoom-value {
  font-size: 12px; /* text-xs */
  color: #9ca3af; /* text-gray-400 */
}
)
Style - Sidebar Painel de Iniciativa.css
(
    /* == PAINEL DE INICIATIVA == */
.sidebar-direita.iniciativa {
  background: #1f2937; /* bg-gray-800 */
  border-left: 1px solid #374151; /* border-gray-700 */
  width: 320px;
  min-width: 320px;
  max-width: 320px;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  display: flex;
  flex-direction: column;
  height: 100vh;
  color: #fff;
  font-family: "Segoe UI", Tahoma, sans-serif;
  flex-shrink: 0;
  flex-grow: 0;
}

/* ==============================
   HEADER
   ============================== */
.painel-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px;
  border-bottom: 1px solid #374151;
  box-sizing: border-box;
}

.painel-header h2 {
  font-size: 16px;
  font-weight: bold;
  color: #fff;
}

.painel-header .acoes {
  display: flex;
  gap: 6px;
}

/* Botões principais */
.btn-primario {
  background: #2563eb; /* azul principal */
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 12px;
  cursor: pointer;
  font-size: 12px;
  font-weight: 500;
  transition: background 0.2s ease;
}

.btn-primario:hover {
  background: #1d4ed8;
}

/* Botões secundários */
.btn-secundario {
  background: #374151;
  border: none;
  border-radius: 6px;
  padding: 6px;
  cursor: pointer;
  color: #eee;
  transition: background 0.2s ease;
}

.btn-secundario:hover {
  background: #4b5563;
}

.icon-img {
  width: 18px;
  height: 18px;
  display: block;
}

/* ==============================
   LISTA DE PERSONAGENS
   ============================== */
.personagens {
  flex: 1;
  overflow-y: auto;
  padding: 12px 6px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  box-sizing: border-box;
}

/* Barra de rolagem estilizada */
.personagens::-webkit-scrollbar {
  width: 6px;
}

.personagens::-webkit-scrollbar-thumb {
  background: #4b5563;
  border-radius: 10px;
}

.personagens::-webkit-scrollbar-track {
  background: transparent;
}

/* ==============================
   BLOCO DE PERSONAGEM
   ============================== */
.personagem {
  background: #1e293b;
  border: 1px solid #334155;
  border-radius: 10px;
  padding: 12px;
  display: flex;
  gap: 12px;
  transition: all 0.3s ease;
}

.personagem.jogador {
  background: #1e293b; /* azul escuro */
  border-color: #3b82f6;
}

.personagem.inimigo {
  background: #3b1f1f;
  border-color: #f87171;
}

.personagem.ativo {
  background: #3a2e1d;
  border-color: #eab308;
  box-shadow: 0 0 8px #eab308aa;
}

/* ==============================
   AVATAR
   ============================== */
.avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  overflow: hidden;
  border: 2px solid #555;
  flex-shrink: 0;
  box-shadow: 0 0 4px #00000055;
}

.avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* ==============================
   INFO DO PERSONAGEM
   ============================== */
.info {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 6px;
}

/* Linha superior: Nome, Classe, Tendência e Iniciativa */
.topo {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.topo .esquerda {
  display: flex;
  align-items: center;
  gap: 6px;
}

.nome {
  font-weight: bold;
  font-size: 14px;
  color: #fff;
}

.classe {
  font-size: 12px;
  color: #9ca3af;
}

.tendencia {
  font-size: 13px;
  font-weight: bold;
}

.tendencia.positivo {
  color: #22c55e;
}

.tendencia.perigo {
  color: #ef4444;
}

.tendencia.neutro {
  color: #9ca3af;
}

.iniciativa {
  background: #3f3f4f;
  padding: 2px 8px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: bold;
  color: #fff;
}

/* ==============================
   HP + CONDIÇÕES
   ============================== */
.linha2 {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* Botões de HP */
.hp {
  display: flex;
  align-items: center;
  gap: 4px;
}

.hp-btn {
  border: none;
  border-radius: 4px;
  padding: 2px 6px;
  font-size: 11px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.2s ease;
}

.hp-btn.menos {
  background: #dc2626;
  color: #fff;
}

.hp-btn.menos:hover {
  background: #b91c1c;
}

.hp-btn.mais {
  background: #16a34a;
  color: #fff;
}

.hp-btn.mais:hover {
  background: #15803d;
}

.hp-valor {
  font-weight: bold;
  font-size: 13px;
  color: #fff;
}

/* Condições */
.condicoes {
  display: flex;
  align-items: center;
  gap: 4px;
}

.cond-add {
  background: #4b5563;
  border: none;
  color: #fff;
  border-radius: 4px;
  padding: 3px 5px;
  cursor: pointer;
  transition: background 0.2s ease;
}

.cond-add:hover {
  background: #6b7280;
}

/* ==============================
   AÇÕES RÁPIDAS
   ============================== */
.acoes {
  display: flex;
  gap: 4px;
  flex-wrap: wrap;
}

.acoes button {
  background: #3f3f4f;
  border: none;
  border-radius: 4px;
  padding: 3px 6px;
  font-size: 14px;
  cursor: pointer;
  color: #fff;
  transition: background 0.2s ease;
}

.acoes button:hover {
  background: #55556b;
}

/* ==============================
   BARRA DE HP
   ============================== */
.hp-bar {
  height: 6px;
  background: #374151;
  border-radius: 4px;
  overflow: hidden;
}

.hp-fill {
  height: 100%;
  transition: width 0.3s ease;
}

.hp-fill.verde {
  background: #22c55e;
}

.hp-fill.amarelo {
  background: #eab308;
}

.hp-fill.vermelho {
  background: #ef4444;
}

/* ==============================
   RODAPÉ
   ============================== */
.painel-footer {
  border-top: 1px solid #374151;
  padding: 10px;
  background: #111827;
  text-align: center;
  font-size: 13px;
  color: #9ca3af;
  box-sizing: border-box;
}

)
Style - Sidebar Painel de Interação.css
(
    /* === Painel de Interações === */
.interacoes {
  display: flex;
  flex-direction: column;
  background: #1f2937;
  color: #e5e7eb;
  height: 100%;
  border-left: 1px solid #2d3748;
  overflow: hidden;
}

/* Header */
.interacoes .painel-header {
  padding: 0.75rem;
  border-bottom: 1px solid #374151;
  text-align: center;
  background: #1f2937;
}
.interacoes .painel-header h2 {
  color: #fff;
  font-size: 1.1rem;
  font-weight: bold;
}

/* Abas */
.interacoes .abas {
  display: flex;
  border-bottom: 1px solid #374151;
}
.interacoes .aba {
  flex: 1;
  padding: 0.75rem 0.5rem;
  text-align: center;
  font-size: 0.8rem;
  color: #9ca3af;
  background: transparent;
  border: none;
  cursor: pointer;
  transition: 0.2s;
}
.interacoes .aba i {
  display: block;
  font-size: 1rem;
  margin-bottom: 0.2rem;
}
.interacoes .aba:hover {
  color: #fff;
  background: rgba(55,65,81,0.5);
}
.interacoes .aba.ativa {
  background: #374151;
  color: #fff;
  border-bottom: 2px solid #3b82f6;
}

/* Conteúdo padrão das abas */
.conteudo-aba {
  flex: 1;
  display: none;
  padding: 0.75rem;
  overflow-y: auto;
}
.conteudo-aba.ativo {
  display: block;
}
.conteudo-aba::-webkit-scrollbar {
  width: 6px;
}
.conteudo-aba::-webkit-scrollbar-thumb {
  background: #4b5563;
  border-radius: 4px;
}

/* =============================== */
/* === ABA: Chat === */
/* =============================== */


/* Mensagens - área dinâmica */
.aba.chat .mensagens { flex: 1; padding: 0.75rem; overflow-y: auto; display: flex; flex-direction: column; gap: 0.6rem; scrollbar-width: thin; scrollbar-color: #4b5563 #1f2937; }
.aba.chat .mensagens::-webkit-scrollbar { width: 6px; }
.aba.chat .mensagens::-webkit-scrollbar-track { background: #1f2937; }
.aba.chat .mensagens::-webkit-scrollbar-thumb { background-color: #4b5563; border-radius: 4px; }

/* === Mensagens === */
.aba.chat .msg { padding: 0.6rem 0.75rem; border-radius: 0.5rem; font-size: 0.85rem; line-height: 1.4; display: flex; flex-direction: column; gap: 0.25rem; transition: transform 0.15s ease-in-out; }
.aba.chat .msg:hover { transform: scale(1.01); }

/* Cabeçalho da mensagem */
.aba.chat .msg-header { display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; margin-bottom: 0.25rem; }
.aba.chat .msg-header .user { font-weight: bold; }
.aba.chat .msg-header .hora { color: #9ca3af; font-size: 0.7rem; }

/* Mestre */
.aba.chat .msg.mestre { background: rgba(88, 28, 135, 0.3); border-left: 4px solid #a855f7; }
.aba.chat .msg.mestre .user { color: #c084fc; }

/* Jogador */
.aba.chat .msg.jogador { background: rgba(55,65,81,0.3); border-left: 4px solid #4ade80; }
.aba.chat .msg.jogador .user { color: #4ade80; }

/* Sistema */
.aba.chat .msg.sistema { background: rgba(55,65,81,0.5); border-left: 4px solid #60a5fa; }
.aba.chat .msg.sistema .user { color: #60a5fa; }

/* === Rodapé fixo do chat === */
.aba.chat .chat-footer { display: flex; flex-direction: column; gap: 0.5rem; padding: 0.6rem 0.75rem; background: #1f2937; border-top: 1px solid #374151; }

/* === Botões de rolagem === */
.aba.chat .rolagens { display: flex; gap: 0.4rem; }
.aba.chat .rolagens button { flex: 1; background: #4b5563; color: #fff; border: none; padding: 0.4rem 0; border-radius: 0.4rem; font-size: 0.85rem; cursor: pointer; transition: background 0.2s ease-in-out; }
.aba.chat .rolagens button:hover { background: #374151; }

/* === Seleção e envio de fichas === */
.aba.chat .ficha-selecao { display: flex; align-items: center; gap: 0.5rem; }
.aba.chat .ficha-selecao select { flex: 1; background: #374151; color: #e5e7eb; border: 1px solid #4b5563; border-radius: 0.4rem; padding: 0.5rem; font-size: 0.9rem; cursor: pointer; transition: border-color 0.2s, background 0.2s; }
.aba.chat .ficha-selecao select:hover { border-color: #3b82f6; background: #4b5563; }
.aba.chat .ficha-selecao select:focus { outline: none; border-color: #3b82f6; }
.aba.chat .ficha-selecao .enviar-ficha { background: #2563eb; color: #fff; border: none; padding: 0.5rem 0.7rem; border-radius: 0.4rem; cursor: pointer; transition: background 0.2s; }
.aba.chat .ficha-selecao .enviar-ficha:hover { background: #1d4ed8; }

/* === Área do input === */
.aba.chat .input-area { display: flex; gap: 0.5rem; }
.aba.chat .input-area .voz { background: #4b5563; padding: 0.6rem 0.7rem; border: none; border-radius: 0.5rem; color: #fff; cursor: pointer; transition: 0.2s; }
.aba.chat .input-area .voz:hover { background: #5b6474; }
.aba.chat .input-area .voz.ativa { background: #9333ea; }
.aba.chat .input-area input { flex: 1; background: #374151; border: 1px solid #4b5563; border-radius: 0.5rem; padding: 0.6rem 0.75rem; color: #fff; font-size: 0.9rem; transition: border 0.2s; }
.aba.chat .input-area input:focus { outline: none; border-color: #3b82f6; }
.aba.chat .input-area .enviar { background: #2563eb; color: #fff; border: none; padding: 0.6rem 0.7rem; border-radius: 0.5rem; cursor: pointer; transition: background 0.2s; }
.aba.chat .input-area .enviar:hover { background: #1d4ed8; }










/* =============================== */
/* === ABA: Fichas === */
/* =============================== */
.aba.ficha { color: #f9fafb; font-family: "Segoe UI", sans-serif; }

/* Cabeçalho */
.aba.ficha .fichas-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.aba.ficha .fichas-header h3 { font-size: 1.2rem; font-weight: 600; }
.aba.ficha .filtro-fichas { display: flex; gap: 0.5rem; }
.aba.ficha .filtro-fichas button { background: #1f2937; color: #e5e7eb; border: none; padding: 0.4rem 0.8rem; border-radius: 0.4rem; cursor: pointer; transition: 0.3s; }
.aba.ficha .filtro-fichas button:hover { background: #374151; }
.aba.ficha .filtro-fichas .ativo { background: #2563eb; }

/* Listagem */
.aba.ficha .lista-fichas { display: flex; flex-direction: column; gap: 1.2rem; }

/* Grupo */
.aba.ficha .grupo-fichas { display: flex; flex-direction: column; gap: 0.8rem; }

/* Separadores */
.aba.ficha .separador { font-size: 1rem; font-weight: 700; color: #e5e7eb; border-bottom: 2px solid #374151; margin-bottom: 0.5rem; padding-bottom: 0.2rem; }
.aba.ficha .sub-separador { font-size: 0.9rem; font-weight: 600; color: #9ca3af; margin: 0.6rem 0 0.3rem 0.4rem; }

/* Cards */
.aba.ficha .ficha-card { border-radius: 0.6rem; padding: 0.8rem; display: flex; align-items: center; justify-content: space-between; background: #374151; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.35); }
.aba.ficha .ficha-card.usuario { background: #1e3a8a; }
.aba.ficha .ficha-card.manual { background: #4b1d1d; }
.aba.ficha .ficha-card.emuso { background: #065f46; border: 2px solid #10b981; }
.aba.ficha .ficha-info { display: flex; align-items: center; gap: 0.8rem; }
.aba.ficha .ficha-card img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
.aba.ficha .info h4 { font-size: 1rem; font-weight: 600; margin: 0; }
.aba.ficha .info p { font-size: 0.85rem; opacity: 0.9; margin: 0; }

/* Tags */
.aba.ficha .tag { padding: 0.3rem 0.6rem; border-radius: 0.4rem; font-size: 0.8rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.3rem; margin-bottom: 0.4rem; }
.aba.ficha .tag.usuario { background: #10b981; color: #fff; }
.aba.ficha .tag.manual { background: #a855f7; color: #fff; }
.aba.ficha .tag.emuso { background: #16a34a; color: #fff; font-weight: 600; }

/* Ações */
.aba.ficha .ficha-actions { display: flex; flex-direction: column; align-items: flex-end; gap: 0.4rem; }
.aba.ficha .btn { background: #6b7280; border: none; padding: 0.4rem 0.8rem; border-radius: 0.4rem; color: #fff; font-size: 0.85rem; cursor: pointer; transition: 0.3s; }
.aba.ficha .btn:hover { background: #9ca3af; }
.aba.ficha .edit { background: #2563eb; border: none; padding: 0.4rem; border-radius: 0.4rem; color: #fff; font-size: 0.85rem; cursor: pointer; transition: 0.3s; }
.aba.ficha .edit:hover { background: #1d4ed8; }



























































































/* =============================== */
/* === ABA: Música === */
/* =============================== */
.aba.music .musica-header h3 { margin-bottom: 0.5rem; }
.aba.music .player span { display: block; font-weight: bold; }
.aba.music .playlist ul { list-style: none; padding: 0; }
.aba.music .playlist li { background: #374151; padding: 0.5rem; margin-bottom: 0.4rem; border-radius: 0.4rem; cursor: pointer; }

/* =============================== */
/* === ABA: Mapas === */
/* =============================== */
.aba.map .mapa-ativo img { width: 100%; border-radius: 0.5rem; margin-top: 0.5rem; }
.aba.map .mapas-salvos li { background: #374151; margin-bottom: 0.4rem; padding: 0.5rem; border-radius: 0.4rem; }
.aba.map .ferramentas { display: grid; grid-template-columns: repeat(2,1fr); gap: 0.5rem; }

/* =============================== */
/* === ABA: Configurações === */
/* =============================== */
.aba.config .grupo { margin-bottom: 1rem; }
.aba.config .grupo input, 
.aba.config .grupo select { width: 100%; padding: 0.5rem; border-radius: 0.4rem; background: #374151; border: 1px solid #4b5563; color: #fff; }
.aba.config .botoes { display: flex; gap: 0.5rem; }
.aba.config .botoes button { flex: 1; padding: 0.6rem; border: none; border-radius: 0.4rem; color: #fff; font-weight: bold; }
.aba.config .botoes .salvar { background: #10b981; }
.aba.config .botoes .exportar { background: #2563eb; }
.aba.config .botoes .encerrar { background: #ef4444; }










/* Botões ativos específicos */
.filtro-fichas .ativo-emuso {
  background: #16a34a !important; /* Verde */
  color: #fff;
}
.filtro-fichas .ativo-usuario {
  background: #2563eb !important; /* Azul */
  color: #fff;
}
.filtro-fichas .ativo-manual {
  background: #a855f7 !important; /* Roxo */
  color: #fff;
}

)