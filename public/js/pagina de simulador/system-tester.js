// =====================================================
// 🧪 TESTE DE INTEGRAÇÃO - Sistema de Sessões
// =====================================================
// Testa a comunicação entre todos os sistemas

window.SystemTester = {
  
  // Teste completo do sistema
  testFullSystem: function() {
    console.log('🧪 [Test] Iniciando teste completo do sistema...');
    
    const results = {
      gameStateManager: this.testGameStateManager(),
      sessionManager: this.testSessionManager(),
      integration: this.testIntegration(),
      ui: this.testUI()
    };
    
    console.log('📊 [Test] Resultados dos testes:', results);
    
    const allPassed = Object.values(results).every(r => r.passed);
    
    if (allPassed) {
      console.log('✅ [Test] Todos os testes passaram! Sistema funcionando.');
    } else {
      console.error('❌ [Test] Alguns testes falharam. Verificar problemas.');
    }
    
    return results;
  },
  
  // Teste do GameStateManager
  testGameStateManager: function() {
    console.log('🎮 [Test] Testando GameStateManager...');
    
    try {
      if (!window.GameStateManager) {
        return { passed: false, reason: 'GameStateManager não encontrado' };
      }
      
      const GSM = window.GameStateManager;
      const sessionData = GSM.getSessionData();
      
      const tests = {
        hasSessionCode: !!GSM.getSessionCode(),
        hasUserRole: !!GSM.getUserRole(),
        hasUserName: !!GSM.getUserName(),
        isMasterCorrect: typeof GSM.isMaster() === 'boolean',
        sessionDataComplete: sessionData && typeof sessionData === 'object'
      };
      
      const passed = Object.values(tests).every(t => t === true);
      
      console.log('🎮 [Test] GSM Results:', tests);
      
      return {
        passed,
        details: tests,
        sessionCode: GSM.getSessionCode(),
        userRole: GSM.getUserRole(),
        isMaster: GSM.isMaster()
      };
      
    } catch (error) {
      return { passed: false, reason: 'Erro no teste: ' + error.message };
    }
  },
  
  // Teste do SessionManager
  testSessionManager: function() {
    console.log('🗣️ [Test] Testando SessionManager...');
    
    try {
      if (!window.SessionManager) {
        return { passed: false, reason: 'SessionManager não encontrado' };
      }
      
      const SM = window.SessionManager;
      const sessionData = SM.getSessionData();
      
      const tests = {
        hasGetSessionData: typeof SM.getSessionData === 'function',
        hasRefreshPlayers: typeof SM.refreshPlayers === 'function',
        hasSimulateOthers: typeof SM.simulateOthers === 'function',
        sessionDataExists: !!sessionData,
        hasCurrentUser: sessionData?.currentUser ? true : false,
        hasSessionCode: !!sessionData?.code
      };
      
      const passed = Object.values(tests).every(t => t === true);
      
      console.log('🗣️ [Test] SM Results:', tests);
      
      return {
        passed,
        details: tests,
        sessionData: sessionData
      };
      
    } catch (error) {
      return { passed: false, reason: 'Erro no teste: ' + error.message };
    }
  },
  
  // Teste da integração entre sistemas
  testIntegration: function() {
    console.log('🔗 [Test] Testando integração entre sistemas...');
    
    try {
      if (!window.GameStateManager || !window.SessionManager) {
        return { passed: false, reason: 'Sistemas não encontrados' };
      }
      
      const GSM = window.GameStateManager;
      const SM = window.SessionManager;
      
      const gsmData = GSM.getSessionData();
      const smData = SM.getSessionData();
      
      const tests = {
        bothHaveSessionCode: !!gsmData.code && !!smData.code,
        sessionCodesMatch: gsmData.code === smData.code,
        bothHaveUserRole: !!gsmData.userRole && !!smData.currentUser?.role,
        rolesMatch: gsmData.userRole === smData.currentUser?.role,
        masterFlagConsistent: gsmData.isMaster === smData.isMaster
      };
      
      const passed = Object.values(tests).every(t => t === true);
      
      console.log('🔗 [Test] Integration Results:', tests);
      
      return {
        passed,
        details: tests,
        gsmData: gsmData,
        smData: smData
      };
      
    } catch (error) {
      return { passed: false, reason: 'Erro no teste: ' + error.message };
    }
  },
  
  // Teste da interface
  testUI: function() {
    console.log('🖥️ [Test] Testando elementos da interface...');
    
    try {
      const elements = {
        sessionCodeElement: document.getElementById('session-code'),
        playersListElement: document.getElementById('players-list'),
        playersCountElement: document.getElementById('players-count'),
        configTab: document.querySelector('[data-target="sessao"]'),
        configSection: document.querySelector('#config-sessao')
      };
      
      const tests = {
        sessionCodeElementExists: !!elements.sessionCodeElement,
        playersListExists: !!elements.playersListElement,
        playersCountExists: !!elements.playersCountElement,
        configTabExists: !!elements.configTab,
        configSectionExists: !!elements.configSection,
        sessionCodeHasContent: elements.sessionCodeElement?.textContent?.length > 0
      };
      
      const passed = Object.values(tests).every(t => t === true);
      
      console.log('🖥️ [Test] UI Results:', tests);
      
      return {
        passed,
        details: tests,
        elements: elements
      };
      
    } catch (error) {
      return { passed: false, reason: 'Erro no teste: ' + error.message };
    }
  },
  
  // Função para corrigir problemas automaticamente
  autoFix: function() {
    console.log('🔧 [Test] Tentando corrigir problemas automaticamente...');
    
    // 1. Tentar abrir aba de sessão
    if (window.TabFixer) {
      console.log('🔧 [Test] Abrindo aba de sessão...');
      TabFixer.openSession();
    }
    
    // 2. Tentar inicializar SessionManager
    if (!window.SessionManager) {
      console.log('🔧 [Test] Inicializando SessionManager...');
      if (window.TabFixer) {
        TabFixer.initSessionSystem();
      }
    }
    
    // 3. Aguardar e testar novamente
    setTimeout(() => {
      console.log('🔧 [Test] Testando após correções...');
      this.testFullSystem();
    }, 1000);
  }
  
};

// Expor comandos úteis
console.log('🧪 [Test] SystemTester carregado! Comandos disponíveis:');
console.log('  - SystemTester.testFullSystem()  // Teste completo');
console.log('  - SystemTester.autoFix()         // Tentar corrigir problemas');
console.log('  - SystemTester.testGameStateManager()  // Teste específico GSM');
console.log('  - SystemTester.testSessionManager()     // Teste específico SM');
console.log('  - SystemTester.testIntegration()        // Teste integração');
console.log('  - SystemTester.testUI()                 // Teste interface');