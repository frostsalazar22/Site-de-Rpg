<link rel="stylesheet" href="{{ asset('css/formulario/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_reference_escuro.css' : 'painel_reference_claro.css')) }}"> 

<aside class="reference-panel">

  <!-- ================= FERRAMENTAS ================= -->
  <div class="panel-toolbar">

    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Buscar por nome, tipo, tamanho ou CR..." autocomplete="off">
    </div>

    <div class="filters">

      <select id="filterCategory">
        <option value="todos">Todos</option>
        <option value="criatura">Criatura</option>
        <option value="equipamento">Equipamento</option>
        <option value="personagem">Personagem</option>
        <option value="magia">Magia</option>
        <option value="habilidade">Habilidade</option>
        <option value="cenario">Cenário</option>
      </select>

      <!-- Filtros Dinâmicos (mudam conforme categoria) -->
      <select id="filterDynamic1">
        <option value="">Filtro 1</option>
      </select>

      <select id="filterDynamic2">
        <option value="">Filtro 2</option>
      </select>

      <select id="filterDynamic3">
        <option value="">Filtro 3</option>
      </select>
    </div>
  </div>

  <!-- ================= CONTEÚDO ================= -->
  <div class="panel-content">

    <!-- ================= LISTA ================= -->
    <section id="listView">
      <ul class="creature-list" id="creatureList">
        <!-- Renderizado pelo JavaScript -->
      </ul>
    </section>

    <!-- ================= COMPARAÇÃO ================= -->
    <section class="compare-view" id="compareView">
      <header class="compare-header">
        <button class="back-btn" id="backCompareBtn">← Voltar</button>
        <h3>Comparação Técnica</h3>
      </header>

      <div class="compare-images">
        <img id="compareImgA">
        <img id="compareImgB">
      </div>

      <div class="compare-table" id="compareTable"></div>
    </section>

    <!-- ================= PERFIL ================= -->
    <section class="creature-profile" id="profileView" style="display:none">

      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>

        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Copiar dados para o formulário">📌 Usar como Base</button>
          <button class="icon-btn" id="compareBtn" title="Comparar criatura">⚖ Comparar</button>
        </div>
      </div>

      <!-- ===== CAPA ===== -->
      <div class="creature-cover">
        <img id="cImage">
        <div class="cover-overlay">
          <h3 id="cName"></h3>
          <span id="cType"></span>
          <span class="cr-badge" id="cCR">CR 0</span>
        </div>
      </div>

      <!-- ===== INFO RÁPIDA ===== -->
      <div class="info-grid">
        <div><strong>Tamanho</strong><span id="cSize"></span></div>
        <div><strong>Alinhamento</strong><span id="cAlign"></span></div>
        <div><strong>Categoria de Perigo</strong><span id="cCategoryDanger"></span></div>
      </div>

      <!-- ===== CARACTERÍSTICAS FÍSICAS ===== -->
      <div class="block">
        <h4>⚔️ Características Físicas</h4>
        <div class="detail-row"><strong>Velocidade:</strong> <span id="cSpeed"></span></div>
        <div class="detail-row"><strong>Peso/Altura:</strong> <span id="cWeightHeight"></span></div>
        <div class="detail-row"><strong>Aparência:</strong> <span id="cAppearance"></span></div>
        <div class="detail-row compact-hide"><strong>Presença:</strong> <span id="cEnvironment"></span></div>
        <div class="detail-row compact-hide"><strong>Localização Preferida:</strong> <span id="cLocation"></span></div>
      </div>

      <!-- ===== ATRIBUTOS ===== -->
      <div class="block">
        <h4>📊 Atributos</h4>
        <div class="stats-grid" id="cStats"></div>
      </div>

      <!-- ===== MECÂNICAS GERAIS ===== -->
      <div class="block">
        <h4>🔍 Mecânicas Gerais</h4>
        <div class="detail-row"><strong>Iniciativa:</strong> <span id="cInitiative"></span></div>
        <div class="detail-row"><strong>Sentidos:</strong> <span id="cSenses"></span></div>
        <div class="detail-row"><strong>Percepção Passiva:</strong> <span id="cPassivePerception"></span></div>
        <div class="detail-row"><strong>Idiomas:</strong> <span id="cLanguages"></span></div>
        <div class="detail-row"><strong>Comunicação:</strong> <span id="cCommunication"></span></div>
      </div>

      <!-- ===== RESISTÊNCIAS E PERÍCIAS ===== -->
      <div class="block">
        <h4>🛡️ Resistências e Perícias</h4>
        <div class="detail-row"><strong>Resistências:</strong> <span id="cResistances"></span></div>
        <div class="detail-row"><strong>Imunidades:</strong> <span id="cImmunities"></span></div>
        <div class="detail-row"><strong>Vulnerabilidades:</strong> <span id="cVulnerabilities"></span></div>
        <div class="detail-row compact-hide"><strong>Testes de Resistência:</strong> <span id="cSavingThrows"></span></div>
        <div class="detail-row compact-hide"><strong>Perícias:</strong> <span id="cSkills"></span></div>
      </div>

      <!-- Bloco de Combate removido (campos não existem na migração) -->

      <!-- ===== HABILIDADES ===== -->
      <div class="block">
        <h4>🎯 Habilidades e Ações</h4>
        <ul class="ability-list" id="cAbilities"></ul>
      </div>

      <!-- ===== COMPORTAMENTO ===== -->
      <div class="block compact-hide">
        <h4>📖 Comportamento</h4>
        <div class="detail-row"><strong>Origem:</strong> <span id="cOrigin"></span></div>
        <div class="detail-row"><strong>Motivações:</strong> <span id="cMotivations"></span></div>
        <div class="detail-row"><strong>Hábitos Sociais:</strong> <span id="cSocialHabit"></span></div>
        <div class="detail-row"><strong>Impacto no Mundo:</strong> <span id="cWorldImpact"></span></div>
      </div>

      <!-- ===== RECOMPENSAS ===== -->
      <div class="block compact-hide">
        <h4>💎 Recompensas</h4>
        <div class="detail-row"><strong>Tesouro:</strong> <span id="cTreasure"></span></div>
        <div class="detail-row"><strong>Conhecimento:</strong> <span id="cKnowledge"></span></div>
        <div class="detail-row"><strong>Benefícios Temporários:</strong> <span id="cTemporaryBenefits"></span></div>
      </div>

      <!-- ===== NOTAS FINAIS ===== -->
      <div class="block compact-hide">
        <h4>📝 Notas Finais</h4>
        <div class="detail-row"><strong>Observações:</strong> <span id="cOptionalNotes"></span></div>
        <div class="detail-row"><strong>Evolução:</strong> <span id="cEvolution"></span></div>
        <div class="detail-row"><strong>Impacto Ambiental:</strong> <span id="cEnvironmentImpact"></span></div>
      </div>

    </section>

  </div>
</aside>
