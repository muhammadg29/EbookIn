<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Milari Buku') — Platform Baca Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

{{-- ── Navbar ── --}}
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">

        {{-- Logo --}}
        <a href="{{ route('user.ebooks') }}" class="flex items-center gap-2.5 flex-shrink-0">
            <img src="{{ asset('storage/images/logo.png') }}"
                alt="MilariBuku"
                class="h-8 w-auto object-contain">
            <span class="text-base font-bold text-gray-900">
                Milari<span class="text-blue-600">Buku</span>
            </span>
        </a>

        {{-- Nav links desktop --}}
        <div class="hidden md:flex items-center gap-0.5">
            <a href="{{ route('user.ebooks') }}"
               class="text-sm px-3 py-2 rounded-lg transition-colors font-medium
                      {{ request()->routeIs('user.ebooks*', 'user.dashboard', 'user.read') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                Katalog
            </a>
            <a href="{{ route('user.donations') }}"
               class="text-sm px-3 py-2 rounded-lg transition-colors font-medium
                      {{ request()->routeIs('user.donations*') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                Donasi Buku
            </a>
            <a href="{{ route('user.subscribe') }}"
               class="text-sm px-3 py-2 rounded-lg transition-colors font-medium
                      {{ request()->routeIs('user.subscribe*') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                Subscription
            </a>
            <a href="{{ route('user.orders.index') }}"
               class="text-sm px-3 py-2 rounded-lg transition-colors font-medium
                      {{ request()->routeIs('user.orders*') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                Pesanan
            </a>
        </div>

        {{-- Kanan: poin + notif + user + hamburger --}}
        <div class="flex items-center gap-2.5 flex-shrink-0">

            {{-- Poin --}}
            @auth
                <div class="hidden sm:flex items-center gap-1.5 bg-blue-50 text-blue-600 text-xs font-semibold
                            px-3 py-1.5 rounded-full border border-blue-100">
                    <i class="fa-solid fa-coins text-xs"></i>
                    {{ auth()->user()->pointWallet?->balance ?? 0 }} poin
                </div>
            @endauth

            {{-- Notifikasi --}}
            @auth
                @php
                    $unreadCount   = \App\Models\Notification::where('user_id', auth()->id())->whereNull('read_at')->count();
                    $notifications = \App\Models\Notification::where('user_id', auth()->id())->latest()->limit(6)->get();
                @endphp
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="relative w-9 h-9 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-bell text-gray-600 text-sm"></i>
                        @if ($unreadCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </button>
                    <div x-show="open" @click.outside="open = false" x-cloak x-transition
                         class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <p class="text-xs font-bold text-gray-900">Notifikasi</p>
                            @if ($unreadCount > 0)
                                <form method="POST" action="{{ route('user.notifications.read') }}">
                                    @csrf
                                    <button type="submit" class="text-[10px] text-blue-600 hover:underline font-medium">
                                        Tandai semua dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                        @if ($notifications->isEmpty())
                            <div class="px-4 py-10 text-center">
                                <i class="fa-solid fa-bell-slash text-gray-300 text-2xl mb-2 block"></i>
                                <p class="text-xs text-gray-400">Tidak ada notifikasi</p>
                            </div>
                        @else
                            <div class="divide-y divide-gray-50 max-h-80 overflow-y-auto">
                                @foreach ($notifications as $notif)
                                    @php
                                        $iconMap = [
                                            'donation_approved' => ['icon' => 'fa-coins',       'bg' => 'bg-green-100',  'color' => 'text-green-600'],
                                            'donation_rejected' => ['icon' => 'fa-xmark',        'bg' => 'bg-red-100',    'color' => 'text-red-500'],
                                            'order_confirmed'   => ['icon' => 'fa-circle-check', 'bg' => 'bg-blue-100',   'color' => 'text-blue-600'],
                                            'order_shipped'     => ['icon' => 'fa-truck',         'bg' => 'bg-indigo-100', 'color' => 'text-indigo-600'],
                                            'order_completed'   => ['icon' => 'fa-house',         'bg' => 'bg-green-100',  'color' => 'text-green-600'],
                                            'order_new'         => ['icon' => 'fa-box',           'bg' => 'bg-orange-100', 'color' => 'text-orange-600'],
                                        ];
                                        $style = $iconMap[$notif->type] ?? ['icon' => 'fa-bell', 'bg' => 'bg-gray-100', 'color' => 'text-gray-500'];
                                    @endphp
                                    <div class="px-4 py-3 hover:bg-gray-50 transition-colors {{ $notif->isRead() ? '' : 'bg-blue-50/40' }}">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 {{ $style['bg'] }} rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                                <i class="fa-solid {{ $style['icon'] }} {{ $style['color'] }} text-xs"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-semibold text-gray-900 leading-tight">{{ $notif->title }}</p>
                                                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                                                <p class="text-[10px] text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                            </div>
                                            @if (!$notif->isRead())
                                                <div class="w-1.5 h-1.5 bg-blue-500 rounded-full flex-shrink-0 mt-1.5"></div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="px-4 py-2.5 border-t border-gray-100 bg-gray-50 text-center">
                                <p class="text-[10px] text-gray-400">Menampilkan {{ $notifications->count() }} notifikasi terbaru</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endauth

            {{-- Wishlist dropdown --}}
            @auth
                @php
                    $wishlistItems = \App\Models\Wishlist::where('user_id', auth()->id())
                        ->with(['ebook.author'])
                        ->latest()
                        ->limit(5)
                        ->get();
                    $wishlistTotal = \App\Models\Wishlist::where('user_id', auth()->id())->count();
                @endphp

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="relative w-9 h-9 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center
                            justify-center transition-colors">
                        <i class="fa-regular fa-heart text-gray-600 text-sm"></i>
                        @if ($wishlistTotal > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </button>

                    <div x-show="open" @click.outside="open = false" x-cloak x-transition
                        class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">

                        {{-- Header --}}
                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <p class="text-xs font-bold text-gray-900">Wishlist</p>
                            <span class="text-[10px] text-gray-400">{{ $wishlistTotal }} buku</span>
                        </div>

                        {{-- List --}}
                        @if ($wishlistItems->isEmpty())
                            <div class="px-4 py-8 text-center">
                                <i class="fa-regular fa-heart text-gray-300 text-2xl mb-2 block"></i>
                                <p class="text-xs text-gray-400">Wishlist masih kosong</p>
                            </div>
                        @else
                            <div class="divide-y divide-gray-50 max-h-72 overflow-y-auto">
                                @foreach ($wishlistItems as $item)
                                    <div class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                                        <img src="{{ $item->ebook->cover_url }}"
                                            alt="{{ $item->ebook->title }}"
                                            class="w-9 h-12 object-cover rounded-lg border border-gray-200 flex-shrink-0"
                                            onerror="this.src='https://placehold.co/36x48?text=?'">
                                        <div class="flex-1 min-w-0">
                                            <a href="{{ route('user.ebooks.show', $item->ebook) }}"
                                            @click="open = false"
                                            class="text-xs font-semibold text-gray-900 line-clamp-1 hover:text-blue-600">
                                                {{ $item->ebook->title }}
                                            </a>
                                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $item->ebook->author->name }}</p>
                                            @if ($item->ebook->hasPhysical())
                                                <p class="text-[10px] font-bold text-blue-600 mt-0.5">
                                                    {{ $item->ebook->formattedPhysicalPrice() }}
                                                </p>
                                            @endif
                                        </div>
                                        <form method="POST"
                                            action="{{ route('user.wishlist.destroy', $item) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                class="w-6 h-6 flex items-center justify-center text-gray-300
                                                    hover:text-red-500 transition-colors flex-shrink-0">
                                                <i class="fa-solid fa-xmark text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Footer --}}
                            <div class="px-4 py-2.5 border-t border-gray-100 bg-gray-50">
                                <a href="{{ route('user.wishlist.index') }}"
                                @click="open = false"
                                class="block text-center text-xs font-semibold text-blue-600 hover:underline">
                                    Lihat Semua Wishlist →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endauth

            {{-- User menu desktop --}}
            @auth
                <div class="hidden md:block relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 rounded-lg px-3 py-2 transition-colors">
                        <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="text-sm font-medium text-gray-700 max-w-24 truncate">{{ auth()->user()->name }}</span>
                        <i class="fa-solid fa-chevron-down text-gray-400 text-xs" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-cloak x-transition
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                        <div class="px-4 py-2.5 border-b border-gray-100">
                            <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-gray-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('user.orders.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fa-solid fa-box text-gray-400 text-xs w-4 text-center"></i> Pesanan Saya
                        </a>
                        <a href="{{ route('user.donations') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fa-solid fa-gift text-gray-400 text-xs w-4 text-center"></i> Donasi Saya
                        </a>
                        <a href="{{ route('user.subscribe') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fa-solid fa-crown text-gray-400 text-xs w-4 text-center"></i> Subscription
                        </a>
                        <a href="{{ route('user.wishlist.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fa-regular fa-heart text-gray-400 text-xs w-4 text-center"></i> Wishlist
                        </a>
                        <div class="border-t border-gray-100 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fa-solid fa-right-from-bracket text-xs w-4 text-center"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            {{-- Hamburger button mobile --}}
            <button @click="mobileOpen = !mobileOpen"
                class="md:hidden w-9 h-9 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition-colors">
                <i class="fa-solid fa-bars text-gray-600 text-sm" x-show="!mobileOpen"></i>
                <i class="fa-solid fa-xmark text-gray-600 text-sm" x-show="mobileOpen" x-cloak></i>
            </button>

        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobileOpen" x-cloak x-transition
         class="md:hidden bg-white border-t border-gray-100 px-4 py-3 space-y-1">

        @auth
            {{-- Info user mobile --}}
            <div class="flex items-center gap-3 px-3 py-3 mb-2 bg-gray-50 rounded-xl">
                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <div class="ml-auto flex items-center gap-1.5 bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full border border-blue-100 flex-shrink-0">
                    <i class="fa-solid fa-coins text-xs"></i>
                    {{ auth()->user()->pointWallet?->balance ?? 0 }}
                </div>
            </div>
        @endauth

            <a href="{{ route('user.ebooks') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ request()->routeIs('user.ebooks*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }}">
                <i class="fa-solid fa-books w-4 text-center text-gray-400"></i> Katalog
            </a>
            <a href="{{ route('user.donations') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ request()->routeIs('user.donations*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }}">
                <i class="fa-solid fa-gift w-4 text-center text-gray-400"></i> Donasi Buku
            </a>
            <a href="{{ route('user.subscribe') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ request()->routeIs('user.subscribe*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }}">
                <i class="fa-solid fa-crown w-4 text-center text-gray-400"></i> Subscription
            </a>
            <a href="{{ route('user.orders.index') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ request()->routeIs('user.orders*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }}">
                <i class="fa-solid fa-box w-4 text-center text-gray-400"></i> Pesanan
            </a>
            <a href="{{ route('user.wishlist.index') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ request()->routeIs('user.wishlist*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-50' }}">
                <i class="fa-regular fa-heart w-4 text-center text-gray-400"></i> Wishlist
            </a>

            @auth
                <div class="border-t border-gray-100 pt-2 mt-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    {{-- ── Flash messages ── --}}
    @if (session('success') || session('warning') || session('error'))
        <div class="max-w-7xl mx-auto px-6 pt-4">
            @if (session('success'))
                <div class="mb-3 p-3.5 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('warning'))
                <div class="mb-3 p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-amber-700 text-sm flex items-center gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 flex-shrink-0"></i>
                    {{ session('warning') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-3 p-3.5 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>
    @endif

    {{-- ── Content ── --}}
    <main class="flex-1 w-full relative overflow-hidden bg-slate-50">

        {{-- Background Pattern --}}
        <div class="absolute inset-0 pointer-events-none">

            <svg
                class="absolute inset-0 w-full h-full"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1440 900"
                preserveAspectRatio="xMidYMid slice"
            >
                <defs>

                    {{-- Pattern kubus --}}
                    <pattern
                        id="cubePattern"
                        width="180"
                        height="156"
                        patternUnits="userSpaceOnUse"
                    >
                        <g
                            fill="none"
                            stroke="#94a3b8"
                            stroke-width="1.5"
                            stroke-opacity="0.05"
                        >

                            {{-- Atas kubus --}}
                            <path d="
                                M 0 52
                                L 90 0
                                L 180 52
                                L 90 104
                                Z
                            "/>

                            {{-- Sisi kiri --}}
                            <path d="
                                M 0 52
                                L 90 104
                                L 90 156
                                L 0 104
                                Z
                            "/>

                            {{-- Sisi kanan --}}
                            <path d="
                                M 180 52
                                L 90 104
                                L 90 156
                                L 180 104
                                Z
                            "/>

                        </g>
                    </pattern>

                </defs>

                {{-- Pattern memenuhi seluruh background --}}
                <rect
                    x="-90"
                    y="-78"
                    width="1620"
                    height="1056"
                    fill="url(#cubePattern)"
                />

            </svg>

        </div>

        {{-- Content --}}
        <div class="relative max-w-7xl mx-auto px-6 py-6 w-full">
            @yield('content')
        </div>

    </main>

    {{-- ── Footer ── --}}
    <footer class="bg-indigo-800 text-white w-full">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

                {{-- Profil --}}
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">
                        Milari Buku</h3>
                    <p class="mt-2 text-sm text-white/80">
                        Platform baca digital yang menyediakan ribuan ebook berkualitas. Dukung penulis dan dapatkan poin dengan donasi buku.
                    </p>
                </div>

                {{-- Alamat --}}
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Alamat</h3>
                    <p class="mt-2 text-sm text-white/80">
                        Jl. Cibaduyut. 123<br>
                        Kota Bandung, 55111<br>
                        Indonesia
                    </p>
                </div>

                {{-- Metode Pembayaran --}}
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Metode Pembayaran</h3>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="inline-block bg-white/10 rounded px-2 py-1 text-xs">BCA</span>
                        <span class="inline-block bg-white/10 rounded px-2 py-1 text-xs">Mandiri</span>
                        <span class="inline-block bg-white/10 rounded px-2 py-1 text-xs">BNI</span>
                        <span class="inline-block bg-white/10 rounded px-2 py-1 text-xs">QRIS</span>
                        <span class="inline-block bg-white/10 rounded px-2 py-1 text-xs">OVO</span>
                    </div>
                </div>

                {{-- Social Media --}}
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Ikuti Kami</h3>
                    <div class="mt-2 flex space-x-4">
                        {{-- WhatsApp --}}
                        <a href="#" class="text-white/70 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                        {{-- Instagram --}}
                        <a href="#" class="text-white/70 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                        {{-- YouTube --}}
                        <a href="#" class="text-white/70 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        {{-- LinkedIn --}}
                        <a href="#" class="text-white/70 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>

            </div>

            {{-- Copyright --}}
            <div class="mt-8 border-t border-white/20 pt-4 text-center text-xs text-white/60">
                &copy; {{ date('Y') }} Milari Buku. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp CTA --}}
    <a href="https://wa.me/{{ preg_replace('/\D/', '', config('app.admin_whatsapp')) }}?text={{ urlencode('Halo Admin MilariBuku, saya ingin bertanya mengenai...') }}"
    target="_blank"
    class="fixed bottom-6 left-6 z-50 flex items-center gap-2.5 bg-green-500 hover:bg-green-600
            text-white text-sm font-semibold px-4 py-3 rounded-full shadow-lg
            hover:shadow-xl transition-all duration-200 group">
        <i class="fa-brands fa-whatsapp text-xl"></i>
        <span class="max-w-0 overflow-hidden group-hover:max-w-xs transition-all duration-300 whitespace-nowrap">
            Hubungi Admin
        </span>
    </a>

</body>
</html>
