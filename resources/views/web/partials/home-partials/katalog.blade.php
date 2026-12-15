<section id="katalog" class="relative border-b border-stone-800/90 py-20 sm:py-24 bg-[#0c0b0a]">
    @php
        $selectedMenus = collect();
        for ($lvl = 1; $lvl <= 5; $lvl++) {
            $match = $menus->firstWhere('level_pedas', $lvl);
            if ($match) {
                $selectedMenus->push($match);
            }
        }
        $remainingMenus = $menus->whereNotIn('id_menu', $selectedMenus->pluck('id_menu')->filter())->take(9 - $selectedMenus->count());
        $previewMenus = $selectedMenus->merge($remainingMenus)->take(9);
        $katalogUrl = Route::has('katalog.index') ? route('katalog.index') : (Route::has('menus.index') ? route('menus.index') : url('/katalog'));
    @endphp

    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-12">
        <div class="relative rounded-2xl overflow-hidden py-6 sm:py-8">
            <div class="hidden md:block absolute inset-y-0 right-0 w-[62%] pointer-events-none select-none">
                <img
                    src="{{ asset('images/japanese-pattern.jpg') }}"
                    alt=""
                    class="w-full h-full object-cover opacity-100"
                    aria-hidden="true"
                >
                <div class="absolute inset-y-0 left-0 w-48 bg-gradient-to-r from-[#0c0b0a] via-[#0c0b0a]/75 to-transparent"></div>
            </div>

            <div class="relative z-10 space-y-3 max-w-2xl">
                <div class="flex items-center gap-3 text-xs font-space uppercase tracking-[0.28em] text-[#c81d25] font-bold">
                    <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                    <span>05 • Katalog Pilihan</span>
                </div>

                <h2 class="text-3xl sm:text-5xl font-black tracking-tight text-[#f2eae1] leading-[1.08] uppercase">
                    <span>Sajian Depan</span>
                    <span class="block text-[#c81d25]">Level 1 — 5.</span>
                </h2>
            </div>
        </div>

        <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-0 rounded-2xl overflow-hidden border border-[#f2eae1]/12 bg-[#100e0d]">
            @forelse ($previewMenus as $menu)
                @php
                    $imgSrc = '';
                    if ($menu->gambar) {
                        if (\Illuminate\Support\Str::startsWith($menu->gambar, ['http://', 'https://', '/'])) {
                            $imgSrc = $menu->gambar;
                        } elseif (file_exists(public_path($menu->gambar))) {
                            $imgSrc = asset($menu->gambar);
                        } else {
                            $imgSrc = asset('storage/' . $menu->gambar);
                        }
                    }
                @endphp
                <article
                    class="menu-item group relative h-72 sm:h-80 overflow-hidden bg-[#12100e] border-b border-r border-[#f2eae1]/8 cursor-pointer"
                    data-title="{{ $menu->nama_menu }}"
                    data-kategori="{{ $menu->kategori }}"
                    data-level="{{ $menu->level_pedas }}"
                    data-harga="Rp {{ number_format($menu->harga, 0, ',', '.') }}"
                    data-deskripsi="{{ $menu->deskripsi }}"
                    data-gambar="{{ $imgSrc }}"
                >
                    @if ($imgSrc)
                        <img
                            src="{{ $imgSrc }}"
                            alt="{{ $menu->nama_menu }}"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                            loading="lazy"
                        >
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-[#1a1513] via-[#120f0e] to-[#0c0b0a] flex items-center justify-center">
                            <span class="font-jp text-7xl font-extrabold text-[#f2eae1]/[0.05] group-hover:text-[#c81d25]/20 transition-colors duration-500 select-none">麺</span>
                        </div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-[#0c0b0a] via-[#0c0b0a]/55 to-[#0c0b0a]/15 transition-opacity duration-300 group-hover:opacity-90"></div>

                    <div class="relative z-10 h-full p-6 flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-2 text-[10px] font-space uppercase tracking-[0.2em]">
                            <span class="text-[#f2eae1]/75 font-semibold">{{ $menu->kategori }}</span>
                            <span class="text-[#c81d25] font-bold">LV {{ $menu->level_pedas }}</span>
                        </div>

                        <div class="space-y-2.5">
                            <h3 class="text-lg sm:text-xl font-black uppercase tracking-[0.03em] text-[#f2eae1] leading-snug group-hover:text-[#c81d25] transition-colors">
                                {{ $menu->nama_menu }}
                            </h3>
                            <p class="text-xs text-stone-400 font-fredoka line-clamp-2 leading-relaxed">
                                {{ $menu->deskripsi }}
                            </p>
                            <div class="pt-2 flex items-center justify-between border-t border-[#f2eae1]/10">
                                <span class="text-base font-space font-black text-[#f2eae1]">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                                <span class="text-[11px] font-space uppercase tracking-[0.18em] text-stone-400 group-hover:text-[#c81d25] transition-colors">
                                    Detail &rarr;
                                </span>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-16 text-stone-500 text-sm font-fredoka">
                    Belum ada data menu tersedia.
                </div>
            @endforelse
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs font-space uppercase tracking-[0.2em] text-stone-500">
                Menampilkan {{ $previewMenus->count() }} dari {{ $menus->count() }} sajian tersedia
            </p>

            <a
                href="{{ $katalogUrl }}"
                class="px-7 py-3.5 rounded-xl bg-[#c81d25] hover:bg-[#a6161d] text-[#f2eae1] text-xs font-space uppercase tracking-[0.2em] font-bold transition inline-flex items-center gap-3 shadow-lg shadow-[#c81d25]/20"
            >
                <span>Lihat Katalog Lengkap {{ $menus->count() }} Menu</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>
</section>

<div id="menuModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
    <div class="bg-[#141110]/95 backdrop-blur-xl border border-[#f2eae1]/15 rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
        <div id="modalImageWrap" class="h-56 bg-[#181512] relative flex items-center justify-center border-b border-[#f2eae1]/10"></div>
        <div class="p-6 sm:p-7 space-y-4">
            <div class="flex items-center justify-between gap-2 text-[11px] font-space uppercase tracking-[0.2em]">
                <span id="modalKategori" class="font-bold text-stone-400"></span>
                <span id="modalLevel" class="font-bold text-[#c81d25]"></span>
            </div>
            <h3 id="modalTitle" class="text-2xl font-black uppercase tracking-[0.03em] text-[#f2eae1]"></h3>
            <p id="modalDeskripsi" class="text-sm text-stone-300 font-fredoka leading-relaxed"></p>
            <div class="pt-4 border-t border-[#f2eae1]/10 flex items-center justify-between">
                <span class="text-[11px] font-space text-stone-500 uppercase tracking-[0.2em] font-bold">Harga</span>
                <span id="modalHarga" class="text-xl font-space font-black text-[#c81d25]"></span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuItems = document.querySelectorAll('#katalog .menu-item');
        const modal = document.getElementById('menuModal');

        if (!modal) return;

        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                document.getElementById('modalTitle').textContent = this.dataset.title;
                document.getElementById('modalKategori').textContent = this.dataset.kategori;
                document.getElementById('modalLevel').textContent = 'Level ' + this.dataset.level;
                document.getElementById('modalHarga').textContent = this.dataset.harga;
                document.getElementById('modalDeskripsi').textContent = this.dataset.deskripsi;

                const imageWrap = document.getElementById('modalImageWrap');
                const closeBtn = '<button type="button" id="closeModal" class="absolute top-3.5 right-3.5 w-9 h-9 rounded-xl bg-[#0c0b0a]/85 backdrop-blur-md border border-[#f2eae1]/15 text-[#f2eae1] hover:border-[#c81d25] hover:text-[#c81d25] transition flex items-center justify-center text-base">&times;</button>';

                if (this.dataset.gambar) {
                    imageWrap.innerHTML = '<img src="' + this.dataset.gambar + '" class="w-full h-full object-cover">' + closeBtn;
                } else {
                    imageWrap.innerHTML = '<div class="flex flex-col items-center justify-center"><span class="font-jp text-5xl font-bold text-stone-700">麺</span><span class="text-[10px] font-space text-stone-500 mt-2 uppercase tracking-[0.25em]">' + this.dataset.kategori + '</span></div>' + closeBtn;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        modal.addEventListener('click', function (e) {
            if (e.target.id === 'menuModal' || e.target.id === 'closeModal') {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
</script>
@endpush