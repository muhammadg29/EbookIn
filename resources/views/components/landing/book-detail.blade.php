@extends('layouts.landing')

@section('title', $ebook->title . ' — MilariBuku')

@section('content')

<x-landing.navbar />

<div class="bg-white min-h-screen">
    <div class="max-w-5xl mx-auto px-6 pt-20 pb-10">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-8">
            <a href="{{ route('landing') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <a href="{{ route('landing') }}#katalog" class="hover:text-blue-600 transition-colors">Katalog</a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-gray-700 font-medium truncate max-w-xs">{{ $ebook->title }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10 col-span-1 md:col-span-2 bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

            {{-- ── Cover ── --}}
            <div class="col-span-1 max-w-xs mx-auto w-full md:max-w-none">
                <img src="{{ $ebook->cover_url }}"
                     alt="{{ $ebook->title }}"
                     class="w-full rounded-2xl border border-gray-200 shadow-lg object-cover"
                     style="aspect-ratio:2/3"
                     onerror="this.src='https://placehold.co/400x600?text=No+Cover'">

                {{-- Availability badges --}}
                <div class="flex flex-wrap gap-2 mt-4">
                    @if ($ebook->hasDigital())
                        <span class="text-xs bg-blue-100 text-blue-700 font-semibold px-3 py-1 rounded-full flex items-center gap-1.5">
                            <i class="fa-solid fa-tablet-screen-button text-xs"></i> Baca Online
                        </span>
                    @endif
                    @if ($ebook->hasPhysical())
                        <span class="text-xs bg-green-100 text-green-700 font-semibold px-3 py-1 rounded-full flex items-center gap-1.5">
                            <i class="fa-solid fa-book text-xs"></i> Buku Fisik
                        </span>
                    @endif
                </div>
            </div>

            {{-- ── Info ── --}}
            <div class="col-span-2">

                {{-- Category --}}
                <span class="inline-block text-xs bg-blue-50 text-blue-700 font-semibold px-3 py-1 rounded-full mb-3 border border-blue-100">
                    {{ $ebook->category->name }}
                </span>

                <h1 class="text-2xl font-bold text-gray-900 leading-tight mb-2">{{ $ebook->title }}</h1>

                <p class="text-sm text-gray-500 mb-1">
                    oleh <span class="font-semibold text-gray-800">{{ $ebook->author->name }}</span>
                    @if ($ebook->publisher)
                        · <span>{{ $ebook->publisher->name }}</span>
                    @endif
                </p>

                {{-- Rating --}}
                @if ($totalReview > 0)
                    <div class="flex items-center gap-2 mt-2 mb-5">
                        <div class="flex text-amber-400 text-sm gap-0.5">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= floor($avgRating))
                                    <i class="fa-solid fa-star"></i>
                                @elseif ($i - $avgRating < 1)
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                @else
                                    <i class="fa-regular fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-sm font-bold text-gray-900">{{ $avgRating }}</span>
                        <span class="text-xs text-gray-400">({{ $totalReview }} ulasan)</span>
                    </div>
                @else
                    <p class="text-xs text-gray-400 mt-1 mb-5">Belum ada ulasan</p>
                @endif

                {{-- Deskripsi --}}
                @if ($ebook->description)
                    <div class="text-sm text-gray-600 leading-relaxed mb-6 pb-6 border-b border-gray-100">
                        {{ $ebook->description }}
                    </div>
                @endif

                @if ($ebook->isbn)
                    <p class="text-xs text-gray-400 mb-5">ISBN: {{ $ebook->isbn }}</p>
                @endif

                {{-- ── CTA Buttons ── --}}
                <div class="space-y-3 mb-6">

                    {{-- Baca Online --}}
                    @if ($ebook->hasDigital())
                        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Baca Online</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Akses lewat paket subscription — mulai dari Rp 30.000/minggu
                                    </p>
                                </div>
                                <a href="{{ route('login') }}?redirect={{ urlencode(route('user.ebooks.show', $ebook, false)) }}"
                                   class="bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl
                                        hover:bg-blue-700 transition-colors flex items-center justify-center gap-2 w-full sm:w-auto shadow-sm">
                                    <i class="fa-solid fa-book-open text-xs"></i>
                                    Mulai Baca
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Beli Fisik --}}
                    @if ($ebook->hasPhysical())
                        <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Beli Buku Fisik</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-lg font-bold text-blue-600">
                                            {{ $ebook->formattedPhysicalPrice() }}
                                        </span>
                                        <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full flex items-center gap-1">
                                            <i class="fa-solid fa-truck text-[9px]"></i> Free Ongkir
                                        </span>
                                    </div>
                                    @if (! $ebook->isInStock())
                                        <p class="text-xs text-red-500 mt-0.5 font-medium">Stok habis</p>
                                    @else
                                        <p class="text-xs text-gray-400 mt-0.5">Stok tersedia</p>
                                    @endif
                                </div>
                                @if ($ebook->isInStock())
                                    <a href="{{ route('login') }}?redirect={{ urlencode(route('user.ebooks.show', $ebook, false)) }}"
                                       class="bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl
                                            hover:bg-blue-700 transition-colors flex items-center justify-center gap-2 w-full sm:w-auto shadow-sm">
                                        <i class="fa-solid fa-cart-shopping text-xs"></i>
                                        Beli Sekarang
                                    </a>
                                @else
                                    <button disabled
                                        class="bg-gray-100 text-gray-400 text-sm font-semibold px-5 py-2.5 rounded-xl cursor-not-allowed">
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Info login --}}
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-3.5 flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-info text-blue-400 flex-shrink-0"></i>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Masuk atau <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">daftar gratis</a>
                        untuk membaca online atau membeli buku fisik.
                    </p>
                </div>

            </div>
        </div>

        {{-- Reviews --}}
        @if ($ebook->reviews->isNotEmpty())
            <div class="mt-12 pt-8 border-t border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">
                    Ulasan Pembaca
                    <span class="text-gray-400 font-normal text-sm ml-1">({{ $totalReview }})</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($ebook->reviews->take(4) as $review)
                        <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-900">{{ $review->user->name }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $review->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-amber-400 text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </div>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $review->review }}</p>
                        </div>
                    @endforeach
                </div>

                @if ($totalReview > 4)
                    <p class="text-center text-sm text-gray-400 mt-5">
                        dan {{ $totalReview - 4 }} ulasan lainnya —
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">masuk untuk membaca semua</a>
                    </p>
                @endif
            </div>
        @endif

    </div>
</div>

<x-landing.footer />

@endsection