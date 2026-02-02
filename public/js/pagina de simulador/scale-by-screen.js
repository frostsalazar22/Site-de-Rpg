/**
 * scale-by-screen.js
 * Detecta largura/altura da janela e devicePixelRatio
 * e ajusta variáveis CSS para adaptar o layout automaticamente
 * (sidebars, avatares, tipografia).
 *
 * Incluir via:
 * <script src="/js/scale-by-screen.js"></script>
 * ou @push('scripts') no Laravel
 */
(function () {
  function applyScale() {
    const w = window.innerWidth || document.documentElement.clientWidth;
    const h = window.innerHeight || document.documentElement.clientHeight;
    const dpr = window.devicePixelRatio || 1;
    const devicePixelWidth = Math.round(w * dpr);

    // Defaults (base: 1024px+)
    let uiBase = 1;
    let sidebar = 300;
    let right = 350;
    let avatar = 80;
    let totem = 140;
    let cardAvatar = 46;
    let baseFont = 16;

    /**
     * Escala primária baseada em largura real de pixels
     * (considera resolução + DPR)
     */
    if (devicePixelWidth >= 3840) {
      uiBase = 1.15;
      sidebar = 380;
      right = 460;
      avatar = 100;
      totem = 180;
      cardAvatar = 52;
      baseFont = 20;
    } else if (devicePixelWidth >= 3200) {
      uiBase = 1.06;
      sidebar = 340;
      right = 420;
      avatar = 96;
      totem = 170;
      cardAvatar = 48;
      baseFont = 18;
    } else if (devicePixelWidth >= 2400) {
      uiBase = 1;
      sidebar = 300;
      right = 350;
      avatar = 80;
      totem = 140;
      cardAvatar = 46;
      baseFont = 16;
    } else if (devicePixelWidth >= 1536) {
      uiBase = 0.96;
      sidebar = 280;
      right = 320;
      avatar = 76;
      totem = 130;
      cardAvatar = 44;
      baseFont = 15;
    } else if (devicePixelWidth >= 1024) {
      uiBase = 0.92;
      sidebar = 260;
      right = 300;
      avatar = 72;
      totem = 120;
      cardAvatar = 42;
      baseFont = 14;
    } else {
      uiBase = 0.88;
      sidebar = 220;
      right = 220;
      avatar = 60;
      totem = 110;
      cardAvatar = 40;
      baseFont = 13;
    }

    /**
     * Compensação secundária por DPR
     * Evita UI "gorda" em telas muito densas
     */
    let dprComp = 1;
    if (dpr >= 2) dprComp = 0.95;
    else if (dpr >= 1.75) dprComp = 0.98;
    else if (dpr >= 1.5) dprComp = 0.99;

    const finalScale = Math.max(0.6, Number((uiBase * dprComp).toFixed(3)));

    const root = document.documentElement;

    // Variáveis CSS globais
    root.style.setProperty('--ui-scale', finalScale);
    root.style.setProperty('--sidebar-w', `${sidebar}px`);
    root.style.setProperty('--right-w', `${right}px`);
    root.style.setProperty('--avatar-size', `${avatar}px`);
    root.style.setProperty('--totem-size', `${totem}px`);
    root.style.setProperty('--card-avatar', `${cardAvatar}px`);
    root.style.setProperty(
      '--base-font-size',
      `${Math.round(baseFont * finalScale)}px`
    );

    // Debug (removível em produção)
    root.dataset.uiScale = finalScale;
    root.dataset.dpr = dpr;
    root.dataset.devicepxW = devicePixelWidth;
    root.dataset.winw = w;
    root.dataset.winh = h;
  }

  // Primeira aplicação
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyScale);
  } else {
    applyScale();
  }

  // Resize com debounce
  let resizeTimer = null;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(applyScale, 120);
  });

  // Mudança de orientação
  window.addEventListener('orientationchange', function () {
    setTimeout(applyScale, 200);
  });
})();
