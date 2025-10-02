<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk - Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .hero-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23667eea' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white/90 backdrop-blur-md shadow-sm z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('welcome') }}" class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-2 rounded-lg">
                        <i class="fas fa-book-open text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Perpustakaan Digital</h1>
                        <p class="text-xs text-gray-500">Library Management System</p>
                    </div>
                </a>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('welcome') }}" class="text-gray-600 hover:text-indigo-600 font-semibold transition duration-300">
                        <i class="fas fa-home mr-1"></i>Beranda
                    </a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-semibold transition duration-300">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login & Register Section -->
    <section class="py-20 hero-pattern min-h-screen flex items-center">
        <div class="container mx-auto px-6 pt-20">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Masuk ke Akun Anda</h2>
                    <p class="text-xl text-gray-600">Selamat datang kembali! Silakan masuk untuk melanjutkan</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Login Card -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <div class="text-center mb-8">
                            <div class="bg-indigo-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-sign-in-alt text-indigo-600 text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800">Masuk</h3>
                            <p class="text-gray-600 mt-2">Sudah punya akun? Masuk sekarang</p>
                        </div>
                        
                        @if ($errors->any())
                            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <span class="font-semibold">Terjadi kesalahan!</span>
                                </div>
                                <ul class="mt-2 ml-6 list-disc text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-6">
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-4 top-4 text-gray-400"></i>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('email') border-red-500 @enderror"
                                           placeholder="nama@email.com">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="mb-6">
                                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-4 text-gray-400"></i>
                                    <input type="password" name="password" id="password" required
                                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('password') border-red-500 @enderror"
                                           placeholder="Masukkan password">
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="flex items-center justify-between mb-6">
                                <label class="flex items-center">
                                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-700">
                                        Lupa Password?
                                    </a>
                                @endif
                            </div>
                            
                            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                            </button>
                        </form>
                        
                        <!-- Demo Accounts -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-4 text-center font-semibold">Akun Demo:</p>
                            <div class="space-y-3">
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-blue-800"><i class="fas fa-user-shield mr-1"></i> Admin</p>
                                            <p class="text-xs text-blue-600">admin@perpustakaan.com</p>
                                        </div>
                                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">password</span>
                                    </div>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-green-800"><i class="fas fa-user-tie mr-1"></i> Penjaga</p>
                                            <p class="text-xs text-green-600">penjaga@perpustakaan.com</p>
                                        </div>
                                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">password</span>
                                    </div>
                                </div>
                                <div class="bg-purple-50 border border-purple-200 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-purple-800"><i class="fas fa-user-graduate mr-1"></i> Siswa</p>
                                            <p class="text-xs text-purple-600">siswa@perpustakaan.com</p>
                                        </div>
                                        <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">password</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-8 text-white flex flex-col justify-center">
                        <div class="text-center mb-8">
                            <div class="bg-white bg-opacity-20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-book-reader text-4xl"></i>
                            </div>
                            <h3 class="text-3xl font-bold mb-4">Belum Punya Akun?</h3>
                            <p class="text-indigo-100 text-lg">Daftar sekarang dan nikmati kemudahan dalam mengelola perpustakaan digital</p>
                        </div>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-2xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-lg">Akses Koleksi Lengkap</h4>
                                    <p class="text-indigo-100">Ribuan buku tersedia untuk Anda</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-2xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-lg">Peminjaman Mudah</h4>
                                    <p class="text-indigo-100">Sistem peminjaman yang cepat dan efisien</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-2xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-lg">Notifikasi Real-time</h4>
                                    <p class="text-indigo-100">Dapatkan pemberitahuan tentang buku favorit Anda</p>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('register') }}" class="bg-white text-indigo-600 font-semibold py-3 px-6 rounded-lg hover:bg-indigo-50 transition-all duration-300 text-center shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2025 Perpustakaan Digital. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>
