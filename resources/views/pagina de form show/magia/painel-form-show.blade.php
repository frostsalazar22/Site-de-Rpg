<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $magia->nome }} - Ficha de Magia RPG</title>
  <meta name="description" content="Ficha completa da magia {{ $magia->nome }} para RPG D&D 5e." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show_magia.css') }}">
</head>

<body>
  <div class="page">
    <nav class="top-nav">
      <div class="container nav-inner">
        <div class="brand">
          <div class="brand-icon spell-brand"><i class="ri-magic-line"></i></div>
          <span>{{ $magia->nome }}</span>
        </div>

        <div class="nav-links">
          <a href="#conjuracao">Conjuracao</a>
          <a href="#efeitos">Efeitos</a>
          <a href="#riscos">Riscos</a>
          <a href="#evolucao">Evolucao</a>
        </div>

        <a href="#" class="scroll-to-top" title="Voltar ao topo">
          <i class="ri-arrow-up-line"></i>
        </a>
      </div>
    </nav>

    <main>
      <!-- ===================   SECAO HERO - Identificacao da Magia  =================== -->
      <section class="section hero">
        <div class="container hero-grid">
          <!-- Card da Imagem -->
          <div class="hero-image-container">
            <div class="hero-image-card">
              @if($magia->imagem_tipo === 'arquivo' && $magia->imagem_valor)
                <img src="{{ asset('storage/' . $magia->imagem_valor) }}" alt="{{ $magia->nome }}" />
              @elseif($magia->imagem_tipo === 'url' && $magia->imagem_valor)
                <img src="{{ $magia->imagem_valor }}" alt="{{ $magia->nome }}" />
              @else
                <img src="https://via.placeholder.com/400x500/1a1a2e/16a085?text=Magia" alt="{{ $magia->nome }}" />
              @endif
            </div>
          </div>

          <!-- Conteudo Principal -->
          <div class="hero-content">
            <!-- Titulo e Tags -->
            <div class="hero-header">
              <h1>{{ $magia->nome }}</h1>
              <div class="creature-tags">
                @if($magia->escola)
                  <span class="creature-tag spell-school">{{ $magia->escola }}</span>
                @endif
                @if($magia->nivel !== null)
                  <span class="creature-tag spell-level">{{ $magia->nivel }}o Nivel</span>
                @endif
                <span class="creature-tag {{ $magia->ritual ? 'spell-ritual-yes' : 'spell-ritual-no' }}">
                  {{ $magia->ritual ? 'Ritual' : 'Nao-Ritual' }}
                </span>
              </div>
            </div>

            <!-- Stats Essenciais da Magia -->
            <div class="hero-essential-stats">
              @if($magia->acao_conjuracao)
              <div class="essential-stat">
                <div class="stat-icon spell-action">
                  <i class="ri-timer-line"></i>
                </div>
                <div class="stat-info">
                  <small>Acao de Conjuracao</small>
                  <strong>{{ $magia->acao_conjuracao }}</strong>
                </div>
              </div>
              @endif

              @if($magia->custo_conjuracao)
              <div class="essential-stat">
                <div class="stat-icon spell-cost">
                  <i class="ri-sparkling-line"></i>
                </div>
                <div class="stat-info">
                  <small>Custo</small>
                  <strong>{{ $magia->custo_conjuracao }}</strong>
                </div>
              </div>
              @endif

              @if($magia->duracao)
              <div class="essential-stat">
                <div class="stat-icon spell-duration">
                  <i class="ri-hourglass-line"></i>
                </div>
                <div class="stat-info">
                  <small>Duracao</small>
                  <strong>{{ $magia->duracao }}</strong>
                </div>
              </div>
              @endif

              @if($magia->area_efeito)
              <div class="essential-stat">
                <div class="stat-icon spell-range">
                  <i class="ri-focus-3-line"></i>
                </div>
                <div class="stat-info">
                  <small>Area de Efeito</small>
                  <strong>{{ $magia->area_efeito }}</strong>
                </div>
              </div>
              @endif
            </div>

            <!-- Classes e Origem -->
            <div class="spell-origin-section">
              @if($magia->classe_usuario)
              <div class="spell-classes-card">
                <div class="spell-card-header">
                  <div class="spell-card-icon spell-class-icon">
                    <i class="ri-group-line"></i>
                  </div>
                  <h3>Classes</h3>
                </div>
                <div class="spell-class-chips">
                  <span class="lang-chip spell-blue">{{ $magia->classe_usuario }}</span>
                </div>
              </div>
              @endif

              @if($magia->origem_magia)
              <div class="spell-source-card">
                <div class="spell-card-header">
                  <div class="spell-card-icon spell-source-icon">
                    <i class="ri-ancient-gate-line"></i>
                  </div>
                  <h3>Origem</h3>
                </div>
                <p style="white-space: pre-line;">{{ $magia->origem_magia }}</p>
              </div>
              @endif
            </div>

            <!-- Escala -->
            @if($magia->escala_magia)
            <div class="spell-scale-badge">
              <i class="ri-arrow-up-circle-line"></i>
              <span>{{ $magia->escala_magia }}</span>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO CONJURACAO & COMPONENTES  =================== -->
      <section class="section" id="conjuracao">
        <div class="container section-narrow">
          <h2 class="spell-blue-h2"><i></i> Conjuracao &amp; Componentes</h2>

          <!-- Componentes -->
          <div class="appearance-overview-grid">
            <div class="appearance-card spell-card-verbal">
              <div class="appearance-card-header">
                <div class="appearance-icon spell-verbal-icon">
                  <i class="ri-chat-voice-line"></i>
                </div>
                <h3>Componentes Necessarios</h3>
              </div>
              <div class="appearance-content">
                <div class="spell-components-list">
                  <div class="spell-component-item {{ $magia->verbal ? 'spell-comp-active' : 'spell-comp-inactive' }}">
                    <i class="{{ $magia->verbal ? 'ri-checkbox-circle-fill' : 'ri-checkbox-blank-circle-line' }}"></i>
                    <div>
                      <strong>Verbal (V)</strong>
                      <small>{{ $magia->verbal ? 'Palavras de poder necessarias' : 'Nao requerido' }}</small>
                    </div>
                  </div>
                  <div class="spell-component-item {{ $magia->somatico ? 'spell-comp-active' : 'spell-comp-inactive' }}">
                    <i class="{{ $magia->somatico ? 'ri-checkbox-circle-fill' : 'ri-checkbox-blank-circle-line' }}"></i>
                    <div>
                      <strong>Somatico (S)</strong>
                      <small>{{ $magia->somatico ? 'Gestos ritualisticos' : 'Nao requerido' }}</small>
                    </div>
                  </div>
                  <div class="spell-component-item {{ $magia->material ? 'spell-comp-active' : 'spell-comp-inactive' }}">
                    <i class="{{ $magia->material ? 'ri-checkbox-circle-fill' : 'ri-checkbox-blank-circle-line' }}"></i>
                    <div>
                      <strong>Material (M)</strong>
                      <small>{{ $magia->material ? 'Componente fisico necessario' : 'Nao requerido' }}</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            @if($magia->material)
            <div class="appearance-card spell-card-material">
              <div class="appearance-card-header">
                <div class="appearance-icon spell-material-icon">
                  <i class="ri-flask-line"></i>
                </div>
                <h3>Material Requerido</h3>
              </div>
              <div class="appearance-content">
                <div class="spell-material-display">
                  <div class="spell-material-item">
                    <i class="ri-flask-line"></i>
                    <p style="white-space: pre-line;">{{ $magia->material }}</p>
                  </div>
                </div>
              </div>
            </div>
            @endif
          </div>

          <!-- Detalhes de Conjuracao -->
          <div class="mechanics-stats">
            @if($magia->acao_conjuracao)
            <div class="stat-tile spell-stat-tile">
              <small>Acao</small>
              <strong>{{ $magia->acao_conjuracao }}</strong>
            </div>
            @endif
            @if($magia->custo_conjuracao)
            <div class="stat-tile spell-stat-tile">
              <small>Custo</small>
              <strong class="spell-blue-text">{{ $magia->custo_conjuracao }}</strong>
            </div>
            @endif
            <div class="stat-tile spell-stat-tile">
              <small>Ritual</small>
              <strong class="{{ $magia->ritual ? 'spell-blue-text' : 'spell-muted-text' }}">
                {{ $magia->ritual ? 'Sim' : 'Nao' }}
              </strong>
            </div>
            @if($magia->limites_uso)
            <div class="stat-tile spell-stat-tile">
              <small>Limite de Uso</small>
              <strong class="warn-text">{{ $magia->limites_uso }}</strong>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO EFEITOS  =================== -->
      <section class="section" id="efeitos">
        <div class="container section-narrow">
          <h2><i></i> Efeitos &amp; Mecanicas</h2>

          <!-- Efeito Principal - Card Destaque -->
          @if($magia->efeito_principal)
          <div class="spell-main-effect">
            <div class="special-header">
              <div class="special-icon spell-effect-icon">
                <i class="ri-virus-line"></i>
              </div>
              <div class="special-title">
                <h3>Efeito Principal</h3>
                @if($magia->tipo_efeito)
                  <span class="recharge spell-effect-type">{{ $magia->tipo_efeito }}</span>
                @endif
              </div>
            </div>
            <div class="special-description">
              <p style="white-space: pre-line;">{{ $magia->efeito_principal }}</p>
            </div>
          </div>
          @endif

          <!-- Stats do Efeito -->
          @if($magia->alvo || $magia->area_efeito || $magia->duracao)
          <div class="actions-label">
            <span>Parametros do Efeito</span>
          </div>

          <div class="attacks-grid">
            @if($magia->alvo)
            <div class="attack-card spell-param-card spell-param-target">
              <div class="attack-header">
                <div class="attack-icon">
                  <i class="ri-focus-2-line"></i>
                </div>
                <div class="attack-info">
                  <h3>Alvo</h3>
                </div>
              </div>
              <div class="damage-info">
                <span class="damage-label">Selecao</span>
                <span class="damage-value">{{ $magia->alvo }}</span>
              </div>
            </div>
            @endif

            @if($magia->area_efeito)
            <div class="attack-card spell-param-card spell-param-area">
              <div class="attack-header">
                <div class="attack-icon">
                  <i class="ri-radio-button-line"></i>
                </div>
                <div class="attack-info">
                  <h3>Area</h3>
                </div>
              </div>
              <div class="damage-info">
                <span class="damage-label">Cobertura</span>
                <span class="damage-value">{{ $magia->area_efeito }}</span>
              </div>
            </div>
            @endif

            @if($magia->duracao)
            <div class="attack-card spell-param-card spell-param-duration">
              <div class="attack-header">
                <div class="attack-icon">
                  <i class="ri-time-line"></i>
                </div>
                <div class="attack-info">
                  <h3>Duracao</h3>
                </div>
              </div>
              <div class="damage-info">
                <span class="damage-label">Temporizador</span>
                <span class="damage-value">{{ $magia->duracao }}</span>
              </div>
            </div>
            @endif
          </div>
          @endif

          <!-- Resistencia -->
          @if($magia->resistencia || $magia->interrupcoes)
          <div class="mechanics-row">
            @if($magia->resistencia)
            <div class="mechanics-card spell-mech-card">
              <h3><i class="ri-shield-check-line"></i> Resistencia</h3>
              <div class="spell-text-content">
                <p style="white-space: pre-line;">{{ $magia->resistencia }}</p>
              </div>
            </div>
            @endif

            @if($magia->interrupcoes)
            <div class="mechanics-card spell-mech-card">
              <h3><i class="ri-forbid-line"></i> Interrupcoes</h3>
              <div class="spell-text-content">
                <p style="white-space: pre-line;">{{ $magia->interrupcoes }}</p>
              </div>
            </div>
            @endif
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO RISCOS & CONSEQUENCIAS  =================== -->
      <section class="section" id="riscos">
        <div class="container section-narrow">
          <h2 class="red"><i></i> Riscos &amp; Consequencias</h2>

          <!-- Falha Critica - Card Destaque -->
          @if($magia->falha_critica)
          <div class="spell-risk-card spell-risk-critical">
            <div class="spell-risk-header">
              <div class="spell-risk-icon spell-risk-icon-critical">
                <i class="ri-error-warning-line"></i>
              </div>
              <div>
                <h4>Falha Critica</h4>
                <span class="spell-risk-severity">Perigo Extremo</span>
              </div>
            </div>
            <p style="white-space: pre-line;">{{ $magia->falha_critica }}</p>
          </div>
          @endif

          <!-- Custos Narrativos e Rastro -->
          @if($magia->custo_narrativo || $magia->rastro_magico)
          <div class="mechanics-row">
            @if($magia->custo_narrativo)
            <div class="mechanics-card spell-mech-card">
              <h3><i class="ri-skull-line"></i> Custo Narrativo</h3>
              <div class="spell-text-content">
                <p style="white-space: pre-line;">{{ $magia->custo_narrativo }}</p>
              </div>
            </div>
            @endif

            @if($magia->rastro_magico)
            <div class="mechanics-card spell-mech-card">
              <h3><i class="ri-search-eye-line"></i> Rastro Magico</h3>
              <div class="spell-text-content">
                <p style="white-space: pre-line;">{{ $magia->rastro_magico }}</p>
              </div>
            </div>
            @endif
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO EVOLUCAO & VINCULO  =================== -->
      <section class="section" id="evolucao">
        <div class="container section-narrow">
          <h2 class="cyan"><i></i> Evolucao &amp; Vinculo</h2>

          <!-- Aprimoramento - Card de Destaque -->
          @if($magia->aprimoramento)
          <div class="spell-upgrade-card">
            <div class="spell-upgrade-header">
              <div class="spell-upgrade-icon">
                <i class="ri-arrow-up-double-line"></i>
              </div>
              <div class="spell-upgrade-title">
                <h3>Aprimoramento em Niveis Superiores</h3>
              </div>
            </div>
            <div class="spell-upgrade-content">
              <p style="white-space: pre-line;">{{ $magia->aprimoramento }}</p>
            </div>
          </div>
          @endif

          <!-- Vinculo e Variacoes -->
          @if($magia->vinculo || $magia->variacoes_regionais)
          <div class="mechanics-row">
            @if($magia->vinculo)
            <div class="mechanics-card spell-mech-card">
              <h3><i class="ri-links-line"></i> Vinculo</h3>
              <div class="spell-text-content">
                <p style="white-space: pre-line;">{{ $magia->vinculo }}</p>
              </div>
            </div>
            @endif

            @if($magia->variacoes_regionais)
            <div class="mechanics-card spell-mech-card">
              <h3><i class="ri-map-2-line"></i> Variacoes Regionais</h3>
              <div class="spell-text-content">
                <p style="white-space: pre-line;">{{ $magia->variacoes_regionais }}</p>
              </div>
            </div>
            @endif
          </div>
          @endif

          <!-- Divisor -->
          <div class="container divider"></div>

          <!-- Notas do Mestre -->
          <h2 class="cyan"><i></i> Notas do Mestre</h2>

          <div class="lore-master-notes">
            <div class="master-note-card spell-note-tactics">
              <div class="note-icon spell-note-icon"><i class="ri-lightbulb-line"></i></div>
              <div class="note-content">
                <h4>Sobre Esta Magia</h4>
                <p>Esta ficha apresenta os detalhes completos da magia conforme cadastrados. Use as informacoes para integrar a magia em suas sessoes de RPG.</p>
                <div class="note-tags">
                  <span class="note-tag spell-note-tag">Sistema</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

  </div>
</body>

</html>
