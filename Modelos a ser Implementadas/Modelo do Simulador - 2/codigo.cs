MODELO-DO-SIMULADOR-2/
│
├── public/
│   ├── css/
│       ├── style.css
│       ├── ficha.css
│   │   └── componentes/
│   │       ├── abas/
│   │       │   ├── abas.css
│   │       │   ├── aba_chat.css
│   │       │   ├── aba_fichas.css
│   │       │   ├── aba_config.css
│   │       │   ├── aba_mapas.css
│   │       │   └── aba_musicas.css
│   │   └── includes/
│   │       ├── iniciativa.css
│   │       └── mapa.css
│   │
│   └── js/
│       ├── aba_chat.js
│       ├── aba_fichas.js
│       ├── aba_config.js
│       ├── aba_mapas.js
│       └── aba_musicas.js
│       └── iniciativa.js
│       ├── interacoes.js
│       └── mapa.js

│
├── resources/
│   └── views/
│       ├── includes/
│       │   ├── Interacoes/
│       │   │   ├── _aba.blade.php
│       │   │   ├── _chat.blade.php
│       │   │   ├── _fichas.blade.php
│       │   │   ├── _config.blade.php
│       │   │   ├── _mapas.blade.php
│       │   │   └── _musicas.blade.php
│       │   ├── Ficha.blade.php
│       │   ├── Iniciativa.blade.php
│       │   ├── Interacoes.blade.php
│       │   └── Mapa.blade.php
│       │
│       └── layouts/
│           ├── app.blade.php
│       └── rpg.blade.php
│
└── routes/
    └── web.php








Codigos:
style.css
(
/* ==================== RESET ==================== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

body {
  background: #1e1e2f;
  height: 100vh;
  overflow: hidden;
  color: #fff;
}

/* ==================== GRID PRINCIPAL ==================== */
.rpg-container {
  display: grid;
  grid-template-columns: 300px 1fr 350px;
  height: 100vh;
}

)
ficha.css
(
  /* ===================== */
/* RESET E FUNDAMENTOS  */
/* ===================== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background: radial-gradient(circle at 50% 20%, #0a0f29 0%, #020511 90%);
  color: #b0d6ff;
  font-family: "IM Fell English", serif;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  padding: 40px;
  scroll-behavior: smooth;
  letter-spacing: 0.6px;
}

/* ===================== */
/* CONTAINER PRINCIPAL  */
/* ===================== */
.character-sheet {
  width: 95%;
  max-width: 1000px;
  background: rgba(10, 20, 40, 0.85);
  border-radius: 16px;
  border: 1px solid rgba(0, 170, 255, 0.4);
  box-shadow: 0 0 25px rgba(0, 180, 255, 0.25),
    inset 0 0 20px rgba(0, 80, 255, 0.1);
  padding: 45px 50px;
  position: relative;
  overflow: hidden;
  animation: fadeIn 0.8s ease-in-out;
}

.character-sheet::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(
    135deg,
    rgba(0, 255, 255, 0.05),
    rgba(0, 150, 255, 0.05)
  );
  pointer-events: none;
  border-radius: 16px;
}

/* ===================== */
/* CABEÇALHO            */
/* ===================== */
.character-header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 25px;
  border-bottom: 1px solid rgba(0, 200, 255, 0.4);
  padding-bottom: 20px;
  margin-bottom: 35px;
}

.portrait img {
  width: 230px;
  height: 230px;
  object-fit: cover;
  border-radius: 14px;
  border: 2px solid rgba(0, 200, 255, 0.7);
  box-shadow: 0 0 15px rgba(0, 200, 255, 0.6), 0 0 25px rgba(0, 120, 255, 0.4);
  transition: all 0.4s ease;
}
.portrait img:hover {
  transform: scale(1.05);
  box-shadow: 0 0 25px rgba(0, 255, 255, 0.8), 0 0 40px rgba(0, 120, 255, 0.6);
}

.basic-info {
  flex: 1;
  min-width: 260px;
}
.basic-info h1 {
  font-family: "Orbitron", sans-serif;
  font-size: 2.2em;
  color: #4fe3ff;
  text-shadow: 0 0 10px #00aaff;
  border-bottom: 1px solid rgba(0, 200, 255, 0.3);
  display: inline-block;
  padding-bottom: 6px;
  margin-bottom: 12px;
}
.basic-info p {
  font-size: 1em;
  letter-spacing: 0.2px;
  color: #9ed1ff;
  margin: 6px 0;
}

/* ===================== */
/* TÍTULOS DE SEÇÃO      */
/* ===================== */
h2 {
  font-family: "Orbitron", sans-serif;
  font-size: 1.4em;
  margin-bottom: 14px;
  color: #55dfff;
  text-transform: uppercase;
  border-bottom: 1px solid rgba(0, 180, 255, 0.3);
  letter-spacing: 1px;
  display: flex;
  align-items: center;
  gap: 10px;
  text-shadow: 0 0 8px rgba(0, 150, 255, 0.6);
}
h2 i {
  color: #00ffff;
  font-size: 1em;
}

/* ===================== */
/* SEÇÕES GERAIS         */
/* ===================== */
section {
  margin-bottom: 40px;
}

/* ===================== */
/* ATRIBUTOS (Azul)     */
/* ===================== */
.attributes .stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
  gap: 16px;
  text-align: center;
}

.stat {
  background: #002b5b; /* Azul escuro */
  border: 1px solid #00bfff;
  border-radius: 10px;
  padding: 14px 10px;
  box-shadow: inset 0 0 8px rgba(0, 150, 255, 0.2), 0 2px 5px rgba(0, 0, 0, 0.3);
  transition: all 0.3s ease;
  color: #ffffff;
}
.stat:hover {
  background: #cce6ff; /* Azul claro */
  color: #000000;
  transform: translateY(-3px);
  box-shadow: inset 0 0 12px rgba(0, 150, 255, 0.3),
    0 0 12px rgba(0, 200, 255, 0.5);
}
.stat span {
  font-weight: bold;
  text-transform: uppercase;
  color: inherit;
  letter-spacing: 1px;
}
.stat strong {
  font-size: 1.7em;
  display: block;
  margin: 6px 0;
  color: inherit;
}
.stat small {
  color: inherit;
  opacity: 0.85;
}

/* ===================== */
/* VITALIDADE (Azul)     */
/* ===================== */
.vitality-stats {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 15px;
}

.vitality-item {
  background: #002b5b; /* Azul escuro */
  border: 1px solid #00bfff;
  border-radius: 12px;
  padding: 14px 10px;
  width: 180px;
  height: 110px;
  text-align: center;
  color: #ffffff;
  box-shadow: inset 0 0 8px rgba(0, 150, 255, 0.3), 0 0 10px rgba(0, 0, 0, 0.3);
  transition: all 0.3s ease;
}
.vitality-item:hover {
  background: #cce6ff; /* Azul claro */
  color: #000000;
  transform: translateY(-5px);
  box-shadow: inset 0 0 15px rgba(0, 200, 255, 0.5),
    0 0 15px rgba(0, 120, 255, 0.4);
}
.vitality-item i {
  font-size: 1.8em;
  color: #00eaff;
  margin-bottom: 6px;
}
.vitality-value {
  font-family: "Cinzel Decorative", cursive;
  font-size: 1.4em;
  font-weight: bold;
  color: inherit;
}
.vitality-label {
  display: block;
  font-size: 0.9em;
  color: inherit;
  opacity: 0.9;
}

/* ===================== */
/* DEFESAS (Azul)        */
/* ===================== */
.defense-stats {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 15px;
}

.defense-item {
  background: #002b5b; /* Azul escuro */
  border: 1px solid #00bfff;
  border-radius: 12px;
  padding: 14px 10px;
  width: 180px;
  height: 110px;
  text-align: center;
  color: #ffffff;
  box-shadow: inset 0 0 8px rgba(0, 150, 255, 0.3), 0 0 10px rgba(0, 0, 0, 0.3);
  transition: all 0.3s ease;
}
.defense-item:hover {
  background: #cce6ff; /* Azul claro */
  color: #000000;
  transform: translateY(-5px);
  box-shadow: inset 0 0 15px rgba(0, 200, 255, 0.5),
    0 0 15px rgba(0, 120, 255, 0.4);
}
.defense-item i {
  font-size: 1.8em;
  color: #00eaff;
  margin-bottom: 6px;
}
.defense-value {
  font-family: "Cinzel Decorative", cursive;
  font-size: 1.3em;
  font-weight: bold;
  color: inherit;
}
.defense-label {
  display: block;
  font-size: 0.9em;
  margin-top: 3px;
  color: inherit;
  opacity: 0.9;
  letter-spacing: 0.4px;
}

/* ===================== */
/* HABILIDADES E MAGIAS  */
/* ===================== */
.abilities-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 12px;
  margin-top: 10px;
}

.ability-card {
  background: #002b5b;
  border: 1px solid #00bfff;
  border-radius: 10px;
  padding: 12px;
  text-align: center;
  color: #ffffff;
  box-shadow: inset 0 0 8px rgba(0, 150, 255, 0.3), 0 0 10px rgba(0, 0, 0, 0.4);
  transition: all 0.3s ease;
}

.ability-card:hover {
  background: #cce6ff;
  color: #000;
  transform: translateY(-3px);
  box-shadow: 0 0 12px rgba(0, 200, 255, 0.6),
    inset 0 0 10px rgba(0, 200, 255, 0.4);
}

.ability-card h3 {
  color: #7be9ff;
  font-family: "Cinzel Decorative", cursive;
  font-size: 1.1em;
  margin-bottom: 6px;
  text-shadow: 0 0 6px #00c8ff;
}

.ability-card p {
  font-size: 0.9em;
  color: inherit;
  opacity: 0.9;
  line-height: 1.3;
}

/* ===================== */
/* INVENTÁRIO EVOLUÍDO   */
/* ===================== */
.inventory {
  margin-top: 20px;
}

.inventory h2 {
  text-align: center;
  color: #7be9ff;
  text-shadow: 0 0 8px #00c8ff;
  font-family: "Cinzel Decorative", cursive;
  font-size: 1.5em;
}

.inventory-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 14px;
  margin-top: 15px;
}

/* Cartão de Item */
.item-card {
  display: flex;
  align-items: center;
  gap: 12px;
  background: linear-gradient(145deg, #001f3f, #003366);
  border: 1px solid rgba(0, 200, 255, 0.5);
  border-radius: 12px;
  padding: 10px 14px;
  box-shadow: inset 0 0 10px rgba(0, 180, 255, 0.3), 0 0 10px rgba(0, 0, 0, 0.6);
  transition: all 0.3s ease;
}

.item-card:hover {
  background: linear-gradient(145deg, #cce6ff, #e8f7ff);
  transform: translateY(-4px) scale(1.02);
  box-shadow: 0 0 15px rgba(0, 200, 255, 0.6),
    inset 0 0 15px rgba(0, 150, 255, 0.5);
  color: #000;
}

/* Ícone do item */
.item-icon {
  font-size: 1.8em;
  color: #00eaff;
  text-shadow: 0 0 10px #00eaff;
  flex-shrink: 0;
}

.item-card:hover .item-icon {
  color: #005c99;
  text-shadow: none;
}

/* Informações */
.item-info h3 {
  color: #7be9ff;
  font-size: 1em;
  margin-bottom: 4px;
  font-family: "Cinzel Decorative", cursive;
}

.item-meta {
  display: flex;
  justify-content: space-between;
  font-size: 0.85em;
  color: #b3ecff;
  opacity: 0.9;
}

.item-card:hover .item-info h3 {
  color: #000;
}

.item-card:hover .item-meta {
  color: #111;
}

/* Barra de durabilidade */
.durability-bar {
  position: relative;
  width: 100%;
  height: 6px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 4px;
  margin-top: 6px;
  overflow: hidden;
}

.durability-bar span {
  display: block;
  height: 100%;
  background: linear-gradient(90deg, #00eaff, #0077ff);
  border-radius: 4px;
  transition: width 0.5s ease, background 0.3s ease;
}

.durability-bar.consumable span {
  background: linear-gradient(90deg, #00ffa2, #00ff66);
}

.durability-bar.gold span {
  background: linear-gradient(90deg, #ffd700, #ffcc33);
}

/* Efeito hover barra */
.item-card:hover .durability-bar span {
  background: linear-gradient(90deg, #0077ff, #00eaff);
}

/* Animação de entrada suave */
.item-card {
  opacity: 0;
  transform: translateY(10px);
  animation: fadeInItem 0.5s ease forwards;
}
.item-card:nth-child(2) {
  animation-delay: 0.1s;
}
.item-card:nth-child(3) {
  animation-delay: 0.2s;
}
.item-card:nth-child(4) {
  animation-delay: 0.3s;
}
.item-card:nth-child(5) {
  animation-delay: 0.4s;
}

@keyframes fadeInItem {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ===================== */
/* HISTÓRIA / PERSONALIDADE */
/* ===================== */
.story {
  background: rgba(0, 35, 80, 0.85);
  border: 1px solid rgba(0, 200, 255, 0.4);
  border-radius: 12px;
  padding: 20px;
  color: #e0f5ff;
  line-height: 1.6;
  font-size: 1.05em;
  box-shadow: inset 0 0 12px rgba(0, 150, 255, 0.2),
    0 0 12px rgba(0, 200, 255, 0.25);
  transition: all 0.3s ease;
}

.story:hover {
  background: rgba(0, 80, 160, 0.3);
  box-shadow: 0 0 15px rgba(0, 200, 255, 0.4);
}

.story strong {
  color: #7be9ff;
  text-shadow: 0 0 5px rgba(0, 200, 255, 0.7);
}

/* ===================== */
/* ANOTAÇÕES             */
/* ===================== */
.notes textarea {
  width: 100%;
  height: 160px;
  border: 1px solid rgba(0, 200, 255, 0.4);
  border-radius: 10px;
  background: rgba(5, 20, 50, 0.7);
  color: #d8f6ff;
  padding: 12px;
  font-family: "IM Fell English", serif;
  font-size: 1em;
  resize: vertical;
  box-shadow: inset 0 0 10px rgba(0, 180, 255, 0.3);
  transition: all 0.3s ease;
}

.notes textarea:focus {
  outline: none;
  border-color: #00c8ff;
  box-shadow: 0 0 10px rgba(0, 200, 255, 0.5),
    inset 0 0 10px rgba(0, 200, 255, 0.3);
  background: rgba(0, 40, 90, 0.9);
}

/* ===================== */
/* RODAPÉ (ajuste leve) */
/* ===================== */
.footer {
  text-align: center;
  padding-top: 25px;
  border-top: 1px solid rgba(0, 200, 255, 0.3);
  color: #5fd4ff;
  font-size: 0.9em;
  opacity: 0.75;
  text-shadow: 0 0 4px rgba(0, 200, 255, 0.3);
}

/* ===================== */
/* ANIMAÇÃO              */
/* ===================== */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(15px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ===================== */
/* RESPONSIVIDADE        */
/* ===================== */
@media (max-width: 768px) {
  body {
    padding: 20px;
  }
  .character-sheet {
    padding: 25px;
  }
  .character-header {
    flex-direction: column;
    text-align: center;
  }
  .portrait img {
    width: 180px;
    height: 180px;
  }
  .vitality-item,
  .defense-item {
    width: 140px;
    height: 90px;
  }
}
@media (max-width: 480px) {
  h2 {
    font-size: 1.2em;
  }
  .basic-info h1 {
    font-size: 1.8em;
  }
  .notes textarea {
    height: 120px;
  }
}

)
abas.css
(
  /* ==================== PAINEL DE INTERAÇÃO ==================== */
.interaction-panel {
  display: flex;
  flex-direction: column;
  background: #0f172a;
  border-left: 1px solid #1e293b;
  color: #f8fafc;
  font-family: "Poppins", sans-serif;
}

/* Abas superiores */
.tabs {
  display: flex;
  justify-content: space-around;
  background: #0a0f1c;
  padding: 10px;
  border-bottom: 1px solid #1e293b;
}
.tab {
  background: transparent;
  border: none;
  font-weight: 500;
  cursor: pointer;
  color: #94a3b8;
  padding: 8px 12px;
  border-radius: 8px;
  transition: background 0.3s, color 0.3s;
}
.tab:hover {
  background: rgba(148,163,184,0.1);
}
.tab.active {
  color: #38bdf8;
  background: rgba(56,189,248,0.15);
  border-bottom: 2px solid #38bdf8;
}
)
aba_chat.css
(
  /* ==========================================================
   💬 ABA DE CHAT — Frost RPG System (versão corrigida)
   ========================================================== */

.chat-window {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: #0a0f1c;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
}

/* ==================== ÁREA DAS MENSAGENS ==================== */
.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  scrollbar-width: thin;
  scrollbar-color: #1e293b #0a0f1c;
  /* Evita que o campo de entrada seja coberto */
  padding-bottom: 90px;
}

.chat-messages::-webkit-scrollbar {
  width: 6px;
}
.chat-messages::-webkit-scrollbar-thumb {
  background: #1e293b;
  border-radius: 10px;
}

/* ==================== MENSAGEM ==================== */
.message {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.message.dice-roll {
  justify-content: center;
}

/* Avatar */
.avatar {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #fff;
  font-size: 0.8rem;
  background: #334155;
  box-shadow: 0 0 8px rgba(0,0,0,0.4);
}

/* Bolha */
.bubble {
  background: #1e293b;
  padding: 12px 14px;
  border-radius: 14px;
  max-width: 85%;
  box-shadow: 0 0 8px rgba(0,0,0,0.3);
  display: flex;
  flex-direction: column;
}

.bubble.player {
  background: #111827;
}

.bubble.gm {
  border: 1px solid #6366f1;
  background: #1e1b4b;
}

.bubble.dice {
  border: 1px solid #22d3ee;
  background: rgba(34, 211, 238, 0.1);
  color: #67e8f9;
  text-align: left;
  box-shadow: 0 0 10px rgba(34,211,238,0.3);
  border-radius: 12px;
  padding: 14px;
}

/* Nome, texto e hora */
.bubble .name {
  font-weight: 600;
  color: #38bdf8;
  margin-bottom: 4px;
  font-size: 0.85rem;
}

.bubble .text {
  color: #f1f5f9;
  font-size: 0.9rem;
  line-height: 1.4;
}

.bubble.dice .text strong {
  color: #22d3ee;
}

.bubble .time {
  color: #64748b;
  font-size: 0.7rem;
  margin-top: 6px;
  align-self: flex-end;
}

/* ==================== CAMPO DE ENTRADA (FIXO NO RODAPÉ) ==================== */
.chat-input {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: #0a0f1c;
  border-top: 1px solid #1e293b;
  padding: 10px 12px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  z-index: 10;
  height: auto;
  box-shadow: 0 -4px 10px rgba(0,0,0,0.4);
}

/* Linha principal */
.input-row {
  display: flex;
  align-items: center;
  gap: 10px;
}

.input-row input {
  flex: 1;
  background: #1e293b;
  border: none;
  border-radius: 10px;
  padding: 12px;
  color: #f8fafc;
  font-size: 0.9rem;
  outline: none;
}

.input-row input::placeholder {
  color: #64748b;
}

.input-row .send-btn {
  background: #38bdf8;
  color: #0f172a;
  border: none;
  border-radius: 10px;
  padding: 12px 14px;
  cursor: pointer;
  font-size: 1.1rem;
  transition: background 0.3s;
}

.input-row .send-btn:hover {
  background: #7dd3fc;
}

/* Ícones */
.icons {
  display: flex;
  justify-content: left;
  gap: 12px;
}

.icons button {
  background: transparent;
  border: none;
  color: #38bdf8;
  font-size: 1rem;
  cursor: pointer;
  transition: color 0.3s;
}

.icons button:hover {
  color: #7dd3fc;
}

)
aba_fichas.css
(
  
/* ==================== FICHAS DOS PERSONAGENS ==================== */
/* ========================================== */

/* Container principal */
.fichas-aba {
  padding: 20px;
  background: #0f172a;
  color: #f8fafc;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #38bdf8 transparent;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(5px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Cabeçalho */
.fichas-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.fichas-header h2 {
  font-family: 'Cinzel Decorative', serif;
  font-size: 1.4rem;
  color: #38bdf8;
  display: flex;
  align-items: center;
  gap: 10px;
  letter-spacing: 0.5px;
}
.btn-nova-ficha {
  background: linear-gradient(90deg, #38bdf8, #2563eb);
  color: #0f172a;
  border: none;
  padding: 10px 18px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  font-family: 'IM Fell English', serif;
  transition: all 0.3s ease;
  box-shadow: 0 0 8px rgba(56,189,248,0.4);
}
.btn-nova-ficha:hover {
  background: linear-gradient(90deg, #7dd3fc, #3b82f6);
  box-shadow: 0 0 12px rgba(56,189,248,0.6);
  transform: scale(1.03);
}

/* ------------------------
   FILTROS DE FICHAS
   ------------------------ */
.fichas-filtros {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}
.fichas-filtros .filtro {
  background: #1e293b;
  color: #94a3b8;
  border: 1px solid #334155;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  font-size: 0.9rem;
  transition: all 0.25s ease;
  display: flex;
  align-items: center;
  gap: 6px;
}
.fichas-filtros .filtro:hover {
  color: #38bdf8;
  background: rgba(56,189,248,0.1);
}
.fichas-filtros .filtro.active {
  background: #38bdf8;
  color: #0f172a;
  border-color: #38bdf8;
  box-shadow: 0 0 8px rgba(56,189,248,0.5);
}

/* ------------------------
   LISTA DE FICHAS
   ------------------------ */
.lista-fichas {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

/* Card base */
.card-ficha {
  display: grid;
  grid-template-columns: 60px 1fr auto auto;
  align-items: center;
  gap: 16px;
  background: #1e293b;
  border-radius: 14px;
  padding: 12px 16px;
  border-left: 4px solid #38bdf8;
  box-shadow: 0 0 6px rgba(0,0,0,0.4);
  transition: all 0.25s ease;
}
.card-ficha:hover {
  background: #273449;
  transform: translateY(-3px);
  box-shadow: 0 0 10px rgba(56,189,248,0.4);
}

/* Tipos de ficha */
.card-ficha.em-uso { border-left-color: #38bdf8; }
.card-ficha.manual { border-left-color: #ef4444; }
.card-ficha.usuario { border-left-color: #22c55e; }

/* Avatar */
.ficha-avatar {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  overflow: hidden;
  border: 2px solid #38bdf8;
  flex-shrink: 0;
  box-shadow: 0 0 6px rgba(56,189,248,0.3);
}
.ficha-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Informações */
.ficha-info {
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.ficha-nome {
  font-size: 1rem;
  font-weight: 600;
  color: #f8fafc;
}
.ficha-desc {
  font-size: 0.85rem;
  color: #94a3b8;
}

/* Status */
.ficha-status {
  font-size: 0.85rem;
  padding: 6px 10px;
  border-radius: 8px;
  font-weight: 500;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
.ficha-status.em-uso { background: #2563eb; }
.ficha-status.manual { background: #b91c1c; }
.ficha-status.usuario { background: #15803d; }

/* Ações */
.ficha-acoes {
  display: flex;
  align-items: center;
  gap: 8px;
}
.ficha-acoes .btn-ver,
.ficha-acoes .btn-edit {
  border: none;
  cursor: pointer;
  padding: 7px 12px;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 6px;
  transition: all 0.25s ease;
}
.ficha-acoes .btn-ver {
  background: #0f172a;
  color: #38bdf8;
}
.ficha-acoes .btn-ver:hover {
  background: #1e3a8a;
  color: #f8fafc;
}
.ficha-acoes .btn-edit {
  background: #1e3a8a;
  color: #f8fafc;
}
.ficha-acoes .btn-edit:hover {
  background: #2563eb;
  transform: scale(1.05);
}

/* ------------------------
   RODAPÉ DE RESUMO
   ------------------------ */
.fichas-footer {
  text-align: center;
  margin-top: 20px;
  font-size: 0.9rem;
  color: #94a3b8;
  letter-spacing: 0.4px;
}
.fichas-footer span {
  font-weight: 600;
}
.fichas-footer .jogadores { color: #38bdf8; }
.fichas-footer .monstros { color: #ef4444; }
.fichas-footer .total { color: #94a3b8; }

/* ------------------------
   RESPONSIVIDADE
   ------------------------ */
@media (max-width: 700px) {
  .card-ficha {
    grid-template-columns: 55px 1fr;
    grid-template-rows: auto auto auto;
    gap: 10px;
  }
  .ficha-status, .ficha-acoes {
    grid-column: span 2;
    justify-content: flex-end;
  }
  .ficha-acoes {
    justify-content: space-between;
  }
}


)
aba_config.css
(
  /* =============== CONFIGURAÇÕES DO PAINEL — Config =============== */

.config-tab {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px 20px;
    color: var(--text-primary);
    background-color: var(--bg-secondary);
    border-radius: 12px;
    min-height: 300px;
    transition: background 0.3s ease, color 0.3s ease;
}

.config-header h2 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: var(--accent-color);
}

.config-header p {
    font-size: 1rem;
    color: var(--text-secondary);
    opacity: 0.9;
}

/* Efeito visual para o ícone */
.config-header i {
    margin-right: 8px;
    color: var(--accent-color);
}

)
aba_mapas.css
(
  
)
aba_musicas.css
(
  
)
iniciativa.css
(
  
/* ==================== Parte do PAINEL DE INICIATIVA ==================== */
.initiative-panel {
  background: linear-gradient(180deg, #1f1f2f 0%, #12121b 100%);
  color: #f3f4f6;
  padding: 20px;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
  border-right: 2px solid rgba(255, 255, 255, 0.1);
  box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.05);
}

.initiative-panel h2 {
  font-weight: 600;
  font-size: 1.2rem;
  margin-bottom: 15px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #c084fc;
}

/* ==================== TURNO ATUAL ==================== */
.turn-info {
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 12px;
  padding: 15px;
  text-align: center;
  margin-bottom: 20px;
  box-shadow: 0 0 8px rgba(192, 132, 252, 0.2);
}

.turn-label {
  font-size: 0.8rem;
  color: #a5b4fc;
  text-transform: uppercase;
}

.turn-player {
  background: linear-gradient(90deg, #6d28d9, #9333ea);
  color: #fff;
  padding: 12px;
  border-radius: 10px;
  font-weight: 600;
  margin: 10px 0;
  box-shadow: 0 0 10px rgba(147, 51, 234, 0.4);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
}

.turn-player strong {
  font-size: 0.95rem;
  text-shadow: 0 0 6px rgba(0, 0, 0, 0.3);
}

/* Controles do turno */
.turn-controls {
  display: flex;
  align-items: center;
  gap: 10px;
}

.turn-btn {
  border: none;
  background: rgba(255, 255, 255, 0.15);
  color: #fff;
  font-size: 1rem;
  border-radius: 6px;
  width: 32px;
  height: 32px;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 0 5px rgba(0, 0, 0, 0.4);
}

.turn-btn:hover {
  transform: scale(1.1);
  background: rgba(255, 255, 255, 0.25);
}

.turn-btn.pause {
  background: linear-gradient(145deg, #f87171, #b91c1c);
}

.turn-btn.next {
  background: linear-gradient(145deg, #34d399, #059669);
}

.timer {
  background: #ec4899;
  padding: 4px 10px;
  border-radius: 6px;
  font-weight: bold;
  font-size: 0.85rem;
  animation: blink 1.2s infinite alternate;
}

@keyframes blink {
  from {
    opacity: 1;
  }
  to {
    opacity: 0.6;
  }
}

.turn-remaining {
  font-size: 0.75rem;
  color: #9ca3af;
}

/* ==================== LISTA DE PERSONAGENS ==================== */
.character-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* CARD BASE */
.character-card {
  background: rgba(255, 255, 255, 0.08);
  border-radius: 12px;
  padding: 10px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  transition: transform 0.2s, box-shadow 0.3s;
  border: 1px solid rgba(255, 255, 255, 0.1);
}
.character-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0 10px rgba(168, 85, 247, 0.3);
}
.character-card.active {
  border: 1px solid #c084fc;
  box-shadow: 0 0 15px rgba(192, 132, 252, 0.5);
}

/* Avatar */
.character-card img {
  border-radius: 50%;
  width: 46px;
  height: 46px;
  object-fit: cover;
  border: 2px solid #6d28d9;
  box-shadow: 0 0 5px rgba(147, 51, 234, 0.5);
}
.character-card:nth-child(odd) img {
  border-color: #10b981;
}
.character-card:nth-child(3n) img {
  border-color: #ef4444;
}

/* Info */
.info {
  flex: 1;
  margin: 0 10px;
}
.info h3 {
  font-size: 0.9rem;
  color: #e0e7ff;
  font-weight: 600;
  margin-bottom: 4px;
}

/* HP Bar */
.hp-bar {
  background: rgba(255, 255, 255, 0.1);
  height: 8px;
  border-radius: 4px;
  overflow: hidden;
  position: relative;
}
.hp-bar span {
  display: block;
  height: 100%;
  background: linear-gradient(90deg, #16a34a, #4ade80);
  box-shadow: inset 0 0 4px rgba(0, 0, 0, 0.4);
  transition: width 0.4s ease-in-out;
}
.character-card.active .hp-bar span {
  animation: pulseHP 1.5s infinite alternate;
}
@keyframes pulseHP {
  from {
    filter: brightness(1);
  }
  to {
    filter: brightness(1.5);
  }
}

.info p {
  font-size: 0.75rem;
  color: #9ca3af;
  margin-top: 2px;
}

/* Valor de Iniciativa */
.initiative {
  background: rgba(255, 255, 255, 0.15);
  border-radius: 8px;
  padding: 6px 10px;
  font-weight: bold;
  color: #fff;
  text-shadow: 0 0 5px rgba(0, 0, 0, 0.4);
}

/* ==================== BOTÕES DE AÇÃO ==================== */
.quick-actions {
  margin-top: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  padding: 8px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.btn {
  flex: 1;
  aspect-ratio: 1 / 1;
  border: none;
  border-radius: 10px;
  font-size: 1.5rem;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.2s, box-shadow 0.2s, background 0.3s;
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
  position: relative;
}

/* Tooltip */
.btn::after {
  content: attr(title);
  position: absolute;
  bottom: -30px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(0, 0, 0, 0.8);
  color: #fff;
  font-size: 0.7rem;
  padding: 4px 6px;
  border-radius: 6px;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s, transform 0.2s;
}
.btn:hover::after {
  opacity: 1;
  transform: translateX(-50%) translateY(2px);
}

/* Hover */
.btn:hover {
  transform: scale(1.1);
  box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
}

/* Cores */
.btn.danger {
  background: linear-gradient(145deg, #ef4444, #b91c1c);
}
.btn.defense {
  background: linear-gradient(145deg, #3b82f6, #1e40af);
}
.btn.item {
  background: linear-gradient(145deg, #10b981, #065f46);
}
.btn.magic {
  background: linear-gradient(145deg, #8b5cf6, #6d28d9);
}

/* ==================== TEMA ==================== */
.theme-toggle {
  margin-top: 25px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 10px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 1.2rem;
  color: #f3f4f6;
}

/* Switch */
.switch {
  position: relative;
  display: inline-block;
  width: 48px;
  height: 24px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(90deg, #4b5563, #1f2937);
  border-radius: 34px;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: #fff;
  border-radius: 50%;
  transition: 0.4s;
}

input:checked + .slider {
  background: linear-gradient(90deg, #facc15, #f59e0b);
}

input:checked + .slider:before {
  transform: translateX(24px);
}

/* ==================== TEMA CLARO ==================== */
body.light-theme .initiative-panel {
  background: linear-gradient(180deg, #fafafa 0%, #e5e7eb 100%);
  color: #111827;
  border-right: 2px solid rgba(0, 0, 0, 0.1);
  box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.05);
}

body.light-theme .initiative-panel h2 {
  color: #6d28d9;
}

body.light-theme .turn-info {
  background: rgba(255, 255, 255, 0.8);
  border: 1px solid rgba(0, 0, 0, 0.1);
}

body.light-theme .character-card {
  background: rgba(255, 255, 255, 0.9);
  border-color: rgba(0, 0, 0, 0.1);
}

body.light-theme .quick-actions {
  background: rgba(255, 255, 255, 0.7);
  border-color: rgba(0, 0, 0, 0.1);
}

body.light-theme .theme-toggle {
  background: rgba(255, 255, 255, 0.9);
  color: #111827;
  border-color: rgba(0, 0, 0, 0.1);
}

body.light-theme .slider {
  background: linear-gradient(90deg, #9ca3af, #6b7280);
}

/* ===== Avatar fixado no rodapé ===== */
.player-avatar {
  position: absolute;
  bottom: 20px;
  left: 100px;
  width: 80px;
  height: 80px;
  border-radius: 50%;
  overflow: hidden;
  border: 3px solid #38bdf8;
  box-shadow: 0 0 12px rgba(56,189,248,0.5);
  cursor: pointer;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background: #0f172a;
  z-index: 50;
}

.player-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.player-avatar:hover {
  transform: scale(1.1);
  box-shadow: 0 0 15px rgba(56,189,248,0.7);
}
.status-dot {
  position: absolute;
  bottom: 4px;
  right: 4px;
  width: 10px;
  height: 10px;
  background: #22c55e;
  border-radius: 50%;
  border: 2px solid #0f172a;
}

/* ===== Popup de informações ===== */
.player-info {
  position: fixed;
  bottom: 90px;
  left: 20px;
  width: 300px;
  background: #ffffff;
  color: #0f172a;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.3);
  overflow: hidden;
  transform: translateY(120%);
  opacity: 0;
  transition: all 0.4s ease;
  z-index: 100;
}
.player-info.active {
  transform: translateY(0);
  opacity: 1;
}

/* Cabeçalho */
.info-header {
  display: flex;
  align-items: center;
  padding: 12px 16px;
  border-bottom: 1px solid #e5e7eb;
  background: #f9fafb;
}
.info-header img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  margin-right: 12px;
}
.info-header h3 {
  margin: 0;
  font-size: 1rem;
}
.info-header p {
  margin: 2px 0 0;
  font-size: 0.85rem;
  color: #6b7280;
}
.online-dot {
  width: 8px;
  height: 8px;
  background: #22c55e;
  border-radius: 50%;
  display: inline-block;
  margin-right: 5px;
}
.close-info {
  margin-left: auto;
  background: none;
  border: none;
  font-size: 1rem;
  cursor: pointer;
  color: #9ca3af;
}
.close-info:hover {
  color: #ef4444;
}

/* Corpo */
.info-body {
  padding: 14px 16px;
}
.stats-summary {
  display: flex;
  justify-content: space-between;
  margin-top: 10px;
}
.stat {
  flex: 1;
  text-align: center;
  border-radius: 10px;
  padding: 6px;
  font-size: 0.85rem;
}
.stat.hp {
  background: #fee2e2;
  color: #b91c1c;
}
.stat.ca {
  background: #e0e7ff;
  color: #1e3a8a;
}
.stat.nivel {
  background: #dcfce7;
  color: #166534;
}
.attributes {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 12px;
}
.attributes div {
  flex: 1 1 30%;
  background: #f3f4f6;
  text-align: center;
  border-radius: 8px;
  padding: 6px;
  font-size: 0.8rem;
}
.info-actions {
  display: flex;
  justify-content: space-between;
  margin-top: 14px;
}
.info-actions button {
  flex: 1;
  padding: 8px;
  border: none;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}
.perfil-btn {
  background: #e0f2fe;
  color: #0284c7;
}
.perfil-btn:hover {
  background: #bae6fd;
}
.sair-btn {
  background: #fee2e2;
  color: #b91c1c;
}
.sair-btn:hover {
  background: #fecaca;
}

)
mapa.css
(
  
/* ==================== Parte do MAPA CENTRAL ==================== */
.map-panel {
  position: relative;
  background: #15151f;
  overflow: hidden;
  border-left: 1px solid #2a2a3a;
  border-right: 1px solid #2a2a3a;
}

.map-header {
  position: absolute;
  top: 10px;
  right: 10px;
  background: rgba(30, 30, 50, 0.85);
  padding: 8px 12px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  gap: 10px;
  backdrop-filter: blur(6px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 0.85rem;
  color: #e0e0f0;
  z-index: 5;
}

.map-info {
  display: flex;
  gap: 5px;
  align-items: center;
}

.map-controls {
  display: flex;
  gap: 6px;
  margin-left: 10px;
}

.map-btn {
  background: rgba(90, 70, 180, 0.2);
  color: #c084fc;
  border: 1px solid rgba(150, 100, 255, 0.3);
  border-radius: 8px;
  padding: 4px 8px;
  cursor: pointer;
  font-size: 0.8rem;
  transition: background 0.2s, color 0.2s;
}
.map-btn:hover {
  background: rgba(150, 100, 255, 0.3);
  color: #fff;
}

.map-area {
  width: 100%;
  height: 100%;
  position: relative;
}
.map-area img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(0.9);
}





/* ==================== LEGENDA DE STATUS (NO MAPA) ==================== */
.status-legend.floating {
  position: absolute;
  bottom: 15px;
  left: 15px;
  background: rgba(20, 20, 30, 0.85);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 10px 14px;
  font-size: 0.8rem;
  color: #e5e7eb;
  backdrop-filter: blur(8px);
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.4);
  width: 180px;
  z-index: 10;
}

.status-legend.floating h4 {
  font-size: 0.85rem;
  color: #c084fc;
  margin-bottom: 6px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  padding-bottom: 4px;
}

.status-legend.floating ul {
  list-style: none;
  margin-top: 5px;
}

.status-legend.floating li {
  display: flex;
  align-items: center;
  margin: 4px 0;
}

.status-legend.floating .status {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  margin-right: 6px;
  box-shadow: 0 0 4px rgba(255, 255, 255, 0.3);
}

.status.red {
  background: #ef4444;
}
.status.green {
  background: #10b981;
}
.status.yellow {
  background: #facc15;
}
.status.gray {
  background: #9ca3af;
}







/* ==================== TOTENS (PERSONAGENS NO MAPA) ==================== */
.totem {
  position: absolute;

  width: 140px;           /* == Tamanho do TOTENS ( NO MAPA) == */
  height: 140px;          /* == Tamanho do TOTENS ( NO MAPA) == */

  transform: translate(-50%, -50%);
  z-index: 6;
  cursor: pointer;
  transition: transform 0.3s ease;
}
.totem:hover {
  transform: translate(-50%, -50%) scale(1.1);
}

.outer-ring {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  padding: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 0 10px rgba(255,255,255,0.3);
  transition: box-shadow 0.3s ease;
}

.outer-ring.player {
  background: linear-gradient(145deg, #10b981, #064e3b);
  box-shadow: 0 0 20px rgba(16,185,129,0.6);
}
.outer-ring.enemy {
  background: linear-gradient(145deg, #ef4444, #7f1d1d);
  box-shadow: 0 0 20px rgba(239,68,68,0.6);
}

.inner-ring {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: #1e1e2f;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.inner-ring img {
  width: 90%;
  height: 90%;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 0 10px rgba(0,0,0,0.5);
  transition: transform 0.3s ease, filter 0.3s ease;
}
.totem:hover img {
  transform: scale(1.05);
  filter: brightness(1.1);
}


)
aba_chat.js
(
  // =======================================================
// 💬 CHAT — Módulo de interação da aba de Chat
// =======================================================
document.addEventListener('DOMContentLoaded', () => {
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.querySelector('.chat-messages');
    const chatTab = document.getElementById('aba-chat');

    if (!chatInput || !sendBtn || !chatMessages) return;

    // =======================================================
    // 🔄 Função de scroll automático (suave)
    // =======================================================
    function scrollToBottom() {
        chatMessages.scrollTo({
            top: chatMessages.scrollHeight,
            behavior: 'smooth'
        });
    }

    // =======================================================
    // ✉️ Envia mensagem e adiciona ao chat
    // =======================================================
    function sendMessage() {
        const text = chatInput.value.trim();
        if (text === "") return;

        const message = document.createElement('div');
        message.classList.add('message');
        message.innerHTML = `
            <div class="avatar" style="background:#3b82f6;">VC</div>
            <div class="bubble player">
                <div class="name">Você</div>
                <div class="text">${text}</div>
                <div class="time">${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
            </div>
        `;

        chatMessages.appendChild(message);
        chatInput.value = "";
        chatInput.focus();

        // Scroll suave até a última mensagem
        scrollToBottom();
    }

    // =======================================================
    // 🖱️ Clique no botão de envio
    // =======================================================
    sendBtn.addEventListener('click', sendMessage);

    // =======================================================
    // ⌨️ Enviar com tecla Enter
    // =======================================================
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });

    // =======================================================
    // 📜 Scroll para última mensagem ao abrir o chat
    // =======================================================
    scrollToBottom();

    // =======================================================
    // 🔁 Observa quando o usuário alterna para a aba do chat
    // =======================================================
    const observer = new MutationObserver(() => {
        if (chatTab.classList.contains('active')) {
            scrollToBottom();
        }
    });
    observer.observe(chatTab, { attributes: true, attributeFilter: ['class'] });

    // =======================================================
    // ✅ Log de inicialização
    // =======================================================
    console.log("%c[CHAT] Módulo de chat carregado com sucesso.", "color:#10b981;font-weight:bold;");
});

)
aba_fichas.js
(
  
)
aba_config.js
(
  
)
aba_mapas.js
(
  
)
aba_musicas.js
(
  // ======================= PLAYER DE MÚSICA RPG =======================

document.addEventListener("DOMContentLoaded", () => {
  const playBtn = document.getElementById('play-btn');
  const prevBtn = document.getElementById('prev-btn');
  const nextBtn = document.getElementById('next-btn');
  const cover = document.getElementById('cover');
  const title = document.getElementById('music-title');
  const artist = document.getElementById('music-artist');
  const items = document.querySelectorAll('.music-item');
  const addMusicBtn = document.getElementById('add-music');

  // 🎶 Lista de músicas com novas capas online
  let current = 0;
  const musics = [
    {
      title: "Trilha da Taverna Antiga",
      artist: "Desconhecido",
      cover: "https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg",
      file: "/musicas/trilha-taverna.mp3"
    },
    {
      title: "Batalha nas Montanhas",
      artist: "Ragnar",
      cover: "https://i.pinimg.com/736x/7b/f5/4a/7bf54affb0386e44cea30b2c83cca649.jpg",
      file: "/musicas/batalha-montanhas.mp3"
    },
    {
      title: "Canção dos Espíritos",
      artist: "Lyra Élfica",
      cover: "https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg",
      file: "/musicas/cancao-espiritos.mp3"
    }
  ];

  // 🎧 Elemento de áudio
  const audio = new Audio(musics[current].file);
  let isPlaying = false;

  // 🔄 Atualiza o player
  function loadMusic(index) {
    const m = musics[index];
    cover.src = m.cover;
    title.textContent = m.title;
    artist.textContent = "Compositor: " + m.artist;
    audio.src = m.file;

    document.querySelectorAll('.music-item').forEach((i, idx) => {
      i.classList.toggle('active', idx === index);
    });
  }

  // ▶️ Play/Pause
  playBtn.addEventListener('click', () => {
    const icon = playBtn.querySelector('i');
    if (isPlaying) {
      audio.pause();
      icon.classList.replace('fa-pause', 'fa-play');
    } else {
      audio.play();
      icon.classList.replace('fa-play', 'fa-pause');
    }
    isPlaying = !isPlaying;
  });

  // ⏭ Próxima
  nextBtn.addEventListener('click', () => {
    current = (current + 1) % musics.length;
    loadMusic(current);
    if (isPlaying) audio.play();
  });

  // ⏮ Anterior
  prevBtn.addEventListener('click', () => {
    current = (current - 1 + musics.length) % musics.length;
    loadMusic(current);
    if (isPlaying) audio.play();
  });

  // 🎵 Selecionar da lista
  items.forEach((item, index) => {
    item.addEventListener('click', () => {
      current = index;
      loadMusic(current);
      if (isPlaying) audio.play();
    });
  });

  // ➕ Adicionar música (placeholder)
  addMusicBtn.addEventListener('click', () => {
    alert("Função de adicionar música em breve 🎵");
  });

  // Inicializa
  loadMusic(current);
});

)
iniciativa.js
(
  
)
interacoes.js
(
  // =======================================================
// 🎯 INTERAÇÕES RPG — Controle de Abas do Painel
// =======================================================
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.interaction-panel .tab');
    const panels = document.querySelectorAll('.interaction-panel .tab-content');

    if (!tabs.length || !panels.length) return;

    // =======================================================
    // 🧩 Alternar abas
    // =======================================================
    function showTab(targetId) {
        panels.forEach(panel => {
            if (panel.id === targetId) {
                panel.style.display = 'block';
                panel.classList.add('active', 'fade-in');
            } else {
                panel.style.display = 'none';
                panel.classList.remove('active', 'fade-in');
            }
        });
    }

    // =======================================================
    // 💾 Carregar última aba ativa (localStorage)
    // =======================================================
    const lastTab = localStorage.getItem('activeTab');
    const defaultTab = tabs[0];
    const activeTab = lastTab
        ? Array.from(tabs).find(tab => tab.dataset.target === lastTab) || defaultTab
        : defaultTab;

    // Define a aba inicial
    tabs.forEach(tab => tab.classList.remove('active'));
    activeTab.classList.add('active');
    showTab(activeTab.dataset.target);

    // =======================================================
    // 🖱️ Clique nas abas
    // =======================================================
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            if (tab.classList.contains('active')) return;

            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const target = tab.dataset.target;
            showTab(target);

            localStorage.setItem('activeTab', target);
        });
    });

    // =======================================================
    // 🌙 Animação de transição
    // =======================================================
    const style = document.createElement('style');
    style.textContent = `
        .fade-in {
            animation: fadeInTab 0.25s ease-in-out;
        }
        @keyframes fadeInTab {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);

    console.log("%c[INTERAÇÕES RPG] Painel de abas inicializado.", "color:#38bdf8;font-weight:bold;");
});

)
mapa.js
(
  
)
_aba.blade.php
(
  <!-- ===================================================== -->
<!-- 🔹 ABAS DO PAINEL DE INTERAÇÃO - Frost RPG System -->
<!-- ===================================================== -->
<div class="tabs">
    <button class="tab active" data-target="aba-chat">
        💬 <span>Chat</span>
    </button>

    <button class="tab" data-target="aba-fichas">
        📜 <span>Fichas</span>
    </button>

    <button class="tab" data-target="aba-musicas">
        🎵 <span>Música</span>
    </button>

    <button class="tab" data-target="aba-mapas">
        🗺️ <span>Mapas</span>
    </button>

    <button class="tab" data-target="aba-config">
        ⚙️ <span>Config</span>
    </button>
</div>

)
_chat.blade.php
(
  <!-- ===================================================== -->
<!-- 💬 ABA DE CHAT — Frost RPG System                     -->
<!-- ===================================================== -->
<div class="tab-content chat-window" id="aba-chat">
    
    <!-- ========================= -->
    <!-- 💬 LISTA DE MENSAGENS     -->
    <!-- ========================= -->
    <div class="chat-messages" id="chatMessages">

        {{-- Exemplo de mensagens estáticas iniciais --}}
        <div class="message">
            <div class="avatar" style="background:#3b82f6;">MC</div>
            <div class="bubble player">
                <div class="name">Marcus Chen</div>
                <div class="text">Vou tentar hackear o sistema de segurança do prédio.</div>
                <div class="time">14:23</div>
            </div>
        </div>

        <div class="message">
            <div class="avatar" style="background:#22c55e;">ZN</div>
            <div class="bubble player">
                <div class="name">Zara Nakamura</div>
                <div class="text">Boa ideia! Eu vou ficar de vigia enquanto você trabalha.</div>
                <div class="time">14:24</div>
            </div>
        </div>

        <div class="message">
            <div class="avatar" style="background:#6366f1;">GM</div>
            <div class="bubble gm">
                <div class="name">Game Master</div>
                <div class="text">Faça um teste de Hacking (Inteligência + Tecnologia). Dificuldade 15.</div>
                <div class="time">14:25</div>
            </div>
        </div>

        <div class="message dice-roll">
            <div class="bubble dice">
                <div class="name">🎲 Rolagem de Dados</div>
                <div class="text">Marcus Chen rolou 1d20+8: <strong>19 (Sucesso!)</strong></div>
                <div class="time">14:26</div>
            </div>
        </div>

    </div> <!-- /.chat-messages -->


    <!-- ========================= -->
    <!-- ⌨️ CAMPO DE ENTRADA FIXO  -->
    <!-- ========================= -->
    <div class="chat-input">
        <form id="chatForm" onsubmit="return false;">
            <div class="input-row">
                <input type="text" placeholder="Digite sua mensagem..." id="chatInput" autocomplete="off">
                <button type="button" class="send-btn" id="sendBtn">➤</button>
            </div>
            <div class="icons">
                <button type="button" title="Rolagem de Dados">🎲</button>
                <button type="button" title="Enviar Ficha">📄</button>
                <button type="button" title="Enviar Imagem">🖼️</button>
            </div>
        </form>
    </div> <!-- /.chat-input -->

</div> <!-- /.chat-window -->

)
_fichas.blade.php
(
  <!-- ===================================================== -->
<!-- 📜 ABA DE FICHAS DE PERSONAGENS — Frost RPG System    -->
<!-- ===================================================== -->
<div class="tab-content fichas-aba" id="aba-fichas">

    <!-- ========================= -->
    <!-- 🧭 CABEÇALHO              -->
    <!-- ========================= -->
    <div class="fichas-header">
        <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
        <button class="btn-nova-ficha">
            <i class="fa-solid fa-plus"></i> Nova Ficha
        </button>
    </div>

    <!-- ========================= -->
    <!-- 🎯 FILTROS DE FICHAS       -->
    <!-- ========================= -->
    <div class="fichas-filtros">
        <button class="filtro active" data-filter="em-uso">
            <i class="fa-solid fa-swords"></i> Em Uso
        </button>
        <button class="filtro" data-filter="usuario">
            <i class="fa-solid fa-users"></i> Usuário
        </button>
        <button class="filtro" data-filter="manual">
            <i class="fa-solid fa-scroll"></i> Manual
        </button>
    </div>

    <!-- ========================= -->
    <!-- 🧾 LISTA DE FICHAS         -->
    <!-- ========================= -->
    <div class="lista-fichas">

        <!-- Ficha 1 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Thorin Forjaferro">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Thorin Forjaferro</div>
                <div class="ficha-desc">Guerreiro • Nível 5</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver">
                    <i class="fa-solid fa-eye"></i> Ver
                </button>
                <button class="btn-edit">
                    <i class="fa-solid fa-pen"></i>
                </button>
            </div>
        </div>

        <!-- Ficha 2 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Lyralei Luaverde">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Lyralei Luaverde</div>
                <div class="ficha-desc">Mago • Nível 4</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>

        <!-- Ficha 3 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Pip Dedosligeiros">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Pip Dedosligeiros</div>
                <div class="ficha-desc">Ladino • Nível 4</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>

        <!-- Ficha 4 -->
        <div class="card-ficha manual" data-type="manual">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Orc Guerreiro">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Orc Guerreiro</div>
                <div class="ficha-desc">Monstro • ND 1/2</div>
            </div>

            <div class="ficha-status manual">
                <i class="fa-solid fa-scroll"></i> Manual
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>
    </div>

    <!-- ========================= -->
    <!-- 📊 RODAPÉ DE RESUMO        -->
    <!-- ========================= -->
    <div class="fichas-footer">
        <span class="jogadores">3 Jogadores</span> •
        <span class="monstros">2 Monstros</span> •
        <span class="total">5 Fichas no Total</span>
    </div>

</div>

)
_config.blade.php
(
  <!-- ===================================================== -->
<!-- ⚙️ ABA DE CONFIGURAÇÕES — Frost RPG System            -->
<!-- ===================================================== -->
<div class="tab-content config-tab" id="aba-config">
    <div class="config-header">
        <h2><i class="fa-solid fa-gear"></i> Configurações</h2>
        <p>Aqui é a aba de configurações do painel de interação.</p>
    </div>
</div>

)
_mapas.blade.php
(
  <!-- ===================================================== -->
<!-- ⚙️ ABA DE MAPAS — Frost RPG System            -->
<!-- ===================================================== -->
<div class="tab-content mapas-tab" id="aba-mapas">
    <div class="mapas-header">
        <h2><i class="fa-solid fa-map"></i> Mapas</h2>
        <p>Aqui é a aba de Mapas do painel de interação.</p>
    </div>
</div>

)
_musicas.blade.php
(
  <!-- ===================================================== -->
<!-- 🎵 ABA DE MÚSICAS — Frost RPG System                   -->
<!-- ===================================================== -->
<div class="tab-content musica-tab" id="aba-musicas">

    <!-- ========================= -->
    <!-- 🎧 PLAYER PRINCIPAL        -->
    <!-- ========================= -->
    <div class="music-player">

        <!-- Capa da música -->
        <div class="music-cover">
            <img id="cover"
                src="https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg"
                alt="Capa da música">
        </div>

        <!-- Informações da faixa -->
        <div class="music-info">
            <h3 id="music-title">
                <i class="fa-solid fa-music"></i> Trilha da Taverna Antiga
            </h3>
            <p id="music-artist">
                <i class="fa-solid fa-user"></i> Compositor: Desconhecido
            </p>
        </div>

        <!-- Controles de reprodução -->
        <div class="music-controls">
            <button id="prev-btn" class="control-btn" title="Música anterior">
                <i class="fa-solid fa-backward"></i>
            </button>

            <button id="play-btn" class="control-btn play" title="Reproduzir / Pausar">
                <i class="fa-solid fa-stop"></i>
            </button>

            <button id="next-btn" class="control-btn" title="Próxima música">
                <i class="fa-solid fa-forward"></i>
            </button>
        </div>
    </div>

    <!-- ========================= -->
    <!-- 📜 LISTA DE MÚSICAS        -->
    <!-- ========================= -->
    <div class="music-list">

        <!-- Cabeçalho da lista -->
        <div class="list-header">
            <h4><i class="fa-solid fa-list-music"></i> Lista de Músicas</h4>
            <button id="add-music" class="add-btn" title="Adicionar nova música">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <!-- Itens da lista -->
        <ul id="music-items">
            <li class="music-item active">
                <img src="https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg" alt="Capa">
                <span><i class="fa-solid fa-headphones"></i> Trilha da Taverna Antiga</span>
            </li>
            <li class="music-item">
                <img src="https://i.pinimg.com/736x/7b/f5/4a/7bf54affb0386e44cea30b2c83cca649.jpg" alt="Capa">
                <span><i class="fa-solid fa-drum"></i> Batalha nas Montanhas</span>
            </li>
            <li class="music-item">
                <img src="https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg" alt="Capa">
                <span><i class="fa-solid fa-wand-magic-sparkles"></i> Canção dos Espíritos</span>
            </li>
        </ul>
    </div>

</div>

)
Ficha.blade.php
(
  <!-- ===================================================== -->
<!-- 📜 ABA DE FICHAS DE PERSONAGENS — Frost RPG System    -->
<!-- ===================================================== -->
<div class="tab-content fichas-aba" id="aba-fichas">

    <!-- ========================= -->
    <!-- 🧭 CABEÇALHO              -->
    <!-- ========================= -->
    <div class="fichas-header">
        <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
        <button class="btn-nova-ficha">
            <i class="fa-solid fa-plus"></i> Nova Ficha
        </button>
    </div>

    <!-- ========================= -->
    <!-- 🎯 FILTROS DE FICHAS       -->
    <!-- ========================= -->
    <div class="fichas-filtros">
        <button class="filtro active" data-filter="em-uso">
            <i class="fa-solid fa-swords"></i> Em Uso
        </button>
        <button class="filtro" data-filter="usuario">
            <i class="fa-solid fa-users"></i> Usuário
        </button>
        <button class="filtro" data-filter="manual">
            <i class="fa-solid fa-scroll"></i> Manual
        </button>
    </div>

    <!-- ========================= -->
    <!-- 🧾 LISTA DE FICHAS         -->
    <!-- ========================= -->
    <div class="lista-fichas">

        <!-- Ficha 1 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Thorin Forjaferro">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Thorin Forjaferro</div>
                <div class="ficha-desc">Guerreiro • Nível 5</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver">
                    <i class="fa-solid fa-eye"></i> Ver
                </button>
                <button class="btn-edit">
                    <i class="fa-solid fa-pen"></i>
                </button>
            </div>
        </div>

        <!-- Ficha 2 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Lyralei Luaverde">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Lyralei Luaverde</div>
                <div class="ficha-desc">Mago • Nível 4</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>

        <!-- Ficha 3 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Pip Dedosligeiros">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Pip Dedosligeiros</div>
                <div class="ficha-desc">Ladino • Nível 4</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>

        <!-- Ficha 4 -->
        <div class="card-ficha manual" data-type="manual">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Orc Guerreiro">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Orc Guerreiro</div>
                <div class="ficha-desc">Monstro • ND 1/2</div>
            </div>

            <div class="ficha-status manual">
                <i class="fa-solid fa-scroll"></i> Manual
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>
    </div>

    <!-- ========================= -->
    <!-- 📊 RODAPÉ DE RESUMO        -->
    <!-- ========================= -->
    <div class="fichas-footer">
        <span class="jogadores">3 Jogadores</span> •
        <span class="monstros">2 Monstros</span> •
        <span class="total">5 Fichas no Total</span>
    </div>

</div>

)
Iniciativa.blade.php
(
  <aside class="initiative-panel">
  <h2>Ordem de Iniciativa</h2>

  <!-- Painel de turno aprimorado -->
  <div class="turn-info">
    <span class="turn-label">Turno Atual</span>
    <div class="turn-player">
      <strong>Thorin Forjaferro</strong>
      <div class="turn-controls">
        <button class="turn-btn pause" title="Pausar Turno">⏸</button>
        <span class="timer">00:20</span>
        <button class="turn-btn next" title="Próximo Turno">⏭</button>
      </div>
    </div>
    <span class="turn-remaining">Tempo Restante</span>
  </div>

  <!-- Lista de personagens -->
  <div class="character-list">
    <div class="character-card active">
      <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Thorin Forjaferro">
      <div class="info">
        <h3>Thorin Forjaferro</h3>
        <div class="hp-bar"><span style="width:85%"></span></div>
        <p>85 / 100</p>
      </div>
      <div class="initiative">18</div>
    </div>

    <div class="character-card">
      <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Lyralei Luaverde">
      <div class="info">
        <h3>Lyralei Luaverde</h3>
        <div class="hp-bar"><span style="width:45%"></span></div>
        <p>27 / 60</p>
      </div>
      <div class="initiative">15</div>
    </div>

    <div class="character-card">
      <img src="https://i.pinimg.com/736x/87/ce/84/87ce8483cfeecd9c5365fdb75c2ff816.jpg" alt="Orc Guerreiro">
      <div class="info">
        <h3>Orc Guerreiro</h3>
        <div class="hp-bar"><span style="width:20%"></span></div>
        <p>12 / 60</p>
      </div>
      <div class="initiative">12</div>
    </div>

    <div class="character-card">
      <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Pip Dedosligeiros">
      <div class="info">
        <h3>Pip Dedosligeiros</h3>
        <div class="hp-bar"><span style="width:70%"></span></div>
        <p>46 / 50</p>
      </div>
      <div class="initiative">10</div>
    </div>
  </div>

  <!-- Ações rápidas -->
  <div class="quick-actions">
    <button class="btn danger" title="Atacar">⚔️</button>
    <button class="btn defense" title="Defender">🛡️</button>
    <button class="btn item" title="Usar Item">🧪</button>
    <button class="btn magic" title="Magia">🔮</button>
  </div>

  <!-- Alternador de Tema -->
  <div class="theme-toggle">
    <span>🌙</span>
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
    <span>☀️</span>
  </div>

  {{-- Avatar trigger --}}
  <div class="player-avatar" id="playerAvatar" role="button" aria-label="Abrir menu do jogador" tabindex="0">
    <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="João Silva">
    <span class="status-dot"></span>
  </div>

  {{-- Popup de informações --}}
  <div class="player-info" id="playerInfo" role="dialog" aria-hidden="true" aria-labelledby="playerName">
    <div class="info-header">
      <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="João Silva">
      <div>
        <h3 id="playerName">João Silva</h3>
        <p><span class="online-dot" aria-hidden="true"></span> Online • Jogador</p>
      </div>

      <button class="close-info" id="closeInfo" aria-label="Fechar">✖</button>
    </div>

    <div class="info-body">
      <p><strong>Personagem:</strong> Aragorn - Guerreiro Nível 5</p>

      <div class="stats-summary">
        <div class="stat hp"><strong>HP</strong><span>85/100</span></div>
        <div class="stat ca"><strong>CA</strong><span>18</span></div>
        <div class="stat nivel"><strong>Nível</strong><span>5</span></div>
      </div>

      <div class="attributes">
        <div><strong>STR</strong><span>16 (+3)</span></div>
        <div><strong>DEX</strong><span>13 (+1)</span></div>
        <div><strong>CON</strong><span>14 (+2)</span></div>
        <div><strong>INT</strong><span>12 (+1)</span></div>
        <div><strong>WIS</strong><span>15 (+2)</span></div>
        <div><strong>CHA</strong><span>10 (0)</span></div>
      </div>

      <div class="info-actions">
        {{-- Link para a rota 'ficha' (certifique-se que exista -> name("ficha")) --}}
        <a href="{{ route('ficha') }}" class="perfil-btn" id="openFicha">👤 Ficha</a>

        {{-- Logout seguro: só usa route('logout') se existir (evita exceção) --}}
        @if(Route::has('logout'))
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
          @csrf
        </form>
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @else
        {{-- fallback: rota logout não definida --}}
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @endif
      </div>
    </div>
  </div>

  {{-- Script (coloque antes do </body> ou no fim do template) --}}
  <script>
    (function() {
      const avatar = document.getElementById('playerAvatar');
      const popup = document.getElementById('playerInfo');
      const closeBtn = document.getElementById('closeInfo');
      const logoutBtn = document.getElementById('logoutBtn');
      const logoutForm = document.getElementById('logoutForm'); // pode ser null se rota não existir
      if (!avatar || !popup) {
        console.warn('playerAvatar ou playerInfo não encontrados.');
        return;
      }
      // Toggle do popup — também seta aria-hidden
      function togglePopup(force) {
        const isActive = popup.classList.contains('active');
        const shouldOpen = (typeof force === 'boolean') ? force : !isActive;
        popup.classList.toggle('active', shouldOpen);
        popup.setAttribute('aria-hidden', !shouldOpen);
        if (shouldOpen) {
          // foco acessível
          closeBtn?.focus();
          document.body.style.overflow = 'hidden';
        } else {
          document.body.style.overflow = '';
        }
      }
      // Abre/fecha ao clicar no avatar
      avatar.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePopup();
      });
      // Permitir abrir com Enter/Space quando em foco
      avatar.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          togglePopup(true);
        }
      });
      // Fecha com o X
      closeBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePopup(false);
      });
      // Fecha clicando fora do popup
      document.addEventListener('click', (e) => {
        if (!popup.contains(e.target) && !avatar.contains(e.target)) {
          togglePopup(false);
        }
      });
      // Fecha com ESC
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') togglePopup(false);
      });
      // Logout: se houver form (rota existe) envia POST; senão, fallback (ex: alert ou redirect manual)
      logoutBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        // Se existir form de logout -> submit (mais seguro para Laravel)
        if (logoutForm) {
          logoutForm.submit();
          return;
        }
        // fallback: aqui não usamos route('logout') para evitar erro; faça redirect manual para sua rota de logout
        // ex: window.location.href = '/logout'; // se sua rota GET existir
        // Por enquanto mostro exemplo:
        togglePopup(false);
        alert('Rota de logout não encontrada. Configure uma rota POST nomeada "logout" em web.php se desejar logout funcional.');
      });
      // Ajustes de z-index
      popup.style.zIndex = 1000;
      avatar.style.zIndex = 1100;
    })();
  </script>

  {{-- CSS necessário resumido (garanta que seu CSS atual tenha algo parecido) --}}
  <style>
    .player-info {
      display: none;
      /* ou use opacity/visibility */
    }

    .player-info.active {
      display: block;
    }
  </style>

</aside>
)
Interacoes.blade.php
(
  <div class="interaction-panel">
    {{-- Importa as abas superiores --}}
    @include('includes.Interacoes._abas')

    {{-- Conteúdos das abas --}}
    <div class="tab-content" id="aba-chat">
        @include('includes.Interacoes._chat')
    </div>

    <div class="tab-content" id="aba-fichas" style="display:none;">
        @include('includes.Interacoes._fichas')
    </div>

    <div class="tab-content" id="aba-musicas" style="display:none;">
        @include('includes.Interacoes._musicas')
    </div>

    <div class="tab-content" id="aba-mapas" style="display:none;">
        @include('includes.Interacoes._mapas')
    </div>

    <div class="tab-content" id="aba-config" style="display:none;">
        @include('includes.Interacoes._config')
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('js/interacoes.js') }}"></script>
<script src="{{ asset('js/aba_chat.js') }}"></script>
<script src="{{ asset('js/aba_fichas.js') }}"></script>
<script src="{{ asset('js/aba_musicas.js') }}"></script>
<script src="{{ asset('js/aba_mapas.js') }}"></script>
<script src="{{ asset('js/aba_config.js') }}"></script>

)
Mapa.blade.php
(
  <main class="map-panel">
    <!-- Cabeçalho do mapa (configurações rápidas) -->
    <div class="map-header">
        <div class="map-info">
            <span class="map-label">🔍 Zoom:</span>
            <span class="map-value">100%</span>
        </div>
        <div class="map-info">
            <span class="map-label">📏 Grid:</span>
            <span class="map-value">30px</span>
        </div>
        <div class="map-controls">
            <button class="map-btn">＋</button>
            <button class="map-btn">－</button>
            <button class="map-btn">🎯 Centralizar</button>
        </div>
    </div>

    <!-- Área do mapa -->
    <div class="map-area">
        <img src="https://i.pinimg.com/736x/f0/f9/b1/f0f9b1102da85b5f4a82b4c109d6ecec.jpg" alt="Mapa de RPG">

        <!-- Totens dos personagens -->
        <div class="totem totem-player" style="top: 45%; left: 40%;">
            <div class="outer-ring player">
                <div class="inner-ring">
                    <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Thorin" />
                </div>
            </div>
        </div>

        <div class="totem totem-player" style="top: 55%; left: 50%;">
            <div class="outer-ring player">
                <div class="inner-ring">
                    <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Lyralei" />
                </div>
            </div>
        </div>

        <div class="totem totem-enemy" style="top: 50%; left: 60%;">
            <div class="outer-ring enemy">
                <div class="inner-ring">
                    <img src="https://i.pinimg.com/736x/87/ce/84/87ce8483cfeecd9c5365fdb75c2ff816.jpg" alt="Orc Guerreiro" />
                </div>
            </div>
        </div>
    </div>

    <!-- Legenda de status flutuante -->
    <div class="status-legend floating">
        <h4>🧩 Legenda de Status</h4>
        <ul>
            <li><span class="status red"></span>🔥 Queimando</li>
            <li><span class="status green"></span>☠️ Envenenado</li>
            <li><span class="status yellow"></span>✨ Concentração</li>
            <li><span class="status gray"></span>👻 Invisível</li>
        </ul>
    </div>
</main>

)
app.blade.php
(
  <!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Simulador de RPG')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- CSS Principal -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/includes/iniciativa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/includes/mapa.css') }}">

    <!-- CSS Componentes -->
    <link rel="stylesheet" href="{{ asset('css/componentes/abas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_chat.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_config.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_fichas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_mapas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_musicas.css') }}">

</head>
<body class="@yield('body-class')">
    @yield('content')

    @stack('scripts')
</body>
</html>

)
rpg.blade.php
(
  @extends('layouts.app')

@section('body-class', 'rpg-container')

@section('content')
    @include('includes.Iniciativa')
    @include('includes.Mapa')
    @include('includes.Interacoes')
@endsection

)
web.php
(
  <?php

use Illuminate\Support\Facades\Route;

// Página inicial
Route::get('/', function () {
    return view('rpg'); // resources/views/rpg.blade.php
});

// Página da ficha
Route::get('/ficha', function () {
    return view('includes.ficha'); // resources/views/includes/ficha.blade.php
})->name('ficha');

)
