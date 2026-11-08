<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>RPG - Selecao de Personagem e Sessao</title>

<link rel="icon" href="{{ asset('images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de simulador/menu de seleçao/menu de seleçao_escuro.css') }}?v=20261023-2">
</head>
<body>

<div class="rpg-widget">
  @if(session('arena_error'))
    <p role="alert" style="color:#ef4444;padding:12px">{{ session('arena_error') }}</p>
  @endif
  <!-- TELA 1: Escolher Perfil -->
  <div id="screen-role" class="screen active">
    <div class="header">
      <h1>Bem-vindo ao RPG</h1>
      <p>Escolha seu perfil para começar a aventura</p>
    </div>
    <div class="card-grid">
      <div class="role-card" onclick="selectRole('player')">
        <div class="role-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <h3>Jogador</h3>
        <p>Entre em uma sessao e escolha seu personagem</p>
      </div>
      <div class="role-card" onclick="selectRole('master')">
        <div class="role-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        </div>
        <h3>Mestre</h3>
        <p>Crie e gerencie uma nova sessao de RPG</p>
      </div>
    </div>
    <button class="btn btn-primary" id="btn-continue-role" onclick="goToRoleFlow()" disabled>
      Continuar
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </button>
  </div>

  <!-- TELA 2A: Mestre - Criar Sessao -->
  <div id="screen-master" class="screen">
    <button class="back-btn" onclick="goBack('screen-role')">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      Voltar
    </button>
    <div class="header" style="margin-bottom: 20px;">
      <h1>Criar sessao</h1>
      <p>Configure sua mesa como mestre</p>
    </div>
    <div class="input-group">
      <label>Nome da sessao</label>
      <input type="text" class="input-field" id="session-name" maxlength="100" placeholder="Ex: A Masmorra Perdida" oninput="validateMasterForm()">
    </div>
    <div class="input-group">
      <label>Modo de jogo</label>
      <div class="mode-toggle">
        <div class="mode-option" id="mode-alone" onclick="selectMode('alone')">
          <div>Alone</div>
          <div class="mode-sub">Sozinho</div>
        </div>
        <div class="mode-option" id="mode-code" onclick="selectMode('code')">
          <div>Codigo</div>
          <div class="mode-sub">Convidar jogadores</div>
        </div>
      </div>
    </div>
    <button class="btn btn-primary" id="btn-create-session" onclick="createSession()" disabled>
      Criar sessao
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </button>
  </div>

  <!-- TELA 2B: Mestre - Sessao Criada -->
  <div id="screen-master-done" class="screen">
    <div class="header" style="margin-bottom: 20px;">
      <h1>Sessao criada</h1>
      <p>Sua mesa esta pronta</p>
    </div>
    <div class="info-box">
      <div class="info-row">
        <span class="info-label">Sessao</span>
        <span class="info-value" id="created-session-name">-</span>
      </div>
      <div class="info-row">
        <span class="info-label">Numero</span>
        <span class="info-value" id="created-session-number">-</span>
      </div>
      <div class="info-row">
        <span class="info-label">Modo</span>
        <span class="info-value" id="created-session-mode">-</span>
      </div>
    </div>
    <div id="code-box" style="display: none;">
      <div class="code-display">
        <div class="code" id="session-code">A7B9X2</div>
        <div class="hint">Compartilhe este codigo com seus jogadores</div>
      </div>
      <button class="btn btn-secondary" onclick="copyCode()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
        Copiar codigo
      </button>
    </div>
    <div style="margin-top: 12px;">
      <button class="btn btn-primary" onclick="enterSession()">
        Entrar na sessao
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </button>
    </div>
  </div>

  <!-- TELA 3A: Jogador - Entrar em Sessao -->
  <div id="screen-player" class="screen">
    <button class="back-btn" onclick="goBack('screen-role')">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      Voltar
    </button>
    <div class="header" style="margin-bottom: 16px;">
      <h1>Entrar em sessao</h1>
      <p>Escolha a mesa e informe o código fornecido pelo mestre</p>
    </div>
    <div class="session-list" id="session-list"></div>
    <div class="divider">ou</div>
    <div class="input-group">
      <label>Código de acesso da sessão</label>
      <input type="text" class="input-field" id="session-code-input" placeholder="Digite o codigo" maxlength="50" style="text-transform: uppercase; letter-spacing: 2px;">
    </div>
    <button class="btn btn-primary" id="btn-join-session" onclick="joinByCode()" disabled>
      Entrar com codigo
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </button>
  </div>

  <!-- TELA 3B: Jogador - Escolher Personagem -->
  <div id="screen-character" class="screen">
    <button class="back-btn" onclick="goBack('screen-player')">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      Voltar
    </button>
    <div class="header" style="margin-bottom: 16px;">
      <h1>Escolher personagem</h1>
      <p>Selecione sua ficha para a sessao <span id="current-session-name" style="font-weight: 500;"></span></p>
    </div>
    <div class="char-grid" id="char-grid"></div>
    <button class="btn btn-primary" id="btn-select-char" onclick="selectCharacter()" disabled>
      Confirmar personagem
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
    </button>
    <p id="characters-empty" hidden style="padding:12px">Nenhum personagem livre ou atribuído à sua conta nesta sala. Peça ao mestre para adicionar um personagem jogável ao mapa. A lista é atualizada automaticamente.</p>
    <button type="button" class="btn btn-secondary" onclick="enterWithoutCharacter()">Entrar sem personagem e aguardar o mestre</button>
  </div>

  <!-- TELA 4: Sucesso -->
  <div id="screen-success" class="screen">
    <div class="success-screen">
      <div class="success-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <h2 id="success-title">Entrou na sessao</h2>
      <p id="success-message">Boa sorte em sua aventura</p>
      <div class="info-box" style="text-align: left;">
        <div class="info-row">
          <span class="info-label">Sessao</span>
          <span class="info-value" id="final-session">-</span>
        </div>
        <div class="info-row" id="final-char-row">
          <span class="info-label">Personagem</span>
          <span class="info-value" id="final-character">-</span>
        </div>
        <div class="info-row">
          <span class="info-label">Perfil</span>
          <span class="info-value" id="final-role">-</span>
        </div>
      </div>
      <button class="btn btn-primary" onclick="resetAll()">
        Nova entrada
      </button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>window.ARENA_RESUME = @json($resumeRoom ?? null); window.ARENA_ROUTES = { arena: @json(route('arena.index', [], false)), rooms: @json(route('presence.rooms', [], false)), create: @json(route('arena.rooms.create', [], false)), join: @json(route('arena.rooms.join', [], false)), characters: @json(route('arena.rooms.characters', [], false)), character: @json(route('arena.rooms.character', [], false)) };</script>
<script src="{{ asset('js/pagina de simulador/config_sessao.js') }}"></script>
<script src="{{ asset('js/pagina de simulador/menu de seleçao/menu de seleçao.js') }}?v=20261023-2"></script>

</body>
</html>
