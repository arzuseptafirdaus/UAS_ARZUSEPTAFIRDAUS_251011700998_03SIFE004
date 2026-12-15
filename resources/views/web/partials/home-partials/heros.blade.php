<section class="relative overflow-hidden pt-16 sm:pt-20 pb-28 sm:pb-36 flex items-center bg-[#0c0b0a]">
    <video id="heroVideo" autoplay muted loop playsinline class="absolute inset-x-0 top-0 h-[94%] w-full object-cover object-center z-0 brightness-125 contrast-105 pointer-events-none">
        <source src="{{ asset('videos/Desain tanpa judul.mp4') }}" type="video/mp4">
    </video>

    <div id="heroVideoFade" class="absolute inset-0 z-[5] bg-[#0c0b0a] opacity-100 transition-opacity duration-700 ease-in-out pointer-events-none"></div>

    <div class="absolute inset-0 z-10 bg-gradient-to-r from-[#0c0b0a]/75 via-[#0c0b0a]/35 to-transparent pointer-events-none"></div>

    <div
        class="absolute inset-x-0 bottom-0 h-[42%] z-10 pointer-events-none"
        style="background: linear-gradient(to bottom, rgba(12, 11, 10, 0) 0%, rgba(12, 11, 10, 0.18) 42%, rgba(12, 11, 10, 0.55) 75%, #0c0b0a 100%);"
        aria-hidden="true"
    ></div>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 w-full relative z-20">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-8 space-y-7">
                <div class="flex items-center gap-3 text-xs font-space uppercase tracking-[0.28em] text-[#c81d25] font-bold">
                    <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                    <span>Since 2026 • Depok</span>
                </div>

                <h1 class="text-4xl sm:text-6xl lg:text-[62px] font-black tracking-tight text-[#f2eae1] leading-[1.05] uppercase">
                    <span class="inline-flex flex-wrap items-baseline gap-x-4">
                        <span>Kaldu Pekat,</span>
                        <span class="font-jp text-xl sm:text-2xl font-bold text-[#c81d25] tracking-[0.2em]">濃厚スープ</span>
                    </span>
                    <span class="block text-[#c81d25]">Bara Tanpa Ampun.</span>
                </h1>

                <p class="text-stone-300 text-sm sm:text-base max-w-xl leading-relaxed font-fredoka">
                    Setiap mangkuk diracik dengan kaldu tulang pekat dan minyak cabai panggang khas Jepang. Tersedia 25 sajian otentik dari tingkat hangat ringan hingga level lima.
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-6">
                    <a href="#katalog" class="px-7 py-3.5 rounded-lg bg-[#c81d25] hover:bg-[#a6161d] text-[#f2eae1] text-xs font-space uppercase tracking-[0.2em] font-bold transition inline-flex items-center gap-3 shadow-lg shadow-[#c81d25]/25">
                        <span>Buka Daftar Menu</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                    <span class="text-xs font-space uppercase tracking-[0.2em] text-stone-400 font-semibold">
                        <i class="fas fa-pepper-hot"></i>  Level 1 — Level 5
                    </span>
                </div>
            </div>

            <div class="lg:col-span-4 flex lg:justify-end">
                <div class="w-full max-w-xs rounded-xl border border-stone-800/90 bg-[#12100e]/85 backdrop-blur-md p-7 relative">
                    <div class="flex items-center justify-between gap-6">
                        <div class="space-y-4 text-xs font-space uppercase tracking-[0.18em] text-stone-400">
                            <div>
                                <div class="text-stone-500 text-[10px]">Spesialisasi</div>
                                <div class="text-[#f2eae1] font-bold mt-1">Tonkotsu &amp; Shoyu</div>
                            </div>
                            <div class="border-t border-stone-800 pt-3">
                                <div class="text-stone-500 text-[10px]">Total Sajian</div>
                                <div class="text-[#f2eae1] font-bold mt-1">{{ $menus->count() }} Pilihan Menu</div>
                            </div>
                            <div class="border-t border-stone-800 pt-3">
                                <div class="text-stone-500 text-[10px]">Tingkat Pedas</div>
                                <div class="text-[#c81d25] font-bold mt-1">5 Skala Bara</div>
                            </div>
                        </div>

                        <div class="writing-vertical font-jp text-3xl font-extrabold text-[#c81d25]/85 tracking-[0.35em] select-none border-l border-stone-800 pl-5 py-2">
                            極辛麺処
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const video = document.getElementById('heroVideo');
        const fade = document.getElementById('heroVideoFade');

        if (!video || !fade) return;

        const fadeOutLead = 0.85;

        video.addEventListener('playing', function () {
            fade.classList.remove('opacity-100');
            fade.classList.add('opacity-0');
        });

        video.addEventListener('timeupdate', function () {
            if (!video.duration || Number.isNaN(video.duration)) return;

            const remaining = video.duration - video.currentTime;

            if (remaining <= fadeOutLead) {
                fade.classList.remove('opacity-0');
                fade.classList.add('opacity-100');
            } else if (video.currentTime < 0.5) {
                fade.classList.remove('opacity-100');
                fade.classList.add('opacity-0');
            }
        });
    });
</script>
@endpush