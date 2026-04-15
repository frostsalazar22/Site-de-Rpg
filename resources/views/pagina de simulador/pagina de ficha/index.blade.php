<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ficha — Grimório Arcano Premium</title>

  <!-- Tipografia refinada -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS principal -->
  <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/pages/character-sheet.css') }}">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Assets (mantido) -->
  <script>
    window.__ASSETS = {
      slotLocked: "{{ asset('img/slot_locked.png') }}",
      slotAvailable: "{{ asset('img/slot_available.png') }}",
      spellsBase: "{{ asset('img/spells/') }}"
    };
  </script>

</head>

<body>

  <div class="scale-wrapper">
    <div class="scale-content">
      <div class="layout">

        <!-- LEFT PANEL -->
        <aside class="panel left">

          <div class="title">Identidade</div>

          <div class="avatar">
            <img src="{{ $personagem->avatar_url ?? 'https://i.pinimg.com/736x/2b/8e/26/2b8e26f11887ff53dc7e91c41924a411.jpg' }}" alt="Avatar" />
          </div>

          <div class="id-table">
            <div><strong>Nome</strong><span>{{ $personagem->nome ?? 'Ashlynn' }}</span></div>
            <div><strong>Raça</strong><span>{{ $personagem->raca ?? 'Elfa' }}</span></div>
            <div><strong>Classe</strong><span>{{ $personagem->classe ?? 'Feiticeira' }}</span></div>
            <div><strong>Nível</strong><span>{{ $personagem->nivel ?? '11' }}</span></div>
            <div><strong>XP</strong><span>{{ $personagem->xp ?? '12.068 / 15.000' }}</span></div>
            <div><strong>Tendência</strong><span>{{ $personagem->tendencia ?? 'Neutra Boa' }}</span></div>
            <div><strong>Antecedente</strong><span>{{ $personagem->antecedente ?? 'Sábia' }}</span></div>
          </div>

          <div class="title" style="margin-top:12px">Atributos</div>

          <div class="attr-grid">
            <div class="attr"><div class="lbl">FOR</div><div class="v">{{ $personagem->forca ?? '10' }}</div><div class="m">{{ $personagem->forca_mod ?? '+0' }}</div></div>
            <div class="attr"><div class="lbl">DES</div><div class="v">{{ $personagem->destreza ?? '14' }}</div><div class="m">{{ $personagem->destreza_mod ?? '+2' }}</div></div>
            <div class="attr"><div class="lbl">CON</div><div class="v">{{ $personagem->constituicao ?? '16' }}</div><div class="m">{{ $personagem->constituicao_mod ?? '+3' }}</div></div>
            <div class="attr"><div class="lbl">INT</div><div class="v">{{ $personagem->inteligencia ?? '12' }}</div><div class="m">{{ $personagem->inteligencia_mod ?? '+1' }}</div></div>
            <div class="attr"><div class="lbl">SAB</div><div class="v">{{ $personagem->sabedoria ?? '15' }}</div><div class="m">{{ $personagem->sabedoria_mod ?? '+2' }}</div></div>
            <div class="attr"><div class="lbl">CAR</div><div class="v">{{ $personagem->carisma ?? '18' }}</div><div class="m">{{ $personagem->carisma_mod ?? '+4' }}</div></div>
          </div>

        </aside>

        <!-- CENTER PANEL -->
        <main class="panel center">

          <!-- Abas -->
          <div class="tabs">
            <button class="tab active" data-tab="tab-combate">Combate</button>
            <button class="tab" data-tab="tab-pericias">Perícias</button>
            <button class="tab" data-tab="tab-magias">Magias</button>
            <button class="tab" data-tab="tab-inventario">Inventário</button>
          </div>

          <!-- ===================== COMBATE ===================== -->
          <section id="tab-combate" class="tab-panel">

            <div class="title">Gráfico de Atributos</div>
            <div class="chart-wrapper">
              <canvas id="radarChart"></canvas>
            </div>

            <div class="title" style="margin-top:10px">Combate</div>

            <div class="combat-grid">
              <div class="combat-box">CA<div class="big">{{ $personagem->ca ?? '16' }}</div></div>
              <div class="combat-box">Iniciativa<div class="big">{{ $personagem->iniciativa ?? '+2' }}</div></div>
              <div class="combat-box">Desloc.<div class="big">{{ $personagem->deslocamento ?? '9m' }}</div></div>
              <div class="combat-box">HP Atual<div class="big">{{ $personagem->hp_atual ?? '68' }}</div></div>
              <div class="combat-box">HP Máx.<div class="big">{{ $personagem->hp_maximo ?? '74' }}</div></div>
              <div class="combat-box">Dados Vida<div class="big">{{ $personagem->dados_vida ?? '11d6' }}</div></div>
              <div class="combat-box">PV Temp.<div class="big">{{ $personagem->pv_temporario ?? '8' }}</div></div>
              <div class="combat-box">Proficiência<div class="big">{{ $personagem->proficiencia ?? '+4' }}</div></div>
              <div class="combat-box">Percepção<div class="big">{{ $personagem->percepcao ?? '14' }}</div></div>
            </div>

          </section>

          <!-- ===================== PERÍCIAS ===================== -->
          <section id="tab-pericias" class="tab-panel" style="display:none">

            <div class="title">Perícias</div>

            <!-- GRID DE PERÍCIAS: cards claros, responsivos -->
            <div class="skills-grid" id="skills-grid">
              
              @forelse($pericias ?? [] as $pericia)
                <div class="skill-card {{ $pericia['proficiente'] ? 'proficient' : '' }}">
                  <div class="skill-left">
                    <div class="skill-name">{{ $pericia['nome'] }}</div>
                    <div class="skill-attr">({{ $pericia['atributo'] }})</div>
                  </div>
                  <div class="skill-right">{{ $pericia['valor'] }} {{ $pericia['proficiente'] ? '★' : '' }}</div>
                </div>
              @empty
                <!-- Perícias padrão se não houver dados -->
                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Acrobacia</div>
                    <div class="skill-attr">(DEX)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Arcanismo</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+5 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Atletismo</div>
                    <div class="skill-attr">(STR)</div>
                  </div>
                  <div class="skill-right">+0</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Enganação</div>
                    <div class="skill-attr">(CHA)</div>
                  </div>
                  <div class="skill-right">+7</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">História</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Investigação</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Medicina</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Natureza</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Percepção</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+4 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Persuasão</div>
                    <div class="skill-attr">(CHA)</div>
                  </div>
                  <div class="skill-right">+6</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Sobrevivência</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>
              @endforelse

            </div>

            <!-- ============================
                 ESPECIALIZAÇÕES (renderizadas via JS)
                 ============================ -->
            <div class="title" style="margin-top:18px;">Especializações</div>
            <div id="spec-grid" class="spec-grid">
              <!-- preenchido dinamicamente -->
            </div>

          </section>

          <!-- ===================== MAGIAS ===================== -->
          <section id="tab-magias" class="tab-panel" style="display:none">

            <div class="title">Espaços de Magia</div>
            <div class="spell-slots"></div>

            <div class="title" style="margin-top:12px;">Magias Conhecidas</div>
            <div class="spell-list"></div>

          </section>

          <!-- ================= POPUP ARCANO MINIMALISTA ================= -->

          <div class="spell-backdrop" id="spell-backdrop"></div>

          <div class="spell-popup" id="spell-popup" role="dialog" aria-hidden="true">

            <div class="popup-header" id="popup-drag">
              <span class="popup-title" id="detail-name">Título</span>
              <button class="popup-close" id="popup-close-btn">✕</button>
            </div>

            <div class="popup-body">

              <img id="detail-thumb" class="popup-thumb" src="" alt="Miniatura">

              <div class="popup-meta">
                <span id="detail-level"></span>
                <span id="detail-school"></span>
                <span id="detail-concentration"></span>
              </div>

              <div class="popup-info"><strong>Tempo de Conjuração:</strong> <span id="detail-cast"></span></div>
              <div class="popup-info"><strong>Alcance:</strong> <span id="detail-range"></span></div>
              <div class="popup-info"><strong>Duração:</strong> <span id="detail-duration"></span></div>
              <div class="popup-info"><strong>Componentes:</strong> <span id="detail-components"></span></div>

              <div class="popup-info">
                <strong>Descrição:</strong>
                <p id="detail-description"></p>
              </div>

            </div>
          </div>

            <!-- ===================== INVENTÁRIO ===================== -->
            <section id="tab-inventario" class="tab-panel" style="display:none">

              <div class="panel-title">INVENTORY</div>

              <!-- ============================================================
                 SEÇÃO DE EQUIPADOS
              ============================================================ -->
              <div class="equipped-section">
                  <h3 class="section-title">EQUIPPED</h3>

                  <div class="equipped-grid">

                    @forelse($equipados ?? [] as $item)
                      <div class="item-card equipped-item"
                        data-name="{{ $item['nome'] }}"
                        data-type="{{ $item['tipo'] }}"
                        data-attack="{{ $item['ataque'] ?? '' }}"
                        data-magic="{{ $item['magia'] ?? '0' }}"
                        data-effect-name="{{ $item['efeito_nome'] ?? '' }}"
                        data-effect-desc="{{ $item['efeito_desc'] ?? '' }}"
                        data-weight="{{ $item['peso'] ?? '' }}"
                        data-equipped="true"
                        data-str="{{ $item['str'] ?? '' }}"
                        data-level="{{ $item['level'] ?? '' }}"
                      >
                        <span class="marker equipped">E</span>
                        <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                      </div>
                    @empty
                      <!-- Itens padrão se não houver dados -->
                      <!-- ESPADA -->
                      <div class="item-card equipped-item"
                        data-name="Espada Longa"
                        data-type="Weapon"
                        data-attack="+4"
                        data-magic="0"
                        data-effect-name="Golpe Estendido"
                        data-effect-desc="Aumenta o alcance de ataque em 5 pés"
                        data-weight="3 lbs"
                        data-equipped="true"
                        data-str="12"
                        data-level="2"
                      >
                        <span class="marker equipped">E</span>
                        <img src="https://i.pinimg.com/736x/d6/51/ed/d651ed3dd879a6161a93e5d50bcfb287.jpg" alt="Espada Longa">
                      </div>

                      <!-- CORDA -->
                      <div class="item-card equipped-item"
                        data-name="Corda de Explorador"
                        data-type="Tool"
                        data-effect-name="Escalada Segura"
                        data-effect-desc="30 metros de corda reforçada para escalada e amarração"
                        data-weight="10 lbs"
                        data-equipped="true"
                      >
                        <span class="marker equipped">E</span>
                        <img src="https://i.pinimg.com/736x/18/82/81/188281d0a1dbeb9a4e216036f60b2764.jpg" alt="Corda">
                      </div>

                      <div class="slot-empty">EMPTY</div>
                      <div class="slot-empty">EMPTY</div>
                    @endforelse

                  </div>
                </div>

                <!-- ============================================================
                   SEÇÃO INVENTORY ITEMS
                ============================================================ -->
                <div class="inventory-section">
                  <h3 class="section-title">INVENTORY ITEMS</h3>

                  <div class="grid">

                    @forelse($inventario ?? [] as $item)
                      <div class="item-card"
                        data-name="{{ $item['nome'] }}"
                        data-type="{{ $item['tipo'] }}"
                        data-magic="{{ $item['magia'] ?? '' }}"
                        data-effect-name="{{ $item['efeito_nome'] ?? '' }}"
                        data-effect-desc="{{ $item['efeito_desc'] ?? '' }}"
                        data-weight="{{ $item['peso'] ?? '' }}"
                        data-str="{{ $item['str'] ?? '' }}"
                        data-dex="{{ $item['dex'] ?? '' }}"
                        data-level="{{ $item['level'] ?? '' }}"
                        data-desc="{{ $item['descricao'] ?? '' }}"
                      >
                        @if($item['quantidade'] > 1)
                          <span class="qty">x{{ $item['quantidade'] }}</span>
                        @endif
                        <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                      </div>
                    @empty
                      <!-- Itens padrão se não houver dados -->
                      <!-- POÇÃO COM CONSUMO -->
                      <div class="item-card"
                        data-name="Poção de Cura"
                        data-type="Consumable"
                        data-effect-name="Regeneração Rápida"
                        data-effect-desc="Restaura 2d4+2 pontos de vida imediatamente"
                        data-weight="0.5 lbs"
                        data-str="0"
                        data-level="1"
                        data-desc="Uma poção vermelha que brilha levemente"
                      >
                        <span class="qty">x9</span>
                        <img src="https://i.pinimg.com/736x/f3/43/d1/f343d1da6dcceb483aba6c848a2a7c71.jpg" alt="Poção de Cura">
                      </div>

                      <!-- ESFERA -->
                      <div class="item-card"
                        data-name="Esfera Arcana"
                        data-type="Artifact"
                        data-magic="+2"
                        data-effect-name="Amplificação Mágica"
                        data-effect-desc="Aumenta o dano de feitiços em 25% e reduz custo de mana em 10%"
                        data-weight="1.2 lbs"
                        data-dex="10"
                        data-level="3"
                        data-desc="Uma esfera translúcida com energia arcana pulsante"
                      >
                        <span class="qty">x2</span>
                        <img src="https://i.pinimg.com/736x/55/ef/ab/55efabf078ac39fdb8bdc4b2395cefa3.jpg" alt="Esfera Arcana">
                      </div>

                      <!-- LIVRO -->
                      <div class="item-card"
                        data-name="Livro Antigo"
                        data-type="Tome"
                        data-magic="+1"
                        data-effect-name="Sabedoria Antiga"
                        data-effect-desc="Concede +1 em testes de Conhecimento Arcano"
                        data-weight="1 lb"
                        data-desc="Um livro envelhecido com páginas frágeis repletas de runas arcanas"
                      >
                        <span class="qty">x6</span>
                        <img src="https://i.pinimg.com/736x/ea/08/1c/ea081cf2e0f2c8a2b3678b4a26e15f04.jpg" alt="Livro Antigo">
                      </div>

                      <!-- MACHADO -->
                      <div class="item-card"
                        data-name="Machado de Batalha"
                        data-type="Weapon"
                        data-attack="+3"
                        data-effect-name="Golpe Desarmante"
                        data-effect-desc="Causa dano adicional a inimigos não-humanoides"
                        data-weight="6 lbs"
                        data-str="14"
                        data-level="3"
                        data-desc="Um machado de aço pesado com lâmina afiada e manchada de antigas batalhas"
                      >
                        <img src="https://i.pinimg.com/736x/8b/1b/28/8b1b28f25771375d8ec9b9ac3778eb0c.jpg" alt="Machado de Batalha">
                      </div>

                      <!-- ANEL -->
                      <div class="item-card"
                        data-name="Anel Rúnico"
                        data-type="Accessory"
                        data-magic="+1"
                        data-effect="Proteção Arcana"
                        data-weight="0.1 lb"
                        data-dex="8"
                      >
                        <span class="qty">x3</span>
                        <img src="https://i.pinimg.com/736x/fb/e9/44/fbe9444e04fdd59f2008f5f0782fc2f9.jpg" alt="Anel Rúnico">
                      </div>

                      <!-- ADAGA -->
                      <div class="item-card"
                        data-name="Adaga Fina"
                        data-type="Weapon"
                        data-attack="+4"
                        data-effect="Golpe Furtivo"
                        data-weight="1 lb"
                        data-dex="12"
                      >
                        <img src="https://i.pinimg.com/1200x/83/95/6f/83956f9cf3e0362e5b8d11a6cb4d463e.jpg" alt="Adaga Fina">
                      </div>
                    @endforelse

                  </div>
                </div>

                <div class="footer-info">
                  <span class="filter">ALL</span>
                  <span class="filter">WEAPONS</span>
                  <span class="weight">{{ $peso_total ?? '25.7' }} / 100 LBS</span>
                </div>

              <!-- ============================================================
                 PAINEL DE DETALHES PREMIUM (template - será clonado para o painel direito)
              ============================================================ -->
              <template id="inventory-details-template">
                <div class="details-panel">
                  
                  <!-- Item Image com Aura -->
                  <div class="item-showcase">
                    <div class="showcase-aura"></div>
                    <img id="item-image" src="https://i.pinimg.com/736x/f3/43/d1/f343d1da6dcceb483aba6c848a2a7c71.jpg" alt="item">
                  </div>

                  <!-- Conteúdo com Scroll -->
                  <div class="details-content">
                    
                    <!-- Título e Tipo -->
                    <div class="item-header">
                      <h2 id="item-name">Selecione um item</h2>
                      <div class="item-type" id="item-type">—</div>
                    </div>

                    <!-- Descrição Principal -->
                    <div class="section">
                      <div class="section-title">Descrição</div>
                      <p class="item-desc" id="item-desc">Clique em um item para ver seus detalhes...</p>
                    </div>

                    <!-- Stats Básicos -->
                    <div class="section">
                      <div class="section-title">Propriedades</div>
                      <div class="properties-grid" id="item-stats">
                        <div class="property">
                          <span class="prop-label">Tipo</span>
                          <span class="prop-value">—</span>
                        </div>
                        <div class="property">
                          <span class="prop-label">Peso</span>
                          <span class="prop-value">—</span>
                        </div>
                      </div>
                    </div>

                    <!-- Efeito Especial -->
                    <div class="section" id="effect-section" style="display:none;">
                      <div class="section-title">Efeito Especial</div>
                      <div class="effect-box">
                        <p class="effect-name" id="effect-name">—</p>
                        <p class="effect-desc" id="effect-desc">—</p>
                      </div>
                    </div>

                    <!-- Pré-requisitos -->
                    <div class="section" id="req-section" style="display:none;">
                      <div class="section-title">Pré-Requisitos</div>
                      <div class="requirements" id="item-reqs">
                        <div class="req-item">STR: —</div>
                        <div class="req-item">DEX: —</div>
                        <div class="req-item">Nível: —</div>
                      </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="action-buttons">
                      <button id="equip-btn" disabled>Equipar</button>
                      <button id="consume-btn" disabled>Consumir Item</button>
                    </div>

                  </div>

                </div>
              </template>

            </section>

        </main>

        <!-- RIGHT PANEL -->
        <aside class="panel right">

          <div class="title">Traços & Características</div>
          <textarea placeholder="Traços raciais, habilidades de classe, feats...">{{ $personagem->tracos ?? '' }}</textarea>

          <div class="title" style="margin-top:10px">Anotações</div>
          <textarea placeholder="Personalidade, Ideais, Vínculos, Fraquezas...">{{ $personagem->anotacoes ?? '' }}</textarea>

          <div class="title" style="margin-top:10px">Recursos</div>
          <div class="box">🎇 Pontos de Feitiçaria: <strong>{{ $personagem->pontos_feiticaria ?? '6' }}</strong></div>
          <div class="box">🔥 Metamagia: {{ $personagem->metamagia ?? 'Potencializar / Distorcer' }}</div>

        </aside>

      </div>
    </div>
  </div>

  <!-- JS externo principal (mantido) -->
  <script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20iniciativa/ficha.js') }}"></script>

  <!--
    Script pequeno e independente para as Especializações:
    - Sem JSON externo
    - Lê os cards de perícia já presentes no HTML
    - Renderiza "Desbloqueado" ou "Requer: ..." em spec-grid
    - Executa após o pagina.js para garantir que o restante já tenha inicializado
  -->
  <script>
    (function () {
      // util: extrai +X de um texto como "+5 ★" ou "+2"
      function getSkillValue(text) {
        const match = String(text).match(/(-?\d+)/);
        return match ? parseInt(match[1], 10) : 0;
      }

      // Lê cards de perícia do DOM e monta um mapa { "acrobacia": 2, ... }
      function readSkillsFromDOM() {
        const map = {};
        const container = document.querySelector("#tab-pericias .skills-grid");
        if (!container) return map;

        const cards = container.querySelectorAll(".skill-card");
        cards.forEach(card => {
          const nameEl = card.querySelector(".skill-name");
          const valEl = card.querySelector(".skill-right");
          if (!nameEl || !valEl) return;

          const key = nameEl.textContent.trim().toLowerCase();
          const val = getSkillValue(valEl.textContent);
          map[key] = val;
        });

        return map;
      }

      // Lista fixa de especializações e seus requisitos (sem JSON externo)
      // Cada entrada tem: nome, icone, req (array de nomes exatos como aparecem nos .skill-name) e min (valor mínimo da soma)
      const SPEC_LIST = [
        { name: "Negociador", icon: "🎭", req: ["enganação", "persuasão"], min: 10 },
        { name: "Investigador", icon: "🕵️‍♂️", req: ["investigação", "percepção"], min: 10 },
        { name: "Erudito Arcano", icon: "📚", req: ["arcanismo", "história"], min: 10 },
        { name: "Rastreador", icon: "🐾", req: ["sobrevivência", "natureza"], min: 10 },
        // exemplo adicional: maior requisito
        { name: "Mago Pesquisador", icon: "🔮", req: ["arcanismo", "investigação"], min: 12 }
      ];

      // Renderiza os cards de especialização
      function renderSpecializations() {
        const target = document.getElementById("spec-grid");
        if (!target) return;

        const skills = readSkillsFromDOM();
        target.innerHTML = ""; // limpa

        SPEC_LIST.forEach(spec => {
          let total = 0;
          const missing = [];

          spec.req.forEach(r => {
            const val = skills[r.toLowerCase()] || 0;
            total += val;
            if (!(r.toLowerCase() in skills)) missing.push(r);
          });

          const unlocked = total >= spec.min;

          const card = document.createElement("div");
          card.className = "spec-card " + (unlocked ? "unlocked" : "locked");
          card.innerHTML = `
            <div class="spec-icon">${spec.icon}</div>
            <div class="spec-content">
              <div class="spec-name">${spec.name}</div>
              <div class="spec-req">${unlocked ? "Desbloqueado" : `Requer: ${spec.req.join(" + ")} ≥ ${spec.min}`}</div>
            </div>
          `;

          target.appendChild(card);
        });
      }

      // Observador: se os valores das perícias mudarem dinamicamente, re-renderiza
      function attachMutationWatch() {
        const container = document.querySelector("#tab-pericias .skills-grid");
        if (!container) return;

        const obs = new MutationObserver(() => {
          renderSpecializations();
        });

        obs.observe(container, { childList: true, subtree: true, characterData: true });
      }

      // Inicialização segura após DOMContentLoaded e após pagina.js carregar
      document.addEventListener("DOMContentLoaded", () => {
        // delay leve para garantir scripts externos inicializados
        setTimeout(() => {
          renderSpecializations();
          attachMutationWatch();
        }, 60);
      });

      // Exponha função útil para debug/uso manual: window.updateSpecs()
      window.updateSpecs = renderSpecializations;
    })();
  </script>

</body>
</html>