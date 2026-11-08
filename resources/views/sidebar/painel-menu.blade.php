<link rel="stylesheet" href="{{ asset('css/formulario/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_menu_escuro.css' : 'painel_menu_claro.css')) }}"> 
<link rel="stylesheet" href="{{ asset('css/theme-toggle/' . (data_get(session('user'), 'dark_mode', false) ? '_escuro.css' : '_claro.css')) }}">

<aside class="panel panel-menu">
    <div class="menu-header">
        <h3 class="menu-title">Formulários</h3>
        <p class="menu-subtitle">Criação de Entidades</p>
    </div>

    <nav class="menu-lista">
        <a href="{{ route('biblioteca.home') }}" class="menu-link menu-link-back">
            ← Voltar ao Menu
        </a>

        <div class="menu-section">
            <span class="menu-section-title">Menu para Criaçao de Fichas</span>

            <a href="{{ route('biblioteca.create', 'personagem') }}" class="menu-link {{ $tipoAtual === 'personagem' ? 'ativo' : '' }}">Personagens</a>
            <a href="{{ route('biblioteca.create', 'equipamento') }}" class="menu-link {{ $tipoAtual === 'equipamento' ? 'ativo' : '' }}">Equipamentos</a>
            <a href="{{ route('biblioteca.create', 'magia') }}" class="menu-link {{ $tipoAtual === 'magia' ? 'ativo' : '' }}">Magias</a>
            <a href="{{ route('biblioteca.create', 'criatura') }}" class="menu-link {{ $tipoAtual === 'criatura' ? 'ativo' : '' }}">Criaturas</a>
            <a href="{{ route('biblioteca.create', 'habilidade') }}" class="menu-link {{ $tipoAtual === 'habilidade' ? 'ativo' : '' }}">Habilidades</a>
            <a href="{{ route('biblioteca.create', 'cenario') }}" class="menu-link {{ $tipoAtual === 'cenario' ? 'ativo' : '' }}">Cenários</a>
        </div>
    </nav>
        <!-- Apenas visual por enquanto; a troca de tema será implementada depois. -->
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Trocar tema">
      <span class="theme-toggle-icon" aria-hidden="true">☾</span>
      <span class="theme-toggle-copy">Trocar tema</span>
    </button>

</aside>
