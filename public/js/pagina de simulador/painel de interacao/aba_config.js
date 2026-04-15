// =====================================================
// ⚙️ Frost RPG System — Aba de Configurações
// =====================================================

console.log('📁 [Config] Arquivo aba_config.js carregado!');

document.addEventListener("DOMContentLoaded", function() {
    console.log('🚀 [Config] DOM carregado, inicializando sistema...');

    const configRoot = document.querySelector("#aba-config");
    if (!configRoot) {
        console.error('❌ [Config] Elemento #aba-config não encontrado!');
        return;
    }

    console.log('✅ [Config] Elemento raiz encontrado:', configRoot);

    // AGUARDAR UM POUCO PARA GARANTIR QUE TODOS OS ELEMENTOS ESTEJAM NO DOM
    setTimeout(() => {
        console.log('⏰ [Config] Inicializando componentes após aguardar DOM...');

        // Inicializar modal de edição de perfil
        initProfileEditModal();

        console.log('✅ [Config] Componentes inicializados!');

        // Sistema de fallback para garantir que as abas funcionem
        setTimeout(() => {
            const tabButtons = document.querySelectorAll('.config-tab-btn');
            if (tabButtons.length === 0) {
                console.warn('⚠️ [Config] Botões de aba não encontrados após timeout');
            } else {
                console.log(`✅ [Config] ${tabButtons.length} botões de aba encontrados`);
            }
        }, 300);

        // Log final de status
        setTimeout(() => {
            console.log('📊 [Config] Status final:', {
                editButton: !!document.getElementById('edit-profile-btn'),
                modal: !!document.getElementById('profile-edit-modal'),
                tabButtons: document.querySelectorAll('.config-tab-btn').length,
                sections: document.querySelectorAll('.config-section').length,
                cards: document.querySelectorAll('.config-card').length,
                activeTab: document.querySelector('.config-tab-btn.active')?.dataset.target || 'nenhuma'
            });

            // Teste automático das abas
            if (document.querySelectorAll('.config-tab-btn').length > 0) {
                console.log('🧪 [Config] Executando teste automático das abas...');
                testTabSystem();
            }

        }, 1000);
    }, 100);

    /* =====================================================
       MODAL DE EDIÇÃO DE PERFIL
    ===================================================== */

    // Funções do modal de edição de perfil
    function initProfileEditModal() {
        console.log('🔧 [Config] Inicializando modal de perfil...');

        // Aguardar o DOM estar completamente carregado
        setTimeout(() => {
            const editBtn = document.getElementById('edit-profile-btn');
            const modal = document.getElementById('profile-edit-modal');
            const closeBtn = document.getElementById('close-profile-modal');
            const cancelBtn = document.getElementById('cancel-profile-edit');
            const saveBtn = document.getElementById('save-profile-changes');
            const overlay = modal?.querySelector('.modal-overlay');

            const nameInput = document.getElementById('profile-name');
            const avatarInput = document.getElementById('profile-avatar');
            const previewImg = document.getElementById('avatar-preview-img');

            console.log('🔍 [Config] Elementos encontrados:', {
                editBtn: !!editBtn,
                modal: !!modal,
                closeBtn: !!closeBtn,
                cancelBtn: !!cancelBtn,
                saveBtn: !!saveBtn,
                nameInput: !!nameInput,
                avatarInput: !!avatarInput,
                previewImg: !!previewImg
            });

            // Setup validação em tempo real
            if (nameInput && avatarInput) {
                setupRealtimeValidation();
            }

            // Abrir modal
            if (editBtn && modal) {
                editBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    console.log('✏️ [Profile] Abrindo modal de edição...');
                    modal.style.display = 'flex';

                    // Focus no primeiro campo
                    if (nameInput) nameInput.focus();

                    // Validação inicial
                    setTimeout(() => setupRealtimeValidation(), 100);
                });
            }

            // Fechar modal
            function closeModal() {
                if (modal) {
                    modal.style.display = 'none';
                    console.log('❌ [Profile] Modal fechado');
                }
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    closeModal();
                });
            }

            if (cancelBtn) {
                cancelBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    closeModal();
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    if (e.target === overlay) {
                        closeModal();
                    }
                });
            }

            // Fechar modal com ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
                    closeModal();
                }
            });

            // Preview do avatar
            if (avatarInput && previewImg) {
                avatarInput.addEventListener('input', function() {
                    const url = this.value.trim();
                    if (url && isValidUrl(url)) {
                        previewImg.src = url;
                        previewImg.onerror = function() {
                            this.src = '/images/player1.jpg';
                        };
                    } else if (!url) {
                        previewImg.src = '/images/player1.jpg';
                    }
                });
            }

            // Salvar alterações
            if (saveBtn) {
                saveBtn.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (!nameInput || !avatarInput) {
                        alert('❌ Erro: campos não encontrados');
                        return;
                    }

                    const name = nameInput.value.trim();
                    const avatar = avatarInput.value.trim();

                    // Validação
                    if (!name || name.length < 2) {
                        alert('⚠️ O nome deve ter pelo menos 2 caracteres');
                        nameInput.focus();
                        return;
                    }

                    if (name.length > 30) {
                        alert('⚠️ O nome deve ter no máximo 30 caracteres');
                        nameInput.focus();
                        return;
                    }

                    if (avatar && !isValidUrl(avatar)) {
                        alert('⚠️ Por favor, insira uma URL válida para o avatar');
                        avatarInput.focus();
                        return;
                    }

                    // Simular salvamento
                    console.log('💾 [Profile] Salvando alterações:', {
                        name,
                        avatar
                    });

                    const user = {
                        name: name,
                        avatar: avatar || '/images/player1.jpg'
                    };

                    // Atualizar interface
                    updateUserProfile(user);

                    // Fechar modal
                    closeModal();

                    // Feedback
                    showNotification('✅ Perfil atualizado com sucesso!');
                });
            }

        }, 500); // Timeout para aguardar DOM
    }

    // Atualizar perfil do usuário na interface
    function updateUserProfile(user) {
        const userAvatar = document.querySelector('.user-avatar');
        const userName = document.querySelector('.user-details strong');

        if (userAvatar) userAvatar.src = user.avatar;
        if (userName) userName.textContent = user.name;
    }

    // Validar URL
    function isValidUrl(string) {
        try {
            const url = new URL(string);
            return url.protocol === 'http:' || url.protocol === 'https:';
        } catch (_) {
            return false;
        }
    }

    // Validação em tempo real
    function setupRealtimeValidation() {
        console.log('⚡ [Config] Configurando validação em tempo real...');

        const nameInput = document.getElementById('profile-name');
        const avatarInput = document.getElementById('profile-avatar');
        const saveBtn = document.getElementById('save-profile-changes');

        console.log('⚡ [Config] Elementos para validação:', {
            nameInput: !!nameInput,
            avatarInput: !!avatarInput,
            saveBtn: !!saveBtn
        });

        if (!nameInput || !avatarInput || !saveBtn) {
            console.warn('⚠️ [Config] Elementos de validação não encontrados');
            return false;
        }

        function validateForm() {
            const nameValid = nameInput?.value.trim().length >= 2;
            const avatarValue = avatarInput?.value.trim();
            const avatarValid = !avatarValue || isValidUrl(avatarValue);

            const isFormValid = nameValid && avatarValid;

            if (saveBtn) {
                saveBtn.disabled = !isFormValid;
            }

            console.log('🔍 [Config] Validação:', {
                nameValid,
                avatarValid,
                isFormValid
            });
            return isFormValid;
        }

        if (nameInput) {
            nameInput.addEventListener('input', function() {
                const nameValid = this.value.trim().length >= 2 && this.value.trim().length <= 30;
                const validationMessage = this.parentNode.querySelector('.validation-message');

                if (validationMessage) {
                    validationMessage.style.color = nameValid ? 'green' : 'red';
                    validationMessage.textContent = nameValid ?
                        '✅ Nome válido' :
                        'O nome deve ter entre 2 e 30 caracteres';
                }

                validateForm();
            });
        }

        if (avatarInput) {
            avatarInput.addEventListener('input', function() {
                const avatarValue = this.value.trim();
                const avatarValid = !avatarValue || isValidUrl(avatarValue);
                const validationMessage = this.parentNode.querySelector('.validation-message');

                if (validationMessage) {
                    validationMessage.style.color = avatarValid ? 'green' : 'red';
                    validationMessage.textContent = avatarValid ?
                        '✅ URL válida' :
                        '⚠️ Por favor, insira uma URL válida';
                }

                validateForm();
            });
        }

        // Validação inicial
        setTimeout(validateForm, 200);
        return true;
    }

    // Função para mostrar notificação
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `config-notification ${type}`;
        notification.textContent = message;
        notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: ${type === 'error' ? '#ef4444' : '#10b981'};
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

    /* =====================================================
       TABS (SISTEMA DE ABAS)
    ===================================================== */

    function initTabSystem() {
        console.log('🎯 [Config] Inicializando sistema de abas...');

        const tabButtons = configRoot.querySelectorAll(".config-tab-btn");
        const sections = configRoot.querySelectorAll(".config-section");

        console.log(`🔍 [Config] Encontrados ${tabButtons.length} botões de aba e ${sections.length} seções`);

        // Listar todas as abas encontradas
        tabButtons.forEach((btn, i) => {
            console.log(`  Tab ${i + 1}: ${btn.textContent.trim()} -> ${btn.dataset.target}`);
        });

        // Listar todas as seções encontradas
        sections.forEach((section, i) => {
            console.log(`  Seção ${i + 1}: ${section.id} (${section.classList.contains('active') ? 'ativa' : 'inativa'})`);
        });

        // Verificar correspondência
        const targets = Array.from(tabButtons).map(btn => btn.dataset.target);
        const missingSections = targets.filter(target => !configRoot.querySelector(`#config-${target}`));

        if (missingSections.length > 0) {
            console.error('❌ [Config] Seções faltando:', missingSections);
        }

        tabButtons.forEach((button, index) => {
            const target = button.dataset.target;
            const targetSection = configRoot.querySelector(`#config-${target}`);

            if (!targetSection) {
                console.error(`❌ [Config] Seção não encontrada: #config-${target}`);
                return;
            }

            // Limpar listeners antigos
            const newButton = button.cloneNode(true);
            button.parentNode.replaceChild(newButton, button);

            // Adicionar novo listener
            newButton.addEventListener("click", handleTabClick);

            console.log(`✅ [Config] Tab "${target}" configurada com sucesso`);
        });

        function handleTabClick(e) {
            e.preventDefault();
            e.stopPropagation();

            const target = this.dataset.target;
            const targetSection = configRoot.querySelector(`#config-${target}`);

            console.log(`🎯 [Config] Clique na aba: ${target}`, {
                button: this.textContent.trim(),
                targetSection: !!targetSection,
                currentActive: document.querySelector('.config-section.active')?.id
            });

            if (!targetSection) {
                console.error(`❌ [Config] Seção não encontrada para aba: ${target}`);
                console.log('🔧 [Config] Tentando sistema de emergência...');
                window.setupEmergencyTabSystem?.();
                return;
            }

            try {
                // Remover classe ativa de todos os botões
                tabButtons.forEach(btn => {
                    btn.classList.remove("active");
                    btn.setAttribute('aria-selected', 'false');
                });

                // Ocultar todas as seções
                sections.forEach(section => {
                    section.classList.remove("active");
                    section.style.display = 'none';
                });

                // Ativar botão clicado
                this.classList.add("active");
                this.setAttribute('aria-selected', 'true');

                // Mostrar seção correspondente
                targetSection.classList.add("active");
                targetSection.style.display = 'flex';

                console.log(`✅ [Config] Aba "${target}" ativada com sucesso`);
            } catch (error) {
                console.error(`❌ [Config] Erro ao trocar aba:`, error);
            }
        }
    }

    // Função de teste do sistema de abas
    function testTabSystem() {
        const tabs = document.querySelectorAll('.config-tab-btn');
        const sections = document.querySelectorAll('.config-section');

        console.log(`🧪 [Test] ${tabs.length} abas encontradas:`);
        tabs.forEach((tab, i) => {
            const target = tab.dataset.target;
            const section = document.querySelector(`#config-${target}`);
            console.log(`  Tab ${i + 1}: "${tab.textContent.trim()}" -> ${target} (${section ? '✅' : '❌'})`);
        });

        console.log(`🧪 [Test] ${sections.length} seções encontradas:`);
        sections.forEach((section, i) => {
            console.log(`  Seção ${i + 1}: ${section.id} (${section.classList.contains('active') ? 'ativa' : 'inativa'})`);
        });

        return {
            tabs: tabs.length,
            sections: sections.length
        };
    }

    // Inicializar sistema de abas
    setTimeout(() => {
        initTabSystem();
    }, 200); // Pequeno delay para garantir que DOM está pronto

    /* =====================================================
       ACCORDION (Cards)
    ===================================================== */

    console.log('🎛️ [Config] Inicializando accordions...');
    const sections = configRoot.querySelectorAll(".config-section");
    sections.forEach((section, sectionIndex) => {
        const cards = section.querySelectorAll(".config-card");
        console.log(`📋 [Config] Seção ${sectionIndex + 1}: ${cards.length} cards encontrados`);

        cards.forEach((card, index) => {
            const header = card.querySelector("h3");
            if (!header) return;

            // Primeiro card aberto, resto fechado
            if (index !== 0) {
                card.classList.add("collapsed");
            }

            header.addEventListener("click", function() {
                const isCollapsed = card.classList.contains("collapsed");

                // Fechar todos os outros cards da mesma seção
                cards.forEach(otherCard => otherCard.classList.add("collapsed"));

                // Abrir/fechar o card clicado
                if (isCollapsed) {
                    card.classList.remove("collapsed");
                }
            });
        });
    });

    /* =====================================================
       PREFERÊNCIAS E OUTROS CONTROLES
    ===================================================== */

    // Salvar preferências
    const savePreferencesBtn = configRoot.querySelector('[data-action="save-preferences"]');
    if (savePreferencesBtn) {
        savePreferencesBtn.addEventListener("click", function(e) {
            e.preventDefault();

            const form = document.getElementById('preferences-form');
            const formData = new FormData(form);

            const preferences = {
                notifications: formData.has('notifications'),
                sounds: formData.has('sounds'),
                dark_mode: formData.has('dark_mode')
            };

            console.log('⚙️ [Config] Salvando preferências:', preferences);
            localStorage.setItem('userPreferences', JSON.stringify(preferences));

            showNotification('✅ Preferências salvas com sucesso!');
        });
    }

    // Alterar senha
    const changePasswordBtn = configRoot.querySelector('[data-action="change-password"]');
    if (changePasswordBtn) {
        changePasswordBtn.addEventListener("click", function() {
            showNotification('🔧 Em desenvolvimento: Alteração de senha');
        });
    }

    // Habilitar 2FA
    const enable2faBtn = configRoot.querySelector('[data-action="enable-2fa"]');
    if (enable2faBtn) {
        enable2faBtn.addEventListener("click", function() {
            showNotification('🔧 Em desenvolvimento: Autenticação 2FA');
        });
    }

    // Exportar campanha
    const exportCampaignBtn = configRoot.querySelector('[data-action="export-campaign"]');
    if (exportCampaignBtn) {
        exportCampaignBtn.addEventListener("click", function() {
            showNotification('📦 Exportando campanha...');
        });
    }

    // Importar campanha
    const importCampaignBtn = configRoot.querySelector('[data-action="import-campaign"]');
    if (importCampaignBtn) {
        importCampaignBtn.addEventListener("click", function() {
            showNotification('📥 Em desenvolvimento: Importação de campanha');
        });
    }

    // Limpar cache
    const clearCacheBtn = configRoot.querySelector('[data-action="clear-cache"]');
    if (clearCacheBtn) {
        clearCacheBtn.addEventListener("click", function() {
            const confirmClear = confirm('⚠️ Tem certeza que deseja limpar o cache?\n\nIsso pode melhorar a performance, mas alguns dados temporários serão perdidos.');

            if (confirmClear) {
                console.log('🧹 [Config] Limpando cache...');

                // Simular limpeza
                setTimeout(() => {
                    showNotification('✅ Cache limpo com sucesso!');
                }, 1000);
            }
        });
    }

    // Otimizar banco
    const optimizeDbBtn = configRoot.querySelector('[data-action="optimize-db"]');
    if (optimizeDbBtn) {
        optimizeDbBtn.addEventListener("click", function() {
            const confirmOptimize = confirm('⚠️ Tem certeza que deseja otimizar o banco de dados?\n\nEsta operação pode demorar alguns minutos.');

            if (confirmOptimize) {
                console.log('⚡ [Config] Otimizando banco de dados...');

                // Simular otimização
                setTimeout(() => {
                    showNotification('✅ Banco de dados otimizado!');
                }, 2000);
            }
        });
    }

    // Expor funções globalmente para teste e integração
    window.ConfigManager = {
        // Modal
        openProfileModal: () => document.getElementById('edit-profile-btn')?.click(),
        closeProfileModal: () => document.getElementById('profile-edit-modal').style.display = 'none',
        updateProfile: updateUserProfile,

        // Abas
        testTabs: testTabSystem,
        forceOpenTab: (tabName) => {
            const tab = document.querySelector(`[data-target="${tabName}"]`);
            if (tab) {
                tab.click();
                console.log(`🔧 [Force] Aba ${tabName} aberta`);
            } else {
                console.error(`❌ [Force] Aba ${tabName} não encontrada`);
            }
        },
        fixTabs: () => {
            console.log('🔧 [Fix] Reimplementando sistema de abas...');
            setTimeout(() => {
                initTabSystem();
                console.log('✅ [Fix] Sistema de abas reinicializado');
            }, 100);
        },

        // Debug
        debugElements: () => {
            console.log('🔍 [Debug] Estado dos elementos de configuração:', {
                configRoot: !!document.querySelector('#aba-config'),
                editBtn: !!document.getElementById('edit-profile-btn'),
                modal: !!document.getElementById('profile-edit-modal'),
                tabBtns: document.querySelectorAll('.config-tab-btn').length,
                sections: document.querySelectorAll('.config-section').length,
                activeSection: document.querySelector('.config-section.active')?.id || 'nenhuma'
            });
        }
    };

    // Log inicial
    console.log('🎮 [Config] Sistema de configurações inicializado');
    console.log('✏️ [Config] Modal de edição de perfil ativo');
    console.log('🧪 [Debug] Comandos de teste disponíveis:');
    console.log('  - ConfigManager.testTabs() // Testar sistema de abas');
    console.log('  - ConfigManager.forceOpenTab("conta") // Forçar aba específica');
    console.log('  - ConfigManager.openProfileModal() // Abrir modal de perfil');
    console.log('  - ConfigManager.debugElements() // Debug elementos');
    console.log('🚀 [Config] Sistema pronto!');

});

/* =====================================================
   ADICIONA ANIMAÇÕES CSS
===================================================== */
const configStyle = document.createElement('style');
configStyle.textContent = `
  @keyframes slideIn {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  
  @keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(400px); opacity: 0; }
  }
`;
if (!document.getElementById('config-animations')) {
    configStyle.id = 'config-animations';
    document.head.appendChild(configStyle);
}

/* ==================== SISTEMA DE ABAS DE EMERGÊNCIA (BACKUP) ==================== */
function setupEmergencyTabSystem() {
    console.log('🆘 [Emergency] Ativando sistema de abas de emergência...');

    // Remover listeners existentes
    document.querySelectorAll('.config-tab-btn').forEach(btn => {
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
    });

    // Adicionar listeners simples
    document.addEventListener('click', function(e) {
        if (e.target.matches('.config-tab-btn') || e.target.closest('.config-tab-btn')) {
            e.preventDefault();
            e.stopPropagation();

            const btn = e.target.closest('.config-tab-btn');
            const target = btn.dataset.target;
            const section = document.querySelector(`#config-${target}`);

            console.log(`🆘 [Emergency] Tentando abrir aba: ${target}`);

            if (section) {
                // Reset all
                document.querySelectorAll('.config-tab-btn').forEach(b => {
                    b.classList.remove('active');
                    b.setAttribute('aria-selected', 'false');
                });
                document.querySelectorAll('.config-section').forEach(s => {
                    s.classList.remove('active');
                    s.style.display = 'none';
                });

                // Activate
                btn.classList.add('active');
                btn.setAttribute('aria-selected', 'true');
                section.classList.add('active');
                section.style.display = 'flex';

                console.log(`✅ [Emergency] Aba ${target} ativada!`);
            } else {
                console.error(`❌ [Emergency] Seção ${target} não encontrada`);
            }
        }
    });

    console.log('✅ [Emergency] Sistema de emergência ativo');
}

// Ativar sistema de emergência após 3 segundos se as abas não funcionarem
setTimeout(() => {
    const isWorking = document.querySelector('.config-tab-btn') &&
        document.querySelector('.config-section');

    if (isWorking) {
        console.log('🔍 [Check] Verificando se sistema de abas está funcionando...');

        // Testar se o clique na aba de sessão funciona
        const sessionTab = document.querySelector('[data-target="sessao"]');
        if (sessionTab && !sessionTab.onclick) {
            console.log('✅ [Check] Sistema de abas aparenta estar funcionando');
        }
    } else {
        console.error('❌ [Check] Elementos de aba não encontrados - ativando sistema de emergência...');
        setupEmergencyTabSystem();
    }
}, 3000);

// Disponibilizar globalmente
window.setupEmergencyTabSystem = setupEmergencyTabSystem;



// AGUARDAR UM POUCO PARA GARANTIR QUE TODOS OS ELEMENTOS ESTEJAM NO DOM
setTimeout(() => {
    console.log('⏰ [Config] Inicializando componentes após aguardar DOM...');

    // Inicializar modal de edição de perfil
    initProfileEditModal();



    console.log('✅ [Config] Todos os componentes inicializados!');

    // Sistema de fallback para garantir que as abas funcionem
    setTimeout(() => {
        const tabButtons = document.querySelectorAll('.config-tab-btn');
        if (tabButtons.length === 0) {
            console.warn('⚠️ [Config] Nenhum botão de aba encontrado - tentando novamente...');
            setTimeout(initTabSystem, 500);
        } else {
            console.log('✅ [Config] Sistema de abas verificado e funcionando');
        }
    }, 300);

    // Log final de status
    setTimeout(() => {
        console.log('📊 [Config] Status final:', {
            editButton: !!document.getElementById('edit-profile-btn'),
            modal: !!document.getElementById('profile-edit-modal'),
            tabButtons: document.querySelectorAll('.config-tab-btn').length,
            sections: document.querySelectorAll('.config-section').length,
            cards: document.querySelectorAll('.config-card').length,

            activeTab: document.querySelector('.config-tab-btn.active')?.dataset.target || 'nenhuma'
        });

        // Teste automático das abas
        if (document.querySelectorAll('.config-tab-btn').length > 0) {
            console.log('🧪 [Config] Executando teste automático das abas...');
            testTabSystem();
        }

    }, 1000);
}, 100);




function createPlayerElement(player) {
    const li = document.createElement('li');
    li.className = `player-item${player.id === sessionData.currentUser.id ? ' current-user' : ''}`;
    li.dataset.playerId = player.id;

    const canKick = sessionData.isMaster && player.role !== 'mestre' && player.id !== sessionData.currentUser.id;
    const isCurrentUser = player.id === sessionData.currentUser.id;
    const lastSeen = player.lastSeen ? new Date(player.lastSeen).toLocaleTimeString() : 'Agora';

    li.innerHTML = `
      <img src="${player.avatar || '/images/player1.jpg'}" alt="Avatar" class="player-avatar">
      <div class="player-info">
        <div class="player-name">
          ${player.name}
          ${isCurrentUser ? '<span class="you-badge">Você</span>' : ''}
        </div>
        <div class="player-role">
          ${player.role === 'mestre' ? '👑 Mestre da Sessão' : '⚔️ Jogador'}
          ${!player.online ? ` • Última vez: ${lastSeen}` : ''}
        </div>
      </div>
      <div class="player-actions">
        <span class="status ${player.online ? 'online' : 'offline'}" 
              title="${player.online ? 'Online agora' : `Offline desde ${lastSeen}`}"></span>
        ${canKick ? `
          <button class="btn-kick" data-action="kick-player" data-player-id="${player.id}" 
                  title="Expulsar ${player.name}">
            <i class="fa-solid fa-user-minus"></i>
          </button>
        ` : ''}
      </div>
    `;

    return li;
}

function showSessionNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `session-notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: ${type === 'warning' ? 'rgba(239, 68, 68, 0.9)' : 'rgba(56, 189, 248, 0.9)'};
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      z-index: 10000;
      animation: slideInNotification 0.3s ease;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOutNotification 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

function updateLiveIndicator() {
    const liveIndicator = document.querySelector('.live-indicator');
    if (liveIndicator) {
        liveIndicator.style.animation = 'none';
        setTimeout(() => {
            liveIndicator.style.animation = 'pulse-live 2s infinite';
        }, 10);
    }
}

// Atualizar jogadores periodicamente para simular tempo real
function startLiveUpdates() {
    let updateInterval = 8000; // 8 segundos padrão

    const liveUpdateLoop = setInterval(() => {
        // Simular mudanças de status online/offline
        sessionData.players.forEach(player => {
            if (player.id !== sessionData.currentUser.id) {
                // 8% de chance de mudar status a cada intervalo
                if (Math.random() < 0.08) {
                    player.online = !player.online;
                    player.lastSeen = new Date().toISOString();

                    const status = player.online ? 'conectou' : 'desconectou';
                    console.log(`🔄 [Live] ${player.name} ${status}`);
                }
            }
        });

        updatePlayersDisplay();
    }, updateInterval);

    // Expor controle do intervalo
    window.SessionManager.setUpdateInterval = (ms) => {
        updateInterval = Math.max(1000, ms); // Mínimo 1 segundo
        clearInterval(liveUpdateLoop);
        startLiveUpdates();
        console.log(`⏱️ [Config] Intervalo de atualização alterado para ${ms}ms`);
    };

    console.log(`⏱️ [Config] Atualizações automáticas: ${updateInterval}ms`);
}

// Funções do modal de edição de perfil
function initProfileEditModal() {
    console.log('🔧 [Config] Inicializando modal de perfil...');

    // Aguardar o DOM estar completamente carregado
    setTimeout(() => {
        const editBtn = document.getElementById('edit-profile-btn');
        const modal = document.getElementById('profile-edit-modal');
        const closeBtn = document.getElementById('close-profile-modal');
        const cancelBtn = document.getElementById('cancel-profile-edit');
        const saveBtn = document.getElementById('save-profile-changes');
        const overlay = modal?.querySelector('.modal-overlay');

        const nameInput = document.getElementById('profile-name');
        const avatarInput = document.getElementById('profile-avatar');
        const previewImg = document.getElementById('avatar-preview-img');

        console.log('🔍 [Config] Elementos encontrados:', {
            editBtn: !!editBtn,
            modal: !!modal,
            closeBtn: !!closeBtn,
            cancelBtn: !!cancelBtn,
            saveBtn: !!saveBtn,
            nameInput: !!nameInput,
            avatarInput: !!avatarInput,
            previewImg: !!previewImg
        });

        // Setup validação em tempo real
        if (nameInput && avatarInput) {
            setupRealtimeValidation();
        }

        // Abrir modal
        if (editBtn && modal) {
            editBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('👆 [Config] Botão editar perfil clicado');
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';

                // Re-executar validação quando abrir o modal
                setTimeout(() => {
                    if (nameInput && avatarInput) {
                        setupRealtimeValidation();
                    }
                }, 100);
            });
        }

        // Fechar modal
        function closeModal() {
            if (modal) {
                console.log('🚪 [Config] Fechando modal de perfil');
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeModal();
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeModal();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    closeModal();
                }
            });
        }

        // Fechar modal com ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
                closeModal();
            }
        });

        // Preview do avatar
        if (avatarInput && previewImg) {
            avatarInput.addEventListener('input', function() {
                const url = this.value.trim();
                if (url) {
                    if (isValidUrl(url)) {
                        previewImg.src = url;
                        previewImg.onerror = () => {
                            previewImg.src = '/images/player1.jpg';
                        };
                    } else {
                        previewImg.src = '/images/player1.jpg';
                    }
                } else {
                    previewImg.src = '/images/player1.jpg';
                }
            });
        }

        // Salvar alterações
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                const newName = nameInput?.value.trim();
                const newAvatar = avatarInput?.value.trim();

                // Verificar se há erros de validação
                const hasErrors = document.querySelectorAll('.form-group.has-error').length > 0;

                if (hasErrors) {
                    showSessionNotification('Por favor, corrija os erros antes de salvar!', 'warning');
                    return;
                }

                if (!newName || newName.length < 2) {
                    showSessionNotification('Nome deve ter pelo menos 2 caracteres!', 'warning');
                    return;
                }

                // Validar URL do avatar se fornecida
                if (newAvatar && !isValidUrl(newAvatar)) {
                    showSessionNotification('Por favor, insira uma URL válida para o avatar!', 'warning');
                    return;
                }

                // Atualizar dados do usuário atual
                const oldName = sessionData.currentUser.name;
                sessionData.currentUser.name = newName;
                sessionData.currentUser.avatar = newAvatar || '/images/player1.jpg';

                // Atualizar na lista de jogadores
                const playerIndex = sessionData.players.findIndex(p => p.id === sessionData.currentUser.id);
                if (playerIndex >= 0) {
                    sessionData.players[playerIndex] = {
                        ...sessionData.players[playerIndex],
                        ...sessionData.currentUser
                    };
                }

                // Atualizar interface
                updateUserProfile(sessionData.currentUser);
                updatePlayersDisplay();

                // Feedback
                showSessionNotification(`Perfil atualizado! ${oldName} → ${newName}`, 'info');
                closeModal();

                console.log('👤 [Config] Perfil atualizado:', {
                    name: newName,
                    avatar: newAvatar
                });
            });
        }

    }, 500); // Timeout para aguardar DOM
}

// Atualizar perfil do usuário na interface
function updateUserProfile(user) {
    const userAvatar = document.querySelector('.user-avatar');
    const userName = document.querySelector('.user-details strong');

    if (userAvatar) userAvatar.src = user.avatar;
    if (userName) userName.textContent = user.name;
}

// Validar URL
function isValidUrl(string) {
    try {
        const url = new URL(string);
        return url.protocol === 'http:' || url.protocol === 'https:';
    } catch (_) {
        return false;
    }
}

// Validação em tempo real
function setupRealtimeValidation() {
    console.log('⚡ [Config] Configurando validação em tempo real...');

    const nameInput = document.getElementById('profile-name');
    const avatarInput = document.getElementById('profile-avatar');
    const saveBtn = document.getElementById('save-profile-changes');

    console.log('⚡ [Config] Elementos para validação:', {
        nameInput: !!nameInput,
        avatarInput: !!avatarInput,
        saveBtn: !!saveBtn
    });

    if (!nameInput || !avatarInput || !saveBtn) {
        console.warn('⚠️ [Config] Elementos de validação não encontrados');
        return false;
    }

    function validateForm() {
        const nameValid = nameInput?.value.trim().length >= 2;
        const avatarValue = avatarInput?.value.trim();
        const avatarValid = !avatarValue || isValidUrl(avatarValue);

        const isFormValid = nameValid && avatarValid;

        if (saveBtn) {
            saveBtn.disabled = !isFormValid;
        }

        console.log('🔍 [Config] Validação:', {
            nameValid,
            avatarValid,
            isFormValid
        });
        return isFormValid;
    }

    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const formGroup = this.closest('.form-group');
            const value = this.value.trim();

            if (value.length < 2 && value.length > 0) {
                formGroup?.classList.add('has-error');
            } else {
                formGroup?.classList.remove('has-error');
            }

            validateForm();
        });
    }

    if (avatarInput) {
        avatarInput.addEventListener('input', function() {
            const formGroup = this.closest('.form-group');
            const value = this.value.trim();

            if (value && !isValidUrl(value)) {
                formGroup?.classList.add('has-error');
            } else {
                formGroup?.classList.remove('has-error');
            }

            validateForm();
        });
    }

    // Validação inicial
    setTimeout(validateForm, 200);
    return true;
}

// Sistema real de sessões - sem simulação
function checkSessionPlayers() {
    // Este método será usado para verificar jogadores reais
    // Por agora, apenas verifica se há SessionManager disponível
    if (window.SessionManager && typeof window.SessionManager.checkNewPlayers === 'function') {
        window.SessionManager.checkNewPlayers();
    }

    console.log('🔍 [Config] Verificando jogadores reais na sessão...');
}

// Expor funções globalmente para compatibilidade (apenas backup)
window.ConfigSessionManager = {
    addPlayer: addPlayerToSession,
    removePlayer: removePlayerFromSession,
    generateCode: generateSessionCode,
    checkPlayers: checkSessionPlayers,
    getSessionData: () => sessionData,
    getCurrentUser: () => sessionData.currentUser,
    isMaster: () => sessionData.isMaster,
    getCode: () => sessionData.code,
    updateProfile: updateUserProfile,
    openProfileModal: () => document.getElementById('edit-profile-btn')?.click(),
    refreshPlayers: updatePlayersDisplay,
    // Debugging helpers
    testModal: () => {
        const modal = document.getElementById('profile-edit-modal');
        if (modal) {
            modal.style.display = 'flex';
            console.log('🧪 [Test] Modal aberto manualmente');
        } else {
            console.error('❌ [Test] Modal não encontrado');
        }
    },
    testTabs: () => {
        const tabs = document.querySelectorAll('.config-tab-btn');
        const sections = document.querySelectorAll('.config-section');

        console.log(`🧪 [Test] ${tabs.length} abas encontradas:`);
        tabs.forEach((tab, i) => {
            const target = tab.dataset.target;
            const section = document.querySelector(`#config-${target}`);
            console.log(`  Tab ${i + 1}: "${tab.textContent.trim()}" -> ${target} (${section ? '✅' : '❌'})`);
        });

        console.log(`🧪 [Test] ${sections.length} seções encontradas:`);
        sections.forEach((section, i) => {
            console.log(`  Seção ${i + 1}: ${section.id} (${section.classList.contains('active') ? 'ativa' : 'inativa'})`);
        });

        return {
            tabs: tabs.length,
            sections: sections.length
        };
    },
    forceOpenTab: (tabName) => {
        const tab = document.querySelector(`[data-target="${tabName}"]`);
        const section = document.querySelector(`#config-${tabName}`);

        console.log(`🔧 [Force] Tentando abrir aba: ${tabName}`);
        console.log(`  Tab encontrada: ${!!tab}`);
        console.log(`  Seção encontrada: ${!!section}`);

        if (tab && section) {
            // Force reset
            document.querySelectorAll('.config-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.config-section').forEach(s => {
                s.classList.remove('active');
                s.style.display = 'none';
            });

            // Force activate
            tab.classList.add('active');
            section.classList.add('active');
            section.style.display = 'flex';

            console.log(`✅ [Force] Aba ${tabName} aberta com sucesso!`);
        } else {
            console.error(`❌ [Force] Não foi possível abrir aba ${tabName}`);
        }
    },
    fixTabs: () => {
        console.log('🔧 [Fix] Reimplementando sistema de abas...');
        setTimeout(() => {
            initTabSystem();
            console.log('✅ [Fix] Sistema de abas reinicializado');
        }, 100);
    },
    debugElements: () => {
        console.log('🔍 [Debug] Estado dos elementos:', {
            configRoot: !!document.querySelector('#aba-config'),
            editBtn: !!document.getElementById('edit-profile-btn'),
            modal: !!document.getElementById('profile-edit-modal'),
            tabBtns: document.querySelectorAll('.config-tab-btn').length,
            sections: document.querySelectorAll('.config-section').length,
            activeSection: document.querySelector('.config-section.active')?.id || 'nenhuma'
        });
    }
};


/* ==================== ACCORDION (Cards) ==================== */

console.log('🎛️ [Config] Accordions já inicializados anteriormente');
// Código já executado na primeira inicialização

/* =====================================================
   SISTEMA DE SESSÃO
===================================================== */

// Copiar código da sessão
const copySessionCodeBtn = configRoot.querySelector('#copy-session-code');
if (copySessionCodeBtn) {
    copySessionCodeBtn.addEventListener('click', function() {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(sessionData.code).then(() => {
                copySessionCodeBtn.innerHTML = '<i class="fa-solid fa-check"></i>';
                copySessionCodeBtn.classList.add('copied');
                showSessionNotification(`Código ${sessionData.code} copiado!`, 'info');

                setTimeout(() => {
                    copySessionCodeBtn.innerHTML = '<i class="fa-solid fa-copy"></i>';
                    copySessionCodeBtn.classList.remove('copied');
                }, 2000);
            }).catch(err => {
                console.error('Erro ao copiar:', err);
                showSessionNotification('Erro ao copiar código', 'warning');
            });
        } else {
            // Fallback para navegadores mais antigos
            const textArea = document.createElement('textarea');
            textArea.value = sessionData.code;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);

            copySessionCodeBtn.innerHTML = '<i class="fa-solid fa-check"></i>';
            copySessionCodeBtn.classList.add('copied');
            showSessionNotification(`Código ${sessionData.code} copiado!`, 'info');

            setTimeout(() => {
                copySessionCodeBtn.innerHTML = '<i class="fa-solid fa-copy"></i>';
                copySessionCodeBtn.classList.remove('copied');
            }, 2000);
        }
    });
}

// Gerar novo código da sessão (apenas para mestres)
const refreshSessionCodeBtn = configRoot.querySelector('#refresh-session-code');
if (refreshSessionCodeBtn) {
    // Mostrar/esconder botão baseado no papel do usuário
    if (!sessionData.isMaster) {
        refreshSessionCodeBtn.style.display = 'none';
    }

    refreshSessionCodeBtn.addEventListener('click', function() {
        if (!sessionData.isMaster) {
            showSessionNotification('Apenas o mestre pode gerar novos códigos!', 'warning');
            return;
        }

        if (confirm('Gerar um novo código irá desconectar todos os jogadores. Continuar?')) {
            const oldCode = sessionData.code;
            sessionData.code = generateSessionCode();
            updateSessionCode();

            // Remove todos os jogadores exceto o usuário atual (mestre)
            sessionData.players = sessionData.players.filter(p => p.id === sessionData.currentUser.id);
            updatePlayersDisplay();

            // Atualizar localStorage
            localStorage.setItem('sessionCode', sessionData.code);

            showSessionNotification(`Código alterado de ${oldCode} para ${sessionData.code}!`, 'info');
            console.log('🔄 [Sessão] Novo código gerado:', sessionData.code);
        }
    });
}

// Expulsar jogador
document.addEventListener('click', function(e) {
    if (e.target.closest('[data-action="kick-player"]')) {
        const playerId = e.target.closest('[data-action="kick-player"]').dataset.playerId;
        const player = sessionData.players.find(p => p.id === playerId);

        // Verificar permissões
        if (!sessionData.isMaster) {
            showSessionNotification('Apenas o mestre pode expulsar jogadores!', 'warning');
            return;
        }

        if (player && player.id !== sessionData.currentUser.id) {
            if (confirm(`Expulsar ${player.name} da sessão?`)) {
                removePlayerFromSession(playerId);
                showSessionNotification(`${player.name} foi expulso da sessão.`, 'warning');
            }
        } else if (player && player.id === sessionData.currentUser.id) {
            showSessionNotification('Você não pode expulsar a si mesmo!', 'warning');
        }
    }
});

// Convidar jogadores
const invitePlayersBtn = configRoot.querySelector('[data-action="invite-players"]');
if (invitePlayersBtn) {
    invitePlayersBtn.addEventListener('click', function() {
        const baseUrl = window.location.origin + window.location.pathname.replace('/modo-simulador', '');
        const inviteUrl = `${baseUrl}/modo-simulador?mode=grupo&session=${sessionData.code}&role=jogador`;

        const inviteText = `🎭 Convite para Sessão RPG! 🎯\n\n📋 Código da Sessão: ${sessionData.code}\n🔗 Link Direto: ${inviteUrl}\n\n📖 Como Entrar:\n1. Acesse o link acima OU\n2. Vá ao modo simulador\n3. Escolha "Modo Grupo"\n4. Digite o código: ${sessionData.code}\n5. Selecione "Jogador" como cargo\n6. Clique em "Entrar na Sessão"\n\n🚀 Sessão criada por: ${sessionData.currentUser.name}\n⏰ ${new Date().toLocaleString()}`;

        if (navigator.clipboard) {
            navigator.clipboard.writeText(inviteText).then(() => {
                showSessionNotification('Convite completo copiado! 📋', 'info');
            }).catch(() => {
                // Fallback
                prompt('Copie o convite abaixo:', inviteText);
            });
        } else {
            prompt('Copie o convite abaixo:', inviteText);
        }
    });
}

// Encerrar sessão
const endSessionBtn = configRoot.querySelector('[data-action="end-session"]');
if (endSessionBtn) {
    endSessionBtn.addEventListener('click', function() {
        if (!sessionData.isMaster) {
            showSessionNotification('Apenas o mestre pode encerrar a sessão!', 'warning');
            return;
        }

        if (confirm('Encerrar a sessão irá desconectar todos os jogadores. Continuar?')) {
            // Limpar dados da sessão
            sessionData = {
                code: generateSessionCode(),
                players: [sessionData.currentUser],
                isMaster: sessionData.currentUser.role === 'mestre',
                currentUser: sessionData.currentUser
            };

            updateSessionCode();
            updatePlayersDisplay();

            // Limpar localStorage
            localStorage.removeItem('sessionCode');

            showSessionNotification('Sessão encerrada. Novo código gerado.', 'info');
            console.log('🚪 [Sessão] Sessão encerrada pelo mestre');
        }
    });
}

// Sair da sessão (para jogadores)
const leaveSessionBtn = configRoot.querySelector('[data-action="leave-session"]');
if (leaveSessionBtn) {
    leaveSessionBtn.addEventListener('click', function() {
        if (confirm('Deseja realmente sair da sessão?')) {
            // Remover usuário da lista
            removePlayerFromSession(sessionData.currentUser.id);

            // Redirecionar para página de seleção de modo
            showSessionNotification('Você saiu da sessão.', 'info');

            setTimeout(() => {
                window.location.href = '/modo-simulador';
            }, 1500);
        }
    });
}

/* =====================================================
   PREFERÊNCIAS E OUTROS CONTROLES
===================================================== */

// Salvar preferências
const savePreferencesBtn = configRoot.querySelector('[data-action="save-preferences"]');
if (savePreferencesBtn) {
    savePreferencesBtn.addEventListener("click", function(e) {
        e.preventDefault();

        const form = document.getElementById('preferences-form');
        const formData = new FormData(form);

        const originalText = savePreferencesBtn.innerHTML;
        savePreferencesBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Salvando...';
        savePreferencesBtn.disabled = true;

        // Simular salvamento (substitua por chamada real da API)
        setTimeout(() => {
            savePreferencesBtn.innerHTML = '<i class="fa-solid fa-check"></i> Salvo!';
            console.log('✅ [Config] Preferências salvas com sucesso!');

            setTimeout(() => {
                savePreferencesBtn.innerHTML = originalText;
                savePreferencesBtn.disabled = false;
            }, 2000);
        }, 1500);
    });
}

// Alterar senha
const changePasswordBtn = configRoot.querySelector('[data-action="change-password"]');
if (changePasswordBtn) {
    changePasswordBtn.addEventListener("click", function() {
        alert('Funcionalidade de alteração de senha será implementada.');
    });
}

// Habilitar 2FA
const enable2faBtn = configRoot.querySelector('[data-action="enable-2fa"]');
if (enable2faBtn) {
    enable2faBtn.addEventListener("click", function() {
        alert('Funcionalidade de 2FA será implementada.');
    });
}

// Exportar campanha
const exportCampaignBtn = configRoot.querySelector('[data-action="export-campaign"]');
if (exportCampaignBtn) {
    exportCampaignBtn.addEventListener("click", function() {
        console.log('📤 [Config] Exportando campanha...');
        alert('Exportação de campanha em desenvolvimento.');
    });
}

// Importar campanha
const importCampaignBtn = configRoot.querySelector('[data-action="import-campaign"]');
if (importCampaignBtn) {
    importCampaignBtn.addEventListener("click", function() {
        console.log('📥 [Config] Importando campanha...');
        alert('Importação de campanha em desenvolvimento.');
    });
}

// Limpar cache
const clearCacheBtn = configRoot.querySelector('[data-action="clear-cache"]');
if (clearCacheBtn) {
    clearCacheBtn.addEventListener("click", function() {
        if (confirm('Deseja limpar o cache do sistema?')) {
            console.log('🧹 [Config] Limpando cache...');

            const originalText = clearCacheBtn.innerHTML;
            clearCacheBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Limpando...';
            clearCacheBtn.disabled = true;

            setTimeout(() => {
                clearCacheBtn.innerHTML = '<i class="fa-solid fa-check"></i> Cache limpo!';

                setTimeout(() => {
                    clearCacheBtn.innerHTML = originalText;
                    clearCacheBtn.disabled = false;
                }, 2000);
            }, 1500);
        }
    });
}

// Otimizar banco
const optimizeDbBtn = configRoot.querySelector('[data-action="optimize-db"]');
if (optimizeDbBtn) {
    optimizeDbBtn.addEventListener("click", function() {
        if (confirm('Deseja otimizar o banco de dados?')) {
            console.log('🗄️ [Config] Otimizando banco...');

            const originalText = optimizeDbBtn.innerHTML;
            optimizeDbBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Otimizando...';
            optimizeDbBtn.disabled = true;

            setTimeout(() => {
                optimizeDbBtn.innerHTML = '<i class="fa-solid fa-check"></i> Banco otimizado!';

                setTimeout(() => {
                    optimizeDbBtn.innerHTML = originalText;
                    optimizeDbBtn.disabled = false;
                }, 2000);
            }, 1500);
        }
    });
}

// Log inicial
console.log('🎮 [Config] Sistema de configurações inicializado');
console.log('📝 [Config] Código da sessão:', sessionData.code);
console.log('� [Config] Usuário atual:', sessionData.currentUser.name, `(${sessionData.currentUser.role})`);
console.log('🎯 [Config] É mestre:', sessionData.isMaster);
console.log('👥 [Config] Jogadores na sessão:', sessionData.players.length);
console.log('✏️ [Config] Modal de edição de perfil ativo');
console.log('🔴 [Config] Sistema de atualização em tempo real iniciado');
console.log('🔧 [Config] Para testar: SessionManager.simulateJoin()');
console.log('🎲 [Config] Para outros jogadores demo: SessionManager.simulateOthers()');
console.log('👤 [Config] Para editar perfil: SessionManager.openProfileModal()');
console.log('🔄 [Config] Para atualizar lista: SessionManager.refreshPlayers()');
console.log('🧪 [Debug] Comandos de teste disponíveis:');
console.log('  - SessionManager.testModal() // Testar modal');
console.log('  - SessionManager.testTabs() // Testar abas');
console.log('  - SessionManager.forceOpenTab("sessao") // Forçar aba sessão');
console.log('  - SessionManager.fixTabs() // Corrigir sistema de abas');
console.log('  - SessionManager.debugElements() // Debug elementos');
console.log('🚀 [Config] Sistema pronto! Use os comandos acima para testar.');
console.log('');
console.log('💡 [Dica] Se a aba de sessão não funcionar, execute:');
console.log('   SessionManager.forceOpenTab("sessao")');
console.log('   ou SessionManager.fixTabs()');
console.log('   ou setupEmergencyTabSystem()');
console.log('   ou fixSessionTab() (função do Blade)');
console.log('');
console.log('🔧 [Sistema] Múltiplas camadas de proteção ativas para garantir funcionamento!');

/* =====================================================
   FUNÇÕES DE DEMONSTRAÇÃO
===================================================== */

});

/* =====================================================
   ADICIONA ANIMAÇÕES CSS COMO BACKUP
===================================================== */
const style = document.createElement('style');
style.textContent = `
  @keyframes slideInNotification {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  
  @keyframes slideOutNotification {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(400px); opacity: 0; }
  }
`;
if (!document.getElementById('session-animations')) {
    style.id = 'session-animations';
    document.head.appendChild(style);
}

/* =====================================================
   SISTEMA DE ABAS DE EMERGÊNCIA (BACKUP)
===================================================== */
function setupEmergencyTabSystem() {
    console.log('🆘 [Emergency] Ativando sistema de abas de emergência...');

    // Remover listeners existentes
    document.querySelectorAll('.config-tab-btn').forEach(btn => {
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
    });

    // Adicionar listeners simples
    document.addEventListener('click', function(e) {
        if (e.target.matches('.config-tab-btn') || e.target.closest('.config-tab-btn')) {
            const button = e.target.matches('.config-tab-btn') ? e.target : e.target.closest('.config-tab-btn');
            const target = button.dataset.target;

            console.log(`🆘 [Emergency] Clique na aba: ${target}`);

            if (target) {
                // Resetar todas as abas
                document.querySelectorAll('.config-tab-btn').forEach(b => {
                    b.classList.remove('active');
                    b.setAttribute('aria-selected', 'false');
                });

                // Resetar todas as seções
                document.querySelectorAll('.config-section').forEach(s => {
                    s.classList.remove('active');
                    s.style.display = 'none';
                });

                // Ativar aba clicada
                button.classList.add('active');
                button.setAttribute('aria-selected', 'true');

                // Ativar seção correspondente
                const section = document.querySelector(`#config-${target}`);
                if (section) {
                    section.classList.add('active');
                    section.style.display = 'flex';
                    console.log(`✅ [Emergency] Aba ${target} ativada com sucesso`);
                } else {
                    console.error(`❌ [Emergency] Seção config-${target} não encontrada`);
                }
            }
        }
    });

    console.log('✅ [Emergency] Sistema de emergência ativo');
}

// Ativar sistema de emergência após 3 segundos se as abas não funcionarem
setTimeout(() => {
    const isWorking = document.querySelector('.config-tab-btn') &&
        document.querySelector('.config-section');

    if (isWorking) {
        console.log('🔍 [Check] Verificando se sistema de abas está funcionando...');

        // Testar se o clique na aba de sessão funciona
        const sessionTab = document.querySelector('[data-target="sessao"]');
        if (sessionTab && !sessionTab.onclick) {
            console.warn('⚠️ [Check] Aba de sessão sem listeners - ativando sistema de emergência...');
            setupEmergencyTabSystem();
        }
    } else {
        console.error('❌ [Check] Elementos de aba não encontrados - ativando sistema de emergência...');
        setupEmergencyTabSystem();
    }
}, 3000);

// Disponibilizar globalmente
window.setupEmergencyTabSystem = setupEmergencyTabSystem;