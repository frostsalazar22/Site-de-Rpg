<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Exibir perfil do usuário logado
     */
    public function show()
    {
        $user = session('user');
        
        if (!$user) {
            return redirect()->route('login');
        }

        return view('pagina de perfil/index', ['user' => $user]);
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
            'name' => 'required|min:3',
            'nickname' => 'nullable|min:2',
            'bio' => 'nullable|max:500',
            'phone' => 'nullable',
        ], [
            'name.required' => 'Nome é obrigatório.',
            'name.min' => 'Nome deve ter no mínimo 3 caracteres.',
            'bio.max' => 'Biografia não pode ultrapassar 500 caracteres.',
        ]);

        // Buscar usuário no banco e atualizar
        $user = User::find($sessionUser['id']);
        if (!$user) {
            session()->forget('user');
            return redirect()->route('login');
        }

        $user->update([
            'name' => $request->name,
            'nickname' => $request->nickname,
            'bio' => $request->bio,
            'phone' => $request->phone,
        ]);

        // Atualizar sessão com dados atualizados
        session(['user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nickname' => $user->nickname,
            'bio' => $user->bio,
            'phone' => $user->phone,
            'avatar' => $user->avatar,
            'dark_mode' => $user->dark_mode,
        ]]);

        return redirect()->route('perfil')->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Fazer logout
     */
    public function logout()
    {
        session()->forget('user');
        return redirect()->route('informacoes')->with('success', 'Deslogado com sucesso!');
    }
}
