<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ data_get(session('user'), 'dark_mode', false) ? 'dark' : 'light' }}" data-dark-mode="{{ data_get(session('user'), 'dark_mode', false) ? 'true' : 'false' }}" data-authenticated="true">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Circuito RPG - Perfil</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pagina de perfil/pagina_perfil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/theme-toggle/' . (data_get(session('user'), 'dark_mode', false) ? '_escuro.css' : '_claro.css')) }}">
  <script src="{{ asset('js/thema/thema.js') }}" defer></script>
</head>
<body>
  <div class="container">
    <header>
      <div class="back-link"><a href="{{ route('opcoes') }}">← Voltar às Opções</a></div>
      <button class="theme-toggle profile-theme-toggle" id="themeToggle" type="button" aria-label="Trocar tema"><span class="theme-toggle-icon">☾</span><span class="theme-toggle-copy">Trocar tema</span></button>
      <div class="profile-icon">👤</div>
      <h1>{{ $user->nickname ?: $user->username ?: 'Aventureiro' }}</h1>
      <p>{{ '@' . ($user->nickname ?: $user->username ?: 'aventureiro') }}</p>
    </header>

    @if (session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

    <nav>
      <a href="#" class="active" data-section="stats">Estatísticas</a>
      <a href="#" data-section="config">Configurações</a>
    </nav>

    <div id="stats" class="section active">
      <h2>Estatísticas</h2>
      <div class="stats">
        <p>Membro desde: <strong>{{ $user->created_at ? $user->created_at->format('d/m/Y') : now()->format('d/m/Y') }}</strong></p>
        <p>Status: <strong>Ativo</strong></p>
        <p>Total de fichas criadas: <strong>{{ $stats['total'] ?? 0 }}</strong></p>
        <p>Fichas de criaturas: <strong>{{ $stats['criaturas'] ?? 0 }}</strong></p>
        <p>Fichas de personagens: <strong>{{ $stats['personagens'] ?? 0 }}</strong></p>
        <p>Fichas de equipamentos: <strong>{{ $stats['equipamentos'] ?? 0 }}</strong></p>
        <p>Fichas de habilidades: <strong>{{ $stats['habilidades'] ?? 0 }}</strong></p>
        <p>Fichas de magias: <strong>{{ $stats['magias'] ?? 0 }}</strong></p>
        <p>Fichas de cenários: <strong>{{ $stats['cenarios'] ?? 0 }}</strong></p>
      </div>
    </div>

    <div id="config" class="section">
      <h2>Configurações</h2>
      <form action="{{ route('perfil.update') }}" method="POST">
        @csrf
        <label for="nickname">Apelido / Nickname</label>
        <input type="text" id="nickname" name="nickname" value="{{ old('nickname', $user->nickname ?: $user->username) }}" required>
        @error('nickname')<span class="error">{{ $message }}</span>@enderror
        <div class="buttons"><button type="submit" class="save">Salvar Alterações</button><button type="reset" class="cancel">Cancelar</button></div>
      </form>

      <div class="security-card">
        <h3>QR de segurança</h3>
        @if ($qrCodeUrl)
          <p>Use este QR no aplicativo autenticador. O código de 6 dígitos pode ser usado para trocar sua senha sem informar a senha atual.</p>
          <div class="qr-wrapper"><img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($qrCodeUrl) }}" alt="QR Code do autenticador"></div>
          <div class="secret-row"><label for="two-factor-secret">Chave manual</label><div class="copy-control"><input type="text" id="two-factor-secret" value="{{ $user->two_factor_secret }}" readonly><button type="button" class="copy-btn" id="copy-two-factor-secret">Copiar</button></div></div>
        @else
          <p>O QR de segurança ainda não está configurado.</p>
        @endif
      </div>

      <div class="security-card">
        <h3>Alterar senha</h3>
        <p>Informe a senha atual ou o código de 6 dígitos gerado pelo QR.</p>
        <form action="{{ route('perfil.password.update') }}" method="POST">
          @csrf
          <label for="current_password">Senha atual (opcional se usar o QR)</label>
          <input type="password" id="current_password" name="current_password" autocomplete="current-password">
          @error('current_password')<span class="error">{{ $message }}</span>@enderror
          <label for="two_factor_code">Código do QR / Autenticador</label>
          <input type="text" id="two_factor_code" name="two_factor_code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="000000">
          @error('two_factor_code')<span class="error">{{ $message }}</span>@enderror
          <label for="password">Nova senha</label>
          <input type="password" id="password" name="password" minlength="6" required autocomplete="new-password">
          <label for="password_confirmation">Confirmar nova senha</label>
          <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" required autocomplete="new-password">
          @error('password')<span class="error">{{ $message }}</span>@enderror
          <div class="buttons"><button type="submit" class="save">Atualizar senha</button></div>
        </form>
      </div>

      <div class="logout-section"><h3>Desconectar</h3><form action="{{ route('logout') }}" method="POST" style="display: inline;">@csrf<button type="submit" class="logout-btn">Fazer Logout</button></form></div>
    </div>
  </div>

  <script>
    const copyButton = document.getElementById('copy-two-factor-secret');
    const secretInput = document.getElementById('two-factor-secret');
    copyButton?.addEventListener('click', async () => { await navigator.clipboard.writeText(secretInput.value); copyButton.textContent = 'Copiado!'; setTimeout(() => copyButton.textContent = 'Copiar', 1800); });
    const navLinks = document.querySelectorAll('nav a');
    const sections = document.querySelectorAll('.section');
    navLinks.forEach(link => link.addEventListener('click', event => { event.preventDefault(); navLinks.forEach(item => item.classList.remove('active')); link.classList.add('active'); sections.forEach(section => section.classList.remove('active')); document.getElementById(link.dataset.section).classList.add('active'); }));
  </script>
</body>
</html>
