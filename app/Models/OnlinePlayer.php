<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlinePlayer extends Model
{
    protected $fillable = [
        'user_id',
        'owner_key',
        'client_id',
        'session_code',
        'name',
        'role',
        'last_seen_at',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return ['last_seen_at' => 'datetime'];
    }
}