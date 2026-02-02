<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="raca">Raça</th>
          <th data-coluna="classe">Classe</th>
          <th data-coluna="nivel">Nível</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $personagem)
          <tr>
            <td data-coluna="nome">{{ $personagem->nome }}</td>
            <td data-coluna="raca">{{ $personagem->raca }}</td>
            <td data-coluna="classe">{{ $personagem->classe }}</td>
            <td data-coluna="nivel">{{ $personagem->nivel }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'personagem', 'id' => $personagem->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'personagem', 'id' => $personagem->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('personagems.destroy', $personagem->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este personagem?');">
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
              Nenhum personagem registrado. <a href="{{ route('biblioteca.create', 'personagem') }}" style="color: #3b82f6; text-decoration: underline;">Criar um agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>
