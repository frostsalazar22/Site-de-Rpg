<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($equipamento->imagem_tipo === 'arquivo' && $equipamento->imagem_valor)
        <img src="{{ asset('storage/' . $equipamento->imagem_valor) }}" alt="{{ $equipamento->nome }}">
      @elseif($equipamento->imagem_tipo === 'url' && $equipamento->imagem_valor)
        <img src="{{ $equipamento->imagem_valor }}" alt="{{ $equipamento->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $equipamento->nome }}</h2>
    <p class="entity-subtitle">
      {{ $equipamento->categoria }} • {{ $equipamento->raridade }} • Tier {{ $equipamento->tier_campanha }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Tipo de Uso:</strong> {{ $equipamento->tipo_uso }}</div>
        <div><strong>Classe Necessária:</strong> {{ $equipamento->classe_necessaria }}</div>
        <div><strong>Nível Recomendado:</strong> {{ $equipamento->nivel_recomendado }}</div>
        <div><strong>Peso:</strong> {{ $equipamento->peso }} kg</div>
      </li>

      <!-- REQUISITOS -->
      <li class="show-section">
        <h4>Requisitos</h4>
        <p class="text-block">{{ $equipamento->requisitos }}</p>
      </li>

      <!-- BÔNUS E BENEFÍCIOS -->
      <li class="show-section">
        <h4>Bônus e Benefícios</h4>
        <p class="text-block">{{ $equipamento->bonus }}</p>

        <h5>Condição de Ativação</h5>
        <p class="text-block">{{ $equipamento->condicao_bonus }}</p>

        <h5>Limite de Uso</h5>
        <p class="text-block">{{ $equipamento->limite_bonus }}</p>
      </li>

      <!-- ESTADO DO ITEM -->
      <li class="show-section">
        <h4>Estado do Item</h4>
        <p><strong>Estado:</strong> {{ $equipamento->estado_item }}</p>
        <p><strong>Durabilidade:</strong> {{ $equipamento->durabilidade_atual }} / {{ $equipamento->durabilidade_max }}</p>
        <p><strong>Consequência ao Quebrar:</strong> {{ $equipamento->consequencia_quebra }}</p>
      </li>

      <!-- HABILIDADES -->
      <li class="show-section">
        <h4>Habilidades</h4>

        <h5>Habilidades Passivas</h5>
        <p class="text-block">{{ $equipamento->habilidades_passivas }}</p>

        <h5>Habilidades Ativas</h5>
        <p class="text-block">{{ $equipamento->habilidades_ativas }}</p>

        <h5>Custo de Ativação</h5>
        <p class="text-block">{{ $equipamento->custo_ativacao }}</p>

        <p><strong>Recarga:</strong> {{ $equipamento->recarga }}</p>
        <p><strong>Ação em Combate:</strong> {{ $equipamento->acao_combate }}</p>
        <p><strong>Afinidade Elemental:</strong> {{ $equipamento->afinidade_elemental }}</p>
      </li>

      <!-- ENCANTAMENTOS -->
      <li class="show-section">
        <h4>Encantamentos</h4>
        <p class="text-block">{{ $equipamento->encantamentos }}</p>
      </li>

      <!-- RISCOS E CUSTOS -->
      <li class="show-section danger">
        <h4>Riscos e Custos Narrativos</h4>
        <p><strong>Efeitos Colaterais:</strong> {{ $equipamento->efeitos_colaterais }}</p>
        <p><strong>Atenção Indesejada:</strong> {{ $equipamento->atencao_indesejada }}</p>
        <p class="text-block"><strong>Preço Narrativo:</strong> {{ $equipamento->preco_narrativo }}</p>
      </li>

      <!-- VÍNCULO COM O PORTADOR -->
      <li class="show-section lore">
        <h4>Vínculo com o Portador</h4>
        <p><strong>O Item Escolhe o Portador:</strong> {{ $equipamento->escolha_portador }}</p>
        <p class="text-block">{{ $equipamento->reacao_emocional }}</p>
        <p><strong>Progressão:</strong> {{ $equipamento->progressao }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História e Origem</h4>
        <p class="text-block">{{ $equipamento->historia }}</p>
        <p><strong>Local de Origem:</strong> {{ $equipamento->local_origem }}</p>
        <p class="text-block"><strong>Curiosidades:</strong> {{ $equipamento->curiosidades }}</p>
        <p class="text-block"><strong>Conexões:</strong> {{ $equipamento->conexoes }}</p>
      </li>

      <!-- ECONOMIA -->
      <li class="show-section">
        <h4>Economia e Evolução</h4>
        <p><strong>Preço:</strong> {{ $equipamento->preco }} moedas</p>
        <p class="text-block"><strong>Restrição de Uso:</strong> {{ $equipamento->restricao_uso }}</p>
        <p class="text-block"><strong>Evoluções Possíveis:</strong> {{ $equipamento->evolucoes }}</p>
      </li>

    </ul>
  </div>

</aside>
