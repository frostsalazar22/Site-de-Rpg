Codigos/
│
    public/
    │
    ├── css/
    │   ├── overrides/
    │   │   ├── scale-small.css
    │   │   ├── scale-medium.css
    │   │   ├── scale-large.css
    │   │   └── scale-xlarge.css
    │   │
    │   ├── ficha.css
    │   └── style.css
    │
    ├── js/
    │   ├── aba_chat.js
    │   ├── aba_config.js
    │   ├── aba_fichas.js
    │   ├── aba_mapas.js
    │   ├── aba_musicas.js
    │   ├── css-loader.js
    │   ├── ficha.js
    │   ├── grid.js
    │   ├── iniciativa.js
    │   ├── interacoes.js
    │   ├── mapa.js
    │   ├── scale-by-screen.js
    │   ├── scale-fix.js
    │   └── totens.js
    │
    resources/
    │
    └── views/
        │
        │
    │   ├── includes/
        │   │
        │   ├── Interacoes/
        │   │   ├── _abas.blade.php
        │   │   ├── _chat.blade.php
        │   │   ├── _config.blade.php
        │   │   ├── _fichas.blade.php
        │   │   ├── _mapas.blade.php
        │   │   └── _musicas.blade.php
        │   │
        │   └── Totens/
        │       └── Totens.blade.php
        │
    │   ├── CardAvatar.blade.php
    │   ├── Ficha.blade.php
    │   ├── Iniciativa.blade.php
    │   ├── Interacoes.blade.php
        └── Mapa.blade.php
    │   ├── layouts/
        │   ├── app.blade.php
  │   └── rpg.blade.php





Codigos dos arquivos estão em seus respectivos diretórios.
scale-small.css
(
:root{
  --ui-scale: 0.88;
  --sidebar-w: 220px;
  --right-w: 220px;
  --avatar-size: 60px;
  --totem-size: 110px;
  --card-avatar: 40px;
  --base-font-size: 13px;
}

)
scale-medium.css
(
:root{
  --ui-scale: 1;
  --sidebar-w: 300px;
  --right-w: 350px;
  --avatar-size: 80px;
  --totem-size: 140px;
  --card-avatar: 46px;
  --base-font-size: 16px;
}

)
scale-large.css
(
:root{
  --ui-scale: 1.06;
  --sidebar-w: 340px;
  --right-w: 420px;
  --avatar-size: 96px;
  --totem-size: 170px;
  --card-avatar: 48px;
  --base-font-size: 18px;
}
)
scale-xlarge.css
(
:root{
  --ui-scale: 1.15;
  --sidebar-w: 380px;
  --right-w: 460px;
  --avatar-size: 100px;
  --totem-size: 180px;
  --card-avatar: 52px;
  --base-font-size: 20px;
}
)
ficha.css
(
/* ============================================ Grimório Arcano Premium — Dark Arcane v3 Estilo Premium • Fosco • Zero Neon ============================================ */ /* VARIÁVEIS */ :root{ --bg: #08090a; --panel: #0f1314; --panel-2: #0c0f10; --card: #0b0d0e; --muted: #94a3b8; --accent: #4ea3d6; --accent-2: #366b8c; --pad: 14px; --radius: 12px; --fs-title: clamp(14px, 1.1vw, 18px); --fs-small: clamp(12px, 0.9vw, 14px); --shadow: 0 6px 18px rgba(2, 6, 8, 0.6); --gold-1: #e8c070; --gold-2: #c88f34; --accent-blue: #3fb0ff; }

/* RESET */ *{ margin: 0; padding: 0; box-sizing: border-box; }

html, body{ height: 100%; background: linear-gradient(180deg, var(--bg), #050607); color: #dceaf6; font-family: Inter, system-ui, Roboto; }

body{ padding: 16px; }

/* NOISE */ body::before{ content: ""; position: fixed; inset: 0; pointer-events: none; background-image: url("data:image/svg+xml; utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120'><filter id='n'><feTurbulence baseFrequency='0.9' numOctaves='1' stitchTiles='stitch'/><feColorMatrix type='saturate' values='0'/></filter><rect width='120' height='120' filter='url(%23n)' opacity='0.02'/></svg>"); opacity: 1; mix-blend-mode: overlay; }

/* LAYOUT */ .layout{ display: grid; grid-template-columns: clamp(300px, 20vw, 380px) 1fr clamp(320px, 22vw, 420px); gap: 18px; min-height: 100vh; padding: 18px; }

/* PAINÉIS */ .panel{ background: linear-gradient(180deg, var(--panel), var(--panel-2)); border-radius: calc(var(--radius) + 4px); padding: var(--pad); border: 1px solid rgba(78, 163, 214, 0.06); box-shadow: var(--shadow); overflow: auto; }

.center{ border-left: 1px solid rgba(255, 255, 255, 0.03); border-right: 1px solid rgba(255, 255, 255, 0.03); }

/* TÍTULOS */ .title{ color: var(--accent); font-weight: 700; font-size: var(--fs-title); margin-bottom: 10px; display: flex; align-items: center; }

.title::after{ content: ""; flex: 1; height: 2px; margin-left: 12px; border-radius: 2px; background: linear-gradient(90deg, transparent, var(--accent)); opacity: 0.9; }

/* AVATAR */ .avatar img{ width: 100%; height: 220px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.04); box-shadow: inset 0 -10px 30px rgba(2, 6, 8, 0.6); }

/* ID TABLE */ .id-table{ margin-top: 12px; font-size: var(--fs-small); }

.id-table div{ display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed rgba(255, 255, 255, 0.03); }

.id-table span{ color: var(--muted); }

/* ATRIBUTOS */ .attr-grid{ display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 12px; }

.attr{ background: linear-gradient( 180deg, rgba(255, 255, 255, 0.01), rgba(0, 0, 0, 0.06) ); padding: 10px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.03); text-align: center; font-size: 13px; }

.attr .lbl{ color: var(--muted); font-weight: 600; }

.attr .v{ color: var(--accent); font-weight: 800; font-size: 18px; }

.attr .m{ font-size: 12px; color: #bcd8e8; margin-top: 6px; }

/* ABAS */ .tabs{ display: flex; gap: 8px; margin: 6px 0 12px; flex-wrap: wrap; }

.tab{ padding: 8px 12px; border-radius: 999px; background: transparent; border: 1px solid rgba(255, 255, 255, 0.04); color: var(--muted); cursor: pointer; font-weight: 600; font-size: 13px; transition: 0.18s ease; backdrop-filter: blur(2px); }

.tab:hover{ transform: translateY(-2px); }

.tab.active{ color: #042231; background: linear-gradient(180deg, var(--accent), var(--accent-2)); box-shadow: 0 6px 20px rgba(46, 90, 120, 0.16); }

/* COMBATE */ .combat-grid{ display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }

.combat-box{ background: linear-gradient( 180deg, rgba(255, 255, 255, 0.01), rgba(0, 0, 0, 0.06) ); padding: 10px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.04); text-align: center; font-size: 13px; }

.combat-box .big{ font-size: 16px; color: var(--accent); font-weight: 700; margin-top: 6px; }

/* BOX */ .box{ background: linear-gradient( 180deg, rgba(255, 255, 255, 0.01), rgba(0, 0, 0, 0.05) ); padding: 10px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.03); margin-bottom: 10px; font-size: 13px; }

/* ============================================ PERÍCIAS — Dark Arcane Premium v3 ============================================ */ 

.skills-grid{ display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; margin-top: 14px; }

/* CARD BASE */ .skill-card{ background: linear-gradient(180deg, #0d1012, #090b0c); border: 1px solid rgba(255, 255, 255, 0.035); border-radius: 12px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; transition: 0.2s ease; font-size: 13px; position: relative; overflow: hidden; }

/* Fosco */ .skill-card::before{ content: ""; position: absolute; inset: 0; background: radial-gradient( ellipse at top, rgba(255, 255, 255, 0.03), transparent 70% ); opacity: 0.4; pointer-events: none; }

/* Hover */ .skill-card:hover{ border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 6px 22px rgba(30, 70, 95, 0.25); }

/* LADO ESQUERDO */ .skill-left{ display: flex; flex-direction: column; gap: 2px; }

.skill-name{ font-weight: 700; color: #e5f2ff; letter-spacing: 0.3px; }

.skill-attr{ font-size: 11px; color: var(--muted); opacity: 0.85; }

/* LADO DIREITO */ .skill-right{ font-size: 16px; font-weight: 800; color: var(--accent); text-align: right; text-shadow: 0 0 6px rgba(78, 163, 214, 0.12); min-width: 38px; }

/* PROFICIÊNCIA */ .skill-card.proficient{ border-color: rgba(78, 163, 214, 0.25); background: linear-gradient(180deg, #0e1417, #0b0e11); box-shadow: inset 0 0 14px rgba(78, 163, 214, 0.12), 0 0 0 1px rgba(78, 163, 214, 0.08); }

.skill-card.proficient .skill-right{ color: var(--accent); text-shadow: 0 0 8px rgba(78, 163, 214, 0.35); }

.skill-card.proficient::after{ content: "★"; position: absolute; top: 8px; right: 10px; font-size: 12px; color: rgba(78, 163, 214, 0.45); pointer-events: none; }

/* ============================================ ESPECIALIZAÇÕES — Premium Fosco ============================================ */ .spec-grid{ display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 12px; margin-top: 16px; }

.spec-card{ background: linear-gradient(180deg, #0c0f10, #090c0d); border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.04); padding: 12px; display: flex; gap: 12px; align-items: flex-start; transition: 0.18s ease; font-size: 13px; }

.spec-card.unlocked{ border-color: var(--accent); box-shadow: 0 0 14px rgba(78, 163, 214, 0.14); }

.spec-card.locked{ opacity: 0.45; }

.spec-icon{ font-size: 26px; }

.spec-content{ display: flex; flex-direction: column; }

.spec-name{ font-size: 15px; color: #dceaf6; font-weight: 700; }

.spec-req{ margin-top: 4px; font-size: 12px; color: var(--muted); opacity: 0.85; }

/* ===================================================== MAGIAS — LISTA + SLOTS + POPUP ===================================================== */ .spell-slots{ display: flex; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }

.spell-slot-card{ width: 72px; height: 72px; border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.05); background: linear-gradient(180deg, #0b0e10, #070b0d); position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 6px; font-size: 11px; color: var(--muted); transition: 0.2s ease; }

.spell-slot-card:hover{ border-color: var(--accent); transform: translateY(-3px); }

.spell-slot-card img{ position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.85; }

.slot-label{ position: relative; z-index: 3; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6); font-weight: 600; }

.spell-list{ display: flex; flex-direction: column; gap: 12px; }

.spell-card{ background: linear-gradient(180deg, #0b0d0e, #0a0c0d); border: 1px solid rgba(78, 163, 214, 0.08); border-radius: 12px; padding: 10px 12px; display: flex; gap: 12px; align-items: center; cursor: pointer; transition: 0.18s ease; }

.spell-card:hover{ border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 8px 22px rgba(20, 60, 80, 0.25); }

.thumb{ width: 56px; height: 56px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.05); object-fit: cover; background: #111; }

.spell-info{ flex: 1; display: flex; flex-direction: column; }

.spell-name{ font-size: 14px; font-weight: 700; color: #d8e8f7; }

.spell-meta{ display: flex; gap: 8px; margin-top: 4px; font-size: 11px; color: var(--muted); }

/* POPUP */ .spell-backdrop{ position: fixed; inset: 0; background: rgba(0, 0, 0, 0.55); opacity: 0; pointer-events: none; transition: 0.25s ease; z-index: 900; }

.spell-backdrop.show{ opacity: 1; pointer-events: auto; }

.spell-popup{ position: fixed; left: 50%; top: 50%; transform: translate(-50%, -50%) scale(0.85); width: 320px; max-width: 90%; background: linear-gradient(180deg, #0b0d0e, #090c0d); border: 1px solid rgba(78, 163, 214, 0.12); border-radius: 14px; box-shadow: 0 8px 26px rgba(0, 0, 0, 0.55); opacity: 0; pointer-events: none; transition: 0.25s ease; z-index: 999; }

.spell-popup.show{ opacity: 1; pointer-events: auto; transform: translate(-50%, -50%) scale(1); }

.popup-header{ padding: 10px 14px; background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid rgba(255, 255, 255, 0.04); border-radius: 14px 14px 0 0; cursor: grab; display: flex; justify-content: space-between; align-items: center; }

.popup-title{ font-size: 15px; font-weight: 700; color: var(--accent); }

.popup-close{ background: none; border: none; color: var(--muted); font-size: 18px; cursor: pointer; }

.popup-body{ padding: 14px; }

.popup-thumb{ width: 86px; height: 86px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.05); float: right; margin-left: 12px; object-fit: cover; background: #111; }

.popup-meta{ display: flex; gap: 8px; margin-bottom: 12px; font-size: 12px; color: var(--muted); }

.popup-info{ margin-bottom: 10px; font-size: 13px; }

.popup-info strong{ display: block; color: var(--accent); margin-bottom: 3px; }

/* TEXTAREA */ textarea{ width: 100%; min-height: 88px; background: linear-gradient(180deg, #071015, #051018); border: 1px solid rgba(255, 255, 255, 0.03); padding: 12px; border-radius: 10px; color: #dceaf6; font-size: 13px; resize: vertical; }

/* CHART */ .chart-wrapper{ max-width: 700px; height: 360px; margin: 0 auto 20px; }

.chart-wrapper canvas{ width: 100% !important; height: 100% !important; }

/* RESPONSIVO */ @media (max-width: 1200px){ .layout{ grid-template-columns: clamp(260px, 26vw, 300px) 1fr clamp( 260px, 24vw, 320px ); }

 }

@media (max-width: 900px){ .layout{ grid-template-columns: 1fr; gap: 12px; }

.right{ grid-column: 1/-1; }

 }

@media (max-width: 420px){ .attr-grid{ grid-template-columns: repeat(2, 1fr); }

.combat-grid{ grid-template-columns: 1fr; }

.avatar img{ height: 160px; }

.spell-card{ flex-direction: column; align-items: flex-start; gap: 8px; }

.spell-popup{ width: 94%; }

 }

/* ============================================================
   Inventory HUD (scoped to #tab-inventario to avoid global overrides)
   Imported and adapted from `pagina - inventory.css`
============================================================ */

#tab-inventario .hud-container {
	display: flex;
	gap: 20px;
	width: 100%;
	max-width: 1200px;
	margin: 18px 0;
	padding: 18px;

	border-radius: 12px;
	backdrop-filter: blur(10px);
	background: rgba(12, 16, 22, 0.28);
	border: 1px solid rgba(120, 180, 225, 0.12);
	box-shadow:
		0 0 18px rgba(0, 150, 255, 0.04),
		inset 0 0 14px rgba(0, 80, 160, 0.04);
}

/* Removed empty rule; specific item detail styles follow below for both inventory scope
   and when the details panel is cloned into the right-side .panel.right */
#tab-inventario .panel-title {
	text-align: center;
	font-size: 18px;
	margin-bottom: 22px;
	color: #a7d3ff;
	font-weight: 600;
	letter-spacing: 3px;
	text-transform: uppercase;
	opacity: 0.9;
}

#tab-inventario .panel-title::after {
	content: "";
	display: block;
	width: 50%;
	height: 1px;
	margin: 10px auto 0;
	background: rgba(150, 200, 255, 0.25);
}

#tab-inventario .section-title {
	margin: 4px 0 12px;
	font-size: 14px;
	text-transform: uppercase;
	letter-spacing: 2px;
	color: #8fc4ff;
	opacity: 0.7;
}

#tab-inventario .equipped-section { margin-bottom: 26px; }

#tab-inventario .equipped-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 14px;
}

#tab-inventario .slot-empty {
	height: 100px;
	border-radius: 10px;
	border: 1px dashed rgba(130, 170, 220, 0.35);
	background: rgba(20, 25, 34, 0.22);
	color: transparent;

	font-size: 12px;
	letter-spacing: 2px;
	display: flex;
	align-items: center;
	justify-content: center;
	text-transform: uppercase;

	backdrop-filter: blur(1px);
}

#tab-inventario .grid {
	display: grid;
	grid-template-columns: repeat(5, 1fr);
	gap: 14px;
}

#tab-inventario .item-card {
	position: relative;

	background: rgba(16, 20, 28, 0.55);
	border: 1px solid rgba(120, 180, 230, 0.22);
	border-radius: 10px;
	height: 100px;
	overflow: hidden;
	cursor: pointer;

	display: flex;
	align-items: center;
	justify-content: center;

	transition: 0.15s ease;
}

#tab-inventario .item-card:hover {
	transform: scale(1.04);
	border-color: rgba(170, 225, 255, 0.65);
}

#tab-inventario .item-card.active {
	border-color: #00aaff;
	box-shadow:
		0 0 15px rgba(0, 150, 255, 0.45),
		inset 0 0 12px rgba(0, 180, 255, 0.15);
}

#tab-inventario .item-card img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	opacity: 0.88;
	transition: opacity 0.15s;
}

#tab-inventario .item-card:hover img { opacity: 1; }

#tab-inventario .equipped-item {
	border-color: rgba(0, 160, 255, 0.95) !important;
	box-shadow:
		inset 0 0 16px rgba(0, 160, 255, 0.25),
		0 0 14px rgba(0, 160, 255, 0.28);
}

#tab-inventario .equipped-item img { opacity: 1; }

#tab-inventario .marker.equipped {
	position: absolute;
	top: 6px;
	left: 6px;
	font-size: 13px;
	font-weight: 700;

	padding: 3px 7px;

	background: rgba(0, 150, 255, 0.50);
	border: 1px solid rgba(0, 150, 255, 0.65);
	border-radius: 5px;

	color: #e9f7ff;
	backdrop-filter: blur(2px);
}

#tab-inventario .qty {
	position: absolute;
	bottom: 6px;
	right: 6px;

	font-size: 15px;
	font-weight: 800;
	padding: 4px 10px;

	background: rgba(0, 0, 0, 0.75);
	color: #ffffff;

	border-radius: 6px;
	border: 1px solid rgba(255, 255, 255, 0.45);

	box-shadow: 0 0 8px rgba(0, 150, 255, 0.55);
	backdrop-filter: blur(2px);
	letter-spacing: 0.7px;
	opacity: 1;
}

#tab-inventario .footer-info {
	display: flex;
	justify-content: space-between;
	margin-top: 20px;
	padding-top: 15px;

	border-top: 1px solid rgba(120, 180, 230, 0.18);
	font-size: 13px;
	opacity: 0.75;
}

#tab-inventario .filter {
	cursor: pointer;
	transition: 0.15s;
}

#tab-inventario .filter:hover { color: #d6ecff; }

#tab-inventario #item-name {
	margin-bottom: 12px;
	font-size: 22px;
	font-weight: 600;

	color: #d9eeff;
	text-shadow: 0 0 6px rgba(0, 140, 255, 0.35);
}

#tab-inventario #item-info p {
	margin: 8px 0;
	font-size: 15px;
	color: #cbe3ff;
}

#tab-inventario #reqs p {
	margin: 6px 0;
	font-size: 14px;
	color: #9fc9ff;
}

#tab-inventario #equip-btn,
#tab-inventario #consume-btn {
	width: 100%;
	margin-top: 18px;
	padding: 12px;

	font-size: 15px;
	font-weight: 600;

	border-radius: 8px;
	border: 1px solid rgba(120, 180, 230, 0.35);

	background: rgba(20, 28, 38, 0.65);
	color: #caf1ff;

	cursor: pointer;
	transition: 0.18s ease;
}

#tab-inventario #equip-btn:hover:not(:disabled),
#tab-inventario #consume-btn:hover:not(:disabled) {
	background: rgba(0, 150, 255, 0.38);
	border-color: rgba(0, 150, 255, 0.75);
}

#tab-inventario #equip-btn:disabled,
#tab-inventario #consume-btn:disabled {
	opacity: 0.4;
	cursor: not-allowed;
}

/* pequenas adaptações responsivas no escopo */
@media (max-width: 1200px){
	#tab-inventario .grid{ grid-template-columns: repeat(4, 1fr); }
}

@media (max-width: 900px){
	#tab-inventario .grid{ grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 420px){
	#tab-inventario .grid{ grid-template-columns: repeat(2, 1fr); }
	#tab-inventario .equipped-grid{ grid-template-columns: repeat(2, 1fr); }
}

/* ========================================
   INVENTORY DETAILS PANEL - Clean & Seamless
======================================== */

.panel.right .details-panel {
	width: 100%;
	height: 100%;
	display: flex;
	flex-direction: column;
	gap: 12px;
	padding: 0;
	background: transparent;
	border: none;
	box-shadow: none;
	overflow: hidden;
}

/* Item Showcase - Image with glow aura */
.panel.right .item-showcase {
	position: relative;
	width: 100%;
	height: 240px;
	display: flex;
	align-items: center;
	justify-content: center;
	border-radius: 12px;
	background: linear-gradient(180deg, rgba(30, 40, 50, 0.4), rgba(15, 20, 25, 0.6));
	border: 1px solid rgba(255, 200, 110, 0.08);
	overflow: hidden;
	margin-bottom: 8px;
}

.panel.right .showcase-aura {
	position: absolute;
	width: 220px;
	height: 220px;
	border-radius: 50%;
	background: radial-gradient(circle at 40% 35%, 
		rgba(255, 240, 190, 0.6) 0%, 
		rgba(180, 140, 60, 0.2) 25%, 
		rgba(30, 100, 150, 0.05) 55%, 
		transparent 75%);
	filter: blur(18px) saturate(105%);
	z-index: 1;
	pointer-events: none;
	animation: orb-pulse 3.2s ease-in-out infinite;
}

.panel.right .item-showcase img {
	width: 150px;
	height: auto;
	max-height: 200px;
	object-fit: contain;
	z-index: 2;
	position: relative;
	filter: drop-shadow(0 8px 20px rgba(0, 0, 0, 0.5));
}

/* Scrollable Content Area */
.panel.right .details-content {
	flex: 1;
	overflow-y: auto;
	padding-right: 4px;
	display: flex;
	flex-direction: column;
	gap: 14px;
}

/* Item Header */
.panel.right .item-header {display: flex; flex-direction: column; gap: 4px; padding-bottom: 8px; border-bottom: 1px solid rgba(255, 200, 110, 0.1);}

.panel.right .item-header h2 {
	font-size: 20px;
	font-weight: 700;
	color: #e8c070;
	margin: 0;
	text-shadow: 0 2px 8px rgba(30, 18, 6, 0.3);
}

.panel.right .item-type {
	font-size: 11px;
	color: #3fb0ff;
	font-weight: 600;
	letter-spacing: 1px;
	text-transform: uppercase;
}

/* Sections */
.panel.right .section {
	display: flex;
	flex-direction: column;
	gap: 6px;
}

.panel.right .section-title {
	font-size: 12px;
	color: #d9c9a0;
	font-weight: 700;
	letter-spacing: 1px;
	text-transform: uppercase;
	opacity: 0.9;
	padding-bottom: 4px;
	border-bottom: 1px solid rgba(255, 200, 110, 0.08);
}

/* Description */
.panel.right .item-desc {
	font-size: 13px;
	color: #e9dcc0;
	line-height: 1.5;
	background: linear-gradient(180deg, rgba(255, 255, 255, 0.01), rgba(0, 0, 0, 0.05));
	padding: 8px 10px;
	border-radius: 6px;
	border: 1px solid rgba(200, 150, 60, 0.08);
	margin: 0;
}

/* Properties Grid */
.panel.right .properties-grid {
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	gap: 8px;
}

.panel.right .property {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 8px 10px;
	border-radius: 6px;
	background: linear-gradient(90deg, rgba(0, 0, 0, 0.1), rgba(255, 255, 255, 0.01));
	border: 1px solid rgba(200, 150, 60, 0.08);
	font-size: 12px;
}

.panel.right .prop-label {
	color: #c9b89a;
	font-weight: 600;
}

.panel.right .prop-value {
	color: #fff9e6;
	font-weight: 700;
	text-align: right;
}

/* Effect Box */
.panel.right .effect-box {
	display: flex;
	flex-direction: column;
	gap: 4px;
	padding: 10px;
	border-radius: 6px;
	background: linear-gradient(180deg, rgba(60, 150, 240, 0.08), rgba(255, 200, 110, 0.04));
	border: 1px solid rgba(60, 150, 240, 0.12);
}

.panel.right .effect-name {
	font-size: 13px;
	color: #3fb0ff;
	font-weight: 700;
	margin: 0;
}

.panel.right .effect-desc {
	font-size: 12px;
	color: #d4e4f0;
	line-height: 1.4;
	margin: 0;
}

/* Requirements */
.panel.right .requirements {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 6px;
}

.panel.right .req-item {
	padding: 8px;
	border-radius: 6px;
	background: rgba(0, 0, 0, 0.15);
	border: 1px solid rgba(200, 150, 60, 0.08);
	font-size: 12px;
	color: #d9c9a0;
	text-align: center;
	font-weight: 500;
}

/* Action Buttons */
.panel.right .action-buttons {
	display: flex;
	flex-direction: column;
	gap: 8px;
	margin-top: auto;
	padding-top: 8px;
	border-top: 1px solid rgba(255, 200, 110, 0.08);
}

.panel.right #equip-btn,
.panel.right #consume-btn {
	width: 100%;
	padding: 10px;
	font-size: 13px;
	font-weight: 600;
	border-radius: 8px;
	border: 1px solid rgba(200, 150, 60, 0.2);
	background: linear-gradient(180deg, rgba(255, 200, 110, 0.1), rgba(60, 150, 240, 0.08));
	color: #e9dcc0;
	cursor: pointer;
	transition: 0.2s ease;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

.panel.right #equip-btn:hover:not(:disabled),
.panel.right #consume-btn:hover:not(:disabled) {
	background: linear-gradient(180deg, rgba(255, 200, 110, 0.18), rgba(60, 150, 240, 0.14));
	border-color: rgba(200, 150, 60, 0.35);
	transform: translateY(-1px);
	box-shadow: 0 4px 12px rgba(255, 200, 110, 0.1);
}

.panel.right #equip-btn:disabled,
.panel.right #consume-btn:disabled {
	opacity: 0.4;
	cursor: not-allowed;
	background: rgba(0, 0, 0, 0.2);
}

/* Scrollbar customization */
.panel.right .details-content::-webkit-scrollbar {
	width: 6px;
}

.panel.right .details-content::-webkit-scrollbar-track {
	background: rgba(0, 0, 0, 0.1);
	border-radius: 3px;
}

.panel.right .details-content::-webkit-scrollbar-thumb {
	background: rgba(200, 150, 60, 0.25);
	border-radius: 3px;
}

.panel.right .details-content::-webkit-scrollbar-thumb:hover {
	background: rgba(200, 150, 60, 0.45);
}

/* ========================================
   Keyframes for animations
======================================== */

@keyframes orb-pulse {
	0% {
		transform: scale(0.95);
		opacity: 0.9;
	}
	50% {
		transform: scale(1.05);
		opacity: 0.8;
	}
	100% {
		transform: scale(0.95);
		opacity: 0.9;
	}
}
)
style.css
(
/* ==================== RESET ==================== */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }

body { background: #1e1e2f; height: 100vh; overflow: hidden; color: #fff; }

/* ==================== GRID PRINCIPAL ==================== */
.rpg-container { 
	display: grid; 
	grid-template-columns: calc(var(--sidebar-w) * var(--ui-scale)) 1fr calc(var(--right-w) * var(--ui-scale)); 
	grid-template-rows: 1fr;
	height: 100vh; 
	width: 100vw;
	max-height: 100vh;
	overflow: hidden;
}




/* ================================================ */
/* ============= PAINEL DE INICIATIVA ============= */
/* ================================================ */


/* - - - Parte do PAINEL DE INICIATIVA - - - */
.initiative-panel { 
	background: linear-gradient(180deg, #1f1f2f 0%, #12121b 100%); 
	color: #f3f4f6; 
	padding: calc(12px * var(--ui-scale)); 
	display: flex; 
	flex-direction: column; 
	height: 100%;
	max-height: 100vh;
	overflow-y: auto; 
	border-right: 2px solid rgba(255, 255, 255, 0.1); 
	box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.05); 
}
.initiative-panel h2 { font-weight: 600; font-size: 1rem; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #c084fc; }

/* - - - CABEÇALHO SUPERIOR - - - */
.initiative-header { display: flex; align-items: center; gap: 8px; padding-bottom: 6px; margin-bottom: 12px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
.initiative-header h2 { font-weight: 600; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; color: #c084fc; }

/* - - - ÍCONE DE VOLTAR - - - */
.back-btn { background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.04)); border: 1px solid rgba(255, 255, 255, 0.2); color: #c084fc; font-size: 1.1rem; border-radius: 10px; width: calc(38px * var(--ui-scale)); height: calc(38px * var(--ui-scale)); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 0 6px rgba(0, 0, 0, 0.3); }
.back-btn:hover { background: rgba(192, 132, 252, 0.15); border-color: rgba(192, 132, 252, 0.4); color: #e9d5ff; transform: scale(1.12); box-shadow: 0 0 10px rgba(192, 132, 252, 0.4); }

/* - - - TURNO ATUAL - - - */
.turn-info { background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 10px; padding: calc(10px * var(--ui-scale)); text-align: center; margin-bottom: calc(12px * var(--ui-scale)); box-shadow: 0 0 8px rgba(192, 132, 252, 0.2); }
.turn-label { font-size: 0.8rem; color: #a5b4fc; text-transform: uppercase; }
.turn-player { background: linear-gradient(90deg, #6d28d9, #9333ea); color: #fff; padding: 8px; border-radius: 8px; font-weight: 600; margin: 6px 0; box-shadow: 0 0 8px rgba(147, 51, 234, 0.3); display: flex; flex-direction: column; align-items: center; gap: 4px; }
.turn-player strong { font-size: 0.95rem; text-shadow: 0 0 6px rgba(0, 0, 0, 0.3); }

/* Controles do turno */
.turn-controls { display: flex; align-items: center; gap: 6px; }
.turn-btn { border: none; background: rgba(255, 255, 255, 0.15); color: #fff; font-size: 1rem; border-radius: 6px; width: calc(32px * var(--ui-scale)); height: calc(32px * var(--ui-scale)); cursor: pointer; transition: all 0.3s; box-shadow: 0 0 5px rgba(0, 0, 0, 0.4); }
.turn-btn:hover { transform: scale(1.1); background: rgba(255, 255, 255, 0.25); }
.turn-btn.pause { background: linear-gradient(145deg, #f87171, #b91c1c); }
.turn-btn.next { background: linear-gradient(145deg, #34d399, #059669); }
.timer { background: #ec4899; padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 0.85rem; animation: blink 1.2s infinite alternate; }

@keyframes blink { from {   opacity: 1; } to {   opacity: 0.6; } }
.turn-remaining { font-size: 0.75rem; color: #9ca3af; }

/* - - - LISTA DE PERSONAGENS - - - */
.character-list { display: flex; flex-direction: column; gap: 8px; }

/* - - - CARD BASE - - - */
.character-card { 
	background: rgba(255, 255, 255, 0.08); 
	border-radius: 10px; 
	padding: calc(6px * var(--ui-scale)); 
	display: flex; 
	align-items: center; 
	justify-content: space-between; 
	transition: transform 0.2s, box-shadow 0.3s; 
	border: 1px solid rgba(255, 255, 255, 0.1); 
	min-width: 0;
}
.character-card:hover { transform: translateY(-2px); box-shadow: 0 0 10px rgba(168, 85, 247, 0.3); }
.character-card.active { border: 1px solid #c084fc; box-shadow: 0 0 15px rgba(192, 132, 252, 0.5); }

/* - - - Avatar - - - */
.character-card img { border-radius: 50%; width: var(--card-avatar); height: var(--card-avatar); object-fit: cover; border: 2px solid #6d28d9; box-shadow: 0 0 5px rgba(147, 51, 234, 0.5); }
.character-card:nth-child(odd) img { border-color: #10b981; }
.character-card:nth-child(3n) img { border-color: #ef4444; }

/* - - - Info - - - */
.info { 
	flex: 1; 
	margin: 0 calc(6px * var(--ui-scale)); 
	min-width: 0;
}
.info h3 { font-size: 0.8rem; color: #e0e7ff; font-weight: 600; margin-bottom: 2px; }

/* - - - HP Bar - - - */
.hp-bar { background: rgba(255, 255, 255, 0.1); height: 6px; border-radius: 3px; overflow: hidden; position: relative; }
.hp-bar span { display: block; height: 100%; background: linear-gradient(90deg, #16a34a, #4ade80); box-shadow: inset 0 0 4px rgba(0, 0, 0, 0.4); transition: width 0.4s ease-in-out; }
.character-card.active .hp-bar span { animation: pulseHP 1.5s infinite alternate; }
@keyframes pulseHP { from {   filter: brightness(1); } to {   filter: brightness(1.5); } }

.info p { font-size: 0.75rem; color: #9ca3af; margin-top: 2px; }

/* - - - Valor de Iniciativa - - - */
.initiative { background: rgba(255, 255, 255, 0.15); border-radius: 8px; padding: 6px 10px; font-weight: bold; color: #fff; text-shadow: 0 0 5px rgba(0, 0, 0, 0.4); }

/* - - - - - - BOTÕES DE AÇÃO - - - - - - */
.quick-actions { margin-top: calc(12px * var(--ui-scale)); display: flex; justify-content: space-between; align-items: center; gap: 6px; padding: calc(6px * var(--ui-scale)); background: rgba(255, 255, 255, 0.05); border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.1); }

.btn { flex: 1; aspect-ratio: 1 / 1; border: none; border-radius: 8px; font-size: 1.2rem; color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform 0.2s, box-shadow 0.2s, background 0.3s; box-shadow: 0 0 6px rgba(0, 0, 0, 0.3); position: relative; }

/* - - - Tooltip - - - */
.btn::after { 
	content: attr(title); 
	position: absolute; 
	bottom: calc(-30px * var(--ui-scale)); 
	left: 50%; 
	transform: translateX(-50%); 
	background: rgba(0, 0, 0, 0.8); 
	color: #fff; 
	font-size: 0.7rem; 
	padding: calc(4px * var(--ui-scale)) calc(6px * var(--ui-scale)); 
	border-radius: 6px; 
	opacity: 0; 
	pointer-events: none; 
	transition: opacity 0.2s, transform 0.2s; 
}
.btn:hover::after { opacity: 1; transform: translateX(-50%) translateY(2px); }

/* - - - Hover - - - */
.btn:hover { transform: scale(1.1); box-shadow: 0 0 10px rgba(255, 255, 255, 0.3); }

/* - - - Cores - - - */
.btn.danger { background: linear-gradient(145deg, #ef4444, #b91c1c); }
.btn.defense { background: linear-gradient(145deg, #3b82f6, #1e40af); }
.btn.item { background: linear-gradient(145deg, #10b981, #065f46); }
.btn.magic { background: linear-gradient(145deg, #8b5cf6, #6d28d9); }

/* - - - TEMA - - - - - - */
.theme-toggle { margin-top: 15px; display: flex; align-items: center; justify-content: center; gap: 8px; background: rgba(255, 255, 255, 0.05); border-radius: 10px; padding: 8px; border: 1px solid rgba(255, 255, 255, 0.1); font-size: 1rem; color: #f3f4f6; }

/* - - - Switch - - - */
.switch { position: relative; display: inline-block; width: 48px; height: 24px; }

.switch input { opacity: 0; width: 0; height: 0; }

.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(90deg, #4b5563, #1f2937); border-radius: 34px; transition: 0.4s; }

.slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: #fff; border-radius: 50%; transition: 0.4s; }

input:checked + .slider { background: linear-gradient(90deg, #facc15, #f59e0b); }

input:checked + .slider:before { transform: translateX(24px); }








/* =============================================== */
/* ============= Tema Alternativo - TEMA CLARO ============= */
/* =============================================== */

body.light-theme .initiative-panel { background: linear-gradient(180deg, #fafafa 0%, #e5e7eb 100%); color: #111827; border-right: 2px solid rgba(0, 0, 0, 0.1); box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.05); }
body.light-theme .initiative-panel h2 { color: #6d28d9; }
body.light-theme .turn-info { background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(0, 0, 0, 0.1); }
body.light-theme .character-card { background: rgba(255, 255, 255, 0.9); border-color: rgba(0, 0, 0, 0.1); }
body.light-theme .quick-actions { background: rgba(255, 255, 255, 0.7); border-color: rgba(0, 0, 0, 0.1); }
body.light-theme .theme-toggle { background: rgba(255, 255, 255, 0.9); color: #111827; border-color: rgba(0, 0, 0, 0.1); }
body.light-theme .slider { background: linear-gradient(90deg, #9ca3af, #6b7280); }


/* - - - Avatar fixado no rodapé - - - */
.player-avatar { position: absolute; bottom: calc(20px * var(--ui-scale)); left: calc(100px * var(--ui-scale)); width: var(--avatar-size); height: var(--avatar-size); border-radius: 50%; overflow: hidden; border: 3px solid #38bdf8; box-shadow: 0 0 12px rgba(56,189,248,0.5); cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease; background: #0f172a; z-index: 50; }

.player-avatar img { width: 100%; height: 100%; object-fit: cover; }
.player-avatar:hover { transform: scale(1.1); box-shadow: 0 0 15px rgba(56,189,248,0.7); }
.status-dot { position: absolute; bottom: 4px; right: 4px; width: 10px; height: 10px; background: #22c55e; border-radius: 50%; border: 2px solid #0f172a; }


/* =============================================== */
/* ============= Card Avatar — DARK BLUE ========= */
/* =============================================== */

.player-info {
  position: fixed;
  bottom: calc(90px * var(--ui-scale));
  left: calc(20px * var(--ui-scale));
  width: calc(320px * var(--ui-scale));

  background: linear-gradient(145deg, #0b1220, #0a0e18);
  color: #d8e1ff;

  border: 1px solid rgba(72, 115, 255, 0.25);
  border-radius: 18px;
  overflow: hidden;
  max-height: 75vh;

  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.45),
              0 0 22px rgba(0, 68, 255, 0.15);

  transform: translateY(120%);
  opacity: 0;
  transition: transform .35s ease, opacity .35s ease;

  z-index: 100;
}

.player-info.active {
  transform: translateY(0);
  opacity: 1;
}

/* ------------------------------------------- */
/* Cabeçalho                                   */
/* ------------------------------------------- */

.info-header {
  display: flex;
  align-items: center;
  padding: 16px 18px;

  background: linear-gradient(135deg, #0f1b33, #0c1424);
  border-bottom: 1px solid rgba(65, 110, 255, 0.25);
}

.info-header img {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  object-fit: cover;
  margin-right: 14px;

  border: 2px solid #1e3aff;
  box-shadow: 0 0 10px rgba(30, 58, 255, 0.4);
}

.info-header h3 {
  margin: 0;
  font-size: 1.05rem;
  font-weight: 700;
  color: #f0f4ff;
}

.info-header p {
  margin: 3px 0 0;
  font-size: 0.85rem;
  color: #90a2c7;
}

.online-dot {
  width: 9px;
  height: 9px;
  background: #22c55e;
  border-radius: 50%;
  display: inline-block;
  margin-right: 5px;

  box-shadow: 0 0 6px #22c55e;
}

.close-info {
  margin-left: auto;
  background: none;
  border: none;
  font-size: 1.1rem;
  cursor: pointer;
  color: #64748b;
  padding: 4px;
  transition: .2s;
}

.close-info:hover {
  color: #ff4d4d;
  transform: scale(1.15);
}

/* ------------------------------------------- */
/* Corpo                                       */
/* ------------------------------------------- */

.info-body {
  padding: 16px 18px;
  font-size: 0.92rem;
}

.info-body p strong {
  color: #e5e9ff;
}

/* ------------------------------------------- */
/* Summary Stats                               */
/* ------------------------------------------- */

.stats-summary {
  display: flex;
  gap: 10px;
  margin-top: 12px;
}

.stat {
  flex: 1;
  text-align: center;
  border-radius: 12px;
  padding: 10px 6px;
  font-size: 0.85rem;
  font-weight: 600;

  display: flex;
  flex-direction: column;
  gap: 4px;

  border: 1px solid rgba(75, 110, 255, 0.15);
  background: rgba(255, 255, 255, 0.03);
  backdrop-filter: blur(4px);

  transition: .2s ease;
}

.stat strong {
  font-size: 0.8rem;
  opacity: 0.75;
}

.stat span {
  font-size: 0.95rem;
  font-weight: 700;
}

/* Cores temáticas */

.stat.hp {
  color: #ff8a8a;
  box-shadow: inset 0 0 10px rgba(255, 74, 74, 0.25);
  border-color: rgba(255, 74, 74, 0.3);
}

.stat.ca {
  color: #82a0ff;
  box-shadow: inset 0 0 10px rgba(70, 103, 255, 0.25);
  border-color: rgba(70, 103, 255, 0.3);
}

.stat.nivel {
  color: #7dffa1;
  box-shadow: inset 0 0 10px rgba(74, 255, 123, 0.25);
  border-color: rgba(53, 255, 131, 0.3);
}

/* ------------------------------------------- */
/* Atributos                                   */
/* ------------------------------------------- */

.attributes {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 16px;
}

.attributes div {
  flex: 1 1 30%;
  background: rgba(255, 255, 255, 0.05);
  text-align: center;
  border-radius: 10px;
  padding: 8px 4px;

  font-size: 0.8rem;
  font-weight: 600;
  color: #e3eaff;

  border: 1px solid rgba(70, 104, 255, 0.25);
  transition: 0.2s ease;

  box-shadow: inset 0 0 10px rgba(30, 58, 138, 0.15);
}

.attributes div:hover {
  background: rgba(40, 70, 200, 0.25);
}

/* ------------------------------------------- */
/* Ações                                       */
/* ------------------------------------------- */

.info-actions {
  display: flex;
  gap: 10px;
  margin-top: 18px;
}

/* Botões com efeito neon */
.info-actions a,
.info-actions button {
  flex: 1;
  padding: 10px;

  border-radius: 12px;
  font-weight: 700;
  font-size: 0.9rem;

  cursor: pointer;
  border: 1px solid transparent;

  transition: 0.25s ease;
}

/* Botão Perfil */
.perfil-btn {
  background: linear-gradient(135deg, #16244a, #1f3d7a);
  color: #9dc3ff;
  border-color: rgba(71, 127, 255, 0.35);
  box-shadow: 0 0 12px rgba(71, 127, 255, 0.25);
}

.perfil-btn:hover {
  background: linear-gradient(135deg, #294b93, #1e3aff);
  color: #e6ecff;
  box-shadow: 0 0 20px rgba(60, 110, 255, 0.55);
}

/* Botão Sair */
.sair-btn {
  background: linear-gradient(135deg, #3a0f0f, #5c1a1a);
  color: #ffbcbc;
  border-color: rgba(255, 82, 82, 0.35);
  box-shadow: 0 0 12px rgba(255, 82, 82, 0.25);
}

.sair-btn:hover {
  background: linear-gradient(135deg, #7d2020, #ff2e2e);
  color: #ffe5e5;
  box-shadow: 0 0 20px rgba(255, 60, 60, 0.55);
  transform: translateY(-2px);
}









/* =============================================== */
/* ============= MAPA CENTRAL ============= */
/* =============================================== */

.map-container {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(0, 0, 0, 0.3);
}

.map-area {
  position: relative;
  width: 1200px;
  height: 800px;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
  background: #0f172a;
}

.map-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: 1;
}

canvas.grid-canvas {
  position: absolute;
  top: 0;
  left: 0;
  z-index: 2;
  opacity: 0;
  transition: opacity 0.3s ease;
  cursor: crosshair;
}
































/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO ============= */
/* =============================================== */

.interaction-panel{ 
	display: flex;
	flex-direction: column;
	background: #0f172a;
	border-left: 1px solid #1e293b;
	color: #f8fafc;
	font-family: "Poppins", sans-serif;
	height: 100%;
	max-height: 100vh;
	width: 100%;
	overflow: hidden;
}
/* Abas superiores */
.tabs{ 
	display: flex;
	justify-content: space-around;
	background: #0a0f1c;
	padding: 10px;
	border-bottom: 1px solid #1e293b;
	flex-shrink: 0;
}
.tab{ background: transparent;border: none;font-weight: 500;cursor: pointer;color: #94a3b8;padding: 8px 12px;border-radius: 8px;transition: background 0.3s, color 0.3s;}
.tab:hover{ background: rgba(148,163,184,0.1);}
.tab.active{ color: #38bdf8;background: rgba(56,189,248,0.15);border-bottom: 2px solid #38bdf8;}

/* Estilos para conteúdo das abas */
.tab-content {
	display: none;
	flex: 1;
	height: 100%;
	overflow: hidden;
	margin: 0;
	padding: 0;
}
.tab-content.active {
	display: flex;
	flex-direction: column;
}



/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE CHAT ============= */
/* =============================================== */

/* ABA DE CHAT — Frost RPG System */ 
.chat-window{ 
	display: flex; 
	flex-direction: column; 
	height: 100%; 
	width: 100%;
	background: #0a0f1c; 
	border-radius: 0px; 
	overflow: hidden; 
	position: relative; 
}

/* ÁREA DAS MENSAGENS */ 
.chat-messages{ 
	flex: 1; 
	overflow-y: auto; 
	padding: 12px; 
	display: flex; 
	flex-direction: column; 
	gap: 8px; 
	scrollbar-width: thin; 
	scrollbar-color: #1e293b #0a0f1c;
	min-height: 0;
}
.chat-messages::-webkit-scrollbar{ width: 6px; }
.chat-messages::-webkit-scrollbar-thumb{ background: #1e293b; border-radius: 10px; }

/* MENSAGEM */ 
.message{ 
	display: flex; 
	align-items: flex-start; 
	gap: 8px;
	margin: 0;
}
.message.dice-roll{ justify-content: center; }

/* Avatar */ 
.avatar{ 
	width: calc(38px * var(--ui-scale)); 
	height: calc(38px * var(--ui-scale)); 
	border-radius: 50%; 
	display: flex; 
	align-items: center; 
	justify-content: center; 
	font-weight: bold; 
	color: #fff; 
	font-size: 0.8rem; 
	background: #334155; 
	box-shadow: 0 0 8px rgba(0,0,0,0.4);
	flex-shrink: 0;
}

/* Bolha */ 
.bubble{ 
	background: #1e293b; 
	padding: calc(12px * var(--ui-scale)) calc(14px * var(--ui-scale)); 
	border-radius: 14px; 
	max-width: 85%; 
	box-shadow: 0 0 8px rgba(0,0,0,0.3); 
	display: flex; 
	flex-direction: column; 
}
.bubble.player{ background: #111827; }
.bubble.gm{ border: 1px solid #6366f1; background: #1e1b4b; }
.bubble.dice{ border: 1px solid #22d3ee; background: rgba(34, 211, 238, 0.1); color: #67e8f9; text-align: left; box-shadow: 0 0 10px rgba(34,211,238,0.3); border-radius: 12px; padding: 14px; }

/* Nome, texto e hora */ 
.bubble .name{ font-weight: 600; color: #38bdf8; margin-bottom: 4px; font-size: 0.85rem; }
.bubble .text{ color: #f1f5f9; font-size: 0.9rem; line-height: 1.4; }
.bubble.dice .text strong{ color: #22d3ee; }
.bubble .time{ color: #64748b; font-size: 0.7rem; margin-top: 6px; align-self: flex-end; }

/* CAMPO DE ENTRADA */ 
.chat-input{ 
	background: #0a0f1c; 
	border-top: 1px solid #1e293b; 
	padding: 8px 10px; 
	display: flex; 
	flex-direction: column; 
	gap: 4px; 
	z-index: 10; 
	box-shadow: 0 -4px 10px rgba(0,0,0,0.4);
	flex-shrink: 0;
	min-height: auto;
}

/* Linha principal */ 
.input-row{ 
	display: flex; 
	align-items: center; 
	gap: 8px; 
}
.input-row input{ 
	flex: 1; 
	background: #1e293b; 
	border: none; 
	border-radius: 10px; 
	padding: calc(12px * var(--ui-scale)); 
	color: #f8fafc; 
	font-size: 0.9rem; 
	outline: none; 
	min-width: 0;
}
.input-row input::placeholder{ color: #64748b; }
.input-row .send-btn{ 
	background: #38bdf8; 
	color: #0f172a; 
	border: none; 
	border-radius: 10px; 
	padding: calc(12px * var(--ui-scale)) calc(14px * var(--ui-scale)); 
	cursor: pointer; 
	font-size: 1.1rem; 
	transition: background 0.3s; 
	flex-shrink: 0;
}
.input-row .send-btn:hover{ background: #7dd3fc; }

/* Ícones */ 
.icons{ 
	display: flex; 
	justify-content: left; 
	gap: 8px; 
	flex-wrap: wrap;
}
.icons button{ 
	background: transparent; 
	border: none; 
	color: #38bdf8; 
	font-size: 1rem; 
	cursor: pointer; 
	transition: color 0.3s;
	padding: 0;
	flex-shrink: 0;
}
.icons button:hover{ color: #7dd3fc; }














/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE FICHAS ============= */
/* =============================================== */

/* Container principal */
.fichas-aba{ 
	padding: 12px;
	background: #0f172a;
	color: #f8fafc;
	overflow-y: auto;
	scrollbar-width: thin;
	scrollbar-color: #38bdf8 transparent;
	animation: fadeIn 0.3s ease;
	flex: 1;
	height: 100%;
	display: flex;
	flex-direction: column;
	gap: 12px;
}
@keyframes fadeIn{ from{ opacity: 0;transform: translateY(5px);}
to{ opacity: 1;transform: translateY(0);}
}

/* Cabeçalho */
.fichas-header{ display: flex;justify-content: space-between;align-items: center;margin-bottom: 0;}
.fichas-header h2{ font-family: 'Cinzel Decorative', serif;font-size: 1.1rem;color: #38bdf8;display: flex;align-items: center;gap: 8px;letter-spacing: 0.5px;}

/* DESCRIÇÃO DAS ABAS */
.fichas-description {
	background: rgba(56, 189, 248, 0.08);
	border: 1px solid rgba(56, 189, 248, 0.2);
	border-radius: 6px;
	padding: 8px 12px;
	font-size: 0.8rem;
	color: #cbd5e1;
	display: none;
	animation: slideDown 0.3s ease;
}

.fichas-description.active {
	display: block;
}

@keyframes slideDown {
	from { opacity: 0; transform: translateY(-5px); }
	to { opacity: 1; transform: translateY(0); }
}

/* FILTROS DE FICHAS */
.fichas-filtros{ display: flex;gap: 8px;margin-bottom: 0;flex-wrap: wrap;}
.fichas-filtros .filtro{ background: #1e293b;color: #94a3b8;border: 1px solid #334155;padding: 6px 10px;border-radius: 6px;cursor: pointer;font-weight: 500;font-size: 0.8rem;transition: all 0.25s ease;display: flex;align-items: center;gap: 4px;}
.fichas-filtros .filtro:hover{ color: #38bdf8;background: rgba(56,189,248,0.1);}
.fichas-filtros .filtro.active{ background: #38bdf8;color: #0f172a;border-color: #38bdf8;box-shadow: 0 0 8px rgba(56,189,248,0.5);}

/* BARRA DE BUSCA */
.fichas-search-bar {
	display: flex;
	gap: 8px;
	margin-bottom: 0;
}

.fichas-search-bar input {
	flex: 1;
	background: #1e293b;
	border: 1px solid #334155;
	border-radius: 6px;
	padding: 8px 12px;
	color: #f3f4f6;
	font-size: 0.8rem;
	transition: all 0.25s ease;
}

.fichas-search-bar input::placeholder {
	color: #64748b;
}

.fichas-search-bar input:focus {
	outline: none;
	border-color: #38bdf8;
	background: #273449;
	box-shadow: 0 0 8px rgba(56, 189, 248, 0.2);
}

.fichas-clear-search {
	background: rgba(56, 189, 248, 0.15);
	border: 1px solid rgba(56, 189, 248, 0.3);
	color: #38bdf8;
	padding: 8px 12px;
	border-radius: 6px;
	cursor: pointer;
	font-size: 0.8rem;
	font-weight: 500;
	transition: all 0.25s ease;
}

.fichas-clear-search:hover {
	background: rgba(56, 189, 248, 0.25);
	border-color: #38bdf8;
}

/* LISTA DE FICHAS COM GRUPOS */
.lista-fichas{ 
	display: flex;
	flex-direction: column;
	gap: 12px;
	flex: 1;
	overflow-y: auto;
}

/* Grupo de fichas */
.fichas-group {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.fichas-group-header {
	display: flex;
	align-items: center;
	gap: 8px;
	padding: 8px 0;
	border-bottom: 1px solid rgba(56, 189, 248, 0.2);
	font-size: 0.85rem;
	font-weight: 600;
	color: #38bdf8;
	text-transform: uppercase;
	letter-spacing: 0.5px;
}

.fichas-group-header i {
	font-size: 0.9rem;
}

.fichas-group.empty {
	display: none;
}

/* Card base */
.card-ficha{ 
	display: grid;
	grid-template-columns: 48px 1fr auto auto auto;
	align-items: center;
	gap: 10px;
	background: #1e293b;
	border-radius: 10px;
	padding: 8px 12px;
	border-left: 3px solid #38bdf8;
	box-shadow: 0 0 6px rgba(0,0,0,0.4);
	transition: all 0.25s ease;
	min-width: 0;
	position: relative;
}
.card-ficha:hover{ background: #273449;transform: translateY(-3px);box-shadow: 0 0 10px rgba(56,189,248,0.4);}

/* LED de Status */
.ficha-status-led {
	width: 8px;
	height: 8px;
	border-radius: 50%;
	background: #10b981;
	box-shadow: 0 0 8px rgba(16, 185, 129, 0.6);
	flex-shrink: 0;
}

.ficha-status-led.inactive {
	background: #64748b;
	box-shadow: 0 0 4px rgba(100, 116, 139, 0.4);
}

/* Tipos de ficha */
.card-ficha.em-uso{ border-left-color: #38bdf8;}
.card-ficha.manual{ border-left-color: #ef4444;}
.card-ficha.usuario{ border-left-color: #22c55e;}

/* Avatar */
.ficha-avatar{ 
	width: 48px;
	height: 48px;
	border-radius: 50%;
	overflow: hidden;
	border: 1px solid #38bdf8;
	flex-shrink: 0;
	box-shadow: 0 0 4px rgba(56,189,248,0.2);
}
.ficha-avatar img{ width: 100%;height: 100%;object-fit: cover;}

/* Informações */
.ficha-info{ display: flex;flex-direction: column;justify-content: center;gap: 2px;}
.ficha-nome{ font-size: 0.9rem;font-weight: 600;color: #f8fafc;}
.ficha-desc{ font-size: 0.75rem;color: #94a3b8;}

/* Ações */
.ficha-acoes{ display: flex;align-items: center;gap: 4px;}
.ficha-acoes .btn-ver, .ficha-acoes .btn-edit{ border: none;cursor: pointer;padding: 5px 8px;border-radius: 6px;font-size: 0.7rem;font-weight: 500;display: flex;align-items: center;gap: 3px;transition: all 0.25s ease;}
.ficha-acoes .btn-ver{ background: #0f172a;color: #38bdf8;}
.ficha-acoes .btn-ver:hover{ background: #1e3a8a;color: #f8fafc;}
.ficha-acoes .btn-edit{ background: #1e3a8a;color: #f8fafc;}
.ficha-acoes .btn-edit:hover{ background: #2563eb;transform: scale(1.05);}

/* RODAPÉ DE RESUMO */
.fichas-footer{ text-align: center;margin-top: auto;font-size: 0.8rem;color: #94a3b8;letter-spacing: 0.3px;}
.fichas-footer span{ font-weight: 600;}
.fichas-footer .jogadores{ color: #38bdf8;}
.fichas-footer .monstros{ color: #ef4444;}
.fichas-footer .total{ color: #94a3b8;}

/* RESPONSIVIDADE */
@media (max-width: 700px){ .card-ficha{ grid-template-columns: 48px 1fr;grid-template-rows: auto auto auto;gap: 8px;}
.ficha-acoes{ grid-column: span 2;justify-content: flex-end;}
}










/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE MÚSICA ============= */
/* =============================================== */

/* =================== css da ABA DE MÚSICA =================== */
.musica-tab { 
	display: flex; 
	flex-direction: column; 
	gap: 12px;
	padding: 12px; 
	color: #f1f5f9; 
	background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); 
	font-family: 'IM Fell English', serif; 
	letter-spacing: 0.4px;
	overflow-y: auto;
	flex: 1;
	height: 100%;
}

/* Música Atual */
.current-music {
	text-align: center;
	padding-bottom: 10px;
	border-bottom: 1px solid rgba(56,189,248,0.2);
}

.cover-frame {
	padding: 4px;
	border-radius: 10px;
	background: linear-gradient(135deg, #1b1f27, #0d0f13);
	box-shadow: 
		inset 0 0 0 1px #2a2d36,
		0 0 10px rgba(0,0,0,0.4);
	width: 200px;
	height: 200px;
	margin: 0 auto;
}

.cover {
	width: 100%;
	height: 100%;
	border-radius: 8px;
	display: block;
	object-fit: cover;
}

.music-title {
	margin-top: 10px;
	font-size: 1rem;
	font-weight: 600;
	color: #38bdf8;
	letter-spacing: 0.3px;
}

.music-artist {
	margin-top: 2px;
	font-size: 0.8rem;
	color: #94a3b8;
}

/* Controles */
.controls {
	margin: 10px 0;
	display: flex;
	justify-content: center;
	gap: 10px;
}

.ctrl-btn {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	border: 1px solid rgba(56,189,248,0.3);
	background: rgba(30,41,59,0.8);
	color: #38bdf8;
	font-size: 1rem;
	cursor: pointer;
	transition: all 0.25s ease;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
}

.ctrl-btn:hover {
	background: rgba(56,189,248,0.15);
	border-color: #38bdf8;
	transform: scale(1.08);
}

.ctrl-btn.play {
	border-color: #38bdf8;
	box-shadow: 0 0 8px rgba(56,189,248,0.3);
}

/* Botão Importar */
.import-btn {
	width: 100%;
	padding: 8px 12px;
	border-radius: 8px;
	border: 1px solid rgba(56,189,248,0.3);
	background: rgba(56,189,248,0.1);
	color: #38bdf8;
	font-size: 0.85rem;
	font-weight: 500;
	cursor: pointer;
	transition: all 0.25s ease;
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 6px;
}

.import-btn:hover {
	background: rgba(56,189,248,0.2);
	border-color: #38bdf8;
	box-shadow: 0 0 8px rgba(56,189,248,0.2);
}

/* Lista de Músicas */
.music-list {
	flex-grow: 1;
	overflow-y: auto;
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.list-title {
	margin-bottom: 8px;
	color: #38bdf8;
	font-size: 0.9rem;
	font-weight: 600;
	letter-spacing: 0.3px;
	text-transform: uppercase;
}

.music-list ul {
	padding: 0;
	list-style: none;
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.music-list li {
	padding: 8px 10px;
	background: rgba(30,41,59,0.6);
	border: 1px solid rgba(56,189,248,0.2);
	border-radius: 8px;
	display: flex;
	justify-content: space-between;
	align-items: center;
	transition: all 0.25s ease;
}

.music-list li:hover {
	background: rgba(56,189,248,0.1);
	border-color: #38bdf8;
	transform: translateX(3px);
}

.music-list li span {
	display: flex;
	flex-direction: column;
	align-items: flex-start;
	font-size: 0.8rem;
	flex: 1;
	min-width: 0;
}

.music-list li strong {
	color: #38bdf8;
	font-weight: 600;
	font-size: 0.85rem;
	margin-bottom: 2px;
}

.music-list li p {
	color: #94a3b8;
	font-size: 0.75rem;
	margin: 0;
}

/* Botão Play */
.play-icon {
	width: 36px;
	height: 36px;
	border-radius: 50%;
	background: rgba(56,189,248,0.15);
	border: 1px solid rgba(56,189,248,0.3);
	color: #38bdf8;
	font-size: 0.9rem;
	cursor: pointer;
	transition: all 0.25s ease;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
}

.play-icon:hover {
	background: rgba(56,189,248,0.3);
	border-color: #38bdf8;
	transform: scale(1.1);
	box-shadow: 0 0 8px rgba(56,189,248,0.3);
}

/* Scrollbar customizado */
.music-list::-webkit-scrollbar {
	width: 6px;
}

.music-list::-webkit-scrollbar-thumb {
	background: #334155;
	border-radius: 3px;
}

.music-list::-webkit-scrollbar-track {
	background: transparent;
}






/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE MAPAS ============= */
/* =============================================== */



/* =================== css da ABA DE MAPAS =================== */
.mapas-container{ 
	background: linear-gradient(180deg, #1e1e2a, #13131c);
	color: #f3f4f6;
	padding: 12px;
	display: flex;
	flex-direction: column;
	gap: 8px;
	font-family: "Inter", sans-serif;
	font-size: 12px;
	overflow-y: auto;
	flex: 1;
	height: 100%;
	scrollbar-width: thin;
	scrollbar-color: #334155 transparent;
}

.mapas-container::-webkit-scrollbar {
	width: 6px;
}

.mapas-container::-webkit-scrollbar-thumb {
	background: #334155;
	border-radius: 3px;
}

.mapas-container::-webkit-scrollbar-track {
	background: transparent;
}

/* Cabeçalho */
.mapas-header{ display: flex;justify-content: space-between;align-items: center;margin-bottom: 8px;padding: 0 4px;}
.mapas-header h2{ font-size: 1rem;color: #38bdf8;font-weight: 600;display: flex;align-items: center;gap: 6px;}
.mapas-header h2 i { font-size: 1.1rem; }
.import-map-btn{ background: rgba(56,189,248,0.15);border: 1px solid rgba(56,189,248,0.3);color: #38bdf8;font-weight: 500;border-radius: 6px;padding: 6px 10px;display: flex;align-items: center;gap: 6px;cursor: pointer;transition: 0.3s;font-size: 0.8rem;}
.import-map-btn:hover{ background: rgba(56,189,248,0.25);border-color: #38bdf8;}
.import-map-btn i { font-size: 0.9rem; }

/* Tabs */
.mapas-tabs{ display: flex;gap: 6px;border-bottom: 1px solid #334155;margin-bottom: 8px;padding: 0 4px;}
.mapas-tab-btn{ background: none;border: none;color: #94a3b8;padding: 8px 12px;cursor: pointer;border-radius: 6px 6px 0 0;transition: all 0.25s ease;font-weight: 500;font-size: 0.85rem;}
.mapas-tab-btn:hover{ color: #38bdf8;background: rgba(56,189,248,0.1);}
.mapas-tab-btn.active{ background: rgba(56,189,248,0.2);color: #38bdf8;border-bottom: 2px solid #38bdf8;}

/* Conteúdo */
.mapas-section{ 
	display: none;
	overflow-y: auto;
	flex: 1;
	gap: 8px;
	flex-direction: column;
}
.mapas-section.active{ 
	display: flex;
	animation: fadeIn 0.3s ease;
}
@keyframes fadeIn{ from{ opacity: 0;transform: translateY(6px);}
to{ opacity: 1;transform: translateY(0);} }

/* Accordion/Dropdown Cards */
.map-section-card{ 
	background: rgba(30,41,59,0.6);
	border: 1px solid rgba(56,189,248,0.2);
	border-radius: 8px;
	overflow: hidden;
	transition: all 0.25s ease;
}

.map-section-card h3{ 
	color: #38bdf8;
	font-weight: 600;
	margin: 0;
	font-size: 0.9rem;
	padding: 10px;
	background: rgba(56,189,248,0.1);
	cursor: pointer;
	display: flex;
	justify-content: space-between;
	align-items: center;
	user-select: none;
	transition: all 0.25s ease;
}

.map-section-card h3:hover{ 
	background: rgba(56,189,248,0.15);
}

.map-section-card h3::after {
	content: '▼';
	font-size: 0.7rem;
	transition: transform 0.25s ease;
	display: inline-block;
}

.map-section-card.collapsed h3::after {
	transform: rotate(-90deg);
}

.map-section-card-content {
	padding: 10px;
	max-height: 500px;
	overflow: hidden;
	transition: max-height 0.25s ease, padding 0.25s ease;
}

.map-section-card.collapsed .map-section-card-content {
	max-height: 0;
	padding: 0 10px;
}

/* Mapa Atual */
.map-current{ 
	display: flex;
	align-items: center;
	gap: 10px;
}
.map-current img{ 
	width: 70px;
	height: 70px;
	border-radius: 8px;
	object-fit: cover;
	border: 1px solid rgba(56,189,248,0.3);
	flex-shrink: 0;
}
.map-current div strong{ color: #f8fafc;font-weight: 600;}
.map-current p{ color: #94a3b8;font-size: 0.75rem;margin: 2px 0 0;}

/* Listas */
.map-layers, .map-lights, .map-section-card ul{ 
	list-style: none;padding: 0;margin: 0;display: flex;flex-direction: column;gap: 6px;
}
.map-layers li, .map-lights li, .map-section-card ul li{ 
	display: flex;justify-content: space-between;align-items: center;background: rgba(255,255,255,0.03);border-radius: 6px;padding: 6px 8px;color: #f3f4f6;font-size: 0.8rem;
}
.map-layers li:hover, .map-lights li:hover{ 
	background: rgba(56,189,248,0.1);
}
.map-layers i, .map-lights i {
	margin-right: 6px;
	color: #38bdf8;
	font-size: 0.85rem;
}

/* Checkboxes e inputs */
.map-section-card input[type="checkbox"] {
	accent-color: #38bdf8;
	cursor: pointer;
	width: 16px;
	height: 16px;
}

.map-section-card select {
	background: #0f172a;
	color: #f3f4f6;
	border: 1px solid rgba(56,189,248,0.2);
	border-radius: 4px;
	padding: 4px 8px;
	font-size: 0.75rem;
	cursor: pointer;
	transition: all 0.25s ease;
	width: 100%;
	margin-top: 4px;
	margin-bottom: 8px;
}

.map-section-card select:hover {
	border-color: #38bdf8;
}

.map-section-card label {
	display: block;
	color: #94a3b8;
	font-size: 0.8rem;
	margin-top: 8px;
	margin-bottom: 4px;
	font-weight: 500;
}

/* Cores */
.color-options{ 
	display: flex;gap: 8px;margin: 8px 0;
}
.color-swatch{ 
	width: 28px;height: 28px;border-radius: 6px;cursor: pointer;border: 1px solid rgba(255,255,255,0.2);transition: all 0.25s ease;
}
.color-swatch:hover{ border-color: #38bdf8;transform: scale(1.1);}
.color-swatch.blue{ background: #38bdf8;}
.color-swatch.gray{ background: #64748b;}
.color-swatch.white{ background: #e2e8f0;border: 1px solid #94a3b8;}

/* Zoom Controls */
.zoom-controls{ 
	display: flex;align-items: center;gap: 8px;margin-top: 6px;
}
.zoom-btn{ 
	background: rgba(56,189,248,0.15);border: 1px solid rgba(56,189,248,0.3);color: #38bdf8;border-radius: 4px;width: 28px;height: 28px;cursor: pointer;font-weight: bold;transition: all 0.25s ease;
}
.zoom-btn:hover{ background: rgba(56,189,248,0.3);}
.zoom-controls span { color: #94a3b8; font-size: 0.8rem; }

/* Ferramentas Grid */
.tools-grid{ 
	display: grid;grid-template-columns: repeat(2, 1fr);gap: 6px;margin-top: 8px;
}
.tools-grid button{ 
	display: flex;align-items: center;justify-content: center;gap: 4px;padding: 6px 8px;border-radius: 6px;border: 1px solid rgba(56,189,248,0.2);background: rgba(56,189,248,0.1);color: #38bdf8;cursor: pointer;font-size: 0.75rem;font-weight: 500;transition: all 0.2s ease;
}
.tools-grid button:hover{ background: rgba(56,189,248,0.2);border-color: #38bdf8;}
.tools-grid i { font-size: 0.8rem; }

/* Rodapé */
.mapas-footer{ 
	display: flex;justify-content: space-between;align-items: center;border-top: 1px solid rgba(56,189,248,0.2);padding-top: 8px;font-size: 0.75rem;color: #94a3b8;margin-top: auto;padding: 8px 4px;gap: 8px;flex-wrap: wrap;
}
.mapas-footer span { display: flex; align-items: center; gap: 4px; }






/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE CONFIG ============= */
/* =============================================== */


/* CONFIGURAÇÕES — Tema Escuro */
.config-tab{ 
	display: flex;
	flex-direction: column;
	gap: 0px;
	padding: 0px;
	color: #e2e8f0;
	background: #0f172a;
	min-height: auto;
	overflow-y: auto;
	flex: 1;
}

/* Cabeçalho */
.config-header h2{ color: #38bdf8;font-size: 1.6rem;margin-bottom: 10px;display: flex;align-items: center;gap: 8px;}
.config-header i{ color: #38bdf8;}

/* Cartões */
.config-card{ background: #1e293b;border: 1px solid #334155;border-radius: 10px;padding: 20px;box-shadow: 0 2px 6px rgba(0,0,0,0.4);}
.config-card h3{ color: #38bdf8;margin-bottom: 15px;font-size: 1.2rem;}

/* Conta */
.user-info{ display: flex;align-items: center;justify-content: space-between;gap: 10px;margin-bottom: 15px;}
.user-avatar{ width: 60px;height: 60px;border-radius: 50%;object-fit: cover;border: 2px solid #38bdf8;}
.user-details{ flex: 1;text-align: left;}
.user-details strong{ display: block;font-size: 1.1rem;color: #f8fafc;}
.user-details span{ color: #94a3b8;font-size: 0.9rem;}
.edit-btn{ background: none;border: 1px solid #38bdf8;color: #38bdf8;padding: 6px 10px;border-radius: 6px;cursor: pointer;transition: 0.3s;}
.edit-btn:hover{ background: rgba(56,189,248,0.2);}

/* Botões de conta */
.account-actions{ display: flex;gap: 10px;}
.btn-secondary{ background: #475569;color: #fff;border: none;padding: 8px 14px;border-radius: 6px;cursor: pointer;}
.btn-danger{ background: #dc2626;color: #fff;border: none;padding: 8px 14px;border-radius: 6px;cursor: pointer;}

/* Jogadores */
.players-list{ list-style: none;padding: 0;margin: 0;display: flex;flex-direction: column;gap: 8px;}
.players-list li{ display: flex;align-items: center;justify-content: space-between;background: #0a0f1c;padding: 8px 12px;border-radius: 8px;}
.players-list img{ width: 40px;height: 40px;border-radius: 50%;object-fit: cover;margin-right: 10px;}
.players-list span{ flex: 1;color: #f1f5f9;}
.players-list small{ color: #94a3b8;font-size: 0.85rem;}
.status{ width: 10px;height: 10px;border-radius: 50%;}
.status.online{ background: #22c55e;}

/* Backup */
.backup-buttons{ display: flex;flex-direction: column;gap: 10px;}
.btn-primary{ background: #2563eb;color: #fff;border: none;padding: 10px 16px;border-radius: 8px;cursor: pointer;}
.btn-success{ background: #16a34a;color: #fff;border: none;padding: 10px 16px;border-radius: 8px;cursor: pointer;}

/* Sobre */
.about p{ color: #94a3b8;margin: 4px 0;}
.about strong{ color: #f1f5f9;}













/* =============================================== */
/* ============= RESPONSIVIDADE GLOBAL E ESCALA (DPR) ============= */
/* =============================================== */

:root{
	--sidebar-w: 300px;
	--right-w: 350px;
	--avatar-size: 80px;
	--totem-size: 140px;
	--card-avatar: 46px;
	--ui-scale: 1; /* escala geral para compensar DPI/Scaling */
	--base-font-size: 16px;
}

html{ font-size: var(--base-font-size); }

/* Use variáveis para os principais tamanhos */
.rpg-container{ grid-template-columns: calc(var(--sidebar-w) * var(--ui-scale)) 1fr calc(var(--right-w) * var(--ui-scale)); height: 100vh; }
.player-avatar{ width: var(--avatar-size); height: var(--avatar-size); }
.totem{ width: var(--totem-size); height: var(--totem-size); }
.character-card img{ width: var(--card-avatar); height: var(--card-avatar); }

/* Utilitários: classes para layout fluido quando necessário */
.fluid-padding{ padding-left: calc(16px * var(--ui-scale)); padding-right: calc(16px * var(--ui-scale)); }
.fluid-gap{ gap: calc(12px * var(--ui-scale)); }

/* Nota: As variáveis CSS são preenchidas pelo scale-by-screen.js baseado em resolução e DPR */




/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE CONFIGURAÇÕES ============= */
/* =============================================== */

/* Container principal */
.config-container {
	background: linear-gradient(180deg, #1e1e2a, #13131c);
	color: #f3f4f6;
	padding: 0;
	margin: 0;
	display: flex;
	flex-direction: column;
	gap: 0;
	font-family: "Inter", sans-serif;
	font-size: 12px;
	overflow-y: auto;
	flex: 1;
	height: 100%;
	width: 100%;
	scrollbar-width: thin;
	scrollbar-color: #334155 transparent;
}

.config-container::-webkit-scrollbar {
	width: 6px;
}

.config-container::-webkit-scrollbar-thumb {
	background: #334155;
	border-radius: 3px;
}

.config-container::-webkit-scrollbar-track {
	background: transparent;
}

/* Cabeçalho */
.config-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 0;
	padding: 0 12px;
}

.config-header h2 {
	font-size: 1rem;
	color: #38bdf8;
	font-weight: 600;
	display: flex;
	align-items: center;
	gap: 6px;
}

.config-header h2 i {
	font-size: 1.1rem;
}

/* Tabs */
.config-tabs {
	display: flex;
	gap: 6px;
	border-bottom: 1px solid #334155;
	margin-bottom: 0;
	padding: 0 12px;
}

.config-tab-btn {
	background: none;
	border: none;
	color: #94a3b8;
	padding: 8px 12px;
	cursor: pointer;
	border-radius: 6px 6px 0 0;
	transition: all 0.25s ease;
	font-weight: 500;
	font-size: 0.85rem;
}

.config-tab-btn:hover {
	color: #38bdf8;
	background: rgba(56, 189, 248, 0.1);
}

.config-tab-btn.active {
	background: rgba(56, 189, 248, 0.2);
	color: #38bdf8;
	border-bottom: 2px solid #38bdf8;
}

/* Seções de conteúdo */
.config-section {
	display: none;
	overflow-y: auto;
	flex: 1;
	gap: 0;
	flex-direction: column;
	padding: 12px;
}

.config-section.active {
	display: flex;
	animation: fadeIn 0.3s ease;
}

/* Cards com Accordion */
.config-card {
	background: rgba(30, 41, 59, 0.6);
	border: 1px solid rgba(56, 189, 248, 0.2);
	border-radius: 8px;
	overflow: hidden;
	transition: all 0.25s ease;
	margin-bottom: 8px;
}

.config-card h3 {
	color: #38bdf8;
	font-weight: 600;
	margin: 0;
	font-size: 0.9rem;
	padding: 10px;
	background: rgba(56, 189, 248, 0.1);
	cursor: pointer;
	display: flex;
	justify-content: space-between;
	align-items: center;
	user-select: none;
	transition: all 0.25s ease;
}

.config-card h3:hover {
	background: rgba(56, 189, 248, 0.15);
}

.config-card h3::after {
	content: '▼';
	font-size: 0.7rem;
	transition: transform 0.25s ease;
	display: inline-block;
}

.config-card.collapsed h3::after {
	transform: rotate(-90deg);
}

.config-card-content {
	padding: 10px;
	max-height: 500px;
	overflow: hidden;
	transition: max-height 0.25s ease, padding 0.25s ease;
}

.config-card.collapsed .config-card-content {
	max-height: 0;
	padding: 0 10px;
}

/* User Info */
.user-info {
	display: flex;
	align-items: center;
	gap: 12px;
	margin-bottom: 10px;
}

.user-avatar {
	width: 60px;
	height: 60px;
	border-radius: 50%;
	object-fit: cover;
	border: 2px solid #38bdf8;
	flex-shrink: 0;
}

.user-details {
	display: flex;
	flex-direction: column;
	flex: 1;
}

.user-details strong {
	color: #f8fafc;
	font-weight: 600;
	font-size: 0.9rem;
}

.user-details span {
	color: #94a3b8;
	font-size: 0.75rem;
	margin-top: 2px;
}

.edit-btn {
	background: rgba(56, 189, 248, 0.15);
	border: 1px solid rgba(56, 189, 248, 0.3);
	color: #38bdf8;
	padding: 6px 12px;
	border-radius: 6px;
	cursor: pointer;
	font-size: 0.75rem;
	font-weight: 500;
	transition: all 0.25s ease;
	white-space: nowrap;
}

.edit-btn:hover {
	background: rgba(56, 189, 248, 0.3);
	border-color: #38bdf8;
}

/* Account Actions */
.account-actions {
	display: flex;
	gap: 8px;
	flex-direction: column;
}

.account-actions button {
	padding: 8px 12px;
	border: 1px solid rgba(56, 189, 248, 0.2);
	border-radius: 6px;
	cursor: pointer;
	font-size: 0.8rem;
	font-weight: 500;
	transition: all 0.25s ease;
}

.btn-secondary {
	background: rgba(56, 189, 248, 0.1);
	color: #38bdf8;
}

.btn-secondary:hover {
	background: rgba(56, 189, 248, 0.2);
	border-color: #38bdf8;
}

.btn-danger {
	background: rgba(239, 68, 68, 0.1);
	color: #ef4444;
	border-color: rgba(239, 68, 68, 0.2);
}

.btn-danger:hover {
	background: rgba(239, 68, 68, 0.2);
	border-color: #ef4444;
}

.btn-primary {
	background: rgba(56, 189, 248, 0.15);
	border: 1px solid rgba(56, 189, 248, 0.3);
	color: #38bdf8;
	padding: 8px 12px;
	border-radius: 6px;
	cursor: pointer;
	font-size: 0.8rem;
	font-weight: 500;
	transition: all 0.25s ease;
	display: flex;
	align-items: center;
	gap: 6px;
	width: 100%;
	justify-content: center;
}

.btn-primary:hover {
	background: rgba(56, 189, 248, 0.25);
	border-color: #38bdf8;
}

.btn-success {
	background: rgba(16, 185, 129, 0.1);
	border: 1px solid rgba(16, 185, 129, 0.3);
	color: #10b981;
	padding: 8px 12px;
	border-radius: 6px;
	cursor: pointer;
	font-size: 0.8rem;
	font-weight: 500;
	transition: all 0.25s ease;
	display: flex;
	align-items: center;
	gap: 6px;
	width: 100%;
	justify-content: center;
}

.btn-success:hover {
	background: rgba(16, 185, 129, 0.2);
	border-color: #10b981;
}

/* Players List */
.players-list {
	list-style: none;
	padding: 0;
	margin: 0;
	display: flex;
	flex-direction: column;
	gap: 6px;
}

.players-list li {
	display: flex;
	align-items: center;
	gap: 10px;
	background: rgba(30, 41, 59, 0.5);
	padding: 8px 10px;
	border-radius: 6px;
	border: 1px solid rgba(56, 189, 248, 0.1);
	transition: all 0.25s ease;
}

.players-list li:hover {
	background: rgba(56, 189, 248, 0.1);
	border-color: rgba(56, 189, 248, 0.3);
}

.players-list li img {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	object-fit: cover;
	border: 2px solid rgba(56, 189, 248, 0.3);
	flex-shrink: 0;
}

.players-list li span:nth-child(2) {
	flex: 1;
	color: #f8fafc;
	font-weight: 500;
	font-size: 0.85rem;
}

.players-list li small {
	color: #94a3b8;
	font-size: 0.7rem;
}

.status {
	width: 8px;
	height: 8px;
	border-radius: 50%;
	flex-shrink: 0;
}

.status.online {
	background: #10b981;
	box-shadow: 0 0 6px rgba(16, 185, 129, 0.6);
}

.status.offline {
	background: #64748b;
}

/* Backup Buttons */
.backup-buttons {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

/* About Section */
.config-card.about .config-card-content {
	padding: 12px;
}

.config-card.about p {
	color: #f3f4f6;
	font-size: 0.8rem;
	margin: 6px 0;
	line-height: 1.4;
}

.config-card.about strong {
	color: #38bdf8;
	font-weight: 600;
}

/* Rodapé */
.config-footer {
	display: flex;
	justify-content: center;
	align-items: center;
	border-top: 1px solid rgba(56, 189, 248, 0.2);
	padding: 8px 12px;
	font-size: 0.7rem;
	color: #94a3b8;
	margin-top: auto;
	background: rgba(56, 189, 248, 0.05);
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
aba_config.js
(
// Aba de Configurações — Frost RPG System
document.addEventListener("DOMContentLoaded", () => {
  // ========== TABS ==========
  const tabButtons = document.querySelectorAll(".config-tab-btn");
  const sections = document.querySelectorAll(".config-section");

  // Alternar entre seções
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.target;

      // Remover estado ativo
      tabButtons.forEach(b => b.classList.remove("active"));
      sections.forEach(s => s.classList.remove("active"));

      // Ativar a aba selecionada
      btn.classList.add("active");
      document.getElementById(`config-${target}`).classList.add("active");
    });
  });

  // ========== ACCORDION/DROPDOWNS ==========
  const cardHeaders = document.querySelectorAll(".config-card h3");
  
  cardHeaders.forEach(header => {
    // Adicionar classe 'collapsed' aos cards (primeiro abre por padrão, demais fecham)
    const card = header.closest(".config-card");
    if (header !== cardHeaders[0]) {
      card.classList.add("collapsed");
    }

    // Click para abrir/fechar
    header.addEventListener("click", () => {
      card.classList.toggle("collapsed");
    });
  });

  // ========== BOTÕES DE AÇÃO ==========
  const exportBtn = document.querySelector(".btn-primary");
  const importBtn = document.querySelector(".btn-success");

  if (exportBtn) {
    exportBtn.addEventListener("click", () => {
      alert("Exportação de campanha iniciada! 📥");
    });
  }

  if (importBtn) {
    importBtn.addEventListener("click", () => {
      alert("Importação de campanha iniciada! 📤");
    });
  }

  // ========== EDIT BUTTON ==========
  const editBtn = document.querySelector(".edit-btn");
  if (editBtn) {
    editBtn.addEventListener("click", () => {
      alert("Edição de perfil em desenvolvimento! ✏️");
    });
  }
});


)
aba_fichas.js
(
// Fichas Tab - Complete Enhancement System
document.addEventListener('DOMContentLoaded', () => {
    const fichasFilters = document.querySelectorAll('.fichas-filtros button.filtro');
    const fichasCards = document.querySelectorAll('.card-ficha');
    const fichasSearchInput = document.getElementById('fichas-search');
    const fichasClearBtn = document.getElementById('fichas-clear');
    const fichasDescriptionEl = document.getElementById('fichas-description');
    const fichasGroups = document.querySelectorAll('.fichas-group');
    
    // Descriptions for each filter
    const filterDescriptions = {
        'em-uso': '<strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.',
        'usuario': '<strong>Usuário:</strong> Fichas criadas ou importadas diretamente pelo usuário.',
        'manual': '<strong>Manual:</strong> Fichas pré-carregadas do sistema para referência.'
    };
    
    // Get saved filter or default to 'em-uso'
    const savedFilter = localStorage.getItem('fichas-filter') || 'em-uso';
    
    // ===== INICIALIZAÇÃO =====
    initializeFilters();
    updateGroupVisibility();
    
    // ===== EVENT LISTENERS =====
    fichasFilters.forEach(button => {
        button.addEventListener('click', (e) => {
            const filter = e.currentTarget.dataset.filter;
            
            // Update active button styling
            fichasFilters.forEach(btn => btn.classList.remove('active'));
            e.currentTarget.classList.add('active');
            
            // Save filter preference
            localStorage.setItem('fichas-filter', filter);
            
            // Update description
            updateDescription(filter);
            
            // Clear search on filter change
            fichasSearchInput.value = '';
            fichasClearBtn.style.display = 'none';
            
            // Apply filters and update groups
            applyFilter(filter);
            updateGroupVisibility();
        });
    });
    
    // Search functionality
    fichasSearchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();
        
        // Show/hide clear button
        fichasClearBtn.style.display = searchTerm ? 'block' : 'none';
        
        // Get current filter
        const currentFilter = Array.from(fichasFilters).find(btn => btn.classList.contains('active')).dataset.filter;
        
        // Filter by search term
        fichasCards.forEach(card => {
            const cardType = card.dataset.type;
            const cardName = card.dataset.name || '';
            
            const matchesFilter = currentFilter === 'all' || cardType === currentFilter;
            const matchesSearch = cardName.includes(searchTerm);
            
            if (matchesFilter && matchesSearch) {
                card.style.display = 'grid';
                card.classList.remove('fade-out');
                card.classList.add('fade-in');
            } else {
                card.classList.remove('fade-in');
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
        
        // Update group visibility after search
        updateGroupVisibility();
    });
    
    // Clear search button
    fichasClearBtn.addEventListener('click', () => {
        fichasSearchInput.value = '';
        fichasClearBtn.style.display = 'none';
        
        const currentFilter = Array.from(fichasFilters).find(btn => btn.classList.contains('active')).dataset.filter;
        applyFilter(currentFilter);
        updateGroupVisibility();
    });
    
    // ===== FUNÇÕES =====
    function initializeFilters() {
        // Set active filter button
        fichasFilters.forEach(btn => {
            if (btn.dataset.filter === savedFilter) {
                btn.classList.add('active');
            }
        });
        
        // Apply saved filter
        applyFilter(savedFilter);
        updateDescription(savedFilter);
    }
    
    function applyFilter(filter) {
        fichasCards.forEach(card => {
            const cardType = card.dataset.type;
            
            if (filter === 'all' || cardType === filter) {
                card.style.display = 'grid';
                card.classList.remove('fade-out');
                card.classList.add('fade-in');
            } else {
                card.classList.remove('fade-in');
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    }
    
    function updateDescription(filter) {
        if (fichasDescriptionEl && filterDescriptions[filter]) {
            fichasDescriptionEl.innerHTML = filterDescriptions[filter];
            fichasDescriptionEl.classList.add('active');
        }
    }
    
    function updateGroupVisibility() {
        fichasGroups.forEach(group => {
            const visibleCards = group.querySelectorAll('.card-ficha[style="display: grid"], .card-ficha:not([style*="display: none"])');
            const hasVisibleCards = Array.from(visibleCards).some(card => card.style.display !== 'none');
            
            if (hasVisibleCards) {
                group.classList.remove('empty');
                group.style.display = 'flex';
                group.style.flexDirection = 'column';
                group.style.gap = '8px';
            } else {
                group.classList.add('empty');
                group.style.display = 'none';
            }
        });
    }
});


)
aba_mapas.js
(
// ======================= ABA DE MAPAS — Frost RPG =======================
document.addEventListener("DOMContentLoaded", () => {
  // ========== TABS ==========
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

  // ========== ACCORDION/DROPDOWNS ==========
  const cardHeaders = document.querySelectorAll(".map-section-card h3");
  
  cardHeaders.forEach(header => {
    // Adicionar classe 'collapsed' aos cards (começa fechado o segundo em diante)
    const card = header.closest(".map-section-card");
    if (header !== cardHeaders[0]) {
      card.classList.add("collapsed");
    }

    // Click para abrir/fechar
    header.addEventListener("click", () => {
      card.classList.toggle("collapsed");
    });
  });

  // ========== BOTÃO IMPORTAR MAPA ==========
  const importBtn = document.querySelector(".import-map-btn");
  if (importBtn) {
    importBtn.addEventListener("click", () => {
      alert("Função de importação de mapa em desenvolvimento 🗺️");
    });
  }

  // ========== CONTROLES DE ZOOM ==========
  const zoomBtns = document.querySelectorAll(".zoom-btn");
  let zoomLevel = 100;

  if (zoomBtns.length >= 2) {
    zoomBtns[0].addEventListener("click", () => {
      zoomLevel = Math.max(50, zoomLevel - 10);
      updateZoomDisplay();
    });

    zoomBtns[1].addEventListener("click", () => {
      zoomLevel = Math.min(200, zoomLevel + 10);
      updateZoomDisplay();
    });
  }

  function updateZoomDisplay() {
    const zoomDisplay = document.querySelector(".zoom-controls span");
    if (zoomDisplay) {
      zoomDisplay.textContent = zoomLevel + "%";
    }
  }

  // ========== CORES SELECIONÁVEIS ==========
  const colorSwatches = document.querySelectorAll(".color-swatch");
  colorSwatches.forEach(swatch => {
    swatch.addEventListener("click", (e) => {
      const color = window.getComputedStyle(swatch).backgroundColor;
      console.log("Cor selecionada:", color);
      // Aqui você pode adicionar lógica para aplicar a cor
    });
  });
});


)
aba_musicas.js
(
// Aba de Músicas - Functionality
document.addEventListener('DOMContentLoaded', () => {
    const musicList = document.querySelectorAll('.music-list li');
    const playButtons = document.querySelectorAll('.play-icon');
    const mainPlayBtn = document.querySelector('.ctrl-btn.play');
    const musicTitle = document.querySelector('.music-title');
    const musicArtist = document.querySelector('.music-artist');
    const coverImg = document.querySelector('.cover');

    let currentTrack = null;
    let isPlaying = false;

    // Verificar se elementos existem
    if (!mainPlayBtn || !musicTitle || !musicArtist || musicList.length === 0) {
        console.warn('Elementos da aba de música não encontrados');
        return;
    }

    // Get saved music preference
    const savedMusic = localStorage.getItem('current-music');
    if (savedMusic) {
        try {
            const musicData = JSON.parse(savedMusic);
            loadMusic(musicData.title, musicData.artist, musicData.cover);
        } catch (e) {
            console.warn('Erro ao carregar música salva:', e);
        }
    }

    // Click handlers for play buttons in list
    playButtons.forEach((btn, index) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const li = btn.closest('li');
            if (!li) return;
            
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (!strong || !p) return;
            
            const title = strong.textContent.trim();
            const artist = p.textContent.trim();

            loadMusic(title, artist, coverImg.src);
            currentTrack = index;
            playMusic();
        });
    });

    // Main play/pause button
    mainPlayBtn.addEventListener('click', () => {
        if (currentTrack === null && musicList.length > 0) {
            const firstTrack = musicList[0];
            const strong = firstTrack.querySelector('strong');
            const p = firstTrack.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                currentTrack = 0;
            }
        }

        if (isPlaying) {
            pauseMusic();
        } else {
            playMusic();
        }
    });

    // Previous button - primeiro .ctrl-btn
    const ctrlBtns = document.querySelectorAll('.ctrl-btn');
    if (ctrlBtns.length >= 1) {
        ctrlBtns[0].addEventListener('click', () => {
            if (currentTrack === null || musicList.length === 0) return;
            currentTrack = (currentTrack - 1 + musicList.length) % musicList.length;
            const li = musicList[currentTrack];
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                playMusic();
            }
        });
    }

    // Next button - terceiro .ctrl-btn
    if (ctrlBtns.length >= 3) {
        ctrlBtns[2].addEventListener('click', () => {
            if (currentTrack === null || musicList.length === 0) return;
            currentTrack = (currentTrack + 1) % musicList.length;
            const li = musicList[currentTrack];
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                playMusic();
            }
        });
    }

    function loadMusic(title, artist, cover) {
        musicTitle.textContent = title;
        musicArtist.textContent = artist;
        
        // Save to localStorage
        localStorage.setItem('current-music', JSON.stringify({
            title: title,
            artist: artist,
            cover: cover
        }));

        // Update active state in list
        musicList.forEach((li) => {
            const strong = li.querySelector('strong');
            if (strong && strong.textContent.trim() === title) {
                li.style.background = 'rgba(56,189,248,0.2)';
                li.style.borderColor = '#38bdf8';
            } else {
                li.style.background = 'rgba(30,41,59,0.6)';
                li.style.borderColor = 'rgba(56,189,248,0.2)';
            }
        });
    }

    function playMusic() {
        isPlaying = true;
        mainPlayBtn.classList.add('playing');
        mainPlayBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
        addPulseAnimation();
    }

    function pauseMusic() {
        isPlaying = false;
        mainPlayBtn.classList.remove('playing');
        mainPlayBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
        removePulseAnimation();
    }

    function addPulseAnimation() {
        if (!document.getElementById('music-pulse-style')) {
            const style = document.createElement('style');
            style.id = 'music-pulse-style';
            style.textContent = `
                @keyframes musicPulse {
                    0%, 100% { box-shadow: 0 0 8px rgba(56,189,248,0.3); }
                    50% { box-shadow: 0 0 16px rgba(56,189,248,0.6); }
                }
                .ctrl-btn.play.playing {
                    animation: musicPulse 1s infinite;
                }
            `;
            document.head.appendChild(style);
        }
    }

    function removePulseAnimation() {
        const style = document.getElementById('music-pulse-style');
        if (style) style.remove();
    }
});

)
css-loader.js
(
/* css-loader.js
   Exibe um overlay de loading, detecta largura/altura e DPR e injeta um
   override CSS leve que define :root variables. Depois carrega o
   `scale-by-screen.js` para ajustes dinâmicos e remove o bloqueio.
*/
(function(){
  function createOverlay(){
    var o = document.createElement('div');
    o.id = 'rpg-loader-overlay';
    o.style.position = 'fixed';
    o.style.inset = '0';
    o.style.display = 'flex';
    o.style.alignItems = 'center';
    o.style.justifyContent = 'center';
    o.style.background = '#0b0f1a';
    o.style.zIndex = 99999;
    o.innerHTML = '<div style="text-align:center;color:#fff;font-family:Poppins, sans-serif"><div class="spinner" style="width:48px;height:48px;border-radius:50%;border:4px solid rgba(255,255,255,0.08);border-top-color: #38bdf8;animation:spin 1s linear infinite;margin:0 auto 12px"></div><div>Carregando interface...</div></div>';
    var s = document.createElement('style');
    s.innerHTML = '@keyframes spin{ to{ transform: rotate(360deg) } } #rpg-loader-overlay{backdrop-filter: blur(4px)}';
    document.head.appendChild(s);
    document.body.appendChild(o);
  }

  function removeOverlay(){
    var o = document.getElementById('rpg-loader-overlay');
    if (o) o.parentNode.removeChild(o);
  }

  function chooseVariant(){
    // Use device pixel width for accurate detection (physical pixels)
    var w = window.screen.width || window.innerWidth || document.documentElement.clientWidth;
    var dpr = window.devicePixelRatio || 1;
    var devicePixelWidth = w * dpr; // Convert CSS pixels to device pixels
    
    // Choose based on device pixel width (more reliable for high-DPI displays)
    if (devicePixelWidth >= 3840) return 'scale-xlarge.css'; // 2560 @ 1.5dppx + margin
    if (devicePixelWidth >= 3200) return 'scale-large.css';  // 2560 @ 1.25dppx / 1920 @ 1.75dppx
    if (devicePixelWidth >= 2400) return 'scale-medium.css'; // 1600 @ 1.5dppx
    if (devicePixelWidth >= 1536) return 'scale-medium.css'; // 1024 @ 1.5dppx
    return 'scale-small.css';
  }

  function injectCSS(filename, cb){
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = '/css/overrides/' + filename;
    link.onload = function(){ cb && cb(); };
    link.onerror = function(){ console.error('Falha ao carregar override CSS:', link.href); cb && cb(); };
    document.head.appendChild(link);
  }

  function injectScript(src, cb){
    var s = document.createElement('script');
    s.src = src;
    s.onload = function(){ cb && cb(); };
    s.onerror = function(){ console.error('Erro ao carregar script', src); cb && cb(); };
    document.body.appendChild(s);
  }

  // Start
  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', doLoad);
  } else doLoad();

  function doLoad(){
    // Show overlay early
    try{ createOverlay(); }catch(e){}

    var variant = chooseVariant();
    injectCSS(variant, function(){
      // CSS override carregado; agora carregar script que ajusta dinamicamente
      injectScript('/js/scale-by-screen.js', function(){
        // Tudo pronto — remover overlay e desbloquear render
        try{ document.documentElement.removeAttribute('data-loading'); }catch(e){}
        try{ removeOverlay(); }catch(e){}
      });
    });
  }

})();

)
ficha.js
(
/* =======================================================
   app.js — Grimório Arcano Premium v5
   Tabs • Chart • Slots • Magias • Popup Drag
   Perícias + Especializações (SEM JSON)
======================================================= */

document.addEventListener("DOMContentLoaded", () => {

  /* =======================================================
     1) SISTEMA DE ABAS
  ======================================================= */
  const tabs = document.querySelectorAll(".tab");
  const panels = document.querySelectorAll(".tab-panel");

  const rightAside = document.querySelector('aside.panel.right');
  const originalRightHTML = rightAside ? rightAside.innerHTML : null;
  const inventoryTemplate = document.getElementById('inventory-details-template');
  const inventoryTemplateNode =
    inventoryTemplate ? inventoryTemplate.content.querySelector('.details-panel') : null;

  tabs.forEach(btn => {
    btn.addEventListener("click", () => {
      tabs.forEach(t => t.classList.remove("active"));
      btn.classList.add("active");

      panels.forEach(p => (p.style.display = "none"));
      const panel = document.getElementById(btn.dataset.tab);
      if (panel) panel.style.display = "block";

      if (window.radarChart) {
        setTimeout(() => window.radarChart.resize(), 120);
      }

      if (btn.dataset.tab === "tab-especializacoes") {
        renderSpecializations();
      }

      if (btn.dataset.tab === "tab-inventario") {
        if (rightAside && inventoryTemplateNode) {
          rightAside.innerHTML = "";
          rightAside.appendChild(inventoryTemplateNode.cloneNode(true));
          initInventoryControls();
        }
      } else {
        if (rightAside && originalRightHTML !== null) {
          rightAside.innerHTML = originalRightHTML;
        }
      }
    });
  });


  /* =======================================================
     2) CHART.js — Radar
  ======================================================= */
  const ctx = document.getElementById("radarChart").getContext("2d");

  const accent =
    getComputedStyle(document.documentElement)
      .getPropertyValue("--accent")
      .trim() || "#4ea3d6";

  window.radarChart = new Chart(ctx, {
    type: "radar",
    data: {
      labels: ["FOR", "DES", "CON", "INT", "SAB", "CAR"],
      datasets: [{
        label: "Atributos",
        data: [10, 14, 16, 12, 15, 18],
        borderColor: accent,
        backgroundColor: hexToRgba(accent, 0.08),
        pointBackgroundColor: accent,
        borderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        r: {
          beginAtZero: true,
          grid: { color: "rgba(30,50,60,0.6)" },
          angleLines: { color: "rgba(30,50,60,0.6)" },
          pointLabels: { color: "#9fb5c7", font: { size: 12 } },
          ticks: { display: false }
        }
      },
      plugins: { legend: { display: false } }
    }
  });


  /* =======================================================
     3) MAGIAS — LISTA COMPLETA
  ======================================================= */
  const SPELLS = [
    { name:"Bola de Fogo",level:3,school:"Evocação",concentration:false,cast:"1 ação",range:"45 metros",duration:"Instantânea",components:"V, S, M (enxofre)",description:"Um raio ardente explode causando 8d6 de dano de fogo.",thumb:"https://i.pinimg.com/736x/2a/d2/74/2ad274f1e5ea1131c839f5bede35de9a.jpg"},
    { name:"Mísseis Mágicos",level:1,school:"Evocação",concentration:false,cast:"1 ação",range:"36 metros",duration:"Instantânea",components:"V, S",description:"Três dardos mágicos atingem automaticamente.",thumb:"https://i.pinimg.com/736x/f7/87/64/f787649c19d3d8782fa0b3bd3cf77c66.jpg"},
    { name:"Escudo Arcano",level:1,school:"Abjuração",concentration:false,cast:"1 reação",range:"Pessoal",duration:"1 rodada",components:"V, S",description:"Sua CA aumenta em +5 até o próximo turno.",thumb:"img/spells/placeholder.jpg" },
    { name:"Sugestão",level:2,school:"Encantamento",concentration:true,cast:"1 ação",range:"9 metros",duration:"Até 8 horas",components:"V, M",description:"Induz uma criatura a seguir um comando razoável.",thumb:"img/spells/placeholder.jpg"}
  ];


  /* =======================================================
     4) SLOTS DE MAGIA
  ======================================================= */
  const SPELL_SLOTS = [
    { level: 1, total: 1, used: 1 },
    { level: 2, total: 1, used: 0 },
    { level: 3, total: 1, used: 1 },
    { level: 4, total: 1, used: 0 }
  ];

  const IMG_LOCKED =
    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPwyuYnrI-f5w3SzLZs9gZvnceXxnmFZa8iQ&s";
  const IMG_AVAILABLE =
    "https://i.pinimg.com/736x/27/39/f9/2739f9799aad5a854734807a1b0d7f6a.jpg";

  function renderSpellSlots() {
    const container = document.querySelector(".spell-slots");
    container.innerHTML = "";

    SPELL_SLOTS.forEach(slot => {
      for (let i = 1; i <= slot.total; i++) {
        const used = i <= slot.used;
        const img = used ? IMG_LOCKED : IMG_AVAILABLE;

        const card = document.createElement("div");
        card.classList.add("spell-slot-card");

        card.innerHTML = `
          <img src="${img}" alt="Slot">
          <div class="slot-label">Nv ${slot.level}</div>
        `;

        container.appendChild(card);
      }
    });
  }


  /* =======================================================
     5) LISTA DE MAGIAS — RENDER
  ======================================================= */
  function renderSpells() {
    const list = document.querySelector(".spell-list");
    list.innerHTML = "";

    SPELLS.forEach(spell => {
      const card = document.createElement("div");
      card.classList.add("spell-card");

      card.innerHTML = `
        <img class="thumb" src="${spell.thumb}" alt="${spell.name}">
        <div class="spell-info">
          <div class="spell-name">${spell.name}</div>
          <div class="spell-meta">
            <span>Nível ${spell.level}</span>
            <span>${spell.school}</span>
            ${spell.concentration ? "<span>Concentração</span>" : ""}
          </div>
        </div>
        <div class="arrow">▶</div>
      `;

      card.addEventListener("click", () => openSpellPopup(spell));
      list.appendChild(card);
    });
  }


  /* =======================================================
     6) POPUP ARCANO PREMIUM + DRAG
  ======================================================= */
  const popup = document.querySelector(".spell-popup");
  const backdrop = document.querySelector(".spell-backdrop");

  const pTitle = document.querySelector(".popup-title");
  const pThumb = document.querySelector(".popup-thumb");
  const pCast = document.getElementById("detail-cast");
  const pRange = document.getElementById("detail-range");
  const pDuration = document.getElementById("detail-duration");
  const pComponents = document.getElementById("detail-components");
  const pSchool = document.getElementById("detail-school");
  const pDesc = document.getElementById("detail-description");
  const pConc = document.getElementById("detail-concentration");
  const closeBtn = document.querySelector(".popup-close");

  function openSpellPopup(spell) {
    pTitle.textContent = `${spell.name} (Nível ${spell.level})`;
    pThumb.src = spell.thumb;
    pCast.textContent = spell.cast;
    pRange.textContent = spell.range;
    pDuration.textContent = spell.duration;
    pComponents.textContent = spell.components;
    pSchool.textContent = spell.school;
    pDesc.textContent = spell.description;
    pConc.textContent = spell.concentration ? "Concentração" : "—";

    popup.classList.add("show");
    backdrop.classList.add("show");
  }

  function closePopup() {
    popup.classList.remove("show");
    backdrop.classList.remove("show");
    popup.style.left = "50%";
    popup.style.top = "50%";
    popup.style.transform = "translate(-50%, -50%)";
  }

  closeBtn.addEventListener("click", closePopup);
  backdrop.addEventListener("click", closePopup);
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") closePopup();
  });

  const header = document.querySelector(".popup-header");
  let dragging = false, offsetX = 0, offsetY = 0;

  header.addEventListener("mousedown", e => {
    dragging = true;
    offsetX = e.clientX - popup.offsetLeft;
    offsetY = e.clientY - popup.offsetTop;
    header.style.cursor = "grabbing";
  });

  document.addEventListener("mousemove", e => {
    if (!dragging) return;
    popup.style.left = `${e.clientX - offsetX}px`;
    popup.style.top = `${e.clientY - offsetY}px`;
    popup.style.transform = "translate(0,0)";
  });

  document.addEventListener("mouseup", () => {
    dragging = false;
    header.style.cursor = "grab";
  });


  /* =======================================================
     7) ESPECIALIZAÇÕES — SISTEMA PREMIUM
  ======================================================= */
  function getSkillValue(text) {
    const match = text.match(/\+?(-?\d+)/);
    return match ? parseInt(match[1]) : 0;
  }

  function getSkills() {
    const rows = document.querySelectorAll("#tab-pericias .skill-card");
    const skills = {};
    rows.forEach(card => {
      const name = card.querySelector(".skill-name").textContent.trim().toLowerCase();
      const bonus = getSkillValue(card.querySelector(".skill-right").textContent);
      skills[name] = bonus;
    });
    return skills;
  }

  function renderSpecializations() {
    const cont = document.getElementById("spec-grid");
    cont.innerHTML = "";
    const s = getSkills();

    const specs = [
      { name:"Negociador",icon:"🎭",req:["enganação","persuasão"],min:10 },
      { name:"Investigador",icon:"🕵️‍♂️",req:["investigação","percepção"],min:10 },
      { name:"Erudito Arcano",icon:"📚",req:["arcanismo","história"],min:10 },
      { name:"Rastreador",icon:"🐾",req:["sobrevivência","natureza"],min:10 }
    ];

    specs.forEach(spec => {
      let total = 0;
      spec.req.forEach(r => total += s[r] || 0);

      const unlocked = total >= spec.min;
      const div = document.createElement("div");
      div.className = "spec-card " + (unlocked ? "unlocked" : "locked");

      div.innerHTML = `
        <div class="spec-icon">${spec.icon}</div>
        <div class="spec-content">
          <div class="spec-name">${spec.name}</div>
          <div class="spec-req">
            ${unlocked ? "Desbloqueado" : `Requer: ${spec.req.join(" + ")} ≥ ${spec.min}`}
          </div>
        </div>
      `;
      cont.appendChild(div);
    });
  }


  /* =======================================================
     8) INVENTÁRIO — SISTEMA PREMIUM
  ======================================================= */
  const inventory = {
    weightLimit: 100,
    currentWeight: 0,
    player: { str: 14, dex: 12, level: 4 }
  };

  let equipBtn = null;
  let consumeBtn = null;
  let selectedCard = null;

  function parseWeight(text) {
    return Number(String(text).replace(" lbs", "").trim()) || 0;
  }

  function getQuantity(card) {
    const qty = card.querySelector(".qty");
    return qty ? Number(qty.textContent.replace("x", "")) : 1;
  }

  function setQuantity(card, value) {
    let qty = card.querySelector(".qty");

    if (value <= 1) {
      qty?.remove();
      return;
    }
    if (!qty) {
      qty = document.createElement("span");
      qty.className = "qty";
      card.appendChild(qty);
    }
    qty.textContent = "x" + value;
  }

  function updateWeight() {
    let total = 0;
    document.querySelectorAll(".item-card").forEach(card => {
      total += parseWeight(card.dataset.weight) * getQuantity(card);
    });
    inventory.currentWeight = total;
    const weightEl = document.querySelector(".weight");
    if (weightEl) weightEl.textContent = `${total.toFixed(1)} / ${inventory.weightLimit} LBS`;
  }

  function meetsRequirements(card) {
    return (
      inventory.player.str >= (Number(card.dataset.reqStr) || 0) &&
      inventory.player.dex >= (Number(card.dataset.reqDex) || 0) &&
      inventory.player.level >= (Number(card.dataset.reqLvl) || 0)
    );
  }

  function getEquippedSlots() {
    return document.querySelectorAll(".equipped-grid .item-card, .equipped-grid .slot-empty");
  }

  function findEmptySlot() {
    return [...getEquippedSlots()].find(s => s.classList.contains("slot-empty")) || null;
  }

  function refreshCardEvents() {
    const cards = document.querySelectorAll(".item-card");
    cards.forEach(card => {
      card.onclick = () => {
        document.querySelectorAll(".item-card").forEach(c => c.classList.remove("active"));
        card.classList.add("active");
        selectedCard = card;

        // Extract all data from card attributes
        const name = card.dataset.name || "Item Desconhecido";
        const type = card.dataset.type || "-";
        const attack = card.dataset.attack || "-";
        const magic = card.dataset.magic || "-";
        const effectName = card.dataset.effectName || "-";
        const effectDesc = card.dataset.effectDesc || "-";
        const weight = card.dataset.weight || "-";
        const img = card.querySelector("img")?.src || "";
        const reqStr = card.dataset.str || "-";
        const reqDex = card.dataset.dex || "-";
        const reqLvl = card.dataset.level || "-";
        const desc = card.dataset.desc || "Selecione um item para ver detalhes...";
        const equipped = card.dataset.equipped === "true";

        // Update item header
        const itemNameEl = document.getElementById("item-name");
        const itemTypeEl = document.getElementById("item-type");
        const itemImageEl = document.getElementById("item-image");
        const itemDescEl = document.getElementById("item-desc");

        if (itemNameEl) itemNameEl.textContent = name;
        if (itemTypeEl) itemTypeEl.textContent = type || "-";
        if (itemImageEl) itemImageEl.src = img;
        if (itemDescEl) itemDescEl.textContent = desc;

        // Update properties grid
        const itemStatsEl = document.getElementById("item-stats");
        if (itemStatsEl) {
          let statsHtml = "";
          
          statsHtml += `<div class="property"><span class="prop-label">Tipo</span><span class="prop-value">${type}</span></div>`;
          statsHtml += `<div class="property"><span class="prop-label">Peso</span><span class="prop-value">${weight}</span></div>`;
          
          if (attack !== "-") {
            statsHtml += `<div class="property"><span class="prop-label">Ataque</span><span class="prop-value">${attack}</span></div>`;
          }
          if (magic !== "-") {
            statsHtml += `<div class="property"><span class="prop-label">Magia</span><span class="prop-value">${magic}</span></div>`;
          }
          
          itemStatsEl.innerHTML = statsHtml;
        }

        // Update effect section
        const effectSection = document.getElementById("effect-section");
        const effectNameEl = document.getElementById("effect-name");
        const effectDescEl = document.getElementById("effect-desc");
        
        if (effectName !== "-" && effectName !== "") {
          if (effectSection) effectSection.style.display = "flex";
          if (effectNameEl) effectNameEl.textContent = effectName;
          if (effectDescEl) effectDescEl.textContent = effectDesc;
        } else {
          if (effectSection) effectSection.style.display = "none";
        }

        // Update requirements section
        const reqSection = document.getElementById("req-section");
        const itemReqsEl = document.getElementById("item-reqs");
        
        if ((reqStr !== "-" && reqStr !== "0") || (reqDex !== "-" && reqDex !== "0") || (reqLvl !== "-" && reqLvl !== "0")) {
          if (reqSection) reqSection.style.display = "flex";
          if (itemReqsEl) {
            itemReqsEl.innerHTML = `
              <div class="req-item">STR: ${reqStr !== "-" ? reqStr : "—"}</div>
              <div class="req-item">DEX: ${reqDex !== "-" ? reqDex : "—"}</div>
              <div class="req-item">Nível: ${reqLvl !== "-" ? reqLvl : "—"}</div>
            `;
          }
        } else {
          if (reqSection) reqSection.style.display = "none";
        }

        // Update action buttons
        if (equipBtn) {
          equipBtn.disabled = false;
          equipBtn.textContent = equipped ? "Desequipar" : "Equipar";
        }

        if (consumeBtn) {
          consumeBtn.disabled = type !== "Consumable";
        }
      };
    });
  }

  function initInventoryControls() {
    equipBtn = document.getElementById("equip-btn");
    consumeBtn = document.getElementById("consume-btn");

    updateWeight();
    refreshCardEvents();

    if (equipBtn) {
      equipBtn.onclick = () => {
        if (!selectedCard) return;
        const equipped = selectedCard.dataset.equipped === "true";

        if (!equipped) {
          if (!meetsRequirements(selectedCard)) {
            alert("❌ Você não atende aos pré-requisitos deste item.");
            return;
          }

          const slot = findEmptySlot();
          if (!slot) {
            alert("❌ Nenhum slot disponível!");
            return;
          }

          slot.replaceWith(selectedCard);
          selectedCard.classList.add("equipped-item");
          selectedCard.dataset.equipped = "true";

          const badge = document.createElement("span");
          badge.className = "marker equipped";
          badge.textContent = "E";
          selectedCard.appendChild(badge);

          equipBtn.textContent = "Desequipar";
        } else {
          selectedCard.dataset.equipped = "false";
          selectedCard.classList.remove("equipped-item");
          selectedCard.querySelector(".marker")?.remove();

          const emptySlot = document.createElement("div");
          emptySlot.className = "slot-empty";
          emptySlot.textContent = "EMPTY";

          selectedCard.replaceWith(emptySlot);
          document.querySelector(".grid").appendChild(selectedCard);
          equipBtn.textContent = "Equipar";
        }

        refreshCardEvents();
        updateWeight();
      };
    }

    if (consumeBtn) {
      consumeBtn.onclick = () => {
        if (!selectedCard) return;

        const qty = getQuantity(selectedCard);
        if (qty > 1) setQuantity(selectedCard, qty - 1);
        else {
          selectedCard.remove();
          selectedCard = null;

          const itemNameEl = document.getElementById("item-name");
          const itemImageEl = document.getElementById("item-image");
          const itemRarityEl = document.getElementById("item-rarity");
          const itemDescEl = document.getElementById("item-desc");
          const itemStatsEl = document.getElementById("item-stats");

          if (itemNameEl) itemNameEl.textContent = "Selecione um item";
          if (itemImageEl) itemImageEl.src = "";
          if (itemRarityEl) itemRarityEl.textContent = "[ — ]";
          if (itemDescEl) itemDescEl.textContent = "Clique em um item para ver seus detalhes...";
          if (itemStatsEl)
            itemStatsEl.innerHTML = `
              <div class="stat"><span class="k">Tipo</span><span class="v">—</span></div>
              <div class="stat"><span class="k">Peso</span><span class="v">—</span></div>
            `;

          equipBtn.disabled = true;
          consumeBtn.disabled = true;
        }

        updateWeight();
      };
    }

    if (consumeBtn) consumeBtn.disabled = true;
  }


  /* =======================================================
     9) UTILS
  ======================================================= */
  function hexToRgba(hex, alpha) {
    hex = hex.replace("#", "");
    if (hex.length === 3) hex = hex.split("").map(c => c + c).join("");
    const r = parseInt(hex.substring(0, 2), 16);
    const g = parseInt(hex.substring(2, 4), 16);
    const b = parseInt(hex.substring(4, 6), 16);
    return `rgba(${r},${g},${b},${alpha})`;
  }


  /* =======================================================
     🔥 INICIALIZAÇÃO FINAL
  ======================================================= */
  renderSpellSlots();
  renderSpells();
  renderSpecializations();

});

)
grid.js
(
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
                panel.style.display = 'flex';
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
scale-by-screen.js
(
/**
 * scale-by-screen.js
 * Detecta largura/altura da janela e devicePixelRatio
 * e ajusta variáveis CSS para adaptar o layout automaticamente
 * (sidebars, avatares, tipografia).
 *
 * Incluir via:
 * <script src="/js/scale-by-screen.js"></script>
 * ou @push('scripts') no Laravel
 */
(function () {
  function applyScale() {
    const w = window.innerWidth || document.documentElement.clientWidth;
    const h = window.innerHeight || document.documentElement.clientHeight;
    const dpr = window.devicePixelRatio || 1;
    const devicePixelWidth = Math.round(w * dpr);

    // Defaults (base: 1024px+)
    let uiBase = 1;
    let sidebar = 300;
    let right = 350;
    let avatar = 80;
    let totem = 140;
    let cardAvatar = 46;
    let baseFont = 16;

    /**
     * Escala primária baseada em largura real de pixels
     * (considera resolução + DPR)
     */
    if (devicePixelWidth >= 3840) {
      uiBase = 1.15;
      sidebar = 380;
      right = 460;
      avatar = 100;
      totem = 180;
      cardAvatar = 52;
      baseFont = 20;
    } else if (devicePixelWidth >= 3200) {
      uiBase = 1.06;
      sidebar = 340;
      right = 420;
      avatar = 96;
      totem = 170;
      cardAvatar = 48;
      baseFont = 18;
    } else if (devicePixelWidth >= 2400) {
      uiBase = 1;
      sidebar = 300;
      right = 350;
      avatar = 80;
      totem = 140;
      cardAvatar = 46;
      baseFont = 16;
    } else if (devicePixelWidth >= 1536) {
      uiBase = 0.96;
      sidebar = 280;
      right = 320;
      avatar = 76;
      totem = 130;
      cardAvatar = 44;
      baseFont = 15;
    } else if (devicePixelWidth >= 1024) {
      uiBase = 0.92;
      sidebar = 260;
      right = 300;
      avatar = 72;
      totem = 120;
      cardAvatar = 42;
      baseFont = 14;
    } else {
      uiBase = 0.88;
      sidebar = 220;
      right = 220;
      avatar = 60;
      totem = 110;
      cardAvatar = 40;
      baseFont = 13;
    }

    /**
     * Compensação secundária por DPR
     * Evita UI "gorda" em telas muito densas
     */
    let dprComp = 1;
    if (dpr >= 2) dprComp = 0.95;
    else if (dpr >= 1.75) dprComp = 0.98;
    else if (dpr >= 1.5) dprComp = 0.99;

    const finalScale = Math.max(0.6, Number((uiBase * dprComp).toFixed(3)));

    const root = document.documentElement;

    // Variáveis CSS globais
    root.style.setProperty('--ui-scale', finalScale);
    root.style.setProperty('--sidebar-w', `${sidebar}px`);
    root.style.setProperty('--right-w', `${right}px`);
    root.style.setProperty('--avatar-size', `${avatar}px`);
    root.style.setProperty('--totem-size', `${totem}px`);
    root.style.setProperty('--card-avatar', `${cardAvatar}px`);
    root.style.setProperty(
      '--base-font-size',
      `${Math.round(baseFont * finalScale)}px`
    );

    // Debug (removível em produção)
    root.dataset.uiScale = finalScale;
    root.dataset.dpr = dpr;
    root.dataset.devicepxW = devicePixelWidth;
    root.dataset.winw = w;
    root.dataset.winh = h;
  }

  // Primeira aplicação
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyScale);
  } else {
    applyScale();
  }

  // Resize com debounce
  let resizeTimer = null;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(applyScale, 120);
  });

  // Mudança de orientação
  window.addEventListener('orientationchange', function () {
    setTimeout(applyScale, 200);
  });
})();

)
scale-fix.js
(
/* scale-fix.js
   Detecta devicePixelRatio (DPR) e ajusta a variável CSS --ui-scale
   para compensar o scaling do sistema (ex.: Windows 150%).
   Incluir este script no final do HTML (antes de </body>), por exemplo:
   <script src="/js/scale-fix.js"></script>
*/
(function(){
  var base = 16; // base font-size em px
  var dpr = window.devicePixelRatio || 1;
  var scale = 1;
  if (dpr >= 2) scale = 0.78;
  else if (dpr >= 1.75) scale = 0.82;
  else if (dpr >= 1.5) scale = 0.88;
  else if (dpr >= 1.25) scale = 0.94;
  else scale = 1;

  // Aplica as variáveis CSS
  var root = document.documentElement;
  root.style.setProperty('--ui-scale', scale);
  root.style.setProperty('--base-font-size', (base * scale) + 'px');

  // Se quiser ver o DPR detectado durante testes, descomente:
  // console.log('DPR', dpr, 'ui-scale', scale);

  // Reaplica se o DPR mudar (ex.: docking/undocking em alguns setups)
  try{
    // modern browsers
    var m = window.matchMedia('(resolution: ' + dpr + 'dppx)');
    if (m && typeof m.addEventListener === 'function'){
      m.addEventListener('change', function(){ location.reload(); });
    }
  }catch(e){ /* noop */ }
})();

)
totens.js
(
// ===================================================
// 🎮 SISTEMA DE TOTENS — Frost RPG
// ===================================================

// Aqui irão as funções de movimentação dos totens
// Por enquanto deixando vazio para você testar o grid primeiro

console.log('✅ totens.js carregado');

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
  <div class="config-container">

    <!-- Cabeçalho -->
    <div class="config-header">
      <h2><i class="fa-solid fa-gear"></i> Configurações</h2>
    </div>

    <!-- Tabs de Conta / Servidor -->
    <div class="config-tabs">
      <button class="config-tab-btn active" data-target="conta">Conta</button>
      <button class="config-tab-btn" data-target="servidor">Servidor</button>
    </div>

    <!-- ==================== SEÇÃO CONTA ==================== -->
    <div class="config-section active" id="config-conta">

      <!-- Perfil do Usuário -->
      <div class="config-card">
        <h3><span>Perfil</span></h3>
        <div class="config-card-content">
          <div class="user-info">
            <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Avatar" class="user-avatar">
            <div class="user-details">
              <strong>King Dreemun</strong>
              <span>Mestre</span>
            </div>
            <button class="edit-btn">Editar</button>
          </div>
        </div>
      </div>

      <!-- Segurança da Conta -->
      <div class="config-card">
        <h3><span>Segurança</span></h3>
        <div class="config-card-content">
          <div class="account-actions">
            <button class="btn-secondary"><i class="fa-solid fa-key"></i> Alterar Senha</button>
            <button class="btn-secondary"><i class="fa-solid fa-shield"></i> Autenticação 2FA</button>
            <button class="btn-secondary"><i class="fa-solid fa-history"></i> Histórico de Acesso</button>
            <button class="btn-danger"><i class="fa-solid fa-sign-out-alt"></i> Sair da Conta</button>
          </div>
        </div>
      </div>

      <!-- Preferências -->
      <div class="config-card">
        <h3><span>Preferências</span></h3>
        <div class="config-card-content">
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Notificações</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Sons</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Dark Mode</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Tema Automático</span>
              <input type="checkbox" style="accent-color: #38bdf8; cursor: pointer;">
            </li>
          </ul>
        </div>
      </div>

      <!-- Plano e Assinatura -->
      <div class="config-card">
        <h3><span>Assinatura</span></h3>
        <div class="config-card-content" style="display: flex; flex-direction: column; gap: 8px;">
          <div style="background: rgba(56,189,248,0.1); border: 1px solid rgba(56,189,248,0.3); border-radius: 6px; padding: 10px; text-align: center;">
            <strong style="color: #38bdf8; font-size: 0.9rem;">Plano Premium</strong>
            <p style="color: #94a3b8; font-size: 0.75rem; margin: 4px 0 0;">Ativo até 15/12/2025</p>
          </div>
          <button class="btn-primary"><i class="fa-solid fa-credit-card"></i> Gerenciar Pagamento</button>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO SERVIDOR ==================== -->
    <div class="config-section" id="config-servidor">

      <!-- Informações do Servidor -->
      <div class="config-card">
        <h3><span>Informações</span></h3>
        <div class="config-card-content" style="display: flex; flex-direction: column; gap: 8px;">
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(56,189,248,0.1);">
            <span style="color: #94a3b8; font-size: 0.8rem;">Versão:</span>
            <strong style="color: #38bdf8; font-size: 0.85rem;">2.1.4</strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(56,189,248,0.1);">
            <span style="color: #94a3b8; font-size: 0.8rem;">Status:</span>
            <strong style="color: #10b981; font-size: 0.85rem;"><span class="status online"></span> Online</strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0;">
            <span style="color: #94a3b8; font-size: 0.8rem;">Última Atualização:</span>
            <strong style="color: #38bdf8; font-size: 0.85rem;">15/12/2024</strong>
          </div>
        </div>
      </div>

      <!-- Jogadores Conectados -->
      <div class="config-card">
        <h3><span>Jogadores (4 Online)</span></h3>
        <div class="config-card-content">
          <ul class="players-list">
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Frost Salazar</strong>
                <small>Jogador • 2h atrás</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Sofia Forest</strong>
                <small>Jogador • Agora</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Kyle Abson</strong>
                <small>Jogador • 5min atrás</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Victor Jasper</strong>
                <small>Jogador • 30min atrás</small>
              </span>
              <span class="status online"></span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Backup e Exportação -->
      <div class="config-card">
        <h3><span>Backup</span></h3>
        <div class="config-card-content">
          <div class="backup-buttons">
            <button class="btn-primary"><i class="fa-solid fa-download"></i> Exportar Campanha</button>
            <button class="btn-success"><i class="fa-solid fa-upload"></i> Importar Campanha</button>
          </div>
        </div>
      </div>

      <!-- Manutenção -->
      <div class="config-card">
        <h3><span>Manutenção</span></h3>
        <div class="config-card-content">
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Cache do Servidor</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Limpar</button>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Banco de Dados</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Otimizar</button>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Verificar Integridade</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Verificar</button>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="config-footer">
      <span><i class="fa-solid fa-circle-check"></i> Sistema Sincronizado</span>
    </div>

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
    <!-- 📝 DESCRIÇÃO DA ABA ATIVA   -->
    <!-- ========================= -->
    <div class="fichas-description active" id="fichas-description">
        <strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.
    </div>

    <!-- ========================= -->
    <!-- 🔍 BARRA DE BUSCA          -->
    <!-- ========================= -->
    <div class="fichas-search-bar">
        <input type="text" id="fichas-search" placeholder="Buscar por nome..." />
        <button class="fichas-clear-search" id="fichas-clear" style="display: none;">✕ Limpar</button>
    </div>

    <!-- ========================= -->
    <!-- 🧾 LISTA DE FICHAS         -->
    <!-- ========================= -->
    <div class="lista-fichas">

        <!-- ===== GRUPO: JOGADORES ===== -->
        <div class="fichas-group" id="fichas-group-jogadores" data-group="jogadores">
            <div class="fichas-group-header">
                👥 Jogadores
            </div>

            <!-- Ficha 1 -->
            <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="thorin forjaferro">
                <div class="ficha-avatar">
                    <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Thorin Forjaferro">
                </div>

                <div class="ficha-info">
                    <div class="ficha-nome">Thorin Forjaferro</div>
                    <div class="ficha-desc">Guerreiro • Nível 5</div>
                </div>

                <div class="ficha-status-led"></div>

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
            <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="lyralei luaverde">
                <div class="ficha-avatar">
                    <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Lyralei Luaverde">
                </div>

                <div class="ficha-info">
                    <div class="ficha-nome">Lyralei Luaverde</div>
                    <div class="ficha-desc">Mago • Nível 4</div>
                </div>

                <div class="ficha-status-led"></div>

                <div class="ficha-acoes">
                    <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                </div>
            </div>

            <!-- Ficha 3 -->
            <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="pip dedosligeiros">
                <div class="ficha-avatar">
                    <img src="https://i.pinimg.com/736x/08/b8/40/08b8405eb30f5bfb2da0f0d6b6650be3.jpg" alt="Pip Dedosligeiros">
                </div>

                <div class="ficha-info">
                    <div class="ficha-nome">Pip Dedosligeiros</div>
                    <div class="ficha-desc">Ladino • Nível 4</div>
                </div>

                <div class="ficha-status-led"></div>

                <div class="ficha-acoes">
                    <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                </div>
            </div>
        </div>

        <!-- ===== GRUPO: NPCS ===== -->
        <div class="fichas-group empty" id="fichas-group-npcs" data-group="npcs">
            <div class="fichas-group-header">
                🤖 NPCs
            </div>
        </div>

        <!-- ===== GRUPO: MONSTROS ===== -->
        <div class="fichas-group" id="fichas-group-monstros" data-group="monstros">
            <div class="fichas-group-header">
                👹 Monstros
            </div>

            <!-- Ficha 4 -->
            <div class="card-ficha manual" data-type="manual" data-group="monstros" data-name="orc guerreiro">
                <div class="ficha-avatar">
                    <img src="https://i.pinimg.com/736x/87/ce/84/87ce8483cfeecd9c5365fdb75c2ff816.jpg" alt="Orc Guerreiro">
                </div>

                <div class="ficha-info">
                    <div class="ficha-nome">Orc Guerreiro</div>
                    <div class="ficha-desc">Monstro • ND 1/2</div>
                </div>

                <div class="ficha-status-led inactive"></div>

                <div class="ficha-acoes">
                    <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                </div>
            </div>
        </div>

        <!-- ===== GRUPO: ALIADOS ===== -->
        <div class="fichas-group" id="fichas-group-aliados" data-group="aliados">
            <div class="fichas-group-header">
                🗡️ Aliados
            </div>

            <!-- Ficha 5 -->
            <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="sung jinwoo">
                <div class="ficha-avatar">
                    <img src="https://static.wikia.nocookie.net/solo-leveling/images/8/8b/Jinwoo4.jpg" alt="Sung Jinwoo">
                </div>

                <div class="ficha-info">
                    <div class="ficha-nome">Sung Jinwoo</div>
                    <div class="ficha-desc">Monarch of Shadows</div>
                </div>

                <div class="ficha-status-led"></div>

                <div class="ficha-acoes">
                    <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                </div>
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
      <h2><i class="fa-solid fa-draw-polygon"></i> Controles do Mapa</h2>
      <button class="import-map-btn" title="Importar novo mapa">
        <i class="fa-solid fa-upload"></i> Importar
      </button>
    </div>

    <!-- Alternador de seções -->
    <div class="mapas-tabs">
      <button class="mapas-tab-btn active" data-target="controles">Controles</button>
      <button class="mapas-tab-btn" data-target="configuracoes">Configurações</button>
      <button class="mapas-tab-btn" data-target="totems">Totems</button>
    </div>

    <!-- ==================== SEÇÃO CONTROLES ==================== -->
    <div class="mapas-section active" id="mapas-controles">

      <!-- Mapa Atual -->
      <div class="map-section-card">
        <h3><span>Mapa Atual</span></h3>
        <div class="map-section-card-content">
          <div class="map-current">
            <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Mapa Atual">
            <div>
              <strong>Câmara Antiga</strong>
              <p>1200x800 • Grid 30px</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Camadas -->
      <div class="map-section-card">
        <h3><span>Camadas</span></h3>
        <div class="map-section-card-content">
          <ul class="map-layers">
            <li><span><i class="fa-solid fa-layer-group"></i> Terreno Base</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-box"></i> Objetos</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-cloud"></i> Névoa de Guerra</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-border-all"></i> Grid</span> <input type="checkbox" checked data-control="grid-toggle" onchange="window.toggleMapGrid && window.toggleMapGrid()"></li>
            <li><span><i class="fa-solid fa-user-group"></i> Tokens</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Iluminação -->
      <div class="map-section-card">
        <h3><span>Iluminação</span></h3>
        <div class="map-section-card-content">
          <ul class="map-lights">
            <li><span><i class="fa-solid fa-sun"></i> Luz do Dia</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-fire"></i> Tocha</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-moon"></i> Escuridão</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-lightbulb"></i> Luz de Vela</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>

      <!-- Ferramentas -->
      <div class="map-section-card">
        <h3><span>Ferramentas</span></h3>
        <div class="map-section-card-content">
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
    </div>

    <!-- ==================== SEÇÃO CONFIGURAÇÕES ==================== -->
    <div class="mapas-section" id="mapas-configuracoes">

      <!-- Interface -->
      <div class="map-section-card">
        <h3><span>Interface</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho do Grid:</label>
          <select>
            <option>20px</option>
            <option selected>30px</option>
            <option>40px</option>
          </select>

          <label>Cor do Grid:</label>
          <div class="color-options">
            <span class="color-swatch blue" title="Azul"></span>
            <span class="color-swatch gray" title="Cinza"></span>
            <span class="color-swatch white" title="Branco"></span>
          </div>

          <label>Zoom:</label>
          <div class="zoom-controls">
            <button class="zoom-btn">−</button>
            <span>100%</span>
            <button class="zoom-btn">+</button>
          </div>
        </div>
      </div>

      <!-- Sessão -->
      <div class="map-section-card">
        <h3><span>Sessão</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Som Ambiente</span> <input type="checkbox" checked></li>
            <li><span>Rolagens Automáticas</span> <input type="checkbox"></li>
            <li><span>Notificações</span> <input type="checkbox" checked></li>
            <li><span>Snap to Grid</span> <input type="checkbox"></li>
            <li><span>Mostrar Coordenadas</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>

      <!-- Visibilidade -->
      <div class="map-section-card">
        <h3><span>Visibilidade</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Visão dos Jogadores</span> <input type="checkbox" checked></li>
            <li><span>Linha de Visão</span> <input type="checkbox"></li>
            <li><span>Alcance de Movimento</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Dados -->
      <div class="map-section-card">
        <h3><span>Dados</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Animação de Rolagem</span> <input type="checkbox"></li>
            <li><span>Som dos Dados</span> <input type="checkbox" checked></li>
            <li><span>Rolagens Públicas</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO TOTEMS (NOVO) ==================== -->
    <div class="mapas-section" id="mapas-totems">

      <!-- Formato dos Totems -->
      <div class="map-section-card">
        <h3><span>Formato</span></h3>
        <div class="map-section-card-content">
          <label>Estilo:</label>
          <select>
            <option selected>Circular</option>
            <option>Quadrado</option>
            <option>Hexágono</option>
            <option>Estrela</option>
          </select>

          <label>Borda:</label>
          <select>
            <option selected>Dupla Anel</option>
            <option>Simples</option>
            <option>Sem Borda</option>
            <option>Neon</option>
          </select>
        </div>
      </div>

      <!-- Tamanho dos Totems -->
      <div class="map-section-card">
        <h3><span>Tamanho</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho dos Totems:</label>
          <select>
            <option>Pequeno (80px)</option>
            <option selected>Médio (140px)</option>
            <option>Grande (180px)</option>
            <option>Gigante (220px)</option>
          </select>

          <ul style="margin-top: 12px;">
            <li><span>Redimensionar Automaticamente</span> <input type="checkbox" checked></li>
            <li><span>Escalar com Zoom</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Cores dos Totems -->
      <div class="map-section-card">
        <h3><span>Cores</span></h3>
        <div class="map-section-card-content">
          <label>Jogadores:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #10b981;" title="Verde"></span>
            <span class="color-swatch" style="background: #3b82f6;" title="Azul"></span>
            <span class="color-swatch" style="background: #8b5cf6;" title="Roxo"></span>
            <span class="color-swatch" style="background: #f59e0b;" title="Laranja"></span>
          </div>

          <label style="margin-top: 12px;">Inimigos:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #ef4444;" title="Vermelho"></span>
            <span class="color-swatch" style="background: #dc2626;" title="Vermelho Escuro"></span>
            <span class="color-swatch" style="background: #7f1d1d;" title="Vinho"></span>
          </div>

          <label style="margin-top: 12px;">Neutros:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #64748b;" title="Cinza"></span>
            <span class="color-swatch" style="background: #78716c;" title="Bege"></span>
            <span class="color-swatch" style="background: #e2e8f0;" title="Claro"></span>
          </div>
        </div>
      </div>

      <!-- Efeitos dos Totems -->
      <div class="map-section-card">
        <h3><span>Efeitos</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Glow/Brilho</span> <input type="checkbox" checked></li>
            <li><span>Sombra Dinâmica</span> <input type="checkbox" checked></li>
            <li><span>Animação ao Ativo</span> <input type="checkbox" checked></li>
            <li><span>Mostrar Nível</span> <input type="checkbox" checked></li>
            <li><span>Indicador de HP</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="mapas-footer">
      <span><i class="fa-solid fa-circle-check"></i> Mapa Carregado</span>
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
    <!-- Música Atual -->
    <div class="current-music">
        <div class="cover-frame">
            <img src="https://i.redd.it/vr2tnfgqaeif1.jpeg" class="cover" alt="Capa da Música">
        </div>

        <h2 class="music-title">Nome da Música</h2>
        <p class="music-artist">Artista</p>

        <div class="controls">
            <button class="ctrl-btn" type="button" title="Anterior" aria-label="Anterior">
                ⏮
            </button>
            <button class="ctrl-btn play" type="button" title="Play/Pause" aria-label="Play/Pause">
                ▶
            </button>
            <button class="ctrl-btn" type="button" title="Próxima" aria-label="Próxima">
                ⏭
            </button>
        </div>

        <button class="import-btn" type="button">
            📤 Importar Música
        </button>
    </div>

    <!-- Lista de Músicas -->
    <div class="music-list">
        <h3 class="list-title">Biblioteca</h3>

        <ul>
            <li>
                <span>
                    <strong>Dragons Rising</strong>
                    <p>Arkanix</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Frozen Flames</strong>
                    <p>Luminor</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Golden Breath</strong>
                    <p>Mythrial</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Storm's Requiem</strong>
                    <p>Celestius</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Shadow Dance</strong>
                    <p>Nocturna</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>
        </ul>
    </div>
</div>

)
Totens.blade.php
(
<!-- Scripts do Sistema de Mapa -->
<script src="{{ asset('js/grid.js') }}"></script>
<script src="{{ asset('js/totens.js') }}"></script>

<!-- Carregar CSS do Mapa -->
<link rel="stylesheet" href="{{ asset('css/map-style.css') }}">

)
CardAvatar.blade.php
(
{{-- Popup de informações do Avatar --}}
<div class="player-info" id="playerInfo" role="dialog" aria-hidden="true" aria-labelledby="playerName">

    {{-- O HEADER AGORA É O HANDLER --}}
    <div class="info-header" id="dragHandle">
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
        <a href="{{ route('ficha') }}" class="perfil-btn" id="openFicha">👤 Ficha</a>

        @if(Route::has('logout'))
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
          @csrf
        </form>
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @else
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @endif
      </div>
    </div>
</div>

{{-- CSS mínimo --}}
<style>
    .player-info { display:none; }
    .player-info.active { display:block; }

    /* Indica que o header é arrastável */
    #dragHandle {
        cursor: grab;
        user-select: none;
    }

    #dragHandle:active {
        cursor: grabbing;
    }
</style>

{{-- JS --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const card = document.getElementById("playerInfo");
    const handle = document.getElementById("dragHandle");

    let isDragging = false;
    let offsetX = 0;
    let offsetY = 0;

    const startDrag = (e) => {
        isDragging = true;
        const rect = card.getBoundingClientRect();

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        offsetX = clientX - rect.left;
        offsetY = clientY - rect.top;
    };

    const duringDrag = (e) => {
        if (!isDragging) return;

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        let newX = clientX - offsetX;
        let newY = clientY - offsetY;

        const maxX = window.innerWidth - card.offsetWidth;
        const maxY = window.innerHeight - card.offsetHeight;

        card.style.left = Math.max(0, Math.min(newX, maxX)) + "px";
        card.style.top = Math.max(0, Math.min(newY, maxY)) + "px";
        card.style.position = "fixed";
        card.style.bottom = "auto";
    };

    const stopDrag = () => {
        isDragging = false;
    };

    handle.addEventListener("mousedown", startDrag);
    window.addEventListener("mousemove", duringDrag);
    window.addEventListener("mouseup", stopDrag);

    handle.addEventListener("touchstart", startDrag);
    window.addEventListener("touchmove", duringDrag, { passive: false });
    window.addEventListener("touchend", stopDrag);
});
</script>

)
Ficha.blade.php
(
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ficha — Grimório Arcano Premium</title>

  <!-- Tipografia refinada -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS principal -->
  <link rel="stylesheet" href="{{ asset('css/ficha.css') }}">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Assets (mantido) -->
  <script>
    window.__ASSETS = {
      slotLocked: "{{ asset('img/slot_locked.png') }}",
      slotAvailable: "{{ asset('img/slot_available.png') }}",
      spellsBase: "{{ asset('img/spells/') }}"
    };
  </script>

</head>

<body>

  <div class="scale-wrapper">
    <div class="scale-content">
      <div class="layout">

        <!-- LEFT PANEL -->
        <aside class="panel left">

          <div class="title">Identidade</div>

          <div class="avatar">
            <img src="{{ $personagem->avatar_url ?? 'https://i.pinimg.com/736x/2b/8e/26/2b8e26f11887ff53dc7e91c41924a411.jpg' }}" alt="Avatar" />
          </div>

          <div class="id-table">
            <div><strong>Nome</strong><span>{{ $personagem->nome ?? 'Ashlynn' }}</span></div>
            <div><strong>Raça</strong><span>{{ $personagem->raca ?? 'Elfa' }}</span></div>
            <div><strong>Classe</strong><span>{{ $personagem->classe ?? 'Feiticeira' }}</span></div>
            <div><strong>Nível</strong><span>{{ $personagem->nivel ?? '11' }}</span></div>
            <div><strong>XP</strong><span>{{ $personagem->xp ?? '12.068 / 15.000' }}</span></div>
            <div><strong>Tendência</strong><span>{{ $personagem->tendencia ?? 'Neutra Boa' }}</span></div>
            <div><strong>Antecedente</strong><span>{{ $personagem->antecedente ?? 'Sábia' }}</span></div>
          </div>

          <div class="title" style="margin-top:12px">Atributos</div>

          <div class="attr-grid">
            <div class="attr"><div class="lbl">FOR</div><div class="v">{{ $personagem->forca ?? '10' }}</div><div class="m">{{ $personagem->forca_mod ?? '+0' }}</div></div>
            <div class="attr"><div class="lbl">DES</div><div class="v">{{ $personagem->destreza ?? '14' }}</div><div class="m">{{ $personagem->destreza_mod ?? '+2' }}</div></div>
            <div class="attr"><div class="lbl">CON</div><div class="v">{{ $personagem->constituicao ?? '16' }}</div><div class="m">{{ $personagem->constituicao_mod ?? '+3' }}</div></div>
            <div class="attr"><div class="lbl">INT</div><div class="v">{{ $personagem->inteligencia ?? '12' }}</div><div class="m">{{ $personagem->inteligencia_mod ?? '+1' }}</div></div>
            <div class="attr"><div class="lbl">SAB</div><div class="v">{{ $personagem->sabedoria ?? '15' }}</div><div class="m">{{ $personagem->sabedoria_mod ?? '+2' }}</div></div>
            <div class="attr"><div class="lbl">CAR</div><div class="v">{{ $personagem->carisma ?? '18' }}</div><div class="m">{{ $personagem->carisma_mod ?? '+4' }}</div></div>
          </div>

        </aside>

        <!-- CENTER PANEL -->
        <main class="panel center">

          <!-- Abas -->
          <div class="tabs">
            <button class="tab active" data-tab="tab-combate">Combate</button>
            <button class="tab" data-tab="tab-pericias">Perícias</button>
            <button class="tab" data-tab="tab-magias">Magias</button>
            <button class="tab" data-tab="tab-inventario">Inventário</button>
          </div>

          <!-- ===================== COMBATE ===================== -->
          <section id="tab-combate" class="tab-panel">

            <div class="title">Gráfico de Atributos</div>
            <div class="chart-wrapper">
              <canvas id="radarChart"></canvas>
            </div>

            <div class="title" style="margin-top:10px">Combate</div>

            <div class="combat-grid">
              <div class="combat-box">CA<div class="big">{{ $personagem->ca ?? '16' }}</div></div>
              <div class="combat-box">Iniciativa<div class="big">{{ $personagem->iniciativa ?? '+2' }}</div></div>
              <div class="combat-box">Desloc.<div class="big">{{ $personagem->deslocamento ?? '9m' }}</div></div>
              <div class="combat-box">HP Atual<div class="big">{{ $personagem->hp_atual ?? '68' }}</div></div>
              <div class="combat-box">HP Máx.<div class="big">{{ $personagem->hp_maximo ?? '74' }}</div></div>
              <div class="combat-box">Dados Vida<div class="big">{{ $personagem->dados_vida ?? '11d6' }}</div></div>
              <div class="combat-box">PV Temp.<div class="big">{{ $personagem->pv_temporario ?? '8' }}</div></div>
              <div class="combat-box">Proficiência<div class="big">{{ $personagem->proficiencia ?? '+4' }}</div></div>
              <div class="combat-box">Percepção<div class="big">{{ $personagem->percepcao ?? '14' }}</div></div>
            </div>

          </section>

          <!-- ===================== PERÍCIAS ===================== -->
          <section id="tab-pericias" class="tab-panel" style="display:none">

            <div class="title">Perícias</div>

            <!-- GRID DE PERÍCIAS: cards claros, responsivos -->
            <div class="skills-grid" id="skills-grid">
              
              @forelse($pericias ?? [] as $pericia)
                <div class="skill-card {{ $pericia['proficiente'] ? 'proficient' : '' }}">
                  <div class="skill-left">
                    <div class="skill-name">{{ $pericia['nome'] }}</div>
                    <div class="skill-attr">({{ $pericia['atributo'] }})</div>
                  </div>
                  <div class="skill-right">{{ $pericia['valor'] }} {{ $pericia['proficiente'] ? '★' : '' }}</div>
                </div>
              @empty
                <!-- Perícias padrão se não houver dados -->
                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Acrobacia</div>
                    <div class="skill-attr">(DEX)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Arcanismo</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+5 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Atletismo</div>
                    <div class="skill-attr">(STR)</div>
                  </div>
                  <div class="skill-right">+0</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Enganação</div>
                    <div class="skill-attr">(CHA)</div>
                  </div>
                  <div class="skill-right">+7</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">História</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Investigação</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Medicina</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Natureza</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Percepção</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+4 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Persuasão</div>
                    <div class="skill-attr">(CHA)</div>
                  </div>
                  <div class="skill-right">+6</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Sobrevivência</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>
              @endforelse

            </div>

            <!-- ============================
                 ESPECIALIZAÇÕES (renderizadas via JS)
                 ============================ -->
            <div class="title" style="margin-top:18px;">Especializações</div>
            <div id="spec-grid" class="spec-grid">
              <!-- preenchido dinamicamente -->
            </div>

          </section>

          <!-- ===================== MAGIAS ===================== -->
          <section id="tab-magias" class="tab-panel" style="display:none">

            <div class="title">Espaços de Magia</div>
            <div class="spell-slots"></div>

            <div class="title" style="margin-top:12px;">Magias Conhecidas</div>
            <div class="spell-list"></div>

          </section>

          <!-- ================= POPUP ARCANO MINIMALISTA ================= -->

          <div class="spell-backdrop" id="spell-backdrop"></div>

          <div class="spell-popup" id="spell-popup" role="dialog" aria-hidden="true">

            <div class="popup-header" id="popup-drag">
              <span class="popup-title" id="detail-name">Título</span>
              <button class="popup-close" id="popup-close-btn">✕</button>
            </div>

            <div class="popup-body">

              <img id="detail-thumb" class="popup-thumb" src="" alt="Miniatura">

              <div class="popup-meta">
                <span id="detail-level"></span>
                <span id="detail-school"></span>
                <span id="detail-concentration"></span>
              </div>

              <div class="popup-info"><strong>Tempo de Conjuração:</strong> <span id="detail-cast"></span></div>
              <div class="popup-info"><strong>Alcance:</strong> <span id="detail-range"></span></div>
              <div class="popup-info"><strong>Duração:</strong> <span id="detail-duration"></span></div>
              <div class="popup-info"><strong>Componentes:</strong> <span id="detail-components"></span></div>

              <div class="popup-info">
                <strong>Descrição:</strong>
                <p id="detail-description"></p>
              </div>

            </div>
          </div>

            <!-- ===================== INVENTÁRIO ===================== -->
            <section id="tab-inventario" class="tab-panel" style="display:none">

              <div class="panel-title">INVENTORY</div>

              <!-- ============================================================
                 SEÇÃO DE EQUIPADOS
              ============================================================ -->
              <div class="equipped-section">
                  <h3 class="section-title">EQUIPPED</h3>

                  <div class="equipped-grid">

                    @forelse($equipados ?? [] as $item)
                      <div class="item-card equipped-item"
                        data-name="{{ $item['nome'] }}"
                        data-type="{{ $item['tipo'] }}"
                        data-attack="{{ $item['ataque'] ?? '' }}"
                        data-magic="{{ $item['magia'] ?? '0' }}"
                        data-effect-name="{{ $item['efeito_nome'] ?? '' }}"
                        data-effect-desc="{{ $item['efeito_desc'] ?? '' }}"
                        data-weight="{{ $item['peso'] ?? '' }}"
                        data-equipped="true"
                        data-str="{{ $item['str'] ?? '' }}"
                        data-level="{{ $item['level'] ?? '' }}"
                      >
                        <span class="marker equipped">E</span>
                        <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                      </div>
                    @empty
                      <!-- Itens padrão se não houver dados -->
                      <!-- ESPADA -->
                      <div class="item-card equipped-item"
                        data-name="Espada Longa"
                        data-type="Weapon"
                        data-attack="+4"
                        data-magic="0"
                        data-effect-name="Golpe Estendido"
                        data-effect-desc="Aumenta o alcance de ataque em 5 pés"
                        data-weight="3 lbs"
                        data-equipped="true"
                        data-str="12"
                        data-level="2"
                      >
                        <span class="marker equipped">E</span>
                        <img src="https://i.pinimg.com/736x/d6/51/ed/d651ed3dd879a6161a93e5d50bcfb287.jpg" alt="Espada Longa">
                      </div>

                      <!-- CORDA -->
                      <div class="item-card equipped-item"
                        data-name="Corda de Explorador"
                        data-type="Tool"
                        data-effect-name="Escalada Segura"
                        data-effect-desc="30 metros de corda reforçada para escalada e amarração"
                        data-weight="10 lbs"
                        data-equipped="true"
                      >
                        <span class="marker equipped">E</span>
                        <img src="https://i.pinimg.com/736x/18/82/81/188281d0a1dbeb9a4e216036f60b2764.jpg" alt="Corda">
                      </div>

                      <div class="slot-empty">EMPTY</div>
                      <div class="slot-empty">EMPTY</div>
                    @endforelse

                  </div>
                </div>

                <!-- ============================================================
                   SEÇÃO INVENTORY ITEMS
                ============================================================ -->
                <div class="inventory-section">
                  <h3 class="section-title">INVENTORY ITEMS</h3>

                  <div class="grid">

                    @forelse($inventario ?? [] as $item)
                      <div class="item-card"
                        data-name="{{ $item['nome'] }}"
                        data-type="{{ $item['tipo'] }}"
                        data-magic="{{ $item['magia'] ?? '' }}"
                        data-effect-name="{{ $item['efeito_nome'] ?? '' }}"
                        data-effect-desc="{{ $item['efeito_desc'] ?? '' }}"
                        data-weight="{{ $item['peso'] ?? '' }}"
                        data-str="{{ $item['str'] ?? '' }}"
                        data-dex="{{ $item['dex'] ?? '' }}"
                        data-level="{{ $item['level'] ?? '' }}"
                        data-desc="{{ $item['descricao'] ?? '' }}"
                      >
                        @if($item['quantidade'] > 1)
                          <span class="qty">x{{ $item['quantidade'] }}</span>
                        @endif
                        <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                      </div>
                    @empty
                      <!-- Itens padrão se não houver dados -->
                      <!-- POÇÃO COM CONSUMO -->
                      <div class="item-card"
                        data-name="Poção de Cura"
                        data-type="Consumable"
                        data-effect-name="Regeneração Rápida"
                        data-effect-desc="Restaura 2d4+2 pontos de vida imediatamente"
                        data-weight="0.5 lbs"
                        data-str="0"
                        data-level="1"
                        data-desc="Uma poção vermelha que brilha levemente"
                      >
                        <span class="qty">x9</span>
                        <img src="https://i.pinimg.com/736x/f3/43/d1/f343d1da6dcceb483aba6c848a2a7c71.jpg" alt="Poção de Cura">
                      </div>

                      <!-- ESFERA -->
                      <div class="item-card"
                        data-name="Esfera Arcana"
                        data-type="Artifact"
                        data-magic="+2"
                        data-effect-name="Amplificação Mágica"
                        data-effect-desc="Aumenta o dano de feitiços em 25% e reduz custo de mana em 10%"
                        data-weight="1.2 lbs"
                        data-dex="10"
                        data-level="3"
                        data-desc="Uma esfera translúcida com energia arcana pulsante"
                      >
                        <span class="qty">x2</span>
                        <img src="https://i.pinimg.com/736x/55/ef/ab/55efabf078ac39fdb8bdc4b2395cefa3.jpg" alt="Esfera Arcana">
                      </div>

                      <!-- LIVRO -->
                      <div class="item-card"
                        data-name="Livro Antigo"
                        data-type="Tome"
                        data-magic="+1"
                        data-effect-name="Sabedoria Antiga"
                        data-effect-desc="Concede +1 em testes de Conhecimento Arcano"
                        data-weight="1 lb"
                        data-desc="Um livro envelhecido com páginas frágeis repletas de runas arcanas"
                      >
                        <span class="qty">x6</span>
                        <img src="https://i.pinimg.com/736x/ea/08/1c/ea081cf2e0f2c8a2b3678b4a26e15f04.jpg" alt="Livro Antigo">
                      </div>

                      <!-- MACHADO -->
                      <div class="item-card"
                        data-name="Machado de Batalha"
                        data-type="Weapon"
                        data-attack="+3"
                        data-effect-name="Golpe Desarmante"
                        data-effect-desc="Causa dano adicional a inimigos não-humanoides"
                        data-weight="6 lbs"
                        data-str="14"
                        data-level="3"
                        data-desc="Um machado de aço pesado com lâmina afiada e manchada de antigas batalhas"
                      >
                        <img src="https://i.pinimg.com/736x/8b/1b/28/8b1b28f25771375d8ec9b9ac3778eb0c.jpg" alt="Machado de Batalha">
                      </div>

                      <!-- ANEL -->
                      <div class="item-card"
                        data-name="Anel Rúnico"
                        data-type="Accessory"
                        data-magic="+1"
                        data-effect="Proteção Arcana"
                        data-weight="0.1 lb"
                        data-dex="8"
                      >
                        <span class="qty">x3</span>
                        <img src="https://i.pinimg.com/736x/fb/e9/44/fbe9444e04fdd59f2008f5f0782fc2f9.jpg" alt="Anel Rúnico">
                      </div>

                      <!-- ADAGA -->
                      <div class="item-card"
                        data-name="Adaga Fina"
                        data-type="Weapon"
                        data-attack="+4"
                        data-effect="Golpe Furtivo"
                        data-weight="1 lb"
                        data-dex="12"
                      >
                        <img src="https://i.pinimg.com/1200x/83/95/6f/83956f9cf3e0362e5b8d11a6cb4d463e.jpg" alt="Adaga Fina">
                      </div>
                    @endforelse

                  </div>
                </div>

                <div class="footer-info">
                  <span class="filter">ALL</span>
                  <span class="filter">WEAPONS</span>
                  <span class="weight">{{ $peso_total ?? '25.7' }} / 100 LBS</span>
                </div>

              <!-- ============================================================
                 PAINEL DE DETALHES PREMIUM (template - será clonado para o painel direito)
              ============================================================ -->
              <template id="inventory-details-template">
                <div class="details-panel">
                  
                  <!-- Item Image com Aura -->
                  <div class="item-showcase">
                    <div class="showcase-aura"></div>
                    <img id="item-image" src="https://i.pinimg.com/736x/f3/43/d1/f343d1da6dcceb483aba6c848a2a7c71.jpg" alt="item">
                  </div>

                  <!-- Conteúdo com Scroll -->
                  <div class="details-content">
                    
                    <!-- Título e Tipo -->
                    <div class="item-header">
                      <h2 id="item-name">Selecione um item</h2>
                      <div class="item-type" id="item-type">—</div>
                    </div>

                    <!-- Descrição Principal -->
                    <div class="section">
                      <div class="section-title">Descrição</div>
                      <p class="item-desc" id="item-desc">Clique em um item para ver seus detalhes...</p>
                    </div>

                    <!-- Stats Básicos -->
                    <div class="section">
                      <div class="section-title">Propriedades</div>
                      <div class="properties-grid" id="item-stats">
                        <div class="property">
                          <span class="prop-label">Tipo</span>
                          <span class="prop-value">—</span>
                        </div>
                        <div class="property">
                          <span class="prop-label">Peso</span>
                          <span class="prop-value">—</span>
                        </div>
                      </div>
                    </div>

                    <!-- Efeito Especial -->
                    <div class="section" id="effect-section" style="display:none;">
                      <div class="section-title">Efeito Especial</div>
                      <div class="effect-box">
                        <p class="effect-name" id="effect-name">—</p>
                        <p class="effect-desc" id="effect-desc">—</p>
                      </div>
                    </div>

                    <!-- Pré-requisitos -->
                    <div class="section" id="req-section" style="display:none;">
                      <div class="section-title">Pré-Requisitos</div>
                      <div class="requirements" id="item-reqs">
                        <div class="req-item">STR: —</div>
                        <div class="req-item">DEX: —</div>
                        <div class="req-item">Nível: —</div>
                      </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="action-buttons">
                      <button id="equip-btn" disabled>Equipar</button>
                      <button id="consume-btn" disabled>Consumir Item</button>
                    </div>

                  </div>

                </div>
              </template>

            </section>

        </main>

        <!-- RIGHT PANEL -->
        <aside class="panel right">

          <div class="title">Traços & Características</div>
          <textarea placeholder="Traços raciais, habilidades de classe, feats...">{{ $personagem->tracos ?? '' }}</textarea>

          <div class="title" style="margin-top:10px">Anotações</div>
          <textarea placeholder="Personalidade, Ideais, Vínculos, Fraquezas...">{{ $personagem->anotacoes ?? '' }}</textarea>

          <div class="title" style="margin-top:10px">Recursos</div>
          <div class="box">🎇 Pontos de Feitiçaria: <strong>{{ $personagem->pontos_feiticaria ?? '6' }}</strong></div>
          <div class="box">🔥 Metamagia: {{ $personagem->metamagia ?? 'Potencializar / Distorcer' }}</div>

        </aside>

      </div>
    </div>
  </div>

  <!-- JS externo principal (mantido) -->
  <script src="{{ asset('js/ficha.js') }}"></script>

  <!--
    Script pequeno e independente para as Especializações:
    - Sem JSON externo
    - Lê os cards de perícia já presentes no HTML
    - Renderiza "Desbloqueado" ou "Requer: ..." em spec-grid
    - Executa após o pagina.js para garantir que o restante já tenha inicializado
  -->
  <script>
    (function () {
      // util: extrai +X de um texto como "+5 ★" ou "+2"
      function getSkillValue(text) {
        const match = String(text).match(/(-?\d+)/);
        return match ? parseInt(match[1], 10) : 0;
      }

      // Lê cards de perícia do DOM e monta um mapa { "acrobacia": 2, ... }
      function readSkillsFromDOM() {
        const map = {};
        const container = document.querySelector("#tab-pericias .skills-grid");
        if (!container) return map;

        const cards = container.querySelectorAll(".skill-card");
        cards.forEach(card => {
          const nameEl = card.querySelector(".skill-name");
          const valEl = card.querySelector(".skill-right");
          if (!nameEl || !valEl) return;

          const key = nameEl.textContent.trim().toLowerCase();
          const val = getSkillValue(valEl.textContent);
          map[key] = val;
        });

        return map;
      }

      // Lista fixa de especializações e seus requisitos (sem JSON externo)
      // Cada entrada tem: nome, icone, req (array de nomes exatos como aparecem nos .skill-name) e min (valor mínimo da soma)
      const SPEC_LIST = [
        { name: "Negociador", icon: "🎭", req: ["enganação", "persuasão"], min: 10 },
        { name: "Investigador", icon: "🕵️‍♂️", req: ["investigação", "percepção"], min: 10 },
        { name: "Erudito Arcano", icon: "📚", req: ["arcanismo", "história"], min: 10 },
        { name: "Rastreador", icon: "🐾", req: ["sobrevivência", "natureza"], min: 10 },
        // exemplo adicional: maior requisito
        { name: "Mago Pesquisador", icon: "🔮", req: ["arcanismo", "investigação"], min: 12 }
      ];

      // Renderiza os cards de especialização
      function renderSpecializations() {
        const target = document.getElementById("spec-grid");
        if (!target) return;

        const skills = readSkillsFromDOM();
        target.innerHTML = ""; // limpa

        SPEC_LIST.forEach(spec => {
          let total = 0;
          const missing = [];

          spec.req.forEach(r => {
            const val = skills[r.toLowerCase()] || 0;
            total += val;
            if (!(r.toLowerCase() in skills)) missing.push(r);
          });

          const unlocked = total >= spec.min;

          const card = document.createElement("div");
          card.className = "spec-card " + (unlocked ? "unlocked" : "locked");
          card.innerHTML = `
            <div class="spec-icon">${spec.icon}</div>
            <div class="spec-content">
              <div class="spec-name">${spec.name}</div>
              <div class="spec-req">${unlocked ? "Desbloqueado" : `Requer: ${spec.req.join(" + ")} ≥ ${spec.min}`}</div>
            </div>
          `;

          target.appendChild(card);
        });
      }

      // Observador: se os valores das perícias mudarem dinamicamente, re-renderiza
      function attachMutationWatch() {
        const container = document.querySelector("#tab-pericias .skills-grid");
        if (!container) return;

        const obs = new MutationObserver(() => {
          renderSpecializations();
        });

        obs.observe(container, { childList: true, subtree: true, characterData: true });
      }

      // Inicialização segura após DOMContentLoaded e após pagina.js carregar
      document.addEventListener("DOMContentLoaded", () => {
        // delay leve para garantir scripts externos inicializados
        setTimeout(() => {
          renderSpecializations();
          attachMutationWatch();
        }, 60);
      });

      // Exponha função útil para debug/uso manual: window.updateSpecs()
      window.updateSpecs = renderSpecializations;
    })();
  </script>

</body>
</html>
)
Iniciativa.blade.php
(
<aside class="initiative-panel">

<!-- 🔙 Botão de Voltar -->
<div class="initiative-header">
    <button class="back-btn" title="Voltar">
        <x-iconpark-back-o class="w-6 h-6 text-purple-400" />
    </button>
</div>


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
    <div class="character-card active">0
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

  {{-- Importar Card Avatar com Popup de informações --}}
  @include('includes.CardAvatar')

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
<div class="map-container">
  <div class="map-area" id="map-area">
    <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Mapa" class="map-image">
  </div>
</div>

)
app.blade.php
(
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Simulador de RPG')</title>

    <!-- Evita FOUC: marca documento como carregando até o loader aplicar overrides -->
    <style>html[data-loading="true"] body{visibility:hidden}</style>
    <script>document.documentElement.setAttribute('data-loading','true');</script>

    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Ícones Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-K5mE7hVhQJhH4VdS5GfRkC3nVnYkNsn3QG0KtwlZcH+TwTQ6z+9E9UZUQ/Xo5JgZViG02fRURMnDdqPRXbL9Yg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    <!-- CSS Principal -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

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

@push('scripts')
    <script src="{{ asset('js/css-loader.js') }}"></script>
@endpush

)
