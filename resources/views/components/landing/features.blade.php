<section id="fitur" class="relative overflow-hidden bg-slate-50 py-28">

    {{-- Background --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(37,99,235,.08),transparent_35%)]"></div>

    <div class="absolute -top-32 -right-32 h-[520px] w-[520px] rounded-full bg-blue-500/10 blur-[150px] animate-[pulse_10s_ease-in-out_infinite]"></div>

    <div class="absolute -bottom-40 -left-32 h-[420px] w-[420px] rounded-full bg-cyan-400/10 blur-[140px] animate-[pulse_12s_ease-in-out_infinite]"></div>

    {{-- Grid Pattern --}}
    <div class="absolute inset-0 opacity-[0.03] [background-image:linear-gradient(to_right,#2563eb_1px,transparent_1px),linear-gradient(to_bottom,#2563eb_1px,transparent_1px)] [background-size:40px_40px]"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-6">

        {{-- Heading --}}
        <div class="max-w-3xl">
            <span class="rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                Features
            </span>

            <h2 class="mt-6 text-4xl font-bold tracking-tight text-slate-900 md:text-5xl">
                Semua yang dibutuhkan
                <br>
                untuk menikmati ebook.
            </h2>

            <p class="mt-5 text-lg text-slate-600">
                Pengalaman membaca digital yang cepat,
                nyaman, dan dapat diakses kapan saja.
            </p>
        </div>

        {{-- Cards --}}
        <div class="mt-16 grid gap-6 md:grid-cols-2 xl:grid-cols-4">

            @php
                $features = [
                    [
                        'icon' => 'fa-book-open',
                        'title' => 'Koleksi Ebook',
                        'desc' => 'Ribuan ebook pilihan dari berbagai kategori untuk menemani aktivitas membaca.',
                        'color' => 'text-cyan-300/80',
                        'delay' => '0ms'
                    ],
                    [
                        'icon' => 'fa-tablet-screen-button',
                        'title' => 'Reader Modern',
                        'desc' => 'EPUB Reader cepat, nyaman, dan dibuat untuk pengalaman membaca terbaik.',
                        'color' => 'text-blue-300/80',
                        'delay' => '120ms'
                    ],
                    [
                        'icon' => 'fa-mobile-screen-button',
                        'title' => 'Multi Device',
                        'desc' => 'Lanjutkan membaca di laptop, tablet, maupun smartphone.',
                        'color' => 'text-cyan-300/80',
                        'delay' => '240ms'
                    ],
                    [
                        'icon' => 'fa-bookmark',
                        'title' => 'Bookmark',
                        'desc' => 'Progress membaca tersimpan otomatis dan selalu tersinkron.',
                        'color' => 'text-pink-300/80',
                        'delay' => '360ms'
                    ],
                ];
            @endphp

            @foreach($features as $feature)
                <div
                    x-data="{show:false}"
                    x-intersect="show=true"
                    :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                    style="transition-delay: {{ $feature['delay'] }}"
                    class="group
                        relative
                        h-[360px]
                        overflow-hidden
                        rounded-[30px]
                        border
                        border-slate-200/70
                        bg-gradient-to-br
                        from-[#132a59]
                        via-[#1b234c]
                        to-[#231635]
                        p-8
                        transition-all
                        duration-700
                        hover:-translate-y-3
                        hover:border-blue-400/20
                        hover:shadow-[0_20px_60px_rgba(37,99,235,.18)]">

                    {{-- Glow --}}
                    <div class="absolute -right-16 -bottom-16 h-52 w-52 rounded-full bg-blue-500/20 blur-3xl transition-all duration-700 group-hover:scale-125"></div>

                    {{-- Light Line --}}
                    <div class="absolute left-0 top-0 h-px w-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                    {{-- Content --}}
                    <div class="relative z-10">
                        <h3 class="max-w-[80%] text-3xl font-bold leading-tight text-white">
                            {{ $feature['title'] }}
                        </h3>

                        <p class="mt-5 max-w-[82%] leading-7 text-slate-300">
                            {{ $feature['desc'] }}
                        </p>
                    </div>

                    {{-- Illustration --}}
                    <div class="absolute bottom-6 right-6 pointer-events-none">
                        <i class="fa-solid {{ $feature['icon'] }} text-7xl {{ $feature['color'] }} transition-all duration-500 group-hover:scale-110 group-hover:-translate-y-2 group-hover:rotate-6"></i>
                    </div>
                </div>
            @endforeach

        </div>

    </div>

</section>