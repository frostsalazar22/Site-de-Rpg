<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'author_name',
        'author_id',
        'user_id',
        'role',
        'type',
        'content',
        'image_path',
        'session_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento: Uma mensagem pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
