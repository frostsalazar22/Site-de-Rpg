<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Verificar se a coluna username já existe antes de adicionar
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable()->after('name');
            });
        }

        // Preencher usernames para usuários existentes se não tiverem
        $users = DB::table('users')->whereNull('username')->orWhere('username', '')->get();
        foreach ($users as $user) {
            $username = 'user' . $user->id;
            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }

        // Verificar se o índice único não existe antes de criar
        $indexes = DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_username_unique'");
        if (empty($indexes)) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable(false)->change();
                $table->unique('username');
            });
        }

        // Tornar o campo email opcional se ainda não for
        $columns = DB::select("SHOW COLUMNS FROM users WHERE Field = 'email'");
        if (!empty($columns) && $columns[0]->Null === 'NO') {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email')->nullable()->change();
            });

            // Remover constraint unique do email se existir
            try {
                $emailIndexes = DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_email_unique'");
                if (!empty($emailIndexes)) {
                    Schema::table('users', function (Blueprint $table) {
                        $table->dropUnique(['email']);
                    });
                }
            } catch (Exception $e) {
                // Ignorar se a constraint não existir
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->unique('email');
        });
    }
};
