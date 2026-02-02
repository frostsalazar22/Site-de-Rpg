/* scale-fix.js
   Detecta devicePixelRatio (DPR) e ajusta a variável CSS --ui-scale
   para compensar o scaling do sistema (ex.: Windows 150%).
   Incluir este script no final do HTML (antes de </body>), por exemplo:
   <script src="/js/scale-fix.js"></script>
*/
(function(){
  var base = 16; // base font-size em px
  var dpr = window.devicePixelRatio || 1;
  var scale = 1;
  if (dpr >= 2) scale = 0.78;
  else if (dpr >= 1.75) scale = 0.82;
  else if (dpr >= 1.5) scale = 0.88;
  else if (dpr >= 1.25) scale = 0.94;
  else scale = 1;

  // Aplica as variáveis CSS
  var root = document.documentElement;
  root.style.setProperty('--ui-scale', scale);
  root.style.setProperty('--base-font-size', (base * scale) + 'px');

  // Se quiser ver o DPR detectado durante testes, descomente:
  // console.log('DPR', dpr, 'ui-scale', scale);

  // Reaplica se o DPR mudar (ex.: docking/undocking em alguns setups)
  try{
    // modern browsers
    var m = window.matchMedia('(resolution: ' + dpr + 'dppx)');
    if (m && typeof m.addEventListener === 'function'){
      m.addEventListener('change', function(){ location.reload(); });
    }
  }catch(e){ /* noop */ }
})();
