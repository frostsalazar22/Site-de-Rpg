<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arena_personal_sheets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('arena_board_id')->constrained('arena_boards')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('selection_key', 110);
            $table->json('source_data');
            $table->json('state');
            $table->unsignedBigInteger('version')->default(0);
            $table->timestamps();
            $table->unique(['arena_board_id', 'user_id', 'selection_key'], 'personal_sheet_identity');
        });
        Schema::create('arena_character_selections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('arena_board_id')->constrained('arena_boards')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('selection_key', 110)->nullable();
            $table->timestamps();
            $table->unique(['arena_board_id', 'user_id'], 'character_selection_identity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arena_character_selections');
        Schema::dropIfExists('arena_personal_sheets');
    }
};
