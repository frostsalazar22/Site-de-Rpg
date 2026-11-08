<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form id="form-criar-equipamento" action="{{ route('equipamentos.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR NOVO EQUIPAMENTO</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem do Equipamento:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required placeholder="Ex: Espada da Lua Negra">
      </div>

      <div class="form-row">
        <label>Categoria:</label>
        <input type="text" name="categoria" placeholder="Arma, Armadura, Acessório">
      </div>

      <div class="form-row">
        <label>Tipo de Uso:</label>
        <input type="text" name="tipo_uso" placeholder="Uma mão, Duas mãos, Vestível">
      </div>

      <div class="form-row">
        <label>Classe Necessária:</label>
        <input type="text" name="classe_necessaria" placeholder="Guerreiro, Mago, Livre">
      </div>

      <div class="form-row">
        <label>Raridade:</label>
        <input type="text" name="raridade" placeholder="Comum, Raro, Épico, Lendário">
      </div>

      <div class="form-row">
        <label>Nível Recomendado:</label>
        <input type="number" name="nivel_recomendado" placeholder="Ex: 5">
      </div>

      <div class="form-row">
        <label>Tier de Campanha:</label>
        <input type="text" name="tier_campanha" placeholder="Inicial, Médio, Avançado, Final">
      </div>
    </li>

    <!-- REQUISITOS E ATRIBUTOS -->
    <li class="form-section">
      <h4>Requisitos e Atributos</h4>

      <div class="form-row">
        <label>Requisitos:</label>
        <textarea name="requisitos" placeholder="Atributos, nível, feitos ou eventos narrativos"></textarea>
      </div>

      <div class="form-row">
        <label>Bônus:</label>
        <textarea name="bonus" placeholder="Sempre descreva condição, limite ou contexto"></textarea>
      </div>

      <div class="form-row">
        <label>Condição para Ativar Bônus:</label>
        <textarea name="condicao_bonus" placeholder="Ex: Somente à noite, quando ferido, contra mortos-vivos"></textarea>
      </div>

      <div class="form-row">
        <label>Limite de Uso do Bônus:</label>
        <input type="text" name="limite_bonus" placeholder="Ex: 1x por turno, 3x por descanso">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="number" step="0.1" name="peso" placeholder="Ex: 3.5">
      </div>
    </li>

    <!-- ESTADO DO ITEM -->
    <li class="form-section">
      <h4>Estado do Item</h4>

      <div class="form-row">
        <label>Estado Atual:</label>
        <input type="text" name="estado_item" placeholder="Intacto, Danificado, Instável, Selado">
      </div>

      <div class="form-row">
        <label>Durabilidade Máxima:</label>
        <input type="number" name="durabilidade_max" placeholder="Ex: 40">
      </div>

      <div class="form-row">
        <label>Durabilidade Atual:</label>
        <input type="number" name="durabilidade_atual" placeholder="Ex: 32">
      </div>

      <div class="form-row">
        <label>Consequência ao Quebrar:</label>
        <textarea name="consequencia_quebra" placeholder="Perde poderes, explode, corrompe o portador"></textarea>
      </div>
    </li>

    <!-- HABILIDADES -->
    <li class="form-section">
      <h4>Habilidades</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Custo de Ativação:</label>
        <textarea name="custo_ativacao" placeholder="Mana, vida, exaustão, sacrifício"></textarea>
      </div>

      <div class="form-row">
        <label>Recarga / Limite:</label>
        <input type="text" name="recarga" placeholder="Ex: 1x por descanso longo">
      </div>

      <div class="form-row">
        <label>Ação em Combate:</label>
        <input type="text" name="acao_combate" placeholder="Ação, Ação Bônus ou Reação">
      </div>

      <div class="form-row">
        <label>Afinidade Elemental:</label>
        <input type="text" name="afinidade_elemental">
      </div>

      <div class="form-row">
        <label>Encantamentos:</label>
        <textarea name="encantamentos"></textarea>
      </div>
    </li>

    <!-- RISCO E CUSTO NARRATIVO -->
    <li class="form-section">
      <h4>Riscos e Custos</h4>

      <div class="form-row">
        <label>Efeitos Colaterais:</label>
        <textarea name="efeitos_colaterais" placeholder="Corrupção, dor, instabilidade"></textarea>
      </div>

      <div class="form-row">
        <label>Atenção Indesejada:</label>
        <textarea name="atencao_indesejada" placeholder="Cultos, entidades, caçadores"></textarea>
      </div>

      <div class="form-row">
        <label>Preço Narrativo:</label>
        <textarea name="preco_narrativo" placeholder="O que o portador perde ao usar este item?"></textarea>
      </div>
    </li>

    <!-- INTERAÇÃO COM O PERSONAGEM -->
    <li class="form-section">
      <h4>Vínculo com o Portador</h4>

      <div class="form-row">
        <label>O Item Escolhe o Portador?</label>
        <input type="text" name="escolha_portador" placeholder="Sim, Não, Parcialmente">
      </div>

      <div class="form-row">
        <label>Reação a Emoções ou Ações:</label>
        <textarea name="reacao_emocional" placeholder="Fica mais forte com ódio, enfraquece com medo"></textarea>
      </div>

      <div class="form-row">
        <label>Progressão com o Personagem:</label>
        <textarea name="progressao" placeholder="Desbloqueia poderes conforme escolhas"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E ORIGEM -->
    <li class="form-section">
      <h4>História e Origem</h4>

      <div class="form-row">
        <label>História:</label>
        <textarea name="historia"></textarea>
      </div>

      <div class="form-row">
        <label>Local de Origem:</label>
        <input type="text" name="local_origem">
      </div>

      <div class="form-row">
        <label>Curiosidades:</label>
        <textarea name="curiosidades"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>
    </li>

    <!-- ECONOMIA E EVOLUÇÃO -->
    <li class="form-section">
      <h4>Economia e Evolução</h4>

      <div class="form-row">
        <label>Preço:</label>
        <input type="number" name="preco">
      </div>

      <div class="form-row">
        <label>Restrição de Uso:</label>
        <textarea name="restricao_uso"></textarea>
      </div>

      <div class="form-row">
        <label>Evoluções:</label>
        <textarea name="evolucoes" placeholder="Gatilhos, limites e consequências"></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
