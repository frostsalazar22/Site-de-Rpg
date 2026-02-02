<!-- ===================================================== -->
<!-- ⚙️ ABA DE CONFIGURAÇÕES — Frost RPG System            -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-config.css') }}">

<div class="tab-content config-tab" id="aba-config">
  <div class="config-container">

    <!-- Cabeçalho -->
    <div class="config-header">
      <h2><i class="fa-solid fa-gear"></i> Configurações</h2>
    </div>

    <!-- Tabs de Conta / Servidor -->
    <div class="config-tabs">
      <button class="config-tab-btn active" data-target="conta">Conta</button>
      <button class="config-tab-btn" data-target="servidor">Servidor</button>
    </div>

    <!-- ==================== SEÇÃO CONTA ==================== -->
    <div class="config-section active" id="config-conta">

      <!-- Perfil do Usuário -->
      <div class="config-card">
        <h3><span>Perfil</span></h3>
        <div class="config-card-content">
          <div class="user-info">
            <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Avatar" class="user-avatar">
            <div class="user-details">
              <strong>King Dreemun</strong>
              <span>Mestre</span>
            </div>
            <button class="edit-btn">Editar</button>
          </div>
        </div>
      </div>

      <!-- Segurança da Conta -->
      <div class="config-card">
        <h3><span>Segurança</span></h3>
        <div class="config-card-content">
          <div class="account-actions">
            <button class="btn-secondary"><i class="fa-solid fa-key"></i> Alterar Senha</button>
            <button class="btn-secondary"><i class="fa-solid fa-shield"></i> Autenticação 2FA</button>
            <button class="btn-secondary"><i class="fa-solid fa-history"></i> Histórico de Acesso</button>
            <button class="btn-danger"><i class="fa-solid fa-sign-out-alt"></i> Sair da Conta</button>
          </div>
        </div>
      </div>

      <!-- Preferências -->
      <div class="config-card">
        <h3><span>Preferências</span></h3>
        <div class="config-card-content">
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Notificações</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Sons</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Dark Mode</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Tema Automático</span>
              <input type="checkbox" style="accent-color: #38bdf8; cursor: pointer;">
            </li>
          </ul>
        </div>
      </div>

      <!-- Plano e Assinatura -->
      <div class="config-card">
        <h3><span>Assinatura</span></h3>
        <div class="config-card-content" style="display: flex; flex-direction: column; gap: 8px;">
          <div style="background: rgba(56,189,248,0.1); border: 1px solid rgba(56,189,248,0.3); border-radius: 6px; padding: 10px; text-align: center;">
            <strong style="color: #38bdf8; font-size: 0.9rem;">Plano Premium</strong>
            <p style="color: #94a3b8; font-size: 0.75rem; margin: 4px 0 0;">Ativo até 15/12/2025</p>
          </div>
          <button class="btn-primary"><i class="fa-solid fa-credit-card"></i> Gerenciar Pagamento</button>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO SERVIDOR ==================== -->
    <div class="config-section" id="config-servidor">

      <!-- Informações do Servidor -->
      <div class="config-card">
        <h3><span>Informações</span></h3>
        <div class="config-card-content" style="display: flex; flex-direction: column; gap: 8px;">
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(56,189,248,0.1);">
            <span style="color: #94a3b8; font-size: 0.8rem;">Versão:</span>
            <strong style="color: #38bdf8; font-size: 0.85rem;">2.1.4</strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(56,189,248,0.1);">
            <span style="color: #94a3b8; font-size: 0.8rem;">Status:</span>
            <strong style="color: #10b981; font-size: 0.85rem;"><span class="status online"></span> Online</strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0;">
            <span style="color: #94a3b8; font-size: 0.8rem;">Última Atualização:</span>
            <strong style="color: #38bdf8; font-size: 0.85rem;">15/12/2024</strong>
          </div>
        </div>
      </div>

      <!-- Jogadores Conectados -->
      <div class="config-card">
        <h3><span>Jogadores (4 Online)</span></h3>
        <div class="config-card-content">
          <ul class="players-list">
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Frost Salazar</strong>
                <small>Jogador • 2h atrás</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Sofia Forest</strong>
                <small>Jogador • Agora</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Kyle Abson</strong>
                <small>Jogador • 5min atrás</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Victor Jasper</strong>
                <small>Jogador • 30min atrás</small>
              </span>
              <span class="status online"></span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Backup e Exportação -->
      <div class="config-card">
        <h3><span>Backup</span></h3>
        <div class="config-card-content">
          <div class="backup-buttons">
            <button class="btn-primary"><i class="fa-solid fa-download"></i> Exportar Campanha</button>
            <button class="btn-success"><i class="fa-solid fa-upload"></i> Importar Campanha</button>
          </div>
        </div>
      </div>

      <!-- Manutenção -->
      <div class="config-card">
        <h3><span>Manutenção</span></h3>
        <div class="config-card-content">
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Cache do Servidor</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Limpar</button>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Banco de Dados</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Otimizar</button>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Verificar Integridade</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Verificar</button>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="config-footer">
      <span><i class="fa-solid fa-circle-check"></i> Sistema Sincronizado</span>
    </div>

  </div>
</div>
