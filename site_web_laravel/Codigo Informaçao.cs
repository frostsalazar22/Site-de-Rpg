r.php
├── public/
│   └── css/
│       ├── pagina_informacao.css
│   └── js/
│       └── pagina_informacao.js
├── resources/
│       ├── informacoes.blade.php
```






informacoes.blade.php(@extends('layouts.informacoes')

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
      <img src="{{ asset('imagens/sobre-projeto.jpg') }}" alt="Imagem sobre o projeto">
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
        <img src="{{ asset('imagens/exportacao.png') }}" alt="Exportação de dados">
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
)
pagina_informacao.css(/* RESET E BASE */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background-color: #101820;
  font-family: 'Segoe UI', Tahoma, sans-serif;
  color: #ffffff;
  line-height: 1.6;
  overflow-x: hidden;
}

a {
  color: #fff;
  text-decoration: none;
  transition: color 0.3s ease;
}

.container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 2rem;
}

h1, h2, h3, h4 {
  font-weight: 600;
  line-height: 1.3;
}


/* HERO BANNER */
.hero-banner {
  background: url('/imagens/your-banner-image.jpg') center center/cover no-repeat;
  position: relative;
  height: clamp(280px, 40vw, 450px);
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 1rem;
}

.hero-overlay {
  background-color: rgba(16, 24, 32, 0.9);
  padding: 2rem 3rem;
  border-radius: 20px;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
  max-width: 700px;
  width: 90%;
}

.hero-overlay h1 {
  font-size: clamp(1.8rem, 4vw, 2.5rem);
  margin-bottom: 1rem;
  font-weight: bold;
}

.hero-overlay p {
  font-size: clamp(1rem, 2vw, 1.3rem);
  color: #ccc;
}


/* CABEÇALHO PRINCIPAL */
.main-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #1a242f;
  padding: 1.2rem 3rem;
  font-family: 'Segoe UI', sans-serif;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
}

.logo {
  font-size: clamp(1.5rem, 2.5vw, 2rem);
  font-weight: bold;
  color: #f5e9d2;
}

.main-nav {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.main-nav a {
  color: #f5e9d2;
  font-weight: 600;
  position: relative;
  font-size: clamp(0.9rem, 1.5vw, 1rem);
}

.main-nav a::after {
  content: "";
  display: block;
  width: 0%;
  height: 2px;
  background-color: #ffd67b;
  transition: width 0.3s ease-in-out;
  margin-top: 4px;
}

.main-nav a:hover::after,
.main-nav a:focus::after {
  width: 100%;
}

/* Botões do cabeçalho */
.nav-btn {
  background-color: transparent;
  border: 1px solid #ffd67b;
  color: #ffd67b;
  padding: 0.4rem 0.9rem;
  border-radius: 5px;
  font-size: 0.95rem;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.nav-btn:hover,
.nav-btn:focus {
  background-color: #ffd67b;
  color: #1a242f;
}

/* Botão hamburguer (desktop: escondido) */
.menu-toggle {
  background: red; /* debug */
  cursor: pointer;
  color: #ffd67b;
  font-size: 2rem;
}



/* Menu responsivo */
@media screen and (max-width: 768px) {
  .main-nav {
    display: none;
    flex-direction: column;
    gap: 1rem;
    position: absolute;
    top: 70px;
    right: 20px;
    background-color: #1a242f;
    padding: 1rem 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.4);
  }

  .main-nav.active {
    display: flex;
  }

  .menu-toggle {
    display: block;
  }
}


/* SEÇÕES */
section {
  padding: clamp(2rem, 5vw, 4rem) 0;
  border-bottom: 1px solid #1f2a37;
}

.bg-dark {
  background-color: #101820;
}

.bg-light {
  background-color: #1a1f26;
}

section h2 {
  font-size: clamp(1.5rem, 3vw, 2rem);
  margin-bottom: 2rem;
  text-align: center;
}

section p, section li {
  font-size: clamp(1rem, 1.5vw, 1.1rem);
  line-height: 1.7;
  color: #dcdcdc;
}


/* SEÇÃO SOBRE */
.about-section {
  background-color: #1A1F26;
}

.about-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 2rem;
  max-width: 1200px;
  margin: 0 auto;
  flex-wrap: wrap;
}

.about-image {
  flex: 1 1 40%;
  min-width: 250px;
}

.about-image img {
  width: 100%;
  height: auto;
  border-radius: 10px;
  object-fit: cover;
}

.about-text {
  flex: 1 1 55%;
  min-width: 250px;
  text-align: left;
}

.about-text h2 {
  font-size: clamp(1.6rem, 2.5vw, 2rem);
  margin-bottom: 1.5rem;
}

/* RESPONSIVIDADE SOBRE */
@media screen and (max-width: 768px) {
  .about-content {
    flex-direction: column;
    text-align: center;
  }

  .about-image,
  .about-text {
    flex: 1 1 100%;
  }
}


/* CARROSSEL */
.carousel-container {
  position: relative;
  margin-top: 2rem;
}

.carousel {
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  width: 100%;
}

.carousel-item {
  background-color: #1f2a37;
  padding: 1.5rem;
  border-radius: 10px;
  text-align: center;
  transition: transform 0.3s ease;
  margin: 0 10px;
  margin-bottom: 20px;
  flex: 0 0 23%;
  box-sizing: border-box;
  max-width: 100%;
}

.carousel-item h5 {
  font-size: clamp(1rem, 1.5vw, 1.2rem);
  margin-bottom: 1rem;
  font-weight: 600;
}

.carousel-item p {
  font-size: clamp(0.9rem, 1.3vw, 1rem);
  line-height: 1.5;
  color: #ddd;
}

@media screen and (max-width: 1024px) {
  .carousel-item {
    flex: 0 0 45%;
  }
}

@media screen and (max-width: 768px) {
  .carousel-item {
    flex: 0 0 80%;
  }
}

@media screen and (max-width: 576px) {
  .carousel-item {
    flex: 0 0 90%;
  }
}


/* EXPORTAÇÃO */
.export-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 2rem;
  flex-wrap: wrap;
}

.export-image {
  max-width: 45%;
  text-align: center;
}

.export-image img {
  width: 100%;
  height: auto;
  border-radius: 8px;
}

.export-text {
  max-width: 50%;
  text-align: left;
}

.export-text code {
  display: block;
  font-size: 1.1rem;
  background-color: #e9ecef;
  color: #343a40;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  margin-bottom: 1rem;
  width: fit-content;
}

@media screen and (max-width: 768px) {
  .export-container {
    flex-direction: column;
    text-align: center;
  }

  .export-image,
  .export-text {
    max-width: 90%;
  }
}


/* TECNOLOGIAS */
.tech-item {
  font-size: clamp(1rem, 1.5vw, 1.2rem);
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.tech-icon {
  font-size: 1.5rem;
  color: #ffd67b;
}

/* RODAPÉ */
footer {
  background-color: #0d1218;
  color: #aaa;
  text-align: center;
  padding: 1.5rem;
  font-size: 0.9rem;
  margin-top: 3rem;
}


/* ULTRA-WIDE (telas muito grandes >1600px) */
@media (min-width: 1600px) {
  .container,
  .about-content,
  .export-container {
    max-width: 1400px;
    margin: 0 auto;
  }

  section {
    padding-left: 10%;
    padding-right: 10%;
  }
}
)
pagina_informacao.js(// Espera o DOM carregar
document.addEventListener("DOMContentLoaded", () => {
  // === MENU HAMBÚRGUER ===
  const toggle = document.getElementById("menu-toggle");
  const nav = document.getElementById("main-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      nav.classList.toggle("active");
    });
  }

  // === CARROSSEL DE FUNCIONALIDADES (Slick) ===
  if (window.jQuery) {
    $('#funcionalidadesCarousel .carousel').slick({
      slidesToShow: 4,       // Mostra 4 cards por vez
      slidesToScroll: 1,     // Desliza 1 card por vez
      infinite: true,        // Loop infinito
      speed: 800,            // Velocidade de transição
      autoplay: true,        // Ativa o autoplay
      autoplaySpeed: 3000,   // Intervalo de 3 segundos
      draggable: true,       // Permite arrastar
      centerMode: false,     
      focusOnSelect: true,  
      variableWidth: false,  
      responsive: [
        {
          breakpoint: 1024,  // Tablets
          settings: {
            slidesToShow: 2,
            slidesToScroll: 1
          }
        },
        {
          breakpoint: 768,   // Celulares
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1
          }
        }
      ]
    });
  } else {
    console.error("jQuery não carregado: o carrossel não será inicializado.");
  }
});
)
