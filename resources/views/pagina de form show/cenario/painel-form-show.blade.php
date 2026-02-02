<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($cenario->imagem_tipo === 'arquivo' && $cenario->imagem_valor)
        <img src="{{ asset('storage/' . $cenario->imagem_valor) }}" alt="{{ $cenario->nome }}">
      @elseif($cenario->imagem_tipo === 'url' && $cenario->imagem_valor)
        <img src="{{ $cenario->imagem_valor }}" alt="{{ $cenario->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $cenario->nome }}</h2>
    <p class="entity-subtitle">
      {{ $cenario->tipo }} • {{ $cenario->ambientacao }} • {{ $cenario->periodo_temporal }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Tipo:</strong> {{ $cenario->tipo }}</div>
        <div><strong>Ambientação:</strong> {{ $cenario->ambientacao }}</div>
        <div><strong>Período Temporal:</strong> {{ $cenario->periodo_temporal }}</div>
      </li>

      <!-- GEOGRAFIA -->
      <li class="show-section">
        <h4>Geografia e Ambiente</h4>
        <p class="text-block"><strong>Descrição Física:</strong> {{ $cenario->descricao_fisica }}</p>
        <p><strong>Clima:</strong> {{ $cenario->clima }}</p>
        <p class="text-block"><strong>Recursos Naturais:</strong> {{ $cenario->recursos_naturais }}</p>
        <p class="text-block"><strong>Locais Importantes:</strong> {{ $cenario->locais_importantes }}</p>
      </li>

      <!-- POPULAÇÃO E CULTURA -->
      <li class="show-section lore">
        <h4>População e Cultura</h4>
        <p class="text-block"><strong>Raças e Espécies:</strong> {{ $cenario->racas_especies }}</p>
        <p class="text-block"><strong>Estrutura Social:</strong> {{ $cenario->sociedade }}</p>
        <p class="text-block"><strong>Crenças e Religião:</strong> {{ $cenario->crencas_religiao }}</p>
        <p class="text-block"><strong>Línguas e Costumes:</strong> {{ $cenario->linguas_costumes }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História e Política</h4>
        <p class="text-block"><strong>Eventos Importantes:</strong> {{ $cenario->eventos_importantes }}</p>
        <p class="text-block"><strong>Conflitos Atuais:</strong> {{ $cenario->conflitos_atuais }}</p>
        <p class="text-block"><strong>Líderes e Personagens-Chave:</strong> {{ $cenario->lideres_personagens }}</p>
        <p class="text-block"><strong>Alianças e Inimizades:</strong> {{ $cenario->aliancas_inimizades }}</p>
      </li>

      <!-- MAGIA E TECNOLOGIA -->
      <li class="show-section">
        <h4>Magia e Tecnologia</h4>
        <p><strong>Nível Tecnológico:</strong> {{ $cenario->nivel_tecnologico }}</p>
        <p><strong>Presença de Magia:</strong> {{ $cenario->presenca_magia }}</p>
        <p class="text-block">{{ $cenario->instituicoes_magicas_cientificas }}</p>
      </li>

      <!-- AMEAÇAS -->
      <li class="show-section danger">
        <h4>Ameaças e Desafios</h4>
        <p class="text-block"><strong>Inimigos Comuns:</strong> {{ $cenario->inimigos_comuns }}</p>
        <p class="text-block"><strong>Perigos Naturais:</strong> {{ $cenario->perigos_naturais }}</p>
        <p class="text-block"><strong>Conflitos Internos:</strong> {{ $cenario->conflitos_internos }}</p>
        <p class="text-block"><strong>Mistérios e Segredos:</strong> {{ $cenario->misterios_segredos }}</p>
      </li>

      <!-- EXPLORAÇÃO -->
      <li class="show-section">
        <h4>Exploração e Interação</h4>
        <p class="text-block"><strong>Locais para Aventuras:</strong> {{ $cenario->locais_aventuras }}</p>
        <p class="text-block"><strong>NPCs Importantes:</strong> {{ $cenario->npcs_importantes }}</p>
        <p class="text-block"><strong>Recursos para Jogadores:</strong> {{ $cenario->recursos_jogadores }}</p>
        <p class="text-block"><strong>Recompensas e Tesouros:</strong> {{ $cenario->recompensas_tesouros }}</p>
      </li>

    </ul>
  </div>

</aside>
