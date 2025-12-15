@extends('layouts.app')

@section('body-class', 'rpg-container')

@section('content')
    @include('includes.Iniciativa')
    @include('includes.Mapa')
    @include('includes.Interacoes')
@endsection

@push('scripts')
    <script src="{{ asset('js/css-loader.js') }}"></script>
@endpush
