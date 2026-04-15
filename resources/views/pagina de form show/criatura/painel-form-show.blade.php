@php
  // Função para calcular modificador de atributo
  function calcularModificador($valor) {
    if (!$valor) return 0;
    return floor(($valor - 10) / 2);
  }

  // Calcular modificadores
  $modFor = calcularModificador($criatura->for);
  $modDes = calcularModificador($criatura->des);
  $modCon = calcularModificador($criatura->con);
  $modInt = calcularModificador($criatura->int);
  $modSab = calcularModificador($criatura->sab);
  $modCar = calcularModificador($criatura->car);

  // Formatar modificadores com sinal
  function formatarModificador($mod) {
    return ($mod >= 0 ? '+' : '') . $mod;
  }

  // Calcular porcentagem para barra (30 = 100%)
  function calcularPorcentagem($valor) {
    if (!$valor) return 0;
    return min(100, ($valor / 30) * 100);
  }
@endphp
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $criatura->nome }} - Ficha RPG</title>
  <meta name="description" content="Ficha completa de {{ $criatura->nome }} para RPG D&D 5e." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show_criatura.css') }}">
</head>

<body>
  <div class="page">
    <nav class="top-nav">
      <div class="container nav-inner">
        <div class="brand">
          <div class="brand-icon"><i class="ri-fire-fill"></i></div>
          <span>{{ $criatura->nome }}</span>
        </div>

        <div class="nav-links">
          <a href="#aparencia">Aparência</a>
          <a href="#mecanicas">Mecânicas</a>
          <a href="#acoes">Ações</a>
          <a href="#lore">Lore</a>
        </div>

        <a href="#" class="scroll-to-top" title="Voltar ao topo">
          <i class="ri-arrow-up-line"></i>
        </a>
      </div>
    </nav>

    <main>

      <section class="section hero">
        <div class="container hero-grid">
          <!-- Card da Imagem -->
          <div class="hero-image-container">
            <div class="hero-image-card">
              @if($criatura->imagem_tipo === 'url')
                <img src="{{ $criatura->imagem_valor }}" alt="{{ $criatura->nome }}" />
              @elseif($criatura->imagem_tipo === 'arquivo')
                <img src="{{ asset('storage/' . $criatura->imagem_valor) }}" alt="{{ $criatura->nome }}" />
              @else
                <img src="{{ asset('imagens/placeholder-criatura.png') }}" alt="{{ $criatura->nome }}" />
              @endif
            </div>
          </div>

          <!-- Conteúdo Principal -->
          <div class="hero-content">
            <!-- Título e Tags -->
            <div class="hero-header">
              <h1>{{ $criatura->nome }}</h1>
              <div class="creature-tags">
                @if($criatura->tipo)
                  <span class="creature-tag type">{{ $criatura->tipo }}</span>
                @endif
                @if($criatura->subtipo)
                  <span class="creature-tag subtype">{{ $criatura->subtipo }}</span>
                @endif
                @if($criatura->alinhamento)
                  <span class="creature-tag alignment">{{ $criatura->alinhamento }}</span>
                @endif
              </div>
            </div>

            <!-- Stats Essenciais -->
            <div class="hero-essential-stats">
              @if($criatura->tamanho)
              <div class="essential-stat">
                <div class="stat-icon size">
                  <i class="ri-fullscreen-line"></i>
                </div>
                <div class="stat-info">
                  <small>Tamanho</small>
                  <strong>{{ $criatura->tamanho }}</strong>
                </div>
              </div>
              @endif

              @if($criatura->velocidade)
              <div class="essential-stat">
                <div class="stat-icon speed">
                  <i class="ri-speed-line"></i>
                </div>
                <div class="stat-info">
                  <small>Velocidade</small>
                  <strong>{{ $criatura->velocidade }}</strong>
                </div>
              </div>
              @endif

              @if($criatura->classe_desafio)
              <div class="essential-stat">
                <div class="stat-icon challenge">
                  <i class="ri-skull-line"></i>
                </div>
                <div class="stat-info">
                  <small>Nível de Desafio</small>
                  <strong class="challenge-rating">{{ $criatura->classe_desafio }}</strong>
                </div>
              </div>
              @endif

              @if($criatura->categoria_perigo)
              <div class="essential-stat">
                <div class="stat-icon threat">
                  <i class="ri-alert-line"></i>
                </div>
                <div class="stat-info">
                  <small>Perigo</small>
                  <strong class="threat-level">{{ $criatura->categoria_perigo }}</strong>
                </div>
              </div>
              @endif

              @if($criatura->pontos_vida)
              <div class="essential-stat">
                <div class="stat-icon health">
                  <i class="ri-heart-pulse-line"></i>
                </div>
                <div class="stat-info">
                  <small>Pontos de Vida</small>
                  <strong class="hp-value">{{ $criatura->pontos_vida }}</strong>
                </div>
              </div>
              @endif

              @if($criatura->classe_armadura)
              <div class="essential-stat">
                <div class="stat-icon armor">
                  <i class="ri-shield-check-line"></i>
                </div>
                <div class="stat-info">
                  <small>Classe de Armadura</small>
                  <strong class="ac-value">{{ $criatura->classe_armadura }}</strong>
                </div>
              </div>
              @endif

            </div>

            <!-- Informações Vitais -->
            <div class="hero-vitals">

            </div>

            <!-- Seção de Atributos -->
            <div class="hero-attributes-section">
              <!-- Radar Chart Compacto -->
              <div class="attributes-radar">
                <svg viewBox="0 0 200 200" class="radar-svg">
                  <!-- Grid do radar -->
                  <g stroke="rgba(255,255,255,0.08)" fill="none">
                    <polygon points="100,20 160,55 160,145 100,180 40,145 40,55" />
                    <polygon points="100,35 145,65 145,135 100,165 55,135 55,65" stroke="rgba(255,255,255,0.06)" />
                    <polygon points="100,50 130,75 130,125 100,150 70,125 70,75" stroke="rgba(255,255,255,0.04)" />
                  </g>

                  <!-- Linhas de divisão -->
                  <g stroke="rgba(255,255,255,0.05)">
                    <line x1="100" y1="100" x2="100" y2="20" />
                    <line x1="100" y1="100" x2="160" y2="55" />
                    <line x1="100" y1="100" x2="160" y2="145" />
                    <line x1="100" y1="100" x2="100" y2="180" />
                    <line x1="100" y1="100" x2="40" y2="145" />
                    <line x1="100" y1="100" x2="40" y2="55" />
                  </g>

                  <!-- Área dos valores -->
                  <polygon points="100,29 122,87 156,133 100,141 70,118 77,87" fill="rgba(248,113,113,0.15)" stroke="rgba(248,113,113,0.6)" stroke-width="1.5" />

                  <!-- Pontos dos atributos -->
                  <g fill="rgba(248,113,113,0.8)">
                    <circle cx="100" cy="29" r="2" />
                    <circle cx="122" cy="87" r="2" />
                    <circle cx="156" cy="133" r="2" />
                    <circle cx="100" cy="141" r="2" />
                    <circle cx="70" cy="118" r="2" />
                    <circle cx="77" cy="87" r="2" />
                  </g>

                  <!-- Labels dos atributos -->
                  <g fill="rgba(255,255,255,0.5)" font-size="9" font-weight="600" text-anchor="middle">
                    <text x="100" y="12">FOR</text>
                    <text x="170" y="50">DES</text>
                    <text x="170" y="155">CON</text>
                    <text x="100" y="195">INT</text>
                    <text x="30" y="155">SAB</text>
                    <text x="30" y="50">CAR</text>
                  </g>
                </svg>
              </div>

              <!-- Lista de Atributos -->
              <div class="attributes-list">
                @if($criatura->for)
                <div class="attribute-item strength">
                  <div class="attr-header">
                    <span class="attr-label">FOR</span>
                    <span class="attr-value">{{ $criatura->for }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($criatura->for) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador($modFor) }}</small>
                </div>
                @endif

                @if($criatura->des)
                <div class="attribute-item dexterity">
                  <div class="attr-header">
                    <span class="attr-label">DES</span>
                    <span class="attr-value">{{ $criatura->des }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($criatura->des) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador($modDes) }}</small>
                </div>
                @endif

                @if($criatura->con)
                <div class="attribute-item constitution">
                  <div class="attr-header">
                    <span class="attr-label">CON</span>
                    <span class="attr-value">{{ $criatura->con }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($criatura->con) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador($modCon) }}</small>
                </div>
                @endif

                @if($criatura->int)
                <div class="attribute-item intelligence">
                  <div class="attr-header">
                    <span class="attr-label">INT</span>
                    <span class="attr-value">{{ $criatura->int }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($criatura->int) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador($modInt) }}</small>
                </div>
                @endif

                @if($criatura->sab)
                <div class="attribute-item wisdom">
                  <div class="attr-header">
                    <span class="attr-label">SAB</span>
                    <span class="attr-value">{{ $criatura->sab }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($criatura->sab) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador($modSab) }}</small>
                </div>
                @endif

                @if($criatura->car)
                <div class="attribute-item charisma">
                  <div class="attr-header">
                    <span class="attr-label">CAR</span>
                    <span class="attr-value">{{ $criatura->car }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($criatura->car) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador($modCar) }}</small>
                </div>
                @endif
              </div>
            </div>

          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <section class="section appearance-section" id="aparencia">
        <div class="container section-narrow">
          <h2><i></i> Aparência &amp; Presença</h2>

          <!-- Overview Cards -->
          <div class="appearance-overview-grid">
            @if($criatura->aparencia || $criatura->peso_altura)
            <div class="appearance-card physical">
              <div class="appearance-card-header">
                <div class="appearance-icon physical-icon">
                  <i class="ri-eye-line"></i>
                </div>
                <h3>Aparência Física</h3>
              </div>
              <div class="appearance-content">
                @if($criatura->aparencia)
                  <p>{{ $criatura->aparencia }}</p>
                @endif
                @if($criatura->peso_altura)
                <div class="physical-traits">
                  <div class="trait-detail">
                    <strong>Dimensões:</strong>
                    <span>{{ $criatura->peso_altura }}</span>
                  </div>
                </div>
                @endif
              </div>
            </div>
            @endif

            @if($criatura->presenca_ambiental)
            <div class="appearance-card presence">
              <div class="appearance-card-header">
                <div class="appearance-icon presence-icon">
                  <i class="ri-fire-line"></i>
                </div>
                <h3>Presença Ambiental</h3>
              </div>
              <div class="appearance-content">
                <p>{{ $criatura->presenca_ambiental }}</p>
              </div>
            </div>
            @endif
          </div>

          <!-- Habitat Section -->
          @if($criatura->localizacao_preferida)
          <div class="appearance-habitat-section">
            <div class="habitat-header">
              <div class="habitat-icon">
                <i class="ri-map-pin-line"></i>
              </div>
              <h3>Territórios & Habitats Preferenciais</h3>
            </div>

            <div class="habitat-grid">
              <div class="habitat-card volcanic">
                <div class="habitat-card-icon">
                  <i class="ri-map-pin-fill"></i>
                </div>
                <div class="habitat-info">
                  <h4>Localização Preferida</h4>
                  <p>{{ $criatura->localizacao_preferida }}</p>
                </div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <section class="section" id="mecanicas">
        <div class="container section-narrow">
          <h2 class="cyan"><i></i> Mecânicas Gerais</h2>

          <!-- Stats principais -->
          <div class="mechanics-stats">
            @if($criatura->iniciativa)
            <div class="stat-tile">
              <small>Iniciativa</small>
              <strong>{{ $criatura->iniciativa }}</strong>
            </div>
            @endif
            @if($criatura->percepcao_passiva)
            <div class="stat-tile">
              <small>Percepção Passiva</small>
              <strong>{{ $criatura->percepcao_passiva }}</strong>
            </div>
            @endif
            @if($criatura->sentidos)
            @php
              // Extrair visão no escuro e percepção às cegas do campo sentidos
              $sentidos = $criatura->sentidos;
            @endphp
            <div class="stat-tile">
              <small>Sentidos</small>
              <strong class="cyan-text">{{ $sentidos }}</strong>
            </div>
            @endif
          </div>

          <!-- Cards de comunicação -->
          <div class="mechanics-row">
            @if($criatura->idiomas)
            <div class="mechanics-card">
              <h3><i class="ri-translate-2"></i> Idiomas</h3>
              <div class="language-chips">
                @php
                  $idiomas = explode(',', $criatura->idiomas);
                @endphp
                @foreach($idiomas as $idioma)
                  <span class="lang-chip cyan">{{ trim($idioma) }}</span>
                @endforeach
              </div>
            </div>
            @endif
            @if($criatura->forma_comunicacao)
            <div class="mechanics-card">
              <h3><i class="ri-chat-voice-line"></i> Comunicação</h3>
              <div class="communication-list">
                @php
                  $formas = explode(',', $criatura->forma_comunicacao);
                @endphp
                @foreach($formas as $forma)
                <div class="comm-item">
                  <i class="ri-chat-3-line"></i>
                  <span>{{ trim($forma) }}</span>
                </div>
                @endforeach
              </div>
            </div>
            @endif
          </div>

          <!-- Card de defesas -->
          <div class="mechanics-card full-width">
            <h3><i class="ri-shield-line"></i> Defesas &amp; Fraquezas</h3>
            <div class="defense-row">
              <div class="defense-item">
                <small>Resistências</small>
                <p>{{ $criatura->resistencias ?: 'Nenhuma' }}</p>
              </div>
              <div class="defense-item immunity">
                <small>Imunidades</small>
                <p class="{{ $criatura->imunidades ? 'warn-text' : '' }}">{{ $criatura->imunidades ?: 'Nenhuma' }}</p>
              </div>
              <div class="defense-item">
                <small>Vulnerabilidades</small>
                <p>{{ $criatura->vulnerabilidades ?: 'Nenhuma' }}</p>
              </div>
            </div>
          </div>

          <!-- Cards de perícias e resistências -->
          <div class="mechanics-bottom">
            @if($criatura->pericias)
            <div class="mechanics-card">
              <h3><i class="ri-medal-line"></i> Perícias</h3>
              <div class="skills-grid">
                @php
                  // Separar perícias por quebra de linha ou vírgula
                  $pericias = preg_split('/[,\n]+/', $criatura->pericias);
                @endphp
                @foreach($pericias as $pericia)
                  @php
                    $pericia = trim($pericia);
                    if (empty($pericia)) continue;
                  @endphp
                  <div class="skill-item">
                    <span class="skill-name"><i class="ri-star-line"></i> {{ $pericia }}</span>
                  </div>
                @endforeach
              </div>
            </div>
            @endif
            @if($criatura->testes_resistencia)
            <div class="mechanics-card">
              <h3><i class="ri-shield-check-line"></i> Testes de Resistência</h3>
              <div class="saves-grid">
                @php
                  // Separar testes de resistência
                  $testes = preg_split('/[,\n]+/', $criatura->testes_resistencia);
                @endphp
                @foreach($testes as $teste)
                  @php
                    $teste = trim($teste);
                    if (empty($teste)) continue;
                  @endphp
                  <div class="save-item">
                    <small>{{ $teste }}</small>
                  </div>
                @endforeach
              </div>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <section class="section" id="acoes">
        <div class="container section-narrow">
          <h2 class="red"><i></i> Ações</h2>

          <!-- Ataques Comuns -->
          @if($criatura->ataques_comuns)
          <div class="actions-label">
            <span>Ataques Comuns</span>
          </div>

          <div class="attacks-grid">
            <div class="attack-card red">
              <div class="attack-header">
                <div class="attack-icon">
                  <i class="ri-sword-line"></i>
                </div>
                <div class="attack-info">
                  <h3>Ataques</h3>
                </div>
              </div>
              <div class="damage-info">
                <div style="white-space: pre-line;">{{ $criatura->ataques_comuns }}</div>
              </div>
            </div>
          </div>
          @endif

          <!-- Ação Especial -->
          @if($criatura->acoes_especiais)
          <div class="actions-label">
            <span>Ação Especial</span>
          </div>

          <div class="special-action">
            <div class="special-header">
              <div class="special-icon">
                <i class="ri-star-fill"></i>
              </div>
              <div class="special-title">
                <h3>Ações Especiais</h3>
              </div>
            </div>

            <div class="special-description">
              <div style="white-space: pre-line;">{{ $criatura->acoes_especiais }}</div>
            </div>
          </div>
          @endif

          <!-- Ações Lendárias -->
          @if($criatura->acoes_lendarias)
          <div class="actions-label">
            <span>Ações Lendárias</span>
          </div>

          <div class="legendary-actions">
            <div class="legendary-action">
              <div class="action-content">
                <div style="white-space: pre-line;">{{ $criatura->acoes_lendarias }}</div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <section class="section" id="lore">
        <div class="container section-narrow">
          <h2><i></i> Lore &amp; Comportamento</h2>

          <!-- Card de Origem -->
          @if($criatura->origem)
          <div class="lore-origin-card">
            <div class="origin-icon">
              <i class="ri-ancient-gate-line"></i>
            </div>
            <div class="origin-content">
              <h3>Origem</h3>
              <div style="white-space: pre-line;">{{ $criatura->origem }}</div>
            </div>
          </div>
          @endif

          <!-- Características Comportamentais -->
          @if($criatura->motivacoes || $criatura->habito_social)
          <div class="lore-section-label">
            <span>Características Comportamentais</span>
          </div>

          <div class="behavior-grid">
            @if($criatura->motivacoes)
            <div class="behavior-card motivations">
              <div class="behavior-header">
                <div class="behavior-icon"><i class="ri-trophy-line"></i></div>
                <h3>Motivações</h3>
              </div>
              <div class="behavior-list">
                <div style="white-space: pre-line;">{{ $criatura->motivacoes }}</div>
              </div>
            </div>
            @endif

            @if($criatura->habito_social)
            <div class="behavior-card social">
              <div class="behavior-header">
                <div class="behavior-icon"><i class="ri-user-line"></i></div>
                <h3>Comportamento Social</h3>
              </div>
              <div class="social-traits">
                <div style="white-space: pre-line;">{{ $criatura->habito_social }}</div>
              </div>
            </div>
            @endif
          </div>
          @endif

          <!-- Impacto Ambiental -->
          @if($criatura->impacto_mundo)
          <div class="lore-environmental-impact">
            <div class="impact-header">
              <div class="impact-icon"><i class="ri-global-line"></i></div>
              <div class="impact-title">
                <h3>Impacto no Mundo</h3>
              </div>
            </div>

            <div class="impact-description">
              <div style="white-space: pre-line;">{{ $criatura->impacto_mundo }}</div>
            </div>
          </div>
          @endif

          <!-- Recompensas -->
          @if($criatura->tesouro || $criatura->conhecimento_obtido || $criatura->beneficios_temporarios)
          <h2><i></i> Recompensas</h2>

          <div class="lore-rewards-grid">
            @if($criatura->tesouro)
            <div class="reward-card treasure">
              <div class="reward-header">
                <div class="reward-icon"><i class="ri-coin-line"></i></div>
                <h3>Tesouro</h3>
              </div>
              <div class="reward-details">
                <div style="white-space: pre-line;">{{ $criatura->tesouro }}</div>
              </div>
            </div>
            @endif

            @if($criatura->conhecimento_obtido)
            <div class="reward-card knowledge">
              <div class="reward-header">
                <div class="reward-icon"><i class="ri-book-open-line"></i></div>
                <h3>Conhecimento</h3>
              </div>
              <div class="reward-details">
                <div style="white-space: pre-line;">{{ $criatura->conhecimento_obtido }}</div>
              </div>
            </div>
            @endif

            @if($criatura->beneficios_temporarios)
            <div class="reward-card blessing">
              <div class="reward-header">
                <div class="reward-icon"><i class="ri-shield-star-line"></i></div>
                <h3>Benefício</h3>
              </div>
              <div class="reward-details">
                <div style="white-space: pre-line;">{{ $criatura->beneficios_temporarios }}</div>
              </div>
            </div>
            @endif
          </div>
          @endif

          <!-- Divisor -->
          <div class="container divider"></div>

          <!-- Notas do Mestre -->
          @if($criatura->notas_opcionais || $criatura->evolucao || $criatura->impacto_ambiente)
          <h2 class="cyan"><i></i> Notas do Mestre</h2>

          <div class="lore-master-notes">
            @if($criatura->notas_opcionais)
            <div class="master-note-card strategy">
              <div class="note-icon"><i class="ri-lightbulb-line"></i></div>
              <div class="note-content">
                <h4>Notas</h4>
                <div style="white-space: pre-line;">{{ $criatura->notas_opcionais }}</div>
              </div>
            </div>
            @endif

            @if($criatura->evolucao)
            <div class="master-note-card evolution">
              <div class="note-icon"><i class="ri-star-line"></i></div>
              <div class="note-content">
                <h4>Potencial de Evolução</h4>
                <div style="white-space: pre-line;">{{ $criatura->evolucao }}</div>
              </div>
            </div>
            @endif

            @if($criatura->impacto_ambiente)
            <div class="master-note-card environmental">
              <div class="note-icon"><i class="ri-earthquake-line"></i></div>
              <div class="note-content">
                <h4>Impacto Ambiental Contínuo</h4>
                <div style="white-space: pre-line;">{{ $criatura->impacto_ambiente }}</div>
              </div>
            </div>
            @endif
          </div>
          @endif
        </div>
      </section>
    </main>


  </div>
</body>






</html>