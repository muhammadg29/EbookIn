@extends('layouts.admin')

@section('title', 'Edit Ebook')

@section('content')

    <div class="max-w-2xl">

        <a href="{{ route('admin.ebooks.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 mb-5 inline-block">
            ← Kembali ke daftar ebook
        </a>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-5">Edit Ebook</h2>

            <form method="POST" action="{{ route('admin.ebooks.update', $ebook) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Ebook</label>
                    <input type="text" name="title" value="{{ old('title', $ebook->title) }}"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Author --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Author</label>
                    <select name="author_id"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('author_id') ? 'border-red-400' : 'border-gray-300' }}">
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id', $ebook->author_id) == $author->id ? 'selected' : '' }}>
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
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('publisher_id') ? 'border-red-400' : 'border-gray-300' }}">
                        @foreach ($publishers as $publisher)
                            <option value="{{ $publisher->id }}" {{ old('publisher_id', $ebook->publisher_id) == $publisher->id ? 'selected' : '' }}>
                                {{ $publisher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('category_id') ? 'border-red-400' : 'border-gray-300' }}">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $ebook->category_id) == $category->id ? 'selected' : '' }}>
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
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none">{{ old('description', $ebook->description) }}</textarea>
                </div>

                {{-- File EPUB --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ganti File EPUB <span class="text-gray-400">(opsional)</span></label>
                    <input type="file" name="epub_file" accept=".epub"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <p class="mt-1 text-xs text-gray-400">Kosongkan jika tidak ingin mengganti file EPUB</p>
                    @error('epub_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Cover --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Cover <span class="text-gray-400">(opsional)</span></label>
                    @if ($ebook->cover_path)
                        <img src="{{ $ebook->cover_url }}" alt="" class="w-16 h-20 object-cover rounded border border-gray-200 mb-2">
                    @endif
                    <input type="file" name="cover_file" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <p class="mt-1 text-xs text-gray-400">Kosongkan jika tidak ingin mengganti cover</p>
                    @error('cover_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                        Update Ebook
                    </button>
                    <a href="{{ route('admin.ebooks.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

@endsection
