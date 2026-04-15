<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form
  id="form-editar-magia"
  action="{{ route('magias.update', $magia->id) }}"
  method="POST"
  enctype="multipart/form-data"
>
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
  <h3 class="form-title">EDITAR MAGIA</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" {{ $magia->imagem_tipo === 'arquivo' ? 'checked' : '' }}>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url" {{ $magia->imagem_tipo === 'url' ? 'checked' : '' }}>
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
        <input type="url" name="imagem_url" placeholder="https://exemplo.com/imagem.png" value="{{ $magia->imagem_tipo === 'url' ? $magia->imagem_valor : '' }}">
      </div>

      <div class="form-row">
        <label>Nome da Magia:</label>
        <input type="text" name="nome" required value="{{ $magia->nome }}">
      </div>

      <div class="form-row">
        <label>Escola:</label>
        <input type="text" name="escola" placeholder="Evocação, Ilusão, Necromancia..." value="{{ $magia->escola }}">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel" min="0" max="9" value="{{ $magia->nivel }}">
      </div>

      <div class="form-row">
        <label>Classe Usuária:</label>
        <input type="text" name="classe_usuario" value="{{ $magia->classe_usuario }}">
      </div>

      <div class="form-row">
        <label>Origem da Magia:</label>
        <select name="origem_magia">
          <option value="Arcana" {{ $magia->origem_magia === 'Arcana' ? 'selected' : '' }}>Arcana</option>
          <option value="Divina" {{ $magia->origem_magia === 'Divina' ? 'selected' : '' }}>Divina</option>
          <option value="Natural" {{ $magia->origem_magia === 'Natural' ? 'selected' : '' }}>Natural</option>
          <option value="Antiga" {{ $magia->origem_magia === 'Antiga' ? 'selected' : '' }}>Antiga</option>
          <option value="Proibida" {{ $magia->origem_magia === 'Proibida' ? 'selected' : '' }}>Proibida</option>
          <option value="Caótica" {{ $magia->origem_magia === 'Caótica' ? 'selected' : '' }}>Caótica</option>
        </select>
      </div>

      <div class="form-row">
        <label>Escala Narrativa:</label>
        <select name="escala_magia">
          <option value="Comum" {{ $magia->escala_magia === 'Comum' ? 'selected' : '' }}>Comum</option>
          <option value="Rara" {{ $magia->escala_magia === 'Rara' ? 'selected' : '' }}>Rara</option>
          <option value="Proibida" {{ $magia->escala_magia === 'Proibida' ? 'selected' : '' }}>Proibida</option>
          <option value="Perdida" {{ $magia->escala_magia === 'Perdida' ? 'selected' : '' }}>Perdida</option>
          <option value="Lendária" {{ $magia->escala_magia === 'Lendária' ? 'selected' : '' }}>Lendária</option>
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
          <option value="0" {{ old('verbal', $magia->verbal) == 0 ? 'selected' : '' }}>Não</option>
          <option value="1" {{ old('verbal', $magia->verbal) == 1 ? 'selected' : '' }}>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Somático:</label>
        <select name="somatico">
          <option value="0" {{ old('somatico', $magia->somatico) == 0 ? 'selected' : '' }}>Não</option>
          <option value="1" {{ old('somatico', $magia->somatico) == 1 ? 'selected' : '' }}>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Material:</label>
        <textarea name="material" placeholder="Descrever material, raridade e se é consumido">{{ old('material', $magia->material) }}</textarea>
      </div>
    </li>

    <!-- EFEITOS -->
    <li class="form-section">
      <h4>Efeitos</h4>

      <div class="form-row">
        <label>Alvo:</label>
        <input type="text" name="alvo" value="{{ old('alvo', $magia->alvo) }}">
      </div>

      <div class="form-row">
        <label>Área de Efeito:</label>
        <input type="text" name="area_efeito" value="{{ old('area_efeito', $magia->area_efeito) }}">
      </div>

      <div class="form-row">
        <label>Duração:</label>
        <input type="text" name="duracao" value="{{ old('duracao', $magia->duracao) }}">
      </div>

      <div class="form-row">
        <label>Tipo de Dano / Efeito:</label>
        <input type="text" name="tipo_efeito" placeholder="Fogo, Psíquico, Medo, Controle..." value="{{ old('tipo_efeito', $magia->tipo_efeito) }}">
      </div>

      <div class="form-row">
        <label>Efeito Principal:</label>
        <textarea name="efeito_principal" placeholder="Descrever o efeito base da magia">{{ old('efeito_principal', $magia->efeito_principal) }}</textarea>
      </div>
    </li>

    <!-- RESISTÊNCIA E LIMITES -->
    <li class="form-section">
      <h4>Resistências e Limites</h4>

      <div class="form-row">
        <label>Resistência / Teste:</label>
        <textarea name="resistencia">{{ old('resistencia', $magia->resistencia) }}</textarea>
      </div>

      <div class="form-row">
        <label>Limites de Uso:</label>
        <textarea name="limites_uso" placeholder="Por descanso, por cena, por alvo...">{{ old('limites_uso', $magia->limites_uso) }}</textarea>
      </div>

      <div class="form-row">
        <label>Interrupções:</label>
        <textarea name="interrupcoes" placeholder="O que cancela ou falha parcialmente">{{ old('interrupcoes', $magia->interrupcoes) }}</textarea>
      </div>
    </li>

    <!-- RISCOS E CONSEQUÊNCIAS -->
    <li class="form-section">
      <h4>Riscos e Consequências</h4>

      <div class="form-row">
        <label>Falha Crítica:</label>
        <textarea name="falha_critica">{{ old('falha_critica', $magia->falha_critica) }}</textarea>
      </div>

      <div class="form-row">
        <label>Custo Narrativo:</label>
        <textarea name="custo_narrativo" placeholder="Atenção indesejada, corrupção, marcas...">{{ old('custo_narrativo', $magia->custo_narrativo) }}</textarea>
      </div>

      <div class="form-row">
        <label>Rastro Mágico:</label>
        <textarea name="rastro_magico" placeholder="Detectável? Por quem? Por quanto tempo?">{{ old('rastro_magico', $magia->rastro_magico) }}</textarea>
      </div>
    </li>

    <!-- PROGRESSÃO -->
    <li class="form-section">
      <h4>Evolução e Vínculo</h4>

      <div class="form-row">
        <label>Aprimoramento:</label>
        <textarea name="aprimoramento">{{ old('aprimoramento', $magia->aprimoramento) }}</textarea>
      </div>

      <div class="form-row">
        <label>Vínculo com o Conjurador:</label>
        <textarea name="vinculo" placeholder="Mudanças no usuário ao longo do tempo">{{ old('vinculo', $magia->vinculo) }}</textarea>
      </div>

      <div class="form-row">
        <label>Variações Regionais:</label>
        <textarea name="variacoes_regionais">{{ old('variacoes_regionais', $magia->variacoes_regionais) }}</textarea>
      </div>
    </li>

  </ul>
</aside>
</form>

<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
