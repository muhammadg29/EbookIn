@extends('layouts.app')

@section('title', $ebook->title)

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('user.ebooks') }}" class="hover:text-blue-600 transition-colors">Katalog</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-gray-700 font-medium truncate max-w-xs">{{ $ebook->title }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 col-span-1 md:col-span-2 bg-white border border-gray-100 rounded-2xl shadow-sm p-6 relative">
        
        {{-- Wishlist toggle button --}}
        @php
            $inWishlist = auth()->check()
                ? \App\Models\Wishlist::where('user_id', auth()->id())
                    ->where('ebook_id', $ebook->id)->exists()
                : false;
        @endphp
        @auth
            <button id="wishlist-btn"
                onclick="toggleWishlist({{ $ebook->id }})"
                title="{{ $inWishlist ? 'Hapus dari wishlist' : 'Simpan ke wishlist' }}"
                class="absolute top-4 right-4 w-9 h-9 flex items-center justify-center rounded-full border transition-all duration-200
                    {{ $inWishlist
                        ? 'bg-red-50 border-red-200 text-red-500'
                        : 'bg-white border-gray-200 text-gray-400 hover:border-red-300 hover:text-red-400' }}">
                <i id="wishlist-icon"
                class="fa-{{ $inWishlist ? 'solid' : 'regular' }} fa-heart text-sm"></i>
            </button>
        @endauth

        {{-- ── Cover ── --}}
        <div class="col-span-1 max-w-xs mx-auto w-full md:max-w-none">
            <img src="{{ $ebook->cover_url }}"
                 alt="{{ $ebook->title }}"
                 class="w-full rounded-2xl border border-gray-200 shadow-md object-cover"
                 style="aspect-ratio:2/3"
                 onerror="this.src='https://placehold.co/400x600?text=No+Cover'">

            {{-- Availability badges --}}
            <div class="flex flex-wrap gap-2 mt-3">
                @if ($ebook->hasDigital())
                    <span class="text-xs bg-blue-100 text-blue-700 font-semibold px-2.5 py-1 rounded-full flex items-center gap-1">
                        <i class="fa-solid fa-tablet-screen-button text-[10px]"></i> Baca Online
                    </span>
                @endif
                @if ($ebook->hasPhysical())
                    <span class="text-xs bg-green-100 text-green-700 font-semibold px-2.5 py-1 rounded-full flex items-center gap-1">
                        <i class="fa-solid fa-book text-[10px]"></i> Buku Fisik
                    </span>
                @endif
            </div>
        </div>

        {{-- ── Detail ── --}}
        <div class="col-span-2">

            {{-- Kategori --}}
            <span class="inline-block text-xs bg-blue-50 text-blue-700 font-semibold px-3 py-1 rounded-full mb-3 border border-blue-100">
                {{ $ebook->category->name }}
            </span>

            <h1 class="text-2xl font-bold text-gray-900 leading-tight mb-2">{{ $ebook->title }}</h1>

            <p class="text-sm text-gray-500 mb-1">
                oleh <span class="font-semibold text-gray-800">{{ $ebook->author->name }}</span>
                @if ($ebook->publisher)
                    · <span class="text-gray-500">{{ $ebook->publisher->name }}</span>
                @endif
            </p>

            {{-- Rating --}}
            @php $avgRating = $ebook->averageRating(); $totalReviews = $ebook->reviews->count(); @endphp
            @if ($totalReviews > 0)
                <div class="flex items-center gap-2 mb-4">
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
                    <span class="text-xs text-gray-400">({{ $totalReviews }} ulasan)</span>
                </div>
            @else
                <p class="text-xs text-gray-400 mb-4">Belum ada ulasan</p>
            @endif

            {{-- Deskripsi --}}
            @if ($ebook->description)
                <p class="text-sm text-gray-600 leading-relaxed mb-5 pb-5 border-b border-gray-100">
                    {{ $ebook->description }}
                </p>
            @endif

            {{-- Info tambahan --}}
            @if ($ebook->isbn)
                <p class="text-xs text-gray-400 mb-4">ISBN: {{ $ebook->isbn }}</p>
            @endif

            {{-- ── CTA Buttons ── --}}
            <div class="space-y-3 mb-6">

                {{-- Baca Online --}}
                @if ($ebook->hasDigital())
                    @php
                        $hasSubscription = auth()->user()->subscriptions()
                            ->where('status', 'active')
                            ->where('expires_at', '>', now())
                            ->exists();
                        $progress = $progress ?? null;
                        $progressPercent = $progress?->progress_percent ?? 0;
                    @endphp

                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $progressPercent > 0 ? 'Lanjutkan Membaca' : 'Baca Online' }}
                                </p>
                                @if ($hasSubscription)
                                    @if ($progressPercent > 0)
                                        <div class="flex items-center gap-2 mt-1">
                                            <div class="w-24 bg-blue-200 rounded-full h-1.5">
                                                <div class="bg-blue-600 h-1.5 rounded-full"
                                                     style="width:{{ $progressPercent }}%"></div>
                                            </div>
                                            <span class="text-xs text-blue-600 font-medium">{{ $progressPercent }}%</span>
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-500 mt-0.5">Subscription aktif — akses penuh</p>
                                    @endif
                                @else
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Butuh subscription untuk membaca
                                    </p>
                                @endif
                            </div>
                            @if ($hasSubscription)
                                <a href="{{ route('user.read', $ebook) }}"
                                   class="bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl
                                          hover:bg-blue-700 transition-colors flex items-center gap-2 flex-shrink-0 shadow-sm">
                                    <i class="fa-solid fa-book-open text-xs"></i>
                                    {{ $progressPercent > 0 ? 'Lanjutkan' : 'Baca Sekarang' }}
                                </a>
                            @else
                                <a href="{{ route('user.subscribe') }}"
                                   class="bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl
                                          hover:bg-blue-700 transition-colors flex items-center gap-2 flex-shrink-0 shadow-sm">
                                    <i class="fa-solid fa-crown text-xs"></i>
                                    Subscribe
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Beli Buku Fisik --}}
                @if ($ebook->hasPhysical())
                    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm relative">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold text-gray-900">Beli Buku Fisik</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-base font-bold text-blue-600">
                                        {{ $ebook->formattedPhysicalPrice() }}
                                    </span>
                                    <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full flex items-center gap-1">
                                        <i class="fa-solid fa-truck text-[9px]"></i> Free Ongkir
                                    </span>
                                </div>
                                @if ($ebook->isInStock())
                                    <p class="text-xs text-gray-400 mt-0.5">Stok tersedia ({{ $ebook->physical_stock }} tersisa)</p>
                                @else
                                    <p class="text-xs text-red-500 font-medium mt-0.5">Stok habis</p>
                                @endif
                            </div>
                            @if ($ebook->isInStock())
                                <a href="{{ route('user.orders.checkout', $ebook) }}"
                                   class="bg-gray-900 text-white text-sm font-bold px-5 py-2.5 rounded-xl
                                          hover:bg-gray-800 transition-colors flex items-center gap-2 flex-shrink-0 shadow-sm">
                                    <i class="fa-solid fa-cart-shopping text-xs"></i>
                                    Beli Sekarang
                                </a>
                            @else
                                <button disabled
                                    class="bg-gray-100 text-gray-400 text-sm font-semibold px-5 py-2.5 rounded-xl cursor-not-allowed flex items-center gap-2">
                                    <i class="fa-solid fa-cart-shopping text-xs"></i>
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Section Review Full Width ── --}}
    <div class="mt-6">

        {{-- Form tulis review (tetap di sini, full width) --}}
        @auth
            @if ($userReview)
                <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 mb-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-amber-700 mb-1.5">Ulasan kamu</p>
                            <div class="text-amber-400 text-base mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= $userReview->rating ? '★' : '☆' }}
                                @endfor
                            </div>
                            @if ($userReview->comment)
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $userReview->comment }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('user.reviews.destroy', $userReview) }}"
                            onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="text-xs text-red-500 border border-red-200 px-2.5 py-1 rounded-lg hover:bg-red-50 transition-colors flex-shrink-0">
                                <i class="fa-solid fa-trash text-xs"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

            @elseif ($progress)
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 mb-5">
                    <p class="text-sm font-bold text-blue-800 mb-3">
                        <i class="fa-solid fa-pen text-xs mr-1"></i> Tulis Ulasan
                    </p>
                    <form method="POST" action="{{ route('user.reviews.store', $ebook) }}">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-2">Rating</label>
                                <div class="flex gap-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $i }}"
                                                {{ old('rating') == $i ? 'checked' : '' }}
                                                class="sr-only peer">
                                            <span class="text-3xl text-gray-300 peer-checked:text-amber-400
                                                        hover:text-amber-300 transition-colors select-none">★</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">
                                    Komentar <span class="text-gray-400">(opsional)</span>
                                </label>
                                <textarea name="comment" rows="2"
                                    placeholder="Bagikan pendapat kamu..."
                                    class="w-full px-3 py-2 border border-blue-200 rounded-xl text-sm bg-white
                                        focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('comment') }}</textarea>
                            </div>
                        </div>
                        <button type="submit"
                            class="mt-3 px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition-colors">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>

            @else
                <div class="bg-gray-50 rounded-2xl border border-dashed border-gray-200 p-4 mb-5 text-center">
                    <i class="fa-solid fa-book-open text-gray-300 text-2xl mb-2 block"></i>
                    <p class="text-sm text-gray-500">Baca buku ini dulu untuk bisa memberikan ulasan.</p>
                </div>
            @endif
        @endauth

        {{-- Daftar review --}}
        @if ($ebook->reviews->isEmpty())
            <div class="text-center py-8 bg-white rounded-2xl border border-gray-100">
                <i class="fa-regular fa-star text-gray-300 text-3xl mb-2 block"></i>
                <p class="text-sm text-gray-400">Belum ada ulasan untuk buku ini.</p>
            </div>
        @else
            @php $recentReviews = $ebook->reviews->sortByDesc('created_at')->take(3); @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($recentReviews as $review)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex flex-col gap-3">

                        {{-- Header: avatar + nama + tanggal --}}
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 bg-blue-100 text-blue-700 rounded-full flex items-center
                                        justify-center text-sm font-bold flex-shrink-0">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-gray-900 truncate">{{ $review->user->name }}</p>
                                <p class="text-[10px] text-gray-400">{{ $review->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="text-amber-400 text-sm flex-shrink-0">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                @endfor
                            </div>
                        </div>

                        {{-- Komentar --}}
                        @if ($review->comment)
                            <p class="text-xs text-gray-600 leading-relaxed flex-1">{{ $review->comment }}</p>
                        @else
                            <p class="text-xs text-gray-400 italic flex-1">Tidak ada komentar.</p>
                        @endif

                    </div>
                @endforeach
            </div>

            {{-- Sisa review --}}
            @if ($ebook->reviews->count() > 3)
                <p class="text-center text-xs text-gray-400 mt-4">
                    Menampilkan 3 dari {{ $ebook->reviews->count() }} ulasan
                </p>
            @endif
        @endif
    </div>
</div>

<script>
async function toggleWishlist(ebookId) {
    const btn  = document.getElementById('wishlist-btn');
    const icon = document.getElementById('wishlist-icon');
    btn.disabled = true;

    try {
        const res  = await fetch('{{ route('user.wishlist.toggle') }}', {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ ebook_id: ebookId }),
        });
        const data = await res.json();

        if (data.status === 'added') {
            icon.className = 'fa-solid fa-heart text-sm';
            btn.className  = btn.className
                .replace('bg-white border-gray-200 text-gray-400 hover:border-red-300 hover:text-red-400',
                         'bg-red-50 border-red-200 text-red-500');
            btn.title = 'Hapus dari wishlist';
        } else {
            icon.className = 'fa-regular fa-heart text-sm';
            btn.className  = btn.className
                .replace('bg-red-50 border-red-200 text-red-500',
                         'bg-white border-gray-200 text-gray-400 hover:border-red-300 hover:text-red-400');
            btn.title = 'Simpan ke wishlist';
        }
    } catch (e) {
        alert('Gagal update wishlist. Silakan coba lagi.');
    } finally {
        btn.disabled = false;
    }
}
</script>

@endsection
