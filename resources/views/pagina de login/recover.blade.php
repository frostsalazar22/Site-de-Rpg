<!-- resources/views/auth/recover.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de Acesso | Circuito RPG</title>
    <link rel="stylesheet" href="{{ asset('css/pagina de auth/pagina_recover.css') }}">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="recover-icon">🔐</div>
            <h1>Recuperação de Acesso</h1>
            <p>Use seu usuário e código do autenticador para redefinir a senha</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('recover.submit') }}" method="POST" class="auth-form">
            @csrf
            
            <div class="form-group">
                <label for="username">
                    <span class="icon">👤</span>
                    Usuário da conta
                </label>
                <input 
                    type="text" 
                    id="nickname"
                    name="nickname" 
                    placeholder="seu_nickname" 
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label>
                    <span class="icon">🔢</span>
                    Código do Autenticador (6 dígitos)
                </label>
                <div class="code-inputs">
                    <input type="text" maxlength="1" class="code-digit" autofocus>
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                </div>
                <input type="hidden" name="code" id="full-code">
            </div>

            <div class="form-group">
                <label for="new_password">
                    <span class="icon">🔒</span>
                    Nova Senha
                </label>
                <input 
                    type="password" 
                    id="new_password"
                    name="new_password" 
                    placeholder="Mínimo 8 caracteres" 
                    required
                    minlength="8"
                >
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">
                    <span class="icon">🔐</span>
                    Confirmar Nova Senha
                </label>
                <input 
                    type="password" 
                    id="new_password_confirmation"
                    name="new_password_confirmation" 
                    placeholder="Repita a nova senha" 
                    required
                >
            </div>

            <button type="submit" class="btn-primary" id="btn-submit" disabled>
                <span>Redefinir Senha</span>
                <span class="arrow">→</span>
            </button>
        </form>

        <div class="help-section">
            <h3>📱 Como obter o código?</h3>
            <ol>
                <li>Abra seu aplicativo autenticador (Google/Microsoft Authenticator)</li>
                <li>Encontre a entrada "Circuito RPG" ou o email da sua conta</li>
                <li>Digite o código de 6 dígitos exibido (muda a cada 30 segundos)</li>
            </ol>
        </div>

        <div class="auth-footer">
            <a href="{{ route('login') }}" class="back-link">← Voltar ao login</a>
        </div>
    </div>
</div>

<script>
    // Mesma lógica de inputs automáticos do setup-2fa
    const inputs = document.querySelectorAll('.code-digit');
    const fullCodeInput = document.getElementById('full-code');
    const submitBtn = document.getElementById('btn-submit');
    const nicknameInput = document.getElementById('nickname');
    const passwordInput = document.getElementById('new_password');
    const confirmInput = document.getElementById('new_password_confirmation');

    function checkForm() {
        const code = Array.from(inputs).map(i => i.value).join('');
        fullCodeInput.value = code;
        const isValid = code.length === 6 && 
                       nicknameInput.value && 
                       passwordInput.value.length >= 8 &&
                       passwordInput.value === confirmInput.value;
        submitBtn.disabled = !isValid;
    }

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            input.value = input.value.replace(/[^0-9]/g, '');
            checkForm();
            
            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const paste = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
            paste.split('').forEach((char, i) => {
                if (inputs[i]) inputs[i].value = char;
            });
            checkForm();
        });
    });

    [nicknameInput, passwordInput, confirmInput].forEach(input => {
        input.addEventListener('input', checkForm);
    });
</script>

</body>
</html>
