@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $habilidade->nome }}</h1>

        @if($habilidade->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $habilidade->imagem) }}" alt="{{ $habilidade->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Identificação</h2>
            <p><strong>Tipo:</strong> {{ $habilidade->tipo ?? '-' }}</p>
            <p><strong>Classe Usuário:</strong> {{ $habilidade->classe_usuario ?? '-' }}</p>
            <p><strong>Nível Necessário:</strong> {{ $habilidade->nivel_necessario ?? '-' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Efeitos</h2>
            <p><strong>Descrição:</strong> {!! nl2br(e($habilidade->descricao)) !!}</p>
            <p><strong>Dano ou Benefício:</strong> {{ $habilidade->dano_beneficio ?? '-' }}</p>
            <p><strong>Área de Ação:</strong> {{ $habilidade->area_acao ?? '-' }}</p>
            <p><strong>Duração:</strong> {{ $habilidade->duracao ?? '-' }}</p>
        </div>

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
    </div>

@include('sidebar.entidade', ['entidade' => 'habilidades', 'objeto' => $habilidade])

</div>
@endsection
