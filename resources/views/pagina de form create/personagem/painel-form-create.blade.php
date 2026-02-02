<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('personagens.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR PERSONAGEM</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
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
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Raça:</label>
        <input type="text" name="raca">
      </div>

      <div class="form-row">
        <label>Classe:</label>
        <input type="text" name="classe">
      </div>

      <div class="form-row">
        <label>Subclasse / Arquétipo:</label>
        <input type="text" name="subclasse">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel">
      </div>

      <div class="form-row">
        <label>Experiência / Marco:</label>
        <input type="text" name="experiencia">
      </div>

      <div class="form-row">
        <label>Atributo Principal da Classe:</label>
        <input type="text" name="atributo_principal">
      </div>

      <div class="form-row">
        <label>Bônus de Proficiência:</label>
        <input type="number" name="bonus_proficiencia">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento">
      </div>

      <div class="form-row">
        <label>Origem Cultural / Região:</label>
        <input type="text" name="origem_cultural">
      </div>

      <div class="form-row">
        <label>Título ou Reputação:</label>
        <input type="text" name="titulo_reputacao">
      </div>

      <div class="form-row">
        <label>Idade:</label>
        <input type="number" name="idade">
      </div>

      <div class="form-row">
        <label>Gênero:</label>
        <input type="text" name="genero">
      </div>

      <div class="form-row">
        <label>Altura:</label>
        <input type="text" name="altura">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="text" name="peso">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia"></textarea>
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="forca"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="destreza"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="constituicao"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="inteligencia"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sabedoria"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="carisma"></div>
      </div>

      <div class="form-row">
        <label>Pontos de Vida Máx:</label>
        <input type="number" name="pontos_vida_max">
      </div>

      <div class="form-row">
        <label>Pontos de Vida Atual:</label>
        <input type="number" name="pontos_vida_atual">
      </div>

      <div class="form-row">
        <label>Classe de Armadura:</label>
        <input type="number" name="classe_armadura">
      </div>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="number" name="iniciativa">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade">
      </div>

      <div class="form-row">
        <label>Condições Atuais:</label>
        <textarea name="condicoes_atuais" placeholder="Exausto, ferido, amaldiçoado..."></textarea>
      </div>
    </li>

    <!-- HABILIDADES E MAGIAS -->
    <li class="form-section">
      <h4>Habilidades e Magias</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Conhecidas:</label>
        <textarea name="magias_conhecidas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Preparadas:</label>
        <textarea name="magias_preparadas"></textarea>
      </div>

      <div class="form-row">
        <label>Slots de Magia:</label>
        <textarea name="slots_magia"></textarea>
      </div>

      <div class="form-row">
        <label>Atributo Conjurador:</label>
        <input type="text" name="atributo_conjurador">
      </div>

      <div class="form-row">
        <label>CD de Magia:</label>
        <input type="number" name="cd_magia">
      </div>

      <div class="form-row">
        <label>Recursos por Descanso:</label>
        <textarea name="recursos_descanso"></textarea>
      </div>

      <div class="form-row">
        <label>Magia / Habilidade Assinatura:</label>
        <textarea name="habilidade_assinatura"></textarea>
      </div>

      <div class="form-row">
        <label>Talentos e Proficiências:</label>
        <textarea name="talentos_proficiências"></textarea>
      </div>
    </li>

    <!-- INVENTÁRIO -->
    <li class="form-section">
      <h4>Inventário</h4>

      <div class="form-row">
        <label>Equipamentos Básicos:</label>
        <textarea name="equipamentos_basicos"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Utilizáveis:</label>
        <textarea name="itens_utilizaveis"></textarea>
      </div>

      <div class="form-row">
        <label>Itens-Chave:</label>
        <textarea name="itens_chave"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Amaldiçoados ou Vinculados:</label>
        <textarea name="itens_maldicao"></textarea>
      </div>

      <div class="form-row">
        <label>Moedas:</label>
        <textarea name="moedas" placeholder="PO, PP, PC..."></textarea>
      </div>

      <div class="form-row">
        <label>Peso Atual / Máximo:</label>
        <input type="text" name="peso_carga">
      </div>

      <div class="form-row">
        <label>Recursos:</label>
        <textarea name="recursos"></textarea>
      </div>
    </li>

    <!-- COMBATE -->
    <li class="form-section">
      <h4>Combate</h4>

      <div class="form-row">
        <label>Ação Principal:</label>
        <textarea name="acao_principal"></textarea>
      </div>

      <div class="form-row">
        <label>Ação Bônus:</label>
        <textarea name="acao_bonus"></textarea>
      </div>

      <div class="form-row">
        <label>Reação:</label>
        <textarea name="reacao"></textarea>
      </div>

      <div class="form-row">
        <label>Ataques e Magias:</label>
        <textarea name="ataques_magias"></textarea>
      </div>

      <div class="form-row">
        <label>Tipos de Dano:</label>
        <input type="text" name="tipos_dano">
      </div>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias"></textarea>
      </div>

      <div class="form-row">
        <label>Fraquezas:</label>
        <textarea name="fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <textarea name="testes_resistencia"></textarea>
      </div>
    </li>

    <!-- PERSONALIDADE E PSICOLOGIA -->
    <li class="form-section">
      <h4>Personalidade e Psicologia</h4>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Curto Prazo:</label>
        <textarea name="objetivo_curto"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Longo Prazo:</label>
        <textarea name="objetivo_longo"></textarea>
      </div>

      <div class="form-row">
        <label>Crença Limitante:</label>
        <textarea name="crenca_limitante"></textarea>
      </div>

      <div class="form-row">
        <label>Linha Moral (não cruza):</label>
        <textarea name="linha_moral"></textarea>
      </div>

      <div class="form-row">
        <label>Medos e Fraquezas:</label>
        <textarea name="medos_fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Traços de Personalidade:</label>
        <textarea name="traços_personalidade"></textarea>
      </div>

      <div class="form-row">
        <label>Ideais:</label>
        <textarea name="ideais"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculos:</label>
        <textarea name="vinculos"></textarea>
      </div>

      <div class="form-row">
        <label>Defeitos:</label>
        <textarea name="defeitos"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA -->
    <li class="form-section">
      <h4>História</h4>

      <div class="form-row">
        <label>Background:</label>
        <textarea name="background"></textarea>
      </div>

      <div class="form-row">
        <label>Eventos Marcantes:</label>
        <textarea name="eventos_marcantes"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>

      <div class="form-row">
        <label>Segredos:</label>
        <textarea name="segredos"></textarea>
      </div>
    </li>

    <!-- NOTAS FINAIS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Frases de Efeito:</label>
        <textarea name="frases_efeito"></textarea>
      </div>
    </li>

  </ul>
</aside>

  <div class="form-actions">
    <button type="submit" class="btn-submit">Salvar Personagem</button>
    <a href="{{ route('biblioteca.home') }}" class="btn-cancel">Cancelar</a>
  </div>
</form>
