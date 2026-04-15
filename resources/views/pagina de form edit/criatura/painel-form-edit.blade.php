<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form
  id="form-editar-criatura"
  action="{{ route('criaturas.update', $criatura->id) }}"
  method="POST"
  enctype="multipart/form-data"
>
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
    <h3 class="form-title">EDITAR CRIATURA</h3>

    <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" {{ $criatura->imagem_tipo === 'arquivo' ? 'checked' : '' }}>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url" {{ $criatura->imagem_tipo === 'url' ? 'checked' : '' }}>
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_arquivo" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_url" placeholder="https://exemplo.com/imagem.png" value="{{ $criatura->imagem_tipo === 'url' ? $criatura->imagem_valor : '' }}">
      </div>

        <div class="form-row">
          <label>Nome:</label>
          <input type="text" name="nome" required
            value="{{ old('nome', $criatura->nome) }}">
        </div>

        <div class="form-row">
          <label>Tipo:</label>
          <input type="text" name="tipo"
            value="{{ old('tipo', $criatura->tipo) }}">
        </div>

        <div class="form-row">
          <label>Subtipo:</label>
          <input type="text" name="subtipo"
            value="{{ old('subtipo', $criatura->subtipo) }}">
        </div>

        <div class="form-row">
          <label>Alinhamento:</label>
          <input type="text" name="alinhamento"
            value="{{ old('alinhamento', $criatura->alinhamento) }}">
        </div>

        <div class="form-row">
          <label>Classe de Desafio:</label>
          <input type="text" name="classe_desafio"
            value="{{ old('classe_desafio', $criatura->classe_desafio) }}">
        </div>

        <div class="form-row">
          <label>Categoria de Perigo:</label>
          <input type="text" name="categoria_perigo"
            value="{{ old('categoria_perigo', $criatura->categoria_perigo) }}">
        </div>
      </li>

      <!-- CARACTERÍSTICAS FÍSICAS -->
      <li class="form-section">
        <h4>Características Físicas</h4>

        <div class="form-row">
          <label>Tamanho:</label>
          <input type="text" name="tamanho"
            value="{{ old('tamanho', $criatura->tamanho) }}">
        </div>

        <div class="form-row">
          <label>Velocidade:</label>
          <input type="text" name="velocidade"
            value="{{ old('velocidade', $criatura->velocidade) }}">
        </div>

        <div class="form-row">
          <label>Peso e Altura:</label>
          <input type="text" name="peso_altura"
            value="{{ old('peso_altura', $criatura->peso_altura) }}">
        </div>

        <div class="form-row">
          <label>Pontos de Vida:</label>
          <input type="text" name="pontos_vida"
            value="{{ old('pontos_vida', $criatura->pontos_vida) }}">
        </div>

        <div class="form-row">
          <label>Classe de Armadura:</label>
          <input type="text" name="classe_armadura"
            value="{{ old('classe_armadura', $criatura->classe_armadura) }}">
        </div>

        <div class="form-row">
          <label>Aparência:</label>
          <textarea name="aparencia">{{ old('aparencia', $criatura->aparencia) }}</textarea>
        </div>

        <div class="form-row">
          <label>Presença Ambiental:</label>
          <textarea name="presenca_ambiental">{{ old('presenca_ambiental', $criatura->presenca_ambiental) }}</textarea>
        </div>

        <div class="form-row">
          <label>Localização Preferida:</label>
          <input type="text" name="localizacao_preferida"
            value="{{ old('localizacao_preferida', $criatura->localizacao_preferida) }}">
        </div>
      </li>

      <!-- ATRIBUTOS -->
      <li class="form-section">
        <h4>Atributos</h4>

        <div class="atributos-row">
          @foreach (['for','des','con','int','sab','car'] as $attr)
            <div class="atributo">
              <label>{{ strtoupper($attr) }}</label>
              <span>=</span>
              <input type="number" name="{{ $attr }}"
                value="{{ old($attr, $criatura->$attr) }}">
            </div>
          @endforeach
        </div>
      </li>

      <!-- MECÂNICAS -->
      <li class="form-section">
        <h4>Mecânicas Gerais</h4>

        <div class="form-row">
          <label>Iniciativa:</label>
          <input type="text" name="iniciativa"
            value="{{ old('iniciativa', $criatura->iniciativa) }}">
        </div>

        <div class="form-row">
          <label>Sentidos:</label>
          <textarea name="sentidos">{{ old('sentidos', $criatura->sentidos) }}</textarea>
        </div>

        <div class="form-row">
          <label>Percepção Passiva:</label>
          <input type="text" name="percepcao_passiva"
            value="{{ old('percepcao_passiva', $criatura->percepcao_passiva) }}">
        </div>

        <div class="form-row">
          <label>Idiomas:</label>
          <input type="text" name="idiomas"
            value="{{ old('idiomas', $criatura->idiomas) }}">
        </div>

        <div class="form-row">
          <label>Forma de Comunicação:</label>
          <textarea name="forma_comunicacao">{{ old('forma_comunicacao', $criatura->forma_comunicacao) }}</textarea>
        </div>
      </li>

      <!-- RESISTÊNCIAS -->
      <li class="form-section">
        <h4>Resistências</h4>

        @foreach (['resistencias','imunidades','vulnerabilidades','pericias'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst($campo) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach

        <div class="form-row">
          <label>Testes de Resistência:</label>
          <input type="text" name="testes_resistencia"
            value="{{ old('testes_resistencia', $criatura->testes_resistencia) }}">
        </div>
      </li>

      <!-- LORE -->
      <li class="form-section">
        <h4>Comportamento e Lore</h4>

        @foreach (['origem','motivacoes','habito_social','impacto_mundo'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

      <!-- AÇÕES -->
      <li class="form-section">
        <h4>Ações</h4>

        @foreach (['ataques_comuns','acoes_especiais','acoes_lendarias'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

      <!-- RECOMPENSAS -->
      <li class="form-section">
        <h4>Recompensas</h4>

        @foreach (['tesouro','conhecimento_obtido','beneficios_temporarios'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

      <!-- NOTAS -->
      <li class="form-section">
        <h4>Notas Finais</h4>

        @foreach (['notas_opcionais','evolucao','impacto_ambiente'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

    </ul>
  </aside>
</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
