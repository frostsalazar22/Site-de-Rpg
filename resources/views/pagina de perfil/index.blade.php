<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Circuito RPG - Perfil</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pagina de perfil/pagina_perfil.css') }}">
</head>

<body>
  <div class="container">
    <header>
      <div class="back-link">
        <a href="{{ route('opcoes') }}">← Voltar às Opções</a>
      </div>
      <div class="profile-icon">👤</div>
      <h1>{{ $user->name ?? 'Usuário' }}</h1>
      <p>{{ $user->nickname ?? 'Aventureiro' }}</p>
    </header>

    <!-- Mensagens de sucesso -->
    @if (session('success'))
      <div class="alert alert-success">
        ✓ {{ session('success') }}
      </div>
    @endif

    <!-- NAV -->
    <nav>
      <a href="#" class="active" data-section="info">Informações Pessoais</a>
      <a href="#" data-section="stats">Estatísticas</a>
      <a href="#" data-section="config">Configurações</a>
    </nav>

    <!-- SEÇÃO: INFORMAÇÕES PESSOAIS -->
    <div id="info" class="section active">
      <h2>Informações Pessoais</h2>
      
      <form action="{{ route('perfil.update') }}" method="POST">
        @csrf
        
        <label for="username">Nome de Usuário</label>
        <input 
          type="text" 
          id="username" 
          name="name" 
          value="{{ old('name', $user->name ?? '') }}"
          required
        >
        @error('name')
          <span class="error">{{ $message }}</span>
        @enderror

        <label for="email">Email</label>
        <input 
          type="email" 
          id="email" 
          value="{{ $user->email ?? '' }}"
          disabled
        >
        <small>Email não pode ser alterado</small>

        <label for="bio">Biografia</label>
        <textarea 
          id="bio" 
          name="bio" 
          maxlength="500"
          onkeyup="updateCharCount(this)"
        >{{ old('bio', $user->bio ?? '') }}</textarea>
        <div class="character-count">
          <span id="charCount">{{ strlen($user->bio ?? '') }}</span> / 500 caracteres
        </div>
        @error('bio')
          <span class="error">{{ $message }}</span>
        @enderror

        <div class="buttons">
          <button type="submit" class="save">Salvar Alterações</button>
          <button type="reset" class="cancel">Cancelar</button>
        </div>
      </form>
    </div>

    <!-- SEÇÃO: ESTATÍSTICAS -->
    <div id="stats" class="section">
      <h2>Estatísticas</h2>
      <div class="stats">
        <p>Membro desde: <strong>{{ $user->created_at ? $user->created_at->format('d/m/Y') : now()->format('d/m/Y') }}</strong></p>
        <p>Status: <strong>Ativo</strong></p>
        <p>Total de fichas criadas: <strong>{{ $stats['total'] ?? 0 }}</strong></p>
        <p>Fichas de criaturas: <strong>{{ $stats['criaturas'] ?? 0 }}</strong></p>
        <p>Fichas de personagens: <strong>{{ $stats['personagens'] ?? 0 }}</strong></p>
        <p>Fichas de equipamentos: <strong>{{ $stats['equipamentos'] ?? 0 }}</strong></p>
        <p>Fichas de habilidades: <strong>{{ $stats['habilidades'] ?? 0 }}</strong></p>
        <p>Fichas de magias: <strong>{{ $stats['magias'] ?? 0 }}</strong></p>
        <p>Fichas de cenários: <strong>{{ $stats['cenarios'] ?? 0 }}</strong></p>
      </div>
    </div>

    <!-- SEÇÃO: CONFIGURAÇÕES -->
    <div id="config" class="section">
      <h2>Configurações</h2>
      
      <form action="{{ route('perfil.update') }}" method="POST">
        @csrf
        
        <label for="name">Nome</label>
        <input 
          type="text" 
          id="name" 
          name="name" 
          value="{{ old('name', $user->name ?? '') }}"
          required
        >
        @error('name')
          <span class="error">{{ $message }}</span>
        @enderror

        <label for="nickname">Apelido / Nickname</label>
        <input 
          type="text" 
          id="nickname" 
          name="nickname" 
          value="{{ old('nickname', $user->nickname ?? '') }}"
        >
        @error('nickname')
          <span class="error">{{ $message }}</span>
        @enderror

        <label for="emailConfig">Email</label>
        <input 
          type="email" 
          id="emailConfig" 
          value="{{ $user->email ?? '' }}"
          disabled
        >
        <small>Email não pode ser alterado nesta versão</small>

        <label for="phone">Telefone</label>
        <input 
          type="text" 
          id="phone" 
          name="phone" 
          placeholder="(11) 99999-9999"
          value="{{ old('phone', $user->phone ?? '') }}"
        >
        @error('phone')
          <span class="error">{{ $message }}</span>
        @enderror

        <div class="buttons">
          <button type="submit" class="save">Salvar Alterações</button>
          <button type="reset" class="cancel">Cancelar</button>
        </div>
      </form>

      <!-- Logout -->
      <div class="logout-section">
        <h3>Desconectar</h3>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" class="logout-btn">Fazer Logout</button>
        </form>
      </div>
    </div>
  </div>

  <!-- JS PARA TROCAR AS SEÇÕES -->
  <script>
    const navLinks = document.querySelectorAll("nav a");
    const sections = document.querySelectorAll(".section");
    
    navLinks.forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        // Remove a classe "active" de todos os botões
        navLinks.forEach(item => item.classList.remove("active"));
        link.classList.add("active");
        // Esconde todas as seções
        sections.forEach(section => section.classList.remove("active"));
        // Mostra a seção correspondente
        const target = link.getAttribute("data-section");
        document.getElementById(target).classList.add("active");
      });
    });

    // Atualizar contador de caracteres
    function updateCharCount(textarea) {
      const count = textarea.value.length;
      document.getElementById('charCount').textContent = count;
    }
  </script>
</body>

</html>