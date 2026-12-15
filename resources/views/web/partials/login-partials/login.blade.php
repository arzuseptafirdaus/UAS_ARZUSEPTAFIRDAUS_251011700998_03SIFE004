<style>
    :root {
        color-scheme: dark;
    }

    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #0c0b0a inset !important;
        -webkit-text-fill-color: #f2eae1 !important;
        caret-color: #f2eae1 !important;
        transition: background-color 5000s ease-in-out 0s;
    }
</style>

<main class="relative min-h-screen grid grid-cols-1 lg:grid-cols-12 overflow-hidden bg-[#0c0b0a] text-[#f2eae1] font-fredoka antialiased selection:bg-[#c81d25] selection:text-white">

    <section class="relative hidden lg:flex lg:col-span-7 flex-col justify-between p-12 xl:p-16 overflow-hidden bg-[#0c0b0a]">
        <div class="absolute inset-0 z-0" id="loginCarousel">
            <img src="{{ asset('images/ramen1.jpg') }}" alt="Akai Ramen 1" class="carousel-slide absolute inset-0 w-full h-full object-cover object-center opacity-100 transition-opacity duration-1000 ease-in-out">
            <img src="{{ asset('images/ramen2.jpg') }}" alt="Akai Ramen 2" class="carousel-slide absolute inset-0 w-full h-full object-cover object-center opacity-0 transition-opacity duration-1000 ease-in-out">
            <img src="{{ asset('images/ramen3.jpg') }}" alt="Akai Ramen 3" class="carousel-slide absolute inset-0 w-full h-full object-cover object-center opacity-0 transition-opacity duration-1000 ease-in-out">
        </div>

        <div class="absolute inset-0 z-[1] bg-gradient-to-r from-[#0c0b0a]/85 via-[#0c0b0a]/65 to-[#0c0b0a]"></div>
        <div class="absolute inset-0 z-[1] bg-gradient-to-t from-[#0c0b0a] via-transparent to-[#0c0b0a]/80"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3.5 group">
               <img src="{{ asset('images/logo-ramen.png') }}" alt="Logo Akai Ramen" class="w-10 h-10 rounded-full object-cover shrink-0">
                <div>
                    <p class="font-space text-sm font-bold tracking-[0.2em] uppercase text-[#f2eae1]">AKAI RAMEN</p>
                    <p class="font-space text-[10px] tracking-[0.28em] uppercase text-stone-400">Tokyo Spicy Noodle Bar</p>
                </div>
            </a>
            <span class="font-jp text-sm tracking-[0.3em] text-[#c81d25] font-semibold">管理者認証</span>
        </div>

        <div class="relative z-10 max-w-xl my-auto py-12">
            <div class="flex items-center gap-3 mb-5">
                <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                <span class="font-space text-[11px] font-semibold tracking-[0.28em] uppercase text-[#c81d25]">Panel Pengelola</span>
            </div>

            <h1 class="font-dela text-4xl xl:text-5xl leading-[1.08] tracking-tight uppercase text-[#f2eae1] mb-5">
                Kendali Penuh <span class="text-[#c81d25]">Dapur &amp; Katalog.</span>
            </h1>

            <p class="text-sm xl:text-base text-stone-300/90 leading-relaxed max-w-lg mb-10">
                Kelola 25 sajian ramen, donburi, tingkat kepedasan level 1 hingga 5, serta ekspor laporan menu dalam satu dashboard.
            </p>

            <ul class="grid grid-cols-2 gap-x-8 gap-y-5 max-w-lg text-stone-400">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-fire text-stone-500 text-sm mt-1"></i>
                    <div class="leading-snug">
                        <p class="font-space text-xs font-semibold uppercase tracking-[0.12em] text-stone-300/80">Pedas Berlevel</p>
                        <p class="text-xs text-stone-400/75">Bara cabai level 1 hingga 5</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-utensils text-stone-500 text-sm mt-1"></i>
                    <div class="leading-snug">
                        <p class="font-space text-xs font-semibold uppercase tracking-[0.12em] text-stone-300/80">Cita Rasa Enak</p>
                        <p class="text-xs text-stone-400/75">Kaldu tulang pekat otentik</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-tag text-stone-500 text-sm mt-1"></i>
                    <div class="leading-snug">
                        <p class="font-space text-xs font-semibold uppercase tracking-[0.12em] text-stone-300/80">Harga Murah</p>
                        <p class="text-xs text-stone-400/75">Ramah kantong setiap hari</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-bowl-food text-stone-500 text-sm mt-1"></i>
                    <div class="leading-snug">
                        <p class="font-space text-xs font-semibold uppercase tracking-[0.12em] text-stone-300/80">Porsi Besar</p>
                        <p class="text-xs text-stone-400/75">Mangkuk penuh topping melimpah</p>
                    </div>
                </li>
            </ul>
        </div>

        <div class="relative z-10 pt-6 border-t border-[#f2eae1]/10 flex items-center justify-between text-[11px] font-space tracking-[0.2em] uppercase text-stone-500">
            <span>Akai Ramen &bull; Admin Access</span>
            <span>SF | Engine</span>
        </div>
    </section>

    <section class="lg:col-span-5 relative flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-14 bg-[#0c0b0a]">
        <div class="w-full max-w-md mx-auto">

            <div class="lg:hidden flex items-center justify-between mb-10">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl border border-[#c81d25]/60 bg-[#141110] flex items-center justify-center font-jp text-base font-bold text-[#c81d25]">
                        赤
                    </div>
                    <div>
                        <p class="font-space text-xs font-bold tracking-[0.2em] uppercase text-[#f2eae1]">AKAI RAMEN</p>
                        <p class="font-space text-[9px] tracking-[0.24em] uppercase text-stone-400">Admin Access</p>
                    </div>
                </a>
            </div>

            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-space text-[11px] tracking-[0.18em] uppercase text-stone-400 hover:text-[#f2eae1] transition-colors mb-8">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/90 backdrop-blur-xl p-7 sm:p-9 shadow-2xl">
                <div class="mb-7">
                    <div class="flex items-center gap-2.5 mb-2.5">
                        <span class="w-5 h-[1px] bg-[#c81d25]"></span>
                        <span class="font-space text-[10px] font-semibold tracking-[0.25em] uppercase text-[#c81d25]">Otentikasi Admin</span>
                    </div>
                    <h2 class="font-dela text-2xl sm:text-3xl tracking-tight uppercase text-[#f2eae1]">Masuk Akun.</h2>
                    <p class="text-xs sm:text-sm text-stone-400 mt-1.5">Masukkan email dan kata sandi pengelola untuk mengakses dashboard.</p>
                </div>

                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block font-space text-[11px] font-medium tracking-[0.16em] uppercase text-stone-300 mb-2">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@akairamen.id"
                            class="w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-4 py-3 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none focus:ring-1 focus:ring-[#c81d25] transition-colors"
                        >
                        @error('email')
                            <p class="mt-2 text-xs text-[#ff6b6b]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block font-space text-[11px] font-medium tracking-[0.16em] uppercase text-stone-300">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="font-space text-[10px] tracking-[0.12em] uppercase text-stone-400 hover:text-[#c81d25] transition-colors">
                                    Lupa Sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-4 py-3 pr-11 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none focus:ring-1 focus:ring-[#c81d25] transition-colors"
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 px-3.5 text-stone-500 hover:text-[#f2eae1] transition-colors cursor-pointer"
                            >
                                <i class="fa-regular fa-eye text-sm" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-xs text-[#ff6b6b]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer select-none group">
                            <span class="relative inline-flex items-center justify-center">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="peer appearance-none w-4 h-4 rounded border border-[#f2eae1]/25 bg-[#0c0b0a] checked:bg-[#c81d25] checked:border-[#c81d25] focus:outline-none focus:ring-1 focus:ring-[#c81d25] transition-colors cursor-pointer"
                                >
                                <i class="fa-solid fa-check text-[9px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none absolute"></i>
                            </span>
                            <span class="text-xs text-stone-400 group-hover:text-stone-300 transition-colors">Ingat sesi login saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-2 inline-flex items-center justify-center gap-2.5 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-6 py-3.5 font-space text-xs font-bold tracking-[0.18em] uppercase text-white transition-colors cursor-pointer"
                    >
                        <span>Masuk ke Dashboard</span>
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-[#f2eae1]/10 text-center">
                    <p class="text-xs text-stone-400">
                        Belum punya akun admin?
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="font-space font-semibold uppercase tracking-[0.08em] text-[#f2eae1] hover:text-[#c81d25] transition-colors ml-1">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </section>

</main>

<script>
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            togglePasswordIcon.classList.toggle('fa-eye', !isHidden);
            togglePasswordIcon.classList.toggle('fa-eye-slash', isHidden);
        });
    }

    const slides = document.querySelectorAll('#loginCarousel .carousel-slide');
    if (slides.length > 1) {
        let currentSlide = 0;
        setInterval(() => {
            slides[currentSlide].classList.remove('opacity-100');
            slides[currentSlide].classList.add('opacity-0');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-100');
        }, 4000);
    }
</script>