<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Milari Buku') — Platform Baca Digital</title>
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-300 via-white to-blue-500 flex items-center justify-center p-4 relative font-['Plus_Jakarta_Sans']">
    

    <div class="w-full max-w-md relative z-10 animate-fadeInUp">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="text-3xl font-extrabold text-blue-700 drop-shadow-md tracking-tight">
                Milari Buku
            </a>
            <p class="text-sm text-blue-700 drop-shadow-sm mt-1">Platform Baca Digital</p>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-500/20 backdrop-blur-sm border-l-4 border-green-500 rounded-r-lg text-green-900 text-sm flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="mb-4 p-3 bg-yellow-500/20 backdrop-blur-sm border-l-4 border-yellow-500 rounded-r-lg text-yellow-900 text-sm flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                {{ session('warning') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-3 bg-red-500/20 backdrop-blur-sm border-l-4 border-red-500 rounded-r-lg text-red-900 text-sm flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Card utama dengan efek Glassmorphism --}}
        <div class="bg-white/20 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 p-8 transition-all duration-300 hover:shadow-3xl">
            @yield('content')
        </div>

        {{-- Footer kecil --}}
        <p class="text-center text-xs text-blue-700 drop-shadow-sm mt-6">
            &copy; {{ date('Y') }} Milari Buku. All rights reserved.
        </p>
    </div>

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out both;
        }

        /* Perbaikan kontras teks di dalam card glassmorphism */
        .bg-white\/20 .text-gray-900 { color: #1a1a2e; }
        .bg-white\/20 .text-gray-700 { color: #2d2d44; }
        .bg-white\/20 .text-gray-500 { color: #4a4a6a; }
        .bg-white\/20 .text-gray-400 { color: #6b6b8a; }
        .bg-white\/20 .text-gray-600 { color: #3d3d5c; }
        .bg-white\/20 input { background-color: rgba(255,255,255,0.7); }
        .bg-white\/20 input::placeholder { color: #8888aa; }
        .bg-white\/20 label { color: #2d2d44; }
        .bg-white\/20 a { color: #4f46e5; }
        .bg-white\/20 a:hover { color: #4338ca; }
    </style>
</body>
</html>