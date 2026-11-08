<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form id="form-criar-magia" action="{{ route('magias.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR MAGIA</h3>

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
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome da Magia:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Escola:</label>
        <input type="text" name="escola" placeholder="Evocação, Ilusão, Necromancia...">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel" min="0" max="9">
      </div>

      <div class="form-row">
        <label>Classe Usuária:</label>
        <input type="text" name="classe_usuario">
      </div>

      <div class="form-row">
        <label>Origem da Magia:</label>
        <select name="origem_magia">
          <option>Arcana</option>
          <option>Divina</option>
          <option>Natural</option>
          <option>Antiga</option>
          <option>Proibida</option>
          <option>Caótica</option>
        </select>
      </div>

      <div class="form-row">
        <label>Escala Narrativa:</label>
        <select name="escala_magia">
          <option>Comum</option>
          <option>Rara</option>
          <option>Proibida</option>
          <option>Perdida</option>
          <option>Lendária</option>
        </select>
      </div>
    </li>

    <!-- CONJURAÇÃO -->
    <li class="form-section">
      <h4>Conjuração</h4>

      <div class="form-row">
        <label>Ação Necessária:</label>
        <select name="acao_conjuracao">
          <option>Ação</option>
          <option>Ação Bônus</option>
          <option>Reação</option>
          <option>Conjuração Prolongada</option>
        </select>
      </div>

      <div class="form-row">
        <label>Custo de Conjuração:</label>
        <input type="text" name="custo_conjuracao" placeholder="Mana, PV, fadiga, corrupção">
      </div>

      <div class="form-row">
        <label>Ritual:</label>
        <select name="ritual">
          <option value="0">Não</option>
          <option value="1">Sim</option>
        </select>
      </div>
    </li>

    <!-- COMPONENTES -->
    <li class="form-section">
      <h4>Componentes</h4>

      <div class="form-row">
        <label>Verbal:</label>
        <select name="verbal">
          <option value="0">Não</option>
          <option value="1">Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Somático:</label>
        <select name="somatico">
          <option value="0">Não</option>
          <option value="1">Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Material:</label>
        <textarea name="material" placeholder="Descrever material, raridade e se é consumido"></textarea>
      </div>
    </li>

    <!-- EFEITOS -->
    <li class="form-section">
      <h4>Efeitos</h4>

      <div class="form-row">
        <label>Alvo:</label>
        <input type="text" name="alvo">
      </div>

      <div class="form-row">
        <label>Área de Efeito:</label>
        <input type="text" name="area_efeito">
      </div>

      <div class="form-row">
        <label>Duração:</label>
        <input type="text" name="duracao">
      </div>

      <div class="form-row">
        <label>Tipo de Dano / Efeito:</label>
        <input type="text" name="tipo_efeito" placeholder="Fogo, Psíquico, Medo, Controle...">
      </div>

      <div class="form-row">
        <label>Efeito Principal:</label>
        <textarea name="efeito_principal" placeholder="Descrever o efeito base da magia"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIA E LIMITES -->
    <li class="form-section">
      <h4>Resistências e Limites</h4>

      <div class="form-row">
        <label>Resistência / Teste:</label>
        <textarea name="resistencia"></textarea>
      </div>

      <div class="form-row">
        <label>Limites de Uso:</label>
        <textarea name="limites_uso" placeholder="Por descanso, por cena, por alvo..."></textarea>
      </div>

      <div class="form-row">
        <label>Interrupções:</label>
        <textarea name="interrupcoes" placeholder="O que cancela ou falha parcialmente"></textarea>
      </div>
    </li>

    <!-- RISCOS E CONSEQUÊNCIAS -->
    <li class="form-section">
      <h4>Riscos e Consequências</h4>

      <div class="form-row">
        <label>Falha Crítica:</label>
        <textarea name="falha_critica"></textarea>
      </div>

      <div class="form-row">
        <label>Custo Narrativo:</label>
        <textarea name="custo_narrativo" placeholder="Atenção indesejada, corrupção, marcas..."></textarea>
      </div>

      <div class="form-row">
        <label>Rastro Mágico:</label>
        <textarea name="rastro_magico" placeholder="Detectável? Por quem? Por quanto tempo?"></textarea>
      </div>
    </li>

    <!-- PROGRESSÃO -->
    <li class="form-section">
      <h4>Evolução e Vínculo</h4>

      <div class="form-row">
        <label>Aprimoramento:</label>
        <textarea name="aprimoramento"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculo com o Conjurador:</label>
        <textarea name="vinculo" placeholder="Mudanças no usuário ao longo do tempo"></textarea>
      </div>

      <div class="form-row">
        <label>Variações Regionais:</label>
        <textarea name="variacoes_regionais"></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
