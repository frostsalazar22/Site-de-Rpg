<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($criatura->imagem_tipo === 'arquivo' && $criatura->imagem_valor)
        <img src="{{ asset('storage/' . $criatura->imagem_valor) }}" alt="{{ $criatura->nome }}">
      @elseif($criatura->imagem_tipo === 'url' && $criatura->imagem_valor)
        <img src="{{ $criatura->imagem_valor }}" alt="{{ $criatura->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $criatura->nome }}</h2>
    <p class="entity-subtitle">
      {{ $criatura->tipo }} • {{ $criatura->subtipo }} • {{ $criatura->alinhamento }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- RESUMO DE AMEAÇA -->
      <li class="show-section highlight">
        <div><strong>Classe de Desafio:</strong> {{ $criatura->classe_desafio }}</div>
        <div><strong>Categoria de Perigo:</strong> {{ $criatura->categoria_perigo }}</div>
        <div><strong>Tamanho:</strong> {{ $criatura->tamanho }}</div>
        <div><strong>Velocidade:</strong> {{ $criatura->velocidade }}</div>
      </li>

      <!-- DESCRIÇÃO VISUAL -->
      <li class="show-section">
        <h4>Aparência</h4>
        <p>{{ $criatura->aparencia }}</p>

        <h4>Presença Ambiental</h4>
        <p>{{ $criatura->presenca_ambiental }}</p>

        <p><strong>Habitat:</strong> {{ $criatura->localizacao_preferida }}</p>
      </li>

      <!-- ATRIBUTOS -->
      <li class="show-section">
        <h4>Atributos</h4>
        <div class="atributos-grid">
          <span>FOR {{ $criatura->for }}</span>
          <span>DES {{ $criatura->des }}</span>
          <span>CON {{ $criatura->con }}</span>
          <span>INT {{ $criatura->int }}</span>
          <span>SAB {{ $criatura->sab }}</span>
          <span>CAR {{ $criatura->car }}</span>
        </div>
      </li>

      <!-- MECÂNICAS -->
      <li class="show-section">
        <h4>Mecânicas Gerais</h4>
        <p><strong>Iniciativa:</strong> {{ $criatura->iniciativa }}</p>
        <p><strong>Sentidos:</strong> {{ $criatura->sentidos }}</p>
        <p><strong>Percepção Passiva:</strong> {{ $criatura->percepcao_passiva }}</p>
        <p><strong>Idiomas:</strong> {{ $criatura->idiomas }}</p>
        <p><strong>Comunicação:</strong> {{ $criatura->forma_comunicacao }}</p>
      </li>

      <!-- DEFESAS -->
      <li class="show-section danger">
        <h4>Defesas e Fraquezas</h4>
        <p><strong>Resistências:</strong> {{ $criatura->resistencias }}</p>
        <p><strong>Imunidades:</strong> {{ $criatura->imunidades }}</p>
        <p><strong>Vulnerabilidades:</strong> {{ $criatura->vulnerabilidades }}</p>
        <p><strong>Testes de Resistência:</strong> {{ $criatura->testes_resistencia }}</p>
        <p><strong>Perícias:</strong> {{ $criatura->pericias }}</p>
      </li>

      <!-- AÇÕES -->
      <li class="show-section combat">
        <h4>Ações</h4>

        <h5>Ataques Comuns</h5>
        <p class="text-block">{{ $criatura->ataques_comuns }}</p>

        <h5>Ações Especiais</h5>
        <p class="text-block">{{ $criatura->acoes_especiais }}</p>

        @if($criatura->acoes_lendarias)
          <h5>Ações Lendárias</h5>
          <p class="text-block">{{ $criatura->acoes_lendarias }}</p>
        @endif
      </li>

      <!-- LORE -->
      <li class="show-section lore">
        <h4>Lore & Comportamento</h4>

        <p><strong>Origem:</strong><br>{{ $criatura->origem }}</p>
        <p><strong>Motivações:</strong><br>{{ $criatura->motivacoes }}</p>
        <p><strong>Hábito Social:</strong><br>{{ $criatura->habito_social }}</p>
        <p><strong>Impacto no Mundo:</strong><br>{{ $criatura->impacto_mundo }}</p>
      </li>

      <!-- RECOMPENSAS -->
      <li class="show-section reward">
        <h4>Recompensas</h4>
        <p><strong>Tesouro:</strong><br>{{ $criatura->tesouro }}</p>
        <p><strong>Conhecimento Obtido:</strong><br>{{ $criatura->conhecimento_obtido }}</p>
        <p><strong>Benefícios Temporários:</strong><br>{{ $criatura->beneficios_temporarios }}</p>
      </li>

      <!-- NOTAS DE MESTRE -->
      <li class="show-section notes">
        <h4>Notas do Mestre</h4>
        <p>{{ $criatura->notas_opcionais }}</p>

        <h5>Evolução</h5>
        <p>{{ $criatura->evolucao }}</p>

        <h5>Impacto no Ambiente</h5>
        <p>{{ $criatura->impacto_ambiente }}</p>
      </li>

    </ul>
  </div>

</aside>
