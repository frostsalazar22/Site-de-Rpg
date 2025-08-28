
seu-projeto/
├── app/
├── public/
│   └── css/
│       ├── pagina_modosimulador.css
│       ├── pagina_simulador.css
├── resources/
│   └── views/
│       ├── modosimulador.blade.php
│       ├── simulador.blade.php

---

pagina_modosimulador.css(/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background: linear-gradient(180deg, #3b1f0f, #5a2d14);
  color: #fff;
  text-align: center;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 1rem;
}

h1 {
  font-family: "Brush Script MT", cursive;
  font-size: 3rem;
  margin-bottom: 0.5rem;
}

h2 {
  font-weight: normal;
  font-size: 1.2rem;
  margin-bottom: 1rem;
  color: #ffd700;
}

p.descricao {
  max-width: 700px;
  margin: 0 auto 2rem auto;
  font-size: 1rem;
  color: #ffd966;
}

.container {
  display: flex;
  gap: 2rem;
  justify-content: center;
  align-items: stretch;
  flex-wrap: wrap; /* Responsivo */
}

.card {
  background: linear-gradient(180deg, #ffe599, #f9cb9c);
  color: #5a2d14;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
  width: 280px;
  text-align: center;
  border-top: 3px solid #ff9900;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
}

.card h3 {
  margin: 1rem 0;
  font-size: 1.5rem;
}

.icon {
  font-size: 2.5rem;
  background: #ff9900;
  color: white;
  width: 60px;
  height: 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
  margin: 0 auto;
}

ul {
  list-style: none;
  margin-top: 1rem;
  text-align: left;
  padding-left: 1rem;
}

ul li {
  margin: 0.4rem 0;
  position: relative;
  padding-left: 1.2rem;
}

ul li::before {
  content: "✔";
  position: absolute;
  left: 0;
  color: green;
  font-weight: bold;
}

footer {
  margin-top: 2rem;
  font-size: 0.9rem;
  color: #ffd966;
}
)
pagina_simulador.css(/* Reset básico */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

/* Layout principal */
.container {
  display: grid;
  grid-template-columns: 80px 1fr 250px 250px;
  grid-template-rows: 100vh;
}

/* Sidebar esquerda */
.sidebar-left {
  background: #2b2b2b;
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 10px;
}

.sidebar-left button {
  margin: 5px 0;
  padding: 8px;
  background: #444;
  border: none;
  color: white;
  cursor: pointer;
}

.sidebar-left button:hover {
  background: #666;
}

/* Área central do mapa */
.map-area {
  background: #f5f5f5;
  padding: 15px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.map-placeholder {
  background: #ddd;
  border: 2px dashed #aaa;
  width: 100%;
  height: 90%;
  display: flex;
  justify-content: center;
  align-items: center;
}






/* Sidebar direita (iniciativa e combate) */
.sidebar-right.combat {
  background: #1e2a38;
  color: white;
  padding: 15px;
}

.sidebar-right.combat h3 {
  margin-bottom: 10px;
}

.sidebar-right.combat ul {
  list-style: none;
  margin-bottom: 15px;
}

.sidebar-right.combat li {
  margin: 5px 0;
}

.next-turn {
  display: block;
  margin: 10px 0;
  padding: 8px;
  width: 100%;
  background: purple;
  border: none;
  color: white;
  cursor: pointer;
}

.dice-buttons button {
  margin: 5px;
  padding: 8px;
  border: none;
  background: #333;
  color: white;
  cursor: pointer;
}

.dice-buttons button:hover {
  background: #555;
}

.dice-result {
  margin-top: 10px;
  font-weight: bold;
}

















/* Sidebar direita externa (funções extras) */
/* Sidebar externa */
.sidebar-right.functions {
  background: #f8f8f8;
  display: flex;
  flex-direction: column;
  border-left: 1px solid #ccc;
}

/* Menu de ícones */
.icon-menu {
  display: flex;
  justify-content: space-around;
  background: #ddd;
  padding: 8px;
  border-bottom: 1px solid #bbb;
}

.icon-menu button {
  font-size: 20px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 5px;
}

.icon-menu button:hover {
  transform: scale(1.1);
}

/* Conteúdo das abas */
.tab-content {
  flex: 1;
  padding: 10px;
  overflow-y: auto;
  position: relative;
}

/* Ocultar todas as abas por padrão */
.tab {
  display: none;
  height: 100%;
}

/* Só a aba ativa aparece */
.tab.active {
  display: flex;
  flex-direction: column;
}




















/* Chat */
#chat {
  display: flex;
  flex-direction: column;
  height: 100%;
}

/* Área de mensagens */
.chat-display {
  flex: 1;
  background: #fff;
  border: 1px solid #ccc;
  padding: 8px;
  overflow-y: auto;
  margin-bottom: 10px;
  font-size: 14px;
}

/* Área fixa no rodapé */
.chat-input {
  display: flex;
  flex-direction: column;
  gap: 8px;
  background: #f4f4f4;
  padding: 8px;
  border-top: 1px solid #ccc;
}

/* ===== INPUT COM BOTÕES ===== */
.input-wrapper {
  display: flex;
  align-items: center;
  position: relative;
}

.input-wrapper textarea {
  flex: 1;
  padding: 6px 50px 6px 6px; /* espaço pros botões no canto direito */
  resize: none;
  height: 60px;              /* altura inicial maior */
  transition: height 0.3s ease;
  font-size: 14px;
}

.input-wrapper textarea.expanded {
  height: 120px; /* modo expandido */
}

/* Botões sobre o textarea */
.add-ficha-btn,
.expand-btn {
  position: absolute;
  right: 5px;
  background: none;
  border: none;
  cursor: pointer;
  font-size: 16px;
  padding: 3px;
  color: #333;
  transition: 0.2s;
}

.add-ficha-btn:hover,
.expand-btn:hover {
  color: #0077cc;
}

/* Botão de ficha em cima */
.add-ficha-btn {
  top: 5px;
}

/* Botão de expandir embaixo */
.expand-btn {
  bottom: 5px;
}

/* ===== CONTROLES DO CHAT ===== */
.chat-controls {
  display: flex;
  gap: 5px;
}

.chat-controls select,
.chat-controls button {
  padding: 6px;
  flex: 1;
  font-size: 14px;
}

.send-btn {
  background: #333;
  color: white;
  border: none;
  cursor: pointer;
  transition: 0.2s;
}

.send-btn:hover {
  background: #555;
}























/* Fichas */
.fichas-menu {
  display: flex;
  gap: 5px;
  margin-bottom: 10px;
}

.fichas-display {
  background: #fff;
  border: 1px solid #ccc;
  height: 150px;
  padding: 10px;
}

/* Música */
.music-controls {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 10px;
}

.music-controls button {
  padding: 5px 10px;
}

.music-list {
  list-style: none;
}

.music-list li {
  background: #eee;
  padding: 5px;
  margin-bottom: 5px;
  cursor: pointer;
}

.music-list li:hover {
  background: #ccc;
}

/* Macros */
.dice-buttons button {
  margin: 3px;
  padding: 8px;
  border: none;
  background: #444;
  color: white;
  cursor: pointer;
}

.dice-buttons button:hover {
  background: #666;
}

#macros input, 
#macros select, 
#macros button {
  margin-top: 5px;
  padding: 6px;
  width: 100%;
}

/* Config */
#config button {
  margin-top: 10px;
  padding: 8px;
  background: green;
  color: white;
  border: none;
  cursor: pointer;
}
)
modosimulador.blade.php(<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escolha o Modo</title>
  <link rel="stylesheet" href="{{ asset('css/pagina_modosimulador.css') }}">

</head>

<body>

  <h1>RPG Master</h1>
  <h2>Escolha seu modo de simulação</h2>
  <p class="descricao">
    Você pode testar o simulador sozinho, com controle total, ou entrar no modo multiplayer com amigos.
  </p>

  <div class="container">
    <!-- Card Modo Solo -->
    <div class="card" onclick="window.location.href='{{ route('simulador', ['modo' => 'solo']) }}'">
      <div class="icon">👤</div>
      <h3>Modo Solo</h3>
      <p>Ideal para testes rápidos, criaturas e mecânicas.</p>
      <ul>
        <li>Controle total</li>
        <li>Testes de balanceamento</li>
        <li>Experimentação livre</li>
      </ul>
    </div>

    <!-- Card Modo Grupo -->
    <div class="card">
      <div class="icon">👥</div>
      <h3>Modo Grupo</h3>
      <p>Jogue com amigos em tempo real, com chat e sincronização.</p>
      <ul>
        <li>Multiplayer em tempo real</li>
        <li>Chat compartilhado</li>
        <li>Sincronização automática</li>
      </ul>

      <!-- Seleção de cargo -->
      <label for="role">Escolha seu cargo:</label>
      <select id="role" name="role" onchange="redirectGrupo()">
        <option value="" selected disabled>Selecione</option>
        <option value="mestre">Mestre</option>
        <option value="jogador">Jogador</option>
      </select>
    </div>
  </div>

  <footer>
    Selecione o modo de simulação e comece sua aventura!
  </footer>

  <script>
    function redirectGrupo() {
      const role = document.getElementById("role").value;
      if (role) {
        window.location.href = `{{ route('simulador') }}?modo=grupo&role=${role}`;
      }
    }
  </script>

</body>

</html>)
simulador.blade.php(<?php
// =========================
// VERIFICAÇÃO DE ACESSO
// =========================
$modo = isset($_GET['modo']) ? strtolower($_GET['modo']) : null;
$role = isset($_GET['role']) ? strtolower($_GET['role']) : null;

// Se não escolher nenhum modo → volta para página inicial
if (!$modo) {
    header("Location: modosimulador.php?erro=modo_nao_informado");
    exit();
}

// Se for modo grupo mas não escolheu cargo → volta para escolher
if ($modo === "grupo" && !$role) {
    header("Location: modosimulador.php?erro=role_nao_informado");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulador de RPG</title>
  <link rel="stylesheet" href="{{ asset('css/pagina_simulador.css') }}">
</head>

<body>
  <div class="container">

    <!-- Sidebar Esquerda -->
    <aside class="sidebar-left">
      <div class="menu-buttons">
        <button>Botão 1</button>
        <button>Botão 2</button>
        <button>Botão 3</button>
      </div>

      <?php if ($modo === "grupo" && $role === "mestre"): ?>
      <!-- Botões exclusivos para o mestre -->
      <div class="master-buttons">
        <button>Mestre 1</button>
        <button>Mestre 2</button>
        <button>Mestre 3</button>
      </div>
      <?php endif; ?>
    </aside>

    <!-- Área Central do Mapa -->
    <main class="map-area">
      <h2>Mapa da Sessão</h2>
      <div class="map-placeholder">
        <p>Mapa carregado aqui</p>
      </div>
    </main>

    <!-- Sidebar Direita Interna (Iniciativa e Combate) -->
    <aside class="sidebar-right combat">
      <h3>Ordem de Iniciativa</h3>
      <ul>
        <li>Jogador 1 - 18</li>
        <li>Jogador 2 - 15</li>
        <li>Monstro - 12</li>
      </ul>
      <button class="next-turn">Próximo Turno</button>

      <h3>Rolador de Dados</h3>
      <div class="dice-buttons">
        <button>d4</button>
        <button>d6</button>
        <button>d8</button>
        <button>d10</button>
        <button>d12</button>
        <button>d20</button>
      </div>
      <div class="dice-result">Último resultado: --</div>
    </aside>

    <!-- Sidebar Direita Externa (Funções Extras) -->
    <aside class="sidebar-right functions">

      <!-- Menu de Ícones -->
      <div class="icon-menu">
        <button data-tab="chat">💬</button>
        <button data-tab="fichas">📜</button>
        <button data-tab="musica">🎵</button>
        <button data-tab="macros">⚔️</button>
        <button data-tab="config">⚙️</button>
      </div>

      <!-- Conteúdo das Abas -->
      <div class="tab-content">

        <!-- CHAT -->
        <div id="chat" class="tab active">
          <h3>Chat</h3>

          <!-- Área de mensagens -->
          <div class="chat-display">
            <p><strong>Mestre:</strong> Bem-vindo à aventura!</p>
            <p><strong>Jogador:</strong> Vamos nessa!</p>
          </div>

          <!-- Input fixo embaixo -->
          <div class="chat-input">
            <div class="input-wrapper">
              <textarea id="chatMessage" placeholder="Digite sua mensagem..."></textarea>

              <!-- Botão de adicionar ficha -->
              <button class="add-ficha-btn" title="Adicionar ficha">📜</button>

              <!-- Botão de expandir -->
              <button class="expand-btn" title="Expandir">⤢</button>
            </div>

            <div class="chat-controls">
              <select>
                <option value="jogador" <?= $role === "jogador" ? "selected" : "" ?>>Jogador</option>
                <option value="mestre" <?= $role === "mestre" ? "selected" : "" ?>>Mestre</option>
              </select>
              <button class="send-btn">Enviar</button>
            </div>
          </div>
        </div>

        <!-- FICHAS -->
        <div id="fichas" class="tab">
          <h3>Fichas</h3>
          <div class="fichas-menu">
            <button>Players</button>
            <button>Criaturas</button>
          </div>
          <div class="fichas-display">
            <p>Selecione uma ficha para visualizar.</p>
          </div>
        </div>

        <!-- MÚSICA -->
        <div id="musica" class="tab">
          <h3>Música da Sessão</h3>
          <div class="music-controls">
            <button>&lt;</button>
            <button>▶</button>
            <button>&gt;</button>
          </div>
          <ul class="music-list">
            <li>Taverna Medieval</li>
            <li>Floresta Misteriosa</li>
            <li>Batalha Épica</li>
          </ul>
        </div>

        <!-- MACROS -->
        <div id="macros" class="tab">
          <h3>Macros e Rolagens</h3>
          <div class="dice-buttons">
            <button>d4</button>
            <button>d6</button>
            <button>d8</button>
            <button>d10</button>
            <button>d12</button>
            <button>d20</button>
          </div>
        </div>

        <!-- CONFIG -->
        <div id="config" class="tab">
          <h3>Configurações</h3>
          <p>Ajustes gerais do sistema.</p>
          <button>Salvar</button>
        </div>

      </div>
    </aside>

    <script src="script.js"></script>

  </div>
</body>

</html>
)

