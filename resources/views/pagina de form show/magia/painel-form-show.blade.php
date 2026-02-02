<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($magia->imagem_tipo === 'arquivo' && $magia->imagem_valor)
        <img src="{{ asset('storage/' . $magia->imagem_valor) }}" alt="{{ $magia->nome }}">
      @elseif($magia->imagem_tipo === 'url' && $magia->imagem_valor)
        <img src="{{ $magia->imagem_valor }}" alt="{{ $magia->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $magia->nome }}</h2>
    <p class="entity-subtitle">
      Nível {{ $magia->nivel }} • {{ $magia->escola }} • {{ $magia->escala_magia }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Origem:</strong> {{ $magia->origem_magia }}</div>
        <div><strong>Classe Usuária:</strong> {{ $magia->classe_usuario }}</div>
        <div><strong>Ação:</strong> {{ $magia->acao_conjuracao }}</div>
        <div><strong>Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</div>
      </li>

      <!-- CONJURAÇÃO -->
      <li class="show-section">
        <h4>Conjuração</h4>
        <p><strong>Ação Necessária:</strong> {{ $magia->acao_conjuracao }}</p>
        <p><strong>Custo de Conjuração:</strong> {{ $magia->custo_conjuracao }}</p>
        <p><strong>Pode ser Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</p>
      </li>

      <!-- COMPONENTES -->
      <li class="show-section">
        <h4>Componentes</h4>
        <p><strong>Verbal:</strong> {{ $magia->verbal }}</p>
        <p><strong>Somático:</strong> {{ $magia->somatico }}</p>
        <p class="text-block"><strong>Material:</strong> {{ $magia->material }}</p>
      </li>

      <!-- ALVO E ÁREA -->
      <li class="show-section">
        <h4>Alvo e Alcance</h4>
        <p><strong>Alvo:</strong> {{ $magia->alvo }}</p>
        <p><strong>Área de Efeito:</strong> {{ $magia->area_efeito }}</p>
        <p><strong>Duração:</strong> {{ $magia->duracao }}</p>
      </li>

      <!-- EFEITOS -->
      <li class="show-section combat">
        <h4>Efeitos</h4>
        <p><strong>Tipo de Dano/Efeito:</strong> {{ $magia->tipo_efeito }}</p>
        <p class="text-block">{{ $magia->efeito_principal }}</p>
      </li>

      <!-- RESISTÊNCIAS -->
      <li class="show-section danger">
        <h4>Resistências e Limites</h4>
        <p class="text-block"><strong>Teste de Resistência:</strong> {{ $magia->resistencia }}</p>
        <p class="text-block"><strong>Limites de Uso:</strong> {{ $magia->limites_uso }}</p>
        <p class="text-block"><strong>Possíveis Interrupções:</strong> {{ $magia->interrupcoes }}</p>
      </li>

      <!-- RISCOS -->
      <li class="show-section danger">
        <h4>Riscos e Consequências</h4>
        <p class="text-block"><strong>Falha Crítica:</strong> {{ $magia->falha_critica }}</p>
        <p class="text-block"><strong>Custo Narrativo:</strong> {{ $magia->custo_narrativo }}</p>
        <p class="text-block"><strong>Rastro Mágico:</strong> {{ $magia->rastro_magico }}</p>
      </li>

      <!-- PROGRESSÃO -->
      <li class="show-section lore">
        <h4>Evolução e Vínculo</h4>
        <p class="text-block"><strong>Aprimoramento:</strong> {{ $magia->aprimoramento }}</p>
        <p class="text-block"><strong>Vínculo com o Conjurador:</strong> {{ $magia->vinculo }}</p>
        <p class="text-block"><strong>Variações Regionais:</strong> {{ $magia->variacoes_regionais }}</p>
      </li>

    </ul>
  </div>

</aside>
