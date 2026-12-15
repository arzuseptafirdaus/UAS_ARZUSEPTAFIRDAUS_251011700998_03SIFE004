<section id="signature" class="relative overflow-hidden border-b border-stone-800/90 py-20 sm:py-24 bg-[#0c0b0a]">
    <style>
        @keyframes akaiMarqueeLeft {
            0% {
                transform: translateX(0%);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes akaiMarqueeRight {
            0% {
                transform: translateX(-50%);
            }
            100% {
                transform: translateX(0%);
            }
        }

        @keyframes akaiShine {
            0% {
                background-position: 0% 0%;
            }
            50% {
                background-position: 100% 100%;
            }
            100% {
                background-position: 0% 0%;
            }
        }

        #signature .akai-marquee-row {
            display: flex;
            width: max-content;
            padding-top: 12px;
            padding-bottom: 12px;
            animation: akaiMarqueeLeft 30s linear infinite;
        }

        #signature .akai-marquee-row--reverse {
            animation-name: akaiMarqueeRight;
            animation-duration: 34s;
        }

        #signature .akai-marquee-track:hover .akai-marquee-row {
            animation-play-state: paused;
        }

        #signature .sig-glass-card {
            position: relative;
            background: linear-gradient(145deg, rgba(24, 18, 16, 0.72), rgba(14, 12, 11, 0.56));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.75), inset 0 1px 0 0 rgba(242, 234, 225, 0.06);
        }

        #signature .sig-shine-border {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1.5px;
            background-image: radial-gradient(transparent, transparent, #c81d25, #f97316, #fbbf24, transparent, transparent);
            background-size: 300% 300%;
            animation: akaiShine 7s infinite linear;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            will-change: background-position;
        }

        #signature .sig-level-row {
            background: rgba(16, 14, 13, 0.42);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(242, 234, 225, 0.08);
            transition: background-color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
        }

        #signature .sig-level-row:hover {
            background: rgba(24, 18, 16, 0.68);
            border-color: rgba(242, 234, 225, 0.2);
        }

        #signature .sig-level-row.is-active {
            background: linear-gradient(90deg, rgba(200, 29, 37, 0.16) 0%, rgba(24, 18, 16, 0.78) 100%);
            border-color: rgba(200, 29, 37, 0.55);
        }
    </style>

    @php
        $levelMeta = [
            1 => ['label' => 'Hangat Ringan', 'kanji' => '甘辛', 'desc' => 'Kaldu gurih dominan dengan sentuhan lada hitam dan bawang aromatik ringan.'],
            2 => ['label' => 'Pedas Sedang', 'kanji' => '小辛', 'desc' => 'Pedas rempah hangat yang mulai terasa di tenggorokan tanpa menutup umami.'],
            3 => ['label' => 'Bara Seimbang', 'kanji' => '中辛', 'desc' => 'Titik temu paling pas antara minyak cabai dan kedalaman miso merah.'],
            4 => ['label' => 'Pedas Tajam', 'kanji' => '大辛', 'desc' => 'Sengatan pasta cabai panggang dan wijen hitam yang menempel di lidah.'],
            5 => ['label' => 'Bara Tanpa Ampun', 'kanji' => '極辛', 'desc' => 'Minyak cabai ekstra pedas khas Jepang dengan kaldu tulang pekat berlapis panas.'],
        ];

        $marqueeMenus = $menus->sortByDesc('level_pedas')->take(6)->values();
        $marqueeMenusRev = $marqueeMenus->reverse()->values();

        $signatureData = [];
        for ($lvl = 1; $lvl <= 5; $lvl++) {
            $item = $menus->firstWhere('level_pedas', $lvl);
            $meta = $levelMeta[$lvl];
            $signatureData[] = [
                'badge' => 'LEVEL 0' . $lvl,
                'heatLabel' => $meta['label'],
                'kanji' => $meta['kanji'],
                'title' => $item ? $item->nama_menu : 'Sajian Level ' . $lvl,
                'desc' => $item ? $item->deskripsi : $meta['desc'],
                'broth' => $item ? $item->kategori : 'Ramen',
                'level' => $lvl,
                'price' => $item ? 'RP' . number_format($item->harga, 0, ',', '.') : '-',
            ];
        }
        $defaultSignature = $signatureData[4];
    @endphp

    <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10 space-y-14">
        <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-3">
            <div class="flex items-center justify-center gap-3 text-xs font-space uppercase tracking-[0.28em] text-[#c81d25] font-bold">
                <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                <span>03 • Signature &amp; Bara</span>
                <span class="w-8 h-[1px] bg-[#c81d25]"></span>
            </div>

            <h2 class="text-3xl sm:text-5xl font-black tracking-tight text-[#f2eae1] leading-[1.08] uppercase">
                <span>Signature Ramen</span>
                <span class="block text-[#c81d25]">Level 1 — 5.</span>
            </h2>

            <p class="text-stone-300 text-sm sm:text-base font-fredoka">
                Intip visual mangkuk dan karakter kaldu sebelum memilih tingkat bara favoritmu.
            </p>
        </div>

        @if ($marqueeMenus->isNotEmpty())
            <div class="akai-marquee-track relative w-full overflow-hidden space-y-2">
                <div class="akai-marquee-row gap-4">
                    @for ($dup = 0; $dup < 2; $dup++)
                        @foreach ($marqueeMenus as $menu)
                            @php
                                $imgSrc = null;
                                if ($menu->gambar) {
                                    if (\Illuminate\Support\Str::startsWith($menu->gambar, ['http://', 'https://', '/'])) {
                                        $imgSrc = $menu->gambar;
                                    } elseif (file_exists(public_path($menu->gambar))) {
                                        $imgSrc = asset($menu->gambar);
                                    } else {
                                        $imgSrc = asset('storage/' . $menu->gambar);
                                    }
                                }
                                $kanji = $levelMeta[$menu->level_pedas]['kanji'] ?? '赤井';
                            @endphp
                            <figure class="group relative w-72 sm:w-80 shrink-0 overflow-hidden rounded-2xl border border-[#f2eae1]/12 bg-[#100e0d]/65 backdrop-blur-md transition-colors duration-300 hover:border-[#c81d25]/55" @if($dup === 1) aria-hidden="true" @endif>
                                <div class="overflow-hidden h-48 bg-[#120f0e]">
                                    @if ($imgSrc)
                                        <img
                                            src="{{ $imgSrc }}"
                                            alt="{{ $dup === 0 ? $menu->nama_menu : '' }}"
                                            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                            loading="lazy"
                                        />
                                    @else
                                        <div class="h-full w-full bg-gradient-to-br from-[#1a1513] via-[#120f0e] to-[#0c0b0a] flex items-center justify-center">
                                            <span class="font-jp text-6xl font-extrabold text-[#f2eae1]/[0.06] group-hover:text-[#c81d25]/25 transition-colors select-none">麺</span>
                                        </div>
                                    @endif
                                </div>
                                <figcaption class="p-4 flex items-center justify-between gap-3 border-t border-[#f2eae1]/10">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#f2eae1] truncate">{{ $menu->nama_menu }}</div>
                                        <div class="text-xs font-space text-stone-400">Lv {{ $menu->level_pedas }} • Rp{{ number_format($menu->harga, 0, ',', '.') }}</div>
                                    </div>
                                    <span class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none shrink-0">{{ $kanji }}</span>
                                </figcaption>
                            </figure>
                        @endforeach
                    @endfor
                </div>

                <div class="akai-marquee-row akai-marquee-row--reverse gap-4">
                    @for ($dup = 0; $dup < 2; $dup++)
                        @foreach ($marqueeMenusRev as $menu)
                            @php
                                $imgSrc = null;
                                if ($menu->gambar) {
                                    if (\Illuminate\Support\Str::startsWith($menu->gambar, ['http://', 'https://', '/'])) {
                                        $imgSrc = $menu->gambar;
                                    } elseif (file_exists(public_path($menu->gambar))) {
                                        $imgSrc = asset($menu->gambar);
                                    } else {
                                        $imgSrc = asset('storage/' . $menu->gambar);
                                    }
                                }
                                $kanji = $levelMeta[$menu->level_pedas]['kanji'] ?? '赤井';
                            @endphp
                            <figure class="group relative w-72 sm:w-80 shrink-0 overflow-hidden rounded-2xl border border-[#f2eae1]/12 bg-[#100e0d]/65 backdrop-blur-md transition-colors duration-300 hover:border-[#c81d25]/55" @if($dup === 1) aria-hidden="true" @endif>
                                <div class="overflow-hidden h-48 bg-[#120f0e]">
                                    @if ($imgSrc)
                                        <img
                                            src="{{ $imgSrc }}"
                                            alt="{{ $dup === 0 ? $menu->nama_menu : '' }}"
                                            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                            loading="lazy"
                                        />
                                    @else
                                        <div class="h-full w-full bg-gradient-to-br from-[#1a1513] via-[#120f0e] to-[#0c0b0a] flex items-center justify-center">
                                            <span class="font-jp text-6xl font-extrabold text-[#f2eae1]/[0.06] group-hover:text-[#c81d25]/25 transition-colors select-none">麺</span>
                                        </div>
                                    @endif
                                </div>
                                <figcaption class="p-4 flex items-center justify-between gap-3 border-t border-[#f2eae1]/10">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#f2eae1] truncate">{{ $menu->nama_menu }}</div>
                                        <div class="text-xs font-space text-stone-400">Lv {{ $menu->level_pedas }} • Rp{{ number_format($menu->harga, 0, ',', '.') }}</div>
                                    </div>
                                    <span class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none shrink-0">{{ $kanji }}</span>
                                </figcaption>
                            </figure>
                        @endforeach
                    @endfor
                </div>

                <div class="pointer-events-none absolute inset-y-0 left-0 z-30 w-16 sm:w-28 bg-gradient-to-r from-[#0c0b0a] to-transparent"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 z-30 w-16 sm:w-28 bg-gradient-to-l from-[#0c0b0a] to-transparent"></div>
            </div>
        @endif

        <div class="relative pt-2">
            <div class="pointer-events-none absolute -top-10 right-6 w-72 h-72 rounded-full bg-[#c81d25]/15 blur-[110px]" aria-hidden="true"></div>

            <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-center relative z-10">
                <div class="lg:col-span-6 space-y-2.5">
                    <div class="flex items-center justify-between px-1 pb-2 text-[11px] font-space uppercase tracking-[0.22em] text-stone-500">
                        <span>Skala Bara • 辛さレベル</span>
                        <span>Pilih Level 1 — 5</span>
                    </div>

                    @for ($lvl = 1; $lvl <= 5; $lvl++)
                        @php
                            $meta = $levelMeta[$lvl];
                            $isMax = $lvl === 5;
                        @endphp
                        <button type="button" data-sig-index="{{ $lvl - 1 }}" class="sig-level-row w-full rounded-xl px-4 py-3.5 flex items-center justify-between gap-4 text-left">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="font-space text-xs font-bold uppercase tracking-[0.2em] {{ $isMax ? 'text-[#c81d25]' : 'text-stone-400' }} w-12 shrink-0">LV 0{{ $lvl }}</span>
                                <div class="min-w-0">
                                    <div class="text-sm font-space font-bold uppercase tracking-[0.06em] text-[#f2eae1] truncate">{{ $meta['label'] }}</div>
                                    <div class="text-xs font-fredoka text-stone-400 truncate">{{ $meta['desc'] }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="font-jp text-sm font-bold {{ $isMax ? 'text-[#c81d25]' : 'text-stone-500' }}">{{ $meta['kanji'] }}</span>
                                <div class="flex items-center gap-1">
                                    @for ($bar = 1; $bar <= 5; $bar++)
                                        <span class="w-2.5 h-1 rounded-full {{ $bar <= $lvl ? 'bg-[#c81d25]' : 'bg-stone-800' }}"></span>
                                    @endfor
                                </div>
                            </div>
                        </button>
                    @endfor
                </div>

                <div class="lg:col-span-6">
                    <div id="singleSignatureCard" class="sig-glass-card rounded-2xl p-6 sm:p-8 flex flex-col justify-between space-y-6 overflow-hidden">
                        <div class="sig-shine-border" aria-hidden="true"></div>

                        <div class="flex items-start justify-between gap-6 relative z-10">
                            <div class="space-y-4 flex-1 min-w-0">
                                <div class="flex items-center gap-3 text-xs font-space uppercase tracking-[0.22em] text-stone-400">
                                    <span id="sigBadge" class="text-[#c81d25] font-bold">{{ $defaultSignature['badge'] }}</span>
                                    <span class="w-1 h-1 rounded-full bg-stone-700"></span>
                                    <span id="sigHeatLabel">{{ $defaultSignature['heatLabel'] }}</span>
                                </div>

                                <h3 id="sigTitle" class="text-2xl sm:text-3xl font-black uppercase tracking-[0.04em] text-[#f2eae1] leading-tight">
                                    {{ $defaultSignature['title'] }}
                                </h3>

                                <p id="sigDesc" class="text-sm text-stone-300 leading-relaxed font-fredoka">
                                    {{ $defaultSignature['desc'] }}
                                </p>
                            </div>

                            <div id="sigKanji" class="writing-vertical font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25]/90 tracking-[0.3em] select-none border-l border-[#f2eae1]/10 pl-4 py-1 shrink-0">
                                {{ $defaultSignature['kanji'] }}
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4 pt-5 border-t border-[#f2eae1]/10 text-xs font-space uppercase tracking-[0.16em] relative z-10">
                            <div>
                                <div class="text-stone-500 text-[10px]">Kategori</div>
                                <div id="sigBroth" class="text-[#f2eae1] font-bold mt-1 truncate">{{ $defaultSignature['broth'] }}</div>
                            </div>
                            <div>
                                <div class="text-stone-500 text-[10px]">Skala Bara</div>
                                <div id="sigHeatMeter" class="flex items-center gap-1.5 mt-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="w-3.5 h-1.5 rounded-full bg-[#c81d25]"></span>
                                    @endfor
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-stone-500 text-[10px]">Harga</div>
                                <div id="sigPrice" class="text-[#c81d25] font-bold mt-1">{{ $defaultSignature['price'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (() => {
            const signatures = @json($signatureData);

            const rows = document.querySelectorAll('#signature .sig-level-row');
            const badgeEl = document.getElementById('sigBadge');
            const heatLabelEl = document.getElementById('sigHeatLabel');
            const kanjiEl = document.getElementById('sigKanji');
            const titleEl = document.getElementById('sigTitle');
            const descEl = document.getElementById('sigDesc');
            const brothEl = document.getElementById('sigBroth');
            const heatMeterEl = document.getElementById('sigHeatMeter');
            const priceEl = document.getElementById('sigPrice');

            const renderSignature = idx => {
                const item = signatures[idx] || signatures[4];
                if (badgeEl) badgeEl.textContent = item.badge;
                if (heatLabelEl) heatLabelEl.textContent = item.heatLabel;
                if (kanjiEl) kanjiEl.textContent = item.kanji;
                if (titleEl) titleEl.textContent = item.title;
                if (descEl) descEl.textContent = item.desc;
                if (brothEl) brothEl.textContent = item.broth;
                if (priceEl) priceEl.textContent = item.price;

                if (heatMeterEl) {
                    heatMeterEl.innerHTML = Array.from({ length: 5 }, (_, i) => {
                        const active = i < item.level ? 'bg-[#c81d25]' : 'bg-stone-800';
                        return `<span class="w-3.5 h-1.5 rounded-full ${active}"></span>`;
                    }).join('');
                }

                rows.forEach(row => {
                    const active = Number(row.dataset.sigIndex) === idx;
                    row.classList.toggle('is-active', active);
                    row.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            };

            rows.forEach(row => {
                row.addEventListener('click', () => renderSignature(Number(row.dataset.sigIndex)));
            });

            renderSignature(4);
        })();
    </script>
    @endpush
</section>