  /**
 * Banco de Dados de Referência — RPG Manual
 *
 * Este arquivo importa os dados diretamente da API Laravel.
 * A API deve estar rodando em API_BASE_URL para os dados serem carregados.
 *
 * As variáveis globais (window.*_DATABASE) são populadas assim que
 * os dados chegam da API, mantendo compatibilidade com o restante do projeto.
 */

const API_BASE_URL = "http://127.0.0.1:8001/api";

// Variáveis que serão populadas pela API
let CRIATURA_DATA = [];
let EQUIPAMENTO_DATA = [];
let PERSONAGEM_DATA = [];
let MAGIA_DATA = [];
let HABILIDADE_DATA = [];
let CENARIO_DATA = [];

/**
 * Busca dados de um endpoint da API
 */
async function fetchFromAPI(endpoint) {
    try {
        const response = await fetch(`${API_BASE_URL}/${endpoint}`);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status} ao buscar ${endpoint}`);
        }

        const json = await response.json();

        if (json.success && json.data) {
            return json.data;
        }

        throw new Error(`Resposta inesperada da API para ${endpoint}`);
    } catch (error) {
        console.error(`❌ [Banco de Dados] Erro ao buscar ${endpoint}:`, error.message);
        return [];
    }
}

/**
 * Carrega todos os dados da API e exporta para window
 */
async function carregarDadosDaAPI() {
    console.log("📡 [Banco de Dados] Conectando à API...");

    const resultados = await Promise.allSettled([
        fetchFromAPI("criaturas"),
        fetchFromAPI("equipamentos"),
        fetchFromAPI("personagens"),
        fetchFromAPI("magias"),
        fetchFromAPI("habilidades"),
        fetchFromAPI("cenarios"),
    ]);

    CRIATURA_DATA    = resultados[0].status === "fulfilled" ? resultados[0].value : [];
    EQUIPAMENTO_DATA = resultados[1].status === "fulfilled" ? resultados[1].value : [];
    PERSONAGEM_DATA  = resultados[2].status === "fulfilled" ? resultados[2].value : [];
    MAGIA_DATA       = resultados[3].status === "fulfilled" ? resultados[3].value : [];
    HABILIDADE_DATA  = resultados[4].status === "fulfilled" ? resultados[4].value : [];
    CENARIO_DATA     = resultados[5].status === "fulfilled" ? resultados[5].value : [];

    // Log de erros se alguma requisição falhou
    resultados.forEach((resultado, index) => {
        const endpoints = ["criaturas", "equipamentos", "personagens", "magias", "habilidades", "cenarios"];
        if (resultado.status === "rejected") {
            console.error(`❌ [Banco de Dados] Falha ao carregar ${endpoints[index]}:`, resultado.reason);
        }
    });

    // Exportar para window (compatibilidade com o restante do projeto)
    if (typeof window !== "undefined") {
        window.CRIATURA_DATABASE    = CRIATURA_DATA;
        window.PERSONAGEM_DATABASE  = PERSONAGEM_DATA;
        window.EQUIPAMENTO_DATABASE = EQUIPAMENTO_DATA;
        window.MAGIA_DATABASE       = MAGIA_DATA;
        window.HABILIDADE_DATABASE  = HABILIDADE_DATA;
        window.CENARIO_DATABASE     = CENARIO_DATA;

        window.REFERENCE_DATABASE = {
            criatura:    CRIATURA_DATA,
            personagem:  PERSONAGEM_DATA,
            equipamento: EQUIPAMENTO_DATA,
            magia:       MAGIA_DATA,
            habilidade:  HABILIDADE_DATA,
            cenario:     CENARIO_DATA,
        };

        // Valida se ao menos algumas categorias têm dados
        const totalEntities = CRIATURA_DATA.length + PERSONAGEM_DATA.length + EQUIPAMENTO_DATA.length + 
                             MAGIA_DATA.length + HABILIDADE_DATA.length + CENARIO_DATA.length;
        
        if (totalEntities === 0) {
            console.warn("⚠️ [Banco de Dados] Nenhum dado foi carregado da API. Verifique se a API está funcionando.");
        }

        // Disparar evento customizado para notificar que os dados foram carregados
        window.dispatchEvent(new CustomEvent("dadosCarregados", {
            detail: window.REFERENCE_DATABASE,
        }));
        
        console.log('🎯 [Banco de Dados] Evento "dadosCarregados" disparado para outros sistemas');
    }

    console.log(`📚 [Banco de Dados] Carregado com sucesso via API:
      - ${CRIATURA_DATA.length} criaturas
      - ${PERSONAGEM_DATA.length} personagens
      - ${EQUIPAMENTO_DATA.length} equipamentos
      - ${MAGIA_DATA.length} magias
      - ${HABILIDADE_DATA.length} habilidades
      - ${CENARIO_DATA.length} cenários
    `);

    return window.REFERENCE_DATABASE;
}

// Iniciar carregamento automaticamente
carregarDadosDaAPI();