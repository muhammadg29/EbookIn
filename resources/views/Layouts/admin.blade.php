<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title', 'Widyabook')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-56 bg-white border-r border-gray-200 flex flex-col fixed top-0 left-0 h-full z-40">

        <div class="h-14 flex items-center px-5 border-b border-gray-200">
            <span class="font-bold text-indigo-600">Widyabook</span>
            <span class="ml-2 text-xs bg-indigo-100 text-indigo-600 px-1.5 py-0.5 rounded">Admin</span>
        </div>

        @php
            $pendingDonations = \App\Models\Donation::where('status', 'pending')->count();
        @endphp

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                Dashboard
            </a>

            {{-- Ebook --}}
            <a href="{{ route('admin.ebooks.index') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.ebooks*') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                Ebook
            </a>

            {{-- Donasi — dengan badge pending --}}
            <a href="{{ route('admin.donations.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.donations*') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                <span>Donasi</span>
                @if ($pendingDonations > 0)
                    <span class="bg-red-500 text-white text-xs font-medium px-1.5 py-0.5 rounded-full min-w-[20px] text-center">
                        {{ $pendingDonations > 99 ? '99+' : $pendingDonations }}
                    </span>
                @endif
            </a>

            {{-- Subscription — dengan child menu --}}
            <div x-data="{ open: {{ request()->routeIs('admin.subscriptions*') || request()->routeIs('admin.plans*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm
                        {{ request()->routeIs('admin.subscriptions*') || request()->routeIs('admin.plans*') ? 'text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span>Subscription</span>
                    <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div x-show="open" x-transition class="ml-3 mt-1 space-y-1 border-l-2 border-gray-100 pl-3">
                    <a href="{{ route('admin.subscriptions.index') }}"
                       class="block px-2 py-1.5 rounded-lg text-xs {{ request()->routeIs('admin.subscriptions.index') ? 'text-indigo-600 font-medium' : 'text-gray-500 hover:text-gray-700' }}">
                        Daftar Subscription
                    </a>
                    <a href="{{ route('admin.subscriptions.transactions') }}"
                       class="block px-2 py-1.5 rounded-lg text-xs {{ request()->routeIs('admin.subscriptions.transactions') ? 'text-indigo-600 font-medium' : 'text-gray-500 hover:text-gray-700' }}">
                        Riwayat Transaksi
                    </a>
                    <a href="{{ route('admin.plans.index') }}"
                       class="block px-2 py-1.5 rounded-lg text-xs {{ request()->routeIs('admin.plans*') ? 'text-indigo-600 font-medium' : 'text-gray-500 hover:text-gray-700' }}">
                        Paket Subscription
                    </a>
                </div>
            </div>

            {{-- Poin User --}}
            <a href="{{ route('admin.points.index') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.points*') ? 'bg-indigo-50 text-indigo-600 font-medium' : 'text-gray-600 hover:bg-gray-50' }}">
                Poin User
            </a>

        </nav>

        <div class="p-3 border-t border-gray-200">
            <p class="text-xs text-gray-500 mb-2 px-3">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-3 py-2 text-sm text-red-500 hover:bg-red-50 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- Main content --}}
    <div class="flex-1 ml-56">

        <header class="h-14 bg-white border-b border-gray-200 flex items-center px-6">
            <h1 class="text-sm font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>
        </header>

        <div class="px-6 pt-4">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <main class="p-6">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
