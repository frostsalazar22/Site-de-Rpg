<aside class="enemy-panel">
  <div class="enemy-panel-content">
    <!-- HEADER -->
    <div class="enemy-panel-header">
      <button class="enemy-back-btn" title="Voltar">←</button>
      <span class="enemy-panel-title">Inimigos</span>
    </div>
    <!-- ABAS -->
    <div class="enemy-tabs" id="enemyTabs">
      <button class="enemy-tab active" data-tab="resumo">Resumo</button>
      <button class="enemy-tab" data-tab="inimigos">Inimigos</button>
      <button class="enemy-tab" data-tab="roteiro">Roteiro</button>
      <button class="enemy-tab" data-tab="narracao">Narração</button>
      <button class="enemy-tab" data-tab="segredos">Segredos</button>
      <button class="enemy-tab" data-tab="loot">Loot</button>
      <button class="enemy-tab" data-tab="notas">Notas</button>
    </div>
    <!-- CONTEÚDO DAS ABAS -->
    <div class="enemy-tab-content active" id="tab-resumo">
      <div class="enemy-quick-stats">
        <div class="enemy-stat-mini"><span class="label">Em campo</span><span class="value">Dinâmico</span><span class="sub">Lido diretamente do mapa</span></div>
        <div class="enemy-stat-mini warning"><span class="label">Foco</span><span class="value">Decisão</span><span class="sub">Comportamento, não ficha</span></div>
        <div class="enemy-stat-mini danger"><span class="label">Risco</span><span class="value">Cruzado</span><span class="sub">Inimigo × personagem</span></div>
        <div class="enemy-stat-mini success"><span class="label">Estado</span><span class="value">Pronto</span><span class="sub">Apoio durante a sessão</span></div>
      </div>
      <div class="enemy-card">
        <div class="enemy-card-title">Leitura do Encontro</div>
        <div class="enemy-objective"><span class="obj-tag">Objetivo</span><span class="obj-title">Saber o que os inimigos fazem agora</span>
          <p class="obj-desc">O resumo é atualizado pelo JavaScript com inimigos ativos, maior ameaça e personagem mais exposto.</p>
        </div>
        <div class="enemy-objective"><span class="obj-tag">Uso</span><span class="obj-title">Consulta rápida do Mestre</span>
          <p class="obj-desc">Sem repetir HP, CA ou atributos já disponíveis na ficha.</p>
        </div>
      </div>
      <div class="enemy-alert">
        <div class="alert-title">⚠️ Regra do painel</div>
        <p class="alert-text">O painel interpreta a ficha e transforma números em decisões: alvo provável, teste necessário, fraqueza tática e consequência.</p>
      </div>
    </div>
    <!-- ABA INIMIGOS -->
    <div class="enemy-tab-content" id="tab-inimigos">
      <div class="enemy-card">
        <div class="enemy-card-title">Ordem Tática</div>
        <div class="enemy-track" id="enemyTrack">
          <!-- JS preenche -->
        </div>
      </div>
      <div class="enemy-profile" id="enemyProfile">
        <!-- JS preenche -->
      </div>
    </div>
    <!-- ABA ROTEIRO -->
    <div class="enemy-tab-content" id="tab-roteiro">
      <div class="enemy-card">
        <div class="enemy-card-title">Roteiro Condicional</div>
        <div class="enemy-timeline">
          <div class="enemy-timeline-item"><span class="enemy-timeline-badge">Aranha</span>
            <div class="enemy-timeline-title">Reaja ao posicionamento</div>
            <ul class="enemy-timeline-list">
              <li>Se alguém ficar isolado: muda o foco para essa presa.</li>
              <li>Se prender alguém: tenta afastá-lo do grupo.</li>
              <li>Se queimarem as teias: procura outra rota de caça.</li>
            </ul>
          </div>
          <div class="enemy-timeline-item danger"><span class="enemy-timeline-badge">Dragão</span>
            <div class="enemy-timeline-title">Controle o campo</div>
            <ul class="enemy-timeline-list">
              <li>Se 2+ personagens se agruparem: procura ângulo para o sopro.</li>
              <li>Se alguém se isolar: ameaça esse alvo sem abandonar o centro.</li>
              <li>Se o grupo se espalhar: corta rotas e força reposicionamento.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- ABA NARRAÇÃO -->
    <div class="enemy-tab-content" id="tab-narracao">
      <div class="enemy-card">
        <div class="enemy-card-title">Narração e Telegraph</div>
        <div class="enemy-quote">
          <div class="quote-tag">Aranha Gigante — teia</div>
          <p class="quote-text">“Ela abaixa o corpo e alinha o abdômen diretamente com a presa, como se estivesse calculando a trajetória.”</p>
        </div>
        <div class="enemy-quote">
          <div class="quote-tag">Dragão Ancião — sopro</div>
          <p class="quote-text">“O peito infla, as escamas do pescoço aquecem e fumaça começa a escapar entre as presas.”</p>
        </div>
        <div class="enemy-quote">
          <div class="quote-tag">Fraqueza descoberta</div>
          <p class="quote-text">“As chamas percorrem a teia e ela se contrai quase instantaneamente, abrindo espaço onde antes havia uma prisão pegajosa.”</p>
        </div>
      </div>
    </div>
    <!-- ABA SEGREDOS -->
    <div class="enemy-tab-content" id="tab-segredos">
      <div class="enemy-card">
        <div class="enemy-card-title">Segredos dos Inimigos</div>
        <div class="enemy-secret">
          <div class="enemy-secret-header" onclick="toggleSecret(this)">
            <div><span class="enemy-secret-label">🔒 Aranha Gigante</span>
              <div class="enemy-secret-title">Caça para capturar</div>
            </div><button class="enemy-secret-toggle">▼</button>
          </div>
          <div class="enemy-secret-body">
            <div class="enemy-secret-section">
              <div class="sec-label">Segredo</div>
              <p class="sec-text">Ela prioriza levar presas vivas para o ninho em vez de lutar até a morte.</p>
            </div>
            <div class="enemy-secret-section">
              <div class="sec-label">Pista</div>
              <p class="sec-text">Quando imobiliza alguém, tenta criar distância em vez de continuar atacando.</p>
            </div>
            <div class="enemy-secret-section">
              <div class="sec-label">Como descobrir</div>
              <p class="sec-text">Observar duas ações consecutivas ou investigar o ninho e as vítimas envoltas em teia.</p>
            </div>
            <div class="enemy-secret-section">
              <div class="sec-label">Consequência</div>
              <p class="sec-text">Os jogadores podem usar uma presa falsa ou bloquear a rota do ninho para mudar o comportamento das aranhas.</p>
            </div>
          </div>
        </div>
        <div class="enemy-secret">
          <div class="enemy-secret-header" onclick="toggleSecret(this)">
            <div><span class="enemy-secret-label">🔒 Dragão Ancião</span>
              <div class="enemy-secret-title">Protege algo, não apenas o território</div>
            </div><button class="enemy-secret-toggle">▼</button>
          </div>
          <div class="enemy-secret-body">
            <div class="enemy-secret-section">
              <div class="sec-label">Segredo</div>
              <p class="sec-text">Seu objetivo real é impedir que qualquer criatura alcance a câmara atrás do altar.</p>
            </div>
            <div class="enemy-secret-section">
              <div class="sec-label">Pista</div>
              <p class="sec-text">Ele reposiciona o corpo para bloquear a mesma direção mesmo quando isso não é a melhor opção ofensiva.</p>
            </div>
            <div class="enemy-secret-section">
              <div class="sec-label">Como descobrir</div>
              <p class="sec-text">Percepção do padrão de movimento ou tentativa de contornar sua posição.</p>
            </div>
            <div class="enemy-secret-section">
              <div class="sec-label">Consequência</div>
              <p class="sec-text">O grupo pode forçá-lo a escolher entre perseguir personagens e continuar protegendo a passagem.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ABA LOOT -->
    <div class="enemy-tab-content" id="tab-loot">
      <div class="enemy-card">
        <div class="enemy-card-title">Loot e Localização</div>
        <div class="enemy-loot-group">
          <label class="enemy-loot-item"><input type="checkbox" /><span class="loot-name">Glândula de veneno — corpo da Aranha Gigante</span></label>
          <label class="enemy-loot-item"><input type="checkbox" /><span class="loot-name">Seda resistente — ninho / teias intactas</span></label>
          <label class="enemy-loot-item"><input type="checkbox" /><span class="loot-name">Escama dracônica — área onde o Dragão foi ferido</span></label>
          <label class="enemy-loot-item"><input type="checkbox" /><span class="loot-name">Relíquia antiga — câmara protegida pelo Dragão</span></label>
        </div>
      </div>
      <div class="enemy-consequence">
        <div class="cons-title">Se ignorarem a área</div>
        <ul>
          <li>As aranhas podem reconstruir as rotas de teia.</li>
          <li>O conteúdo da câmara continua protegido.</li>
          <li>O mestre mantém esses elementos como consequência futura, sem transformar loot em recompensa automática.</li>
        </ul>
      </div>
    </div>
    <!-- ABA NOTAS -->
    <div class="enemy-tab-content" id="tab-notas">
      <div class="enemy-card">
        <div class="enemy-card-title">Anotações do Mestre</div>
        <label class="enemy-notes-label" for="enemyNotes">Notas privadas</label>
        <textarea class="enemy-notes-textarea" id="enemyNotes" placeholder="Exemplo: se pouparem o Orc, ele pode virar aliado temporário e revelar a localização do culto..."></textarea>
        <div class="enemy-notes-footer">
          <span class="status" id="notesStatus">Notas salvas localmente.</span>
          <button class="clear-btn" id="clearNotes">Limpar</button>
        </div>
      </div>
    </div>
    <!-- FOOTER -->
    <div class="enemy-panel-footer">
      <button class="theme-toggle-btn" id="themeToggleBtn" title="Alternar tema">
        <span class="theme-icon" id="themeIcon">🌙</span>
        <span id="themeLabel">DarkBlue</span>
      </button>
    </div>
  </div>
</aside>