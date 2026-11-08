<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ data_get(session('user'), 'dark_mode', false) ? 'dark' : 'light' }}" data-dark-mode="{{ data_get(session('user'), 'dark_mode', false) ? 'true' : 'false' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Ficha pessoal — {{ $sheet['name'] ?? 'Escolha seu personagem' }}</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-iniciativa/' . (data_get(session('user'), 'dark_mode', false) ? 'ficha_pessoal_escuro.css' : 'ficha_pessoal_claro.css')) }}?v=20261023-ficha-2">
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-iniciativa/ficha_pessoal_sessao.css') }}?v=20261023-ficha-2">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    window.PERSONAL_SHEET = @json($sheet);
    window.PERSONAL_ROUTES = {
      data: @json(route('arena.sheet.data', ['room' => $board->public_id], false)),
      command: @json(route('arena.sheet.command', ['room' => $board->public_id], false))
    };
  </script>
  <script defer src="{{ asset('js/pagina de simulador/painel-iniciativa/ficha_pessoal.js') }}?v=20261023-ficha-2"></script>
  <script defer src="{{ asset('js/thema/thema.js') }}"></script>
</head>
<body class="ficha-pessoal-standalone">
<main id="content-ficha-pessoal">
  <div class="ficha-pessoal-page">
    <aside class="ficha-topbar" aria-label="Controles da ficha">
      <div class="ficha-topbar-title"><i class="fas fa-id-card"></i>
        <div class="ficha-topbar-heading"><span>Ficha pessoal da sessão</span>
          <small>{{ session('user.name') }} · {{ $board->name }} · <span data-character-name>{{ $sheet['name'] ?? 'Nenhum personagem selecionado' }}</span></small>
        </div>
      </div>
      <div class="ficha-topbar-actions">
        <button class="ficha-close-btn theme-toggle" id="themeToggle" type="button" aria-label="Trocar tema" aria-pressed="false"><span class="theme-toggle-icon" aria-hidden="true">☾</span><span class="theme-toggle-copy">Tema escuro</span></button>
        <a class="ficha-close-btn" href="{{ route('arena.index', ['sessionCode' => $board->session_code], false) }}">← Voltar para a Arena</a>
      </div>
    </aside>
    <div class="ficha-main">
    <p id="sheet-status" role="status" aria-live="polite" @if($sheet) hidden @endif>{{ $sheet ? '' : 'Escolha um personagem ao entrar na sessão ou aguarde o mestre atribuir um personagem à sua conta.' }}</p>
    <div id="sheet-empty" @if($sheet) hidden @endif class="sheet-empty">
      <h2>Nenhum personagem disponível</h2>
      <p>Esta página pertence à sua conta e à sala atual. Ela será preenchida após a escolha ou atribuição do seu personagem.</p>
      <a class="ficha-close-btn" href="{{ route('session.select', ['room' => $board->public_id], false) }}">Escolher personagem</a>
    </div>
    <div id="sheet-layout" @if(!$sheet) hidden @endif class="scale-wrapper">
      <div class="scale-content"><div class="layout">
        <aside class="panel left">
          <div class="title">Identidade</div>
          <div class="avatar"><img id="character-avatar" alt="Retrato do personagem" src="{{ $sheet['image'] ?? '/images/player1.jpg' }}"></div>
          <div class="id-table">
            <div><strong>Jogador</strong><span>{{ session('user.name') }}</span></div>
            @foreach(['name' => 'Personagem', 'race' => 'Raça', 'class' => 'Classe', 'level' => 'Nível'] as $key => $label)
              <div><strong>{{ $label }}</strong><span data-field="{{ $key }}">{{ $sheet[$key] ?? '—' }}</span></div>
            @endforeach
            <div><strong>XP</strong><span data-source="experiencia">{{ $sheet['source']['experiencia'] ?? '—' }}</span></div>
            <div><strong>Tendência</strong><span data-source="alinhamento">{{ $sheet['source']['alinhamento'] ?? '—' }}</span></div>
            <div><strong>Origem</strong><span data-source="origem_cultural">{{ $sheet['source']['origem_cultural'] ?? '—' }}</span></div>
          </div>
          <div class="title" style="margin-top:12px">Atributos</div>
          <div class="attr-grid" id="attributes-grid"></div>
        </aside>
        <section class="panel center">
          <div class="tabs" role="tablist" aria-label="Seções da ficha">
            @foreach(['combate' => 'Combate', 'pericias' => 'Habilidades', 'magias' => 'Magias', 'inventario' => 'Inventário', 'origem' => 'Ficha completa'] as $tab => $label)
              <button type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" class="tab {{ $loop->first ? 'active' : '' }}" data-tab="tab-{{ $tab }}">{{ $label }}</button>
            @endforeach
          </div>
          <section class="tab-panel" id="tab-combate">
            <div class="title">Gráfico de atributos</div>
            <div class="chart-wrapper"><canvas id="radarChart" role="img" aria-label="Gráfico de atributos do personagem"></canvas></div>
            <div class="combat-grid" id="combat-stats"></div>
            <form id="hp-form" class="sheet-controls">
              <label for="hp-current">HP atual</label><input id="hp-current" type="number" min="0" step="1">
              <button type="submit">Atualizar HP</button>
            </form>
            <p class="sheet-help">Quando o personagem está no mapa sob seu controle, o HP também é atualizado no totem.</p>
            <div class="title">Ações e combate</div><div id="combat-fields" class="imported-fields"></div>
          </section>
          <section class="tab-panel" id="tab-pericias" hidden>
            <div class="title">Habilidades, perícias e características</div>
            <div id="abilities-fields" class="imported-fields"></div>
          </section>
          <section class="tab-panel" id="tab-magias" hidden>
            <div class="title">Espaços de magia</div><div class="spell-slots" id="spell-slots"></div>
            <button type="button" id="reset-slots">Restaurar espaços de magia</button>
            <div class="title" style="margin-top:16px">Magias da ficha</div><div class="spell-list" id="spell-list"></div>
          </section>
          <section class="tab-panel" id="tab-inventario" hidden>
            <div class="panel-title">INVENTÁRIO DE <span data-character-name>{{ $sheet['name'] ?? '' }}</span></div>
            <div class="inventory-context"><span>{{ session('user.name') }}</span><span>{{ $board->name }}</span></div>
            <div class="equipped-section"><h3 class="section-title">EQUIPADOS</h3><div class="equipped-grid" id="equipped-items"></div></div>
            <div class="inventory-section"><h3 class="section-title">MOCHILA</h3><div class="grid" id="backpack-items"></div></div>
            <div class="title" style="margin-top:16px">Economia e carga</div><div id="economy-fields" class="imported-fields"></div>
            <div class="title" style="margin-top:16px">Uso de itens nesta sessão</div><ul id="item-log"></ul>
          </section>
          <section class="tab-panel" id="tab-origem" hidden>
            <div class="title">Todas as informações importadas</div>
            <p class="sheet-help">Dados da ficha escolhida. As alterações feitas nesta sessão ficam nesta sala, sem modificar o cadastro da Biblioteca.</p>
            <div id="source-fields" class="imported-fields"></div>
          </section>
        </section>
        <aside class="panel right">
          <section id="item-details-section" hidden>
            <div class="title">Item selecionado</div><h3 id="item-name"></h3><p id="item-description" class="sheet-text"></p><div id="item-extra" class="imported-fields"></div>
            <div class="action-buttons">
              <button type="button" id="equip-btn">Equipar</button><button type="button" id="store-btn">Guardar na mochila</button><button type="button" id="consume-btn">Consumir uma unidade</button>
            </div>
          </section>
          <form id="notes-form">
            <div class="title">Traços e características</div><textarea id="personal-traits" maxlength="10000" aria-label="Traços e características"></textarea>
            <div class="title" style="margin-top:12px">Anotações desta sessão</div><textarea id="personal-notes" maxlength="10000" aria-label="Anotações desta sessão"></textarea>
            <button type="submit">Salvar anotações</button>
          </form>
          <p class="sheet-help">Inventário e anotações são separados por conta, personagem e sala.</p>
        </aside>
      </div></div>
    </div>
    </div>
  </div>
</main>
</body>
</html>
