<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%234f46e5' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-book text-indigo-600 text-3xl"></i>
                    <span class="text-2xl font-bold text-gray-800">Perpustakaan Digital</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-home mr-1"></i>Beranda
                    </a>
                    <a href="{{ route('login') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-all duration-300 shadow-md hover:shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Register Section -->
    <section class="py-20 hero-pattern min-h-screen flex items-center">
        <div class="container mx-auto px-6 pt-20">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Buat Akun Baru</h2>
                    <p class="text-xl text-gray-600">Bergabunglah dengan kami dan nikmati kemudahan perpustakaan digital</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Register Card -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <div class="text-center mb-8">
                            <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-plus text-purple-600 text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800">Daftar</h3>
                            <p class="text-gray-600 mt-2">Isi formulir di bawah untuk membuat akun</p>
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
                        
                        <form method="POST" action="{{ route('register.submit') }}">
                            @csrf
                            
                            <div class="mb-6">
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-4 top-4 text-gray-400"></i>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                           placeholder="Nama lengkap Anda">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="mb-6">
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-4 top-4 text-gray-400"></i>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('email') border-red-500 @enderror"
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
                                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('password') border-red-500 @enderror"
                                           placeholder="Minimal 8 karakter">
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="mb-6">
                                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-4 text-gray-400"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required
                                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                           placeholder="Ketik ulang password">
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-purple-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                            </button>
                        </form>
                        
                        <!-- Already have account -->
                        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                            <p class="text-gray-600">
                                Sudah punya akun? 
                                <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700 font-semibold">
                                    Masuk di sini
                                </a>
                            </p>
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="bg-gradient-to-br from-purple-600 to-indigo-600 rounded-2xl shadow-xl p-8 text-white flex flex-col justify-center">
                        <div class="text-center mb-8">
                            <div class="bg-white bg-opacity-20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-graduation-cap text-4xl"></i>
                            </div>
                            <h3 class="text-3xl font-bold mb-4">Sudah Punya Akun?</h3>
                            <p class="text-purple-100 text-lg">Masuk sekarang dan lanjutkan pengalaman membaca Anda</p>
                        </div>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-2xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-lg">Gratis & Mudah</h4>
                                    <p class="text-purple-100">Pendaftaran gratis tanpa biaya tersembunyi</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-2xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-lg">Akses Penuh</h4>
                                    <p class="text-purple-100">Nikmati semua fitur perpustakaan digital</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-2xl mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-lg">Aman & Terpercaya</h4>
                                    <p class="text-purple-100">Data Anda terlindungi dengan enkripsi</p>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('login') }}" class="bg-white text-purple-600 font-semibold py-3 px-6 rounded-lg hover:bg-purple-50 transition-all duration-300 text-center shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Masuk Sekarang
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
