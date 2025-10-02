<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'category_id' => 1,
                'judul' => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'isbn' => '979-3062-79-7',
                'jumlah' => 15,
                'sinopsis' => 'Novel tentang perjuangan 10 anak dari keluarga miskin yang bersekolah di sebuah sekolah Muhammadiyah di Belitung.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Bumi Manusia',
                'pengarang' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'isbn' => '979-8250-81-X',
                'jumlah' => 10,
                'sinopsis' => 'Novel pertama dari Tetralogi Buru yang menceritakan kehidupan Minke, seorang pribumi Jawa yang mengenyam pendidikan Eropa.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Perahu Kertas',
                'pengarang' => 'Dee Lestari',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2009,
                'isbn' => '978-979-1227-58-0',
                'jumlah' => 8,
                'sinopsis' => 'Novel romantis tentang dua anak muda yang saling jatuh cinta namun memiliki impian yang berbeda.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Sang Pemimpi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2006,
                'isbn' => '979-3062-47-9',
                'jumlah' => 12,
                'sinopsis' => 'Sekuel dari Laskar Pelangi yang menceritakan perjuangan tiga sahabat mengejar mimpi mereka.',
            ],
            [
                'category_id' => 7,
                'judul' => 'Negeri 5 Menara',
                'pengarang' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2009,
                'isbn' => '978-979-22-4768-6',
                'jumlah' => 20,
                'sinopsis' => 'Novel inspiratif tentang perjuangan santri di sebuah pesantren modern di Jawa Timur.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Cantik Itu Luka',
                'pengarang' => 'Eka Kurniawan',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2002,
                'isbn' => '979-655-258-5',
                'jumlah' => 7,
                'sinopsis' => 'Novel epik yang menggabungkan realisme magis dengan sejarah Indonesia modern.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Ronggeng Dukuh Paruk',
                'pengarang' => 'Ahmad Tohari',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 1982,
                'isbn' => '979-403-816-5',
                'jumlah' => 6,
                'sinopsis' => 'Trilogi yang menceritakan kehidupan seorang ronggeng bernama Srintil di sebuah dukuh terpencil.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh',
                'pengarang' => 'Dee Lestari',
                'penerbit' => 'Truedee Pustaka Sejati',
                'tahun_terbit' => 2001,
                'isbn' => '979-95958-0-3',
                'jumlah' => 9,
                'sinopsis' => 'Novel yang mengeksplorasi cinta, sains, filosofi, dan seni dalam narasi yang unik.',
            ],
            [
                'category_id' => 8,
                'judul' => 'Ayat-Ayat Cinta',
                'pengarang' => 'Habiburrahman El Shirazy',
                'penerbit' => 'Republika',
                'tahun_terbit' => 2004,
                'isbn' => '979-3338-55-3',
                'jumlah' => 18,
                'sinopsis' => 'Novel islami yang menceritakan kisah cinta seorang mahasiswa Indonesia di Mesir.',
            ],
            [
                'category_id' => 4,
                'judul' => 'Pulang',
                'pengarang' => 'Leila S. Chudori',
                'penerbit' => 'Kepustakaan Populer Gramedia',
                'tahun_terbit' => 2012,
                'isbn' => '978-979-91-0329-9',
                'jumlah' => 11,
                'sinopsis' => 'Novel tentang pengalaman eksil politik pasca peristiwa 1965 di Indonesia.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Tenggelamnya Kapal Van Der Wijck',
                'pengarang' => 'Hamka',
                'penerbit' => 'Balai Pustaka',
                'tahun_terbit' => 1939,
                'isbn' => '979-407-023-2',
                'jumlah' => 14,
                'sinopsis' => 'Novel klasik tentang kisah cinta tragis antara Zainuddin dan Hayati yang terhalang adat.',
            ],
            [
                'category_id' => 1,
                'judul' => 'Orang-Orang Biasa',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2019,
                'isbn' => '978-602-291-598-2',
                'jumlah' => 13,
                'sinopsis' => 'Novel tentang perjuangan orang-orang biasa yang memiliki mimpi luar biasa.',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
