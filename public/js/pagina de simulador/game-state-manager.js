// =====================================================
// 🎮 GERENCIADOR CENTRAL DE ESTADO DO JOGO
// =====================================================
// Sincroniza Totens (Mapa), Iniciativa, Fichas e Sessões

window.GameStateManager = (function() {
    
    // ===========================
    // ESTADO GLOBAL
    // ===========================
    const state = {
        entities: new Map(), // Map<id, entity>
        initiativeOrder: [],
        activeEntityId: null,
        characterSheets: new Map(), // Map<id, characterData completa>
        cache: new Map(), // Cache de dados buscados da API
        // NOVO: Estado de sessão
        session: {
            code: null,
            userRole: null,
            userName: null,
            isMaster: false,
            players: new Map() // Map<playerId, playerData>
        }
    };
    
    // ===========================
    // INICIALIZAÇÃO DO SISTEMA
    // ===========================
    function initialize() {
        console.log('🚀 [GSM] Inicializando GameStateManager...');
        
        // Ler dados das meta tags
        readSessionDataFromMeta();
        
        // Configurar integração com SessionManager se disponível
        setTimeout(() => {
            setupSessionManagerIntegration();
        }, 100);
        
        console.log('✅ [GSM] GameStateManager inicializado:', {
            sessionCode: state.session.code,
            userRole: state.session.userRole,
            isMaster: state.session.isMaster
        });
    }
    
    // ===========================
    // LER DADOS DAS META TAGS
    // ===========================
    function readSessionDataFromMeta() {
        try {
            // Ler meta tags
            const userNameMeta = document.querySelector('meta[name="user-name"]');
            const userRoleMeta = document.querySelector('meta[name="user-role"]');
            const sessionCodeMeta = document.querySelector('meta[name="session-code"]');
            
            // Ler parâmetros da URL como fallback
            const urlParams = new URLSearchParams(window.location.search);
            
            // Definir dados de sessão
            state.session.userName = userNameMeta?.content || urlParams.get('userName') || 'Usuário';
            state.session.userRole = userRoleMeta?.content || urlParams.get('role') || 'jogador';
            state.session.code = sessionCodeMeta?.content || urlParams.get('session') || null;
            state.session.isMaster = state.session.userRole === 'mestre';
            
            console.log('📋 [GSM] Dados de sessão lidos:', {
                userName: state.session.userName,
                userRole: state.session.userRole,
                sessionCode: state.session.code,
                isMaster: state.session.isMaster
            });
            
            // Se não tiver código e for mestre, gerar um
            if (state.session.isMaster && !state.session.code) {
                state.session.code = generateSessionCode();
                console.log('🔑 [GSM] Código de sessão gerado:', state.session.code);
            }
            
        } catch (error) {
            console.error('❌ [GSM] Erro ao ler dados da sessão:', error);
        }
    }
    
    // ===========================
    // INTEGRAÇÃO COM SESSION MANAGER
    // ===========================
    function setupSessionManagerIntegration() {
        if (window.SessionManager) {
            console.log('🔗 [GSM] Integrando com SessionManager existente...');
            
            // Sincronizar dados
            const sessionData = window.SessionManager.getSessionData();
            if (sessionData) {
                state.session.code = sessionData.code;
                state.session.players = new Map();
                
                // Converter jogadores para Map
                sessionData.players.forEach(player => {
                    state.session.players.set(player.id, player);
                });
                
                console.log('🔄 [GSM] Dados sincronizados com SessionManager');
            }
        } else {
            console.log('⏳ [GSM] SessionManager não disponível ainda, aguardando...');
            
            // Callback para quando SessionManager for criado
            window.addEventListener('sessionManagerReady', () => {
                setupSessionManagerIntegration();
            });
        }
    }
    
    // ===========================
    // GERAR CÓDIGO DE SESSÃO
    // ===========================
    function generateSessionCode() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let code = '';
        for (let i = 0; i < 6; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return code;
    }

    // ===========================
    // LISTENERS
    // ===========================
    const listeners = {
        entityAdded: [],
        entityRemoved: [],
        entityUpdated: [],
        initiativeChanged: [],
        activeEntityChanged: []
    };

    // ===========================
    // ADICIONAR ENTIDADE
    // ===========================
    function addEntity(entity) {
        if (!entity.id) {
            console.error('Entidade sem ID:', entity);
            return null;
        }

        const entityData = {
            id: entity.id,
            name: entity.name || 'Entidade',
            type: entity.type || 'token', // token, player, enemy, npc
            sourceType: entity.sourceType || null,
            sourceId: entity.sourceId || null,
            image: entity.image || 'https://via.placeholder.com/200?text=Sem+Imagem',
            hp: entity.hp || 100,
            maxHp: entity.maxHp || 100,
            energy: entity.energy || 50,
            maxEnergy: entity.maxEnergy || 50,
            mana: entity.mana || 0,
            maxMana: entity.maxMana || 0,
            x: entity.x || 1,
            y: entity.y || 1,
            border: entity.border || '#38bdf8',
            movable: entity.movable !== false,
            status: entity.status || [],
            actions: entity.actions || {},
            inInitiative: entity.inInitiative || false,
            inUse: entity.inUse || false
        };

        state.entities.set(entity.id, entityData);
        notify('entityAdded', entityData);

        console.log(`✅ Entidade adicionada: ${entityData.name}`, entityData);
        return entityData;
    }

    // ===========================
    // REMOVER ENTIDADE
    // ===========================
    function removeEntity(id) {
        const entity = state.entities.get(id);
        if (!entity) return false;

        state.entities.delete(id);
        
        // Remover da iniciativa se estiver nela
        const index = state.initiativeOrder.indexOf(id);
        if (index !== -1) {
            state.initiativeOrder.splice(index, 1);
            notify('initiativeChanged', [...state.initiativeOrder]);
        }

        notify('entityRemoved', entity);
        console.log(`🗑️ Entidade removida: ${entity.name}`);
        return true;
    }

    // ===========================
    // ATUALIZAR ENTIDADE
    // ===========================
    function updateEntity(id, updates) {
        const entity = state.entities.get(id);
        if (!entity) return false;

        Object.assign(entity, updates);
        notify('entityUpdated', entity);
        
        console.log(`🔄 Entidade atualizada: ${entity.name}`, updates);
        return true;
    }

    // ===========================
    // INICIATIVA
    // ===========================
    function addToInitiative(entityId) {
        const entity = state.entities.get(entityId);
        if (!entity) return false;

        if (!state.initiativeOrder.includes(entityId)) {
            state.initiativeOrder.push(entityId);
            entity.inInitiative = true;
            
            notify('initiativeChanged', [...state.initiativeOrder]);
            notify('entityUpdated', entity);
            
            console.log(`⚔️ ${entity.name} adicionado à iniciativa`);
            return true;
        }
        return false;
    }

    function removeFromInitiative(entityId) {
        const index = state.initiativeOrder.indexOf(entityId);
        if (index === -1) return false;

        const entity = state.entities.get(entityId);
        state.initiativeOrder.splice(index, 1);
        
        if (entity) {
            entity.inInitiative = false;
            notify('entityUpdated', entity);
        }

        notify('initiativeChanged', [...state.initiativeOrder]);
        console.log(`🚫 ${entity?.name} removido da iniciativa`);
        return true;
    }

    function setInitiativeOrder(order) {
        state.initiativeOrder = [...order];
        notify('initiativeChanged', [...state.initiativeOrder]);
    }

    function nextTurn() {
        if (state.initiativeOrder.length === 0) return null;

        // Move o primeiro para o final
        const currentId = state.initiativeOrder.shift();
        state.initiativeOrder.push(currentId);

        // Define o próximo ativo
        const nextId = state.initiativeOrder[0];
        setActiveEntity(nextId);

        console.log('➡️ Próximo turno:', getEntity(nextId)?.name);
        return nextId;
    }

    function setActiveEntity(entityId) {
        state.activeEntityId = entityId;
        notify('activeEntityChanged', entityId);
    }

    // ===========================
    // GETTERS
    // ===========================
    function getEntity(id) {
        return state.entities.get(id) || null;
    }

    function getAllEntities() {
        return Array.from(state.entities.values());
    }

    function getEntitiesInInitiative() {
        return state.initiativeOrder
            .map(id => state.entities.get(id))
            .filter(Boolean);
    }

    function getActiveEntity() {
        return state.activeEntityId ? state.entities.get(state.activeEntityId) : null;
    }

    function getInitiativeOrder() {
        return [...state.initiativeOrder];
    }

    function getActiveEntityId() {
        return state.activeEntityId;
    }

    // ===========================
    // LISTENERS
    // ===========================
    function on(event, callback) {
        if (listeners[event]) {
            listeners[event].push(callback);
        }
    }

    function off(event, callback) {
        if (listeners[event]) {
            const index = listeners[event].indexOf(callback);
            if (index !== -1) {
                listeners[event].splice(index, 1);
            }
        }
    }

    function notify(event, data) {
        if (listeners[event]) {
            listeners[event].forEach(callback => callback(data));
        }
    }

    // ===========================
    // BUSCAR DADOS DE FICHAS
    // ===========================
    async function fetchCharacterData(characterId, entityType = null) {
        if (characterId === null || characterId === undefined || characterId === '') {
            return null;
        }

        const rawId = String(characterId);
        let resolvedType = entityType;
        let resolvedId = rawId;

        if (!resolvedType && rawId.includes('-')) {
            const parts = rawId.split('-');
            if (parts.length >= 2) {
                const prefix = parts[0].toLowerCase();
                const maybeId = parts.slice(1).join('-');
                if (prefix === 'personagem' || prefix === 'criatura') {
                    resolvedType = prefix;
                    resolvedId = maybeId;
                }
            }
        }

        if (!resolvedType) {
            if (/^\d+$/.test(String(resolvedId))) {
                resolvedType = 'personagem';
            } else {
                return null;
            }
        }

        if (resolvedType !== 'personagem' && resolvedType !== 'criatura') {
            return null;
        }

        const cacheKey = `${resolvedType}:${resolvedId}`;

        if (state.cache.has(cacheKey)) {
            return state.cache.get(cacheKey);
        }

        const endpoint = resolvedType === 'criatura'
            ? `/api/criaturas/${resolvedId}`
            : `/api/personagens/${resolvedId}`;

        try {
            const response = await fetch(endpoint);
            if (!response.ok) {
                console.error(`Erro ao buscar ${resolvedType} ${resolvedId}:`, response.status);
                return null;
            }

            const data = await response.json();
            const compositeKey = `${resolvedType}-${resolvedId}`;
            state.cache.set(cacheKey, data);
            state.characterSheets.set(rawId, data);
            state.characterSheets.set(compositeKey, data);
            
            console.log(`📋 Dados de ${resolvedType} carregados: ${data.nome}`, data);
            return data;
        } catch (error) {
            console.error(`Erro ao buscar dados de ${rawId}:`, error);
            return null;
        }
    }

    // Buscar dados locais ou remotos
    function getCharacterSheet(characterId) {
        // Verificar se já está em cache
        if (state.characterSheets.has(characterId)) {
            return state.characterSheets.get(characterId);
        }

        // Se não encontrou, retornar null (deve usar fetchCharacterData)
        return null;
    }

    // Buscar atributos de personagem
    function getCharacterStats(characterId) {
        const character = state.characterSheets.get(characterId);
        if (!character) return null;

        return {
            forca: character.forca || 10,
            destreza: character.destreza || 10,
            constituicao: character.constituicao || 10,
            inteligencia: character.inteligencia || 10,
            sabedoria: character.sabedoria || 10,
            carisma: character.carisma || 10
        };
    }

    // Buscar habilidades de personagem
    function getCharacterAbilities(characterId) {
        const character = state.characterSheets.get(characterId);
        if (!character || !character.habilidades) return [];

        return character.habilidades;
    }

    // Buscar magia de personagem
    function getCharacterSpells(characterId) {
        const character = state.characterSheets.get(characterId);
        if (!character || !character.magias) return [];

        return character.magias;
    }

    // Buscar equipamento de personagem
    function getCharacterEquipment(characterId) {
        const character = state.characterSheets.get(characterId);
        if (!character || !character.equipamentos) return [];

        return character.equipamentos;
    }

    // Enriquecer entidade com dados de ficha completa
    async function enrichEntity(entityId) {
        const entity = state.entities.get(entityId);
        if (!entity) return null;

        // Buscar dados completos
        const sourceId = entity.sourceId || entityId;
        const sourceType = entity.sourceType || entity.type || null;
        const characterData = await fetchCharacterData(sourceId, sourceType);
        
        if (characterData) {
            // Atualizar entidade com dados da ficha
            const enriched = {
                ...entity,
                nome: characterData.nome || entity.name,
                nivel: characterData.nivel || 1,
                classe: characterData.classe || 'Desconhecido',
                raca: characterData.raca || 'Desconhecido',
                forca: characterData.forca,
                destreza: characterData.destreza,
                constituicao: characterData.constituicao,
                inteligencia: characterData.inteligencia,
                sabedoria: characterData.sabedoria,
                carisma: characterData.carisma,
                hp: characterData.hp || entity.hp,
                maxHp: characterData.maxHp || entity.maxHp,
                mana: characterData.mana || entity.mana || 0,
                maxMana: characterData.maxMana || entity.maxMana || 0,
                imageUrl: characterData.imagen || entity.image,
                descricao: characterData.descricao || '',
                habilidades: characterData.habilidades || [],
                magias: characterData.magias || [],
                equipamentos: characterData.equipamentos || []
            };

            updateEntity(entityId, enriched);
            console.log(`✨ Entidade enriquecida com dados da ficha:`, enriched);
            
            return enriched;
        }

        return entity;
    }

    // Buscar todas as fichas ativas
    async function getAllCharacterSheets() {
        const allEntities = getAllEntities();
        const sheets = [];

        for (const entity of allEntities) {
                const sheet = await fetchCharacterData(entity.sourceId || entity.id, entity.sourceType || entity.type || null);
            if (sheet) sheets.push(sheet);
        }

        return sheets;
    }

    // ===========================
    // EXTRAIR AÇÕES ESTRUTURADAS
    // ===========================
    
    // Extrair ações de ataque da entidade
    function getAttackActions(entityId) {
        const character = state.characterSheets.get(entityId);
        if (!character) return [];

        const actions = [];

        // Se tem habilidades_ativas, são potenciais ataques
        if (character.habilidades_ativas) {
            const habilidades = typeof character.habilidades_ativas === 'string'
                ? character.habilidades_ativas.split('\n').filter(h => h.trim())
                : character.habilidades_ativas;

            habilidades.forEach((hab, idx) => {
                actions.push({
                    id: `attack-${idx}`,
                    name: hab.split('-')[0]?.trim() || `Ataque ${idx + 1}`,
                    desc: hab,
                    cost: 5,
                    type: 'attack'
                });
            });
        }

        // Equipamentos podem ter ações de combate
        if (character.equipamentos_basicos) {
            const equipamentos = typeof character.equipamentos_basicos === 'string'
                ? character.equipamentos_basicos.split('\n').filter(e => e.trim())
                : character.equipamentos_basicos;

            equipamentos.slice(0, 3).forEach((equip, idx) => { // Limitar a 3
                actions.push({
                    id: `weapon-${idx}`,
                    name: equip.split('-')[0]?.trim() || `Arma ${idx + 1}`,
                    desc: `Ataque com ${equip}`,
                    cost: 5,
                    type: 'attack'
                });
            });
        }

        return actions;
    }

    // Extrair ações de defesa da entidade
    function getDefenseActions(entityId) {
        const character = state.characterSheets.get(entityId);
        if (!character) return [];

        const actions = [];

        // Usar atributos como base
        const ca = character.classe_armadura || 12;
        const constitucao = character.constituicao || 10;

        actions.push({
            id: 'defense-armor',
            name: 'Armadura ou Escudo',
            desc: `Sua CA é ${ca}. Protege você de ataques.`,
            cost: 0,
            type: 'defense'
        });

        actions.push({
            id: 'defense-dodge',
            name: 'Esquiva',
            desc: `Use sua Destreza (${character.destreza || 10}) para esquivar.`,
            cost: 3,
            type: 'defense'
        });

        actions.push({
            id: 'defense-resist',
            name: 'Resistência',
            desc: `Resilência Constituição (${constitucao}) para resistir dano.`,
            cost: 0,
            type: 'defense'
        });

        return actions;
    }

    // Extrair ações de magia da entidade
    function getMagicActions(entityId) {
        const character = state.characterSheets.get(entityId);
        if (!character) return [];

        const actions = [];

        // Magias preparadas
        if (character.magias_preparadas) {
            const magias = typeof character.magias_preparadas === 'string'
                ? character.magias_preparadas.split('\n').filter(m => m.trim())
                : character.magias_preparadas;

            magias.forEach((magia, idx) => {
                actions.push({
                    id: `spell-${idx}`,
                    name: magia.split('-')[0]?.trim() || `Magia ${idx + 1}`,
                    desc: magia,
                    cost: 4, // Slot de magia
                    type: 'magic'
                });
            });
        }

        // Se nenhuma magia, mostrar mensagem
        if (actions.length === 0) {
            actions.push({
                id: 'no-spell',
                name: 'Sem Magias',
                desc: 'Esta entidade não conhece magias.',
                cost: 0,
                type: 'magic'
            });
        }

        return actions;
    }

    // Extrair ações de item da entidade
    function getItemActions(entityId) {
        const character = state.characterSheets.get(entityId);
        if (!character) return [];

        const actions = [];

        // Itens utilizáveis
        if (character.itens_utilizaveis) {
            const itens = typeof character.itens_utilizaveis === 'string'
                ? character.itens_utilizaveis.split('\n').filter(i => i.trim())
                : character.itens_utilizaveis;

            itens.forEach((item, idx) => {
                actions.push({
                    id: `item-${idx}`,
                    name: item.split('-')[0]?.trim() || `Item ${idx + 1}`,
                    desc: item,
                    cost: 2,
                    type: 'item'
                });
            });
        }

        // Equipamentos básicos pode ter efeitos
        if (character.equipamentos_basicos && actions.length < 3) {
            const equipamentos = typeof character.equipamentos_basicos === 'string'
                ? character.equipamentos_basicos.split('\n').filter(e => e.trim())
                : character.equipamentos_basicos;

            equipamentos.slice(0, 2).forEach((equip, idx) => {
                if (actions.length < 5) { // Máximo 5 itens
                    actions.push({
                        id: `equip-item-${idx}`,
                        name: equip.split('-')[0]?.trim() || `Equipamento ${idx + 1}`,
                        desc: `Usar ${equip}`,
                        cost: 2,
                        type: 'item'
                    });
                }
            });
        }

        if (actions.length === 0) {
            actions.push({
                id: 'no-item',
                name: 'Sem Itens',
                desc: 'Esta entidade não possui itens utilizáveis.',
                cost: 0,
                type: 'item'
            });
        }

        return actions;
    }

    // Função geral para pegar ações por categoria
    function getActionsByCategory(entityId, category) {
        switch(category) {
            case 'attack':
                return getAttackActions(entityId);
            case 'defense':
                return getDefenseActions(entityId);
            case 'magic':
                return getMagicActions(entityId);
            case 'item':
                return getItemActions(entityId);
            default:
                return [];
        }
    }

    // ===========================
    // EXPORTAR API PÚBLICA
    // ===========================
    return {
        // Inicialização
        initialize,
        
        // Entidades
        addEntity,
        removeEntity,
        updateEntity,
        getEntity,
        getAllEntities,
        
        // Iniciativa
        addToInitiative,
        removeFromInitiative,
        setInitiativeOrder,
        getInitiativeOrder,
        getEntitiesInInitiative,
        nextTurn,
        setActiveEntity,
        getActiveEntity,
        getActiveEntityId,

        // Dados de Fichas (NOVO)
        fetchCharacterData,
        getCharacterSheet,
        getCharacterStats,
        getCharacterAbilities,
        getCharacterSpells,
        getCharacterEquipment,
        enrichEntity,
        getAllCharacterSheets,

        // Ações Estruturadas (NOVO)
        getActionsByCategory,
        getAttackActions,
        getDefenseActions,
        getMagicActions,
        getItemActions,
        
        // NOVO: Gerenciamento de Sessão
        getSessionData: () => state.session,
        getSessionCode: () => state.session.code,
        getUserRole: () => state.session.userRole,
        getUserName: () => state.session.userName,
        isMaster: () => state.session.isMaster,
        getPlayers: () => Array.from(state.session.players.values()),
        
        // Listeners
        on,
        off,
        
        // Estado (apenas leitura)
        get state() {
            return {
                entities: Array.from(state.entities.values()),
                initiativeOrder: [...state.initiativeOrder],
                activeEntityId: state.activeEntityId,
                characterSheets: Array.from(state.characterSheets.values()),
                session: { ...state.session, players: Array.from(state.session.players.values()) }
            };
        }
    };

})();

// Inicializar automaticamente quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.GameStateManager.initialize();
    });
} else {
    window.GameStateManager.initialize();
}

console.log('🎮 GameStateManager carregado');
