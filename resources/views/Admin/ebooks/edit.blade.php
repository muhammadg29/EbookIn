@extends('layouts.admin')

@section('title', 'Edit Ebook')

@section('content')

    <div class="w-full">

        <a href="{{ route('admin.ebooks.index') }}"
           class="text-sm text-gray-500 hover:text-blue-600 mb-5 inline-flex items-center gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke daftar ebook
        </a>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-5">Edit Ebook</h2>

            <form method="POST" action="{{ route('admin.ebooks.update', $ebook) }}"
                  enctype="multipart/form-data"
                  class="space-y-4"
                  x-data="{
                      availability: '{{ old('availability', $ebook->availability ?? 'digital_only') }}',
                      get hasDigital() { return this.availability === 'digital_only' || this.availability === 'both' },
                      get hasPhysical() { return this.availability === 'physical_only' || this.availability === 'both' }
                  }">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-4">
                        {{-- Judul --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Ebook <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title', $ebook->title) }}"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                    {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}">
                            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Author --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Author <span class="text-red-500">*</span>
                            </label>
                            <select name="author_id"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                    {{ $errors->has('author_id') ? 'border-red-400' : 'border-gray-300' }}">
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}"
                                        {{ old('author_id', $ebook->author_id) == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('author_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Publisher --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                            <select name="publisher_id"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                    {{ $errors->has('publisher_id') ? 'border-red-400' : 'border-gray-300' }}">
                                @foreach ($publishers as $publisher)
                                    <option value="{{ $publisher->id }}"
                                        {{ old('publisher_id', $ebook->publisher_id) == $publisher->id ? 'selected' : '' }}>
                                        {{ $publisher->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('publisher_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                    {{ $errors->has('category_id') ? 'border-red-400' : 'border-gray-300' }}">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $ebook->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm
                                    focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('description', $ebook->description) }}</textarea>
                            @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                
                    <div class="space-y-4">
                        {{-- ── KETERSEDIAAN BUKU ── --}}
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">
                                Ketersediaan Buku <span class="text-red-500">*</span>
                            </h3>

                            <div class="grid grid-cols-3 gap-2 mb-4">
                                {{-- Digital Only --}}
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="availability" value="digital_only"
                                        x-model="availability"
                                        class="sr-only"
                                        {{ old('availability', $ebook->availability) === 'digital_only' ? 'checked' : '' }}>
                                    <div class="border-2 rounded-xl p-3 text-center transition-all cursor-pointer"
                                        :class="availability === 'digital_only'
                                            ? 'border-blue-500 bg-blue-50'
                                            : 'border-gray-200 bg-white hover:border-blue-300'">
                                        <i class="fa-solid fa-tablet-screen-button text-lg mb-1.5 block"
                                        :class="availability === 'digital_only' ? 'text-blue-600' : 'text-gray-400'"></i>
                                        <p class="text-xs font-semibold"
                                        :class="availability === 'digital_only' ? 'text-blue-700' : 'text-gray-600'">
                                            Digital Only
                                        </p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Baca online saja</p>
                                    </div>
                                </label>

                                {{-- Physical Only --}}
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="availability" value="physical_only"
                                        x-model="availability"
                                        class="sr-only"
                                        {{ old('availability', $ebook->availability) === 'physical_only' ? 'checked' : '' }}>
                                    <div class="border-2 rounded-xl p-3 text-center transition-all cursor-pointer"
                                        :class="availability === 'physical_only'
                                            ? 'border-green-500 bg-green-50'
                                            : 'border-gray-200 bg-white hover:border-green-300'">
                                        <i class="fa-solid fa-book text-lg mb-1.5 block"
                                        :class="availability === 'physical_only' ? 'text-green-600' : 'text-gray-400'"></i>
                                        <p class="text-xs font-semibold"
                                        :class="availability === 'physical_only' ? 'text-green-700' : 'text-gray-600'">
                                            Fisik Only
                                        </p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Jual buku fisik saja</p>
                                    </div>
                                </label>

                                {{-- Both --}}
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="availability" value="both"
                                        x-model="availability"
                                        class="sr-only"
                                        {{ old('availability', $ebook->availability) === 'both' ? 'checked' : '' }}>
                                    <div class="border-2 rounded-xl p-3 text-center transition-all cursor-pointer"
                                        :class="availability === 'both'
                                            ? 'border-purple-500 bg-purple-50'
                                            : 'border-gray-200 bg-white hover:border-purple-300'">
                                        <i class="fa-solid fa-layer-group text-lg mb-1.5 block"
                                        :class="availability === 'both' ? 'text-purple-600' : 'text-gray-400'"></i>
                                        <p class="text-xs font-semibold"
                                        :class="availability === 'both' ? 'text-purple-700' : 'text-gray-600'">
                                            Digital & Fisik
                                        </p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Tersedia keduanya</p>
                                    </div>
                                </label>
                            </div>

                            @error('availability') <p class="text-xs text-red-600 mb-3">{{ $message }}</p> @enderror

                            {{-- Field fisik --}}
                            <div x-show="hasPhysical" x-transition class="space-y-3 pt-3 border-t border-gray-200">
                                <p class="text-xs font-semibold text-gray-600 flex items-center gap-1.5">
                                    <i class="fa-solid fa-box text-green-600"></i> Detail Buku Fisik
                                </p>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Harga Fisik (Rp) <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="physical_price"
                                            value="{{ old('physical_price', $ebook->physical_price) }}"
                                            min="1" placeholder="contoh: 85000"
                                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                                {{ $errors->has('physical_price') ? 'border-red-400' : 'border-gray-300' }}">
                                        @error('physical_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Stok <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="physical_stock"
                                            value="{{ old('physical_stock', $ebook->physical_stock) }}"
                                            min="0" placeholder="contoh: 50"
                                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                                {{ $errors->has('physical_stock') ? 'border-red-400' : 'border-gray-300' }}">
                                        @error('physical_stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Berat (gram) <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="physical_weight"
                                            value="{{ old('physical_weight', $ebook->physical_weight ?? 300) }}"
                                            min="1" placeholder="contoh: 300"
                                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                                {{ $errors->has('physical_weight') ? 'border-red-400' : 'border-gray-300' }}">
                                        <p class="mt-1 text-[10px] text-gray-400">Digunakan untuk estimasi ongkir</p>
                                        @error('physical_weight') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            ISBN <span class="text-gray-400 font-normal">(opsional)</span>
                                        </label>
                                        <input type="text" name="isbn"
                                            value="{{ old('isbn', $ebook->isbn) }}"
                                            placeholder="contoh: 978-602-xxx"
                                            maxlength="20"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm
                                                focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        @error('isbn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- File EPUB --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Ganti File EPUB
                                <span class="text-gray-400 font-normal">(opsional — kosongkan jika tidak ingin mengganti)</span>
                            </label>
                            @if ($ebook->epub_path)
                                <div class="flex items-center gap-2 mb-2 p-2 bg-green-50 border border-green-200 rounded-lg">
                                    <i class="fa-solid fa-circle-check text-green-500 text-sm"></i>
                                    <span class="text-xs text-green-700">File EPUB sudah ada</span>
                                </div>
                            @endif
                            <input type="file" name="epub_file" accept=".epub"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                            <p class="mt-1 text-xs text-gray-400">Format .epub, maksimal 50MB</p>
                            @error('epub_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Cover --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Ganti Cover
                                <span class="text-gray-400 font-normal">(opsional — kosongkan jika tidak ingin mengganti)</span>
                            </label>
                            @if ($ebook->cover_path)
                                <img src="{{ $ebook->cover_url }}" alt="Cover"
                                    class="w-16 h-20 object-cover rounded-lg border border-gray-200 mb-2">
                            @endif
                            <input type="file" name="cover_file" accept="image/*"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                            <p class="mt-1 text-xs text-gray-400">Format JPG/PNG/WebP, maksimal 2MB</p>
                            @error('cover_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                        Update Ebook
                    </button>
                    <a href="{{ route('admin.ebooks.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

@endsection