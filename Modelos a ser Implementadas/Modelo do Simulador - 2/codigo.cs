MODELO-DO-SIMULADOR-2/
│
├── public/
│   ├── css/
│       ├── style.css
│       ├── ficha.css
│   │   └── componentes/
│   │       ├── aba_chat.css
│   │       ├── aba_config.css
│   │       ├── aba_fichas.css
│   │       ├── aba_mapas.css
│   │       ├── aba_musicas.css
│   │       ├── abas.css
│   │   └── includes/
│   │       ├── iniciativa.css
│   │       ├── totens.css
│   │       └── mapa.css
│   └── js/
│       ├── aba_chat.js
│       ├── aba_config.js
│       ├── aba_fichas.js
│       ├── aba_mapas.js
│       └── aba_musicas.js
│       └── iniciativa.js
│       ├── interacoes.js
│       └── mapa.js
│       └── totens.js
├── resources/
│   └── views/
│       ├── includes/
│       │   ├── Interacoes/
│       │   │   ├── _abas.blade.php
│       │   │   ├── _chat.blade.php
│       │   │   ├── _config.blade.php
│       │   │   ├── _fichas.blade.php
│       │   │   ├── _mapas.blade.php
│       │   │   └── _musicas.blade.php
│       │   ├── Totens/
│       │   │   ├── Totens.blade.php
│       │   ├── Ficha.blade.php
│       │   ├── Iniciativa.blade.php
│       │   ├── Interacoes.blade.php
│       │   └── Mapa.blade.php
│       └── layouts/
│           ├── app.blade.php
│       └── rpg.blade.php
│
└── routes/
    └── web.php








Codigos:
aba_chat.css
(
/* ========================================================== 💬 ABA DE CHAT — Frost RPG System (versão corrigida) ========================================================== */

.chat-window {display: flex;flex-direction: column;height: 100%;background: #0a0f1c;border-radius: 10px;overflow: hidden;position: relative; }

/* ==================== ÁREA DAS MENSAGENS ==================== */
.chat-messages {flex: 1;overflow-y: auto;padding: 16px;display: flex;flex-direction: column;gap: 10px;scrollbar-width: thin;scrollbar-color: #1e293b #0a0f1c;/* Evita que o campo de entrada seja coberto */padding-bottom: 90px; }

.chat-messages::-webkit-scrollbar {width: 6px; }
.chat-messages::-webkit-scrollbar-thumb {background: #1e293b;border-radius: 10px; }

/* ==================== MENSAGEM ==================== */
.message {display: flex;align-items: flex-start;gap: 10px; }

.message.dice-roll {justify-content: center; }

/* Avatar */
.avatar {width: 38px;height: 38px;border-radius: 50%;display: flex;align-items: center;justify-content: center;font-weight: bold;color: #fff;font-size: 0.8rem;background: #334155;box-shadow: 0 0 8px rgba(0,0,0,0.4); }

/* Bolha */
.bubble {background: #1e293b;padding: 12px 14px;border-radius: 14px;max-width: 85%;box-shadow: 0 0 8px rgba(0,0,0,0.3);display: flex;flex-direction: column; }

.bubble.player {background: #111827; }

.bubble.gm {border: 1px solid #6366f1;background: #1e1b4b; }

.bubble.dice {border: 1px solid #22d3ee;background: rgba(34, 211, 238, 0.1);color: #67e8f9;text-align: left;box-shadow: 0 0 10px rgba(34,211,238,0.3);border-radius: 12px;padding: 14px; }

/* Nome, texto e hora */
.bubble .name {font-weight: 600;color: #38bdf8;margin-bottom: 4px;font-size: 0.85rem; }

.bubble .text {color: #f1f5f9;font-size: 0.9rem;line-height: 1.4; }

.bubble.dice .text strong {color: #22d3ee; }

.bubble .time {color: #64748b;font-size: 0.7rem;margin-top: 6px;align-self: flex-end; }

/* ==================== CAMPO DE ENTRADA (FIXO NO RODAPÉ) ==================== */
.chat-input {position: absolute;bottom: 0;left: 0;right: 0;background: #0a0f1c;border-top: 1px solid #1e293b;padding: 10px 12px;display: flex;flex-direction: column;gap: 6px;z-index: 10;height: auto;box-shadow: 0 -4px 10px rgba(0,0,0,0.4); }

/* Linha principal */
.input-row {display: flex;align-items: center;gap: 10px; }

.input-row input {flex: 1;background: #1e293b;border: none;border-radius: 10px;padding: 12px;color: #f8fafc;font-size: 0.9rem;outline: none; }

.input-row input::placeholder {color: #64748b; }

.input-row .send-btn {background: #38bdf8;color: #0f172a;border: none;border-radius: 10px;padding: 12px 14px;cursor: pointer;font-size: 1.1rem;transition: background 0.3s; }

.input-row .send-btn:hover {background: #7dd3fc; }

/* Ícones */
.icons {display: flex;justify-content: left;gap: 12px; }

.icons button {background: transparent;border: none;color: #38bdf8;font-size: 1rem;cursor: pointer;transition: color 0.3s; }

.icons button:hover {color: #7dd3fc; }

)
aba_config.css
(
/* =============== CONFIGURAÇÕES — Tema Escuro =============== */
.config-tab { display: flex; flex-direction: column; gap: 20px; padding: 30px; color: #e2e8f0; background: #0f172a; min-height: 100%; }

/* Cabeçalho */
.config-header h2 { color: #38bdf8; font-size: 1.6rem; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
.config-header i { color: #38bdf8; }

/* Cartões */
.config-card { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.4); }
.config-card h3 { color: #38bdf8; margin-bottom: 15px; font-size: 1.2rem; }

/* Conta */
.user-info { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 15px; }
.user-avatar { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #38bdf8; }
.user-details { flex: 1; text-align: left; }
.user-details strong { display: block; font-size: 1.1rem; color: #f8fafc; }
.user-details span { color: #94a3b8; font-size: 0.9rem; }
.edit-btn { background: none; border: 1px solid #38bdf8; color: #38bdf8; padding: 6px 10px; border-radius: 6px; cursor: pointer; transition: 0.3s; }
.edit-btn:hover { background: rgba(56,189,248,0.2); }

/* Botões de conta */
.account-actions { display: flex; gap: 10px; }
.btn-secondary { background: #475569; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; }
.btn-danger { background: #dc2626; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; }

/* Jogadores */
.players-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
.players-list li { display: flex; align-items: center; justify-content: space-between; background: #0a0f1c; padding: 8px 12px; border-radius: 8px; }
.players-list img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; }
.players-list span { flex: 1; color: #f1f5f9; }
.players-list small { color: #94a3b8; font-size: 0.85rem; }
.status { width: 10px; height: 10px; border-radius: 50%; }
.status.online { background: #22c55e; }

/* Backup */
.backup-buttons { display: flex; flex-direction: column; gap: 10px; }
.btn-primary { background: #2563eb; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; }
.btn-success { background: #16a34a; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; }

/* Sobre */
.about p { color: #94a3b8; margin: 4px 0; }
.about strong { color: #f1f5f9; }

)
aba_fichas.css
(

/* ==================== FICHAS DOS PERSONAGENS ==================== */
/* ========================================== */

/* Container principal */
.fichas-aba { padding: 20px; background: #0f172a; color: #f8fafc; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #38bdf8 transparent; animation: fadeIn 0.3s ease; }

@keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

/* Cabeçalho */
.fichas-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.fichas-header h2 { font-family: 'Cinzel Decorative', serif; font-size: 1.4rem; color: #38bdf8; display: flex; align-items: center; gap: 10px; letter-spacing: 0.5px; }
.btn-nova-ficha { background: linear-gradient(90deg, #38bdf8, #2563eb); color: #0f172a; border: none; padding: 10px 18px; border-radius: 10px; cursor: pointer; font-weight: 600; font-family: 'IM Fell English', serif; transition: all 0.3s ease; box-shadow: 0 0 8px rgba(56,189,248,0.4); }
.btn-nova-ficha:hover { background: linear-gradient(90deg, #7dd3fc, #3b82f6); box-shadow: 0 0 12px rgba(56,189,248,0.6); transform: scale(1.03); }

/* ------------------------  FILTROS DE FICHAS  ------------------------ */
.fichas-filtros { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
.fichas-filtros .filtro { background: #1e293b; color: #94a3b8; border: 1px solid #334155; padding: 8px 14px; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 0.9rem; transition: all 0.25s ease; display: flex; align-items: center; gap: 6px; }
.fichas-filtros .filtro:hover { color: #38bdf8; background: rgba(56,189,248,0.1); }
.fichas-filtros .filtro.active { background: #38bdf8; color: #0f172a; border-color: #38bdf8; box-shadow: 0 0 8px rgba(56,189,248,0.5); }

/* ------------------------  LISTA DE FICHAS  ------------------------ */
.lista-fichas { display: flex; flex-direction: column; gap: 14px; }

/* Card base */
.card-ficha { display: grid; grid-template-columns: 60px 1fr auto auto; align-items: center; gap: 16px; background: #1e293b; border-radius: 14px; padding: 12px 16px; border-left: 4px solid #38bdf8; box-shadow: 0 0 6px rgba(0,0,0,0.4); transition: all 0.25s ease; }
.card-ficha:hover { background: #273449; transform: translateY(-3px); box-shadow: 0 0 10px rgba(56,189,248,0.4); }

/* Tipos de ficha */
.card-ficha.em-uso { border-left-color: #38bdf8; }
.card-ficha.manual { border-left-color: #ef4444; }
.card-ficha.usuario { border-left-color: #22c55e; }

/* Avatar */
.ficha-avatar { width: 55px; height: 55px; border-radius: 50%; overflow: hidden; border: 2px solid #38bdf8; flex-shrink: 0; box-shadow: 0 0 6px rgba(56,189,248,0.3); }
.ficha-avatar img { width: 100%; height: 100%; object-fit: cover; }

/* Informações */
.ficha-info { display: flex; flex-direction: column; justify-content: center; }
.ficha-nome { font-size: 1rem; font-weight: 600; color: #f8fafc; }
.ficha-desc { font-size: 0.85rem; color: #94a3b8; }

/* Status */
.ficha-status { font-size: 0.85rem; padding: 6px 10px; border-radius: 8px; font-weight: 500; color: #fff; text-transform: uppercase; letter-spacing: 0.5px; }
.ficha-status.em-uso { background: #2563eb; }
.ficha-status.manual { background: #b91c1c; }
.ficha-status.usuario { background: #15803d; }

/* Ações */
.ficha-acoes { display: flex; align-items: center; gap: 8px; }
.ficha-acoes .btn-ver,
.ficha-acoes .btn-edit { border: none; cursor: pointer; padding: 7px 12px; border-radius: 8px; font-size: 0.85rem; font-weight: 500; display: flex; align-items: center; gap: 6px; transition: all 0.25s ease; }
.ficha-acoes .btn-ver { background: #0f172a; color: #38bdf8; }
.ficha-acoes .btn-ver:hover { background: #1e3a8a; color: #f8fafc; }
.ficha-acoes .btn-edit { background: #1e3a8a; color: #f8fafc; }
.ficha-acoes .btn-edit:hover { background: #2563eb; transform: scale(1.05); }

/* ------------------------  RODAPÉ DE RESUMO  ------------------------ */
.fichas-footer { text-align: center; margin-top: 20px; font-size: 0.9rem; color: #94a3b8; letter-spacing: 0.4px; }
.fichas-footer span { font-weight: 600; }
.fichas-footer .jogadores { color: #38bdf8; }
.fichas-footer .monstros { color: #ef4444; }
.fichas-footer .total { color: #94a3b8; }

/* ------------------------  RESPONSIVIDADE  ------------------------ */
@media (max-width: 700px) { .card-ficha {   grid-template-columns: 55px 1fr;   grid-template-rows: auto auto auto;   gap: 10px; } .ficha-status, .ficha-acoes {   grid-column: span 2;   justify-content: flex-end; } .ficha-acoes {   justify-content: space-between; } }


)
aba_mapas.css
(
/* ==================== PAINEL DE MAPAS ==================== */
.mapas-container { background: linear-gradient(180deg, #1e1e2a, #13131c); color: #f3f4f6; padding: 24px; border-radius: 14px; display: flex; flex-direction: column; gap: 24px; font-family: "Inter", sans-serif; font-size: 12px; }

/* Cabeçalho */
.mapas-header { display: flex; justify-content: space-between; align-items: center; }

.mapas-header h2 { font-size: 1.25rem; color: #c084fc; font-weight: 600; display: flex; align-items: center; gap: 8px; }

.import-map-btn { background: rgba(192, 132, 252, 0.15); border: 1px solid rgba(192, 132, 252, 0.3); color: #c084fc; font-weight: 500; border-radius: 8px; padding: 8px 14px; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: 0.3s; }
.import-map-btn:hover { background: #1d4ed8; color: #fff; }

/* Tabs */
.mapas-tabs { display: flex; gap: 8px; border-bottom: 1px solid #e2e8f0; }

.mapas-tab-btn { background: none; border: none; color: #ffffff; padding: 10px 16px; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.25s ease; font-weight: 500; }
.mapas-tab-btn.active { background: #ffffff; color: #000000; border-bottom: 2px solid #083781; }

/* Conteúdo */
.mapas-section { display: none; }
.mapas-section.active { display: block; animation: fadeIn 0.3s ease; }

@keyframes fadeIn { from {   opacity: 0;   transform: translateY(6px); } to {   opacity: 1;   transform: translateY(0); } }

/* Cards */
.map-section-card { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; padding: 16px; margin-bottom: 16px; }
.map-section-card h3 { color: #c084fc; font-weight: 600; margin-bottom: 12px; font-size: 0.95rem; }

/* Mapa Atual */
.map-current { display: flex; align-items: center; gap: 10px; }
.map-current img { width: 70px; height: 70px; border-radius: 10px; object-fit: cover; border: 1px solid #cbd5e1; }

.map-current div strong { color: #ffffff; font-weight: 600; }
.map-current p { color: #ffffff; font-size: 13px; margin: 2px 0 0; }

/* Listas */
.map-layers,
.map-lights,
.map-section-card ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
.map-layers li,
.map-lights li,
.map-section-card ul li { display: flex; justify-content: space-between; align-items: center; background: rgba(255, 255, 255, 0.03); border-radius: 8px; padding: 8px 10px; color: #ffffff; font-size: 13.5px; }
.map-layers li:hover,
.map-lights li:hover { background: #0572ff; }

/* Interface / Config */
.color-options { display: flex; gap: 8px; margin: 8px 0; }
.color-swatch { width: 24px; height: 24px; border-radius: 6px; cursor: pointer; border: 1px solid rgba(255, 255, 255, 0.3); }

.color-swatch.blue { background: #3b82f6; }
.color-swatch.gray { background: #6b7280; }
.color-swatch.white { background: #f9fafb; border: 1px solid #cbd5e1; }
.color-swatch:hover { border-color: #3b82f6; }

.zoom-controls { display: flex; align-items: center; gap: 8px; margin-top: 6px; }
.zoom-btn { background: #e2e8f0; border: none; color: #1e293b; border-radius: 6px; width: 30px; height: 30px; cursor: pointer; font-weight: bold; }
.zoom-btn:hover { background: #cbd5e1; }

/* Ferramentas */
.tools-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 10px; }
.tools-grid button { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 10px; border-radius: 8px; border: 1px solid #dbeafe; background: #eff6ff; color: #1e3a8a; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.2s ease; }
.tools-grid button:hover { background: #dbeafe; border-color: #93c5fd; }

/* Rodapé */
.mapas-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 10px; font-size: 13px; color: #ffffff; }
.mapas-footer i { color: #ffffff; }

)
aba_musicas.css
(
@import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap');

*{margin:0;padding:0;box-sizing:border-box;font-family:'Rajdhani',sans-serif}

/* Fundo de energia */
.energy-bg{position:absolute;inset:0;background:radial-gradient(circle at center,rgba(100,150,255,.04),transparent 70%);overflow:hidden;z-index:0}
.energy-bg::after{content:"";position:absolute;width:300%;height:300%;background:repeating-radial-gradient(circle,rgba(255,255,255,.02)0px,transparent 2px,transparent 6px);animation:slowDrift 80s linear infinite;opacity:.3}
@keyframes slowDrift{from{transform:translate(0,0)rotate(0deg)}to{transform:translate(-10%,-10%)rotate(360deg)}}

/* Painel principal */
.holo-sidebar{position:relative;max-width:420px;width:100%;height:90vh;border-radius:28px;padding:20px;background:rgba(20,26,38,.55);border:1px solid rgba(255,255,255,.08);box-shadow:0 20px 50px rgba(0,0,0,.4);backdrop-filter:blur(25px)saturate(180%);display:flex;flex-direction:column;justify-content:space-between;transition:all .4s ease;z-index:2;overflow:hidden;box-sizing:border-box;}

/* Cabeçalho */
.holo-header{text-align:center}
.holo-header span{display:block;font-size:1.3rem;font-weight:600;color:#e6eaf3;letter-spacing:2px;text-transform:uppercase}
.energy-bar{width:100%;height:3px;background:linear-gradient(90deg,rgba(120,170,255,.8),rgba(200,230,255,.2));border-radius:2px;margin-top:12px;animation:subtleFlow 6s ease-in-out infinite;background-size:200%}
@keyframes subtleFlow{0%,100%{background-position:0%}50%{background-position:100%}}

/* Módulo de reprodução */
.now-playing{text-align:center;margin-top:25px}
.holo-disc{position:relative;display:inline-block;width:clamp(96px,30vw,220px);aspect-ratio:1/1;border-radius:50%;overflow:hidden;box-shadow:0 6px 30px rgba(0,0,0,.4);transition:transform .5s ease;flex:0 0 auto}
.holo-disc img{width:100%;height:100%;object-fit:cover;border-radius:50%;animation:slowSpin 16s linear infinite;filter:saturate(110%)contrast(110%)}
.holo-disc:hover{transform:scale(1.05)}
@keyframes slowSpin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
.now-playing h2{color:#e0e6f0;font-size:1.3rem;font-weight:600;margin-top:18px;letter-spacing:1px}
.now-playing p{color:#8b96ab;font-size:.9rem;margin-top:5px}

/* Controles */
.controls{display:flex;justify-content:center;gap:25px;margin:25px 0}
.control-btn{width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);color:#e0e6f0;font-size:1.3rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .3s ease}
.control-btn:hover{background:rgba(255,255,255,.08);transform:scale(1.1);color:#8aa3e1}
.control-btn.play{background:linear-gradient(145deg,rgba(120,150,255,.15),rgba(255,255,255,.05));border:1px solid rgba(120,150,255,.3);color:#a8c2ff}
.control-btn.play:hover{box-shadow:0 0 25px rgba(130,160,255,.2)}

/* Playlist */
.playlist{flex:1 1 auto;display:flex;flex-direction:column;justify-content:flex-end;min-height:0;overflow:hidden}
.playlist-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.playlist h3{color:#d9deea;font-size:1rem;font-weight:600;letter-spacing:1px}
.btn-import{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.15);color:#d4daf0;border-radius:10px;padding:8px 16px;cursor:pointer;transition:all .3s}
.btn-import:hover{background:rgba(255,255,255,.08);color:#a8c2ff}
.playlist ul{list-style:none;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#a8b3c7 transparent;padding-right:5px;max-height:calc(100% - 48px)}
.playlist ul::-webkit-scrollbar{width:4px}
.playlist ul::-webkit-scrollbar-thumb{background-color:#7c8cb3;border-radius:4px}
.song{padding:10px 14px;border-radius:8px;margin-bottom:6px;background:rgba(255,255,255,.02);color:#cfd7ea;font-size:.95rem;transition:all .3s ease}
.song:hover{background:rgba(255,255,255,.07);transform:translateX(6px)}
.song.active{background:linear-gradient(90deg,rgba(120,150,255,.15),rgba(255,255,255,.04));border-left:3px solid #9fb4ff;color:#fff;font-weight:600}

)
abas.css
(
/* ==================== PAINEL DE INTERAÇÃO ==================== */
.interaction-panel { display: flex; flex-direction: column; background: #0f172a; border-left: 1px solid #1e293b; color: #f8fafc; font-family: "Poppins", sans-serif; }

/* Abas superiores */
.tabs { display: flex; justify-content: space-around; background: #0a0f1c; padding: 10px; border-bottom: 1px solid #1e293b; }
.tab { background: transparent; border: none; font-weight: 500; cursor: pointer; color: #94a3b8; padding: 8px 12px; border-radius: 8px; transition: background 0.3s, color 0.3s; }
.tab:hover { background: rgba(148,163,184,0.1); }
.tab.active { color: #38bdf8; background: rgba(56,189,248,0.15); border-bottom: 2px solid #38bdf8; }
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
aba_config.js
(
// Aba de Configurações — Frost RPG System
document.addEventListener("DOMContentLoaded", () => {
  const exportBtn = document.querySelector(".btn-primary");
  const importBtn = document.querySelector(".btn-success");

  exportBtn?.addEventListener("click", () => {
    alert("Exportação de campanha iniciada!");
  });

  importBtn?.addEventListener("click", () => {
    alert("Importação de campanha iniciada!");
  });
});

)
aba_fichas.js
(

)
aba_mapas.js
(
// ======================= ABA DE MAPAS — Frost RPG =======================
document.addEventListener("DOMContentLoaded", () => {
  const tabButtons = document.querySelectorAll(".mapas-tab-btn");
  const sections = document.querySelectorAll(".mapas-section");

  // Alternar entre seções
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.target;

      // Remover estado ativo
      tabButtons.forEach(b => b.classList.remove("active"));
      sections.forEach(s => s.classList.remove("active"));

      // Ativar a aba selecionada
      btn.classList.add("active");
      document.getElementById(`mapas-${target}`).classList.add("active");
    });
  });

  // Exemplo de ação: botão importar mapa
  const importBtn = document.querySelector(".import-map-btn");
  importBtn.addEventListener("click", () => {
    alert("Função de importação de mapa em desenvolvimento 🗺️");
  });
});

)
aba_musicas.js
(
// ======================= PLAYER DE MÚSICA RPG =======================

document.addEventListener("DOMContentLoaded", () => {
  const playBtn = document.getElementById('play-btn');
  const pauseBtn = document.getElementById('pause-btn');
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

  // 🎧 Elemento de áudio (elemento <audio> adicionado no DOM)
  const audioEl = document.getElementById('audio-player') || new Audio();
  // Se existe o elemento no DOM, usamos ele; caso contrário, usamos o objeto Audio criado em memória
  const audio = audioEl instanceof HTMLAudioElement ? audioEl : audioEl;
  if (!audio.src) audio.src = musics[current].file;
  let isPlaying = false;

  // 🔄 Atualiza o player
  function loadMusic(index) {
    const m = musics[index];
  cover.src = m.cover;
  // Usar ícones HTML/CSS que já existem na página (não componentes Blade via JS)
  title.innerHTML = `<i class="fa-solid fa-music"></i> ${m.title}`;
  artist.innerHTML = `<i class="fa-solid fa-user"></i> Compositor: ${m.artist}`;
  audio.src = m.file;

    document.querySelectorAll('.music-item').forEach((i, idx) => {
      i.classList.toggle('active', idx === index);
    });
  }

  // ▶️ Reproduzir
  playBtn && playBtn.addEventListener('click', () => {
    audio.play();
    isPlaying = true;
    playBtn.classList.add('hidden');
    pauseBtn && pauseBtn.classList.remove('hidden');
  });

  // ⏸️ Pausar
  pauseBtn && pauseBtn.addEventListener('click', () => {
    audio.pause();
    isPlaying = false;
    pauseBtn.classList.add('hidden');
    playBtn && playBtn.classList.remove('hidden');
  });

  // ⏭ Próxima
  nextBtn && nextBtn.addEventListener('click', () => {
    current = (current + 1) % musics.length;
    loadMusic(current);
    if (isPlaying) audio.play();
  });

  // ⏮ Anterior
  prevBtn && prevBtn.addEventListener('click', () => {
    current = (current - 1 + musics.length) % musics.length;
    loadMusic(current);
    if (isPlaying) audio.play();
  });

  // 🎵 Selecionar música da lista
  // Re-obter itens (caso a lista seja atualizada dinamicamente)
  document.querySelectorAll('.music-item').forEach((item, index) => {
    item.addEventListener('click', () => {
      current = index;
      loadMusic(current);
      if (isPlaying) audio.play();
    });
  });

  // ➕ Adicionar música (placeholder)
  addMusicBtn && addMusicBtn.addEventListener('click', () => {
    alert("Função de adicionar música em breve 🎵");
  });

  // 🔁 Atualiza botão conforme fim da música
  audio.addEventListener && audio.addEventListener('ended', () => {
    current = (current + 1) % musics.length;
    loadMusic(current);
    audio.play();
  });

  // Inicializa
  loadMusic(current);
});

)
interacoes.js
(
// =======================================================
// 🎯 INTERAÇÕES RPG — Controle de Abas do Painel
// =======================================================
// Inicializador robusto para as abas do painel de interação
(() => {
    function init() {
        const tabs = document.querySelectorAll('.interaction-panel .tab');
        const panels = document.querySelectorAll('.interaction-panel .tab-content');

        if (!tabs.length || !panels.length) {
            console.warn('[INTERAÇÕES RPG] Sem abas encontradas.');
            return;
        }

        // Alternar abas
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

        // Carregar última aba ativa (localStorage)
        const lastTab = localStorage.getItem('activeTab');
        const defaultTab = tabs[0];
        const activeTab = lastTab
            ? Array.from(tabs).find(tab => tab.dataset.target === lastTab) || defaultTab
            : defaultTab;

        // Define a aba inicial
        tabs.forEach(tab => tab.classList.remove('active'));
        activeTab.classList.add('active');
        showTab(activeTab.dataset.target);

        // Clique nas abas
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

        // Animação de transição (apenas uma vez)
        if (!document.head.querySelector('#interaction-panel-fade-style')) {
            const style = document.createElement('style');
            style.id = 'interaction-panel-fade-style';
            style.textContent = `
                .fade-in { animation: fadeInTab 0.25s ease-in-out; }
                @keyframes fadeInTab { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
            `;
            document.head.appendChild(style);
        }

        console.log('%c[INTERAÇÕES RPG] Painel de abas inicializado.', 'color:#38bdf8;font-weight:bold;');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        // DOMContentLoaded já ocorreu, inicializa imediatamente
        init();
    }
})();

)
_abas.blade.php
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
_config.blade.php
(
<!-- ===================================================== -->
<!-- ⚙️ ABA DE CONFIGURAÇÕES — Frost RPG System            -->
<!-- ===================================================== -->
<div class="tab-content config-tab" id="aba-config">

  <!-- Cabeçalho -->
  <div class="config-header">
    <h2><i class="fa-solid fa-gear"></i> Configurações Gerais</h2>
  </div>

  <!-- Conta -->
  <div class="config-card">
    <h3>Conta</h3>
    <div class="user-info">
      <img src="https://via.placeholder.com/60" alt="Avatar" class="user-avatar">
      <div class="user-details">
        <strong>King Dreemun</strong>
        <span>Mestre</span>
      </div>
      <button class="edit-btn">Editar</button>
    </div>

    <div class="account-actions">
      <button class="btn-secondary">Alterar Senha</button>
      <button class="btn-danger">Sair</button>
    </div>
  </div>

  <!-- Jogadores da Sessão -->
  <div class="config-card">
    <h3>Jogadores da Sessão</h3>
    <ul class="players-list">
      <li><img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt=""><span>Frost Salazar</span><small>Jogador</small><span class="status online"></span></li>
      <li><img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt=""><span>Sofia Forest</span><small>Jogador</small><span class="status online"></span></li>
      <li><img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt=""><span>Kyle Abson</span><small>Jogador</small><span class="status online"></span></li>
      <li><img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt=""><span>Victor Jasper</span><small>Jogador</small><span class="status online"></span></li>
    </ul>
  </div>

  <!-- Backup -->
  <div class="config-card">
    <h3>Backup</h3>
    <div class="backup-buttons">
      <button class="btn-primary"><i class="fa-solid fa-download"></i> Exportar Campanha</button>
      <button class="btn-success"><i class="fa-solid fa-upload"></i> Importar Campanha</button>
    </div>
  </div>

  <!-- Sobre -->
  <div class="config-card about">
    <h3>Sobre</h3>
    <p>Versão: <strong>2.1.4</strong></p>
    <p>Última atualização: <strong>15/12/2024</strong></p>
    <p>Licença: <strong>Premium</strong></p>
  </div>
</div>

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
_mapas.blade.php
(
<!-- ===================================================== -->
<!-- 🗺️ ABA DE MAPAS — Frost RPG System -->
<!-- ===================================================== -->
<div class="tab-content mapas-tab" id="aba-mapas">
  <div class="mapas-container">

    <!-- Cabeçalho -->
    <div class="mapas-header">
      <h2><i class="fa-solid fa-draw-polygon icon"></i> Controles do Mapa</h2>
      <button class="import-map-btn" title="Importar novo mapa">
        <i class="fa-solid fa-upload icon"></i> Importar Mapa
      </button>
    </div>

    <!-- Alternador de seções -->
    <div class="mapas-tabs">
      <button class="mapas-tab-btn active" data-target="controles">Controles</button>
      <button class="mapas-tab-btn" data-target="configuracoes">Configurações</button>
    </div>

    <!-- ==================== SEÇÃO CONTROLES ==================== -->
    <div class="mapas-section active" id="mapas-controles">

      <!-- Mapa Atual -->
      <div class="map-section-card">
        <h3>Mapa Atual</h3>
        <div class="map-current">
          <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Mapa Atual">
          <div>
            <strong>Câmara Antiga</strong>
            <p>1200x800 • Grid 30px</p>
          </div>
        </div>
      </div>

      <!-- Camadas -->
      <div class="map-section-card">
        <h3>Camadas</h3>
        <ul class="map-layers">
          <li><i class="fa-solid fa-layer-group icon"></i> Terreno Base <input type="checkbox" checked></li>
          <li><i class="fa-solid fa-box icon"></i> Objetos <input type="checkbox" checked></li>
          <li><i class="fa-solid fa-cloud icon"></i> Névoa de Guerra <input type="checkbox"></li>
          <li><i class="fa-solid fa-border-all icon"></i> Grid <input type="checkbox" checked></li>
          <li><i class="fa-solid fa-user-group icon"></i> Tokens <input type="checkbox" checked></li>
        </ul>
      </div>

      <!-- Iluminação -->
      <div class="map-section-card">
        <h3>Iluminação</h3>
        <ul class="map-lights">
          <li><i class="fa-solid fa-sun icon"></i> Luz do Dia</li>
          <li><i class="fa-solid fa-fire icon"></i> Tocha</li>
          <li><i class="fa-solid fa-moon icon"></i> Escuridão</li>
          <li><i class="fa-solid fa-lightbulb icon"></i> Luz de Vela</li>
        </ul>
      </div>

      <!-- Ferramentas -->
      <div class="map-section-card">
        <h3>Ferramentas</h3>
        <div class="tools-grid">
          <button><i class="fa-solid fa-arrow-pointer"></i> Selecionar</button>
          <button><i class="fa-solid fa-pen"></i> Desenhar</button>
          <button><i class="fa-solid fa-eraser"></i> Apagar</button>
          <button><i class="fa-solid fa-ruler"></i> Medir</button>
          <button><i class="fa-solid fa-user-plus"></i> Add Token</button>
          <button><i class="fa-solid fa-cloud-moon"></i> Névoa</button>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO CONFIGURAÇÕES ==================== -->
    <div class="mapas-section" id="mapas-configuracoes">

      <!-- Interface -->
      <div class="map-section-card">
        <h3>Interface</h3>
        <label>Tamanho do Grid:</label>
        <select>
          <option>20px</option>
          <option selected>30px</option>
          <option>40px</option>
        </select>

        <label>Cor do Grid:</label>
        <div class="color-options">
          <span class="color-swatch blue"></span>
          <span class="color-swatch gray"></span>
          <span class="color-swatch white"></span>
        </div>

        <label>Zoom:</label>
        <div class="zoom-controls">
          <button class="zoom-btn">−</button>
          <span>100%</span>
          <button class="zoom-btn">+</button>
        </div>
      </div>

      <!-- Sessão -->
      <div class="map-section-card">
        <h3>Sessão</h3>
        <ul>
          <li><input type="checkbox" checked> Som Ambiente</li>
          <li><input type="checkbox"> Rolagens Automáticas</li>
          <li><input type="checkbox" checked> Notificações</li>
          <li><input type="checkbox"> Snap to Grid</li>
          <li><input type="checkbox"> Mostrar Coordenadas</li>
        </ul>
      </div>

      <!-- Visibilidade -->
      <div class="map-section-card">
        <h3>Visibilidade</h3>
        <ul>
          <li><input type="checkbox" checked> Visão dos Jogadores</li>
          <li><input type="checkbox"> Linha de Visão</li>
          <li><input type="checkbox" checked> Alcance de Movimento</li>
        </ul>
      </div>

      <!-- Dados -->
      <div class="map-section-card">
        <h3>Dados</h3>
        <ul>
          <li><input type="checkbox"> Animação de Rolagem</li>
          <li><input type="checkbox" checked> Som dos Dados</li>
          <li><input type="checkbox"> Rolagens Públicas</li>
        </ul>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="mapas-footer">
      <span><i class="fa-solid fa-circle-check text-green-400"></i> Mapa Carregado</span>
      <span>Grid: 30x40</span>
      <span>Zoom: 100%</span>
    </div>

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
    <div class="energy-bg"></div>

    <aside class="holo-sidebar">
        <div class="holo-particles"></div>

        <div class="holo-header">
            <span>Music Core</span>
            <div class="energy-bar"></div>
        </div>

        <div class="now-playing">
            <div class="holo-disc">
                <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="Album Cover">
                <div class="disc-glow"></div>
            </div>
            <h2>Neural Symphony</h2>
            <p>Frost AI System</p>
        </div>

        <div class="controls">
            <button class="control-btn">⏮</button>
            <button class="control-btn play">▶</button>
            <button class="control-btn">⏭</button>
        </div>

        <div class="playlist">
            <div class="playlist-header">
                <h3>Lista de Músicas</h3>
                <button class="btn-import">+ Importar</button>
            </div>

            <ul>
                <li class="song active">Cyber Pulse - Nexus</li>
                <li class="song">Aurora Code - Vega</li>
                <li class="song">Quantum Drift - Orion</li>
                <li class="song">Plasma Mind - Frost</li>
                <li class="song">Echoes of Neon - EVE</li>
            </ul>
        </div>
    </aside>

</div>

<!-- Incluir CSS/JS do componente quando este include for renderizado isoladamente -->
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/componentes/aba_musicas.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('js/aba_musicas.js') }}" defer></script>
    @endpush
@endonce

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
