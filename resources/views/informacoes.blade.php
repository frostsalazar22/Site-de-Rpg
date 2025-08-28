@extends('layouts.informacoes')

@section('title', 'Informações')

@section('content')

<link rel="stylesheet" href="{{ asset('css/pagina_informacao.css') }}">

<!-- Slick Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

<!-- Slick Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<!-- Cabeçalho principal -->
<header class="main-header">
  <div class="logo">Circuito RPG</div>

  <!-- Botão Hamburguer -->
  <div class="menu-toggle" id="menu-toggle">☰</div>

  <nav class="main-nav" id="main-nav">
    <a href="#">Início</a>
    <a href="#">Sobre</a>
    <a href="#">Serviços</a>
    <a href="#">Depoimentos</a>

    <!-- Botões -->
    <a href="#" class="nav-btn">Login</a>
    <a href="#" class="nav-btn">Cadastro</a>
    <a href="{{ route('opcoes') }}" class="nav-btn">Ir para Opções</a>
  </nav>
</header>

<!-- Banner principal -->
<section class="hero-banner">
  <div class="hero-overlay">
    <h1>Propriedades Interativas</h1>
    <p>Explore infinitas possibilidades criativas</p>
  </div>
</section>

<!-- Seção "Sobre" -->
<section class="about-section">
  <div class="about-content">
    <!-- Imagem -->
    <div class="about-image">
      <img src="https://i.pinimg.com/736x/cd/a9/94/cda994d127d682eaa102f5c481861b61.jpg" alt="Imagem sobre o projeto">
    </div>

    <!-- Texto -->
    <div class="about-text">
      <h2>Sobre o Projeto</h2>
      <p>
        Este é um sistema privado de RPG, criado em Laravel, que oferece uma plataforma completa para criação, gestão e simulação de campanhas.
        O foco está em oferecer ferramentas práticas para mestres e jogadores, permitindo total controle sobre personagens, criaturas, equipamentos e mais.
      </p>
    </div>
  </div>
</section>

<!-- Funcionalidades -->
<section class="py-5 bg-dark text-white">
  <div class="container text-center">
    <h2 class="mb-4">Funcionalidades Principais</h2>

    <!-- Carrossel de Funcionalidades -->
    <div id="funcionalidadesCarousel" class="carousel-container">
      <div class="carousel">
        <!-- Card 1 -->
        <div class="carousel-item">
          <h5>📋 Criar Fichas</h5>
          <p>Monte fichas completas de criaturas, personagens e magias.</p>
        </div>
        <!-- Card 2 -->
        <div class="carousel-item">
          <h5>📂 Listar Fichas</h5>
          <p>Acesse rapidamente suas criações organizadas em cards.</p>
        </div>
        <!-- Card 3 -->
        <div class="carousel-item">
          <h5>✏️ Editar / Excluir</h5>
          <p>Atualize ou remova informações com facilidade e segurança.</p>
        </div>
        <!-- Card 4 -->
        <div class="carousel-item">
          <h5>📤 Exportar PDF</h5>
          <p>Salve suas fichas em PDF para imprimir ou compartilhar.</p>
        </div>
        <!-- Card 5 -->
        <div class="carousel-item">
          <h5>📚 Biblioteca com Sidebar</h5>
          <p>Uma área separada com navegação exclusiva para organizar suas criações.</p>
        </div>
        <!-- Card 6 -->
        <div class="carousel-item">
          <h5>🎮 Simulação</h5>
          <p>Escolha entre modos solo ou em grupo para simular combates e ações.</p>
        </div>
        <!-- Card 7 -->
        <div class="carousel-item">
          <h5>👤 Gerenciamento de Perfil</h5>
          <p>Controle sua conta, preferências e fichas com total autonomia.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Exportação -->
<section class="py-5 bg-light text-dark">
  <div class="container text-center">
    <h2 class="mb-4">Importação e Exportação de Dados via Seeder</h2>

    <!-- Container para o texto e a imagem -->
    <div class="export-container">
      <!-- Texto explicativo -->
      <div class="export-text">
        <p>Com um simples comando, você pode importar ou exportar todos os dados do sistema.</p>
        <code class="d-block mb-3">php artisan db:seed --class=GuiaRPGSeeder</code>
        <p>Arquivo salvo em: <code>database/seeders/GuiaRPGSeeder.php</code></p>
      </div>

      <!-- Imagem -->
      <div class="export-image">
        <img src="https://i.pinimg.com/736x/57/67/10/5767104b0f365433411df189e3e212a0.jpg" alt="Exportação de dados">
      </div>
    </div>
  </div>
</section>

<!-- Tecnologias -->
<section class="py-5 bg-dark text-white text-center">
  <div class="container">
    <h2 class="mb-4">Tecnologias Utilizadas</h2>
    <ul class="list-unstyled">
      <li class="tech-item"><span class="tech-icon">✔️</span> Laravel</li>
      <li class="tech-item"><span class="tech-icon">✔️</span> XAMPP</li>
      <li class="tech-item"><span class="tech-icon">✔️</span> MySQL</li>
      <li class="tech-item"><span class="tech-icon">✔️</span> Bootstrap</li>
    </ul>
  </div>
</section>

<!-- Status -->
<section class="py-5 bg-light text-dark text-center">
  <div class="container">
    <h2 class="mb-4">Status do Projeto</h2>
    <p>Todos os módulos estão com o CRUD completo e suporte à exportação PDF e Seeder.</p>
    <ul class="list-unstyled">
      <li>✅ Criaturas</li>
      <li>✅ Equipamentos</li>
      <li>✅ Personagens</li>
      <li>✅ Magias</li>
      <li>✅ Habilidades</li>
      <li>✅ Cenários</li>
    </ul>
  </div>
</section>

<!-- Rodapé -->
<footer class="text-center py-3 bg-dark text-white">
  <p class="mb-0">© {{ date('Y') }} Circuito RPG — Todos os direitos reservados.</p>
</footer>

<script src="{{ asset('js/pagina_informacao.js') }}"></script>

@endsection
