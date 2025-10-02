# 📚 Sistem Manajemen Perpustakaan Laravel

Aplikasi web modern untuk manajemen data buku perpustakaan dengan fitur CRUD lengkap, dibangun menggunakan Laravel dan Tailwind CSS.

## ✨ Fitur Utama

### 🔧 Fitur CRUD
- ✅ **Create**: Tambah buku baru dengan validasi lengkap
- ✅ **Read**: Tampilkan daftar buku dengan pagination (10 per halaman)
- ✅ **Update**: Edit informasi buku
- ✅ **Delete**: Hapus data buku dengan konfirmasi

### 🎯 Fitur Bonus
- 🔍 **Pencarian**: Cari buku berdasarkan judul atau pengarang
- 📄 **Pagination**: Navigasi halaman yang mudah (10 buku per halaman)
- 📊 **Statistik Dashboard**: 
  - Total buku dalam koleksi
  - Total stok keseluruhan
  - Statistik buku per tahun terbit
- 🎨 **UI/UX Modern**: Desain responsif dengan Tailwind CSS
- 🔔 **Notifikasi**: Alert sukses/error yang informatif

## 🗄️ Struktur Database

### Tabel: `books`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | BIGINT | Primary Key, Auto Increment |
| judul | VARCHAR(255) | Judul buku |
| pengarang | VARCHAR(255) | Nama pengarang |
| penerbit | VARCHAR(255) | Nama penerbit |
| tahun_terbit | INTEGER | Tahun terbit (1900 - sekarang) |
| isbn | VARCHAR(20) | Kode ISBN (Unique) |
| jumlah | INTEGER | Jumlah stok (minimal 1) |
| sinopsis | TEXT | Sinopsis/deskripsi buku |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update terakhir |

### Tabel: `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | BIGINT | Primary Key, Auto Increment |
| name | VARCHAR(255) | Nama user |
| email | VARCHAR(255) | Email (Unique) |
| password | VARCHAR(255) | Password (Hashed) |
| role | ENUM | Admin, Penjaga Perpustakaan, Siswa |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update terakhir |

## 🚀 Instalasi & Setup

### Prasyarat
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- XAMPP (atau web server lainnya)
- Node.js & NPM (opsional untuk asset compilation)

### Langkah 1: Clone atau Download Project
```bash
cd c:\xampp\htdocs
git clone <repository-url> perpustakaan-laravel
# atau ekstrak file zip ke folder perpustakaan-laravel
```

### Langkah 2: Install Dependencies
```bash
cd perpustakaan-laravel
composer install
```

### Langkah 3: Konfigurasi Environment
```bash
# Copy file .env.example
copy .env.example .env

# Generate application key
php artisan key:generate
```

### Langkah 4: Konfigurasi Database
Buka file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 5: Buat Database
```sql
CREATE DATABASE perpustakaan_laravel;
```

### Langkah 6: Migrasi Database & Seeding
```bash
php artisan migrate:fresh --seed
```

### Langkah 7: Jalankan Development Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://127.0.0.1:8000**

## 📁 Struktur File Project

```
perpustakaan-laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── BookController.php      # Controller CRUD Buku
│   ├── Models/
│   │   ├── Book.php                    # Model Buku
│   │   └── User.php                    # Model User (dengan role)
│   └── Providers/
│       └── AppServiceProvider.php      # Service Provider (Tailwind Pagination)
│
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php         # Migration Users
│   │   └── 2025_10_02_002302_create_books_table.php         # Migration Books
│   └── seeders/
│       ├── BookSeeder.php              # Seeder untuk data buku
│       └── DatabaseSeeder.php          # Main seeder
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php           # Layout utama dengan sidebar
│       └── books/
│           ├── index.blade.php         # Halaman daftar buku
│           ├── create.blade.php        # Form tambah buku
│           └── edit.blade.php          # Form edit buku
│
├── routes/
│   └── web.php                         # Route definitions
│
├── .env                                # Environment configuration
├── composer.json                       # PHP dependencies
└── README.md                           # Dokumentasi ini
```

## 🎨 Tampilan UI

### Dashboard / Daftar Buku
- **Sidebar navigasi** di sebelah kiri dengan menu utama
- **Statistik cards** menampilkan total buku, stok, dan tahun terbaru
- **Grafik statistik** buku per tahun terbit
- **Search bar** untuk pencarian cepat
- **Tabel responsif** dengan aksi edit & hapus
- **Pagination** di bagian bawah tabel

### Form Tambah/Edit Buku
- **Form yang terorganisir** dengan grid layout
- **Icon indikator** untuk setiap field
- **Validasi real-time** dengan pesan error yang jelas
- **Informasi bantuan** di bagian bawah form

### Desain
- **Modern & Minimalis**: Clean design dengan fokus pada konten
- **Elegant Color Scheme**: Gradient indigo untuk branding
- **Fully Responsive**: Bekerja sempurna di desktop, tablet, dan mobile
- **Smooth Animations**: Hover effects dan transitions yang halus
- **Font Awesome Icons**: Icon set yang lengkap dan konsisten

## 📝 Validasi Form

Semua input divalidasi dengan aturan berikut:

| Field | Validasi |
|-------|----------|
| Judul | Required, String, Max 255 karakter |
| Pengarang | Required, String, Max 255 karakter |
| Penerbit | Required, String, Max 255 karakter |
| Tahun Terbit | Required, Integer, Min: 1900, Max: Tahun sekarang |
| ISBN | Required, String, Max 20 karakter, Unique |
| Jumlah | Required, Integer, Min: 1 |
| Sinopsis | Required, String |

## 🔐 User Roles

Sistem mendukung 3 role pengguna:

1. **Admin**: Akses penuh ke semua fitur
2. **Penjaga Perpustakaan**: Mengelola koleksi buku
3. **Siswa**: Melihat katalog buku

### Default Users (setelah seeding):
| Email | Password | Role |
|-------|----------|------|
| admin@perpustakaan.com | password | Admin |
| penjaga@perpustakaan.com | password | Penjaga Perpustakaan |
| siswa@perpustakaan.com | password | Siswa |

## 🛠️ Teknologi yang Digunakan

- **Laravel 10.x**: PHP Framework
- **PHP 8.1+**: Server-side language
- **MySQL**: Database
- **Tailwind CSS 3.x**: Utility-first CSS framework (via CDN)
- **Font Awesome 6.x**: Icon library
- **Blade**: Laravel templating engine

## 📚 Routes

| Method | URI | Nama Route | Aksi |
|--------|-----|------------|------|
| GET | / | - | Redirect ke books.index |
| GET | /books | books.index | Tampil daftar buku |
| GET | /books/create | books.create | Form tambah buku |
| POST | /books | books.store | Simpan buku baru |
| GET | /books/{book}/edit | books.edit | Form edit buku |
| PUT/PATCH | /books/{book} | books.update | Update buku |
| DELETE | /books/{book} | books.destroy | Hapus buku |

## 🧪 Testing

### Manual Testing
1. Buka browser dan akses `http://127.0.0.1:8000`
2. Test fitur pencarian dengan keyword
3. Test pagination dengan navigate antar halaman
4. Test CRUD operations:
   - Tambah buku baru
   - Edit buku existing
   - Hapus buku

### Data Sample
Setelah seeding, database akan terisi dengan 12 buku Indonesia populer dan 3 user sample.

## 🐛 Troubleshooting

### Error: Database connection refused
- Pastikan MySQL/MariaDB sudah running
- Check kredensial database di file `.env`
- Pastikan database `perpustakaan_laravel` sudah dibuat

### Error: Class not found
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Error: Application key not set
```bash
php artisan key:generate
```

### CSS tidak muncul
- Pastikan Tailwind CSS CDN sudah terload (check internet connection)
- Clear browser cache

## 📖 Penggunaan

### Menambah Buku Baru
1. Klik tombol "Tambah Buku Baru" di dashboard
2. Isi semua field yang required (bertanda *)
3. Klik "Simpan Buku"
4. Buku akan muncul di daftar

### Mencari Buku
1. Gunakan search bar di bagian atas tabel
2. Ketik judul atau nama pengarang
3. Tekan Enter atau tunggu auto-submit

### Mengedit Buku
1. Klik tombol kuning (Edit) di kolom Aksi
2. Ubah informasi yang diperlukan
3. Klik "Update Buku"

### Menghapus Buku
1. Klik tombol merah (Hapus) di kolom Aksi
2. Konfirmasi penghapusan
3. Buku akan dihapus dari database

## 🎓 Credit

Dibuat dengan ❤️ menggunakan Laravel & Tailwind CSS

## 📄 License

Open source - silakan digunakan untuk pembelajaran.

---

**Happy Coding! 🚀**
