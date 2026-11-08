<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arena_boards', function (Blueprint $table): void {
            $table->uuid('public_id')->nullable()->unique();
            $table->string('name', 100)->default('Mesa de RPG');
            $table->string('mode', 10)->default('code');
        });
        // Preserva os códigos e o progresso das salas antigas.
        DB::table('arena_boards')->orderBy('id')->each(function ($board): void {
            DB::table('arena_boards')->where('id', $board->id)->update([
                'public_id' => (string) Str::uuid(),
                'mode' => str_starts_with($board->session_code, 'SOLO-') ? 'alone' : 'code',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('arena_boards', function (Blueprint $table): void {
            $table->dropUnique(['public_id']);
            $table->dropColumn(['public_id', 'name', 'mode']);
        });
    }
};
