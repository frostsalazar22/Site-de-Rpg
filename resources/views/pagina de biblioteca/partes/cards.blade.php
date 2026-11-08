<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/' . (data_get(session('user'), 'dark_mode', false) ? 'cards_base_escuro.css' : 'cards_base_claro.css')) }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/' . (data_get(session('user'), 'dark_mode', false) ? 'card_lista_escuro.css' : 'card_lista_claro.css')) }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/' . (data_get(session('user'), 'dark_mode', false) ? 'card_compacto_escuro.css' : 'card_compacto_claro.css')) }}">

<section id="cards" class="cards grid">

    {{-- CRIATURAS --}}
    @forelse($criaturas as $criatura)
        <a href="{{ route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]) }}" class="card" data-entity="criatura">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($criatura->imagem_valor) {
                    $imagemSrc = $criatura->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $criatura->imagem_valor) 
                        : $criatura->imagem_valor;
                }
            @endphp
            <div class="card-visual">
                <img class="card-image" src="{{ $imagemSrc }}" alt="{{ $criatura->nome }}" loading="lazy">
                <span class="card-shade" aria-hidden="true"></span>
                <span class="card-frame" aria-hidden="true"></span>
            </div>
            <div class="info">
                <h3>{{ $criatura->nome }}</h3>
                <img class="category-icon" src="{{ asset('imagens/criaturas.png') }}" alt="Categoria: Criaturas">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'personagem', 'id' => $personagem->id]) }}" class="card" data-entity="personagem">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($personagem->imagem_valor) {
                    $imagemSrc = $personagem->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $personagem->imagem_valor) 
                        : $personagem->imagem_valor;
                }
            @endphp
            <div class="card-visual">
                <img class="card-image" src="{{ $imagemSrc }}" alt="{{ $personagem->nome }}" loading="lazy">
                <span class="card-shade" aria-hidden="true"></span>
                <span class="card-frame" aria-hidden="true"></span>
            </div>
            <div class="info">
                <h3>{{ $personagem->nome }}</h3>
                <img class="category-icon" src="{{ asset('imagens/personagens.png') }}" alt="Categoria: Personagens">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'equipamento', 'id' => $equipamento->id]) }}" class="card" data-entity="equipamento">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($equipamento->imagem_valor) {
                    $imagemSrc = $equipamento->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $equipamento->imagem_valor) 
                        : $equipamento->imagem_valor;
                }
            @endphp
            <div class="card-visual">
                <img class="card-image" src="{{ $imagemSrc }}" alt="{{ $equipamento->nome }}" loading="lazy">
                <span class="card-shade" aria-hidden="true"></span>
                <span class="card-frame" aria-hidden="true"></span>
            </div>
            <div class="info">
                <h3>{{ $equipamento->nome }}</h3>
                <img class="category-icon" src="{{ asset('imagens/equipamentos.png') }}" alt="Categoria: Equipamentos">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'magia', 'id' => $magia->id]) }}" class="card" data-entity="magia">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($magia->imagem_valor) {
                    $imagemSrc = $magia->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $magia->imagem_valor) 
                        : $magia->imagem_valor;
                }
            @endphp
            <div class="card-visual">
                <img class="card-image" src="{{ $imagemSrc }}" alt="{{ $magia->nome }}" loading="lazy">
                <span class="card-shade" aria-hidden="true"></span>
                <span class="card-frame" aria-hidden="true"></span>
            </div>
            <div class="info">
                <h3>{{ $magia->nome }}</h3>
                <img class="category-icon" src="{{ asset('imagens/magias.png') }}" alt="Categoria: Magias">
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
        <a href="{{ route('biblioteca.show', ['tipo' => 'habilidade', 'id' => $habilidade->id]) }}" class="card" data-entity="habilidade">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($habilidade->imagem_valor) {
                    $imagemSrc = $habilidade->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $habilidade->imagem_valor) 
                        : $habilidade->imagem_valor;
                }
            @endphp
            <div class="card-visual">
                <img class="card-image" src="{{ $imagemSrc }}" alt="{{ $habilidade->nome }}" loading="lazy">
                <span class="card-shade" aria-hidden="true"></span>
                <span class="card-frame" aria-hidden="true"></span>
            </div>
            <div class="info">
                <h3>{{ $habilidade->nome }}</h3>
                <img class="category-icon" src="{{ asset('imagens/habilidades.png') }}" alt="Categoria: Habilidades">
                <div class="meta">
                    <span class="tag">Habilidade</span>
                    <span class="tag">{{ $habilidade->tipo ?? 'Tipo ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($habilidade->origem ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma habilidade registrada</p>
    @endforelse

    {{-- CENÁRIOS --}}
    @forelse($cenarios as $cenario)
        <a href="{{ route('biblioteca.show', ['tipo' => 'cenario', 'id' => $cenario->id]) }}" class="card" data-entity="cenario">
            @php
                $imagemSrc = 'https://via.placeholder.com/200?text=Sem+Imagem';
                if ($cenario->imagem_valor) {
                    $imagemSrc = $cenario->imagem_tipo === 'arquivo' 
                        ? asset('storage/' . $cenario->imagem_valor) 
                        : $cenario->imagem_valor;
                }
            @endphp
            <div class="card-visual">
                <img class="card-image" src="{{ $imagemSrc }}" alt="{{ $cenario->nome }}" loading="lazy">
                <span class="card-shade" aria-hidden="true"></span>
                <span class="card-frame" aria-hidden="true"></span>
            </div>
            <div class="info">
                <h3>{{ $cenario->nome }}</h3>
                <img class="category-icon" src="{{ asset('imagens/cenarios.png') }}" alt="Categoria: Cenários">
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

