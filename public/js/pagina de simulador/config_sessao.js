// Contexto compartilhado pelo seletor e pela arena. Presença é responsabilidade de aba_config.js.
(() => {
  'use strict';
  const key = 'arena-session-context';
  let memory = {};
  const normalizeCode = value => String(value || '').trim().toUpperCase().replace(/[^A-Z0-9_-]/g, '');
  function read() {
    let saved = memory;
    try { saved = JSON.parse(sessionStorage.getItem(key) || '{}'); } catch (_) {}
    // Na arena, o contexto do servidor sempre prevalece sobre preferências locais.
    return { ...saved, ...(window.ARENA_CONTEXT || {}) };
  }
  function save(context) {
    memory = { ...read(), ...context };
    if (memory.sessionCode) memory.sessionCode = normalizeCode(memory.sessionCode);
    try { sessionStorage.setItem(key, JSON.stringify(memory)); } catch (_) {}
    return memory;
  }
  function uuid() {
    if (window.crypto?.randomUUID) return window.crypto.randomUUID();
    // getRandomValues funciona também em HTTP; fallback compatível com a regra uuid.
    const bytes = new Uint8Array(16);
    if (window.crypto?.getRandomValues) window.crypto.getRandomValues(bytes);
    else bytes.forEach((_, i) => { bytes[i] = Math.floor(Math.random() * 256); });
    bytes[6] = (bytes[6] & 15) | 64;
    bytes[8] = (bytes[8] & 63) | 128;
    const hex = Array.from(bytes, n => n.toString(16).padStart(2, '0')).join('');
    return `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
  }
  async function copyText(text) {
    try {
      if (!navigator.clipboard?.writeText) throw new Error('Clipboard indisponível');
      await navigator.clipboard.writeText(text);
      return true;
    } catch (_) {
      // Redes locais por HTTP podem não oferecer Clipboard API.
      window.prompt('Copie o código ou link abaixo:', text);
      return false;
    }
  }
  window.ArenaSession = Object.freeze({
    key, read, save, normalizeCode, uuid, copyText,
    clear() { memory = {}; try { sessionStorage.removeItem(key); } catch (_) {} }
  });
})();
