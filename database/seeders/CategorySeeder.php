<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Fiksi', 'deskripsi' => 'Buku cerita fiksi, novel, dan karya sastra'],
            ['nama_kategori' => 'Non-Fiksi', 'deskripsi' => 'Buku berdasarkan fakta dan kejadian nyata'],
            ['nama_kategori' => 'Teknologi', 'deskripsi' => 'Buku tentang teknologi, programming, dan IT'],
            ['nama_kategori' => 'Sejarah', 'deskripsi' => 'Buku sejarah dan peristiwa masa lalu'],
            ['nama_kategori' => 'Biografi', 'deskripsi' => 'Kisah hidup tokoh-tokoh terkenal'],
            ['nama_kategori' => 'Sains', 'deskripsi' => 'Buku ilmu pengetahuan dan penelitian'],
            ['nama_kategori' => 'Pendidikan', 'deskripsi' => 'Buku pelajaran dan materi edukasi'],
            ['nama_kategori' => 'Agama', 'deskripsi' => 'Buku keagamaan dan spiritualitas'],
            ['nama_kategori' => 'Ekonomi & Bisnis', 'deskripsi' => 'Buku tentang ekonomi, bisnis, dan manajemen'],
            ['nama_kategori' => 'Anak-anak', 'deskripsi' => 'Buku cerita dan edukasi untuk anak-anak'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
