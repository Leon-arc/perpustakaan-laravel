@extends('layouts.app')

@section('title', 'Dashboard - Perpustakaan')
@section('header', 'Dashboard')
@section('subheader', 'Ringkasan sistem manajemen perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Main Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Books -->
        <div class="card-hover bg-gradient-to-br from-indigo-500 to-indigo-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium mb-1">Total Buku</p>
                    <h3 class="text-4xl font-bold">{{ $totalBooks }}</h3>
                    <p class="text-indigo-100 text-xs mt-2">{{ $totalStock }} stok tersedia</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-book text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="card-hover bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium mb-1">Total Kategori</p>
                    <h3 class="text-4xl font-bold">{{ $totalCategories }}</h3>
                    <p class="text-purple-100 text-xs mt-2">Kategori buku</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-tags text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="card-hover bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium mb-1">Total Pengguna</p>
                    <h3 class="text-4xl font-bold">{{ $totalUsers }}</h3>
                    <p class="text-green-100 text-xs mt-2">Terdaftar di sistem</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-users text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Borrowings -->
        <div class="card-hover bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium mb-1">Total Peminjaman</p>
                    <h3 class="text-4xl font-bold">{{ $totalBorrowings }}</h3>
                    <p class="text-orange-100 text-xs mt-2">Semua transaksi</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-full">
                    <i class="fas fa-exchange-alt text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Borrowing Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Sedang Dipinjam</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $activeBorrowings }}</h3>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    <i class="fas fa-book-reader text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Sudah Dikembalikan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $returnedBorrowings }}</h3>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Terlambat</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $overdueBorrowings }}</h3>
                </div>
                <div class="bg-red-100 p-4 rounded-full">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Books by Category Chart -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                Buku Per Kategori (Top 5)
            </h3>
            <div class="space-y-3">
                @foreach($booksByCategory as $category)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700">{{ $category->nama_kategori }}</span>
                        <span class="text-gray-600">{{ $category->books_count }} buku</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-3 rounded-full transition-all duration-500" 
                             style="width: {{ $totalBooks > 0 ? ($category->books_count / $totalBooks) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Books by Year -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>
                Buku Per Tahun Terbit
            </h3>
            <div class="grid grid-cols-3 gap-4">
                @foreach($booksByYear as $stat)
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg p-4 text-center">
                    <p class="text-2xl font-bold text-indigo-600">{{ $stat->total }}</p>
                    <p class="text-sm text-gray-600">Tahun {{ $stat->tahun_terbit }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Popular Books -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-fire text-yellow-300 mr-2"></i>
                    Buku Paling Populer
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($popularBooks as $book)
                    <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-book text-indigo-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 truncate">{{ $book->judul }}</p>
                            <p class="text-sm text-gray-500">{{ $book->pengarang }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-indigo-100 text-indigo-800">
                                {{ $book->borrowings_count }} peminjaman
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data peminjaman</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Borrowings -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    Peminjaman Terbaru
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentBorrowings as $borrowing)
                    <div class="flex items-start space-x-4 p-3 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-green-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800">{{ $borrowing->user->name }}</p>
                            <p class="text-sm text-gray-600 truncate">{{ $borrowing->book->judul }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $borrowing->tanggal_pinjam->format('d M Y') }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            @if($borrowing->status == 'Dipinjam')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                    Dipinjam
                                </span>
                            @elseif($borrowing->status == 'Dikembalikan')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    Dikembalikan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                    Terlambat
                                </span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada peminjaman</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Books -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-star mr-2"></i>
                Buku Terbaru
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($latestBooks as $book)
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-4 hover:shadow-lg transition duration-200">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-book text-purple-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2">{{ $book->judul }}</h4>
                        <p class="text-xs text-gray-600 mb-2">{{ $book->pengarang }}</p>
                        @if($book->category)
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                            {{ $book->category->nama_kategori }}
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-white mb-4">Akses Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('books.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center text-white transition duration-200">
                <i class="fas fa-book text-3xl mb-2"></i>
                <p class="font-semibold">Daftar Buku</p>
            </a>
            @if(auth()->user()->isAdmin() || auth()->user()->isPustakawan())
            <a href="{{ route('borrowings.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center text-white transition duration-200">
                <i class="fas fa-exchange-alt text-3xl mb-2"></i>
                <p class="font-semibold">Peminjaman</p>
            </a>
            <a href="{{ route('borrowings.report') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center text-white transition duration-200">
                <i class="fas fa-chart-line text-3xl mb-2"></i>
                <p class="font-semibold">Laporan</p>
            </a>
            @endif
            @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm rounded-lg p-4 text-center text-white transition duration-200">
                <i class="fas fa-users text-3xl mb-2"></i>
                <p class="font-semibold">Kelola User</p>
            </a>
            @endif
        </div>
    </div>
</div>
@endsection
