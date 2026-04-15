// =====================================================
// 🔧 CORREÇÃO DO SISTEMA DE ABAS - Frost RPG System
// =====================================================
// Este arquivo corrige problemas de conflitos no sistema de abas

console.log('🔧 [Fix] Carregando correção do sistema de abas...');

// Esperar DOM estar pronto
document.addEventListener('DOMContentLoaded', function() {
  // Aguardar um pouco para garantir que outros scripts carregaram
  setTimeout(initializeTabFix, 500);
});

function initializeTabFix() {
  console.log('🔧 [Fix] Inicializando correção das abas...');
  
  // Verificar se elementos existem
  const configRoot = document.querySelector('#aba-config');
  const tabButtons = document.querySelectorAll('.config-tab-btn');
  const sections = document.querySelectorAll('.config-section');
  
  if (!configRoot || tabButtons.length === 0 || sections.length === 0) {
    console.error('❌ [Fix] Elementos não encontrados:', {
      configRoot: !!configRoot,
      tabButtons: tabButtons.length,
      sections: sections.length
    });
    return;
  }
  
  console.log('✅ [Fix] Elementos encontrados:', {
    configRoot: true,
    tabButtons: tabButtons.length,
    sections: sections.length
  });
  
  // Limpar todos os event listeners antigos
  tabButtons.forEach((button, index) => {
    // Criar uma cópia do botão para remover listeners
    const newButton = button.cloneNode(true);
    button.parentNode.replaceChild(newButton, button);
  });
  
  // Re-selecionar os novos botões
  const newTabButtons = document.querySelectorAll('.config-tab-btn');
  
  // Adicionar listeners limpos
  newTabButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      const target = this.dataset.target;
      const targetSection = document.querySelector(`#config-${target}`);
      
      console.log(`🎯 [Fix] Clique na aba: ${target}`);
      
      if (!targetSection) {
        console.error(`❌ [Fix] Seção não encontrada: config-${target}`);
        return;
      }
      
      // Resetar todas as abas
      newTabButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
      });
      
      sections.forEach(section => {
        section.classList.remove('active');
        section.style.display = 'none';
      });
      
      // Ativar aba clicada
      this.classList.add('active');
      this.setAttribute('aria-selected', 'true');
      targetSection.classList.add('active');
      targetSection.style.display = 'flex';
      
      console.log(`✅ [Fix] Aba "${target}" ativada com sucesso!`);
      
      // Disparar evento personalizado
      window.dispatchEvent(new CustomEvent('tabChanged', {
        detail: { tab: target, section: targetSection }
      }));
      
      // Se for aba de sessão, garantir que SessionManager está ativo
      if (target === 'sessao') {
        setTimeout(() => {
          if (window.SessionManager) {
            console.log('🎮 [Fix] SessionManager já existe, atualizando...');
            window.SessionManager.refreshPlayers();
          } else {
            console.log('🎮 [Fix] Aguardando SessionManager ser criado...');
          }
        }, 200);
      }
    });
  });
  
  console.log('✅ [Fix] Sistema de abas corrigido com sucesso!');
}

// Criar funções de utilidade globais
window.TabFixer = {
  refresh: initializeTabFix,
  
  forceTab: function(tabName) {
    console.log(`🔧 [Fix] Forçando aba: ${tabName}`);
    
    const tab = document.querySelector(`[data-target="${tabName}"]`);
    const section = document.querySelector(`#config-${tabName}`);
    
    if (tab && section) {
      // Resetar todas
      document.querySelectorAll('.config-tab-btn').forEach(btn => {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
      });
      
      document.querySelectorAll('.config-section').forEach(sec => {
        sec.classList.remove('active');
        sec.style.display = 'none';
      });
      
      // Ativar target
      tab.classList.add('active');
      tab.setAttribute('aria-selected', 'true');
      section.classList.add('active');
      section.style.display = 'flex';
      
      console.log(`✅ [Fix] Aba "${tabName}" forçada!`);
      return true;
    } else {
      console.error(`❌ [Fix] Aba "${tabName}" não encontrada`);
      return false;
    }
  },
  
  debug: function() {
    console.log('🔍 [Fix] Estado atual:', {
      tabButtons: document.querySelectorAll('.config-tab-btn').length,
      sections: document.querySelectorAll('.config-section').length,
      activeTab: document.querySelector('.config-tab-btn.active')?.dataset.target || 'nenhuma',
      activeSection: document.querySelector('.config-section.active')?.id || 'nenhuma'
    });
  },
  
  openSession: function() {
    const success = this.forceTab('sessao');
    if (success) {
      // Aguardar um pouco e verificar se SessionManager foi criado
      setTimeout(() => {
        if (!window.SessionManager) {
          console.log('🔧 [Fix] Forçando criação do SessionManager...');
          // Disparar evento de inicialização manual
          document.dispatchEvent(new CustomEvent('forceSessionInit'));
        } else {
          console.log('✅ [Fix] SessionManager ativo!');
          window.SessionManager.refreshPlayers();
        }
      }, 500);
    }
    return success;
  },
  
  initSessionSystem: function() {
    console.log('🔧 [Fix] Forçando inicialização do sistema de sessões...');
    
    // Verificar se GameStateManager está disponível
    if (!window.GameStateManager) {
      console.error('❌ [Fix] GameStateManager não encontrado!');
      return false;
    }
    
    const GSM = window.GameStateManager;
    console.log('🎮 [Fix] GameStateManager encontrado, dados da sessão:', {
      sessionCode: GSM.getSessionCode(),
      userRole: GSM.getUserRole(),
      isMaster: GSM.isMaster()
    });
    
    // Verificar se SessionManager class está carregada
    if (typeof SessionManager === 'undefined') {
      console.error('❌ [Fix] Classe SessionManager não encontrada!');
      return false;
    }
    
    // Criar instância se não existir
    if (!window.SessionManager) {
      try {
        window.SessionManager = new SessionManager();
        console.log('✅ [Fix] SessionManager criado com sucesso!');
        
        // Aguardar um pouco e verificar se funcionou
        setTimeout(() => {
          if (window.SessionManager) {
            const sessionData = window.SessionManager.getSessionData();
            console.log('🔍 [Fix] SessionManager data:', sessionData);
            
            // Atualizar interface
            window.SessionManager.refreshPlayers();
          }
        }, 500);
        
        return true;
      } catch (error) {
        console.error('❌ [Fix] Erro ao criar SessionManager:', error);
        return false;
      }
    }
    
    return true;
  }
};

// Log de instruções
console.log('🔧 [Fix] Funções disponíveis:');
console.log('  - TabFixer.refresh()           // Reinicializar sistema');
console.log('  - TabFixer.forceTab("sessao")  // Forçar aba sessão');
console.log('  - TabFixer.openSession()       // Abrir aba sessão + inicializar');
console.log('  - TabFixer.initSessionSystem() // Forçar criação SessionManager');
console.log('  - TabFixer.debug()             // Ver estado atual');