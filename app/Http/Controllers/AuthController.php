<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class AuthController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /*
    |--------------------------------------------------------------------------
    | PÁGINAS
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        return view('pagina de login.login');
    }

    public function register()
    {
        return view('pagina de login.register');
    }

    public function recover()
    {
        return view('pagina de login.recover');
    }

    public function show2FA()
    {
        if (!session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('pagina de login.verify-2fa');
    }

    public function show2FASetup()
    {
        if (!session()->has('register_data')) {
            return redirect()->route('login');
        }

        $data = session('register_data');

        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $data['nickname'],
            $data['two_factor_secret']
        );

        return view('pagina de login.setup-2fa', [
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $data['two_factor_secret']
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RECUPERAÇÃO DE SENHA
    |--------------------------------------------------------------------------
    */

    public function handleRecover(Request $request)
    {
        $request->validate([
            'nickname' => 'required|string',
            'code' => 'required|digits:6',
            'new_password' => 'required|min:8|confirmed'
        ], [
            'nickname.required' => 'Nickname é obrigatório.',
            'code.required' => 'Código 2FA é obrigatório.',
            'code.digits' => 'Código deve ter 6 dígitos.',
            'new_password.required' => 'Nova senha é obrigatória.',
            'new_password.min' => 'Nova senha deve ter pelo menos 8 caracteres.',
            'new_password.confirmed' => 'Confirmação de senha não confere.'
        ]);

        $user = User::where('nickname', $request->nickname)
            ->orWhere('username', $request->nickname)
            ->first();

        if (!$user || !$user->two_factor_secret) {
            return back()->withErrors([
                'nickname' => 'Conta não encontrada ou QR não configurado.'
            ]);
        }

        $valid = $this->google2fa->verifyKey(
            $user->two_factor_secret,
            $request->code
        );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Código 2FA inválido.'
            ]);
        }

        // Atualizar senha
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('login')->with('success', 'Senha redefinida com sucesso!');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function handleLogin(Request $request)
    {
        $request->validate([
            'nickname' => 'required|string',
            'password' => 'required|min:6'
        ], [
            'nickname.required' => 'Nickname é obrigatório.',
            'password.required' => 'Senha é obrigatória.',
        ]);

        $user = User::where('nickname', $request->nickname)
            ->orWhere('username', $request->nickname)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {

            return back()->withErrors([
                'nickname' => 'Nickname ou senha incorretos.'
            ])->withInput($request->only('nickname'));
        }

        /*
        | Se usuário possui 2FA
        */
        if ($user->two_factor_secret) {

            session([
                '2fa:user:id' => $user->id
            ]);

            return redirect()->route('verify.2fa');
        }

        /*
        | Login normal
        */
        $this->createUserSession($user);

        return redirect()->route('opcoes')->with('success', 'Login realizado com sucesso!');
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFICAÇÃO 2FA LOGIN
    |--------------------------------------------------------------------------
    */

    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6'
        ]);

        $userId = session('2fa:user:id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login');
        }

        $valid = $this->google2fa->verifyKey(
            $user->two_factor_secret,
            $request->code
        );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Código inválido ou expirado.'
            ]);
        }

        session()->forget('2fa:user:id');

        $this->createUserSession($user);

        return redirect()->route('opcoes');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTRO PASSO 1
    |--------------------------------------------------------------------------
    */

    public function handleRegister(Request $request)
    {
        $request->validate([
            'nickname' => 'required|min:3|unique:users,nickname|alpha_dash',
            'password' => 'required|min:6|confirmed'
        ], [
            'nickname.required' => 'Nickname é obrigatório.',
            'nickname.min' => 'Nickname deve ter pelo menos 3 caracteres.',
            'nickname.unique' => 'Este nickname já está registrado.',
            'nickname.alpha_dash' => 'Nickname pode conter apenas letras, números, traços e underlines.',
            'password.confirmed' => 'Confirmação de senha não confere.'
        ]);

        /*
        | Gerar SECRET 2FA
        */
        $secret = $this->google2fa->generateSecretKey();

        /*
        | Guardar dados temporários
        */
        session([
            'register_data' => [
                'nickname' => $request->nickname,
                'username' => $request->nickname,
                'password' => Hash::make($request->password),
                'two_factor_secret' => $secret
            ]
        ]);

        return redirect()->route('setup.2fa');
    }

    /*
    |--------------------------------------------------------------------------
    | CONFIRMAR 2FA REGISTRO
    |--------------------------------------------------------------------------
    */

    public function confirm2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6'
        ]);

        $data = session('register_data');

        if (!$data) {
            return redirect()->route('login');
        }

        $valid = $this->google2fa->verifyKey(
            $data['two_factor_secret'],
            $request->code
        );

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Código inválido.'
            ]);
        }

        /*
        | Criar usuário
        */
        $user = User::create([
            'name' => $data['username'], // Usar username como name também
            'username' => $data['nickname'],
            'nickname' => $data['nickname'],
            'password' => $data['password'],
            'two_factor_secret' => $data['two_factor_secret'],
            'two_factor_confirmed_at' => now()
        ]);

        session()->forget('register_data');

        $this->createUserSession($user);

        return redirect()->route('opcoes')->with('success', 'Conta criada com 2FA!');
    }

    /*
    |--------------------------------------------------------------------------
    | CRIAR SESSÃO
    |--------------------------------------------------------------------------
    */

    private function createUserSession($user)
    {
        session()->regenerate();
        session()->forget('arena');
        session([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'nickname' => $user->nickname,
                'avatar' => $user->avatar,
                'role' => $user->role ?? 'jogador',
                'notifications' => $user->notifications ?? true,
                'sounds' => $user->sounds ?? true,
                'dark_mode' => $user->dark_mode ?? true,
            ]
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout()
    {
        $userId = session('user.id');
        if ($userId) {
            User::whereKey($userId)->update(['current_session_code' => null]);
        }

        session()->invalidate();
        session()->regenerateToken();
        session()->forget('2fa:user:id');

        return redirect()->route('informacoes')->with('success', 'Logout realizado com sucesso!');
    }
}
