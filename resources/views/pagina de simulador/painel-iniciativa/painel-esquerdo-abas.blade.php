<aside class="sidebar-left">
  <div class="sidebar-logo" title="Simulador de RPG"><img alt="Simulador de RPG" src="{{ asset('images/favicon.png') }}" /></div>
  <button class="icon-btn" onclick="togglePanel('iniciativa', 'left', event)" title="Iniciativa"><i class="fas fa-bolt"></i><span class="tooltip">Iniciativa</span></button>
  <button class="icon-btn" onclick="togglePanel('inimigos-left', 'left', event)" title="Inimigos"><i class="fas fa-skull"></i><span class="tooltip">Inimigos</span></button>
  <div class="sidebar-divider"></div>
  <button class="icon-btn" onclick="togglePanel('personagens', 'left', event)" title="Personagens"><i class="fas fa-users"></i><span class="tooltip">Personagens</span></button>
  @if($role === 'player')
    <a aria-label="Abrir ficha pessoal" class="icon-btn profile-icon-btn" href="{{ route('arena.sheet', ['room' => $arenaContext['publicRoomId']], false) }}" title="{{ $arenaContext['characterName'] ?? 'Escolha seu personagem' }}">
      <span class="sidebar-profile-avatar"><img alt="Ficha pessoal" src="{{ $arenaContext['characterImage'] }}" /><span class="avatar-status"></span></span>
      <span class="tooltip">{{ $arenaContext['characterName'] ?? 'Ficha pessoal' }}</span>
    </a>
  @endif
</aside>
<div class="panel-left" id="panel-left">
  <div id="panel-left-sections">
    <section class="panel-section" id="content-iniciativa" style="display:none">
      @include('pagina de simulador.painel-iniciativa.aba-iniciativa')
    </section>
    <section class="panel-section" id="content-inimigos-left" style="display:none">
      @include('pagina de simulador.painel-iniciativa.aba-inimigos')
    </section>
    <section class="panel-section" id="content-personagens" style="display:none">
      @include('pagina de simulador.painel-iniciativa.aba-personagens')
    </section>
  </div>
</div>