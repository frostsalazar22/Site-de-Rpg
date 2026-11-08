<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArenaPersonalSheet extends Model
{
    protected $guarded = ['id'];
    protected $attributes = ['version' => 0];

    protected function casts(): array
    {
        return ['source_data' => 'array', 'state' => 'array', 'version' => 'integer'];
    }
}
