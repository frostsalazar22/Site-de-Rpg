<link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form id="form-criar-criatura" action="{{ route('criaturas.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR NOVA CRIATURA</h3>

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
        <label>Nome da Criatura:</label>
        <input type="text" name="nome" placeholder="Nome da criatura (ex: Devorador das Brumas)">
      </div>

      <div class="form-row">
        <label>Tipo da Criatura:</label>
        <input type="text" name="tipo" placeholder="Tipo geral (ex: Monstro, Humanoide, Aberração)">
      </div>

      <div class="form-row">
        <label>Subtipo da Criatura:</label>
        <input type="text" name="subtipo" placeholder="Subtipo específico (ex: Demoníaco, Anfíbio)">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento" placeholder="Ex: Caótico Mau, Neutro, Leal Bom">
      </div>

      <div class="form-row">
        <label>Classe de Desafio:</label>
        <input type="text" name="classe_desafio" placeholder="Nível de desafio (ex: ND 5)">
      </div>

      <div class="form-row">
        <label>Categoria de Perigo:</label>
        <input type="text" name="categoria_perigo" placeholder="Baixo, Médio, Alto, Extremo">
      </div>
    </li>

    <!-- CARACTERÍSTICAS FÍSICAS -->
    <li class="form-section">
      <h4>Características Físicas</h4>

      <div class="form-row">
        <label>Tamanho:</label>
        <input type="text" name="tamanho" placeholder="Pequeno, Médio, Grande, Enorme">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade" placeholder="Deslocamento (ex: 9m, voo 18m)">
      </div>

      <div class="form-row">
        <label>Peso e Altura:</label>
        <input type="text" name="peso_altura" placeholder="Ex: 120kg / 2,3m">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia" placeholder="Descreva a aparência física da criatura"></textarea>
      </div>

      <div class="form-row">
        <label>Presença Ambiental:</label>
        <textarea name="presenca_ambiental" placeholder="Como o ambiente muda com a presença dela"></textarea>
      </div>

      <div class="form-row">
        <label>Localização Preferida:</label>
        <input type="text" name="localizacao_preferida" placeholder="Onde costuma ser encontrada">
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="for"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="des"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="con"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="int"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sab"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="car"></div>
      </div>
    </li>

    <!-- MECÂNICAS GERAIS -->
    <li class="form-section">
      <h4>Mecânicas Gerais</h4>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="text" name="iniciativa" placeholder="Modificador de iniciativa (ex: +3)">
      </div>

      <div class="form-row">
        <label>Sentidos:</label>
        <textarea name="sentidos" placeholder="Visão no escuro, tremorsense, percepção às cegas"></textarea>
      </div>

      <div class="form-row">
        <label>Percepção Passiva:</label>
        <input type="text" name="percepcao_passiva" placeholder="Valor de percepção passiva">
      </div>

      <div class="form-row">
        <label>Idiomas:</label>
        <input type="text" name="idiomas" placeholder="Idiomas que compreende ou fala">
      </div>

      <div class="form-row">
        <label>Forma de Comunicação:</label>
        <textarea name="forma_comunicacao" placeholder="Fala, telepatia, gestos, sinais"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIAS -->
    <li class="form-section">
      <h4>Resistências</h4>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias" placeholder="Tipos de dano reduzidos"></textarea>
      </div>

      <div class="form-row">
        <label>Imunidades:</label>
        <textarea name="imunidades" placeholder="Danos ou condições ignoradas"></textarea>
      </div>

      <div class="form-row">
        <label>Vulnerabilidades:</label>
        <textarea name="vulnerabilidades" placeholder="Danos que causam efeito ampliado"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <input type="text" name="testes_resistencia" placeholder="Ex: FOR +5, CON +4">
      </div>

      <div class="form-row">
        <label>Perícias:</label>
        <textarea name="pericias" placeholder="Ex: Furtividade +6, Percepção +4"></textarea>
      </div>
    </li>

    <!-- COMPORTAMENTO E LORE -->
    <li class="form-section">
      <h4>Comportamento e Lore</h4>

      <div class="form-row">
        <label>Origem:</label>
        <textarea name="origem" placeholder="Defina de onde vem a criatura (criação arcana, evolução natural, plano externo...)"></textarea>
      </div>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes" placeholder="O que move a criatura? Sobrevivência, dominação, vingança..."></textarea>
      </div>

      <div class="form-row">
        <label>Hábito Social:</label>
        <textarea name="habito_social" placeholder="Solitária, em bandos, hierarquia rígida"></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Como a existência dela afeta o cenário"></textarea>
      </div>
    </li>

    <!-- AÇÕES -->
    <li class="form-section">
      <h4>Ações</h4>

      <div class="form-row">
        <label>Ataques Comuns:</label>
        <textarea name="ataques_comuns" placeholder="Descreva os ataques básicos da criatura.
Ex: Mordida. +6 para acertar, alcance 1,5 m, 1 alvo. Dano: 2d6 + 4 perfurante."></textarea>
      </div>

      <div class="form-row">
        <label>Ações Especiais:</label>
        <textarea name="acoes_especiais" placeholder="Habilidades especiais que não são ataques comuns.
Ex: Uivo Aterrador (Recarga 5–6): criaturas a até 9m fazem teste de SAB CD 13 ou ficam amedrontadas."></textarea>
      </div>

      <div class="form-row">
        <label>Ações Lendárias:</label>
        <textarea name="acoes_lendarias" placeholder="Ações usadas fora do turno normal (se aplicável).
Ex: Movimento Sombrio: move-se até metade do deslocamento sem provocar ataques de oportunidade."></textarea>
      </div>
    </li>

    <!-- LORE -->
    <li class="form-section">
      <h4>Comportamento e Lore</h4>

      <div class="form-row">
        <label>Origem:</label>
        <textarea name="origem" placeholder="Defina de onde vem a criatura.
Ex: Criada por rituais druidas antigos para proteger florestas corrompidas."></textarea>
      </div>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes" placeholder="O que impulsiona suas ações?
Ex: Defender seu território, caçar por instinto ou servir a um mestre sombrio."></textarea>
      </div>

      <div class="form-row">
        <label>Hábito Social:</label>
        <textarea name="habito_social" placeholder="Como a criatura se comporta socialmente.
Ex: Solitária, vive em bandos, segue uma hierarquia alfa."></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Consequências da existência da criatura no cenário.
Ex: Vilas abandonadas, rotas comerciais bloqueadas, lendas de terror locais."></textarea>
      </div>
    </li>

    <!-- RECOMPENSAS -->
    <li class="form-section">
      <h4>Recompensas</h4>

      <div class="form-row">
        <label>Tesouro:</label>
        <textarea name="tesouro" placeholder="Itens, ouro ou artefatos obtidos ao derrotar a criatura.
Ex: 120 PO, presas encantadas, amuleto antigo."></textarea>
      </div>

      <div class="form-row">
        <label>Conhecimento Obtido:</label>
        <textarea name="conhecimento_obtido" placeholder="Informações valiosas descobertas.
Ex: Fraqueza a fogo, localização do covil, rituais antigos."></textarea>
      </div>

      <div class="form-row">
        <label>Benefícios Temporários:</label>
        <textarea name="beneficios_temporarios" placeholder="Bônus concedidos aos jogadores.
Ex: Vantagem em testes de SAB por 24h, resistência a frio temporária."></textarea>
      </div>
    </li>

    <!-- NOTAS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Notas Opcionais:</label>
        <textarea name="notas_opcionais" placeholder="Observações gerais do mestre.
Ex: Pode fugir se ficar com menos de 30% de PV."></textarea>
      </div>

      <div class="form-row">
        <label>Evolução:</label>
        <textarea name="evolucao" placeholder="Possíveis variações ou evolução da criatura.
Ex: Após consumir magia suficiente, torna-se uma versão CR 5."></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Ambiente:</label>
        <textarea name="impacto_ambiente" placeholder="Efeitos físicos ou mágicos no local.
Ex: Vegetação morta, névoa constante, distorções mágicas."></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>