@extends('layouts.admin')

@section('title', 'Manajemen Ebook')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Daftar Ebook</h2>
            <p class="text-sm text-gray-500">Total {{ $ebooks->total() }} ebook</p>
        </div>
        <a href="{{ route('admin.ebooks.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
            + Tambah Ebook
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.ebooks.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari judul..."
            class="flex-1 min-w-40 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">

        <select name="author_id"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Author</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                    {{ $author->name }}
                </option>
            @endforeach
        </select>

        <select name="category_id"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800">
            Filter
        </button>
        @if(request('search') || request('author_id') || request('category_id'))
            <a href="{{ route('admin.ebooks.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">
                Reset
            </a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Ebook</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Author</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Kategori</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Ditambahkan</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($ebooks as $ebook)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $ebook->cover_url }}" alt=""
                                     class="w-8 h-10 object-cover rounded border border-gray-200"
                                     onerror="this.src='https://placehold.co/32x40?text=?'">
                                <span class="font-medium text-gray-800 line-clamp-1">{{ $ebook->title }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $ebook->author->name }}</td>
                        <td class="px-4 py-3">
                            <span class="bg-indigo-50 text-indigo-600 text-xs px-2 py-0.5 rounded-full">
                                {{ $ebook->category->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $ebook->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.ebooks.edit', $ebook) }}"
                               class="text-indigo-600 hover:underline text-xs mr-3">Edit</a>
                            <form method="POST" action="{{ route('admin.ebooks.destroy', $ebook) }}"
                                  class="inline" onsubmit="return confirm('Hapus ebook ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-gray-400">
                            Tidak ada ebook ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $ebooks->links() }}</div>

@endsection
