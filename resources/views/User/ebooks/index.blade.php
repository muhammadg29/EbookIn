@extends('layouts.app')

@section('title', 'Katalog Ebook')

@section('content')

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Katalog Ebook</h1>
        <p class="text-sm text-gray-500 mt-1">Temukan ebook yang ingin kamu baca</p>
    </div>

    {{-- ═══ SECTION: Lanjutkan Membaca ═══ --}}
    @if ($continuereading->isNotEmpty())
        <div class="mb-8">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">
                Lanjutkan Membaca
                <span class="text-gray-400 font-normal ml-1">({{ $continuereading->count() }} buku)</span>
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach ($continuereading as $prog)
                    <a href="{{ route('user.read', $prog->ebook) }}"
                       class="group bg-white rounded-xl border border-indigo-200 overflow-hidden hover:shadow-md hover:border-indigo-400 transition-all">

                        {{-- Cover --}}
                        <div class="aspect-[2/3] bg-gray-100 overflow-hidden relative">
                            <img
                                src="{{ $prog->ebook->cover_url }}"
                                alt="{{ $prog->ebook->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                onerror="this.src='https://placehold.co/200x300?text=No+Cover'"
                            >
                            {{-- Overlay progress --}}
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                                <p class="text-white text-xs font-medium">{{ $prog->progress_percent }}%</p>
                                <div class="w-full bg-white/30 rounded-full h-1 mt-1">
                                    <div class="bg-indigo-400 h-1 rounded-full"
                                         style="width: {{ $prog->progress_percent }}%"></div>
                                </div>
                            </div>
                            {{-- Badge lanjutkan --}}
                            <div class="absolute top-2 right-2">
                                <span class="bg-indigo-600 text-white text-xs px-1.5 py-0.5 rounded-full">▶</span>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-2">
                            <p class="text-xs font-medium text-gray-900 line-clamp-2 leading-tight">
                                {{ $prog->ebook->title }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $prog->ebook->author->name }}</p>
                        </div>

                    </a>
                @endforeach
            </div>

            <div class="border-t border-gray-100 mt-6"></div>
        </div>
    @endif

    {{-- ═══ SECTION: Semua Ebook ═══ --}}
    <div>
        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('user.ebooks') }}" class="flex gap-3 mb-5 flex-wrap">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul ebook..."
                class="flex-1 min-w-40 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
            <select name="category"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                Cari
            </button>
            @if(request('search') || request('category'))
                <a href="{{ route('user.ebooks') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">
                    Reset
                </a>
            @endif
        </form>

        {{-- Grid ebook --}}
        @if ($ebooks->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <p class="text-lg">Belum ada ebook tersedia</p>
                <p class="text-sm mt-1">Coba kata kunci lain atau reset filter</p>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-6">
                @foreach ($ebooks as $ebook)
                    @php
                        $percent  = $readingEbookIds->get($ebook->id);
                        $isReading = ! is_null($percent) && $percent > 0 && $percent < 100;
                        $isDone    = ! is_null($percent) && $percent >= 100;
                    @endphp

                    <a href="{{ route('user.ebooks.show', $ebook) }}"
                       class="group bg-white rounded-xl border overflow-hidden hover:shadow-md transition-all
                              {{ $isReading ? 'border-indigo-200 hover:border-indigo-400' : 'border-gray-200 hover:border-indigo-200' }}">

                        {{-- Cover --}}
                        <div class="aspect-[2/3] bg-gray-100 overflow-hidden relative">
                            <img
                                src="{{ $ebook->cover_url }}"
                                alt="{{ $ebook->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                onerror="this.src='https://placehold.co/200x300?text=No+Cover'"
                            >

                            {{-- Badge sedang dibaca --}}
                            @if ($isReading)
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-indigo-900/80 to-transparent px-2 py-2">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-white text-xs">Sedang dibaca</span>
                                        <span class="text-indigo-200 text-xs font-medium">{{ $percent }}%</span>
                                    </div>
                                    <div class="w-full bg-white/30 rounded-full h-1">
                                        <div class="bg-indigo-400 h-1 rounded-full transition-all"
                                             style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>
                            @endif

                            {{-- Badge selesai dibaca --}}
                            @if ($isDone)
                                <div class="absolute top-2 right-2">
                                    <span class="bg-green-500 text-white text-xs px-1.5 py-0.5 rounded-full">✓ Selesai</span>
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-3">
                            <p class="text-xs font-medium text-gray-900 line-clamp-2 leading-tight">
                                {{ $ebook->title }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">{{ $ebook->author->name }}</p>
                            <span class="inline-block mt-2 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full">
                                {{ $ebook->category->name }}
                            </span>
                        </div>

                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            {{ $ebooks->links() }}
        @endif
    </div>

@endsection
