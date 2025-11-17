document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.interaction-panel .tabs .tab');
    const chatWindow = document.querySelector('.chat-window');

    // Inicial: ativa a primeira aba (chat)
    let activeTab = tabs[0];
    activeTab.classList.add('active');
    showTab(activeTab);

    // Função para mostrar aba
    function showTab(tab) {
        const tabIndex = Array.from(tabs).indexOf(tab);
        const contentPanels = chatWindow.parentElement.querySelectorAll('.tab-content');

        // Oculta todas
        contentPanels.forEach(panel => panel.style.display = 'none');

        // Exibe apenas o painel correspondente
        if(contentPanels[tabIndex]) {
            contentPanels[tabIndex].style.display = 'block';
        }
    }

    // Click nas abas
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            if(tab === activeTab) return;

            activeTab.classList.remove('active');
            tab.classList.add('active');
            activeTab = tab;

            showTab(tab);
        });
    });
});
