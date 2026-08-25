{{-- resources/views/components/landing/navbar.blade.php --}}

<nav
    x-data="{ scrolled: false, mobileMenu: false }"
    @scroll.window="scrolled = window.pageYOffset > 40"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-500">

    <div
        :class="scrolled
            ? 'mt-3 w-[96%] rounded-2xl border border-white/10 bg-[#08111f]/80 backdrop-blur-2xl shadow-2xl'
            : 'w-full'"
        class="mx-auto transition-all duration-500">

        <div class="flex h-20 items-center justify-between px-6 lg:px-12 xl:px-16 2xl:px-20">

            {{-- Logo --}}
            <a href="{{ route('landing') }}"
                class="flex items-center gap-3 group">

                <div
                    class="flex h-11 w-11 items-center justify-center rounded-xl">

                    <img src="{{ asset('storage/images/logo.png') }}"
                        alt="MilariBuku"
                        class="h-8 w-auto object-contain">

                </div>

                <div>

                    <h1
                        :class="scrolled ? 'text-blue-400' : 'text-blue-400'"
                        class="text-xl font-bold tracking-tight">

                        Milari Buku

                    </h1>

                </div>

            </a>

            {{-- Desktop --}}
            <div class="hidden items-center gap-4 lg:flex">

                <a
                    href="{{ route('login') }}"
                    class="rounded-full border border-white/20 bg-white/10 px-5 py-2.5 font-medium text-blue-400 backdrop-blur-xl transition duration-300 hover:bg-white/20">

                    Login

                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-full bg-blue-600 px-6 py-2.5 font-semibold text-white shadow-xl transition-all duration-300 hover:scale-105 hover:bg-blue-500">

                    Get Started

                </a>

            </div>

            {{-- Mobile --}}
            <button
                @click="mobileMenu = !mobileMenu"
                class="text-white lg:hidden">

                <i class="fa-solid fa-bars text-2xl"></i>

            </button>

        </div>

    </div>

    {{-- Mobile Menu --}}
    <div
        x-show="mobileMenu"
        x-transition.opacity
        x-cloak
        class="mx-5 mt-3 rounded-2xl border border-white/10 bg-[#08111f]/95 backdrop-blur-2xl lg:hidden">

        <div class="flex flex-col gap-2 p-6">

            <a
                href="{{ route('login') }}"
                class="rounded-full border border-white/20 py-3 text-center text-white">

                Login

            </a>

            <a
                href="{{ route('register') }}"
                class="rounded-full bg-blue-600 py-3 text-center font-semibold text-white">

                Get Started

            </a>

        </div>

    </div>

</nav>