@extends('layouts.app')

@section('title', 'Edit Buku - Perpustakaan')
@section('header', 'Edit Buku')
@section('subheader', 'Perbarui informasi buku')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-8">
            <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Judul -->
                    <div class="md:col-span-2">
                        <label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-book text-indigo-600 mr-2"></i>Judul Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul', $book->judul) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('judul') border-red-500 @enderror"
                               placeholder="Masukkan judul buku">
                        @error('judul')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Pengarang -->
                    <div>
                        <label for="pengarang" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user-edit text-indigo-600 mr-2"></i>Pengarang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="pengarang" id="pengarang" value="{{ old('pengarang', $book->pengarang) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('pengarang') border-red-500 @enderror"
                               placeholder="Nama pengarang">
                        @error('pengarang')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label for="penerbit" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-building text-indigo-600 mr-2"></i>Penerbit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit', $book->penerbit) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('penerbit') border-red-500 @enderror"
                               placeholder="Nama penerbit">
                        @error('penerbit')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Tahun Terbit -->
                    <div>
                        <label for="tahun_terbit" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>Tahun Terbit <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}"
                               min="1900" max="{{ date('Y') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('tahun_terbit') border-red-500 @enderror"
                               placeholder="Contoh: {{ date('Y') }}">
                        @error('tahun_terbit')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- ISBN -->
                    <div>
                        <label for="isbn" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-barcode text-indigo-600 mr-2"></i>ISBN <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}" maxlength="20"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('isbn') border-red-500 @enderror"
                               placeholder="ISBN buku (maks 20 karakter)">
                        @error('isbn')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag text-indigo-600 mr-2"></i>Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" id="category_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-layer-group text-indigo-600 mr-2"></i>Jumlah Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $book->jumlah) }}" min="1"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('jumlah') border-red-500 @enderror"
                               placeholder="Jumlah buku tersedia">
                        @error('jumlah')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Sinopsis -->
                    <div class="md:col-span-2">
                        <label for="sinopsis" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left text-indigo-600 mr-2"></i>Sinopsis <span class="text-red-500">*</span>
                        </label>
                        <textarea name="sinopsis" id="sinopsis" rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('sinopsis') border-red-500 @enderror"
                                  placeholder="Tuliskan sinopsis atau deskripsi singkat buku">{{ old('sinopsis', $book->sinopsis) }}</textarea>
                        @error('sinopsis')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <!-- Cover Image -->
                    <div class="md:col-span-2">
                        <label for="cover_image" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-image text-indigo-600 mr-2"></i>Gambar Cover Buku
                        </label>
                        
                        <!-- Current Image -->
                        @if($book->cover_image)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Cover saat ini:</p>
                            <img src="{{ asset('images/books/' . $book->cover_image) }}" 
                                 alt="{{ $book->judul }}" 
                                 class="h-40 w-30 object-cover rounded-lg shadow-md border-2 border-gray-200">
                        </div>
                        @endif
                        
                        <div class="flex items-center space-x-4">
                            <div class="flex-1">
                                <input type="file" name="cover_image" id="cover_image" accept="image/*"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('cover_image') border-red-500 @enderror"
                                       onchange="previewImage(event)">
                                @error('cover_image')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                                @enderror
                                <p class="mt-2 text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>{{ $book->cover_image ? 'Upload gambar baru untuk mengganti cover yang ada' : 'Format: JPEG, PNG, JPG, GIF. Maksimal 2MB' }}
                                </p>
                            </div>
                            <div id="imagePreview" class="hidden">
                                <img id="preview" src="" alt="Preview" class="h-32 w-24 object-cover rounded-lg shadow-md border-2 border-gray-200">
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                function previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('preview').src = e.target.result;
                            document.getElementById('imagePreview').classList.remove('hidden');
                        }
                        reader.readAsDataURL(file);
                    }
                }
                </script>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('books.index') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition duration-200">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Buku
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Book Info Card -->
    <div class="mt-6 bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-lg">
        <div class="flex">
            <i class="fas fa-info-circle text-indigo-500 text-xl mr-3"></i>
            <div>
                <p class="text-indigo-700 font-medium">Informasi Buku</p>
                <ul class="mt-2 text-sm text-indigo-600 space-y-1">
                    <li>• Dibuat: {{ $book->created_at->format('d F Y, H:i') }}</li>
                    <li>• Terakhir diupdate: {{ $book->updated_at->format('d F Y, H:i') }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
