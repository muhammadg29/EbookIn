@php
$covers = [
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
    asset('storage/images/House_of_Glass.png'),
];
@endphp

<section id="beranda"
         class="relative min-h-screen overflow-hidden bg-[#020617]">

    {{-- ================= BACKGROUND ================= --}}

    <div class="absolute inset-0 scale-125 rotate-[8deg] opacity-25 animate-[pulse_10s_linear_infinite]">
        <div class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-4">
            @foreach($covers as $cover)
                <img src="{{ $cover }}"
                     class="h-64 w-full rounded-lg object-cover shadow-2xl"
                     loading="lazy">
            @endforeach
        </div>
    </div>

    {{-- Blue Overlay --}}

    <div class="absolute inset-0 bg-gradient-to-b from-[#020617]/70 via-[#07142b]/80 to-[#020617] z-10"></div>

    {{-- Side Overlay --}}

    <div class="absolute inset-0 bg-gradient-to-r from-[#020617] via-transparent to-[#020617] opacity-70 z-10"></div>

    {{-- Radial Overlay --}}

    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(37,99,235,.18),transparent_60%)] z-10"></div>

    {{-- Blur Blob --}}

    <div class="absolute -left-32 top-32 h-96 w-96 rounded-full bg-blue-600/20 blur-[120px] z-10"></div>
    <div class="absolute -right-32 bottom-20 h-80 w-80 rounded-full bg-cyan-500/20 blur-[120px] z-10"></div>

    {{-- ================= HERO ================= --}}

    <div x-data="{show:false}"
         x-init="setTimeout(()=>show=true,250)"
         class="relative z-20 flex min-h-screen items-center justify-center px-6">

        <div class="max-w-5xl text-center">

            <h1 x-show="show"
                x-transition.duration.700ms
                class="mt-8 text-5xl font-black leading-tight tracking-tight text-white md:text-7xl lg:text-8xl">
                Baca

                <span class="bg-gradient-to-r from-blue-400 via-cyan-300 to-blue-200 bg-clip-text text-transparent">
                    Tanpa Batas
                </span>

                <br>

                Dalam Satu Langkah
            </h1>

            <p x-show="show"
               x-transition.delay.200ms
               class="mx-auto mt-8 max-w-3xl text-lg leading-8 text-slate-300 md:text-xl">
                Jelajahi koleksi ebook pilihan dari berbagai kategori.
                Belajar, berkembang, dan nikmati pengalaman membaca digital
                yang nyaman, dan tanpa batas kapan pun Anda inginkan.
            </p>

            <div x-show="show"
                 x-transition.delay.400ms
                 class="mt-12 flex justify-center gap-5">
                <a href="{{ route('register') }}"
                   class="rounded-full bg-blue-600 px-10 py-5 text-lg font-bold text-white shadow-2xl transition-all duration-300 hover:scale-105 hover:bg-blue-500">
                    Get Started →
                </a>
            </div>

        </div>

    </div>

</section>