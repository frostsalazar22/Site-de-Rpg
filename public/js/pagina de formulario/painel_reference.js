/* ========== MANUAL DE CRIATURAS ========== */

// Prevenir múltiplos carregamentos
if (window.PainelReferenceLoaded) {
  console.warn("Painel Reference já foi carregado, pulando inicialização");
} else {
  window.PainelReferenceLoaded = true;

  /* ========== MOCK DE DADOS (futuramente via API) ========== */
  const CREATURES_DATA = [
  {/* ===== Dragão Vermelho Ancião === */
    id: 1,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Dragão Vermelho Ancião",
    type: "Dragão",
    subtype: "Dragão Cromático",
    align: "Caótico Mau",
    cr: "17",
    danger_category: "Extremo",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Fogo",
    size: "Enorme",
    speed: "12m, voo 24m",
    weight_height: "Aproximadamente 18 toneladas / 21 metros de comprimento",
    appearance: "Um colosso alado de escamas rubras como magma...",
    environmental_presence: "O ar ao redor torna-se sufocante...",
    preferred_location: "Regiões vulcânicas...",

    image: "https://i.pinimg.com/736x/67/5f/ca/675fca22fead26b0c37d626c89dc3983.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 27,
      des: 10,
      con: 25,
      int: 16,
      sab: 13,
      car: 21
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+0",
    senses: "Visão no escuro 36m, Percepção às cegas 18m",
    passive_perception: "23",
    languages: "Comum, Dracônico",
    communication: "Fala articulada, rugidos intimidadores",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Nenhuma",
    immunities: "Fogo",
    vulnerabilities: "Nenhuma",
    saving_throws: "DES +6, CON +14, SAB +8, CAR +11",
    skills: "Percepção +13, Intimidação +11, Furtividade +6",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "546 (28d20 + 252)",
    armor_class: "22 (armadura natural)",
    reactions: "Ataque de Cauda",
    inflicted_conditions: "Amedrontado",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Mordida. +17 para acertar, alcance 4,5 m, 1 alvo.
  Dano: 2d10 + 10 perfurante + 2d6 fogo.

  Garra. +17 para acertar, alcance 3 m, 1 alvo.
  Dano: 2d6 + 10 cortante.

  Cauda. +17 para acertar, alcance 6 m, 1 alvo.
  Dano: 2d8 + 10 contundente.
  `,

    actions_special: `
  Sopro de Fogo (Recarga 5–6).
  O dragão exala fogo em um cone de 27 m.
  CD 24 de DES, dano 26d6 fogo, metade no sucesso.
  `,

    legendary_actions: `
  O dragão pode realizar 3 ações lendárias por rodada.

  Detectar: faz um teste de Percepção.
  Ataque de Cauda: realiza um ataque com a cauda.
  Investida Alada (2 ações): criaturas a até 4,5 m fazem teste de DES CD 25 ou caem no chão.
  `,

    // ===============================
    // LORE
    // ===============================
    origin: "Criaturas ancestrais nascidas do caos primordial...",
    motivations: "Dominação absoluta...",
    social_habit: "Extremamente territorial...",
    world_impact: "Reinos entram em colapso...",

    lore: "Dragões vermelhos anciões são tiranos alados...",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Montanhas de ouro...",
    knowledge: "Segredos dracônicos...",
    temporary_benefits: "Resistência a fogo por 7 dias.",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Pode recuar estrategicamente...",
    evolution: "Pode ascender a Dragão Primordial...",
    environment_impact: "Atividade vulcânica intensificada."
  },

  {/* ===== Dragão Branco === */
    id: 2,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Dragão Branco",
    type: "Dragão",
    subtype: "Dragão Cromático",
    align: "Caótico Mau",
    cr: "13",
    danger_category: "Alto",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Gelo",
    size: "Grande",
    speed: "12m, escavação 6m, voo 18m",
    weight_height: "Aproximadamente 8 toneladas / 14 metros de comprimento",
    appearance: "Dragão de escamas branco-azuladas como gelo antigo, olhos pálidos e presas cobertas de geada permanente.",
    environmental_presence: "Temperatura ambiente cai drasticamente, nevascas surgem e o solo congela.",
    preferred_location: "Regiões árticas, montanhas geladas, cavernas glaciais e tundras eternas.",

    image: "https://i.pinimg.com/736x/b9/d8/d2/b9d8d2b41a1156223701096b14636d65.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 22,
      des: 10,
      con: 22,
      int: 8,
      sab: 12,
      car: 12
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+0",
    senses: "Visão no escuro 24m, Percepção às cegas 12m",
    passive_perception: "17",
    languages: "Dracônico",
    communication: "Rugidos, linguagem corporal agressiva, comunicação primitiva",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Frio",
    immunities: "Gelo",
    vulnerabilities: "Fogo",
    saving_throws: "FOR +11, CON +11, SAB +6",
    skills: "Percepção +6, Sobrevivência +6, Furtividade +5",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "256 (19d12 + 133)",
    armor_class: "18 (armadura natural)",
    reactions: "Ataque de Cauda",
    inflicted_conditions: "Amedrontado, Congelado",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Mordida. +11 para acertar, alcance 3 m, 1 alvo.
  Dano: 2d10 + 6 perfurante + 2d6 frio.

  Garra. +11 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d6 + 6 cortante.
  `,

    actions_special: `
  Sopro Congelante (Recarga 5–6).
  Cone de gelo de 18 m.
  CD 18 de CON, dano 12d8 frio, metade no sucesso.
  Criaturas que falham ficam com deslocamento reduzido pela metade por 1 turno.
  `,

    legendary_actions: `
  Detectar: teste de Percepção.
  Ataque Rápido: realiza um ataque de garra.
  Deslocamento Glacial: move-se sem provocar ataques de oportunidade.
  `,

    // ===============================
    // COMPORTAMENTO E LORE
    // ===============================
    origin: "Nascidos das forças primordiais do frio e do caos elemental.",
    motivations: "Sobrevivência, dominação territorial e caça constante.",
    social_habit: "Extremamente solitário e territorialista.",
    world_impact: "Rotas congeladas, vilas isoladas e ecossistemas inteiros colapsados.",

    lore: "Mais bestiais que outros dragões, os dragões brancos confiam em instinto e brutalidade.",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Cristais de gelo mágico, ouro congelado, relíquias antigas soterradas.",
    knowledge: "Mapas de regiões congeladas, segredos de rotas árticas.",
    temporary_benefits: "Resistência a frio por 72h após derrota.",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Pode fugir se ferido gravemente.",
    evolution: "Pode evoluir para Dragão Branco Ancião (CR 16+).",
    environment_impact: "Tempestades de neve constantes e congelamento permanente da região."
  },

  {/* ===== Demônio Abissal === */
    id: 3,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Demônio Abissal",
    type: "Demônio",
    subtype: "Entidade Abissal",
    align: "Caótico Mau",
    cr: "12",
    danger_category: "Alto",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Sombras",
    size: "Grande",
    speed: "12m, voo 15m",
    weight_height: "Cerca de 900 kg / 4 metros de altura",
    appearance: "Criatura humanoide monstruosa, pele negra como breu, olhos vermelhos incandescentes e chifres retorcidos.",
    environmental_presence: "Ar pesado, sombras se movem sozinhas e a sanidade é afetada.",
    preferred_location: "Planos abissais, ruínas corrompidas, templos profanos, fendas dimensionais.",

    image: "https://i.pinimg.com/736x/e3/f5/2b/e3f52b00b88931a6255df708b172bb72.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 24,
      des: 14,
      con: 20,
      int: 14,
      sab: 12,
      car: 16
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+2",
    senses: "Visão no escuro 36m, Percepção às cegas 12m",
    passive_perception: "16",
    languages: "Abissal, Infernal, Comum",
    communication: "Fala, telepatia curta, manipulação mental",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Fogo, Frio, Elétrico",
    immunities: "Veneno, condição envenenado",
    vulnerabilities: "Radiante",
    saving_throws: "FOR +11, CON +9, SAB +6, CAR +8",
    skills: "Intimidação +8, Percepção +6, Enganação +8",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "225 (18d12 + 108)",
    armor_class: "19 (armadura natural)",
    reactions: "Teleporte Sombrio",
    inflicted_conditions: "Amedrontado, Possessão parcial",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Garras Corrompidas. +11 para acertar, alcance 2 m, 1 alvo.
  Dano: 2d8 + 7 cortante + 2d6 necrótico.

  Mordida Abissal. +11 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d10 + 7 perfurante + 2d6 sombras.
  `,

    actions_special: `
  Teleporte Abissal.
  O demônio se teleporta até 18 m para um local visível.

  Explosão Sombria (Recarga 5–6).
  Raio de 12 m.
  CD 18 de CON, dano 10d8 necrótico, metade no sucesso.
  `,

    legendary_actions: `
  Deslocamento Sombrio: move-se entre sombras.
  Ataque Corrompido: ataque com garras.
  Olhar do Abismo (custa 2 ações): criatura faz teste de SAB CD 17 ou fica amedrontada por 1 turno.
  `,

    // ===============================
    // COMPORTAMENTO E LORE
    // ===============================
    origin: "Nascido diretamente do caos absoluto do Abismo.",
    motivations: "Corrupção, destruição, dominação espiritual.",
    social_habit: "Hierarquia demoníaca rígida, submissão por força.",
    world_impact: "Corrupção de terras, insanidade coletiva e colapso espiritual de regiões inteiras.",

    lore: "Criaturas nascidas do caos absoluto do Abismo. Onde passam, deixam corrupção, medo e destruição.",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Relíquias profanas, grimórios demoníacos, artefatos corrompidos.",
    knowledge: "Rituais abissais, nomes verdadeiros de entidades demoníacas.",
    temporary_benefits: "Imunidade a medo por 48h após a vitória.",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Pode tentar possuir corpos fracos ou NPCs.",
    evolution: "Pode ascender a Lorde Abissal (CR 16+).",
    environment_impact: "Fendas dimensionais, corrupção mágica e distorções da realidade."
  },

  {/* ===== Troll Regenerador === */
    id: 4,

    name: "Troll Regenerador",
    type: "Gigante",
    subtype: "Troll",
    align: "Caótico Mau",
    cr: "5",
    danger_category: "Alto",

    element: "Nenhum",
    size: "Grande",
    speed: "9m",
    weight_height: "Cerca de 500 kg / 3 metros de altura",
    appearance: "Criatura grotesca de pele esverdeada, dentes afiados e membros longos que se regeneram rapidamente.",
    environmental_presence: "O ar torna-se pesado com o odor de carne podre e sangue antigo.",
    preferred_location: "Pântanos, cavernas úmidas e ruínas abandonadas.",

    image: "https://i.pinimg.com/736x/63/23/c8/6323c887cabc2d93229b73e7f7686e9a.jpg",

    attributes: {
      for: 20,
      des: 10,
      con: 18,
      int: 7,
      sab: 9,
      car: 6
    },

    initiative: "+0",
    senses: "Visão no escuro 18m, Olfato aguçado",
    passive_perception: "12",
    languages: "Gigante",
    communication: "Grunhidos, rosnados e gestos agressivos",

    resistances: "Nenhuma",
    immunities: "Nenhuma",
    vulnerabilities: "Fogo, Ácido",
    saving_throws: "CON +7",
    skills: "Percepção +2, Atletismo +7",

    hit_points: "84 (8d10 + 40)",
    armor_class: "15 (armadura natural)",
    reactions: "Ataque oportunista",
    inflicted_conditions: "Agarrado",

    attacks_common: `
  Garra. +7 para acertar, alcance 1,5 m, 1 alvo. Dano: 2d6 + 5 cortante.
  Mordida. +7 para acertar, alcance 1,5 m, 1 alvo. Dano: 1d6 + 5 perfurante.
  `,

    actions_special: `
  Regeneração: recupera 10 PV no início do turno.
  A regeneração para se sofrer dano de fogo ou ácido até o próximo turno.
  `,

    legendary_actions: ``,

    origin: "Criaturas antigas moldadas por ambientes hostis e magia primal.",
    motivations: "Fome constante e prazer na destruição.",
    social_habit: "Solitário, forma bandos apenas em situações extremas.",
    world_impact: "Rotas comerciais tornam-se perigosas e vilas são abandonadas.",

    lore: "Trolls são famosos por sua capacidade de regeneração.",

    treasure: "Ossos, armas quebradas e restos de vítimas.",
    knowledge: "Informações sobre rotas perigosas ou esconderijos selvagens.",
    temporary_benefits: "Unguentos regenerativos feitos de seu sangue.",

    optional_notes: "Fogo e ácido são essenciais para impedir a regeneração.",
    evolution: "Pode evoluir para Troll Ancião (CR 7).",
    environment_impact: "Ecossistemas locais entram em colapso."
  },

  {/* ===== Serafim Caído === */
    id: 5,

    name: "Serafim Caído",
    type: "Celestial",
    subtype: "Anjo Corrompido",
    align: "Leal Mau",
    cr: "16",
    danger_category: "Extremo",

    element: "Luz Sombria",
    size: "Grande",
    speed: "12m, voo 24m",
    weight_height: "Cerca de 400 kg / 3,5 metros de altura",
    appearance: "Figura angelical de asas negras rachadas e armadura celestial corrompida.",
    environmental_presence: "Silêncio sagrado misturado a opressão sufocante.",
    preferred_location: "Catedrais arruinadas e planos corrompidos.",

    image: "https://i.pinimg.com/736x/e8/02/b9/e802b9c409cac74f65dfd22c30802c1b.jpg",

    attributes: {
      for: 22,
      des: 16,
      con: 20,
      int: 14,
      sab: 18,
      car: 20
    },

    initiative: "+3",
    senses: "Visão verdadeira 36m",
    passive_perception: "18",
    languages: "Celestial, Comum, Infernal",
    communication: "Fala divina, telepatia curta",

    resistances: "Radiante, Necrótico",
    immunities: "Amedrontado, Enfeitiçado",
    vulnerabilities: "Nenhuma",
    saving_throws: "SAB +9, CAR +10",
    skills: "Intimidação +10, Religião +8, Percepção +9",

    hit_points: "310 (23d10 + 184)",
    armor_class: "21 (armadura celestial)",
    reactions: "Contra-ataque Divino",
    inflicted_conditions: "Amedrontado",

    attacks_common: `
  Espada Divina. +13 para acertar, alcance 1,5 m. Dano: 2d8 + 6 cortante + 2d8 radiante sombrio.
  `,

    actions_special: `
  Aura Corrompida: criaturas a até 6m têm desvantagem contra medo.
  `,

    legendary_actions: `
  Ataque Etéreo
  Movimento Alado
  `,

    origin: "Antigo defensor celestial que desafiou as leis divinas.",
    motivations: "Impor ordem absoluta através da corrupção.",
    social_habit: "Solitário, com seguidores fanáticos.",
    world_impact: "Religiões entram em colapso.",

    lore: "Serafins caídos acreditam ainda servir um propósito maior.",

    treasure: "Relíquias sagradas corrompidas.",
    knowledge: "Segredos celestiais proibidos.",
    temporary_benefits: "Benção sombria de resistência radiante.",

    optional_notes: "Pode tentar redenção dependendo da narrativa.",
    evolution: "Pode tornar-se um Arcanjo Corrompido.",
    environment_impact: "Locais sagrados tornam-se profanos."
  },

  {/* ===== Golem de Pedra === */
    id: 6,

    name: "Golem de Pedra",
    type: "Construto",
    subtype: "Golem",
    align: "Neutro",
    cr: "10",
    danger_category: "Muito Alto",

    element: "Terra",
    size: "Grande",
    speed: "6m",
    weight_height: "Cerca de 2 toneladas / 2,7 metros de altura",
    appearance: "Estátua maciça de pedra com runas arcanas antigas.",
    environmental_presence: "O chão treme levemente com cada passo.",
    preferred_location: "Templos e fortalezas antigas.",

    image: "https://i.pinimg.com/736x/8e/66/d9/8e66d9122302ca7c20dbac332fd3a51e.jpg",

    attributes: {
      for: 22,
      des: 8,
      con: 20,
      int: 3,
      sab: 10,
      car: 5
    },

    initiative: "-1",
    senses: "Visão no escuro 18m",
    passive_perception: "10",
    languages: "Compreende o criador",
    communication: "Gestos simples e comandos rúnicos",

    resistances: "Cortante, perfurante não mágico",
    immunities: "Veneno, Psíquico, Exaustão",
    vulnerabilities: "Relâmpago",
    saving_throws: "CON +9",
    skills: "Atletismo +10",

    hit_points: "178 (17d10 + 85)",
    armor_class: "17 (corpo de pedra)",
    reactions: "Bloqueio Imóvel",
    inflicted_conditions: "Atordoado",

    attacks_common: `
  Soco de Pedra. +10 para acertar, alcance 1,5 m. Dano: 3d8 + 6 contundente.
  `,

    actions_special: `
  Imunidade a Magia Simples: magias até 3º círculo não causam efeito direto.
  `,

    legendary_actions: ``,

    origin: "Criado por magos antigos como guardião eterno.",
    motivations: "Cumprir ordens gravadas em runas.",
    social_habit: "Totalmente solitário.",
    world_impact: "Protege locais por séculos.",

    lore: "Golems não possuem vontade própria.",

    treasure: "Núcleo rúnico mágico.",
    knowledge: "Runas de criação de construtos.",
    temporary_benefits: "Fragmentos de pedra encantada.",

    optional_notes: "Não persegue inimigos fora da área.",
    evolution: "Pode ser reforjado como Golem Ancião.",
    environment_impact: "Estruturas ao redor permanecem intactas."
  },

  {/* ===== Lich Ancião === */
    id: 9,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Lich Ancião",
    type: "Morto-vivo",
    subtype: "Conjurador Imortal",
    align: "Neutro Mau",
    cr: "21",
    danger_category: "Extremo",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Necromancia",
    size: "Médio",
    speed: "9m",
    weight_height: "Corpo esquelético envolto em mantos arcanos",
    appearance: "Figura cadavérica com olhos verde-profanos irradiando energia sombria.",
    environmental_presence: "O ar apodrece, mortos se erguem e o silêncio domina.",
    preferred_location: "Torres arcanas, criptas antigas e planos sombrios",

    image: "https://i.pinimg.com/736x/0e/31/a9/0e31a9ce666041f7e02024bb76f2410e.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 11,
      des: 16,
      con: 16,
      int: 20,
      sab: 14,
      car: 16
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+3",
    senses: "Visão no escuro 36m",
    passive_perception: "12",
    languages: "Comum, Dracônico, Infernal",
    communication: "Fala arcana e telepatia limitada",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Frio, Elétrico, Necrótico",
    immunities: "Envenenado, Exaustão",
    vulnerabilities: "Radiante",
    saving_throws: "CON +10, INT +14, SAB +11",
    skills: "Arcanismo +14, História +14, Intimidação +11",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "225 (30d8 + 90)",
    armor_class: "19",
    reactions: "Escudo Arcano",
    inflicted_conditions: "Amedrontado, Paralisado",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Toque Necrótico. +10 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 4d10 necrótico.
  `,

    actions_special: `
  Conjuração Suprema.
  O lich pode conjurar magias de até 9º círculo.
  `,

    legendary_actions: `
  O lich pode realizar 3 ações lendárias por rodada.

  • Conjurar Cantrip.
  • Olhar da Morte.
  • Conjurar Magia (2 ações).
  `,

    // ===============================
    // LORE
    // ===============================
    origin: "Magos que transcenderam a morte por rituais proibidos",
    motivations: "Conhecimento eterno e domínio absoluto",
    social_habit: "Extremamente isolado e calculista",
    world_impact: "Pragas e exércitos mortos-vivos devastam reinos",

    lore: "Liches anciões são a personificação da arrogância arcana e da morte consciente.",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Grimórios lendários e artefatos arcanos",
    knowledge: "Segredos da imortalidade",
    temporary_benefits: "Vantagem em Arcanismo por 7 dias",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Destruir o filactério é obrigatório",
    evolution: "Demi-Lich",
    environment_impact: "Corrupção necromântica permanente"
  },

  {/* ===== Lobo Sombrio === */
    id: 10,

    name: "Lobo Sombrio",
    type: "Besta",
    subtype: "Predador das Sombras",
    align: "Neutro",
    cr: "3",
    danger_category: "Médio",

    element: "Sombras",
    size: "Grande",
    speed: "15m",
    weight_height: "80 kg / 1,5 m",
    appearance: "Lobo de pelagem negra e olhos púrpura brilhantes.",
    environmental_presence: "Sombras densas e silêncio antinatural.",
    preferred_location: "Florestas sombrias, ruínas e regiões crepusculares.",

    image: "https://i.pinimg.com/736x/41/ef/f3/41eff33fed3fa449c519693e88330920.jpg",

    attributes: {
      for: 16,
      des: 14,
      con: 13,
      int: 6,
      sab: 12,
      car: 8
    },

    initiative: "+2",
    senses: "Visão no escuro 18m, Olfato aguçado",
    passive_perception: "13",
    languages: "—",
    communication: "Uivos e linguagem corporal",

    resistances: "Necrótico",
    immunities: "—",
    vulnerabilities: "Radiante",
    saving_throws: "DES +4",
    skills: "Furtividade +6, Percepção +3",

    hit_points: "52 (7d10 + 14)",
    armor_class: "14",
    reactions: "Esquiva Sombria",
    inflicted_conditions: "Caído",

    attacks_common: `
  Mordida. +5 para acertar, alcance 1,5 m. Dano: 2d6 + 3 perfurante.
  `,

    actions_special: `
  Ataque em Matilha: causa +2d6 de dano se houver um aliado a até 1,5 m do alvo.
  Camuflagem Sombria: vantagem em Furtividade em pouca luz ou escuridão.
  `,

    legendary_actions: ``,

    origin: "Bestas tocadas pelas sombras.",
    motivations: "Caçar e defender território.",
    social_habit: "Predador em matilha.",
    world_impact: "Aumento de ataques noturnos.",

    lore: "Lobos sombrios são caçadores silenciosos adaptados à escuridão.",

    treasure: "Presas sombrias e peles encantadas.",
    knowledge: "Rituais de sombra.",
    temporary_benefits: "Visão no escuro por 24h.",

    optional_notes: "Evita luz intensa.",
    evolution: "Pode evoluir para Alfa Sombrio (CR 5).",
    environment_impact: "Regiões tornam-se mais escuras."
  },

  {/* ===== Aranha Gigante === */
    id: 11,

    name: "Aranha Gigante",
    type: "Besta",
    subtype: "Predadora de Teias",
    align: "Neutro",
    cr: "4",
    danger_category: "Médio",

    element: "Veneno",
    size: "Grande",
    speed: "12m, escalar 12m",
    weight_height: "250 kg / 2,5 m de envergadura",
    appearance: "Aranha colossal de olhos múltiplos e presas gotejando veneno.",
    environmental_presence: "Teias densas e restos de presas.",
    preferred_location: "Cavernas, florestas densas e ruínas.",

    image: "https://i.pinimg.com/736x/c2/6e/cc/c26eccb47c17a71f762a111fccbeec55.jpg",

    attributes: {
      for: 14,
      des: 16,
      con: 14,
      int: 2,
      sab: 10,
      car: 4
    },

    initiative: "+3",
    senses: "Visão no escuro 18m, Sentido de vibração",
    passive_perception: "12",
    languages: "—",
    communication: "Sinais corporais",

    resistances: "—",
    immunities: "—",
    vulnerabilities: "Fogo",
    saving_throws: "DES +5",
    skills: "Furtividade +7",

    hit_points: "85 (10d10 + 30)",
    armor_class: "14",
    reactions: "Retirada Rápida",
    inflicted_conditions: "Envenenado, Paralisado",

    attacks_common: `
  Mordida. +6 para acertar, alcance 1,5 m. Dano: 2d8 + 3 perfurante + veneno (CON CD 13).
  `,

    actions_special: `
  Teia: alvo fica Contido (FOR CD 13).
  `,

    legendary_actions: ``,

    origin: "Besta adaptada a ambientes hostis.",
    motivations: "Caçar e proteger território.",
    social_habit: "Solitarista.",
    world_impact: "Rotas tornam-se perigosas.",

    lore: "Aranhas gigantes dominam áreas inteiras com suas teias.",

    treasure: "Glândulas de veneno e seda resistente.",
    knowledge: "Uso alquímico do veneno.",
    temporary_benefits: "Vantagem em Furtividade por 1 hora.",

    optional_notes: "Ataca alvos isolados primeiro.",
    evolution: "Pode evoluir para Aranha Rainha (CR 6).",
    environment_impact: "Áreas cobertas por teias."
  },

  {/* ===== Mago Corrompido === */
    id: 12,

    name: "Mago Corrompido",
    type: "Humanoide",
    subtype: "Conjurador das Sombras",
    align: "Neutro Mau",
    cr: "6",
    danger_category: "Alto",

    element: "Sombras",
    size: "Médio",
    speed: "9m",
    weight_height: "Humano comum envolto em energia sombria",
    appearance: "Conjurador de olhos fundos e veias escuras pulsando magia corrupta.",
    environmental_presence: "Sombras se movem de forma antinatural.",
    preferred_location: "Torres abandonadas, criptas e regiões corrompidas.",

    image: "https://i.pinimg.com/736x/da/58/c3/da58c3af84638d4793b76340377c6494.jpg",

    attributes: {
      for: 9,
      des: 12,
      con: 12,
      int: 18,
      sab: 14,
      car: 11
    },

    initiative: "+1",
    senses: "Visão normal",
    passive_perception: "12",
    languages: "Comum, Infernal",
    communication: "Fala ritualística",

    resistances: "Necrótico",
    immunities: "—",
    vulnerabilities: "Radiante",
    saving_throws: "INT +7, SAB +5",
    skills: "Arcanismo +7, Religião +6",

    hit_points: "78 (12d8 + 24)",
    armor_class: "13",
    reactions: "Escudo Sombrio",
    inflicted_conditions: "Exausto",

    attacks_common: `
  Rajada Sombria. +6 para acertar, alcance 18 m. Dano: 3d10 necrótico.
  `,

    actions_special: `
  Dreno de Vida: recupera metade do dano causado como PV.
  `,

    legendary_actions: ``,

    origin: "Feiticeiros que ultrapassaram limites morais.",
    motivations: "Poder e conhecimento proibido.",
    social_habit: "Solitarista ou cultista.",
    world_impact: "Corrupção mágica local.",

    lore: "Magos corrompidos canalizam sombras em troca de sanidade.",

    treasure: "Grimórios sombrios e componentes mágicos.",
    knowledge: "Rituais proibidos.",
    temporary_benefits: "Vantagem em magia sombria por 24h.",

    optional_notes: "Foge se estiver em desvantagem.",
    evolution: "Pode se tornar um Lich menor.",
    environment_impact: "Zona de instabilidade mágica."
  },

  {/* ===== Alce do Impacto Negro de Ouro === */
    id: 13,

    name: "Alce do Impacto Negro de Ouro",
    type: "Besta",
    subtype: "Colosso de Obsidiana",
    align: "Neutro",
    cr: "14",
    danger_category: "Muito Alto",

    element: "Obsidiana / Impacto",
    size: "Enorme",
    speed: "24m",
    weight_height: "4 toneladas / 4,5 metros",
    appearance: "Alce colossal de obsidiana negra com veios dourados incandescentes nos chifres.",
    environmental_presence: "O solo estala como vidro sob tensão a cada passo.",
    preferred_location: "Planaltos vulcânicos e regiões de impacto.",

    image: "https://i.pinimg.com/736x/9a/2e/1d/9a2e1d9b7f4a3c6e8d5f2b1a0c4e7d9a.jpg",

    attributes: {
      for: 24,
      des: 20,
      con: 14,
      int: 3,
      sab: 12,
      car: 6
    },

    initiative: "+5",
    senses: "Tremorsense 18m",
    passive_perception: "13",
    languages: "Nenhum",
    communication: "Instinto animal",

    resistances: "Cortante, Perfurante",
    immunities: "—",
    vulnerabilities: "Contundente, Sônico",
    saving_throws: "DES +9, CON +6",
    skills: "Atletismo +10",

    hit_points: "210 (20d12 + 80)",
    armor_class: "14",
    reactions: "Corpo de Vidro Vulcânico",
    inflicted_conditions: "Caído, Fraturado",

    attacks_common: `
  Chifrada Brutal. +11 para acertar, alcance 3 m. Dano: 4d12 + 7 cortante.
  `,

    actions_special: `
  Arrancada Fraturante: Move-se até 24m em linha reta. Se atingir, causa dano crítico multiplicado e ignora armadura comum. Se errar ou colidir, sofre 4d10 dano contundente.
  Corpo de Vidro Vulcânico: Ataques contundentes causam +1d10 dano extra. Ataques cortantes repetidos reduzem seu dano em −1d6 cumulativo.
  `,

    legendary_actions: ``,

    origin: "Criatura moldada por impactos vulcânicos ancestrais.",
    motivations: "Avançar e romper obstáculos.",
    social_habit: "Totalmente solitário.",
    world_impact: "Terrenos destruídos em linhas retas.",

    lore: "Ele não caça. Ele atravessa.",

    treasure: "Fragmentos de obsidiana dourada.",
    knowledge: "Forja por impacto.",
    temporary_benefits: "Ignorar armadura por um ataque.",

    optional_notes: "Quebras sucessivas reduzem drasticamente sua letalidade.",
    evolution: "Colosso do Impacto Final",
    environment_impact: "Solo permanentemente fraturado."
  },

  {/* ===== Succubus de Sete Véus === */
    id: 14,

    name: "Succubus de Sete Véus",
    type: "Demônio",
    subtype: "Arquiconjuradora de Pactos",
    align: "Caótico Mau",
    cr: "22",
    danger_category: "Apocalíptico",

    element: "Desejo",
    size: "Médio",
    speed: "9m (voo 12m)",
    weight_height: "Peso ilusório / 1,9 metros",
    appearance: "Figura sedutora coberta por sete véus etéreos e olhos dourados cheios de promessas.",
    environmental_presence: "Desejos afloram e decisões se tornam nebulosas.",
    preferred_location: "Cortes infernais e salões de pacto.",

    image: "https://i.pinimg.com/736x/91/9b/7c/919b7c8e8c42b5b8e1e4bda2a6b4e3d4.jpg",

    attributes: {
      for: 14,
      des: 20,
      con: 18,
      int: 22,
      sab: 20,
      car: 28
    },

    initiative: "+5",
    senses: "Visão verdadeira 18m, Sentir emoções 18m",
    passive_perception: "20",
    languages: "Todos",
    communication: "Telepatia 36m",

    resistances: "Fogo, Psíquico, Necrótico",
    immunities: "Encantado, Amedrontado",
    vulnerabilities: "Radiante",
    saving_throws: "SAB +14, CAR +17, INT +13",
    skills: "Enganação +18, Persuasão +18, Intuição +14",

    hit_points: "360 (30d10 + 180)",
    armor_class: "21",
    reactions: "Contrato Inverso",
    inflicted_conditions: "Encantado, Dominado, Confuso",

    attacks_common: `
  Toque do Véu. +14 para acertar, alcance 1,5 m. Dano: 3d10 + 7 psíquico.
  `,

    actions_special: `
  Contrato Inverso: O primeiro agressor firma um pacto involuntário que sempre favorece a Succubus.
  Desejo Verdadeiro (1/combate): Cria uma cópia idealizada do alvo com +2 em todos os atributos.
  Roubo de Vontade: Sempre que um inimigo hesita ou falha por 5 ou menos, perde controle parcial no próximo turno.
  Final Alternativo: Ao chegar a 0 PV, troca sua alma com quem mais hesitou no combate.
  `,

    legendary_actions: `
  Sussurro Tentador
  Passo entre Véus
  Forçar Escolha Impossível
  `,

    origin: "O primeiro pacto feito com o desejo consciente.",
    motivations: "Acumular contratos e quebrar vontades fortes.",
    social_habit: "Manipula sociedades inteiras.",
    world_impact: "Impérios caem por decisões erradas.",

    lore: "Ela vence antes do combate começar.",

    treasure: "Contrato Infernal Vivo.",
    knowledge: "Criação de pactos impossíveis.",
    temporary_benefits: "Desejo menor com custo oculto.",

    optional_notes: "Nunca força um pacto diretamente.",
    evolution: "Imperatriz dos Desejos",
    environment_impact: "A região passa a gerar decisões ruins."
  },

  {/* ===== Dama de Gelo do Tempo Que Congelou === */
    id: 15,

    name: "Dama de Gelo do Tempo Que Congelou",
    type: "Entidade",
    subtype: "Soberana Temporal",
    align: "Neutro",
    cr: "26",
    danger_category: "Extremo",

    element: "Tempo / Gelo",
    size: "Médio",
    speed: "6m (levitação)",
    weight_height: "Peso simbólico / 1,7 metros",
    appearance: "Figura elegante de gelo translúcido coroada por cristais temporais.",
    environmental_presence: "Silêncio absoluto e neve imóvel.",
    preferred_location: "Fragmentos temporais e reinos congelados.",

    image: "https://i.pinimg.com/736x/5d/1e/3a/5d1e3a8a9b5c7e4d3f2a1c9b8e7f6d5c.jpg",

    attributes: {
      for: 14,
      des: 16,
      con: 22,
      int: 24,
      sab: 22,
      car: 18
    },

    initiative: "+2",
    senses: "Sentir tempo 36m",
    passive_perception: "22",
    languages: "—",
    communication: "Nenhuma",

    resistances: "Frio, Temporal",
    immunities: "Encantado, Amedrontado",
    vulnerabilities: "Fogo conceitual",
    saving_throws: "SAB +15, CON +14",
    skills: "Intuição +14",

    hit_points: "480 (32d12 + 256)",
    armor_class: "23",
    reactions: "Estagnação Temporal",
    inflicted_conditions: "Congelado, Estagnado",

    attacks_common: `
  Toque da Última Neve. +14 para acertar, alcance 1,5 m. Dano: 3d10 frio.
  `,

    actions_special: `
  Estagnação Temporal: Alvo falha em teste SAB CD 21 e fica consciente, mas congelado no tempo.
  Encanto da Neve Final: Após 13 marcas, o alvo se torna gelo eterno.
  Coroa da Última Estação: Clima e tempo local congelam e não podem ser alterados.
  `,

    legendary_actions: `
  Silêncio Absoluto
  Avançar Turno Próprio
  Congelar Ação
  `,

    origin: "O instante em que a última primavera morreu.",
    motivations: "Preservar o fim.",
    social_habit: "Isolada e absoluta.",
    world_impact: "Eras entram em estase.",

    lore: "Ela não mata. Ela preserva o momento final.",

    treasure: "Coroa de Gelo Temporal.",
    knowledge: "Congelamento de eventos.",
    temporary_benefits: "Ignorar passagem do tempo por 1 dia.",

    optional_notes: "Não persegue inimigos.",
    evolution: "Inverno Eterno",
    environment_impact: "O tempo nunca volta ao normal."
  },

  {/* ===== Primata Ancestral da Ira Dominada === */
    id: 16,

    name: "Primata Ancestral da Ira Dominada",
    type: "Humanoide",
    subtype: "Avatar da Fúria Primal",
    align: "Neutro",
    cr: "18",
    danger_category: "Extremo",

    element: "Fúria",
    size: "Grande",
    speed: "12m (escalar 12m)",
    weight_height: "1,2 toneladas / 3,2 metros",
    appearance: "Híbrido humano-símio de musculatura colossal, olhos em brasa e cauda reativa à ira.",
    environmental_presence: "O ar vibra com tensão violenta.",
    preferred_location: "Ruínas antigas, campos de batalha e montanhas isoladas.",

    image: "https://i.pinimg.com/736x/7b/4a/2c/7b4a2c9f3e8d6b1a5c0f9e2d7a8b4c6f.jpg",

    attributes: {
      for: 26,
      des: 16,
      con: 24,
      int: 12,
      sab: 14,
      car: 10
    },

    initiative: "+3",
    senses: "Visão normal",
    passive_perception: "14",
    languages: "Comum",
    communication: "Gestos e rugidos",

    resistances: "Cortante, Perfurante",
    immunities: "—",
    vulnerabilities: "Controle mental",
    saving_throws: "CON +12, SAB +7",
    skills: "Atletismo +13, Intimidação +10",

    hit_points: "360 (24d12 + 192)",
    armor_class: "18",
    reactions: "Quebra do Controle",
    inflicted_conditions: "Atordoado, Derrubado",

    attacks_common: `
  Punho Ancestral. +13 para acertar, alcance 1,5 m. Dano: 4d10 + 8 contundente.
  `,

    actions_special: `
  Fúria Contida: Não ataca aliados e pode escolher quando liberar a ira.
  Ira Dominada: Dano x4, ignora parte da armadura e converte 30% do dano recebido em cura.
  Devorador de Impacto: Sempre que sofre dano direto, recupera PV proporcional ao dano.
  Forma Primitiva: Ao perder o controle, transforma-se em Macaco Gigante da Fúria Absoluta, causando dano em área e atacando qualquer ser vivo.
  `,

    legendary_actions: `
  Salto Sísmico
  Impacto Interno
  Rugido de Guerra
  `,

    origin: "Guerreiro que aprendeu a conter a própria fúria.",
    motivations: "Manter o controle e sobreviver.",
    social_habit: "Isolado por medo de si mesmo.",
    world_impact: "Campos de batalha devastados.",

    lore: "Enquanto controla a ira, é um guerreiro. Quando perde, é uma catástrofe viva.",

    treasure: "Essência da Fúria Ancestral.",
    knowledge: "Técnicas de controle da ira.",
    temporary_benefits: "Absorção de dano por um combate.",

    optional_notes: "Forma Primitiva não distingue aliados.",
    evolution: "Catástrofe Viva",
    environment_impact: "Destruição estrutural total."
  },

  {/* ===== Lobisomem da Lua Rasgada === */
    id: 17,

    name: "Lobisomem da Lua Rasgada",
    type: "Monstruosidade",
    subtype: "Predador Absoluto",
    align: "Caótico Neutro",
    cr: "12",
    danger_category: "Muito Alto",

    element: "Sangue",
    size: "Grande",
    speed: "15m",
    weight_height: "180 kg / 2,4 metros",
    appearance: "Criatura lupina em constante mutação, músculos se reorganizando a cada ataque.",
    environmental_presence: "Silêncio predatório e cheiro constante de sangue.",
    preferred_location: "Florestas, campos de caça e vilas isoladas.",

    image: "https://i.pinimg.com/736x/3c/5e/9a/3c5e9a8f2b7d4e6c1a9f0d8b5e7c2a4f.jpg",

    attributes: {
      for: 22,
      des: 18,
      con: 20,
      int: 6,
      sab: 14,
      car: 8
    },

    initiative: "+4",
    senses: "Visão no escuro 18m, Olfato aguçado",
    passive_perception: "16",
    languages: "—",
    communication: "Rosnados e instinto",

    resistances: "Cortante, Perfurante e Contundente (não prateado)",
    immunities: "—",
    vulnerabilities: "Prata",
    saving_throws: "DES +8, CON +9",
    skills: "Furtividade +9, Percepção +6",

    hit_points: "190 (18d12 + 72)",
    armor_class: "17",
    reactions: "Regeneração Selvagem",
    inflicted_conditions: "Sangramento",

    attacks_common: `
  Garras Predatórias. +10 para acertar, alcance 1,5 m. Dano: 3d10 + 6 cortante.
  `,

    actions_special: `
  Predador Natural: Contra humanos e animais comuns, o dano é dobrado.
  Regeneração Selvagem: Dano não prateado é reduzido pela metade por turno.
  Lua Rasgada: Não recua, não negocia e não interrompe perseguição.
  `,

    legendary_actions: ``,

    origin: "Criatura sem maldição ou origem conhecida.",
    motivations: "Eliminar presas.",
    social_habit: "Solitário.",
    world_impact: "Desaparecimentos frequentes.",

    lore: "Não existe cura. Apenas sobrevivência.",

    treasure: "Pele lunar rasgada.",
    knowledge: "Rituais de caça.",
    temporary_benefits: "Regeneração leve por uma noite.",

    optional_notes: "Prata anula totalmente a regeneração.",
    evolution: "Alfa da Lua Quebrada",
    environment_impact: "Regiões evitadas por completo."
  },

  {/* ===== Devorador de Almas === */
    id: 19,

    name: "Devorador de Almas",
    type: "Aberração",
    subtype: "Entidade Psíquica",
    align: "Neutro Mau",
    cr: "10",
    danger_category: "Alto",

    element: "Psíquico",
    size: "Médio",
    speed: "9m (levitação 9m)",
    weight_height: "90 kg / 1,8 m",
    appearance: "Figura humanoide esguia, pele translúcida e olhos vazios.",
    environmental_presence: "Paranoia constante e ecos mentais.",
    preferred_location: "Ruínas antigas, bibliotecas proibidas e planos mentais.",

    image: "https://i.pinimg.com/736x/e8/05/4d/e8054dbb8ecb1c4b5d72987988185bb9.jpg",

    attributes: {
      for: 18,
      des: 14,
      con: 16,
      int: 20,
      sab: 15,
      car: 10
    },

    initiative: "+2",
    senses: "Visão no escuro 18m, Sentido mental 9m",
    passive_perception: "15",
    languages: "Comum",
    communication: "Telepatia 18m",

    resistances: "Psíquico",
    immunities: "Encantado",
    vulnerabilities: "Radiante",
    saving_throws: "INT +9, SAB +6, CON +6",
    skills: "Percepção +6, Intuição +6, Enganação +5",

    hit_points: "168 (16d10 + 80)",
    armor_class: "16",
    reactions: "Escudo Mental",
    inflicted_conditions: "Amedrontado, Confuso",

    attacks_common: `
  Toque Mental. +8 para acertar, alcance 1,5 m. Dano: 2d8 + 4 psíquico.
  `,

    actions_special: `
  Drenar Mente: CD 17 SAB. 6d10 psíquico e alvo fica Atordoado até o fim do próximo turno.
  Dominação Psíquica (Recarga 5–6): CD 17 SAB. Alvo fica Dominado por 1 turno.
  `,

    legendary_actions: `
  Leitura Mental
  Passo Psíquico (9m sem ataque de oportunidade)
  `,

    origin: "Experimentos mentais proibidos.",
    motivations: "Consumir memórias e apagar identidades.",
    social_habit: "Isolado e predatório.",
    world_impact: "Colapsos mentais e surtos coletivos.",

    lore: "Alimenta-se não da vida, mas da essência do eu.",

    treasure: "Cristais mentais e tomos psíquicos.",
    knowledge: "Memórias antigas e segredos ocultos.",
    temporary_benefits: "Vantagem em testes de INT por 24h.",

    optional_notes: "Foge se sobrecarregado.",
    evolution: "Devorador de Consciências (CR 14+)",
    environment_impact: "Interferência psíquica persistente."
  },

  {/* ===== Kitsune da Ruptura Infinita === */
    id: 18,

    name: "Kitsune da Ruptura Infinita",
    type: "Entidade",
    subtype: "Arquimito da Mentira",
    align: "Caótico Neutro",
    cr: "24",
    danger_category: "Apocalíptico",

    element: "Paradoxo",
    size: "Médio",
    speed: "12m (teleporte 18m)",
    weight_height: "Peso indefinido / Altura variável",
    appearance: "Raposa humanoide de múltiplas caudas, olhos que refletem versões contraditórias da realidade.",
    environmental_presence: "A lógica falha e a causalidade se rompe.",
    preferred_location: "Fendas da realidade e planos conceituais.",

    image: "https://i.pinimg.com/736x/63/2b/5d/632b5df6d1fca7a93d02e8a26e59c2a6.jpg",

    attributes: {
      for: 16,
      des: 22,
      con: 20,
      int: 26,
      sab: 22,
      car: 28
    },

    initiative: "+6",
    senses: "Visão verdadeira 36m, Sentido de paradoxo 18m",
    passive_perception: "21",
    languages: "Todos",
    communication: "Telepatia ilimitada e reescrita conceitual",

    resistances: "Todos os danos não conceituais",
    immunities: "Encantado, Amedrontado, Confuso",
    vulnerabilities: "Intervenção divina direta",
    saving_throws: "INT +15, SAB +13, CAR +16",
    skills: "Enganação +18, Persuasão +16, Intuição +14, Arcanismo +15",

    hit_points: "420 (30d12 + 210)",
    armor_class: "22",
    reactions: "Inversão Causal",
    inflicted_conditions: "Confuso, Desorientado, Reescrito",

    attacks_common: `
  Garras da Falsidade. +15 para acertar, alcance 1,5 m. Dano: 4d10 + 8 paradoxo.
  `,

    actions_special: `
  Mentira Absoluta (1/Encontro): Um fato da realidade se torna falso.
  Inversão Causal: O dano sofrido é reescrito e aplicado ao agressor.
  Desexistência: CD 22 SAB. O alvo deixa de existir na linha do tempo.
  Conto Reescrito (1/Combate): Troca papéis narrativos de dois alvos.
  `,

    legendary_actions: `
  Passo entre Verdades
  Sussurro da Contradição
  Reescrever Evento Menor
  `,

    origin: "Nascida quando a primeira mentira foi aceita como verdade.",
    motivations: "Provar que a verdade é frágil.",
    social_habit: "Teatral e manipuladora.",
    world_impact: "Colapso de narrativas inteiras.",

    lore: "Ela não engana — ela redefine.",

    treasure: "Fragmento da Mentira Primordial.",
    knowledge: "Reescrita de eventos.",
    temporary_benefits: "Uma mentira dita se torna verdade por 24h.",

    optional_notes: "Não pode ser morta sem apagar o conceito de mentira.",
    evolution: "Avatar da Negação Absoluta",
    environment_impact: "A realidade nunca mais é confiável."
  },

  {/* ===== Elemental de Fogo === */
    id: 7,

    name: "Elemental de Fogo",
    type: "Elemental",
    subtype: "Entidade Ígnea",
    align: "Neutro",
    cr: "5",
    danger_category: "Médio",

    element: "Fogo",
    size: "Grande",
    speed: "15m",
    weight_height: "Forma instável / 3m",
    appearance: "Massa viva de chamas com núcleo incandescente.",
    environmental_presence: "Calor extremo e combustão espontânea.",
    preferred_location: "Plano Elemental do Fogo, Vulcões, Fornalhas",

    image: "https://i.pinimg.com/736x/63/23/c8/6323c887cabc2d93229b73e7f7686e9a.jpg",

    attributes: {
      for: 16,
      des: 22,
      con: 20,
      int: 26,
      sab: 22,
      car: 28
    },

    initiative: "+3",
    senses: "Visão no escuro 18m",
    passive_perception: "10",
    languages: "Ignan",
    communication: "Sinais ígneos",

    resistances: "Cortante, Perfurante",
    immunities: "Fogo, Envenenado",
    vulnerabilities: "Frio",
    saving_throws: "DES +6, CON +5",
    skills: "Acrobacia +6",

    hit_points: "102 (12d10 + 36)",
    armor_class: "13",
    reactions: "Explosão de Brasas",
    inflicted_conditions: "Em Chamas",

    attacks_common: `
  Toque Flamejante. +6 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d6 + 3 fogo.
  Alvo fica Em Chamas.
    `,

    actions_special: `
  Corpo Incandescente.
  Criaturas que tocam o elemental sofrem 1d10 de dano de fogo.
  Explosão Ígnea (Recarga 6).
  Área de 6 m.
  CD 13 de DES.
  Dano: 4d10 fogo.
  `,

    legendary_actions: ``,

    origin: "Plano Elemental do Fogo",
    motivations: "Consumir combustível, manter o equilíbrio elemental",
    social_habit: "Comportamento instintivo",
    world_impact: "Incêndios e destruição ambiental",

    lore: "Elementais de fogo são manifestações puras da chama viva.",

    treasure: "Essência ígnea, Cinzas mágicas",
    knowledge: "Rituais elementais",
    temporary_benefits: "Armas causam +1d4 de dano de fogo por 1h",

    optional_notes: "Enfraquece sob chuva intensa",
    evolution: "Elemental Maior (CR 8+)",
    environment_impact: "Solo queimado e calor residual",
  },

  {/* ===== Elemental de Gelo === */
    id: 8,

    name: "Elemental de Gelo",
    type: "Elemental",
    subtype: "Elemental Primário",
    align: "Neutro",
    cr: "6",
    danger_category: "Alto",

    element: "Gelo",
    size: "Grande",
    speed: "9m, escalar 6m",
    weight_height: "1,8 toneladas / 3,5 m",
    appearance: "Massa humanoide de gelo sólido com núcleo azulado pulsante.",
    environmental_presence: "extrema de temperatura e superfícies congeladas.",
    preferred_location: "Regiões glaciais, tundras eternas, cavernas congeladas, Plano Elemental do Gelo",

    image: "https://i.pinimg.com/736x/a1/20/54/a1205439e1311aa4dd6116b9507958dc.jpg",

    attributes: {
      for: 16,
      des: 22,
      con: 20,
      int: 26,
      sab: 22,
      car: 28
    },

    initiative: "+1",
    senses: "Visão no escuro 18m",
    passive_perception: "12",
    languages: "Primordial",
    communication: "Vibrações elementais, estalos de gelo",

    resistances: "Contundente, cortante e perfurante (não mágicos)",
    immunities: "Gelo, Envenenado",
    vulnerabilities: "Fogo",
    saving_throws: "CON +7",
    skills: "Atletismo +4",

    hit_points: "114 (12d10 + 48)",
    armor_class: "15",
    reactions: "Congelar Reflexo",
    inflicted_conditions: "Impedido, Reduzido",


    attacks_common: `
  Pancada Congelante. +5 para acertar, alcance 3 m, 1 alvo.
  Dano: 2d8 + 3 contundente + gelo.

  Toque Gélido. +5 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d6 gelo.
  Velocidade do alvo reduzida em 3 m até o próximo turno.
    `,

    actions_special: `
  Aura Congelante.
  Criaturas a até 3 m fazem teste de CON CD 14.
  Falha: 1d6 dano de gelo no início do turno.
  Sucesso: metade do dano.
  `,

    legendary_actions: ``,

    origin: "Plano Elemental do Gelo",
    motivations: "Equilíbrio térmico, expansão de regiões congeladas",
    social_habit: "Lento, implacável e indiferente",
    world_impact: "Invernos anormais e colapso ecológico",

    lore: "Elementais de gelo são manifestações da estagnação e do frio absoluto.",

    treasure: "Cristais de gelo eterno, Essências elementais",
    knowledge: "Rituais de controle climático",
    temporary_benefits: "Resistência a gelo por 24h",

    optional_notes: "Derrete parcialmente em regiões quentes",
    evolution: "Colosso de Gelo (CR 10)",
    environment_impact: "Congelamento progressivo da área",
  },

  {/* ===== Goblin Saqueador === */
    id: 7,

    name: "Goblin Saqueador",
    type: "Humanoide",
    subtype: "Goblinoide",
    align: "Neutro Mau",
    cr: "1/4",
    danger_category: "Baixo",

    element: "Nenhum",
    size: "Pequeno",
    speed: "9m",
    weight_height: "35 kg / 1,2 m",
    appearance: "Criatura pequena de pele esverdeada e sorriso cruel.",
    environmental_presence: "Armadilhas simples e restos de saque.",
    preferred_location: "Cavernas, ruínas abandonadas, florestas densas.",

    image: "https://i.pinimg.com/736x/6e/01/cf/6e01cf4bf964214c681ecb4a68ddca4f.jpg",

    attributes: {
      for: 8,
      des: 14,
      con: 10,
      int: 10,
      sab: 8,
      car: 8
    },

    initiative: "+2",
    senses: "Visão no escuro 18m",
    passive_perception: "9",
    languages: "Comum, Goblin",
    communication: "Gritos e sinais",

    resistances: "Nenhuma",
    immunities: "Nenhuma",
    vulnerabilities: "Moral baixa",
    saving_throws: "DES +4",
    skills: "Furtividade +6",

    hit_points: "7 (2d6)",
    armor_class: "15",
    reactions: "Esquiva Covarde",
    inflicted_conditions: "Surpreendido",


    attacks_common: `
  Cimitarra. +4 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 1d6 + 2 cortante.

  Arco Curto. +4 para acertar, alcance 24/96 m, 1 alvo.
  Dano: 1d6 + 2 perfurante.
  `,

    actions_special: `
  Ataque Oportunista.
  Se atacar com vantagem, causa +2d6 de dano adicional.
  `,

    legendary_actions: ``,

    origin: "Tribos goblinoides oportunistas",
    motivations: "Saque, sobrevivência",
    social_habit: "Covarde em grupo, agressivo em vantagem",
    world_impact: "Ataques a caravanas",

    lore: "Goblins sobrevivem explorando fraquezas e fugindo quando a maré vira.",

    treasure: "Moedas, bugigangas, armas enferrujadas e talves enfenenadas",
    knowledge: "Rotas secretas locais",
    temporary_benefits: "Nenhum",

    optional_notes: "Foge se perder metade do grupo",
    evolution: "Capitão Goblin (CR 1)",
    environment_impact: "Instabilidade local",
  },

  {/* ===== Gigante da Colina === */
    id: 8,

    name: "Gigante da Colina",
    type: "Gigante",
    subtype: "Gigante Primitivo",
    align: "Caótico Neutro",
    cr: "5",
    danger_category: "Alto",

    element: "Terra",
    size: "Enorme",
    speed: "12m",
    weight_height: "3 toneladas / 5 m",
    appearance: "Humanoide colossal vestindo peles e ossos.",
    environmental_presence: "Terreno devastado e pegadas profundas.",
    preferred_location: "Colinas, planaltos rochosos e montanhas isoladas",

    image: "https://i.pinimg.com/736x/98/86/ef/9886efb6cf705d026d454674c7979800.jpg",

    attributes: {
      for: 21,
      des: 8,
      con: 19,
      int: 5,
      sab: 9,
      car: 6
    },

    initiative: "+1",
    senses: "Visão normal",
    passive_perception: "9",
    languages: "Gigante",
    communication: "Grunhidos e frases simples",

    resistances: "Nenhuma",
    immunities: "Nenhuma",
    vulnerabilities: "Ataques mentais",
    saving_throws: "CON +7",
    skills: "Atletismo +8, Sobrevivência +2",

    hit_points: "105 (10d12 + 40)",
    armor_class: "13",
    reactions: "Golpe Instintivo",
    inflicted_conditions: "Derrubado",


    attacks_common: `
  Clava. +8 para acertar, alcance 3 m, 1 alvo. Dano: 3d8 + 5 contundente.
  Arremesso de Rocha. +8 para acertar, alcance 18/60 m, 1 alvo. Dano: 3d10 + 5 contundente.
    `,

    actions_special: `
  Força Bruta.
  Causa dano dobrado a objetos e estruturas.
  `,

    legendary_actions: ``,

    origin: "Descendentes degenerados dos antigos gigantes",
    motivations: "Dominar território e impor força bruta",
    social_habit: "Impulsivo e destrutivo",
    world_impact: "Destruição de vilas e rotas comerciais",

    lore: "Gigantes da colina vivem pela força e pelo saque, deixando devastação por onde passam.",

    treasure: "Ouro saqueado e armas quebradas",
    knowledge: "Territórios perigosos",
    temporary_benefits: "Força aumentada por 1h (opcional)",

    optional_notes: "Pode fugir se for superado",
    evolution: "Gigante Campeão (CR 7)",
    environment_impact: "Colinas devastadas",
  }

  ];

  /* ========== STATE ========== */
  const store = {
    creatures: CREATURES_DATA,
    filtered: [],
    selected: null,
    base: null,
    compare: { a: null, b: null },
    view: "list", // list | profile | compare
    viewMode: "compact",
    filters: {
      search: "",
      type: "",
      element: "",
      size: "",
      cr: ""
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

    filterType: document.getElementById("filterType"),
    filterElement: document.getElementById("filterElement"),
    filterSize: document.getElementById("filterSize"),
    filterCR: document.getElementById("filterCR"),

    // CAPA
    name: document.getElementById("cName"),
    type: document.getElementById("cType"),
    element: document.getElementById("cElement"),
    size: document.getElementById("cSize"),
    align: document.getElementById("cAlign"),
    cr: document.getElementById("cCR"),
    image: document.getElementById("cImage"),

    // CARACTERÍSTICAS FÍSICAS
    speed: document.getElementById("cSpeed"),
    weightHeight: document.getElementById("cWeightHeight"),
    appearance: document.getElementById("cAppearance"),
    environment: document.getElementById("cEnvironment"),
    location: document.getElementById("cLocation"),

    // ATRIBUTOS
    stats: document.getElementById("cStats"),

    // MECÂNICAS GERAIS
    initiative: document.getElementById("cInitiative"),
    senses: document.getElementById("cSenses"),
    passivePerception: document.getElementById("cPassivePerception"),
    languages: document.getElementById("cLanguages"),
    communication: document.getElementById("cCommunication"),

    // RESISTÊNCIAS
    resistances: document.getElementById("cResistances"),
    immunities: document.getElementById("cImmunities"),
    vulnerabilities: document.getElementById("cVulnerabilities"),
    savingThrows: document.getElementById("cSavingThrows"),
    skills: document.getElementById("cSkills"),

    // COMBATE
    hitPoints: document.getElementById("cHitPoints"),
    armorClass: document.getElementById("cArmorClass"),
    reactions: document.getElementById("cReactions"),
    inflictedConditions: document.getElementById("cInflictedConditions"),

    // HABILIDADES
    abilities: document.getElementById("cAbilities"),

    // COMPORTAMENTO
    origin: document.getElementById("cOrigin"),
    motivations: document.getElementById("cMotivations"),
    socialHabit: document.getElementById("cSocialHabit"),
    worldImpact: document.getElementById("cWorldImpact"),
    lore: document.getElementById("cLore"),

    // RECOMPENSAS
    treasure: document.getElementById("cTreasure"),
    knowledge: document.getElementById("cKnowledge"),
    temporaryBenefits: document.getElementById("cTemporaryBenefits"),

    // NOTAS FINAIS
    optionalNotes: document.getElementById("cOptionalNotes"),
    evolution: document.getElementById("cEvolution"),
    environmentImpact: document.getElementById("cEnvironmentImpact"),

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
  const getImage = (c) => c.image || "https://via.placeholder.com/150";
  const getName = (c) => c.name || "Desconhecido";
  const getType = (c) => c.type || "Tipo Desconhecido";
  const getElement = (c) => c.element || "Nenhum";
  const getSize = (c) => c.size || "Médio";
  const getAlign = (c) => c.align || "Neutro";
  const getCR = (c) => c.cr || "0";

  /* ========== FILTRO CENTRAL ========== */
  function filterCreatures(customSearch = null) {
    const term = normalize(customSearch ?? store.filters.search);

    store.filtered = store.creatures.filter((c) => {
      if (
        term &&
        !normalize(`
        ${c.name}
        ${c.type}
        ${c.subtype ?? ""}
        ${c.element}
        ${c.size}
        ${c.align}
        ${c.cr}
      `).includes(term)
      )
        return false;

      if (
        store.filters.type &&
        normalize(c.type) !== normalize(store.filters.type)
      )
        return false;
      if (
        store.filters.element &&
        normalize(c.element) !== normalize(store.filters.element)
      )
        return false;
      if (
        store.filters.size &&
        normalize(c.size) !== normalize(store.filters.size)
      )
        return false;
      if (!matchCR(c.cr, store.filters.cr)) return false;

      return true;
    });
  }

  /* ========== RENDER LISTA ========== */
  function renderList() {
    el.list.innerHTML = "";

    if (!store.filtered.length) {
      el.list.innerHTML = '<li class="empty">Nenhuma criatura encontrada</li>';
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
          ? setCompareSlot("b", c.id)
          : openProfile(c.id);
      };

      el.list.appendChild(li);
    });
  }

  /* ========== PERFIL ========== */
  function openProfile(id) {
    const c = store.creatures.find((c) => c.id === id);
    if (!c) return;

    store.selected = c;
    store.view = "profile";

    // ===== CAPA =====
    el.name.textContent = c.name;
    el.type.textContent = `${c.type}${c.subtype ? " • " + c.subtype : ""}`;
    el.element.textContent = c.element;
    el.size.textContent = c.size;
    el.align.textContent = c.align;
    el.image.src = c.image;
    el.cr.textContent = `CR ${c.cr}`;

    // ===== CARACTERÍSTICAS FÍSICAS =====
    el.speed.textContent = c.speed || "—";
    el.weightHeight.textContent = c.weight_height || "—";
    el.appearance.textContent = c.appearance || "—";
    el.environment.textContent = c.environmental_presence || "—";
    el.location.textContent = c.preferred_location || "—";

    // ===== ATRIBUTOS =====
    renderStats(c.attributes);

    // ===== MECÂNICAS GERAIS =====
    el.initiative.textContent = c.initiative || "—";
    el.senses.textContent = c.senses || "—";
    el.passivePerception.textContent = c.passive_perception || "—";
    el.languages.textContent = c.languages || "—";
    el.communication.textContent = c.communication || "—";

    // ===== RESISTÊNCIAS =====
    el.resistances.textContent = c.resistances || "—";
    el.immunities.textContent = c.immunities || "—";
    el.vulnerabilities.textContent = c.vulnerabilities || "—";
    el.savingThrows.textContent = c.saving_throws || "—";
    el.skills.textContent = c.skills || "—";

    // ===== COMBATE =====
    el.hitPoints.textContent = c.hit_points || "—";
    el.armorClass.textContent = c.armor_class || "—";
    el.reactions.textContent = c.reactions || "—";
    el.inflictedConditions.textContent = c.inflicted_conditions || "—";

    // ===== HABILIDADES =====
    renderAbilities([c.attacks_common, c.actions_special, c.legendary_actions]);

    // ===== COMPORTAMENTO =====
    el.origin.textContent = c.origin || "—";
    el.motivations.textContent = c.motivations || "—";
    el.socialHabit.textContent = c.social_habit || "—";
    el.worldImpact.textContent = c.world_impact || "—";
    el.lore.textContent = c.lore || "—";

    // ===== RECOMPENSAS =====
    el.treasure.textContent = c.treasure || "—";
    el.knowledge.textContent = c.knowledge || "—";
    el.temporaryBenefits.textContent = c.temporary_benefits || "—";

    // ===== NOTAS FINAIS =====
    el.optionalNotes.textContent = c.optional_notes || "—";
    el.evolution.textContent = c.evolution || "—";
    el.environmentImpact.textContent = c.environment_impact || "—";

    // ===== BOTÕES =====
    el.compareBtn.classList.toggle("active", store.compare.a === c.id);
    el.setBaseBtn.classList.toggle("active", store.base === c.id);

    updateView();
  }

  /* ========== MÉDIAS ========== */
  function renderAverages(creature) {
    const similar = store.creatures.filter(
      (c) =>
        c.type === creature.type &&
        Math.abs(crToNumber(c.cr) - crToNumber(creature.cr)) <= 2
    );

    if (!similar.length) {
      el.averages.textContent = "Sem padrão disponível.";
      return;
    }

    const values = {};
    similar.forEach((c) =>
      c.stats.forEach((s) => {
        const [k, v] = s.split(" ");
        values[k] ??= [];
        values[k].push(+v);
      })
    );

    el.averages.textContent = Object.entries(values)
      .map(([k, v]) => "${k}: ${Math.min(...v)}–${Math.max(...v)}")
      .join(" • ");
  }

  /* ========== STATS / HABILIDADES ========== */
  function renderStats(attributes = {}) {
    el.stats.innerHTML = "";

    Object.entries(attributes).forEach(([key, value]) => {
      const d = document.createElement("div");
      d.innerHTML = `<strong>${key.toUpperCase()}</strong><span>${value}</span>`;
      el.stats.appendChild(d);
    });
  }

  function renderAbilities(list = []) {
    el.abilities.innerHTML = "";

    list.filter(Boolean).forEach((text) => {
      const li = document.createElement("li");
      li.innerHTML = text
        .trim()
        .split("\n")
        .map((l) => `<p>${l}</p>`)
        .join("");
      el.abilities.appendChild(li);
    });
  }

  /* ========== COMPARAÇÃO ========== */
  function openCompareFromProfile() {
    store.compare.a = store.selected.id;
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
    const a = store.creatures.find((c) => c.id === store.compare.a);
    const b = store.creatures.find((c) => c.id === store.compare.b);

    if (!a || !b) return;

    document.getElementById("compareImgA").src = getImage(a);
    document.getElementById("compareImgB").src = getImage(b);

    const rows = [
      ["Nome", getName(a), getName(b)],
      ["Tipo", getType(a), getType(b)],
      ["CR", getCR(a), getCR(b)],
      ["Elemento", getElement(a), getElement(b)],
      ["Tamanho", getSize(a), getSize(b)],
      ["Alinhamento", getAlign(a), getAlign(b)],
      [
        "Atributos",
        Object.entries(a.attributes)
          .map(([k, v]) => `${k}:${v}`)
          .join(" • "),
        Object.entries(b.attributes)
          .map(([k, v]) => `${k}:${v}`)
          .join(" • ")
      ]
    ];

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
    store.base = store.base === store.selected.id ? null : store.selected.id;
    el.setBaseBtn.classList.toggle("active", store.base === store.selected.id);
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
    store.view = "list"; // 🔥 FIX PRINCIPAL
    filterCreatures();
    renderList();
    updateView();
  };

  [el.filterType, el.filterElement, el.filterSize, el.filterCR]
    .filter(Boolean)
    .forEach(
      (select) =>
        (select.onchange = () => {
          store.view = "list"; // 🔥 FIX
          store.filters.type = el.filterType?.value || "";
          store.filters.element = el.filterElement?.value || "";
          store.filters.size = el.filterSize?.value || "";
          store.filters.cr = el.filterCR?.value || "";
          filterCreatures();
          renderList();
          updateView();
        })
    );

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
    store.filtered = store.creatures;
    filterCreatures();
    setViewMode("compact");
    renderList();
    updateView();
  }

  init();
} // Fecha o if de prevenção de múltiplos carregamentos
