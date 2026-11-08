<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ data_get(session('user'), 'dark_mode', false) ? 'dark' : 'light' }}" data-dark-mode="{{ data_get(session('user'), 'dark_mode', false) ? 'true' : 'false' }}" data-authenticated="{{ session('user') ? 'true' : 'false' }}">
<head>
  <base href="{{ url('/') }}/" />
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Simulador de RPG</title>

  <link rel="icon" href="{{ asset('images/favicon.png') }}" />
  <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <link rel="stylesheet" href="{{ asset('css/theme-toggle/' . (data_get(session('user'), 'dark_mode', false) ? '_escuro.css' : '_claro.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/base_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}?v=20261021-2" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-mapa/mapa_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}?v=20261021-3" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/painel-direito_abas_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-iniciativa/painel-esquerdo_abas_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/painel_direito_aba_chat_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/painel_direito_aba_config_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/painel_direito_aba_fichas_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/painel_direito_aba_mapas_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}?v=20261021-2" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/modal_selecao_mapa_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-interacao/painel_direito_aba_musica_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-iniciativa/painel_esquerdo_aba_iniciativa_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-iniciativa/painel_esquerdo_aba_inimigos_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-iniciativa/painel_esquerdo_aba_personagens_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-mapa/Card informativo basico_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/pagina de simulador/painel-mapa/LInha do tempo_' . (data_get(session('user'), 'dark_mode', false) ? 'escuro' : 'claro') . '.css') }}" />

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <script>
    window.ARENA_SERVER_ROLE = @json($role);
    window.ARENA_CONTEXT = @json($arenaContext);
    window.ARENA_ROUTES = {
      session: @json(route('session.select')),
      board: @json(route('arena.board', [], false)),
      presenceHeartbeat: @json(route('presence.heartbeat', [], false)),
      presenceLeave: @json(route('presence.leave', [], false))
    };
  </script>
  <script src="{{ asset('js/pagina de simulador/config_sessao.js') }}"></script>
  <div class="arena-container" id="arena-root">
    <div id="left-shell">
      @include('pagina de simulador.painel-iniciativa.painel-esquerdo-abas')
    </div>
    <div id="map-shell">
      @include('pagina de simulador.painel-mapa.mapa-central')
    </div>
    <div id="right-shell">
      @include('pagina de simulador.painel-interacao.painel-direito-abas')
    </div>
  </div>

  @include('pagina de simulador.painel-interacao.modal-selecao-mapa')
  @include('pagina de simulador.painel-mapa.card-informativo-basico')

  <noscript>Ative o JavaScript no navegador para usar a Arena RPG.</noscript>

  <script src="{{ asset('js/pagina de simulador/painel-interacao/arena_reference_database.js') }}"></script>
  <script src="{{ asset('js/pagina de simulador/painel-mapa/arena_state.js') }}?v=20261016-1"></script>
  <script src="{{ asset('js/pagina de simulador/painel-mapa/LInha do tempo.js') }}"></script>
  <script src="{{ asset('js/pagina de simulador/painel-mapa/Card informativo basico.js') }}"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/main.js') }}?v=20261015-2"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/aba_chat.js') }}"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/aba_config.js') }}?v=20261015-2"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/aba_fichas.js') }}?v=20261015-2"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/aba_mapas.js') }}?v=20261023-2"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/modal_selecao_mapa.js') }}"></script>
  <script src="{{ asset('js/pagina de simulador/painel-interacao/aba_musicas.js') }}"></script>
  <script src="{{ asset('js/pagina de simulador/arena_network.js') }}?v=20261023-2"></script>
  <script src="{{ asset('js/thema/thema.js') }}"></script>
</body>
</html>
