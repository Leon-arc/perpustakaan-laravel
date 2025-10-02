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
                <i class="fas fa-edit mr-2"></i>Edit Kategori
            </h1>
        </div>
        <p class="text-gray-600">Edit informasi kategori: <strong>{{ $category->nama_kategori }}</strong></p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-md p-8">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div class="mb-6">
                <label for="nama_kategori" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nama_kategori" 
                    id="nama_kategori" 
                    value="{{ old('nama_kategori', $category->nama_kategori) }}"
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
                >{{ old('deskripsi', $category->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                @enderror
                <p class="text-gray-500 text-sm mt-1">
                    <i class="fas fa-info-circle mr-1"></i>Deskripsi membantu pengguna memahami jenis buku dalam kategori ini
                </p>
            </div>

            <!-- Info Buku -->
            @if($category->books_count > 0)
            <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-xl mr-3 mt-1"></i>
                    <div>
                        <h3 class="text-yellow-800 font-semibold mb-1">Perhatian!</h3>
                        <p class="text-yellow-700 text-sm">
                            Kategori ini memiliki <strong>{{ $category->books_count }} buku</strong>. 
                            Perubahan akan mempengaruhi semua buku dalam kategori ini.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Buttons -->
            <div class="flex justify-end gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('categories.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition duration-300">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button 
                    type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-300">
                    <i class="fas fa-save mr-2"></i>Update Kategori
                </button>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
        <div class="flex items-start">
            <i class="fas fa-lightbulb text-blue-500 text-xl mr-3 mt-1"></i>
            <div>
                <h3 class="text-blue-800 font-semibold mb-1">Informasi:</h3>
                <ul class="text-blue-700 text-sm space-y-1">
                    <li>• Kategori dibuat pada: {{ $category->created_at->format('d M Y H:i') }}</li>
                    <li>• Terakhir diupdate: {{ $category->updated_at->format('d M Y H:i') }}</li>
                    <li>• Jumlah buku terkait: {{ $category->books_count }} buku</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
