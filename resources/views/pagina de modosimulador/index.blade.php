<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escolha o Modo</title>
  <link rel="stylesheet" href="{{ asset('css/pagina de modosimulador/pagina_modosimulador.css') }}">

</head>

<body>

  <h1>RPG Master</h1>
  <h2>Escolha seu modo de simulação</h2>
  <p class="descricao">
    Você pode testar o simulador sozinho, com controle total, ou entrar no modo multiplayer com amigos.
  </p>

  <div class="container">
    <!-- Card Modo Mestre -->
    <div class="card" onclick="window.location.href='{{ route('simulador.mestre') }}'">
      <div class="icon">🎭</div>
      <h3>Modo Mestre</h3>
      <p>Controle total da campanha com todos os poderes do mestre.</p>
      <ul>
        <li>Controle total dos NPCs</li>
        <li>Gerenciamento de cenário</li>
        <li>Narrativa completa</li>
      </ul>
    </div>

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

</html>