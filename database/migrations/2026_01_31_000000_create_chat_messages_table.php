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
            $table->unsignedBigInteger('author_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // Dono da sessão/sala

            $table->enum('role', ['player', 'gm', 'system'])->default('player');
            $table->enum('type', ['text', 'dice', 'ficha', 'image'])->default('text');

            $table->text('content')->nullable();
            $table->string('image_path')->nullable();
            $table->string('session_id')->nullable();

            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
