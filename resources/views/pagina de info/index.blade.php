<!DOCTYPE html>
<html lang="pt-br" data-theme="{{ data_get(session('user'), 'dark_mode', false) ? 'dark' : 'light' }}" data-dark-mode="{{ data_get(session('user'), 'dark_mode', false) ? 'true' : 'false' }}" data-authenticated="{{ session('user') ? 'true' : 'false' }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Broken Forge — Plataforma de RPG</title>
  <!-- <link rel="stylesheet" href="{{ asset('css/pagina de info/pagina_informacao_escuro.css') }}"> -->
  <link rel="stylesheet" href="{{ asset('css/pagina de info/' . (data_get(session('user'), 'dark_mode', false) ? 'pagina_informacao_escuro.css' : 'pagina_informacao_claro.css')) }}">
  <link rel="stylesheet" href="{{ asset('css/theme-toggle/' . (data_get(session('user'), 'dark_mode', false) ? '_escuro.css' : '_claro.css')) }}">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ========== GRID DE FUNDO ANIMADO ========== -->
<div class="hud-grid"></div>
<div class="scan-line"></div>

<!-- ========== NAVEGAÇÃO FLUTUANTE ========== -->
<nav class="nav-hud">
  <div class="nav-brand">
    <span class="brand-icon">◆</span>
    <span class="brand-text">BROKEN<span class="accent">FORGE</span></span>
  </div>
  <div class="nav-links">
    <a href="{{ route('informacoes') }}" class="nav-link">Início</a>
    <a href="{{ route('info.autores') }}" class="nav-link">Sobre autores</a>
    <a href="{{ route('fichaoffline') }}" class="nav-link">Serviços</a>
    <!-- Apenas visual por enquanto; a troca de tema será implementada depois. -->
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Trocar tema">
      <span class="theme-toggle-icon" aria-hidden="true">☾</span>
      <span class="theme-toggle-copy">Trocar tema</span>
    </button>
  </div>
  <div class="nav-actions">
    @if (session('user'))
      <span class="nav-link nav-user">Olá, {{ data_get(session('user'), 'name') }}</span>
      <a href="{{ route('opcoes') }}" class="nav-link">Opções</a>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-link nav-logout">Sair</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="nav-link">Entrar</a>
      <a href="{{ route('register') }}" class="nav-link">Cadastrar</a>
    @endif
  </div>
  <div class="nav-mobile-toggle" id="navToggle">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ========== SEÇÃO 1: APRESENTAÇÃO ========== -->
<section class="hero-section" id="apresentacao">
  <div class="hero-particles"></div>
  
  <!-- Elementos decorativos de RPG -->
  <div class="rpg-decorations">
    <div class="floating-dice dice-1">
      <svg viewBox="0 0 100 100" class="d20">
        <polygon points="50,5 95,30 95,70 50,95 5,70 5,30" fill="none" stroke="currentColor" stroke-width="2"/>
        <polygon points="50,5 75,20 50,35 25,20" fill="none" stroke="currentColor" stroke-width="1"/>
        <text x="50" y="55" text-anchor="middle" fill="currentColor" font-size="24" font-family="Orbitron">20</text>
      </svg>
    </div>
    <div class="floating-dice dice-2">
      <svg viewBox="0 0 100 100" class="d20">
        <polygon points="50,5 95,30 95,70 50,95 5,70 5,30" fill="none" stroke="currentColor" stroke-width="2"/>
        <text x="50" y="55" text-anchor="middle" fill="currentColor" font-size="20" font-family="Orbitron">NAT</text>
      </svg>
    </div>
    <div class="magic-rune rune-1">◈</div>
    <div class="magic-rune rune-2">⬡</div>
    <div class="magic-rune rune-3">◇</div>
  </div>

  <div class="hero-content">
    <div class="hero-badge">
      <span class="badge-icon">⚔</span>
      A FORJA DIGITAL PARA RPG
      <span class="badge-icon">⚔</span>
    </div>
    
    <h1 class="hero-title">
      <span class="line-1">Broken</span>
      <span class="line-2">Forge</span>
      <span class="title-tagline">Uma forja quebrada ou Um mundo para reconstruir.</span>
    </h1>
    
    <p class="hero-subtitle">
      O Broken Forge é uma plataforma completa para criar, organizar e simular suas aventuras de RPG de mesa. <br>
      Aqui, mestres e jogadores encontram as ferramentas necessárias para reconstruir seus mundos e dar vida às suas campanhas.
    </p>
    
    <div class="hero-cta">
      <a href="{{ route('register') }}" class="btn-hud btn-large btn-primary">
        <span class="btn-glow"></span>
        <span class="btn-icon">⚡</span>
        COMEÇAR AGORA
      </a>
      <a href="#objetivo" class="btn-hud btn-large btn-ghost">
        SAIBA MAIS
      </a>
    </div>
  </div>
  
  <div class="hero-visual">
    <div class="portal-frame">
      <div class="portal-ring ring-outer"></div>
      <div class="portal-ring ring-middle"></div>
      <div class="portal-ring ring-inner"></div>
      <div class="portal-runes">
        <span class="portal-rune">ᚠ</span>
        <span class="portal-rune">ᚢ</span>
        <span class="portal-rune">ᚦ</span>
        <span class="portal-rune">ᚨ</span>
        <span class="portal-rune">ᚱ</span>
        <span class="portal-rune">ᚲ</span>
        <span class="portal-rune">ᚷ</span>
        <span class="portal-rune">ᚹ</span>
      </div>
      <div class="portal-core">
        <div class="hero-image-slider">
          <img src="{{ asset('imagens/sobre-projeto.jpg') }}" alt="Broken Forge" class="hero-image slide-img active">
          <img src="{{ asset('imagens/your-banner-image.jpg') }}" alt="Broken Forge" class="hero-image slide-img">
        </div>
        <div class="portal-glow"></div>
      </div>
    </div>
  </div>
  
</section>

<!-- ========== SEÇÃO 2: OBJETIVO DO SISTEMA ========== -->
<section class="section-objetivo" id="objetivo">
  <div class="section-header">
    <div class="section-tag">// VISÃO GERAL</div>
    <h2 class="section-title">Objetivo do <span class="accent">Sistema</span></h2>
  </div>
  <div class="objetivo-grid">
    <div class="objetivo-image">
      <div class="image-frame">
        <img src="{{ asset('imagens/imagem.png') }}" alt="Sistema Broken Forge" class="objetivo-img">
        <div class="image-scanline"></div>
      </div>
    </div>
    <div class="objetivo-main">
      <div class="objetivo-card card-glass">
        <div class="card-corner tl"></div>
        <div class="card-corner tr"></div>
        <div class="card-corner bl"></div>
        <div class="card-corner br"></div>
        <div class="objetivo-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="12" cy="12" r="10"/>
            <circle cx="12" cy="12" r="6"/>
            <circle cx="12" cy="12" r="2"/>
            <line x1="12" y1="2" x2="12" y2="6"/>
            <line x1="12" y1="18" x2="12" y2="22"/>
            <line x1="2" y1="12" x2="6" y2="12"/>
            <line x1="18" y1="12" x2="22" y2="12"/>
          </svg>
        </div>
        <h3>A Forja Quebrada</h3>
        <p>
          O <strong>Broken Forge</strong> representa uma forja que precisa ser reconstruída. Assim como uma forja serve para criar e transformar, o sistema reúne criação, organização e simulação de campanhas de RPG em uma única plataforma digital.
        </p>
      </div>
    </div>
    <div class="objetivo-features">
      <div class="feature-item">
        <div class="feature-icon">◇</div>
        <div class="feature-text">
          <strong>Mestres & Jogadores</strong>
          <span>Ferramentas completas para ambos os perfis</span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">◇</div>
        <div class="feature-text">
          <strong>Fichas Digitais</strong>
          <span>Criação e edição em tempo real</span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">◇</div>
        <div class="feature-text">
          <strong>Sessões ao Vivo</strong>
          <span>Simulação integrada com chat e dados</span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">◇</div>
        <div class="feature-text">
          <strong>Backup Inteligente</strong>
          <span>Exportação JSON com versionamento</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SEÇÃO 3: FUNÇÕES DAS PÁGINAS INTERNAS ========== -->
<section class="section-funcoes" id="funcoes">
  <div class="section-header">
    <div class="section-tag">// MÓDULOS</div>
    <h2 class="section-title">Funções <span class="accent">Internas</span></h2>
    <p class="section-desc">Navegue pelos principais módulos do sistema</p>
  </div>

  <div class="funcoes-showcase">
    <div class="showcase-track">
      <!-- Card 1 -->
      <article class="showcase-card">
        <div class="card-inner">
          <div class="card-frame">
            <div class="frame-corner fc-tl"></div>
            <div class="frame-corner fc-tr"></div>
            <div class="frame-corner fc-bl"></div>
            <div class="frame-corner fc-br"></div>
          </div>
          <div class="card-image">
            <img src="{{ asset('imagens/biblioteca.png') }}" alt="Biblioteca Digital">
            <div class="image-overlay"></div>
          </div>
          <div class="card-content">
            <div class="card-header">
              <span class="card-icon">📚</span>
              <h3>Biblioteca Digital</h3>
            </div>
            <div class="card-body">
              <p>Gerenciamento completo de entidades com CRUD total.</p>
              <ul class="card-list">
                <li>Criaturas, Personagens, Equipamentos</li>
                <li>Magias, Habilidades, Cenários</li>
                <li>3 modos de visualização</li>
                <li>Exportação PDF e JSON</li>
              </ul>
            </div>
          </div>
        </div>
      </article>

      <!-- Card 2 -->
      <article class="showcase-card">
        <div class="card-inner">
          <div class="card-frame">
            <div class="frame-corner fc-tl"></div>
            <div class="frame-corner fc-tr"></div>
            <div class="frame-corner fc-bl"></div>
            <div class="frame-corner fc-br"></div>
          </div>
          <div class="card-image">
            <img src="{{ asset('imagens/simulacao.png') }}" alt="Simulador de Sessão">
            <div class="image-overlay"></div>
          </div>
          <div class="card-content">
            <div class="card-header">
              <span class="card-icon">🎮</span>
              <h3>Simulador de Sessão</h3>
            </div>
            <div class="card-body">
              <p>Ambiente interativo para partidas em tempo real.</p>
              <ul class="card-list">
                <li>Painel de turnos e ações</li>
                <li>Mapa tático com grid</li>
                <li>Chat com rolagem de dados</li>
                <li>Controle de música e ambiente</li>
              </ul>
            </div>
          </div>
        </div>
      </article>

      <!-- Card 3 -->
      <article class="showcase-card">
        <div class="card-inner">
          <div class="card-frame">
            <div class="frame-corner fc-tl"></div>
            <div class="frame-corner fc-tr"></div>
            <div class="frame-corner fc-bl"></div>
            <div class="frame-corner fc-br"></div>
          </div>
          <div class="card-image">
            <img src="{{ asset('imagens/exportacao.png') }}" alt="Backup & Portabilidade">
            <div class="image-overlay"></div>
          </div>
          <div class="card-content">
            <div class="card-header">
              <span class="card-icon">💾</span>
              <h3>Backup & Portabilidade</h3>
            </div>
            <div class="card-body">
              <p>Sistema robusto de exportação e restauração.</p>
              <ul class="card-list">
                <li>Exportação total em JSON</li>
                <li>Versionamento de backup</li>
                <li>Restauração automática</li>
                <li>Preservação de histórico</li>
              </ul>
            </div>
          </div>
        </div>
      </article>

      <!-- Card 4 -->
      <article class="showcase-card">
        <div class="card-inner">
          <div class="card-frame">
            <div class="frame-corner fc-tl"></div>
            <div class="frame-corner fc-tr"></div>
            <div class="frame-corner fc-bl"></div>
            <div class="frame-corner fc-br"></div>
          </div>
          <div class="card-image">
            <img src="{{ asset('imagens/sobre-projeto.jpg') }}" alt="Manual Digital / API">
            <div class="image-overlay"></div>
          </div>
          <div class="card-content">
            <div class="card-header">
              <span class="card-icon">📖</span>
              <h3>Manual Digital / API</h3>
            </div>
            <div class="card-body">
              <p>Documentação integrada com dados estruturados.</p>
              <ul class="card-list">
                <li>Modelos oficiais de fichas</li>
                <li>Regras do sistema</li>
                <li>Consulta dinâmica</li>
                <li>Base padronizada</li>
              </ul>
            </div>
          </div>
        </div>
      </article>

      <!-- Card 5 -->
      <article class="showcase-card">
        <div class="card-inner">
          <div class="card-frame">
            <div class="frame-corner fc-tl"></div>
            <div class="frame-corner fc-tr"></div>
            <div class="frame-corner fc-bl"></div>
            <div class="frame-corner fc-br"></div>
          </div>
          <div class="card-image">
            <img src="{{ asset('imagens/perfil.png') }}" alt="Gerenciamento de Conta">
            <div class="image-overlay"></div>
          </div>
          <div class="card-content">
            <div class="card-header">
              <span class="card-icon">👤</span>
              <h3>Gerenciamento de Conta</h3>
            </div>
            <div class="card-body">
              <p>Controle total do perfil e segurança.</p>
              <ul class="card-list">
                <li>Autenticação criptografada</li>
                <li>Controle de sessão</li>
                <li>Estatísticas de uso</li>
                <li>Acesso rápido às fichas</li>
              </ul>
            </div>
          </div>
        </div>
      </article>
    </div>

    <div class="showcase-nav">
      <button class="nav-arrow nav-prev" id="prevCard">‹</button>
      <div class="nav-dots" id="navDots"></div>
      <button class="nav-arrow nav-next" id="nextCard">›</button>
    </div>
  </div>
</section>

<!-- ========== SEÇÃO 4: TECNOLOGIAS ========== -->
<section class="section-tech" id="tecnologias">
  <div class="section-header">
    <div class="section-tag">// STACK</div>
    <h2 class="section-title">Tecnologias <span class="accent">Utilizadas</span></h2>
  </div>

  <div class="tech-grid">
    <div class="tech-card">
      <div class="tech-icon">
        <svg viewBox="0 0 50 52" fill="currentColor"><path d="M49.626 11.564a.809.809 0 0 1 .028.209v10.972a.8.8 0 0 1-.402.694l-9.209 5.302V39.25c0 .286-.152.55-.4.694L20.42 51.01c-.044.025-.092.041-.14.058-.018.006-.035.017-.054.022a.805.805 0 0 1-.41 0c-.022-.006-.042-.018-.063-.026-.044-.016-.09-.03-.132-.054L.402 39.944A.801.801 0 0 1 0 39.25V6.334c0-.072.01-.142.028-.21.006-.023.02-.044.028-.067.015-.042.029-.085.051-.124.015-.026.037-.047.055-.071.023-.032.044-.065.071-.093.023-.023.053-.04.079-.06.029-.024.055-.05.088-.069h.001l9.61-5.533a.802.802 0 0 1 .8 0l9.61 5.533h.002c.032.02.059.045.088.068.026.02.055.038.078.06.028.029.048.062.072.094.017.024.04.045.054.071.023.04.036.082.052.124.008.023.022.044.028.068a.809.809 0 0 1 .028.209v20.559l8.008-4.611v-10.51c0-.07.01-.141.028-.208.007-.024.02-.045.028-.068.016-.042.03-.085.052-.124.015-.026.037-.047.054-.071.024-.032.044-.065.072-.093.023-.023.052-.04.078-.06.03-.024.056-.05.088-.069h.001l9.611-5.533a.801.801 0 0 1 .8 0l9.61 5.533c.034.02.06.045.09.068.025.02.054.038.077.06.028.029.048.062.072.094.018.024.04.045.054.071.023.039.036.082.052.124.009.023.022.044.028.068zm-1.574 10.718v-9.124l-3.363 1.936-4.646 2.675v9.124l8.01-4.611zm-9.61 16.505v-9.13l-4.57 2.61-13.05 7.448v9.216l17.62-10.144zM1.602 7.719v31.068L19.22 48.93v-9.214l-9.204-5.209-.003-.002-.004-.002c-.031-.018-.057-.044-.086-.066-.025-.02-.054-.036-.076-.058l-.002-.003c-.026-.025-.044-.056-.066-.084-.02-.027-.044-.05-.06-.078l-.001-.003c-.018-.03-.029-.066-.042-.1-.013-.03-.03-.058-.038-.09v-.001c-.01-.038-.012-.078-.016-.117-.004-.03-.012-.06-.012-.09v-21.483L4.965 9.654 1.602 7.72zm8.81-5.994L2.405 6.334l8.005 4.609 8.006-4.61-8.006-4.608zm4.164 28.764l4.645-2.674V7.719l-3.363 1.936-4.646 2.675v20.096l3.364-1.937zM39.243 7.164l-8.006 4.609 8.006 4.609 8.005-4.61-8.005-4.608zm-.801 10.605l-4.646-2.675-3.363-1.936v9.124l4.645 2.674 3.364 1.937v-9.124zM20.02 38.33l11.743-6.704 5.87-3.35-8-4.606-9.211 5.303-8.395 4.833 7.993 4.524z"/></svg>
      </div>
      <h4>Laravel</h4>
      <span>Framework MVC</span>
    </div>
    <div class="tech-card">
      <div class="tech-icon">
        <svg viewBox="0 0 128 128" fill="currentColor"><path d="M116.948 97.807c-6.863-.187-12.104.452-16.585 2.341-1.273.537-3.305.552-3.513 2.147.7.733.809 1.829 1.365 2.731 1.07 1.73 2.876 4.052 4.488 5.268 1.762 1.33 3.577 2.751 5.465 3.902 3.358 2.047 7.107 3.217 10.34 5.268 1.906 1.21 3.799 2.733 5.658 4.097.92.675 1.537 1.724 2.732 2.147v-.194c-.628-.8-.79-1.898-1.366-2.733l-2.537-2.537c-2.48-3.292-5.629-6.184-8.976-8.585-2.669-1.916-8.642-4.504-9.755-7.609l-.195-.195c1.892-.214 4.107-.898 5.854-1.367 2.934-.786 5.556-.583 8.585-1.365l4.097-1.171v-.78c-1.531-1.571-2.623-3.651-4.292-5.073-4.37-3.72-9.138-7.437-14.048-10.537-2.724-1.718-6.089-2.835-8.976-4.292-.971-.491-2.677-.746-3.318-1.562-1.517-1.932-2.342-4.382-3.511-6.633-2.449-4.717-4.854-9.868-7.024-14.831-1.48-3.384-2.447-6.72-4.293-9.756-8.86-14.567-18.396-23.358-33.169-32-3.144-1.838-6.929-2.563-10.929-3.513-2.145-.129-4.292-.26-6.438-.391-1.311-.546-2.673-2.149-3.902-2.927C17.811 4.565 5.257-2.16 1.633 6.682c-2.289 5.581 3.421 11.025 5.462 13.854 1.434 1.982 3.269 4.207 4.293 6.438.674 1.467.79 2.938 1.367 4.489 1.417 3.822 2.652 7.98 4.487 11.511.927 1.788 1.949 3.67 3.122 5.268.718.981 1.951 1.413 2.145 2.927-1.204 1.686-1.273 4.304-1.95 6.44-3.05 9.615-1.899 21.567 2.537 28.683 1.36 2.186 4.567 6.871 8.975 5.073 3.856-1.57 2.995-6.438 4.098-10.732.249-.973.096-1.689.585-2.341v.195l3.513 7.024c2.6 4.187 7.212 8.562 11.122 11.514 2.027 1.531 3.623 4.177 6.244 5.073v-.196h-.195c-.508-.791-1.303-1.119-1.951-1.755-1.527-1.497-3.225-3.358-4.487-5.073-3.556-4.827-6.698-10.11-9.561-15.609-1.368-2.627-2.557-5.523-3.709-8.196-.444-1.03-.438-2.589-1.364-3.122-1.263 1.958-3.122 3.542-4.098 5.854-1.561 3.696-1.762 8.204-2.341 12.878-.342.122-.19.038-.391.194-2.718-.655-3.672-3.452-4.683-5.853-2.554-6.07-3.029-15.842-.781-22.829.582-1.809 3.21-7.501 2.146-9.172-.508-1.666-2.184-2.63-3.121-3.903-1.161-1.574-2.319-3.646-3.124-5.464-2.09-4.731-3.066-10.044-5.267-14.828-1.053-2.287-2.832-4.602-4.293-6.634-1.617-2.253-3.429-3.912-4.683-6.635-.446-.968-1.051-2.518-.391-3.513.21-.671.508-.951 1.171-1.17 1.132-.873 4.284.29 5.462.779 3.129 1.3 5.741 2.538 8.392 4.098 1.273.75 2.61 2.198 4.097 2.537h1.756c2.747.631 5.824.195 8.391.975 4.536 1.378 8.601 3.523 12.292 5.854 11.246 7.102 20.442 17.21 26.732 29.269 1.012 1.942 1.45 3.794 2.341 5.854 1.798 4.153 4.063 8.426 5.852 12.488 1.786 4.052 3.526 8.141 6.05 11.513 1.327 1.772 6.451 2.723 8.781 3.708 1.632.689 4.307 1.409 5.854 2.34 2.953 1.782 5.815 3.903 8.586 5.855 1.383.975 5.64 3.116 5.852 4.879zM29.729 23.466c-1.431-.027-2.443.156-3.513.389v.195h.195c.683 1.402 1.888 2.306 2.731 3.513.65 1.367 1.301 2.732 1.952 4.097l.194-.193c1.209-.853 1.762-2.214 1.755-4.294-.484-.509-.555-1.147-.975-1.755-.556-.811-1.635-1.272-2.339-1.952z"/></svg>
      </div>
      <h4>MySQL</h4>
      <span>Banco Relacional</span>
    </div>
    <div class="tech-card">
      <div class="tech-icon">
        <svg viewBox="0 0 128 128" fill="currentColor"><path d="M75.701 65.603c-2.334-.768-5.694-.603-10.08-.603H48v23h18.844c2.944 0 5.012-.315 6.203-.535 2.099-.376 3.854-1.104 5.264-1.982 1.409-.876 2.568-2.205 3.478-3.881.908-1.676 1.363-3.637 1.363-5.83 0-2.568-.658-4.54-1.975-6.436-1.316-1.896-3.141-2.965-5.476-3.733zM73.282 55.087c2.317-.688 4.064-1.89 5.239-3.487 1.176-1.598 1.763-3.631 1.763-6.044 0-2.286-.549-4.314-1.646-6.054s-2.662-2.413-4.699-3.056c-2.037-.641-5.53-.446-10.48-.446H48v20h16.763c4.685 0 6.324-.207 8.519-.913zM126 18.625C126 9.443 118.557 2 109.375 2h-91.75C8.443 2 1 9.443 1 18.625v91.75C1 119.557 8.443 127 17.625 127h91.75c9.182 0 16.625-7.443 16.625-16.625v-91.75zm-35.447 66.12c-1.362 2.773-3.047 4.911-5.052 6.415-2.006 1.504-4.521 2.78-7.544 3.548C74.935 95.477 71.229 96 66.844 96H34V33h34.523c6.288.397 11.129 2.456 13.775 6.37 1.555 2.267 2.328 5.2 2.328 8.801 0 3.746-.96 6.549-2.883 8.852-1.078 1.289-2.652 2.461-4.716 3.509 3.473 1.172 6.066 3.014 7.786 5.528 1.719 2.514 2.579 5.559 2.579 9.143 0 3.736-.849 7.104-2.553 10.002z"/></svg>
      </div>
      <h4>Bootstrap</h4>
      <span>UI Responsiva</span>
    </div>
    <div class="tech-card">
      <div class="tech-icon">
        <svg viewBox="0 0 128 128" fill="currentColor"><path d="M2 1v125h125V1H2zm66.119 106.513c-1.845 3.749-5.367 6.212-9.448 7.401-6.271 1.44-12.269.619-16.731-2.059-2.986-1.832-5.318-4.652-6.901-7.901l9.52-5.83c.083.035.333.487.667 1.071 1.214 2.034 2.261 3.474 4.319 4.485 2.022.69 6.461 1.131 8.175-2.427 1.047-1.81.714-7.628.714-14.065C58.433 78.073 58.48 68 58.48 58h11.709c0 11 .06 21.418 0 32.152.025 6.58.596 12.446-2.07 17.361zm48.574-3.308c-4.07 13.922-26.762 14.374-35.83 5.176-1.916-2.165-3.117-3.296-4.26-5.795 4.819-2.772 4.819-2.772 9.508-5.485 2.547 3.915 4.902 6.068 9.139 6.949 5.748.702 11.531-1.273 10.234-7.378-1.333-4.986-11.77-6.199-18.873-11.531-7.211-4.843-8.901-16.611-2.975-23.335 1.975-2.487 5.343-4.343 8.877-5.235l3.688-.477c7.081-.143 11.507 1.727 14.756 5.355.49.467 1.991 2.51 2.597 3.449-3.814 2.602-3.814 2.602-9.423 5.91-1.882-2.972-3.503-4.262-7.066-4.361-3.778-.134-6.544 1.609-6.28 4.481.462 3.541 5.137 4.715 9.678 6.398 7.855 3.343 14.308 7.252 15.615 16.943.481 4.252.119 8.553-2.385 14.936z"/></svg>
      </div>
      <h4>JavaScript</h4>
      <span>Interatividade</span>
    </div>
    <div class="tech-card">
      <div class="tech-icon">
        <svg viewBox="0 0 128 128" fill="currentColor"><path d="M9.032 2l10.005 112.093 44.896 12.401 45.02-12.387L118.968 2H9.032zm89.126 26.539l-.627 7.172L97.255 39H44.59l1.257 14h50.156l-.383 4.333L93.76 85.837l-.299 3.389-29.431 8.164-.064.018-29.461-8.182-2.017-22.596h13.815l1.025 11.465 16.607 4.489 16.637-4.49 1.635-18.365H30.629L27.134 24H100.1l-.942 4.539z"/></svg>
      </div>
      <h4>HTML5 / CSS3</h4>
      <span>Estrutura & Estilo</span>
    </div>
  </div>
</section>

<!-- ========== SEÇÃO 5: FOOTER ========== -->
<footer class="main-footer" id="footer">
  <div class="footer-content">
    <div class="footer-brand">
      <span class="brand-icon">◆</span>
      <span>BROKEN<span class="accent">FORGE</span></span>
    </div>
    <div class="footer-copy">
      © {{ date('Y') }} Broken Forge — Todos os direitos reservados.
    </div>
    <div class="footer-links">
      <a href="{{ route('informacoes') }}">Início</a>
      <a href="{{ route('info.autores') }}">Autores</a>
      <a href="{{ route('fichaoffline') }}">Modo Livre</a>
    </div>
  </div>
  <div class="footer-glow"></div>
</footer>

<!-- ========== SCRIPTS ========== -->
<script src="{{ asset('js/pagina de info/pagina_informacao.js') }}"></script>
<script src="{{ asset('js/thema/thema.js') }}"></script>

</body>
</html>
