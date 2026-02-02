<div class="painel-Interacoes interaction-panel">
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Interação.css') }}">
    
    {{-- Importa as abas superiores --}}
    @include('pagina de simulador.includes.Interacoes._abas')

    {{-- Conteúdos das abas --}}
    <div class="tab-content" id="aba-chat">
        @include('pagina de simulador.includes.Interacoes._chat')
    </div>

    <div class="tab-content" id="aba-fichas" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._fichas')
    </div>

    <div class="tab-content" id="aba-musicas" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._musicas')
    </div>

    <div class="tab-content" id="aba-mapas" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._mapas')
    </div>

    <div class="tab-content" id="aba-config" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._config')
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('js/pagina%20de%20simulador/interacoes.js') }}"></script>

<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_chat.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_fichas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_musicas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_mapas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_config.js') }}"></script>