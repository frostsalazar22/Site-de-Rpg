<link rel="stylesheet" href="{{ asset('css/formulario/painel_reference.css') }}">

<aside class="reference-panel">

  <!-- ================= FERRAMENTAS ================= -->
  <div class="panel-toolbar">

    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Buscar por nome, tipo, elemento ou CR..." autocomplete="off">
    </div>

    <div class="filters">
      <select id="filterType">
        <option value="">Tipo</option>
        <option value="dragão">Dragão</option>
        <option value="elemental">Elemental</option>
        <option value="demônio">Demônio</option>
        <option value="aberração">Aberração</option>
        <option value="morto-vivo">Morto-vivo</option>
        <option value="besta">Besta</option>
        <option value="humanoide">Humanoide</option>
        <option value="gigante">Gigante</option>
        <option value="celestial">Celestial</option>
        <option value="construto">Construto</option>
        <option value="monstruosidade">Monstruosidade</option>
        <option value="fada">Fada</option>
      </select>

      <select id="filterElement">
        <option value="">Elemento</option>
        <option value="fogo">Fogo</option>
        <option value="gelo">Gelo</option>
        <option value="sombras">Sombras</option>
        <option value="psíquico">Psíquico</option>
        <option value="terra">Terra</option>
        <option value="água">Água</option>
        <option value="veneno">Veneno</option>
        <option value="natureza">Natureza</option>
        <option value="luz sombria">Luz Sombria</option>
        <option value="metal">Metal</option>
        <option value="necromancia">Necromancia</option>
        <option value="nenhum">Nenhum</option>
      </select>

      <select id="filterSize">
        <option value="">Tamanho</option>
        <option value="pequeno">Pequeno</option>
        <option value="médio">Médio</option>
        <option value="grande">Grande</option>
        <option value="enorme">Enorme</option>
      </select>

      <select id="filterCR">
        <option value="">CR</option>
        <option value="1-5">1–5</option>
        <option value="6-10">6–10</option>
        <option value="11-15">11–15</option>
        <option value="16+">16+</option>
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
          <button class="icon-btn" id="setBaseBtn" title="Usar criatura como base">📌</button>
          <button class="icon-btn" id="compareBtn" title="Comparar criatura">⚖</button>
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
        <div><strong>Elemento</strong><span id="cElement"></span></div>
        <div><strong>Tamanho</strong><span id="cSize"></span></div>
        <div><strong>Alinhamento</strong><span id="cAlign"></span></div>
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

      <!-- ===== COMBATE E STATUS ===== -->
      <div class="block">
        <h4>⚡ Combate e Status</h4>
        <div class="detail-row"><strong>Pontos de Vida:</strong> <span id="cHitPoints"></span></div>
        <div class="detail-row"><strong>Classe de Armadura:</strong> <span id="cArmorClass"></span></div>
        <div class="detail-row"><strong>Reações:</strong> <span id="cReactions"></span></div>
        <div class="detail-row"><strong>Condições Impostas:</strong> <span id="cInflictedConditions"></span></div>
      </div>

      <!-- ===== HABILIDADES ===== -->
      <div class="block">
        <h4>🎯 Habilidades e Ações</h4>
        <ul class="ability-list" id="cAbilities"></ul>
      </div>

      <!-- ===== COMPORTAMENTO E LORE ===== -->
      <div class="block compact-hide">
        <h4>📖 Comportamento e Lore</h4>
        <div class="detail-row"><strong>Origem:</strong> <span id="cOrigin"></span></div>
        <div class="detail-row"><strong>Motivações:</strong> <span id="cMotivations"></span></div>
        <div class="detail-row"><strong>Hábitos Sociais:</strong> <span id="cSocialHabit"></span></div>
        <div class="detail-row"><strong>Impacto no Mundo:</strong> <span id="cWorldImpact"></span></div>
        <div class="lore-text">
          <p id="cLore"></p>
        </div>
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
