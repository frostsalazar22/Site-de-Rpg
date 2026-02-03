<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/cards_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/card_lista.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/card_compacto.css') }}">

<section id="cards" class="cards grid">

    {{-- CRIATURAS --}}
    @forelse($criaturas as $criatura)
        <a href="{{ route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]) }}" class="card">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($criatura->imagem_valor) {
                    $imagemSrc = $criatura->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $criatura->imagem_valor) 
                        : $criatura->imagem_valor;
                }
            @endphp
            <img src="{{ $imagemSrc }}" alt="{{ $criatura->nome }}">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'personagem', 'id' => $personagem->id]) }}" class="card">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($personagem->imagem_valor) {
                    $imagemSrc = $personagem->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $personagem->imagem_valor) 
                        : $personagem->imagem_valor;
                }
            @endphp
            <img src="{{ $imagemSrc }}" alt="{{ $personagem->nome }}">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'equipamento', 'id' => $equipamento->id]) }}" class="card">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($equipamento->imagem_valor) {
                    $imagemSrc = $equipamento->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $equipamento->imagem_valor) 
                        : $equipamento->imagem_valor;
                }
            @endphp
            <img src="{{ $imagemSrc }}" alt="{{ $equipamento->nome }}">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'magia', 'id' => $magia->id]) }}" class="card">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($magia->imagem_valor) {
                    $imagemSrc = $magia->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $magia->imagem_valor) 
                        : $magia->imagem_valor;
                }
            @endphp
            <img src="{{ $imagemSrc }}" alt="{{ $magia->nome }}">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'habilidade', 'id' => $habilidade->id]) }}" class="card">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($habilidade->imagem_valor) {
                    $imagemSrc = $habilidade->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $habilidade->imagem_valor) 
                        : $habilidade->imagem_valor;
                }
            @endphp
            <img src="{{ $imagemSrc }}" alt="{{ $habilidade->nome }}">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'cenario', 'id' => $cenario->id]) }}" class="card">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($cenario->imagem_valor) {
                    $imagemSrc = $cenario->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $cenario->imagem_valor) 
                        : $cenario->imagem_valor;
                }
            @endphp
            <img src="{{ $imagemSrc }}" alt="{{ $cenario->nome }}">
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
