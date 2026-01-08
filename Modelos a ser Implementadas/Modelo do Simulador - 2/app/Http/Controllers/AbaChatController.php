<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;

class AbaChatController extends Controller
{
    /**
     * Retorna as mensagens do chat
     * (usado em include Blade)
     */
    public function carregar()
    {
        return ChatMessage::orderBy('created_at')->get();
    }
}
