<?php
/**
 * Funções auxiliares para exibição de habilidades
 */
function calcularModificador($valor) {
    if (!$valor) return 0;
    return floor(($valor - 10) / 2);
}

function formatarModificador($mod) {
    return ($mod >= 0 ? '+' : '') . $mod;
}

function calcularPorcentagem($valor, $max = 20) {
    if (!$valor || !$max) return 0;
    $percent = ($valor / $max) * 100;
    return min(100, max(0, $percent));
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $habilidade->nome ?? 'Habilidade' }} - Ficha de Habilidade RPG</title>
  <meta name="description" content="Ficha completa da habilidade {{ $habilidade->nome ?? 'Habilidade' }} para RPG." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show_habilidade.css') }}">
</head>

<body>
  <div class="page">
    <nav class="top-nav">
      <div class="container nav-inner">
        <div class="brand">
          <div class="brand-icon ability-brand"><i class="ri-flashlight-line"></i></div>
          <span>{{ $habilidade->nome }}</span>
        </div>

        <div class="nav-links">
          <a href="#manifestacao">Manifestacao</a>
          <a href="#mecanicas">Mecanicas</a>
          <a href="#acao">Acao</a>
          <a href="#lore">Lore</a>
        </div>

        <a href="#" class="scroll-to-top" title="Voltar ao topo">
          <i class="ri-arrow-up-line"></i>
        </a>
      </div>
    </nav>

    <main>
      <!-- ===================   SECAO HERO - Identificacao da Habilidade  =================== -->
      <section class="section hero">
        <div class="container hero-grid">
          <!-- Card da Imagem -->
          <div class="hero-image-container">
            <div class="hero-image-card">
              @if($habilidade->imagem_tipo === 'arquivo' && $habilidade->imagem_valor)
                <img src="{{ asset('storage/' . $habilidade->imagem_valor) }}" alt="{{ $habilidade->nome }}" />
              @elseif($habilidade->imagem_tipo === 'url' && $habilidade->imagem_valor)
                <img src="{{ $habilidade->imagem_valor }}" alt="{{ $habilidade->nome }}" />
              @else
                <img src="https://via.placeholder.com/400x500?text=Sem+Imagem" alt="{{ $habilidade->nome }}" />
              @endif
            </div>
          </div>

          <!-- Conteudo Principal -->
          <div class="hero-content">
            <!-- Titulo e Tags -->
            <div class="hero-header">
              <h1>{{ $habilidade->nome }}</h1>
              <div class="creature-tags">
                @if($habilidade->tipo)
                <span class="creature-tag ability-type">{{ $habilidade->tipo }}</span>
                @endif
                @if($habilidade->subtipo)
                <span class="creature-tag ability-subtype">{{ $habilidade->subtipo }}</span>
                @endif
                @if($habilidade->alinhamento)
                <span class="creature-tag ability-align">{{ $habilidade->alinhamento }}</span>
                @endif
              </div>
            </div>

            <!-- Stats Essenciais -->
            <div class="hero-essential-stats">
              @if($habilidade->classe_desafio)
              <div class="essential-stat">
                <div class="stat-icon ability-challenge">
                  <i class="ri-bar-chart-box-line"></i>
                </div>
                <div class="stat-info">
                  <small>Classe de Desafio</small>
                  <strong>{{ $habilidade->classe_desafio }}</strong>
                </div>
              </div>
              @endif

              @if($habilidade->categoria_perigo)
              <div class="essential-stat">
                <div class="stat-icon ability-danger">
                  <i class="ri-alarm-warning-line"></i>
                </div>
                <div class="stat-info">
                  <small>Categoria de Perigo</small>
                  <strong class="danger-text">{{ $habilidade->categoria_perigo }}</strong>
                </div>
              </div>
              @endif

              @if($habilidade->velocidade)
              <div class="essential-stat">
                <div class="stat-icon ability-speed">
                  <i class="ri-speed-line"></i>
                </div>
                <div class="stat-info">
                  <small>Velocidade</small>
                  <strong>{{ $habilidade->velocidade }}</strong>
                </div>
              </div>
              @endif

              @if($habilidade->percepcao_passiva)
              <div class="essential-stat">
                <div class="stat-icon ability-perception">
                  <i class="ri-eye-line"></i>
                </div>
                <div class="stat-info">
                  <small>Percepcao Passiva</small>
                  <strong>{{ $habilidade->percepcao_passiva }}</strong>
                </div>
              </div>
              @endif
            </div>

            <!-- Origem Resumida -->
            @if($habilidade->origem)
            <div class="ability-origin-card">
              <div class="ability-origin-icon">
                <i class="ri-ancient-pavilion-line"></i>
              </div>
              <div class="ability-origin-text">
                <h3>Origem</h3>
                <p style="white-space: pre-line;">{{ $habilidade->origem }}</p>
              </div>
            </div>
            @endif

            <!-- Badge de Ativacao -->
            @if($habilidade->localizacao_preferida)
            <div class="ability-activation-badge">
              <i class="ri-heart-pulse-line"></i>
              <span>{{ $habilidade->localizacao_preferida }}</span>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO MANIFESTACAO & APARENCIA  =================== -->
      <section class="section" id="manifestacao">
        <div class="container section-narrow">
          <h2 class="ability-orange-h2"><i></i> Manifestacao &amp; Aparencia</h2>

          <!-- Cards Visuais -->
          <div class="appearance-overview-grid">
            @if($habilidade->aparencia)
            <div class="appearance-card ability-card-physical">
              <div class="appearance-card-header">
                <div class="appearance-icon ability-physical-icon">
                  <i class="ri-body-scan-line"></i>
                </div>
                <h3>Aparencia Fisica</h3>
              </div>
              <div class="appearance-content">
                <p style="white-space: pre-line;">{{ $habilidade->aparencia }}</p>
              </div>
            </div>
            @endif

            @if($habilidade->presenca_ambiental)
            <div class="appearance-card ability-card-presence">
              <div class="appearance-card-header">
                <div class="appearance-icon ability-presence-icon">
                  <i class="ri-haze-2-line"></i>
                </div>
                <h3>Presenca Ambiental</h3>
              </div>
              <div class="appearance-content">
                <p style="white-space: pre-line;">{{ $habilidade->presenca_ambiental }}</p>
              </div>
            </div>
            @endif
          </div>

          <!-- Sentidos -->
          @if($habilidade->sentidos)
          <div class="ability-senses-card">
            <div class="ability-senses-header">
              <div class="ability-senses-icon">
                <i class="ri-radar-line"></i>
              </div>
              <div>
                <h3>Sentidos Aprimorados</h3>
                <span class="ability-senses-sub">Ativo durante a manifestacao</span>
              </div>
            </div>
            <p style="white-space: pre-line;">{{ $habilidade->sentidos }}</p>
            <div class="ability-senses-detail">
              @if($habilidade->percepcao_passiva)
              <div class="ability-sense-item">
                <i class="ri-eye-line"></i>
                <div>
                  <strong>Percepcao Passiva</strong>
                  <small>{{ $habilidade->percepcao_passiva }}</small>
                </div>
              </div>
              @endif
              @if($habilidade->forma_comunicacao)
              <div class="ability-sense-item">
                <i class="ri-chat-off-line"></i>
                <div>
                  <strong>Comunicacao</strong>
                  <small>{{ $habilidade->forma_comunicacao }}</small>
                </div>
              </div>
              @endif
            </div>
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO ATRIBUTOS & MECANICAS  =================== -->
      <section class="section" id="mecanicas">
        <div class="container section-narrow">
          <h2><i></i> Atributos &amp; Mecanicas</h2>

          <!-- Atributos com Barras -->
          <div class="ability-attributes-grid">
            @if($habilidade->des)
            <div class="ability-attr-card ability-attr-dex">
              <div class="ability-attr-header">
                <span class="ability-attr-label">DES</span>
                <span class="ability-attr-value">{{ $habilidade->des }}</span>
              </div>
              <div class="ability-attr-bar">
                <div class="ability-attr-fill" style="width: {{ calcularPorcentagem($habilidade->des) }}%"></div>
              </div>
              <small class="ability-attr-bonus">{{ formatarModificador(calcularModificador($habilidade->des)) }}</small>
            </div>
            @endif

            @if($habilidade->con)
            <div class="ability-attr-card ability-attr-con">
              <div class="ability-attr-header">
                <span class="ability-attr-label">CON</span>
                <span class="ability-attr-value">{{ $habilidade->con }}</span>
              </div>
              <div class="ability-attr-bar">
                <div class="ability-attr-fill" style="width: {{ calcularPorcentagem($habilidade->con) }}%"></div>
              </div>
              <small class="ability-attr-bonus">{{ formatarModificador(calcularModificador($habilidade->con)) }}</small>
            </div>
            @endif

            @if($habilidade->int)
            <div class="ability-attr-card ability-attr-int">
              <div class="ability-attr-header">
                <span class="ability-attr-label">INT</span>
                <span class="ability-attr-value">{{ $habilidade->int }}</span>
              </div>
              <div class="ability-attr-bar">
                <div class="ability-attr-fill" style="width: {{ calcularPorcentagem($habilidade->int) }}%"></div>
              </div>
              <small class="ability-attr-bonus">{{ formatarModificador(calcularModificador($habilidade->int)) }}</small>
            </div>
            @endif

            @if($habilidade->sab)
            <div class="ability-attr-card ability-attr-wis">
              <div class="ability-attr-header">
                <span class="ability-attr-label">SAB</span>
                <span class="ability-attr-value">{{ $habilidade->sab }}</span>
              </div>
              <div class="ability-attr-bar">
                <div class="ability-attr-fill" style="width: {{ calcularPorcentagem($habilidade->sab) }}%"></div>
              </div>
              <small class="ability-attr-bonus">{{ formatarModificador(calcularModificador($habilidade->sab)) }}</small>
            </div>
            @endif
          </div>

          <!-- Stats de Mecanica -->
          <div class="mechanics-stats">
            @if($habilidade->iniciativa)
            <div class="stat-tile ability-stat-tile">
              <small>Iniciativa</small>
              <strong class="ability-orange-text">{{ $habilidade->iniciativa }}</strong>
            </div>
            @endif
            @if($habilidade->percepcao_passiva)
            <div class="stat-tile ability-stat-tile">
              <small>Percepcao Passiva</small>
              <strong>{{ $habilidade->percepcao_passiva }}</strong>
            </div>
            @endif
            @if($habilidade->testes_resistencia)
            <div class="stat-tile ability-stat-tile">
              <small>Saves</small>
              <strong class="ability-orange-text">{{ $habilidade->testes_resistencia }}</strong>
            </div>
            @endif
            @if($habilidade->pericias)
            <div class="stat-tile ability-stat-tile">
              <small>Pericias</small>
              <strong>{{ $habilidade->pericias }}</strong>
            </div>
            @endif
          </div>

          <!-- Resistencias e Vulnerabilidades -->
          <div class="actions-label">
            <span>Resistencias &amp; Vulnerabilidades</span>
          </div>

          <div class="defense-row">
            @if($habilidade->resistencias)
            <div class="defense-item ability-def-resist">
              <small>Resistencia</small>
              <p style="white-space: pre-line;">{{ $habilidade->resistencias }}</p>
            </div>
            @endif
            @if($habilidade->imunidades)
            <div class="defense-item ability-def-immune">
              <small>Imunidade</small>
              <p class="ability-muted-text" style="white-space: pre-line;">{{ $habilidade->imunidades }}</p>
            </div>
            @endif
            @if($habilidade->vulnerabilidades)
            <div class="defense-item ability-def-vuln">
              <small>Vulnerabilidade</small>
              <p class="danger-text" style="white-space: pre-line;">{{ $habilidade->vulnerabilidades }}</p>
            </div>
            @endif
          </div>
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO ACAO ESPECIAL  =================== -->
      <section class="section" id="acao">
        <div class="container section-narrow">
          <h2 class="red"><i></i> Acao Especial</h2>

          <!-- Card de Acao Destaque -->
          @if($habilidade->acoes_especiais)
          <div class="ability-action-card">
            <div class="special-header">
              <div class="special-icon ability-action-icon">
                <i class="ri-flashlight-fill"></i>
              </div>
              <div class="special-title">
                <h3>{{ $habilidade->nome }}</h3>
                @if($habilidade->localizacao_preferida)
                <span class="recharge ability-condition-tag">{{ $habilidade->localizacao_preferida }}</span>
                @endif
              </div>
            </div>

            <!-- Efeitos -->
            <div class="actions-label">
              <span>Efeitos</span>
            </div>

            <div class="ability-effects-list">
              <div class="ability-effect-item ability-effect-positive">
                <div class="ability-effect-icon ability-effect-icon-pos">
                  <i class="ri-shield-flash-line"></i>
                </div>
                <div>
                  <div style="white-space: pre-line;">{{ $habilidade->acoes_especiais }}</div>
                </div>
              </div>
            </div>

            <!-- Custos -->
            @if($habilidade->ataques_comuns)
            <div class="actions-label">
              <span>Custos</span>
            </div>

            <div class="ability-effects-list">
              <div class="ability-effect-item ability-effect-negative">
                <div class="ability-effect-icon ability-effect-icon-neg">
                  <i class="ri-battery-low-line"></i>
                </div>
                <div>
                  <div style="white-space: pre-line;">{{ $habilidade->ataques_comuns }}</div>
                </div>
              </div>
            </div>
            @endif
          </div>
          @endif
        </div>
      </section>

      <div class="container divider"></div>

      <!-- ===================   SECAO LORE & COMPORTAMENTO  =================== -->
      <section class="section" id="lore">
        <div class="container section-narrow">
          <h2 class="cyan"><i></i> Lore &amp; Comportamento</h2>

          <!-- Origem -->
          @if($habilidade->origem)
          <div class="lore-origin-card">
            <div class="origin-icon">
              <i class="ri-ancient-pavilion-line"></i>
            </div>
            <div class="origin-content">
              <h3>Origem</h3>
              <p style="white-space: pre-line;">{{ $habilidade->origem }}</p>
            </div>
          </div>
          @endif

          <!-- Comportamento -->
          @if($habilidade->motivacoes || $habilidade->habito_social)
          <div class="lore-section-label">
            <span>Comportamento</span>
          </div>

          <div class="behavior-grid">
            @if($habilidade->motivacoes)
            <div class="behavior-card motivations">
              <div class="behavior-header">
                <div class="behavior-icon">
                  <i class="ri-focus-3-line"></i>
                </div>
                <h3>Motivacoes</h3>
              </div>
              <div class="behavior-list">
                <div style="white-space: pre-line;">{{ $habilidade->motivacoes }}</div>
              </div>
            </div>
            @endif

            @if($habilidade->habito_social)
            <div class="behavior-card social">
              <div class="behavior-header">
                <div class="behavior-icon">
                  <i class="ri-user-heart-line"></i>
                </div>
                <h3>Habito Social</h3>
              </div>
              <div class="behavior-list">
                <div style="white-space: pre-line;">{{ $habilidade->habito_social }}</div>
              </div>
            </div>
            @endif
          </div>
          @endif

          <!-- Impacto no Mundo -->
          @if($habilidade->impacto_mundo)
          <div class="lore-environmental-impact">
            <div class="impact-header">
              <div class="impact-icon">
                <i class="ri-global-line"></i>
              </div>
              <div class="impact-title">
                <h3>Impacto no Mundo</h3>
              </div>
              <span class="impact-severity ability-impact-severity">Lendario</span>
            </div>
            <div class="impact-description">
              <p style="white-space: pre-line;">{{ $habilidade->impacto_mundo }}</p>
            </div>
            @if($habilidade->impacto_ambiente)
            <div class="impact-categories">
              <div class="impact-category ability-impact-combat">
                <i class="ri-sword-line"></i>
                <strong>Impacto Ambiental</strong>
                <small style="white-space: pre-line;">{{ $habilidade->impacto_ambiente }}</small>
              </div>
            </div>
            @endif
          </div>
          @endif

          <div class="container divider"></div>

          <!-- Recompensas -->
          <h2 class="cyan"><i></i> Recompensas &amp; Evolucao</h2>

          <div class="lore-rewards-grid">
            @if($habilidade->conhecimento_obtido)
            <div class="reward-card knowledge ability-reward-know">
              <div class="reward-header">
                <div class="reward-icon">
                  <i class="ri-book-open-line"></i>
                </div>
                <h3>Conhecimento Obtido</h3>
              </div>
              <div class="reward-details">
                <p style="white-space: pre-line;">{{ $habilidade->conhecimento_obtido }}</p>
              </div>
            </div>
            @endif

            @if($habilidade->beneficios_temporarios)
            <div class="reward-card blessing ability-reward-temp">
              <div class="reward-header">
                <div class="reward-icon">
                  <i class="ri-flashlight-line"></i>
                </div>
                <h3>Beneficios Temporarios</h3>
              </div>
              <div class="reward-details">
                <p style="white-space: pre-line;">{{ $habilidade->beneficios_temporarios }}</p>
              </div>
            </div>
            @endif

            @if($habilidade->evolucao)
            <div class="reward-card ability-reward-evolve">
              <div class="reward-header">
                <div class="reward-icon">
                  <i class="ri-arrow-up-double-line"></i>
                </div>
                <h3>Evolucao</h3>
              </div>
              <div class="reward-details">
                <p style="white-space: pre-line;">{{ $habilidade->evolucao }}</p>
              </div>
            </div>
            @endif
          </div>

          <div class="container divider"></div>

          <!-- Notas do Mestre -->
          @if($habilidade->notas_opcionais || $habilidade->acoes_lendarias || $habilidade->impacto_ambiente)
          <h2 class="cyan"><i></i> Notas do Mestre</h2>

          <div class="lore-master-notes">
            @if($habilidade->notas_opcionais)
            <div class="master-note-card ability-note-warning">
              <div class="note-icon ability-note-icon"><i class="ri-alarm-warning-line"></i></div>
              <div class="note-content">
                <h4>Restricoes Importantes</h4>
                <p style="white-space: pre-line;">{{ $habilidade->notas_opcionais }}</p>
                <div class="note-tags">
                  <span class="note-tag ability-note-tag">Restricao</span>
                  <span class="note-tag ability-note-tag">Perigo</span>
                </div>
              </div>
            </div>
            @endif

            @if($habilidade->acoes_lendarias)
            <div class="master-note-card ability-note-strategy">
              <div class="note-icon ability-note-icon"><i class="ri-lightbulb-line"></i></div>
              <div class="note-content">
                <h4>Uso em Campanha</h4>
                <p style="white-space: pre-line;">{{ $habilidade->acoes_lendarias }}</p>
                <div class="note-tags">
                  <span class="note-tag ability-note-tag">Narrativa</span>
                  <span class="note-tag ability-note-tag">Balanceamento</span>
                </div>
              </div>
            </div>
            @endif

            @if($habilidade->impacto_ambiente)
            <div class="master-note-card ability-note-evolution">
              <div class="note-icon ability-note-icon"><i class="ri-line-chart-line"></i></div>
              <div class="note-content">
                <h4>Impacto Ambiental</h4>
                <p style="white-space: pre-line;">{{ $habilidade->impacto_ambiente }}</p>
                <div class="note-tags">
                  <span class="note-tag ability-note-tag">Combate</span>
                  <span class="note-tag ability-note-tag">Visual</span>
                </div>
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