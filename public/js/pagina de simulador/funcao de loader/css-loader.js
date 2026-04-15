/* css-loader.js
   Exibe um overlay de loading, detecta largura/altura e DPR e injeta um
   override CSS leve que define :root variables. Depois carrega o
   `scale-by-screen.js` para ajustes dinâmicos e remove o bloqueio.
*/
(function(){
  function createOverlay(){
    var o = document.createElement('div');
    o.id = 'rpg-loader-overlay';
    o.style.position = 'fixed';
    o.style.inset = '0';
    o.style.display = 'flex';
    o.style.alignItems = 'center';
    o.style.justifyContent = 'center';
    o.style.background = '#0b0f1a';
    o.style.zIndex = 99999;
    o.innerHTML = '<div style="text-align:center;color:#fff;font-family:Poppins, sans-serif"><div class="spinner" style="width:48px;height:48px;border-radius:50%;border:4px solid rgba(255,255,255,0.08);border-top-color: #38bdf8;animation:spin 1s linear infinite;margin:0 auto 12px"></div><div>Carregando interface...</div></div>';
    var s = document.createElement('style');
    s.innerHTML = '@keyframes spin{ to{ transform: rotate(360deg) } } #rpg-loader-overlay{backdrop-filter: blur(4px)}';
    document.head.appendChild(s);
    document.body.appendChild(o);
  }

  function removeOverlay(){
    var o = document.getElementById('rpg-loader-overlay');
    if (o) o.parentNode.removeChild(o);
  }

  function chooseVariant(){
    // Use device pixel width for accurate detection (physical pixels)
    var w = window.screen.width || window.innerWidth || document.documentElement.clientWidth;
    var dpr = window.devicePixelRatio || 1;
    var devicePixelWidth = w * dpr; // Convert CSS pixels to device pixels
    
    // Choose based on device pixel width (more reliable for high-DPI displays)
    if (devicePixelWidth >= 3840) return 'scale-xlarge.css'; // 2560 @ 1.5dppx + margin
    if (devicePixelWidth >= 3200) return 'scale-large.css';  // 2560 @ 1.25dppx / 1920 @ 1.75dppx
    if (devicePixelWidth >= 2400) return 'scale-medium.css'; // 1600 @ 1.5dppx
    if (devicePixelWidth >= 1536) return 'scale-medium.css'; // 1024 @ 1.5dppx
    return 'scale-small.css';
  }

  function injectCSS(filename, cb){
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = '/css/pagina%20de%20simulador/responsive/' + filename;
    link.onload = function(){ cb && cb(); };
    link.onerror = function(){ console.error('Falha ao carregar override CSS:', link.href); cb && cb(); };
    document.head.appendChild(link);
  }

  function injectScript(src, cb){
    var s = document.createElement('script');
    s.src = src;
    s.onload = function(){ cb && cb(); };
    s.onerror = function(){ console.error('Erro ao carregar script', src); cb && cb(); };
    document.body.appendChild(s);
  }

  // Start
  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', doLoad);
  } else doLoad();

  function doLoad(){
    // Show overlay early
    try{ createOverlay(); }catch(e){}

    var variant = chooseVariant();
    injectCSS(variant, function(){
      // CSS override carregado; agora carregar script que ajusta dinamicamente
      injectScript('/js/pagina%20de%20simulador/funcao%20de%20loader/scale-by-screen.js', function(){
        // Tudo pronto — remover overlay e desbloquear render
        try{ document.documentElement.removeAttribute('data-loading'); }catch(e){}
        try{ removeOverlay(); }catch(e){}
      });
    });
  }

})();
