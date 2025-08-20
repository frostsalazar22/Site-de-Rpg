$(document).ready(function(){
    $('#funcionalidadesCarousel .carousel').slick({
        slidesToShow: 4,       // Mostra 4 cards por vez
        slidesToScroll: 1,     // Desliza 1 card por vez
        infinite: true,        // Loop infinito
        speed: 800,            // Velocidade de transição
        autoplay: true,        // Ativa o autoplay
        autoplaySpeed: 3000,   // Intervalo de 3 segundos
        draggable: true,       // Permite que o usuário deslize com o mouse
        centerMode: false,     // Desabilita o centro, para os cards não ficarem deslocados
        focusOnSelect: true,   // Seleciona o card ao clicar
        variableWidth: false,  // Desabilita a largura variável
        responsive: [
            {
                breakpoint: 768,  // Ajustes para dispositivos menores
                settings: {
                    slidesToShow: 1,  // Exibe 1 card por vez
                    slidesToScroll: 1
                }
            }
        ]
    });
});
