<div class="panel-right" id="panel-right">
  <div id="panel-right-sections">
    @include('pagina de simulador.painel-interacao.aba-chat')
    @include('pagina de simulador.painel-interacao.aba-musica')
    @include('pagina de simulador.painel-interacao.aba-fichas')
    @include('pagina de simulador.painel-interacao.aba-mapas')
    @include('pagina de simulador.painel-interacao.aba-config')
  </div>
</div>

<aside class="sidebar-right">
  <button class="icon-btn" onclick="togglePanel('chat', 'right', event)" title="Chat"><i class="fas fa-comments"></i><span class="tooltip">Chat</span></button>
  <button class="icon-btn" onclick="togglePanel('musica', 'right', event)" title="Música"><i class="fas fa-music"></i><span class="tooltip">Música</span></button>
  <button class="icon-btn" onclick="togglePanel('fichas', 'right', event)" title="Fichas"><i class="fas fa-book-open"></i><span class="tooltip">Fichas</span></button>
  <button class="icon-btn" onclick="togglePanel('mapas', 'right', event)" title="Mapas"><i class="fas fa-map"></i><span class="tooltip">Mapas</span></button>
  <button class="icon-btn" onclick="togglePanel('config', 'right', event)" title="Configurações"><i class="fas fa-cog"></i><span class="tooltip">Configurações</span></button>
  <button class="icon-btn theme-toggle-btn" type="button" title="Trocar tema" aria-label="Trocar tema">
    <span class="theme-icon" aria-hidden="true">☾</span>
    <span class="tooltip">Trocar tema</span>
  </button>
</aside>
