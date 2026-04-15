@extends('layouts.simulador')

@section('body-class', 'rpg-container')

@section('content')

    {{-- Painel de iniciativa --}}
    @include('pagina de simulador.painel de iniciativa.index')

    {{-- MAPA (contém o include dos totens internamente) --}}
    @include('pagina de simulador.painel de mapa.index')

    {{-- Painel de interações / ações --}}
    @include('pagina de simulador.painel de interacao.index')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/layout_mestre_simulador.css') }}">
@endpush

@push('scripts')
    {{-- Game State Manager - deve ser carregado primeiro --}}
    <script src="{{ asset('js/pagina%20de%20simulador/game-state-manager.js') }}"></script>
    
    {{-- Iniciativa - carrega ANTES do mapa para estar pronto quando totens forem registrados --}}
    <script src="{{ asset('js/pagina%20de%20simulador/painel%20de%20iniciativa/iniciativa.js') }}"></script>
    
    {{-- Mapa - registra totens no GSM, que emite evento para iniciativa sincronizar --}}
    <script type="module" src="{{ asset('js/pagina%20de%20simulador/painel%20de%20mapa/mapa/mapa.js') }}"></script>

    {{-- System Tester - ferramenta de diagnóstico --}}
    <script src="{{ asset('js/pagina%20de%20simulador/system-tester.js') }}"></script>

    {{-- DEBUG: Verificar integração GameStateManager + SessionManager --}}
    <script>
        console.log('[DEBUG] 🎮 Verificando GameStateManager...');
        
        // Aguardar GameStateManager estar completamente inicializado
        setTimeout(() => {
            if (window.GameStateManager) {
                const GSM = window.GameStateManager;
                
                console.log('[DEBUG] ✅ GameStateManager carregado e inicializado');
                console.log('[DEBUG] 📊 Estado da sessão GSM:', {
                    sessionCode: GSM.getSessionCode(),
                    userRole: GSM.getUserRole(),
                    userName: GSM.getUserName(),
                    isMaster: GSM.isMaster(),
                    sessionData: GSM.getSessionData()
                });
                
                // Monitorar eventos
                GSM.on('entityAdded', (entity) => {
                    console.log('[DEBUG] ➕ Entidade adicionada:', entity.name, entity.id);
                });
                
                GSM.on('initiativeChanged', (order) => {
                    console.log('[DEBUG] 📋 Ordem de iniciativa alterada:', order);
                });
                
                GSM.on('activeEntityChanged', (entityId) => {
                    console.log('[DEBUG] 🎯 Entidade ativa alterada:', entityId);
                });
                
                // Monitor de SessionManager
                window.addEventListener('sessionManagerReady', (e) => {
                    console.log('[DEBUG] 🔗 SessionManager integrado com GSM');
                    console.log('[DEBUG] Session data comparison:', {
                        gsm: GSM.getSessionData(),
                        sessionManager: e.detail.getSessionData()
                    });
                });
                
                // Verificar se dados da sessão estão corretos
                if (!GSM.getSessionCode()) {
                    console.warn('[DEBUG] ⚠️ Código de sessão não encontrado no GSM');
                }
                if (!GSM.getUserRole()) {
                    console.warn('[DEBUG] ⚠️ Papel do usuário não encontrado no GSM');
                }
                
                // Executar teste automático após inicialização
                setTimeout(() => {
                    if (window.SystemTester) {
                        console.log('[DEBUG] 🧪 Executando teste automático...');
                        window.SystemTester.testFullSystem();
                    }
                }, 1000);
                
            } else {
                console.error('[DEBUG] ❌ GameStateManager não carregado!');
            }
        }, 500);
        
        // Instruções para o usuário
        setTimeout(() => {
            console.log('');
            console.log('🔧 [DEBUG] INSTRUÇÕES DE DEBUG:');
            console.log('  1. Para testar tudo: SystemTester.testFullSystem()');
            console.log('  2. Para corrigir automaticamente: SystemTester.autoFix()');
            console.log('  3. Para abrir aba sessão: TabFixer.openSession()');
            console.log('  4. Para ver estado do GSM: GameStateManager.getSessionData()');
            console.log('  5. Para ver estado do SM: SessionManager?.getSessionData()');
            console.log('');
        }, 2000);
        }, 500);
    </script>
@endpush