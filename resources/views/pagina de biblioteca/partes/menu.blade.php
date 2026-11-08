<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/' . (data_get(session('user'), 'dark_mode', false) ? 'menu_escuro.css' : 'menu_claro.css')) }}">
<link rel="stylesheet" href="{{ asset('css/theme-toggle/' . (data_get(session('user'), 'dark_mode', false) ? '_escuro.css' : '_claro.css')) }}">


<!-- 
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/menu_claro.css') }}">
-->

<!-- 
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/menu_escuro.css') }}">
-->




<aside class="menu-lateral">

  <div class="menu-content">

  <a href="{{ route('opcoes') }}" class="menu-link menu-back">
    <span aria-hidden="true">←</span>
    <span>Voltar</span>
  </a>

  <div class="menu-brand">
    <span class="menu-brand-mark" aria-hidden="true">✦</span>
    <h2>Guia RPG</h2>
    <span class="menu-brand-subtitle">Biblioteca de entidades</span>
  </div>

    <!-- MODO DE VISUALIZAÇÃO (DROPDOWN) -->
    <div class="view-dropdown">
      <button class="view-dropdown-trigger" id="viewDropdownToggle" type="button" aria-expanded="false" aria-controls="viewDropdown">
        <span class="view-dropdown-label">Visualização: <strong id="viewModeLabel">Base</strong></span>
        <span class="arrow">▾</span>
      </button>

      <div class="view-dropdown-content" id="viewDropdown">
        <button class="view-btn active" data-view="grid" data-label="Base" data-description="Mostra a descrição da entidade e o ícone que indica o tipo de entidade." title="Mostra a descrição da entidade e o ícone que indica o tipo de entidade." aria-pressed="true">
          <span class="view-btn-name">⬛ Base</span>
          <span class="view-btn-description">Descrição e indicador de tipo</span>
        </button>
        <button class="view-btn" data-view="list" data-label="Lista" data-description="Mostra as informações mais simples da entidade em formato de lista." title="Mostra as informações mais simples da entidade em formato de lista." aria-pressed="false">
          <span class="view-btn-name">📋 Lista</span>
          <span class="view-btn-description">Informações essenciais em lista</span>
        </button>
        <button class="view-btn" data-view="compact" data-label="Compacto" data-description="Mostra somente o nome e o ícone que indica o tipo de entidade." title="Mostra somente o nome e o ícone que indica o tipo de entidade." aria-pressed="false">
          <span class="view-btn-name">📦 Compacto</span>
          <span class="view-btn-description">Nome e indicador de tipo</span>
        </button>
      </div>
    </div>

    <!-- FILTRO -->
    <label class="filter-label">Filtrar por tipo:</label>
    <select class="filter-select" id="entityFilter" aria-label="Filtrar fichas por tipo">
      <option value="todos">Todas as entidades</option>
      <option value="personagem">Personagens</option>
      <option value="equipamento">Equipamentos</option>
      <option value="magia">Magias</option>
      <option value="criatura">Criaturas</option>
      <option value="habilidade">Habilidades</option>
      <option value="cenario">Cenários</option>
    </select>

    <!-- BUSCA -->
    <label class="filter-label">Buscar:</label>
    <input class="search-input" id="entitySearch" type="search" placeholder="Ex: Dragão" autocomplete="off">

    <!-- NAVEGAÇÃO -->
    <nav class="menu-lista">
      <a href="{{ route('biblioteca.create', 'personagem') }}" class="menu-link" data-entity-link="personagem">Personagens</a>

      <a href="{{ route('biblioteca.create', 'equipamento') }}" class="menu-link" data-entity-link="equipamento">Equipamentos</a>

      <a href="{{ route('biblioteca.create', 'magia') }}" class="menu-link" data-entity-link="magia">Magias</a>

      <a href="{{ route('biblioteca.create', 'criatura') }}" class="menu-link" data-entity-link="criatura">Criaturas</a>

      <a href="{{ route('biblioteca.create', 'habilidade') }}" class="menu-link" data-entity-link="habilidade">Habilidades</a>

      <a href="{{ route('biblioteca.create', 'cenario') }}" class="menu-link" data-entity-link="cenario">Cenários</a>

    </nav>

    <!-- Apenas visual por enquanto; a troca de tema será implementada depois. -->
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Trocar tema">
      <span class="theme-toggle-icon" aria-hidden="true">☾</span>
      <span class="theme-toggle-copy">Trocar tema</span>
    </button>



  </div>

<div class="menu-autor">

  <div class="menu-autor-actions">
    <a href="{{ route('historico.exportar') }}" class="autor-btn export" title="Baixar backup em JSON">📥 Exportar</a>
    <button class="autor-btn import" id="btnImportar" title="Importar backup do PC">📤 Importar</button>
  </div>

  Autor: <strong>Frost Salazar</strong>

</div>

<!-- Modal de Importação -->
<div id="modalImportar" class="modal-importar" style="display:none;">
  <div class="modal-importar-content">
    <div class="modal-importar-header">
      <h3>Importar Histórico</h3>
      <button class="modal-importar-close" id="btnFecharModal">&times;</button>
    </div>
    
    <div class="modal-importar-body">
      <p>Selecione um arquivo JSON exportado anteriormente:</p>
      <input type="file" id="inputArquivo" accept=".json" style="display:none;">
      <button class="btn-selecionar-arquivo" id="btnSelecionarArquivo">
        Selecionar Arquivo
      </button>
      <div id="nomeArquivoSelecionado" style="margin-top: 10px; color: #666;"></div>
    </div>
    
    <div class="modal-importar-footer">
      <button class="btn-cancelar-modal" id="btnCancelarModal">Cancelar</button>
      <button class="btn-importar-modal" id="btnConfirmarImportar" disabled>Importar</button>
    </div>
  </div>
</div>

<script>
  // Abrir modal
  document.getElementById('btnImportar').addEventListener('click', () => {
    document.getElementById('modalImportar').style.display = 'flex';
  });

  // Fechar modal
  const fecharModal = () => {
    document.getElementById('modalImportar').style.display = 'none';
    document.getElementById('inputArquivo').value = '';
    document.getElementById('nomeArquivoSelecionado').textContent = '';
    document.getElementById('btnConfirmarImportar').disabled = true;
  };

  document.getElementById('btnFecharModal').addEventListener('click', fecharModal);
  document.getElementById('btnCancelarModal').addEventListener('click', fecharModal);

  // Selecionar arquivo
  document.getElementById('btnSelecionarArquivo').addEventListener('click', () => {
    document.getElementById('inputArquivo').click();
  });

  // Quando arquivo é selecionado
  document.getElementById('inputArquivo').addEventListener('change', (e) => {
    const arquivo = e.target.files[0];
    if (arquivo) {
      document.getElementById('nomeArquivoSelecionado').textContent = '✓ ' + arquivo.name;
      document.getElementById('btnConfirmarImportar').disabled = false;
    }
  });

  // Importar arquivo
  document.getElementById('btnConfirmarImportar').addEventListener('click', async () => {
    const arquivo = document.getElementById('inputArquivo').files[0];
    if (!arquivo) return;

    const formData = new FormData();
    formData.append('arquivo', arquivo);
    formData.append('_token', '{{ csrf_token() }}');

    const btnImportar = document.getElementById('btnConfirmarImportar');
    btnImportar.disabled = true;
    btnImportar.textContent = 'Importando...';

    try {
      const response = await fetch('{{ route('historico.importar') }}', {
        method: 'POST',
        body: formData
      });

      const dados = await response.json();

      if (dados.sucesso) {
        // Mensagem de sucesso
        mostrarNotificacao(dados.mensagem, 'sucesso');
        fecharModal();
        
        // Recarregar página após 1.5 segundos
        setTimeout(() => {
          location.reload();
        }, 1500);
      } else {
        mostrarNotificacao(dados.mensagem, 'erro');
        btnImportar.disabled = false;
        btnImportar.textContent = 'Importar';
      }
    } catch (erro) {
      mostrarNotificacao('Erro ao importar: ' + erro.message, 'erro');
      btnImportar.disabled = false;
      btnImportar.textContent = 'Importar';
    }
  });

  // Notificação
  function mostrarNotificacao(mensagem, tipo) {
    const notif = document.createElement('div');
    notif.className = 'notificacao notificacao-' + tipo;
    notif.textContent = mensagem;
    notif.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: ${tipo === 'sucesso' ? '#4CAF50' : '#f44336'};
      color: white;
      padding: 15px 20px;
      border-radius: 4px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      z-index: 9999;
      animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(notif);

    setTimeout(() => {
      notif.style.animation = 'slideOut 0.3s ease';
      setTimeout(() => notif.remove(), 300);
    }, 3000);
  }

  // Estilos das animações
  const style = document.createElement('style');
  style.textContent = `
    @keyframes slideIn {
      from { transform: translateX(400px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
      from { transform: translateX(0); opacity: 1; }
      to { transform: translateX(400px); opacity: 0; }
    }

    .modal-importar {
      display: flex;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      align-items: center;
      justify-content: center;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .modal-importar-content {
      background-color: #fefefe;
      padding: 20px;
      border: 1px solid #888;
      border-radius: 8px;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .modal-importar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #f0f0f0;
      padding-bottom: 15px;
    }

    .modal-importar-header h3 {
      margin: 0;
      font-size: 18px;
      color: #333;
    }

    .modal-importar-close {
      background: none;
      border: none;
      font-size: 28px;
      cursor: pointer;
      color: #aaa;
      transition: color 0.3s;
    }

    .modal-importar-close:hover {
      color: #000;
    }

    .modal-importar-body {
      margin-bottom: 20px;
    }

    .modal-importar-body p {
      margin: 0 0 15px 0;
      color: #555;
      font-size: 14px;
    }

    .btn-selecionar-arquivo {
      width: 100%;
      padding: 10px 15px;
      background-color: #2196F3;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      transition: background-color 0.3s;
    }

    .btn-selecionar-arquivo:hover {
      background-color: #0b7dda;
    }

    #nomeArquivoSelecionado {
      color: #4CAF50;
      font-size: 13px;
      font-weight: 500;
    }

    .modal-importar-footer {
      display: flex;
      gap: 10px;
      justify-content: flex-end;
    }

    .btn-cancelar-modal,
    .btn-importar-modal {
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.3s;
    }

    .btn-cancelar-modal {
      background-color: #f0f0f0;
      color: #333;
    }

    .btn-cancelar-modal:hover {
      background-color: #e0e0e0;
    }

    .btn-importar-modal {
      background-color: #4CAF50;
      color: white;
    }

    .btn-importar-modal:hover:not(:disabled) {
      background-color: #45a049;
    }

    .btn-importar-modal:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }
  `;
  document.head.appendChild(style);
</script>


</aside>
<script src="{{ asset('js/pagina de biblioteca/menu.js') }}"></script>
<script src="{{ asset('js/pagina de biblioteca/view-mode.js') }}"></script>
