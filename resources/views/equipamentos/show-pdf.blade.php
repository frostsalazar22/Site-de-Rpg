<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Ficha do Equipamento - {{ $equipamento->nome }}</title>
  <link rel="stylesheet" href="{{ public_path('css/ficha-equipamento-pdf.css') }}">
</head>

<body>
  <h1 class="ficha-titulo">{{ $equipamento->nome }}</h1>
  <div class="page-wrapper">
    <table width="100%" cellspacing="0" cellpadding="5">
      <tr>
        {{-- COLUNA ESQUERDA --}}
        <td style="width: 49%; vertical-align: top;">
          <div class="ficha-section">
            <h2>Informações Básicas</h2>
            <p><strong>Categoria:</strong> {{ $equipamento->categoria ?? '-' }}</p>
            <p><strong>Tipo de Uso:</strong> {{ $equipamento->tipo_uso ?? '-' }}</p>
            <p><strong>Classe Necessária:</strong> {{ $equipamento->classe_necessaria ?? '-' }}</p>
            <p><strong>Requisitos:</strong> {!! nl2br(e($equipamento->requisitos)) ?? '-' !!}</p>
            <p><strong>Raridade:</strong> {{ $equipamento->raridade ?? '-' }}</p>
            <p><strong>Restrição de Uso:</strong> {!! nl2br(e($equipamento->restricao_uso)) ?? '-' !!}</p>
            <p><strong>Evoluções:</strong> {!! nl2br(e($equipamento->evolucoes)) ?? '-' !!}</p>
            <p><strong>Peso:</strong> {{ $equipamento->peso ?? '-' }}</p>
            <p><strong>Local de Origem:</strong> {{ $equipamento->local_origem ?? '-' }}</p>
          </div>

          <div class="ficha-section">
            <h2>História e Conexões</h2>
            <p><strong>História:</strong> {!! nl2br(e($equipamento->historia)) ?? '-' !!}</p>
            <p><strong>Curiosidades:</strong> {!! nl2br(e($equipamento->curiosidades)) ?? '-' !!}</p>
            <p><strong>Conexões:</strong> {!! nl2br(e($equipamento->conexoes)) ?? '-' !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Detalhes Finais</h2>
            <p><strong>Preço:</strong> {{ $equipamento->preco ?? '-' }}</p>
          </div>
        </td>

        {{-- COLUNA DIREITA --}}
        <td style="width: 49%; vertical-align: top;">
          @if($equipamento->imagem)
          <div class="imagem-equipamento" style="text-align: center; margin-bottom: 10px;">
            <img src="{{ public_path('storage/' . $equipamento->imagem) }}" alt="Imagem do equipamento" style="max-width: 100%; max-height: 220px;">
          </div>
          @endif

          <div class="ficha-section">
            <h2>Bônus e Habilidades</h2>
            <p><strong>Bônus:</strong> {!! nl2br(e($equipamento->bonus)) ?? '-' !!}</p>
            <p><strong>Habilidades Passivas:</strong> {!! nl2br(e($equipamento->habilidades_passivas)) ?? '-' !!}</p>
            <p><strong>Habilidades Ativas:</strong> {!! nl2br(e($equipamento->habilidades_ativas)) ?? '-' !!}</p>
            <p><strong>Durabilidade:</strong> {{ $equipamento->durabilidade ?? '-' }}</p>
            <p><strong>Afinidade Elemental:</strong> {{ $equipamento->afinidade_elemental ?? '-' }}</p>
            <p><strong>Encantamentos:</strong> {!! nl2br(e($equipamento->encantamentos)) ?? '-' !!}</p>
          </div>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>
