document.addEventListener('DOMContentLoaded', () => {

    const toggle = document.getElementById('timelineToggle');
    const panel  = document.getElementById('timelinePanel');
    const close  = document.getElementById('timelineClose');
    const list   = document.getElementById('timelineContent');

    if (!toggle || !panel || !list) return;

    // ===============================
    // ➕ ABRIR/FECHAR PAINEL
    // ===============================
    toggle.addEventListener('click', (e) => {
        e.stopPropagation();          // impede que clique seja capturado pelo mapa
        panel.classList.toggle('open');
    });

    // botão de fechar pode não existir em todos os contextos — proteger
    if (close) {
        close.addEventListener('click', (e) => {
            e.stopPropagation();
            panel.classList.remove('open');
        });
    }

    // fechar painel ao clicar fora
    document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && !toggle.contains(e.target)) {
            panel.classList.remove('open');
        }
    });

    // ===============================
    // ➕ FUNÇÃO PARA ADICIONAR EVENTO
    // ===============================
    window.addTimelineEvent = function ({
        tipo = 'attack',
        texto = ''
    }) {
        const div = document.createElement('div');
        div.className = `timeline-event ${tipo}`;
        div.innerHTML = `
            <div class="time">${getTime()}</div>
            <div class="text">${texto}</div>
        `;
        list.prepend(div);
    };

    function getTime() {
        return new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // ===============================
    // ➕ 5 AÇÕES INICIAIS TEMPORÁRIAS
    // ===============================
    // usar `window.addTimelineEvent` ao invés de referência livre (evita ReferenceError em módulos)
    window.addTimelineEvent({ tipo: 'move',  texto: 'Frost avançou rapidamente usando Investida.' });
    window.addTimelineEvent({ tipo: 'magic', texto: 'O Dragão usou Bola de Fogo em King Dremoon, mas ele resistiu a metade do dano.' });
    window.addTimelineEvent({ tipo: 'miss',  texto: 'Sofia atacou, mas acabou errando o golpe.' });
    window.addTimelineEvent({ tipo: 'attack', texto: 'King Dremoon desferiu uma espada flamejante contra o Goblin.' });
    window.addTimelineEvent({ tipo: 'move',  texto: 'O Goblin recuou rapidamente, tentando se esconder atrás das rochas.' });

});
