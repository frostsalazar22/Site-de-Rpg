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
      <span>Bem-vindo, Aventureiro!</span>
      <i class="icon-user"></i>
    </div>
  </header>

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
      <a href="{{ url('simulador') }}" class="card simulacao">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/f4/0d/e1/f40de1fcf937ed1c34830bb7b44fdecb.jpg" alt="Simulação">
        </div>
        <h2>Simulador</h2>
        <p>Entre em ação! Modo solo ou em grupo com ferramentas completas para suas sessões de RPG.</p>
      </a>

      <!-- Perfil -->
      <a href="{{ url('perfil') }}" class="card perfil">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg" alt="Perfil">
        </div>
        <h2>Perfil</h2>
        <p>Gerencie sua conta, visualize suas estatísticas e personalize sua experiência no Circuito RPG.</p>
      </a>
    </section>
  </main>
</body>
</html>
