<section id="faq" class="relative overflow-hidden bg-slate-50 py-28">

    {{-- ================= Background ================= --}}

    {{-- Radial Light --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(37,99,235,.08),transparent_35%)]"></div>

    {{-- Blue Glow --}}
    <div class="absolute -top-32 -left-32 h-[520px] w-[520px] rounded-full bg-blue-500/10 blur-[150px] animate-[pulse_10s_ease-in-out_infinite]"></div>

    {{-- Cyan Glow --}}
    <div class="absolute -bottom-40 -right-32 h-[420px] w-[420px] rounded-full bg-cyan-400/10 blur-[140px] animate-[pulse_12s_ease-in-out_infinite]"></div>

    {{-- Grid Pattern --}}
    <div class="absolute inset-0 opacity-[0.03] [background-image:linear-gradient(to_right,#2563eb_1px,transparent_1px),linear-gradient(to_bottom,#2563eb_1px,transparent_1px)] [background-size:40px_40px]"></div>

    <div class="relative z-10 mx-auto max-w-5xl px-6">

        {{-- ================= Heading ================= --}}

        <div
            x-data="{show:false}"
            x-intersect="show=true"
            :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
            class="mx-auto max-w-3xl text-center transition-all duration-700">

            <span class="inline-flex rounded-full border border-blue-200 bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                Frequently Asked Questions
            </span>

            <h2 class="mt-6 text-4xl font-bold tracking-tight text-slate-900 md:text-5xl">
                Masih ada
                <span class="text-blue-600">pertanyaan?</span>
            </h2>

            <p class="mt-5 text-lg leading-8 text-slate-600">
                Temukan jawaban dari pertanyaan yang paling sering diajukan mengenai layanan Milari Buku.
            </p>

        </div>

        {{-- ================= FAQ ================= --}}

        <div class="mt-16 space-y-5">

            @php
                $faqs = [
                    [
                        'q' => 'Apa itu Milari Buku?',
                        'a' => 'Milari Buku adalah platform berlangganan ebook yang memungkinkan Anda membaca berbagai koleksi buku digital dalam satu akun.'
                    ],
                    [
                        'q' => 'Apakah ebook bisa diunduh?',
                        'a' => 'Tidak. Seluruh ebook hanya dapat dibaca melalui EPUB Reader platform Milari Buku untuk melindungi hak cipta penulis dan penerbit.'
                    ],
                    [
                        'q' => 'Apakah dapat digunakan di smartphone?',
                        'a' => 'Ya. Platform Milari Buku dapat diakses melalui laptop, tablet, maupun smartphone dengan progress membaca yang tersimpan.'
                    ],
                    [
                        'q' => 'Bagaimana sistem poin bekerja?',
                        'a' => 'Poin diperoleh melalui donasi buku fisik yang telah diverifikasi admin dan dapat digunakan untuk berlangganan.'
                    ],
                    [
                        'q' => 'Apakah langganan diperpanjang otomatis?',
                        'a' => 'Belum. Saat ini perpanjangan dilakukan secara manual sehingga Anda memiliki kontrol penuh atas masa aktif langganan.'
                    ],
                ];
            @endphp

            @foreach($faqs as $i => $faq)
                <div
                    x-data="{open:false, show:false}"
                    x-intersect="show=true"
                    :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    style="transition-delay: {{ $i * 120 }}ms"
                    class="group relative overflow-hidden rounded-[28px] border border-white/10 bg-gradient-to-br from-[#132a59] via-[#1b234c] to-[#231635] transition-all duration-700 hover:-translate-y-1 hover:border-blue-400/20 hover:shadow-[0_20px_60px_rgba(37,99,235,.18)]">

                    {{-- Glow --}}
                    <div class="absolute -right-16 -bottom-16 h-52 w-52 rounded-full bg-blue-500/20 blur-3xl transition-all duration-700 group-hover:scale-125"></div>

                    {{-- Top Highlight --}}
                    <div class="absolute left-0 top-0 h-px w-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                    <button
                        @click="open = !open"
                        class="relative z-10 flex w-full items-center justify-between px-8 py-7 text-left">

                        <span class="text-xl font-semibold text-white">
                            {{ $faq['q'] }}
                        </span>

                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white/10 text-white transition-all duration-300"
                            :class="open ? 'rotate-45 bg-blue-500' : 'group-hover:bg-white/20'">

                            <i class="fa-solid fa-plus"></i>

                        </div>

                    </button>

                    <div x-show="open" x-collapse>
                        <div class="relative z-10 border-t border-white/10 px-8 pb-8 pt-6">
                            <p class="leading-8 text-slate-300">
                                {{ $faq['a'] }}
                            </p>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>