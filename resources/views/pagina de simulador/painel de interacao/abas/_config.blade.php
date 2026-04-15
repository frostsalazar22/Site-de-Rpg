<!-- ===================================================== -->
<!-- ⚙️ ABA DE CONFIGURAÇÕES — Frost RPG System (Free) -->
<!-- ===================================================== -->

<link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel de interacao/aba-config.css') }}">
<script src="{{ asset('js/pagina de simulador/painel de interacao/aba_config.js') }}"></script>
<script src="{{ asset('js/pagina de simulador/config_sessao.js') }}"></script>
<script src="{{ asset('js/pagina de simulador/painel de interacao/tab_fix.js') }}"></script>

@php
    $user = session('user');
    if (!$user) {
        $user = ['name' => 'Visitante', 'email' => '', 'avatar' => null, 'role' => 'jogador'];
    }
    $isMestre = ($user['role'] ?? 'jogador') === 'mestre';
    $campanha = session('campanha');
    
    // Obter dados da URL para sessão multiplayer
    $sessionCode = request('session', '');
    $userRole = request('role', $user['role'] ?? 'jogador');
@endphp

<!-- Meta tags para JavaScript -->
<meta name="user-name" content="{{ $user['name'] ?? 'Visitante' }}">
<meta name="user-role" content="{{ $userRole }}">
<meta name="user-avatar" content="{{ $user['avatar'] ?? '/images/player1.jpg' }}">
<meta name="session-code" content="{{ $sessionCode }}">

<div class="tab-content config-tab" id="aba-config">
  <div class="config-container">

    <!-- Cabeçalho -->
    <div class="config-header">
      <h2><i class="fa-solid fa-gear"></i> Configurações</h2>
    </div>

    <!-- Tabs -->
    <div class="config-tabs">
      <button class="config-tab-btn active" id="tab-conta" data-target="conta" type="button" role="tab" aria-selected="true">
        <i class="fa-solid fa-user"></i> Conta
      </button>
      <button class="config-tab-btn" id="tab-sessao" data-target="sessao" type="button" role="tab" aria-selected="false">
        <i class="fa-solid fa-users"></i> Sessão
      </button>

      @if($isMestre || $userRole === 'mestre')
        <button class="config-tab-btn" id="tab-sistema" data-target="sistema" type="button" role="tab" aria-selected="false">
          <i class="fa-solid fa-cogs"></i> Sistema
        </button>
      @endif
    </div>

    <!-- ==================== CONTA ==================== -->
    <div class="config-section active" id="config-conta" role="tabpanel" aria-labelledby="tab-conta">

      <!-- Perfil -->
      <div class="config-card">
        <h3><span><i class="fa-solid fa-user-circle"></i> Perfil</span></h3>
        <div class="config-card-content">
          <div class="user-info">

            <img src="{{ $user['avatar'] ?? asset('images/player1.jpg') }}"
                 class="user-avatar"
                 alt="Avatar do usuário">

            <div class="user-details">
              <strong>{{ $user['name'] ?? 'Usuário' }}</strong>
              <span>{{ ucfirst($user['role'] ?? 'jogador') }}</span>
              <small class="text-success">Conta Gratuita</small>
            </div>

            <button type="button" class="edit-btn" id="edit-profile-btn">
              <i class="fa-solid fa-edit"></i> Editar
            </button>

          </div>
        </div>
      </div>

      <!-- Modal de Edição de Perfil -->
      <div class="profile-edit-modal" id="profile-edit-modal" style="display: none;">
        <div class="modal-overlay"></div>
        <div class="modal-content">
          <div class="modal-header">
            <h3><i class="fa-solid fa-user-edit"></i> Editar Perfil</h3>
            <button class="modal-close" id="close-profile-modal">
              <i class="fa-solid fa-times"></i>
            </button>
          </div>
          
          <div class="modal-body">
            <form id="edit-profile-form">
              @csrf
              
              <div class="form-group">
                <label for="profile-name"><i class="fas fa-user"></i> Nome de Exibição</label>
                <input type="text" id="profile-name" name="name" 
                       value="{{ $user['name'] ?? 'Usuário' }}" 
                       placeholder="Digite seu nome" 
                       minlength="2"
                       maxlength="30"
                       required>
                <small class="validation-message">O nome deve ter entre 2 e 30 caracteres</small>
              </div>
              
              <div class="form-group">
                <label for="profile-avatar"><i class="fas fa-image"></i> Avatar (URL da Imagem)</label>
                <input type="url" id="profile-avatar" name="avatar" 
                       value="{{ $user['avatar'] ?? '' }}" 
                       placeholder="https://exemplo.com/minha-imagem.jpg">
                <small class="validation-message">Por favor, insira uma URL válida ou deixe em branco</small>
              </div>
              
              <div class="avatar-preview">
                <img id="avatar-preview-img" 
                     src="{{ $user['avatar'] ?? asset('images/player1.jpg') }}" 
                     alt="Preview do Avatar">
                <span>Preview do Avatar</span>
              </div>
            </form>
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn-secondary" id="cancel-profile-edit">
              <i class="fa-solid fa-times"></i> Cancelar
            </button>
            <button type="button" class="btn-primary" id="save-profile-changes">
              <i class="fa-solid fa-save"></i> Salvar Alterações
            </button>
          </div>
        </div>
      </div>

      <!-- Segurança -->
      <div class="config-card">
        <h3><span>Segurança</span></h3>
        <div class="config-card-content">

          <div class="account-actions">

            <button type="button" class="btn-secondary" data-action="change-password">
              <i class="fa-solid fa-key"></i> Alterar Senha
            </button>

            <button type="button" class="btn-secondary" data-action="enable-2fa">
              <i class="fa-solid fa-shield"></i> Autenticação 2FA
            </button>

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn-danger">
                <i class="fa-solid fa-sign-out-alt"></i> Sair
              </button>
            </form>

          </div>

        </div>
      </div>

      <!-- Preferências -->
      <div class="config-card">
        <h3><span>Preferências</span></h3>
        <div class="config-card-content">

          <form id="preferences-form">
            @csrf

            <label class="toggle-item">
              <span>Notificações</span>
              <input type="checkbox" name="notifications" id="pref-notifications"
                {{ ($user['notifications'] ?? true) ? 'checked' : '' }}>
            </label>

            <label class="toggle-item">
              <span>Sons</span>
              <input type="checkbox" name="sounds" id="pref-sounds"
                {{ ($user['sounds'] ?? true) ? 'checked' : '' }}>
            </label>

            <label class="toggle-item">
              <span>Dark Mode</span>
              <input type="checkbox" name="dark_mode" id="pref-darkmode"
                {{ ($user['dark_mode'] ?? true) ? 'checked' : '' }}>
            </label>

            <button type="button" class="btn-primary mt-2" data-action="save-preferences">
              Salvar Preferências
            </button>

          </form>

        </div>
      </div>

    </div>

    <!-- ==================== SESSÃO ==================== -->
    <div class="config-section" id="config-sessao" role="tabpanel" aria-labelledby="tab-sessao">

      <!-- Informações -->
      <div class="config-card">
        <h3><span><i class="fa-solid fa-info-circle"></i> Informações da Sessão</span></h3>
        <div class="config-card-content">

          <div class="info-row">
            <span>Campanha:</span>
            <strong>{{ $campanha['nome'] ?? 'Nenhuma ativa' }}</strong>
          </div>

          <div class="info-row">
            <span>Status:</span>
            <strong class="text-success">
              {{ $campanha['status'] ?? 'Inativa' }}
            </strong>
          </div>

          <div class="info-row">
            <span>Versão do Sistema:</span>
            <strong>1.0.0</strong>
          </div>

          <div class="info-row session-code-row">
            <span>Código da Sessão:</span>
            <div class="session-code-container">
              <strong class="session-code" id="session-code">{{ $sessionCode ?: ($campanha['codigo'] ?? 'Gerando...') }}</strong>
              <button class="btn-copy" id="copy-session-code" title="Copiar código">
                <i class="fa-solid fa-copy"></i>
              </button>
              @if($userRole === 'mestre' || $isMestre)
                <button class="btn-refresh" id="refresh-session-code" title="Gerar novo código">
                  <i class="fa-solid fa-refresh"></i>
                </button>
              @endif
            </div>
          </div>

        </div>
      </div>

      <!-- Jogadores -->
      <div class="config-card">
        <h3>
          <span id="players-count-title">
            <i class="fa-solid fa-users"></i> Jogadores na Sessão (<span id="players-count">0</span>)
            <span class="live-indicator" title="Atualização em tempo real">
              <i class="fa-solid fa-circle"></i> LIVE
            </span>
          </span>
        </h3>

        <div class="config-card-content">

          <ul class="players-list" id="players-list">
            <!-- Lista será preenchida dinamicamente pelo JavaScript -->
            <li class="no-players">
              <i class="fa-solid fa-users-slash"></i>
              <span>Carregando jogadores...</span>
              <small>Aguarde...</small>
            </li>
          </ul>

          <div class="session-controls">
            @if($userRole === 'mestre' || $isMestre)
              <button type="button" class="btn-secondary" data-action="invite-players">
                <i class="fa-solid fa-user-plus"></i> Convidar Jogadores
              </button>
              <button type="button" class="btn-danger" data-action="end-session">
                <i class="fa-solid fa-door-open"></i> Encerrar Sessão
              </button>
            @else
              <button type="button" class="btn-primary" onclick="copySessionInfo()">
                <i class="fa-solid fa-share"></i> Compartilhar Sessão
              </button>
              <button type="button" class="btn-secondary" data-action="leave-session">
                <i class="fa-solid fa-sign-out-alt"></i> Sair da Sessão
              </button>
            @endif
          </div>
          
          <script>
            function copySessionInfo() {
              const code = document.getElementById('session-code').textContent;
              const text = `Estou jogando RPG! 🎮\nCódigo da sessão: ${code}\nEntre também!`;
              
              if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                  alert('✅ Informações da sessão copiadas!');
                });
              } else {
                prompt('Copie o texto abaixo:', text);
              }
            }
          </script>

        </div>
      </div>

      <!-- Backup -->
      @if($isMestre && $campanha)
      <div class="config-card">
        <h3><span>Backup</span></h3>
        <div class="config-card-content">

          <button type="button" class="btn-primary" data-action="export-campaign">
            <i class="fa-solid fa-download"></i> Exportar Campanha
          </button>

          <button type="button" class="btn-success" data-action="import-campaign">
            <i class="fa-solid fa-upload"></i> Importar Campanha
          </button>

        </div>
      </div>
      @endif

    </div>

    <!-- ==================== SISTEMA ==================== -->
    @if($isMestre || $userRole === 'mestre')
    <div class="config-section" id="config-sistema" role="tabpanel" aria-labelledby="tab-sistema">

      <div class="config-card">
        <h3><span><i class="fa-solid fa-tools"></i> Manutenção do Sistema</span></h3>
        <div class="config-card-content">

          <button type="button" class="btn-secondary" data-action="clear-cache">
            <i class="fa-solid fa-broom"></i> Limpar Cache
          </button>

          <button type="button" class="btn-secondary" data-action="optimize-db">
            <i class="fa-solid fa-database"></i> Otimizar Banco
          </button>

        </div>
      </div>

      <!-- Transparência -->
      <div class="config-card">
        <h3><span>Sobre o Sistema</span></h3>
        <div class="config-card-content">

          <div class="info-row">
            <span>Modelo:</span>
            <strong>100% Gratuito</strong>
          </div>

          <div class="info-row">
            <span>Licença:</span>
            <strong>Uso Comunitário</strong>
          </div>

          <div class="info-row">
            <span>Objetivo:</span>
            <strong>Ferramenta para Mestres & Jogadores</strong>
          </div>

        </div>
      </div>

    </div>
    @endif

    <!-- Rodapé -->
    <div class="config-footer">
      <span>
        <i class="fa-solid fa-circle-check"></i>
        Sistema Gratuito • Sem Assinaturas
      </span>
    </div>

  </div>
</div>

<!-- Script de Verificação das Abas -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('🔍 [Blade] Verificando elementos de configuração...');
  
  // Verificar estrutura básica
  const configRoot = document.querySelector('#aba-config');
  const tabs = document.querySelectorAll('.config-tab-btn');
  const sections = document.querySelectorAll('.config-section');
  
  console.log('📊 [Blade] Elementos encontrados:', {
    configRoot: !!configRoot,
    tabs: tabs.length,
    sections: sections.length
  });
  
  // Verificar cada aba
  ['conta', 'sessao', 'sistema'].forEach(target => {
    const tab = document.querySelector(`[data-target="${target}"]`);
    const section = document.querySelector(`#config-${target}`);
    
    if (tab && section) {
      console.log(`✅ [Blade] Aba "${target}" OK`);
    } else {
      console.warn(`⚠️ [Blade] Aba "${target}" com problemas - Tab: ${!!tab}, Seção: ${!!section}`);
    }
  });
  
  // Teste manual se necessário
  setTimeout(() => {
    if (window.SessionManager) {
      console.log('🧪 [Blade] SessionManager disponível - testando abas...');
      SessionManager.testTabs();
    }
  }, 1000);
});

// Função de emergência para forçar aba de sessão
function fixSessionTab() {
  console.log('🔧 [Emergency] Tentando corrigir aba sessão...');
  
  // Usar o TabFixer se disponível
  if (window.TabFixer) {
    return TabFixer.forceTab('sessao');
  }
  
  // Fallback original
  const tab = document.querySelector('[data-target="sessao"]');
  const section = document.querySelector('#config-sessao');
  
  if (tab && section) {
    console.log('🔧 [Emergency] Forçando abertura da aba sessão...');
    
    // Resetar todas
    document.querySelectorAll('.config-tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.config-section').forEach(s => {
      s.classList.remove('active');
      s.style.display = 'none';
    });
    
    // Ativar sessão
    tab.classList.add('active');
    section.classList.add('active');
    section.style.display = 'flex';
    
    console.log('✅ [Emergency] Aba sessão ativada!');
    return true;
  } else {
    console.error('❌ [Emergency] Elementos não encontrados');
    return false;
  }
}

console.log('💡 [Dica] Para testar o sistema multiplayer:');
console.log('   SessionManager.testJoinWithCode("João")  // Simular entrada de jogador');
console.log('   Ou abra: /test-join-session.html          // Página de teste real');
console.log('   TabFixer.openSession()                   // Abrir aba + inicializar sessão');
console.log('   SystemTester.testFullSystem()            // Teste completo do sistema');
console.log('   TabFixer.refresh()                 // Reinicializar sistema');
</script>
