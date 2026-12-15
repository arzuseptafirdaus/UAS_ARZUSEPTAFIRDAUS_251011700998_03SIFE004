<footer class="relative overflow-hidden bg-[#0c0b0a] pt-20 pb-10">
    <div class="absolute inset-0 pointer-events-none select-none" aria-hidden="true">
        <img
            src="{{ asset('images/japanese-pattern2.jpg') }}"
            alt=""
            class="w-full h-full object-cover object-center opacity-75 brightness-90"
        >
        <div class="absolute inset-0 bg-[#0c0b0a]/35"></div>
        <div class="absolute inset-x-0 top-0 h-36 bg-gradient-to-b from-[#0c0b0a] via-[#0c0b0a]/70 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 h-52 bg-gradient-to-t from-[#0c0b0a] via-[#0c0b0a]/80 to-transparent"></div>
        <div class="absolute inset-y-0 left-0 w-44 sm:w-72 bg-gradient-to-r from-[#0c0b0a] via-[#0c0b0a]/75 to-transparent"></div>
        <div class="absolute inset-y-0 right-0 w-44 sm:w-72 bg-gradient-to-l from-[#0c0b0a] via-[#0c0b0a]/80 to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10 space-y-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-[#f2eae1]/15">
            <div class="md:col-span-5 space-y-5">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-4">
                    <div class="w-11 h-11 rounded-lg border-2 border-[#c81d25] bg-[#0c0b0a]/70 backdrop-blur-sm flex items-center justify-center font-jp font-extrabold text-[#c81d25] text-xl">
                        赤
                    </div>
                    <div>
                        <div class="font-sora font-black tracking-[0.18em] text-[#f2eae1] text-base uppercase">
                            Akai Ramen
                        </div>
                        <div class="text-[10px] tracking-[0.3em] uppercase text-stone-400 font-space">
                            Tokyo Spicy Noodle Bar
                        </div>
                    </div>
                </a>

                <p class="text-sm text-stone-200 font-fredoka max-w-sm leading-relaxed drop-shadow">
                    Racikan kaldu tulang pekat dan minyak cabai panggang khas Jepang dengan lima tingkatan bara dari hangat ringan hingga level lima.
                </p>
            </div>

            <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8">
                <div class="space-y-3">
                    <div class="text-[11px] font-space uppercase tracking-[0.22em] text-[#c81d25] font-bold">
                        Navigasi
                    </div>
                    <ul class="space-y-2.5 text-sm font-fredoka text-stone-200">
                        <li><a href="{{ url('/') }}" class="hover:text-[#c81d25] transition">Beranda</a></li>
                        <li><a href="{{ url('/#signature') }}" class="hover:text-[#c81d25] transition">Skala Pedas</a></li>
                        <li><a href="{{ url('/#highlight') }}" class="hover:text-[#c81d25] transition">Top 3 Terlaris</a></li>
                        <li><a href="{{ url('/#katalog') }}" class="hover:text-[#c81d25] transition">Katalog Menu</a></li>
                        <li><a href="{{ url('/#feedback') }}" class="hover:text-[#c81d25] transition">Ulasan Tamu</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <div class="text-[11px] font-space uppercase tracking-[0.22em] text-[#c81d25] font-bold">
                        Kedai
                    </div>
                    <ul class="space-y-2.5 text-sm font-fredoka text-stone-200">
                        <li>Depok, Jawa Barat</li>
                        <li>11.00 — 23.00 WIB</li>
                        <li>Level 1 — Level 5</li>
                        <li>25 Sajian Otentik</li>
                    </ul>
                </div>

                <div class="space-y-3 col-span-2 sm:col-span-1">
                    <div class="text-[11px] font-space uppercase tracking-[0.22em] text-[#c81d25] font-bold">
                        Akses
                    </div>
                    <ul class="space-y-2.5 text-sm font-fredoka text-stone-200">
                        <li>
                            <a href="{{ Route::has('katalog.index') ? route('katalog.index') : url('/katalog') }}" class="hover:text-[#c81d25] transition">
                                Katalog Lengkap
                            </a>
                        </li>
                        @auth
                            <li>
                                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="hover:text-[#c81d25] transition">
                                    Dashboard Admin
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="hover:text-[#c81d25] transition">
                                    Masuk Admin
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="hover:text-[#c81d25] transition">
                                    Daftar Admin
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>

        <div class="py-2 flex flex-col lg:flex-row lg:items-end justify-between gap-4 select-none">
            <h2 class="font-dela text-5xl sm:text-7xl lg:text-[82px] font-black uppercase tracking-tight text-[#f2eae1] leading-[0.95] whitespace-nowrap drop-shadow-lg">
                AKAI RAMEN
            </h2>
            <div class="font-jp text-3xl sm:text-5xl lg:text-[62px] font-extrabold text-[#c81d25] leading-none tracking-[0.06em] whitespace-nowrap drop-shadow-lg">
                赤井ラーメン
            </div>
        </div>

        <div class="pt-6 border-t border-[#f2eae1]/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs font-space uppercase tracking-[0.2em] text-stone-400">
            <span>&copy; {{ date('Y') }} Akai Ramen • All Rights Reserved</span>
            <span class="text-stone-300">Design by Arzu Septa &bull; SF | Engine</span>
        </div>
    </div>
</footer>