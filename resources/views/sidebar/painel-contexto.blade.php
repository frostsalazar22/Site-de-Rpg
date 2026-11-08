<link rel="stylesheet" href="{{ asset('css/formulario/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_contexto_escuro.css' : 'painel_contexto_claro.css')) }}"> 

<!-- 
<link rel="stylesheet" href="{{ asset('css/formulario/painel_contexto_claro.css') }}"> 

<link rel="stylesheet" href="{{ asset('css/formulario/painel_contexto_escuro.css') }}">

-->






<aside class="panel panel-contexto">

    <div class="contexto-tabs">
        {{-- ABA: MANUAL (mostra apenas em CREATE, EDIT e LIST) --}}
        @if (request()->routeIs('biblioteca.create') || request()->routeIs('biblioteca.edit') || request()->routeIs('biblioteca.lista'))
            <button class="contexto-tab ativo" data-tab="manual" title="📖 Manual de Referência">
                📖 Manual
            </button>
        @endif

        {{-- ABA: AÇÕES (mostra em todas as páginas) --}}
        <button class="contexto-tab @if (!request()->routeIs('biblioteca.create') && !request()->routeIs('biblioteca.edit') && !request()->routeIs('biblioteca.lista')) ativo @endif" data-tab="acoes" title="⚙️ Ações do Registro">
            ⚙️ Ações
        </button>
    </div>

    <div class="contexto-conteudo">

        {{-- ABA: MANUAL --}}
        @if (request()->routeIs('biblioteca.create') || request()->routeIs('biblioteca.edit') || request()->routeIs('biblioteca.lista'))
            <div class="contexto-painel ativo" id="tab-manual">
                @include('sidebar.painel-reference')
            </div>
        @endif

        {{-- ABA: AÇÕES --}}
        <div class="contexto-painel @if (!request()->routeIs('biblioteca.create') && !request()->routeIs('biblioteca.edit') && !request()->routeIs('biblioteca.lista')) ativo @endif" id="tab-acoes">
            @include('sidebar.painel-acoes')
        </div>

    </div>

</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.contexto-tab');
        const panels = document.querySelectorAll('.contexto-painel');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');

                tabs.forEach(t => t.classList.remove('ativo'));
                panels.forEach(p => p.classList.remove('ativo'));

                tab.classList.add('ativo');
                document.getElementById('tab-' + target).classList.add('ativo');
            });
        });
    });
</script>

{{-- Carrega o banco de dados ANTES do painel de referência --}}
<script src="{{ asset('js/pagina de formulario/Banco de dados Referencia.js') }}"></script>
<script src="{{ asset('js/pagina de formulario/painel_reference.js') }}"></script>
