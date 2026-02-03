<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form
  id="form-editar-personagem"
  action="{{ route('personagens.update', $personagem->id) }}"
  method="POST"
  enctype="multipart/form-data"
>
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
  <h3 class="form-title">EDITAR PERSONAGEM</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Personagem:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" {{ $personagem->imagem_tipo === 'arquivo' ? 'checked' : '' }}>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url" {{ $personagem->imagem_tipo === 'url' ? 'checked' : '' }}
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
        <input type="url" name="imagem_url" placeholder="https://exemplo.com/imagem.png" value="{{ $personagem->imagem_tipo === 'url' ? $personagem->imagem_valor : '' }}">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required value="{{ old('nome', $personagem->nome) }}">
      </div>

      <div class="form-row">
        <label>Raça:</label>
        <input type="text" name="raca" value="{{ old('raca', $personagem->raca) }}">
      </div>

      <div class="form-row">
        <label>Classe:</label>
        <input type="text" name="classe" value="{{ old('classe', $personagem->classe) }}">
      </div>

      <div class="form-row">
        <label>Subclasse / Arquétipo:</label>
        <input type="text" name="subclasse" value="{{ old('subclasse', $personagem->subclasse) }}">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel" value="{{ old('nivel', $personagem->nivel) }}">
      </div>

      <div class="form-row">
        <label>Experiência / Marco:</label>
        <input type="text" name="experiencia" value="{{ old('experiencia', $personagem->experiencia) }}">
      </div>

      <div class="form-row">
        <label>Atributo Principal da Classe:</label>
        <input type="text" name="atributo_principal" value="{{ old('atributo_principal', $personagem->atributo_principal) }}">
      </div>

      <div class="form-row">
        <label>Bônus de Proficiência:</label>
        <input type="number" name="bonus_proficiencia" value="{{ old('bonus_proficiencia', $personagem->bonus_proficiencia) }}">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento" value="{{ old('alinhamento', $personagem->alinhamento) }}">
      </div>

      <div class="form-row">
        <label>Origem Cultural / Região:</label>
        <input type="text" name="origem_cultural" value="{{ old('origem_cultural', $personagem->origem_cultural) }}">
      </div>

      <div class="form-row">
        <label>Título ou Reputação:</label>
        <input type="text" name="titulo_reputacao" value="{{ old('titulo_reputacao', $personagem->titulo_reputacao) }}">
      </div>

      <div class="form-row">
        <label>Idade:</label>
        <input type="number" name="idade" value="{{ old('idade', $personagem->idade) }}">
      </div>

      <div class="form-row">
        <label>Gênero:</label>
        <input type="text" name="genero" value="{{ old('genero', $personagem->genero) }}">
      </div>

      <div class="form-row">
        <label>Altura:</label>
        <input type="text" name="altura" value="{{ old('altura', $personagem->altura) }}">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="text" name="peso" value="{{ old('peso', $personagem->peso) }}">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia">{{ old('aparencia', $personagem->aparencia) }}</textarea>
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="forca" value="{{ old('forca', $personagem->forca) }}"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="destreza" value="{{ old('destreza', $personagem->destreza) }}"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="constituicao" value="{{ old('constituicao', $personagem->constituicao) }}"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="inteligencia" value="{{ old('inteligencia', $personagem->inteligencia) }}"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sabedoria" value="{{ old('sabedoria', $personagem->sabedoria) }}"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="carisma" value="{{ old('carisma', $personagem->carisma) }}"></div>
      </div>

      <div class="form-row">
        <label>Pontos de Vida Máx:</label>
        <input type="number" name="pontos_vida_max" value="{{ old('pontos_vida_max', $personagem->pontos_vida_max) }}">
      </div>

      <div class="form-row">
        <label>Pontos de Vida Atual:</label>
        <input type="number" name="pontos_vida_atual" value="{{ old('pontos_vida_atual', $personagem->pontos_vida_atual) }}">
      </div>

      <div class="form-row">
        <label>Classe de Armadura:</label>
        <input type="number" name="classe_armadura" value="{{ old('classe_armadura', $personagem->classe_armadura) }}">
      </div>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="number" name="iniciativa" value="{{ old('iniciativa', $personagem->iniciativa) }}">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade" value="{{ old('velocidade', $personagem->velocidade) }}">
      </div>

      <div class="form-row">
        <label>Condições Atuais:</label>
        <textarea name="condicoes_atuais" placeholder="Exausto, ferido, amaldiçoado...">{{ old('condicoes_atuais', $personagem->condicoes_atuais) }}</textarea>
      </div>
    </li>

    <!-- HABILIDADES E MAGIAS -->
    <li class="form-section">
      <h4>Habilidades e Magias</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas">{{ old('habilidades_passivas', $personagem->habilidades_passivas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas">{{ old('habilidades_ativas', $personagem->habilidades_ativas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Magias Conhecidas:</label>
        <textarea name="magias_conhecidas">{{ old('magias_conhecidas', $personagem->magias_conhecidas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Magias Preparadas:</label>
        <textarea name="magias_preparadas">{{ old('magias_preparadas', $personagem->magias_preparadas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Slots de Magia:</label>
        <textarea name="slots_magia">{{ old('slots_magia', $personagem->slots_magia) }}</textarea>
      </div>

      <div class="form-row">
        <label>Atributo Conjurador:</label>
        <input type="text" name="atributo_conjurador" value="{{ old('atributo_conjurador', $personagem->atributo_conjurador) }}">
      </div>

      <div class="form-row">
        <label>CD de Magia:</label>
        <input type="number" name="cd_magia" value="{{ old('cd_magia', $personagem->cd_magia) }}">
      </div>

      <div class="form-row">
        <label>Recursos por Descanso:</label>
        <textarea name="recursos_descanso">{{ old('recursos_descanso', $personagem->recursos_descanso) }}</textarea>
      </div>

      <div class="form-row">
        <label>Magia / Habilidade Assinatura:</label>
        <textarea name="habilidade_assinatura">{{ old('habilidade_assinatura', $personagem->habilidade_assinatura) }}</textarea>
      </div>

      <div class="form-row">
        <label>Talentos e Proficiências:</label>
        <textarea name="talentos_proficiências">{{ old('talentos_proficiências', $personagem->{'talentos_proficiências'}) }}</textarea>
      </div>
    </li>

    <!-- INVENTÁRIO -->
    <li class="form-section">
      <h4>Inventário</h4>

      <div class="form-row">
        <label>Equipamentos Básicos:</label>
        <textarea name="equipamentos_basicos">{{ old('equipamentos_basicos', $personagem->equipamentos_basicos) }}</textarea>
      </div>

      <div class="form-row">
        <label>Itens Utilizáveis:</label>
        <textarea name="itens_utilizaveis">{{ old('itens_utilizaveis', $personagem->itens_utilizaveis) }}</textarea>
      </div>

      <div class="form-row">
        <label>Itens-Chave:</label>
        <textarea name="itens_chave">{{ old('itens_chave', $personagem->itens_chave) }}</textarea>
      </div>

      <div class="form-row">
        <label>Itens Amaldiçoados ou Vinculados:</label>
        <textarea name="itens_maldicao">{{ old('itens_maldicao', $personagem->itens_maldicao) }}</textarea>
      </div>

      <div class="form-row">
        <label>Moedas:</label>
        <textarea name="moedas" placeholder="PO, PP, PC...">{{ old('moedas', $personagem->moedas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Peso Atual / Máximo:</label>
        <input type="text" name="peso_carga" value="{{ old('peso_carga', $personagem->peso_carga) }}">
      </div>

      <div class="form-row">
        <label>Recursos:</label>
        <textarea name="recursos">{{ old('recursos', $personagem->recursos) }}</textarea>
      </div>
    </li>

    <!-- COMBATE -->
    <li class="form-section">
      <h4>Combate</h4>

      <div class="form-row">
        <label>Ação Principal:</label>
        <textarea name="acao_principal">{{ old('acao_principal', $personagem->acao_principal) }}</textarea>
      </div>

      <div class="form-row">
        <label>Ação Bônus:</label>
        <textarea name="acao_bonus">{{ old('acao_bonus', $personagem->acao_bonus) }}</textarea>
      </div>

      <div class="form-row">
        <label>Reação:</label>
        <textarea name="reacao">{{ old('reacao', $personagem->reacao) }}</textarea>
      </div>

      <div class="form-row">
        <label>Ataques e Magias:</label>
        <textarea name="ataques_magias">{{ old('ataques_magias', $personagem->ataques_magias) }}</textarea>
      </div>

      <div class="form-row">
        <label>Tipos de Dano:</label>
        <input type="text" name="tipos_dano" value="{{ old('tipos_dano', $personagem->tipos_dano) }}">
      </div>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias">{{ old('resistencias', $personagem->resistencias) }}</textarea>
      </div>

      <div class="form-row">
        <label>Fraquezas:</label>
        <textarea name="fraquezas">{{ old('fraquezas', $personagem->fraquezas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <textarea name="testes_resistencia">{{ old('testes_resistencia', $personagem->testes_resistencia) }}</textarea>
      </div>
    </li>

    <!-- PERSONALIDADE E PSICOLOGIA -->
    <li class="form-section">
      <h4>Personalidade e Psicologia</h4>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes">{{ old('motivacoes', $personagem->motivacoes) }}</textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Curto Prazo:</label>
        <textarea name="objetivo_curto">{{ old('objetivo_curto', $personagem->objetivo_curto) }}</textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Longo Prazo:</label>
        <textarea name="objetivo_longo">{{ old('objetivo_longo', $personagem->objetivo_longo) }}</textarea>
      </div>

      <div class="form-row">
        <label>Crença Limitante:</label>
        <textarea name="crenca_limitante">{{ old('crenca_limitante', $personagem->crenca_limitante) }}</textarea>
      </div>

      <div class="form-row">
        <label>Linha Moral (não cruza):</label>
        <textarea name="linha_moral">{{ old('linha_moral', $personagem->linha_moral) }}</textarea>
      </div>

      <div class="form-row">
        <label>Medos e Fraquezas:</label>
        <textarea name="medos_fraquezas">{{ old('medos_fraquezas', $personagem->medos_fraquezas) }}</textarea>
      </div>

      <div class="form-row">
        <label>Traços de Personalidade:</label>
        <textarea name="traços_personalidade">{{ old('traços_personalidade', $personagem->{'traços_personalidade'}) }}</textarea>
      </div>

      <div class="form-row">
        <label>Ideais:</label>
        <textarea name="ideais">{{ old('ideais', $personagem->ideais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Vínculos:</label>
        <textarea name="vinculos">{{ old('vinculos', $personagem->vinculos) }}</textarea>
      </div>

      <div class="form-row">
        <label>Defeitos:</label>
        <textarea name="defeitos">{{ old('defeitos', $personagem->defeitos) }}</textarea>
      </div>
    </li>

    <!-- HISTÓRIA -->
    <li class="form-section">
      <h4>História</h4>

      <div class="form-row">
        <label>Background:</label>
        <textarea name="background">{{ old('background', $personagem->background) }}</textarea>
      </div>

      <div class="form-row">
        <label>Eventos Marcantes:</label>
        <textarea name="eventos_marcantes">{{ old('eventos_marcantes', $personagem->eventos_marcantes) }}</textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes">{{ old('conexoes', $personagem->conexoes) }}</textarea>
      </div>

      <div class="form-row">
        <label>Segredos:</label>
        <textarea name="segredos">{{ old('segredos', $personagem->segredos) }}</textarea>
      </div>
    </li>

    <!-- NOTAS FINAIS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Frases de Efeito:</label>
        <textarea name="frases_efeito">{{ old('frases_efeito', $personagem->frases_efeito) }}</textarea>
      </div>
    </li>

  </ul>
</aside>
</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
