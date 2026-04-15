<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="tipo">Tipo</th>
          <th data-coluna="subtipo">Subtipo</th>
          <th data-coluna="tamanho">Tamanho</th>
          <th data-coluna="alinhamento">Alinhamento</th>
          <th data-coluna="classe_desafio">Classe de Desafio</th>
          <th data-coluna="categoria_perigo">Categoria Perigo</th>
          <th data-coluna="pontos_vida">Pontos de Vida</th>
          <th data-coluna="classe_armadura">Classe de Armadura</th>
          <th data-coluna="velocidade">Velocidade</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>
      <tbody>
        @forelse($entidades as $criatura)
          <tr>
            <td data-coluna="nome">{{ $criatura->nome }}</td>
            <td data-coluna="tipo">{{ $criatura->tipo }}</td>
            <td data-coluna="subtipo">{{ $criatura->subtipo ?? '-' }}</td>
            <td data-coluna="tamanho">{{ $criatura->tamanho ?? '-' }}</td>
            <td data-coluna="alinhamento">{{ $criatura->alinhamento ?? '-' }}</td>
            <td data-coluna="classe_desafio">{{ $criatura->classe_desafio }}</td>
            <td data-coluna="categoria_perigo">{{ $criatura->categoria_perigo ?? '-' }}</td>
            <td data-coluna="pontos_vida">{{ $criatura->pontos_vida ?? '-' }}</td>
            <td data-coluna="classe_armadura">{{ $criatura->classe_armadura ?? '-' }}</td>
            <td data-coluna="velocidade">{{ $criatura->velocidade ?? '-' }}</td>
            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]) }}" class="btn-acao btn-mostrar">Visualizar</a>
                <a href="{{ route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]) }}" class="btn-acao btn-editar">Editar</a>
                <form action="{{ route('criaturas.destroy', $criatura->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir esta criatura?');">@csrf @method('DELETE') <button type="submit" class="btn-acao btn-excluir">Excluir</button></form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="11" class="empty">
              Nenhuma criatura registrada.
              <a href="{{ route('biblioteca.create', 'criatura') }}" class="empty-link">Criar uma agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</aside>
