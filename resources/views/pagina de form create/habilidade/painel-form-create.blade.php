<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form id="form-criar-habilidade" action="{{ route('habilidades.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR HABILIDADE</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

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
        <input type="file" name="imagem_arquivo" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_url" placeholder="https://exemplo.com/imagem.png">
      </div>

        <div class="form-row">
          <label>Nome:</label>
          <input type="text" name="nome" placeholder="Nome da habilidade" required>
        </div>

        <div class="form-row">
          <label>Tipo:</label>
          <input type="text" name="tipo" placeholder="Passiva, Ativa, Mágica...">
        </div>

        <div class="form-row">
          <label>Classe Usuário:</label>
          <input type="text" name="classe_usuario" placeholder="Guerreiro, Mago...">
        </div>

        <div class="form-row">
          <label>Nível Necessário:</label>
          <input type="number" name="nivel_necessario" min="0">
        </div>
      </li>

      <!-- EFEITOS -->
      <li class="form-section">
        <h4>Efeitos</h4>

        <div class="form-row">
          <label>Descrição:</label>
          <textarea name="descricao" placeholder="Descrição completa da habilidade" required></textarea>
        </div>

        <div class="form-row">
          <label>Dano ou Benefício:</label>
          <input type="text" name="dano_beneficio" placeholder="Ex: 2d6, +5 CA, Cura 10">
        </div>

        <div class="form-row">
          <label>Área de Ação:</label>
          <input type="text" name="area_acao" placeholder="Alvo único, cone, área...">
        </div>

        <div class="form-row">
          <label>Duração:</label>
          <input type="text" name="duracao" placeholder="Instantâneo, 1 turno, 1 minuto...">
        </div>
      </li>

      <!-- DETALHES AVANÇADOS -->
      <li class="form-section">
        <h4>Detalhes Avançados</h4>

        <div class="form-row">
          <label>Condições de Ativação:</label>
          <textarea name="condicoes_ativacao" placeholder="Requisitos para ativar a habilidade"></textarea>
        </div>

        <div class="form-row">
          <label>Interações:</label>
          <textarea name="interacoes" placeholder="Combos, sinergias, reações"></textarea>
        </div>

        <div class="form-row">
          <label>Aprimoramentos:</label>
          <textarea name="aprimoramentos" placeholder="Evoluções em níveis mais altos"></textarea>
        </div>

        <div class="form-row">
          <label>Restrições:</label>
          <textarea name="restricoes" placeholder="Limitações de uso"></textarea>
        </div>
      </li>

      <!-- RISCOS E CONSEQUÊNCIAS -->
      <li class="form-section">
        <h4>Riscos e Consequências</h4>

        <div class="form-row">
          <label>Custo Adicional:</label>
          <input type="text" name="custo_adicional" placeholder="Mana, vida, exaustão...">
        </div>

        <div class="form-row">
          <label>Falha:</label>
          <textarea name="falha" placeholder="O que acontece em caso de falha"></textarea>
        </div>

        <div class="form-row">
          <label>Contraindicações:</label>
          <textarea name="contraindicacoes" placeholder="Situações onde não pode ser usada"></textarea>
        </div>
      </li>

    </ul>
  </aside>

</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
