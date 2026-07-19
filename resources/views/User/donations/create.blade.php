@extends('layouts.app')

@section('title', 'Donasi Buku')

@section('content')

<div class="max-w-xl mx-auto">

    <a href="{{ route('user.donations') }}" class="text-sm text-gray-500 hover:text-indigo-600 mb-5 inline-block">
        ← Kembali
    </a>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">

        <h1 class="text-lg font-semibold text-gray-900 mb-1">Donasi Buku</h1>
        <p class="text-sm text-gray-500 mb-5">
            Isi form di bawah. Admin akan menghubungi kamu via WhatsApp untuk mengatur pengiriman buku.
        </p>

        <form method="POST" action="{{ route('user.donations.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- Judul Buku --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                <input type="text" name="book_title" value="{{ old('book_title') }}"
                    placeholder="contoh: Laskar Pelangi"
                    class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('book_title') ? 'border-red-400' : 'border-gray-300' }}">
                @error('book_title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Pengarang --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pengarang</label>
                <input type="text" name="book_author" value="{{ old('book_author') }}"
                    placeholder="contoh: Andrea Hirata"
                    class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('book_author') ? 'border-red-400' : 'border-gray-300' }}">
                @error('book_author') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Kondisi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Buku</label>
                <select name="condition"
                    class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('condition') ? 'border-red-400' : 'border-gray-300' }}">
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="new"       {{ old('condition') === 'new'       ? 'selected' : '' }}>Baru</option>
                    <option value="very_good" {{ old('condition') === 'very_good' ? 'selected' : '' }}>Sangat Baik</option>
                    <option value="good"      {{ old('condition') === 'good'      ? 'selected' : '' }}>Baik</option>
                    <option value="fair"      {{ old('condition') === 'fair'      ? 'selected' : '' }}>Cukup</option>
                </select>
                @error('condition') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Deskripsi Tambahan <span class="text-gray-400">(opsional)</span>
                </label>
                <textarea name="description" rows="3" placeholder="contoh: ada sedikit coretan di halaman awal"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Foto Buku --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Foto Buku <span class="text-red-500">*</span>
                </label>
                <input type="file" name="images[]" multiple accept="image/*"
                    class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('images') || $errors->has('images.*') ? 'border-red-400' : 'border-gray-300' }}">
                <p class="mt-1 text-xs text-gray-400">Minimal 1 foto, maksimal 3 foto. Format JPG/PNG/WebP, maks 2MB per foto.</p>
                @error('images')   <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @error('images.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Info WhatsApp --}}
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                <p class="text-xs text-blue-700">
                    📱 Admin akan menghubungi kamu di nomor
                    <strong>{{ auth()->user()->whatsapp_number }}</strong>
                    untuk mengatur pengiriman buku.
                </p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                    Kirim Donasi
                </button>
                <a href="{{ route('user.donations') }}"
                   class="px-5 py-2.5 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
