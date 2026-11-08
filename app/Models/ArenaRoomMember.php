<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaRoomMember extends Model
{
    protected $guarded = ['id'];
    public function board() { return $this->belongsTo(ArenaBoard::class, 'arena_board_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
