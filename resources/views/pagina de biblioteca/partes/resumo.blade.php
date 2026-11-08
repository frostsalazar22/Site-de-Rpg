<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/' . (data_get(session('user'), 'dark_mode', false) ? 'painel_resumo_escuro.css' : 'painel_resumo_claro.css')) }}">


<aside class="painel-resumo">

    <!-- RESUMO -->
    <section class="resumo-section">
        <h2 class="resumo-title">📊 Resumo</h2>

        <div class="resumo-grid">
            @php
                $counts = $resumoData['counts'] ?? [];
            @endphp

            <div class="resumo-card blue">
                <div class="resumo-card-copy">
                    <span class="value stat-value" data-key="personagens">{{ $counts['personagens'] ?? 0 }}</span>
                    <span class="label">Personagens</span>
                </div>
                <img class="resumo-entity-icon" src="{{ asset('imagens/personagens.png') }}" alt="" aria-hidden="true">
            </div>

            <div class="resumo-card green">
                <div class="resumo-card-copy">
                    <span class="value stat-value" data-key="equipamentos">{{ $counts['equipamentos'] ?? 0 }}</span>
                    <span class="label">Equipamentos</span>
                </div>
                <img class="resumo-entity-icon" src="{{ asset('imagens/equipamentos.png') }}" alt="" aria-hidden="true">
            </div>

            <div class="resumo-card purple">
                <div class="resumo-card-copy">
                    <span class="value stat-value" data-key="magias">{{ $counts['magias'] ?? 0 }}</span>
                    <span class="label">Magias</span>
                </div>
                <img class="resumo-entity-icon" src="{{ asset('imagens/magias.png') }}" alt="" aria-hidden="true">
            </div>

            <div class="resumo-card red">
                <div class="resumo-card-copy">
                    <span class="value stat-value" data-key="criaturas">{{ $counts['criaturas'] ?? 0 }}</span>
                    <span class="label">Criaturas</span>
                </div>
                <img class="resumo-entity-icon" src="{{ asset('imagens/criaturas.png') }}" alt="" aria-hidden="true">
            </div>

            <div class="resumo-card red">
                <div class="resumo-card-copy">
                    <span class="value stat-value" data-key="habilidades">{{ $counts['habilidades'] ?? 0 }}</span>
                    <span class="label">Habilidades</span>
                </div>
                <img class="resumo-entity-icon" src="{{ asset('imagens/habilidades.png') }}" alt="" aria-hidden="true">
            </div>

            <div class="resumo-card red">
                <div class="resumo-card-copy">
                    <span class="value stat-value" data-key="cenarios">{{ $counts['cenarios'] ?? 0 }}</span>
                    <span class="label">Cenários</span>
                </div>
                <img class="resumo-entity-icon" src="{{ asset('imagens/cenarios.png') }}" alt="" aria-hidden="true">
            </div>

        </div>

        <div class="mini-cards">
            @php
                $activities = $resumoData['activities'] ?? collect();
                $lastEdited = $activities->firstWhere('action', 'editado');
                $lastCreated = $activities->firstWhere('action', 'criado');
            @endphp

            <div class="mini-card">
                <span class="mini-title">Última edição</span>
                <strong>{{ $lastEdited['name'] ?? '—' }}</strong>
            </div>

            <div class="mini-card">
                <span class="mini-title">Último criado</span>
                <strong>{{ $lastCreated['name'] ?? '—' }}</strong>
            </div>
        </div>
    </section>

    <!-- ALERTAS -->
    <section class="resumo-section">
        <h2 class="resumo-title alert">⚠️ Atenção</h2>
        <div class="alert-list">
            @foreach(($resumoData['alerts'] ?? []) as $alert)
                <div class="alert-card {{ $alert['type'] ?? '' }}">
                    {{ $alert['title'] }}
                    <span class="badge">{{ $alert['count'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ATIVIDADE -->
    <section class="resumo-section">
        <h2 class="resumo-title">🕒 Atividade</h2>

        <ul class="activity-list">
            @foreach(($resumoData['activities'] ?? []) as $a)
                <li>
                    <strong>{{ $a['name'] }}</strong> {{ $a['action'] }}
                    <span>{{ \Illuminate\Support\Carbon::parse($a['time'])->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    <!-- RODAPÉ -->
    <section class="footer-stats">
        <div class="footer-card">
            <span class="big green-text stat-value" data-key="completion">{{ $resumoData['completion'] ?? 0 }}%</span>
            <span class="small">Completo</span>
        </div>

        <div class="footer-card">
            <span class="big blue-text stat-value" data-key="total_items">{{ $resumoData['total_items'] ?? 0 }}</span>
            <span class="small">Total Itens</span>
        </div>
    </section>

</aside>
<script src="{{ asset('js/pagina de biblioteca/painel_resumo.js') }}"></script>
