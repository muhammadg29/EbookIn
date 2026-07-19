<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Milari Buku') — Platform Baca Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <nav class="bg-indigo-800 border-b border-white sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-14">

            <a href="{{ route('user.dashboard') }}" class="text-lg font-bold text-white">
                Milari Buku
            </a>

            <div class="flex items-center gap-6">
                <a href="{{ route('user.ebooks') }}"
                   class="text-sm text-white/80 hover:text-white {{ request()->routeIs('user.ebooks*') ? 'text-white font-medium' : '' }}">
                    Katalog
                </a>
                <a href="{{ route('user.donations') }}"
                   class="text-sm text-white/80 hover:text-white {{ request()->routeIs('user.donations*') ? 'text-white font-medium' : '' }}">
                    Donasi Buku
                </a>
                <a href="{{ route('user.subscribe') }}"
                   class="text-sm text-white/80 hover:text-white {{ request()->routeIs('user.subscribe*') ? 'text-white font-medium' : '' }}">
                    Subscription
                </a>
            </div>

            <div class="flex items-center gap-3">

                {{-- Saldo poin --}}
                @auth
                    <span class="text-xs bg-white/20 text-white px-2 py-1 rounded-full font-medium">
                        {{ auth()->user()->pointWallet?->balance ?? 0 }} poin
                    </span>
                @endauth

                {{-- Bell notifikasi --}}
                @auth
                    @php
                        $unreadCount = \App\Models\Notification::forUser(auth()->id())->unread()->count();
                        $notifications = \App\Models\Notification::forUser(auth()->id())->latest()->limit(5)->get();
                    @endphp
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open; $nextTick(() => markRead())"
                            class="relative p-1.5 text-white/80 hover:text-white rounded-lg">
                            {{-- Bell icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            {{-- Badge --}}
                            @if ($unreadCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-medium">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        {{-- Dropdown notifikasi --}}
                        <div x-show="open"
                             @click.outside="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-200 z-50"
                             style="display:none">

                            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-700">Notifikasi</p>
                                @if ($unreadCount > 0)
                                    <form method="POST" action="{{ route('user.notifications.read') }}">
                                        @csrf
                                        <button type="submit" class="text-xs text-indigo-600 hover:underline">
                                            Tandai semua dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if ($notifications->isEmpty())
                                <div class="px-4 py-6 text-center text-sm text-gray-400">
                                    Tidak ada notifikasi
                                </div>
                            @else
                                <div class="divide-y divide-gray-50 max-h-72 overflow-y-auto">
                                    @foreach ($notifications as $notif)
                                        <div class="px-4 py-3 {{ $notif->isRead() ? 'bg-white' : 'bg-indigo-50' }}">
                                            <p class="text-sm font-medium text-gray-800">{{ $notif->title }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endauth

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-white/80 hover:text-white">Logout</button>
                </form>

            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    <div class="max-w-6xl mx-auto px-4 pt-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700 text-sm">
                {{ session('warning') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1 max-w-6xl mx-auto px-4 py-6 w-full">
        @yield('content')
    </main>

    <footer class="bg-indigo-800 text-white mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

                {{-- Profil --}}
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Milari Buku</h3>
                    <p class="mt-2 text-sm text-white/80">
                        Platform baca digital yang menyediakan ribuan ebook berkualitas. Dukung penulis dan dapatkan poin dengan donasi buku.
                    </p>
                </div>

                {{-- Alamat --}}
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider">Alamat</h3>
                    <p class="mt-2 text-sm text-white/80">
                        Jl. Contoh No. 123<br>
                        Kota Yogyakarta, 55111<br>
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

    <script>
    function markRead() {
        fetch('{{ route('user.notifications.read') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        });
    }
    </script>

    @stack('scripts')
</body>
</html>