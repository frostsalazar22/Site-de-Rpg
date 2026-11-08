<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Circuito RPG</title>
    <link rel="stylesheet" href="{{ asset('css/pagina de auth/pagina_login.css') }}">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Circuito RPG</h1>
            <p>Bem-vindo de volta, aventureiro!</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="auth-form">
            @csrf
            
            <div class="form-group">
                <label for="nickname">
                    <span class="icon">👤</span>
                    Nickname
                </label>
                <input 
                    type="text" 
                    id="nickname"
                    name="nickname" 
                    placeholder="seu_nickname" 
                    value="{{ old('nickname') }}"
                    required
                    autofocus
                >
                @error('nickname')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">
                    <span class="icon">🔒</span>
                    Senha
                </label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    placeholder="••••••••" 
                    required
                >
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    <span>Lembrar-me</span>
                </label>
            </div>

            <button type="submit" class="btn-primary">
                <span>Entrar</span>
                <span class="arrow">→</span>
            </button>
        </form>

        @include('pagina de login.Temporario')

        <div class="auth-footer">
            <p>Não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
            <p class="recover-link">
                <a href="{{ route('recover') }}">🔐 Recuperar acesso com Autenticador</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
