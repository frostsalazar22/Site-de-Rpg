<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha da Magia - {{ $magia->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-magia-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $magia->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                {{-- COLUNA ESQUERDA --}}
                <td style="width: 49%; vertical-align: top;">

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Escola:</strong> {{ $magia->escola }}</p>
                        <p><strong>Nível:</strong> {{ $magia->nivel }}</p>
                        <p><strong>Classe Usuário:</strong> {{ $magia->classe_usuario }}</p>
                        <p><strong>Verbal:</strong> {{ $magia->verbais ? 'Sim' : 'Não' }}</p>
                        <p><strong>Somático:</strong> {{ $magia->somaticos ? 'Sim' : 'Não' }}</p>
                        <p><strong>Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</p>
                        <p><strong>Materiais:</strong><br> {!! nl2br(e($magia->materiais ?: 'Nenhum')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Detalhes da Magia</h2>
                        <p><strong>Área de Efeito:</strong> {{ $magia->area_efeito ?: 'Não informado' }}</p>
                        <p><strong>Duração:</strong> {{ $magia->duracao ?: 'Não informado' }}</p>
                        <p><strong>Descrição:</strong><br> {!! nl2br(e($magia->descricao)) !!}</p>
                        <p><strong>Dano ou Benefício:</strong> {{ $magia->dano_beneficio ?: 'Não informado' }}</p>
                        <p><strong>Alvo:</strong> {{ $magia->alvo ?: 'Não informado' }}</p>
                    </div>
                </td>

                {{-- COLUNA DIREITA --}}
                <td style="width: 49%; vertical-align: top;">
                    @if($magia->imagem)
                    <div class="imagem-magia" style="text-align: center; margin-bottom: 10px;">
                        <img src="{{ public_path('storage/' . $magia->imagem) }}" alt="Imagem da magia" style="max-width: 100%; max-height: 220px;">
                    </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Características Especiais</h2>
                        <p><strong>Resistência:</strong><br> {!! nl2br(e($magia->resistencia ?: 'Nenhuma')) !!}</p>
                        <p><strong>Interrupções:</strong> {{ $magia->interrupcoes ?: 'Nenhuma' }}</p>
                        <p><strong>Aprimoramento:</strong><br> {!! nl2br(e($magia->aprimoramento ?: 'Nenhum')) !!}</p>
                        <p><strong>Custo de Conjuração:</strong> {{ $magia->custo_conjuracao ?: 'Nenhum' }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Falhas e Contraindicações</h2>
                        <p><strong>Falhas Críticas:</strong><br> {!! nl2br(e($magia->falhas_criticas ?: 'Nenhuma')) !!}</p>
                        <p><strong>Contraindicações:</strong><br> {!! nl2br(e($magia->contraindicacoes ?: 'Nenhuma')) !!}</p>
                        <p><strong>Variações Regionais:</strong><br> {!! nl2br(e($magia->variacoes_regionais ?: 'Nenhuma')) !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
