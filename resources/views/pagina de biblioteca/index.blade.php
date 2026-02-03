@extends('layouts.app')

@section('title', 'Biblioteca de Fichas')

@section('css')
    {{-- CSS GLOBAL APENAS DO GRID --}}
    <link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/layout_biblioteca.css') }}">
@endsection

@section('content')
<div class="biblioteca-wrapper">

    {{-- MENU LATERAL --}}
    @include('pagina de biblioteca.partes.menu')

    {{-- ÁREA CENTRAL --}}
    @include('pagina de biblioteca.partes.cards')

    {{-- PAINEL DE RESUMO --}}
    @include('pagina de biblioteca.partes.resumo')


</div>
@endsection
