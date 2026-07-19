<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO --}}
    <title>@yield('title', 'Milari Buku')</title>

    <meta name="description"
        content="Milari Buku adalah platform digital ebook subscription yang memungkinkan Anda membaca ribuan ebook kapan saja dan di mana saja.">

    <meta name="keywords"
        content="ebook, buku digital, subscription ebook, milari buku, membaca online">

    <meta name="author" content="milaribuku">

    {{-- Favicon (opsional) --}}
    {{-- <link rel="icon" href="{{ asset('favicon.ico') }}"> --}}

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    {{-- Vite --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

</head>

<body
    class="font-['Plus_Jakarta_Sans']">

    {{-- Content --}}
    @yield('content')

    @stack('scripts')

</body>

</html>