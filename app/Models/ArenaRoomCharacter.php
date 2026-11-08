<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaRoomCharacter extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['entity_data' => 'array', 'source_data' => 'array', 'playable' => 'boolean', 'player_user_id' => 'integer'];
    }

    public function board() { return $this->belongsTo(ArenaBoard::class, 'arena_board_id'); }
    public function player() { return $this->belongsTo(User::class, 'player_user_id'); }
}
