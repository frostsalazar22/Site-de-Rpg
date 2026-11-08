<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaBoard extends Model
{
    protected $fillable = ['session_code', 'master_user_id', 'state', 'version', 'public_id', 'name', 'mode'];

    protected function casts(): array
    {
        return ['state' => 'array', 'version' => 'integer', 'master_user_id' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saved(function (self $board): void {
            if (\Illuminate\Support\Facades\Schema::hasTable('arena_room_characters')) {
                app(\App\Services\ArenaRoomRegistry::class)->sync($board);
            }
        });
    }

    public function members() { return $this->hasMany(ArenaRoomMember::class); }
    public function characters() { return $this->hasMany(ArenaRoomCharacter::class); }
    public function master() { return $this->belongsTo(User::class, 'master_user_id'); }
    public function roomMap() { return $this->hasOne(ArenaRoomMap::class); }

    public static function emptyState(): array
    {
        return ['initialized' => true, 'entities' => [], 'order' => [], 'activeId' => null,
            'turnNumber' => 1, 'map' => ['src' => '', 'name' => 'Somente grid', 'size' => 820, 'grid' => 50]];
    }
}
