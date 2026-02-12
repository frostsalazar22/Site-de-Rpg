<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Personagem - {{ $personagem->nome }}</title>
  <style>
    {!! file_get_contents(public_path('css/pdf/personagem.css')) !!}
  </style>
</head>
<body>

<div class="pagina">

  <!-- CABEÇALHO -->
  <header class="header">
    <div class="header-content">
      <div class="title-section">
        <h1>{{ $personagem->nome }}</h1>
        <p class="subtitle">
          {{ $personagem->raca ?? 'Raça' }} • {{ $personagem->classe ?? 'Classe' }} • Nível {{ $personagem->nivel ?? '1' }}
          @if($personagem->subclasse)
          <br>
          {{ $personagem->subclasse }} • {{ $personagem->alinhamento ?? 'Neutro' }}
          @endif
        </p>
      </div>

      <div class="stats-grid">
        <div class="stat-item">
          <span class="label">Classe Armadura</span>
          <span class="value">{{ $personagem->classe_armadura ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Pontos de Vida</span>
          <span class="value">{{ $personagem->pontos_vida_atual ?? '?' }} / {{ $personagem->pontos_vida_max ?? '?' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Iniciativa</span>
          <span class="value">{{ $personagem->iniciativa ?? 'N/A' }}</span>
        </div>
        <div class="stat-item">
          <span class="label">Velocidade</span>
          <span class="value">{{ $personagem->velocidade ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <div class="header-image">
      <img src="{{ $imageSrc }}" alt="{{ $personagem->nome }}">
    </div>
  </header>

  <!-- ATRIBUTOS -->
  <section class="attributes">
    <div class="attr-box">
      <div class="attr-label">FOR</div>
      <div class="attr-value">{{ $personagem->forca ?? 10 }}</div>
      <div class="attr-mod">{{ $personagem->forca ? sprintf('%+d', floor(($personagem->forca - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">DES</div>
      <div class="attr-value">{{ $personagem->destreza ?? 10 }}</div>
      <div class="attr-mod">{{ $personagem->destreza ? sprintf('%+d', floor(($personagem->destreza - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">CON</div>
      <div class="attr-value">{{ $personagem->constituicao ?? 10 }}</div>
      <div class="attr-mod">{{ $personagem->constituicao ? sprintf('%+d', floor(($personagem->constituicao - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">INT</div>
      <div class="attr-value">{{ $personagem->inteligencia ?? 10 }}</div>
      <div class="attr-mod">{{ $personagem->inteligencia ? sprintf('%+d', floor(($personagem->inteligencia - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">SAB</div>
      <div class="attr-value">{{ $personagem->sabedoria ?? 10 }}</div>
      <div class="attr-mod">{{ $personagem->sabedoria ? sprintf('%+d', floor(($personagem->sabedoria - 10) / 2)) : '+0' }}</div>
    </div>
    <div class="attr-box">
      <div class="attr-label">CAR</div>
      <div class="attr-value">{{ $personagem->carisma ?? 10 }}</div>
      <div class="attr-mod">{{ $personagem->carisma ? sprintf('%+d', floor(($personagem->carisma - 10) / 2)) : '+0' }}</div>
    </div>
  </section>

  <!-- CONTEÚDO -->
  <div class="content">

    <!-- IDENTIDADE -->
    @if($personagem->titulo_reputacao || $personagem->origem_cultural || $personagem->idade || $personagem->altura || $personagem->peso || $personagem->aparencia)
    <section class="block">
      <h2>Identidade</h2>

      @if($personagem->titulo_reputacao)
      <div class="info-line"><strong>Título:</strong> {{ $personagem->titulo_reputacao }}</div>
      @endif
      
      @if($personagem->origem_cultural)
      <div class="info-line"><strong>Origem Cultural:</strong> {{ $personagem->origem_cultural }}</div>
      @endif
      
      @if($personagem->idade)
      <div class="info-line"><strong>Idade:</strong> {{ $personagem->idade }} anos</div>
      @endif
      
      @if($personagem->altura || $personagem->peso)
      <div class="info-line"><strong>Altura / Peso:</strong> {{ $personagem->altura ?? '?' }} • {{ $personagem->peso ?? '?' }}</div>
      @endif

      @if($personagem->aparencia)
      <p>{{ $personagem->aparencia }}</p>
      @endif
    </section>
    @endif

    <!-- COMBATE -->
    @if($personagem->acao_principal || $personagem->acao_bonus || $personagem->reacao || $personagem->ataques_basicos || $personagem->resistencias_dano || $personagem->fraquezas || $personagem->tipo_dano || $personagem->testes_resistencia)
    <section class="block">
      <h2>Combate</h2>

      @if($personagem->acao_principal)
      <div class="info-line"><strong>Ação Principal:</strong> {{ $personagem->acao_principal }}</div>
      @endif
      
      @if($personagem->acao_bonus)
      <div class="info-line"><strong>Ação Bônus:</strong> {{ $personagem->acao_bonus }}</div>
      @endif
      
      @if($personagem->reacao)
      <div class="info-line"><strong>Reação:</strong> {{ $personagem->reacao }}</div>
      @endif

      @if($personagem->ataques_basicos)
      <div class="info-line">
        <strong>Ataques:</strong>  
        {{ $personagem->ataques_basicos }}
      </div>
      @endif

      <div class="three-col">
        @if($personagem->resistencias_dano)
        <div class="info-box"><strong>Resistências:</strong> {{ $personagem->resistencias_dano }}</div>
        @endif
        
        @if($personagem->fraquezas)
        <div class="info-box"><strong>Fraquezas:</strong> {{ $personagem->fraquezas }}</div>
        @endif
        
        @if($personagem->tipo_dano)
        <div class="info-box"><strong>Danos:</strong> {{ $personagem->tipo_dano }}</div>
        @endif
      </div>

      @if($personagem->testes_resistencia)
      <div class="info-line">
        <strong>Testes de Resistência:</strong> {{ $personagem->testes_resistencia }}
      </div>
      @endif
    </section>
    @endif

    <!-- MAGIAS -->
    @if($personagem->atributo_conjurador || $personagem->cd_magia || $personagem->slots_magia || $personagem->habilidades_passivas || $personagem->habilidade_assinatura || $personagem->magias_conhecidas)
    <section class="block">
      <h2>Magia e Habilidades</h2>

      @if($personagem->atributo_conjurador)
      <div class="info-line"><strong>Atributo Conjurador:</strong> {{ $personagem->atributo_conjurador }}</div>
      @endif
      
      @if($personagem->cd_magia)
      <div class="info-line"><strong>CD de Magia:</strong> {{ $personagem->cd_magia }}</div>
      @endif
      
      @if($personagem->slots_magia)
      <div class="info-line"><strong>Slots:</strong> {{ $personagem->slots_magia }}</div>
      @endif

      @if($personagem->habilidades_passivas)
      <div class="info-line">
        <strong>Habilidades Passivas:</strong><br>
        {{ $personagem->habilidades_passivas }}
      </div>
      @endif

      @if($personagem->habilidade_assinatura)
      <div class="info-line">
        <strong>Habilidade Assinatura:</strong> {{ $personagem->habilidade_assinatura }}
      </div>
      @endif

      @if($personagem->magias_conhecidas)
      <div class="info-line">
        <strong>Magias Conhecidas:</strong><br>
        {{ $personagem->magias_conhecidas }}
      </div>
      @endif
    </section>
    @endif

    <!-- INVENTÁRIO -->
    @if($personagem->equipamentos_basicos || $personagem->itens_utilizaveis || $personagem->itens_chave || $personagem->itens_maldicao || $personagem->moedas || $personagem->peso_carga)
    <section class="block">
      <h2>Inventário</h2>

      @if($personagem->equipamentos_basicos)
      <div class="info-line"><strong>Equipamentos:</strong> {{ $personagem->equipamentos_basicos }}</div>
      @endif
      
      @if($personagem->itens_utilizaveis)
      <div class="info-line"><strong>Itens Utilizáveis:</strong> {{ $personagem->itens_utilizaveis }}</div>
      @endif
      
      @if($personagem->itens_chave)
      <div class="info-line"><strong>Item-Chave:</strong> {{ $personagem->itens_chave }}</div>
      @endif
      
      @if($personagem->itens_maldicao)
      <div class="info-line"><strong>Maldição:</strong> {{ $personagem->itens_maldicao }}</div>
      @endif
      
      @if($personagem->moedas)
      <div class="info-line"><strong>Moedas:</strong> {{ $personagem->moedas }}</div>
      @endif
      
      @if($personagem->peso_carga)
      <div class="info-line"><strong>Peso Carregado:</strong> {{ $personagem->peso_carga }}</div>
      @endif
    </section>
    @endif

    <!-- PERSONALIDADE -->
    @if($personagem->tracos_personalidade || $personagem->ideais || $personagem->vinculos || $personagem->defeitos || $personagem->medos)
    <section class="block">
      <h2>Personalidade</h2>

      @if($personagem->tracos_personalidade)
      <div class="info-line"><strong>Traços:</strong> {{ $personagem->tracos_personalidade }}</div>
      @endif
      
      @if($personagem->ideais)
      <div class="info-line"><strong>Ideais:</strong> {{ $personagem->ideais }}</div>
      @endif
      
      @if($personagem->vinculos)
      <div class="info-line"><strong>Vínculos:</strong> {{ $personagem->vinculos }}</div>
      @endif
      
      @if($personagem->defeitos)
      <div class="info-line"><strong>Defeitos:</strong> {{ $personagem->defeitos }}</div>
      @endif
      
      @if($personagem->medos)
      <div class="info-line"><strong>Medo:</strong> {{ $personagem->medos }}</div>
      @endif
    </section>
    @endif

    <!-- HISTÓRIA -->
    @if($personagem->historia || $personagem->evento_marcante || $personagem->segredo)
    <section class="block">
      <h2>História</h2>

      @if($personagem->historia)
      <p>{{ $personagem->historia }}</p>
      @endif

      @if($personagem->evento_marcante)
      <div class="info-line"><strong>Evento Marcante:</strong> {{ $personagem->evento_marcante }}</div>
      @endif
      
      @if($personagem->segredo)
      <div class="info-line"><strong>Segredo:</strong> {{ $personagem->segredo }}</div>
      @endif
    </section>
    @endif

    <!-- FRASE -->
    @if($personagem->frase_efeito)
    <section class="block">
      <h2>Frase de Efeito</h2>
      <p><em>"{{ $personagem->frase_efeito }}"</em></p>
    </section>
    @endif

  </div>

</div>

</body>
</html>
