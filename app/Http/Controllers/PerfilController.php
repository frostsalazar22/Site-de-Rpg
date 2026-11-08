<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Criatura;
use App\Models\Personagem;
use App\Models\Equipamento;
use App\Models\Habilidade;
use App\Models\Magia;
use App\Models\Cenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class PerfilController extends Controller
{
    private Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Exibir perfil do usuário logado com estatísticas
     */
    public function index()
    {
        $sessionUser = session('user');
        
        if (!$sessionUser) {
            return redirect()->route('login');
        }

        // Buscar usuário atualizado do banco
        $user = User::find($sessionUser['id']);
        if (!$user) {
            session()->forget('user');
            return redirect()->route('login');
        }

        // Calcular estatísticas do usuário
        $userId = $user->id;
        $stats = [
            'criaturas' => Criatura::where('user_id', $userId)->count(),
            'personagens' => Personagem::where('user_id', $userId)->count(),
            'equipamentos' => Equipamento::where('user_id', $userId)->count(),
            'habilidades' => Habilidade::where('user_id', $userId)->count(),
            'magias' => Magia::where('user_id', $userId)->count(),
            'cenarios' => Cenario::where('user_id', $userId)->count(),
        ];
        $stats['total'] = array_sum($stats);

        $qrCodeUrl = null;
        if ($user->hasTwoFactorEnabled()) {
            $qrCodeUrl = $this->google2fa->getQRCodeUrl(
                config('app.name'),
                $user->username,
                $user->two_factor_secret
            );
        }

        return view('pagina de perfil/index', [
            'user' => $user,
            'stats' => $stats,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }

    /**
     * Atualizar informações do usuário
     */
    public function update(Request $request)
    {
        $sessionUser = session('user');
        
        if (!$sessionUser) {
            return redirect()->route('login');
        }

        $request->validate([
            'nickname' => 'required|min:3|alpha_dash|unique:users,nickname,' . $sessionUser['id'],
        ], [
            'nickname.min' => 'O nickname deve ter no mínimo 3 caracteres.',
            'nickname.alpha_dash' => 'Use apenas letras, números, traços e underlines.',
            'nickname.unique' => 'Este nickname já está em uso.',
        ]);

        // Buscar usuário no banco e atualizar
        $user = User::find($sessionUser['id']);
        if (!$user) {
            session()->forget('user');
            return redirect()->route('login');
        }

        $user->update([
            'name' => $request->nickname,
            'username' => $request->nickname,
            'nickname' => $request->nickname,
        ]);

        // Atualizar sessão com dados atualizados
        session(['user' => [
            'id' => $user->id,
            'name' => $user->nickname,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'avatar' => $user->avatar,
        ]]);

        return redirect()->route('perfil')->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Atualizar a senha do usuário autenticado.
     */
    public function updatePassword(Request $request)
    {
        $sessionUser = session('user');

        if (!$sessionUser) {
            return redirect()->route('login');
        }

        $request->validate([
            'current_password' => 'nullable|string',
            'two_factor_code' => 'nullable|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'two_factor_code.digits' => 'O código do QR deve ter 6 dígitos.',
            'password.required' => 'Informe a nova senha.',
            'password.min' => 'A nova senha deve ter pelo menos 6 caracteres.',
            'password.confirmed' => 'A confirmação da nova senha não confere.',
        ]);

        $user = User::find($sessionUser['id']);
        if (!$user) {
            session()->forget('user');
            return redirect()->route('login');
        }

        $hasValidPassword = filled($request->current_password)
            && Hash::check($request->current_password, $user->password);
        $hasValidQrCode = filled($request->two_factor_code)
            && $user->hasTwoFactorEnabled()
            && $this->google2fa->verifyKey($user->two_factor_secret, $request->two_factor_code);

        if (!$request->filled('current_password') && !$request->filled('two_factor_code')) {
            return back()->withErrors([
                'current_password' => 'Informe a senha atual ou o codigo de 6 digitos do QR.',
            ])->withInput();
        }

        if (!$hasValidPassword && !$hasValidQrCode) {
            return back()->withErrors([
                'current_password' => 'Senha atual ou codigo do QR invalido.',
            ])->withInput();
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('perfil')->with('success', 'Senha alterada com sucesso!');
    }
}
