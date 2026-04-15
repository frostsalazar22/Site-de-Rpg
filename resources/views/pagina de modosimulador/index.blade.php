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
<!-- Card Modo Grupo -->
<div class="card card-grupo">

  <div class="icon">👥</div>

  <h3>Modo Grupo</h3>

  <p>Jogue com amigos em tempo real, com chat e sincronização.</p>

  <ul>
    <li>Multiplayer em tempo real</li>
    <li>Chat compartilhado</li>
    <li>Sincronização automática</li>
  </ul>

  <!-- Área de sessão -->
  <div class="grupo-box">

    <label for="sessionCode">Código da Sessão</label>

    <input 
      type="text"
      id="sessionCode"
      name="sessionCode"
      placeholder="Ex: RPG123"
      maxlength="12"
    >

    <label for="role">Escolha seu cargo</label>

    <select id="role" name="role">
      <option value="" selected disabled>Selecione</option>
      <option value="mestre">Mestre</option>
      <option value="jogador">Jogador</option>
    </select>

    <button class="btn-entrar" onclick="redirectGrupo()">
      Entrar na Sessão
    </button>

  </div>

</div>
  </div>

  <footer>
    Selecione o modo de simulação e comece sua aventura!
  </footer>

  <script>
    function redirectGrupo(){
      const role = document.getElementById("role").value;
      const sessionCode = document.getElementById("sessionCode").value.trim();

      // Validações
      if(sessionCode === ""){
        alert("⚠️ Digite o código da sessão.");
        return;
      }

      if(sessionCode.length < 4 || sessionCode.length > 12){
        alert("⚠️ O código da sessão deve ter entre 4 e 12 caracteres.");
        return;
      }

      if(role === ""){
        alert("⚠️ Selecione seu cargo (Mestre ou Jogador).");
        return;
      }

      console.log('🎮 [ModoSimulador] Entrando na sessão:', {
        role: role,
        sessionCode: sessionCode.toUpperCase()
      });

      // Salvar dados de sessão no localStorage para integração
      localStorage.setItem('sessionCode', sessionCode.toUpperCase());
      localStorage.setItem('userRole', role);

      const baseUrl = "{{ route('simulador') }}";
      const finalUrl = `${baseUrl}?modo=grupo&role=${role}&session=${sessionCode.toUpperCase()}`;

      // Feedback visual antes do redirecionamento
      const button = document.querySelector('.btn-entrar');
      const originalText = button.innerHTML;
      
      button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Conectando...';
      button.disabled = true;

      // Simula carregamento e redireciona
      setTimeout(() => {
        window.location.href = finalUrl;
      }, 500);
    }

    // Adicionar event listeners para melhor UX
    document.addEventListener('DOMContentLoaded', function() {
      const sessionCodeInput = document.getElementById("sessionCode");
      const roleSelect = document.getElementById("role");
      const enterButton = document.querySelector('.btn-entrar');

      // Converter código para maiúscula automaticamente
      if (sessionCodeInput) {
        sessionCodeInput.addEventListener('input', function(e) {
          e.target.value = e.target.value.toUpperCase();
        });

        // Enter para enviar
        sessionCodeInput.addEventListener('keypress', function(e) {
          if (e.key === 'Enter') {
            redirectGrupo();
          }
        });
      }

      // Validação em tempo real
      function validateForm() {
        const hasCode = sessionCodeInput?.value.trim().length >= 4;
        const hasRole = roleSelect?.value !== "";
        
        if (enterButton) {
          enterButton.disabled = !(hasCode && hasRole);
          enterButton.style.opacity = (hasCode && hasRole) ? '1' : '0.6';
        }
      }

      if (sessionCodeInput) sessionCodeInput.addEventListener('input', validateForm);
      if (roleSelect) roleSelect.addEventListener('change', validateForm);

      // Estado inicial
      validateForm();

      console.log('🎭 [ModoSimulador] Página de seleção de modo carregada');
    });
  </script>

</body>

</html>