// ===================================================
// 🎮 SISTEMA DE GRID — Frost RPG
// ===================================================

// Configurações do Grid
const GRID_SIZE = 30; // Tamanho de cada célula em pixels
let gridCanvas = null;
let gridVisible = false;

/**
 * Cria o Canvas do Grid
 */
function createGridCanvas() {
  const mapArea = document.getElementById('map-area');
  if (!mapArea) {
    console.error('❌ Elemento #map-area não encontrado');
    return;
  }

  // Remover canvas anterior se existir
  const oldCanvas = mapArea.querySelector('canvas.grid-canvas');
  if (oldCanvas) oldCanvas.remove();

  // Pegar dimensões da área do mapa
  const mapImage = mapArea.querySelector('img');
  if (!mapImage) {
    console.error('❌ Imagem do mapa não encontrada');
    return;
  }

  // Esperar a imagem carregar para pegar dimensões corretas
  if (!mapImage.complete) {
    mapImage.onload = () => {
      createGridCanvas();
    };
    return;
  }

  const width = mapImage.naturalWidth || mapImage.width;
  const height = mapImage.naturalHeight || mapImage.height;

  // Criar canvas
  gridCanvas = document.createElement('canvas');
  gridCanvas.classList.add('grid-canvas');
  gridCanvas.width = width;
  gridCanvas.height = height;
  
  // Inserir canvas no mapa
  mapArea.appendChild(gridCanvas);

  // Desenhar grid
  drawGrid(width, height);

  console.log(`✅ Grid criado: ${Math.ceil(width / GRID_SIZE)}x${Math.ceil(height / GRID_SIZE)} (${width}x${height}px)`);
}

/**
 * Desenha as linhas do grid no canvas
 */
function drawGrid(width, height) {
  const ctx = gridCanvas.getContext('2d');
  ctx.clearRect(0, 0, width, height);

  // Cor das linhas
  ctx.strokeStyle = '#1e40af'; // Azul escuro
  ctx.lineWidth = 1;

  // Desenhar linhas verticais
  for (let x = 0; x <= width; x += GRID_SIZE) {
    ctx.beginPath();
    ctx.moveTo(x, 0);
    ctx.lineTo(x, height);
    ctx.stroke();
  }

  // Desenhar linhas horizontais
  for (let y = 0; y <= height; y += GRID_SIZE) {
    ctx.beginPath();
    ctx.moveTo(0, y);
    ctx.lineTo(width, y);
    ctx.stroke();
  }

  console.log('✅ Grid desenhado com sucesso');
}

/**
 * Alterna a visibilidade do grid
 */
function toggleGridVisibility() {
  if (!gridCanvas) {
    console.warn('⚠️ Canvas do grid não existe ainda');
    return;
  }

  gridVisible = !gridVisible;
  gridCanvas.style.opacity = gridVisible ? '0.7' : '0';
  gridCanvas.style.pointerEvents = gridVisible ? 'none' : 'none';

  console.log(`📊 Grid: ${gridVisible ? 'VISÍVEL' : 'INVISÍVEL'}`);
}

/**
 * Regenera o grid quando a janela é redimensionada
 */
function regenerateGrid() {
  createGridCanvas();
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', () => {
  createGridCanvas();
  window.addEventListener('resize', regenerateGrid);
});

// Expor funções globais para a UI
window.toggleMapGrid = toggleGridVisibility; // Nome usado no painel de controle
