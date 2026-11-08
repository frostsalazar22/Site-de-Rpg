<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PreferencesController extends Controller
{
    /**
     * Alterna o tema visual persistido do usuário.
     */
    public function toggleTheme(Request $request)
    {
        $sessionUser = session('user');

        if (!$sessionUser) {
            return response()->json(['error' => 'Usuário não autenticado'], 401);
        }

        $user = User::find($sessionUser['id']);

        if (!$user) {
            return response()->json(['error' => 'Usuário não encontrado'], 404);
        }

        $darkMode = $request->boolean('dark_mode');
        $user->update(['dark_mode' => $darkMode]);

        $sessionUser['dark_mode'] = $darkMode;
        session(['user' => $sessionUser]);

        return response()->json([
            'success' => true,
            'dark_mode' => $darkMode,
        ]);
    }

    /**
     * Atualiza as preferências do usuário
     */
    public function update(Request $request)
    {
        $sessionUser = session('user');
        
        if (!$sessionUser) {
            return response()->json(['error' => 'Usuário não autenticado'], 401);
        }

        $user = User::find($sessionUser['id']);
        
        if (!$user) {
            return response()->json(['error' => 'Usuário não encontrado'], 404);
        }

        // Atualizar apenas os campos de preferência
        $user->notifications = $request->has('notifications');
        $user->sounds = $request->has('sounds');
        $user->dark_mode = $request->has('dark_mode');
        $user->save();

        // Atualizar sessão
        $sessionUser['notifications'] = $user->notifications;
        $sessionUser['sounds'] = $user->sounds;
        $sessionUser['dark_mode'] = $user->dark_mode;
        session(['user' => $sessionUser]);

        return response()->json([
            'success' => true,
            'message' => 'Preferências atualizadas com sucesso!'
        ]);
    }
}
