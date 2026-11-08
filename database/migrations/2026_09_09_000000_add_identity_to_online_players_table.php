<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('online_players', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('owner_key', 64)->nullable()->index();
            $table->index(['session_code', 'last_seen_at'], 'online_players_room_seen_index');
        });
    }

    public function down(): void
    {
        Schema::table('online_players', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropIndex('online_players_room_seen_index');
            $table->dropIndex(['owner_key']);
            $table->dropColumn(['user_id', 'owner_key']);
        });
    }
};
