<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'author_name',
        'author_avatar',
        'role',
        'type',
        'content',
        'image_path',
    ];
}
