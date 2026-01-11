<div class="interaction-panel">
    {{-- Importa as abas superiores --}}
    @include('includes.Interacoes._abas')

    {{-- Conteúdos das abas --}}
    <div class="tab-content" id="aba-chat">
        @include('includes.Interacoes._chat')
    </div>

    <div class="tab-content" id="aba-fichas" style="display:none;">
        @include('includes.Interacoes._fichas')
    </div>

    <div class="tab-content" id="aba-musicas" style="display:none;">
        @include('includes.Interacoes._musicas')
    </div>

    <div class="tab-content" id="aba-mapas" style="display:none;">
        @include('includes.Interacoes._mapas')
    </div>

    <div class="tab-content" id="aba-config" style="display:none;">
        @include('includes.Interacoes._config')
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('js/interacoes.js') }}"></script>

<script src="{{ asset('js/modules/aba_chat.js') }}"></script>
<script src="{{ asset('js/modules/aba_fichas.js') }}"></script>
<script src="{{ asset('js/modules/aba_musicas.js') }}"></script>
<script src="{{ asset('js/modules/aba_mapas.js') }}"></script>
<script src="{{ asset('js/modules/aba_config.js') }}"></script>