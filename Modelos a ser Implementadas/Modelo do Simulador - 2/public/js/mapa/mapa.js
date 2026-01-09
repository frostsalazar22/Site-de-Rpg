import { initMapCore } from './map-core.js';
import { initTokenCore } from './token-core.js';
import { initInputCore } from './input-core.js';
import './timeline.js';

document.addEventListener('DOMContentLoaded', () => {

    console.log('Mapa RPG iniciado');

    const map = initMapCore();
    if (!map) return;

    const tokenCore = initTokenCore(map);
    initInputCore(tokenCore);
});
