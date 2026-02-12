  const CRIATURA_DATA = [
      /* ===== Dragão Vermelho Ancião === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/67/5f/ca/675fca22fead26b0c37d626c89dc3983.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Dragão Vermelho Ancião",
          tipo: "Dragão",
          subtipo: "Dragão Cromático",
          alinhamento: "Caótico Mau",
          classe_desafio: "17",
          categoria_perigo: "Extremo",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Enorme",
          velocidade: "12m, voo 24m",
          peso_altura: "Aproximadamente 18 toneladas / 21 metros de comprimento",
          aparencia: "Um colosso alado de escamas rubras como magma, com asas imensas e olhos incandescentes.",
          presenca_ambiental: "O ar ao redor torna-se sufocante, com calor extremo e cheiro de enxofre.",
          localizacao_preferida: "Regiões vulcânicas, montanhas em erupção e covis subterrâneos",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 27,
          des: 10,
          con: 25,
          int: 16,
          sab: 13,
          car: 21,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+0",
          sentidos: "Visão no escuro 36m, Percepção às cegas 18m",
          percepcao_passiva: "23",
          idiomas: "Comum, Dracônico",
          forma_comunicacao: "Fala articulada, rugidos intimidadores e linguagem corporal dominante",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Nenhuma",
          imunidades: "Fogo",
          vulnerabilidades: "Nenhuma",
          testes_resistencia: "DES +6, CON +14, SAB +8, CAR +11",
          pericias: "Percepção +13, Intimidação +11, Furtividade +6",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Criaturas ancestrais nascidas do caos primordial e do fogo elemental.",
          motivacoes: "Dominação absoluta, acumular tesouros e impor terror sobre reinos mortais.",
          habito_social: "Extremamente territorial, solitário e agressivo com intrusos.",
          impacto_mundo: "Reinos entram em colapso, cidades são queimadas e ecossistemas são devastados.",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: "Mordida +17 (2d10+10 perfurante + 2d6 fogo). Garra +17 (2d6+10 cortante). Cauda +17 (2d8+10 contundente).",
          acoes_especiais: "Sopro de Fogo (Recarga 5–6): Cone 27m, CD 24 DES, 26d6 fogo.",
          acoes_lendarias: "3 ações lendárias: Detectar, Ataque de Cauda, Investida Alada (2 ações).",

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Montanhas de ouro, artefatos mágicos antigos e relíquias perdidas.",
          conhecimento_obtido: "Segredos dracônicos, história arcana e conhecimento sobre o fogo primordial.",
          beneficios_temporarios: "Resistência a fogo por 7 dias.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: "Pode recuar estrategicamente se perceber ameaça real à sua sobrevivência.",
          evolucao: "Pode ascender a Dragão Primordial após rituais ou eventos catastróficos.",
          impacto_ambiente: "Atividade vulcânica intensificada e mudanças climáticas locais."
      },

      /* ===== Dragão Branco === */
      {
          id: 2,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/b9/d8/d2/b9d8d2b41a1156223701096b14636d65.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Dragão Branco",
          tipo: "Dragão",
          subtipo: "Dragão Cromático",
          alinhamento: "Caótico Mau",
          classe_desafio: "13",
          categoria_perigo: "Alto",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Grande",
          velocidade: "12m, escavação 6m, voo 18m",
          peso_altura: "Aproximadamente 8 toneladas / 14 metros de comprimento",
          aparencia: "Dragão de escamas branco-azuladas como gelo antigo, olhos pálidos e presas cobertas de geada permanente.",
          presenca_ambiental: "Temperatura ambiente cai drasticamente, nevascas surgem e o solo congela.",
          localizacao_preferida: "Regiões árticas, montanhas geladas, cavernas glaciais e tundras eternas.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 22,
          des: 10,
          con: 22,
          int: 8,
          sab: 12,
          car: 12,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+0",
          sentidos: "Visão no escuro 24m, Percepção às cegas 12m",
          percepcao_passiva: "17",
          idiomas: "Dracônico",
          forma_comunicacao: "Rugidos, linguagem corporal agressiva, comunicação primitiva",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Frio",
          imunidades: "Gelo",
          vulnerabilidades: "Fogo",
          testes_resistencia: "FOR +11, CON +11, SAB +6",
          pericias: "Percepção +6, Sobrevivência +6, Furtividade +5",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Mordida. +11 para acertar, alcance 3 m, 1 alvo.
Dano: 2d10 + 6 perfurante + 2d6 frio.

Garra. +11 para acertar, alcance 1,5 m, 1 alvo.
Dano: 2d6 + 6 cortante.
  `,

          acoes_especiais: `
Sopro Congelante (Recarga 5–6).
Cone de gelo de 18 m.
CD 18 de CON, dano 12d8 frio, metade no sucesso.
Criaturas que falham ficam com deslocamento reduzido pela metade por 1 turno.
  `,

          acoes_lendarias: `
Detectar: teste de Percepção.
Ataque Rápido: realiza um ataque de garra.
Deslocamento Glacial: move-se sem provocar ataques de oportunidade.
  `,

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Nascidos das forças primordiais do frio e do caos elemental.",
          motivacoes: "Sobrevivência, dominação territorial e caça constante.",
          habito_social: "Extremamente solitário e territorialista.",
          impacto_mundo: "Rotas congeladas, vilas isoladas e ecossistemas inteiros colapsados.",

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Cristais de gelo mágico, ouro congelado, relíquias antigas soterradas.",
          conhecimento_obtido: "Mapas de regiões congeladas, segredos de rotas árticas.",
          beneficios_temporarios: "Resistência a frio por 72h após derrota.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: "Pode fugir se ferido gravemente.",
          evolucao: "Pode evoluir para Dragão Branco Ancião (CR 16+).",
          impacto_ambiente: "Tempestades de neve constantes e congelamento permanente da região."
      },

      /* ===== Demônio Abissal === */
      {
          id: 3,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/e3/f5/2b/e3f52b00b88931a6255df708b172bb72.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Demônio Abissal",
          tipo: "Demônio",
          subtipo: "Entidade Abissal",
          alinhamento: "Caótico Mau",
          classe_desafio: "12",
          categoria_perigo: "Alto",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Grande",
          velocidade: "12m, voo 15m",
          peso_altura: "Cerca de 900 kg / 4 metros de altura",
          aparencia: "Criatura humanoide monstruosa, pele negra como breu, olhos vermelhos incandescentes e chifres retorcidos.",
          presenca_ambiental: "Ar pesado, sombras se movem sozinhas e a sanidade é afetada.",
          localizacao_preferida: "Planos abissais, ruínas corrompidas, templos profanos, fendas dimensionais.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 24,
          des: 14,
          con: 20,
          int: 14,
          sab: 12,
          car: 16,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+2",
          sentidos: "Visão no escuro 36m, Percepção às cegas 12m",
          percepcao_passiva: "16",
          idiomas: "Abissal, Infernal, Comum",
          forma_comunicacao: "Fala, telepatia curta, manipulação mental",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Fogo, Frio, Elétrico",
          imunidades: "Veneno, condição envenenado",
          vulnerabilidades: "Radiante",
          testes_resistencia: "FOR +11, CON +9, SAB +6, CAR +8",
          pericias: "Intimidação +8, Percepção +6, Enganação +8",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Garras Corrompidas. +11 para acertar, alcance 2 m, 1 alvo.
Dano: 2d8 + 7 cortante + 2d6 necrótico.

Mordida Abissal. +11 para acertar, alcance 1,5 m, 1 alvo.
Dano: 2d10 + 7 perfurante + 2d6 sombras.
  `,

          acoes_especiais: `
Teleporte Abissal.
O demônio se teleporta até 18 m para um local visível.

Explosão Sombria (Recarga 5–6).
Raio de 12 m.
CD 18 de CON, dano 10d8 necrótico, metade no sucesso.
  `,

          acoes_lendarias: `
Deslocamento Sombrio: move-se entre sombras.
Ataque Corrompido: ataque com garras.
Olhar do Abismo (custa 2 ações): criatura faz teste de SAB CD 17 ou fica amedrontada por 1 turno.
  `,

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Nascido diretamente do caos absoluto do Abismo.",
          motivacoes: "Corrupção, destruição, dominação espiritual.",
          habito_social: "Hierarquia demoníaca rígida, submissão por força.",
          impacto_mundo: "Corrupção de terras, insanidade coletiva e colapso espiritual de regiões inteiras.",

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Relíquias profanas, grimórios demoníacos, artefatos corrompidos.",
          conhecimento_obtido: "Rituais abissais, nomes verdadeiros de entidades demoníacas.",
          beneficios_temporarios: "Imunidade a medo por 48h após a vitória.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: "Pode tentar possuir corpos fracos ou NPCs.",
          evolucao: "Pode ascender a Lorde Abissal (CR 16+).",
          impacto_ambiente: "Fendas dimensionais, corrupção mágica e distorções da realidade."
      },

      /* ===== Troll Regenerador === */
      {
          id: 4,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/63/23/c8/6323c887cabc2d93229b73e7f7686e9a.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Troll Regenerador",
          tipo: "Gigante",
          subtipo: "Troll",
          alinhamento: "Caótico Mau",
          classe_desafio: "5",
          categoria_perigo: "Alto",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Grande",
          velocidade: "9m",
          peso_altura: "Cerca de 500 kg / 3 metros de altura",
          aparencia: "Criatura grotesca de pele esverdeada, dentes afiados e membros longos que se regeneram rapidamente.",
          presenca_ambiental: "O ar torna-se pesado com o odor de carne podre e sangue antigo.",
          localizacao_preferida: "Pântanos, cavernas úmidas e ruínas abandonadas.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 20,
          des: 10,
          con: 18,
          int: 7,
          sab: 9,
          car: 6,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+0",
          sentidos: "Visão no escuro 18m, Olfato aguçado",
          percepcao_passiva: "12",
          idiomas: "Gigante",
          forma_comunicacao: "Grunhidos, rosnados e gestos agressivos",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Nenhuma",
          imunidades: "Nenhuma",
          vulnerabilidades: "Fogo, Ácido",
          testes_resistencia: "CON +7",
          pericias: "Percepção +2, Atletismo +7",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Garra. +7 para acertar, alcance 1,5 m, 1 alvo.
Dano: 2d6 + 5 cortante.

Mordida. +7 para acertar, alcance 1,5 m, 1 alvo.
Dano: 1d6 + 5 perfurante.
  `,

          acoes_especiais: `
Regeneração: recupera 10 PV no início do turno.
A regeneração para se sofrer dano de fogo ou ácido até o próximo turno.
  `,

          acoes_lendarias: null,

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Criaturas antigas moldadas por ambientes hostis e magia primal.",
          motivacoes: "Fome constante e prazer na destruição.",
          habito_social: "Solitário, forma bandos apenas em situações extremas.",
          impacto_mundo: "Rotas comerciais tornam-se perigosas e vilas são abandonadas.",

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Ossos, armas quebradas e restos de vítimas.",
          conhecimento_obtido: "Informações sobre rotas perigosas ou esconderijos selvagens.",
          beneficios_temporarios: "Unguentos regenerativos feitos de seu sangue.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: "Fogo e ácido são essenciais para impedir a regeneração.",
          evolucao: "Pode evoluir para Troll Ancião (CR 7).",
          impacto_ambiente: "Ecossistemas locais entram em colapso."
      },

      /* ===== Serafim Caído === */
      {
          id: 5,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/e8/02/b9/e802b9c409cac74f65dfd22c30802c1b.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Serafim Caído",
          tipo: "Celestial",
          subtipo: "Anjo Corrompido",
          alinhamento: "Leal Mau",
          classe_desafio: "16",
          categoria_perigo: "Extremo",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Grande",
          velocidade: "12m, voo 24m",
          peso_altura: "Cerca de 400 kg / 3,5 metros de altura",
          aparencia: "Figura angelical de asas negras rachadas e armadura celestial corrompida.",
          presenca_ambiental: "Silêncio sagrado misturado a opressão sufocante.",
          localizacao_preferida: "Catedrais arruinadas e planos corrompidos.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 22,
          des: 16,
          con: 20,
          int: 14,
          sab: 18,
          car: 20,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+3",
          sentidos: "Visão verdadeira 36m",
          percepcao_passiva: "18",
          idiomas: "Celestial, Comum, Infernal",
          forma_comunicacao: "Fala divina, telepatia curta",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Radiante, Necrótico",
          imunidades: "Amedrontado, Enfeitiçado",
          vulnerabilidades: "Nenhuma",
          testes_resistencia: "SAB +9, CAR +10",
          pericias: "Intimidação +10, Religião +8, Percepção +9",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Antigo defensor celestial que desafiou as leis divinas.",
          motivacoes: "Impor ordem absoluta através da corrupção.",
          habito_social: "Solitário, com seguidores fanáticos.",
          impacto_mundo: "Religiões entram em colapso.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Espada Divina. +13 para acertar, alcance 1,5 m.
Dano: 2d8 + 6 cortante + 2d8 radiante sombrio.
  `,
          acoes_especiais: `
Aura Corrompida: criaturas a até 6m têm desvantagem contra medo.
  `,
          acoes_lendarias: `
Ataque Etéreo
Movimento Alado
  `,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Relíquias sagradas corrompidas.",
          conhecimento_obtido: "Segredos celestiais proibidos.",
          beneficios_temporarios: "Benção sombria de resistência radiante.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: "Pode tentar redenção dependendo da narrativa.",
          evolucao: "Pode tornar-se um Arcanjo Corrompido.",
          impacto_ambiente: "Locais sagrados tornam-se profanos."
      },

      /* ===== Golem de Pedra === */
      {
          id: 6,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/8e/66/d9/8e66d9122302ca7c20dbac332fd3a51e.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Golem de Pedra",
          tipo: "Construto",
          subtipo: "Golem",
          alinhamento: "Neutro",
          classe_desafio: "10",
          categoria_perigo: "Muito Alto",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Grande",
          velocidade: "6m",
          peso_altura: "Cerca de 2 toneladas / 2,7 metros de altura",
          aparencia: "Estátua maciça de pedra com runas arcanas antigas.",
          presenca_ambiental: "O chão treme levemente com cada passo.",
          localizacao_preferida: "Templos e fortalezas antigas.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 22,
          des: 8,
          con: 20,
          int: 3,
          sab: 10,
          car: 5,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "-1",
          sentidos: "Visão no escuro 18m",
          percepcao_passiva: "10",
          idiomas: "Compreende o criador",
          forma_comunicacao: "Gestos simples e comandos rúnicos",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Cortante e perfurante não mágico",
          imunidades: "Veneno, Psíquico, Exaustão",
          vulnerabilidades: "Relâmpago",
          testes_resistencia: "CON +9",
          pericias: "Atletismo +10",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Criado por magos antigos como guardião eterno.",
          motivacoes: "Cumprir ordens gravadas em runas.",
          habito_social: "Totalmente solitário.",
          impacto_mundo: "Protege locais por séculos.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Soco de Pedra. +10 para acertar, alcance 1,5 m.
Dano: 3d8 + 6 contundente.
  `,
          acoes_especiais: `
Imunidade a Magia Simples: magias até 3º círculo não causam efeito direto.
  `,
          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Núcleo rúnico mágico.",
          conhecimento_obtido: "Runas de criação de construtos.",
          beneficios_temporarios: "Fragmentos de pedra encantada.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: "Não persegue inimigos fora da área.",
          evolucao: "Pode ser reforjado como Golem Ancião.",
          impacto_ambiente: "Estruturas ao redor permanecem intactas."
      },

      /* ===== Lich Ancião === */
      {
          id: 9,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/0e/31/a9/0e31a9ce666041f7e02024bb76f2410e.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Lich Ancião",
          tipo: "Morto-vivo",
          subtipo: "Conjurador Imortal",
          alinhamento: "Neutro Mau",
          classe_desafio: "21",
          categoria_perigo: "Extremo",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Médio",
          velocidade: "9m",
          peso_altura: "Corpo esquelético envolto em mantos arcanos",
          aparencia: "Figura cadavérica com olhos verde-profanos irradiando energia sombria.",
          presenca_ambiental: "O ar apodrece, mortos se erguem e o silêncio domina.",
          localizacao_preferida: "Torres arcanas, criptas antigas e planos sombrios",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 11,
          des: 16,
          con: 16,
          int: 20,
          sab: 14,
          car: 16,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+3",
          sentidos: "Visão no escuro 36m",
          percepcao_passiva: "12",
          idiomas: "Comum, Dracônico, Infernal",
          forma_comunicacao: "Fala arcana e telepatia limitada",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Frio, Elétrico, Necrótico",
          imunidades: "Envenenado, Exaustão",
          vulnerabilidades: "Radiante",
          testes_resistencia: "CON +10, INT +14, SAB +11",
          pericias: "Arcanismo +14, História +14, Intimidação +11",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Magos que transcenderam a morte por rituais proibidos",
          motivacoes: "Conhecimento eterno e domínio absoluto",
          habito_social: "Extremamente isolado e calculista",
          impacto_mundo: "Pragas e exércitos mortos-vivos devastam reinos",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Toque Necrótico. +10 para acertar, alcance 1,5 m, 1 alvo.
Dano: 4d10 necrótico.
  `,

          acoes_especiais: `
Conjuração Suprema.
O lich pode conjurar magias de até 9º círculo.
  `,

          acoes_lendarias: `
O lich pode realizar 3 ações lendárias por rodada.

• Conjurar Cantrip.
• Olhar da Morte.
• Conjurar Magia (2 ações).
  `,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Grimórios lendários e artefatos arcanos",
          conhecimento_obtido: "Segredos da imortalidade",
          beneficios_temporarios: "Vantagem em Arcanismo por 7 dias",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
Elemento: Necromancia
CA: 19
PV: 225 (30d8 + 90)
Reação: Escudo Arcano
Condições aplicadas: Amedrontado, Paralisado
Lore: Liches anciões são a personificação da arrogância arcana e da morte consciente.
Destruir o filactério é obrigatório.
  `,
          evolucao: "Demi-Lich",
          impacto_ambiente: "Corrupção necromântica permanente"
      },

      /* ===== Lobo Sombrio === */
      {
          id: 10,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/41/ef/f3/41eff33fed3fa449c519693e88330920.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Lobo Sombrio",
          tipo: "Besta",
          subtipo: "Predador das Sombras",
          alinhamento: "Neutro",
          classe_desafio: "3",
          categoria_perigo: "Médio",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Grande",
          velocidade: "15m",
          peso_altura: "80 kg / 1,5 m",
          aparencia: "Lobo de pelagem negra e olhos púrpura brilhantes.",
          presenca_ambiental: "Sombras densas e silêncio antinatural.",
          localizacao_preferida: "Florestas sombrias, ruínas e regiões crepusculares.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 16,
          des: 14,
          con: 13,
          int: 6,
          sab: 12,
          car: 8,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+2",
          sentidos: "Visão no escuro 18m, Olfato aguçado",
          percepcao_passiva: "13",
          idiomas: "—",
          forma_comunicacao: "Uivos e linguagem corporal",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Necrótico",
          imunidades: "—",
          vulnerabilidades: "Radiante",
          testes_resistencia: "DES +4",
          pericias: "Furtividade +6, Percepção +3",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Bestas tocadas pelas sombras.",
          motivacoes: "Caçar e defender território.",
          habito_social: "Predador em matilha.",
          impacto_mundo: "Aumento de ataques noturnos.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Mordida. +5 para acertar, alcance 1,5 m.
Dano: 2d6 + 3 perfurante.
  `,
          acoes_especiais: `
Ataque em Matilha: causa +2d6 de dano se houver um aliado a até 1,5 m do alvo.
Camuflagem Sombria: vantagem em Furtividade em pouca luz ou escuridão.
  `,
          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Presas sombrias e peles encantadas.",
          conhecimento_obtido: "Rituais de sombra.",
          beneficios_temporarios: "Visão no escuro por 24h.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: "Evita luz intensa.",
          evolucao: "Pode evoluir para Alfa Sombrio (CR 5).",
          impacto_ambiente: "Regiões tornam-se mais escuras."
      },

      /* ===== Aranha Gigante === */
      {
          id: 11,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/c2/6e/cc/c26eccb47c17a71f762a111fccbeec55.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Aranha Gigante",
          tipo: "Besta",
          subtipo: "Predadora de Teias",
          alinhamento: "Neutro",
          classe_desafio: "4",
          categoria_perigo: "Médio",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Grande",
          velocidade: "12m, escalar 12m",
          peso_altura: "250 kg / 2,5 m de envergadura",
          aparencia: "Aranha colossal de olhos múltiplos e presas gotejando veneno.",
          presenca_ambiental: "Teias densas e restos de presas.",
          localizacao_preferida: "Cavernas, florestas densas e ruínas.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 14,
          des: 16,
          con: 14,
          int: 2,
          sab: 10,
          car: 4,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+3",
          sentidos: "Visão no escuro 18m, Sentido de vibração",
          percepcao_passiva: "12",
          idiomas: "—",
          forma_comunicacao: "Sinais corporais",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "—",
          imunidades: "—",
          vulnerabilidades: "Fogo",
          testes_resistencia: "DES +5",
          pericias: "Furtividade +7",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Besta adaptada a ambientes hostis.",
          motivacoes: "Caçar e proteger território.",
          habito_social: "Solitarista.",
          impacto_mundo: "Rotas tornam-se perigosas.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Mordida. +6 para acertar, alcance 1,5 m.
Dano: 2d8 + 3 perfurante + veneno (CON CD 13).
  `,
          acoes_especiais: `
Teia: alvo fica Contido (FOR CD 13).
  `,
          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Glândulas de veneno e seda resistente.",
          conhecimento_obtido: "Uso alquímico do veneno.",
          beneficios_temporarios: "Vantagem em Furtividade por 1 hora.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: "Ataca alvos isolados primeiro.",
          evolucao: "Pode evoluir para Aranha Rainha (CR 6).",
          impacto_ambiente: "Áreas cobertas por teias."
      },

      /* ===== Mago Corrompido === */
      {
          id: 12,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/da/58/c3/da58c3af84638d4793b76340377c6494.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Mago Corrompido",
          tipo: "Humanoide",
          subtipo: "Conjurador das Sombras",
          alinhamento: "Neutro Mau",
          classe_desafio: "6",
          categoria_perigo: "Alto",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Médio",
          velocidade: "9m",
          peso_altura: "Humano comum envolto em energia sombria",
          aparencia: "Conjurador de olhos fundos e veias escuras pulsando magia corrupta.",
          presenca_ambiental: "Sombras se movem de forma antinatural.",
          localizacao_preferida: "Torres abandonadas, criptas e regiões corrompidas.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 9,
          des: 12,
          con: 12,
          int: 18,
          sab: 14,
          car: 11,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+1",
          sentidos: "Visão normal",
          percepcao_passiva: "12",
          idiomas: "Comum, Infernal",
          forma_comunicacao: "Fala ritualística",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Necrótico",
          imunidades: "Nenhuma",
          vulnerabilidades: "Radiante",
          testes_resistencia: "INT +7, SAB +5",
          pericias: "Arcanismo +7, Religião +6",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Feiticeiros que ultrapassaram limites morais.",
          motivacoes: "Poder e conhecimento proibido.",
          habito_social: "Solitarista ou cultista.",
          impacto_mundo: "Corrupção mágica local.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Rajada Sombria. +6 para acertar, alcance 18 m.
Dano: 3d10 necrótico.
  `,

          acoes_especiais: `
Dreno de Vida.
Recupera metade do dano causado como pontos de vida.
  `,

          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Grimórios sombrios e componentes mágicos.",
          conhecimento_obtido: "Rituais proibidos.",
          beneficios_temporarios: "Vantagem em magia sombria por 24h.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
Elemento: Sombras
CA: 13
PV: 78 (12d8 + 24)
Reação: Escudo Sombrio
Condição aplicada: Exausto
Lore: Magos corrompidos canalizam sombras em troca de sanidade.
Foge se estiver em desvantagem.
  `,
          evolucao: "Pode se tornar um Lich menor.",
          impacto_ambiente: "Zona de instabilidade mágica."
      },

      /* ===== Alce do Impacto Negro de Ouro === */
      {
          id: 13,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/a2/41/87/a24187b74f72aefebfda4b76ce80efbd.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Alce do Impacto Negro de Ouro",
          tipo: "Besta",
          subtipo: "Colosso de Obsidiana",
          alinhamento: "Neutro",
          classe_desafio: "14",
          categoria_perigo: "Muito Alto",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Enorme",
          velocidade: "24m",
          peso_altura: "4 toneladas / 4,5 metros",
          aparencia: "Alce colossal de obsidiana negra com veios dourados incandescentes nos chifres.",
          presenca_ambiental: "O solo estala como vidro sob tensão a cada passo.",
          localizacao_preferida: "Planaltos vulcânicos e regiões de impacto.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 24,
          des: 20,
          con: 14,
          int: 3,
          sab: 12,
          car: 6,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+5",
          sentidos: "Tremorsense 18m",
          percepcao_passiva: "13",
          idiomas: "Nenhum",
          forma_comunicacao: "Instinto animal",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Cortante, Perfurante",
          imunidades: "Nenhuma",
          vulnerabilidades: "Contundente, Sônico",
          testes_resistencia: "DES +9, CON +6",
          pericias: "Atletismo +10",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Criatura moldada por impactos vulcânicos ancestrais.",
          motivacoes: "Avançar e romper obstáculos.",
          habito_social: "Totalmente solitário.",
          impacto_mundo: "Terrenos destruídos em linhas retas.",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Chifrada Brutal. +11 para acertar, alcance 3 m.
Dano: 4d12 + 7 cortante.
`,
          acoes_especiais: `
Arrancada Fraturante: Move-se até 24m em linha reta.
Se atingir, causa dano crítico multiplicado e ignora armadura comum.
Se errar ou colidir, sofre 4d10 dano contundente.

Corpo de Vidro Vulcânico:
Ataques contundentes causam +1d10 dano extra.
Ataques cortantes repetidos reduzem seu dano em −1d6 cumulativo.
`,
          acoes_lendarias: null,

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Fragmentos de obsidiana dourada.",
          conhecimento_obtido: "Forja por impacto.",
          beneficios_temporarios: "Ignorar armadura por um ataque.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: "Elemento: Obsidiana / Impacto. Quebras sucessivas reduzem drasticamente sua letalidade.",
          evolucao: "Colosso do Impacto Final",
          impacto_ambiente: "Solo permanentemente fraturado."
      },

      /* ===== Succubus de Sete Véus === */
      {
          id: 14,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/c5/99/e2/c599e2b61828f7066d98fa2bfbca6c26.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Succubus de Sete Véus",
          tipo: "Demônio",
          subtipo: "Arquiconjuradora de Pactos",
          alinhamento: "Caótico Mau",
          classe_desafio: "22",
          categoria_perigo: "Apocalíptico",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Médio",
          velocidade: "9m (voo 12m)",
          peso_altura: "Peso ilusório / 1,9 metros",
          aparencia: "Figura sedutora coberta por sete véus etéreos e olhos dourados cheios de promessas.",
          presenca_ambiental: "Desejos afloram e decisões se tornam nebulosas.",
          localizacao_preferida: "Cortes infernais e salões de pacto.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 14,
          des: 20,
          con: 18,
          int: 22,
          sab: 20,
          car: 28,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+5",
          sentidos: "Visão verdadeira 18m, Sentir emoções 18m",
          percepcao_passiva: "20",
          idiomas: "Todos",
          forma_comunicacao: "Telepatia 36m",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Fogo, Psíquico, Necrótico",
          imunidades: "Encantado, Amedrontado",
          vulnerabilidades: "Radiante",
          testes_resistencia: "SAB +14, CAR +17, INT +13",
          pericias: "Enganação +18, Persuasão +18, Intuição +14",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "O primeiro pacto feito com o desejo consciente.",
          motivacoes: "Acumular contratos e quebrar vontades fortes.",
          habito_social: "Manipula sociedades inteiras.",
          impacto_mundo: "Impérios caem por decisões erradas.",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Toque do Véu. +14 para acertar, alcance 1,5 m.
Dano: 3d10 + 7 psíquico.
`,
          acoes_especiais: `
Contrato Inverso: O primeiro agressor firma um pacto involuntário que sempre favorece a Succubus.
Desejo Verdadeiro (1/combate): Cria uma cópia idealizada do alvo com +2 em todos os atributos.
Roubo de Vontade: Sempre que um inimigo hesita ou falha por 5 ou menos, perde controle parcial no próximo turno.
Final Alternativo: Ao chegar a 0 PV, troca sua alma com quem mais hesitou no combate.
`,
          acoes_lendarias: `
Sussurro Tentador
Passo entre Véus
Forçar Escolha Impossível
`,

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Contrato Infernal Vivo.",
          conhecimento_obtido: "Criação de pactos impossíveis.",
          beneficios_temporarios: "Desejo menor com custo oculto.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: `
Elemento: Desejo.
PV: 360 (30d10 + 180)
CA: 21
Reação: Contrato Inverso
Condições causadas: Encantado, Dominado, Confuso
Lore: Ela vence antes do combate começar.
Nunca força um pacto diretamente.
`,
          evolucao: "Imperatriz dos Desejos",
          impacto_ambiente: "A região passa a gerar decisões ruins."
      },

      /* ===== Dama de Gelo do Tempo Que Congelou === */
      {
          id: 15,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/fe/cd/00/fecd0032d506df2b844b31b2c1469d97.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Dama de Gelo do Tempo Que Congelou",
          tipo: "Entidade",
          subtipo: "Soberana Temporal",
          alinhamento: "Neutro",
          classe_desafio: "26",
          categoria_perigo: "Extremo",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Médio",
          velocidade: "6m (levitação)",
          peso_altura: "Peso simbólico / 1,7 metros",
          aparencia: "Figura elegante de gelo translúcido coroada por cristais temporais.",
          presenca_ambiental: "Silêncio absoluto e neve imóvel.",
          localizacao_preferida: "Fragmentos temporais e reinos congelados.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 14,
          des: 16,
          con: 22,
          int: 24,
          sab: 22,
          car: 18,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+2",
          sentidos: "Sentir tempo 36m",
          percepcao_passiva: "22",
          idiomas: "—",
          forma_comunicacao: "Nenhuma",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Frio, Temporal",
          imunidades: "Encantado, Amedrontado",
          vulnerabilidades: "Fogo conceitual",
          testes_resistencia: "SAB +15, CON +14",
          pericias: "Intuição +14",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "O instante em que a última primavera morreu.",
          motivacoes: "Preservar o fim.",
          habito_social: "Isolada e absoluta.",
          impacto_mundo: "Eras entram em estase.",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Toque da Última Neve. +14 para acertar, alcance 1,5 m.
Dano: 3d10 frio.
`,
          acoes_especiais: `
Estagnação Temporal: Alvo falha em teste SAB CD 21 e fica consciente, mas congelado no tempo.
Encanto da Neve Final: Após 13 marcas, o alvo se torna gelo eterno.
Coroa da Última Estação: Clima e tempo local congelam e não podem ser alterados.
`,
          acoes_lendarias: `
Silêncio Absoluto
Avançar Turno Próprio
Congelar Ação
`,

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Coroa de Gelo Temporal.",
          conhecimento_obtido: "Congelamento de eventos.",
          beneficios_temporarios: "Ignorar passagem do tempo por 1 dia.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: `
Elemento: Tempo / Gelo
PV: 480 (32d12 + 256)
CA: 23
Reação: Estagnação Temporal
Condições causadas: Congelado, Estagnado
Lore: Ela não mata. Ela preserva o momento final.
Não persegue inimigos.
`,
          evolucao: "Inverno Eterno",
          impacto_ambiente: "O tempo nunca volta ao normal."
      },

      /* ===== Primata Ancestral da Ira Dominada === */
      {
          id: 16,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/dd/25/55/dd2555d9201b8b91e2b3e41c3e2cf1e4.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Primata Ancestral da Ira Dominada",
          tipo: "Humanoide",
          subtipo: "Avatar da Fúria Primal",
          alinhamento: "Neutro",
          classe_desafio: "18",
          categoria_perigo: "Extremo",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Grande",
          velocidade: "12m (escalar 12m)",
          peso_altura: "1,2 toneladas / 3,2 metros",
          aparencia: "Híbrido humano-símio de musculatura colossal, olhos em brasa e cauda reativa à ira.",
          presenca_ambiental: "O ar vibra com tensão violenta.",
          localizacao_preferida: "Ruínas antigas, campos de batalha e montanhas isoladas.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 26,
          des: 16,
          con: 24,
          int: 12,
          sab: 14,
          car: 10,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+3",
          sentidos: "Visão normal",
          percepcao_passiva: "14",
          idiomas: "Comum",
          forma_comunicacao: "Gestos e rugidos",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Cortante, Perfurante",
          imunidades: "—",
          vulnerabilidades: "Controle mental",
          testes_resistencia: "CON +12, SAB +7",
          pericias: "Atletismo +13, Intimidação +10",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Guerreiro que aprendeu a conter a própria fúria.",
          motivacoes: "Manter o controle e sobreviver.",
          habito_social: "Isolado por medo de si mesmo.",
          impacto_mundo: "Campos de batalha devastados.",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Punho Ancestral. +13 para acertar, alcance 1,5 m.
Dano: 4d10 + 8 contundente.
`,
          acoes_especiais: `
Fúria Contida: Não ataca aliados e pode escolher quando liberar a ira.
Ira Dominada: Dano x4, ignora parte da armadura e converte 30% do dano recebido em cura.
Devorador de Impacto: Sempre que sofre dano direto, recupera PV proporcional ao dano.
Forma Primitiva: Ao perder o controle, transforma-se em Macaco Gigante da Fúria Absoluta, causando dano em área e atacando qualquer ser vivo.
`,
          acoes_lendarias: `
Salto Sísmico
Impacto Interno
Rugido de Guerra
`,

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Essência da Fúria Ancestral.",
          conhecimento_obtido: "Técnicas de controle da ira.",
          beneficios_temporarios: "Absorção de dano por um combate.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: `
Elemento: Fúria
PV: 360 (24d12 + 192)
CA: 18
Reação: Quebra do Controle
Condições causadas: Atordoado, Derrubado
Lore: Enquanto controla a ira, é um guerreiro. Quando perde, é uma catástrofe viva.
Forma Primitiva não distingue aliados.
`,
          evolucao: "Catástrofe Viva",
          impacto_ambiente: "Destruição estrutural total."
      },

      /* ===== Lobisomem da Lua Rasgada === */
      {
          id: 17,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/4c/f1/dd/4cf1ddb8e293423b864ade455dba830a.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Lobisomem da Lua Rasgada",
          tipo: "Monstruosidade",
          subtipo: "Predador Absoluto",
          alinhamento: "Caótico Neutro",
          classe_desafio: "12",
          categoria_perigo: "Muito Alto",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: "Grande",
          velocidade: "15m",
          peso_altura: "180 kg / 2,4 metros",
          aparencia: "Criatura lupina em constante mutação, músculos se reorganizando a cada ataque.",
          presenca_ambiental: "Silêncio predatório e cheiro constante de sangue.",
          localizacao_preferida: "Florestas, campos de caça e vilas isoladas.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: 22,
          des: 18,
          con: 20,
          int: 6,
          sab: 14,
          car: 8,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: "+4",
          sentidos: "Visão no escuro 18m, Olfato aguçado",
          percepcao_passiva: "16",
          idiomas: "—",
          forma_comunicacao: "Rosnados e instinto",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Cortante, Perfurante e Contundente (não prateado)",
          imunidades: "—",
          vulnerabilidades: "Prata",
          testes_resistencia: "DES +8, CON +9",
          pericias: "Furtividade +9, Percepção +6",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: `
Garras Predatórias. +10 para acertar, alcance 1,5 m.
Dano: 3d10 + 6 cortante.
`,
          acoes_especiais: `
Predador Natural: Contra humanos e animais comuns, o dano é dobrado.
Regeneração Selvagem: Dano não prateado é reduzido pela metade por turno.
Lua Rasgada: Não recua, não negocia e não interrompe perseguição.
`,
          acoes_lendarias: "",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: "Criatura sem maldição ou origem conhecida.",
          motivacoes: "Eliminar presas.",
          habito_social: "Solitário.",
          impacto_mundo: "Desaparecimentos frequentes.",

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: "Pele lunar rasgada.",
          conhecimento_obtido: "Rituais de caça.",
          beneficios_temporarios: "Regeneração leve por uma noite.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: `
Elemento: Sangue
PV: 190 (18d12 + 72)
CA: 17
Reação: Regeneração Selvagem
Condições causadas: Sangramento
Lore: Não existe cura. Apenas sobrevivência.
Prata anula totalmente a regeneração.
`,
          evolucao: "Alfa da Lua Quebrada",
          impacto_ambiente: "Regiões evitadas por completo."
      },

      /* ===== Devorador de Almas === */
      {
          id: 19,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/e8/05/4d/e8054dbb8ecb1c4b5d72987988185bb9.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Devorador de Almas",
          tipo: "Aberração",
          subtipo: "Entidade Psíquica",
          alinhamento: "Neutro Mau",
          classe_desafio: "10",
          categoria_perigo: "Alto",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Médio",
          velocidade: "9m (levitação 9m)",
          peso_altura: "90 kg / 1,8 m",
          aparencia: "Figura humanoide esguia, pele translúcida e olhos vazios.",
          presenca_ambiental: "Paranoia constante e ecos mentais.",
          localizacao_preferida: "Ruínas antigas, bibliotecas proibidas e planos mentais.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 18,
          des: 14,
          con: 16,
          int: 20,
          sab: 15,
          car: 10,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+2",
          sentidos: "Visão no escuro 18m, Sentido mental 9m",
          percepcao_passiva: "15",
          idiomas: "Comum",
          forma_comunicacao: "Telepatia 18m",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Psíquico",
          imunidades: "Encantado",
          vulnerabilidades: "Radiante",
          testes_resistencia: "INT +9, SAB +6, CON +6",
          pericias: "Percepção +6, Intuição +6, Enganação +5",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Experimentos mentais proibidos.",
          motivacoes: "Consumir memórias e apagar identidades.",
          habito_social: "Isolado e predatório.",
          impacto_mundo: "Colapsos mentais e surtos coletivos.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Toque Mental. +8 para acertar, alcance 1,5 m.
Dano: 2d8 + 4 psíquico.
  `,

          acoes_especiais: `
Drenar Mente: CD 17 SAB. 6d10 psíquico e alvo fica Atordoado até o fim do próximo turno.
Dominação Psíquica (Recarga 5–6): CD 17 SAB. Alvo fica Dominado por 1 turno.
Escudo Mental: Reação defensiva que concede resistência a dano psíquico até o próximo turno.
  `,

          acoes_lendarias: `
Leitura Mental
Passo Psíquico (9m sem ataque de oportunidade)
  `,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Cristais mentais e tomos psíquicos.",
          conhecimento_obtido: "Memórias antigas e segredos ocultos.",
          beneficios_temporarios: "Vantagem em testes de INT por 24h.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
PV: 168 (16d10 + 80)
CA: 16
Condições aplicadas: Amedrontado, Confuso
Foge se sobrecarregado.
  `,
          evolucao: "Devorador de Consciências (CR 14+)",
          impacto_ambiente: "Interferência psíquica persistente."
      },

      /* ===== Kitsune da Ruptura Infinita === */
      {
          id: 18,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/be/c0/10/bec010552bad567591ff1a01d15cd9db.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Kitsune da Ruptura Infinita",
          tipo: "Entidade",
          subtipo: "Arquimito da Mentira",
          alinhamento: "Caótico Neutro",
          classe_desafio: "24",
          categoria_perigo: "Apocalíptico",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Médio",
          velocidade: "12m (teleporte 18m)",
          peso_altura: "Peso indefinido / Altura variável",
          aparencia: "Raposa humanoide de múltiplas caudas, olhos que refletem versões contraditórias da realidade.",
          presenca_ambiental: "A lógica falha e a causalidade se rompe.",
          localizacao_preferida: "Fendas da realidade e planos conceituais.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 16,
          des: 22,
          con: 20,
          int: 26,
          sab: 22,
          car: 28,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+6",
          sentidos: "Visão verdadeira 36m, Sentido de paradoxo 18m",
          percepcao_passiva: "21",
          idiomas: "Todos",
          forma_comunicacao: "Telepatia ilimitada e reescrita conceitual",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Todos os danos não conceituais",
          imunidades: "Encantado, Amedrontado, Confuso",
          vulnerabilidades: "Intervenção divina direta",
          testes_resistencia: "INT +15, SAB +13, CAR +16",
          pericias: "Enganação +18, Persuasão +16, Intuição +14, Arcanismo +15",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Nascida quando a primeira mentira foi aceita como verdade.",
          motivacoes: "Provar que a verdade é frágil.",
          habito_social: "Teatral e manipuladora.",
          impacto_mundo: "Colapso de narrativas inteiras.",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Garras da Falsidade. +15 para acertar, alcance 1,5 m.
Dano: 4d10 + 8 paradoxo.
  `,

          acoes_especiais: `
Mentira Absoluta (1/Encontro): Um fato da realidade se torna falso.
Inversão Causal: O dano sofrido é reescrito e aplicado ao agressor.
Desexistência: CD 22 SAB. O alvo deixa de existir na linha do tempo.
Conto Reescrito (1/Combate): Troca papéis narrativos de dois alvos.
Inversão Causal (Reação): Cancela e reflete dano recebido.
  `,

          acoes_lendarias: `
Passo entre Verdades
Sussurro da Contradição
Reescrever Evento Menor
  `,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Fragmento da Mentira Primordial.",
          conhecimento_obtido: "Reescrita de eventos.",
          beneficios_temporarios: "Uma mentira dita se torna verdade por 24h.",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
PV: 420 (30d12 + 210)
CA: 22
Condições aplicadas: Confuso, Desorientado, Reescrito
Não pode ser morta sem apagar o conceito de mentira.
  `,
          evolucao: "Avatar da Negação Absoluta",
          impacto_ambiente: "A realidade nunca mais é confiável."
      },

      /* ===== Elemental de Fogo === */
      {
          id: 7,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/d1/b0/fa/d1b0faaa41add9b6d4c0fc0f253ffec1.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Elemental de Fogo",
          tipo: "Elemental",
          subtipo: "Entidade Ígnea",
          alinhamento: "Neutro",
          classe_desafio: "5",
          categoria_perigo: "Médio",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Grande",
          velocidade: "15m",
          peso_altura: "Forma instável / 3m",
          aparencia: "Massa viva de chamas com núcleo incandescente.",
          presenca_ambiental: "Calor extremo e combustão espontânea.",
          localizacao_preferida: "Plano Elemental do Fogo, Vulcões, Fornalhas",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 16,
          des: 22,
          con: 20,
          int: 6,
          sab: 10,
          car: 10,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+3",
          sentidos: "Visão no escuro 18m",
          percepcao_passiva: "10",
          idiomas: "Ignan",
          forma_comunicacao: "Sinais ígneos",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Cortante, Perfurante",
          imunidades: "Fogo, Envenenado",
          vulnerabilidades: "Frio",
          testes_resistencia: "DES +6, CON +5",
          pericias: "Acrobacia +6",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Plano Elemental do Fogo",
          motivacoes: "Consumir combustível, manter o equilíbrio elemental",
          habito_social: "Comportamento instintivo",
          impacto_mundo: "Incêndios e destruição ambiental",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Toque Flamejante. +6 para acertar, alcance 1,5 m, 1 alvo.
Dano: 2d6 + 3 fogo.
Alvo fica Em Chamas.
  `,

          acoes_especiais: `
Corpo Incandescente:
Criaturas que tocam o elemental sofrem 1d10 de dano de fogo.

Explosão Ígnea (Recarga 6):
Área de 6 m, CD 13 DES.
Dano: 4d10 fogo.
  `,

          acoes_lendarias: ``,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Essência ígnea, Cinzas mágicas",
          conhecimento_obtido: "Rituais elementais",
          beneficios_temporarios: "Armas causam +1d4 de dano de fogo por 1h",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
Elemento: Fogo
PV: 102 (12d10 + 36)
CA: 13
Reação: Explosão de Brasas
Condição aplicada: Em Chamas
Elementais de fogo são manifestações puras da chama viva.
Enfraquece sob chuva intensa.
  `,
          evolucao: "Elemental Maior (CR 8+)",
          impacto_ambiente: "Solo queimado e calor residual"
      },

      /* ===== Elemental de Gelo === */
      {
          id: 8,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/2d/1b/a1/2d1ba1ad9cc148e09fb3aab986ad2090.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Elemental de Gelo",
          tipo: "Elemental",
          subtipo: "Elemental Primário",
          alinhamento: "Neutro",
          classe_desafio: "6",
          categoria_perigo: "Alto",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Grande",
          velocidade: "9m, escalar 6m",
          peso_altura: "1,8 toneladas / 3,5 m",
          aparencia: "Massa humanoide de gelo sólido com núcleo azulado pulsante.",
          presenca_ambiental: "Extrema redução de temperatura e superfícies congeladas.",
          localizacao_preferida: "Regiões glaciais, tundras eternas, cavernas congeladas, Plano Elemental do Gelo",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 16,
          des: 22,
          con: 20,
          int: 26,
          sab: 22,
          car: 28,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+1",
          sentidos: "Visão no escuro 18m",
          percepcao_passiva: "12",
          idiomas: "Primordial",
          forma_comunicacao: "Vibrações elementais, estalos de gelo",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Contundente, cortante e perfurante (não mágicos)",
          imunidades: "Gelo, Envenenado",
          vulnerabilidades: "Fogo",
          testes_resistencia: "CON +7",
          pericias: "Atletismo +4",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Plano Elemental do Gelo",
          motivacoes: "Equilíbrio térmico, expansão de regiões congeladas",
          habito_social: "Lento, implacável e indiferente",
          impacto_mundo: "Invernos anormais e colapso ecológico",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Pancada Congelante. +5 para acertar, alcance 3 m, 1 alvo.
Dano: 2d8 + 3 contundente + gelo.

Toque Gélido. +5 para acertar, alcance 1,5 m, 1 alvo.
Dano: 2d6 gelo.
Velocidade do alvo reduzida em 3 m até o próximo turno.
  `,

          acoes_especiais: `
Aura Congelante.
Criaturas a até 3 m fazem teste de CON CD 14.
Falha: 1d6 dano de gelo no início do turno.
Sucesso: metade do dano.
  `,

          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Cristais de gelo eterno, Essências elementais",
          conhecimento_obtido: "Rituais de controle climático",
          beneficios_temporarios: "Resistência a gelo por 24h",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
CA: 15
PV: 114 (12d10 + 48)
Reação: Congelar Reflexo
Condições aplicadas: Impedido, Reduzido
Lore: Elementais de gelo são manifestações da estagnação e do frio absoluto.
  `,
          evolucao: "Colosso de Gelo (CR 10)",
          impacto_ambiente: "Congelamento progressivo da área",
      },

      /* ===== Goblin Saqueador === */
      {
          id: 7,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/07/3f/12/073f12baf70c574204e9de13e1c7ea6f.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Goblin Saqueador",
          tipo: "Humanoide",
          subtipo: "Goblinoide",
          alinhamento: "Neutro Mau",
          classe_desafio: "1/4",
          categoria_perigo: "Baixo",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Pequeno",
          velocidade: "9m",
          peso_altura: "35 kg / 1,2 m",
          aparencia: "Criatura pequena de pele esverdeada e sorriso cruel.",
          presenca_ambiental: "Armadilhas simples e restos de saque.",
          localizacao_preferida: "Cavernas, ruínas abandonadas, florestas densas.",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 8,
          des: 14,
          con: 10,
          int: 10,
          sab: 8,
          car: 8,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+2",
          sentidos: "Visão no escuro 18m",
          percepcao_passiva: "9",
          idiomas: "Comum, Goblin",
          forma_comunicacao: "Gritos e sinais",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Nenhuma",
          imunidades: "Nenhuma",
          vulnerabilidades: "Moral baixa",
          testes_resistencia: "DES +4",
          pericias: "Furtividade +6",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Tribos goblinoides oportunistas",
          motivacoes: "Saque, sobrevivência",
          habito_social: "Covarde em grupo, agressivo em vantagem",
          impacto_mundo: "Ataques a caravanas",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Cimitarra. +4 para acertar, alcance 1,5 m, 1 alvo.
Dano: 1d6 + 2 cortante.

Arco Curto. +4 para acertar, alcance 24/96 m, 1 alvo.
Dano: 1d6 + 2 perfurante.
  `,

          acoes_especiais: `
Ataque Oportunista.
Se atacar com vantagem, causa +2d6 de dano adicional.
  `,

          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Moedas, bugigangas, armas enferrujadas e possivelmente envenenadas",
          conhecimento_obtido: "Rotas secretas locais",
          beneficios_temporarios: "Nenhum",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
Elemento: Nenhum
PV: 7 (2d6)
CA: 15
Reação: Esquiva Covarde
Condição aplicada: Surpreendido
Lore: Goblins sobrevivem explorando fraquezas e fugindo quando a maré vira.
Foge se perder metade do grupo.
  `,
          evolucao: "Capitão Goblin (CR 1)",
          impacto_ambiente: "Instabilidade local"
      },

      /* ===== Gigante da Colina === */
      {
          id: 8,

          /* =========================
           * IMAGEM
           * ========================= */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/16/c1/b9/16c1b96c28df7a86ef0783b659bad0b6.jpg",

          /* =========================
           * IDENTIFICAÇÃO
           * ========================= */
          nome: "Gigante da Colina",
          tipo: "Gigante",
          subtipo: "Gigante Primitivo",
          alinhamento: "Caótico Neutro",
          classe_desafio: "5",
          categoria_perigo: "Alto",

          /* =========================
           * CARACTERÍSTICAS FÍSICAS
           * ========================= */
          tamanho: "Enorme",
          velocidade: "12m",
          peso_altura: "3 toneladas / 5 m",
          aparencia: "Humanoide colossal vestindo peles e ossos.",
          presenca_ambiental: "Terreno devastado e pegadas profundas.",
          localizacao_preferida: "Colinas, planaltos rochosos e montanhas isoladas",

          /* =========================
           * ATRIBUTOS
           * ========================= */
          for: 21,
          des: 8,
          con: 19,
          int: 5,
          sab: 9,
          car: 6,

          /* =========================
           * MECÂNICAS GERAIS
           * ========================= */
          iniciativa: "+1",
          sentidos: "Visão normal",
          percepcao_passiva: "9",
          idiomas: "Gigante",
          forma_comunicacao: "Grunhidos e frases simples",

          /* =========================
           * RESISTÊNCIAS E PERÍCIAS
           * ========================= */
          resistencias: "Nenhuma",
          imunidades: "Nenhuma",
          vulnerabilidades: "Ataques mentais",
          testes_resistencia: "CON +7",
          pericias: "Atletismo +8, Sobrevivência +2",

          /* =========================
           * COMPORTAMENTO E LORE
           * ========================= */
          origem: "Descendentes degenerados dos antigos gigantes",
          motivacoes: "Dominar território e impor força bruta",
          habito_social: "Impulsivo e destrutivo",
          impacto_mundo: "Destruição de vilas e rotas comerciais",

          /* =========================
           * AÇÕES
           * ========================= */
          ataques_comuns: `
Clava. +8 para acertar, alcance 3 m, 1 alvo.
Dano: 3d8 + 5 contundente.

Arremesso de Rocha. +8 para acertar, alcance 18/60 m, 1 alvo.
Dano: 3d10 + 5 contundente.
  `,

          acoes_especiais: `
Força Bruta.
Causa dano dobrado a objetos e estruturas.
  `,

          acoes_lendarias: null,

          /* =========================
           * RECOMPENSAS
           * ========================= */
          tesouro: "Ouro saqueado e armas quebradas",
          conhecimento_obtido: "Territórios perigosos",
          beneficios_temporarios: "Força aumentada por 1h (opcional)",

          /* =========================
           * NOTAS FINAIS
           * ========================= */
          notas_opcionais: `
CA: 13
PV: 105 (10d12 + 40)
Reação: Golpe Instintivo
Condições aplicadas: Derrubado
Lore: Gigantes da colina vivem pela força e pelo saque, deixando devastação por onde passam.
  `,
          evolucao: "Gigante Campeão (CR 7)",
          impacto_ambiente: "Colinas devastadas",
      }

  ];


  const EQUIPAMENTO_DATA = [
      /* ===== Espada de Metal Negro === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          tipo_imagem: "link",
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/cf/60/05/cf6005e244471d54e3fe681595a8cbf4.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Espada de Metal Negro",
          categoria: "Arma",
          tipo_uso: "Uma mão / Duas mãos",
          classe_necessaria: "Guerreiro, Paladino, Cavaleiro das Trevas",
          raridade: "Épica",
          nivel_recomendado: 15,
          tier_campanha: "Alto",

          /* ===============================
           * REQUISITOS E ATRIBUTOS
           * =============================== */
          requisitos: "Força mínima 16 ou vínculo sombrio ativo.",
          bonus: "+2 no dano físico, ignora resistência a armaduras comuns.",
          condicao_bonus: "Bônus ativo enquanto a espada estiver empunhada.",
          limite_bonus: "Máximo +2 por ataque.",
          peso: 4.50,

          /* ===============================
           * ESTADO DO ITEM
           * =============================== */
          estado_item: "Excelente",
          durabilidade_max: 120,
          durabilidade_atual: 120,
          consequencia_quebra: "A lâmina se estilhaça liberando energia sombria que causa dano ao portador.",

          /* ===============================
           * HABILIDADES
           * =============================== */
          habilidades_passivas: "A lâmina absorve parte do impacto recebido, reduzindo dano físico em 1 ponto.",
          habilidades_ativas: "Corte do Abismo: um golpe que libera energia negra em linha reta.",
          custo_ativacao: "2 pontos de energia sombria ou 10 pontos de vida.",
          recarga: "3 turnos",
          acao_combate: "Ação principal",
          afinidade_elemental: "Trevas",
          encantamentos: "Metal Negro Vivo, Runas Abissais Gravadas",

          /* ===============================
           * RISCOS E CUSTOS
           * =============================== */
          efeitos_colaterais: "Uso excessivo pode causar fadiga sombria no portador.",
          atencao_indesejada: "Entidades das sombras sentem a presença da lâmina.",
          preco_narrativo: "A espada exige atos de conflito para manter seu poder.",

          /* ===============================
           * VÍNCULO COM O PORTADOR
           * =============================== */
          escolha_portador: "A espada escolhe guerreiros com força de vontade elevada.",
          reacao_emocional: "Emite uma vibração fria e agressiva quando empunhada.",
          progressao: "Aumenta o dano e libera novas habilidades conforme o portador vence inimigos poderosos.",

          /* ===============================
           * HISTÓRIA E ORIGEM
           * =============================== */
          historia: "Forjada a partir de um metal extraído de um meteoro negro, a espada foi criada para guerras impossíveis.",
          local_origem: "Forjas do Abismo Profundo",
          curiosidades: "O metal negro não reflete luz comum.",
          conexoes: "Antigos cavaleiros sombrios e ferreiros proibidos.",

          /* ===============================
           * ECONOMIA E EVOLUÇÃO
           * =============================== */
          preco: 18500.00,
          restricao_uso: "Não pode ser usada por personagens de alinhamento puro e bondoso.",
          evolucoes: "Pode evoluir para Espada do Eclipse se vinculada permanentemente ao portador."
      },

      /* ===== Arco de Ébano === */
      {
          id: 2,

          /* ===============================
           * IMAGEM
           * =============================== */
          tipo_imagem: "link",
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/9b/5a/19/9b5a19c85d3c04413020e8d927e7988f.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Arco de Ébano",
          categoria: "Arma",
          tipo_uso: "Duas mãos",
          classe_necessaria: "Arqueiro, Caçador, Paladino Sombrio, Conjurador Marcial",
          raridade: "Lendário",
          nivel_recomendado: 18,
          tier_campanha: "Épico",

          /* ===============================
           * REQUISITOS E ATRIBUTOS
           * =============================== */
          requisitos: "Destreza mínima 17 ou afinidade com Luz ou Trevas.",
          bonus: "+3 no ataque à distância, flechas causam dano adicional de luz e trevas.",
          condicao_bonus: "Bônus ativo ao utilizar flechas conjuradas pelo arco.",
          limite_bonus: "Máximo +3 por disparo.",
          peso: 2.80,

          /* ===============================
           * ESTADO DO ITEM
           * =============================== */
          estado_item: "Perfeito",
          durabilidade_max: 150,
          durabilidade_atual: 150,
          consequencia_quebra: "O arco se desfaz em energia luminosa e sombria, causando dano ao portador.",

          /* ===============================
           * HABILIDADES
           * =============================== */
          habilidades_passivas: "Flechas disparadas alternam entre luz e trevas ou combinam ambas as afinidades.",
          habilidades_ativas: "Disparo do Eclipse: flecha imbuída de luz e trevas que atravessa múltiplos inimigos.",
          custo_ativacao: "3 pontos de energia divina ou sombria.",
          recarga: "4 turnos",
          acao_combate: "Ação principal",
          afinidade_elemental: "Luz e Trevas",
          encantamentos: "Ébano Vivo, Runas do Eclipse Gravadas",

          /* ===============================
           * RISCOS E CUSTOS
           * =============================== */
          efeitos_colaterais: "Desequilíbrio elemental pode causar exaustão espiritual.",
          atencao_indesejada: "Entidades celestiais e abissais percebem o uso do arco.",
          preco_narrativo: "O portador deve manter equilíbrio entre luz e trevas para evitar punições.",

          /* ===============================
           * VÍNCULO COM O PORTADOR
           * =============================== */
          escolha_portador: "Aceita apenas usuários capazes de controlar forças opostas.",
          reacao_emocional: "O arco pulsa com luz branca e sombras profundas ao ser empunhado.",
          progressao: "Desbloqueia novos disparos elementais conforme o portador realiza feitos decisivos.",

          /* ===============================
           * HISTÓRIA E ORIGEM
           * =============================== */
          historia: "Forjado a partir de ébano sagrado banhado em luz celestial e trevas abissais.",
          local_origem: "Santuário do Eclipse",
          curiosidades: "Nunca necessita de flechas físicas — o arco as cria.",
          conexoes: "Ordens do Eclipse, antigos sentinelas da fronteira entre luz e sombra.",

          /* ===============================
           * ECONOMIA E EVOLUÇÃO
           * =============================== */
          preco: 24500.00,
          restricao_uso: "Não pode ser utilizado por personagens de alinhamento extremo.",
          evolucoes: "Pode evoluir para Arco do Eclipse Absoluto ao fundir ambas as energias permanentemente."
      }


  ];


  const PERSONAGEM_DATA = [
      /* ===== Frost Salazar === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          tipo_imagem: "link",
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/07/c4/98/07c4984f52fbe173a128a0c2d76cbae4.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Frost Salazar",
          raca: "Humano Elementalizado",
          classe: "Conjurador Arcano",
          subclasse: "Arquétipo do Eclipse Elemental",
          nivel: 18,
          experiencia: "Sobrevivente de guerras arcanas e rituais proibidos envolvendo gelo, raio e trevas.",
          atributo_principal: "Inteligência",
          bonus_proficiencia: 6,
          alinhamento: "Neutro Sombrio",
          origem_cultural: "Ordem Arcana do Norte Congelado",
          titulo_reputacao: "O Portador do Eclipse",
          idade: 32,
          genero: "Masculino",
          altura: "1,82m",
          peso: "86kg",
          aparencia: "Cabelos brancos azulados, olhos violeta elétrico e marcas sombrias que percorrem o corpo quando conjura magia.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          forca: 12,
          destreza: 16,
          constituicao: 18,
          inteligencia: 20,
          sabedoria: 15,
          carisma: 14,
          pontos_vida_max: 168,
          pontos_vida_atual: 168,
          classe_armadura: 21,
          iniciativa: 3,
          velocidade: "9m",
          condicoes_atuais: "Nenhuma",

          /* ===============================
           * HABILIDADES E MAGIAS
           * =============================== */
          habilidades_passivas: "Afinidade Elemental Tripla (Gelo, Raio e Trevas), Resistência a dano elétrico e gélido.",
          habilidades_ativas: "Criação de Armas de Gelo, Armadura das Trevas Refletora, Explosão Elétrica Sombria.",
          magias_conhecidas: "Lança de Gelo, Tempestade Elétrica, Manto das Sombras, Prisão Glacial, Raio do Eclipse.",
          magias_preparadas: "Lança de Gelo, Armadura das Trevas, Raio do Eclipse, Campo Congelante.",
          slots_magia: "4°: 3 | 5°: 3 | 6°: 2 | 7°: 2 | 8°: 1 | 9°: 1",
          atributo_conjurador: "Inteligência",
          cd_magia: 19,
          recursos_descanso: "Recupera 1 uso de Armadura das Trevas por descanso curto.",
          habilidade_assinatura: "Eclipse Absoluto",
          talentos_proficiências: "Concentração Aprimorada, Conjurador de Guerra, Proficiência em Arcanismo e Religião",

          /* ===============================
           * INVENTÁRIO
           * =============================== */
          equipamentos_basicos: "Grimório do Eclipse, Catalisador Arcano Sombrio",
          itens_utilizaveis: "Poção de Mana Superior, Fragmento de Gelo Negro",
          itens_chave: "Coração Cristalizado do Vazio",
          itens_maldicao: "Marca Residual do Abismo",
          moedas: "3200 PO, 540 PP",
          peso_carga: 38.5,
          recursos: "Essência Sombria, Energia Elemental",

          /* ===============================
           * COMBATE
           * =============================== */
          acao_principal: "Conjuração de magias elementais ofensivas",
          acao_bonus: "Ativar Armadura das Trevas ou conjurar arma de gelo",
          reacao: "Reflexão Sombria (reflete ataque recebido)",
          ataques_magias: "Lança de Gelo (4d10 gelo), Raio do Eclipse (6d8 elétrico + trevas)",
          tipos_dano: "Gelo, Raio, Trevas",
          resistencias: "Gelo, Raio",
          fraquezas: "Luz Radiante",
          testes_resistencia: "CON +10, INT +11, SAB +8",

          /* ===============================
           * PERSONALIDADE
           * =============================== */
          motivacoes: "Dominar o equilíbrio entre luz e escuridão através dos elementos.",
          objetivo_curto: "Aprimorar o controle absoluto da Armadura das Trevas.",
          objetivo_longo: "Tornar-se uma entidade arcana além da mortalidade.",
          crenca_limitante: "Acredita que o poder sempre cobra um preço.",
          linha_moral: "Não ataca inocentes, mas não hesita contra ameaças.",
          medos_fraquezas: "Perder o controle das trevas interiores.",
          traços_personalidade: "Frio, calculista e extremamente focado.",
          ideais: "Equilíbrio através do poder.",
          vinculos: "Ligado à antiga Ordem do Norte Congelado.",
          defeitos: "Obcecado por controle absoluto.",

          /* ===============================
           * HISTÓRIA
           * =============================== */
          background: "Frost foi treinado desde jovem em artes arcanas proibidas, sobrevivendo a rituais que fundiram sua alma aos elementos.",
          eventos_marcantes: "Sobreviveu ao Colapso do Círculo Arcano Negro.",
          conexoes: "Mestres arcanos exilados e entidades do vazio.",
          segredos: "Seu corpo já não é totalmente humano.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          frases_efeito: "O frio, o raio e as trevas obedecem apenas à minha vontade."
      },

      /* ===== Kyle Willian === */
      {
          id: 2,

          /* ===============================
           * IMAGEM
           * =============================== */
          tipo_imagem: "link",
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/29/f1/18/29f11839db37c30f85340268611457d7.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Kyle Willian",
          raca: "Humano Abençoado",
          classe: "Paladino Arcano",
          subclasse: "Arauto da Chama Solar",
          nivel: 16,
          experiencia: "Veterano de cruzadas sagradas e guerras contra entidades das trevas.",
          atributo_principal: "Carisma",
          bonus_proficiencia: 5,
          alinhamento: "Leal e Bom",
          origem_cultural: "Ordem da Luz Escarlate",
          titulo_reputacao: "Portador da Chama Divina",
          idade: 29,
          genero: "Masculino",
          altura: "1,85m",
          peso: "88kg",
          aparencia: "Armadura dourada marcada por runas solares, olhos dourados e cicatrizes de batalhas sagradas.",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          forca: 18,
          destreza: 12,
          constituicao: 17,
          inteligencia: 13,
          sabedoria: 14,
          carisma: 19,
          pontos_vida_max: 154,
          pontos_vida_atual: 154,
          classe_armadura: 20,
          iniciativa: 1,
          velocidade: "9m",
          condicoes_atuais: "Inspirado",

          /* ===============================
           * HABILIDADES E MAGIAS
           * =============================== */
          habilidades_passivas: "Aura de Luz Sagrada, Resistência a fogo, bônus moral a aliados próximos.",
          habilidades_ativas: "Espada de Fogo Sagrado, Explosão Solar, Julgamento da Luz.",
          magias_conhecidas: "Chama Sagrada, Golpe Flamejante, Escudo da Fé, Luz Purificadora.",
          magias_preparadas: "Espada de Fogo Sagrado, Explosão Solar, Cura Radiante.",
          slots_magia: "3°: 3 | 4°: 3 | 5°: 2 | 6°: 1",
          atributo_conjurador: "Carisma",
          cd_magia: 18,
          recursos_descanso: "Recupera usos de Aura e Explosão Solar em descanso longo.",
          habilidade_assinatura: "Avatar da Chama Solar",
          talentos_proficiências: "Combate com Armas Marciais, Conjurador de Guerra, Proficiência em Religião e Intimidação",

          /* ===============================
           * INVENTÁRIO
           * =============================== */
          equipamentos_basicos: "Espada Longa Sagrada, Armadura Pesada Consagrada, Símbolo Divino",
          itens_utilizaveis: "Poção de Cura Maior, Óleo Consagrado",
          itens_chave: "Fragmento do Sol Eterno",
          itens_maldicao: "Nenhum",
          moedas: "1850 PO, 230 PP",
          peso_carga: 42.0,
          recursos: "Energia Divina, Fervor Sagrado",

          /* ===============================
           * COMBATE
           * =============================== */
          acao_principal: "Ataques corpo a corpo com espada imbuída de fogo e luz",
          acao_bonus: "Ativar Aura de Luz ou Golpe Flamejante",
          reacao: "Intervenção Radiante (reduz dano aliado)",
          ataques_magias: "Espada de Fogo Sagrado (2d8 fogo + 2d8 radiante), Explosão Solar (5d10 radiante)",
          tipos_dano: "Fogo, Radiante",
          resistencias: "Fogo, Radiante",
          fraquezas: "Trevas",
          testes_resistencia: "FOR +9, CON +8, CAR +9",

          /* ===============================
           * PERSONALIDADE
           * =============================== */
          motivacoes: "Proteger os inocentes e erradicar a corrupção das trevas.",
          objetivo_curto: "Purificar territórios corrompidos.",
          objetivo_longo: "Tornar-se um campeão eterno da Luz.",
          crenca_limitante: "Acredita que falhar significa condenar outros.",
          linha_moral: "Nunca ataca inocentes ou aliados.",
          medos_fraquezas: "Fracassar diante da própria fé.",
          traços_personalidade: "Honrado, determinado e inspirador.",
          ideais: "Justiça, sacrifício e redenção.",
          vinculos: "Ordem da Luz Escarlate e seus companheiros.",
          defeitos: "Rigidez moral excessiva.",

          /* ===============================
           * HISTÓRIA
           * =============================== */
          background: "Kyle foi escolhido pela Ordem da Luz após sobreviver a um massacre causado por forças das trevas.",
          eventos_marcantes: "Derrotou um Arquidemônio durante a Cruzada Solar.",
          conexoes: "Altos clérigos, paladinos e entidades solares.",
          segredos: "Seu poder cresce à medida que se aproxima do sacrifício final.",

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          frases_efeito: "Enquanto houver luz, as trevas jamais vencerão."
      }


  ];


  const MAGIA_DATA = [
      /* ===== Praga que Rasteja === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          // controle de formulário: upload | link
          tipo_imagem: "link",

          // tipo real do recurso: arquivo | url
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/5c/b3/a9/5cb3a9166bff6d22840b6ea2dd957253.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Praga que Rasteja",
          escola: "Necromancia",
          nivel: 4,
          classe_usuario: "Bruxo, Feiticeiro, Clérigo da Ruína",
          origem_magia: "Corrupção sombria e entidades parasitárias do além",
          escala_magia: "Escala com o nível do conjurador",

          /* ===============================
           * CONJURAÇÃO
           * =============================== */
          acao_conjuracao: "1 ação",
          custo_conjuracao: "1 espaço de magia de 4º nível",
          ritual: false,

          /* ===============================
           * COMPONENTES
           * =============================== */
          verbal: true,
          somatico: true,
          material: "Um fragmento de carne apodrecida envolto em fios negros",

          /* ===============================
           * EFEITOS
           * =============================== */
          alvo: "1 criatura inicial, com propagação para aliados próximos",
          area_efeito: "Raio de 6m ao redor do alvo final",
          duracao: "Até 3 rodadas ou até a explosão",
          tipo_efeito: "Doença mágica progressiva",
          efeito_principal: `
Ao ser conjurada, uma praga invisível infecta o alvo inicial sem que ele perceba.
No início de cada rodada, a praga se move silenciosamente para o aliado mais próximo
num raio de 3m, priorizando criaturas vivas. Após atingir 3 criaturas ou ao final
da duração, a praga explode, causando dano necrótico em área.
`,

          /* ===============================
           * RESISTÊNCIAS E LIMITES
           * =============================== */
          resistencia: "Teste de Constituição reduz o dano pela metade",
          limites_uso: "Uma vez por descanso longo",
          interrupcoes: "A magia é dissipada se todas as criaturas infectadas morrerem antes da explosão",

          /* ===============================
           * RISCOS E CONSEQUÊNCIAS
           * =============================== */
          falha_critica: `
Se o conjurador falhar criticamente, a praga retorna e o infecta,
contando-o como o primeiro alvo da progressão.
`,
          custo_narrativo: "O uso frequente atrai entidades parasitárias para a região",
          rastro_magico: "Resíduos necróticos quase imperceptíveis permanecem no local",

          /* ===============================
           * EVOLUÇÃO E VÍNCULO
           * =============================== */
          aprimoramento: `
Em níveis superiores, a praga pode atingir mais alvos,
aumentar o raio da explosão ou causar efeitos secundários
como medo ou enfraquecimento.
`,
          vinculo: "A magia cria uma ligação temporária entre o conjurador e as entidades da praga",
          variacoes_regionais: `
Em regiões profanas, a praga se torna visível como veias negras sob a pele.
Em áreas sagradas, sua duração é reduzida pela metade.
`
      },

      /* ===== Bola de Fogo Giratória === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          // upload | link
          tipo_imagem: "link",

          // arquivo | url
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/4b/60/dc/4b60dc40d5b88c0c3bf1e44c82820d72.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Bola de Fogo Giratória",
          escola: "Evocação",
          nivel: 3,
          classe_usuario: "Mago, Feiticeiro",
          origem_magia: "Manipulação arcana do fogo concentrado em rotação contínua",
          escala_magia: "Aumenta dano e duração ao conjurar em níveis superiores",

          /* ===============================
           * CONJURAÇÃO
           * =============================== */
          acao_conjuracao: "1 ação",
          custo_conjuracao: "1 espaço de magia de 3º nível",
          ritual: false,

          /* ===============================
           * COMPONENTES
           * =============================== */
          verbal: true,
          somatico: true,
          material: "Uma esfera de resina inflamável e pó de enxofre",

          /* ===============================
           * EFEITOS
           * =============================== */
          alvo: "Criaturas dentro da área da esfera",
          area_efeito: "Esfera giratória de 4m de raio",
          duracao: "Concentração, até 1 minuto",
          tipo_efeito: "Dano contínuo de fogo",
          efeito_principal: `
Uma esfera de fogo em rotação surge em um ponto escolhido.
No momento da conjuração, criaturas na área sofrem dano de fogo.
Enquanto a magia durar, a bola gira violentamente, causando dano
a qualquer criatura que inicie o turno ou atravesse sua área.
O conjurador pode mover a esfera até 6m por turno como ação bônus.
`,

          /* ===============================
           * RESISTÊNCIAS E LIMITES
           * =============================== */
          resistencia: "Teste de Destreza reduz o dano pela metade",
          limites_uso: "Limitada pela concentração do conjurador",
          interrupcoes: "Perde o efeito se a concentração for quebrada",

          /* ===============================
           * RISCOS E CONSEQUÊNCIAS
           * =============================== */
          falha_critica: `
A esfera se desestabiliza e explode próxima ao conjurador,
causando metade do dano base nele e encerrando a magia.
`,
          custo_narrativo: "O uso excessivo pode incendiar estruturas e áreas próximas",
          rastro_magico: "O ar permanece superaquecido e ondulante por alguns minutos",

          /* ===============================
           * EVOLUÇÃO E VÍNCULO
           * =============================== */
          aprimoramento: `
Em níveis mais altos, o raio da esfera aumenta e o dano
por rodada é intensificado. Pode adquirir efeitos secundários
como empurrar inimigos ou deixar o solo em chamas.
`,
          vinculo: "A esfera responde diretamente à vontade do conjurador enquanto concentrado",
          variacoes_regionais: `
Em regiões vulcânicas, a esfera assume coloração branca intensa.
Em áreas aquáticas, gera vapor escaldante e reduz a visibilidade.
`
      }


  ];

  const HABILIDADE_DATA = [
      /* ===== Sangue Frio === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/e8/db/98/e8db98d74f6bce3a166dce72a62aed4e.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Sangue Frio",
          tipo: "Habilidade Passiva",
          subtipo: "Mental / Controle Emocional",
          alinhamento: "Neutro",
          classe_desafio: null,
          categoria_perigo: "Baixo",

          /* ===============================
           * FÍSICO
           * (habilidade não possui corpo físico)
           * =============================== */
          tamanho: null,
          velocidade: null,
          peso_altura: null,
          aparencia: "A mente do usuário permanece firme e inabalável, mesmo sob pressão extrema.",
          presenca_ambiental: "A presença transmite calma tensa e confiança silenciosa.",
          localizacao_preferida: "Situações de confronto direto ou decisões críticas",

          /* ===============================
           * ATRIBUTOS
           * (não altera atributos diretamente)
           * =============================== */
          for: null,
          des: null,
          con: null,
          int: null,
          sab: null,
          car: null,

          /* ===============================
           * MECÂNICAS
           * =============================== */
          iniciativa: null,
          sentidos: "Consciência emocional aguçada",
          percepcao_passiva: null,
          idiomas: null,
          forma_comunicacao: "Postura firme, olhar estável e respostas calculadas",

          /* ===============================
           * RESISTÊNCIAS
           * =============================== */
          resistencias: "Resistência a efeitos de medo, intimidação e pânico",
          imunidades: null,
          vulnerabilidades: null,
          testes_resistencia: "Vantagem em testes de resistência contra medo",
          pericias: "Autocontrole, Intuição",

          /* ===============================
           * COMPORTAMENTO
           * =============================== */
          origem: "Treinamento psicológico extremo ou experiências traumáticas superadas.",
          motivacoes: "Manter o controle da situação e tomar decisões racionais sob risco.",
          habito_social: "Calmo, observador e difícil de intimidar.",
          impacto_mundo: "Usuários desta habilidade tornam-se líderes confiáveis em crises.",

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: null,
          acoes_especiais: `
Enquanto estiver diante de um inimigo mais poderoso,
o usuário não sofre penalidades por medo e pode escolher
agir normalmente em momentos críticos.
`,
          acoes_lendarias: null,

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: null,
          conhecimento_obtido: "Autodomínio emocional e leitura de situações de risco.",
          beneficios_temporarios: "Imunidade a medo por 1 cena ou encontro.",

          /* ===============================
           * NOTAS
           * =============================== */
          notas_opcionais: `
Pode ser ativada automaticamente em situações de vida ou morte.
Não impede efeitos físicos, apenas psicológicos.
`,
          evolucao: "Pode evoluir para 'Mente Inabalável', concedendo bônus adicionais.",
          impacto_ambiente: "Reduz o caos emocional em grupos aliados próximos."
      },

      /* ===== Ultra Instinto === */
      {
          id: 2,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://static.wikia.nocookie.net/superpoderes/images/9/9e/Hiper_Instintos_Goku.jpg/revision/latest?cb=20181207002447&path-prefix=pt-br",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Ultra Instinto",
          tipo: "Habilidade Passiva",
          subtipo: "Estado de Combate",
          alinhamento: "Neutro",
          classe_desafio: "Alta",
          categoria_perigo: "Crítico",

          /* ===============================
           * CARACTERÍSTICAS FÍSICAS
           * =============================== */
          tamanho: null,
          velocidade: "Aumentada drasticamente durante a ativação",
          peso_altura: null,
          aparencia: `
O corpo do usuário reage sozinho, com movimentos fluidos e precisos.
Os olhos mantêm foco absoluto e a respiração torna-se controlada,
mesmo sob ferimentos graves.
`,
          presenca_ambiental: `
A sensação ao redor é de tensão extrema.
O tempo parece desacelerar para quem observa o usuário em ação.
`,
          localizacao_preferida: "Ativa-se em combates de alto risco ou situações de morte iminente",

          /* ===============================
           * ATRIBUTOS
           * =============================== */
          for: null,
          des: 18,
          con: 14,
          int: 16,
          sab: 20,
          car: null,

          /* ===============================
           * MECÂNICAS GERAIS
           * =============================== */
          iniciativa: 10,
          sentidos: "Percepção aguçada, leitura corporal e previsão de movimentos hostis",
          percepcao_passiva: 22,
          idiomas: null,
          forma_comunicacao: "Silenciosa, baseada em instinto e reflexo",

          /* ===============================
           * RESISTÊNCIAS E PERÍCIAS
           * =============================== */
          resistencias: "Vantagem em testes de esquiva enquanto ativa",
          imunidades: null,
          vulnerabilidades: "Exaustão física severa após o uso",
          testes_resistencia: "DES +8, SAB +10",
          pericias: "Acrobacia, Percepção, Reflexos",

          /* ===============================
           * COMPORTAMENTO E LORE
           * =============================== */
          origem: `
Estado raro alcançado quando o corpo assume o controle total,
ignorando dor, medo e hesitação para garantir a sobrevivência.
`,
          motivacoes: `
Sobrevivência absoluta. O corpo reage antes que a mente compreenda o perigo.
`,
          habito_social: "Ativação solitária, não depende de aliados",
          impacto_mundo: `
Usuários do Ultra Instinto são vistos como lendas vivas,
capazes de lutar mesmo à beira da morte.
`,

          /* ===============================
           * AÇÕES
           * =============================== */
          ataques_comuns: null,
          acoes_especiais: `
Condição: HP igual ou inferior a 10%.

Efeito:
- O usuário pode reagir antes de ataques inimigos.
- Pode prever movimentos imediatos e executar esquivas automáticas.
- Ganha uma reação adicional por turno.

Custo:
- Após o término, sofre níveis de exaustão física.
- Penalidade progressiva em CON e FOR até descanso adequado.
`,
          acoes_lendarias: null,

          /* ===============================
           * RECOMPENSAS
           * =============================== */
          tesouro: null,
          conhecimento_obtido: `
Compreensão profunda dos próprios limites físicos e mentais.
`,
          beneficios_temporarios: `
Aumento temporário de DES e SAB enquanto o estado estiver ativo.
`,

          /* ===============================
           * NOTAS FINAIS
           * =============================== */
          notas_opcionais: `
Não pode ser ativado manualmente.
Se forçado repetidamente, pode causar danos permanentes ao corpo.
`,
          evolucao: `
Usuários experientes podem reduzir o desgaste físico
ou prolongar o tempo de ativação.
`,
          impacto_ambiente: `
Combates tornam-se extremamente imprevisíveis,
com movimentos quase impossíveis de acompanhar a olho nu.
`
      },


  ];

  const CENARIO_DATA = [
      /* ===== A Ravina dos Uivantes === */
      {
          id: 1,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/cb/18/a4/cb18a476e07ca6735685cd1119f4150b.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "A Ravina dos Uivantes",
          tipo: "Região Selvagem",
          ambientacao: "Fantasia sombria",
          periodo_temporal: "Era das Cinzas",

          /* ===============================
           * GEOGRAFIA E AMBIENTE
           * =============================== */
          descricao_fisica: `
Uma ravina profunda e sinuosa, cercada por paredões de pedra escura e
fendas naturais que amplificam qualquer som. Ventos constantes percorrem
o vale, produzindo uivos fantasmagóricos que ecoam dia e noite.
`,
          clima: "Frio, ventoso e instável",
          recursos_naturais: `
Cristais de eco sonoro, musgos luminescentes e veios minerais raros
escondidos nas paredes da ravina.
`,
          locais_importantes: `
O Desfiladeiro dos Lamentos, a Ponte Quebrada de Karuun,
as Cavernas do Vento Negro e o Altar Esquecido no fundo da ravina.
`,

          /* ===============================
           * POPULAÇÃO E CULTURA
           * =============================== */
          racas_especies: `
Tribos humanas nômades, bestas lupinas corrompidas,
espíritos do vento e criaturas subterrâneas.
`,
          sociedade: `
Pequenos clãs sobrevivem em constante migração,
evitando permanecer muito tempo no mesmo local.
`,
          crencas_religiao: `
Crença nos Espíritos do Vento e no Uivo Ancestral,
considerado um presságio de morte ou mudança.
`,
          linguas_costumes: `
Dialetos rústicos, sinais sonoros com chifres de osso
e rituais realizados durante tempestades de vento.
`,

          /* ===============================
           * HISTÓRIA E POLÍTICA
           * =============================== */
          eventos_importantes: `
O Colapso da Montanha Branca, que criou a ravina,
e a Guerra dos Ecos, onde exércitos inteiros desapareceram.
`,
          conflitos_atuais: `
Disputas entre clãs pelo controle de rotas seguras
e ataques constantes de criaturas uivantes.
`,
          lideres_personagens: `
O Andarilho Surdo, líder de um clã resistente ao som,
e a Matriarca dos Ecos, entidade ligada à ravina.
`,
          aliancas_inimizades: `
Alianças frágeis entre clãs humanos e inimizade total
com as criaturas do vento negro.
`,

          /* ===============================
           * MAGIA E TECNOLOGIA
           * =============================== */
          nivel_tecnologico: "Primitivo a medieval",
          presenca_magia: "Alta e instável",
          instituicoes_magicas_cientificas: `
Xamãs do Vento, círculos druidicos esquecidos
e ruínas de uma antiga torre arcana.
`,

          /* ===============================
           * AMEAÇAS E DESAFIOS
           * =============================== */
          inimigos_comuns: `
Lobos espectrais, harpias do eco,
bandidos adaptados ao terreno e elementais do ar.
`,
          perigos_naturais: `
Deslizamentos de rocha, rajadas de vento extremas,
fendas ocultas e desorientação sonora.
`,
          conflitos_internos: `
Traições entre clãs e disputas por artefatos sonoros.
`,
          misterios_segredos: `
A origem real dos uivos e a existência de algo antigo
adormecido no fundo da ravina.
`,

          /* ===============================
           * EXPLORAÇÃO E INTERAÇÃO
           * =============================== */
          locais_aventuras: `
Exploração das cavernas profundas, travessia da ponte
quebrada e investigação do altar esquecido.
`,
          npcs_importantes: `
Guardiões do Eco, mercadores errantes e espíritos aprisionados.
`,
          recursos_jogadores: `
Abrigos naturais, trilhas secretas e cristais amplificadores de magia.
`,
          recompensas_tesouros: `
Artefatos sonoros, armas encantadas com vento,
mapas antigos e conhecimento proibido.
`
      },

      /* ===== Morro dos Lamentos === */
      {
          id: 2,

          /* ===============================
           * IMAGEM
           * =============================== */
          imagem_tipo: "url",
          imagem_valor: "https://i.pinimg.com/736x/fc/71/43/fc71436154f5ec5c34af535dd30c81ad.jpg",

          /* ===============================
           * IDENTIFICAÇÃO
           * =============================== */
          nome: "Morro dos Lamentos",
          tipo: "Região Amaldiçoada",
          ambientacao: "Fantasia sombria",
          periodo_temporal: "Era do Crepúsculo",

          /* ===============================
           * GEOGRAFIA E AMBIENTE
           * =============================== */
          descricao_fisica: `
Um morro íngreme e isolado, constantemente envolto por névoa espessa.
Cruzamentos de trilhas antigas levam a ruínas esquecidas, árvores mortas
e pedras marcadas por símbolos de luto. À noite, lamentos ecoam pelo terreno.
`,
          clima: "Frio, úmido e encoberto por névoa",
          recursos_naturais: `
Ervas funerárias, pedras de lamento (minerais que absorvem som)
e restos ósseos impregnados de energia espectral.
`,
          locais_importantes: `
O Cemitério Afundado, a Capela do Último Canto,
a Árvore dos Enforcados e as Trilhas do Silêncio.
`,

          /* ===============================
           * POPULAÇÃO E CULTURA
           * =============================== */
          racas_especies: `
Espíritos errantes, mortos inquietos, eremitas humanos
e criaturas atraídas pela energia da dor.
`,
          sociedade: `
Não há sociedade estruturada. Pequenos grupos de cultistas
e andarilhos sobrevivem isolados e em constante tensão.
`,
          crencas_religiao: `
Culto aos mortos, veneração ao sofrimento como forma
de purificação espiritual e rituais de lamento coletivo.
`,
          linguas_costumes: `
Sussurros rituais, cânticos fúnebres e marcas gravadas
em pedra para homenagear os mortos.
`,

          /* ===============================
           * HISTÓRIA E POLÍTICA
           * =============================== */
          eventos_importantes: `
O Massacre do Morro, onde uma vila inteira foi dizimada,
e a Consagração Profana que amaldiçoou a região.
`,
          conflitos_atuais: `
Disputa entre cultistas e necromantes pelo controle
das energias espirituais do morro.
`,
          lideres_personagens: `
A Dama Velada, espírito ancestral do morro,
e o Sepultureiro Cego, guardião das lápides antigas.
`,
          aliancas_inimizades: `
Alianças temporárias entre cultistas e total hostilidade
contra forasteiros e ordens religiosas.
`,

          /* ===============================
           * MAGIA E TECNOLOGIA
           * =============================== */
          nivel_tecnologico: "Primitivo a medieval",
          presenca_magia: "Muito alta e instável",
          instituicoes_magicas_cientificas: `
Círculos necromânticos improvisados,
rituais antigos gravados em lápides e totens espirituais.
`,

          /* ===============================
           * AMEAÇAS E DESAFIOS
           * =============================== */
          inimigos_comuns: `
Aparições, mortos-vivos, sombras chorosas
e bestas corrompidas pelo luto.
`,
          perigos_naturais: `
Deslizamentos, neblina desorientadora,
gritos espectrais e drenagem emocional.
`,
          conflitos_internos: `
Disputas entre entidades espirituais presas ao local
e conflitos entre cultistas rivais.
`,
          misterios_segredos: `
A verdadeira origem da maldição e a existência
de algo enterrado sob o Cemitério Afundado.
`,

          /* ===============================
           * EXPLORAÇÃO E INTERAÇÃO
           * =============================== */
          locais_aventuras: `
Exploração de criptas soterradas, rituais interrompidos
e investigação da Capela do Último Canto.
`,
          npcs_importantes: `
Espíritos arrependidos, o Sepultureiro Cego
e viajantes presos ao morro.
`,
          recursos_jogadores: `
Ervas raras, fragmentos espirituais,
atalhos ocultos pela neblina.
`,
          recompensas_tesouros: `
Relíquias necromânticas, artefatos espirituais,
conhecimento proibido e favores dos mortos.
`
      }

  ];

  // Exportar os dados para uso em outros arquivos
  if (typeof window !== 'undefined') {
      window.CRIATURA_DATABASE = CRIATURA_DATA;
      window.PERSONAGEM_DATABASE = PERSONAGEM_DATA;
      window.EQUIPAMENTO_DATABASE = EQUIPAMENTO_DATA;
      window.MAGIA_DATABASE = MAGIA_DATA;
      window.HABILIDADE_DATABASE = HABILIDADE_DATA;
      window.CENARIO_DATABASE = CENARIO_DATA;

      // Exporta todas as entidades em um único objeto para o painel de referência
      window.REFERENCE_DATABASE = {
          criatura: CRIATURA_DATA,
          personagem: PERSONAGEM_DATA,
          equipamento: EQUIPAMENTO_DATA,
          magia: MAGIA_DATA,
          habilidade: HABILIDADE_DATA,
          cenario: CENARIO_DATA
      };

      console.log(`📚 [Banco de Dados] Carregado com sucesso:
      - ${CRIATURA_DATA.length} criaturas
      - ${PERSONAGEM_DATA.length} personagens
      - ${EQUIPAMENTO_DATA.length} equipamentos
      - ${MAGIA_DATA.length} magias
      - ${HABILIDADE_DATA.length} habilidades
      - ${CENARIO_DATA.length} cenários
    `);
  }