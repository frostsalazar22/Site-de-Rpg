<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Equipamento - {{ $equipamento->nome }}</title>
  <style>
    {!! file_get_contents(public_path('css/pdf/equipamento.css')) !!}
  </style>
</head>
<body>

<div class="pagina">
  
  <!-- CABEÇALHO -->
  <header class="header">
    <div class="header-content">
      <div class="title-section">
        <h1>{{ $equipamento->nome }}</h1>
        <p class="subtitle">{{ $equipamento->categoria ?? 'Equipamento' }} • {{ $equipamento->raridade ?? 'Comum' }} • {{ $equipamento->tipo_uso ?? 'Uso geral' }}</p>
      </div>
      
      <div class="stats-grid">
        <div class="stat-item">
          <span class="label">Tipo de Uso</span>
          <span class="value">{{ $equipamento->tipo_uso ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Classe Necessária</span>
          <span class="value">{{ $equipamento->classe_necessaria ?? 'Qualquer' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Nível Recomendado</span>
          <span class="value">{{ $equipamento->nivel_recomendado ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Tier de Campanha</span>
          <span class="value">{{ $equipamento->tier_campanha ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="header-image">
      <img src="{{ $imageSrc }}" alt="{{ $equipamento->nome }}">
    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <div class="content">

    <!-- REQUISITOS -->
    @if($equipamento->requisitos || $equipamento->bonus || $equipamento->condicao_bonus || $equipamento->limite_bonus || $equipamento->peso)
    <section class="block">
      <h2>Requisitos & Bônus</h2>

      @if($equipamento->requisitos)
      <div class="info-line">
        <strong>Requisitos:</strong> {{ $equipamento->requisitos }}
      </div>
      @endif

      @if($equipamento->bonus)
      <div class="info-line">
        <strong>Bônus:</strong> {{ $equipamento->bonus }}
      </div>
      @endif

      @if($equipamento->condicao_bonus)
      <div class="info-line">
        <strong>Condição do Bônus:</strong> {{ $equipamento->condicao_bonus }}
      </div>
      @endif

      @if($equipamento->limite_bonus)
      <div class="info-line">
        <strong>Limite:</strong> {{ $equipamento->limite_bonus }}
      </div>
      @endif

      @if($equipamento->peso)
      <div class="info-line">
        <strong>Peso:</strong> {{ $equipamento->peso }}
      </div>
      @endif
    </section>
    @endif

    <!-- ESTADO -->
    @if($equipamento->estado_item || $equipamento->durabilidade_max || $equipamento->durabilidade_atual || $equipamento->consequencia_quebra)
    <section class="block">
      <h2>Estado do Item</h2>

      <div class="three-col">
        @if($equipamento->estado_item)
        <div class="info-box">
          <strong>Estado:</strong> {{ $equipamento->estado_item }}
        </div>
        @endif
        
        @if($equipamento->durabilidade_max || $equipamento->durabilidade_atual)
        <div class="info-box">
          <strong>Durabilidade:</strong> {{ $equipamento->durabilidade_atual ?? '?' }} / {{ $equipamento->durabilidade_max ?? '?' }}
        </div>
        @endif
        
        @if($equipamento->consequencia_quebra)
        <div class="info-box">
          <strong>Consequência de Quebra:</strong> {{ $equipamento->consequencia_quebra }}
        </div>
        @endif
      </div>
    </section>
    @endif

    <!-- HABILIDADES -->
    @if($equipamento->habilidade_passiva || $equipamento->habilidade_ativa || $equipamento->custo_habilidade || $equipamento->recarga || $equipamento->acao_combate || $equipamento->encantamentos)
    <section class="block">
      <h2>Habilidades do Equipamento</h2>

      @if($equipamento->habilidade_passiva)
      <div class="subsection">
        <h3>Passivas</h3>
        <p>{{ $equipamento->habilidade_passiva }}</p>
      </div>
      @endif

      @if($equipamento->habilidade_ativa)
      <div class="subsection">
        <h3>Ativas</h3>
        <p>{{ $equipamento->habilidade_ativa }}</p>
      </div>
      @endif

      @if($equipamento->custo_habilidade || $equipamento->recarga)
      <div class="two-col">
        @if($equipamento->custo_habilidade)
        <div class="info-box">
          <strong>Custo:</strong> {{ $equipamento->custo_habilidade }}
        </div>
        @endif
        
        @if($equipamento->recarga)
        <div class="info-box">
          <strong>Recarga:</strong> {{ $equipamento->recarga }}
        </div>
        @endif
      </div>
      @endif

      @if($equipamento->acao_combate)
      <div class="info-line">
        <strong>Ação de Combate:</strong> {{ $equipamento->acao_combate }}
      </div>
      @endif

      @if($equipamento->encantamentos)
      <div class="info-line">
        <strong>Encantamentos:</strong> {{ $equipamento->encantamentos }}
      </div>
      @endif
    </section>
    @endif

    <!-- RISCOS -->
    @if($equipamento->efeito_colateral || $equipamento->atencao_indesejada || $equipamento->preco_narrativo)
    <section class="block">
      <h2>Riscos & Custos</h2>

      @if($equipamento->efeito_colateral)
      <div class="info-line">
        <strong>Efeitos Colaterais:</strong> {{ $equipamento->efeito_colateral }}
      </div>
      @endif

      @if($equipamento->atencao_indesejada)
      <div class="info-line">
        <strong>Atenção Indesejada:</strong> {{ $equipamento->atencao_indesejada }}
      </div>
      @endif

      @if($equipamento->preco_narrativo)
      <div class="info-line">
        <strong>Preço Narrativo:</strong> {{ $equipamento->preco_narrativo }}
      </div>
      @endif
    </section>
    @endif

    <!-- VÍNCULO -->
    @if($equipamento->escolha_portador || $equipamento->reacao_emocional || $equipamento->progressao_vinculo)
    <section class="block">
      <h2>Vínculo com o Portador</h2>

      @if($equipamento->escolha_portador)
      <div class="info-line">
        <strong>Escolha do Portador:</strong> {{ $equipamento->escolha_portador }}
      </div>
      @endif

      @if($equipamento->reacao_emocional)
      <div class="info-line">
        <strong>Reação Emocional:</strong> {{ $equipamento->reacao_emocional }}
      </div>
      @endif

      @if($equipamento->progressao_vinculo)
      <div class="info-line">
        <strong>Progressão:</strong> {{ $equipamento->progressao_vinculo }}
      </div>
      @endif
    </section>
    @endif

    <!-- HISTÓRIA -->
    @if($equipamento->historia || $equipamento->local_origem || $equipamento->curiosidades || $equipamento->conexoes_npcs)
    <section class="block">
      <h2>História & Origem</h2>

      @if($equipamento->historia)
      <div class="info-line">
        <strong>História:</strong> {{ $equipamento->historia }}
      </div>
      @endif

      @if($equipamento->local_origem)
      <div class="info-line">
        <strong>Local de Origem:</strong> {{ $equipamento->local_origem }}
      </div>
      @endif

      @if($equipamento->curiosidades)
      <div class="info-line">
        <strong>Curiosidades:</strong> {{ $equipamento->curiosidades }}
      </div>
      @endif

      @if($equipamento->conexoes_npcs)
      <div class="info-line">
        <strong>Conexões:</strong> {{ $equipamento->conexoes_npcs }}
      </div>
      @endif
    </section>
    @endif

    <!-- ECONOMIA -->
    @if($equipamento->preco || $equipamento->restricao_uso || $equipamento->evolucao_item)
    <section class="block">
      <h2>Economia & Evolução</h2>

      @if($equipamento->preco)
      <div class="info-line">
        <strong>Preço:</strong> {{ $equipamento->preco }}
      </div>
      @endif

      @if($equipamento->restricao_uso)
      <div class="info-line">
        <strong>Restrição de Uso:</strong> {{ $equipamento->restricao_uso }}
      </div>
      @endif

      @if($equipamento->evolucao_item)
      <div class="info-line">
        <strong>Evolução:</strong> {{ $equipamento->evolucao_item }}
      </div>
      @endif
    </section>
    @endif

  </div>

</div>

</body>
</html>
