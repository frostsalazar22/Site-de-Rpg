/* ========== MANUAL DE CRIATURAS ========== */

// Prevenir múltiplos carregamentos
if (window.PainelReferenceLoaded) {
  console.warn("Painel Reference já foi carregado, pulando inicialização");
} else {
  window.PainelReferenceLoaded = true;

  /* ========== IMPORTAÇÃO DE DADOS DO BANCO DE DADOS ========== */
  // Inicializa dados vazios (serão populados quando a API carregar)
  let REFERENCE_DATA = {
    criatura: [],
    personagem: [],
    equipamento: [],
    magia: [],
    habilidade: [],
    cenario: []
  };
  
  // Mescla todas as entidades em um único array, adicionando propriedade 'categoria' e 'uniqueId'
  let ALL_ENTITIES = [];
  
  // Função para atualizar entidades quando dados da API estiverem disponíveis
  function updateEntitiesFromAPI() {
    ALL_ENTITIES = [
      ...REFERENCE_DATA.criatura.map(item => ({ ...item, categoria: 'criatura', uniqueId: `criatura_${item.id}` })),
      ...REFERENCE_DATA.personagem.map(item => ({ ...item, categoria: 'personagem', uniqueId: `personagem_${item.id}` })),
      ...REFERENCE_DATA.equipamento.map(item => ({ ...item, categoria: 'equipamento', uniqueId: `equipamento_${item.id}` })),
      ...REFERENCE_DATA.magia.map(item => ({ ...item, categoria: 'magia', uniqueId: `magia_${item.id}` })),
      ...REFERENCE_DATA.habilidade.map(item => ({ ...item, categoria: 'habilidade', uniqueId: `habilidade_${item.id}` })),
      ...REFERENCE_DATA.cenario.map(item => ({ ...item, categoria: 'cenario', uniqueId: `cenario_${item.id}` }))
    ];
    
    // Atualiza o store com as novas entidades
    store.entities = ALL_ENTITIES;
    
    console.log(`[Painel Reference] ${ALL_ENTITIES.length} entidades carregadas da API:
      - ${REFERENCE_DATA.criatura.length} criaturas
      - ${REFERENCE_DATA.personagem.length} personagens
      - ${REFERENCE_DATA.equipamento.length} equipamentos
      - ${REFERENCE_DATA.magia.length} magias
      - ${REFERENCE_DATA.habilidade.length} habilidades
      - ${REFERENCE_DATA.cenario.length} cenários
    `);
    
    // Re-aplica filtros e re-renderiza
    filterCreatures();
    renderList();
  }

  /* ========== STATE ========== */
  const store = {
    entities: ALL_ENTITIES,  // Todas as entidades (inicializado vazio)
    filtered: [],
    selected: null,
    base: null,
    compare: { a: null, b: null },
    view: "list", // list | profile | compare
    viewMode: "compact",
    filters: {
      search: "",
      categoria: "todos",  // Filtro de categoria
      dynamic1: "",  // Filtro dinâmico 1
      dynamic2: "",  // Filtro dinâmico 2
      dynamic3: ""   // Filtro dinâmico 3
    },
    compareSearch: ""
  };

  /* ========== DOM ========== */
  const el = {
    panel: document.querySelector(".reference-panel"),

    list: document.getElementById("creatureList"),
    listView: document.getElementById("listView"),
    profileView: document.getElementById("profileView"),
    compareView: document.getElementById("compareView"),

    search: document.getElementById("searchInput"),
    backBtn: document.getElementById("backBtn"),
    backCompareBtn: document.getElementById("backCompareBtn"),

    filterCategory: document.getElementById("filterCategory"),
    filterDynamic1: document.getElementById("filterDynamic1"),
    filterDynamic2: document.getElementById("filterDynamic2"),
    filterDynamic3: document.getElementById("filterDynamic3"),

    setBaseBtn: document.getElementById("setBaseBtn"),
    compareBtn: document.getElementById("compareBtn"),

    modeBtns: document.querySelectorAll(".mode-btn"),
    compareSlots: document.querySelectorAll(".compare-card")
  };

  /* ========== HELPERS ========== */
  const normalize = (txt) =>
    txt
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");

  const crToNumber = (cr) =>
    cr.includes("/") ? cr.split("/").reduce((a, b) => a / b) : Number(cr);

  const matchCR = (cr, range) => {
    const v = crToNumber(cr);
    if (!range) return true;
    if (range === "1-5") return v >= 1 && v <= 5;
    if (range === "6-10") return v >= 6 && v <= 10;
    if (range === "11-15") return v >= 11 && v <= 15;
    if (range === "16+") return v >= 16;
    return true;
  };

  /* ========== HELPERS DE DADOS ========== */
  const getImage = (c) => c.imagem_valor || "https://via.placeholder.com/150";
  const getName = (c) => c.nome || "Desconhecido";
  const getType = (c) => c.tipo || "Tipo Desconhecido";
  const getSize = (c) => c.tamanho || "Médio";
  const getAlign = (c) => c.alinhamento || "Neutro";
  const getCR = (c) => c.classe_desafio || "0";

  /* ========== FILTROS DINÂMICOS ========== */
  const FILTER_CONFIGS = {
    todos: {
      filter1: { label: 'Categoria', options: ['criatura', 'equipamento', 'personagem', 'magia', 'habilidade', 'cenario'] },
      filter2: { label: 'Filtro 2', options: [] },
      filter3: { label: 'Filtro 3', options: [] }
    },
    criatura: {
      filter1: { label: 'Tipo', options: ['dragão', 'elemental', 'demônio', 'aberração', 'morto-vivo', 'besta', 'humanoide', 'gigante', 'celestial', 'construto', 'monstruosidade', 'fada'], field: 'tipo' },
      filter2: { label: 'Tamanho', options: ['pequeno', 'médio', 'grande', 'enorme'], field: 'tamanho' },
      filter3: { label: 'CR', options: ['1-5', '6-10', '11-15', '16+'], field: 'classe_desafio' }
    },
    habilidade: {
      filter1: { label: 'Tipo', options: ['passiva', 'ativa', 'reação', 'ação bônus', 'lendária', 'especial'], field: 'tipo' },
      filter2: { label: 'Categoria', options: ['ataque', 'defesa', 'utilidade', 'cura', 'controle', 'movimento', 'social'], field: 'subtipo' },
      filter3: { label: 'Nível', options: ['básico', 'intermediário', 'avançado', 'lendário'], field: 'classe_desafio' }
    },
    equipamento: {
      filter1: { label: 'Categoria', options: ['arma', 'armadura', 'acessório', 'consumível'], field: 'categoria' },
      filter2: { label: 'Raridade', options: ['comum', 'incomum', 'raro', 'muito raro', 'épico', 'lendário'], field: 'raridade' },
      filter3: { label: 'Tier', options: ['baixo', 'médio', 'alto'], field: 'tier_campanha' }
    },
    personagem: {
      filter1: { label: 'Raça', options: ['humano', 'elfo', 'anão', 'halfling', 'draconato', 'tiefling', 'meio-elfo', 'meio-orc'], field: 'raca' },
      filter2: { label: 'Classe', options: ['guerreiro', 'mago', 'clérigo', 'ladino', 'paladino', 'bárbaro', 'druida', 'ranger', 'bardo', 'feiticeiro', 'bruxo', 'monge'], field: 'classe' },
      filter3: { label: 'Nível', options: ['1-5', '6-10', '11-15', '16-20'], field: 'nivel' }
    },
    magia: {
      filter1: { label: 'Escola', options: ['abjuração', 'adivinhação', 'conjuração', 'encantamento', 'evocação', 'ilusão', 'necromancia', 'transmutação'], field: 'escola' },
      filter2: { label: 'Nível', options: ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], field: 'nivel' },
      filter3: { label: 'Classe', options: ['bardo', 'bruxo', 'clérigo', 'druida', 'feiticeiro', 'mago', 'paladino', 'ranger'], field: 'classe_usuario' }
    },
    cenario: {
      filter1: { label: 'Tipo', options: ['cidade', 'floresta', 'montanha', 'deserto', 'oceano', 'subterrâneo', 'planície', 'pântano'], field: 'tipo' },
      filter2: { label: 'Clima', options: ['tropical', 'temperado', 'árido', 'polar', 'mediterrâneo'], field: 'clima' },
      filter3: { label: 'Período', options: ['pré-história', 'antiguidade', 'medieval', 'renascença', 'era moderna', 'futurista'], field: 'periodo_temporal' }
    }
  };

  function updateDynamicFilters(categoria) {
    const config = FILTER_CONFIGS[categoria] || FILTER_CONFIGS.todos;
    
    // Atualiza Filter 1
    el.filterDynamic1.innerHTML = `<option value="">${config.filter1.label}</option>`;
    if (config.filter1.options && config.filter1.options.length > 0) {
      config.filter1.options.forEach(opt => {
        el.filterDynamic1.innerHTML += `<option value="${opt}">${opt.charAt(0).toUpperCase() + opt.slice(1)}</option>`;
      });
    }

    // Atualiza Filter 2
    el.filterDynamic2.innerHTML = `<option value="">${config.filter2.label}</option>`;
    if (config.filter2.options && config.filter2.options.length > 0) {
      config.filter2.options.forEach(opt => {
        el.filterDynamic2.innerHTML += `<option value="${opt}">${opt.charAt(0).toUpperCase() + opt.slice(1)}</option>`;
      });
    }

    // Atualiza Filter 3
    el.filterDynamic3.innerHTML = `<option value="">${config.filter3.label}</option>`;
    if (config.filter3.options && config.filter3.options.length > 0) {
      config.filter3.options.forEach(opt => {
        el.filterDynamic3.innerHTML += `<option value="${opt}">${opt.charAt(0).toUpperCase() + opt.slice(1)}</option>`;
      });
    }

    // Reseta valores dos filtros
    store.filters.dynamic1 = "";
    store.filters.dynamic2 = "";
    store.filters.dynamic3 = "";
  }

  /* ========== FILTRO CENTRAL ========== */
  function filterCreatures(customSearch = null) {
    const term = normalize(customSearch ?? store.filters.search);
    const config = FILTER_CONFIGS[store.filters.categoria] || FILTER_CONFIGS.todos;

    store.filtered = store.entities.filter((c) => {
      // Filtro de categoria
      if (
        store.filters.categoria &&
        store.filters.categoria !== 'todos' &&
        c.categoria !== store.filters.categoria
      )
        return false;

      // Filtro de busca textual
      if (
        term &&
        !normalize(`
        ${c.nome}
        ${c.tipo ?? ""}
        ${c.subtipo ?? ""}
        ${c.tamanho ?? ""}
        ${c.alinhamento ?? ""}
        ${c.classe_desafio ?? ""}
        ${c.categoria ?? ""}
        ${c.raridade ?? ""}
        ${c.escola ?? ""}
        ${c.raca ?? ""}
        ${c.classe ?? ""}
      `).includes(term)
      )
        return false;

      // Filtros dinâmicos
      if (store.filters.dynamic1) {
        if (store.filters.categoria === 'todos') {
          // Para "todos", filtro 1 é categoria
          if (store.filters.dynamic1 !== c.categoria) return false;
        } else if (config.filter1.field) {
          const fieldValue = normalize(c[config.filter1.field] ?? "");
          const filterValue = normalize(store.filters.dynamic1);
          
          if (fieldValue !== filterValue) return false;
        }
      }

      if (store.filters.dynamic2 && config.filter2.field) {
        const fieldValue = normalize(c[config.filter2.field] ?? "");
        const filterValue = normalize(store.filters.dynamic2);
        
        if (fieldValue !== filterValue) return false;
      }

      if (store.filters.dynamic3 && config.filter3.field) {
        const field = config.filter3.field;
        
        // Tratamento especial para filtros de range (CR, Nível)
        if (field === 'classe_desafio' || field === 'nivel') {
          const value = Number(c[field]);
          const range = store.filters.dynamic3;
          
          if (range === '1-5' && !(value >= 1 && value <= 5)) return false;
          if (range === '6-10' && !(value >= 6 && value <= 10)) return false;
          if (range === '11-15' && !(value >= 11 && value <= 15)) return false;
          if (range === '16+' && !(value >= 16)) return false;
          if (range === '16-20' && !(value >= 16 && value <= 20)) return false;
        } else {
          const fieldValue = normalize(c[field] ?? "");
          const filterValue = normalize(store.filters.dynamic3);
          
          if (fieldValue !== filterValue) return false;
        }
      }

      return true;
    });
  }

  /* ========== RENDER LISTA ========== */
  function renderList() {
    el.list.innerHTML = "";

    if (!store.filtered.length) {
      // Verifica se ainda está carregando dados da API
      if (store.entities.length === 0) {
        el.list.innerHTML = '<li class="empty">📡 Carregando dados da API...</li>';
      } else {
        el.list.innerHTML = '<li class="empty">Nenhuma entidade encontrada com os filtros aplicados</li>';
      }
      return;
    }

    store.filtered.forEach((c) => {
      const li = document.createElement("li");

      li.innerHTML = `
      <img src="${getImage(c)}" alt="${getName(c)}">
      <div class="info">
        <strong>${getName(c)}</strong>
        <span>${getType(c)} • CR ${getCR(c)}</span>
      </div>
    `;

      li.onclick = () => {
        store.view === "compare"
          ? setCompareSlot("b", c.uniqueId)
          : openProfile(c.uniqueId);
      };

      el.list.appendChild(li);
    });
  }

  /* ========== PERFIL ========== */
  function openProfile(uniqueId) {
    const c = store.entities.find((c) => c.uniqueId === uniqueId);
    if (!c) return;

    store.selected = c;
    store.view = "profile";

    // Renderiza baseado na categoria
    console.log(`📋 [DEBUG] Renderizando perfil da categoria: ${c.categoria}`);
    
    switch(c.categoria) {
      case 'criatura':
        renderCreatureProfile(c);
        break;
      case 'habilidade':
        renderAbilityProfile(c);
        break;
      case 'equipamento':
        renderEquipmentProfile(c);
        break;
      case 'personagem':
        renderCharacterProfile(c);
        break;
      case 'magia':
        renderSpellProfile(c);
        break;
      case 'cenario':
        renderScenarioProfile(c);
        break;
      default:
        console.warn(`⚠️ Categoria desconhecida: ${c.categoria}`);
        renderCreatureProfile(c); // Fallback
    }

    // ===== BOTÕES =====
    el.compareBtn.classList.toggle("active", store.compare.a === c.uniqueId);
    el.setBaseBtn.classList.toggle("active", store.base === c.uniqueId);

    updateView();
  }

  /* ========== RENDERIZAÇÃO: CRIATURA ========== */
  function renderCreatureProfile(c) {
    el.profileView.innerHTML = `
      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>
        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar criatura">⚖ Comparar</button>
        </div>
      </div>

      <div class="creature-cover">
        <img src="${c.imagem_valor || 'https://via.placeholder.com/400x200'}">
        <div class="cover-overlay">
          <h3>${c.nome}</h3>
          <span>${c.tipo}${c.subtipo ? ' • ' + c.subtipo : ''}</span>
          <span class="cr-badge">CR ${c.classe_desafio || '0'}</span>
        </div>
      </div>

      <div class="info-grid">
        <div><strong>Tamanho</strong><span>${c.tamanho || '—'}</span></div>
        <div><strong>Alinhamento</strong><span>${c.alinhamento || '—'}</span></div>
        <div><strong>Categoria de Perigo</strong><span>${c.categoria_perigo || '—'}</span></div>
      </div>

      <div class="block">
        <h4>⚔️ Características Físicas</h4>
        <div class="detail-row"><strong>Velocidade:</strong> ${c.velocidade || '—'}</div>
        <div class="detail-row"><strong>Peso/Altura:</strong> ${c.peso_altura || '—'}</div>
        <div class="detail-row"><strong>Pontos de Vida:</strong> ${c.pontos_vida || '—'}</div>
        <div class="detail-row"><strong>Classe de Armadura:</strong> ${c.classe_armadura || '—'}</div>
        <div class="detail-row"><strong>Aparência:</strong> ${c.aparencia || '—'}</div>
        <div class="detail-row"><strong>Presença Ambiental:</strong> ${c.presenca_ambiental || '—'}</div>
        <div class="detail-row"><strong>Localização Preferida:</strong> ${c.localizacao_preferida || '—'}</div>
      </div>

      <div class="block">
        <h4>📊 Atributos</h4>
        <div class="stats-grid">
          <div><strong>FOR</strong><span>${c.for || 10}</span></div>
          <div><strong>DES</strong><span>${c.des || 10}</span></div>
          <div><strong>CON</strong><span>${c.con || 10}</span></div>
          <div><strong>INT</strong><span>${c.int || 10}</span></div>
          <div><strong>SAB</strong><span>${c.sab || 10}</span></div>
          <div><strong>CAR</strong><span>${c.car || 10}</span></div>
        </div>
      </div>

      <div class="block">
        <h4>🔍 Mecânicas Gerais</h4>
        <div class="detail-row"><strong>Iniciativa:</strong> ${c.iniciativa || '—'}</div>
        <div class="detail-row"><strong>Sentidos:</strong> ${c.sentidos || '—'}</div>
        <div class="detail-row"><strong>Percepção Passiva:</strong> ${c.percepcao_passiva || '—'}</div>
        <div class="detail-row"><strong>Idiomas:</strong> ${c.idiomas || '—'}</div>
        <div class="detail-row"><strong>Comunicação:</strong> ${c.forma_comunicacao || '—'}</div>
      </div>

      <div class="block">
        <h4>🛡️ Resistências e Perícias</h4>
        <div class="detail-row"><strong>Resistências:</strong> ${c.resistencias || '—'}</div>
        <div class="detail-row"><strong>Imunidades:</strong> ${c.imunidades || '—'}</div>
        <div class="detail-row"><strong>Vulnerabilidades:</strong> ${c.vulnerabilidades || '—'}</div>
        <div class="detail-row"><strong>Testes de Resistência:</strong> ${c.testes_resistencia || '—'}</div>
        <div class="detail-row"><strong>Perícias:</strong> ${c.pericias || '—'}</div>
      </div>

      <div class="block">
        <h4>🎯 Habilidades e Ações</h4>
        ${c.ataques_comuns ? `<div class="detail-row"><strong>Ataques Comuns:</strong> ${c.ataques_comuns}</div>` : ''}
        ${c.acoes_especiais ? `<div class="detail-row"><strong>Ações Especiais:</strong> ${c.acoes_especiais}</div>` : ''}
        ${c.acoes_lendarias ? `<div class="detail-row"><strong>Ações Lendárias:</strong> ${c.acoes_lendarias}</div>` : ''}
      </div>

      <div class="block">
        <h4>📖 Comportamento</h4>
        <div class="detail-row"><strong>Origem:</strong> ${c.origem || '—'}</div>
        <div class="detail-row"><strong>Motivações:</strong> ${c.motivacoes || '—'}</div>
        <div class="detail-row"><strong>Hábito Social:</strong> ${c.habito_social || '—'}</div>
        <div class="detail-row"><strong>Impacto no Mundo:</strong> ${c.impacto_mundo || '—'}</div>
      </div>

      <div class="block">
        <h4>💎 Recompensas</h4>
        <div class="detail-row"><strong>Tesouro:</strong> ${c.tesouro || '—'}</div>
        <div class="detail-row"><strong>Conhecimento:</strong> ${c.conhecimento_obtido || '—'}</div>
        <div class="detail-row"><strong>Benefícios Temporários:</strong> ${c.beneficios_temporarios || '—'}</div>
      </div>

      <div class="block">
        <h4>📝 Notas Finais</h4>
        <div class="detail-row"><strong>Observações:</strong> ${c.notas_opcionais || '—'}</div>
        <div class="detail-row"><strong>Evolução:</strong> ${c.evolucao || '—'}</div>
        <div class="detail-row"><strong>Impacto Ambiental:</strong> ${c.impacto_ambiente || '—'}</div>
      </div>
    `;
    
    // Reanexa eventos dos botões
    document.getElementById('backBtn').onclick = () => { store.view = "list"; updateView(); };
    document.getElementById('setBaseBtn').onclick = toggleBase;
    document.getElementById('compareBtn').onclick = openCompareFromProfile;
  }

  /* ========== RENDERIZAÇÃO: EQUIPAMENTO ========== */
  function renderEquipmentProfile(c) {
    el.profileView.innerHTML = `
      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>
        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar equipamento">⚖ Comparar</button>
        </div>
      </div>

      <div class="creature-cover">
        <img src="${c.imagem_valor || 'https://via.placeholder.com/400x200'}">
        <div class="cover-overlay">
          <h3>${c.nome}</h3>
          <span>${c.categoria || 'Equipamento'} • ${c.raridade || 'Comum'}</span>
          <span class="cr-badge">Tier ${c.tier_campanha || '—'}</span>
        </div>
      </div>

      <div class="info-grid">
        <div><strong>Tipo de Uso</strong><span>${c.tipo_uso || '—'}</span></div>
        <div><strong>Classe Necessária</strong><span>${c.classe_necessaria || '—'}</span></div>
        <div><strong>Nível Recomendado</strong><span>${c.nivel_recomendado || '—'}</span></div>
      </div>

      <div class="block">
        <h4>📋 Requisitos e Atributos</h4>
        <div class="detail-row"><strong>Requisitos:</strong> ${c.requisitos || '—'}</div>
        <div class="detail-row"><strong>Bônus:</strong> ${c.bonus || '—'}</div>
        <div class="detail-row"><strong>Condição do Bônus:</strong> ${c.condicao_bonus || '—'}</div>
        <div class="detail-row"><strong>Limite do Bônus:</strong> ${c.limite_bonus || '—'}</div>
        <div class="detail-row"><strong>Peso:</strong> ${c.peso || '—'} kg</div>
      </div>

      <div class="block">
        <h4>🔧 Estado do Item</h4>
        <div class="detail-row"><strong>Estado:</strong> ${c.estado_item || '—'}</div>
        <div class="detail-row"><strong>Durabilidade:</strong> ${c.durabilidade_atual || '—'} / ${c.durabilidade_max || '—'}</div>
        <div class="detail-row"><strong>Consequência de Quebra:</strong> ${c.consequencia_quebra || '—'}</div>
      </div>

      <div class="block">
        <h4>✨ Habilidades</h4>
        <div class="detail-row"><strong>Habilidades Passivas:</strong> ${c.habilidades_passivas || '—'}</div>
        <div class="detail-row"><strong>Habilidades Ativas:</strong> ${c.habilidades_ativas || '—'}</div>
        <div class="detail-row"><strong>Custo de Ativação:</strong> ${c.custo_ativacao || '—'}</div>
        <div class="detail-row"><strong>Recarga:</strong> ${c.recarga || '—'}</div>
        <div class="detail-row"><strong>Ação de Combate:</strong> ${c.acao_combate || '—'}</div>
        <div class="detail-row"><strong>Afinidade Elemental:</strong> ${c.afinidade_elemental || '—'}</div>
        <div class="detail-row"><strong>Encantamentos:</strong> ${c.encantamentos || '—'}</div>
      </div>

      <div class="block">
        <h4>⚠️ Riscos e Custos</h4>
        <div class="detail-row"><strong>Efeitos Colaterais:</strong> ${c.efeitos_colaterais || '—'}</div>
        <div class="detail-row"><strong>Atenção Indesejada:</strong> ${c.atencao_indesejada || '—'}</div>
        <div class="detail-row"><strong>Preço Narrativo:</strong> ${c.preco_narrativo || '—'}</div>
      </div>

      <div class="block">
        <h4>🤝 Vínculo com o Portador</h4>
        <div class="detail-row"><strong>Escolha do Portador:</strong> ${c.escolha_portador || '—'}</div>
        <div class="detail-row"><strong>Reação Emocional:</strong> ${c.reacao_emocional || '—'}</div>
        <div class="detail-row"><strong>Progressão:</strong> ${c.progressao || '—'}</div>
      </div>

      <div class="block">
        <h4>📜 História e Origem</h4>
        <div class="detail-row"><strong>História:</strong> ${c.historia || '—'}</div>
        <div class="detail-row"><strong>Local de Origem:</strong> ${c.local_origem || '—'}</div>
        <div class="detail-row"><strong>Curiosidades:</strong> ${c.curiosidades || '—'}</div>
        <div class="detail-row"><strong>Conexões:</strong> ${c.conexoes || '—'}</div>
      </div>

      <div class="block">
        <h4>💰 Economia e Evolução</h4>
        <div class="detail-row"><strong>Preço:</strong> ${c.preco || '—'} PO</div>
        <div class="detail-row"><strong>Restrição de Uso:</strong> ${c.restricao_uso || '—'}</div>
        <div class="detail-row"><strong>Evoluções:</strong> ${c.evolucoes || '—'}</div>
      </div>
    `;
    
    document.getElementById('backBtn').onclick = () => { store.view = "list"; updateView(); };
    document.getElementById('setBaseBtn').onclick = toggleBase;
    document.getElementById('compareBtn').onclick = openCompareFromProfile;
  }

  /* ========== RENDERIZAÇÃO: PERSONAGEM ========== */
  function renderCharacterProfile(c) {
    el.profileView.innerHTML = `
      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>
        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar personagem">⚖ Comparar</button>
        </div>
      </div>

      <div class="creature-cover">
        <img src="${c.imagem_valor || 'https://via.placeholder.com/400x200'}">
        <div class="cover-overlay">
          <h3>${c.nome}</h3>
          <span>${c.raca || '—'} • ${c.classe || '—'}${c.subclasse ? ' (' + c.subclasse + ')' : ''}</span>
          <span class="cr-badge">Nível ${c.nivel || '1'}</span>
        </div>
      </div>

      <div class="info-grid">
        <div><strong>Alinhamento</strong><span>${c.alinhamento || '—'}</span></div>
        <div><strong>Idade</strong><span>${c.idade || '—'}</span></div>
        <div><strong>Gênero</strong><span>${c.genero || '—'}</span></div>
      </div>

      <div class="block">
        <h4>🎭 Identificação</h4>
        <div class="detail-row"><strong>Origem Cultural:</strong> ${c.origem_cultural || '—'}</div>
        <div class="detail-row"><strong>Título/Reputação:</strong> ${c.titulo_reputacao || '—'}</div>
        <div class="detail-row"><strong>Altura/Peso:</strong> ${c.altura || '—'} / ${c.peso || '—'}</div>
        <div class="detail-row"><strong>Aparência:</strong> ${c.aparencia || '—'}</div>
        <div class="detail-row"><strong>Experiência:</strong> ${c.experiencia || '—'}</div>
        <div class="detail-row"><strong>Atributo Principal:</strong> ${c.atributo_principal || '—'}</div>
        <div class="detail-row"><strong>Bônus de Proficiência:</strong> +${c.bonus_proficiencia || '2'}</div>
      </div>

      <div class="block">
        <h4>📊 Atributos</h4>
        <div class="stats-grid">
          <div><strong>FOR</strong><span>${c.forca || 10}</span></div>
          <div><strong>DES</strong><span>${c.destreza || 10}</span></div>
          <div><strong>CON</strong><span>${c.constituicao || 10}</span></div>
          <div><strong>INT</strong><span>${c.inteligencia || 10}</span></div>
          <div><strong>SAB</strong><span>${c.sabedoria || 10}</span></div>
          <div><strong>CAR</strong><span>${c.carisma || 10}</span></div>
        </div>
      </div>

      <div class="block">
        <h4>❤️ Combate</h4>
        <div class="detail-row"><strong>Pontos de Vida:</strong> ${c.pontos_vida_atual || '—'} / ${c.pontos_vida_max || '—'}</div>
        <div class="detail-row"><strong>Classe de Armadura:</strong> ${c.classe_armadura || '—'}</div>
        <div class="detail-row"><strong>Iniciativa:</strong> ${c.iniciativa || '—'}</div>
        <div class="detail-row"><strong>Velocidade:</strong> ${c.velocidade || '—'}</div>
        <div class="detail-row"><strong>Condições Atuais:</strong> ${c.condicoes_atuais || '—'}</div>
      </div>

      <div class="block">
        <h4>✨ Habilidades e Magias</h4>
        <div class="detail-row"><strong>Habilidades Passivas:</strong> ${c.habilidades_passivas || '—'}</div>
        <div class="detail-row"><strong>Habilidades Ativas:</strong> ${c.habilidades_ativas || '—'}</div>
        <div class="detail-row"><strong>Magias Conhecidas:</strong> ${c.magias_conhecidas || '—'}</div>
        <div class="detail-row"><strong>Magias Preparadas:</strong> ${c.magias_preparadas || '—'}</div>
        <div class="detail-row"><strong>Slots de Magia:</strong> ${c.slots_magia || '—'}</div>
        <div class="detail-row"><strong>Atributo Conjurador:</strong> ${c.atributo_conjurador || '—'}</div>
        <div class="detail-row"><strong>CD de Magia:</strong> ${c.cd_magia || '—'}</div>
        <div class="detail-row"><strong>Habilidade Assinatura:</strong> ${c.habilidade_assinatura || '—'}</div>
        <div class="detail-row"><strong>Talentos/Proficiências:</strong> ${c.talentos_proficiências || '—'}</div>
      </div>

      <div class="block">
        <h4>🎒 Inventário</h4>
        <div class="detail-row"><strong>Equipamentos Básicos:</strong> ${c.equipamentos_basicos || '—'}</div>
        <div class="detail-row"><strong>Itens Utilizáveis:</strong> ${c.itens_utilizaveis || '—'}</div>
        <div class="detail-row"><strong>Itens-Chave:</strong> ${c.itens_chave || '—'}</div>
        <div class="detail-row"><strong>Itens Amaldiçoados:</strong> ${c.itens_maldicao || '—'}</div>
        <div class="detail-row"><strong>Moedas:</strong> ${c.moedas || '—'}</div>
        <div class="detail-row"><strong>Peso/Carga:</strong> ${c.peso_carga || '—'}</div>
      </div>

      <div class="block">
        <h4>⚔️ Ações de Combate</h4>
        <div class="detail-row"><strong>Ação Principal:</strong> ${c.acao_principal || '—'}</div>
        <div class="detail-row"><strong>Ação Bônus:</strong> ${c.acao_bonus || '—'}</div>
        <div class="detail-row"><strong>Reação:</strong> ${c.reacao || '—'}</div>
        <div class="detail-row"><strong>Ataques/Magias:</strong> ${c.ataques_magias || '—'}</div>
        <div class="detail-row"><strong>Tipos de Dano:</strong> ${c.tipos_dano || '—'}</div>
        <div class="detail-row"><strong>Resistências:</strong> ${c.resistencias || '—'}</div>
        <div class="detail-row"><strong>Fraquezas:</strong> ${c.fraquezas || '—'}</div>
      </div>

      <div class="block">
        <h4>🎭 Personalidade</h4>
        <div class="detail-row"><strong>Motivações:</strong> ${c.motivacoes || '—'}</div>
        <div class="detail-row"><strong>Objetivo Curto Prazo:</strong> ${c.objetivo_curto || '—'}</div>
        <div class="detail-row"><strong>Objetivo Longo Prazo:</strong> ${c.objetivo_longo || '—'}</div>
        <div class="detail-row"><strong>Linha Moral:</strong> ${c.linha_moral || '—'}</div>
        <div class="detail-row"><strong>Medos/Fraquezas:</strong> ${c.medos_fraquezas || '—'}</div>
        <div class="detail-row"><strong>Traços:</strong> ${c.traços_personalidade || '—'}</div>
        <div class="detail-row"><strong>Ideais:</strong> ${c.ideais || '—'}</div>
        <div class="detail-row"><strong>Vínculos:</strong> ${c.vinculos || '—'}</div>
        <div class="detail-row"><strong>Defeitos:</strong> ${c.defeitos || '—'}</div>
      </div>

      <div class="block">
        <h4>📜 História</h4>
        <div class="detail-row"><strong>Background:</strong> ${c.background || '—'}</div>
        <div class="detail-row"><strong>Eventos Marcantes:</strong> ${c.eventos_marcantes || '—'}</div>
        <div class="detail-row"><strong>Conexões:</strong> ${c.conexoes || '—'}</div>
        <div class="detail-row"><strong>Segredos:</strong> ${c.segredos || '—'}</div>
        <div class="detail-row"><strong>Frases de Efeito:</strong> ${c.frases_efeito || '—'}</div>
      </div>
    `;
    
    document.getElementById('backBtn').onclick = () => { store.view = "list"; updateView(); };
    document.getElementById('setBaseBtn').onclick = toggleBase;
    document.getElementById('compareBtn').onclick = openCompareFromProfile;
  }

  /* ========== RENDERIZAÇÃO: MAGIA ========== */
  function renderSpellProfile(c) {
    el.profileView.innerHTML = `
      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>
        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar magia">⚖ Comparar</button>
        </div>
      </div>

      <div class="creature-cover">
        <img src="${c.imagem_valor || 'https://via.placeholder.com/400x200'}">
        <div class="cover-overlay">
          <h3>${c.nome}</h3>
          <span>${c.escola || 'Escola Desconhecida'}</span>
          <span class="cr-badge">Nível ${c.nivel || '0'}</span>
        </div>
      </div>

      <div class="info-grid">
        <div><strong>Classe</strong><span>${c.classe_usuario || '—'}</span></div>
        <div><strong>Origem</strong><span>${c.origem_magia || '—'}</span></div>
        <div><strong>Escala</strong><span>${c.escala_magia || '—'}</span></div>
      </div>

      <div class="block">
        <h4>🔮 Conjuração</h4>
        <div class="detail-row"><strong>Ação de Conjuração:</strong> ${c.acao_conjuracao || '—'}</div>
        <div class="detail-row"><strong>Custo:</strong> ${c.custo_conjuracao || '—'}</div>
        <div class="detail-row"><strong>Ritual:</strong> ${c.ritual ? 'Sim' : 'Não'}</div>
      </div>

      <div class="block">
        <h4>📦 Componentes</h4>
        <div class="detail-row"><strong>Verbal:</strong> ${c.verbal ? 'Sim' : 'Não'}</div>
        <div class="detail-row"><strong>Somático:</strong> ${c.somatico ? 'Sim' : 'Não'}</div>
        <div class="detail-row"><strong>Material:</strong> ${c.material || 'Não'}</div>
      </div>

      <div class="block">
        <h4>✨ Efeitos</h4>
        <div class="detail-row"><strong>Alvo:</strong> ${c.alvo || '—'}</div>
        <div class="detail-row"><strong>Área de Efeito:</strong> ${c.area_efeito || '—'}</div>
        <div class="detail-row"><strong>Duração:</strong> ${c.duracao || '—'}</div>
        <div class="detail-row"><strong>Tipo de Efeito:</strong> ${c.tipo_efeito || '—'}</div>
        <div class="detail-row"><strong>Efeito Principal:</strong> ${c.efeito_principal || '—'}</div>
      </div>

      <div class="block">
        <h4>🛡️ Resistências e Limites</h4>
        <div class="detail-row"><strong>Resistência:</strong> ${c.resistencia || '—'}</div>
        <div class="detail-row"><strong>Limites de Uso:</strong> ${c.limites_uso || '—'}</div>
        <div class="detail-row"><strong>Interrupções:</strong> ${c.interrupcoes || '—'}</div>
      </div>

      <div class="block">
        <h4>⚠️ Riscos e Consequências</h4>
        <div class="detail-row"><strong>Falha Crítica:</strong> ${c.falha_critica || '—'}</div>
        <div class="detail-row"><strong>Custo Narrativo:</strong> ${c.custo_narrativo || '—'}</div>
        <div class="detail-row"><strong>Rastro Mágico:</strong> ${c.rastro_magico || '—'}</div>
      </div>

      <div class="block">
        <h4>📈 Evolução e Vínculo</h4>
        <div class="detail-row"><strong>Aprimoramento:</strong> ${c.aprimoramento || '—'}</div>
        <div class="detail-row"><strong>Vínculo:</strong> ${c.vinculo || '—'}</div>
        <div class="detail-row"><strong>Variações Regionais:</strong> ${c.variacoes_regionais || '—'}</div>
      </div>
    `;
    
    document.getElementById('backBtn').onclick = () => { store.view = "list"; updateView(); };
    document.getElementById('setBaseBtn').onclick = toggleBase;
    document.getElementById('compareBtn').onclick = openCompareFromProfile;
  }

  /* ========== RENDERIZAÇÃO: HABILIDADE ========== */
  function renderAbilityProfile(c) {
    el.profileView.innerHTML = `
      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>
        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar">⚖ Comparar</button>
        </div>
      </div>

      <div class="creature-cover">
        <img src="${getImage(c)}">
        <div class="cover-overlay">
          <h3>${getName(c)}</h3>
          <span>${c.tipo || 'Habilidade'}</span>
          <span class="cr-badge">${c.classe_desafio || 'BÁSICO'}</span>
        </div>
      </div>

      <div class="info-grid">
        <div><strong>Tipo</strong><span>${c.tipo || '-'}</span></div>
        <div><strong>Categoria</strong><span>${c.subtipo || '-'}</span></div>
        <div><strong>Nível</strong><span>${c.classe_desafio || '-'}</span></div>
      </div>

      <div class="block">
        <h4>⚡ Descrição da Habilidade</h4>
        <div class="detail-row"><strong>Aparência/Efeito Visual:</strong> <span>${c.aparencia || '-'}</span></div>
        <div class="detail-row"><strong>Presença/Manifestação:</strong> <span>${c.presenca_ambiental || '-'}</span></div>
      </div>

      <div class="block">
        <h4>🎯 Mecânicas de Uso</h4>
        <div class="detail-row"><strong>Velocidade de Ativação:</strong> <span>${c.velocidade || '-'}</span></div>
        <div class="detail-row"><strong>Alcance/Área:</strong> <span>${c.tamanho || '-'}</span></div>
        <div class="detail-row"><strong>Sentidos Necessários:</strong> <span>${c.sentidos || '-'}</span></div>
        <div class="detail-row"><strong>Percepção Passiva:</strong> <span>${c.percepcao_passiva || '-'}</span></div>
      </div>

      <div class="block">
        <h4>📊 Requisitos de Atributos</h4>
        <div class="stats-grid">
          ${c.for ? `<div><strong>FOR</strong><span>${c.for}</span></div>` : ''}
          ${c.des ? `<div><strong>DES</strong><span>${c.des}</span></div>` : ''}
          ${c.con ? `<div><strong>CON</strong><span>${c.con}</span></div>` : ''}
          ${c.int ? `<div><strong>INT</strong><span>${c.int}</span></div>` : ''}
          ${c.sab ? `<div><strong>SAB</strong><span>${c.sab}</span></div>` : ''}
          ${c.car ? `<div><strong>CAR</strong><span>${c.car}</span></div>` : ''}
        </div>
      </div>

      <div class="block">
        <h4>🛡️ Efeitos e Modificadores</h4>
        <div class="detail-row"><strong>Resistências Concedidas:</strong> <span>${c.resistencias || '-'}</span></div>
        <div class="detail-row"><strong>Imunidades Concedidas:</strong> <span>${c.imunidades || '-'}</span></div>
        <div class="detail-row"><strong>Vulnerabilidades:</strong> <span>${c.vulnerabilidades || '-'}</span></div>
        <div class="detail-row"><strong>Bônus em Testes:</strong> <span>${c.testes_resistencia || '-'}</span></div>
        <div class="detail-row"><strong>Perícias Afetadas:</strong> <span>${c.pericias || '-'}</span></div>
      </div>

      <div class="block">
        <h4>🎭 Contexto e Origem</h4>
        <div class="detail-row"><strong>Origem:</strong> <span>${c.origem || '-'}</span></div>
        <div class="detail-row"><strong>Motivação/Propósito:</strong> <span>${c.motivacoes || '-'}</span></div>
        <div class="detail-row"><strong>Uso Social:</strong> <span>${c.habito_social || '-'}</span></div>
        <div class="detail-row"><strong>Impacto no Mundo:</strong> <span>${c.impacto_mundo || '-'}</span></div>
      </div>

      <div class="block">
        <h4>⚔️ Ações e Aplicações</h4>
        <div class="detail-row"><strong>Uso em Combate:</strong> <span>${c.ataques_comuns || '-'}</span></div>
        <div class="detail-row"><strong>Aplicações Especiais:</strong> <span>${c.acoes_especiais || '-'}</span></div>
        <div class="detail-row"><strong>Versão Lendária:</strong> <span>${c.acoes_lendarias || '-'}</span></div>
      </div>

      <div class="block compact-hide">
        <h4>💎 Benefícios e Conhecimento</h4>
        <div class="detail-row"><strong>Recompensa por Aprender:</strong> <span>${c.tesouro || '-'}</span></div>
        <div class="detail-row"><strong>Conhecimento Obtido:</strong> <span>${c.conhecimento_obtido || '-'}</span></div>
        <div class="detail-row"><strong>Benefícios Temporários:</strong> <span>${c.beneficios_temporarios || '-'}</span></div>
      </div>

      <div class="block compact-hide">
        <h4>📝 Notas</h4>
        <div class="detail-row"><strong>Observações:</strong> <span>${c.notas_opcionais || '-'}</span></div>
        <div class="detail-row"><strong>Evolução da Habilidade:</strong> <span>${c.evolucao || '-'}</span></div>
        <div class="detail-row"><strong>Impacto Ambiental:</strong> <span>${c.impacto_ambiente || '-'}</span></div>
      </div>
    `;

    // Event handlers dos botões
    document.getElementById('backBtn').onclick = () => {
      store.view = 'list';
      updateView();
    };
    
    document.getElementById('setBaseBtn').onclick = toggleBase;
    document.getElementById('compareBtn').onclick = openCompareFromProfile;
  }

  /* ========== RENDERIZAÇÃO: CENÁRIO ========== */
  function renderScenarioProfile(c) {
    el.profileView.innerHTML = `
      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>
        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar cenário">⚖ Comparar</button>
        </div>
      </div>

      <div class="creature-cover">
        <img src="${c.imagem_valor || 'https://via.placeholder.com/400x200'}">
        <div class="cover-overlay">
          <h3>${c.nome}</h3>
          <span>${c.tipo || 'Cenário'} • ${c.ambientacao || '—'}</span>
          <span class="cr-badge">${c.periodo_temporal || '—'}</span>
        </div>
      </div>

      <div class="block">
        <h4>🗺️ Geografia e Ambiente</h4>
        <div class="detail-row"><strong>Descrição Física:</strong> ${c.descricao_fisica || '—'}</div>
        <div class="detail-row"><strong>Clima:</strong> ${c.clima || '—'}</div>
        <div class="detail-row"><strong>Recursos Naturais:</strong> ${c.recursos_naturais || '—'}</div>
        <div class="detail-row"><strong>Locais Importantes:</strong> ${c.locais_importantes || '—'}</div>
      </div>

      <div class="block">
        <h4>👥 População e Cultura</h4>
        <div class="detail-row"><strong>Raças/Espécies:</strong> ${c.racas_especies || '—'}</div>
        <div class="detail-row"><strong>Sociedade:</strong> ${c.sociedade || '—'}</div>
        <div class="detail-row"><strong>Crenças/Religião:</strong> ${c.crencas_religiao || '—'}</div>
        <div class="detail-row"><strong>Línguas e Costumes:</strong> ${c.linguas_costumes || '—'}</div>
      </div>

      <div class="block">
        <h4>📜 História e Política</h4>
        <div class="detail-row"><strong>Eventos Importantes:</strong> ${c.eventos_importantes || '—'}</div>
        <div class="detail-row"><strong>Conflitos Atuais:</strong> ${c.conflitos_atuais || '—'}</div>
        <div class="detail-row"><strong>Líderes/Personagens:</strong> ${c.lideres_personagens || '—'}</div>
        <div class="detail-row"><strong>Alianças/Inimizades:</strong> ${c.aliancas_inimizades || '—'}</div>
      </div>

      <div class="block">
        <h4>🔬 Magia e Tecnologia</h4>
        <div class="detail-row"><strong>Nível Tecnológico:</strong> ${c.nivel_tecnologico || '—'}</div>
        <div class="detail-row"><strong>Presença de Magia:</strong> ${c.presenca_magia || '—'}</div>
        <div class="detail-row"><strong>Instituições Mágicas/Científicas:</strong> ${c.instituicoes_magicas_cientificas || '—'}</div>
      </div>

      <div class="block">
        <h4>⚔️ Ameaças e Desafios</h4>
        <div class="detail-row"><strong>Inimigos Comuns:</strong> ${c.inimigos_comuns || '—'}</div>
        <div class="detail-row"><strong>Perigos Naturais:</strong> ${c.perigos_naturais || '—'}</div>
        <div class="detail-row"><strong>Conflitos Internos:</strong> ${c.conflitos_internos || '—'}</div>
        <div class="detail-row"><strong>Mistérios/Segredos:</strong> ${c.misterios_segredos || '—'}</div>
      </div>

      <div class="block">
        <h4>🎲 Exploração e Interação</h4>
        <div class="detail-row"><strong>Locais para Aventuras:</strong> ${c.locais_aventuras || '—'}</div>
        <div class="detail-row"><strong>NPCs Importantes:</strong> ${c.npcs_importantes || '—'}</div>
        <div class="detail-row"><strong>Recursos para Jogadores:</strong> ${c.recursos_jogadores || '—'}</div>
        <div class="detail-row"><strong>Recompensas/Tesouros:</strong> ${c.recompensas_tesouros || '—'}</div>
      </div>
    `;
    
    document.getElementById('backBtn').onclick = () => { store.view = "list"; updateView(); };
    document.getElementById('setBaseBtn').onclick = toggleBase;
    document.getElementById('compareBtn').onclick = openCompareFromProfile;
  }

  /* ========== COMPARAÇÃO ========== */
  function openCompareFromProfile() {
    if (!store.selected) return;
    store.compare.a = store.selected.uniqueId;
    store.compare.b = null;
    store.view = "compare";
    filterCreatures();
    renderList();
    renderCompareSlots();
    updateView();
  }

  function setCompareSlot(slot, id) {
    store.compare[slot] = id;
    store.compareSearch = "";
    renderCompareSlots();

    // Se ambos os slots foram preenchidos, mostrar comparação
    if (store.compare.a && store.compare.b) {
      updateView();
    }
  }

  function renderCompareSlots() {
    const a = store.entities.find((c) => c.uniqueId === store.compare.a);
    const b = store.entities.find((c) => c.uniqueId === store.compare.b);

    if (!a || !b) return;

    document.getElementById("compareImgA").src = getImage(a);
    document.getElementById("compareImgB").src = getImage(b);

    let rows = [];

    // Verifica se são da mesma categoria
    if (a.categoria !== b.categoria) {
      rows = [
        ["Nome", getName(a), getName(b)],
        ["Categoria", a.categoria.charAt(0).toUpperCase() + a.categoria.slice(1), b.categoria.charAt(0).toUpperCase() + b.categoria.slice(1)],
        ["⚠️ Aviso", "Categorias diferentes", "Categorias diferentes"]
      ];
    } else {
      // Comparação específica por categoria
      switch(a.categoria) {
        case 'criatura':
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Tipo", getType(a), getType(b)],
            ["CR", getCR(a), getCR(b)],
            ["Tamanho", getSize(a), getSize(b)],
            ["Alinhamento", getAlign(a), getAlign(b)],
            ["Pontos de Vida", a.pontos_vida || '—', b.pontos_vida || '—'],
            ["Classe de Armadura", a.classe_armadura || '—', b.classe_armadura || '—'],
            ["Atributos", 
              `FOR:${a.for} DES:${a.des} CON:${a.con} INT:${a.int} SAB:${a.sab} CAR:${a.car}`,
              `FOR:${b.for} DES:${b.des} CON:${b.con} INT:${b.int} SAB:${b.sab} CAR:${b.car}`
            ],
            ["Velocidade", a.velocidade || '—', b.velocidade || '—'],
            ["Percepção", a.percepcao_passiva || '—', b.percepcao_passiva || '—']
          ];
          break;

        case 'habilidade':
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Tipo", a.tipo || '—', b.tipo || '—'],
            ["Categoria", a.subtipo || '—', b.subtipo || '—'],
            ["Nível", a.classe_desafio || '—', b.classe_desafio || '—'],
            ["Alcance/Área", a.tamanho || '—', b.tamanho || '—'],
            ["Ativação", a.velocidade || '—', b.velocidade || '—'],
            ["Requisitos", 
              `FOR:${a.for||'-'} DES:${a.des||'-'} CON:${a.con||'-'} INT:${a.int||'-'} SAB:${a.sab||'-'} CAR:${a.car||'-'}`,
              `FOR:${b.for||'-'} DES:${b.des||'-'} CON:${b.con||'-'} INT:${b.int||'-'} SAB:${b.sab||'-'} CAR:${b.car||'-'}`
            ],
            ["Resistências", a.resistencias || '—', b.resistencias || '—'],
            ["Bônus em Testes", a.testes_resistencia || '—', b.testes_resistencia || '—'],
            ["Origem", a.origem || '—', b.origem || '—']
          ];
          break;

        case 'equipamento':
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Categoria", a.categoria || '—', b.categoria || '—'],
            ["Raridade", a.raridade || '—', b.raridade || '—'],
            ["Tier", a.tier_campanha || '—', b.tier_campanha || '—'],
            ["Tipo de Uso", a.tipo_uso || '—', b.tipo_uso || '—'],
            ["Nível Rec.", a.nivel_recomendado || '—', b.nivel_recomendado || '—'],
            ["Peso", (a.peso || '—') + ' kg', (b.peso || '—') + ' kg'],
            ["Bônus", a.bonus || '—', b.bonus || '—']
          ];
          break;

        case 'personagem':
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Raça", a.raca || '—', b.raca || '—'],
            ["Classe", a.classe || '—', b.classe || '—'],
            ["Nível", a.nivel || '—', b.nivel || '—'],
            ["Alinhamento", getAlign(a), getAlign(b)],
            ["Atributos",
              `FOR:${a.forca} DES:${a.destreza} CON:${a.constituicao} INT:${a.inteligencia} SAB:${a.sabedoria} CAR:${a.carisma}`,
              `FOR:${b.forca} DES:${b.destreza} CON:${b.constituicao} INT:${b.inteligencia} SAB:${b.sabedoria} CAR:${b.carisma}`
            ],
            ["PV", `${a.pontos_vida_atual}/${a.pontos_vida_max}`, `${b.pontos_vida_atual}/${b.pontos_vida_max}`],
            ["CA", a.classe_armadura || '—', b.classe_armadura || '—']
          ];
          break;

        case 'magia':
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Escola", a.escola || '—', b.escola || '—'],
            ["Nível", a.nivel || '—', b.nivel || '—'],
            ["Ação", a.acao_conjuracao || '—', b.acao_conjuracao || '—'],
            ["Duração", a.duracao || '—', b.duracao || '—'],
            ["Alvo", a.alvo || '—', b.alvo || '—'],
            ["Componentes", 
              `${a.verbal ? 'V' : ''}${a.somatico ? 'S' : ''}${a.material ? 'M' : ''}`,
              `${b.verbal ? 'V' : ''}${b.somatico ? 'S' : ''}${b.material ? 'M' : ''}`
            ],
            ["Ritual", a.ritual ? 'Sim' : 'Não', b.ritual ? 'Sim' : 'Não']
          ];
          break;

        case 'cenario':
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Tipo", a.tipo || '—', b.tipo || '—'],
            ["Ambientação", a.ambientacao || '—', b.ambientacao || '—'],
            ["Clima", a.clima || '—', b.clima || '—'],
            ["Período", a.periodo_temporal || '—', b.periodo_temporal || '—'],
            ["Nível Tec.", a.nivel_tecnologico || '—', b.nivel_tecnologico || '—'],
            ["Magia", a.presenca_magia || '—', b.presenca_magia || '—']
          ];
          break;

        default:
          rows = [
            ["Nome", getName(a), getName(b)],
            ["Tipo", getType(a), getType(b)]
          ];
      }
    }

    const table = document.getElementById("compareTable");
    table.innerHTML = "";

    rows.forEach((r) => {
      table.innerHTML += `
      <div class="compare-row">
        <div class="compare-cell label">${r[0]}</div>
        <div class="compare-cell value">${r[1]}</div>
        <div class="compare-cell value">${r[2]}</div>
      </div>
    `;
    });
  }

  /* ========== BASE ========== */
  function toggleBase() {
    if (!store.selected) return;

    // Se já está como base, remove
    if (store.base === store.selected.uniqueId) {
      store.base = null;
      el.setBaseBtn.classList.toggle("active", false);
      return;
    }

    // Define como base e copia para o formulário
    store.base = store.selected.uniqueId;
    el.setBaseBtn.classList.toggle("active", true);
    
    // Copia os dados para o formulário
    copyCreatureToForm(store.selected);
  }

  /* ========== COPIAR ENTIDADE PARA FORMULÁRIO ========== */
  function copyCreatureToForm(entity) {
    console.log('🔍 [DEBUG] Iniciando cópia da entidade:', entity);
    
    // Detecta qual formulário está disponível
    const forms = {
      criatura: document.getElementById('form-criar-criatura'),
      personagem: document.getElementById('form-criar-personagem'),
      equipamento: document.getElementById('form-criar-equipamento'),
      magia: document.getElementById('form-criar-magia'),
      habilidade: document.getElementById('form-criar-habilidade'),
      cenario: document.getElementById('form-criar-cenario')
    };
    
    console.log('🔍 [DEBUG] Formulários encontrados:', {
      criatura: !!forms.criatura,
      personagem: !!forms.personagem,
      equipamento: !!forms.equipamento,
      magia: !!forms.magia,
      habilidade: !!forms.habilidade,
      cenario: !!forms.cenario
    });
    
    let form = null;
    let formType = '';

    // Detecta qual formulário está aberto
    for (const [type, formElement] of Object.entries(forms)) {
      if (formElement) {
        form = formElement;
        formType = type;
        break;
      }
    }

    if (!form) {
      console.error('❌ [ERRO] Nenhum formulário de criação encontrado');
      alert('⚠️ Nenhum formulário de criação encontrado. Abra a página de criação primeiro.');
      return;
    }

    console.log(`✅ [DEBUG] Formulário detectado: ${formType}`);
    console.log(`📋 [DEBUG] Categoria da entidade: ${entity.categoria}`);

    // Verifica se a categoria corresponde ao formulário
    if (entity.categoria !== formType) {
      console.log(`❌ [INCOMPATÍVEL] Tentativa de copiar ${entity.categoria} para formulário de ${formType}`);
      showErrorFeedback(form, `Somente fichas compatíveis`, `Você está no formulário de ${formType}, mas tentou copiar dados de ${entity.categoria}`);
      return;
    }

    let fieldsSet = 0;

    // ===== IMAGEM (comum a todos) =====
    if (entity.imagem_tipo === 'url' && entity.imagem_valor) {
      const radioUrl = form.querySelector('input[name="imagem_tipo"][value="url"]');
      if (radioUrl) {
        radioUrl.checked = true;
        radioUrl.dispatchEvent(new Event('change', { bubbles: true }));
      }
      if (setFormValue(form, 'imagem_link', entity.imagem_valor)) fieldsSet++;
    }

    // ===== CÓPIA BASEADA NA CATEGORIA =====
    switch (formType) {
      case 'criatura':
        fieldsSet += copyCriaturaFields(form, entity);
        break;
      case 'personagem':
        fieldsSet += copyPersonagemFields(form, entity);
        break;
      case 'equipamento':
        fieldsSet += copyEquipamentoFields(form, entity);
        break;
      case 'magia':
        fieldsSet += copyMagiaFields(form, entity);
        break;
      case 'habilidade':
        fieldsSet += copyHabilidadeFields(form, entity);
        break;
      case 'cenario':
        fieldsSet += copyCenarioFields(form, entity);
        break;
    }

    console.log(`📊 [RESULTADO] Total de campos preenchidos: ${fieldsSet}`);
    showCopyFeedback(form, fieldsSet);
  }

  /* ========== CÓPIA: CRIATURA ========== */
  function copyCriaturaFields(form, e) {
    let count = 0;
    if (setFormValue(form, 'nome', e.nome)) count++;
    if (setFormValue(form, 'tipo', e.tipo)) count++;
    if (setFormValue(form, 'subtipo', e.subtipo)) count++;
    if (setFormValue(form, 'alinhamento', e.alinhamento)) count++;
    if (setFormValue(form, 'classe_desafio', e.classe_desafio)) count++;
    if (setFormValue(form, 'categoria_perigo', e.categoria_perigo)) count++;
    if (setFormValue(form, 'tamanho', e.tamanho)) count++;
    if (setFormValue(form, 'velocidade', e.velocidade)) count++;
    if (setFormValue(form, 'peso_altura', e.peso_altura)) count++;
    if (setFormValue(form, 'pontos_vida', e.pontos_vida)) count++;
    if (setFormValue(form, 'classe_armadura', e.classe_armadura)) count++;
    if (setFormValue(form, 'aparencia', e.aparencia)) count++;
    if (setFormValue(form, 'presenca_ambiental', e.presenca_ambiental)) count++;
    if (setFormValue(form, 'localizacao_preferida', e.localizacao_preferida)) count++;
    if (setFormValue(form, 'for', e.for)) count++;
    if (setFormValue(form, 'des', e.des)) count++;
    if (setFormValue(form, 'con', e.con)) count++;
    if (setFormValue(form, 'int', e.int)) count++;
    if (setFormValue(form, 'sab', e.sab)) count++;
    if (setFormValue(form, 'car', e.car)) count++;
    if (setFormValue(form, 'iniciativa', e.iniciativa)) count++;
    if (setFormValue(form, 'sentidos', e.sentidos)) count++;
    if (setFormValue(form, 'percepcao_passiva', e.percepcao_passiva)) count++;
    if (setFormValue(form, 'idiomas', e.idiomas)) count++;
    if (setFormValue(form, 'forma_comunicacao', e.forma_comunicacao)) count++;
    if (setFormValue(form, 'resistencias', e.resistencias)) count++;
    if (setFormValue(form, 'imunidades', e.imunidades)) count++;
    if (setFormValue(form, 'vulnerabilidades', e.vulnerabilidades)) count++;
    if (setFormValue(form, 'testes_resistencia', e.testes_resistencia)) count++;
    if (setFormValue(form, 'pericias', e.pericias)) count++;
    if (setFormValue(form, 'origem', e.origem)) count++;
    if (setFormValue(form, 'motivacoes', e.motivacoes)) count++;
    if (setFormValue(form, 'habito_social', e.habito_social)) count++;
    if (setFormValue(form, 'impacto_mundo', e.impacto_mundo)) count++;
    if (setFormValue(form, 'ataques_comuns', e.ataques_comuns)) count++;
    if (setFormValue(form, 'acoes_especiais', e.acoes_especiais)) count++;
    if (setFormValue(form, 'acoes_lendarias', e.acoes_lendarias)) count++;
    if (setFormValue(form, 'tesouro', e.tesouro)) count++;
    if (setFormValue(form, 'conhecimento_obtido', e.conhecimento_obtido)) count++;
    if (setFormValue(form, 'beneficios_temporarios', e.beneficios_temporarios)) count++;
    if (setFormValue(form, 'notas_opcionais', e.notas_opcionais)) count++;
    if (setFormValue(form, 'evolucao', e.evolucao)) count++;
    if (setFormValue(form, 'impacto_ambiente', e.impacto_ambiente)) count++;
    return count;
  }

  /* ========== CÓPIA: PERSONAGEM ========== */
  function copyPersonagemFields(form, e) {
    let count = 0;
    // IDENTIFICAÇÃO
    if (setFormValue(form, 'nome', e.nome)) count++;
    if (setFormValue(form, 'raca', e.raca)) count++;
    if (setFormValue(form, 'classe', e.classe)) count++;
    if (setFormValue(form, 'subclasse', e.subclasse)) count++;
    if (setFormValue(form, 'nivel', e.nivel)) count++;
    if (setFormValue(form, 'experiencia', e.experiencia)) count++;
    if (setFormValue(form, 'atributo_principal', e.atributo_principal)) count++;
    if (setFormValue(form, 'bonus_proficiencia', e.bonus_proficiencia)) count++;
    if (setFormValue(form, 'alinhamento', e.alinhamento)) count++;
    if (setFormValue(form, 'origem_cultural', e.origem_cultural)) count++;
    if (setFormValue(form, 'titulo_reputacao', e.titulo_reputacao)) count++;
    if (setFormValue(form, 'idade', e.idade)) count++;
    if (setFormValue(form, 'genero', e.genero)) count++;
    if (setFormValue(form, 'altura', e.altura)) count++;
    if (setFormValue(form, 'peso', e.peso)) count++;
    if (setFormValue(form, 'aparencia', e.aparencia)) count++;
    // ATRIBUTOS
    if (setFormValue(form, 'forca', e.forca)) count++;
    if (setFormValue(form, 'destreza', e.destreza)) count++;
    if (setFormValue(form, 'constituicao', e.constituicao)) count++;
    if (setFormValue(form, 'inteligencia', e.inteligencia)) count++;
    if (setFormValue(form, 'sabedoria', e.sabedoria)) count++;
    if (setFormValue(form, 'carisma', e.carisma)) count++;
    if (setFormValue(form, 'pontos_vida_max', e.pontos_vida_max)) count++;
    if (setFormValue(form, 'pontos_vida_atual', e.pontos_vida_atual)) count++;
    if (setFormValue(form, 'classe_armadura', e.classe_armadura)) count++;
    if (setFormValue(form, 'iniciativa', e.iniciativa)) count++;
    if (setFormValue(form, 'velocidade', e.velocidade)) count++;
    if (setFormValue(form, 'condicoes_atuais', e.condicoes_atuais)) count++;
    // HABILIDADES E MAGIAS
    if (setFormValue(form, 'habilidades_passivas', e.habilidades_passivas)) count++;
    if (setFormValue(form, 'habilidades_ativas', e.habilidades_ativas)) count++;
    if (setFormValue(form, 'magias_conhecidas', e.magias_conhecidas)) count++;
    if (setFormValue(form, 'magias_preparadas', e.magias_preparadas)) count++;
    if (setFormValue(form, 'slots_magia', e.slots_magia)) count++;
    if (setFormValue(form, 'atributo_conjurador', e.atributo_conjurador)) count++;
    if (setFormValue(form, 'cd_magia', e.cd_magia)) count++;
    if (setFormValue(form, 'recursos_descanso', e.recursos_descanso)) count++;
    if (setFormValue(form, 'habilidade_assinatura', e.habilidade_assinatura)) count++;
    if (setFormValue(form, 'talentos_proficiências', e.talentos_proficiências)) count++;
    // INVENTÁRIO
    if (setFormValue(form, 'equipamentos_basicos', e.equipamentos_basicos)) count++;
    if (setFormValue(form, 'itens_utilizaveis', e.itens_utilizaveis)) count++;
    if (setFormValue(form, 'itens_chave', e.itens_chave)) count++;
    if (setFormValue(form, 'itens_maldicao', e.itens_maldicao)) count++;
    if (setFormValue(form, 'moedas', e.moedas)) count++;
    if (setFormValue(form, 'peso_carga', e.peso_carga)) count++;
    if (setFormValue(form, 'recursos', e.recursos)) count++;
    // COMBATE
    if (setFormValue(form, 'acao_principal', e.acao_principal)) count++;
    if (setFormValue(form, 'acao_bonus', e.acao_bonus)) count++;
    if (setFormValue(form, 'reacao', e.reacao)) count++;
    if (setFormValue(form, 'ataques_magias', e.ataques_magias)) count++;
    if (setFormValue(form, 'tipos_dano', e.tipos_dano)) count++;
    if (setFormValue(form, 'resistencias', e.resistencias)) count++;
    if (setFormValue(form, 'fraquezas', e.fraquezas)) count++;
    if (setFormValue(form, 'testes_resistencia', e.testes_resistencia)) count++;
    // PERSONALIDADE
    if (setFormValue(form, 'motivacoes', e.motivacoes)) count++;
    if (setFormValue(form, 'objetivo_curto', e.objetivo_curto)) count++;
    if (setFormValue(form, 'objetivo_longo', e.objetivo_longo)) count++;
    if (setFormValue(form, 'crenca_limitante', e.crenca_limitante)) count++;
    if (setFormValue(form, 'linha_moral', e.linha_moral)) count++;
    if (setFormValue(form, 'medos_fraquezas', e.medos_fraquezas)) count++;
    if (setFormValue(form, 'tracos_personalidade', e.tracos_personalidade)) count++;
    if (setFormValue(form, 'ideais', e.ideais)) count++;
    if (setFormValue(form, 'vinculos', e.vinculos)) count++;
    if (setFormValue(form, 'defeitos', e.defeitos)) count++;
    // HISTÓRIA
    if (setFormValue(form, 'background', e.background)) count++;
    if (setFormValue(form, 'eventos_marcantes', e.eventos_marcantes)) count++;
    if (setFormValue(form, 'conexoes', e.conexoes)) count++;
    if (setFormValue(form, 'segredos', e.segredos)) count++;
    // NOTAS FINAIS
    if (setFormValue(form, 'frases_efeito', e.frases_efeito)) count++;
    return count;
  }

  /* ========== CÓPIA: EQUIPAMENTO ========== */
  function copyEquipamentoFields(form, e) {
    let count = 0;
    if (setFormValue(form, 'nome', e.nome)) count++;
    if (setFormValue(form, 'categoria', e.categoria)) count++;
    if (setFormValue(form, 'tipo_uso', e.tipo_uso)) count++;
    if (setFormValue(form, 'classe_necessaria', e.classe_necessaria)) count++;
    if (setFormValue(form, 'raridade', e.raridade)) count++;
    if (setFormValue(form, 'nivel_recomendado', e.nivel_recomendado)) count++;
    if (setFormValue(form, 'tier_campanha', e.tier_campanha)) count++;
    if (setFormValue(form, 'requisitos', e.requisitos)) count++;
    if (setFormValue(form, 'bonus', e.bonus)) count++;
    if (setFormValue(form, 'condicao_bonus', e.condicao_bonus)) count++;
    if (setFormValue(form, 'limite_bonus', e.limite_bonus)) count++;
    if (setFormValue(form, 'peso', e.peso)) count++;
    if (setFormValue(form, 'estado_item', e.estado_item)) count++;
    if (setFormValue(form, 'durabilidade_max', e.durabilidade_max)) count++;
    if (setFormValue(form, 'durabilidade_atual', e.durabilidade_atual)) count++;
    if (setFormValue(form, 'consequencia_quebra', e.consequencia_quebra)) count++;
    if (setFormValue(form, 'habilidades_passivas', e.habilidades_passivas)) count++;
    if (setFormValue(form, 'habilidades_ativas', e.habilidades_ativas)) count++;
    if (setFormValue(form, 'custo_ativacao', e.custo_ativacao)) count++;
    if (setFormValue(form, 'recarga', e.recarga)) count++;
    if (setFormValue(form, 'acao_combate', e.acao_combate)) count++;
    if (setFormValue(form, 'afinidade_elemental', e.afinidade_elemental)) count++;
    if (setFormValue(form, 'encantamentos', e.encantamentos)) count++;
    if (setFormValue(form, 'efeitos_colaterais', e.efeitos_colaterais)) count++;
    if (setFormValue(form, 'atencao_indesejada', e.atencao_indesejada)) count++;
    if (setFormValue(form, 'preco_narrativo', e.preco_narrativo)) count++;
    if (setFormValue(form, 'escolha_portador', e.escolha_portador)) count++;
    if (setFormValue(form, 'reacao_emocional', e.reacao_emocional)) count++;
    if (setFormValue(form, 'progressao', e.progressao)) count++;
    if (setFormValue(form, 'historia', e.historia)) count++;
    if (setFormValue(form, 'local_origem', e.local_origem)) count++;
    if (setFormValue(form, 'curiosidades', e.curiosidades)) count++;
    if (setFormValue(form, 'conexoes', e.conexoes)) count++;
    if (setFormValue(form, 'preco', e.preco)) count++;
    if (setFormValue(form, 'restricao_uso', e.restricao_uso)) count++;
    if (setFormValue(form, 'evolucoes', e.evolucoes)) count++;
    return count;
  }

  /* ========== CÓPIA: MAGIA ========== */
  function copyMagiaFields(form, e) {
    let count = 0;
    if (setFormValue(form, 'nome', e.nome)) count++;
    if (setFormValue(form, 'escola', e.escola)) count++;
    if (setFormValue(form, 'nivel', e.nivel)) count++;
    if (setFormValue(form, 'classe_usuario', e.classe_usuario)) count++;
    if (setFormValue(form, 'origem_magia', e.origem_magia)) count++;
    if (setFormValue(form, 'escala_magia', e.escala_magia)) count++;
    if (setFormValue(form, 'acao_conjuracao', e.acao_conjuracao)) count++;
    if (setFormValue(form, 'custo_conjuracao', e.custo_conjuracao)) count++;
    if (setFormValue(form, 'ritual', e.ritual)) count++;
    if (setFormValue(form, 'verbal', e.verbal)) count++;
    if (setFormValue(form, 'somatico', e.somatico)) count++;
    if (setFormValue(form, 'material', e.material)) count++;
    if (setFormValue(form, 'alvo', e.alvo)) count++;
    if (setFormValue(form, 'area_efeito', e.area_efeito)) count++;
    if (setFormValue(form, 'duracao', e.duracao)) count++;
    if (setFormValue(form, 'tipo_efeito', e.tipo_efeito)) count++;
    if (setFormValue(form, 'efeito_principal', e.efeito_principal)) count++;
    if (setFormValue(form, 'resistencia', e.resistencia)) count++;
    if (setFormValue(form, 'limites_uso', e.limites_uso)) count++;
    if (setFormValue(form, 'interrupcoes', e.interrupcoes)) count++;
    if (setFormValue(form, 'falha_critica', e.falha_critica)) count++;
    if (setFormValue(form, 'custo_narrativo', e.custo_narrativo)) count++;
    if (setFormValue(form, 'rastro_magico', e.rastro_magico)) count++;
    if (setFormValue(form, 'aprimoramento', e.aprimoramento)) count++;
    if (setFormValue(form, 'vinculo', e.vinculo)) count++;
    if (setFormValue(form, 'variacoes_regionais', e.variacoes_regionais)) count++;
    return count;
  }

  /* ========== CÓPIA: HABILIDADE ========== */
  function copyHabilidadeFields(form, e) {
    let count = 0;
    if (setFormValue(form, 'nome', e.nome)) count++;
    if (setFormValue(form, 'tipo', e.tipo)) count++;
    if (setFormValue(form, 'subtipo', e.subtipo)) count++;
    if (setFormValue(form, 'alinhamento', e.alinhamento)) count++;
    if (setFormValue(form, 'classe_desafio', e.classe_desafio)) count++;
    if (setFormValue(form, 'categoria_perigo', e.categoria_perigo)) count++;
    if (setFormValue(form, 'tamanho', e.tamanho)) count++;
    if (setFormValue(form, 'velocidade', e.velocidade)) count++;
    if (setFormValue(form, 'peso_altura', e.peso_altura)) count++;
    if (setFormValue(form, 'aparencia', e.aparencia)) count++;
    if (setFormValue(form, 'presenca_ambiental', e.presenca_ambiental)) count++;
    if (setFormValue(form, 'localizacao_preferida', e.localizacao_preferida)) count++;
    if (setFormValue(form, 'for', e.for)) count++;
    if (setFormValue(form, 'des', e.des)) count++;
    if (setFormValue(form, 'con', e.con)) count++;
    if (setFormValue(form, 'int', e.int)) count++;
    if (setFormValue(form, 'sab', e.sab)) count++;
    if (setFormValue(form, 'car', e.car)) count++;
    if (setFormValue(form, 'iniciativa', e.iniciativa)) count++;
    if (setFormValue(form, 'sentidos', e.sentidos)) count++;
    if (setFormValue(form, 'percepcao_passiva', e.percepcao_passiva)) count++;
    if (setFormValue(form, 'idiomas', e.idiomas)) count++;
    if (setFormValue(form, 'forma_comunicacao', e.forma_comunicacao)) count++;
    if (setFormValue(form, 'resistencias', e.resistencias)) count++;
    if (setFormValue(form, 'imunidades', e.imunidades)) count++;
    if (setFormValue(form, 'vulnerabilidades', e.vulnerabilidades)) count++;
    if (setFormValue(form, 'testes_resistencia', e.testes_resistencia)) count++;
    if (setFormValue(form, 'pericias', e.pericias)) count++;
    if (setFormValue(form, 'origem', e.origem)) count++;
    if (setFormValue(form, 'motivacoes', e.motivacoes)) count++;
    if (setFormValue(form, 'habito_social', e.habito_social)) count++;
    if (setFormValue(form, 'impacto_mundo', e.impacto_mundo)) count++;
    if (setFormValue(form, 'ataques_comuns', e.ataques_comuns)) count++;
    if (setFormValue(form, 'acoes_especiais', e.acoes_especiais)) count++;
    if (setFormValue(form, 'acoes_lendarias', e.acoes_lendarias)) count++;
    if (setFormValue(form, 'tesouro', e.tesouro)) count++;
    if (setFormValue(form, 'conhecimento_obtido', e.conhecimento_obtido)) count++;
    if (setFormValue(form, 'beneficios_temporarios', e.beneficios_temporarios)) count++;
    if (setFormValue(form, 'notas_opcionais', e.notas_opcionais)) count++;
    if (setFormValue(form, 'evolucao', e.evolucao)) count++;
    if (setFormValue(form, 'impacto_ambiente', e.impacto_ambiente)) count++;
    return count;
  }

  /* ========== CÓPIA: CENÁRIO ========== */
  function copyCenarioFields(form, e) {
    let count = 0;
    if (setFormValue(form, 'nome', e.nome)) count++;
    if (setFormValue(form, 'tipo', e.tipo)) count++;
    if (setFormValue(form, 'ambientacao', e.ambientacao)) count++;
    if (setFormValue(form, 'periodo_temporal', e.periodo_temporal)) count++;
    if (setFormValue(form, 'descricao_fisica', e.descricao_fisica)) count++;
    if (setFormValue(form, 'clima', e.clima)) count++;
    if (setFormValue(form, 'recursos_naturais', e.recursos_naturais)) count++;
    if (setFormValue(form, 'locais_importantes', e.locais_importantes)) count++;
    if (setFormValue(form, 'racas_especies', e.racas_especies)) count++;
    if (setFormValue(form, 'sociedade', e.sociedade)) count++;
    if (setFormValue(form, 'crencas_religiao', e.crencas_religiao)) count++;
    if (setFormValue(form, 'linguas_costumes', e.linguas_costumes)) count++;
    if (setFormValue(form, 'eventos_importantes', e.eventos_importantes)) count++;
    if (setFormValue(form, 'conflitos_atuais', e.conflitos_atuais)) count++;
    if (setFormValue(form, 'lideres_personagens', e.lideres_personagens)) count++;
    if (setFormValue(form, 'aliancas_inimizades', e.aliancas_inimizades)) count++;
    if (setFormValue(form, 'nivel_tecnologico', e.nivel_tecnologico)) count++;
    if (setFormValue(form, 'presenca_magia', e.presenca_magia)) count++;
    if (setFormValue(form, 'instituicoes_magicas_cientificas', e.instituicoes_magicas_cientificas)) count++;
    if (setFormValue(form, 'inimigos_comuns', e.inimigos_comuns)) count++;
    if (setFormValue(form, 'perigos_naturais', e.perigos_naturais)) count++;
    if (setFormValue(form, 'conflitos_internos', e.conflitos_internos)) count++;
    if (setFormValue(form, 'misterios_segredos', e.misterios_segredos)) count++;
    if (setFormValue(form, 'locais_aventuras', e.locais_aventuras)) count++;
    if (setFormValue(form, 'npcs_importantes', e.npcs_importantes)) count++;
    if (setFormValue(form, 'recursos_jogadores', e.recursos_jogadores)) count++;
    if (setFormValue(form, 'recompensas_tesouros', e.recompensas_tesouros)) count++;
    return count;
  }

  /* ========== HELPER PARA PREENCHER CAMPOS DO FORMULÁRIO ========== */
  function setFormValue(form, fieldName, value) {
    if (!value && value !== 0) {
      console.log(`⚠️ [DEBUG] Campo "${fieldName}" ignorado (valor vazio/nulo)`);
      return false;
    }

    const field = form.querySelector(`[name="${fieldName}"]`);
    if (field) {
      field.value = value;
      // Dispara evento de input para ativar validações ou listeners
      field.dispatchEvent(new Event('input', { bubbles: true }));
      console.log(`✅ [DEBUG] Campo "${fieldName}" preenchido com:`, value);
      return true;
    } else {
      console.warn(`❌ [DEBUG] Campo "${fieldName}" NÃO ENCONTRADO no formulário`);
      return false;
    }
  }

  /* ========== FEEDBACK DE ERRO ========== */
  function showErrorFeedback(form, title, message) {
    // Scroll suave até o formulário se disponível
    if (form) {
      form.scrollIntoView({ behavior: 'smooth', block: 'start' });
      
      // Efeito de destaque de erro no formulário
      form.style.transition = 'all 0.3s ease';
      form.style.outline = '3px solid #ff5c5c';
      form.style.outlineOffset = '5px';
      
      setTimeout(() => {
        form.style.outline = '';
        form.style.outlineOffset = '';
      }, 2000);
    }

    // Cria notificação de erro temporária
    const notification = document.createElement('div');
    notification.className = 'copy-feedback error';
    notification.innerHTML = `
      <strong>❌ ${title}</strong><br>
      <small>${message}</small>
    `;
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: #ff5c5c;
      color: white;
      padding: 15px 25px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      font-weight: bold;
      font-size: 16px;
      z-index: 10000;
      animation: slideInFeedback 0.3s ease-out;
      line-height: 1.4;
      max-width: 350px;
    `;

    // Adiciona animação se ainda não foi criada
    if (!document.getElementById('copy-feedback-styles')) {
      const style = document.createElement('style');
      style.id = 'copy-feedback-styles';
      style.textContent = `
        @keyframes slideInFeedback {
          from { transform: translateX(400px); opacity: 0; }
          to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutFeedback {
          from { transform: translateX(0); opacity: 1; }
          to { transform: translateX(400px); opacity: 0; }
        }
      `;
      document.head.appendChild(style);
    }

    document.body.appendChild(notification);

    // Remove após 4 segundos (tempo maior para leitura)
    setTimeout(() => {
      notification.style.animation = 'slideOutFeedback 0.3s ease-in';
      setTimeout(() => notification.remove(), 300);
    }, 4000);

    console.log(`❌ [ERRO] ${title}: ${message}`);
  }

  /* ========== FEEDBACK VISUAL DE SUCESSO ========== */
  function showCopyFeedback(form, fieldsSet) {
    // Scroll suave até o formulário
    if (form) {
      form.scrollIntoView({ behavior: 'smooth', block: 'start' });
      
      // Efeito de destaque no formulário
      form.style.transition = 'all 0.3s ease';
      form.style.outline = '3px solid #4CAF50';
      form.style.outlineOffset = '5px';
      
      setTimeout(() => {
        form.style.outline = '';
        form.style.outlineOffset = '';
      }, 2000);
    }

    // Cria notificação temporária
    const notification = document.createElement('div');
    notification.className = 'copy-feedback success';
    notification.innerHTML = `✅ ${fieldsSet} campos copiados para o formulário!`;
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: #4CAF50;
      color: white;
      padding: 15px 25px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      font-weight: bold;
      font-size: 16px;
      z-index: 10000;
      animation: slideInFeedback 0.3s ease-out;
    `;

    // Adiciona animação se ainda não foi criada
    if (!document.getElementById('copy-feedback-styles')) {
      const style = document.createElement('style');
      style.id = 'copy-feedback-styles';
      style.textContent = `
        @keyframes slideInFeedback {
          from { transform: translateX(400px); opacity: 0; }
          to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutFeedback {
          from { transform: translateX(0); opacity: 1; }
          to { transform: translateX(400px); opacity: 0; }
        }
      `;
      document.head.appendChild(style);
    }

    document.body.appendChild(notification);

    // Remove após 3 segundos
    setTimeout(() => {
      notification.style.animation = 'slideOutFeedback 0.3s ease-in';
      setTimeout(() => notification.remove(), 300);
    }, 3000);

    console.log(`🎉 [SUCESSO] ${fieldsSet} campos foram copiados com sucesso!`);
  }

  /* ========== VIEW MODE ========== */
  function setViewMode(mode) {
    store.viewMode = mode;
    el.panel.classList.toggle("compact", mode === "compact");
    el.modeBtns.forEach((btn) =>
      btn.classList.toggle("active", btn.dataset.view === mode)
    );
  }

  /* ========== VIEW MANAGER ========== */
  function updateView() {
    // Durante comparação, mostrar lista para seleção se slot B vazio
    if (store.view === "compare" && !store.compare.b) {
      el.listView.style.display = "block";
      el.profileView.style.display = "none";
      el.compareView.style.display = "none";
    }
    // Se slot B preenchido, mostrar a comparação
    else if (store.view === "compare" && store.compare.b) {
      el.listView.style.display = "none";
      el.profileView.style.display = "none";
      el.compareView.style.display = "flex";
    } else {
      el.listView.style.display = store.view === "list" ? "block" : "none";
      el.profileView.style.display =
        store.view === "profile" ? "block" : "none";
      el.compareView.style.display = "none";
    }
  }

  /* ========== EVENTOS — CORRIGIDOS ========== */
  el.search.oninput = (e) => {
    store.filters.search = e.target.value;
    store.view = "list";
    filterCreatures();
    renderList();
    updateView();
  };

  // Event handler para mudança de categoria (atualiza filtros dinâmicos)
  el.filterCategory.onchange = () => {
    store.filters.categoria = el.filterCategory.value;
    updateDynamicFilters(store.filters.categoria);
    store.view = "list";
    filterCreatures();
    renderList();
    updateView();
  };

  // Event handlers para filtros dinâmicos
  [el.filterDynamic1, el.filterDynamic2, el.filterDynamic3]
    .filter(Boolean)
    .forEach((select, index) => {
      select.onchange = () => {
        store.filters[`dynamic${index + 1}`] = select.value;
        store.view = "list";
        filterCreatures();
        renderList();
        updateView();
      };
    });

  el.backBtn.onclick = () => {
    store.view = "list";
    updateView();
  };

  el.backCompareBtn.onclick = () => {
    store.view = "list";
    store.compare = { a: null, b: null };
    filterCreatures();
    renderList();
    updateView();
  };

  el.compareBtn.onclick = openCompareFromProfile;
  el.setBaseBtn.onclick = toggleBase;

  el.modeBtns.forEach(
    (btn) => (btn.onclick = () => setViewMode(btn.dataset.view))
  );

  /* ========== INIT ========== */
  function init() {
    console.log("🎯 [Painel Reference] Aguardando dados da API...");
    store.filtered = store.entities; // Inicializa vazio
    updateDynamicFilters('todos'); // Inicializa filtros dinâmicos
    setViewMode("compact");
    updateView(); // Mostra interface mesmo sem dados
    
    // Verifica se os dados já foram carregados
    if (window.REFERENCE_DATABASE && Object.keys(window.REFERENCE_DATABASE).length > 0) {
      console.log("📡 [Painel Reference] Dados da API já disponíveis, carregando...");
      REFERENCE_DATA = window.REFERENCE_DATABASE;
      updateEntitiesFromAPI();
    }
  }

  // Escuta o evento de carregamento dos dados da API
  window.addEventListener('dadosCarregados', function(event) {
    console.log("🎉 [Painel Reference] Dados da API recebidos!");
    REFERENCE_DATA = event.detail;
    updateEntitiesFromAPI();
  });

  init();

  /* ========== FUNÇÃO DE TESTE (CONSOLE) ========== */
  // Para testar no console: PainelReference.testCopy()
  window.PainelReference = {
    testCopy: function() {
      console.log('🧪 [TESTE] Iniciando teste de cópia...');
      
      // Pega a primeira entidade
      const testEntity = store.entities[0];
      
      if (!testEntity) {
        console.error('❌ [TESTE] Nenhuma entidade encontrada no banco de dados');
        return;
      }
      
      console.log('📋 [TESTE] Entidade de teste:', testEntity.nome);
      console.log('📊 [TESTE] Categoria:', testEntity.categoria);
      console.log('📊 [TESTE] Dados da entidade:', testEntity);
      
      // Tenta copiar
      copyCreatureToForm(testEntity);
      
      console.log('✅ [TESTE] Teste concluído. Verifique os logs acima para detalhes.');
    },
    
    getData: function() {
      return REFERENCE_DATABASE;
    },
    
    getStore: function() {
      return store;
    },
    
    listFields: function() {
      const form = document.getElementById('form-criar-criatura');
      if (!form) {
        console.error('❌ Formulário não encontrado');
        return;
      }
      
      const inputs = form.querySelectorAll('input, textarea, select');
      const fields = [];
      
      inputs.forEach(input => {
        if (input.name) {
          fields.push({
            name: input.name,
            type: input.type || input.tagName.toLowerCase(),
            value: input.value
          });
        }
      });
      
      console.table(fields);
      return fields;
    }
  };

  console.log('📘 [INFO] Funções de teste disponíveis:');
  console.log('  - PainelReference.testCopy() → Testa cópia da primeira entidade');
  console.log('  - PainelReference.listFields() → Lista todos os campos do formulário');
  console.log('  - PainelReference.getData() → Retorna todas as entidades por categoria');
  console.log('  - PainelReference.getStore() → Retorna o estado do painel');
  
} // Fecha o if de prevenção de múltiplos carregamentos
