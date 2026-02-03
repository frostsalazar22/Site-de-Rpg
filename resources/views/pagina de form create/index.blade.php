@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_create.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral, [
        'tipoAtual' => $tipoAtual ?? 'criatura',
        'tipo' => $tipoAtual ?? 'criatura'
    ])

    {{-- PAINEL DIREITO COM ABAS --}}
    @include('sidebar.painel-contexto', [
        'tipoAtual' => $tipoAtual ?? 'criatura',
        'tipo' => $tipoAtual ?? 'criatura'
    ])

</div>
@endsection
