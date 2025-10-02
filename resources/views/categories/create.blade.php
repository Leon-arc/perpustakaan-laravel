@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center mb-4">
            <a href="{{ route('categories.index') }}" class="text-indigo-600 hover:text-indigo-800 mr-4">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">
                <i class="fas fa-plus-circle mr-2"></i>Tambah Kategori Baru
            </h1>
        </div>
        <p class="text-gray-600">Isi form di bawah untuk menambahkan kategori baru</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-md p-8">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <!-- Nama Kategori -->
            <div class="mb-6">
                <label for="nama_kategori" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nama_kategori" 
                    id="nama_kategori" 
                    value="{{ old('nama_kategori') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('nama_kategori') border-red-500 @enderror"
                    placeholder="Contoh: Fiksi, Non-Fiksi, Teknologi, dll"
                    required
                >
                @error('nama_kategori')
                    <p class="text-red-500 text-sm mt-1">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi <span class="text-gray-400 text-xs">(Opsional)</span>
                </label>
                <textarea 
                    name="deskripsi" 
                    id="deskripsi" 
                    rows="5"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('deskripsi') border-red-500 @enderror"
                    placeholder="Deskripsi kategori buku..."
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                @enderror
                <p class="text-gray-500 text-sm mt-1">
                    <i class="fas fa-info-circle mr-1"></i>Deskripsi membantu pengguna memahami jenis buku dalam kategori ini
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('categories.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition duration-300">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button 
                    type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Kategori
                </button>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
        <div class="flex items-start">
            <i class="fas fa-lightbulb text-blue-500 text-xl mr-3 mt-1"></i>
            <div>
                <h3 class="text-blue-800 font-semibold mb-1">Tips:</h3>
                <ul class="text-blue-700 text-sm space-y-1">
                    <li>• Gunakan nama kategori yang jelas dan mudah dipahami</li>
                    <li>• Hindari duplikasi nama kategori yang sudah ada</li>
                    <li>• Deskripsi membantu pengguna memahami isi kategori</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
