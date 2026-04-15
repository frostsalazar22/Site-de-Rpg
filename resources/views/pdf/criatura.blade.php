<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Criatura - {{ $criatura->nome }}</title>
  <style>
    {!! file_get_contents(public_path('css/pdf/criatura.css')) !!}
  </style>
</head>
<body>

<div class="pagina">
  
  <!-- CABEÇALHO -->
  <header class="header">
    <div class="header-content">
      <div class="title-section">
        <h1>{{ $criatura->nome }}</h1>
        <p class="subtitle">{{ $criatura->tipo }} • {{ $criatura->subtipo }} • {{ $criatura->alinhamento }}</p>
      </div>
      
      <div class="stats-grid">
        <div class="stat-item">
          <span class="label">Tamanho</span>
          <span class="value">{{ $criatura->tamanho ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">CD</span>
          <span class="value">{{ $criatura->classe_desafio ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Categoria</span>
          <span class="value">{{ $criatura->categoria_perigo ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">PV</span>
          <span class="value">{{ $criatura->pontos_vida ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">CA</span>
          <span class="value">{{ $criatura->classe_armadura ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Velocidade</span>
          <span class="value">{{ $criatura->velocidade ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="header-image">
      <img src="{{ $imageSrc }}" alt="{{ $criatura->nome }}">
    </div>
  </header>

  <!-- ATRIBUTOS -->
  <section class="attributes">
    <div class="attr-box">
      <div class="attr-label">FOR</div>
      <div class="attr-value">{{ $criatura->for ?? 10 }}</div>
      <div class="attr-mod">{{ $criatura->for ? sprintf('%+d', floor(($criatura->for - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">DES</div>
      <div class="attr-value">{{ $criatura->des ?? 10 }}</div>
      <div class="attr-mod">{{ $criatura->des ? sprintf('%+d', floor(($criatura->des - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">CON</div>
      <div class="attr-value">{{ $criatura->con ?? 10 }}</div>
      <div class="attr-mod">{{ $criatura->con ? sprintf('%+d', floor(($criatura->con - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">INT</div>
      <div class="attr-value">{{ $criatura->int ?? 10 }}</div>
      <div class="attr-mod">{{ $criatura->int ? sprintf('%+d', floor(($criatura->int - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">SAB</div>
      <div class="attr-value">{{ $criatura->sab ?? 10 }}</div>
      <div class="attr-mod">{{ $criatura->sab ? sprintf('%+d', floor(($criatura->sab - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">CAR</div>
      <div class="attr-value">{{ $criatura->car ?? 10 }}</div>
      <div class="attr-mod">{{ $criatura->car ? sprintf('%+d', floor(($criatura->car - 10) / 2)) : '+0' }}</div>
    </div>
  </section>

  <!-- CONTEÚDO PRINCIPAL -->
  <div class="content">

    <!-- APARÊNCIA E AMBIENTE -->
    <section class="block">
      <h2>Aparência</h2>
      <p>{{ $criatura->aparencia ?? 'Não especificado' }}</p>
      
      <h2>Presença Ambiental</h2>
      <p>{{ $criatura->presenca_ambiental ?? 'Não especificado' }}</p>
      
      <div class="info-line">
        <strong>Habitat:</strong> {{ $criatura->localizacao_preferida ?? 'Não especificado' }}
      </div>
    </section>

    <!-- MECÂNICAS -->
    <section class="block">
      <h2>Mecânicas Gerais</h2>
      
      <div class="two-col">
        <div class="info-box">
          <strong>Iniciativa:</strong> {{ $criatura->iniciativa ?? 'N/A' }}
        </div>
        <div class="info-box">
          <strong>Percepção Passiva:</strong> {{ $criatura->percepcao_passiva ?? 'N/A' }}
        </div>
      </div>

      @if($criatura->sentidos)
      <div class="info-line">
        <strong>Sentidos:</strong> {{ $criatura->sentidos }}
      </div>
      @endif
      
      @if($criatura->idiomas)
      <div class="info-line">
        <strong>Idiomas:</strong> {{ $criatura->idiomas }}
      </div>
      @endif
      
      @if($criatura->forma_comunicacao)
      <div class="info-line">
        <strong>Comunicação:</strong> {{ $criatura->forma_comunicacao }}
      </div>
      @endif
    </section>

    <!-- DEFESAS -->
    <section class="block">
      <h2>Defesas e Fraquezas</h2>

      <div class="three-col">
        @if($criatura->resistencias)
        <div class="info-box">
          <strong>Resistências:</strong> {{ $criatura->resistencias }}
        </div>
        @endif
        
        @if($criatura->imunidades)
        <div class="info-box">
          <strong>Imunidades:</strong> {{ $criatura->imunidades }}
        </div>
        @endif
        
        @if($criatura->vulnerabilidades)
        <div class="info-box">
          <strong>Vulnerabilidades:</strong> {{ $criatura->vulnerabilidades }}
        </div>
        @endif
      </div>

      @if($criatura->testes_resistencia)
      <div class="info-line">
        <strong>Testes de Resistência:</strong> {{ $criatura->testes_resistencia }}
      </div>
      @endif
      
      @if($criatura->pericias)
      <div class="info-line">
        <strong>Perícias:</strong> {{ $criatura->pericias }}
      </div>
      @endif
    </section>

    <!-- AÇÕES -->
    <section class="block">
      <h2>Ações</h2>

      @if($criatura->ataques_comuns)
      <div class="subsection">
        <h3>Ataques Comuns</h3>
        <p>{{ $criatura->ataques_comuns }}</p>
      </div>
      @endif

      @if($criatura->acoes_especiais)
      <div class="subsection">
        <h3>Ações Especiais</h3>
        <p>{{ $criatura->acoes_especiais }}</p>
      </div>
      @endif

      @if($criatura->acoes_lendarias)
      <div class="subsection">
        <h3>Ações Lendárias</h3>
        <p>{{ $criatura->acoes_lendarias }}</p>
      </div>
      @endif
    </section>

    <!-- LORE -->
    <section class="block">
      <h2>Lore & Comportamento</h2>

      @if($criatura->origem)
      <div class="info-line">
        <strong>Origem:</strong> {{ $criatura->origem }}
      </div>
      @endif
      
      @if($criatura->motivacoes)
      <div class="info-line">
        <strong>Motivações:</strong> {{ $criatura->motivacoes }}
      </div>
      @endif
      
      @if($criatura->habito_social)
      <div class="info-line">
        <strong>Hábito Social:</strong> {{ $criatura->habito_social }}
      </div>
      @endif
      
      @if($criatura->impacto_mundo)
      <div class="info-line">
        <strong>Impacto no Mundo:</strong> {{ $criatura->impacto_mundo }}
      </div>
      @endif
    </section>

    <!-- RECOMPENSAS -->
    @if($criatura->tesouro || $criatura->conhecimento_obtido || $criatura->beneficios_temporarios)
    <section class="block">
      <h2>Recompensas</h2>

      @if($criatura->tesouro)
      <div class="info-line">
        <strong>Tesouro:</strong> {{ $criatura->tesouro }}
      </div>
      @endif
      
      @if($criatura->conhecimento_obtido)
      <div class="info-line">
        <strong>Conhecimento:</strong> {{ $criatura->conhecimento_obtido }}
      </div>
      @endif
      
      @if($criatura->beneficios_temporarios)
      <div class="info-line">
        <strong>Benefícios Temporários:</strong> {{ $criatura->beneficios_temporarios }}
      </div>
      @endif
    </section>
    @endif

    <!-- NOTAS DO MESTRE -->
    @if($criatura->notas_opcionais)
    <section class="block">
      <h2>Notas do Mestre</h2>
      <p>{{ $criatura->notas_opcionais }}</p>
    </section>
    @endif

    <!-- EVOLUÇÃO -->
    @if($criatura->evolucao)
    <section class="block">
      <h2>Evolução</h2>
      <p>{{ $criatura->evolucao }}</p>
    </section>
    @endif

    <!-- IMPACTO AMBIENTAL -->
    @if($criatura->impacto_ambiente)
    <section class="block">
      <h2>Impacto no Ambiente</h2>
      <p>{{ $criatura->impacto_ambiente }}</p>
    </section>
    @endif

  </div>

</div>

</body>
</html>