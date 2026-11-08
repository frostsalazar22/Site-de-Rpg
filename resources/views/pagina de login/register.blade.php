<!-- resources/views/auth/register.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Etapa 1 | Circuito RPG</title>
    <link rel="stylesheet" href="{{ asset('css/pagina de auth/pagina_register.css') }}">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <!-- Progresso -->
        <div class="progress-bar">
            <div class="progress-step active">
                <div class="step-number">1</div>
                <span>Dados</span>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step">
                <div class="step-number">2</div>
                <span>2FA</span>
            </div>
        </div>

        <div class="auth-header">
            <h1>Criar Conta</h1>
            <p>Etapa 1: Escolha seu nickname e senha</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.step1') }}" method="POST" class="auth-form">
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
                >
                <span class="hint">Apenas letras, números, - e _</span>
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
                    placeholder="Mínimo 6 caracteres" 
                    required
                    minlength="6"
                >
                <span class="hint">Use letras, números e símbolos</span>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    <span class="icon">🔐</span>
                    Confirmar Senha
                </label>
                <input 
                    type="password" 
                    id="password_confirmation"
                    name="password_confirmation" 
                    placeholder="Repita a senha" 
                    required
                >
            </div>

            <button type="submit" class="btn-primary">
                <span>Continuar</span>
                <span class="arrow">→</span>
            </button>
        </form>

        <div class="auth-footer">
            <p>Já tem conta? <a href="{{ route('login') }}">Fazer login</a></p>
        </div>

        <div class="security-info">
            <span class="shield">🛡️</span>
            <p>Segurança reforçada com autenticação em dois fatores</p>
        </div>
    </div>
</div>

</body>
</html>
