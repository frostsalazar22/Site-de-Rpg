<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_players', function (Blueprint $table): void {
            $table->id();
            $table->uuid('client_id')->unique();
            $table->string('session_code', 50)->index();
            $table->string('name', 50);
            $table->string('role', 20)->default('jogador');
            $table->timestamp('last_seen_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_players');
    }
};