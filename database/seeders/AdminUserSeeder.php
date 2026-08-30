<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin athmin
        User::firstOrCreate(
            ['email' => 'athmin@gmail.com'],
            [
                'name' => 'athmin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Admin cipher
        User::firstOrCreate(
            ['email' => 'cipher@gmail.com'],
            [
                'name' => 'Cipher',
                'password' => Hash::make('cipher'),
                'role' => 'admin',
            ]
        );

        // User orang tua demo
        User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Orang Tua',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}
