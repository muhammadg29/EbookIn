@php
    use App\Models\Category;
    use App\Models\Ebook;

    $landingCategories = Category::orderBy('name')->get();
    $selectedCategory  = request('category');
    $searchQuery       = request('search');

    $landingEbooks = Ebook::with(['author', 'category'])
        ->when($selectedCategory, fn($q) => $q->where('category_id', $selectedCategory))
        ->when($searchQuery, fn($q) => $q->where(function ($q2) use ($searchQuery) {
            $q2->where('title', 'like', '%' . $searchQuery . '%')
               ->orWhereHas('author', fn($a) => $a->where('name', 'like', '%' . $searchQuery . '%'));
        }))
        ->latest()
        ->paginate(12, ['*'], 'page');
@endphp

<section class="py-16 bg-gray-50" id="katalog">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Section header --}}
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Koleksi Lengkap</span>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">Katalog E-Book</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Ribuan judul pilihan untuk dibaca online maupun dimiliki dalam bentuk fisik
                </p>
            </div>
        </div>

        {{-- Filter & Search --}}
        <form method="GET" Route action="{{ route('landing') }}#katalog"
              class="flex gap-3 mb-8 flex-wrap items-center">

            <div class="relative flex-1 min-w-52">
                <button type="submit" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <input type="text" name="search"
                    value="{{ $searchQuery }}"
                    placeholder="Cari judul buku atau penulis..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white shadow-sm">
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                {{-- Semua --}}
                <a href="{{ route('landing') }}#katalog"
                   class="text-xs px-4 py-2 rounded-full border font-medium transition-colors
                       {{ ! $selectedCategory ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300 hover:text-blue-600' }}">
                    Semua
                </a>
                {{-- Per kategori --}}
                @foreach ($landingCategories as $cat)
                    <a href="{{ route('landing', ['category' => $cat->id]) }}#katalog"
                       class="text-xs px-4 py-2 rounded-full border font-medium transition-colors
                           {{ $selectedCategory == $cat->id
                               ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                               : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300 hover:text-blue-600' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </form>

        {{-- Grid buku --}}
        @if ($landingEbooks->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <i class="fa-solid fa-book-open text-4xl mb-4 block text-gray-300"></i>
                <p class="text-sm font-medium text-gray-500">Tidak ada buku yang ditemukan</p>
                <a href="{{ route('landing') }}#katalog"
                   class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                    Lihat semua buku
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-8">
                @foreach ($landingEbooks as $ebook)
                    <a href="{{ route('landing.books.show', $ebook) }}"
                       class="group bg-white rounded-2xl border border-gray-100 overflow-hidden
                              hover:border-blue-200 hover:shadow-lg transition-all duration-200">

                        {{-- Cover --}}
                        <div class="relative overflow-hidden" style="aspect-ratio:2/3">
                            <img src="{{ $ebook->cover_url }}"
                                 alt="{{ $ebook->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                 onerror="this.src='https://placehold.co/200x300?text=No+Cover'">

                            {{-- Availability badges --}}
                            <div class="absolute top-2 left-2 flex flex-col gap-1">
                                @if ($ebook->hasDigital())
                                    <span class="text-[9px] bg-blue-600 text-white font-semibold px-1.5 py-0.5 rounded-full leading-tight">
                                        Digital
                                    </span>
                                @endif
                                @if ($ebook->hasPhysical())
                                    <span class="text-[9px] bg-green-600 text-white font-semibold px-1.5 py-0.5 rounded-full leading-tight">
                                        Fisik
                                    </span>
                                @endif
                            </div>

                            {{-- Hover overlay --}}
                            <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors duration-200 flex items-center justify-center">
                                <span class="opacity-0 group-hover:opacity-100 transition-opacity bg-white text-blue-600 text-xs font-semibold px-3 py-1.5 rounded-full shadow-md">
                                    Lihat detail
                                </span>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-3">
                            <span class="text-[9px] bg-blue-50 text-blue-600 font-semibold px-1.5 py-0.5 rounded-full">
                                {{ $ebook->category->name }}
                            </span>
                            <p class="text-xs font-semibold text-gray-900 mt-1.5 leading-tight line-clamp-2">
                                {{ $ebook->title }}
                            </p>
                            <p class="text-[10px] text-gray-400 mt-0.5 truncate">
                                {{ $ebook->author->name }}
                            </p>
                            @if ($ebook->hasPhysical() && $ebook->physical_price)
                                <div class="flex items-center gap-1 mt-1.5">
                                    <p class="text-xs font-bold text-blue-600">
                                        {{ $ebook->formattedPhysicalPrice() }}
                                    </p>
                                    <span class="text-[8px] bg-green-100 text-green-700 font-semibold px-1 py-0.5 rounded">
                                        Free ongkir
                                    </span>
                                </div>
                            @endif
                        </div>

                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if ($landingEbooks->hasPages())
                <div class="flex justify-center">
                    {{ $landingEbooks->appends(request()->query())->links() }}
                </div>
            @endif
        @endif

    </div>
</section>