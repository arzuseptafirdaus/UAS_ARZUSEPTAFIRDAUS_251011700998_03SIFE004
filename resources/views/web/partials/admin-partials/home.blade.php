@php
    $currentUser = auth()->user();
    $adminName = $currentUser->name ?? $currentUser->username ?? 'Admin';
    $hour = now('Asia/Jakarta')->hour;
    if ($hour >= 4 && $hour < 11) {
        $greeting = 'Selamat Pagi';
    } elseif ($hour >= 11 && $hour < 15) {
        $greeting = 'Selamat Siang';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat Sore';
    } else {
        $greeting = 'Selamat Malam';
    }

    $menuList = $menus ?? collect();
    $userList = $users ?? collect();

    $totalMenus = $menuList->count();
    $totalUsers = $userList->count();
    $avgPrice = $totalMenus > 0 ? $menuList->avg('harga') : 0;
    $lv5Count = $menuList->where('level_pedas', 5)->count();

    $spiceLevels = [
        1 => ['kanji' => '甘辛', 'label' => 'Hangat Ringan'],
        2 => ['kanji' => '小辛', 'label' => 'Pedas Sedang'],
        3 => ['kanji' => '中辛', 'label' => 'Bara Seimbang'],
        4 => ['kanji' => '大辛', 'label' => 'Pedas Tajam'],
        5 => ['kanji' => '極辛', 'label' => 'Bara Tanpa Ampun'],
    ];

    $recentMenus = $menuList->sortByDesc('id')->take(4);
@endphp

<div class="space-y-6">

    <div class="relative overflow-hidden rounded-3xl border border-[#f2eae1]/12 bg-[#141110]/90 p-7 sm:p-10 shadow-2xl">
        <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-[#c81d25]/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-end justify-between gap-8">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                    <span class="font-space text-[11px] font-semibold tracking-[0.26em] uppercase text-[#c81d25]">
                        {{ $greeting }} &bull; Panel Pengelola
                    </span>
                    <span class="font-jp text-xs text-stone-500">お帰りなさい</span>
                </div>

                <h1 class="font-dela text-3xl sm:text-4xl lg:text-5xl leading-[1.08] tracking-tight uppercase text-[#f2eae1] mb-4">
                    Halo, <span class="text-[#c81d25]">{{ $adminName }}.</span>
                </h1>

                <p class="text-sm sm:text-base text-stone-400 leading-relaxed max-w-xl">
                    Semua kendali dapur Akai Ramen siap digunakan. Pantau data sajian, kelola akun pengelola, dan cek aturan operasional dari satu tempat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <button
                    type="button"
                    onclick="activateAdminTab('katalog'); history.replaceState(null, '', '#katalog');"
                    class="inline-flex items-center gap-2.5 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-3 font-space text-xs font-bold tracking-[0.16em] uppercase text-white transition-colors cursor-pointer"
                >
                    <i class="fa-solid fa-bowl-food text-xs"></i>
                    <span>Kelola Produk</span>
                </button>
                <button
                    type="button"
                    onclick="activateAdminTab('users'); history.replaceState(null, '', '#users');"
                    class="inline-flex items-center gap-2.5 rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-5 py-3 font-space text-xs font-semibold tracking-[0.16em] uppercase text-[#f2eae1] transition-colors cursor-pointer"
                >
                    <i class="fa-solid fa-users text-xs text-stone-400"></i>
                    <span>Kelola User</span>
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/85 p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between text-stone-400 mb-4">
                <span class="font-space text-[10px] font-semibold tracking-[0.2em] uppercase">Total Sajian</span>
                <i class="fa-solid fa-utensils text-xs text-[#c81d25]"></i>
            </div>
            <div>
                <p class="font-dela text-3xl text-[#f2eae1]">{{ $totalMenus }}</p>
                <p class="text-xs text-stone-500 mt-1">Menu aktif di katalog</p>
            </div>
        </div>

        <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/85 p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between text-stone-400 mb-4">
                <span class="font-space text-[10px] font-semibold tracking-[0.2em] uppercase">Akun Pengelola</span>
                <i class="fa-solid fa-user-shield text-xs text-[#c81d25]"></i>
            </div>
            <div>
                <p class="font-dela text-3xl text-[#f2eae1]">{{ $totalUsers }}</p>
                <p class="text-xs text-stone-500 mt-1">User terdaftar di sistem</p>
            </div>
        </div>

        <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/85 p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between text-stone-400 mb-4">
                <span class="font-space text-[10px] font-semibold tracking-[0.2em] uppercase">Rata-rata Harga</span>
                <i class="fa-solid fa-tag text-xs text-[#c81d25]"></i>
            </div>
            <div>
                <p class="font-dela text-2xl sm:text-3xl text-[#f2eae1]">Rp{{ number_format($avgPrice, 0, ',', '.') }}</p>
                <p class="text-xs text-stone-500 mt-1">Estimasi per porsi menu</p>
            </div>
        </div>

        <div class="rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/85 p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between text-stone-400 mb-4">
                <span class="font-space text-[10px] font-semibold tracking-[0.2em] uppercase">Ekstra Pedas</span>
                <i class="fa-solid fa-fire text-xs text-[#c81d25]"></i>
            </div>
            <div>
                <p class="font-dela text-3xl text-[#f2eae1]">{{ $lv5Count }}</p>
                <p class="text-xs text-stone-500 mt-1">Varian bara Level 5</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <div class="lg:col-span-7 rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/85 p-6 sm:p-7">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#f2eae1]/10">
                <div>
                    <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-[#c81d25]">Skala Bara</p>
                    <h2 class="font-sora text-lg font-bold text-[#f2eae1] mt-0.5">Distribusi Level Kepedasan</h2>
                </div>
                <span class="font-jp text-sm text-stone-500 font-bold">辛さ統計</span>
            </div>

            <div class="space-y-4">
                @foreach ($spiceLevels as $lvl => $meta)
                    @php
                        $count = $menuList->where('level_pedas', $lvl)->count();
                        $percent = $totalMenus > 0 ? round(($count / $totalMenus) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <div class="flex items-center gap-2.5">
                                <span class="font-space font-bold text-[#c81d25] tracking-wider">LV 0{{ $lvl }}</span>
                                <span class="font-jp text-stone-400">{{ $meta['kanji'] }}</span>
                                <span class="text-stone-300">{{ $meta['label'] }}</span>
                            </div>
                            <span class="font-space text-stone-400">{{ $count }} menu ({{ $percent }}%)</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-[#0c0b0a] overflow-hidden border border-[#f2eae1]/6">
                            <div class="h-full rounded-full bg-gradient-to-r from-[#c81d25] to-orange-500 transition-all duration-500" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 rounded-2xl border border-[#f2eae1]/12 bg-[#141110]/85 p-6 sm:p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#f2eae1]/10">
                    <div>
                        <p class="font-space text-[10px] font-semibold tracking-[0.22em] uppercase text-[#c81d25]">Navigasi Cepat</p>
                        <h2 class="font-sora text-lg font-bold text-[#f2eae1] mt-0.5">Akses Modul Dashboard</h2>
                    </div>
                    <span class="font-jp text-sm text-stone-500 font-bold">機能</span>
                </div>

                <div class="space-y-3">
                    <button
                        type="button"
                        onclick="activateAdminTab('users'); history.replaceState(null, '', '#users');"
                        class="w-full text-left rounded-xl border border-[#f2eae1]/10 bg-[#0c0b0a]/80 hover:border-[#c81d25]/50 p-4 flex items-center justify-between gap-4 transition-colors cursor-pointer group"
                    >
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-[#141110] border border-[#f2eae1]/10 flex items-center justify-center text-[#c81d25]">
                                <i class="fa-solid fa-users text-sm"></i>
                            </div>
                            <div>
                                <p class="font-sora text-sm font-bold text-[#f2eae1]">Data User (CRUD)</p>
                                <p class="text-xs text-stone-400">Tambah, ubah, dan hapus akun pengelola</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-xs text-stone-500 group-hover:text-[#c81d25] transition-colors"></i>
                    </button>

                    <button
                        type="button"
                        onclick="activateAdminTab('katalog'); history.replaceState(null, '', '#katalog');"
                        class="w-full text-left rounded-xl border border-[#f2eae1]/10 bg-[#0c0b0a]/80 hover:border-[#c81d25]/50 p-4 flex items-center justify-between gap-4 transition-colors cursor-pointer group"
                    >
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-[#141110] border border-[#f2eae1]/10 flex items-center justify-center text-[#c81d25]">
                                <i class="fa-solid fa-bowl-food text-sm"></i>
                            </div>
                            <div>
                                <p class="font-sora text-sm font-bold text-[#f2eae1]">Data Produk (CRUD)</p>
                                <p class="text-xs text-stone-400">Kelola 25 varian ramen, donburi &amp; minuman</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-xs text-stone-500 group-hover:text-[#c81d25] transition-colors"></i>
                    </button>

                    <button
                        type="button"
                        onclick="activateAdminTab('rules'); history.replaceState(null, '', '#rules');"
                        class="w-full text-left rounded-xl border border-[#f2eae1]/10 bg-[#0c0b0a]/80 hover:border-[#c81d25]/50 p-4 flex items-center justify-between gap-4 transition-colors cursor-pointer group"
                    >
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-[#141110] border border-[#f2eae1]/10 flex items-center justify-center text-[#c81d25]">
                                <i class="fa-solid fa-shield-halved text-sm"></i>
                            </div>
                            <div>
                                <p class="font-sora text-sm font-bold text-[#f2eae1]">Regulasi &amp; Rules</p>
                                <p class="text-xs text-stone-400">Panduan standar dapur dan kebijakan admin</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-xs text-stone-500 group-hover:text-[#c81d25] transition-colors"></i>
                    </button>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-[#f2eae1]/10 flex items-center justify-between text-[11px] font-space uppercase tracking-[0.16em] text-stone-500">
                <span>Menu Terbaru</span>
                <span>{{ $recentMenus->first()->nama_menu ?? '-' }}</span>
            </div>
        </div>

    </div>

</div>