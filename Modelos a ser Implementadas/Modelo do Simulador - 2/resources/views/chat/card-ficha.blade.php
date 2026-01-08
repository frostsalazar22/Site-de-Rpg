@props([
    'id',
    'nivel',
    'elemento',
    'nome',
    'tipo',
    'imagem',
    'lore'
])

<a class="chat-card" href="{{ url('/ficha/'.$id) }}" target="_blank">

    <!-- Topo -->
    <div class="chat-card__top">
        <div class="level">Nv {{ $nivel }}</div>
        <div class="element">{{ $elemento }}</div>
    </div>

    <!-- Header -->
    <div class="chat-card__header">
        <h1 class="name">{{ $nome }}</h1>
        <span class="type">{{ $tipo }}</span>
    </div>

    <!-- Arte -->
    <figure class="chat-card__art">
        <img src="{{ $imagem }}"
             alt="Arte de {{ $nome }}"
             onerror="this.src='https://picsum.photos/600/400?random=1'">
    </figure>

    <!-- Lore -->
    <p class="lore">
        {{ $lore }}
    </p>

    <div class="shine" aria-hidden="true"></div>
</a>
