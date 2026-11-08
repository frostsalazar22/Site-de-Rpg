<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arena_room_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('arena_board_id')->constrained('arena_boards')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 10); // master ou player, definido pelo servidor.
            $table->timestamps();
            $table->unique(['arena_board_id', 'user_id'], 'arena_member_identity');
        });
        Schema::create('arena_room_maps', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('arena_board_id')->unique()->constrained('arena_boards')->cascadeOnDelete();
            $table->json('settings');
            $table->timestamps();
        });
        Schema::create('arena_room_characters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('arena_board_id')->constrained('arena_boards')->cascadeOnDelete();
            $table->string('entity_id', 100);
            $table->string('source_type', 40);
            $table->string('source_id', 100)->nullable(); // ID da origem; manual e biblioteca têm espaços distintos.
            $table->string('source_origin', 40)->nullable();
            $table->string('name', 100);
            $table->boolean('playable')->default(false);
            $table->foreignId('player_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('entity_data');
            $table->json('source_data')->nullable();
            $table->timestamps();
            $table->unique(['arena_board_id', 'entity_id'], 'arena_room_entity_identity');
        });
        Schema::table('arena_character_selections', function (Blueprint $table): void {
            $table->foreignId('arena_room_character_id')->nullable()->constrained('arena_room_characters')->nullOnDelete();
        });

        // Preserva salas, mapas e atribuições existentes; não depende do navegador.
        DB::table('arena_boards')->orderBy('id')->chunkById(100, function ($boards): void {
            foreach ($boards as $row) {
                $board = \App\Models\ArenaBoard::findOrFail($row->id);
                app(\App\Services\ArenaRoomRegistry::class)->sync($board);
            }
        });
        DB::table('arena_character_selections')->orderBy('id')->chunkById(100, function ($rows): void {
            foreach ($rows as $row) {
                DB::table('arena_room_members')->insertOrIgnore(['arena_board_id' => $row->arena_board_id,
                    'user_id' => $row->user_id, 'role' => 'player', 'created_at' => now(), 'updated_at' => now()]);
                if (str_starts_with($row->selection_key ?? '', 'token-')) {
                    $character = DB::table('arena_room_characters')->where('arena_board_id', $row->arena_board_id)
                        ->where('entity_id', substr($row->selection_key, 6))->where('player_user_id', $row->user_id)->first();
                    if ($character) DB::table('arena_character_selections')->where('id', $row->id)
                        ->update(['arena_room_character_id' => $character->id]);
                }
            }
        });
        // Presença antiga comprova que a conta já havia sido admitida na sala.
        DB::table('online_players')->whereNotNull('user_id')->orderBy('id')->chunkById(100, function ($rows): void {
            foreach ($rows as $row) {
                $board = DB::table('arena_boards')->where('session_code', $row->session_code)->first();
                if ($board && DB::table('users')->where('id', $row->user_id)->exists()) {
                    DB::table('arena_room_members')->insertOrIgnore(['arena_board_id' => $board->id,
                        'user_id' => $row->user_id, 'role' => $board->master_user_id == $row->user_id ? 'master' : 'player',
                        'created_at' => now(), 'updated_at' => now()]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('arena_character_selections', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('arena_room_character_id');
        });
        Schema::dropIfExists('arena_room_characters');
        Schema::dropIfExists('arena_room_maps');
        Schema::dropIfExists('arena_room_members');
    }
};
