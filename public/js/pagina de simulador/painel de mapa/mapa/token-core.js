export function initTokenCore(map) {

    let selected = null;
    let dragging = null;
    const tokens = [];
    const GSM = window.GameStateManager;

    // ===========================
    // REGISTRAR TOKENS EXISTENTES
    // ===========================
    const registeredTokenIds = [];
    document.querySelectorAll('.token').forEach(token => {
        tokens.push(token);
        
        // Registrar no GameStateManager
        if (GSM) {
            const entityData = {
                id: token.dataset.id || `token-${Date.now()}-${Math.random()}`,
                name: token.dataset.name || 'Token',
                type: token.classList.contains('player') ? 'player' : 
                      token.classList.contains('enemy') ? 'enemy' : 'token',
                image: token.querySelector('img')?.src || '',
                x: parseFloat(token.dataset.x) || 1,
                y: parseFloat(token.dataset.y) || 1,
                border: token.style.borderColor || '#38bdf8',
                movable: token.dataset.draggable === '1',
                inUse: true,
                inInitiative: true,  // ✅ ADICIONADO: mostrar na iniciativa
                hp: 100,
                maxHp: 100,
                energy: 50,
                maxEnergy: 50
            };
            
            token.dataset.id = entityData.id;
            GSM.addEntity(entityData);
            registeredTokenIds.push(entityData.id);
            
            // ✅ Enriquecer com dados da ficha (async)
            GSM.enrichEntity(entityData.id).then(enriched => {
                if (enriched && enriched.nivel) {
                    console.log(`[token-core] ✨ Entidade enriquecida:`, enriched);
                }
            }).catch(err => {
                console.log(`[token-core] Nenhuma ficha encontrada para ${entityData.name}`);
            });
            
            // ✅ DEBUG: confirmar registro
            console.log(`[token-core] Token registrado: ${entityData.name} (${entityData.id})`, 'inInitiative:', entityData.inInitiative);
        }
    });

    // ✅ CRÍTICO: Registrar todos os totens na ordem de iniciativa
    if (GSM && registeredTokenIds.length > 0) {
        GSM.setInitiativeOrder(registeredTokenIds);
        console.log(`[token-core] ✅ ${registeredTokenIds.length} totens adicionados à iniciativa:`, registeredTokenIds);
    }

    function updatePosition(token, x, y) {
        const snapToGrid = window.mapPanelState?.snapToGrid !== false;

        x = Number.isFinite(Number(x)) ? Number(x) : 1;
        y = Number.isFinite(Number(y)) ? Number(y) : 1;

        if (snapToGrid) {
            x = Math.round(x);
            y = Math.round(y);
        } else {
            x = Math.max(1, Number(x.toFixed(2)));
            y = Math.max(1, Number(y.toFixed(2)));
        }

        token.dataset.x = x;
        token.dataset.y = y;

        token.style.left = `calc((${x} - 0.5) * var(--cell-size))`;
        token.style.top  = `calc((${y} - 0.5) * var(--cell-size))`;

        // Atualizar no GameStateManager
        if (GSM && token.dataset.id) {
            GSM.updateEntity(token.dataset.id, { x, y });
        }

        // ⏳ LOG AUTOMÁTICO
        window.addTimelineEvent?.({
            tipo: 'move',
            texto: `${getTokenName(token)} moveu para (${x}, ${y})`
        });
    }

    function getTokenName(token) {
        return token.dataset.name || 'Entidade';
    }

    function selectToken(token) {
        if (selected) selected.classList.remove('selected');
        selected = token;
        token.classList.add('selected');
        
        // Notificar seleção ao GameStateManager
        if (GSM && token.dataset.id) {
            window.dispatchEvent(new CustomEvent('token:selected', {
                detail: { 
                    entityId: token.dataset.id,
                    entity: GSM.getEntity(token.dataset.id)
                }
            }));
        }
    }

    // ===========================
    // CLICK
    // ===========================
    map.mapEl.addEventListener('click', (e) => {
        const token = e.target.closest('.token');

        if (token) {
            selectToken(token);
            return;
        }

        if (!selected || dragging) return;

        const { x, y } = map.getCellFromEvent(e);
        updatePosition(selected, x, y);
        map.showHighlight(x, y);
        setTimeout(map.hideHighlight, 250);
    });

    // ===========================
    // DRAG
    // ===========================
    map.mapEl.addEventListener('mousedown', (e) => {
        const token = e.target.closest('.token');
        if (!token || token.dataset.draggable !== '1') return;

        e.preventDefault();
        dragging = token;
        token.classList.add('dragging');
        selectToken(token);

        function move(ev) {
            const { x, y } = map.getCellFromEvent(ev);
            updatePosition(token, x, y);
            map.showHighlight(x, y);
        }

        function up() {
            document.removeEventListener('mousemove', move);
            document.removeEventListener('mouseup', up);
            token.classList.remove('dragging');
            map.hideHighlight();
            dragging = null;
        }

        document.addEventListener('mousemove', move);
        document.addEventListener('mouseup', up);
    });

    // ===========================
    // CRIAR NOVO TOKEN
    // ===========================
    function createToken(entityData) {
        const tokenEl = document.createElement('div');
        tokenEl.className = `token ${entityData.type || 'token'}`;
        tokenEl.dataset.id = entityData.id;
        tokenEl.dataset.name = entityData.name;
        tokenEl.dataset.draggable = entityData.movable !== false ? '1' : '0';
        tokenEl.dataset.x = entityData.x || 1;
        tokenEl.dataset.y = entityData.y || 1;
        tokenEl.style.borderColor = entityData.border || '#38bdf8';
        
        const img = document.createElement('img');
        img.src = entityData.image || 'https://via.placeholder.com/200?text=Token';
        img.alt = entityData.name;
        img.draggable = false;
        
        tokenEl.appendChild(img);
        
        // Posicionar
        updatePosition(tokenEl, entityData.x, entityData.y);
        
        // Adicionar ao mapa
        map.mapEl.appendChild(tokenEl);
        tokens.push(tokenEl);
        
        console.log(`🎲 Token criado no mapa: ${entityData.name}`);
        return tokenEl;
    }

    // ===========================
    // REMOVER TOKEN
    // ===========================
    function removeToken(entityId) {
        const tokenEl = tokens.find(t => t.dataset.id === entityId);
        if (tokenEl) {
            tokenEl.remove();
            const index = tokens.indexOf(tokenEl);
            if (index !== -1) tokens.splice(index, 1);
            
            if (selected === tokenEl) selected = null;
            
            console.log(`🗑️ Token removido do mapa: ${entityId}`);
            return true;
        }
        return false;
    }

    // ===========================
    // ESCUTAR EVENTOS DO GSM
    // ===========================
    if (GSM) {
        GSM.on('entityAdded', (entity) => {
            if (entity.inUse) {
                // Criar token no mapa se não existir
                const existingToken = tokens.find(t => t.dataset.id === entity.id);
                if (!existingToken) {
                    createToken(entity);
                }
            }
        });

        GSM.on('entityRemoved', (entity) => {
            removeToken(entity.id);
        });
    }

    return {
        get selected() {
            return selected;
        },
        get tokens() {
            return tokens;
        },
        createToken,
        removeToken
    };
}
