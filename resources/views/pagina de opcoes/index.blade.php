<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Opções - Circuito RPG</title>
  <link rel="stylesheet" href="{{ asset('css/pagina de opçoes/pagina_opcoes.css') }}">
</head>
<body>
  <!-- Barra de navegação -->
  <header class="navbar">
    <div class="logo">Circuito RPG</div>
    <div class="user-info">
      @if (session('user'))
        <span>Bem-vindo, {{ session('user')['name'] }}!</span>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" class="logout-link">Logout</button>
        </form>
      @else
        <span>Bem-vindo, Aventureiro!</span>
      @endif
      <i class="icon-user"></i>
    </div>
  </header>

  <!-- Mensagens de sucesso -->
  @if (session('success'))
    <div class="alert alert-success" style="margin: 20px auto; max-width: 1200px; padding: 12px 16px; background-color: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.4); border-radius: 8px; color: #86efac;">
      ✓ {{ session('success') }}
    </div>
  @endif

  <!-- Conteúdo principal -->
  <main class="container">
    <h1>Escolha Sua Jornada</h1>
    <p class="subtitle">Explore mundos infinitos, gerencie suas criações ou mergulhe em simulações épicas</p>

    <section class="cards">
      <!-- Biblioteca -->
      <a href="{{ route('biblioteca.home') }}" class="card biblioteca">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/be/6c/f9/be6cf9127c84df68806ac6670a127897.jpg" alt="Biblioteca">
        </div>
        <h2>Biblioteca</h2>
        <p>Crie, visualize, edite e organize todas as suas fichas. Personagens, criaturas, equipamentos e muito mais.</p>
      </a>

      <!-- Simulação -->
      <a href="{{ route('modosimulador') }}" class="card simulacao">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/f4/0d/e1/f40de1fcf937ed1c34830bb7b44fdecb.jpg" alt="Simulação">
        </div>
        <h2>Simulador</h2>
        <p>Entre em ação! Modo solo ou em grupo com ferramentas completas para suas sessões de RPG.</p>
      </a>

      <!-- Perfil -->
      <a href="{{ route('perfil') }}" class="card perfil">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg" alt="Perfil">
        </div>
        <h2>Perfil</h2>
        <p>Gerencie sua conta, visualize suas estatísticas e personalize sua experiência no Circuito RPG.</p>
      </a>
    </section>
  </main>

  <style>
    .logout-link {
      background: none;
      border: none;
      color: #ffd67b;
      cursor: pointer;
      font-weight: 600;
      text-decoration: underline;
      transition: color 0.3s;
      margin-left: 10px;
    }

    .logout-link:hover {
      color: #fff;
    }

    .alert-success {
      animation: slideDown 0.4s ease-out;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</body>
</html>
