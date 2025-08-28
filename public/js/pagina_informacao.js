// Espera o DOM carregar
document.addEventListener("DOMContentLoaded", () => {
  // === MENU HAMBÚRGUER ===
  const toggle = document.getElementById("menu-toggle");
  const nav = document.getElementById("main-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      nav.classList.toggle("active");
    });
  }

  // === CARROSSEL DE FUNCIONALIDADES (Slick) ===
  if (window.jQuery) {
    $('#funcionalidadesCarousel .carousel').slick({
      slidesToShow: 4,       // Mostra 4 cards por vez
      slidesToScroll: 1,     // Desliza 1 card por vez
      infinite: true,        // Loop infinito
      speed: 800,            // Velocidade de transição
      autoplay: true,        // Ativa o autoplay
      autoplaySpeed: 3000,   // Intervalo de 3 segundos
      draggable: true,       // Permite arrastar
      centerMode: false,     
      focusOnSelect: true,  
      variableWidth: false,  
      responsive: [
        {
          breakpoint: 1024,  // Tablets
          settings: {
            slidesToShow: 2,
            slidesToScroll: 1
          }
        },
        {
          breakpoint: 768,   // Celulares
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1
          }
        }
      ]
    });
  } else {
    console.error("jQuery não carregado: o carrossel não será inicializado.");
  }
});
