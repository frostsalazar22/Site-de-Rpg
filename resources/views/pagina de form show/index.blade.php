@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_show.css') }}">

@php
    // Mapear a entidade para a variável correta baseado no tipo
    $entidadeVar = [
        'criatura' => $criatura ?? null,
        'personagem' => $personagem ?? null,
        'equipamento' => $equipamento ?? null,
        'magia' => $magia ?? null,
        'habilidade' => $habilidade ?? null,
        'cenario' => $cenario ?? null,
    ];
@endphp

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral, [
        'tipoAtual' => $tipoAtual ?? 'criatura',
        'tipo' => $tipoAtual ?? 'criatura',
        'criatura' => $entidadeVar['criatura'],
        'personagem' => $entidadeVar['personagem'],
        'equipamento' => $entidadeVar['equipamento'],
        'magia' => $entidadeVar['magia'],
        'habilidade' => $entidadeVar['habilidade'],
        'cenario' => $entidadeVar['cenario'],
    ])

    {{-- PAINEL DIREITO COM ABAS --}}
    @include('sidebar.painel-contexto', [
        'tipoAtual' => $tipoAtual ?? 'criatura',
        'tipo' => $tipoAtual ?? 'criatura'
    ])

</div>
@endsection
