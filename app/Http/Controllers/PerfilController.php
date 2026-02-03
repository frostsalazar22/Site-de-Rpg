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

class PerfilController extends Controller
{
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

        return view('pagina de perfil/index', [
            'user' => $user,
            'stats' => $stats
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
        ]]);

        return redirect()->route('perfil')->with('success', 'Perfil atualizado com sucesso!');
    }
}
