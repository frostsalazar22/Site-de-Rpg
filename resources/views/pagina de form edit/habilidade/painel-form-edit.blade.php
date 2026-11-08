<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form id="form-editar-habilidade" action="{{ route('habilidades.update', $habilidade->id) }}" method="POST" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
    <h3 class="form-title">EDITAR HABILIDADE</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA HABILIDADE -->
      <div class="form-row image-selector">
        <label>Imagem da Habilidade:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="imagem_tipo" value="arquivo" {{ old('imagem_tipo', $habilidade->imagem_tipo) === 'arquivo' ? 'checked' : '' }}>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="imagem_tipo" value="url" {{ old('imagem_tipo', $habilidade->imagem_tipo) === 'url' ? 'checked' : '' }}>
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
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png" value="{{ old('imagem_link', $habilidade->imagem_tipo === 'url' ? $habilidade->imagem_valor : '') }}">
      </div>

      <div class="form-row">
        <label>Nome da Habilidade:</label>
        <input type="text" name="nome" placeholder="Ex: Fúria Controlada, Ataque Furtivo, Cura Espiritual" value="{{ old('nome', $habilidade->nome) }}" required>
      </div>

      <div class="form-row">
        <label>Tipo de Habilidade:</label>
        <input type="text" name="tipo" placeholder="Passiva, Ativa, Reação, Ação Bônus, Lendária, Especial" value="{{ old('tipo', $habilidade->tipo) }}">
      </div>

      <div class="form-row">
        <label>Subtipo/Categoria:</label>
        <input type="text" name="subtipo" placeholder="Ataque, Defesa, Utilidade, Cura, Controle, Movimento, Social" value="{{ old('subtipo', $habilidade->subtipo) }}">
      </div>

      <div class="form-row">
        <label>Alinhamento Requerido:</label>
        <input type="text" name="alinhamento" placeholder="Qualquer, Bom, Mau, Leal, Caótico (se aplicável)" value="{{ old('alinhamento', $habilidade->alinhamento) }}">
      </div>

      <div class="form-row">
        <label>Nível/Tier da Habilidade:</label>
        <input type="text" name="classe_desafio" placeholder="Básico, Intermediário, Avançado, Lendário" value="{{ old('classe_desafio', $habilidade->classe_desafio) }}">
      </div>

      <div class="form-row">
        <label>Categoria de Perigo:</label>
        <input type="text" name="categoria_perigo" placeholder="Seguro, Moderado, Perigoso (risco ao usar)" value="{{ old('categoria_perigo', $habilidade->categoria_perigo) }}">
      </div>
    </li>

    <!-- MECÂNICAS DE USO -->
    <li class="form-section">
      <h4>Mecânicas de Uso</h4>

      <div class="form-row">
        <label>Alcance/Área de Efeito:</label>
        <input type="text" name="tamanho" placeholder="Toque, 9m, 18m, Cone 9m, Esfera 6m" value="{{ old('tamanho', $habilidade->tamanho) }}">
      </div>

      <div class="form-row">
        <label>Velocidade de Ativação:</label>
        <input type="text" name="velocidade" placeholder="Ação, Ação Bônus, Reação, 1 minuto" value="{{ old('velocidade', $habilidade->velocidade) }}">
      </div>

      <div class="form-row">
        <label>Duração/Peso do Efeito:</label>
        <input type="text" name="peso_altura" placeholder="Instantâneo, 1 turno, 1 minuto, Concentração até 10 minutos" value="{{ old('peso_altura', $habilidade->peso_altura) }}">
      </div>

      <div class="form-row">
        <label>Aparência do Efeito Visual:</label>
        <textarea name="aparencia" placeholder="Descreva como a habilidade se manifesta visualmente quando ativada.
Ex: Uma aura dourada envolve o usuário, olhos brilham em azul, chamas negras surgem das mãos.">{{ old('aparencia', $habilidade->aparencia) }}</textarea>
      </div>

      <div class="form-row">
        <label>Presença/Manifestação:</label>
        <textarea name="presenca_ambiental" placeholder="Como o ambiente reage ou é afetado pela habilidade.
Ex: O ar esfria, objetos levitam, plantas murcham, animais fogem.">{{ old('presenca_ambiental', $habilidade->presenca_ambiental) }}</textarea>
      </div>

      <div class="form-row">
        <label>Melhor Situação de Uso:</label>
        <input type="text" name="localizacao_preferida" placeholder="Combate, Exploração, Social, Subterrâneo, Ao ar livre" value="{{ old('localizacao_preferida', $habilidade->localizacao_preferida) }}">
      </div>
    </li>

    <!-- REQUISITOS DE ATRIBUTOS -->
    <li class="form-section">
      <h4>Requisitos de Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="for" placeholder="0" value="{{ old('for', $habilidade->for) }}"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="des" placeholder="0" value="{{ old('des', $habilidade->des) }}"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="con" placeholder="0" value="{{ old('con', $habilidade->con) }}"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="int" placeholder="0" value="{{ old('int', $habilidade->int) }}"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sab" placeholder="0" value="{{ old('sab', $habilidade->sab) }}"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="car" placeholder="0" value="{{ old('car', $habilidade->car) }}"></div>
      </div>
    </li>

    <!-- MECÂNICAS GERAIS -->
    <li class="form-section">
      <h4>Mecânicas Gerais</h4>

      <div class="form-row">
        <label>Modificador de Iniciativa:</label>
        <input type="number" name="iniciativa" placeholder="Bônus ou penalidade na iniciativa" value="{{ old('iniciativa', $habilidade->iniciativa) }}">
      </div>

      <div class="form-row">
        <label>Sentidos Necessários:</label>
        <textarea name="sentidos" placeholder="Visão, audição, tato, olfato necessários para usar.
Ex: Requer visão do alvo, funciona mesmo cego, precisa ouvir.">{{ old('sentidos', $habilidade->sentidos) }}</textarea>
      </div>

      <div class="form-row">
        <label>Percepção Passiva Afetada:</label>
        <input type="number" name="percepcao_passiva" placeholder="Modificador na percepção (+5, -2, etc)" value="{{ old('percepcao_passiva', $habilidade->percepcao_passiva) }}">
      </div>

      <div class="form-row">
        <label>Idiomas Relacionados:</label>
        <input type="text" name="idiomas" placeholder="Se a habilidade envolve comunicação ou conjurações verbais" value="{{ old('idiomas', $habilidade->idiomas) }}">
      </div>

      <div class="form-row">
        <label>Forma de Comunicação:</label>
        <input type="text" name="forma_comunicacao" placeholder="Verbal, gestual, telepática, simbólica" value="{{ old('forma_comunicacao', $habilidade->forma_comunicacao) }}">
      </div>
    </li>

    <!-- EFEITOS E MODIFICADORES -->
    <li class="form-section">
      <h4>Efeitos e Modificadores</h4>

      <div class="form-row">
        <label>Resistências Concedidas:</label>
        <textarea name="resistencias" placeholder="Resistências que a habilidade concede ao usuário.
Ex: Resistência a dano de fogo, resistência a veneno.">{{ old('resistencias', $habilidade->resistencias) }}</textarea>
      </div>

      <div class="form-row">
        <label>Imunidades Concedidas:</label>
        <textarea name="imunidades" placeholder="Imunidades temporárias ou permanentes.
Ex: Imune a medo enquanto ativa, imune a encantamento.">{{ old('imunidades', $habilidade->imunidades) }}</textarea>
      </div>

      <div class="form-row">
        <label>Vulnerabilidades ou Fraquezas:</label>
        <textarea name="vulnerabilidades" placeholder="Vulnerabilidades criadas pelo uso da habilidade.
Ex: Vulnerável a dano psíquico, fraco contra ataques surpresa.">{{ old('vulnerabilidades', $habilidade->vulnerabilidades) }}</textarea>
      </div>

      <div class="form-row">
        <label>Bônus em Testes de Resistência:</label>
        <input type="text" name="testes_resistencia" placeholder="+2 em FOR, vantagem em SAB, etc" value="{{ old('testes_resistencia', $habilidade->testes_resistencia) }}">
      </div>

      <div class="form-row">
        <label>Perícias Afetadas:</label>
        <textarea name="pericias" placeholder="Bônus ou vantagem em perícias específicas.
Ex: +5 em Furtividade, vantagem em Persuasão.">{{ old('pericias', $habilidade->pericias) }}</textarea>
      </div>
    </li>

    <!-- CONTEXTO E ORIGEM -->
    <li class="form-section">
      <h4>Contexto e Origem</h4>

      <div class="form-row">
        <label>Origem da Habilidade:</label>
        <input type="text" name="origem" placeholder="Treinamento, Dom Divino, Mutação, Pacto, Ancestral" value="{{ old('origem', $habilidade->origem) }}">
      </div>

      <div class="form-row">
        <label>Motivação/Propósito:</label>
        <textarea name="motivacoes" placeholder="Por que essa habilidade existe ou foi criada.
Ex: Proteger aliados, vingança, sobrevivência, poder.">{{ old('motivacoes', $habilidade->motivacoes) }}</textarea>
      </div>

      <div class="form-row">
        <label>Uso Social:</label>
        <input type="text" name="habito_social" placeholder="Como é vista pela sociedade (aceita, temida, proibida)" value="{{ old('habito_social', $habilidade->habito_social) }}">
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Consequências do uso frequente ou em larga escala.
Ex: Altera o clima, atrai atenção de entidades, deixa marcas permanentes.">{{ old('impacto_mundo', $habilidade->impacto_mundo) }}</textarea>
      </div>
    </li>

    <!-- AÇÕES E APLICAÇÕES -->
    <li class="form-section">
      <h4>Ações e Aplicações</h4>

      <div class="form-row">
        <label>Uso em Combate:</label>
        <textarea name="ataques_comuns" placeholder="Como a habilidade é usada em combate.
Ex: Ataque corpo a corpo com +6 para acertar, dano 2d8+4 radiante.">{{ old('ataques_comuns', $habilidade->ataques_comuns) }}</textarea>
      </div>

      <div class="form-row">
        <label>Aplicações Especiais:</label>
        <textarea name="acoes_especiais" placeholder="Usos criativos ou situacionais da habilidade.
Ex: Criar cobertura, quebrar portas, intimidar, curar feridas leves.">{{ old('acoes_especiais', $habilidade->acoes_especiais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Versão Lendária/Aprimorada:</label>
        <textarea name="acoes_lendarias" placeholder="Versão mais poderosa da habilidade (nível alto).
Ex: Afeta área maior, dano dobrado, efeito permanente.">{{ old('acoes_lendarias', $habilidade->acoes_lendarias) }}</textarea>
      </div>
    </li>

    <!-- BENEFÍCIOS E CONHECIMENTO -->
    <li class="form-section">
      <h4>Benefícios e Conhecimento</h4>

      <div class="form-row">
        <label>Recompensa por Aprender:</label>
        <textarea name="tesouro" placeholder="Benefícios ao adquirir a habilidade.
Ex: Item mágico relacionado, técnica secreta, conhecimento antigo.">{{ old('tesouro', $habilidade->tesouro) }}</textarea>
      </div>

      <div class="form-row">
        <label>Conhecimento Obtido:</label>
        <textarea name="conhecimento_obtido" placeholder="Informações reveladas ao dominar a habilidade.
Ex: Fraqueza de criaturas, história antiga, localização de artefatos.">{{ old('conhecimento_obtido', $habilidade->conhecimento_obtido) }}</textarea>
      </div>

      <div class="form-row">
        <label>Benefícios Temporários:</label>
        <textarea name="beneficios_temporarios" placeholder="Efeitos temporários após usar a habilidade.
Ex: +2 em CA por 1 hora, visão no escuro por 8 horas, voo por 10 minutos.">{{ old('beneficios_temporarios', $habilidade->beneficios_temporarios) }}</textarea>
      </div>
    </li>

    <!-- NOTAS FINAIS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Observações Adicionais:</label>
        <textarea name="notas_opcionais" placeholder="Notas do mestre, restrições, dicas de interpretação.
Ex: Pode ser cancelada se concentração for quebrada.">{{ old('notas_opcionais', $habilidade->notas_opcionais) }}</textarea>
      </div>

      <div class="form-row">
        <label>Evolução da Habilidade:</label>
        <textarea name="evolucao" placeholder="Como a habilidade pode evoluir ou ser aprimorada.
Ex: No nível 10 atinge 2 alvos, no nível 15 ignora resistências.">{{ old('evolucao', $habilidade->evolucao) }}</textarea>
      </div>

      <div class="form-row">
        <label>Impacto Ambiental:</label>
        <textarea name="impacto_ambiente" placeholder="Efeitos no ambiente após uso.
Ex: Gelo persiste por 1 hora, plantas crescem, solo fica estéril.">{{ old('impacto_ambiente', $habilidade->impacto_ambiente) }}</textarea>
      </div>
    </li>

  </ul>
</aside>

</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
