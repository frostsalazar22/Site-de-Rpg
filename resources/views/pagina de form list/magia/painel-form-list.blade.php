<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="nivel">Nível</th>
          <th data-coluna="escola">Escola</th>
          <th data-coluna="classe_usuario">Classe Usuária</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $magia)
          <tr>
            <td data-coluna="nome">{{ $magia->nome }}</td>
            <td data-coluna="nivel">{{ $magia->nivel }}</td>
            <td data-coluna="escola">{{ $magia->escola }}</td>
            <td data-coluna="classe_usuario">{{ $magia->classe_usuario }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'magia', 'id' => $magia->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'magia', 'id' => $magia->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('magias.destroy', $magia->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta magia?');">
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
              Nenhuma magia registrada. <a href="{{ route('biblioteca.create', 'magia') }}" style="color: #3b82f6; text-decoration: underline;">Criar uma agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>
