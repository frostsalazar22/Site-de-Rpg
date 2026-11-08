<aside class="char-panel">
  <div class="char-panel-content">
    <!-- HEADER -->
    <div class="char-panel-header">
      <button class="char-back-btn" title="Voltar">←</button>
      <span class="char-panel-title">Personagens</span>
    </div>
    <!-- ABAS -->
    <div class="char-tabs" id="charTabs">
      <button class="char-tab active" data-tab="resumo">Resumo</button>
      <button class="char-tab" data-tab="personagens">Dossiê</button>
      <button class="char-tab" data-tab="recursos">Recursos</button>
      <button class="char-tab" data-tab="historia">História</button>
      <button class="char-tab" data-tab="relacoes">Relações</button>
      <button class="char-tab" data-tab="alertas">Alertas</button>
      <button class="char-tab" data-tab="notas">Notas</button>
    </div>
    <!-- CONTEÚDO DAS ABAS -->
    <!-- ABA RESUMO -->
    <div class="char-tab-content active" id="tab-resumo">
      <div class="char-quick-stats">
        <div class="char-stat-mini"><span class="label">Dossiês</span><span class="value">3</span><span class="sub">Thorin, Lyralei, Pip</span></div>
        <div class="char-stat-mini warning"><span class="label">Leitura</span><span class="value">Tática</span><span class="sub">Sem repetir ficha</span></div>
        <div class="char-stat-mini danger"><span class="label">Risco</span><span class="value">Dinâmico</span><span class="sub">Cruzado com inimigos</span></div>
        <div class="char-stat-mini success"><span class="label">Uso</span><span class="value">Mestre</span><span class="sub">Durante a sessão</span></div>
      </div>
      <div class="char-card">
        <div class="char-card-title">Leitura do Grupo</div>
        <div class="char-note"><strong>Thorin — linha de frente.</strong>
          <p>Confiável sob pressão física; force decisões de posicionamento em vez de simplesmente aumentar dano.</p>
        </div>
        <div class="char-note"><strong>Lyralei — controle mágico.</strong>
          <p>Perigosa com distância e preparação; aproximação rápida, agarrões e testes físicos criam pressão real.</p>
        </div>
        <div class="char-note"><strong>Pip — mobilidade e infiltração.</strong>
          <p>Brilha quando encontra brechas; veneno, aprisionamento e rotas bloqueadas são ameaças relevantes.</p>
        </div>
      </div>
      <div class="char-card">
        <div class="char-card-title">Regra do Dossiê</div>
        <div class="char-note"><strong>Transforme atributo em decisão.</strong>
          <p>Em vez de mostrar FOR, DES ou CON, o painel informa quais testes são confiáveis, quais são vulneráveis e qual inimigo pressiona melhor cada personagem.</p>
        </div>
      </div>
    </div>
    <!-- ABA DOSSIÊ -->
    <div class="char-tab-content" id="tab-personagens">
      <div class="char-card">
        <div class="char-card-title">Selecionar Personagem</div>
        <div class="char-track" id="charTrack">
          <!-- JS preenche -->
        </div>
      </div>
      <div class="char-profile" id="charProfile">
        <!-- JS preenche -->
      </div>
    </div>
    <!-- ABA RECURSOS -->
    <div class="char-tab-content" id="tab-recursos">
      <div class="char-card">
        <div class="char-card-title">Recursos que Mudam Decisões</div>
        <div class="char-resource-card">
          <div class="res-name">🛡️ Thorin Forjaférrea</div>
          <ul class="char-resource-list">
            <li><strong>Proteção:</strong> Guardião melhora a defesa de aliados próximos.</li>
            <li><strong>Uso do Mestre:</strong> ameaçar dois pontos ao mesmo tempo força uma escolha real.</li>
          </ul>
        </div>
        <div class="char-resource-card">
          <div class="res-name">✨ Lyralei Luaverde</div>
          <ul class="char-resource-list">
            <li><strong>Controle:</strong> possui magia de área e reação defensiva.</li>
            <li><strong>Uso do Mestre:</strong> telegraphe ataques grandes para que posicionamento e recursos importem.</li>
          </ul>
        </div>
        <div class="char-resource-card">
          <div class="res-name">🗡️ Pip Dedosligeiros</div>
          <ul class="char-resource-list">
            <li><strong>Mobilidade:</strong> funciona melhor com cobertura e brechas.</li>
            <li><strong>Uso do Mestre:</strong> coloque rotas, mecanismos e objetos que possam ser explorados durante o combate.</li>
          </ul>
        </div>
      </div>
    </div>
    <!-- ABA HISTÓRIA -->
    <div class="char-tab-content" id="tab-historia">
      <div class="char-card">
        <div class="char-card-title">Ganchos Durante a Sessão</div>
        <div class="char-timeline">
          <div class="char-timeline-item"><span class="char-timeline-badge">Thorin</span>
            <div class="char-timeline-title">Escolha de proteção</div>
            <p class="char-timeline-text"><strong>Cena:</strong> dois aliados ameaçados em pontos diferentes obrigam o tanque a escolher onde manter a linha.</p>
          </div>
          <div class="char-timeline-item"><span class="char-timeline-badge">Lyralei</span>
            <div class="char-timeline-title">Conhecimento sob pressão</div>
            <p class="char-timeline-text"><strong>Cena:</strong> uma pista arcana aparece durante o perigo, mas exige posição ou ação que custa segurança.</p>
          </div>
          <div class="char-timeline-item"><span class="char-timeline-badge">Pip</span>
            <div class="char-timeline-title">Brecha inesperada</div>
            <p class="char-timeline-text"><strong>Cena:</strong> uma rota lateral, fechadura ou mecanismo permite alterar o campo sem depender apenas de dano.</p>
          </div>
        </div>
      </div>
    </div>
    <!-- ABA RELAÇÕES -->
    <div class="char-tab-content" id="tab-relacoes">
      <div class="char-card">
        <div class="char-card-title">Relações Úteis ao Mestre</div>
        <div class="char-rel-card">
          <div class="rel-name">🛡️ Thorin</div>
          <p class="rel-entry">Protege aliados naturalmente; inimigos inteligentes podem explorar essa responsabilidade.</p>
        </div>
        <div class="char-rel-card">
          <div class="rel-name">✨ Lyralei</div>
          <p class="rel-entry">Depende de espaço e proteção; ameaças à retaguarda alteram imediatamente suas prioridades.</p>
        </div>
        <div class="char-rel-card">
          <div class="rel-name">🗡️ Pip</div>
          <p class="rel-entry">Cria oportunidades quando o grupo chama atenção; funciona como peça de flanco e objetivo secundário.</p>
        </div>
      </div>
    </div>
    <!-- ABA ALERTAS -->
    <div class="char-tab-content" id="tab-alertas">
      <div class="char-card">
        <div class="char-card-title">Alertas do Mestre</div>
        <div class="char-alert-list">
          <label class="char-alert-item"><input type="checkbox" /><span class="alert-text">⚠️ Não use o painel como segunda ficha: consulte apenas o que muda sua decisão.</span></label>
          <label class="char-alert-item"><input type="checkbox" /><span class="alert-text">⚠️ Lyralei é mais exposta quando inimigos alcançam a retaguarda ou exigem testes físicos.</span></label>
          <label class="char-alert-item"><input type="checkbox" /><span class="alert-text">⚠️ Pip perde grande parte da vantagem se ficar preso, envenenado ou sem rota de fuga.</span></label>
          <label class="char-alert-item"><input type="checkbox" /><span class="alert-text">⚠️ Thorin deve ser pressionado por escolhas de proteção, não apenas por números maiores.</span></label>
        </div>
      </div>
    </div>
    <!-- ABA NOTAS -->
    <div class="char-tab-content" id="tab-notas">
      <div class="char-card">
        <div class="char-card-title">Anotações do Mestre</div>
        <label class="char-notes-label" for="charNotes">Notas privadas</label>
        <textarea class="char-notes-textarea" id="charNotes" placeholder="Exemplo: lembrar que Frost precisa encontrar alguém que reconheça a marca..."></textarea>
        <div class="char-notes-footer">
          <span class="status" id="notesStatusChar">Notas salvas localmente.</span>
          <button class="clear-btn" id="clearNotesChar">Limpar</button>
        </div>
      </div>
    </div>
    <!-- FOOTER -->
    <div class="char-panel-footer">
      <button class="theme-toggle-btn" id="themeToggleBtn" title="Alternar tema">
        <span class="theme-icon" id="themeIcon">🌙</span>
        <span id="themeLabel">DarkBlue</span>
      </button>
    </div>
  </div>
</aside>