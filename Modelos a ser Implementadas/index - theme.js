// Controla a expansão/contração do conteúdo customizado
document.addEventListener('DOMContentLoaded', function() {
    const themeItem = document.querySelector('.theme-item');
    const customContent = document.querySelector('.custom-content');
    const colorInputs = document.querySelectorAll('.color-input');
    const rangeInputs = document.querySelectorAll('.range-input');

    // Alterna entre expandido e colapsado ao clicar no item
    if (themeItem) {
        themeItem.addEventListener('click', function(e) {
            // Evita que botões internos disparem o evento
            if (e.target.closest('button')) return;
            
            themeItem.classList.toggle('active');
            customContent.classList.toggle('show');
        });
    }

    // Atualiza o valor exibido dos range inputs
    rangeInputs.forEach(input => {
        input.addEventListener('input', function() {
            const valueDisplay = this.parentElement.querySelector('.value-display');
            if (valueDisplay) {
                valueDisplay.textContent = this.value;
            }
        });
    });

    // Atualiza o valor hex exibido dos color inputs
    colorInputs.forEach(input => {
        input.addEventListener('change', function() {
            const hexDisplay = this.parentElement.querySelector('.color-hex');
            if (hexDisplay) {
                hexDisplay.textContent = this.value.toUpperCase();
            }
        });
    });

    // Botão "Fill with presets"
    const fillPresetsBtn = document.querySelector('.btn-text');
    if (fillPresetsBtn) {
        fillPresetsBtn.addEventListener('click', function() {
            // Aqui você pode adicionar lógica para preencher com valores padrão
            console.log('Preenchendo com presets...');
        });
    }

    // Botões de ação
    const cancelBtn = document.querySelector('.btn-secondary');
    const saveBtn = document.querySelector('.btn-primary');

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            console.log('Cancelado');
        });
    }

    if (saveBtn) {
        saveBtn.addEventListener('click', function() {
            console.log('Salvo');
        });
    }

    // Preset themes - adicionar clique
    const presetItems = document.querySelectorAll('.preset-item');
    presetItems.forEach(item => {
        item.addEventListener('click', function() {
            presetItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Toggle scheme buttons
    const toggleBtns = document.querySelectorAll('.toggle-btn');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            toggleBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
