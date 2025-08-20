<?php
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
