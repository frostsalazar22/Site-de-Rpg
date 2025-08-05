<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha da Habilidade - {{ $habilidade->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-habilidade-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $habilidade->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                {{-- COLUNA ESQUERDA --}}
                <td style="width: 49%; vertical-align: top;">
                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Tipo:</strong> {{ $habilidade->tipo ?? '-' }}</p>
                        <p><strong>Classe Usuário:</strong> {{ $habilidade->classe_usuario ?? '-' }}</p>
                        <p><strong>Nível Necessário:</strong> {{ $habilidade->nivel_necessario ?? '-' }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Efeitos</h2>
                        <p><strong>Descrição:</strong> {!! nl2br(e($habilidade->descricao)) ?? '-' !!}</p>
                        <p><strong>Dano ou Benefício:</strong> {{ $habilidade->dano_beneficio ?? '-' }}</p>
                        <p><strong>Área de Ação:</strong> {{ $habilidade->area_acao ?? '-' }}</p>
                        <p><strong>Duração:</strong> {{ $habilidade->duracao ?? '-' }}</p>
                    </div>
                </td>

                {{-- COLUNA DIREITA --}}
                <td style="width: 49%; vertical-align: top;">
                    @if($habilidade->imagem)
                    <div class="imagem-habilidade" style="text-align: center; margin-bottom: 10px;">
                        <img src="{{ public_path('storage/' . $habilidade->imagem) }}" alt="Imagem da habilidade" style="max-width: 100%; max-height: 220px;">
                    </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Detalhes Avançados</h2>
                        <p><strong>Condições de Ativação:</strong> {!! nl2br(e($habilidade->condicoes_ativacao)) ?? '-' !!}</p>
                        <p><strong>Interações:</strong> {!! nl2br(e($habilidade->interacoes)) ?? '-' !!}</p>
                        <p><strong>Aprimoramentos:</strong> {!! nl2br(e($habilidade->aprimoramentos)) ?? '-' !!}</p>
                        <p><strong>Restrições:</strong> {!! nl2br(e($habilidade->restricoes)) ?? '-' !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Riscos e Consequências</h2>
                        <p><strong>Custo Adicional:</strong> {{ $habilidade->custo_adicional ?? '-' }}</p>
                        <p><strong>Falha:</strong> {!! nl2br(e($habilidade->falha)) ?? '-' !!}</p>
                        <p><strong>Contraindicações:</strong> {!! nl2br(e($habilidade->contraindicacoes)) ?? '-' !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
