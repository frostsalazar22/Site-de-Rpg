<?php
/**
 * Funções auxiliares para exibição
 */
function calcularPorcentagemDurabilidade($atual, $max) {
    if (!$max || $max == 0) return 0;
    $percent = ($atual / $max) * 100;
    return min(100, max(0, $percent));
}

function formatarPreco($preco) {
    if (!$preco) return '0 PO';
    return number_format($preco, 0, ',', '.') . ' PO';
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $equipamento->nome ?? 'Equipamento' }} - Ficha Equipamento RPG</title>
  <meta name="description" content="Ficha completa de {{ $equipamento->nome ?? 'Equipamento' }} para RPG D&D 5e." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show_equipamento.css') }}">
</head>

<body>
  <div class="page">
    <!-- ========== NAVEGAÇÃO ========== -->
    <nav class="top-nav">
      <div class="container nav-inner">
        <div class="brand">
          <div class="brand-icon equip-brand"><i class="ri-sword-line"></i></div>
          <span>{{ $equipamento->nome }}</span>
        </div>

        <div class="nav-links">
          <a href="#detalhes">Detalhes</a>
          <a href="#mecanicas">Mecânicas</a>
          <a href="#habilidades">Habilidades</a>
          <a href="#lore">Lore</a>
        </div>

        <a href="#" class="scroll-to-top" title="Voltar ao topo">
          <i class="ri-arrow-up-line"></i>
        </a>
      </div>
    </nav>

    <main>
      <!-- ========== HERO - APRESENTAÇÃO DO ITEM ========== -->
      <section class="section hero">
        <div class="container hero-grid">
          <!-- Card da Imagem -->
          <div class="hero-image-container">
            <div class="hero-image-card">
              @if($equipamento->imagem_tipo === 'arquivo' && $equipamento->imagem_valor)
                <img src="{{ asset('storage/' . $equipamento->imagem_valor) }}" alt="{{ $equipamento->nome }}" />
              @elseif($equipamento->imagem_tipo === 'url' && $equipamento->imagem_valor)
                <img src="{{ $equipamento->imagem_valor }}" alt="{{ $equipamento->nome }}" />
              @else
                <img src="https://via.placeholder.com/400x500?text=Sem+Imagem" alt="{{ $equipamento->nome }}" />
              @endif
            </div>
          </div>

          <!-- Conteúdo Principal -->
          <div class="hero-content">
            <!-- Título e Tags -->
            <div class="hero-header">
              <h1>{{ $equipamento->nome }}</h1>
              <div class="creature-tags">
                @if($equipamento->categoria)
                <span class="creature-tag equip-cat">{{ $equipamento->categoria }}</span>
                @endif
                @if($equipamento->raridade)
                <span class="creature-tag equip-rarity">{{ $equipamento->raridade }}</span>
                @endif
                @if($equipamento->tipo_uso)
                <span class="creature-tag equip-use">{{ $equipamento->tipo_uso }}</span>
                @endif
              </div>
            </div>

            <!-- Stats Essenciais -->
            <div class="hero-essential-stats">
              @if($equipamento->peso)
              <div class="essential-stat">
                <div class="stat-icon equip-weight">
                  <i class="ri-scales-3-line"></i>
                </div>
                <div class="stat-info">
                  <small>Peso</small>
                  <strong>{{ $equipamento->peso }} kg</strong>
                </div>
              </div>
              @endif

              @if($equipamento->nivel_recomendado)
              <div class="essential-stat">
                <div class="stat-icon equip-level">
                  <i class="ri-arrow-up-circle-line"></i>
                </div>
                <div class="stat-info">
                  <small>Nível Recomendado</small>
                  <strong>{{ $equipamento->nivel_recomendado }}</strong>
                </div>
              </div>
              @endif

              @if($equipamento->tier_campanha)
              <div class="essential-stat">
                <div class="stat-icon equip-tier">
                  <i class="ri-vip-crown-line"></i>
                </div>
                <div class="stat-info">
                  <small>Tier de Campanha</small>
                  <strong>{{ $equipamento->tier_campanha }}</strong>
                </div>
              </div>
              @endif

              @if($equipamento->preco)
              <div class="essential-stat">
                <div class="stat-icon equip-price">
                  <i class="ri-coin-line"></i>
                </div>
                <div class="stat-info">
                  <small>Valor</small>
                  <strong>{{ formatarPreco($equipamento->preco) }}</strong>
                </div>
              </div>
              @endif

              @if($equipamento->durabilidade_max)
              <div class="essential-stat">
                <div class="stat-icon equip-durability">
                  <i class="ri-hammer-line"></i>
                </div>
                <div class="stat-info">
                  <small>Durabilidade</small>
                  <strong>{{ $equipamento->durabilidade_atual ?? $equipamento->durabilidade_max }} / {{ $equipamento->durabilidade_max }}</strong>
                </div>
              </div>
              @endif

              @if($equipamento->estado_item)
              <div class="essential-stat">
                <div class="stat-icon equip-condition">
                  <i class="ri-sparkling-line"></i>
                </div>
                <div class="stat-info">
                  <small>Estado</small>
                  <strong>{{ $equipamento->estado_item }}</strong>
                </div>
              </div>
              @endif
            </div>

            <!-- Barra de Durabilidade -->
            @if($equipamento->durabilidade_max)
            <div class="equip-durability-bar-container">
              <div class="durability-bar-header">
                <span>Durabilidade</span>
                <span class="durability-percent">{{ number_format(calcularPorcentagemDurabilidade($equipamento->durabilidade_atual ?? $equipamento->durabilidade_max, $equipamento->durabilidade_max), 0) }}%</span>
              </div>
              <div class="durability-bar">
                <div class="durability-fill" style="width: {{ calcularPorcentagemDurabilidade($equipamento->durabilidade_atual ?? $equipamento->durabilidade_max, $equipamento->durabilidade_max) }}%"></div>
              </div>
              @if($equipamento->consequencia_quebra)
              <small class="durability-warning">Consequência ao quebrar: {{ $equipamento->consequencia_quebra }}</small>
              @endif
            </div>
            @endif

            <!-- Encantamentos -->
            @if($equipamento->encantamentos)
            <div class="equip-enchantments">
              <div class="enchant-label">
                <i class="ri-magic-line"></i>
                <span>Encantamentos</span>
              </div>
              <div class="enchant-chips">
                <span class="enchant-chip" style="white-space: pre-line;">{{ $equipamento->encantamentos }}</span>
              </div>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== DETALHES & PROPRIEDADES ========== -->
      <section class="section appearance-section" id="detalhes">
        <div class="container section-narrow">
          <h2><i></i> Detalhes &amp; Propriedades</h2>

          <!-- Overview Cards -->
          <div class="appearance-overview-grid">
            @if($equipamento->curiosidades || $equipamento->afinidade_elemental)
            <div class="appearance-card physical">
              <div class="appearance-card-header">
                <div class="appearance-icon physical-icon">
                  <i class="ri-sword-line"></i>
                </div>
                <h3>Descrição Física</h3>
              </div>
              <div class="appearance-content">
                @if($equipamento->curiosidades)
                <div style="white-space: pre-line;">{{ $equipamento->curiosidades }}</div>
                @endif
                <div class="physical-traits">
                  @if($equipamento->peso)
                  <div class="trait-detail">
                    <strong>Peso:</strong>
                    <span>{{ $equipamento->peso }} kg</span>
                  </div>
                  @endif
                  @if($equipamento->afinidade_elemental)
                  <div class="trait-detail">
                    <strong>Afinidade:</strong>
                    <span>{{ $equipamento->afinidade_elemental }}</span>
                  </div>
                  @endif
                  @if($equipamento->categoria)
                  <div class="trait-detail">
                    <strong>Tipo:</strong>
                    <span>{{ $equipamento->categoria }}</span>
                  </div>
                  @endif
                </div>
              </div>
            </div>
            @endif

            @if($equipamento->escolha_portador || $equipamento->reacao_emocional || $equipamento->progressao)
            <div class="appearance-card presence">
              <div class="appearance-card-header">
                <div class="appearance-icon presence-icon">
                  <i class="ri-emotion-line"></i>
                </div>
                <h3>Vínculo com o Portador</h3>
              </div>
              <div class="appearance-content">
                @if($equipamento->escolha_portador || $equipamento->reacao_emocional)
                <p style="white-space: pre-line;">{{ $equipamento->escolha_portador }}</p>
                @endif
                <div class="environmental-effects">
                  @if($equipamento->escolha_portador)
                  <div class="effect-item">
                    <i class="ri-user-star-line"></i>
                    <div class="effect-info">
                      <strong>Seleção</strong>
                      <small>{{ $equipamento->escolha_portador }}</small>
                    </div>
                  </div>
                  @endif
                  @if($equipamento->reacao_emocional)
                  <div class="effect-item">
                    <i class="ri-pulse-line"></i>
                    <div class="effect-info">
                      <strong>Reação Emocional</strong>
                      <small style="white-space: pre-line;">{{ $equipamento->reacao_emocional }}</small>
                    </div>
                  </div>
                  @endif
                  @if($equipamento->progressao)
                  <div class="effect-item">
                    <i class="ri-arrow-up-double-line"></i>
                    <div class="effect-info">
                      <strong>Progressão</strong>
                      <small style="white-space: pre-line;">{{ $equipamento->progressao }}</small>
                    </div>
                  </div>
                  @endif
                </div>
              </div>
            </div>
            @endif
          </div>

          <!-- Classes -->
          @if($equipamento->classe_necessaria)
          <div class="appearance-habitat-section">
            <div class="habitat-header">
              <div class="habitat-icon">
                <i class="ri-group-line"></i>
              </div>
              <h3>Classes Compatíveis</h3>
            </div>

            <div class="habitat-grid">
              <div class="habitat-card volcanic">
                <div class="habitat-card-icon">
                  <i class="ri-sword-line"></i>
                </div>
                <div class="habitat-info">
                  <h4 style="white-space: pre-line;">{{ $equipamento->classe_necessaria }}</h4>
                </div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== MECÂNICAS & REQUISITOS ========== -->
      <section class="section" id="mecanicas">
        <div class="container section-narrow">
          <h2 class="cyan"><i></i> Mecânicas &amp; Requisitos</h2>

          <!-- Stats principais -->
          <div class="mechanics-stats">
            @if($equipamento->bonus)
            <div class="stat-tile stat-tile--long">
              <small>Bônus</small>
              <strong class="danger-text" style="white-space: pre-line;">{{ $equipamento->bonus }}</strong>
            </div>
            @endif
            @if($equipamento->tipo_uso)
            <div class="stat-tile">
              <small>Tipo de Uso</small>
              <strong>{{ $equipamento->tipo_uso }}</strong>
            </div>
            @endif
            @if($equipamento->afinidade_elemental)
            <div class="stat-tile">
              <small>Afinidade</small>
              <strong class="equip-dark-text">{{ $equipamento->afinidade_elemental }}</strong>
            </div>
            @endif
            @if($equipamento->acao_combate)
            <div class="stat-tile">
              <small>Ação Combate</small>
              <strong>{{ $equipamento->acao_combate }}</strong>
            </div>
            @endif
          </div>

          <!-- Cards de requisitos e bônus -->
          <div class="mechanics-row">
            @if($equipamento->requisitos)
            <div class="mechanics-card">
              <h3><i class="ri-lock-line"></i> Requisitos</h3>
              <div class="communication-list">
                <div class="comm-item">
                  <i class="ri-shield-keyhole-line"></i>
                  <span style="white-space: pre-line;">{{ $equipamento->requisitos }}</span>
                </div>
              </div>
            </div>
            @endif
            @if($equipamento->condicao_bonus || $equipamento->limite_bonus)
            <div class="mechanics-card">
              <h3><i class="ri-add-circle-line"></i> Bônus &amp; Condições</h3>
              <div class="communication-list">
                @if($equipamento->condicao_bonus)
                <div class="comm-item">
                  <i class="ri-information-line"></i>
                  <span style="white-space: pre-line;">{{ $equipamento->condicao_bonus }}</span>
                </div>
                @endif
                @if($equipamento->limite_bonus)
                <div class="comm-item">
                  <i class="ri-alert-line"></i>
                  <span style="white-space: pre-line;">{{ $equipamento->limite_bonus }}</span>
                </div>
                @endif
              </div>
            </div>
            @endif
          </div>

          <!-- Card de defesas → Riscos e Custos -->
          @if($equipamento->efeitos_colaterais || $equipamento->atencao_indesejada || $equipamento->preco_narrativo)
          <div class="mechanics-card full-width">
            <h3><i class="ri-alert-line"></i> Riscos &amp; Custos</h3>
            <div class="defense-row">
              @if($equipamento->efeitos_colaterais)
              <div class="defense-item">
                <small>Efeitos Colaterais</small>
                <p style="white-space: pre-line;">{{ $equipamento->efeitos_colaterais }}</p>
              </div>
              @endif
              @if($equipamento->atencao_indesejada)
              <div class="defense-item immunity">
                <small>Atenção Indesejada</small>
                <p class="warn-text" style="white-space: pre-line;">{{ $equipamento->atencao_indesejada }}</p>
              </div>
              @endif
              @if($equipamento->preco_narrativo)
              <div class="defense-item">
                <small>Preço Narrativo</small>
                <p style="white-space: pre-line;">{{ $equipamento->preco_narrativo }}</p>
              </div>
              @endif
            </div>
          </div>
          @endif

          <!-- Durabilidade e Estado -->
          <div class="mechanics-bottom">
            @if($equipamento->estado_item || $equipamento->durabilidade_max)
            <div class="mechanics-card">
              <h3><i class="ri-hammer-line"></i> Estado &amp; Durabilidade</h3>
              <div class="skills-grid">
                @if($equipamento->estado_item)
                <div class="skill-item">
                  <span class="skill-name"><i class="ri-sparkling-line"></i> Estado</span>
                  <strong>{{ $equipamento->estado_item }}</strong>
                </div>
                @endif
                @if($equipamento->durabilidade_max)
                <div class="skill-item">
                  <span class="skill-name"><i class="ri-hammer-line"></i> Durabilidade Máx.</span>
                  <strong>{{ $equipamento->durabilidade_max }}</strong>
                </div>
                @endif
                @if($equipamento->durabilidade_atual)
                <div class="skill-item">
                  <span class="skill-name"><i class="ri-heart-line"></i> Durabilidade Atual</span>
                  <strong>{{ $equipamento->durabilidade_atual }}</strong>
                </div>
                @endif
              </div>
            </div>
            @endif
            <div class="mechanics-card">
              <h3><i class="ri-coin-line"></i> Economia</h3>
              <div class="saves-grid">
                @if($equipamento->preco)
                <div class="save-item">
                  <strong>Preço</strong>
                  <small>{{ formatarPreco($equipamento->preco) }}</small>
                </div>
                @endif
                @if($equipamento->raridade)
                <div class="save-item">
                  <strong>Raridade</strong>
                  <small>{{ $equipamento->raridade }}</small>
                </div>
                @endif
                @if($equipamento->peso)
                <div class="save-item">
                  <strong>Peso</strong>
                  <small>{{ $equipamento->peso }} kg</small>
                </div>
                @endif
                @if($equipamento->nivel_recomendado)
                <div class="save-item">
                  <strong>Nível</strong>
                  <small>{{ $equipamento->nivel_recomendado }}+</small>
                </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== HABILIDADES ========== -->
      <section class="section" id="habilidades">
        <div class="container section-narrow">
          <h2 class="red"><i></i> Habilidades</h2>

          <!-- Habilidade Passiva -->
          @if($equipamento->habilidades_passivas)
          <div class="actions-label">
            <span>Habilidade Passiva</span>
          </div>

          <div class="attacks-grid equip-abilities-grid">
            <div class="attack-card cyan">
              <div class="attack-header">
                <div class="attack-icon">
                  <i class="ri-shield-line"></i>
                </div>
                <div class="attack-info">
                  <h3>Passiva</h3>
                  <span class="attack-bonus">Permanente</span>
                </div>
              </div>
              <div class="damage-info">
                <span class="damage-label">Efeito</span>
                <span class="damage-value" style="white-space: pre-line;">{{ $equipamento->habilidades_passivas }}</span>
              </div>
            </div>
          </div>
          @endif

          <!-- Habilidade Ativa -->
          @if($equipamento->habilidades_ativas)
          <div class="actions-label">
            <span>Habilidade Ativa</span>
          </div>

          <div class="special-action">
            <div class="special-header">
              <div class="special-icon equip-ability-icon">
                <i class="ri-ghost-line"></i>
              </div>
              <div class="special-title">
                <h3>Habilidade Ativa</h3>
                @if($equipamento->recarga)
                <span class="recharge">Recarga: {{ $equipamento->recarga }}</span>
                @endif
              </div>
            </div>

            <div class="special-stats">
              @if($equipamento->custo_ativacao)
              <div class="stat-item">
                <small>Custo</small>
                <strong class="danger-text" style="white-space: pre-line;">{{ $equipamento->custo_ativacao }}</strong>
              </div>
              @endif
              @if($equipamento->acao_combate)
              <div class="stat-item">
                <small>Ação</small>
                <strong>{{ $equipamento->acao_combate }}</strong>
              </div>
              @endif
            </div>

            <div class="special-description">
              <p style="white-space: pre-line;">{{ $equipamento->habilidades_ativas }}</p>
            </div>
          </div>
          @endif

          <!-- Evolução -->
          @if($equipamento->evolucoes)
          <div class="actions-label">
            <span>Evolução</span>
            <span class="actions-count">Condição Especial</span>
          </div>

          <div class="legendary-actions">
            <div class="legendary-action">
              <div class="action-cost equip-evo-cost">
                <i class="ri-arrow-up-double-line"></i>
              </div>
              <div class="action-content">
                <div style="white-space: pre-line;">{{ $equipamento->evolucoes }}</div>
              </div>
              <div class="action-usage equip-evo-badge">Evolução</div>
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ========== LORE & HISTÓRIA ========== -->
      <section class="section" id="lore">
        <div class="container section-narrow">
          <h2><i></i> Lore &amp; História</h2>

          <!-- Card de Origem -->
          @if($equipamento->historia || $equipamento->local_origem)
          <div class="lore-origin-card">
            <div class="origin-icon equip-origin-icon">
              <i class="ri-ancient-gate-line"></i>
            </div>
            <div class="origin-content">
              @if($equipamento->local_origem)
              <h3>{{ $equipamento->local_origem }}</h3>
              @endif
              @if($equipamento->historia)
              <p style="white-space: pre-line;">{{ $equipamento->historia }}</p>
              @endif
            </div>
          </div>
          @endif

          <!-- Características -->
          @if($equipamento->curiosidades || $equipamento->conexoes)
          <div class="lore-section-label">
            <span>Curiosidades &amp; Propriedades</span>
          </div>

          <div class="behavior-grid">
            @if($equipamento->curiosidades)
            <div class="behavior-card motivations">
              <div class="behavior-header">
                <div class="behavior-icon"><i class="ri-lightbulb-line"></i></div>
                <h3>Curiosidades</h3>
              </div>
              <div style="white-space: pre-line;">{{ $equipamento->curiosidades }}</div>
            </div>
            @endif

            @if($equipamento->conexoes)
            <div class="behavior-card social">
              <div class="behavior-header">
                <div class="behavior-icon"><i class="ri-links-line"></i></div>
                <h3>Conexões</h3>
              </div>
              <div style="white-space: pre-line;">{{ $equipamento->conexoes }}</div>
            </div>
            @endif
          </div>
          @endif

          <!-- Impacto Narrativo -->
          @if($equipamento->efeitos_colaterais || $equipamento->atencao_indesejada || $equipamento->preco_narrativo)
          <div class="lore-environmental-impact">
            <div class="impact-header">
              <div class="impact-icon"><i class="ri-eye-line"></i></div>
              <div class="impact-title">
                <h3>Impacto Narrativo</h3>
                <span class="impact-severity">Significativo</span>
              </div>
            </div>

            <div class="impact-description">
              <p>A presença desta arma no mundo pode gerar consequências e ganchos narrativos importantes.</p>
            </div>

            <div class="impact-categories">
              @if($equipamento->atencao_indesejada)
              <div class="impact-category destruction">
                <i class="ri-ghost-line"></i>
                <div>
                  <strong>Atenção Indesejada</strong>
                  <small style="white-space: pre-line;">{{ $equipamento->atencao_indesejada }}</small>
                </div>
              </div>
              @endif
              @if($equipamento->preco_narrativo)
              <div class="impact-category climate">
                <i class="ri-sword-line"></i>
                <div>
                  <strong>Preço Narrativo</strong>
                  <small style="white-space: pre-line;">{{ $equipamento->preco_narrativo }}</small>
                </div>
              </div>
              @endif
              @if($equipamento->efeitos_colaterais)
              <div class="impact-category geological">
                <i class="ri-mental-health-line"></i>
                <div>
                  <strong>Efeitos Colaterais</strong>
                  <small style="white-space: pre-line;">{{ $equipamento->efeitos_colaterais }}</small>
                </div>
              </div>
              @endif
            </div>
          </div>
          @endif

          <div class="container divider"></div>

          <!-- Notas do Mestre -->
          @if($equipamento->restricao_uso)
          <h2 class="cyan"><i></i> Notas do Mestre</h2>

          <div class="lore-master-notes">
            <div class="master-note-card strategy">
              <div class="note-icon"><i class="ri-gamepad-line"></i></div>
              <div class="note-content">
                <h4>Uso em Campanha</h4>
                <p style="white-space: pre-line;">{{ $equipamento->restricao_uso }}</p>
                <div class="note-tags">
                  <span class="note-tag">Narrativa</span>
                  <span class="note-tag">Mestre</span>
                </div>
              </div>
            </div>
          </div>
          @endif
        </div>
      </section>
    </main>

  </div>
</body>

</html>
