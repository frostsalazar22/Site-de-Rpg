@if(app()->environment('local'))
	@php
		$tempAdminUser = env('TEMP_ADMIN_USER', 'ADM');
		$tempAdminPassword = env('TEMP_ADMIN_PASSWORD', 'Henrique#22');
	@endphp

	<div class="temp-admin-card" role="region" aria-label="Acesso temporário de administrador">
		<div class="temp-admin-head">Acesso Rápido (Temporário)</div>
		<p class="temp-admin-text">
			Usa o usuário administrador automaticamente para agilizar testes locais.
			Após o login, o fluxo segue normalmente para validação do código QR.
		</p>
		<button type="button" id="temp-admin-login-btn" class="temp-admin-btn">
			Entrar como administrador
		</button>
		<p class="temp-admin-note">
			Este bloco aparece apenas em ambiente local.
		</p>
	</div>

	<style>
		.temp-admin-card {
			margin-top: 18px;
			padding: 14px;
			border: 1px dashed #7c5f2a;
			border-radius: 12px;
			background: #fff7e8;
			color: #4a3a19;
		}

		.temp-admin-head {
			font-weight: 700;
			margin-bottom: 8px;
		}

		.temp-admin-text {
			margin: 0 0 12px;
			font-size: 0.92rem;
			line-height: 1.45;
		}

		.temp-admin-btn {
			width: 100%;
			border: 0;
			border-radius: 10px;
			padding: 10px 12px;
			font-weight: 700;
			cursor: pointer;
			color: #fff;
			background: linear-gradient(135deg, #2f2a24, #58431b);
			transition: transform 120ms ease, filter 120ms ease;
		}

		.temp-admin-btn:hover {
			filter: brightness(1.05);
			transform: translateY(-1px);
		}

		.temp-admin-note {
			margin: 10px 0 0;
			font-size: 0.78rem;
			opacity: 0.8;
		}
	</style>

	<script>
		(function () {
			const tempAdminUser = @json($tempAdminUser);
			const tempAdminPassword = @json($tempAdminPassword);

			const form = document.querySelector('.auth-form');
			const usernameInput = document.getElementById('nickname');
			const passwordInput = document.getElementById('password');
			const rememberInput = document.querySelector('.auth-form input[name="remember"]');
			const loginBtn = document.getElementById('temp-admin-login-btn');

			if (!form || !usernameInput || !passwordInput || !loginBtn) {
				return;
			}

			loginBtn.addEventListener('click', function () {
				usernameInput.value = tempAdminUser;
				passwordInput.value = tempAdminPassword;

				if (rememberInput) {
					rememberInput.checked = true;
				}

				form.submit();
			});
		})();
	</script>
@endif
