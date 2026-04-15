// =====================================================
// 🎮 Frost RPG System — Gerenciamento de Sessões
// =====================================================

console.log('📁 [Sessão] Arquivo config_sessao.js carregado!');

class SessionManager {
  constructor() {
    console.log('🚀 [Sessão] Inicializando SessionManager...');
    
    // Tentar obter dados do GameStateManager primeiro
    const GSM = window.GameStateManager;
    if (GSM) {
      const gsmSessionData = GSM.getSessionData();
      console.log('🔗 [Sessão] Dados do GameStateManager:', gsmSessionData);
      
      this.sessionData = {
        code: gsmSessionData.code || this.generateSessionCode(),
        players: [],
        isMaster: gsmSessionData.isMaster || false,
        currentUser: {
          id: 'user_' + Date.now(),
          name: gsmSessionData.userName || 'Usuário',
          role: gsmSessionData.userRole || 'jogador',
          avatar: gsmSessionData.userAvatar || '/images/player1.jpg',
          online: true
        }
      };
    } else {
      // Fallback: obter dados da URL ou localStorage
      const urlParams = new URLSearchParams(window.location.search);
      const userRole = urlParams.get('role') || localStorage.getItem('userRole') || 'jogador';
      const sessionCode = urlParams.get('session') || localStorage.getItem('sessionCode');
      
      this.sessionData = {
        code: sessionCode || this.generateSessionCode(),
        players: [],
        isMaster: userRole === 'mestre',
        currentUser: {
          id: 'user_' + Date.now(),
          name: this.getUserName(),
          role: userRole,
          avatar: this.getUserAvatar(),
          online: true
        }
      };
    }

    // Salvar dados no localStorage
    localStorage.setItem('sessionCode', this.sessionData.code);
    localStorage.setItem('userRole', this.sessionData.currentUser.role);

    this.init();
  }

  init() {
    console.log('⚙️ [Sessão] Inicializando componentes...');
    
    // Aguardar um pouco para garantir que elementos estão no DOM
    setTimeout(() => {
      // Inicializa código da sessão
      this.updateSessionCode();
      
      // Adiciona usuário atual à lista se não estiver lá
      if (!this.sessionData.players.find(p => p.id === this.sessionData.currentUser.id)) {
        this.sessionData.players.push(this.sessionData.currentUser);
        console.log('👤 [Sessão] Usuário atual adicionado:', this.sessionData.currentUser);
      }
      
      // Atualiza display inicial
      this.updatePlayersDisplay();
      
      // Iniciar atualizações em tempo real
      this.startLiveUpdates();
      
      // Verificar imediatamente se há jogadores na sessão
      this.checkForNewPlayers();
      
      // Registrar sessão imediatamente após inicialização para garantir visibilidade
      this.registerSession();
      
      // Setup event listeners
      this.setupEventListeners();
      
      console.log('✅ [Sessão] SessionManager inicializado!');
      this.logStatus();
      
    }, 300); // Aguardar DOM estar pronto
  }

  // Função para obter nome do usuário
  getUserName() {
    // 1. Tentar obter do GameStateManager primeiro
    const GSM = window.GameStateManager;
    if (GSM) {
      const gsmUserName = GSM.getUserName();
      if (gsmUserName && gsmUserName !== 'Usuário') {
        return gsmUserName;
      }
    }
    
    // 2. Tentar obter do PHP via meta tag
    const phpUserName = document.querySelector('meta[name="user-name"]')?.content;
    if (phpUserName && phpUserName !== 'Visitante' && phpUserName.trim() !== '') {
      return phpUserName;
    }
    
    // 3. Nome padrão baseado no papel
    const role = this.sessionData?.currentUser?.role || 'jogador';
    return role === 'mestre' ? 'Mestre da Sessão' : 'Jogador ' + Math.floor(Math.random() * 100);
  }

  // Função para obter avatar do usuário
  getUserAvatar() {
    // 1. Tentar obter do GameStateManager primeiro
    const GSM = window.GameStateManager;
    if (GSM) {
      const gsmUserAvatar = GSM.getUserAvatar?.();
      if (gsmUserAvatar) {
        return gsmUserAvatar;
      }
    }
    
    // 2. Tentar obter avatar das meta tags
    const phpUserAvatar = document.querySelector('meta[name="user-avatar"]')?.content;
    if (phpUserAvatar && phpUserAvatar !== '/images/player1.jpg') {
      return phpUserAvatar;
    }
    
    // 3. Avatar padrão
    return '/images/player1.jpg';
  }

  /* =====================================================
     GERAÇÃO DE CÓDIGO DE SESSÃO
  ===================================================== */

  generateSessionCode() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let code = '';
    for (let i = 0; i < 6; i++) {
      code += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return code;
  }

  updateSessionCode() {
    const codeElement = document.getElementById('session-code');
    if (codeElement) {
      // Se já tem um código válido, mantém
      const currentCode = codeElement.textContent.trim();
      if (currentCode && currentCode !== 'Gerando...' && currentCode.length === 6) {
        this.sessionData.code = currentCode;
      } else {
        // Gera novo código se necessário
        codeElement.textContent = this.sessionData.code;
      }
      console.log('🔑 [Sessão] Código atualizado:', this.sessionData.code);
    }
  }

  /* =====================================================
     GERENCIAMENTO DE JOGADORES
  ===================================================== */

  addPlayerToSession(player) {
    // Verifica se o jogador já existe
    const existingPlayerIndex = this.sessionData.players.findIndex(p => p.id === player.id);
    
    if (existingPlayerIndex >= 0) {
      // Atualiza jogador existente
      this.sessionData.players[existingPlayerIndex] = { ...this.sessionData.players[existingPlayerIndex], ...player };
    } else {
      // Adiciona novo jogador
      this.sessionData.players.push(player);
    }
    
    this.updatePlayersDisplay();
    console.log('👥 [Sessão] Jogador adicionado/atualizado:', player.name);
  }

  removePlayerFromSession(playerId) {
    const playerIndex = this.sessionData.players.findIndex(p => p.id === playerId);
    
    if (playerIndex >= 0) {
      const removedPlayer = this.sessionData.players.splice(playerIndex, 1)[0];
      this.updatePlayersDisplay();
      this.showSessionNotification(`${removedPlayer.name} foi removido da sessão`, 'warning');
      console.log('💫 [Sessão] Jogador removido:', removedPlayer.name);
    }
  }

  updatePlayersDisplay() {
    const playersList = document.getElementById('players-list');
    const playersCount = document.getElementById('players-count');
    
    if (!playersList) return;

    // Atualiza contador com animação
    if (playersCount) {
      const currentCount = parseInt(playersCount.textContent);
      const newCount = this.sessionData.players.length;
      
      if (currentCount !== newCount) {
        playersCount.style.transform = 'scale(1.2)';
        playersCount.style.color = '#10b981';
        setTimeout(() => {
          playersCount.textContent = newCount;
          playersCount.style.transform = 'scale(1)';
          playersCount.style.color = '';
        }, 150);
      }
    }

    // Limpa lista atual
    playersList.innerHTML = '';

    if (this.sessionData.players.length === 0) {
      playersList.innerHTML = `
        <li class="no-players">
          <i class="fa-solid fa-users-slash"></i>
          <span>Nenhum jogador conectado na sessão</span>
          <small>Aguardando jogadores se conectarem...</small>
        </li>
      `;
      return;
    }

    // Ordenar jogadores: mestre primeiro, depois usuário atual, depois outros
    const sortedPlayers = [...this.sessionData.players].sort((a, b) => {
      if (a.role === 'mestre' && b.role !== 'mestre') return -1;
      if (a.role !== 'mestre' && b.role === 'mestre') return 1;
      if (a.id === this.sessionData.currentUser.id) return -1;
      if (b.id === this.sessionData.currentUser.id) return 1;
      return a.name.localeCompare(b.name);
    });

    // Adiciona cada jogador com animação
    sortedPlayers.forEach((player, index) => {
      console.log('🎮 [Sessão] Criando elemento para jogador:', player);
      const playerElement = this.createPlayerElement(player);
      playerElement.style.opacity = '0';
      playerElement.style.transform = 'translateX(-20px)';
      
      playersList.appendChild(playerElement);
      
      // Animação de entrada
      setTimeout(() => {
        playerElement.style.opacity = '1';
        playerElement.style.transform = 'translateX(0)';
        playerElement.style.transition = 'all 0.3s ease';
      }, index * 50);
    });

    // Atualizar indicador de tempo real
    this.updateLiveIndicator();
  }

  createPlayerElement(player) {
    const li = document.createElement('li');
    li.className = `player-item${player.id === this.sessionData.currentUser.id ? ' current-user' : ''}`;
    li.dataset.playerId = player.id;

    const isCurrentUser = player.id === this.sessionData.currentUser.id;

    console.log('🔧 [Sessão] Criando HTML para jogador:', {
      name: player.name,
      role: player.role,
      avatar: player.avatar,
      isCurrentUser
    });

    // Interface simplificada: nome e cargo
    li.innerHTML = `
      <img src="${player.avatar || '/images/player1.jpg'}" alt="Avatar" class="player-avatar">
      <div class="player-info">
        <div class="player-name">
          ${player.name}
          ${isCurrentUser ? '<span class="you-badge">Você</span>' : ''}
        </div>
        <div class="player-role ${player.role}">
          ${player.role === 'mestre' ? '👑 Mestre' : '⚔️ Jogador'}
        </div>
      </div>
      <div class="player-status">
        <span class="status ${player.online ? 'online' : 'offline'}" 
              title="${player.online ? 'Online' : 'Offline'}"></span>
      </div>
    `;

    return li;
  }

  showSessionNotification(message, type = 'info') {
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

  updateLiveIndicator() {
    const liveIndicator = document.querySelector('.live-indicator');
    if (liveIndicator) {
      liveIndicator.style.animation = 'none';
      setTimeout(() => {
        liveIndicator.style.animation = 'pulse 2s ease-in-out infinite';
      }, 10);
    }
  }

  // Sistema de atualizações em tempo real
  startLiveUpdates() {
    let updateInterval = 8000; // 8 segundos padrão
    
    const liveUpdateLoop = setInterval(() => {
      // Verificar se há novos jogadores na sessão
      this.checkForNewPlayers();
      
      // Aqui futuramente será integrado com o backend 
      // para verificar mudanças reais na sessão
      
    }, updateInterval);
    
    // Expor controle do intervalo
    this.setUpdateInterval = (ms) => {
      updateInterval = Math.max(1000, ms); // Mínimo 1 segundo
      clearInterval(liveUpdateLoop);
      this.startLiveUpdates();
      console.log(`⏱️ [Sessão] Intervalo de atualização alterado para ${ms}ms`);
    };
    
    console.log(`⏱️ [Sessão] Atualizações automáticas: ${updateInterval}ms`);
  }

  // Sistema real de sessões - verificar entrada de novos jogadores
  checkForNewPlayers() {
    // Registrar sessão atual no localStorage para ser visível por outras abas
    this.registerSession();
    
    // Verificar se há novos jogadores que entraram via outras abas/dispositivos
    this.syncWithOtherSessions();
    
    // Garantir que o usuário atual está na lista
    if (this.sessionData.players.length === 0) {
      this.sessionData.players.push(this.sessionData.currentUser);
      this.updatePlayersDisplay();
      return;
    }

    // Verificar se o usuário atual já está na lista
    const currentUserExists = this.sessionData.players.find(p => p.id === this.sessionData.currentUser.id);
    if (!currentUserExists) {
      this.sessionData.players.push(this.sessionData.currentUser);
      this.updatePlayersDisplay();
    }

    console.log(`🔍 [Sessão] Verificando novos jogadores... (${this.sessionData.players.length} ativos)`);
  }

  // Registrar esta sessão para ser visível por outras abas
  registerSession() {
    const sessionKey = `rpg_session_${this.sessionData.code}`;
    const sessionInfo = {
      code: this.sessionData.code,
      players: this.sessionData.players,
      lastUpdated: new Date().getTime()
    };
    
    try {
      localStorage.setItem(sessionKey, JSON.stringify(sessionInfo));
      console.log(`🔐 [Sessão] Registrada no localStorage:`, sessionKey, sessionInfo);
    } catch (e) {
      console.warn('⚠️ [Sessão] Erro ao registrar sessão no localStorage:', e);
    }
  }

  // Sincronizar com outras sessões (abas/dispositivos)
  syncWithOtherSessions() {
    const sessionKey = `rpg_session_${this.sessionData.code}`;
    
    try {
      const storedSession = localStorage.getItem(sessionKey);
      if (storedSession) {
        const sessionInfo = JSON.parse(storedSession);
        
        // Verificar se há jogadores novos
        const newPlayers = sessionInfo.players.filter(remotePlayer => 
          !this.sessionData.players.find(localPlayer => localPlayer.id === remotePlayer.id)
        );
        
        // Adicionar novos jogadores encontrados
        newPlayers.forEach(player => {
          this.sessionData.players.push(player);
          this.showSessionNotification(`${player.name} entrou na sessão!`, 'info');
          console.log('🎉 [Sessão] Novo jogador sincronizado:', player.name);
        });
        
        if (newPlayers.length > 0) {
          this.updatePlayersDisplay();
        }
      }
    } catch (e) {
      console.warn('⚠️ [Sessão] Erro ao sincronizar com outras sessões:', e);
    }
  }

  // Sistema real de entrada de jogadores
  handlePlayerJoin(playerData) {
    // Validar dados do jogador
    if (!playerData.id || !playerData.name) {
      console.error('❌ [Sessão] Dados inválidos do jogador:', playerData);
      return false;
    }
    
    // Adicionar jogador à sessão
    this.addPlayerToSession(playerData);
    this.showSessionNotification(`${playerData.name} entrou na sessão!`, 'info');
    
    // Registrar no sistema compartilhado para outras abas verem
    this.registerSession();
    
    console.log('✅ [Sessão] Novo jogador entrou:', playerData.name);
    return true;
  }

  // Método público para que páginas externas possam adicionar jogadores
  static joinSessionWithCode(sessionCode, playerData) {
    // Este método pode ser chamado de outras abas/páginas
    const sessionKey = `rpg_session_${sessionCode}`;
    
    try {
      let sessionInfo = JSON.parse(localStorage.getItem(sessionKey) || '{"players": []}');
      
      // Verificar se jogador já existe
      const existingPlayer = sessionInfo.players.find(p => p.id === playerData.id);
      if (existingPlayer) {
        console.log('ℹ️ [Sessão] Jogador já está na sessão:', playerData.name);
        return true;
      }
      
      // Adicionar novo jogador
      sessionInfo.players.push({
        id: playerData.id || 'player_' + Date.now(),
        name: playerData.name,
        role: playerData.role || 'jogador',
        avatar: playerData.avatar || '/images/player1.jpg',
        online: true,
        lastSeen: new Date().toISOString()
      });
      
      sessionInfo.lastUpdated = new Date().getTime();
      localStorage.setItem(sessionKey, JSON.stringify(sessionInfo));
      
      console.log('🎉 [Sessão] Jogador adicionado via código:', playerData.name);
      return true;
      
    } catch (e) {
      console.error('❌ [Sessão] Erro ao entrar na sessão:', e);
      return false;
    }
  }

  /* =====================================================
     EVENT LISTENERS
  ===================================================== */

  setupEventListeners() {
    // Copiar código da sessão
    const copySessionCodeBtn = document.getElementById('copy-session-code');
    if (copySessionCodeBtn) {
      copySessionCodeBtn.addEventListener('click', () => {
        const code = this.sessionData.code;
        
        if (navigator.clipboard) {
          navigator.clipboard.writeText(code).then(() => {
            this.showSessionNotification('✅ Código copiado para a área de transferência!', 'info');
            console.log('📋 [Sessão] Código copiado:', code);
          }).catch(() => {
            prompt('Copie o código da sessão:', code);
          });
        } else {
          prompt('Copie o código da sessão:', code);
        }
      });
    }

    // Gerar novo código da sessão (apenas para mestres)
    const refreshSessionCodeBtn = document.getElementById('refresh-session-code');
    if (refreshSessionCodeBtn) {
      // Mostrar/esconder botão baseado no papel do usuário
      if (!this.sessionData.isMaster) {
        refreshSessionCodeBtn.style.display = 'none';
      }
      
      refreshSessionCodeBtn.addEventListener('click', () => {
        if (!this.sessionData.isMaster) {
          this.showSessionNotification('⚠️ Apenas o mestre pode gerar novo código!', 'warning');
          return;
        }
        
        const oldCode = this.sessionData.code;
        this.sessionData.code = this.generateSessionCode();
        
        // Atualizar localStorage
        localStorage.setItem('sessionCode', this.sessionData.code);
        
        // Atualizar display
        this.updateSessionCode();
        
        this.showSessionNotification(`📱 Novo código gerado: ${this.sessionData.code}`, 'info');
        console.log('🔄 [Sessão] Código alterado:', oldCode, '->', this.sessionData.code);
      });
    }

    // Expulsar jogador
    document.addEventListener('click', (e) => {
      if (e.target.closest('[data-action="kick-player"]')) {
        e.preventDefault();
        e.stopPropagation();
        
        const playerId = e.target.closest('[data-action="kick-player"]').dataset.playerId;
        const player = this.sessionData.players.find(p => p.id === playerId);
        
        if (player && this.sessionData.isMaster) {
          const confirmKick = confirm(`Tem certeza que deseja expulsar ${player.name} da sessão?`);
          if (confirmKick) {
            this.removePlayerFromSession(playerId);
          }
        } else {
          this.showSessionNotification('⚠️ Apenas o mestre pode expulsar jogadores!', 'warning');
        }
      }
    });

    // Convidar jogadores
    const invitePlayersBtn = document.querySelector('[data-action="invite-players"]');
    if (invitePlayersBtn) {
      invitePlayersBtn.addEventListener('click', () => {
        const inviteText = `🎮 Convite para sessão de RPG!\n\nCódigo: ${this.sessionData.code}\n\nEntre em: ${window.location.origin}${window.location.pathname}?session=${this.sessionData.code}&role=jogador`;
        
        if (navigator.clipboard) {
          navigator.clipboard.writeText(inviteText).then(() => {
            this.showSessionNotification('✅ Convite copiado! Compartilhe com seus jogadores.', 'info');
          });
        } else {
          prompt('Copie o link de convite:', inviteText);
        }
        
        console.log('📧 [Sessão] Convite gerado:', inviteText);
      });
    }

    // Encerrar sessão
    const endSessionBtn = document.querySelector('[data-action="end-session"]');
    if (endSessionBtn) {
      endSessionBtn.addEventListener('click', () => {
        if (!this.sessionData.isMaster) {
          this.showSessionNotification('⚠️ Apenas o mestre pode encerrar a sessão!', 'warning');
          return;
        }
        
        const confirmEnd = confirm('⚠️ Tem certeza que deseja encerrar a sessão?\n\nTodos os jogadores serão desconectados e o progresso não salvo será perdido.');
        
        if (confirmEnd) {
          this.showSessionNotification('🛑 Sessão encerrada pelo mestre!', 'warning');
          
          // Limpar dados da sessão
          localStorage.removeItem('sessionCode');
          localStorage.removeItem('userRole');
          
          // Redirecionar após 3 segundos
          setTimeout(() => {
            window.location.href = window.location.pathname;
          }, 3000);
        }
      });
    }

    // Sair da sessão (para jogadores)
    const leaveSessionBtn = document.querySelector('[data-action="leave-session"]');
    if (leaveSessionBtn) {
      leaveSessionBtn.addEventListener('click', () => {
        const confirmLeave = confirm('Deseja realmente sair da sessão?');
        if (confirmLeave) {
          this.showSessionNotification('👋 Você saiu da sessão!', 'info');
          
          // Limpar dados da sessão
          localStorage.removeItem('sessionCode');
          localStorage.removeItem('userRole');
          
          // Redirecionar
          setTimeout(() => {
            window.location.href = window.location.pathname;
          }, 2000);
        }
      });
    }
  }

  /* =====================================================
     MÉTODOS PÚBLICOS
  ===================================================== */

  // Getters
  getSessionData() { return this.sessionData; }
  getCurrentUser() { return this.sessionData.currentUser; }
  isMaster() { return this.sessionData.isMaster; }
  getCode() { return this.sessionData.code; }

  // Actions
  addPlayer(player) { return this.addPlayerToSession(player); }
  removePlayer(playerId) { return this.removePlayerFromSession(playerId); }
  generateCode() { return this.generateSessionCode(); }
  joinSession(player) { return this.handlePlayerJoin(player); }
  checkNewPlayers() { return this.checkForNewPlayers(); }
  refreshPlayers() { return this.updatePlayersDisplay(); }
  
  // Método de teste para simular entrada via código
  testJoinWithCode(playerName) {
    const testPlayer = {
      id: 'test_' + Date.now(),
      name: playerName || 'Jogador Teste',
      role: 'jogador',
      avatar: '/images/player1.jpg'
    };
    
    return SessionManager.joinSessionWithCode(this.sessionData.code, testPlayer);
  }

  // Debug
  logStatus() {
    console.log('📝 [Sessão] Código da sessão:', this.sessionData.code);
    console.log('👤 [Sessão] Usuário atual:', this.sessionData.currentUser.name, `(${this.sessionData.currentUser.role})`);
    console.log('🎯 [Sessão] É mestre:', this.sessionData.isMaster);
    console.log('👥 [Sessão] Jogadores na sessão:', this.sessionData.players.length);
    console.log('🔴 [Sessão] Sistema de atualização em tempo real ativo');
  }

  debugElements() {
    console.log('🔍 [Debug] Estado dos elementos de sessão:', {
      copyBtn: !!document.getElementById('copy-session-code'),
      refreshBtn: !!document.getElementById('refresh-session-code'),
      playersList: !!document.getElementById('players-list'),
      playersCount: !!document.getElementById('players-count'),
      inviteBtn: !!document.querySelector('[data-action="invite-players"]'),
      endSessionBtn: !!document.querySelector('[data-action="end-session"]'),
      leaveSessionBtn: !!document.querySelector('[data-action="leave-session"]')
    });
  }
}

/* =====================================================
   ADICIONA ANIMAÇÕES CSS
===================================================== */
const sessionStyle = document.createElement('style');
sessionStyle.textContent = `
  @keyframes slideInNotification {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  
  @keyframes slideOutNotification {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(400px); opacity: 0; }
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }
`;
if (!document.getElementById('session-animations')) {
  sessionStyle.id = 'session-animations';
  document.head.appendChild(sessionStyle);
}

/* =====================================================
   INICIALIZAÇÃO GLOBAL - INTEGRADA COM GAMESTATE MANAGER
===================================================== */
let sessionManagerInstance = null;

document.addEventListener('DOMContentLoaded', function() {
  console.log('🎮 [Sessão] DOM carregado, verificando GameStateManager...');
  
  // Função para inicializar o SessionManager
  function initializeSessionManager() {
    if (!sessionManagerInstance) {
      console.log('🚀 [Sessão] Criando instância do SessionManager...');
      sessionManagerInstance = new SessionManager();
      
      // Expor globalmente para compatibilidade
      window.SessionManager = sessionManagerInstance;
      
      // Disparar evento para informar que está pronto
      window.dispatchEvent(new CustomEvent('sessionManagerReady', {
        detail: sessionManagerInstance
      }));
      
      console.log('✅ [Sessão] SessionManager disponível globalmente');
      console.log('🔧 [Dica] Comandos disponíveis:');
      console.log('  - SessionManager.joinSession(playerData) // Entrada real de jogadores');
      console.log('  - SessionManager.testJoinWithCode("Nome") // Testar entrada via código');
      console.log('  - SessionManager.checkNewPlayers() // Verificar novos jogadores');
      console.log('  - SessionManager.refreshPlayers() // Atualizar lista de jogadores');
      console.log('  - SessionManager.debugElements() // Debug elementos de sessão');
    }
  }
  
  // Esperar GameStateManager estar pronto
  if (window.GameStateManager) {
    console.log('🔗 [Sessão] GameStateManager detectado, inicializando...');
    setTimeout(initializeSessionManager, 100);
  } else {
    console.log('⏳ [Sessão] Aguardando GameStateManager...');
    
    // Tentar a cada 100ms até GSM estar disponível
    const checkGSM = setInterval(() => {
      if (window.GameStateManager) {
        clearInterval(checkGSM);
        console.log('🔗 [Sessão] GameStateManager detectado após espera, inicializando...');
        setTimeout(initializeSessionManager, 100);
      }
    }, 100);
    
    // Timeout de segurança (10 segundos)
    setTimeout(() => {
      if (!sessionManagerInstance) {
        clearInterval(checkGSM);
        console.log('⏰ [Sessão] Timeout - inicializando sem GameStateManager...');
        initializeSessionManager();
      }
    }, 10000);
  }
  
  // Inicializar quando aba de sessão for ativada
  document.addEventListener('click', function(e) {
    if (e.target.matches('[data-target="sessao"]') || e.target.closest('[data-target="sessao"]')) {
      console.log('🎯 [Sessão] Aba de sessão clicada, garantindo inicialização...');
      setTimeout(initializeSessionManager, 100);
    }
  });
  
  // Escutar evento customizado de mudança de aba
  window.addEventListener('tabChanged', function(e) {
    if (e.detail && e.detail.tab === 'sessao') {
      console.log('🎯 [Sessão] Aba de sessão ativada via evento, garantindo inicialização...');
      setTimeout(initializeSessionManager, 100);
    }
  });
});

// Exportar para uso em outros arquivos
if (typeof module !== 'undefined' && module.exports) {
  module.exports = SessionManager;
}