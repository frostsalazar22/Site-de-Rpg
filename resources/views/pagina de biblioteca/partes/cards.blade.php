<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/cards_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/card_lista.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/card_compacto.css') }}">

<section id="cards" class="cards grid">

    {{-- CRIATURAS --}}
    @forelse($criaturas as $criatura)
        <a href="{{ route('biblioteca.show', ['criatura', $criatura->id]) }}" class="card">
            <img src="{{ $criatura->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $criatura->nome }}">
            <div class="info">
                <h3>{{ $criatura->nome }}</h3>
                <div class="meta">
                    <span class="tag">Criatura</span>
                    <span class="tag">{{ $criatura->classe_desafio ?? 'CR ?' }}</span>
                    <span class="tag {{ $criatura->categoria_perigo === 'Hostil' ? 'danger' : '' }}">{{ $criatura->categoria_perigo ?? 'Neutro' }}</span>
                </div>
                <p class="desc">{{ Str::limit($criatura->aparencia ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma criatura registrada</p>
    @endforelse

    {{-- PERSONAGENS --}}
    @forelse($personagens as $personagem)
        <a href="{{ route('biblioteca.show', ['personagem', $personagem->id]) }}" class="card">
            <img src="{{ $personagem->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $personagem->nome }}">
            <div class="info">
                <h3>{{ $personagem->nome }}</h3>
                <div class="meta">
                    <span class="tag">Personagem</span>
                    <span class="tag">{{ $personagem->classe ?? 'Classe ?' }}</span>
                    <span class="tag">{{ $personagem->raca ?? 'Raça ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($personagem->aparencia ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhum personagem registrado</p>
    @endforelse

    {{-- EQUIPAMENTOS --}}
    @forelse($equipamentos as $equipamento)
        <a href="{{ route('biblioteca.show', ['equipamento', $equipamento->id]) }}" class="card">
            <img src="{{ $equipamento->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $equipamento->nome }}">
            <div class="info">
                <h3>{{ $equipamento->nome }}</h3>
                <div class="meta">
                    <span class="tag">Equipamento</span>
                    <span class="tag">{{ $equipamento->categoria ?? 'Categoria ?' }}</span>
                    <span class="tag">{{ $equipamento->raridade ?? 'Comum' }}</span>
                </div>
                <p class="desc">{{ Str::limit($equipamento->historia ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhum equipamento registrado</p>
    @endforelse

    {{-- MAGIAS --}}
    @forelse($magias as $magia)
        <a href="{{ route('biblioteca.show', ['magia', $magia->id]) }}" class="card">
            <img src="{{ $magia->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $magia->nome }}">
            <div class="info">
                <h3>{{ $magia->nome }}</h3>
                <div class="meta">
                    <span class="tag">Magia</span>
                    <span class="tag">{{ $magia->escola ?? 'Escola ?' }}</span>
                    <span class="tag">{{ $magia->nivel ?? 'Nível ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($magia->efeito_principal ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma magia registrada</p>
    @endforelse

    {{-- HABILIDADES --}}
    @forelse($habilidades as $habilidade)
        <a href="{{ route('biblioteca.show', ['habilidade', $habilidade->id]) }}" class="card">
            <img src="{{ $habilidade->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $habilidade->nome }}">
            <div class="info">
                <h3>{{ $habilidade->nome }}</h3>
                <div class="meta">
                    <span class="tag">Habilidade</span>
                    <span class="tag">{{ $habilidade->tipo ?? 'Tipo ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($habilidade->descricao ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma habilidade registrada</p>
    @endforelse

    {{-- CENÁRIOS --}}
    @forelse($cenarios as $cenario)
        <a href="{{ route('biblioteca.show', ['cenario', $cenario->id]) }}" class="card">
            <img src="{{ $cenario->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $cenario->nome }}">
            <div class="info">
                <h3>{{ $cenario->nome }}</h3>
                <div class="meta">
                    <span class="tag">Cenário</span>
                    <span class="tag">{{ $cenario->tipo ?? 'Tipo ?' }}</span>
                    <span class="tag">{{ $cenario->periodo_temporal ?? 'Era ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($cenario->descricao_fisica ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhum cenário registrado</p>
    @endforelse

</section>

<script src="{{ asset('js/pagina de biblioteca/view-mode.js') }}"></script>
