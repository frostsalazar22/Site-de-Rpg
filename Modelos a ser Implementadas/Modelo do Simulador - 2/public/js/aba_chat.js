// =======================================================
// 💬 CHAT — Módulo de interação da aba de Chat
// =======================================================

// =======================================================
// 📄 FICHAS ATIVAS NO SISTEMA (mock — depois vem do mapa/VTT)
// =======================================================
window.fichasAtivas = [
    {
        id: 'rias-gremory',
        nome: 'Rias Gremory',
        tipo: 'Demônio — Nobre',
        nivel: 15,
        elemento: 'Trevas',
        imagem: 'https://i1.sndcdn.com/artworks-XyTWJGhBuUiyZ8pf-9M2Pgw-t500x500.jpg',
        lore: 'Herdeira do Clã Gremory, portadora do poder da destruição absoluta.'
    },
    {
        id: 'kurumi-tokisaki',
        nome: 'Kurumi Tokisaki',
        tipo: 'Espírito — Tempo',
        nivel: 18,
        elemento: 'Tempo',
        imagem: 'https://i.pinimg.com/736x/cf/8a/61/cf8a61e3acfd3811892b36d5bf193cc7.jpg',
        lore: 'Um espírito que manipula o tempo através de balas amaldiçoadas.'
    }
];


document.addEventListener('DOMContentLoaded', () => {

    // ===============================
    // 📌 ELEMENTOS BASE
    // ===============================
    const chatInput    = document.getElementById('chatInput');
    const sendBtn      = document.getElementById('sendBtn');
    const chatMessages = document.querySelector('.chat-messages');
    const chatTab      = document.getElementById('aba-chat');

    const btnDice  = document.querySelector('.icons button:nth-child(1)');
    const btnFicha = document.querySelector('.icons button:nth-child(2)');
    const btnImage = document.querySelector('.icons button:nth-child(3)');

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

        appendPlayerMessage(`<div class="text">${text}</div>`);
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

        if (!window.fichasAtivas || window.fichasAtivas.length === 0) {
            fichaSelector.innerHTML = `
                <div style="color:#94a3b8;font-size:.85rem;">
                    Nenhuma ficha ativa
                </div>
            `;
            return;
        }

        window.fichasAtivas.forEach(ficha => {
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
                <span style="color:#e5e7eb;font-size:.9rem;">
                    ${ficha.nome}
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
    }

function enviarFichaNoChat(ficha) {
    appendPlayerMessage(`
        <div class="text">
            <a class="chat-card" href="/ficha/${ficha.id}" target="_blank">

                <div class="chat-card__top">
                    <div class="level">Nv ${ficha.nivel}</div>
                    <div class="element">${ficha.elemento}</div>
                </div>

                <div class="chat-card__header">
                    <h1 class="name">${ficha.nome}</h1>
                    <span class="type">${ficha.tipo}</span>
                </div>

                <figure class="chat-card__art">
                    <img src="${ficha.imagem}">
                </figure>

                <p class="lore">${ficha.lore}</p>

                <div class="shine"></div>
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
