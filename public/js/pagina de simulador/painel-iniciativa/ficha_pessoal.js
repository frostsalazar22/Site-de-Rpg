// Ficha pessoal importada da escolha autorizada no servidor. Sem dados de demonstração.
(() => {
  'use strict';
  let sheet = window.PERSONAL_SHEET;
  let selectedItemId = null;
  let busy = false;
  let polling = false;
  let chart;
  let notesDirty = false;
  const $ = id => document.getElementById(id);
  const labels = { nome:'Nome', name:'Nome', classe:'Classe', class:'Classe', nivel:'Nível', level:'Nível', raca:'Raça',
    forca:'Força', destreza:'Destreza', constituicao:'Constituição', inteligencia:'Inteligência', sabedoria:'Sabedoria', carisma:'Carisma',
    hp:'HP atual', maxHp:'HP máximo', pontos_vida_atual:'HP atual', pontos_vida_max:'HP máximo',
    habilidades_ativas:'Habilidades ativas', habilidades_passivas:'Habilidades passivas', 'talentos_proficiências':'Talentos e proficiências',
    'traços_personalidade':'Traços de personalidade', slots_magia:'Espaços de magia cadastrados',
    magias_conhecidas:'Magias conhecidas', magias_preparadas:'Magias preparadas', atributo_conjurador:'Atributo conjurador', cd_magia:'CD de magia',
    acao_principal:'Ação principal', acao_bonus:'Ação bônus', reacao:'Reação', ataques_magias:'Ataques e magias', tipos_dano:'Tipos de dano',
    resistencias:'Resistências', fraquezas:'Fraquezas', testes_resistencia:'Testes de resistência', condicoes_atuais:'Condições atuais',
    moedas:'Moedas', peso_carga:'Peso e carga', recursos:'Recursos', recursos_descanso:'Recursos de descanso', experiencia:'Experiência' };
  const text = value => value === null || value === undefined || value === '' ? '—' : (typeof value === 'object' ? JSON.stringify(value,null,2) : String(value));
  const status = (message,error=false) => { const el=$('sheet-status'); el.textContent=message; el.hidden=!message; el.style.color=error?'#dc6464':''; };
  const sectionFields = (id,keys) => {
    const container=$(id);container.replaceChildren();let count=0;
    keys.forEach(key=>{
      const value=sheet.source[key];if(value===null || value===undefined || value==='')return;
      const row=document.createElement('div');row.className='imported-field';
      const label=document.createElement('strong');label.className='imported-label';label.textContent=labels[key] || key.replaceAll('_',' ');
      const data=document.createElement('pre');data.className='imported-value';data.textContent=text(value);
      row.append(label,data);container.appendChild(row);count++;
    });
    if(!count)container.textContent='Não informado na ficha de origem.';
  };
  function renderItemDetails() {
    const item=sheet?.state.items.find(item=>item.id===selectedItemId);
    $('item-details-section').hidden=!item;
    if(!item)return;
    $('item-name').textContent=`${item.name} · ${item.quantity} unidade(s)`;
    $('item-description').textContent=item.description || 'Sem descrição adicional.';
    $('item-extra').replaceChildren();
    if(item.weight!==null){const p=document.createElement('p');p.textContent=`Peso cadastrado: ${text(item.weight)}`;$('item-extra').appendChild(p);}
    const details=document.createElement('pre');details.className='imported-value';details.textContent=text(item.details);$('item-extra').appendChild(details);
    $('equip-btn').disabled=busy || item.quantity<1 || item.equipped;
    $('store-btn').disabled=busy || !item.equipped;
    $('consume-btn').hidden=!item.consumable;
    $('consume-btn').disabled=busy || !item.consumable || item.quantity<1;
  }
  function renderInventory() {
    ['equipped-items','backpack-items'].forEach(id=>$(id).replaceChildren());
    sheet.state.items.filter(item=>item.quantity>0).forEach(item=>{
      const card=document.createElement('button');card.type='button';card.className=`item-card ${item.equipped?'equipped-item':''} ${item.id===selectedItemId?'selected':''}`;
      card.dataset.itemId=item.id;
      const image=document.createElement('img');image.src=item.image;image.alt='';
      const title=document.createElement('strong');title.textContent=item.name;
      const quantity=document.createElement('span');quantity.textContent=`${item.quantity} unidade(s)`;
      card.append(image,title,quantity);
      card.onclick=()=>{selectedItemId=item.id;renderInventory();};
      $(item.equipped?'equipped-items':'backpack-items').appendChild(card);
    });
    ['equipped-items','backpack-items'].forEach(id=>{if(!$(id).children.length)$(id).textContent='Nenhum item nesta seção.';});
    $('item-log').replaceChildren();
    sheet.state.itemLog.slice().reverse().forEach(entry=>{const li=document.createElement('li');li.textContent=entry.text;$('item-log').appendChild(li);});
    renderItemDetails();
  }
  function renderSlots() {
    $('spell-slots').replaceChildren();
    sheet.state.slots.forEach(slot=>{
      const row=document.createElement('div');row.className='spell-slot-control';
      const label=document.createElement('span');label.textContent=`Nível ${slot.level}: ${slot.total-slot.used} / ${slot.total} disponíveis`;
      const button=document.createElement('button');button.type='button';button.textContent='Usar espaço';button.disabled=busy || slot.used>=slot.total;
      button.onclick=()=>command('slot',{level:slot.level});row.append(label,button);$('spell-slots').appendChild(row);
    });
    if(!sheet.state.slots.length)$('spell-slots').textContent='Nenhum espaço estruturado cadastrado. Consulte os dados de magia abaixo.';
    $('reset-slots').hidden=!sheet.state.slots.length;
  }
  function render() {
    $('sheet-empty').hidden=Boolean(sheet);$('sheet-layout').hidden=!sheet;
    if(!sheet)return;
    document.title=`Ficha pessoal — ${sheet.name}`;
    document.querySelectorAll('[data-character-name]').forEach(el=>el.textContent=sheet.name);
    document.querySelectorAll('[data-field]').forEach(el=>el.textContent=text(sheet[el.dataset.field]));
    document.querySelectorAll('[data-source]').forEach(el=>el.textContent=text(sheet.source[el.dataset.source]));
    $('character-avatar').src=sheet.image;
    $('attributes-grid').replaceChildren();
    Object.entries(sheet.attrs).forEach(([name,value])=>{
      const box=document.createElement('div');box.className='attr';
      [['lbl',name],['v',text(value)],['m',value===null?'—':String(Math.floor((Number(value)-10)/2))]].forEach(([cls,value])=>{const el=document.createElement('div');el.className=cls;el.textContent=value;box.appendChild(el);});
      $('attributes-grid').appendChild(box);
    });
    $('combat-stats').replaceChildren();
    Object.entries({'CA':sheet.armor,'Iniciativa':sheet.initiative,'Deslocamento':sheet.speed,'HP atual':sheet.state.hp,'HP máximo':sheet.maxHp,'Proficiência':sheet.source.bonus_proficiencia}).forEach(([name,value])=>{
      const box=document.createElement('div');box.className='combat-box';box.textContent=name;
      const number=document.createElement('div');number.className='big';number.textContent=text(value);box.appendChild(number);$('combat-stats').appendChild(box);
    });
    if(document.activeElement!==$('hp-current'))$('hp-current').value=sheet.state.hp ?? '';
    $('hp-current').max=sheet.maxHp ?? '';
    $('hp-form').hidden=sheet.maxHp===null;
    if(!notesDirty){$('personal-notes').value=sheet.state.notes;$('personal-traits').value=sheet.state.traits;}
    sectionFields('combat-fields',['acao_principal','acao_bonus','reacao','ataques_magias','actions','tipos_dano','resistencias','fraquezas','testes_resistencia','condicoes_atuais','status']);
    sectionFields('abilities-fields',['habilidades_ativas','habilidades_passivas','talentos_proficiências','habilidade_assinatura','recursos_descanso','traços_personalidade']);
    sectionFields('spell-list',['magias_conhecidas','magias_preparadas','atributo_conjurador','cd_magia','slots_magia']);
    sectionFields('economy-fields',['moedas','peso_carga','recursos']);
    sectionFields('source-fields',Object.keys(sheet.source).filter(key=>!['user_id','created_at','updated_at'].includes(key)));
    renderInventory();renderSlots();
    renderAttributeChart();
  }
  function renderAttributeChart() {
    if (!sheet) return;
    const canvas = $('radarChart');
    const context = canvas.getContext('2d');
    if (!window.Chart || !context) { canvas.parentElement.hidden = true; return; }
    canvas.parentElement.hidden = false;
    // Ordem fixa: cada número acompanha o atributo correto, inclusive após trocar de ficha.
    const attributes = ['FOR', 'DES', 'CON', 'INT', 'SAB', 'CAR'];
    const values = attributes.map(key => {
      const value = sheet.attrs[key];
      return value === null || value === undefined || value === '' || !Number.isFinite(Number(value)) ? null : Number(value);
    });
    const dark = document.documentElement.dataset.theme === 'dark';
    const foreground = dark ? '#dce8f1' : '#24364b';
    const muted = dark ? '#a9bac9' : '#526477';
    const grid = dark ? 'rgba(169,186,201,.24)' : 'rgba(82,100,119,.24)';
    const accent = dark ? '#4ea3d6' : '#0047ab';
    const upper = Math.max(20, Math.ceil(Math.max(0, ...values.filter(v => v !== null)) / 5) * 5);
    canvas.setAttribute('aria-label', 'Atributos de ' + sheet.name + ': ' + attributes.map((key, i) => key + ' ' + text(values[i])).join(', '));
    const radialScale = {
      beginAtZero: true, suggestedMin: 0, suggestedMax: upper,
      grid: { color: grid }, angleLines: { color: grid },
      // Sem os retângulos brancos padrão atrás dos números da escala.
      ticks: { color: muted, showLabelBackdrop: false, precision: 0, maxTicksLimit: 5, font: { size: 11 },
        callback: (value, index, ticks) => index === ticks.length - 1 ? '' : value },
      pointLabels: {
        color: foreground, padding: 14, font: { size: 12, weight: '600', lineHeight: 1.4 },
        callback: (label, index) => [label, text(values[index])],
      },
    };
    if (chart) {
      chart.data.labels = attributes;
      Object.assign(chart.data.datasets[0], { label: sheet.name, data: values, borderColor: accent, pointBackgroundColor: accent });
      chart.options.scales.r = radialScale;
      chart.update('none');
    } else {
      chart = new window.Chart(context, {
        type: 'radar',
        data: { labels: attributes, datasets: [{
          label: sheet.name, data: values, borderColor: accent,
          backgroundColor: 'rgba(78,163,214,.12)', borderWidth: 2,
          pointRadius: 3, pointHoverRadius: 5, pointBackgroundColor: accent,
        }] },
        options: {
          responsive: true, maintainAspectRatio: false, animation: false,
          layout: { padding: 12 }, plugins: { legend: { display: false } }, scales: { r: radialScale },
        },
      });
    }
  }

  async function poll() {
    if(busy || polling)return;polling=true;
    try {
      const response=await fetch(window.PERSONAL_ROUTES.data,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});
      const data=await response.json();if(!response.ok)throw new Error(data.message || 'Acesso à ficha indisponível.');
      if(sheet && data.sheet && sheet.id===data.sheet.id && (data.sheet.version<sheet.version || (data.sheet.version===sheet.version && data.sheet.boardVersion<sheet.boardVersion)))return;
      const changed=JSON.stringify(sheet)!==JSON.stringify(data.sheet);
      if(sheet && data.sheet && sheet.id!==data.sheet.id)notesDirty=false;
      sheet=data.sheet;
      if(changed)render();
      status(sheet?'':'Escolha um personagem ou aguarde uma atribuição do mestre.');
    } catch(error){status(error.message,true);}finally{polling=false;}
  }
  async function command(action,payload={}) {
    if(busy || !sheet)return;
    busy=true;status('Salvando alteração...');renderItemDetails();renderSlots();
    document.querySelectorAll('#hp-form button, #notes-form button').forEach(button=>button.disabled=true);
    try {
      const response=await fetch(window.PERSONAL_ROUTES.command,{method:'POST',credentials:'same-origin',
        headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
        body:JSON.stringify({action,...payload,sheet_id:sheet.id,version:sheet.version})});
      const data=await response.json();
      if(!response.ok)throw new Error(Object.values(data.errors || {}).flat().join(' ') || data.message || 'Não foi possível salvar.');
      sheet=data.sheet;if(action==='notes')notesDirty=$('personal-notes').value!==(payload.notes ?? '') || $('personal-traits').value!==(payload.traits ?? '');
      render();status('Alteração salva nesta sessão.');
    } catch(error){status(error.message,true);}finally{busy=false;renderItemDetails();if(sheet)renderSlots();document.querySelectorAll('#hp-form button, #notes-form button').forEach(button=>button.disabled=false);}
  }
  document.addEventListener('DOMContentLoaded',()=>{
    document.querySelectorAll('.tab').forEach(button=>button.onclick=()=>{
      document.querySelectorAll('.tab').forEach(tab=>{tab.classList.toggle('active',tab===button);tab.setAttribute('aria-selected',String(tab===button));});
      document.querySelectorAll('.tab-panel').forEach(panel=>panel.hidden=panel.id!==button.dataset.tab);
      if(chart)chart.resize();
    });
    $('notes-form').onsubmit=event=>{event.preventDefault();command('notes',{notes:$('personal-notes').value,traits:$('personal-traits').value});};
    ['personal-notes','personal-traits'].forEach(id=>$(id).oninput=()=>{notesDirty=true;});
    $('hp-form').onsubmit=event=>{event.preventDefault();command('hp',{value:Number($('hp-current').value)});};
    [['equip-btn','equip'],['store-btn','store'],['consume-btn','consume']].forEach(([id,action])=>$(id).onclick=()=>{if(selectedItemId)command(action,{item_id:selectedItemId});});
    $('reset-slots').onclick=()=>command('reset_slots');
    new MutationObserver(renderAttributeChart).observe(document.documentElement, {attributes:true, attributeFilter:['data-theme']});
    render();poll();window.setInterval(poll,2000);
    window.addEventListener('online',poll);
  });
})();
