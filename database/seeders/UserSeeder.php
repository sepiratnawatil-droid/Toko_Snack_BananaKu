<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin SiPerdu',
            'email' => 'admin@siperdu.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Anggota',
            'email' => 'user@siperdu.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}