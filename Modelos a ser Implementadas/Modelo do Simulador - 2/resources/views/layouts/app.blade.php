<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Simulador de RPG')</title>

    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Ícones Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-K5mE7hVhQJhH4VdS5GfRkC3nVnYkNsn3QG0KtwlZcH+TwTQ6z+9E9UZUQ/Xo5JgZViG02fRURMnDdqPRXbL9Yg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    <!-- CSS Principal -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/includes/iniciativa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/includes/mapa.css') }}">

    <!-- CSS Totens -->
    <link rel="stylesheet" href="{{ asset('css/includes/totens.css') }}">


    <!-- CSS Componentes -->
    <link rel="stylesheet" href="{{ asset('css/componentes/abas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_chat.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_config.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_fichas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_mapas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes/aba_musicas.css') }}">

</head>
<body class="@yield('body-class')">
    @yield('content')

    @stack('scripts')
</body>
</html>
