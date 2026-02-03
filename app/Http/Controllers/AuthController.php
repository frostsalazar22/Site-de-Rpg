<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Exibe a página de login/registro
     */
    public function login()
    {
        return view('pagina de login/index');
    }

    /**
     * Processa o login do usuário
     */
    public function handleLogin(Request $request)
    {
        // Validar dados
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'Email é obrigatório.',
            'email.email' => 'Email inválido.',
            'password.required' => 'Senha é obrigatória.',
            'password.min' => 'Senha deve ter no mínimo 6 caracteres.'
        ]);

        // Buscar usuário no banco de dados
        $user = User::where('email', $request->email)->first();

        // Se não encontrou ou senha incorreta, retorna erro
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email ou senha incorretos.'
            ])->withInput($request->only('email'));
        }

        // Armazenar usuário na sessão
        session(['user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nickname' => $user->nickname,
            'bio' => $user->bio,
            'phone' => $user->phone,
            'avatar' => $user->avatar,
        ]]);

        return redirect()->route('opcoes')->with('success', 'Login realizado com sucesso!');
    }

    /**
     * Processa o registro de novo usuário
     */
    public function handleRegister(Request $request)
    {
        // Validar dados
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ], [
            'name.required' => 'Nome é obrigatório.',
            'name.min' => 'Nome deve ter no mínimo 3 caracteres.',
            'email.required' => 'Email é obrigatório.',
            'email.email' => 'Email inválido.',
            'email.unique' => 'Este email já está registrado.',
            'password.required' => 'Senha é obrigatória.',
            'password.min' => 'Senha deve ter no mínimo 6 caracteres.'
        ]);

        // Criar novo usuário
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Armazenar usuário na sessão
        session(['user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nickname' => $user->nickname,
            'bio' => $user->bio,
            'phone' => $user->phone,
            'avatar' => $user->avatar,
        ]]);

        return redirect()->route('opcoes')->with('success', 'Registrado com sucesso! Bem-vindo ao Circuito RPG!');
    }

    /**
     * Logout do usuário
     */
    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login')->with('success', 'Logout realizado com sucesso!');
    }
}


