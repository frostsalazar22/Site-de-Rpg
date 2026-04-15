
document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('mapSelectorOverlay');
    const panel = document.getElementById('subpainelMapas');
    const closeBtn = document.querySelector('[data-action="close-map-selector"]');
    const tabButtons = Array.from(document.querySelectorAll('[data-tab-target]'));
    const mapTabSections = Array.from(document.querySelectorAll('.map-tab-section'));
    const cards = Array.from(document.querySelectorAll('.subpainel-mapas .card'));
    const applyBtn = document.getElementById('applyBtn');
    const applyArea = document.querySelector('.subpainel-mapas .apply-area');

    if (!overlay || !panel || !applyBtn || !applyArea) return;

    let selectedCard = null;

    function setOpen(open) {
        overlay.hidden = !open;
        if (open) {
            panel.removeAttribute('aria-busy');
        }
    }

    function clearSelection() {
        selectedCard = null;
        cards.forEach((card) => card.classList.remove('selected'));
        applyArea.style.display = 'none';
    }

    function showTab(tabId) {
        mapTabSections.forEach((tab) => {
            tab.classList.toggle('active', tab.id === tabId);
        });

        tabButtons.forEach((button) => {
            button.classList.toggle('active-btn', button.dataset.tabTarget === tabId);
        });

        clearSelection();
    }

    cards.forEach((card) => {
        card.addEventListener('click', () => {
            if (!card.dataset.mapSrc) {
                return;
            }

            cards.forEach((item) => item.classList.remove('selected'));
            card.classList.add('selected');
            selectedCard = card;
            applyArea.style.display = 'flex';
        });
    });

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            showTab(button.dataset.tabTarget);
        });
    });

    applyBtn.addEventListener('click', () => {
        if (!selectedCard) return;

        const mapName = selectedCard.dataset.name || 'Mapa';
        const mapSrc = selectedCard.dataset.mapSrc;
        const mapOrigin = selectedCard.dataset.origin || 'biblioteca';

        if (!mapSrc) return;

        panel.setAttribute('aria-busy', 'true');

        window.dispatchEvent(new CustomEvent('map:apply-selected', {
            detail: {
                name: mapName,
                src: mapSrc,
                origin: mapOrigin
            }
        }));

        setOpen(false);
    });

    closeBtn?.addEventListener('click', () => setOpen(false));

    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.hidden) {
            setOpen(false);
        }
    });

    window.openMapSelectorPanel = function (defaultTab = 'biblioteca') {
        if (!mapTabSections.some((tab) => tab.id === defaultTab)) {
            defaultTab = 'biblioteca';
        }
        showTab(defaultTab);
        setOpen(true);
    };

    window.closeMapSelectorPanel = function () {
        setOpen(false);
    };

    applyArea.style.display = 'none';
    setOpen(false);
});