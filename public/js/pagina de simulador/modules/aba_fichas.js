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

