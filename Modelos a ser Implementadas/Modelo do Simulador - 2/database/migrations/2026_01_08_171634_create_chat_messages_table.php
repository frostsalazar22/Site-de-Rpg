<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            $table->string('author_name');
            $table->string('author_avatar')->nullable();

            $table->enum('role', ['player', 'gm'])->default('player');
            $table->enum('type', ['text', 'dice', 'ficha', 'image']);

            $table->text('content')->nullable();
            $table->string('image_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
