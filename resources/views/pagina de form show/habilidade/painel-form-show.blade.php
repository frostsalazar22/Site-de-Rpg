<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($habilidade->imagem_tipo === 'arquivo' && $habilidade->imagem_valor)
        <img src="{{ asset('storage/' . $habilidade->imagem_valor) }}" alt="{{ $habilidade->nome }}">
      @elseif($habilidade->imagem_tipo === 'url' && $habilidade->imagem_valor)
        <img src="{{ $habilidade->imagem_valor }}" alt="{{ $habilidade->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $habilidade->nome }}</h2>
    <p class="entity-subtitle">
      {{ $habilidade->tipo }} • {{ $habilidade->classe_usuario }} • Nível {{ $habilidade->nivel_necessario }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- DESCRIÇÃO -->
      <li class="show-section">
        <h4>Descrição</h4>
        <p class="text-block">{{ $habilidade->descricao }}</p>
      </li>

      <!-- EFEITOS -->
      <li class="show-section combat">
        <h4>Efeitos</h4>
        <p><strong>Dano ou Benefício:</strong> {{ $habilidade->dano_beneficio }}</p>
        <p><strong>Área de Ação:</strong> {{ $habilidade->area_acao }}</p>
        <p><strong>Duração:</strong> {{ $habilidade->duracao }}</p>
      </li>

      <!-- CONDIÇÕES DE ATIVAÇÃO -->
      <li class="show-section">
        <h4>Ativação</h4>
        <p class="text-block">{{ $habilidade->condicoes_ativacao }}</p>
      </li>

      <!-- INTERAÇÕES -->
      <li class="show-section">
        <h4>Interações e Combos</h4>
        <p class="text-block">{{ $habilidade->interacoes }}</p>
      </li>

      <!-- APRIMORAMENTOS -->
      <li class="show-section lore">
        <h4>Aprimoramentos</h4>
        <p class="text-block">{{ $habilidade->aprimoramentos }}</p>
      </li>

      <!-- RESTRIÇÕES -->
      <li class="show-section danger">
        <h4>Restrições</h4>
        <p class="text-block">{{ $habilidade->restricoes }}</p>
      </li>

      <!-- RISCOS E CUSTOS -->
      <li class="show-section danger">
        <h4>Riscos e Consequências</h4>
        <p><strong>Custo Adicional:</strong> {{ $habilidade->custo_adicional }}</p>
        <p class="text-block"><strong>Em Caso de Falha:</strong> {{ $habilidade->falha }}</p>
        <p class="text-block"><strong>Contraindicações:</strong> {{ $habilidade->contraindicacoes }}</p>
      </li>

    </ul>
  </div>

</aside>
