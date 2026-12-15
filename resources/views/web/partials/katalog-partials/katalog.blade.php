@include('web.partials.katalog-partials.popup')
<section id="katalog-lengkap" class="relative py-16 sm:py-24 bg-[#0c0b0a] min-h-screen">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-10">
        <div class="relative rounded-2xl overflow-hidden py-6 sm:py-8">
            <div class="hidden md:block absolute inset-y-0 right-0 w-[58%] pointer-events-none select-none">
                <img
                    src="{{ asset('images/japanese-pattern.jpg') }}"
                    alt=""
                    class="w-full h-full object-cover opacity-90"
                    aria-hidden="true"
                >
                <div class="absolute inset-y-0 left-0 w-48 bg-gradient-to-r from-[#0c0b0a] via-[#0c0b0a]/75 to-transparent"></div>
            </div>

            <div class="relative z-10 space-y-4 max-w-2xl">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-space uppercase tracking-[0.2em] text-stone-400 hover:text-[#c81d25] transition">
                    <span>&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="flex items-center gap-3 text-xs font-space uppercase tracking-[0.28em] text-[#c81d25] font-bold">
                    <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                    <span>お品書き • Katalog Lengkap</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-[#f2eae1] leading-[1.05] uppercase">
                    <span>Semua Sajian</span>
                    <span class="block text-[#c81d25]">Akai Ramen.</span>
                </h1>
            </div>
        </div>

        <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#12100e]/80 backdrop-blur-xl p-5 sm:p-6 space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="relative w-full lg:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-xs text-stone-500"></i>
                    <input
                        type="text"
                        id="fullSearchMenu"
                        placeholder="Cari nama menu atau rasa..."
                        class="w-full rounded-xl bg-[#0c0b0a]/80 border border-[#f2eae1]/12 focus:border-[#c81d25]/70 pl-10 pr-4 py-3 text-sm font-fredoka text-[#f2eae1] placeholder-stone-500 focus:outline-none transition"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-space uppercase tracking-[0.18em] text-stone-500 mr-1">Pedas:</span>
                    <button type="button" class="full-filter-level active px-3.5 py-1.5 rounded-lg text-xs font-space font-bold border border-[#c81d25] bg-[#c81d25] text-[#f2eae1] transition" data-level="all">Semua</button>
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" class="full-filter-level px-3.5 py-1.5 rounded-lg text-xs font-space font-bold border border-[#f2eae1]/12 bg-[#0c0b0a]/70 text-stone-400 hover:border-[#c81d25]/60 hover:text-[#f2eae1] transition" data-level="{{ $i }}">
                            Lv {{ $i }}
                        </button>
                    @endfor
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-[#f2eae1]/10">
                <div class="flex flex-wrap items-center gap-5">
                    <button type="button" class="full-filter-kategori active text-xs font-space uppercase tracking-[0.18em] font-bold pb-1 border-b-2 border-[#c81d25] text-[#f2eae1] transition" data-kategori="all">Semua</button>
                    <button type="button" class="full-filter-kategori text-xs font-space uppercase tracking-[0.18em] font-semibold pb-1 border-b-2 border-transparent text-stone-500 hover:text-[#f2eae1] transition" data-kategori="Ayam">Ayam</button>
                    <button type="button" class="full-filter-kategori text-xs font-space uppercase tracking-[0.18em] font-semibold pb-1 border-b-2 border-transparent text-stone-500 hover:text-[#f2eae1] transition" data-kategori="Sapi">Sapi</button>
                    <button type="button" class="full-filter-kategori text-xs font-space uppercase tracking-[0.18em] font-semibold pb-1 border-b-2 border-transparent text-stone-500 hover:text-[#f2eae1] transition" data-kategori="Seafood">Seafood</button>
                    <button type="button" class="full-filter-kategori text-xs font-space uppercase tracking-[0.18em] font-semibold pb-1 border-b-2 border-transparent text-stone-500 hover:text-[#f2eae1] transition" data-kategori="Spesial">Spesial</button>
                </div>

                <div id="catalogCounter" class="text-[11px] font-space uppercase tracking-[0.18em] text-stone-400">
                    Menampilkan {{ $menus->count() }} sajian
                </div>
            </div>
        </div>

        <div id="fullMenuGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($menus as $menu)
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
                    class="full-menu-item group relative rounded-2xl overflow-hidden bg-[#12100e]/85 backdrop-blur-md border border-[#f2eae1]/12 hover:border-[#c81d25]/60 transition duration-300 flex flex-col cursor-pointer"
                    data-nama="{{ strtolower($menu->nama_menu . ' ' . $menu->deskripsi) }}"
                    data-kategori="{{ $menu->kategori }}"
                    data-level="{{ $menu->level_pedas }}"
                    data-title="{{ $menu->nama_menu }}"
                    data-harga="Rp {{ number_format($menu->harga, 0, ',', '.') }}"
                    data-deskripsi="{{ $menu->deskripsi }}"
                    data-gambar="{{ $imgSrc }}"
                >
                    <div class="relative h-52 bg-[#161311] overflow-hidden border-b border-[#f2eae1]/10">
                        @if ($imgSrc)
                            <img
                                src="{{ $imgSrc }}"
                                alt="{{ $menu->nama_menu }}"
                                class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                loading="lazy"
                            >
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#1a1513] via-[#120f0e] to-[#0c0b0a] flex flex-col items-center justify-center">
                                <span class="font-jp text-6xl font-extrabold text-[#f2eae1]/[0.06] group-hover:text-[#c81d25]/25 transition-colors duration-500 select-none">麺</span>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-[#0c0b0a]/80 via-transparent to-transparent"></div>

                        <div class="absolute top-3.5 inset-x-4 flex items-center justify-between gap-2 text-[10px] font-space uppercase tracking-[0.2em]">
                            <span class="px-2.5 py-1 rounded-md bg-[#0c0b0a]/75 backdrop-blur-md border border-[#f2eae1]/12 text-[#f2eae1]/85 font-semibold">
                                {{ $menu->kategori }}
                            </span>
                            <span class="px-2.5 py-1 rounded-md bg-[#c81d25] text-[#f2eae1] font-bold">
                                LV {{ $menu->level_pedas }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                        <div class="space-y-2">
                            <h3 class="text-lg font-black uppercase tracking-[0.03em] text-[#f2eae1] leading-snug group-hover:text-[#c81d25] transition-colors">
                                {{ $menu->nama_menu }}
                            </h3>
                            <p class="text-xs sm:text-sm text-stone-400 font-fredoka line-clamp-2 leading-relaxed">
                                {{ $menu->deskripsi }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-[#f2eae1]/10 flex items-center justify-between gap-3">
                            <span class="text-base sm:text-lg font-space font-black text-[#f2eae1]">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] font-space uppercase tracking-[0.18em] text-stone-400 group-hover:text-[#c81d25] transition-colors">
                                Detail &rarr;
                            </span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-16 rounded-2xl border border-[#f2eae1]/12 text-stone-500 text-sm font-fredoka">
                    Belum ada data menu tersedia.
                </div>
            @endforelse
        </div>

        <div id="fullEmptyFilter" class="hidden text-center py-16 rounded-2xl border border-[#f2eae1]/12 bg-[#12100e]/60 text-stone-400 text-sm font-fredoka">
            Menu dengan pencarian atau filter tersebut tidak ditemukan.
        </div>

        <div id="fullPagination" class="flex flex-wrap items-center justify-center gap-2 pt-4"></div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const perPage = 12;
        let currentPage = 1;
        let activeKategori = 'all';
        let activeLevel = 'all';

        const section = document.getElementById('katalog-lengkap');
        const searchInput = document.getElementById('fullSearchMenu');
        const items = Array.from(document.querySelectorAll('#fullMenuGrid .full-menu-item'));
        const emptyEl = document.getElementById('fullEmptyFilter');
        const counterEl = document.getElementById('catalogCounter');
        const paginationEl = document.getElementById('fullPagination');

        function renderPagination(totalItems, totalPages) {
            if (!paginationEl) return;
            if (totalItems === 0 || totalPages <= 1) {
                paginationEl.innerHTML = '';
                return;
            }

            let html = `<button type="button" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} class="px-4 py-2 rounded-xl border border-[#f2eae1]/12 bg-[#12100e] text-xs font-space uppercase tracking-[0.16em] text-stone-300 hover:border-[#c81d25]/60 hover:text-[#f2eae1] disabled:opacity-35 disabled:pointer-events-none transition">&larr; Prev</button>`;

            for (let p = 1; p <= totalPages; p++) {
                const isActive = p === currentPage;
                html += `<button type="button" data-page="${p}" class="w-10 h-10 rounded-xl border text-xs font-space font-bold transition ${isActive ? 'border-[#c81d25] bg-[#c81d25] text-[#f2eae1]' : 'border-[#f2eae1]/12 bg-[#12100e] text-stone-400 hover:border-[#c81d25]/60 hover:text-[#f2eae1]'}">${p}</button>`;
            }

            html += `<button type="button" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} class="px-4 py-2 rounded-xl border border-[#f2eae1]/12 bg-[#12100e] text-xs font-space uppercase tracking-[0.16em] text-stone-300 hover:border-[#c81d25]/60 hover:text-[#f2eae1] disabled:opacity-35 disabled:pointer-events-none transition">Next &rarr;</button>`;

            paginationEl.innerHTML = html;

            paginationEl.querySelectorAll('button[data-page]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetPage = Number(this.dataset.page);
                    if (targetPage >= 1 && targetPage <= totalPages && targetPage !== currentPage) {
                        currentPage = targetPage;
                        applyFilterAndPaginate();
                        section?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        }

        function applyFilterAndPaginate() {
            const keyword = (searchInput?.value || '').toLowerCase().trim();

            const matched = items.filter(item => {
                const matchKeyword = item.dataset.nama.includes(keyword);
                const matchKategori = activeKategori === 'all' || item.dataset.kategori === activeKategori;
                const matchLevel = activeLevel === 'all' || item.dataset.level === activeLevel;
                return matchKeyword && matchKategori && matchLevel;
            });

            const totalPages = Math.max(1, Math.ceil(matched.length / perPage));
            if (currentPage > totalPages) currentPage = 1;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = startIdx + perPage;

            items.forEach(item => item.classList.add('hidden'));
            matched.slice(startIdx, endIdx).forEach(item => item.classList.remove('hidden'));

            if (emptyEl) {
                emptyEl.classList.toggle('hidden', matched.length > 0 || items.length === 0);
            }

            if (counterEl) {
                const shown = matched.slice(startIdx, endIdx).length;
                counterEl.textContent = matched.length > 0
                    ? `Menampilkan ${shown} dari ${matched.length} sajian • Hal ${currentPage}/${totalPages}`
                    : '0 sajian ditemukan';
            }

            renderPagination(matched.length, totalPages);
        }

        searchInput?.addEventListener('input', () => {
            currentPage = 1;
            applyFilterAndPaginate();
        });

        document.querySelectorAll('.full-filter-kategori').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.full-filter-kategori').forEach(b => {
                    b.classList.remove('active', 'border-[#c81d25]', 'text-[#f2eae1]', 'font-bold');
                    b.classList.add('border-transparent', 'text-stone-500', 'font-semibold');
                });
                this.classList.add('active', 'border-[#c81d25]', 'text-[#f2eae1]', 'font-bold');
                this.classList.remove('border-transparent', 'text-stone-500', 'font-semibold');
                activeKategori = this.dataset.kategori;
                currentPage = 1;
                applyFilterAndPaginate();
            });
        });

        document.querySelectorAll('.full-filter-level').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.full-filter-level').forEach(b => {
                    b.classList.remove('active', 'border-[#c81d25]', 'bg-[#c81d25]', 'text-[#f2eae1]');
                    b.classList.add('border-[#f2eae1]/12', 'bg-[#0c0b0a]/70', 'text-stone-400');
                });
                this.classList.add('active', 'border-[#c81d25]', 'bg-[#c81d25]', 'text-[#f2eae1]');
                this.classList.remove('border-[#f2eae1]/12', 'bg-[#0c0b0a]/70', 'text-stone-400');
                activeLevel = this.dataset.level;
                currentPage = 1;
                applyFilterAndPaginate();
            });
        });

        applyFilterAndPaginate();
    });
</script>
@endpush