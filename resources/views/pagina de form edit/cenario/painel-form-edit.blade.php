<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form
  id="form-editar-cenario"
  action="{{ route('cenarios.update', $cenario->id) }}"
  method="POST"
  enctype="multipart/form-data"
>
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
  <h3 class="form-title">EDITAR CENÁRIO</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" {{ $cenario->imagem_tipo === 'arquivo' ? 'checked' : '' }}>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url" {{ $cenario->imagem_tipo === 'url' ? 'checked' : '' }}>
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
        <input type="url" name="imagem_url" placeholder="https://exemplo.com/imagem.png" value="{{ $cenario->imagem_tipo === 'url' ? $cenario->imagem_valor : '' }}">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" placeholder="Nome do cenário" value="{{ old('nome', $cenario->nome) }}">
      </div>

      <div class="form-row">
        <label>Tipo:</label>
        <input type="text" name="tipo" placeholder="Cidade, Região, Reino, Masmorra" value="{{ old('tipo', $cenario->tipo) }}">
      </div>

      <div class="form-row">
        <label>Ambientação:</label>
        <input type="text" name="ambientacao" placeholder="Fantasia medieval, futurista, sombria" value="{{ old('ambientacao', $cenario->ambientacao) }}">
      </div>

      <div class="form-row">
        <label>Período Temporal:</label>
        <input type="text" name="periodo_temporal" placeholder="Era antiga, idade das trevas, pós-guerra" value="{{ old('periodo_temporal', $cenario->periodo_temporal) }}">
      </div>
    </li>

    <!-- GEOGRAFIA E AMBIENTE -->
    <li class="form-section">
      <h4>Geografia e Ambiente</h4>

      <div class="form-row">
        <label>Descrição Física:</label>
        <textarea name="descricao_fisica" placeholder="Terreno, relevo, paisagens">{{ old('descricao_fisica', $cenario->descricao_fisica) }}</textarea>
      </div>

      <div class="form-row">
        <label>Clima:</label>
        <input type="text" name="clima" placeholder="Frio, tropical, árido" value="{{ old('clima', $cenario->clima) }}">
      </div>

      <div class="form-row">
        <label>Recursos Naturais:</label>
        <textarea name="recursos_naturais" placeholder="Minérios, florestas, rios">{{ old('recursos_naturais', $cenario->recursos_naturais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Locais Importantes:</label>
        <textarea name="locais_importantes" placeholder="Cidades, ruínas, templos">{{ old('locais_importantes', $cenario->locais_importantes) }}</textarea>
      </div>
    </li>

    <!-- POPULAÇÃO E CULTURA -->
    <li class="form-section">
      <h4>População e Cultura</h4>

      <div class="form-row">
        <label>Raças e Espécies:</label>
        <textarea name="racas_especies" placeholder="Humanos, elfos, criaturas nativas">{{ old('racas_especies', $cenario->racas_especies) }}</textarea>
      </div>

      <div class="form-row">
        <label>Sociedade:</label>
        <textarea name="sociedade" placeholder="Estrutura social, castas, governo">{{ old('sociedade', $cenario->sociedade) }}</textarea>
      </div>

      <div class="form-row">
        <label>Crenças e Religião:</label>
        <textarea name="crencas_religiao" placeholder="Deuses, cultos, dogmas">{{ old('crencas_religiao', $cenario->crencas_religiao) }}</textarea>
      </div>

      <div class="form-row">
        <label>Línguas e Costumes:</label>
        <textarea name="linguas_costumes" placeholder="Idiomas falados e tradições">{{ old('linguas_costumes', $cenario->linguas_costumes) }}</textarea>
      </div>
    </li>

    <!-- HISTÓRIA E POLÍTICA -->
    <li class="form-section">
      <h4>História e Política</h4>

      <div class="form-row">
        <label>Eventos Importantes:</label>
        <textarea name="eventos_importantes" placeholder="Guerras, catástrofes, descobertas">{{ old('eventos_importantes', $cenario->eventos_importantes) }}</textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Atuais:</label>
        <textarea name="conflitos_atuais" placeholder="Guerras, rebeliões, crises">{{ old('conflitos_atuais', $cenario->conflitos_atuais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Líderes e Personagens:</label>
        <textarea name="lideres_personagens" placeholder="Reis, líderes, NPCs chave">{{ old('lideres_personagens', $cenario->lideres_personagens) }}</textarea>
      </div>

      <div class="form-row">
        <label>Alianças e Inimizades:</label>
        <textarea name="aliancas_inimizades" placeholder="Reinos aliados ou inimigos">{{ old('aliancas_inimizades', $cenario->aliancas_inimizades) }}</textarea>
      </div>
    </li>

    <!-- MAGIA E TECNOLOGIA -->
    <li class="form-section">
      <h4>Magia e Tecnologia</h4>

      <div class="form-row">
        <label>Nível Tecnológico:</label>
        <input type="text" name="nivel_tecnologico" placeholder="Primitivo, medieval, avançado" value="{{ old('nivel_tecnologico', $cenario->nivel_tecnologico) }}">
      </div>

      <div class="form-row">
        <label>Presença de Magia:</label>
        <input type="text" name="presenca_magia" placeholder="Alta, média, rara, proibida" value="{{ old('presenca_magia', $cenario->presenca_magia) }}">
      </div>

      <div class="form-row">
        <label>Instituições Mágicas / Científicas:</label>
        <textarea name="instituicoes_magicas_cientificas">{{ old('instituicoes_magicas_cientificas', $cenario->instituicoes_magicas_cientificas) }}</textarea>
      </div>
    </li>

    <!-- AMEAÇAS E DESAFIOS -->
    <li class="form-section">
      <h4>Ameaças e Desafios</h4>

      <div class="form-row">
        <label>Inimigos Comuns:</label>
        <textarea name="inimigos_comuns">{{ old('inimigos_comuns', $cenario->inimigos_comuns) }}</textarea>
      </div>

      <div class="form-row">
        <label>Perigos Naturais:</label>
        <textarea name="perigos_naturais">{{ old('perigos_naturais', $cenario->perigos_naturais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Internos:</label>
        <textarea name="conflitos_internos">{{ old('conflitos_internos', $cenario->conflitos_internos) }}</textarea>
      </div>

      <div class="form-row">
        <label>Mistérios e Segredos:</label>
        <textarea name="misterios_segredos">{{ old('misterios_segredos', $cenario->misterios_segredos) }}</textarea>
      </div>
    </li>

    <!-- EXPLORAÇÃO E INTERAÇÃO -->
    <li class="form-section">
      <h4>Exploração e Interação</h4>

      <div class="form-row">
        <label>Locais para Aventuras:</label>
        <textarea name="locais_aventuras">{{ old('locais_aventuras', $cenario->locais_aventuras) }}</textarea>
      </div>

      <div class="form-row">
        <label>NPCs Importantes:</label>
        <textarea name="npcs_importantes">{{ old('npcs_importantes', $cenario->npcs_importantes) }}</textarea>
      </div>

      <div class="form-row">
        <label>Recursos para Jogadores:</label>
        <textarea name="recursos_jogadores">{{ old('recursos_jogadores', $cenario->recursos_jogadores) }}</textarea>
      </div>

      <div class="form-row">
        <label>Recompensas e Tesouros:</label>
        <textarea name="recompensas_tesouros">{{ old('recompensas_tesouros', $cenario->recompensas_tesouros) }}</textarea>
      </div>
    </li>

  </ul>
</aside>
</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
