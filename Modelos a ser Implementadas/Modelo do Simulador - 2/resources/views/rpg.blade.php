@extends('layouts.app')

@section('body-class', 'rpg-container')

@section('content')

    {{-- Painel de iniciativa --}}
    @include('includes.Iniciativa')

    {{-- MAPA (contém o include dos totens internamente) --}}
    @include('mapa.Map')

    {{-- Painel de interações / ações --}}
    @include('includes.Interacoes')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@push('scripts')
    <script type="module" src="{{ asset('js/mapa/mapa.js') }}"></script>
@endpush