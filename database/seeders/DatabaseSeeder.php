<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);

        // User Biasa
        User::create([
            'name' => 'User Perpustakaan',
            'email' => 'user@perpus.com',
            'password' => bcrypt('user123'),
            'role' => 'user'
        ]);
    }
}
