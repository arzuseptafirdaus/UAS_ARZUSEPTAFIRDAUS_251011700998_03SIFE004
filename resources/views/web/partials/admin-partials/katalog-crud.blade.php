@php
    $menuList = $menus ?? collect();
    $kategoriOptions = ['Ayam', 'Sapi', 'Seafood', 'Spesial'];
    $toastType = session('success_menu') ? 'success' : ($errors->any() ? 'error' : null);
    $toastMessage = session('success_menu') ?? ($errors->any() ? $errors->first() : null);
@endphp

<style>
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .akai-dark-input {
        color-scheme: dark;
        background-color: #0c0b0a !important;
        color: #f2eae1 !important;
    }

    .akai-dark-input:-webkit-autofill,
    .akai-dark-input:-webkit-autofill:hover,
    .akai-dark-input:-webkit-autofill:focus,
    .akai-dark-input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #0c0b0a inset !important;
        -webkit-text-fill-color: #f2eae1 !important;
        caret-color: #f2eae1 !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    #menuActionToast {
        transform: translate3d(-50%, -140%, 0) scale(0.95);
        opacity: 0;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
    }

    #menuActionToast.is-visible {
        transform: translate3d(-50%, 0, 0) scale(1);
        opacity: 1;
    }
</style>

@if ($toastType && $toastMessage)
    <div
        id="menuActionToast"
        role="status"
        aria-live="polite"
        class="fixed top-4 left-1/2 z-[160] w-[calc(100%-2rem)] max-w-md pointer-events-auto cursor-pointer"
    >
        <div class="rounded-[22px] border {{ $toastType === 'success' ? 'border-emerald-500/30' : 'border-[#c81d25]/45' }} bg-[#141110]/95 backdrop-blur-xl px-4 py-3.5 shadow-[0_20px_50px_rgba(0,0,0,0.65)] flex items-center gap-3.5">
            <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 {{ $toastType === 'success' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-[#c81d25]/15 text-[#ff6b6b] border border-[#c81d25]/40' }}">
                <i class="fa-solid {{ $toastType === 'success' ? 'fa-check' : 'fa-triangle-exclamation' }} text-xs"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-space text-[10px] font-semibold tracking-[0.18em] uppercase {{ $toastType === 'success' ? 'text-emerald-400' : 'text-[#ff6b6b]' }}">
                    {{ $toastType === 'success' ? 'Berhasil' : 'Gagal Memproses' }}
                </p>
                <p class="text-xs sm:text-sm text-[#f2eae1] leading-snug mt-0.5 break-words">
                    {{ $toastMessage }}
                </p>
            </div>
            <span class="font-jp text-xs text-stone-500 font-bold shrink-0">通知</span>
        </div>
    </div>
@endif

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2">
                <span class="w-6 h-[1px] bg-[#c81d25]"></span>
                <span class="font-space text-[10px] font-semibold tracking-[0.25em] uppercase text-[#c81d25]">Manajemen Katalog</span>
                <span class="font-jp text-xs text-stone-500 font-bold">お品書き管理</span>
            </div>
            <h2 class="font-dela text-2xl sm:text-3xl uppercase tracking-tight text-[#f2eae1]">Data Produk.</h2>
            <p class="text-xs sm:text-sm text-stone-400 mt-1">Kelola daftar ramen, kategori varian, harga, serta level kepedasan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a
                href="{{ Route::has('admin.menus.pdf') ? route('admin.menus.pdf') : url('/admin/menus/pdf') }}"
                target="_blank"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#f2eae1]/15 bg-[#141110] hover:border-[#c81d25]/60 px-5 py-3 font-space text-xs font-semibold tracking-[0.16em] uppercase text-[#f2eae1] transition-colors"
            >
                <i class="fa-regular fa-file-pdf text-xs text-[#c81d25]"></i>
                <span>Export PDF</span>
            </a>

            <button
                type="button"
                id="openCreateMenuBtn"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-3 font-space text-xs font-bold tracking-[0.16em] uppercase text-white transition-colors cursor-pointer"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Menu</span>
            </button>
        </div>
    </div>

    <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/90 overflow-visible shadow-2xl">
        <div class="p-5 sm:p-6 border-b border-[#f2eae1]/10 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative w-full sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-stone-500"></i>
                    <input
                        type="text"
                        id="menuSearchInput"
                        placeholder="Cari nama menu..."
                        class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] pl-10 pr-4 py-2.5 text-xs sm:text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none focus:ring-1 focus:ring-[#c81d25] transition-colors"
                    >
                </div>

                <div class="relative custom-dropdown" data-filter-type="category">
                    <button
                        type="button"
                        class="dropdown-trigger inline-flex items-center justify-between gap-3 min-w-[165px] rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-4 py-2.5 text-xs font-space uppercase tracking-[0.12em] text-[#f2eae1] transition-colors cursor-pointer"
                    >
                        <span class="dropdown-label">Semua Kategori</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-panel hidden absolute left-0 mt-2 w-48 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-30">
                        <button type="button" data-value="" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] bg-[#c81d25] text-white cursor-pointer">Semua Kategori</button>
                        @foreach ($kategoriOptions as $kat)
                            <button type="button" data-value="{{ strtolower($kat) }}" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">{{ $kat }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="relative custom-dropdown" data-filter-type="level">
                    <button
                        type="button"
                        class="dropdown-trigger inline-flex items-center justify-between gap-3 min-w-[145px] rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-4 py-2.5 text-xs font-space uppercase tracking-[0.12em] text-[#f2eae1] transition-colors cursor-pointer"
                    >
                        <span class="dropdown-label">Semua Level</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-panel hidden absolute left-0 mt-2 w-44 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-30">
                        <button type="button" data-value="" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] bg-[#c81d25] text-white cursor-pointer">Semua Level</button>
                        @for ($lvl = 1; $lvl <= 5; $lvl++)
                            <button type="button" data-value="{{ $lvl }}" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">Level {{ $lvl }}</button>
                        @endfor
                    </div>
                </div>

                <div class="relative custom-dropdown" data-filter-type="price">
                    <button
                        type="button"
                        class="dropdown-trigger inline-flex items-center justify-between gap-3 min-w-[175px] rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-4 py-2.5 text-xs font-space uppercase tracking-[0.12em] text-[#f2eae1] transition-colors cursor-pointer"
                    >
                        <span class="dropdown-label">Urutan Harga</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-panel hidden absolute left-0 mt-2 w-52 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-30">
                        <button type="button" data-value="" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] bg-[#c81d25] text-white cursor-pointer">Urutan Default</button>
                        <button type="button" data-value="asc" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">Termurah ke Termahal</button>
                        <button type="button" data-value="desc" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">Termahal ke Termurah</button>
                        <button type="button" data-value="under35" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">Di Bawah Rp35.000</button>
                        <button type="button" data-value="35to50" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">Rp35.000 &ndash; Rp50.000</button>
                        <button type="button" data-value="above50" class="dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.1em] text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1] cursor-pointer">Di Atas Rp50.000</button>
                    </div>
                </div>
            </div>

            <div class="font-space text-[11px] tracking-[0.16em] uppercase text-stone-400 shrink-0">
                Menampilkan <span id="menuVisibleCount" class="text-[#f2eae1] font-bold">{{ $menuList->count() }}</span> dari {{ $menuList->count() }} menu
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-center border-collapse">
                <thead>
                    <tr class="border-b border-[#f2eae1]/10 bg-[#0c0b0a]/60 font-space text-[10px] font-semibold tracking-[0.2em] uppercase text-stone-400">
                        <th class="py-4 px-5 text-center">No</th>
                        <th class="py-4 px-5 text-center w-28 sm:w-32">Foto</th>
                        <th class="py-4 px-5 text-center">Nama Menu</th>
                        <th class="py-4 px-5 text-center">Kategori</th>
                        <th class="py-4 px-5 text-center">Level Pedas</th>
                        <th class="py-4 px-5 text-center">Harga</th>
                        <th class="py-4 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="menuTableBody" class="divide-y divide-[#f2eae1]/8 text-xs sm:text-sm">
                    @forelse ($menuList as $index => $menu)
                        @php
                            $menuId = $menu->id_menu ?? $menu->id;
                            $rawImg = $menu->gambar ?? '';
                            if ($rawImg && \Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://', '/'])) {
                                $imgSrc = $rawImg;
                            } elseif ($rawImg && file_exists(public_path($rawImg))) {
                                $imgSrc = asset($rawImg);
                            } elseif ($rawImg) {
                                $imgSrc = asset('storage/' . $rawImg);
                            } else {
                                $imgSrc = asset('menu/ramen1.jpeg');
                            }
                            $searchBlob = strtolower(($menu->nama_menu ?? '') . ' ' . ($menu->kategori ?? '') . ' ' . ($menu->deskripsi ?? ''));
                        @endphp
                        <tr
                            class="menu-row hover:bg-[#f2eae1]/[0.03] transition-colors"
                            data-index="{{ $index }}"
                            data-search="{{ $searchBlob }}"
                            data-category="{{ strtolower($menu->kategori ?? '') }}"
                            data-level="{{ $menu->level_pedas }}"
                            data-price="{{ (int) $menu->harga }}"
                        >
                            <td class="menu-row-number py-4 px-5 font-space text-xs text-stone-500">{{ $index + 1 }}</td>
                            <td class="p-0 w-28 sm:w-32 h-20 sm:h-24 align-middle">
                                <img src="{{ $imgSrc }}" alt="{{ $menu->nama_menu }}" class="w-full h-20 sm:h-24 object-cover block">
                            </td>
                            <td class="py-4 px-5 font-sora font-semibold text-[#f2eae1]">{{ $menu->nama_menu }}</td>
                            <td class="py-4 px-5 font-space text-xs uppercase tracking-[0.14em] text-stone-300">
                                {{ $menu->kategori }}
                            </td>
                            <td class="py-4 px-5 font-space text-xs font-bold text-[#c81d25]">
                                LV 0{{ $menu->level_pedas }}
                            </td>
                            <td class="py-4 px-5 font-space font-semibold text-[#f2eae1] whitespace-nowrap">
                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-center gap-2">
                                    <button
                                        type="button"
                                        title="Detail Menu"
                                        aria-label="Detail Menu"
                                        class="btn-show-menu w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] hover:border-[#f2eae1]/35 flex items-center justify-center transition-colors cursor-pointer"
                                        data-nama="{{ $menu->nama_menu }}"
                                        data-kategori="{{ $menu->kategori }}"
                                        data-harga="Rp{{ number_format($menu->harga, 0, ',', '.') }}"
                                        data-level="{{ $menu->level_pedas }}"
                                        data-deskripsi="{{ $menu->deskripsi }}"
                                        data-gambar="{{ $imgSrc }}"
                                    >
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>

                                    <button
                                        type="button"
                                        title="Edit Menu"
                                        aria-label="Edit Menu"
                                        class="btn-edit-menu w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-amber-400 hover:border-amber-400/50 flex items-center justify-center transition-colors cursor-pointer"
                                        data-id="{{ $menuId }}"
                                        data-nama="{{ $menu->nama_menu }}"
                                        data-kategori="{{ $menu->kategori }}"
                                        data-harga="{{ $menu->harga }}"
                                        data-level="{{ $menu->level_pedas }}"
                                        data-deskripsi="{{ $menu->deskripsi }}"
                                        data-gambar="{{ $imgSrc }}"
                                    >
                                        <i class="fa-regular fa-pen-to-square text-xs"></i>
                                    </button>

                                    <button
                                        type="button"
                                        title="Hapus Menu"
                                        aria-label="Hapus Menu"
                                        class="btn-delete-menu w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-[#ff6b6b] hover:border-[#c81d25]/60 flex items-center justify-center transition-colors cursor-pointer"
                                        data-id="{{ $menuId }}"
                                        data-nama="{{ $menu->nama_menu }}"
                                    >
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-5 text-center text-sm text-stone-500">
                                Belum ada data menu yang terdaftar.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="menuEmptySearchRow" class="hidden">
                        <td colspan="7" class="py-12 px-5 text-center text-sm text-stone-500">
                            Tidak ada menu yang cocok dengan filter tersebut.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="menuPaginationBar" class="p-4 sm:px-6 border-t border-[#f2eae1]/10 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p id="menuPageInfo" class="font-space text-[11px] tracking-[0.14em] uppercase text-stone-400"></p>
            <div id="menuPaginationControls" class="flex items-center gap-1.5"></div>
        </div>
    </div>

</div>

<div id="createMenuModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-lg rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1] no-scrollbar overflow-y-auto max-h-[95vh]">
        <button type="button" data-close-menu-modal="createMenuModal" aria-label="Tutup modal" class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <div class="mb-6">
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">新規メニュー</div>
            <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-stone-400">Tambah Sajian</p>
            <h3 class="font-dela text-2xl sm:text-3xl uppercase text-[#f2eae1] mt-1">Menu Baru.</h3>
        </div>

        <form id="createMenuForm" method="POST" action="{{ Route::has('admin.menus.store') ? route('admin.menus.store') : url('/admin/menus') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="create_nama_menu" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Nama Menu</label>
                <input id="create_nama_menu" type="text" name="nama_menu" required placeholder="Akai Hell Tonkotsu Ramen" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Kategori</label>
                    <div class="relative form-custom-dropdown" data-input-id="create_kategori">
                        <input type="hidden" id="create_kategori" name="kategori" value="Ayam">
                        <button type="button" class="form-dropdown-trigger w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-3.5 py-2.5 text-sm text-[#f2eae1] flex items-center justify-between gap-2 focus:border-[#c81d25] focus:outline-none transition-colors cursor-pointer">
                            <span class="form-dropdown-label truncate">Ayam</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200 shrink-0"></i>
                        </button>
                        <div class="form-dropdown-panel hidden absolute left-0 right-0 mt-1.5 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-50">
                            @foreach ($kategoriOptions as $idx => $kat)
                                <button type="button" data-value="{{ $kat }}" class="form-dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.08em] transition-colors cursor-pointer {{ $idx === 0 ? 'bg-[#c81d25] text-white' : 'text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1]' }}">{{ $kat }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div>
                    <label for="create_harga" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Harga (Rp)</label>
                    <input id="create_harga" type="number" name="harga" min="0" required placeholder="48000" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none">
                </div>

                <div>
                    <label class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Level Pedas</label>
                    <div class="relative form-custom-dropdown" data-input-id="create_level_pedas">
                        <input type="hidden" id="create_level_pedas" name="level_pedas" value="1">
                        <button type="button" class="form-dropdown-trigger w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-3.5 py-2.5 text-sm text-[#f2eae1] flex items-center justify-between gap-2 focus:border-[#c81d25] focus:outline-none transition-colors cursor-pointer">
                            <span class="form-dropdown-label truncate">Level 1</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200 shrink-0"></i>
                        </button>
                        <div class="form-dropdown-panel hidden absolute left-0 right-0 mt-1.5 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-50">
                            @for ($lvl = 1; $lvl <= 5; $lvl++)
                                <button type="button" data-value="{{ $lvl }}" class="form-dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.08em] transition-colors cursor-pointer {{ $lvl === 1 ? 'bg-[#c81d25] text-white' : 'text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1]' }}">Level {{ $lvl }}</button>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label for="create_gambar" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Foto Menu</label>
                <input id="create_gambar" type="file" name="gambar" accept="image/*" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2 text-xs text-stone-300 file:mr-3 file:rounded-lg file:border-0 file:bg-[#c81d25] file:px-3 file:py-1.5 file:font-space file:text-[10px] file:font-bold file:uppercase file:text-white hover:file:bg-[#a8161d] cursor-pointer">
            </div>

            <div>
                <label for="create_deskripsi" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Deskripsi</label>
                <textarea id="create_deskripsi" name="deskripsi" rows="3" required placeholder="Deskripsi rasa, kuah, dan topping sajian..." class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] placeholder:text-stone-600 focus:border-[#c81d25] focus:outline-none resize-none"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" data-close-menu-modal="createMenuModal" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>

<div id="showMenuModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-lg rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-8 shadow-2xl text-[#f2eae1]">
        <button type="button" data-close-menu-modal="showMenuModal" aria-label="Tutup modal" class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <div class="mb-5">
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">メニュー詳細</div>
            <p class="font-space text-[10px] tracking-[0.22em] uppercase text-stone-400 font-semibold">Detail Sajian</p>
        </div>

        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-5 pb-5 border-b border-[#f2eae1]/10">
            <img id="showMenuGambar" src="" alt="Foto Menu" class="w-24 h-24 rounded-xl object-cover bg-[#0c0b0a] shrink-0">
            <div class="min-w-0">
                <p id="showMenuKategori" class="font-space text-[10px] uppercase tracking-[0.16em] text-[#c81d25] font-semibold mb-1">-</p>
                <h3 id="showMenuNama" class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1] leading-tight">-</h3>
            </div>
        </div>

        <dl class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4 py-1.5 border-b border-[#f2eae1]/6">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400">Harga</dt>
                <dd id="showMenuHarga" class="font-space font-bold text-[#f2eae1]">-</dd>
            </div>
            <div class="flex items-center justify-between gap-4 py-1.5 border-b border-[#f2eae1]/6">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400">Level Kepedasan</dt>
                <dd id="showMenuLevel" class="font-space font-bold text-[#c81d25]">-</dd>
            </div>
            <div class="py-1.5">
                <dt class="font-space text-[11px] uppercase tracking-[0.14em] text-stone-400 mb-1">Deskripsi</dt>
                <dd id="showMenuDeskripsi" class="text-stone-300 text-xs sm:text-sm leading-relaxed">-</dd>
            </div>
        </dl>
    </div>
</div>

<div id="editMenuModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-lg rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1] no-scrollbar overflow-y-auto max-h-[95vh]">
        <button type="button" data-close-menu-modal="editMenuModal" aria-label="Tutup modal" class="absolute top-5 right-5 w-8 h-8 rounded-lg border border-[#f2eae1]/10 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] flex items-center justify-center transition-colors cursor-pointer">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <div class="mb-6">
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none mb-2">メニュー更新</div>
            <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-stone-400">Perbarui Sajian</p>
            <h3 class="font-dela text-2xl sm:text-3xl uppercase text-[#f2eae1] mt-1">Edit Menu.</h3>
        </div>

        <form id="editMenuForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_nama_menu" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Nama Menu</label>
                <input id="edit_nama_menu" type="text" name="nama_menu" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Kategori</label>
                    <div class="relative form-custom-dropdown" data-input-id="edit_kategori">
                        <input type="hidden" id="edit_kategori" name="kategori" value="Ayam">
                        <button type="button" class="form-dropdown-trigger w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-3.5 py-2.5 text-sm text-[#f2eae1] flex items-center justify-between gap-2 focus:border-[#c81d25] focus:outline-none transition-colors cursor-pointer">
                            <span class="form-dropdown-label truncate">Ayam</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200 shrink-0"></i>
                        </button>
                        <div class="form-dropdown-panel hidden absolute left-0 right-0 mt-1.5 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-50">
                            @foreach ($kategoriOptions as $idx => $kat)
                                <button type="button" data-value="{{ $kat }}" class="form-dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.08em] transition-colors cursor-pointer {{ $idx === 0 ? 'bg-[#c81d25] text-white' : 'text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1]' }}">{{ $kat }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div>
                    <label for="edit_harga" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Harga (Rp)</label>
                    <input id="edit_harga" type="number" name="harga" min="0" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none">
                </div>

                <div>
                    <label class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Level Pedas</label>
                    <div class="relative form-custom-dropdown" data-input-id="edit_level_pedas">
                        <input type="hidden" id="edit_level_pedas" name="level_pedas" value="1">
                        <button type="button" class="form-dropdown-trigger w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/30 px-3.5 py-2.5 text-sm text-[#f2eae1] flex items-center justify-between gap-2 focus:border-[#c81d25] focus:outline-none transition-colors cursor-pointer">
                            <span class="form-dropdown-label truncate">Level 1</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-stone-400 transition-transform duration-200 shrink-0"></i>
                        </button>
                        <div class="form-dropdown-panel hidden absolute left-0 right-0 mt-1.5 rounded-xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-xl p-1.5 shadow-[0_20px_40px_rgba(0,0,0,0.85)] z-50">
                            @for ($lvl = 1; $lvl <= 5; $lvl++)
                                <button type="button" data-value="{{ $lvl }}" class="form-dropdown-option w-full text-left px-3 py-2 rounded-lg text-xs font-space uppercase tracking-[0.08em] transition-colors cursor-pointer {{ $lvl === 1 ? 'bg-[#c81d25] text-white' : 'text-stone-300 hover:bg-[#f2eae1]/8 hover:text-[#f2eae1]' }}">Level {{ $lvl }}</button>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label for="edit_gambar" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Ganti Foto (Opsional)</label>
                <div class="flex items-center gap-3">
                    <img id="editMenuPreview" src="" alt="Preview" class="w-14 h-14 rounded-xl object-cover bg-[#0c0b0a] shrink-0">
                    <input id="edit_gambar" type="file" name="gambar" accept="image/*" class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2 text-xs text-stone-300 file:mr-3 file:rounded-lg file:border-0 file:bg-[#c81d25] file:px-3 file:py-1.5 file:font-space file:text-[10px] file:font-bold file:uppercase file:text-white hover:file:bg-[#a8161d] cursor-pointer">
                </div>
            </div>

            <div>
                <label for="edit_deskripsi" class="block font-space text-[10px] tracking-[0.16em] uppercase text-stone-300 mb-1.5">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3" required class="akai-dark-input w-full rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] px-3.5 py-2.5 text-sm text-[#f2eae1] focus:border-[#c81d25] focus:outline-none resize-none"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" data-close-menu-modal="editMenuModal" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                    Update Menu
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deleteMenuModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-sm rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1]">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl border border-[#c81d25]/40 bg-[#c81d25]/15 flex items-center justify-center text-[#ff6b6b] shrink-0">
                <i class="fa-regular fa-trash-can text-base"></i>
            </div>
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none">削除確認</div>
        </div>
        <h3 class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1]">Hapus Menu?</h3>
        <p class="text-xs sm:text-sm text-stone-400 mt-2 leading-relaxed">
            Sajian <span id="deleteMenuTargetName" class="text-[#f2eae1] font-semibold"></span> akan dihapus permanen dari katalog.
        </p>

        <form id="deleteMenuForm" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" data-close-menu-modal="deleteMenuModal" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

<div id="confirmMenuActionModal" class="fixed inset-0 z-[140] hidden items-center justify-center p-4 bg-black/75 backdrop-blur-[2px]">
    <div class="relative w-full max-w-sm rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1]">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl border border-[#c81d25]/40 bg-[#c81d25]/15 flex items-center justify-center text-[#c81d25] shrink-0">
                <i class="fa-solid fa-shield-halved text-base"></i>
            </div>
            <div>
                <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none">確認</div>
                <p id="confirmMenuActionSubtitle" class="font-space text-[10px] font-semibold tracking-[0.2em] uppercase text-stone-400 mt-1">Konfirmasi Menu</p>
            </div>
        </div>

        <h3 id="confirmMenuActionTitle" class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1]">Simpan Menu?</h3>
        <p id="confirmMenuActionMessage" class="text-xs sm:text-sm text-stone-400 mt-2 leading-relaxed">
            Pastikan data menu yang dimasukkan sudah sesuai sebelum disimpan ke katalog.
        </p>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button" id="cancelMenuActionBtn" class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirmMenuActionBtn" class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer">
                Ya, Simpan
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const toast = document.getElementById('menuActionToast');
        if (toast) {
            let hideTimer = null;
            const hideToast = () => {
                toast.classList.remove('is-visible');
                if (hideTimer) clearTimeout(hideTimer);
            };

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.add('is-visible');
                });
            });

            hideTimer = setTimeout(hideToast, 3800);
            toast.addEventListener('click', hideToast);
        }

        const searchInput = document.getElementById('menuSearchInput');
        const tableBody = document.getElementById('menuTableBody');
        const allRows = Array.from(document.querySelectorAll('#menuTableBody .menu-row'));
        const visibleCountEl = document.getElementById('menuVisibleCount');
        const emptySearchRow = document.getElementById('menuEmptySearchRow');
        const paginationBar = document.getElementById('menuPaginationBar');
        const pageInfo = document.getElementById('menuPageInfo');
        const paginationControls = document.getElementById('menuPaginationControls');

        const state = {
            search: '',
            category: '',
            level: '',
            price: '',
            page: 1,
            perPage: 8
        };

        const renderMenuTable = () => {
            let filtered = allRows.filter((row) => {
                const text = row.getAttribute('data-search') || '';
                const rowCat = row.getAttribute('data-category') || '';
                const rowLvl = row.getAttribute('data-level') || '';
                const rowPrice = parseInt(row.getAttribute('data-price') || '0', 10);

                if (state.search && !text.includes(state.search)) return false;
                if (state.category && rowCat !== state.category) return false;
                if (state.level && rowLvl !== state.level) return false;
                if (state.price === 'under35' && rowPrice >= 35000) return false;
                if (state.price === '35to50' && (rowPrice < 35000 || rowPrice > 50000)) return false;
                if (state.price === 'above50' && rowPrice <= 50000) return false;

                return true;
            });

            if (state.price === 'asc') {
                filtered.sort((a, b) => parseInt(a.getAttribute('data-price'), 10) - parseInt(b.getAttribute('data-price'), 10));
            } else if (state.price === 'desc') {
                filtered.sort((a, b) => parseInt(b.getAttribute('data-price'), 10) - parseInt(a.getAttribute('data-price'), 10));
            } else {
                filtered.sort((a, b) => parseInt(a.getAttribute('data-index'), 10) - parseInt(b.getAttribute('data-index'), 10));
            }

            if (tableBody && emptySearchRow) {
                filtered.forEach((row) => tableBody.insertBefore(row, emptySearchRow));
            }

            const totalFiltered = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / state.perPage));
            if (state.page > totalPages) state.page = totalPages;

            const startIdx = (state.page - 1) * state.perPage;
            const endIdx = startIdx + state.perPage;

            allRows.forEach((row) => row.classList.add('hidden'));

            filtered.forEach((row, idx) => {
                if (idx >= startIdx && idx < endIdx) {
                    row.classList.remove('hidden');
                    const numCell = row.querySelector('.menu-row-number');
                    if (numCell) numCell.textContent = idx + 1;
                }
            });

            if (visibleCountEl) visibleCountEl.textContent = totalFiltered;
            if (emptySearchRow) emptySearchRow.classList.toggle('hidden', totalFiltered > 0);

            if (paginationBar && pageInfo && paginationControls) {
                if (totalFiltered === 0) {
                    paginationBar.classList.add('hidden');
                } else {
                    paginationBar.classList.remove('hidden');
                    const from = startIdx + 1;
                    const to = Math.min(endIdx, totalFiltered);
                    pageInfo.textContent = `Halaman ${state.page} dari ${totalPages} • Menampilkan ${from}–${to} dari ${totalFiltered}`;

                    let html = '';
                    html += `<button type="button" data-page="${state.page - 1}" ${state.page <= 1 ? 'disabled' : ''} class="menu-page-btn w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-300 hover:border-[#f2eae1]/35 disabled:opacity-35 disabled:pointer-events-none flex items-center justify-center transition-colors cursor-pointer"><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`;

                    for (let p = 1; p <= totalPages; p++) {
                        const active = p === state.page;
                        html += `<button type="button" data-page="${p}" class="menu-page-btn w-8 h-8 rounded-lg border font-space text-xs font-bold flex items-center justify-center transition-colors cursor-pointer ${active ? 'border-[#c81d25] bg-[#c81d25] text-white' : 'border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-400 hover:text-[#f2eae1] hover:border-[#f2eae1]/35'}">${p}</button>`;
                    }

                    html += `<button type="button" data-page="${state.page + 1}" ${state.page >= totalPages ? 'disabled' : ''} class="menu-page-btn w-8 h-8 rounded-lg border border-[#f2eae1]/12 bg-[#0c0b0a] text-stone-300 hover:border-[#f2eae1]/35 disabled:opacity-35 disabled:pointer-events-none flex items-center justify-center transition-colors cursor-pointer"><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`;

                    paginationControls.innerHTML = html;
                }
            }
        };

        if (paginationControls) {
            paginationControls.addEventListener('click', (e) => {
                const btn = e.target.closest('.menu-page-btn');
                if (!btn || btn.disabled) return;
                state.page = parseInt(btn.getAttribute('data-page'), 10);
                renderMenuTable();
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                state.search = searchInput.value.trim().toLowerCase();
                state.page = 1;
                renderMenuTable();
            });
        }

        const dropdowns = document.querySelectorAll('.custom-dropdown');
        const closeAllDropdowns = (except = null) => {
            dropdowns.forEach((dd) => {
                if (dd === except) return;
                dd.querySelector('.dropdown-panel')?.classList.add('hidden');
                dd.querySelector('.fa-chevron-down')?.classList.remove('rotate-180');
            });
        };

        dropdowns.forEach((dd) => {
            const trigger = dd.querySelector('.dropdown-trigger');
            const panel = dd.querySelector('.dropdown-panel');
            const label = dd.querySelector('.dropdown-label');
            const chevron = dd.querySelector('.fa-chevron-down');
            const filterType = dd.getAttribute('data-filter-type');
            const options = dd.querySelectorAll('.dropdown-option');

            trigger?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = panel.classList.contains('hidden');
                closeAllDropdowns(dd);
                panel.classList.toggle('hidden', !isHidden);
                chevron?.classList.toggle('rotate-180', isHidden);
            });

            options.forEach((opt) => {
                opt.addEventListener('click', () => {
                    const val = opt.getAttribute('data-value') || '';
                    if (label) label.textContent = opt.textContent.trim();

                    options.forEach((o) => {
                        o.classList.remove('bg-[#c81d25]', 'text-white');
                        o.classList.add('text-stone-300', 'hover:bg-[#f2eae1]/8', 'hover:text-[#f2eae1]');
                    });
                    opt.classList.add('bg-[#c81d25]', 'text-white');
                    opt.classList.remove('text-stone-300', 'hover:bg-[#f2eae1]/8', 'hover:text-[#f2eae1]');

                    state[filterType] = val;
                    state.page = 1;
                    closeAllDropdowns();
                    renderMenuTable();
                });
            });
        });

        const formDropdowns = document.querySelectorAll('.form-custom-dropdown');
        const closeAllFormDropdowns = (except = null) => {
            formDropdowns.forEach((dd) => {
                if (dd === except) return;
                dd.querySelector('.form-dropdown-panel')?.classList.add('hidden');
                dd.querySelector('.fa-chevron-down')?.classList.remove('rotate-180');
            });
        };

        const setFormDropdownValue = (inputId, value) => {
            const dd = document.querySelector(`.form-custom-dropdown[data-input-id="${inputId}"]`);
            if (!dd) return;
            const hiddenInput = document.getElementById(inputId);
            const label = dd.querySelector('.form-dropdown-label');
            const options = dd.querySelectorAll('.form-dropdown-option');
            let matchedText = null;

            options.forEach((opt) => {
                const isMatch = String(opt.getAttribute('data-value')) === String(value);
                if (isMatch) {
                    matchedText = opt.textContent.trim();
                    opt.classList.add('bg-[#c81d25]', 'text-white');
                    opt.classList.remove('text-stone-300', 'hover:bg-[#f2eae1]/8', 'hover:text-[#f2eae1]');
                } else {
                    opt.classList.remove('bg-[#c81d25]', 'text-white');
                    opt.classList.add('text-stone-300', 'hover:bg-[#f2eae1]/8', 'hover:text-[#f2eae1]');
                }
            });

            if (hiddenInput) hiddenInput.value = value;
            if (label && matchedText) label.textContent = matchedText;
        };

        formDropdowns.forEach((dd) => {
            const trigger = dd.querySelector('.form-dropdown-trigger');
            const panel = dd.querySelector('.form-dropdown-panel');
            const chevron = dd.querySelector('.fa-chevron-down');
            const inputId = dd.getAttribute('data-input-id');
            const options = dd.querySelectorAll('.form-dropdown-option');

            trigger?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = panel.classList.contains('hidden');
                closeAllFormDropdowns(dd);
                panel.classList.toggle('hidden', !isHidden);
                chevron?.classList.toggle('rotate-180', isHidden);
            });

            options.forEach((opt) => {
                opt.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const val = opt.getAttribute('data-value') || '';
                    setFormDropdownValue(inputId, val);
                    closeAllFormDropdowns();
                });
            });
        });

        document.addEventListener('click', () => {
            closeAllDropdowns();
            closeAllFormDropdowns();
        });

        renderMenuTable();

        const openMenuModal = (id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const closeMenuModal = (id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            closeAllFormDropdowns();
        };

        document.querySelectorAll('[data-close-menu-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeMenuModal(btn.getAttribute('data-close-menu-modal')));
        });

        ['createMenuModal', 'showMenuModal', 'editMenuModal', 'deleteMenuModal'].forEach((id) => {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeMenuModal(id);
            });
        });

        const openCreateBtn = document.getElementById('openCreateMenuBtn');
        if (openCreateBtn) {
            openCreateBtn.addEventListener('click', () => {
                setFormDropdownValue('create_kategori', 'Ayam');
                setFormDropdownValue('create_level_pedas', '1');
                openMenuModal('createMenuModal');
            });
        }

        const createMenuForm = document.getElementById('createMenuForm');
        const editMenuForm = document.getElementById('editMenuForm');
        const confirmMenuModal = document.getElementById('confirmMenuActionModal');
        const confirmMenuSubtitle = document.getElementById('confirmMenuActionSubtitle');
        const confirmMenuTitle = document.getElementById('confirmMenuActionTitle');
        const confirmMenuMessage = document.getElementById('confirmMenuActionMessage');
        const confirmMenuBtn = document.getElementById('confirmMenuActionBtn');
        const cancelMenuBtn = document.getElementById('cancelMenuActionBtn');
        let pendingMenuForm = null;

        const openConfirmMenuDialog = (form, mode) => {
            pendingMenuForm = form;
            if (mode === 'create') {
                const nama = (document.getElementById('create_nama_menu')?.value || '').trim();
                const kat = document.getElementById('create_kategori')?.value || '';
                const lvl = document.getElementById('create_level_pedas')?.value || '';
                confirmMenuSubtitle.textContent = 'Konfirmasi Tambah Menu';
                confirmMenuTitle.textContent = 'Simpan Menu Baru?';
                confirmMenuMessage.textContent = `Sajian "${nama}" (Kategori ${kat}, Level ${lvl}) akan ditambahkan ke katalog Akai Ramen.`;
                confirmMenuBtn.textContent = 'Ya, Simpan';
            } else {
                const nama = (document.getElementById('edit_nama_menu')?.value || '').trim();
                const kat = document.getElementById('edit_kategori')?.value || '';
                const lvl = document.getElementById('edit_level_pedas')?.value || '';
                confirmMenuSubtitle.textContent = 'Konfirmasi Perubahan';
                confirmMenuTitle.textContent = 'Update Data Menu?';
                confirmMenuMessage.textContent = `Data sajian "${nama}" (Kategori ${kat}, Level ${lvl}) akan diperbarui di katalog.`;
                confirmMenuBtn.textContent = 'Ya, Perbarui';
            }
            openMenuModal('confirmMenuActionModal');
        };

        const cancelConfirmMenuDialog = () => {
            pendingMenuForm = null;
            closeMenuModal('confirmMenuActionModal');
        };

        if (createMenuForm) {
            createMenuForm.addEventListener('submit', (e) => {
                e.preventDefault();
                openConfirmMenuDialog(createMenuForm, 'create');
            });
        }

        if (editMenuForm) {
            editMenuForm.addEventListener('submit', (e) => {
                e.preventDefault();
                openConfirmMenuDialog(editMenuForm, 'edit');
            });
        }

        if (confirmMenuBtn) {
            confirmMenuBtn.addEventListener('click', () => {
                if (!pendingMenuForm) return;
                const formToSubmit = pendingMenuForm;
                pendingMenuForm = null;
                closeMenuModal('confirmMenuActionModal');
                formToSubmit.submit();
            });
        }

        if (cancelMenuBtn) {
            cancelMenuBtn.addEventListener('click', cancelConfirmMenuDialog);
        }

        if (confirmMenuModal) {
            confirmMenuModal.addEventListener('click', (e) => {
                if (e.target === confirmMenuModal) cancelConfirmMenuDialog();
            });
        }

        document.addEventListener('click', (e) => {
            const showBtn = e.target.closest('.btn-show-menu');
            if (showBtn) {
                document.getElementById('showMenuNama').textContent = showBtn.getAttribute('data-nama') || '-';
                document.getElementById('showMenuKategori').textContent = showBtn.getAttribute('data-kategori') || '-';
                document.getElementById('showMenuHarga').textContent = showBtn.getAttribute('data-harga') || '-';
                document.getElementById('showMenuLevel').textContent = 'Level ' + (showBtn.getAttribute('data-level') || '1');
                document.getElementById('showMenuDeskripsi').textContent = showBtn.getAttribute('data-deskripsi') || '-';
                document.getElementById('showMenuGambar').src = showBtn.getAttribute('data-gambar') || '';
                openMenuModal('showMenuModal');
                return;
            }

            const editBtn = e.target.closest('.btn-edit-menu');
            if (editBtn) {
                const id = editBtn.getAttribute('data-id');
                document.getElementById('editMenuForm').action = "{{ url('/admin/menus') }}/" + id;
                document.getElementById('edit_nama_menu').value = editBtn.getAttribute('data-nama') || '';
                setFormDropdownValue('edit_kategori', editBtn.getAttribute('data-kategori') || 'Ayam');
                document.getElementById('edit_harga').value = editBtn.getAttribute('data-harga') || '';
                setFormDropdownValue('edit_level_pedas', editBtn.getAttribute('data-level') || '1');
                document.getElementById('edit_deskripsi').value = editBtn.getAttribute('data-deskripsi') || '';
                document.getElementById('editMenuPreview').src = editBtn.getAttribute('data-gambar') || '';
                openMenuModal('editMenuModal');
                return;
            }

            const deleteBtn = e.target.closest('.btn-delete-menu');
            if (deleteBtn) {
                const id = deleteBtn.getAttribute('data-id');
                document.getElementById('deleteMenuForm').action = "{{ url('/admin/menus') }}/" + id;
                document.getElementById('deleteMenuTargetName').textContent = deleteBtn.getAttribute('data-nama') || 'ini';
                openMenuModal('deleteMenuModal');
            }
        });
    })();
</script>