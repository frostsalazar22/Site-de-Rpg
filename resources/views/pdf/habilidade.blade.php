<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Habilidade - {{ $habilidade->nome }}</title>
  <style>
    {!! file_get_contents(public_path('css/pdf/habilidade.css')) !!}
  </style>
</head>
<body>

<div class="pagina">
  
  <!-- CABEÇALHO -->
  <header class="header">
    <div class="header-content">
      <div class="title-section">
        <h1>{{ $habilidade->nome }}</h1>
        <p class="subtitle">{{ $habilidade->tipo ?? 'Habilidade' }} • {{ $habilidade->subtipo ?? 'Geral' }} • {{ $habilidade->alinhamento ?? 'Neutro' }}</p>
      </div>
      
      <div class="stats-grid">
        <div class="stat-item">
          <span class="label">Categoria de Perigo</span>
          <span class="value">{{ $habilidade->categoria_perigo ?? 'N/A' }}</span>
        </div>

        <div class="stat-item">
          <span class="label">Tipo</span>
          <span class="value">{{ $habilidade->tipo ?? 'N/A' }}</span>
        </div>

        <div class="stat-item">
          <span class="label">Subtipo</span>
          <span class="value">{{ $habilidade->subtipo ?? 'N/A' }}</span>
        </div>

        <div class="stat-item">
          <span class="label">Alinhamento</span>
          <span class="value">{{ $habilidade->alinhamento ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="header-image">
      <img src="{{ $imageSrc }}" alt="{{ $habilidade->nome }}">
    </div>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <div class="content">

    <!-- DESCRIÇÃO -->
    @if($habilidade->aparencia || $habilidade->presenca_ambiental || $habilidade->localizacao_preferida)
    <section class="block">
      <h2>Descrição</h2>
      
      @if($habilidade->aparencia)
      <p>{{ $habilidade->aparencia }}</p>
      @endif

      @if($habilidade->presenca_ambiental)
      <h2>Presença</h2>
      <p>{{ $habilidade->presenca_ambiental }}</p>
      @endif

      @if($habilidade->localizacao_preferida)
      <div class="info-line">
        <strong>Uso Comum:</strong> {{ $habilidade->localizacao_preferida }}
      </div>
      @endif
    </section>
    @endif

    <!-- MECÂNICAS -->
    @if($habilidade->sentidos || $habilidade->forma_comunicacao || $habilidade->pericias)
    <section class="block">
      <h2>Mecânicas</h2>

      @if($habilidade->sentidos)
      <div class="info-line">
        <strong>Sentidos:</strong> {{ $habilidade->sentidos }}
      </div>
      @endif

      @if($habilidade->forma_comunicacao)
      <div class="info-line">
        <strong>Comunicação:</strong> {{ $habilidade->forma_comunicacao }}
      </div>
      @endif

      @if($habilidade->pericias)
      <div class="info-line">
        <strong>Perícias Relacionadas:</strong> {{ $habilidade->pericias }}
      </div>
      @endif
    </section>
    @endif

    <!-- RESISTÊNCIAS -->
    @if($habilidade->resistencias || $habilidade->testes_resistencia)
    <section class="block">
      <h2>Efeitos e Resistências</h2>

      @if($habilidade->resistencias)
      <div class="info-line">
        <strong>Resistências:</strong> {{ $habilidade->resistencias }}
      </div>
      @endif

      @if($habilidade->testes_resistencia)
      <div class="info-line">
        <strong>Testes de Resistência:</strong> {{ $habilidade->testes_resistencia }}
      </div>
      @endif
    </section>
    @endif

    <!-- AÇÕES -->
    @if($habilidade->ataques_comuns || $habilidade->acoes_especiais || $habilidade->acoes_lendarias)
    <section class="block">
      <h2>Efeito da Habilidade</h2>

      @if($habilidade->ataques_comuns)
      <div class="subsection">
        <h3>Efeito Principal</h3>
        <p>{{ $habilidade->ataques_comuns }}</p>
      </div>
      @endif

      @if($habilidade->acoes_especiais)
      <div class="subsection">
        <h3>Efeitos Especiais</h3>
        <p>{{ $habilidade->acoes_especiais }}</p>
      </div>
      @endif

      @if($habilidade->acoes_lendarias)
      <div class="subsection">
        <h3>Efeitos Avançados</h3>
        <p>{{ $habilidade->acoes_lendarias }}</p>
      </div>
      @endif
    </section>
    @endif

    <!-- LORE -->
    @if($habilidade->origem || $habilidade->motivacoes || $habilidade->habito_social || $habilidade->impacto_mundo)
    <section class="block">
      <h2>Origem e Comportamento</h2>

      @if($habilidade->origem)
      <div class="info-line">
        <strong>Origem:</strong> {{ $habilidade->origem }}
      </div>
      @endif
      
      @if($habilidade->motivacoes)
      <div class="info-line">
        <strong>Motivação:</strong> {{ $habilidade->motivacoes }}
      </div>
      @endif
      
      @if($habilidade->habito_social)
      <div class="info-line">
        <strong>Comportamento:</strong> {{ $habilidade->habito_social }}
      </div>
      @endif
      
      @if($habilidade->impacto_mundo)
      <div class="info-line">
        <strong>Impacto no Mundo:</strong> {{ $habilidade->impacto_mundo }}
      </div>
      @endif
    </section>
    @endif

    <!-- RECOMPENSAS -->
    @if($habilidade->conhecimento_obtido || $habilidade->beneficios_temporarios)
    <section class="block">
      <h2>Benefícios</h2>

      @if($habilidade->conhecimento_obtido)
      <div class="info-line">
        <strong>Conhecimento Obtido:</strong> {{ $habilidade->conhecimento_obtido }}
      </div>
      @endif
      
      @if($habilidade->beneficios_temporarios)
      <div class="info-line">
        <strong>Benefício Temporário:</strong> {{ $habilidade->beneficios_temporarios }}
      </div>
      @endif
    </section>
    @endif

    <!-- NOTAS -->
    @if($habilidade->notas_opcionais)
    <section class="block">
      <h2>Notas</h2>
      <p>{{ $habilidade->notas_opcionais }}</p>
    </section>
    @endif

    <!-- EVOLUÇÃO -->
    @if($habilidade->evolucao)
    <section class="block">
      <h2>Evolução</h2>
      <p>{{ $habilidade->evolucao }}</p>
    </section>
    @endif

    <!-- IMPACTO -->
    @if($habilidade->impacto_ambiente)
    <section class="block">
      <h2>Impacto no Ambiente</h2>
      <p>{{ $habilidade->impacto_ambiente }}</p>
    </section>
    @endif

  </div>

</div>

</body>
</html>
