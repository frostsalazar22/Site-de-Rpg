@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_show.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO COM ABAS --}}
    @include('sidebar.painel-contexto')

</div>
@endsection
