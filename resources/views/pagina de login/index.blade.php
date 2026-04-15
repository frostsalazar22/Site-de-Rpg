<!-- Esta é uma View de redirecionamento -->
@php
    // Redirecionar para a página de login principal
    header('Location: ' . route('login'));
    exit();
@endphp