@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_formulario.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('pagina de form create.sub paineis.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO --}}
    @include('pagina de form create.sub paineis.painel-reference')

</div>
@endsection
