@extends('layouts.app')

@section('title', 'Wishlist Saya')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Wishlist Saya</h1>
            <p class="text-sm text-gray-500 mt-0.5">Buku yang ingin kamu beli</p>
        </div>
        <a href="{{ route('user.ebooks') }}"
           class="text-sm text-blue-600 hover:underline flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left text-xs"></i> Katalog
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3.5 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('info'))
        <div class="mb-4 p-3.5 bg-blue-50 border border-blue-200 rounded-xl text-blue-700 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-info text-blue-500 flex-shrink-0"></i>
            {{ session('info') }}
        </div>
    @endif

    @if ($wishlists->isEmpty())
    <div class="text-center py-20">
        <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-regular fa-heart text-white/40 text-2xl"></i>
        </div>
        <p class="text-white font-semibold mb-1">Wishlist masih kosong</p>
        <p class="text-sm text-white/50 mb-6">Tambahkan buku yang ingin kamu beli dari katalog</p>
        <a href="{{ route('user.ebooks') }}"
           class="inline-block bg-white text-gray-900 text-sm font-semibold px-6 py-2.5 rounded-xl hover:bg-gray-100 transition-colors">
            Lihat Katalog
        </a>
    </div>
@else
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($wishlists as $item)
            <div class="group relative" x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false">

                {{-- Card --}}
                <a href="{{ route('user.ebooks.show', $item->ebook) }}"
                   class="block relative rounded-2xl overflow-hidden shadow-lg" style="aspect-ratio:2/3">

                    {{-- Cover --}}
                    <img src="{{ $item->ebook->cover_url }}"
                         alt="{{ $item->ebook->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         onerror="this.src='https://placehold.co/300x450?text=No+Cover'">

                    {{-- Overlay gradient + teks di dalam cover --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3">
                        <p class="text-white text-xs font-bold uppercase tracking-wider leading-tight line-clamp-2">
                            {{ strtoupper($item->ebook->title) }}
                        </p>
                        <p class="text-white/60 text-[10px] uppercase tracking-widest mt-0.5">
                            {{ strtoupper($item->ebook->author->name) }}
                        </p>
                    </div>

                    {{-- Tombol hapus pojok kanan atas --}}
                    <form method="POST" action="{{ route('user.wishlist.destroy', $item) }}"
                          class="absolute top-2 right-2" @click.stop>
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-7 h-7 bg-black/40 backdrop-blur-sm text-white/70 rounded-full
                                   flex items-center justify-center hover:bg-red-500 hover:text-white
                                   transition-colors opacity-0 group-hover:opacity-100">
                            <i class="fa-solid fa-xmark text-[10px]"></i>
                        </button>
                    </form>

                </a>

                {{-- Tombol aksi --}}
                <div class="flex gap-1.5 mt-2">
                    @if ($item->ebook->hasPhysical() && $item->ebook->isInStock())
                        <a href="{{ route('user.orders.checkout', $item->ebook) }}"
                        class="flex-1 bg-gray-900 text-white text-[10px] font-bold py-1.5 rounded-lg
                                text-center hover:bg-gray-700 transition-colors">
                            Beli
                        </a>
                    @elseif ($item->ebook->hasPhysical())
                        <span class="flex-1 bg-gray-100 text-gray-400 text-[10px] font-semibold py-1.5 rounded-lg text-center">
                            Stok Habis
                        </span>
                    @endif
                    @if ($item->ebook->hasDigital())
                        <a href="{{ route('user.ebooks.show', $item->ebook) }}"
                        class="flex-1 bg-blue-600 text-white text-[10px] font-bold py-1.5 rounded-lg
                                text-center hover:bg-blue-700 transition-colors">
                            Baca
                        </a>
                    @endif
                </div>

            </div>
        @endforeach
    </div>

    <div class="mt-8">{{ $wishlists->links() }}</div>
@endif

</div>

@endsection