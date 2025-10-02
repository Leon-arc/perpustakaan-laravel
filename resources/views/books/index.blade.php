@extends('layouts.app')

@section('title', 'Daftar Buku - Perpustakaan')
@section('header', 'Daftar Buku')
@section('subheader', 'Jelajahi dan kelola koleksi buku perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Search and Filters -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="GET" action="{{ route('books.index') }}" class="space-y-4">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari berdasarkan judul, pengarang, atau penerbit..." 
                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                </div>
                
                <div class="w-full md:w-64">
                    <select name="category" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <button type="submit" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 whitespace-nowrap">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                
                @if(auth()->user()->isAdmin() || auth()->user()->isPustakawan())
                <a href="{{ route('books.create') }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2 transition duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Buku</span>
                </a>
                @endif
            </div>
            
            @if(request('search') || request('category'))
            <div class="flex items-center justify-between bg-gray-50 px-4 py-2 rounded-lg">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-filter mr-2"></i>
                    Filter aktif: 
                    @if(request('search'))
                        <span class="font-semibold">"{{ request('search') }}"</span>
                    @endif
                    @if(request('category'))
                        <span class="font-semibold">Kategori: {{ $categories->find(request('category'))->nama_kategori }}</span>
                    @endif
                </p>
                <a href="{{ route('books.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">
                    <i class="fas fa-times-circle mr-1"></i>Hapus Filter
                </a>
            </div>
            @endif
        </form>
    </div>

    <!-- Books Grid -->
    <div class="space-y-6">
        @forelse($books as $book)
            @if($loop->first || ($loop->iteration - 1) % 4 == 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @endif
            
            <!-- Book Card -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                <!-- Book Cover -->
                <div class="h-48 flex items-center justify-center relative overflow-hidden {{ $book->cover_image ? 'bg-gray-100' : 'bg-gradient-to-br from-indigo-500 to-purple-600' }}">
                    @if($book->cover_image)
                        <img src="{{ asset('images/books/' . $book->cover_image) }}" 
                             alt="{{ $book->judul }}" 
                             class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-book text-white text-6xl opacity-50"></i>
                    @endif
                    @if($book->category)
                    <span class="absolute top-3 right-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white text-indigo-600 shadow-md">
                        <i class="fas fa-tag mr-1"></i>{{ $book->category->nama_kategori }}
                    </span>
                    @endif
                    <span class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $book->jumlah > 5 ? 'bg-green-500' : 'bg-yellow-500' }} text-white shadow-md">
                        <i class="fas fa-box mr-1"></i>{{ $book->jumlah }}
                    </span>
                </div>
                
                <!-- Book Info -->
                <div class="p-5">
                    <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2 h-14">{{ $book->judul }}</h3>
                    
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-user-edit w-5 text-indigo-500"></i>
                            <span class="ml-2 truncate">{{ $book->pengarang }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-building w-5 text-indigo-500"></i>
                            <span class="ml-2 truncate">{{ $book->penerbit }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt w-5 text-indigo-500"></i>
                                <span class="ml-2">{{ $book->tahun_terbit }}</span>
                            </div>
                            <div class="text-xs font-mono text-gray-400">{{ $book->isbn }}</div>
                        </div>
                    </div>
                    
                    <!-- Sinopsis Preview -->
                    @if($book->sinopsis)
                    <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ Str::limit($book->sinopsis, 80) }}</p>
                    @endif
                    
                    <!-- Action Buttons -->
                    @if(auth()->user()->isAdmin() || auth()->user()->isPustakawan())
                    <div class="flex gap-2 pt-4 border-t border-gray-100">
                        <a href="{{ route('books.edit', $book) }}" 
                           class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200 text-center text-sm font-semibold">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200 text-sm font-semibold">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="pt-4 border-t border-gray-100">
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition duration-200 text-sm font-semibold">
                            <i class="fas fa-info-circle mr-1"></i>Detail
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            
            @if($loop->last || $loop->iteration % 4 == 0)
                </div>
            @endif
        @empty
            <div class="bg-white rounded-xl shadow-md p-16 text-center">
                <i class="fas fa-book-open text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg font-medium">Tidak ada data buku</p>
                <p class="text-gray-400 text-sm mt-1">Mulai tambahkan buku baru ke perpustakaan</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($books->hasPages())
    <div class="bg-white rounded-xl shadow-md px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $books->firstItem() }} - {{ $books->lastItem() }} dari {{ $books->total() }} buku
            </div>
            <div>
                {{ $books->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
