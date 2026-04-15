<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $cenario->nome ?? 'Cenário' }} - Ficha de Cenario RPG</title>
  <meta name="description" content="Ficha completa do cenario {{ $cenario->nome ?? 'Sem nome' }} para RPG D&D 5e." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset(path: 'css/formulario/painel_formulario_show_cenario.css') }}">
</head>

<body>
  <div class="page">
    <nav class="top-nav">
      <div class="container nav-inner">
        <div class="brand">
          <div class="brand-icon scene-brand"><i class="ri-landscape-line"></i></div>
          <span>{{ $cenario->nome ?? 'Cenário' }}</span>
        </div>

        <div class="nav-links">
          <a href="#geografia">Geografia</a>
          <a href="#populacao">Populacao</a>
          <a href="#historia">Historia</a>
          <a href="#ameacas">Ameacas</a>
          <a href="#exploracao">Exploracao</a>
        </div>

        <a href="#" class="scroll-to-top" title="Voltar ao topo">
          <i class="ri-arrow-up-line"></i>
        </a>
      </div>
    </nav>

    <main>
      <!-- ===================   SECAO HERO - Identificacao do Cenario  =================== -->
      <section class="section hero">
        <div class="container hero-grid">
          <!-- Card da Imagem -->
          <div class="hero-image-container">
            <div class="hero-image-card">
              @if($cenario->imagem_tipo === 'url')
                <img src="{{ $cenario->imagem_valor }}" alt="{{ $cenario->nome }}" />
              @elseif($cenario->imagem_tipo === 'arquivo')
                <img src="{{ asset('storage/' . $cenario->imagem_valor) }}" alt="{{ $cenario->nome }}" />
              @else
                <img src="{{ asset('imagens/placeholder-cenario.png') }}" alt="{{ $cenario->nome }}" />
              @endif
            </div>
          </div>

          <!-- Conteudo Principal -->
          <div class="hero-content">
            <!-- Titulo e Tags -->
            <div class="hero-header">
              <h1>{{ $cenario->nome }}</h1>
              <div class="creature-tags">
                @if($cenario->tipo)
                  <span class="creature-tag scene-type">{{ $cenario->tipo }}</span>
                @endif
                @if($cenario->ambientacao)
                  <span class="creature-tag scene-setting">{{ $cenario->ambientacao }}</span>
                @endif
                @if($cenario->periodo_temporal)
                  <span class="creature-tag scene-era">{{ $cenario->periodo_temporal }}</span>
                @endif
              </div>
            </div>

            <!-- Stats Essenciais do Cenario -->
            <div class="hero-essential-stats">
              @if($cenario->clima)
              <div class="essential-stat">
                <div class="stat-icon scene-climate">
                  <i class="ri-windy-line"></i>
                </div>
                <div class="stat-info">
                  <small>Clima</small>
                  <strong>{{ $cenario->clima }}</strong>
                </div>
              </div>
              @endif

              @if($cenario->presenca_magia)
              <div class="essential-stat">
                <div class="stat-icon scene-magic">
                  <i class="ri-magic-line"></i>
                </div>
                <div class="stat-info">
                  <small>Presenca Magica</small>
                  <strong>{{ $cenario->presenca_magia }}</strong>
                </div>
              </div>
              @endif

              @if($cenario->nivel_tecnologico)
              <div class="essential-stat">
                <div class="stat-icon scene-tech">
                  <i class="ri-hammer-line"></i>
                </div>
                <div class="stat-info">
                  <small>Nivel Tecnologico</small>
                  <strong>{{ $cenario->nivel_tecnologico }}</strong>
                </div>
              </div>
              @endif
            </div>

            <!-- Descricao do Cenario -->
            @if($cenario->descricao_fisica)
            <div class="scene-description-card">
              <div class="scene-desc-header">
                <div class="scene-desc-icon">
                  <i class="ri-quill-pen-line"></i>
                </div>
                <h3>Visao Geral</h3>
              </div>
              <p style="white-space: pre-line;">{{ $cenario->descricao_fisica }}</p>
            </div>
            @endif

            <!-- Instituicoes Magicas -->
            @if($cenario->instituicoes_magicas_cientificas)
            <div class="scene-institutions-card">
              <div class="scene-inst-header">
                <div class="scene-inst-icon">
                  <i class="ri-ancient-pavilion-line"></i>
                </div>
                <h3>Instituicoes Arcanas</h3>
              </div>
              <p style="white-space: pre-line;">{{ $cenario->instituicoes_magicas_cientificas }}</p>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO GEOGRAFIA E AMBIENTE  =================== -->
      <section class="section" id="geografia">
        <div class="container section-narrow">
          <h2 class="scene-green"><i></i> Geografia &amp; Ambiente</h2>

          <!-- Cards de Recursos e Clima -->
          <div class="appearance-overview-grid">
            @if($cenario->recursos_naturais)
            <div class="appearance-card scene-card-resources">
              <div class="appearance-card-header">
                <div class="appearance-icon scene-resource-icon">
                  <i class="ri-leaf-line"></i>
                </div>
                <h3>Recursos Naturais</h3>
              </div>
              <div class="appearance-content">
                <p style="white-space: pre-line;">{{ $cenario->recursos_naturais }}</p>
              </div>
            </div>
            @endif
          </div>

          <!-- Locais Importantes -->
          @if($cenario->locais_importantes)
          <div class="appearance-habitat-section">
            <div class="habitat-header">
              <div class="habitat-icon scene-habitat-icon">
                <i class="ri-map-pin-line"></i>
              </div>
              <h3>Locais Importantes</h3>
            </div>

            <div class="habitat-grid">
              <div class="habitat-card scene-loc-laments">
                <div class="habitat-card-icon scene-loc-icon">
                  <i class="ri-map-pin-fill"></i>
                </div>
                <div class="habitat-info">
                  <div style="white-space: pre-line;">{{ $cenario->locais_importantes }}</div>
                </div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO POPULACAO E CULTURA  =================== -->
      <section class="section" id="populacao">
        <div class="container section-narrow">
          <h2><i></i> Populacao &amp; Cultura</h2>

          <!-- Racas e Sociedade -->
          <div class="mechanics-row">
            @if($cenario->racas_especies)
            <div class="mechanics-card scene-card">
              <h3><i class="ri-group-line"></i> Racas &amp; Especies</h3>
              <div class="scene-text-content">
                <p style="white-space: pre-line;">{{ $cenario->racas_especies }}</p>
              </div>
            </div>
            @endif

            @if($cenario->sociedade)
            <div class="mechanics-card scene-card">
              <h3><i class="ri-community-line"></i> Sociedade</h3>
              <div class="scene-text-content">
                <p style="white-space: pre-line;">{{ $cenario->sociedade }}</p>
              </div>
            </div>
            @endif
          </div>

          <!-- Crencas e Linguas -->
          <div class="mechanics-row">
            @if($cenario->crencas_religiao)
            <div class="mechanics-card scene-card">
              <h3><i class="ri-ghost-line"></i> Crencas &amp; Religiao</h3>
              <div class="scene-text-content">
                <p style="white-space: pre-line;">{{ $cenario->crencas_religiao }}</p>
              </div>
            </div>
            @endif

            @if($cenario->linguas_costumes)
            <div class="mechanics-card scene-card">
              <h3><i class="ri-translate-2"></i> Linguas &amp; Costumes</h3>
              <div class="scene-text-content">
                <p style="white-space: pre-line;">{{ $cenario->linguas_costumes }}</p>
              </div>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO HISTORIA E POLITICA  =================== -->
      <section class="section" id="historia">
        <div class="container section-narrow">
          <h2 class="cyan"><i></i> Historia &amp; Politica</h2>

          <!-- Card de Eventos Importantes - Destaque -->
          @if($cenario->eventos_importantes)
          <div class="scene-events-card">
            <div class="scene-events-header">
              <div class="scene-events-icon">
                <i class="ri-history-line"></i>
              </div>
              <div class="scene-events-title">
                <h3>Eventos Importantes</h3>
              </div>
            </div>
            <div class="scene-events-list">
              <div class="scene-event-item">
                <div class="scene-event-content">
                  <div style="white-space: pre-line;">{{ $cenario->eventos_importantes }}</div>
                </div>
              </div>
            </div>
          </div>
          @endif

          <!-- Conflitos e Lideres -->
          <div class="mechanics-row">
            @if($cenario->conflitos_atuais)
            <div class="mechanics-card scene-card">
              <h3><i class="ri-sword-line"></i> Conflitos Atuais</h3>
              <div class="scene-text-content">
                <p style="white-space: pre-line;">{{ $cenario->conflitos_atuais }}</p>
              </div>
            </div>
            @endif

            @if($cenario->lideres_personagens)
            <div class="mechanics-card scene-card">
              <h3><i class="ri-user-star-line"></i> Lideres &amp; Personagens</h3>
              <div class="scene-text-content">
                <p style="white-space: pre-line;">{{ $cenario->lideres_personagens }}</p>
              </div>
            </div>
            @endif
          </div>

          <!-- Aliancas e Inimizades -->
          @if($cenario->aliancas_inimizades)
          <div class="mechanics-card full-width scene-card">
            <h3><i class="ri-links-line"></i> Aliancas &amp; Inimizades</h3>
            <div class="scene-text-content">
              <p style="white-space: pre-line;">{{ $cenario->aliancas_inimizades }}</p>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO AMEACAS E DESAFIOS  =================== -->
      <section class="section" id="ameacas">
        <div class="container section-narrow">
          <h2 class="red"><i></i> Ameacas &amp; Desafios</h2>

          <!-- Inimigos Comuns -->
          @if($cenario->inimigos_comuns)
          <div class="actions-label">
            <span>Inimigos Comuns</span>
          </div>

          <div class="attacks-grid">
            <div class="attack-card scene-threat-card">
              <div class="attack-header">
                <div class="attack-icon">
                  <i class="ri-skull-line"></i>
                </div>
                <div class="attack-info">
                  <h3>Inimigos</h3>
                </div>
              </div>
              <div class="damage-info">
                <div style="white-space: pre-line;">{{ $cenario->inimigos_comuns }}</div>
              </div>
            </div>
          </div>
          @endif

          <!-- Perigos Naturais -->
          @if($cenario->perigos_naturais)
          <div class="actions-label">
            <span>Perigos Naturais</span>
          </div>

          <div class="scene-hazards-grid">
            <div class="scene-hazard-item">
              <div class="scene-hazard-icon">
                <i class="ri-alert-line"></i>
              </div>
              <div style="white-space: pre-line;">{{ $cenario->perigos_naturais }}</div>
            </div>
          </div>
          @endif

          <!-- Misterios e Segredos -->
          @if($cenario->misterios_segredos)
          <div class="actions-label">
            <span>Misterios &amp; Segredos</span>
          </div>

          <div class="scene-mystery-card">
            <div class="scene-mystery-icon">
              <i class="ri-eye-off-line"></i>
            </div>
            <div class="scene-mystery-content">
              <div style="white-space: pre-line;">{{ $cenario->misterios_segredos }}</div>
            </div>
          </div>
          @endif

          <!-- Conflitos Internos -->
          @if($cenario->conflitos_internos)
          <div class="mechanics-card full-width scene-card" style="margin-top: 24px;">
            <h3><i class="ri-spy-line"></i> Conflitos Internos</h3>
            <div class="scene-text-content">
              <p style="white-space: pre-line;">{{ $cenario->conflitos_internos }}</p>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO EXPLORACAO E INTERACAO  =================== -->
      <section class="section" id="exploracao">
        <div class="container section-narrow">
          <h2><i></i> Exploracao &amp; Interacao</h2>

          <!-- Locais de Aventura -->
          @if($cenario->locais_aventuras || $cenario->recursos_jogadores)
          <div class="lore-section-label">
            <span>Locais de Aventura</span>
          </div>

          <div class="behavior-grid">
            @if($cenario->locais_aventuras)
            <div class="behavior-card scene-adventure-card">
              <div class="behavior-header">
                <div class="behavior-icon scene-adventure-icon"><i class="ri-compass-3-line"></i></div>
                <h3>Exploracao</h3>
              </div>
              <div style="white-space: pre-line;">{{ $cenario->locais_aventuras }}</div>
            </div>
            @endif

            @if($cenario->recursos_jogadores)
            <div class="behavior-card scene-adventure-card">
              <div class="behavior-header">
                <div class="behavior-icon scene-adventure-icon"><i class="ri-box-3-line"></i></div>
                <h3>Recursos para Jogadores</h3>
              </div>
              <div style="white-space: pre-line;">{{ $cenario->recursos_jogadores }}</div>
            </div>
            @endif
          </div>
          @endif

          <!-- NPCs Importantes -->
          @if($cenario->npcs_importantes)
          <div class="lore-section-label">
            <span>NPCs Importantes</span>
          </div>

          <div class="legendary-actions">
            <div class="legendary-action scene-npc-item">
              <div class="action-content">
                <div style="white-space: pre-line;">{{ $cenario->npcs_importantes }}</div>
              </div>
            </div>
          </div>
          @endif

          <!-- Recompensas e Tesouros -->
          @if($cenario->recompensas_tesouros)
          <h2><i></i> Recompensas &amp; Tesouros</h2>

          <div class="lore-rewards-grid">
            <div class="reward-card scene-reward-artifact">
              <div class="reward-header">
                <div class="reward-icon scene-reward-icon"><i class="ri-treasure-map-line"></i></div>
                <h3>Tesouros</h3>
              </div>
              <div class="reward-details">
                <div style="white-space: pre-line;">{{ $cenario->recompensas_tesouros }}</div>
              </div>
            </div>
          </div>
          @endif

          <!-- Divisor -->
          <div class="container divider"></div>

          <!-- Fechamento da seção -->
        </div>
      </section>


</main>

</div>
</body>

</html>