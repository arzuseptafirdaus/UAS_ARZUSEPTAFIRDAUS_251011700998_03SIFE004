<header class="sticky top-0 z-50 bg-[#0c0b0a]/95 border-b border-stone-800/90 backdrop-blur-sm shadow-[0_6px_18px_-6px_rgba(0,0,0,0.45)]">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-4">
           <img src="{{ asset('images/logo-ramen.png') }}" alt="Logo Akai Ramen" class="w-10 h-10 rounded-full object-cover shrink-0">
            <div>
                <div class="font-sora font-black tracking-[0.18em] text-[#f2eae1] text-base uppercase">
                    Akai Ramen
                </div>
                <div class="text-[10px] tracking-[0.3em] uppercase text-stone-500 font-space">
                    Tokyo Spicy Noodle Bar
                </div>
            </div>
        </a>

        <button type="button" id="openBentoMenu" aria-label="Buka Menu Navigasi" class="group p-2 focus:outline-none">
            <span class="flex flex-col gap-2 w-8">
                <span class="block h-[2.5px] w-full bg-[#c81d25] rounded-full transition-transform duration-200 group-hover:translate-x-1"></span>
                <span class="block h-[2.5px] w-full bg-[#f2eae1] rounded-full"></span>
                <span class="block h-[2.5px] w-5 ml-auto bg-[#f2eae1] rounded-full transition-all duration-200 group-hover:w-full"></span>
            </span>
        </button>
    </div>

    <div class="pointer-events-none absolute inset-x-0 top-full h-3.5 bg-gradient-to-b from-black/30 via-black/10 to-transparent" aria-hidden="true"></div>
</header>

<style>
    #bentoOverlay {
        opacity: 0;
        transform: translateY(-28px);
        transition: opacity 0.36s cubic-bezier(0.22, 1, 0.36, 1), transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }

    #bentoOverlay.is-open {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    #bentoOverlay .bento-card {
        background-color: rgba(16, 14, 13, 0.55);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(242, 234, 225, 0.12);
        border-radius: 1rem;
        opacity: 0;
        transform: translateY(-18px);
        transition: opacity 0.38s cubic-bezier(0.22, 1, 0.36, 1), transform 0.42s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    #bentoOverlay .bento-card:hover {
        background-color: rgba(24, 18, 16, 0.72);
        border-color: rgba(200, 29, 37, 0.55);
    }

    #bentoOverlay.is-open .bento-card {
        opacity: 1;
        transform: translateY(0);
    }

    #bentoOverlay.is-open .bento-card:nth-child(1) { transition-delay: 0.05s; }
    #bentoOverlay.is-open .bento-card:nth-child(2) { transition-delay: 0.10s; }
    #bentoOverlay.is-open .bento-card:nth-child(3) { transition-delay: 0.15s; }
    #bentoOverlay.is-open .bento-card:nth-child(4) { transition-delay: 0.20s; }
    #bentoOverlay.is-open .bento-card:nth-child(5) { transition-delay: 0.25s; }
    #bentoOverlay.is-open .bento-card:nth-child(6) { transition-delay: 0.30s; }
    #bentoOverlay.is-open .bento-card:nth-child(7) { transition-delay: 0.35s; }
</style>

<div id="bentoOverlay" aria-hidden="true" class="fixed inset-0 z-[100] hidden bg-[#090807]/75 backdrop-blur-md overflow-y-auto">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-8 min-h-screen flex flex-col justify-between">
        <div class="flex items-center justify-between pb-6 border-b border-stone-800/80">
            <div class="flex items-center gap-3">
                <span class="font-jp text-lg text-[#c81d25] font-extrabold tracking-[0.2em]">案内図</span>
                <span class="text-xs font-space uppercase tracking-[0.25em] text-stone-400">Navigasi Akai Ramen</span>
            </div>

            <button type="button" id="closeBentoMenu" aria-label="Tutup Menu" class="p-2 text-stone-300 hover:text-[#c81d25] transition focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="bentoGrid" class="bento-grid bg-transparent grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 lg:grid-flow-dense auto-rows-[175px] gap-3.5 my-8">
            <a href="{{ url('/') }}" class="bento-card bento-link p-5 flex flex-col justify-between">
                <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                    01 Home
                </div>
                <div>
                    <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">家</div>
                    <h3 class="text-base font-bold text-[#f2eae1]">Beranda Utama</h3>
                    <p class="text-xs font-fredoka text-stone-400 mt-0.5">Kembali ke halaman depan.</p>
                </div>
            </a>

            <a href="{{ Route::has('katalog.index') ? route('katalog.index') : url('/katalog') }}" class="bento-card bento-link p-7 flex flex-col justify-between sm:col-span-2 lg:row-span-2 bg-gradient-to-br from-[#181210]/70 to-[#0e0c0b]/50">
                <div class="text-xs font-space uppercase tracking-[0.2em] text-stone-400 font-semibold">
                    02 Katalog Menu
                </div>
                <div class="my-auto space-y-2">
                    <div class="font-jp text-4xl sm:text-5xl font-extrabold text-[#c81d25] leading-none">お品書き</div>
                    <h1 class="font-dela text-3xl sm:text-4xl text-[#f2eae1] uppercase leading-tight pt-1">
                        Katalog Menu
                    </h1>
                    <p class="text-sm font-fredoka text-stone-400">Jelajahi seluruh sajian Ramen Akai Ramen.</p>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-stone-800/80 text-xs font-space uppercase tracking-wider text-stone-300">
                    <span>Ayam • Sapi • Seafood • Spesial</span>
                    <span class="text-[#c81d25] font-bold">&rarr;</span>
                </div>
            </a>

            <a href="{{ url('/#signature') }}" class="bento-card bento-link p-5 flex flex-col justify-between">
                <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                    03 Level Info
                </div>
                <div>
                    <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">極辛</div>
                    <h3 class="text-base font-bold text-[#f2eae1]">Skala Pedas 1 — 5</h3>
                    <p class="text-xs font-fredoka text-stone-400 mt-0.5">Panduan tingkat bara sajian.</p>
                </div>
            </a>

       <a href="{{ url('/#story') }}" class="bento-card bento-link p-5 flex flex-col justify-between">
                <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                    04 Profile
                </div>
                <div>
                    <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">店舗</div>
                    <h3 class="text-base font-bold text-[#f2eae1]">Profil Kedai</h3>
                    <p class="text-xs font-fredoka text-stone-400 mt-0.5">Cerita kaldu &amp; lokasi kedai.</p>
                </div>
            </a>

            <a href="{{ url('/#feedback') }}" class="bento-card bento-link p-5 flex flex-col justify-between">
                <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                    05 Feedback
                </div>
                <div>
                    <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">感想</div>
                    <h3 class="text-base font-bold text-[#f2eae1]">Ulasan Pelanggan</h3>
                    <p class="text-xs font-fredoka text-stone-400 mt-0.5">Kirim kesan &amp; saran rasa.</p>
                </div>
            </a>

            @auth
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="bento-card bento-link p-6 flex flex-col justify-between sm:col-span-2">
                    <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                        06 Dashboard Admin
                    </div>
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">管理</div>
                            <h3 class="text-lg font-bold text-[#f2eae1]">Kelola Data Menu</h3>
                            <p class="text-xs font-fredoka text-stone-400 mt-0.5">Masuk ke halaman CRUD &amp; Export PDF.</p>
                        </div>
                        <span class="px-4 py-2 rounded-lg bg-[#c81d25] text-[#f2eae1] text-xs font-space font-bold uppercase tracking-wider">Buka</span>
                    </div>
                </a>

                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="bento-card bento-link p-6 flex flex-col justify-between sm:col-span-2">
                    <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                        07 Panel Pengelola
                    </div>
                    <div>
                        <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">追加</div>
                        <h3 class="text-lg font-bold text-[#f2eae1]">Kelola User &amp; Produk</h3>
                        <p class="text-xs font-fredoka text-stone-400 mt-0.5">Atur akun pengelola serta katalog menu Akai Ramen.</p>
                    </div>
                </a>
            @else
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="bento-card bento-link p-6 flex flex-col justify-between sm:col-span-2">
                    <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                        06 Login
                    </div>
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">鍵</div>
                            <h3 class="text-lg font-bold text-[#f2eae1]">Masuk Admin</h3>
                            <p class="text-xs font-fredoka text-stone-400 mt-0.5">Login untuk mengelola data menu dan laporan PDF.</p>
                        </div>
                        <span class="text-[#c81d25] font-bold text-sm">&rarr;</span>
                    </div>
                </a>

                <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="bento-card bento-link p-6 flex flex-col justify-between sm:col-span-2">
                    <div class="text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                        07 Register
                    </div>
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <div class="font-jp text-3xl font-extrabold text-[#c81d25] leading-none mb-2">登録</div>
                            <h3 class="text-lg font-bold text-[#f2eae1]">Daftar Admin</h3>
                            <p class="text-xs font-fredoka text-stone-400 mt-0.5">Buat akun pengelola restoran baru.</p>
                        </div>
                        <span class="text-[#c81d25] font-bold text-sm">&rarr;</span>
                    </div>
                </a>
            @endauth
        </div>

        <div class="pt-4 border-t border-stone-800/80 flex flex-wrap items-center justify-between gap-3 text-xs text-stone-500 font-space">
            <span>AKAI RAMEN • JAPANESE RAMEN</span>
            <span>by SF | Engine</span>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('openBentoMenu');
        const closeBtn = document.getElementById('closeBentoMenu');
        const overlay = document.getElementById('bentoOverlay');
        const grid = document.getElementById('bentoGrid');
        const cards = document.querySelectorAll('.bento-card');
        let closeTimer = null;

        function openMenu() {
            if (closeTimer) {
                clearTimeout(closeTimer);
                closeTimer = null;
            }

            overlay.classList.remove('hidden');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    overlay.classList.add('is-open');
                });
            });
        }

        function closeMenu() {
            if (!overlay.classList.contains('is-open') && overlay.classList.contains('hidden')) {
                return;
            }

            overlay.classList.remove('is-open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            closeTimer = setTimeout(() => {
                overlay.classList.add('hidden');
            }, 420);
        }

        openBtn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                closeMenu();
            }
        });

        document.querySelectorAll('.bento-link').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                closeMenu();
            }
        });

        grid.addEventListener('mousemove', function (e) {
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
            });
        });
    });
</script>
@endpush

@if (auth()->check() && session('login_admin_success'))
    <div id="adminWelcomeModal" class="fixed inset-0 z-[130] flex items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
        <div class="relative w-full max-w-lg rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-8 shadow-2xl text-[#f2eae1]">
            <button
                type="button"
                id="closeAdminWelcomeIcon"
                aria-label="Tutup modal"
                class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer"
            >
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>

            <div class="mb-5">
                <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">ログイン成功</div>
                <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-stone-400">Otentikasi Berhasil</p>
                <h3 class="font-dela text-2xl sm:text-3xl uppercase text-[#f2eae1] mt-1 leading-tight">
                    Masuk Sebagai <span class="text-[#c81d25]">Admin.</span>
                </h3>
            </div>

            <p class="text-xs sm:text-sm text-stone-300 font-fredoka leading-relaxed mb-5">
                Selamat datang, <span class="text-[#f2eae1] font-semibold">{{ auth()->user()->name ?? auth()->user()->username }}</span>! Kamu berhasil masuk sebagai pengelola dan kini memiliki <span class="text-[#f2eae1] font-semibold">2 akses halaman</span>: Halaman Katalog User dan Dashboard Admin.
            </p>

            <div class="rounded-xl border border-[#f2eae1]/10 bg-[#0c0b0a]/80 p-4 space-y-3 mb-6">
                <p class="font-space text-[10px] font-bold uppercase tracking-[0.2em] text-[#c81d25]">Panduan Navigasi Admin</p>
                <ol class="space-y-2.5 text-xs sm:text-sm text-stone-300 font-fredoka">
                    <li class="flex items-start gap-3">
                        <span class="w-5 h-5 rounded-md bg-[#c81d25]/20 border border-[#c81d25]/40 text-[#c81d25] font-space text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <span>Untuk masuk ke <strong class="text-[#f2eae1]">Dashboard Admin</strong>, klik ikon <strong class="text-[#f2eae1]">Hamburger (3 garis)</strong> di pojok kanan atas header, lalu pilih menu <strong class="text-[#f2eae1]">Dashboard Admin</strong>.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-5 h-5 rounded-md bg-[#c81d25]/20 border border-[#c81d25]/40 text-[#c81d25] font-space text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <span>Untuk <strong class="text-[#f2eae1]">Logout</strong>, buka halaman Dashboard Admin lalu klik ikon <strong class="text-[#f2eae1]">Hamburger</strong> di header dashboard dan tekan tombol <strong class="text-[#f2eae1]">Logout</strong>.</span>
                    </li>
                </ol>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end gap-2.5">
                <button
                    type="button"
                    id="closeAdminWelcomeBtn"
                    class="w-full sm:w-auto rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer"
                >
                    Tetap di Beranda
                </button>
                <a
                    href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors"
                >
                    <span>Buka Dashboard Admin</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('adminWelcomeModal');
            const closeIcon = document.getElementById('closeAdminWelcomeIcon');
            const closeBtn = document.getElementById('closeAdminWelcomeBtn');
            if (!modal) return;

            const closeWelcome = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            closeIcon?.addEventListener('click', closeWelcome);
            closeBtn?.addEventListener('click', closeWelcome);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeWelcome();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeWelcome();
            });
        })();
    </script>
@endif