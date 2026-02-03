@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_list.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral, [
        'entidades' => $entidades ?? collect(),
        'tipo' => $tipo ?? 'criatura',
        'tipoAtual' => $tipoAtual ?? 'criatura'
    ])

    {{-- PAINEL DIREITO - BESTIÁRIO --}}
    @include('sidebar.painel-bestiario')



</div>
@endsection
