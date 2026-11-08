<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaRoomMap extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ['settings' => 'array']; }
    public function board() { return $this->belongsTo(ArenaBoard::class, 'arena_board_id'); }
}
