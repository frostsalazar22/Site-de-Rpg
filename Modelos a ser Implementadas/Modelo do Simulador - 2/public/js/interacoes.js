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
