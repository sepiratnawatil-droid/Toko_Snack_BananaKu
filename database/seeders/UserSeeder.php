<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()
            ->whereIn('email', ['admin.bananaku@gmail.com', 'admin@bananaku.test'])
            ->orderByRaw('CASE WHEN email = ? THEN 0 ELSE 1 END', ['admin.bananaku@gmail.com'])
            ->first() ?? new User();

        $admin->fill([
            'name' => 'Admin BananaKu',
            'email' => 'admin.bananaku@gmail.com',
            'password' => 'admin123',
            'role' => 'admin',
        ])->save();

        User::updateOrCreate([
            'email' => 'user@bananaku.test',
        ], [
            'name' => 'Pelanggan BananaKu',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}