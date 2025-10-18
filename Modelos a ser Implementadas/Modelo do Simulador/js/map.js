/* ==============================
   MODAL DE MAPAS
============================== */
const modal = document.getElementById("mapModal");
const btnMapas = document.getElementById("btnMapas");
const closeModal = document.getElementById("closeModal");
const closeModalBtn = document.getElementById("closeModalBtn");

// Abrir e fechar modal
btnMapas.onclick = () => modal.style.display = "block";
closeModal.onclick = () => modal.style.display = "none";
closeModalBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => {
  if (e.target === modal) modal.style.display = "none";
};

/* ==============================
   SELEÇÃO DE MAPA
============================== */
document.querySelectorAll(".map-card").forEach((card) => {
  card.addEventListener("click", () => {
    // Resetar cards ativos
    document.querySelectorAll(".map-card").forEach((c) =>
      c.classList.remove("ativo")
    );
    card.classList.add("ativo");

    // Atualizar holograma
    const msg = document.querySelector(".msg-holograma");
    const hologramaImg = document.getElementById("hologramaImg");

    msg.innerText = "Mapa Ativo: " + card.querySelector("h3").innerText;
    msg.style.color = "lime";
    msg.style.textShadow = "0 0 12px lime";

    // Trocar imagem do holograma
    if (hologramaImg) {
      hologramaImg.src = card.querySelector("img").src;
      hologramaImg.style.opacity = 0.35;
    }

    // Fechar modal automaticamente após escolher
    modal.style.display = "none";
  });
});

/* ==============================
   SISTEMA DE ABAS (Configurações)
============================== */
const tabButtons = document.querySelectorAll(".tab-button");
const tabContents = document.querySelectorAll(".tab-content");

tabButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const target = btn.getAttribute("data-target");

    // Resetar estados
    tabButtons.forEach((b) => b.classList.remove("ativo"));
    tabContents.forEach((c) => c.classList.remove("ativo"));

    // Ativar aba clicada
    btn.classList.add("ativo");
    document.getElementById(target).classList.add("ativo");
  });
});

/* ==============================
   OPÇÕES DE GRID
============================== */
const gridToggle = document.getElementById("gridToggle");
const gridOverlay = document.querySelector(".grid-overlay");

if (gridToggle) {
  gridToggle.addEventListener("change", (e) => {
    gridOverlay.style.display = e.target.checked ? "block" : "none";
  });
}

const gridColor = document.getElementById("gridColor");
if (gridColor) {
  gridColor.addEventListener("input", (e) => {
    gridOverlay.style.backgroundImage = `
      linear-gradient(${e.target.value}33 1px, transparent 1px),
      linear-gradient(90deg, ${e.target.value}33 1px, transparent 1px)
    `;
  });

/* ==============================
   HOLOGRAMA EXPANDIDO
============================== */
const holograma = document.getElementById("holograma");
const hologramaModal = document.getElementById("hologramaModal");
const hologramaFullImg = document.getElementById("hologramaFullImg");
const closeHolograma = document.getElementById("closeHolograma");

if (holograma) {
  holograma.addEventListener("click", () => {
    const src = document.getElementById("hologramaImg").src;
    if (src) {
      hologramaFullImg.src = src;
      hologramaModal.style.display = "block";
    }
  });
}

closeHolograma.onclick = () => hologramaModal.style.display = "none";
window.addEventListener("click", (e) => {
  if (e.target === hologramaModal) hologramaModal.style.display = "none";
});


}
