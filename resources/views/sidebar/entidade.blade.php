{{-- Importação do CSS da sidebar de botões --}}
<link rel="stylesheet" href="{{ asset('css/sidebar-botoes.css') }}">

<div class="sidebar-direita-box">
  <div class="sidebar-direita">
    <h3>Ações</h3>
    
    <div class="sidebar-botoes">
      {{-- Botões comuns --}}
      <a href="{{ url('/') }}" class="sidebar-btn btn-menu">Voltar ao Menu</a>
      <a href="{{ route($entidade . '.index') }}" class="sidebar-btn btn-lista">Voltar à Lista</a>

      {{-- Caso: Criar --}}
      @if (request()->routeIs($entidade . '.create'))
        <button type="submit" form="form-criar-{{ $entidade }}" class="sidebar-btn btn-atualizar">
          Salvar {{ ucfirst($entidade) }}
        </button>

      {{-- Caso: Editar --}}
      @elseif (request()->routeIs($entidade . '.edit'))
        <a href="{{ route($entidade . '.show', $objeto?->id) }}" class="sidebar-btn btn-visualizar">
          Visualizar {{ ucfirst($entidade) }}
        </a>

        <form action="{{ route($entidade . '.destroy', $objeto?->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="sidebar-btn btn-excluir">Excluir</button>
        </form>

        <button type="submit" form="form-editar-{{ $entidade }}" class="sidebar-btn btn-atualizar">
          Atualizar
        </button>

      {{-- Caso: Visualização --}}
      @elseif (request()->routeIs($entidade . '.show'))
        <form action="{{ route($entidade . '.edit', $objeto?->id) }}" method="GET">
          <button type="submit" class="sidebar-btn btn-atualizar">Editar</button>
        </form>

        <form action="{{ route($entidade . '.destroy', $objeto?->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="sidebar-btn btn-excluir">Excluir</button>
        </form>

        @if ($entidade === 'criaturas' && Route::has($entidade . '.exportar.pdf'))
          <a href="{{ route($entidade . '.exportar.pdf', $objeto?->id) }}" class="sidebar-btn btn-pdf">
            Exportar PDF
          </a>
        @endif
      @endif
    </div>
  </div>
</div>
