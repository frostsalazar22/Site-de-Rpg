<!-- resources/views/auth/setup-2fa.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar 2FA - Etapa 2 | Circuito RPG</title>
    <link rel="stylesheet" href="{{ asset('css/pagina de auth/pagina_setup-2fa.css') }}">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <!-- Progresso -->
        <div class="progress-bar">
            <div class="progress-step completed">
                <div class="step-number">✓</div>
                <span>Dados</span>
            </div>
            <div class="progress-line completed"></div>
            <div class="progress-step active">
                <div class="step-number">2</div>
                <span>2FA</span>
            </div>
        </div>

        <div class="auth-header">
            <h1>🔐 Autenticação em Dois Fatores</h1>
            <p>Etapa 2: Configure seu aplicativo autenticador</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="setup-container">
            <!-- QR Code -->
            <div class="qr-section">
                <div class="qr-code">
                    <!-- Usar API externa ou biblioteca para gerar QR -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCodeUrl) }}" 
                         alt="QR Code 2FA" 
                         id="qr-image">
                </div>
                <p class="qr-hint">Escaneie com Google Authenticator, Microsoft Authenticator ou similar</p>
            </div>

            <!-- Secret Manual -->
            <div class="secret-section">
                <label>Código manual (se não conseguir escanear):</label>
                <div class="secret-box">
                    <code id="secret-code">{{ $secret }}</code>
                    <button type="button" class="btn-copy" onclick="copySecret()">
                        <span id="copy-text">Copiar</span>
                    </button>
                </div>
            </div>

            <!-- Verificação -->
            <form action="{{ route('register.2fa.confirm') }}" method="POST" class="verify-form">
                @csrf
                <label>Digite o código de 6 dígitos do aplicativo:</label>
                <div class="code-inputs">
                    <input type="text" maxlength="1" class="code-digit" autofocus>
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                    <input type="text" maxlength="1" class="code-digit">
                </div>
                <input type="hidden" name="code" id="full-code">
                
                <button type="submit" class="btn-primary" id="btn-verify" disabled>
                    <span>Verificar e Criar Conta</span>
                    <span class="arrow">→</span>
                </button>
            </form>

            <div class="warning-box">
                <span class="warning-icon">⚠️</span>
                <p><strong>Importante:</strong> Guarde o código manual em local seguro. Ele será necessário para recuperar sua conta se perder o celular.</p>
            </div>
        </div>

        <div class="auth-footer">
            <a href="{{ route('register') }}" class="back-link">← Voltar ao registro</a>
        </div>
    </div>
</div>

<script>
    // Cópia do secret
    function copySecret() {
        const secret = document.getElementById('secret-code').textContent;
        navigator.clipboard.writeText(secret).then(() => {
            const btn = document.querySelector('.btn-copy');
            btn.classList.add('copied');
            document.getElementById('copy-text').textContent = 'Copiado!';
            setTimeout(() => {
                btn.classList.remove('copied');
                document.getElementById('copy-text').textContent = 'Copiar';
            }, 2000);
        });
    }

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