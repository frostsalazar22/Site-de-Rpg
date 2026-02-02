<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="tipo">Tipo</th>
          <th data-coluna="classe_usuario">Classe Usuária</th>
          <th data-coluna="nivel_necessario">Nível Necessário</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $habilidade)
          <tr>
            <td data-coluna="nome">{{ $habilidade->nome }}</td>
            <td data-coluna="tipo">{{ $habilidade->tipo }}</td>
            <td data-coluna="classe_usuario">{{ $habilidade->classe_usuario }}</td>
            <td data-coluna="nivel_necessario">{{ $habilidade->nivel_necessario }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'habilidade', 'id' => $habilidade->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'habilidade', 'id' => $habilidade->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('habilidades.destroy', $habilidade->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta habilidade?');">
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
              Nenhuma habilidade registrada. <a href="{{ route('biblioteca.create', 'habilidade') }}" style="color: #3b82f6; text-decoration: underline;">Criar uma agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>
