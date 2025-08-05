<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Ficha do Cenário - {{ $cenario->nome }}</title>
  <link rel="stylesheet" href="{{ public_path('css/ficha-cenario-pdf.css') }}">
</head>
<body>
  <h1 class="ficha-titulo">{{ $cenario->nome }}</h1>

  <div class="page-wrapper">
    <table width="100%" cellspacing="0" cellpadding="5">
      <tr>
        {{-- COLUNA ESQUERDA --}}
        <td style="width: 49%; vertical-align: top;">
          <div class="ficha-section">
            <h2>Identificação</h2>
            <p><strong>Tipo:</strong> {{ $cenario->tipo ?? '-' }}</p>
            <p><strong>Ambientação:</strong> {{ $cenario->ambientacao ?? '-' }}</p>
            <p><strong>Período Temporal:</strong> {{ $cenario->periodo_temporal ?? '-' }}</p>
          </div>

          <div class="ficha-section">
            <h2>Geografia e Ambiente</h2>
            <p><strong>Descrição Física:</strong> {!! nl2br(e($cenario->descricao_fisica)) !!}</p>
            <p><strong>Clima:</strong> {{ $cenario->clima ?? '-' }}</p>
            <p><strong>Recursos Naturais:</strong> {!! nl2br(e($cenario->recursos_naturais)) !!}</p>
            <p><strong>Locais Importantes:</strong> {!! nl2br(e($cenario->locais_importantes)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>População e Cultura</h2>
            <p><strong>Raças/Espécies:</strong> {!! nl2br(e($cenario->racas_especies)) !!}</p>
            <p><strong>Sociedade:</strong> {!! nl2br(e($cenario->sociedade)) !!}</p>
            <p><strong>Crenças e Religião:</strong> {!! nl2br(e($cenario->crencas_religiao)) !!}</p>
            <p><strong>Línguas e Costumes:</strong> {!! nl2br(e($cenario->linguas_costumes)) !!}</p>
          </div>
        </td>

        {{-- COLUNA DIREITA --}}
        <td style="width: 49%; vertical-align: top;">
          @if($cenario->imagem)
          <div style="text-align: center; margin-bottom: 10px;">
            <img src="{{ public_path('storage/' . $cenario->imagem) }}" alt="Imagem do cenário" style="max-width: 100%; max-height: 240px;">
          </div>
          @endif

          <div class="ficha-section">
            <h2>História e Política</h2>
            <p><strong>Eventos Importantes:</strong> {!! nl2br(e($cenario->eventos_importantes)) !!}</p>
            <p><strong>Conflitos Atuais:</strong> {!! nl2br(e($cenario->conflitos_atuais)) !!}</p>
            <p><strong>Líderes e Personagens:</strong> {!! nl2br(e($cenario->lideres_personagens)) !!}</p>
            <p><strong>Alianças e Inimizades:</strong> {!! nl2br(e($cenario->aliancas_inimizades)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Magia e Tecnologia</h2>
            <p><strong>Nível Tecnológico:</strong> {{ $cenario->nivel_tecnologico ?? '-' }}</p>
            <p><strong>Presença de Magia:</strong> {{ $cenario->presenca_magia ?? '-' }}</p>
            <p><strong>Instituições Mágicas e Científicas:</strong> {!! nl2br(e($cenario->instituicoes_magicas_cientificas)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Ameaças e Desafios</h2>
            <p><strong>Inimigos Comuns:</strong> {!! nl2br(e($cenario->inimigos_comuns)) !!}</p>
            <p><strong>Perigos Naturais:</strong> {!! nl2br(e($cenario->perigos_naturais)) !!}</p>
            <p><strong>Conflitos Internos:</strong> {!! nl2br(e($cenario->conflitos_internos)) !!}</p>
            <p><strong>Mistérios e Segredos:</strong> {!! nl2br(e($cenario->misterios_segredos)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Exploração e Interação</h2>
            <p><strong>Locais de Aventuras:</strong> {!! nl2br(e($cenario->locais_aventuras)) !!}</p>
            <p><strong>NPCs Importantes:</strong> {!! nl2br(e($cenario->npcs_importantes)) !!}</p>
            <p><strong>Recursos para Jogadores:</strong> {!! nl2br(e($cenario->recursos_jogadores)) !!}</p>
            <p><strong>Recompensas e Tesouros:</strong> {!! nl2br(e($cenario->recompensas_tesouros)) !!}</p>
          </div>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
