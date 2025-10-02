<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Sistem Manajemen Perpustakaan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-link {
            transition: all 0.3s ease;
        }
        
        .sidebar-link:hover {
            transform: translateX(5px);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Line clamp utilities */
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-indigo-900 to-indigo-800 text-white fixed h-screen">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <i class="fas fa-book-open text-3xl text-indigo-300"></i>
                    <div>
                        <h1 class="text-xl font-bold">Perpustakaan</h1>
                        <p class="text-xs text-indigo-300">Digital Library</p>
                    </div>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-700' : 'hover:bg-indigo-700' }}">
                        <i class="fas fa-home w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('books.index') }}" class="sidebar-link flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('books.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700' }}">
                        <i class="fas fa-book w-5"></i>
                        <span>Daftar Buku</span>
                    </a>
                    
                    @auth
                        @if(auth()->user()->isAdmin() || auth()->user()->isPustakawan())
                        <a href="{{ route('borrowings.index') }}" class="sidebar-link flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('borrowings.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700' }}">
                            <i class="fas fa-exchange-alt w-5"></i>
                            <span>Peminjaman</span>
                        </a>
                        <a href="{{ route('borrowings.report') }}" class="sidebar-link flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('borrowings.report') ? 'bg-indigo-700' : 'hover:bg-indigo-700' }}">
                            <i class="fas fa-chart-line w-5"></i>
                            <span>Laporan</span>
                        </a>
                        @endif
                        
                        @if(auth()->user()->isAdmin())
                        <div class="pt-4 mt-4 border-t border-indigo-700">
                            <p class="text-indigo-300 text-xs font-semibold mb-2 px-3">ADMIN MENU</p>
                            <a href="{{ route('users.index') }}" class="sidebar-link flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('users.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700' }}">
                                <i class="fas fa-users w-5"></i>
                                <span>Kelola User</span>
                            </a>
                            <a href="{{ route('categories.index') }}" class="sidebar-link flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('categories.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700' }}">
                                <i class="fas fa-tags w-5"></i>
                                <span>Kelola Kategori</span>
                            </a>
                        </div>
                        @endif
                    @endauth
                </nav>
            </div>
            
            @auth
            <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-indigo-700">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-indigo-300">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-indigo-700 hover:bg-indigo-600 text-white text-sm py-2 rounded-lg transition duration-200">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64">
            <!-- Header -->
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-8 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">@yield('header', 'Dashboard')</h2>
                            <p class="text-sm text-gray-500">@yield('subheader', 'Selamat datang di sistem manajemen perpustakaan')</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">{{ date('d F Y') }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-8">
                <!-- Alerts -->
                @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg animate-pulse">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <p class="text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
