<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Magia - {{ $magia->nome }}</title>
  <style>
    {!! file_get_contents(public_path('css/pdf/magia.css')) !!}
  </style>
</head>
<body>

<div class="pagina">
  
  <!-- CABEÇALHO -->
  <header class="header">
    <div class="header-content">
      <div class="title-section">
        <h1>{{ $magia->nome }}</h1>
        <p class="subtitle">{{ $magia->escola ?? 'Magia' }} • {{ $magia->origem_magia ?? 'Origem desconhecida' }}</p>
      </div>
      
      <div class="stats-grid">
        <div class="stat-item">
          <span class="label">Nível</span>
          <span class="value">{{ $magia->nivel ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Classes</span>
          <span class="value">{{ $magia->classe_usuario ?? 'Todas' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Origem</span>
          <span class="value">{{ $magia->origem_magia ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Escala</span>
          <span class="value">{{ $magia->escala_magia ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="header-image">
      <img src="{{ $imageSrc }}" alt="{{ $magia->nome }}">
    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <div class="content">

    <!-- CONJURAÇÃO -->
    @if($magia->acao_conjuracao || $magia->custo_conjuracao || $magia->ritual)
    <section class="block">
      <h2>Conjuração</h2>

      <div class="two-col">
        @if($magia->acao_conjuracao)
        <div class="info-box">
          <strong>Ação:</strong> {{ $magia->acao_conjuracao }}
        </div>
        @endif
        
        @if($magia->custo_conjuracao)
        <div class="info-box">
          <strong>Custo:</strong> {{ $magia->custo_conjuracao }}
        </div>
        @endif
      </div>

      @if($magia->ritual !== null)
      <div class="info-line">
        <strong>Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}
      </div>
      @endif
    </section>
    @endif

    <!-- COMPONENTES -->
    @if($magia->verbal !== null || $magia->somatico !== null || $magia->material)
    <section class="block">
      <h2>Componentes</h2>

      <div class="three-col">
        @if($magia->verbal !== null)
        <div class="info-box"><strong>Verbal:</strong> {{ $magia->verbal ? 'Sim' : 'Não' }}</div>
        @endif
        
        @if($magia->somatico !== null)
        <div class="info-box"><strong>Somático:</strong> {{ $magia->somatico ? 'Sim' : 'Não' }}</div>
        @endif
        
        @if($magia->material)
        <div class="info-box"><strong>Material:</strong> {{ $magia->material }}</div>
        @endif
      </div>
    </section>
    @endif

    <!-- EFEITOS -->
    @if($magia->alvo || $magia->area_efeito || $magia->duracao || $magia->tipo_efeito || $magia->descricao_efeito)
    <section class="block">
      <h2>Efeitos</h2>

      @if($magia->alvo)
      <div class="info-line">
        <strong>Alvo:</strong> {{ $magia->alvo }}
      </div>
      @endif
      
      @if($magia->area_efeito)
      <div class="info-line">
        <strong>Área:</strong> {{ $magia->area_efeito }}
      </div>
      @endif
      
      @if($magia->duracao)
      <div class="info-line">
        <strong>Duração:</strong> {{ $magia->duracao }}
      </div>
      @endif
      
      @if($magia->tipo_efeito)
      <div class="info-line">
        <strong>Tipo:</strong> {{ $magia->tipo_efeito }}
      </div>
      @endif

      @if($magia->descricao_efeito)
      <p>{{ $magia->descricao_efeito }}</p>
      @endif
    </section>
    @endif

    <!-- RESISTÊNCIAS -->
    @if($magia->resistencia || $magia->limite_uso || $magia->interrupcao)
    <section class="block">
      <h2>Resistências e Limites</h2>

      @if($magia->resistencia)
      <div class="info-line">
        <strong>Resistência:</strong> {{ $magia->resistencia }}
      </div>
      @endif
      
      @if($magia->limite_uso)
      <div class="info-line">
        <strong>Limite:</strong> {{ $magia->limite_uso }}
      </div>
      @endif
      
      @if($magia->interrupcao)
      <div class="info-line">
        <strong>Interrupção:</strong> {{ $magia->interrupcao }}
      </div>
      @endif
    </section>
    @endif

    <!-- RISCOS -->
    @if($magia->falha_critica || $magia->custo_narrativo || $magia->rastro_magico)
    <section class="block">
      <h2>Riscos e Consequências</h2>

      @if($magia->falha_critica)
      <p>{{ $magia->falha_critica }}</p>
      @endif

      @if($magia->custo_narrativo)
      <div class="info-line">
        <strong>Custo Narrativo:</strong> {{ $magia->custo_narrativo }}
      </div>
      @endif
      
      @if($magia->rastro_magico)
      <div class="info-line">
        <strong>Rastro Mágico:</strong> {{ $magia->rastro_magico }}
      </div>
      @endif
    </section>
    @endif

    <!-- EVOLUÇÃO -->
    @if($magia->evolucao_niveis || $magia->vinculo_conjurador || $magia->variacoes_regionais)
    <section class="block">
      <h2>Evolução e Vínculo</h2>

      @if($magia->evolucao_niveis)
      <p>{{ $magia->evolucao_niveis }}</p>
      @endif

      @if($magia->vinculo_conjurador)
      <div class="info-line">
        <strong>Vínculo:</strong> {{ $magia->vinculo_conjurador }}
      </div>
      @endif
      
      @if($magia->variacoes_regionais)
      <div class="info-line">
        <strong>Variações Regionais:</strong> {{ $magia->variacoes_regionais }}
      </div>
      @endif
    </section>
    @endif

  </div>

</div>

</body>
</html>
