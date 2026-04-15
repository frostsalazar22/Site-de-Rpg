{{-- Popup de informações do Avatar --}}
@php
    $user = session('user');
    $userName = $user['name'] ?? 'Usuário';
    $userNickname = $user['nickname'] ?? $userName;
    $userAvatar = $user['avatar'] ?? 'https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg';
@endphp

<div class="player-info" id="playerInfo" role="dialog" aria-hidden="true" aria-labelledby="playerName">

    {{-- O HEADER AGORA É O HANDLER --}}
    <div class="info-header" id="dragHandle">
      <img src="{{ $userAvatar }}" alt="{{ $userName }}">
      <div>
        <h3 id="playerName">{{ $userName }}</h3>
        <p><span class="online-dot" aria-hidden="true"></span> Online • Jogador</p>
      </div>

      <button class="close-info" id="closeInfo" aria-label="Fechar">✖</button>
    </div>

    <div class="info-body">
      <p><strong>Personagem:</strong> Aragorn - Guerreiro Nível 5</p>

      <div class="stats-summary">
        <div class="stat hp"><strong>HP</strong><span>85/100</span></div>
        <div class="stat ca"><strong>CA</strong><span>18</span></div>
        <div class="stat nivel"><strong>Nível</strong><span>5</span></div>
      </div>

      <div class="attributes">
        <div><strong>STR</strong><span>16 (+3)</span></div>
        <div><strong>DEX</strong><span>13 (+1)</span></div>
        <div><strong>CON</strong><span>14 (+2)</span></div>
        <div><strong>INT</strong><span>12 (+1)</span></div>
        <div><strong>WIS</strong><span>15 (+2)</span></div>
        <div><strong>CHA</strong><span>10 (0)</span></div>
      </div>

      <div class="info-actions">
        <a href="{{ route('simulador.ficha') }}" class="perfil-btn" id="openFicha">👤 Ficha</a>

        @if(Route::has('logout'))
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
          @csrf
        </form>
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @else
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @endif
      </div>
    </div>
</div>

{{-- CSS mínimo --}}
<style>
    .player-info { display:none; }
    .player-info.active { display:block; }

    /* Indica que o header é arrastável */
    #dragHandle {
        cursor: grab;
        user-select: none;
    }

    #dragHandle:active {
        cursor: grabbing;
    }
</style>

{{-- JS --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const card = document.getElementById("playerInfo");
    const handle = document.getElementById("dragHandle");

    let isDragging = false;
    let offsetX = 0;
    let offsetY = 0;

    const startDrag = (e) => {
        isDragging = true;
        const rect = card.getBoundingClientRect();

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        offsetX = clientX - rect.left;
        offsetY = clientY - rect.top;
    };

    const duringDrag = (e) => {
        if (!isDragging) return;

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        let newX = clientX - offsetX;
        let newY = clientY - offsetY;

        const maxX = window.innerWidth - card.offsetWidth;
        const maxY = window.innerHeight - card.offsetHeight;

        card.style.left = Math.max(0, Math.min(newX, maxX)) + "px";
        card.style.top = Math.max(0, Math.min(newY, maxY)) + "px";
        card.style.position = "fixed";
        card.style.bottom = "auto";
    };

    const stopDrag = () => {
        isDragging = false;
    };

    handle.addEventListener("mousedown", startDrag);
    window.addEventListener("mousemove", duringDrag);
    window.addEventListener("mouseup", stopDrag);

    handle.addEventListener("touchstart", startDrag);
    window.addEventListener("touchmove", duringDrag, { passive: false });
    window.addEventListener("touchend", stopDrag);
});
</script>
