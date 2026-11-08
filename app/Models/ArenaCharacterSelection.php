<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaCharacterSelection extends Model
{
    protected $guarded = ['id'];

    public function roomCharacter() { return $this->belongsTo(ArenaRoomCharacter::class, 'arena_room_character_id'); }
}
