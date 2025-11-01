<!-- ===================================================== -->
<!-- 📜 ABA DE FICHAS DE PERSONAGENS — Frost RPG System    -->
<!-- ===================================================== -->
<div class="tab-content fichas-aba" id="aba-fichas">

    <!-- ========================= -->
    <!-- 🧭 CABEÇALHO              -->
    <!-- ========================= -->
    <div class="fichas-header">
        <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
        <button class="btn-nova-ficha">
            <i class="fa-solid fa-plus"></i> Nova Ficha
        </button>
    </div>

    <!-- ========================= -->
    <!-- 🎯 FILTROS DE FICHAS       -->
    <!-- ========================= -->
    <div class="fichas-filtros">
        <button class="filtro active" data-filter="em-uso">
            <i class="fa-solid fa-swords"></i> Em Uso
        </button>
        <button class="filtro" data-filter="usuario">
            <i class="fa-solid fa-users"></i> Usuário
        </button>
        <button class="filtro" data-filter="manual">
            <i class="fa-solid fa-scroll"></i> Manual
        </button>
    </div>

    <!-- ========================= -->
    <!-- 🧾 LISTA DE FICHAS         -->
    <!-- ========================= -->
    <div class="lista-fichas">

        <!-- Ficha 1 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Thorin Forjaferro">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Thorin Forjaferro</div>
                <div class="ficha-desc">Guerreiro • Nível 5</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver">
                    <i class="fa-solid fa-eye"></i> Ver
                </button>
                <button class="btn-edit">
                    <i class="fa-solid fa-pen"></i>
                </button>
            </div>
        </div>

        <!-- Ficha 2 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Lyralei Luaverde">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Lyralei Luaverde</div>
                <div class="ficha-desc">Mago • Nível 4</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>

        <!-- Ficha 3 -->
        <div class="card-ficha em-uso" data-type="em-uso">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Pip Dedosligeiros">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Pip Dedosligeiros</div>
                <div class="ficha-desc">Ladino • Nível 4</div>
            </div>

            <div class="ficha-status em-uso">
                <i class="fa-solid fa-bolt"></i> Em Uso
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>

        <!-- Ficha 4 -->
        <div class="card-ficha manual" data-type="manual">
            <div class="ficha-avatar">
                <img src="https://via.placeholder.com/50" alt="Orc Guerreiro">
            </div>

            <div class="ficha-info">
                <div class="ficha-nome">Orc Guerreiro</div>
                <div class="ficha-desc">Monstro • ND 1/2</div>
            </div>

            <div class="ficha-status manual">
                <i class="fa-solid fa-scroll"></i> Manual
            </div>

            <div class="ficha-acoes">
                <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
                <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
            </div>
        </div>
    </div>

    <!-- ========================= -->
    <!-- 📊 RODAPÉ DE RESUMO        -->
    <!-- ========================= -->
    <div class="fichas-footer">
        <span class="jogadores">3 Jogadores</span> •
        <span class="monstros">2 Monstros</span> •
        <span class="total">5 Fichas no Total</span>
    </div>

</div>
