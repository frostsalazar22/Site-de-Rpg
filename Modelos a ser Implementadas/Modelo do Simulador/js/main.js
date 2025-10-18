import { initAbas } from './abas.js';
import { initChat } from './chat.js';
import { initFichas } from './fichas.js';
import { initDropdown } from './dropdown.js';
import initMusicPlayer from "./musica.js"; // ✅ default export

document.addEventListener('DOMContentLoaded', () => {
  initAbas();
  initChat();
  initFichas();
  initDropdown();
  initMusicPlayer(); // ✅ chamado normalmente
});
