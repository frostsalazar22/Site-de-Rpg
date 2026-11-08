<!DOCTYPE html>
<html lang="pt-br" data-theme="{{ data_get(session('user'), 'dark_mode', false) ? 'dark' : 'light' }}" data-dark-mode="{{ data_get(session('user'), 'dark_mode', false) ? 'true' : 'false' }}" data-authenticated="{{ session('user') ? 'true' : 'false' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Circuito Breaker RPG')</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    {{-- CSS global --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <script src="{{ asset('js/thema/thema.js') }}" defer></script>

    {{-- Espaço para CSS específico de cada view --}}
    @yield('css')
</head>

<body>
    @yield('content')
</body>
</html>
