<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($personagem->imagem_tipo === 'arquivo' && $personagem->imagem_valor)
        <img src="{{ asset('storage/' . $personagem->imagem_valor) }}" alt="{{ $personagem->nome }}">
      @elseif($personagem->imagem_tipo === 'url' && $personagem->imagem_valor)
        <img src="{{ $personagem->imagem_valor }}" alt="{{ $personagem->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $personagem->nome }}</h2>
    <p class="entity-subtitle">
      {{ $personagem->raca }} • {{ $personagem->classe }} • Nível {{ $personagem->nivel }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Alinhamento:</strong> {{ $personagem->alinhamento }}</div>
        <div><strong>Experiência:</strong> {{ $personagem->experiencia }}</div>
        <div><strong>Título:</strong> {{ $personagem->titulo_reputacao }}</div>
        <div><strong>Origem:</strong> {{ $personagem->origem_cultural }}</div>
      </li>

      <!-- CARACTERÍSTICAS FÍSICAS -->
      <li class="show-section">
        <h4>Características Físicas</h4>
        <p><strong>Aparência:</strong> {{ $personagem->aparencia }}</p>
        <p><strong>Idade:</strong> {{ $personagem->idade }} anos • <strong>Gênero:</strong> {{ $personagem->genero }}</p>
        <p><strong>Altura:</strong> {{ $personagem->altura }} • <strong>Peso:</strong> {{ $personagem->peso }}</p>
      </li>

      <!-- ATRIBUTOS -->
      <li class="show-section">
        <h4>Atributos Principais</h4>
        <div class="atributos-grid">
          <span>FOR {{ $personagem->forca }}</span>
          <span>DES {{ $personagem->destreza }}</span>
          <span>CON {{ $personagem->constituicao }}</span>
          <span>INT {{ $personagem->inteligencia }}</span>
          <span>SAB {{ $personagem->sabedoria }}</span>
          <span>CAR {{ $personagem->carisma }}</span>
        </div>
      </li>

      <!-- COMBATE -->
      <li class="show-section combat">
        <h4>Combate</h4>
        <p><strong>CA:</strong> {{ $personagem->classe_armadura }}</p>
        <p><strong>Pontos de Vida:</strong> {{ $personagem->pontos_vida }} / {{ $personagem->vida_maxima }}</p>
        <p><strong>Velocidade:</strong> {{ $personagem->velocidade }}</p>
        <p><strong>Iniciativa:</strong> {{ $personagem->iniciativa }}</p>
      </li>

      <!-- PROFICIÊNCIAS -->
      <li class="show-section">
        <h4>Proficiências e Habilidades</h4>
        <p><strong>Perícias:</strong> {{ $personagem->pericias }}</p>
        <p><strong>Resistências:</strong> {{ $personagem->resistencias }}</p>
        <p><strong>Imunidades:</strong> {{ $personagem->imunidades }}</p>
        <p><strong>Línguas:</strong> {{ $personagem->linguas }}</p>
      </li>

      <!-- HABILIDADES E TALENTOS -->
      <li class="show-section">
        <h4>Habilidades de Classe</h4>
        <p class="text-block">{{ $personagem->habilidades_classe }}</p>

        <h5>Talentos</h5>
        <p class="text-block">{{ $personagem->talentos }}</p>
      </li>

      <!-- MAGIA -->
      @if($personagem->magias)
      <li class="show-section">
        <h4>Magias e Encantamentos</h4>
        <p class="text-block">{{ $personagem->magias }}</p>
      </li>
      @endif

      <!-- INVENTÁRIO -->
      <li class="show-section">
        <h4>Inventário</h4>
        <p class="text-block">{{ $personagem->inventario }}</p>
        <p><strong>Ouro:</strong> {{ $personagem->ouro }} moedas</p>
      </li>

      <!-- PERSONALIDADE -->
      <li class="show-section lore">
        <h4>Personalidade e Psicologia</h4>
        <p><strong>Traços:</strong> {{ $personagem->tracos_personalidade }}</p>
        <p><strong>Ideais:</strong> {{ $personagem->ideais }}</p>
        <p><strong>Ligações:</strong> {{ $personagem->ligacoes }}</p>
        <p><strong>Fraquezas:</strong> {{ $personagem->fraquezas }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História</h4>
        <p class="text-block">{{ $personagem->background }}</p>

        <h5>Motivações</h5>
        <p class="text-block">{{ $personagem->motivacoes }}</p>
      </li>

      <!-- RELACIONAMENTOS -->
      <li class="show-section">
        <h4>Relacionamentos</h4>
        <p class="text-block">{{ $personagem->relacionamentos }}</p>
      </li>

      <!-- NOTAS -->
      <li class="show-section notes">
        <h4>Notas do Mestre</h4>
        <p>{{ $personagem->notas_opcionais }}</p>
      </li>

    </ul>
  </div>

</aside>
