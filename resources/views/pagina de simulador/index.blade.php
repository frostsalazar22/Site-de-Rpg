@extends('layouts.simulador')

@section('body-class', 'rpg-container')

@section('content')

    {{-- Painel de iniciativa --}}
    @include('pagina de simulador.includes.Iniciativa')

    {{-- MAPA (contém o include dos totens internamente) --}}
    @include('pagina de simulador.mapa.Map')

    {{-- Painel de interações / ações --}}
    @include('pagina de simulador.includes.Interacoes')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/layout_mestre_simulador.css') }}">
@endpush

@push('scripts')
    <script type="module" src="{{ asset('js/pagina%20de%20simulador/mapa/mapa.js') }}"></script>
@endpush