<link rel="stylesheet" href="{{ asset('css/formulario/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_bestiario_escuro.css' : 'painel_bestiario_claro.css')) }}"> 
<link rel="stylesheet" href="{{ asset('css/formulario/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_bestiario_extras_escuro.css' : 'painel_bestiario_extras_claro.css')) }}">

<!-- 
<link rel="stylesheet" href="{{ asset('css/formulario/painel_bestiario_claro.css') }}"> 
<link rel="stylesheet" href="{{ asset('css/formulario/painel_bestiario_extras_claro.css') }}">


<link rel="stylesheet" href="{{ asset('css/formulario/painel_bestiario_escuro.css') }}">
<link rel="stylesheet" href="{{ asset('css/formulario/painel_bestiario_extras_escuro.css') }}">

-->




{{-- ================= SIDEBAR DIREITA ================= --}}
<aside class="panel sidebar-direita">

    {{-- HEADER --}}
    <div class="bestiario-header">
        <div class="bestiario-title">
            <h3 class="section-title">📜 Bestiário</h3>

            {{-- BOTÃO CONFIG --}}
            <button
                type="button"
                class="btn-config"
                id="toggleConfig"
                title="Configurar visualização"
            >
                ⚙️
            </button>
        </div>

        <span class="text-muted">Biblioteca de Criaturas</span>
    </div>

    {{-- ESTATÍSTICAS --}}
    <div class="bestiario-stats panel">
        <p><strong>Total:</strong> {{ $totalCriaturas ?? 0 }}</p>
        <p><strong>CR Máx:</strong> {{ $crMax ?? '-' }}</p>
    </div>

    {{-- FILTROS --}}
    <form method="GET" class="bestiario-filtros panel">
        <h4 class="section-title">🔍 Filtros</h4>

        <div class="form-group">
            <input
                type="text"
                name="search"
                placeholder="Buscar por nome"
                value="{{ request('search') }}"
            >
        </div>

        <div class="form-group">
            <select name="tipo">
                <option value="">Tipo</option>
                @foreach ($tipos ?? [] as $tipo)
                    <option value="{{ $tipo }}" @selected(request('tipo') == $tipo)>
                        {{ $tipo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <select name="classe_desafio">
                <option value="">Classe de Desafio</option>
                @foreach ($crs ?? [] as $cr)
                    <option value="{{ $cr }}" @selected(request('classe_desafio') == $cr)>
                        CR {{ $cr }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary" type="submit">
            Aplicar
        </button>

        <p class="card-desc">
            {{ $criaturasExibidas ?? 0 }} / {{ $totalCriaturas ?? 0 }} criaturas
        </p>
    </form>

</aside>

{{-- ================= OVERLAY + MODAL CONFIG ================= --}}
<div class="config-overlay hidden" id="configOverlay">

    <div class="config-modal panel" id="configModal">

        {{-- HEADER MODAL --}}
        <div class="config-modal-header">
            <div class="config-modal-left">
                <h4 class="section-title">⚙️ Visualização da Lista</h4>
                <button
                    type="button"
                    class="btn-uncheck"
                    id="uncheckAll"
                    title="Desmarcar todos"
                >
                    Desmarcar todos
                </button>
            </div>

            <div class="config-modal-right">
                <button
                    type="button"
                    class="config-close"
                    id="closeConfig"
                    title="Fechar"
                >
                    ✖
                </button>
            </div>
        </div>

        <div class="config-panel">
            @php
                $tipoAtual = $tipo ?? request('tipo') ?? 'criatura';
                $modelClass = 'App\\Models\\' . \Illuminate\Support\Str::studly($tipoAtual);
                $fillable = [];
                if (class_exists($modelClass)) {
                    $instance = new $modelClass;
                    if (method_exists($instance, 'getFillable')) {
                        $fillable = $instance->getFillable();
                    }
                }
                $exclude = ['imagem_tipo', 'imagem_valor', 'tipo_imagem', 'imagem'];
                $fillable = array_values(array_filter($fillable, fn($f) => !in_array($f, $exclude)));
            @endphp

            @if(!empty($fillable))
                <div class="config-filters-container">
                    <div class="filters-header">
                        <h5 class="config-filters-title">⚙️ Seleção de Campos</h5>
                        <span class="filter-count">(5/5)</span>
                    </div>
                    <div class="config-filters-list">
                        @foreach($fillable as $col)
                            @php
                                $label = ucwords(str_replace('_', ' ', $col));
                                $id = 'col_' . $tipoAtual . '_' . $col;
                            @endphp
                            <label class="config-filter-item">
                                <span class="filter-label">{{ $label }}</span>
                                <input type="checkbox" id="{{ $id }}" class="toggle-coluna" data-coluna="{{ $col }}" checked>
                                <span class="custom-check"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    const openBtn   = document.getElementById("toggleConfig");
    const overlay   = document.getElementById("configOverlay");
    const modal     = document.getElementById("configModal");
    const panel     = document.querySelector('.config-panel');
    const closeBtn  = document.getElementById("closeConfig");
    const checkboxes = document.querySelectorAll(".toggle-coluna");
    const uncheckBtn = document.getElementById('uncheckAll');

    const MAX_FILTROS = 5;

    /* Sincronizar coluna - mostra/esconde todas as células com data-coluna */
    function syncColumnVisibility(coluna, isVisible) {
        document
            .querySelectorAll(`[data-coluna="${coluna}"]`)
            .forEach(el => {
                el.style.display = isVisible ? "" : "none";
            });
        localStorage.setItem(`coluna_${coluna}`, isVisible ? "true" : "false");
    }

    // Desmarcar todas - remove todas as seleções e oculta colunas
    if (uncheckBtn) {
        uncheckBtn.addEventListener('click', () => {
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    cb.checked = false;
                    const coluna = cb.dataset.coluna;
                    syncColumnVisibility(coluna, false);
                }
                localStorage.setItem(`coluna_${cb.dataset.coluna}`, "false");
            });
            updateFilterCount();
            showNotification('Todas as seleções foram removidas.');
        });
    }

    openBtn.addEventListener("click", () => {
        overlay.classList.add("active");
        if (panel) panel.classList.add('active');
    });

    closeBtn.addEventListener("click", closeModal);
    overlay.addEventListener("click", (e) => {
        if (!modal.contains(e.target)) closeModal();
    });

    function closeModal() {
        overlay.classList.remove("active");
        if (panel) panel.classList.remove('active');
    }

    // Inicializar estado das colunas a partir do localStorage
    checkboxes.forEach(cb => {
        const coluna = cb.dataset.coluna;
        const savedState = localStorage.getItem(`coluna_${coluna}`);
        if (savedState !== null) {
            cb.checked = savedState === "true";
        }
        syncColumnVisibility(coluna, cb.checked);
    });

    // Eventos de mudança
    checkboxes.forEach(cb => {
        cb.addEventListener("change", () => {
            const coluna = cb.dataset.coluna;
            const ativos = document.querySelectorAll(".toggle-coluna:checked").length;

            if (cb.checked && ativos > MAX_FILTROS) {
                cb.checked = false;
                showNotification(`Máximo de ${MAX_FILTROS} filtros ativos. Desmarque um para adicionar outro.`);
                return;
            }

            syncColumnVisibility(coluna, cb.checked);
            updateFilterCount();
        });
    });

    function updateFilterCount() {
        const ativos = document.querySelectorAll(".toggle-coluna:checked").length;
        const contador = document.querySelector('.filter-count');
        if (contador) {
            contador.textContent = `(${ativos}/${MAX_FILTROS})`;
            contador.style.color = ativos === MAX_FILTROS ? '#6366f1' : '#a5b4fc';
        }
    }

    function showNotification(msg) {
        const toast = document.createElement('div');
        toast.textContent = msg;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #4f46e5;
            color: #fff;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            z-index: 2000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
            animation: slideIn 0.3s ease;
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    updateFilterCount();
});

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
`;
document.head.appendChild(style);

// Estilos adicionais para o cabeçalho do modal e botão 'Desmarcar todos'
const headerStyle = document.createElement('style');
headerStyle.textContent = `
    .config-modal-header { display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .config-modal-left { display:flex; align-items:center; gap:12px; }
    .config-modal-right { margin-left:auto; }
    .btn-uncheck { background: transparent; border: 1px solid rgba(255,255,255,0.06); color: #cbd5e1; padding:6px 10px; border-radius:8px; cursor:pointer; font-size:13px; }
    .btn-uncheck:hover { background: rgba(255,255,255,0.02); border-color: rgba(99,102,241,0.2); color: #e6e9ff; }
    .config-close { background: transparent; border: none; font-size:18px; cursor:pointer; color: #cbd5e1; }
`;
document.head.appendChild(headerStyle);
</script>
