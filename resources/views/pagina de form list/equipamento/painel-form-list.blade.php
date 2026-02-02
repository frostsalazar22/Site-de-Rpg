<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="categoria">Categoria</th>
          <th data-coluna="raridade">Raridade</th>
          <th data-coluna="nivel_recomendado">Nível Recomendado</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $equipamento)
          <tr>
            <td data-coluna="nome">{{ $equipamento->nome }}</td>
            <td data-coluna="categoria">{{ $equipamento->categoria }}</td>
            <td data-coluna="raridade">{{ $equipamento->raridade }}</td>
            <td data-coluna="nivel_recomendado">{{ $equipamento->nivel_recomendado }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'equipamento', 'id' => $equipamento->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'equipamento', 'id' => $equipamento->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('equipamentos.destroy', $equipamento->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este equipamento?');">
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
              Nenhum equipamento registrado. <a href="{{ route('biblioteca.create', 'equipamento') }}" style="color: #3b82f6; text-decoration: underline;">Criar um agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>
