// =====================================================
// 🎯 TOTENS — Sistema de Movimentação
// =====================================================

// Permite arrastar e mover totens no mapa
document.addEventListener("DOMContentLoaded", () => {
    const totens = document.querySelectorAll(".totem");
    let activeTotem = null;
    let offsetX = 0;
    let offsetY = 0;

    totens.forEach(totem => {
        totem.style.position = "absolute";

        // Quando o usuário pressiona o totem
        totem.addEventListener("mousedown", e => {
            activeTotem = totem;
            offsetX = e.clientX - totem.getBoundingClientRect().left;
            offsetY = e.clientY - totem.getBoundingClientRect().top;
            totem.style.cursor = "grabbing";
        });
    });

    // Movimenta o totem enquanto o mouse se move
    document.addEventListener("mousemove", e => {
        if (!activeTotem) return;

        const mapArea = document.querySelector(".map-area");
        const mapRect = mapArea.getBoundingClientRect();

        // Calcula posição relativa ao mapa
        let left = e.clientX - mapRect.left - offsetX;
        let top = e.clientY - mapRect.top - offsetY;

        // Limita o movimento dentro da área do mapa
        left = Math.max(0, Math.min(left, mapRect.width - activeTotem.offsetWidth));
        top = Math.max(0, Math.min(top, mapRect.height - activeTotem.offsetHeight));

        activeTotem.style.left = `${left}px`;
        activeTotem.style.top = `${top}px`;
    });

    // Solta o totem quando o mouse é liberado
    document.addEventListener("mouseup", () => {
        if (activeTotem) {
            activeTotem.style.cursor = "grab";
            activeTotem = null;
        }
    });
});
