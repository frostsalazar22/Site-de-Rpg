<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('jogador')->after('avatar'); // mestre ou jogador
            $table->boolean('notifications')->default(true)->after('role');
            $table->boolean('sounds')->default(true)->after('notifications');
            $table->boolean('dark_mode')->default(true)->after('sounds');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'notifications', 'sounds', 'dark_mode']);
        });
    }
};
