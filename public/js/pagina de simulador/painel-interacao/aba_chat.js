// =======================================================
// 💬 CHAT — Módulo de interação da aba de Chat
// =======================================================

document.addEventListener('DOMContentLoaded', () => {

    // ===============================
    // 📌 ELEMENTOS BASE
    // ===============================
    const chatTab      = document.getElementById('aba-chat');
    if (!chatTab) return;

    const chatDataHost = document.querySelector('.chat-window[data-chat-user-sheets]') || chatTab;

    const parseJsonAttribute = (raw, fallback) => {
        try {
            return raw ? JSON.parse(raw) : fallback;
        } catch {
            return fallback;
        }
    };

    const CHAT_SHEETS_USER = parseJsonAttribute(chatDataHost.dataset.chatUserSheets, []);
    const CHAT_IS_MASTER = chatDataHost.dataset.chatIsMaster === '1';

    const chatInput    = chatTab.querySelector('#chatInput');
    const sendBtn      = chatTab.querySelector('#sendBtn');
    const chatMessages = chatTab.querySelector('.chat-messages');

    const btnDice  = chatTab.querySelector('.icons button:nth-child(1)');
    const btnFicha = chatTab.querySelector('.icons button:nth-child(2)');
    const btnImage = chatTab.querySelector('.icons button:nth-child(3)');

    if (!chatInput || !sendBtn || !chatMessages || !chatTab) return;

    // ===============================
    // 📦 INPUT OCULTO PARA IMAGENS
    // ===============================
    const imageInput = document.createElement('input');
    imageInput.type = 'file';
    imageInput.accept = 'image/*';
    imageInput.hidden = true;
    document.body.appendChild(imageInput);

    // =======================================================
    // 🔄 SCROLL AUTOMÁTICO
    // =======================================================
    function scrollToBottom() {
        chatMessages.scrollTo({
            top: chatMessages.scrollHeight,
            behavior: 'smooth'
        });
    }

    // =======================================================
    // 🧩 FUNÇÃO BASE — MENSAGEM DO JOGADOR
    // =======================================================
    function appendPlayerMessage(innerHTML) {
        const message = document.createElement('div');
        message.className = 'message';
        message.innerHTML = `
            <div class="avatar" style="background:#3b82f6;">VC</div>
            <div class="bubble player">
                <div class="name">Você</div>
                ${innerHTML}
                <div class="time">${getTime()}</div>
            </div>
        `;
        chatMessages.appendChild(message);
        scrollToBottom();
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // =======================================================
    // ⏰ HORA FORMATADA
    // =======================================================
    function getTime() {
        return new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // =======================================================
    // ✉️ ENVIO DE TEXTO
    // =======================================================
    function sendMessage() {
        const text = chatInput.value.trim();
        if (!text) return;

        appendPlayerMessage(`<div class="text">${escapeHtml(text)}</div>`);
        chatInput.value = '';
        chatInput.focus();
    }

    // =======================================================
    // 🎲 ROLAGEM DE D20
    // =======================================================
    function rollDice() {
        const result = Math.floor(Math.random() * 20) + 1;

        const msg = document.createElement('div');
        msg.className = 'message dice-roll';
        msg.innerHTML = `
            <div class="bubble dice">
                <div class="name">🎲 Rolagem de Dados</div>
                <div class="text">Você rolou 1d20: <strong>${result}</strong></div>
                <div class="time">${getTime()}</div>
            </div>
        `;
        chatMessages.appendChild(msg);
        scrollToBottom();
    }

    // =======================================================
    // 🖼️ ENVIO DE IMAGEM
    // =======================================================
    function sendImage(file) {
        if (!file.type.startsWith('image/')) {
            alert('Arquivo inválido. Selecione uma imagem.');
            return;
        }
        if (file.size > 8 * 1024 * 1024) {
            alert('Imagem muito grande. Limite de 8MB.');
            return;
        }

        const reader = new FileReader();
        reader.onload = () => {
            appendPlayerMessage(`
                <div class="text">
                    <img src="${reader.result}" style="max-width:220px;border-radius:12px;">
                </div>
            `);
        };
        reader.readAsDataURL(file);
    }

    function getManualSheetsForMaster() {
        if (!CHAT_IS_MASTER) return [];

        const mapReferenceToSheets = (items, entityType) => {
            if (!Array.isArray(items)) return [];
            return items.map(item => ({
                id: `${entityType}-${item?.id ?? item?.nome ?? Date.now()}`,
                nome: item?.nome || 'Sem nome',
                tipo: entityType,
                nivel: Number(item?.nivel) || 1,
                elemento: item?.tipo || item?.raca || '—',
                imagem: item?.imagem_valor || 'https://via.placeholder.com/300x300?text=Ficha',
                lore: item?.aparencia || item?.descricao || 'Ficha do manual do sistema.',
                origin: 'manual'
            }));
        };

        return [
            ...mapReferenceToSheets(window.PERSONAGEM_DATABASE, 'personagem'),
            ...mapReferenceToSheets(window.CRIATURA_DATABASE, 'criatura'),
            ...mapReferenceToSheets(window.EQUIPAMENTO_DATABASE, 'equipamento'),
            ...mapReferenceToSheets(window.MAGIA_DATABASE, 'magia'),
            ...mapReferenceToSheets(window.HABILIDADE_DATABASE, 'habilidade'),
            ...mapReferenceToSheets(window.CENARIO_DATABASE, 'cenario')
        ];
    }

    function getSheetsFromGSM() {
        const GSM = window.GameStateManager;
        if (!GSM || typeof GSM.getAllEntities !== 'function') return [];

        const entities = GSM.getAllEntities();
        if (!Array.isArray(entities) || entities.length === 0) return [];

        return entities
            .filter(entity => entity && (entity.inUse || entity.inInitiative || entity.sourceId || entity.sourceType))
            .map(entity => ({
                id: entity.id,
                nome: entity.nome || entity.name || 'Entidade',
                tipo: entity.classe || entity.sourceType || entity.type || 'entidade',
                nivel: Number(entity.nivel) || 1,
                elemento: entity.raca || '—',
                imagem: entity.imageUrl || entity.image || 'https://via.placeholder.com/300x300?text=Ficha',
                lore: entity.descricao || 'Ficha ativa no simulador.',
                origin: 'gsm'
            }));
    }

    function getSheetsForChat() {
        const gsmSheets = getSheetsFromGSM();
        const userSheets = gsmSheets.length > 0
            ? gsmSheets
            : CHAT_SHEETS_USER.map(item => ({ ...item, origin: 'user' }));
        const manualSheets = getManualSheetsForMaster();
        return {
            userSheets,
            manualSheets
        };
    }

    // =======================================================
    // 📄 SELETOR VISUAL DE FICHAS ATIVAS
    // =======================================================
    const fichaSelector = document.createElement('div');
    fichaSelector.style.cssText = `
        position: absolute;
        bottom: 90px;
        left: 10px;
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 12px;
        padding: 8px;
        display: none;
        flex-direction: column;
        gap: 6px;
        z-index: 100;
        max-width: 320px;
        box-shadow: 0 0 20px rgba(0,0,0,.6);
    `;
    chatTab.appendChild(fichaSelector);

    function renderFichaSelector() {
        fichaSelector.innerHTML = '';

        const { userSheets, manualSheets } = getSheetsForChat();
        const hasAnySheet = userSheets.length > 0 || manualSheets.length > 0;

        if (!hasAnySheet) {
            fichaSelector.innerHTML = `
                <div style="color:#94a3b8;font-size:.85rem;">
                    Nenhuma ficha de usuário disponível.
                </div>
            `;
            return;
        }

        const addSectionTitle = (text) => {
            const title = document.createElement('div');
            title.style.cssText = 'color:#7dd3fc;font-size:.75rem;font-weight:700;letter-spacing:.4px;margin-top:4px;margin-bottom:2px;text-transform:uppercase;';
            title.textContent = text;
            fichaSelector.appendChild(title);
        };

        const appendSheetCards = (sheets) => {
            sheets.forEach(ficha => {
                const card = document.createElement('div');
                card.style.cssText = `
                    display:flex;
                    align-items:center;
                    gap:8px;
                    padding:6px;
                    border-radius:8px;
                    cursor:pointer;
                    transition:background .2s;
                `;

                card.innerHTML = `
                    <img src="${ficha.imagem}"
                         style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                    <span style="color:#e5e7eb;font-size:.9rem;display:flex;flex-direction:column;line-height:1.1;">
                        <strong style="font-weight:600;">${ficha.nome}</strong>
                        <small style="color:#94a3b8;">${ficha.tipo}</small>
                    </span>
                `;

                card.addEventListener('mouseenter', () => {
                    card.style.background = '#1e293b';
                });

                card.addEventListener('mouseleave', () => {
                    card.style.background = 'transparent';
                });

                card.addEventListener('click', () => {
                    enviarFichaNoChat(ficha);
                    fichaSelector.style.display = 'none';
                });

                fichaSelector.appendChild(card);
            });
        };

        if (userSheets.length > 0) {
            const title = userSheets[0]?.origin === 'gsm'
                ? 'Fichas Ativas (Simulador)'
                : 'Fichas do Usuário';
            addSectionTitle(title);
            appendSheetCards(userSheets);
        }

        if (CHAT_IS_MASTER && manualSheets.length > 0) {
            addSectionTitle('Manual (Mestre)');
            appendSheetCards(manualSheets);
        }
    }

function enviarFichaNoChat(ficha) {
    const safeName = escapeHtml(ficha.nome || 'Ficha');
    const safeType = escapeHtml(ficha.tipo || 'Entidade');
    const safeElement = escapeHtml(ficha.elemento || '—');
    const safeLore = escapeHtml(ficha.lore || 'Sem descrição.');
    const safeImage = escapeHtml(ficha.imagem || 'https://via.placeholder.com/300x300?text=Ficha');
    const safeNivel = Number(ficha.nivel) || 1;

    appendPlayerMessage(`
        <div class="text">
            <a class="chat-card" href="#" onclick="return false;">

                <div class="chat-card__top">
                    <div class="chat-card__level">Nv ${safeNivel}</div>
                    <div class="chat-card__element">${safeElement}</div>
                </div>

                <div class="chat-card__header">
                    <h1 class="chat-card__name">${safeName}</h1>
                    <span class="chat-card__type">${safeType}</span>
                </div>

                <figure class="chat-card__art">
                    <img src="${safeImage}" alt="${safeName}">
                </figure>

                <p class="chat-card__lore">${safeLore}</p>

                <div class="chat-card__shine"></div>
            </a>
        </div>
    `);
}


    // =======================================================
    // 🖱️ EVENTOS
    // =======================================================
    sendBtn.addEventListener('click', sendMessage);

    chatInput.addEventListener('keypress', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });

    btnDice?.addEventListener('click', rollDice);

    btnFicha?.addEventListener('click', () => {
        if (fichaSelector.style.display === 'none') {
            renderFichaSelector();
            fichaSelector.style.display = 'flex';
        } else {
            fichaSelector.style.display = 'none';
        }
    });

    btnImage?.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', e => {
        if (e.target.files.length > 0) {
            sendImage(e.target.files[0]);
            imageInput.value = '';
        }
    });

    const GSM = window.GameStateManager;
    if (GSM && typeof GSM.on === 'function') {
        const refreshOpenSelector = () => {
            if (fichaSelector.style.display === 'flex') {
                renderFichaSelector();
            }
        };

        GSM.on('entityAdded', refreshOpenSelector);
        GSM.on('entityUpdated', refreshOpenSelector);
        GSM.on('entityRemoved', refreshOpenSelector);
    }

    // =======================================================
    // 👀 OBSERVADOR DE ABA ATIVA
    // =======================================================
    const observer = new MutationObserver(() => {
        if (chatTab.classList.contains('active')) {
            scrollToBottom();
        }
    });
    observer.observe(chatTab, { attributes: true, attributeFilter: ['class'] });

    scrollToBottom();

    // =======================================================
    // ✅ LOG
    // =======================================================
    console.log(
        '%c[CHAT] aba_chat.js carregado — seletor visual de fichas ativo.',
        'color:#22c55e;font-weight:bold;'
    );
});
