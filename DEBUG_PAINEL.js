// 🧪 SCRIPT DE DEBUG - Cole no console (F12) para testar o sistema

console.log('=== 🧪 TEST SCRIPT - Painel de Iniciativa ===\n');

// 1. Ver se GSM existe e têm dados
console.log('1️⃣ GSM Status:');
console.log('   GSM existe?', !!window.GSM);
console.log('   Entidades no GSM:', GSM?.getAllEntities().length || 0);
console.log('   Entidades:', GSM?.getAllEntities() || []);

// 2. Ver entidade ativa
console.log('\n2️⃣ Entidade Ativa:');
const activeId = GSM?.getActiveEntityId();
const activeEntity = GSM?.getEntity(activeId);
console.log('   ID:', activeId);
console.log('   Nome:', activeEntity?.name);
console.log('   Dados completos:', activeEntity);

// 3. Testar extractores de ações
if (activeId) {
  console.log('\n3️⃣ Ações Extraídas:');
  
  const attacks = GSM?.getAttackActions(activeId) || [];
  console.log(`   Ataques (${attacks.length}):`, attacks);
  
  const defense = GSM?.getDefenseActions(activeId) || [];
  console.log(`   Defesa (${defense.length}):`, defense);
  
  const magic = GSM?.getMagicActions(activeId) || [];
  console.log(`   Magias (${magic.length}):`, magic);
  
  const items = GSM?.getItemActions(activeId) || [];
  console.log(`   Itens (${items.length}):`, items);
}

// 4. Testar busca de dados de ficha
console.log('\n4️⃣ Dados de Ficha (Character Sheet):');
if (activeId) {
  const characterData = GSM?.getCharacterSheet(activeId);
  console.log('   Dados em cache:', characterData);
  
  if (!characterData) {
    console.log('   ⚠️ Sem dados em cache. Tentando fetch...');
    GSM?.fetchCharacterData(activeId).then(data => {
      console.log('   ✅ Dados buscados:', data);
    }).catch(err => {
      console.error('   ❌ Erro ao buscar:', err);
    });
  }
}

// 5. Testar renderOptions manualmente
console.log('\n5️⃣ Teste Manual - renderOptions():');
console.log('   Para testar, execute no console:');
console.log('   → renderOptions("attack")');
console.log('   → renderOptions("defense")');
console.log('   → renderOptions("magic")');
console.log('   → renderOptions("item")');

// 6. Ver iniciativa completa
console.log('\n6️⃣ Ordem de Iniciativa:');
const order = GSM?.getInitiativeOrder();
console.log('   Ordem:', order);
order?.forEach((id, idx) => {
  const entity = GSM?.getEntity(id);
  console.log(`   ${idx + 1}. ${entity?.name || id} (${entity?.type || 'unknown'})`);
});

console.log('\n=== ✅ Teste Concluído ===\n');

// Helpers
window.TEST_UTILS = {
  // Simular clique em ação
  clickAction: (actionId) => {
    const actionElements = document.querySelectorAll('.option-item');
    let clicked = false;
    actionElements.forEach(el => {
      if (el.textContent.includes(actionId)) {
        el.click();
        clicked = true;
        console.log('✅ Ação clicada:', actionId);
      }
    });
    if (!clicked) console.warn('❌ Ação não encontrada:', actionId);
  },
  
  // Mudar entidade ativa manualmente
  setActive: (newActiveId) => {
    if (GSM?.getEntity(newActiveId)) {
      GSM.setActiveEntity(newActiveId);
      console.log('✅ Entidade ativa mudou para:', newActiveId);
    } else {
      console.error('❌ Entidade não encontrada:', newActiveId);
    }
  },
  
  // Ver todos os dados extraídos
  showAllActions: () => {
    const id = GSM?.getActiveEntityId();
    if (!id) {
      console.error('❌ Nenhuma entidade ativa');
      return;
    }
    console.group('🎯 Todas as Ações da Entidade Ativa');
    console.log('Ataque:', GSM?.getAttackActions(id));
    console.log('Defesa:', GSM?.getDefenseActions(id));
    console.log('Magia:', GSM?.getMagicActions(id));
    console.log('Item:', GSM?.getItemActions(id));
    console.groupEnd();
  }
};

console.log('💡 Funções de teste disponíveis em: TEST_UTILS');
console.log('   TEST_UTILS.showAllActions()');
console.log('   TEST_UTILS.clickAction(id)');
console.log('   TEST_UTILS.setActive(id)');
