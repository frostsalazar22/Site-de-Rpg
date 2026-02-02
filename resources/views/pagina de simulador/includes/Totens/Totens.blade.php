@foreach ($totems ?? [] as $t)
    <div
        class="token {{ $t['type'] }}"
        data-id="{{ $t['id'] }}"
        data-name="{{ $t['name'] }}"
        data-draggable="{{ isset($t['movable']) && !$t['movable'] ? '0' : '1' }}"
        role="button"
        aria-label="{{ $t['name'] }}"
        data-x="{{ $t['x'] }}"
        data-y="{{ $t['y'] }}"
        style="
            top: calc(({{ $t['y'] }} - 0.5) * var(--cell-size));
            left: calc(({{ $t['x'] }} - 0.5) * var(--cell-size));
            border-color: {{ $t['border'] }};
        "
    >
        <img
            src="{{ asset('images/' . $t['image']) }}"
            alt="{{ $t['name'] }}"
            draggable="false"
        >
    </div>
@endforeach
