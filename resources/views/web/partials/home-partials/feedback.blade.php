<section id="feedback" class="relative overflow-hidden border-b border-stone-800/90 py-20 sm:py-24 bg-[#0c0b0a]">
    <style>
        #feedback .fb-masonry {
            position: relative;
            width: 100%;
            min-height: 320px;
        }

        #feedback .fb-masonry-item {
            position: absolute;
            top: 0;
            left: 0;
            will-change: transform, opacity, filter;
            touch-action: pan-y;
        }

        #feedback .fb-masonry-item[data-dragging] {
            z-index: 20;
        }

        #feedback .fb-card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            border-radius: 1.25rem;
            background: linear-gradient(145deg, rgba(22, 18, 16, 0.85), rgba(13, 11, 10, 0.78));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 24px 48px -24px rgba(0, 0, 0, 0.75);
            cursor: grab;
            user-select: none;
            transition: box-shadow 0.4s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.3s ease, transform 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        #feedback .fb-masonry-item:hover .fb-card {
            box-shadow: 0 28px 54px -20px rgba(0, 0, 0, 0.9);
            transform: translateY(-4px);
        }

        #feedback .fb-masonry-item[data-dragging] .fb-card {
            cursor: grabbing;
            box-shadow: 0 34px 64px -20px rgba(0, 0, 0, 0.95);
            transform: scale(1.03);
        }

        #feedback .fb-masonry-item[data-dimmed] .fb-card {
            opacity: 0.42;
        }

        #feedback .spotlight-card__light,
        #feedback .spotlight-card__border,
        #feedback .spotlight-card__edge {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
        }

        #feedback .spotlight-card__light {
            z-index: -1;
            opacity: 0;
        }

        #feedback .spotlight-card__border,
        #feedback .spotlight-card__edge {
            z-index: 2;
            padding: 1px;
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
        }

        #feedback .spotlight-card__border {
            background: rgba(242, 234, 225, 0.11);
        }

        #feedback .spotlight-card__edge {
            opacity: 0;
        }
    </style>

    @php
        $testimonials = [
            [
                'id' => 'fb-1',
                'nama' => 'Raka Pratama',
                'peran' => 'Pelanggan Tetap • Depok',
                'menu' => 'Akai Hell Tonkotsu Ramen',
                'level' => 5,
                'kanji' => '極辛',
                'pad' => 'p-7 sm:p-9',
                'ulasan' => 'Kaldunya benar-benar pekat, bukan cuma pedas asal-asalan. Level 5-nya langsung bikin keringat keluar tapi rasa gurih tulang dan minyak cabai panggangnya tetap kerasa sampai tetes terakhir. Paling wajib pesan kalau lagi pengen yang nendang.',
            ],
            [
                'id' => 'fb-2',
                'nama' => 'Nadia Kusuma',
                'peran' => 'Mahasiswa UI',
                'menu' => 'Red Miso Chashu Ramen',
                'level' => 3,
                'kanji' => '美味',
                'pad' => 'p-6 sm:p-7',
                'ulasan' => 'Level 3 paling pas buat makan malam. Kuah miso merahnya dalam banget, chashu ayam panggangnya juga empuk.',
            ],
            [
                'id' => 'fb-3',
                'nama' => 'Dimas Wijaya',
                'peran' => 'Food Enthusiast',
                'menu' => 'Kuro Spicy Beef Ramen',
                'level' => 4,
                'kanji' => '黒辛',
                'pad' => 'p-7 sm:p-8',
                'ulasan' => 'Aroma wijen hitam sangrainya juara. Begitu mangkuk datang langsung kecium wangi smoky, terus pasta cabainya naik pelan-pelan di tenggorokan. Daging sapi asapnya juga melimpah.',
            ],
            [
                'id' => 'fb-4',
                'nama' => 'Bagas Mahendra',
                'peran' => 'Tamu Akhir Pekan',
                'menu' => 'Volcano Karaage Ramen',
                'level' => 5,
                'kanji' => '激熱',
                'pad' => 'p-7 sm:p-10',
                'ulasan' => 'Sudah coba banyak ramen pedas di Jabodetabek, tapi racikan kuah cabai neraka di sini punya karakter sendiri. Panasnya bersih, nggak bikin eneg, dan ayam karaage renyahnya bikin makin puas.',
            ],
            [
                'id' => 'fb-5',
                'nama' => 'Salsa Putri',
                'peran' => 'Pekerja Kantoran',
                'menu' => 'Abura Mazesoba Original',
                'level' => 2,
                'kanji' => '濃厚',
                'pad' => 'p-6 sm:p-7',
                'ulasan' => 'Suka banget sama versi kering tanpa kuahnya. Kuning telurnya bikin tekstur mie jadi creamy pas diaduk bareng saus tare dan minyak cabai.',
            ],
            [
                'id' => 'fb-6',
                'nama' => 'Tari Anggraini',
                'peran' => 'Pengunjung Pertama',
                'menu' => 'Shio Butter Salmon Ramen',
                'level' => 1,
                'kanji' => '満足',
                'pad' => 'p-7 sm:p-8',
                'ulasan' => 'Buat yang nggak kuat pedas ekstrem, menu Level 1–2 di sini tetap serius rasanya. Fillet salmon panggangnya lembut banget, kuah shio dan mentega Hokkaido-nya gurih nagih.',
            ],
        ];
    @endphp

    <div class="pointer-events-none absolute bottom-10 left-10 w-80 h-80 rounded-full bg-[#c81d25]/10 blur-[130px]" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10 space-y-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex items-center gap-3 text-xs font-space uppercase tracking-[0.28em] text-[#c81d25] font-bold">
                    <span class="w-8 h-[1px] bg-[#c81d25]"></span>
                    <span>06 • Ulasan Pelanggan</span>
                </div>

                <h2 class="text-3xl sm:text-5xl font-black tracking-tight text-[#f2eae1] leading-[1.08] uppercase">
                    <span>Suara Dari</span>
                    <span class="block text-[#c81d25]">Meja Ramen.</span>
                </h2>
            </div>

            <div class="md:text-right space-y-1">
                <div class="font-jp text-2xl sm:text-3xl font-extrabold tracking-[0.15em] text-[#f2eae1]/20 select-none">
                    お客様の声
                </div>
                <p class="text-[11px] font-space uppercase tracking-[0.2em] text-stone-500">
                    Seret kartu untuk atur ulang
                </p>
            </div>
        </div>

        <div id="fbMasonry" class="fb-masonry" role="list">
            @foreach ($testimonials as $item)
                <div class="fb-masonry-item" data-id="{{ $item['id'] }}" role="listitem">
                    <article class="fb-card {{ $item['pad'] }} space-y-6">
                        <span class="spotlight-card__light" aria-hidden="true"></span>

                        <div class="flex items-center justify-between gap-3 relative z-10">
                            <span class="text-xs font-space uppercase tracking-[0.18em] text-[#c81d25] font-bold truncate">
                                Lv {{ $item['level'] }} • {{ $item['menu'] }}
                            </span>
                            <span class="font-jp text-xl font-extrabold text-[#c81d25]/85 leading-none shrink-0">
                                {{ $item['kanji'] }}
                            </span>
                        </div>

                        <p class="text-base sm:text-lg text-stone-200 leading-relaxed font-fredoka relative z-10">
                            “{{ $item['ulasan'] }}”
                        </p>

                        <div class="pt-5 border-t border-[#f2eae1]/10 flex items-center justify-between gap-3 relative z-10">
                            <div class="min-w-0">
                                <div class="text-sm font-space font-bold uppercase tracking-[0.12em] text-[#f2eae1] truncate">
                                    {{ $item['nama'] }}
                                </div>
                                <div class="text-xs font-fredoka text-stone-500 truncate">
                                    {{ $item['peran'] }}
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 text-[#c81d25] shrink-0" aria-label="Rating 5 dari 5">
                                @for ($s = 0; $s < 5; $s++)
                                    <i class="fa-solid fa-star text-xs"></i>
                                @endfor
                            </div>
                        </div>

                        <span class="spotlight-card__border" aria-hidden="true"></span>
                        <span class="spotlight-card__edge" aria-hidden="true"></span>
                    </article>
                </div>
            @endforeach
        </div>
    </div>

    @push('scripts')
    <script>
        (() => {
            const root = document.getElementById('fbMasonry');
            if (!root) return;

            const nodes = Array.from(root.querySelectorAll('.fb-masonry-item'));
            if (!nodes.length) return;

            const gap = 18;
            const duration = 0.6;
            const bounce = 0.16;
            const stagger = 0.055;

            const nodeMap = new Map();
            const springs = new Map();
            let order = nodes.map(n => n.dataset.id);
            let rafId = 0;
            let lastTime = 0;
            let revealed = false;
            let drag = null;

            nodes.forEach(node => {
                const id = node.dataset.id;
                nodeMap.set(id, node);
                node.style.opacity = '0';
            });

            const clamp = (v, min, max) => Math.min(max, Math.max(min, v));

            const columnCount = width => (width >= 640 ? 2 : 1);

            const computeLayout = (ids, width) => {
                const cols = columnCount(width);
                const colWidth = Math.max(1, (width - gap * (cols - 1)) / cols);
                const heights = new Array(cols).fill(0);
                const tiles = [];

                ids.forEach(id => {
                    const node = nodeMap.get(id);
                    node.style.width = `${colWidth}px`;
                    const h = node.offsetHeight;

                    let col = 0;
                    let top = heights[0];
                    for (let c = 1; c < cols; c++) {
                        if (heights[c] < top - 0.5) {
                            top = heights[c];
                            col = c;
                        }
                    }

                    const x = Math.round(col * (colWidth + gap));
                    const y = Math.round(top);
                    heights[col] = top + h + gap;
                    tiles.push({ id, x, y, w: colWidth, h });
                });

                return {
                    tiles,
                    height: Math.max(0, Math.max(...heights) - gap)
                };
            };

            const paint = (id, s) => {
                const node = nodeMap.get(id);
                if (!node) return;
                node.style.transform = `translate3d(${s.x}px, ${s.y}px, 0) scale(${s.s})`;
                if (s.reveal < 1) {
                    const eased = 1 - Math.pow(1 - Math.max(0, s.reveal), 3);
                    node.style.opacity = String(eased);
                    node.style.filter = `blur(${((1 - eased) * 10).toFixed(2)}px)`;
                } else if (node.style.opacity !== '') {
                    node.style.opacity = '';
                    node.style.filter = '';
                }
            };

            const tick = now => {
                rafId = 0;
                const elapsed = clamp((now - lastTime) / 1000, 0, 0.05);
                lastTime = now;
                const omega = (Math.PI * 2) / duration;
                const zeta = clamp(1 - bounce, 0.1, 1);
                const steps = Math.max(1, Math.ceil(elapsed / (1 / 240)));
                const dt = elapsed / steps;
                let active = false;

                springs.forEach((s, id) => {
                    if (!s.shown) return;
                    if (s.dragging) {
                        paint(id, s);
                        return;
                    }
                    if (now < s.start) {
                        active = true;
                        return;
                    }

                    for (let i = 0; i < steps; i++) {
                        s.vx += (-omega * omega * (s.x - s.tx) - 2 * zeta * omega * s.vx) * dt;
                        s.vy += (-omega * omega * (s.y - s.ty) - 2 * zeta * omega * s.vy) * dt;
                        s.vs += (-omega * omega * (s.s - 1) - 2 * zeta * omega * s.vs) * dt;
                        s.x += s.vx * dt;
                        s.y += s.vy * dt;
                        s.s += s.vs * dt;
                    }

                    const resting =
                        Math.abs(s.x - s.tx) < 0.05 &&
                        Math.abs(s.y - s.ty) < 0.05 &&
                        Math.abs(s.s - 1) < 0.0005 &&
                        Math.abs(s.vx) + Math.abs(s.vy) < 0.05;

                    if (resting) {
                        s.x = s.tx;
                        s.y = s.ty;
                        s.s = 1;
                        s.vx = s.vy = s.vs = 0;
                    } else {
                        active = true;
                    }

                    if (s.reveal < 1) {
                        s.reveal = clamp((now - s.start) / (duration * 1000), 0, 1);
                        if (s.reveal < 1) active = true;
                    }

                    paint(id, s);
                });

                if (active) rafId = requestAnimationFrame(tick);
            };

            const kick = () => {
                if (rafId) return;
                lastTime = performance.now();
                rafId = requestAnimationFrame(tick);
            };

            const applyLayout = () => {
                const width = root.clientWidth;
                if (!width) return;
                const { tiles, height } = computeLayout(order, width);
                root.style.height = `${height}px`;

                tiles.forEach(t => {
                    let s = springs.get(t.id);
                    if (!s) {
                        s = {
                            x: t.x,
                            y: t.y,
                            s: 1,
                            vx: 0,
                            vy: 0,
                            vs: 0,
                            tx: t.x,
                            ty: t.y,
                            w: t.w,
                            h: t.h,
                            shown: false,
                            dragging: false,
                            reveal: 0,
                            start: 0
                        };
                        springs.set(t.id, s);
                        nodeMap.get(t.id).style.transform = `translate3d(${t.x}px, ${t.y}px, 0)`;
                    }
                    s.tx = t.x;
                    s.ty = t.y;
                    s.w = t.w;
                    s.h = t.h;
                });

                if (revealed) kick();
            };

            const triggerReveal = () => {
                if (revealed) return;
                revealed = true;
                const now = performance.now();
                const sorted = order
                    .map(id => ({ id, s: springs.get(id) }))
                    .filter(entry => entry.s)
                    .sort((a, b) => a.s.ty - b.s.ty || a.s.tx - b.s.tx);

                sorted.forEach(({ id, s }, idx) => {
                    s.shown = true;
                    s.x = s.tx;
                    s.y = s.ty + 65;
                    s.s = 0.95;
                    s.vx = s.vy = s.vs = 0;
                    s.reveal = 0;
                    s.start = now + idx * stagger * 1000;
                    paint(id, s);
                });

                kick();
            };

            const setDimmed = activeId => {
                nodeMap.forEach((node, id) => {
                    if (activeId && id !== activeId) node.setAttribute('data-dimmed', '');
                    else node.removeAttribute('data-dimmed');
                });
            };

            const onPointerMove = e => {
                if (!drag || e.pointerId !== drag.pointerId) return;
                if (!drag.active) {
                    if (Math.hypot(e.clientX - drag.startX, e.clientY - drag.startY) < 6) return;
                    const s = springs.get(drag.id);
                    if (!s?.shown) return;
                    drag.active = true;
                    s.dragging = true;
                    s.vx = s.vy = s.vs = 0;
                    nodeMap.get(drag.id).setAttribute('data-dragging', '');
                    setDimmed(null);
                }

                const rect = root.getBoundingClientRect();
                const s = springs.get(drag.id);
                if (!s) return;

                s.x = e.clientX - rect.left - drag.offsetX;
                s.y = e.clientY - rect.top - drag.offsetY;
                s.s = 1;
                paint(drag.id, s);

                const cx = s.x + s.w / 2;
                const cy = s.y + s.h / 2;
                const currentIdx = order.indexOf(drag.id);
                const others = order.filter(id => id !== drag.id);

                let bestIdx = currentIdx;
                let nearest = Infinity;

                for (let i = 0; i <= others.length; i++) {
                    const candidate = [...others];
                    candidate.splice(i, 0, drag.id);
                    const { tiles } = computeLayout(candidate, root.clientWidth);
                    const target = tiles.find(t => t.id === drag.id);
                    const dist = Math.hypot(target.x + target.w / 2 - cx, target.y + target.h / 2 - cy);
                    if (dist < nearest) {
                        nearest = dist;
                        bestIdx = i;
                    }
                }

                if (bestIdx !== currentIdx) {
                    const nextOrder = [...others];
                    nextOrder.splice(bestIdx, 0, drag.id);
                    order = nextOrder;
                    applyLayout();
                }
            };

            const endDrag = () => {
                if (!drag) return;
                window.removeEventListener('pointermove', onPointerMove);
                window.removeEventListener('pointerup', endDrag);
                window.removeEventListener('pointercancel', endDrag);
                if (drag.active) {
                    const s = springs.get(drag.id);
                    if (s) s.dragging = false;
                    nodeMap.get(drag.id)?.removeAttribute('data-dragging');
                    kick();
                }
                drag = null;
            };

            nodes.forEach(node => {
                const id = node.dataset.id;
                node.addEventListener('pointerenter', () => {
                    if (!drag?.active) setDimmed(id);
                });
                node.addEventListener('pointerleave', () => {
                    setDimmed(null);
                });
                node.addEventListener('pointerdown', e => {
                    if (e.button !== 0 || e.pointerType === 'touch') return;
                    const s = springs.get(id);
                    if (!s?.shown) return;
                    const rect = root.getBoundingClientRect();
                    drag = {
                        id,
                        pointerId: e.pointerId,
                        startX: e.clientX,
                        startY: e.clientY,
                        offsetX: e.clientX - rect.left - s.x,
                        offsetY: e.clientY - rect.top - s.y,
                        active: false
                    };
                    window.addEventListener('pointermove', onPointerMove);
                    window.addEventListener('pointerup', endDrag);
                    window.addEventListener('pointercancel', endDrag);
                });
            });

            const resizeObserver = new ResizeObserver(applyLayout);
            resizeObserver.observe(root);
            applyLayout();

            const revealObserver = new IntersectionObserver(
                entries => {
                    if (entries.some(e => e.isIntersecting)) {
                        triggerReveal();
                        revealObserver.disconnect();
                    }
                },
                { rootMargin: '0px 0px -8% 0px' }
            );
            revealObserver.observe(root);

            const spotFalloff = (color, softness) => {
                const soft = clamp(softness, 0, 1);
                const core = Math.pow(1 - soft, 1.5) * 0.85;
                const stop = (alpha, at) => `color-mix(in srgb, ${color} ${(alpha * 100).toFixed(2)}%, transparent) ${(at * 100).toFixed(2)}%`;
                const list = [stop(1, 0)];
                for (let i = 0; i <= 14; i++) {
                    const t = core + ((1 - core) * i) / 14;
                    const g = (t - core) / (1 - core);
                    const smooth = 1 - g * g * (3 - 2 * g);
                    const glow = Math.exp(-4.6 * g * g) * (1 - Math.pow(g, 6));
                    list.push(stop(smooth + (glow - smooth) * soft, t));
                }
                return list.join(', ');
            };

            const fillStops = spotFalloff('#c81d25', 0.72);
            const edgeStops = spotFalloff('#f97316', 1);
            const spotSize = 260;
            const spotIntensity = 0.16;
            const spotBorderGlow = 0.7;
            const spotProximity = 90;
            const spotSmoothing = 0.28;

            const spotCards = Array.from(root.querySelectorAll('.fb-card')).map(card => ({
                card,
                light: card.querySelector('.spotlight-card__light'),
                edge: card.querySelector('.spotlight-card__edge'),
                x: 0,
                y: 0,
                presence: 0,
                flare: 0,
                pressed: false
            }));

            const pointer = { x: 0, y: 0, active: false };
            let spotRaf = 0;
            let spotLast = 0;

            const tickSpot = now => {
                spotRaf = 0;
                const dt = clamp((now - spotLast) / 1000, 0.001, 0.05);
                spotLast = now;
                let keepGoing = false;

                spotCards.forEach(item => {
                    const rect = item.card.getBoundingClientRect();
                    let tx = item.x;
                    let ty = item.y;
                    let target = 0;

                    if (pointer.active) {
                        tx = pointer.x - rect.left;
                        ty = pointer.y - rect.top;
                        const gapDist = Math.hypot(Math.max(0, -tx, tx - rect.width), Math.max(0, -ty, ty - rect.height));
                        if (gapDist === 0) target = 1;
                        else if (spotProximity > 0) target = Math.pow(Math.max(0, 1 - gapDist / spotProximity), 2);
                    }

                    if (item.presence < 0.02 && target > 0) {
                        item.x = tx;
                        item.y = ty;
                    }

                    const follow = 1 - Math.exp(-dt / (0.015 + spotSmoothing * 0.22));
                    item.x += (tx - item.x) * follow;
                    item.y += (ty - item.y) * follow;

                    const fade = 1 - Math.exp(-dt / (target > item.presence ? 0.1 : 0.32));
                    item.presence += (target - item.presence) * fade;
                    if (Math.abs(target - item.presence) < 0.002) item.presence = target;

                    const pressTarget = item.pressed ? 1 : 0;
                    item.flare += (pressTarget - item.flare) * (1 - Math.exp(-dt / (pressTarget ? 0.05 : 0.28)));
                    if (Math.abs(pressTarget - item.flare) < 0.002) item.flare = pressTarget;

                    const size = spotSize * (1 + 0.2 * item.flare);
                    const boost = 1 + 0.7 * item.flare;

                    if (item.light) {
                        item.light.style.background = `radial-gradient(circle ${size.toFixed(1)}px at ${item.x.toFixed(1)}px ${item.y.toFixed(1)}px, ${fillStops})`;
                        item.light.style.opacity = String(Math.min(1, item.presence * spotIntensity * boost));
                    }
                    if (item.edge) {
                        item.edge.style.background = `radial-gradient(circle ${(size * 0.65).toFixed(1)}px at ${item.x.toFixed(1)}px ${item.y.toFixed(1)}px, ${edgeStops})`;
                        item.edge.style.opacity = String(Math.min(1, item.presence * spotBorderGlow * boost));
                    }

                    if (
                        Math.abs(tx - item.x) > 0.1 ||
                        Math.abs(ty - item.y) > 0.1 ||
                        item.presence !== target ||
                        item.flare !== pressTarget
                    ) {
                        keepGoing = true;
                    }
                });

                if (keepGoing) spotRaf = requestAnimationFrame(tickSpot);
            };

            const wakeSpot = () => {
                if (spotRaf) return;
                spotLast = performance.now();
                spotRaf = requestAnimationFrame(tickSpot);
            };

            window.addEventListener('pointermove', e => {
                pointer.x = e.clientX;
                pointer.y = e.clientY;
                pointer.active = true;
                wakeSpot();
            });

            document.addEventListener('pointerout', e => {
                if (!e.relatedTarget) {
                    pointer.active = false;
                    wakeSpot();
                }
            });

            spotCards.forEach(item => {
                item.card.addEventListener('pointerdown', () => {
                    item.pressed = true;
                    wakeSpot();
                });
            });

            window.addEventListener('pointerup', () => {
                spotCards.forEach(item => {
                    item.pressed = false;
                });
                wakeSpot();
            });
        })();
    </script>
    @endpush
</section>  