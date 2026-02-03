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
        <p><strong>Pontos de Vida:</strong> {{ $personagem->pontos_vida_atual ?? 0 }} / {{ $personagem->pontos_vida_max ?? 0 }}</p>
        <p><strong>Velocidade:</strong> {{ $personagem->velocidade }}</p>
        <p><strong>Iniciativa:</strong> {{ $personagem->iniciativa }}</p>
      </li>

      <!-- PROFICIÊNCIAS -->
      <li class="show-section">
        <h4>Proficiências e Habilidades</h4>
        <p><strong>Habilidades Ativas:</strong> {{ $personagem->habilidades_ativas }}</p>
        <p><strong>Resistências:</strong> {{ $personagem->resistencias }}</p>
        <p><strong>Talentos:</strong> {{ $personagem->talentos_proficiências }}</p>
      </li>

      <!-- HABILIDADES E TALENTOS -->
      <li class="show-section">
        <h4>Habilidades e Talentos</h4>
        <p><strong>Habilidades Passivas:</strong> {{ $personagem->habilidades_passivas }}</p>
        <p><strong>Talentos:</strong> {{ $personagem->talentos_proficiências }}</p>
      </li>

      <!-- MAGIA -->
      @if($personagem->magias_conhecidas || $personagem->magias_preparadas)
      <li class="show-section">
        <h4>Magias e Encantamentos</h4>
        <p><strong>Magias Conhecidas:</strong> {{ $personagem->magias_conhecidas }}</p>
        <p><strong>Magias Preparadas:</strong> {{ $personagem->magias_preparadas }}</p>
      </li>
      @endif

      <!-- INVENTÁRIO -->
      <li class="show-section">
        <h4>Inventário</h4>
        <p><strong>Equipamentos:</strong> {{ $personagem->equipamentos_basicos }}</p>
        <p><strong>Itens Chave:</strong> {{ $personagem->itens_chave }}</p>
        <p><strong>Moedas:</strong> {{ $personagem->moedas }}</p>
      </li>

      <!-- PERSONALIDADE -->
      <li class="show-section lore">
        <h4>Personalidade e Psicologia</h4>
        <p><strong>Traços:</strong> {{ $personagem->traços_personalidade }}</p>
        <p><strong>Ideais:</strong> {{ $personagem->ideais }}</p>
        <p><strong>Vínculos:</strong> {{ $personagem->vinculos }}</p>
        <p><strong>Defeitos:</strong> {{ $personagem->defeitos }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História e Motivações</h4>
        <p><strong>Background:</strong> {{ $personagem->background }}</p>
        <p><strong>Motivações:</strong> {{ $personagem->motivacoes }}</p>
        <p><strong>Objetivo Curto Prazo:</strong> {{ $personagem->objetivo_curto }}</p>
        <p><strong>Objetivo Longo Prazo:</strong> {{ $personagem->objetivo_longo }}</p>
      </li>

      <!-- COMBATE E AÇÕES -->
      <li class="show-section">
        <h4>Ações em Combate</h4>
        <p><strong>Ação Principal:</strong> {{ $personagem->acao_principal }}</p>
        <p><strong>Ação Bônus:</strong> {{ $personagem->acao_bonus }}</p>
        <p><strong>Reação:</strong> {{ $personagem->reacao }}</p>
      </li>

      <!-- NOTAS FINAIS -->
      <li class="show-section notes">
        <h4>Notas Finais</h4>
        <p>{{ $personagem->frases_efeito ?? 'Nenhuma nota adicional' }}</p>
      </li>

    </ul>
  </div>

</aside>
