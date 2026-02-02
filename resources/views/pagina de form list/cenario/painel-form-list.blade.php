<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="tipo">Tipo</th>
          <th data-coluna="ambientacao">Ambientação</th>
          <th data-coluna="periodo_temporal">Período Temporal</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $cenario)
          <tr>
            <td data-coluna="nome">{{ $cenario->nome }}</td>
            <td data-coluna="tipo">{{ $cenario->tipo }}</td>
            <td data-coluna="ambientacao">{{ $cenario->ambientacao }}</td>
            <td data-coluna="periodo_temporal">{{ $cenario->periodo_temporal }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'cenario', 'id' => $cenario->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'cenario', 'id' => $cenario->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('cenarios.destroy', $cenario->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este cenário?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-acao btn-excluir">
                    Excluir
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Nenhum cenário registrado. <a href="{{ route('biblioteca.create', 'cenario') }}" style="color: #3b82f6; text-decoration: underline;">Criar um agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>
