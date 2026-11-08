const {readFileSync} = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const path = require('node:path');
const elements = new Map();
const element = id => {
  if (!elements.has(id)) elements.set(id, {value:'',textContent:'',children:[],
    classList:{add(){},remove(){},contains(){return false;}},addEventListener(){},focus(){},
    replaceChildren(){this.children=[];},appendChild(child){this.children.push(child);}});
  return elements.get(id);
};
let requests = [];
const ctx = vm.createContext({
  window:{ARENA_ROUTES:{rooms:'/presenca/salas',join:'/arena/rooms/join'},setInterval(){},location:{search:'',origin:'http://localhost'}},
  document:{getElementById:element,querySelectorAll:()=>[],querySelector:()=>({content:'csrf'}),
    createElement:()=>({children:[],classList:{add(){},remove(){}},appendChild(child){this.children.push(child);}})},
  URL, URLSearchParams, setTimeout(){},
  fetch:async(url,options)=>{
    requests.push(url);
    if(url==='/presenca/salas')return {ok:true,json:async()=>({rooms:[{id:'public-id',name:'Mesa de Frost',number:'#1',players:2}]})};
    if(String(url).includes('/arena/rooms/characters')) return {ok:true,json:async()=>({characters:[{id:'token-thor',name:'Thor',class:'Guerreiro',level:2,str:18,dex:10,int:12}]})};
    assert.equal(JSON.parse(options.body).code,'CODIGO-ERRADO');
    return {ok:false,status:422,json:async()=>({message:'Código incorreto'})};
  },
});
vm.runInContext(readFileSync(path.join(__dirname,'../../public/js/pagina de simulador/menu de seleçao/menu de seleçao.js'),'utf8'),ctx);
(async()=>{
 await vm.runInContext('renderSessionList()',ctx);
 assert.equal(element('session-list').children.length,1);
 assert.match(element('session-list').children[0].textContent,/Código obrigatório/);
 element('session-list').children[0].onclick();
 assert.equal(vm.runInContext('state.session',ctx),null,'clicar não autoriza entrada');
 assert.equal(vm.runInContext('state.targetRoom.id',ctx),'public-id');
 assert.equal(requests.length,1,'clicar não faz ingresso nem consulta personagens');
 element('session-code-input').value='CODIGO-ERRADO';
 await vm.runInContext('joinByCode()',ctx);
 assert.equal(vm.runInContext('state.session',ctx),null,'código incorreto não autoriza');
 assert.match(element('toast').textContent,/Código incorreto/);
 ctx.window.ARENA_RESUME = {room:{id:'mesa-atual',name:'Mesa',code:'ABC',number:'#1'},characters:[]};
 vm.runInContext(readFileSync(path.join(__dirname,'../../public/js/pagina de simulador/menu de seleçao/menu de seleçao.js'),'utf8').slice(readFileSync(path.join(__dirname,'../../public/js/pagina de simulador/menu de seleçao/menu de seleçao.js'),'utf8').indexOf('if (window.ARENA_RESUME)')).split('let refreshingCharacters')[0],ctx);
 assert.equal(vm.runInContext('state.session.id',ctx),'mesa-atual');
 assert.equal(vm.runInContext('state.role',ctx),'player');
 ctx.window.ARENA_ROUTES.characters = '/arena/rooms/characters';
 await vm.runInContext('refreshCharacters()',ctx);
 assert.equal(vm.runInContext('state.characters[0].id',ctx),'token-thor');
 assert.equal(element('char-grid').children.length,1);
 console.log('OK: listagem sem código, clique exige senha e erro de ingresso mantém acesso bloqueado.');
})().catch(e=>{console.error(e);process.exitCode=1;});
