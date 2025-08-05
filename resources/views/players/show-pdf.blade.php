<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha do Jogador - {{ $player->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-player-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $player->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                <!-- COLUNA ESQUERDA -->
                <td style="width: 49%; vertical-align: top;">
                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Raça:</strong> {{ $player->raca ?? '-' }}</p>
                        <p><strong>Classe:</strong> {{ $player->classe ?? '-' }}</p>
                        <p><strong>Alinhamento:</strong> {{ $player->alinhamento ?? '-' }}</p>
                        <p><strong>Idade:</strong> {{ $player->idade ?? '-' }}</p>
                        <p><strong>Gênero:</strong> {{ $player->genero ?? '-' }}</p>
                        <p><strong>Altura:</strong> {{ $player->altura ?? '-' }}</p>
                        <p><strong>Peso:</strong> {{ $player->peso ?? '-' }}</p>
                        <p><strong>Aparência:</strong><br> {!! nl2br(e($player->aparencia ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Atributos</h2>
                        <p><strong>Força:</strong> {{ $player->forca ?? '-' }}</p>
                        <p><strong>Destreza:</strong> {{ $player->destreza ?? '-' }}</p>
                        <p><strong>Constituição:</strong> {{ $player->constituicao ?? '-' }}</p>
                        <p><strong>Inteligência:</strong> {{ $player->inteligencia ?? '-' }}</p>
                        <p><strong>Sabedoria:</strong> {{ $player->sabedoria ?? '-' }}</p>
                        <p><strong>Carisma:</strong> {{ $player->carisma ?? '-' }}</p>
                        <p><strong>PV Máx:</strong> {{ $player->pontos_vida_max ?? '-' }}</p>
                        <p><strong>PV Atual:</strong> {{ $player->pontos_vida_atual ?? '-' }}</p>
                        <p><strong>CA:</strong> {{ $player->classe_armadura ?? '-' }}</p>
                        <p><strong>Iniciativa:</strong> {{ $player->iniciativa ?? '-' }}</p>
                        <p><strong>Velocidade:</strong> {{ $player->velocidade ?? '-' }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Inventário</h2>
                        <p><strong>Equipamentos:</strong><br> {!! nl2br(e($player->equipamentos_basicos ?? '-')) !!}</p>
                        <p><strong>Itens Utilizáveis:</strong><br> {!! nl2br(e($player->itens_utilizaveis ?? '-')) !!}</p>
                        <p><strong>Recursos:</strong><br> {!! nl2br(e($player->recursos ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Estatísticas de Combate</h2>
                        <p><strong>Ataques e Magias:</strong><br> {!! nl2br(e($player->ataques_magias ?? '-')) !!}</p>
                        <p><strong>Resistências:</strong><br> {!! nl2br(e($player->resistencias ?? '-')) !!}</p>
                        <p><strong>Fraquezas:</strong><br> {!! nl2br(e($player->fraquezas ?? '-')) !!}</p>
                        <p><strong>Testes de Resistência:</strong><br> {!! nl2br(e($player->testes_resistencia ?? '-')) !!}</p>
                    </div>
                </td>

                <!-- COLUNA DIREITA -->
                <td style="width: 49%; vertical-align: top;">
                    @if($player->imagem)
                        <div class="imagem-jogador" style="text-align: center; margin-bottom: 10px;">
                            <img src="{{ public_path('storage/' . $player->imagem) }}" alt="Imagem do jogador" style="max-width: 100%; max-height: 220px;">
                        </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Habilidades e Magias</h2>
                        <p><strong>Habilidades Passivas:</strong><br> {!! nl2br(e($player->habilidades_passivas ?? '-')) !!}</p>
                        <p><strong>Habilidades Ativas:</strong><br> {!! nl2br(e($player->habilidades_ativas ?? '-')) !!}</p>
                        <p><strong>Magias Conhecidas:</strong><br> {!! nl2br(e($player->magias_conhecidas ?? '-')) !!}</p>
                        <p><strong>Slots de Magia:</strong><br> {!! nl2br(e($player->slots_magia ?? '-')) !!}</p>
                        <p><strong>Magias Preparadas:</strong><br> {!! nl2br(e($player->magias_preparadas ?? '-')) !!}</p>
                        <p><strong>Talentos / Proficiências:</strong><br> {!! nl2br(e($player->talentos_proficiências ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Personalidade</h2>
                        <p><strong>Motivações:</strong><br> {!! nl2br(e($player->motivacoes ?? '-')) !!}</p>
                        <p><strong>Medos e Fraquezas:</strong><br> {!! nl2br(e($player->medos_fraquezas ?? '-')) !!}</p>
                        <p><strong>Traços de Personalidade:</strong><br> {!! nl2br(e($player->traços_personalidade ?? '-')) !!}</p>
                        <p><strong>Ideais:</strong><br> {!! nl2br(e($player->ideais ?? '-')) !!}</p>
                        <p><strong>Vínculos:</strong><br> {!! nl2br(e($player->vinculos ?? '-')) !!}</p>
                        <p><strong>Defeitos:</strong><br> {!! nl2br(e($player->defeitos ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">História</h2>
                        <p><strong>Background:</strong><br> {!! nl2br(e($player->background ?? '-')) !!}</p>
                        <p><strong>Eventos Marcantes:</strong><br> {!! nl2br(e($player->eventos_marcantes ?? '-')) !!}</p>
                        <p><strong>Conexões:</strong><br> {!! nl2br(e($player->conexoes ?? '-')) !!}</p>
                        <p><strong>Segredos:</strong><br> {!! nl2br(e($player->segredos ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Notas Finais</h2>
                        <p><strong>Frases de Efeito:</strong><br> {!! nl2br(e($player->frases_efeito ?? '-')) !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
