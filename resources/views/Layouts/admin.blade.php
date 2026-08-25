<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — MilariBuku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ── --}}
    @php
        $pendingDonations = \App\Models\Donation::where('status', 'pending')->count();
        $pendingOrders    = \App\Models\BookOrder::where('payment_status', 'paid')
                               ->where('shipping_status', 'pending')
                               ->count();
    @endphp

    <aside class="w-56 bg-gray-900 flex flex-col flex-shrink-0 sticky top-0 h-screen overflow-y-auto">

        {{-- Logo --}}
        <div class="px-5 py-4 border-b border-gray-700/50">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('storage/images/logo.png') }}"
                    alt="MilariBuku"
                    class="h-7 w-auto object-contain">
                <div>
                    <p class="text-sm font-bold text-white leading-tight">Milari Buku</p>
                    <p class="text-[10px] text-gray-400">Admin Panel</p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium transition-colors
                      {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="fa-solid fa-house w-4 text-center"></i>
                Dashboard
            </a>

            {{-- Ebook --}}
            <a href="{{ route('admin.ebooks.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium transition-colors
                      {{ request()->routeIs('admin.ebooks*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="fa-solid fa-book w-4 text-center"></i>
                Ebook
            </a>

            {{-- Donasi --}}
            <a href="{{ route('admin.donations.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition-colors
                      {{ request()->routeIs('admin.donations*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <span class="flex items-center gap-2.5">
                    <i class="fa-solid fa-gift w-4 text-center"></i>
                    Donasi Buku
                </span>
                @if ($pendingDonations > 0)
                    <span class="bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full leading-none">
                        {{ $pendingDonations }}
                    </span>
                @endif
            </a>

            {{-- Subscription --}}
            <div x-data="{ open: {{ request()->routeIs('admin.subscriptions*') || request()->routeIs('admin.plans*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition-colors
                           {{ request()->routeIs('admin.subscriptions*', 'admin.plans*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <i class="fa-solid fa-credit-card w-4 text-center"></i>
                        Subscription
                    </span>
                    <i class="fa-solid fa-chevron-down text-[9px] transition-transform" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-cloak class="mt-0.5 pl-9 space-y-0.5">
                    <a href="{{ route('admin.subscriptions.index') }}"
                       class="block px-3 py-1.5 rounded-lg text-xs transition-colors
                              {{ request()->routeIs('admin.subscriptions.index') ? 'text-blue-400 font-semibold' : 'text-gray-500 hover:text-white' }}">
                        Daftar Subscription
                    </a>
                    <a href="{{ route('admin.subscriptions.transactions') }}"
                       class="block px-3 py-1.5 rounded-lg text-xs transition-colors
                              {{ request()->routeIs('admin.subscriptions.transactions') ? 'text-blue-400 font-semibold' : 'text-gray-500 hover:text-white' }}">
                        Riwayat Transaksi
                    </a>
                    <a href="{{ route('admin.plans.index') }}"
                       class="block px-3 py-1.5 rounded-lg text-xs transition-colors
                              {{ request()->routeIs('admin.plans*') ? 'text-blue-400 font-semibold' : 'text-gray-500 hover:text-white' }}">
                        Paket Subscription
                    </a>
                </div>
            </div>

            {{-- Poin --}}
            <a href="{{ route('admin.points.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium transition-colors
                      {{ request()->routeIs('admin.points*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="fa-solid fa-coins w-4 text-center"></i>
                Poin User
            </a>

            {{-- Pesanan Buku Fisik --}}
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition-colors
                      {{ request()->routeIs('admin.orders*') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <span class="flex items-center gap-2.5">
                    <i class="fa-solid fa-box w-4 text-center"></i>
                    Pesanan Fisik
                </span>
                @if ($pendingOrders > 0)
                    <span class="bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full leading-none">
                        {{ $pendingOrders }}
                    </span>
                @endif
            </a>

        </nav>

        {{-- User info --}}
        <div class="px-3 py-3 border-t border-gray-700/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-7 h-7 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-400">Administrator</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="text-gray-500 hover:text-red-400 transition-colors p-1">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Main content ── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 h-14 flex items-center px-6 flex-shrink-0">
            <div class="flex items-center justify-between w-full">
                <h1 class="text-sm font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
                <div class="flex items-center gap-3">
                    {{-- Notifikasi admin --}}
                    @php
                        $adminNotifs = \App\Models\Notification::where('user_id', auth()->id())
                            ->whereNull('read_at')
                            ->count();
                    @endphp
                    @if ($adminNotifs > 0)
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="relative w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center
                                       hover:bg-gray-200 transition-colors">
                                <i class="fa-solid fa-bell text-gray-600 text-sm"></i>
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                            </button>
                            <div x-show="open" @click.outside="open = false" x-cloak x-transition
                                 class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl border border-gray-100 z-50">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-xs font-semibold text-gray-800">Notifikasi Admin</p>
                                </div>
                                @php
                                    $adminNotifList = \App\Models\Notification::where('user_id', auth()->id())
                                        ->latest()->limit(5)->get();
                                @endphp
                                <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
                                    @foreach ($adminNotifList as $notif)
                                        <div class="px-4 py-3 {{ $notif->isRead() ? '' : 'bg-blue-50/40' }}">
                                            <p class="text-xs font-semibold text-gray-900">{{ $notif->title }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                                            <p class="text-[10px] text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    <span class="text-xs text-gray-500">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Flash --}}
        @if (session('success') || session('error') || session('warning'))
            <div class="px-6 pt-4">
                @if (session('success'))
                    <div class="mb-3 p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('warning'))
                    <div class="mb-3 p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-700 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-amber-500 flex-shrink-0"></i>
                        {{ session('warning') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-3 p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0"></i>
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        {{-- Content --}}
        <main class="flex-1 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
