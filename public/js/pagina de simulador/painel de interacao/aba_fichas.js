// Fichas Tab - Complete Enhancement System
document.addEventListener('DOMContentLoaded', () => {
    const GSM = window.GameStateManager;
    const fichasFilters = document.querySelectorAll('.fichas-filtros button.filtro');
    let fichasCards = [];
    const fichasSearchInput = document.getElementById('fichas-search');
    const fichasClearBtn = document.getElementById('fichas-clear');
    const fichasDescriptionEl = document.getElementById('fichas-description');
    const fichasGroups = document.querySelectorAll('.fichas-group');
    const fichasManualBody = document.getElementById('fichas-manual-body');
    const fichasFooter = {
        emUso: document.querySelector('.fichas-footer .em-uso'),
        usuario: document.querySelector('.fichas-footer .usuario'),
        manual: document.querySelector('.fichas-footer .manual'),
        total: document.querySelector('.fichas-footer .total')
    };
    
    // Descriptions for each filter
    const filterDescriptions = {
        'em-uso': '<strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.',
        'usuario': '<strong>Usuário:</strong> Fichas criadas ou importadas diretamente pelo usuário.',
        'manual': '<strong>Manual:</strong> Fichas pré-carregadas do sistema para referência.'
    };
    
    // Get saved filter or default to 'em-uso'
    const savedFilter = localStorage.getItem('fichas-filter') || 'em-uso';
    
    // Estado dos dados da API
    let dadosCarregados = false;
    
    // ===== INICIALIZAÇÃO =====
    // Verifica se os dados já foram carregados
    if (window.REFERENCE_DATABASE && Object.keys(window.REFERENCE_DATABASE).length > 0) {
        console.log('📊 [Fichas] Dados da API já disponíveis, construindo cards...');
        dadosCarregados = true;
        buildManualCards();
    } else {
        console.log('🕰 [Fichas] Aguardando carregamento dos dados da API...');
    }
    
    refreshCardsCache();
    initializeFilters();
    updateFooterCounts();
    updateGroupVisibility(getActiveFilter());
    
    // ===========================
    // AGUARDAR CARREGAMENTO DOS DADOS DA API
    // ===========================
    window.addEventListener('dadosCarregados', function(event) {
        console.log('🎉 [Fichas] Dados da API recebidos!');
        dadosCarregados = true;
        buildManualCards();
        refreshCardsCache();
        updateFooterCounts();
        updateGroupVisibility(getActiveFilter());
    });

    // ===== EVENT LISTENERS =====
    fichasFilters.forEach(button => {
        button.addEventListener('click', (e) => {
            const filter = e.currentTarget.dataset.filter;
            
            // Update active button styling
            fichasFilters.forEach(btn => btn.classList.remove('active'));
            e.currentTarget.classList.add('active');
            
            // Save filter preference
            localStorage.setItem('fichas-filter', filter);
            
            // Update description
            updateDescription(filter);
            
            // Clear search on filter change
            fichasSearchInput.value = '';
            fichasClearBtn.style.display = 'none';
            
            // Apply filters and update groups
            applyFilter(filter);
            updateGroupVisibility(filter);
        });
    });
    
    // Search functionality
    fichasSearchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();
        refreshCardsCache();
        
        // Show/hide clear button
        fichasClearBtn.style.display = searchTerm ? 'block' : 'none';
        
        // Get current filter
        const currentFilter = getActiveFilter();
        
        // Filter by search term
        fichasCards.forEach(card => {
            const cardType = card.dataset.type;
            const cardName = card.dataset.name || '';
            const cardEntityType = card.dataset.entityType || '';
            
            const matchesFilter = currentFilter === 'all' || cardType === currentFilter;
            const matchesSearch = cardName.includes(searchTerm) || cardEntityType.includes(searchTerm);
            
            if (matchesFilter && matchesSearch) {
                card.style.display = 'grid';
                card.classList.remove('fade-out');
                card.classList.add('fade-in');
            } else {
                card.classList.remove('fade-in');
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
        
        // Update group visibility after search
        updateFooterCounts();
        updateGroupVisibility(currentFilter);
    });
    
    // Clear search button
    fichasClearBtn.addEventListener('click', () => {
        fichasSearchInput.value = '';
        fichasClearBtn.style.display = 'none';
        
        const currentFilter = getActiveFilter();
        applyFilter(currentFilter);
        updateFooterCounts();
        updateGroupVisibility(currentFilter);
    });
    
    // ===== FUNÇÕES =====
    function initializeFilters() {
        refreshCardsCache();
        // Set active filter button
        fichasFilters.forEach(btn => {
            if (btn.dataset.filter === savedFilter) {
                btn.classList.add('active');
            }
        });
        
        // Apply saved filter
        applyFilter(savedFilter);
        updateDescription(savedFilter);
    }
    
    function applyFilter(filter) {
        refreshCardsCache();
        fichasCards.forEach(card => {
            const cardType = card.dataset.type;
            
            if (filter === 'all' || cardType === filter) {
                card.style.display = 'grid';
                card.classList.remove('fade-out');
                card.classList.add('fade-in');
            } else {
                card.classList.remove('fade-in');
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    }
    
    function updateDescription(filter) {
        if (fichasDescriptionEl && filterDescriptions[filter]) {
            fichasDescriptionEl.innerHTML = filterDescriptions[filter];
            fichasDescriptionEl.classList.add('active');
        }
    }

    function buildManualCards() {
        if (!fichasManualBody) {
            console.warn('⚠️ [Fichas] Elemento fichasManualBody não encontrado');
            return;
        }

        // Verifica se os dados da API estão disponíveis
        if (!window.REFERENCE_DATABASE) {
            console.log('🕰 [Fichas] Dados da API ainda não carregados, aguardando...');
            fichasManualBody.innerHTML = '<div class="fichas-empty">Aguardando dados da API...</div>';
            return;
        }

        console.log('📊 [Fichas] Construindo cards do manual com dados da API...');

        const manualItems = [];
        
        // Personagens
        if (Array.isArray(window.REFERENCE_DATABASE.personagem)) {
            manualItems.push(...window.REFERENCE_DATABASE.personagem.map(item => ({
                id: item?.id || null,
                name: item?.nome || 'Sem nome',
                image: item?.imagem_valor || '',
                type: 'personagem'
            })));
        }
        
        // Criaturas
        if (Array.isArray(window.REFERENCE_DATABASE.criatura)) {
            manualItems.push(...window.REFERENCE_DATABASE.criatura.map(item => ({
                id: item?.id || null,
                name: item?.nome || 'Sem nome',
                image: item?.imagem_valor || '',
                type: 'criatura'
            })));
        }
        
        // Equipamentos
        if (Array.isArray(window.REFERENCE_DATABASE.equipamento)) {
            manualItems.push(...window.REFERENCE_DATABASE.equipamento.map(item => ({
                id: item?.id || null,
                name: item?.nome || 'Sem nome',
                image: item?.imagem_valor || '',
                type: 'equipamento'
            })));
        }
        
        // Magias
        if (Array.isArray(window.REFERENCE_DATABASE.magia)) {
            manualItems.push(...window.REFERENCE_DATABASE.magia.map(item => ({
                id: item?.id || null,
                name: item?.nome || 'Sem nome',
                image: item?.imagem_valor || '',
                type: 'magia'
            })));
        }
        
        // Habilidades
        if (Array.isArray(window.REFERENCE_DATABASE.habilidade)) {
            manualItems.push(...window.REFERENCE_DATABASE.habilidade.map(item => ({
                id: item?.id || null,
                name: item?.nome || 'Sem nome',
                image: item?.imagem_valor || '',
                type: 'habilidade'
            })));
        }
        
        // Cenários
        if (Array.isArray(window.REFERENCE_DATABASE.cenario)) {
            manualItems.push(...window.REFERENCE_DATABASE.cenario.map(item => ({
                id: item?.id || null,
                name: item?.nome || 'Sem nome',
                image: item?.imagem_valor || '',
                type: 'cenario'
            })));
        }

        if (!manualItems.length) {
            console.warn('⚠️ [Fichas] Nenhum dado encontrado na API');
            fichasManualBody.innerHTML = '<div class="fichas-empty">Nenhuma ficha encontrada no manual.</div>';
            return;
        }

        console.log(`🏠 [Fichas] Construindo ${manualItems.length} cards do manual`);

        const placeholder = 'https://via.placeholder.com/200?text=Sem+Imagem';
        fichasManualBody.innerHTML = '';
        fichasManualBody.style.display = 'flex';
        fichasManualBody.style.flexDirection = 'column';
        fichasManualBody.style.gap = '8px';

        manualItems.forEach(item => {
            const card = document.createElement('div');
            card.className = 'card-ficha manual';
            card.dataset.type = 'manual';
            card.dataset.group = 'manual';
            card.dataset.originType = 'manual';
            card.dataset.entityType = item.type;
            if (item.id !== null && item.id !== undefined && item.id !== '') {
                card.dataset.fichaId = String(item.id);
            }
            card.dataset.name = (item.name || '').toLowerCase();

            const avatar = document.createElement('div');
            avatar.className = 'ficha-avatar';

            const img = document.createElement('img');
            img.src = item.image || placeholder;
            img.alt = item.name || 'Ficha';
            img.onerror = function() { this.src = placeholder; };
            avatar.appendChild(img);

            const info = document.createElement('div');
            info.className = 'ficha-info';

            const name = document.createElement('div');
            name.className = 'ficha-nome';
            name.textContent = item.name || 'Sem nome';
            info.appendChild(name);

            const desc = document.createElement('div');
            desc.className = 'ficha-desc';
            desc.textContent = item.type.charAt(0).toUpperCase() + item.type.slice(1);
            info.appendChild(desc);

            const actions = document.createElement('div');
            actions.className = 'ficha-acoes';
            actions.innerHTML = `
                <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
                    <i class="fa-solid fa-map"></i> ADD
                </button>
                <button class="ficha-btn view" data-action="view" title="Visualizar">
                    <i class="fa-solid fa-eye"></i> VIEW
                </button>
            `;

            card.appendChild(avatar);
            card.appendChild(info);
            card.appendChild(actions);

            fichasManualBody.appendChild(card);
        });
        
        console.log(`✅ [Fichas] ${manualItems.length} cards do manual criados com sucesso`);
    }

    function refreshCardsCache() {
        fichasCards = Array.from(document.querySelectorAll('.card-ficha'));
    }
    
    function updateGroupVisibility(filter) {
        const activeFilter = filter || getActiveFilter();

        fichasGroups.forEach(group => {
            const groupType = group.dataset.group;
            const shouldMatchGroup = activeFilter === 'all' || groupType === activeFilter;
            const visibleCards = Array.from(group.querySelectorAll('.card-ficha'))
                .filter(card => card.style.display !== 'none');
            const hasVisibleCards = shouldMatchGroup && visibleCards.length > 0;

            if (hasVisibleCards) {
                group.classList.remove('empty');
                group.style.display = 'flex';
                group.style.flexDirection = 'column';
                group.style.gap = '8px';
            } else {
                group.classList.add('empty');
                group.style.display = 'none';
            }
        });
    }

    function updateFooterCounts() {
        refreshCardsCache();

        const counts = {
            'em-uso': 0,
            'usuario': 0,
            'manual': 0
        };

        fichasCards.forEach(card => {
            const type = card.dataset.type;
            if (counts[type] !== undefined) {
                counts[type] += 1;
            }
        });

        const total = counts['em-uso'] + counts['usuario'] + counts['manual'];

        if (fichasFooter.emUso) fichasFooter.emUso.textContent = `${counts['em-uso']} Em uso`;
        if (fichasFooter.usuario) fichasFooter.usuario.textContent = `${counts['usuario']} Usuario`;
        if (fichasFooter.manual) fichasFooter.manual.textContent = `${counts['manual']} Manual`;
        if (fichasFooter.total) fichasFooter.total.textContent = `${total} Fichas no Total`;
    }

    function getActiveFilter() {
        const activeButton = Array.from(fichasFilters).find(btn => btn.classList.contains('active'));
        return activeButton ? activeButton.dataset.filter : savedFilter;
    }

    function getMapCenterPosition() {
        const mapEl = document.querySelector('.map');
        const vttEl = document.querySelector('.vtt');

        if (!mapEl) {
            return { x: 10, y: 10 };
        }

        const rect = mapEl.getBoundingClientRect();
        const cellSize = parseFloat(getComputedStyle(vttEl || mapEl).getPropertyValue('--cell-size')) || 50;

        const cols = Math.max(1, Math.floor(rect.width / cellSize));
        const rows = Math.max(1, Math.floor(rect.height / cellSize));

        return {
            x: Math.max(1, Math.ceil(cols / 2)),
            y: Math.max(1, Math.ceil(rows / 2))
        };
    }

    function getOriginGroupElement(originType) {
        if (originType === 'usuario') return document.querySelector('#fichas-group-usuario');
        if (originType === 'manual') return document.querySelector('#fichas-group-manual');
        return null;
    }

    function restoreCardToOrigin(card) {
        const originType = card.dataset.originType || '';
        const originGroup = getOriginGroupElement(originType);
        if (!originGroup) return false;

        card.dataset.type = originType;
        card.dataset.group = originType;
        card.classList.remove('em-uso');
        card.classList.add(originType);

        const acoesDiv = card.querySelector('.ficha-acoes');
        if (acoesDiv) {
            acoesDiv.innerHTML = `
                <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
                    <i class="fa-solid fa-map"></i> ADD
                </button>
                <button class="ficha-btn view" data-action="view" title="Visualizar">
                    <i class="fa-solid fa-eye"></i> VIEW
                </button>
            `;

            acoesDiv.querySelectorAll('.ficha-btn').forEach(btn => {
                btn.addEventListener('click', handleFichaAction);
            });
        }

        originGroup.appendChild(card);
        return true;
    }

    // ===========================
    // AÇÕES DAS FICHAS
    // ===========================
    function handleFichaAction(e) {
        const actionEl = e.target.closest('[data-action]');
        const action = actionEl?.dataset?.action;
        const card = e.target.closest('.card-ficha');
        
        if (!card || !action) return;

        const sourceType = card.dataset.entityType || 'token';
        const sourceId = card.dataset.fichaId || '';
        const entityId = sourceId
            ? `${sourceType}-${sourceId}`
            : (card.dataset.entityId || `ficha-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`);
        const displayName = card.querySelector('.ficha-nome')?.textContent?.trim() || card.dataset.name || 'Entidade';
        const centerPos = getMapCenterPosition();
        const fichaData = {
            id: entityId,
            name: displayName,
            type: sourceType,
            sourceType,
            sourceId,
            image: card.querySelector('.ficha-avatar img')?.src || '',
            x: centerPos.x,
            y: centerPos.y,
            spawnAtCenter: true,
            hp: 100,
            maxHp: 100,
            energy: 50,
            maxEnergy: 50,
            movable: true,
            inUse: false,
            inInitiative: false
        };

        if (!GSM) {
            console.warn('GameStateManager não disponível');
            return;
        }

        switch(action) {
            case 'add-map':
                // Adicionar ao mapa
                fichaData.inUse = true;
                fichaData.inInitiative = true; // Automaticamente adiciona à iniciativa também
                const entity = GSM.addEntity(fichaData);
                
                if (entity) {
                    // ✅ NOVO: Enriquecer entidade com dados completos da ficha
                    GSM.enrichEntity(entity.id).then(enriched => {
                        console.log('✨ Entidade enriquecida ao adicionar ao mapa:', enriched);
                    });

                    // Adicionar à ordem de iniciativa automaticamente
                    const order = GSM.getInitiativeOrder();
                    if (!order.includes(entity.id)) {
                        order.push(entity.id);
                        GSM.setInitiativeOrder(order);
                    }
                    
                    // Mover card para "Em Uso"
                    moveCardToEmUso(card, entity);
                    showNotification(`${entity.name} adicionado ao mapa e iniciativa!`);
                }
                break;

            case 'add-initiative':
                // Adicionar à iniciativa
                fichaData.inUse = true;
                fichaData.inInitiative = true;
                const entityInit = GSM.addEntity(fichaData);
                
                if (entityInit) {
                    // ✅ NOVO: Enriquecer entidade com dados da ficha
                    GSM.enrichEntity(entityInit.id).then(enriched => {
                        console.log('✨ Entidade enriquecida ao adicionar à iniciativa:', enriched);
                    });

                    // Adicionar à ordem de iniciativa
                    const order = GSM.getInitiativeOrder();
                    order.push(entityInit.id);
                    GSM.setInitiativeOrder(order);
                    
                    moveCardToEmUso(card, entityInit);
                    showNotification(`${entityInit.name} adicionado à iniciativa!`);
                }
                break;

            case 'remove':
                // Remover do jogo
                const entityId = card.dataset.entityId;
                if (entityId && GSM.getEntity(entityId)) {
                    GSM.removeEntity(entityId);
                }
                if (restoreCardToOrigin(card)) {
                    updateFooterCounts();
                    updateGroupVisibility(getActiveFilter());
                    showNotification('Ficha removida do mapa e devolvida ao grupo original.');
                } else {
                    card.remove();
                    updateFooterCounts();
                    updateGroupVisibility(getActiveFilter());
                    showNotification('Ficha removida!');
                }
                break;

            case 'view':
                // ✅ NOVO: Visualizar detalhes com dados da ficha completa
                if (!card.dataset.fichaId) {
                    showFichaDetails(card, null);
                    break;
                }
                GSM.fetchCharacterData(sourceId, sourceType)
                    .then(characterData => {
                        showFichaDetails(card, characterData);
                    })
                    .catch(() => {
                        showFichaDetails(card, null);
                    });
                break;
        }
    }

    function moveCardToEmUso(card, entity) {
        // Atualizar o card
        if (!card.dataset.originType) {
            card.dataset.originType = card.dataset.type || 'usuario';
        }
        card.dataset.type = 'em-uso';
        card.dataset.group = 'em-uso';
        card.dataset.entityId = entity.id;
        card.classList.remove('usuario', 'manual');
        card.classList.add('em-uso');

        // Atualizar botões de ação
        const acoesDiv = card.querySelector('.ficha-acoes');
        if (acoesDiv) {
            acoesDiv.innerHTML = `
                <button class="ficha-btn remove" data-action="remove" title="Remover">
                    <i class="fa-solid fa-trash"></i> RMV
                </button>
                <button class="ficha-btn view" data-action="view" title="Visualizar">
                    <i class="fa-solid fa-eye"></i> VIEW
                </button>
            `;

            // Re-adicionar listeners
            acoesDiv.querySelectorAll('.ficha-btn').forEach(btn => {
                btn.addEventListener('click', handleFichaAction);
            });
        }

        // Mover para o grupo "Em Uso"
        const emUsoGroup = document.querySelector('#fichas-group-em-uso');
        if (emUsoGroup) {
            const emptyMsg = emUsoGroup.querySelector('.fichas-empty');
            if (emptyMsg) emptyMsg.remove();
            
            emUsoGroup.appendChild(card);
        }

        // Atualizar contadores
        updateFooterCounts();
        updateGroupVisibility(getActiveFilter());
    }

    function showNotification(message) {
        // Criar notificação simples
        const notification = document.createElement('div');
        notification.className = 'ficha-notification';
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(56, 189, 248, 0.9);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    function showFichaDetails(card, characterData = null) {
        const name = card.dataset.name;
        const type = card.dataset.entityType;
        const image = card.querySelector('.ficha-avatar img')?.src;
        const fichaId = card.dataset.fichaId;

        // ✅ NOVO: Se houver dados da ficha, exibir informações completas
        if (characterData) {
            // Exibir modal ou painel com dados detalhados
            const detailsModal = document.createElement('div');
            detailsModal.className = 'ficha-details-modal';
            detailsModal.innerHTML = `
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>${characterData.nome || name}</h3>
                        <button class="close-modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <img src="${image}" alt="${name}" style="max-width: 200px; height: auto; border-radius: 8px;">
                        <div class="character-details">
                            <p><strong>Tipo:</strong> ${type}</p>
                            <p><strong>ID:</strong> ${fichaId}</p>
                            ${characterData.classe ? `<p><strong>Classe:</strong> ${characterData.classe}</p>` : ''}
                            ${characterData.raca ? `<p><strong>Raça:</strong> ${characterData.raca}</p>` : ''}
                            ${characterData.nivel ? `<p><strong>Nível:</strong> ${characterData.nivel}</p>` : ''}
                            ${characterData.tipo ? `<p><strong>Tipo:</strong> ${characterData.tipo}</p>` : ''}
                            ${characterData.classe_desafio ? `<p><strong>CR:</strong> ${characterData.classe_desafio}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
            
            detailsModal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.8); z-index: 10000; 
                display: flex; align-items: center; justify-content: center;
            `;
            
            detailsModal.querySelector('.modal-content').style.cssText = `
                background: #1e293b; border-radius: 12px; padding: 20px;
                max-width: 500px; color: #f3f4f6; max-height: 80vh; overflow-y: auto;
            `;
            
            detailsModal.querySelector('.close-modal').onclick = () => detailsModal.remove();
            detailsModal.onclick = (e) => { if (e.target === detailsModal) detailsModal.remove(); };
            
            document.body.appendChild(detailsModal);
        } else {
            // Buscar dados da API se disponível
            if (window.REFERENCE_DATABASE && fichaId) {
                console.log('🔍 [Fichas] Buscando dados da API para ficha:', { type, fichaId });
                const entityData = window.REFERENCE_DATABASE[type]?.find(item => item.id == fichaId);
                if (entityData) {
                    console.log('✅ [Fichas] Dados encontrados:', entityData);
                    showFichaDetails(card, entityData);
                    return;
                } else {
                    console.warn('⚠️ [Fichas] Dados não encontrados para:', { type, fichaId });
                }
            }
            
            // Fallback: exibir informações básicas
            alert(`Ficha: ${name}\nTipo: ${type}\n\nDetalhes completos não disponíveis.`);
        }
    }

    // Adicionar event listeners para botões de ação
    document.addEventListener('click', (e) => {
        if (e.target.closest('.ficha-btn')) {
            handleFichaAction(e);
        }
    });

    // ===========================
    // ESCUTAR EVENTOS DO GSM
    // ===========================
    if (GSM) {
        GSM.on('entityRemoved', (entity) => {
            // Remover card da interface se foi removido do GSM
            const card = document.querySelector(`[data-entity-id="${entity.id}"]`);
                if (card) {
                    if (!restoreCardToOrigin(card)) {
                        card.remove();
                    }
                    updateFooterCounts();
                    updateGroupVisibility(getActiveFilter());
                }
        });
    }
    
    // ===========================
    // DEBUG: Monitor de Estado dos Dados
    // ===========================
    function debugDataState() {
        console.log('🔍 [DEBUG] Estado dos dados da API:');
        console.log('- window.REFERENCE_DATABASE existe:', !!window.REFERENCE_DATABASE);
        
        if (window.REFERENCE_DATABASE) {
            const keys = Object.keys(window.REFERENCE_DATABASE);
            console.log('- Categorias disponíveis:', keys);
            
            keys.forEach(categoria => {
                const dados = window.REFERENCE_DATABASE[categoria];
                console.log(`  - ${categoria}: ${Array.isArray(dados) ? dados.length : 'não é array'} itens`);
            });
        }
        
        console.log('- Cards construídos:', fichasCards.length);
        console.log('- dadosCarregados flag:', dadosCarregados);
    }
    
    // Expor função de debug globalmente
    window.debugFichas = debugDataState;
    
    // Log inicial do estado
    setTimeout(debugDataState, 1000);
});

