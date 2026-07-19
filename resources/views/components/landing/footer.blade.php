<footer class="relative overflow-hidden bg-[#020617] text-white">

    {{-- Background --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(37,99,235,.10),transparent_45%)]"></div>

    <div class="absolute -top-24 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-blue-600/15 blur-[120px]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-20">

        <div class="flex flex-col items-start justify-between gap-12 lg:flex-row">

            {{-- Logo --}}
            <div class="max-w-lg">

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-xl font-black">
                        W
                    </div>
                    <h2 class="text-3xl font-black tracking-tight">
                        Milari Buku
                    </h2>
                </div>

                <p class="mt-6 leading-8 text-slate-400">
                    Platform ebook digital modern yang menghadirkan
                    pengalaman membaca yang nyaman, cepat, dan dapat
                    diakses kapan saja melalui berbagai perangkat.
                </p>

            </div>

            {{-- Social --}}
            <div>
                <h3 class="mb-6 text-lg font-semibold">
                    Ikuti Kami
                </h3>

                <div class="flex gap-4">
                    <a href="#"
                       class="flex h-12 w-12 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:-translate-y-1 hover:border-blue-400/30 hover:bg-blue-500/20">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a href="#"
                       class="flex h-12 w-12 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:-translate-y-1 hover:border-pink-400/30 hover:bg-pink-500/20">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#"
                       class="flex h-12 w-12 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:-translate-y-1 hover:border-slate-300/30 hover:bg-white/10">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>

                    <a href="#"
                       class="flex h-12 w-12 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:-translate-y-1 hover:border-blue-300/30 hover:bg-blue-400/20">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                </div>

            </div>

        </div>

        {{-- Bottom --}}
        <div class="mt-16 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-sm text-slate-500 md:flex-row">
            <p>
                © {{ date('Y') }} Milari Buku. All rights reserved.
            </p>
        </div>

    </div>

</footer>