<!-- ===================================================== -->
<!-- 📜 ABA DE FICHAS DE PERSONAGENS — Frost RPG System    -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/painel%20de%20interacao/aba-ficha.css') }}">
<script src="{{ asset('js/pagina de formulario/Banco de dados Referencia.js') }}"></script>

<div class="tab-content fichas-aba" id="aba-fichas">

  <!-- ========================= -->
  <!-- 🧭 CABEÇALHO              -->
  <!-- ========================= -->
  <div class="fichas-header">
    <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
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
  <!-- 📝 DESCRIÇÃO DA ABA ATIVA   -->
  <!-- ========================= -->
  <div class="fichas-description active" id="fichas-description">
    <strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.
  </div>

  <!-- ========================= -->
  <!-- 🔍 BARRA DE BUSCA          -->
  <!-- ========================= -->
  <div class="fichas-search-bar">
    <input type="text" id="fichas-search" placeholder="Buscar por nome..." />
    <button class="fichas-clear-search" id="fichas-clear" style="display: none;">✕ Limpar</button>
  </div>


  <!-- ========================= -->
  <!-- 🧾 LISTA DE FICHAS         -->
  <!-- ========================= -->
  <div class="lista-fichas">
    @php
      $placeholderImage = 'https://via.placeholder.com/200?text=Sem+Imagem';
    @endphp

    <!-- ===== GRUPO: EM USO ===== -->
    <div class="fichas-group" id="fichas-group-em-uso" data-group="em-uso">
      <div class="fichas-group-header">
        ⚔️ Em uso
      </div>

      @forelse($totems ?? [] as $t)
        @php
          $imageSrc = $t['image'] ?? '';
          if (!$imageSrc) {
            $imageSrc = $placeholderImage;
          } elseif (!\Illuminate\Support\Str::startsWith($imageSrc, ['http://', 'https://'])) {
            $imageSrc = asset('images/' . $imageSrc);
          }
        @endphp
        <div class="card-ficha em-uso" data-type="em-uso" data-group="em-uso" data-name="{{ strtolower($t['name'] ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $t['name'] ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $t['name'] ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn remove" data-action="remove" title="Remover">
              <i class="fa-solid fa-trash"></i> RMV
            </button>
            <button class="ficha-btn view" data-action="view" title="Ver Detalhes">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
        <div class="fichas-empty">Nenhuma ficha em uso. Adicione pelo painel de fichas (Usuário/Manual) usando o botão ADD.</div>
      @endforelse
    </div>

    <!-- ===== GRUPO: USUARIO ===== -->
    <div class="fichas-group" id="fichas-group-usuario" data-group="usuario">
      <div class="fichas-group-header">
        👤 Usuario
      </div>

      @php
        $usuarioPersonagens = $personagens ?? collect();
        $usuarioCriaturas = $criaturas ?? collect();
        $usuarioEquipamentos = $equipamentos ?? collect();
        $usuarioMagias = $magias ?? collect();
        $usuarioHabilidades = $habilidades ?? collect();
        $usuarioCenarios = $cenarios ?? collect();
      @endphp

      @forelse($usuarioPersonagens as $personagem)
        @php
          $imageSrc = $personagem->imagem_valor
            ? ($personagem->imagem_tipo === 'arquivo' ? asset('storage/' . $personagem->imagem_valor) : $personagem->imagem_valor)
            : $placeholderImage;
        @endphp
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-entity-type="personagem" data-ficha-id="{{ $personagem->id }}" data-name="{{ strtolower($personagem->nome ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $personagem->nome ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $personagem->nome ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
              <i class="fa-solid fa-map"></i> ADD
            </button>
            <button class="ficha-btn view" data-action="view" title="Visualizar">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
      @endforelse

      @forelse($usuarioCriaturas as $criatura)
        @php
          $imageSrc = $criatura->imagem_valor
            ? ($criatura->imagem_tipo === 'arquivo' ? asset('storage/' . $criatura->imagem_valor) : $criatura->imagem_valor)
            : $placeholderImage;
        @endphp
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-entity-type="criatura" data-ficha-id="{{ $criatura->id }}" data-name="{{ strtolower($criatura->nome ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $criatura->nome ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $criatura->nome ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
              <i class="fa-solid fa-map"></i> ADD
            </button>
            <button class="ficha-btn view" data-action="view" title="Visualizar">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
      @endforelse

      @forelse($usuarioEquipamentos as $equipamento)
        @php
          $imageSrc = $equipamento->imagem_valor
            ? ($equipamento->imagem_tipo === 'arquivo' ? asset('storage/' . $equipamento->imagem_valor) : $equipamento->imagem_valor)
            : $placeholderImage;
        @endphp
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-entity-type="equipamento" data-ficha-id="{{ $equipamento->id }}" data-name="{{ strtolower($equipamento->nome ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $equipamento->nome ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $equipamento->nome ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
              <i class="fa-solid fa-map"></i> ADD
            </button>
            <button class="ficha-btn view" data-action="view" title="Visualizar">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
      @endforelse

      @forelse($usuarioMagias as $magia)
        @php
          $imageSrc = $magia->imagem_valor
            ? ($magia->imagem_tipo === 'arquivo' ? asset('storage/' . $magia->imagem_valor) : $magia->imagem_valor)
            : $placeholderImage;
        @endphp
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-entity-type="magia" data-ficha-id="{{ $magia->id }}" data-name="{{ strtolower($magia->nome ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $magia->nome ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $magia->nome ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
              <i class="fa-solid fa-map"></i> ADD
            </button>
            <button class="ficha-btn view" data-action="view" title="Visualizar">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
      @endforelse

      @forelse($usuarioHabilidades as $habilidade)
        @php
          $imageSrc = $habilidade->imagem_valor
            ? ($habilidade->imagem_tipo === 'arquivo' ? asset('storage/' . $habilidade->imagem_valor) : $habilidade->imagem_valor)
            : $placeholderImage;
        @endphp
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-entity-type="habilidade" data-ficha-id="{{ $habilidade->id }}" data-name="{{ strtolower($habilidade->nome ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $habilidade->nome ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $habilidade->nome ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
              <i class="fa-solid fa-map"></i> ADD
            </button>
            <button class="ficha-btn view" data-action="view" title="Visualizar">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
      @endforelse

      @forelse($usuarioCenarios as $cenario)
        @php
          $imageSrc = $cenario->imagem_valor
            ? ($cenario->imagem_tipo === 'arquivo' ? asset('storage/' . $cenario->imagem_valor) : $cenario->imagem_valor)
            : $placeholderImage;
        @endphp
        <div class="card-ficha usuario" data-type="usuario" data-group="usuario" data-entity-type="cenario" data-ficha-id="{{ $cenario->id }}" data-name="{{ strtolower($cenario->nome ?? '') }}">
          <div class="ficha-avatar">
            <img src="{{ $imageSrc }}" alt="{{ $cenario->nome ?? 'Ficha' }}">
          </div>

          <div class="ficha-info">
            <div class="ficha-nome">{{ $cenario->nome ?? 'Sem nome' }}</div>
          </div>

          <div class="ficha-acoes">
            <button class="ficha-btn add-map" data-action="add-map" title="Adicionar ao mapa">
              <i class="fa-solid fa-map"></i> ADD
            </button>
            <button class="ficha-btn view" data-action="view" title="Visualizar">
              <i class="fa-solid fa-eye"></i> VIEW
            </button>
          </div>
        </div>
      @empty
      @endforelse

      @if(($usuarioPersonagens->count() + $usuarioCriaturas->count() + $usuarioEquipamentos->count() + $usuarioMagias->count() + $usuarioHabilidades->count() + $usuarioCenarios->count()) === 0)
        <div class="fichas-empty">Nenhuma ficha do usuario.</div>
      @endif
    </div>

    <!-- ===== GRUPO: MANUAL ===== -->
    <div class="fichas-group" id="fichas-group-manual" data-group="manual">
      <div class="fichas-group-header">
        📖 Manual
      </div>

      <div id="fichas-manual-body"></div>
    </div>

  </div>
















  <!-- ========================= -->
  <!-- 📊 RODAPÉ DE RESUMO        -->
  <!-- ========================= -->
  <div class="fichas-footer">
    <span class="em-uso">0 Em uso</span> •
    <span class="usuario">0 Usuario</span> •
    <span class="manual">0 Manual</span> •
    <span class="total">0 Fichas no Total</span>
  </div>

</div>