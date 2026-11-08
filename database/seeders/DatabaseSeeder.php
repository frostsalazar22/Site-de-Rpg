<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $temporaryAdminUsername = env('TEMP_ADMIN_USER', 'ADM');
        $temporaryAdminPassword = env('TEMP_ADMIN_PASSWORD', 'Henrique#22');

        User::updateOrCreate([
            'username' => $temporaryAdminUsername,
        ], [
            'name' => 'Administrador Temporário',
            'nickname' => $temporaryAdminUsername,
            'email' => 'admin@local.test',
            'password' => Hash::make($temporaryAdminPassword),
            'role' => 'mestre',
        ]);
    }
}
