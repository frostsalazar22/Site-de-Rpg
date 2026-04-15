<div class="painel-Interacoes interaction-panel">
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Interação.css') }}">
    
    {{-- Importa as abas superiores --}}
    @include('pagina de simulador.painel de interacao.abas._abas')

    {{-- Conteúdos das abas --}}
    <div class="tab-content" id="aba-chat">
        @include('pagina de simulador.painel de interacao.abas._chat')
    </div>

    <div class="tab-content" id="aba-fichas" style="display:none;">
        @include('pagina de simulador.painel de interacao.abas._fichas')
    </div>

    <div class="tab-content" id="aba-musicas" style="display:none;">
        @include('pagina de simulador.painel de interacao.abas._musicas')
    </div>

    <div class="tab-content" id="aba-mapas" style="display:none;">
        @include('pagina de simulador.painel de interacao.abas._mapas')
    </div>

    <div class="tab-content" id="aba-config" style="display:none;">
        @include('pagina de simulador.painel de interacao.abas._config')
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20interacao/interacoes.js') }}"></script>

<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20interacao/aba_chat.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20interacao/aba_fichas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20interacao/aba_musicas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20interacao/aba_mapas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20interacao/aba_config.js') }}"></script>