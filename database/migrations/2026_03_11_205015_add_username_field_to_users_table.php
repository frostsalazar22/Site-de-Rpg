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
        $driver = DB::getDriverName();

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
        if ($driver === 'mysql') {
            $indexes = DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_username_unique'");
            if (empty($indexes)) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('username')->nullable(false)->change();
                    $table->unique('username');
                });
            }
        } else {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('username')->nullable(false)->change();
                    $table->unique('username');
                });
            } catch (\Throwable $e) {
                // Ignorar se já existir ou se o driver não suportar alteração.
            }
        }

        // Tornar o campo email opcional se ainda não for
        if ($driver === 'mysql') {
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
                } catch (\Throwable $e) {
                    // Ignorar se a constraint não existir
                }
            }
        } else {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('email')->nullable()->change();
                });
            } catch (\Throwable $e) {
                // Ignorar se o driver não suportar alteração.
            }

            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropUnique(['email']);
                });
            } catch (\Throwable $e) {
                // Ignorar se a constraint não existir.
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                try {
                    $table->dropUnique(['username']);
                } catch (\Throwable $e) {
                    // Ignorar se índice não existir.
                }

                $table->dropColumn('username');
            }
        });

        if ($driver === 'mysql') {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email')->nullable(false)->change();
                $table->unique('email');
            });
        } else {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('email')->nullable(false)->change();
                });
            } catch (\Throwable $e) {
                // Ignorar se driver não suportar alteração da coluna.
            }

            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->unique('email');
                });
            } catch (\Throwable $e) {
                // Ignorar se índice já existir.
            }
        }
    }
};
