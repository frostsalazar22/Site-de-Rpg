<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;

class AbaChatController extends Controller
{
    /**
     * Retorna as mensagens do chat
     * (usado em include Blade)
     * Filtrado por usuário se estiver logado
     */
    public function carregar()
    {
        $user = session('user');
        
        // Se não houver sessão, retorna coleção vazia
        if (!$user) {
            return collect();
        }

        // Retorna apenas mensagens do usuário logado
        return ChatMessage::where('user_id', $user['id'])
            ->orderBy('created_at')
            ->get();
    }
}
