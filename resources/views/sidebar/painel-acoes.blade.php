
<link rel="stylesheet" href="{{ asset('css/formulario/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_acoes_simples_escuro.css' : 'painel_acoes_simples_claro.css')) }}">


<!-- 
<link rel="stylesheet" href="{{ asset('css/formulario/painel_acoes_simples_claro.css') }}"> 
<link rel="stylesheet" href="{{ asset('css/formulario/painel_acoes_simples_escuro.css') }}">
-->

<nav class="acoes-panel">
    {{-- BOTÕES COMUNS --}}
    @if (request()->routeIs('biblioteca.lista'))
        <a href="{{ route('opcoes') }}" class="acao-btn">
            <span class="acao-btn-icon">⬅</span>
            <span class="acao-btn-text">Voltar ao Menu</span>
        </a>
    @else
        <a href="{{ route('biblioteca.home') }}" class="acao-btn">
            <span class="acao-btn-icon">⬅</span>
            <span class="acao-btn-text">Voltar ao Menu</span>
        </a>
    @endif
    
    <a href="{{ route('biblioteca.lista', $tipoAtual ?? 'criatura') }}" class="acao-btn">
        <span class="acao-btn-icon">📄</span>
        <span class="acao-btn-text">Voltar à Lista</span>
    </a>
    @if (request()->routeIs('biblioteca.create'))
        <hr class="acoes-divisor">
        <button type="submit" form="form-criar-{{ $tipoAtual }}" class="acao-btn acao-create">
            <span class="acao-btn-icon">💾</span>
            <span class="acao-btn-text">Salvar {{ ucfirst($tipoAtual) }}</span>
        </button>

    {{-- CASO: EDITAR --}}
    @elseif (request()->routeIs('biblioteca.edit'))
        @php
            $entityInstance = $$tipoAtual ?? null;
            $entityId = $entityInstance?->id ?? 0;
            // Plural correto para português
            $plurais = [
                'personagem' => 'personagens',
                'criatura' => 'criaturas',
                'equipamento' => 'equipamentos',
                'magia' => 'magias',
                'habilidade' => 'habilidades',
                'cenario' => 'cenarios',
            ];
            $tipoPlural = $plurais[$tipoAtual] ?? $tipoAtual . 's';
            $destroyRoute = $tipoPlural . '.destroy';
        @endphp
        
        <a href="{{ route('biblioteca.show', [$tipoAtual, $entityId]) }}" class="acao-btn">
            <span class="acao-btn-icon">👁</span>
            <span class="acao-btn-text">Visualizar</span>
        </a>

        <hr class="acoes-divisor">

        <button type="submit" form="form-editar-{{ $tipoAtual }}" class="acao-btn acao-update">
            <span class="acao-btn-icon">✅</span>
            <span class="acao-btn-text">Atualizar</span>
        </button>

        <form action="{{ route($destroyRoute, $entityId) }}" method="POST" style="display:contents;">
            @csrf
            @method('DELETE')
            <button type="submit" class="acao-btn acao-excluir" onclick="return confirm('Tem certeza que deseja excluir?')">
                <span class="acao-btn-icon">🗑</span>
                <span class="acao-btn-text">Excluir</span>
            </button>
        </form>

    {{-- CASO: VISUALIZAR --}}
    @elseif (request()->routeIs('biblioteca.show'))
        @php
            $entityInstance = $$tipoAtual ?? null;
            $entityId = $entityInstance?->id ?? 0;
            // Plural correto para português
            $plurais = [
                'personagem' => 'personagens',
                'criatura' => 'criaturas',
                'equipamento' => 'equipamentos',
                'magia' => 'magias',
                'habilidade' => 'habilidades',
                'cenario' => 'cenarios',
            ];
            $tipoPlural = $plurais[$tipoAtual] ?? $tipoAtual . 's';
            $destroyRoute = $tipoPlural . '.destroy';
        @endphp
        
        <form action="{{ route('biblioteca.edit', [$tipoAtual, $entityId]) }}" method="GET" style="display:contents;">
            <button type="submit" class="acao-btn acao-update">
                <span class="acao-btn-icon">✏</span>
                <span class="acao-btn-text">Editar</span>
            </button>
        </form>

        <a href="{{ route($tipoPlural . '.exportar.pdf', $entityId) }}" class="acao-btn acao-pdf" target="_blank">
            <span class="acao-btn-icon">📄</span>
            <span class="acao-btn-text">Exportar PDF</span>
        </a>

        <hr class="acoes-divisor">

        <form action="{{ route($destroyRoute, $entityId) }}" method="POST" style="display:contents;" onsubmit="return confirm('Tem certeza que deseja excluir?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="acao-btn acao-excluir">
                <span class="acao-btn-icon">🗑</span>
                <span class="acao-btn-text">Excluir</span>
            </button>
        </form>

    {{-- CASO: LISTAGEM --}}
    @elseif (request()->routeIs('biblioteca.lista'))
        <a href="{{ route('biblioteca.create', $tipoAtual ?? 'criatura') }}" class="acao-btn acao-create">
            <span class="acao-btn-icon">➕</span>
            <span class="acao-btn-text">Novo {{ ucfirst($tipoAtual) }}</span>
        </a>
    @endif
</nav>
