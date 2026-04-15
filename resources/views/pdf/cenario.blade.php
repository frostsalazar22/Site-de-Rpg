<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Cenário - {{ $cenario->nome }}</title>
  <style>
    {!! file_get_contents(public_path('css/pdf/cenario.css')) !!}
  </style>
</head>
<body>

<div class="pagina">

  <!-- CABEÇALHO -->
  <header class="header">
    <div class="header-content">
      <div class="title-section">
        <h1>{{ $cenario->nome }}</h1>
        <p class="subtitle">
          {{ $cenario->tipo ?? 'Tipo não especificado' }} • {{ $cenario->ambientacao ?? 'Ambientação não especificada' }} • {{ $cenario->periodo_temporal ?? 'Período não especificado' }}
        </p>
      </div>

      <div class="stats-grid">
        <div class="stat-item">
          <span class="label">Clima</span>
          <span class="value">{{ $cenario->clima ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Nível Tecnológico</span>
          <span class="value">{{ $cenario->nivel_tecnologico ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Presença de Magia</span>
          <span class="value">{{ $cenario->presenca_magia ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Periculosidade</span>
          <span class="value">{{ $cenario->periculosidade ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="header-image">
      <img src="{{ $imageSrc }}" alt="{{ $cenario->nome }}">
    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <div class="content">

    <!-- GEOGRAFIA E AMBIENTE -->
    @if($cenario->descricao_fisica || $cenario->clima || $cenario->recursos_naturais || $cenario->locais_importantes)
    <section class="block">
      <h2>Geografia e Ambiente</h2>

      @if($cenario->descricao_fisica)
      <p>{{ $cenario->descricao_fisica }}</p>
      @endif

      @if($cenario->clima)
      <div class="info-line">
        <strong>Clima:</strong> {{ $cenario->clima }}
      </div>
      @endif

      @if($cenario->recursos_naturais)
      <div class="info-line">
        <strong>Recursos Naturais:</strong><br>
        {{ $cenario->recursos_naturais }}
      </div>
      @endif

      @if($cenario->locais_importantes)
      <div class="info-line">
        <strong>Locais Importantes:</strong><br>
        {{ $cenario->locais_importantes }}
      </div>
      @endif
    </section>
    @endif

    <!-- POPULAÇÃO E CULTURA -->
    @if($cenario->racas_especies || $cenario->sociedade || $cenario->crencas_religiao || $cenario->linguas_costumes)
    <section class="block">
      <h2>População e Cultura</h2>

      @if($cenario->racas_especies)
      <div class="info-line">
        <strong>Raças e Espécies:</strong><br>
        {{ $cenario->racas_especies }}
      </div>
      @endif

      @if($cenario->sociedade)
      <div class="info-line">
        <strong>Sociedade:</strong><br>
        {{ $cenario->sociedade }}
      </div>
      @endif

      @if($cenario->crencas_religiao)
      <div class="info-line">
        <strong>Crenças e Religião:</strong><br>
        {{ $cenario->crencas_religiao }}
      </div>
      @endif

      @if($cenario->linguas_costumes)
      <div class="info-line">
        <strong>Línguas e Costumes:</strong><br>
        {{ $cenario->linguas_costumes }}
      </div>
      @endif
    </section>
    @endif

    <!-- HISTÓRIA E POLÍTICA -->
    @if($cenario->eventos_importantes || $cenario->conflitos_atuais || $cenario->lideres_personagens || $cenario->aliancas_inimizades)
    <section class="block">
      <h2>História e Política</h2>

      @if($cenario->eventos_importantes)
      <div class="info-line">
        <strong>Eventos Importantes:</strong><br>
        {{ $cenario->eventos_importantes }}
      </div>
      @endif

      @if($cenario->conflitos_atuais)
      <div class="info-line">
        <strong>Conflitos Atuais:</strong><br>
        {{ $cenario->conflitos_atuais }}
      </div>
      @endif

      @if($cenario->lideres_personagens)
      <div class="info-line">
        <strong>Líderes e Figuras Importantes:</strong><br>
        {{ $cenario->lideres_personagens }}
      </div>
      @endif

      @if($cenario->aliancas_inimizades)
      <div class="info-line">
        <strong>Alianças e Inimizades:</strong><br>
        {{ $cenario->aliancas_inimizades }}
      </div>
      @endif
    </section>
    @endif

    <!-- MAGIA E TECNOLOGIA -->
    @if($cenario->nivel_tecnologico || $cenario->presenca_magia || $cenario->instituicoes_magicas_cientificas)
    <section class="block">
      <h2>Magia e Tecnologia</h2>

      @if($cenario->nivel_tecnologico)
      <div class="info-line">
        <strong>Nível Tecnológico:</strong> {{ $cenario->nivel_tecnologico }}
      </div>
      @endif

      @if($cenario->presenca_magia)
      <div class="info-line">
        <strong>Presença de Magia:</strong> {{ $cenario->presenca_magia }}
      </div>
      @endif

      @if($cenario->instituicoes_misticas)
      <div class="info-line">
        <strong>Instituições Místicas:</strong><br>
        {{ $cenario->instituicoes_misticas }}
      </div>
      @endif
    </section>
    @endif

    <!-- AMEAÇAS E DESAFIOS -->
    @if($cenario->inimigos_comuns || $cenario->perigos_naturais || $cenario->misterios_segredos)
    <section class="block">
      <h2>Ameaças e Desafios</h2>

      @if($cenario->inimigos_comuns)
      <div class="info-line">
        <strong>Inimigos Comuns:</strong><br>
        {{ $cenario->inimigos_comuns }}
      </div>
      @endif

      @if($cenario->perigos_naturais)
      <div class="info-line">
        <strong>Perigos Naturais:</strong><br>
        {{ $cenario->perigos_naturais }}
      </div>
      @endif

      @if($cenario->misterios_segredos)
      <div class="info-line">
        <strong>Mistérios e Segredos:</strong><br>
        {{ $cenario->misterios_segredos }}
      </div>
      @endif
    </section>
    @endif

    <!-- EXPLORAÇÃO E INTERAÇÃO -->
    @if($cenario->locais_aventuras || $cenario->npcs_importantes || $cenario->recompensas_tesouros)
    <section class="block">
      <h2>Exploração e Interação</h2>

      @if($cenario->locais_aventuras)
      <div class="info-line">
        <strong>Locais para Aventuras:</strong><br>
        {{ $cenario->locais_aventuras }}
      </div>
      @endif

      @if($cenario->npcs_importantes)
      <div class="info-line">
        <strong>NPCs Importantes:</strong><br>
        {{ $cenario->npcs_importantes }}
      </div>
      @endif

      @if($cenario->recompensas_tesouros)
      <div class="info-line">
        <strong>Recompensas e Recursos:</strong><br>
        {{ $cenario->recompensas_tesouros }}
      </div>
      @endif
    </section>
    @endif

  </div>

</div>

</body>
</html>
