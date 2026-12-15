<section id="highlight" class="relative overflow-x-clip border-b border-stone-800/90 py-20 sm:py-24 bg-[#0c0b0a]">
    <style>
        @keyframes hlGlareSweep {
            0% {
                background-position: -120% -120%;
            }
            60%, 100% {
                background-position: 220% 220%;
            }
        }

        #highlight .hl-stack-inner {
            position: relative;
        }

        #highlight .hl-stack-slot {
            position: sticky;
        }

        #highlight .scroll-stack-card {
            position: relative;
            box-sizing: border-box;
            width: 100%;
            border-radius: 1.25rem;
            background: linear-gradient(145deg, rgba(24, 20, 18, 0.94), rgba(12, 11, 10, 0.98));
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(242, 234, 225, 0.12);
            box-shadow:
                0 -12px 40px -16px rgba(0, 0, 0, 0.65),
                0 24px 52px -20px rgba(0, 0, 0, 0.9),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.08);
            transform-origin: 50% 0;
            will-change: transform;
            overflow: hidden;
        }

        #highlight .hl-glare-sweep {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(
                -45deg,
                transparent 38%,
                rgba(242, 234, 225, 0.04) 45%,
                rgba(255, 255, 255, 0.13) 50%,
                rgba(242, 234, 225, 0.04) 55%,
                transparent 62%
            );
            background-size: 250% 250%;
            background-repeat: no-repeat;
            animation: hlGlareSweep 2.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            pointer-events: none;
            z-index: 25;
        }

        #highlight .scroll-stack-card__shade {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: #070606;
            opacity: var(--scroll-stack-dim, 0);
            pointer-events: none;
            z-index: 30;
        }
    </style>

    @php
        $ranks = ['01 TERLARIS', '02 FAVORIT', '03 ANDALAN'];
        $kanjis = ['一番人気', '二番人気', '三番人気'];
        $topMenus = $menus->sortByDesc('level_pedas')->values()->take(3);
    @endphp

    <div class="pointer-events-none absolute top-40 right-10 w-80 h-80 rounded-full bg-[#c81d25]/12 blur-[130px]" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10 space-y-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex items-center gap-3 text-xs font-space uppercase tracking-[0.28em] text-[#c81d25] font-bold">
                    <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                    <span>04 • Highlight Terlaris</span>
                </div>

                <h2 class="text-3xl sm:text-5xl font-black tracking-tight text-[#f2eae1] leading-[1.08] uppercase">
                    <span>Tiga Mangkuk</span>
                    <span class="block text-[#c81d25]">Paling Diburu.</span>
                </h2>
            </div>

            <div class="md:text-right space-y-1.5 select-none">
                <div class="font-jp text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-[0.12em] text-[#f2eae1]/20 leading-none">
                    人気ラーメン三選
                </div>
                <p class="font-jp text-xs sm:text-sm text-stone-400 tracking-[0.12em]">
                    常連客に最も愛される、赤井ラーメン自慢の三品。
                </p>
            </div>
        </div>

        <div id="hlScrollStack" class="hl-stack-inner">
            @forelse ($topMenus as $index => $menu)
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
                @endphp

                @if ($index > 0)
                    <div aria-hidden="true" style="height: {{ max(0, 72 - ($topMenus->count() - $index) * 24) }}px;"></div>
                @endif

                <div
                    data-stack-slot=""
                    class="hl-stack-slot"
                    style="top: calc(14% + {{ $index * 24 }}px); margin-bottom: {{ ($topMenus->count() - 1 - $index) * 24 }}px; z-index: {{ $index + 1 }};"
                >
                    <article class="scroll-stack-card">
                        <div class="hl-glare-sweep" style="animation-delay: {{ $index * 0.6 }}s;" aria-hidden="true"></div>

                        <div class="grid md:grid-cols-12 items-stretch min-h-[340px] sm:min-h-[370px] relative z-10">
                            <div class="md:col-span-5 relative min-h-[220px] md:min-h-full overflow-hidden bg-[#0c0b0a]">
                                @if ($imgSrc)
                                    <img
                                        src="{{ $imgSrc }}"
                                        alt="{{ $menu->nama_menu }}"
                                        class="absolute inset-0 w-full h-full object-cover"
                                        loading="lazy"
                                    />
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1513] via-[#120f0e] to-[#0c0b0a] flex items-center justify-center">
                                        <span class="font-jp text-8xl font-extrabold text-[#f2eae1]/[0.06] select-none">麺</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[#120f0e] via-[#120f0e]/45 to-transparent md:bg-gradient-to-r md:from-transparent md:via-[#120f0e]/60 md:to-[#120f0e]" aria-hidden="true"></div>
                                <div class="hidden md:block absolute inset-y-0 right-0 w-24 bg-gradient-to-l from-[#120f0e] via-[#120f0e]/85 to-transparent" aria-hidden="true"></div>

                                <div class="relative z-10 p-6 sm:p-7">
                                    <span class="text-xs font-space font-semibold uppercase tracking-[0.24em] text-[#f2eae1]/75 drop-shadow">
                                        {{ $ranks[$index] ?? '0' . ($index + 1) . ' PILIHAN' }}
                                    </span>
                                </div>
                            </div>

                            <div class="md:col-span-7 relative bg-[#120f0e] p-6 sm:p-9 flex flex-col justify-between gap-8">
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-xs font-space uppercase tracking-[0.2em] text-[#c81d25] font-bold">
                                            Bara Level {{ $menu->level_pedas }}
                                        </span>
                                        <span class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none select-none">
                                            {{ $kanjis[$index] ?? '特製' }}
                                        </span>
                                    </div>

                                    <div class="space-y-3">
                                        <h3 class="text-3xl sm:text-4xl lg:text-[40px] font-black uppercase tracking-[0.03em] text-[#f2eae1] leading-[1.08]">
                                            {{ $menu->nama_menu }}
                                        </h3>
                                        <p class="text-sm sm:text-base text-stone-300 leading-relaxed font-fredoka max-w-xl">
                                            {{ $menu->deskripsi }}
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-4 items-end pt-5 border-t border-[#f2eae1]/10 text-xs font-space uppercase tracking-[0.16em]">
                                    <div>
                                        <div class="text-stone-500 text-[10px]">Kategori</div>
                                        <div class="text-[#f2eae1] font-bold mt-1 truncate">{{ $menu->kategori }}</div>
                                    </div>
                                    <div>
                                        <div class="text-stone-500 text-[10px]">Skala Bara</div>
                                        <div class="flex items-center gap-1.5 mt-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="w-3.5 h-1.5 rounded-full {{ $i <= $menu->level_pedas ? 'bg-[#c81d25]' : 'bg-stone-800' }}"></span>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-stone-500 text-[10px]">Harga</div>
                                        <div class="text-2xl sm:text-3xl text-[#c81d25] font-black tracking-[0.04em] leading-none mt-1">
                                            RP{{ number_format($menu->harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span class="scroll-stack-card__shade" aria-hidden="true"></span>
                    </article>
                </div>
            @empty
                <div class="rounded-2xl border border-[#f2eae1]/10 bg-[#120f0e] p-12 text-center text-stone-400 font-fredoka text-sm">
                    Belum ada menu highlight tersedia di database.
                </div>
            @endforelse

            <div id="hlStackEnd" style="height: 110px;" aria-hidden="true"></div>
        </div>
    </div>

    @push('scripts')
    <script>
        (() => {
            const inner = document.getElementById('hlScrollStack');
            if (!inner) return;

            const slots = Array.from(inner.children).filter(el => el.hasAttribute('data-stack-slot'));
            if (!slots.length) return;

            const settings = {
                stackPercent: 0.14,
                itemStackDistance: 24,
                itemScale: 0.045,
                baseScale: 0.88,
                dimAmount: 0.28,
                tiltAmount: 2.2
            };

            const cache = new Map();
            let frame = 0;

            const write = (key, value, apply) => {
                if (cache.get(key) === value) return;
                cache.set(key, value);
                apply(value);
            };

            const update = () => {
                frame = 0;
                const stackTop = settings.stackPercent * window.innerHeight;
                const heights = slots.map(slot => slot.offsetHeight);
                const tops = slots.map(slot => slot.getBoundingClientRect().top);
                const depths = slots.map(() => 0);

                for (let j = 1; j < slots.length; j++) {
                    const pinBefore = stackTop + (j - 1) * settings.itemStackDistance;
                    const start = pinBefore + heights[j - 1];
                    const span = Math.max(1, start - pinBefore - settings.itemStackDistance);
                    const cover = Math.min(1, Math.max(0, (start - tops[j]) / span));
                    for (let i = 0; i < j; i++) {
                        depths[i] += cover;
                    }
                }

                slots.forEach((slot, i) => {
                    const card = slot.firstElementChild;
                    if (!card) return;
                    const depth = depths[i];
                    const lean = Math.min(depth, 1);
                    const scale = Math.max(settings.baseScale, 1 - depth * settings.itemScale);
                    const tilt = -lean * settings.tiltAmount;
                    const dim = 1 - Math.pow(1 - settings.dimAmount, depth);
                    const transform = depth < 0.0005
                        ? ''
                        : `perspective(1200px) rotateX(${tilt.toFixed(2)}deg) scale(${scale.toFixed(4)})`;

                    write(`transform${i}`, transform, val => {
                        card.style.transform = val;
                    });
                    write(`dim${i}`, dim.toFixed(3), val => {
                        card.style.setProperty('--scroll-stack-dim', val);
                    });
                });
            };

            const schedule = () => {
                if (!frame) frame = requestAnimationFrame(update);
            };

            const observer = new ResizeObserver(schedule);
            observer.observe(inner);
            slots.forEach(slot => observer.observe(slot));

            window.addEventListener('scroll', schedule, { passive: true });
            window.addEventListener('resize', schedule);
            update();
        })();
    </script>
    @endpush
</section>