// Espera o DOM carregar
$(document).ready(function() {
  // === MENU HAMBÚRGUER ===
  const toggle = document.getElementById("menu-toggle");
  const nav = document.getElementById("main-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      nav.classList.toggle("active");
    });
  }

  // === CARROSSEL DE FUNCIONALIDADES (Slick) ===
  if (typeof $ !== "undefined" && $.fn.slick) {
    const carouselElement = $("#funcionalidadesCarousel .carousel");
    
    if (carouselElement.length > 0) {
      carouselElement.slick({
        slidesToShow: 4, // Mostra 4 cards por vez
        slidesToScroll: 1, // Desliza 1 card por vez
        infinite: true, // Loop infinito
        speed: 2000, // Velocidade de transição
        autoplay: true, // Ativa o autoplay
        autoplaySpeed: 3000, // Intervalo de 3 segundos
        draggable: true, // Permite arrastar
        centerMode: false,
        focusOnSelect: true,
        variableWidth: false,
        dots: true, // Adiciona indicadores de slide
        arrows: true, // Adiciona setas de navegação
        responsive: [
          {
            breakpoint: 1024, // Tablets
            settings: {
              slidesToShow: 2,
              slidesToScroll: 1
            }
          },
          {
            breakpoint: 768, // Celulares
            settings: {
              slidesToShow: 1,
              slidesToScroll: 1
            }
          }
        ]
      });
      console.log("✅ Carrossel inicializado com sucesso!");
    } else {
      console.error("❌ Elemento #funcionalidadesCarousel .carousel não encontrado.");
    }
  } else {
    console.error("❌ jQuery ou Slick não carregados.");
  }
});
