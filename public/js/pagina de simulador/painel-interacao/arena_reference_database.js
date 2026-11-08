// Banco de referência local para a versão estática da Arena.
// Mantém fichas, portraits, tokens e estatísticas em uma mesma base compartilhada.
(function () {
  const token = (file) => '/images/player1.jpg';
  const portrait = (file) => '/images/player1.jpg';

  const data = {
    personagem: [
      {
        id: 1,
        nome: 'Thorin Forjaférrea',
        nivel: 5,
        raca: 'Anão',
        tipo: 'guerreiro',
        classe: 'Guerreiro',
        role: 'Tanque',
        imagem_valor: portrait('thorin'),
        portraitImage: portrait('thorin'),
        tokenIconImage: token('thorin'),
        hp: 85,
        maxHp: 100,
        stamina: 45,
        maxStamina: 60,
        mana: 0,
        maxMana: 0,
        attrs: { FOR: 16, DES: 13, CON: 14, INT: 10, SAB: 12, CAR: 11 },
        status: [{ type: 'buff', label: 'Guardião', desc: '+2 CA ao proteger aliados' }],
        actions: {
          attack: [
            { name: 'Machadada Pesada', meta: '1 ação • Alcance 1,5m', disabled: false },
            { name: 'Ataque de Oportunidade', meta: 'Reação • Corpo a corpo', disabled: false }
          ],
          defense: [
            { name: 'Postura Defensiva', meta: '1 ação • +2 CA', disabled: false },
            { name: 'Proteger Aliado', meta: 'Reação • Reduz dano', disabled: false }
          ]
        },
        descricao: 'Guerreiro resistente usado como tanque do grupo.',
        gm: {
          funcao: 'Linha de frente / proteção',
          leitura: 'É o personagem mais confiável para segurar pressão física e proteger aliados próximos.',
          forteContra: 'Ataques físicos diretos, empurrões e inimigos que precisam atravessar a linha de frente.',
          pressioneCom: 'Mobilidade forçada, efeitos que ignoram a linha de frente e testes de DES.',
          oportunidade: 'Coloque uma escolha entre manter a posição e abandonar a linha para salvar outro personagem.'
        }
      },
      {
        id: 2,
        nome: 'Lyralei Luaverde',
        nivel: 4,
        raca: 'Elfa',
        tipo: 'mago',
        classe: 'Maga',
        role: 'Controle mágico',
        imagem_valor: portrait('lyralei'),
        portraitImage: portrait('lyralei'),
        tokenIconImage: token('lyralei'),
        hp: 70,
        maxHp: 90,
        stamina: 35,
        maxStamina: 50,
        mana: 95,
        maxMana: 120,
        attrs: { FOR: 8, DES: 16, CON: 12, INT: 18, SAB: 15, CAR: 14 },
        status: [{ type: 'buff', label: 'Foco Arcano', desc: '+2 em testes de concentração' }],
        actions: {
          attack: [{ name: 'Cajado Arcano', meta: '1 ação • Alcance 1,5m', disabled: false }],
          magic: [
            { name: 'Raio Arcano', meta: '1 ação • 1d10 elétrico', disabled: false },
            { name: 'Escudo Mágico', meta: 'Reação • +5 CA', disabled: false },
            { name: 'Bola de Fogo', meta: '2 ações • 3d6 fogo', disabled: false }
          ]
        },
        descricao: 'Conjuradora focada em controle e dano mágico.',
        gm: {
          funcao: 'Controle / dano mágico',
          leitura: 'Tem grande impacto quando consegue manter distância e escolher onde aplicar magia.',
          forteContra: 'Grupos de inimigos, ameaças vulneráveis a magia e situações resolvidas por conhecimento arcano.',
          pressioneCom: 'Aproximação rápida, agarrões, veneno e ameaças que forcem testes físicos.',
          oportunidade: 'Telegraphe perigos antes de atingi-la; ela funciona melhor quando pode tomar decisões de posicionamento.'
        }
      },
      {
        id: 3,
        nome: 'Pip Dedosligeiros',
        nivel: 3,
        raca: 'Halfling',
        tipo: 'ladino',
        classe: 'Ladino',
        role: 'Infiltração',
        imagem_valor: portrait('pip'),
        portraitImage: portrait('pip'),
        tokenIconImage: token('pip'),
        hp: 45,
        maxHp: 55,
        stamina: 35,
        maxStamina: 45,
        mana: 0,
        maxMana: 0,
        attrs: { FOR: 9, DES: 16, CON: 11, INT: 12, SAB: 13, CAR: 14 },
        status: [{ type: 'debuff', label: 'Envenenado', desc: '-5 HP por turno' }],
        actions: {
          attack: [
            { name: 'Ataque Furtivo', meta: '1 ação • +2d6 dano', disabled: false },
            { name: 'Adaga Arremessada', meta: '1 ação • Alcance 9m', disabled: false }
          ],
          item: [{ name: 'Ferramentas de Ladrão', meta: '1 ação • Abrir fechadura', disabled: false }]
        },
        descricao: 'Especialista em furtividade, armadilhas e ataques oportunos.',
        gm: {
          funcao: 'Mobilidade / infiltração',
          leitura: 'É excelente para explorar brechas, mas sofre quando fica preso ou precisa resistir a efeitos prolongados.',
          forteContra: 'Alvos distraídos, terreno com cobertura, armadilhas e situações que premiem mobilidade.',
          pressioneCom: 'Veneno, agarrões, áreas sem cobertura e inimigos que bloqueiem rotas de fuga.',
          oportunidade: 'Dê rotas alternativas, objetos alcançáveis e decisões rápidas que recompensem criatividade.'
        }
      }
    ],
    criatura: [
      {
        id: 1,
        nome: 'Aranha Gigante',
        nivel: 2,
        tipo: 'normal',
        categoria_inimigo: 'normal',
        tamanho_token: 1,
        imagem_valor: portrait('aranha'),
        portraitImage: portrait('aranha'),
        tokenIconImage: token('aranha'),
        hp: 36,
        maxHp: 60,
        stamina: 32,
        maxStamina: 45,
        mana: 0,
        maxMana: 0,
        attrs: { FOR: 14, DES: 16, CON: 12, INT: 3, SAB: 10, CAR: 4 },
        status: [{ type: 'debuff', label: 'Peçonha', desc: 'Pode aplicar veneno ao acertar' }],
        actions: {
          attack: [
            { name: 'Mordida Venenosa', meta: '1 ação • Alcance 1,5m', disabled: false },
            { name: 'Disparo de Teia', meta: '1 ação • Alcance 9m', disabled: false }
          ],
          defense: [{ name: 'Escalada Rápida', meta: 'Movimento • Ignora parede', disabled: false }]
        },
        descricao: 'Criatura rápida que prende alvos com teias.',
        gm: {
          funcao: 'Caçadora / controle',
          objetivo: 'Isolar uma presa, imobilizá-la e arrastá-la para longe do grupo.',
          atrai: 'Personagens isolados, feridos ou que se afastem da formação.',
          melhorContra: 'Baixa mobilidade, testes físicos fracos e personagens separados.',
          ruimContra: 'Grupo unido, fogo sobre as teias e personagens que escapem facilmente de controle.',
          sozinho: 'Tenta capturar; evita uma troca de dano prolongada.',
          emGrupo: 'Uma aranha prende enquanto as outras cercam ou atacam a presa imobilizada.',
          moral: 'Recua se perder a rota para o ninho ou se as teias forem destruídas repetidamente.',
          tests: [
            { name: 'Disparo de Teia', ability: 'DES', dc: 12, consequence: 'Evitar ficar preso; falha cria oportunidade para isolamento.' },
            { name: 'Mordida Venenosa', ability: 'CON', dc: 12, consequence: 'Resistir à peçonha após a mordida.' }
          ],
          triggers: [
            'Se alguém ficar isolado: muda o foco para esse personagem.',
            'Se uma presa ficar imobilizada: tenta afastá-la do grupo.',
            'Se as teias forem queimadas: procura teto, parede ou nova rota de caça.'
          ],
          telegraph: 'Antes de disparar a teia, ela abaixa o corpo e alinha o abdômen diretamente com a presa.'
        }
      },
      {
        id: 2,
        nome: 'Espectro Sombrio',
        nivel: 4,
        tipo: 'normal',
        categoria_inimigo: 'normal',
        tamanho_token: 1,
        imagem_valor: portrait('espectro'),
        portraitImage: portrait('espectro'),
        tokenIconImage: token('token-generico'),
        hp: 42,
        maxHp: 70,
        stamina: 0,
        maxStamina: 0,
        mana: 50,
        maxMana: 80,
        attrs: { FOR: 8, DES: 15, CON: 12, INT: 13, SAB: 14, CAR: 16 },
        status: [{ type: 'debuff', label: 'Incorpóreo', desc: 'Resiste a dano físico comum' }],
        descricao: 'Inimigo incorpóreo com ataques de medo.',
        gm: {
          funcao: 'Pressão mental / perseguidor',
          objetivo: 'Quebrar a formação pelo medo e perseguir quem se afasta dos aliados.',
          atrai: 'Personagens assustados, sozinhos ou emocionalmente abalados.',
          melhorContra: 'Baixa SAB, pouca proteção mágica e alvos separados.',
          ruimContra: 'Luz sagrada, efeitos radiantes e grupos que mantenham apoio mútuo.',
          sozinho: 'Assombra e recua através do terreno, evitando confronto físico prolongado.',
          emGrupo: 'Alternam medo e perseguição para separar o alvo mais vulnerável.',
          moral: 'Não teme dano comum, mas evita fontes sagradas capazes de feri-lo de verdade.',
          tests: [
            { name: 'Presença Aterradora', ability: 'SAB', dc: 13, consequence: 'Resistir ao medo e manter a posição.' }
          ],
          triggers: [
            'Se alguém falhar contra medo: persegue esse personagem.',
            'Se surgir luz sagrada: perde terreno e procura cobertura.',
            'Se o grupo se separar: atravessa obstáculos para atacar a retaguarda.'
          ],
          telegraph: 'O ambiente esfria e o som parece desaparecer antes de sua presença invadir a mente.'
        }
      },
      {
        id: 3,
        nome: 'Dragão Ancião',
        nivel: 8,
        tipo: 'boss',
        categoria_inimigo: 'boss',
        tamanho_token: 2,
        imagem_valor: portrait('dragao'),
        portraitImage: portrait('dragao'),
        tokenIconImage: token('dragao'),
        hp: 160,
        maxHp: 160,
        stamina: 120,
        maxStamina: 140,
        mana: 80,
        maxMana: 100,
        attrs: { FOR: 22, DES: 12, CON: 20, INT: 16, SAB: 15, CAR: 18 },
        status: [{ type: 'buff', label: 'Aura Dracônica', desc: 'Causa medo em criaturas próximas' }],
        actions: {
          attack: [
            { name: 'Garras Duplas', meta: '1 ação • Alcance 3m', disabled: false },
            { name: 'Mordida Anciã', meta: '1 ação • Alcance 3m', disabled: false }
          ],
          magic: [{ name: 'Sopro Ígneo', meta: 'Recarga 5–6 • Cone 9m', disabled: false }],
          defense: [{ name: 'Asas Protetoras', meta: 'Reação • Reduz dano', disabled: false }]
        },
        descricao: 'Chefe do encontro. Ocupa 2x2 casas no mapa.',
        gm: {
          funcao: 'Chefe / pressão em área',
          objetivo: 'Dominar o espaço, forçar o grupo a se espalhar e punir quem ficar sem rota de fuga.',
          atrai: 'Grupos concentrados, personagens que desafiem sua autoridade e alvos expostos em linha reta.',
          melhorContra: 'Personagens agrupados e equipes sem resposta a medo ou dano em área.',
          ruimContra: 'Grupo espalhado, múltiplas direções de ataque e terreno que limite o uso do sopro ou das asas.',
          sozinho: 'Controla o campo com presença, deslocamento e ameaça de sopro; não precisa perseguir todo alvo.',
          emGrupo: 'Aliados menores devem empurrar os personagens para zonas onde o dragão consiga atingir vários de uma vez.',
          moral: 'Não foge por dano leve; considera recuar apenas se o objetivo do encontro deixar de valer o risco.',
          tests: [
            { name: 'Sopro Ígneo', ability: 'DES', dc: 16, consequence: 'Reduzir o dano do cone; agrupamento aumenta o valor do ataque.' },
            { name: 'Aura Dracônica', ability: 'SAB', dc: 15, consequence: 'Resistir ao medo e continuar aproximando-se normalmente.' }
          ],
          triggers: [
            'Se 2+ personagens alinharem ou agruparem: procura ângulo para o sopro.',
            'Se alguém ficar isolado: ameaça esse alvo sem abandonar o controle do centro.',
            'Se o grupo se espalhar: usa movimento para cortar rotas e obrigá-los a reposicionar.'
          ],
          telegraph: 'O peito infla, as escamas do pescoço aquecem e fumaça começa a escapar antes do sopro.'
        }
      }
    ],
    equipamento: [
      { id: 1, nome: 'Espada Rúnica', nivel: 3, tipo: 'arma', imagem_valor: portrait('generico'), portraitImage: portrait('generico'), tokenIconImage: token('token-generico'), descricao: 'Arma encantada com bônus mágico.' }
    ],
    objeto: [
      { id: 1, nome: 'Pedra Antiga', tipo: 'pedra', objectIcon: '🪨', descricao: 'Uma pedra pesada que pode servir de cobertura ou obstáculo.' },
      { id: 2, nome: 'Armadilha de Urso', tipo: 'armadilha', objectIcon: '⚠️', descricao: 'Armadilha mecânica colocada pelo mestre no terreno.' },
      { id: 3, nome: 'Baú de Suprimentos', tipo: 'item', objectIcon: '🧰', descricao: 'Recipiente que pode guardar itens, armas ou recompensas.' },
      { id: 4, nome: 'Lança Abandonada', tipo: 'arma', objectIcon: '🔱', descricao: 'Arma encontrada ou posicionada sobre o mapa.' }
    ],
    magia: [
      { id: 1, nome: 'Bola de Fogo', nivel: 3, tipo: 'fogo', imagem_valor: portrait('generico'), portraitImage: portrait('generico'), tokenIconImage: token('token-generico'), descricao: 'Explosão de chamas em área.' }
    ],
    habilidade: [
      { id: 1, nome: 'Investida Brutal', nivel: 2, tipo: 'combate', imagem_valor: portrait('generico'), portraitImage: portrait('generico'), tokenIconImage: token('token-generico'), descricao: 'Avanço ofensivo que empurra o alvo.' }
    ],
    cenario: [
      { id: 1, nome: 'Câmara Antiga', nivel: 1, tipo: 'masmorra', imagem_valor: portrait('generico'), portraitImage: portrait('generico'), tokenIconImage: token('token-generico'), descricao: 'Sala de pedra com ruínas e altar central.' }
    ]
  };

  // O manual pertence ao projeto da API, executado no canal 8001.
  const apiBaseUrl = 'http://127.0.0.1:8001/api';
  const apiCategories = {
    criatura: 'criaturas',
    equipamento: 'equipamentos',
    personagem: 'personagens',
    magia: 'magias',
    habilidade: 'habilidades',
    cenario: 'cenarios'
  };

  function imageFor(item) {
    const value = item?.imagem_valor || item?.imagem || item?.image || item?.image_url || '';
    if (!value) return '/images/player1.jpg';
    if (item?.imagem_tipo === 'arquivo' && !String(value).startsWith('/')) {
      return `/storage/${value}`;
    }
    return value;
  }

  function normalizeApiItem(item, type) {
    const image = imageFor(item);
    return {
      ...item,
      id: item?.id,
      nome: item?.nome || item?.name || 'Sem nome',
      sourceType: type,
      portraitImage: item?.portraitImage || image,
      tokenIconImage: item?.tokenIconImage || image
    };
  }

  async function loadManualDatabase() {
    const result = {};
    const entries = Object.entries(apiCategories);

    await Promise.all(entries.map(async ([type, endpoint]) => {
      try {
        const response = await fetch(`${apiBaseUrl}/${endpoint}`);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const payload = await response.json();
        const items = Array.isArray(payload) ? payload : payload.data;
        result[type] = Array.isArray(items) ? items.map((item) => normalizeApiItem(item, type)) : [];
      } catch (error) {
        result[type] = [];
        console.warn(`[Arena] Não foi possível carregar ${endpoint}:`, error.message);
      }
    }));

    return result;
  }

  async function loadUserDatabase() {
    const response = await fetch('/api/fichas-usuario', { headers: { Accept: 'application/json' } });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const payload = await response.json();
    return Object.fromEntries(Object.entries(payload).map(([type, items]) => [
      type,
      Array.isArray(items) ? items.map((item) => normalizeApiItem(item, type)) : []
    ]));
  }

  // A aba Manual não deve exibir exemplos locais: ela é preenchida somente
  // depois que a API do projeto externo responder.
  window.REFERENCE_DATABASE = Object.fromEntries(
    Object.keys(apiCategories).map((type) => [type, []])
  );
  window.USER_DATABASE = window.USER_DATABASE || {};
  window.ARENA_DATABASE = { manual: window.REFERENCE_DATABASE, usuario: window.USER_DATABASE };
  window.PERSONAGEM_DATABASE = window.REFERENCE_DATABASE.personagem;
  window.CRIATURA_DATABASE = window.REFERENCE_DATABASE.criatura;
  window.EQUIPAMENTO_DATABASE = window.REFERENCE_DATABASE.equipamento;
  window.MAGIA_DATABASE = window.REFERENCE_DATABASE.magia;
  window.HABILIDADE_DATABASE = window.REFERENCE_DATABASE.habilidade;
  window.CENARIO_DATABASE = window.REFERENCE_DATABASE.cenario;

  window.dispatchEvent(new CustomEvent('dadosCarregados', { detail: window.ARENA_DATABASE }));

  loadManualDatabase().then((manualData) => {
    window.REFERENCE_DATABASE = manualData;
    window.ARENA_DATABASE.manual = window.REFERENCE_DATABASE;
    window.PERSONAGEM_DATABASE = window.REFERENCE_DATABASE.personagem;
    window.CRIATURA_DATABASE = window.REFERENCE_DATABASE.criatura;
    window.EQUIPAMENTO_DATABASE = window.REFERENCE_DATABASE.equipamento;
    window.dispatchEvent(new CustomEvent('dadosCarregados', { detail: window.ARENA_DATABASE }));
  });

  loadUserDatabase().then((userData) => {
    window.USER_DATABASE = userData;
    window.ARENA_DATABASE.usuario = userData;
    window.dispatchEvent(new CustomEvent('dadosUsuarioCarregados', { detail: userData }));
  }).catch((error) => {
    console.warn('[Arena] Não foi possível carregar as fichas do usuário:', error.message);
    window.dispatchEvent(new CustomEvent('dadosUsuarioCarregados', { detail: window.USER_DATABASE }));
  });
})();
