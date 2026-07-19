@extends('layouts.app')

@section('title', $ebook->title)

@section('content')

    <div class="max-w-3xl mx-auto">

        <a href="{{ route('user.ebooks') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 mb-6">
            ← Kembali ke katalog
        </a>

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden mb-6">
            <div class="flex gap-6 p-6">

                {{-- Cover --}}
                <div class="w-36 flex-shrink-0">
                    <img src="{{ $ebook->cover_url }}" alt="{{ $ebook->title }}"
                         class="w-full rounded-xl shadow-sm border border-gray-200"
                         onerror="this.src='https://placehold.co/200x300?text=No+Cover'">
                </div>

                {{-- Detail --}}
                <div class="flex-1">
                    <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-1 rounded-full">
                        {{ $ebook->category->name }}
                    </span>
                    <h1 class="text-xl font-semibold text-gray-900 mt-3 mb-1">{{ $ebook->title }}</h1>
                    <p class="text-sm text-gray-500">{{ $ebook->author->name }} · {{ $ebook->publisher->name }}</p>

                    {{-- Rating rata-rata --}}
                    @if ($ebook->reviews->count() > 0)
                        @php $avgRating = round($ebook->reviews->avg('rating'), 1); @endphp
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-amber-400 text-sm">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($avgRating) ? '★' : '☆' }}
                                @endfor
                            </span>
                            <span class="text-sm text-gray-600">{{ $avgRating }} ({{ $ebook->reviews->count() }} ulasan)</span>
                        </div>
                    @endif

                    {{-- Progress --}}
                    @if ($progress && $progress->progress_percent > 0)
                        <div class="mt-4">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>Progress membaca</span>
                                <span>{{ $progress->progress_percent }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="bg-indigo-500 h-1.5 rounded-full"
                                     style="width: {{ $progress->progress_percent }}%"></div>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol baca --}}
                    <div class="mt-5">
                        @auth
                            @if (auth()->user()->subscriptions()->where('status','active')->where('expires_at','>',now())->exists())
                                <a href="{{ route('user.read', $ebook) }}"
                                   class="inline-block px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                                    {{ $progress ? 'Lanjut Membaca' : 'Mulai Membaca' }}
                                </a>
                            @else
                                <a href="{{ route('user.subscribe') }}"
                                   class="inline-block px-6 py-2.5 bg-yellow-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-600">
                                    Subscribe untuk Membaca
                                </a>
                                <p class="text-xs text-gray-400 mt-2">Butuh subscription aktif untuk membaca ebook</p>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            @if ($ebook->description)
                <div class="px-6 pb-6 border-t border-gray-100 pt-4">
                    <h2 class="text-sm font-semibold text-gray-700 mb-2">Deskripsi</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $ebook->description }}</p>
                </div>
            @endif
        </div>

        {{-- Section Review --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">
                Ulasan ({{ $ebook->reviews->count() }})
            </h2>

            {{-- Form tulis review --}}
            @auth
                @if ($userReview)
                    {{-- Sudah pernah review --}}
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mb-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs text-indigo-600 font-medium mb-1">Ulasan kamu</p>
                                <span class="text-amber-400">{{ $userReview->starDisplay() }}</span>
                                @if ($userReview->comment)
                                    <p class="text-sm text-gray-600 mt-1">{{ $userReview->comment }}</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('user.reviews.destroy', $userReview) }}"
                                  onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @elseif ($progress)
                    {{-- Sudah baca, belum review --}}
                    <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 mb-5">
                        <p class="text-sm font-medium text-gray-700 mb-3">Tulis Ulasan</p>
                        <form method="POST" action="{{ route('user.reviews.store', $ebook) }}">
                            @csrf
                            {{-- Rating --}}
                            <div class="mb-3">
                                <label class="block text-xs text-gray-600 mb-2">Rating</label>
                                <div class="flex gap-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $i }}"
                                                   {{ old('rating') == $i ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <span class="text-2xl text-gray-300 peer-checked:text-amber-400 hover:text-amber-300 transition-colors">★</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            {{-- Komentar --}}
                            <div class="mb-3">
                                <label class="block text-xs text-gray-600 mb-1">Komentar (opsional)</label>
                                <textarea name="comment" rows="3"
                                    placeholder="Bagikan pendapat kamu tentang buku ini..."
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit"
                                class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                                Kirim Ulasan
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-gray-50 rounded-xl border border-dashed border-gray-300 p-4 mb-5 text-center">
                        <p class="text-sm text-gray-500">Kamu harus membaca buku ini dulu untuk bisa memberikan ulasan.</p>
                    </div>
                @endif
            @endauth

            {{-- Daftar review --}}
            @if ($ebook->reviews->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">Belum ada ulasan untuk buku ini.</p>
            @else
                <div class="space-y-4">
                    @foreach ($ebook->reviews as $review)
                        <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-sm font-medium text-gray-800">{{ $review->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $review->created_at->format('d M Y') }}</p>
                            </div>
                            <span class="text-amber-400 text-sm">{{ $review->starDisplay() }}</span>
                            @if ($review->comment)
                                <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

@endsection
