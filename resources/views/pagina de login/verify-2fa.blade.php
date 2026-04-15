<!-- resources/views/pagina de login/verify-2fa.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação 2FA | Circuito RPG</title>
    <link rel="stylesheet" href="{{ asset('css/pagina de auth/pagina_verify-2fa.css') }}">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>🔐 Autenticação</h1>
            <p>Digite o código de 6 dígitos do seu aplicativo autenticador</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('verify.2fa.submit') }}" method="POST" class="verify-form">
            @csrf
            <label>Código do Autenticador:</label>
            <div class="code-inputs">
                <input type="text" class="code-digit" maxlength="1" pattern="[0-9]" autocomplete="off">
                <input type="text" class="code-digit" maxlength="1" pattern="[0-9]" autocomplete="off">
                <input type="text" class="code-digit" maxlength="1" pattern="[0-9]" autocomplete="off">
                <input type="text" class="code-digit" maxlength="1" pattern="[0-9]" autocomplete="off">
                <input type="text" class="code-digit" maxlength="1" pattern="[0-9]" autocomplete="off">
                <input type="text" class="code-digit" maxlength="1" pattern="[0-9]" autocomplete="off">
            </div>
            <input type="hidden" name="code" id="full-code">
            
            <button type="submit" class="btn-primary" id="btn-verify" disabled>
                <span>Verificar</span>
                <span class="arrow">→</span>
            </button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('login') }}" class="back-link">← Voltar ao login</a>
        </div>
    </div>
</div>

<script>
    // Inputs de código automáticos
    const inputs = document.querySelectorAll('.code-digit');
    const fullCodeInput = document.getElementById('full-code');
    const verifyBtn = document.getElementById('btn-verify');

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            // Permitir apenas números
            input.value = input.value.replace(/[^0-9]/g, '');
            
            // Atualizar código completo
            const code = Array.from(inputs).map(i => i.value).join('');
            fullCodeInput.value = code;
            verifyBtn.disabled = code.length !== 6;

            // Avançar para próximo input
            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            // Voltar com backspace
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });

        // Colar código completo
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const paste = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
            paste.split('').forEach((char, i) => {
                if (inputs[i]) inputs[i].value = char;
            });
            if (inputs[paste.length - 1]) inputs[paste.length - 1].focus();
            
            const code = Array.from(inputs).map(i => i.value).join('');
            fullCodeInput.value = code;
            verifyBtn.disabled = code.length !== 6;
        });
    });
</script>

</body>
</html>