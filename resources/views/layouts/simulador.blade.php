<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ data_get(session('user'), 'dark_mode', false) ? 'dark' : 'light' }}" data-dark-mode="{{ data_get(session('user'), 'dark_mode', false) ? 'true' : 'false' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Simulador de RPG')</title>

    <!-- Evita FOUC: marca documento como carregando até o loader aplicar overrides -->
    <style>html[data-loading="true"] body{visibility:hidden}</style>
    <script>document.documentElement.setAttribute('data-loading','true');</script>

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

    @stack('styles')

</head>
<body class="@yield('body-class')">
    @yield('content')

    <script>
        // Remove o marcador de loading para mostrar o conteúdo assim que o DOM carregar
        document.addEventListener('DOMContentLoaded', function () {
            document.documentElement.removeAttribute('data-loading');
        });

        // Fallback: garante remoção também quando todos os assets carregarem
        window.addEventListener('load', function () {
            document.documentElement.removeAttribute('data-loading');
        });
    </script>

    <script src="{{ asset('js/pagina%20de%20simulador/funcao%20de%20loader/scale-fix.js') }}"></script>
    <script src="{{ asset('js/pagina%20de%20simulador/funcao%20de%20loader/css-loader.js') }}"></script>
    <script src="{{ asset('js/thema/thema.js') }}"></script>

    @stack('scripts')
</body>
</html>
