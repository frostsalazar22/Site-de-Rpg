<?php
// Função para calcular modificador de atributo
function calcularModificador($valor) {
  if ($valor === null || $valor === '') return 0;
  return floor(($valor - 10) / 2);
}

// Função para formatar modificador (com + ou -)
function formatarModificador($modificador) {
  return ($modificador >= 0 ? '+' : '') . $modificador;
}

// Função para calcular porcentagem de atributo (0-100%)
function calcularPorcentagem($valor) {
  if ($valor === null || $valor === '') return 0;
  $min = 1;
  $max = 30;
  $percentual = (($valor - $min) / ($max - $min)) * 100;
  return max(0, min(100, round($percentual)));
}

// Função para calcular porcentagem de HP
function calcularPorcentagemHP($atual, $max) {
  if ($max === null || $max === 0) return 0;
  return round(($atual / $max) * 100);
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $personagem->nome }} - Ficha de Personagem RPG</title>
  <meta name="description" content="Ficha completa de {{ $personagem->nome }} para RPG D&D 5e." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show_personagem.css') }}">
</head>

<body>
  <div class="page">
    <!-- ========== NAVEGAÇÃO ========== -->
    <nav class="top-nav">
      <div class="container nav-inner">
        <div class="brand">
          <div class="brand-icon char-brand"><i class="ri-blaze-line"></i></div>
          <span>{{ $personagem->nome }}</span>
        </div>

        <div class="nav-links">
          <a href="#aparencia">Aparência</a>
          <a href="#mecanicas">Mecânicas</a>
          <a href="#habilidades">Habilidades</a>
          <a href="#inventario">Inventário</a>
          <a href="#lore">Lore</a>
        </div>

        <a href="#" class="scroll-to-top" title="Voltar ao topo">
          <i class="ri-arrow-up-line"></i>
        </a>
      </div>
    </nav>

    <main>
      <!-- ========== HERO - APRESENTAÇÃO DO PERSONAGEM ========== -->
      <section class="section hero">
        <div class="container hero-grid">
          <!-- Card da Imagem -->
          <div class="hero-image-container">
            <div class="hero-image-card">
              @if($personagem->imagem_tipo === 'arquivo' && $personagem->imagem_valor)
                <img src="{{ asset('storage/' . $personagem->imagem_valor) }}" alt="{{ $personagem->nome }}" />
              @elseif($personagem->imagem_tipo === 'url' && $personagem->imagem_valor)
                <img src="{{ $personagem->imagem_valor }}" alt="{{ $personagem->nome }}" />
              @else
                <img src="https://via.placeholder.com/400x500/1a1a2e/16a085?text=Personagem" alt="{{ $personagem->nome }}" />
              @endif
            </div>
          </div>

          <!-- Conteúdo Principal -->
          <div class="hero-content">
            <!-- Título e Tags -->
            <div class="hero-header">
              <h1>{{ $personagem->nome }}</h1>
              <div class="creature-tags">
                @if($personagem->raca)
                  <span class="creature-tag char-race">{{ $personagem->raca }}</span>
                @endif
                @if($personagem->classe)
                  <span class="creature-tag char-class">{{ $personagem->classe }}</span>
                @endif
                @if($personagem->alinhamento)
                  <span class="creature-tag alignment">{{ $personagem->alinhamento }}</span>
                @endif
              </div>
              @if($personagem->titulo_reputacao || $personagem->subclasse)
              <div class="char-subtitle">
                @if($personagem->titulo_reputacao)
                  <span class="char-title-badge"><i class="ri-vip-crown-line"></i> {{ $personagem->titulo_reputacao }}</span>
                @endif
                @if($personagem->subclasse)
                  <span class="char-subclass">{{ $personagem->subclasse }}</span>
                @endif
              </div>
              @endif
            </div>

            <!-- Stats Essenciais -->
            <div class="hero-essential-stats">
              @if($personagem->pontos_vida_max)
              <div class="essential-stat">
                <div class="stat-icon health">
                  <i class="ri-heart-pulse-line"></i>
                </div>
                <div class="stat-info">
                  <small>Pontos de Vida</small>
                  <strong class="hp-value">{{ $personagem->pontos_vida_atual ?? $personagem->pontos_vida_max }} / {{ $personagem->pontos_vida_max }}</strong>
                </div>
              </div>
              @endif

              @if($personagem->classe_armadura)
              <div class="essential-stat">
                <div class="stat-icon armor">
                  <i class="ri-shield-check-line"></i>
                </div>
                <div class="stat-info">
                  <small>Classe de Armadura</small>
                  <strong class="ac-value">{{ $personagem->classe_armadura }}</strong>
                </div>
              </div>
              @endif

              @if($personagem->iniciativa !== null)
              <div class="essential-stat">
                <div class="stat-icon char-init">
                  <i class="ri-timer-flash-line"></i>
                </div>
                <div class="stat-info">
                  <small>Iniciativa</small>
                  <strong>{{ formatarModificador($personagem->iniciativa) }}</strong>
                </div>
              </div>
              @endif

              @if($personagem->velocidade)
              <div class="essential-stat">
                <div class="stat-icon speed">
                  <i class="ri-speed-line"></i>
                </div>
                <div class="stat-info">
                  <small>Velocidade</small>
                  <strong>{{ $personagem->velocidade }}</strong>
                </div>
              </div>
              @endif

              @if($personagem->nivel)
              <div class="essential-stat">
                <div class="stat-icon char-level">
                  <i class="ri-arrow-up-circle-line"></i>
                </div>
                <div class="stat-info">
                  <small>Nível</small>
                  <strong>{{ $personagem->nivel }}</strong>
                </div>
              </div>
              @endif

              @if($personagem->cd_magia)
              <div class="essential-stat">
                <div class="stat-icon char-spell-dc">
                  <i class="ri-magic-line"></i>
                </div>
                <div class="stat-info">
                  <small>CD de Magia</small>
                  <strong class="char-dc-value">{{ $personagem->cd_magia }}</strong>
                </div>
              </div>
              @endif
            </div>

            <!-- Barra de HP -->
            @if($personagem->pontos_vida_max)
            <div class="char-hp-bar-container">
              <div class="hp-bar-header">
                <span>Pontos de Vida</span>
                <span class="hp-percent">{{ calcularPorcentagemHP($personagem->pontos_vida_atual ?? $personagem->pontos_vida_max, $personagem->pontos_vida_max) }}%</span>
              </div>
              <div class="hp-bar">
                <div class="hp-fill" style="width: {{ calcularPorcentagemHP($personagem->pontos_vida_atual ?? $personagem->pontos_vida_max, $personagem->pontos_vida_max) }}%"></div>
              </div>
              <div class="hp-bar-footer">
                <small>Condições atuais: 
                  @if($personagem->condicoes_atuais)
                    <span class="char-condition-active">{{ $personagem->condicoes_atuais }}</span>
                  @else
                    <span class="char-condition-ok">Nenhuma</span>
                  @endif
                </small>
              </div>
            </div>
            @endif

            <!-- Seção de Atributos -->
            <div class="hero-attributes-section">
              <!-- Lista de Atributos -->
              <div class="attributes-list">
                @if($personagem->forca !== null)
                <div class="attribute-item strength">
                  <div class="attr-header">
                    <span class="attr-label">FOR</span>
                    <span class="attr-value">{{ $personagem->forca }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($personagem->forca) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador(calcularModificador($personagem->forca)) }}</small>
                </div>
                @endif

                @if($personagem->destreza !== null)
                <div class="attribute-item dexterity">
                  <div class="attr-header">
                    <span class="attr-label">DES</span>
                    <span class="attr-value">{{ $personagem->destreza }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($personagem->destreza) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador(calcularModificador($personagem->destreza)) }}</small>
                </div>
                @endif

                @if($personagem->constituicao !== null)
                <div class="attribute-item constitution">
                  <div class="attr-header">
                    <span class="attr-label">CON</span>
                    <span class="attr-value">{{ $personagem->constituicao }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($personagem->constituicao) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador(calcularModificador($personagem->constituicao)) }}</small>
                </div>
                @endif

                @if($personagem->inteligencia !== null)
                <div class="attribute-item intelligence">
                  <div class="attr-header">
                    <span class="attr-label">INT</span>
                    <span class="attr-value">{{ $personagem->inteligencia }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($personagem->inteligencia) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador(calcularModificador($personagem->inteligencia)) }}</small>
                </div>
                @endif

                @if($personagem->sabedoria !== null)
                <div class="attribute-item wisdom">
                  <div class="attr-header">
                    <span class="attr-label">SAB</span>
                    <span class="attr-value">{{ $personagem->sabedoria }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($personagem->sabedoria) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador(calcularModificador($personagem->sabedoria)) }}</small>
                </div>
                @endif

                @if($personagem->carisma !== null)
                <div class="attribute-item charisma">
                  <div class="attr-header">
                    <span class="attr-label">CAR</span>
                    <span class="attr-value">{{ $personagem->carisma }}</span>
                  </div>
                  <div class="attr-bar">
                    <div class="attr-fill" style="width: {{ calcularPorcentagem($personagem->carisma) }}%"></div>
                  </div>
                  <small class="attr-bonus">{{ formatarModificador(calcularModificador($personagem->carisma)) }}</small>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== APARÊNCIA & PERSONALIDADE ========== -->
      <section class="section appearance-section" id="aparencia">
        <div class="container section-narrow">
          <h2><i></i> Aparência &amp; Personalidade</h2>

          <!-- Overview Cards -->
          <div class="appearance-overview-grid">
            <div class="appearance-card physical">
              <div class="appearance-card-header">
                <div class="appearance-icon physical-icon">
                  <i class="ri-eye-line"></i>
                </div>
                <h3>Aparência Física</h3>
              </div>
              <div class="appearance-content">
                @if($personagem->aparencia)
                  <p style="white-space: pre-line;">{{ $personagem->aparencia }}</p>
                @endif
                <div class="physical-traits">
                  @if($personagem->idade)
                  <div class="trait-detail">
                    <strong>Idade:</strong>
                    <span>{{ $personagem->idade }} anos</span>
                  </div>
                  @endif
                  @if($personagem->genero)
                  <div class="trait-detail">
                    <strong>Gênero:</strong>
                    <span>{{ $personagem->genero }}</span>
                  </div>
                  @endif
                  @if($personagem->altura)
                  <div class="trait-detail">
                    <strong>Altura:</strong>
                    <span>{{ $personagem->altura }}</span>
                  </div>
                  @endif
                  @if($personagem->peso)
                  <div class="trait-detail">
                    <strong>Peso:</strong>
                    <span>{{ $personagem->peso }}</span>
                  </div>
                  @endif
                </div>
              </div>
            </div>

            <div class="appearance-card presence">
              <div class="appearance-card-header">
                <div class="appearance-icon presence-icon">
                  <i class="ri-emotion-line"></i>
                </div>
                <h3>Personalidade</h3>
              </div>
              <div class="appearance-content">
                @if($personagem->traços_personalidade)
                  <p style="white-space: pre-line;">{{ $personagem->traços_personalidade }}</p>
                @endif
                <div class="environmental-effects">
                  @if($personagem->ideais)
                  <div class="effect-item">
                    <i class="ri-compass-3-line"></i>
                    <div class="effect-info">
                      <strong>Ideais</strong>
                      <small>{{ $personagem->ideais }}</small>
                    </div>
                  </div>
                  @endif
                  @if($personagem->vinculos)
                  <div class="effect-item">
                    <i class="ri-link"></i>
                    <div class="effect-info">
                      <strong>Vínculos</strong>
                      <small>{{ $personagem->vinculos }}</small>
                    </div>
                  </div>
                  @endif
                  @if($personagem->defeitos)
                  <div class="effect-item">
                    <i class="ri-error-warning-line"></i>
                    <div class="effect-info">
                      <strong>Defeitos</strong>
                      <small>{{ $personagem->defeitos }}</small>
                    </div>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <!-- Motivações e Objetivos -->
          <div class="appearance-habitat-section">
            <div class="habitat-header">
              <div class="habitat-icon">
                <i class="ri-focus-3-line"></i>
              </div>
              <h3>Motivações &amp; Objetivos</h3>
            </div>

            <div class="habitat-grid">
              @if($personagem->motivacoes)
              <div class="habitat-card volcanic">
                <div class="habitat-card-icon">
                  <i class="ri-compass-3-line"></i>
                </div>
                <div class="habitat-info">
                  <h4>Motivação Principal</h4>
                  <p style="white-space: pre-line;">{{ $personagem->motivacoes }}</p>
                </div>
              </div>
              @endif

              @if($personagem->objetivo_curto)
              <div class="habitat-card mountainous">
                <div class="habitat-card-icon">
                  <i class="ri-crosshair-2-line"></i>
                </div>
                <div class="habitat-info">
                  <h4>Objetivo de Curto Prazo</h4>
                  <p style="white-space: pre-line;">{{ $personagem->objetivo_curto }}</p>
                </div>
              </div>
              @endif

              @if($personagem->objetivo_longo)
              <div class="habitat-card underground">
                <div class="habitat-card-icon">
                  <i class="ri-infinity-line"></i>
                </div>
                <div class="habitat-info">
                  <h4>Objetivo de Longo Prazo</h4>
                  <p style="white-space: pre-line;">{{ $personagem->objetivo_longo }}</p>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== MECÂNICAS & COMBATE ========== -->
      <section class="section" id="mecanicas">
        <div class="container section-narrow">
          <h2 class="cyan"><i></i> Mecânicas &amp; Combate</h2>

          <!-- Stats principais -->
          <div class="mechanics-stats">
            @if($personagem->bonus_proficiencia)
            <div class="stat-tile">
              <small>Bônus Proficiência</small>
              <strong>{{ formatarModificador($personagem->bonus_proficiencia) }}</strong>
            </div>
            @endif
            @if($personagem->cd_magia)
            <div class="stat-tile">
              <small>CD de Magia</small>
              <strong class="char-dc-text">{{ $personagem->cd_magia }}</strong>
            </div>
            @endif
            @if($personagem->atributo_conjurador)
            <div class="stat-tile">
              <small>Atributo Conjurador</small>
              <strong class="cyan-text">{{ $personagem->atributo_conjurador }}</strong>
            </div>
            @endif
            @if($personagem->peso_carga)
            <div class="stat-tile">
              <small>Peso de Carga</small>
              <strong>{{ $personagem->peso_carga }} kg</strong>
            </div>
            @endif
          </div>

          <!-- Ações de Combate -->
          <div class="mechanics-row">
            <div class="mechanics-card">
              <h3><i class="ri-sword-line"></i> Ações de Combate</h3>
              <div class="communication-list">
                @if($personagem->acao_principal)
                <div class="comm-item">
                  <i class="ri-crosshair-2-line"></i>
                  <span><strong>Ação:</strong> {{ $personagem->acao_principal }}</span>
                </div>
                @endif
                @if($personagem->acao_bonus)
                <div class="comm-item">
                  <i class="ri-flashlight-line"></i>
                  <span><strong>Bônus:</strong> {{ $personagem->acao_bonus }}</span>
                </div>
                @endif
                @if($personagem->reacao)
                <div class="comm-item">
                  <i class="ri-shield-line"></i>
                  <span><strong>Reação:</strong> {{ $personagem->reacao }}</span>
                </div>
                @endif
              </div>
            </div>
            @if($personagem->tipos_dano)
            <div class="mechanics-card">
              <h3><i class="ri-fire-line"></i> Tipos de Dano</h3>
              <div class="language-chips">
                <span class="lang-chip char-ice">{{ $personagem->tipos_dano }}</span>
              </div>
            </div>
            @endif
          </div>

          <!-- Defesas -->
          @if($personagem->resistencias || $personagem->fraquezas || $personagem->condicoes_atuais)
          <div class="mechanics-card full-width">
            <h3><i class="ri-shield-line"></i> Defesas &amp; Fraquezas</h3>
            <div class="defense-row">
              @if($personagem->resistencias)
              <div class="defense-item">
                <small>Resistências</small>
                <p class="cyan-text">{{ $personagem->resistencias }}</p>
              </div>
              @endif
              @if($personagem->fraquezas)
              <div class="defense-item immunity">
                <small>Fraquezas</small>
                <p class="warn-text">{{ $personagem->fraquezas }}</p>
              </div>
              @endif
              <div class="defense-item">
                <small>Condições</small>
                <p>{{ $personagem->condicoes_atuais ?? 'Nenhuma ativa' }}</p>
              </div>
            </div>
          </div>
          @endif

          <!-- Proficiências e Saves -->
          <div class="mechanics-bottom">
            @if($personagem->talentos_proficiências)
            <div class="mechanics-card">
              <h3><i class="ri-medal-line"></i> Talentos &amp; Proficiências</h3>
              <div class="comm-item">
                <p style="white-space: pre-line;">{{ $personagem->talentos_proficiências }}</p>
              </div>
            </div>
            @endif
            @if($personagem->testes_resistencia)
            <div class="mechanics-card">
              <h3><i class="ri-shield-check-line"></i> Testes de Resistência</h3>
              <div class="comm-item">
                <p style="white-space: pre-line;">{{ $personagem->testes_resistencia }}</p>
              </div>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== HABILIDADES & MAGIAS ========== -->
      <section class="section" id="habilidades">
        <div class="container section-narrow">
          <h2 class="red"><i></i> Habilidades &amp; Magias</h2>

          <!-- Habilidades Passivas -->
          @if($personagem->habilidades_passivas)
          <div class="actions-label">
            <span>Habilidades Passivas</span>
          </div>
          <div class="mechanics-card">
            <p style="white-space: pre-line;">{{ $personagem->habilidades_passivas }}</p>
          </div>
          @endif

          <!-- Habilidades Ativas -->
          @if($personagem->habilidades_ativas)
          <div class="actions-label">
            <span>Habilidades Ativas</span>
          </div>
          <div class="mechanics-card">
            <p style="white-space: pre-line;">{{ $personagem->habilidades_ativas }}</p>
          </div>
          @endif

          <!-- Habilidade Assinatura -->
          @if($personagem->habilidade_assinatura)
          <div class="actions-label">
            <span>Habilidade Assinatura</span>
          </div>
          <div class="special-action char-signature">
            <div class="special-header">
              <div class="special-icon char-sig-icon">
                <i class="ri-contrast-2-fill"></i>
              </div>
              <div class="special-title">
                <h3>Habilidade Especial</h3>
                <span class="recharge">Habilidade Assinatura</span>
              </div>
            </div>
            <div class="special-description">
              <p style="white-space: pre-line;">{{ $personagem->habilidade_assinatura }}</p>
            </div>
          </div>
          @endif

          <!-- Magias -->
          <div class="actions-label">
            <span>Magias Conhecidas</span>
            <span class="actions-count">5 magias</span>
          </div>

          <div class="legendary-actions">
            <div class="legendary-action">
              <div class="action-cost char-spell-cost"><i class="ri-snowflake-line"></i></div>
              <div class="action-content">
                <h4>Lança de Gelo</h4>
                <p>4d10 de dano gélido — Projétil arcano de gelo concentrado</p>
              </div>
              <div class="action-usage char-spell-badge">Preparada</div>
            </div>

            <div class="legendary-action">
              <div class="action-cost char-spell-cost"><i class="ri-thunderstorms-line"></i></div>
              <div class="action-content">
                <h4>Tempestade Elétrica</h4>
                <p>Conjura relâmpagos em área causando dano elétrico massivo</p>
              </div>
              <div class="action-usage">Conhecida</div>
            </div>

            <div class="legendary-action">
              <div class="action-cost char-spell-cost"><i class="ri-ghost-line"></i></div>
              <div class="action-content">
                <h4>Manto das Sombras</h4>
                <p>Envolve-se em trevas, tornando-se parcialmente invisível</p>
              </div>
              <div class="action-usage">Conhecida</div>
            </div>

            <div class="legendary-action">
              <div class="action-cost char-spell-cost"><i class="ri-snowflake-line"></i></div>
              <div class="action-content">
                <h4>Prisão Glacial</h4>
                <p>Aprisiona o alvo em uma camada de gelo sólido impossível de quebrar</p>
              </div>
              <div class="action-usage">Conhecida</div>
            </div>

            <div class="legendary-action">
              <div class="action-cost char-spell-cost"><i class="ri-contrast-2-line"></i></div>
              <div class="action-content">
                <h4>Raio do Eclipse</h4>
                <p>6d8 elétrico + trevas — Disparo que combina raio e energia negra</p>
              </div>
              <div class="action-usage char-spell-badge">Preparada</div>
            </div>
          </div>

          <!-- Slots de Magia -->
          <div class="char-spell-slots-section">
            <div class="spell-slots-header">
              <i class="ri-book-line"></i>
              <span>Espaços de Magia</span>
            </div>
            <div class="spell-slots-grid">
              <div class="spell-slot-item">
                <small>4° Nível</small>
                <strong>3</strong>
              </div>
              <div class="spell-slot-item">
                <small>5° Nível</small>
                <strong>3</strong>
              </div>
              <div class="spell-slot-item">
                <small>6° Nível</small>
                <strong>2</strong>
              </div>
              <div class="spell-slot-item">
                <small>7° Nível</small>
                <strong>2</strong>
              </div>
              <div class="spell-slot-item">
                <small>8° Nível</small>
                <strong>1</strong>
              </div>
              <div class="spell-slot-item">
                <small>9° Nível</small>
                <strong>1</strong>
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== INVENTÁRIO ========== -->
      <section class="section" id="inventario">
        <div class="container section-narrow">
          <h2><i></i> Inventário</h2>

          <!-- Grid de recompensas adaptado para inventário -->
          <div class="lore-rewards-grid">
            @if($personagem->equipamentos_basicos)
            <div class="reward-card treasure">
              <div class="reward-header">
                <div class="reward-icon"><i class="ri-briefcase-line"></i></div>
                <h3>Equipamentos</h3>
                <span class="reward-rarity legendary">Essenciais</span>
              </div>
              <div class="reward-details">
                <p style="white-space: pre-line;">{{ $personagem->equipamentos_basicos }}</p>
              </div>
            </div>
            @endif

            @if($personagem->itens_utilizaveis)
            <div class="reward-card knowledge">
              <div class="reward-header">
                <div class="reward-icon"><i class="ri-flask-line"></i></div>
                <h3>Consumíveis</h3>
                <span class="reward-rarity rare">Utilizáveis</span>
              </div>
              <div class="reward-details">
                <p style="white-space: pre-line;">{{ $personagem->itens_utilizaveis }}</p>
              </div>
            </div>
            @endif

            @if($personagem->itens_chave)
            <div class="reward-card blessing">
              <div class="reward-header">
                <div class="reward-icon"><i class="ri-key-line"></i></div>
                <h3>Itens Chave</h3>
                <span class="reward-rarity uncommon">Especial</span>
              </div>
              <div class="reward-details">
                <p style="white-space: pre-line;">{{ $personagem->itens_chave }}</p>
                @if($personagem->itens_maldicao)
                <div class="blessing-duration">
                  <small>Maldição:</small>
                  <strong class="danger-text">{{ $personagem->itens_maldicao }}</strong>
                </div>
                @endif
              </div>
            </div>
            @endif
          </div>

          <!-- Moedas e Recursos -->
          <div class="mechanics-row" style="margin-top: 24px;">
            @if($personagem->moedas)
            <div class="mechanics-card">
              <h3><i class="ri-coin-line"></i> Finanças</h3>
              <div class="language-chips">
                <span class="lang-chip">{{ $personagem->moedas }}</span>
              </div>
            </div>
            @endif
            @if($personagem->recursos)
            <div class="mechanics-card">
              <h3><i class="ri-flashlight-line"></i> Recursos Especiais</h3>
              <div class="language-chips">
                <span class="lang-chip char-dark">{{ $personagem->recursos }}</span>
              </div>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== LORE & HISTÓRIA ========== -->
      <section class="section" id="lore">
        <div class="container section-narrow">
          <h2><i></i> Lore &amp; História</h2>

          <!-- Card de Origem -->
          @if($personagem->background)
          <div class="lore-origin-card">
            <div class="origin-icon char-origin-icon">
              <i class="ri-ancient-gate-line"></i>
            </div>
            <div class="origin-content">
              <h3>{{ $personagem->origem_cultural ?? 'Origem' }}</h3>
              <p style="white-space: pre-line;">{{ $personagem->background }}</p>
            </div>
          </div>
          @endif

          <!-- Características -->
          <div class="lore-section-label">
            <span>Eventos &amp; Conexões</span>
          </div>

          <div class="behavior-grid">
            @if($personagem->eventos_marcantes)
            <div class="behavior-card motivations">
              <div class="behavior-header">
                <div class="behavior-icon"><i class="ri-history-line"></i></div>
                <h3>Eventos Marcantes</h3>
              </div>
              <div class="behavior-list" style="white-space: pre-line; padding: 15px;">{{ $personagem->eventos_marcantes }}</div>
            </div>
            @endif

            @if($personagem->conexoes)
            <div class="behavior-card social">
              <div class="behavior-header">
                <div class="behavior-icon"><i class="ri-group-line"></i></div>
                <h3>Conexões</h3>
              </div>
              <div class="social-traits" style="padding: 15px;">
                <p style="white-space: pre-line;">{{ $personagem->conexoes }}</p>
              </div>
            </div>
            @endif
          </div>

          <!-- Segredos e Medos -->
          @if($personagem->segredos || $personagem->medos_fraquezas || $personagem->crenca_limitante)
          <div class="lore-environmental-impact">
            <div class="impact-header">
              <div class="impact-icon"><i class="ri-spy-line"></i></div>
              <div class="impact-title">
                <h3>Segredos &amp; Fraquezas Internas</h3>
                <span class="impact-severity">Confidencial</span>
              </div>
            </div>

            @if($personagem->segredos || $personagem->medos_fraquezas)
            <div class="impact-description">
              <p style="white-space: pre-line;">{{ $personagem->segredos ?? $personagem->medos_fraquezas }}</p>
            </div>
            @endif

            <div class="impact-categories">
              @if($personagem->segredos)
              <div class="impact-category destruction">
                <i class="ri-ghost-line"></i>
                <div>
                  <strong>Segredo Oculto</strong>
                  <small style="white-space: pre-line;">{{ $personagem->segredos }}</small>
                </div>
              </div>
              @endif
              @if($personagem->medos_fraquezas)
              <div class="impact-category climate">
                <i class="ri-mental-health-line"></i>
                <div>
                  <strong>Medo Interior</strong>
                  <small style="white-space: pre-line;">{{ $personagem->medos_fraquezas }}</small>
                </div>
              </div>
              @endif
              @if($personagem->crenca_limitante)
              <div class="impact-category geological">
                <i class="ri-scales-3-line"></i>
                <div>
                  <strong>Crença Limitante</strong>
                  <small style="white-space: pre-line;">{{ $personagem->crenca_limitante }}</small>
                </div>
              </div>
              @endif
            </div>
          </div>
          @endif

          <!-- Linha Moral -->
          @if($personagem->linha_moral)
          <div class="char-moral-line">
            <div class="moral-icon"><i class="ri-scales-3-line"></i></div>
            <div class="moral-content">
              <h4>Linha Moral</h4>
              <p style="white-space: pre-line;">{{ $personagem->linha_moral }}</p>
            </div>
          </div>
          @endif

          <div class="container divider"></div>

          <!-- Frase de Efeito -->
          @if($personagem->frases_efeito)
          <div class="char-quote-section">
            <div class="quote-mark"><i class="ri-double-quotes-l"></i></div>
            <blockquote style="white-space: pre-line;">{{ $personagem->frases_efeito }}</blockquote>
            <cite>— {{ $personagem->nome }}</cite>
          </div>
          @endif

          <div class="container divider"></div>

          <!-- Notas do Mestre -->
          <h2 class="cyan"><i></i> Notas do Mestre</h2>

          <div class="lore-master-notes">
            <div class="master-note-card strategy">
              <div class="note-icon"><i class="ri-gamepad-line"></i></div>
              <div class="note-content">
                <h4>Estratégia de Roleplay</h4>
                <p>Frost é calculista e metódico. Não entra em lutas sem analisar vantagens. Seu estilo frio pode criar tensão com aliados mais impulsivos.</p>
                <div class="note-tags">
                  <span class="note-tag">Roleplay</span>
                  <span class="note-tag">Dinâmica</span>
                </div>
              </div>
            </div>

            <div class="master-note-card evolution">
              <div class="note-icon"><i class="ri-star-line"></i></div>
              <div class="note-content">
                <h4>Arco de Evolução</h4>
                <p>O segredo sobre seu corpo não-humano pode ser revelado em momentos dramáticos. A luta entre controle e poder das trevas é central ao arco.</p>
                <div class="note-tags">
                  <span class="note-tag">Narrativa</span>
                  <span class="note-tag">Revelação</span>
                </div>
              </div>
            </div>

            <div class="master-note-card environmental">
              <div class="note-icon"><i class="ri-alert-line"></i></div>
              <div class="note-content">
                <h4>Riscos &amp; Cuidados</h4>
                <p>O Eclipse Absoluto é extremamente poderoso. Considere consequências narrativas a cada uso. A Marca Residual do Abismo pode gerar ganchos futuros.</p>
                <div class="note-tags">
                  <span class="note-tag">Balanceamento</span>
                  <span class="note-tag">Maldição</span>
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