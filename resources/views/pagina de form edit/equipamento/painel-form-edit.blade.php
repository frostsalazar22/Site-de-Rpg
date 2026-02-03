<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form
  id="form-editar-equipamento"
  action="{{ route('equipamentos.update', $equipamento->id) }}"
  method="POST"
  enctype="multipart/form-data"
>
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
  <h3 class="form-title">EDITAR EQUIPAMENTO</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem do Equipamento:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" @if($equipamento->imagem_tipo === 'arquivo') checked @endif>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url" @if($equipamento->imagem_tipo === 'url') checked @endif>
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_arquivo" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_url" placeholder="https://exemplo.com/imagem.png" value="{{ $equipamento->imagem_tipo === 'url' ? $equipamento->imagem_valor : '' }}">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required placeholder="Ex: Espada da Lua Negra" value="{{ old('nome', $equipamento->nome) }}">
      </div>

      <div class="form-row">
        <label>Categoria:</label>
        <input type="text" name="categoria" placeholder="Arma, Armadura, Acessório" value="{{ old('categoria', $equipamento->categoria) }}">
      </div>

      <div class="form-row">
        <label>Tipo de Uso:</label>
        <input type="text" name="tipo_uso" placeholder="Uma mão, Duas mãos, Vestível" value="{{ old('tipo_uso', $equipamento->tipo_uso) }}">
      </div>

      <div class="form-row">
        <label>Classe Necessária:</label>
        <input type="text" name="classe_necessaria" placeholder="Guerreiro, Mago, Livre" value="{{ old('classe_necessaria', $equipamento->classe_necessaria) }}">
      </div>

      <div class="form-row">
        <label>Raridade:</label>
        <input type="text" name="raridade" placeholder="Comum, Raro, Épico, Lendário" value="{{ old('raridade', $equipamento->raridade) }}">
      </div>

      <div class="form-row">
        <label>Nível Recomendado:</label>
        <input type="number" name="nivel_recomendado" placeholder="Ex: 5" value="{{ old('nivel_recomendado', $equipamento->nivel_recomendado) }}">
      </div>

      <div class="form-row">
        <label>Tier de Campanha:</label>
        <input type="text" name="tier_campanha" placeholder="Inicial, Médio, Avançado, Final" value="{{ old('tier_campanha', $equipamento->tier_campanha) }}">
      </div>
    </li>

    <!-- REQUISITOS E ATRIBUTOS -->
    <li class="form-section">
      <h4>Requisitos e Atributos</h4>

      <div class="form-row">
        <label>Requisitos:</label>
        <textarea name="requisitos" placeholder="Atributos, nível, feitos ou eventos narrativos">{{ old('requisitos', $equipamento->requisitos) }}</textarea>
      </div>

      <div class="form-row">
        <label>Bônus:</label>
        <textarea name="bonus" placeholder="Sempre descreva condição, limite ou contexto">{{ old('bonus', $equipamento->bonus) }}</textarea>
      </div>

      <div class="form-row">
        <label>Condição para Ativar Bônus:</label>
        <textarea name="condicao_bonus" placeholder="Ex: Somente à noite, quando ferido, contra mortos-vivos">{{ old('condicao_bonus', $equipamento->condicao_bonus) }}</textarea>
      </div>

      <div class="form-row">
        <label>Limite de Uso do Bônus:</label>
        <input type="text" name="limite_bonus" placeholder="Ex: 1x por turno, 3x por descanso" value="{{ old('limite_bonus', $equipamento->limite_bonus) }}">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="number" step="0.1" name="peso" placeholder="Ex: 3.5" value="{{ old('peso', $equipamento->peso) }}">
      </div>
    </li>

    <!-- ESTADO DO ITEM -->
    <li class="form-section">
      <h4>Estado do Item</h4>

      <div class="form-row">
        <label>Estado Atual:</label>
        <input type="text" name="estado_item" placeholder="Intacto, Danificado, Instável, Selado" value="{{ old('estado_item', $equipamento->estado_item) }}">
      </div>

      <div class="form-row">
        <label>Durabilidade Máxima:</label>
        <input type="number" name="durabilidade_max" placeholder="Ex: 40" value="{{ old('durabilidade_max', $equipamento->durabilidade_max) }}">
      </div>

      <div class="form-row">
        <label>Durabilidade Atual:</label>
        <input type="number" name="durabilidade_atual" placeholder="Ex: 32" value="{{ old('durabilidade_atual', $equipamento->durabilidade_atual) }}">
      </div>

      <div class="form-row">
        <label>Consequência ao Quebrar:</label>
        <textarea name="consequencia_quebra" placeholder="Perde poderes, explode, corrompe o portador">{{ old('consequencia_quebra', $equipamento->consequencia_quebra) }}</textarea>
      </div>
    </li>

    <!-- HABILIDADES -->
    <li class="form-section">
      <h4>Habilidades</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas">{{ old('habilidades_passivas', $equipamento->habilidades_passivas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas">{{ old('habilidades_ativas', $equipamento->habilidades_ativas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Custo de Ativação:</label>
        <textarea name="custo_ativacao" placeholder="Mana, vida, exaustão, sacrifício">{{ old('custo_ativacao', $equipamento->custo_ativacao) }}</textarea>
      </div>

      <div class="form-row">
        <label>Recarga / Limite:</label>
        <input type="text" name="recarga" placeholder="Ex: 1x por descanso longo" value="{{ old('recarga', $equipamento->recarga) }}">
      </div>

      <div class="form-row">
        <label>Ação em Combate:</label>
        <input type="text" name="acao_combate" placeholder="Ação, Ação Bônus ou Reação" value="{{ old('acao_combate', $equipamento->acao_combate) }}">
      </div>

      <div class="form-row">
        <label>Afinidade Elemental:</label>
        <input type="text" name="afinidade_elemental" value="{{ old('afinidade_elemental', $equipamento->afinidade_elemental) }}">
      </div>

      <div class="form-row">
        <label>Encantamentos:</label>
        <textarea name="encantamentos">{{ old('encantamentos', $equipamento->encantamentos) }}</textarea>
      </div>
    </li>

    <!-- RISCO E CUSTO NARRATIVO -->
    <li class="form-section">
      <h4>Riscos e Custos</h4>

      <div class="form-row">
        <label>Efeitos Colaterais:</label>
        <textarea name="efeitos_colaterais" placeholder="Corrupção, dor, instabilidade">{{ old('efeitos_colaterais', $equipamento->efeitos_colaterais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Atenção Indesejada:</label>
        <textarea name="atencao_indesejada" placeholder="Cultos, entidades, caçadores">{{ old('atencao_indesejada', $equipamento->atencao_indesejada) }}</textarea>
      </div>

      <div class="form-row">
        <label>Preço Narrativo:</label>
        <textarea name="preco_narrativo" placeholder="O que o portador perde ao usar este item?">{{ old('preco_narrativo', $equipamento->preco_narrativo) }}</textarea>
      </div>
    </li>

    <!-- INTERAÇÃO COM O PERSONAGEM -->
    <li class="form-section">
      <h4>Vínculo com o Portador</h4>

      <div class="form-row">
        <label>O Item Escolhe o Portador?</label>
        <input type="text" name="escolha_portador" placeholder="Sim, Não, Parcialmente" value="{{ old('escolha_portador', $equipamento->escolha_portador) }}">
      </div>

      <div class="form-row">
        <label>Reação a Emoções ou Ações:</label>
        <textarea name="reacao_emocional" placeholder="Fica mais forte com ódio, enfraquece com medo">{{ old('reacao_emocional', $equipamento->reacao_emocional) }}</textarea>
      </div>

      <div class="form-row">
        <label>Progressão com o Personagem:</label>
        <textarea name="progressao" placeholder="Desbloqueia poderes conforme escolhas">{{ old('progressao', $equipamento->progressao) }}</textarea>
      </div>
    </li>

    <!-- HISTÓRIA E ORIGEM -->
    <li class="form-section">
      <h4>História e Origem</h4>

      <div class="form-row">
        <label>História:</label>
        <textarea name="historia">{{ old('historia', $equipamento->historia) }}</textarea>
      </div>

      <div class="form-row">
        <label>Local de Origem:</label>
        <input type="text" name="local_origem" value="{{ old('local_origem', $equipamento->local_origem) }}">
      </div>

      <div class="form-row">
        <label>Curiosidades:</label>
        <textarea name="curiosidades">{{ old('curiosidades', $equipamento->curiosidades) }}</textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes">{{ old('conexoes', $equipamento->conexoes) }}</textarea>
      </div>
    </li>

    <!-- ECONOMIA E EVOLUÇÃO -->
    <li class="form-section">
      <h4>Economia e Evolução</h4>

      <div class="form-row">
        <label>Preço:</label>
        <input type="number" name="preco" value="{{ old('preco', $equipamento->preco) }}">
      </div>

      <div class="form-row">
        <label>Restrição de Uso:</label>
        <textarea name="restricao_uso">{{ old('restricao_uso', $equipamento->restricao_uso) }}</textarea>
      </div>

      <div class="form-row">
        <label>Evoluções:</label>
        <textarea name="evolucoes" placeholder="Gatilhos, limites e consequências">{{ old('evolucoes', $equipamento->evolucoes) }}</textarea>
      </div>
    </li>

  </ul>
</aside>
</form>

<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
