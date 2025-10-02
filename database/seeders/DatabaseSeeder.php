<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create categories first
        $this->call([
            CategorySeeder::class,
        ]);

        // Create sample users with different roles
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'Admin',
        ]);

        \App\Models\User::create([
            'name' => 'Penjaga Perpustakaan',
            'email' => 'penjaga@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'Penjaga Perpustakaan',
        ]);

        \App\Models\User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'Siswa',
        ]);

        // Create more students for testing
        for ($i = 1; $i <= 5; $i++) {
            \App\Models\User::create([
                'name' => "Siswa $i",
                'email' => "siswa$i@perpustakaan.com",
                'password' => bcrypt('password'),
                'role' => 'Siswa',
            ]);
        }

        // Seed books
        $this->call([
            BookSeeder::class,
        ]);
    }
}
