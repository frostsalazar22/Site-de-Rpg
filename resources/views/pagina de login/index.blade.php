<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Registro - Circuito RPG</title>
    <link rel="stylesheet" href="{{ asset('css/pagina de auth/pagina_login.css') }}">
</head>
<body>

<div class="container">
    <!-- Abas -->
    <div class="tabs">
        <button class="tab active" data-tab="login">Login</button>
        <button class="tab" data-tab="register">Registro</button>
    </div>

    <!-- Conteúdo Login -->
    <div class="tab-content active" id="login">
        <h2>Entrar</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="login-email">Email</label>
                <input 
                    type="email" 
                    id="login-email"
                    name="email" 
                    placeholder="seu@email.com" 
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="login-password">Senha</label>
                <input 
                    type="password" 
                    id="login-password"
                    name="password" 
                    placeholder="••••••" 
                    required
                >
            </div>

            <button type="submit" class="btn-submit">Entrar</button>
        </form>

        <div class="visitor">
            <p>Não tem conta? <a href="#" class="switch-tab" data-tab="register">Registre-se aqui</a></p>
        </div>
    </div>

    <!-- Conteúdo Registro -->
    <div class="tab-content" id="register">
        <h2>Criar Conta</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="register-name">Nome</label>
                <input 
                    type="text" 
                    id="register-name"
                    name="name" 
                    placeholder="Seu Nome" 
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="register-email">Email</label>
                <input 
                    type="email" 
                    id="register-email"
                    name="email" 
                    placeholder="seu@email.com" 
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="register-password">Senha</label>
                <input 
                    type="password" 
                    id="register-password"
                    name="password" 
                    placeholder="••••••" 
                    required
                >
            </div>

            <button type="submit" class="btn-submit">Registrar</button>
        </form>

        <div class="visitor">
            <p>Já tem conta? <a href="#" class="switch-tab" data-tab="login">Faça login aqui</a></p>
        </div>
    </div>

</div>

<script>
    // Alternar entre abas
    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const tabName = tab.dataset.tab;
            
            // Remover classe active de todas as abas e conteúdos
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Adicionar classe active à aba e conteúdo clicado
            tab.classList.add('active');
            document.getElementById(tabName).classList.add('active');
        });
    });

    // Alternar abas pelo link
    document.querySelectorAll('.switch-tab').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const tabName = link.dataset.tab;
            
            // Remover classe active de todas as abas e conteúdos
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Adicionar classe active à aba e conteúdo
            document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
            document.getElementById(tabName).classList.add('active');
        });
    });
</script>

</body>
</html>
