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
