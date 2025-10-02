<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Perpustakaan Digital - Sistem Manajemen Perpustakaan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23667eea' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white/90 backdrop-blur-md shadow-sm z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-2 rounded-lg">
                        <i class="fas fa-book-open text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Perpustakaan Digital</h1>
                        <p class="text-xs text-gray-500">Library Management System</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-semibold transition duration-300 flex items-center">
                            <i class="fas fa-home mr-2"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-semibold transition duration-300">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-semibold transition duration-300">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-pattern pt-32 pb-20">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-1/2 mb-12 lg:mb-0">
                    <h1 class="text-5xl lg:text-6xl font-bold text-gray-800 leading-tight mb-6">
                        Kelola Perpustakaan dengan
                        <span class="gradient-text">Lebih Mudah</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8">
                        Sistem manajemen perpustakaan modern yang membantu Anda mengelola koleksi buku, peminjaman, dan pengguna dengan efisien dan terorganisir.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('login') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-bold text-lg transition duration-300 shadow-lg hover:shadow-xl flex items-center justify-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>Masuk Sekarang
                        </a>
                        <a href="#features" class="bg-white hover:bg-gray-50 text-indigo-600 px-8 py-4 rounded-xl font-bold text-lg transition duration-300 shadow-md hover:shadow-lg border-2 border-indigo-600 flex items-center justify-center">
                            <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2 flex justify-center">
                    <div class="relative">
                        <div class="absolute -top-10 -left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
                        <div class="absolute -bottom-10 -right-10 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse" style="animation-delay: 1s;"></div>
                        <div class="relative float-animation">
                            <i class="fas fa-book-reader text-indigo-600 opacity-20" style="font-size: 400px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-600">Solusi lengkap untuk manajemen perpustakaan modern</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="card-hover bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-blue-500 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-book text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Manajemen Buku</h3>
                    <p class="text-gray-600">Kelola koleksi buku dengan mudah. Tambah, edit, hapus, dan kategorikan buku dalam sistem yang terorganisir.</p>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-purple-500 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-exchange-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Peminjaman Digital</h3>
                    <p class="text-gray-600">Sistem peminjaman dan pengembalian buku yang efisien dengan tracking status real-time.</p>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-green-500 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Multi-User Role</h3>
                    <p class="text-gray-600">Sistem role-based access untuk Admin, Penjaga Perpustakaan, dan Siswa dengan hak akses berbeda.</p>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-yellow-500 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Laporan & Statistik</h3>
                    <p class="text-gray-600">Dashboard lengkap dengan statistik dan laporan peminjaman yang dapat difilter berdasarkan tanggal.</p>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-red-500 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-tags text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Kategori Buku</h3>
                    <p class="text-gray-600">Organisir buku berdasarkan kategori untuk memudahkan pencarian dan pengelolaan koleksi.</p>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-2xl shadow-lg">
                    <div class="bg-indigo-500 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-search text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Pencarian Cepat</h3>
                    <p class="text-gray-600">Temukan buku dengan cepat menggunakan fitur pencarian berdasarkan judul, pengarang, atau penerbit.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold text-white mb-6">Siap Memulai?</h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Bergabunglah sekarang dan rasakan kemudahan mengelola perpustakaan dengan sistem modern kami
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-indigo-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-bold text-lg transition duration-300 shadow-lg hover:shadow-xl inline-flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Gratis
                </a>
                <a href="{{ route('login') }}" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-xl font-bold text-lg transition duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </a>
            </div>
            
            <!-- Demo Info -->
            <div class="mt-12 bg-white/10 backdrop-blur-sm rounded-xl p-6 max-w-3xl mx-auto">
                <p class="text-white font-semibold mb-4">Coba dengan Akun Demo:</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-white/20 rounded-lg p-3">
                        <p class="font-bold text-white">Admin</p>
                        <p class="text-white/80 text-xs">admin@perpustakaan.com</p>
                    </div>
                    <div class="bg-white/20 rounded-lg p-3">
                        <p class="font-bold text-white">Penjaga</p>
                        <p class="text-white/80 text-xs">penjaga@perpustakaan.com</p>
                    </div>
                    <div class="bg-white/20 rounded-lg p-3">
                        <p class="font-bold text-white">Siswa</p>
                        <p class="text-white/80 text-xs">siswa@perpustakaan.com</p>
                    </div>
                </div>
                <p class="text-white/80 text-xs mt-3">Password untuk semua akun: <strong>password</strong></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-2 rounded-lg">
                            <i class="fas fa-book-open text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">Perpustakaan Digital</h3>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Sistem manajemen perpustakaan modern yang membantu mengelola koleksi buku dengan efisien.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Fitur Utama</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Manajemen Buku</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Peminjaman Digital</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Laporan & Statistik</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Multi-User Role</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><i class="fas fa-envelope mr-2"></i>info@perpustakaan.com</li>
                        <li><i class="fas fa-phone mr-2"></i>+62 123 4567 890</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2025 Perpustakaan Digital. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>


