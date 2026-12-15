<style>
    .akai-dock {
        --dock-base: 48px;
        --dock-thickness: 66px;
        --dock-gap: 10px;
        --dock-pad: 9px;
        --dock-reach: 20px;
        --dock-round: 0.55;
        --dock-panel: rgba(20, 17, 16, 0.86);
        --dock-panel-edge: rgba(242, 234, 225, 0.14);
        --dock-panel-highlight: rgba(242, 234, 225, 0.08);
        --dock-panel-shadow: 0 22px 44px -16px rgba(0, 0, 0, 0.9), 0 6px 16px -8px rgba(0, 0, 0, 0.6);
        --dock-tile: linear-gradient(180deg, #24201d 0%, #141110 100%);
        --dock-tile-edge: rgba(242, 234, 225, 0.12);
        --dock-tile-highlight: rgba(242, 234, 225, 0.1);
        --dock-tile-shadow: 0 4px 10px -4px rgba(0, 0, 0, 0.75);
        --dock-ink: #f2eae1;
        --dock-label: #1c1816;
        --dock-label-ink: #f2eae1;
        --dock-dot: #c81d25;
        position: fixed;
        bottom: 16px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 40;
        display: flex;
        align-items: flex-end;
        gap: var(--dock-gap);
        height: var(--dock-thickness);
        box-sizing: border-box;
        padding: var(--dock-pad);
        border-radius: calc(var(--dock-base) * var(--dock-round) * 0.5 + var(--dock-pad));
        background: var(--dock-panel);
        box-shadow:
            inset 0 0 0 1px var(--dock-panel-edge),
            inset 0 1px 0 var(--dock-panel-highlight),
            var(--dock-panel-shadow);
        -webkit-backdrop-filter: blur(20px) saturate(1.5);
        backdrop-filter: blur(20px) saturate(1.5);
        touch-action: none;
        max-width: 95vw;
    }

    .akai-dock::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 100%;
        height: calc(var(--dock-reach) + 8px);
        z-index: -1;
        display: none;
    }

    .akai-dock:hover::before {
        display: block;
    }

    .akai-dock-separator {
        flex: none;
        align-self: center;
        width: 1px;
        height: calc(var(--dock-base) * 0.68);
        border-radius: 1px;
        background: rgba(242, 234, 225, 0.14);
    }

    .akai-dock-item {
        position: relative;
        flex: none;
        width: var(--dock-base);
        height: var(--dock-base);
        margin: 0;
        padding: 0;
        border: 0;
        background: none;
        color: var(--dock-ink);
        cursor: pointer;
        outline: none;
        -webkit-tap-highlight-color: transparent;
        user-select: none;
    }

    .akai-dock-item:hover,
    .akai-dock-item:focus-visible {
        z-index: 1;
    }

    .akai-dock-tile {
        position: absolute;
        top: 0;
        left: 0;
        width: var(--dock-base);
        height: var(--dock-base);
        transform-origin: 0 0;
        pointer-events: none;
    }

    .akai-dock-face {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: calc(var(--dock-base) * var(--dock-round) * 0.5);
        background: var(--dock-tile);
        color: #a8a29e;
        box-shadow:
            inset 0 0 0 1px var(--dock-tile-edge),
            inset 0 1px 0 var(--dock-tile-highlight),
            var(--dock-tile-shadow);
        font-size: calc(var(--dock-base) * 0.42);
        line-height: 1;
        transition: filter 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .akai-dock-item:hover .akai-dock-face {
        color: #f2eae1;
    }

    .akai-dock-item[data-active="true"] .akai-dock-face {
        background: linear-gradient(180deg, #dc262f 0%, #991319 100%);
        color: #ffffff;
        box-shadow:
            inset 0 0 0 1px rgba(255, 255, 255, 0.22),
            0 6px 16px -4px rgba(200, 29, 37, 0.65);
    }

    .akai-dock-item:active .akai-dock-face {
        filter: brightness(0.8);
        transition-duration: 0s;
    }

    .akai-dock-item:focus-visible .akai-dock-face {
        outline: 2px solid #c81d25;
        outline-offset: 3px;
    }

    .akai-dock-dot {
        position: absolute;
        left: 50%;
        margin-left: -2.5px;
        top: calc(100% + 4px);
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--dock-dot);
        box-shadow: 0 0 8px rgba(200, 29, 37, 0.9);
        pointer-events: none;
        opacity: 0;
        transform: scale(0.5);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .akai-dock-item[data-active="true"] .akai-dock-dot {
        opacity: 1;
        transform: scale(1);
    }

    .akai-dock-label {
        position: absolute;
        bottom: calc(100% + 14px);
        left: 50%;
        transform: translate(-50%, 4px);
        padding: 6px 10px;
        border-radius: 8px;
        background: var(--dock-label);
        color: var(--dock-label-ink);
        box-shadow:
            inset 0 0 0 1px var(--dock-panel-edge),
            0 8px 20px -8px rgba(0, 0, 0, 0.55);
        font-family: var(--font-space);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        line-height: 1;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.16s ease, transform 0.16s ease;
    }

    .akai-dock-item:focus-visible .akai-dock-label {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    @media (hover: hover) {
        .akai-dock-item:hover .akai-dock-label {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }

    .akai-dock-item[data-hop] .akai-dock-label {
        opacity: 0;
    }
</style>

<main class="min-h-[calc(100vh-5rem)] bg-[#0c0b0a] text-[#f2eae1] font-fredoka pb-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

        <section id="panel-home" data-admin-panel="home" class="admin-panel">
            @include('web.partials.admin-partials.home')
        </section>

        <section id="panel-users" data-admin-panel="users" class="admin-panel hidden">
            @include('web.partials.admin-partials.users-crud')
        </section>

        <section id="panel-katalog" data-admin-panel="katalog" class="admin-panel hidden">
            @include('web.partials.admin-partials.katalog-crud')
        </section>

        <section id="panel-rules" data-admin-panel="rules" class="admin-panel hidden">
            @include('web.partials.admin-partials.rules')
        </section>

        <section id="panel-coming-soon" data-admin-panel="coming-soon" class="admin-panel hidden">
            <div class="min-h-[60vh] flex items-center justify-center">
                <div class="w-full max-w-xl rounded-3xl border border-[#f2eae1]/12 bg-[#141110]/90 p-8 sm:p-12 text-center shadow-2xl">
                    <div id="comingSoonKanji" class="font-jp text-4xl sm:text-5xl font-extrabold text-[#c81d25] leading-none mb-4">準備中</div>
                    <p class="font-space text-[10px] font-semibold tracking-[0.28em] uppercase text-stone-400 mb-2">On Going &bull; Process</p>
                    <h2 id="comingSoonTitle" class="font-dela text-2xl sm:text-4xl uppercase text-[#f2eae1] mb-3">Coming Soon.</h2>
                    <p id="comingSoonDesc" class="text-xs sm:text-sm text-stone-400 leading-relaxed max-w-md mx-auto mb-8">
                        Fitur ini sedang dalam tahap pengembangan dan akan segera hadir di pembaruan sistem Akai Ramen berikutnya.
                    </p>
                    <button
                        type="button"
                        onclick="activateAdminTab('home'); history.replaceState(null, '', '#home');"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-3 font-space text-xs font-bold tracking-[0.16em] uppercase text-white transition-colors cursor-pointer"
                    >
                        <i class="fa-solid fa-house text-xs"></i>
                        <span>Kembali ke Home</span>
                    </button>
                </div>
            </div>
        </section>

    </div>

    <nav id="akaiAdminDock" class="akai-dock" role="toolbar" aria-label="Dock Navigasi Admin">
        <button type="button" data-admin-tab="home" data-active="true" aria-label="Home" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-house"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Home</span>
        </button>

        <button type="button" data-admin-tab="users" data-active="false" aria-label="Data User" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-users"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Data User</span>
        </button>

        <button type="button" data-admin-tab="katalog" data-active="false" aria-label="Data Produk" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-bowl-food"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Data Produk</span>
        </button>

        <button type="button" data-admin-tab="rules" data-active="false" aria-label="Rules" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-shield-halved"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Rules</span>
        </button>

        <span class="akai-dock-separator" aria-hidden="true"></span>

        <button type="button" data-admin-tab="orders" data-coming-soon="true" data-kanji="注文管理" data-title="Manajemen Pesanan." data-desc="Modul antrean pesanan dapur dan riwayat transaksi pelanggan sedang dalam proses pengembangan (Coming Soon)." data-active="false" aria-label="Pesanan" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-receipt"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Pesanan</span>
        </button>

        <button type="button" data-admin-tab="laporan" data-coming-soon="true" data-kanji="報告書" data-title="Laporan PDF." data-desc="Fitur ekspor rekap penjualan dan katalog menu ke format PDF sedang dalam proses pengerjaan (Coming Soon)." data-active="false" aria-label="Laporan PDF" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-file-pdf"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Laporan</span>
        </button>

        <button type="button" data-admin-tab="stok" data-coming-soon="true" data-kanji="在庫管理" data-title="Stok Bahan." data-desc="Pantauan stok kaldu, mie ramen, chashu, dan bumbu cabai harian masih dalam tahap on going (Coming Soon)." data-active="false" aria-label="Stok Bahan" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Stok Bahan</span>
        </button>

        <button type="button" data-admin-tab="settings" data-coming-soon="true" data-kanji="設定" data-title="Pengaturan." data-desc="Konfigurasi jam operasional kedai dan preferensi sistem sedang dalam proses pengembangan (Coming Soon)." data-active="false" aria-label="Pengaturan" class="akai-dock-item">
            <span class="akai-dock-tile">
                <span class="akai-dock-face">
                    <i class="fa-solid fa-gear"></i>
                </span>
            </span>
            <span class="akai-dock-dot" aria-hidden="true"></span>
            <span class="akai-dock-label" aria-hidden="true">Pengaturan</span>
        </button>
    </nav>
</main>

<script>
    const dockRoot = document.getElementById('akaiAdminDock');
    const dockChildren = dockRoot ? Array.from(dockRoot.children) : [];
    const dockItems = Array.from(document.querySelectorAll('#akaiAdminDock .akai-dock-item'));
    const adminPanels = document.querySelectorAll('.admin-panel');
    const comingSoonKanji = document.getElementById('comingSoonKanji');
    const comingSoonTitle = document.getElementById('comingSoonTitle');
    const comingSoonDesc = document.getElementById('comingSoonDesc');

    const activateAdminTab = (tabName) => {
        const coreTabs = ['home', 'users', 'katalog', 'rules'];
        const comingTabs = ['orders', 'laporan', 'stok', 'settings'];
        const allTabs = [...coreTabs, ...comingTabs];
        const target = allTabs.includes(tabName) ? tabName : 'home';
        const isComingSoon = comingTabs.includes(target);

        adminPanels.forEach((panel) => {
            const panelName = panel.getAttribute('data-admin-panel');
            const isMatch = isComingSoon ? panelName === 'coming-soon' : panelName === target;
            panel.classList.toggle('hidden', !isMatch);
        });

        dockItems.forEach((btn) => {
            const isMatch = btn.getAttribute('data-admin-tab') === target;
            btn.setAttribute('data-active', isMatch ? 'true' : 'false');
            if (isMatch && isComingSoon) {
                if (comingSoonKanji) comingSoonKanji.textContent = btn.getAttribute('data-kanji') || '準備中';
                if (comingSoonTitle) comingSoonTitle.textContent = btn.getAttribute('data-title') || 'Coming Soon.';
                if (comingSoonDesc) comingSoonDesc.textContent = btn.getAttribute('data-desc') || 'Fitur ini sedang dalam proses pengembangan.';
            }
        });

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const params = new URLSearchParams(window.location.search);
    const initialTab = params.get('tab') || window.location.hash.replace('#', '') || "{{ session('tab', 'home') }}";
    activateAdminTab(initialTab);

    if (dockRoot && dockItems.length) {
        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const base = 48;
        const peak = 68;
        const gap = 10;
        const distance = 170;
        const mass = 0.1;
        const stiffness = 150;
        const damping = 12;
        const hopHeightRatio = 0.36;
        const hopDuration = 0.36;

        const states = dockItems.map((node) => ({
            node,
            tile: node.querySelector('.akai-dock-tile'),
            size: base,
            velocity: 0,
            lift: 0,
            rise: 0,
            launch: 0,
            gravity: 0,
            hopping: false
        }));

        const pointer = { x: 0, inside: false };
        let focusedIndex = -1;
        let rafId = 0;
        let lastTime = 0;

        const tick = (now) => {
            rafId = 0;
            const dt = Math.min(1 / 30, Math.max(0.001, (now - lastTime) / 1000));
            lastTime = now;

            const rect = dockRoot.getBoundingClientRect();
            const center = rect.left + rect.width / 2;
            const spans = dockChildren.map((el) => (el.classList.contains('akai-dock-separator') ? 1 : base));
            const totalSpan = spans.reduce((sum, s) => sum + s, 0) + gap * Math.max(0, spans.length - 1);
            let cursor = -totalSpan / 2;
            const itemOffsets = [];

            dockChildren.forEach((el, i) => {
                const mid = cursor + spans[i] / 2;
                cursor += spans[i] + gap;
                if (el.classList.contains('akai-dock-item')) {
                    itemOffsets.push(mid);
                }
            });

            let focus = null;
            if (pointer.inside) {
                focus = pointer.x - center;
            } else if (focusedIndex >= 0 && itemOffsets[focusedIndex] !== undefined) {
                focus = itemOffsets[focusedIndex];
            }

            const steps = Math.max(1, Math.ceil(dt * 240));
            const h = dt / steps;
            const k = stiffness / mass;
            const c = damping / mass;
            let moving = false;

            states.forEach((state, idx) => {
                const reach = focus === null ? 1 : Math.abs(focus - itemOffsets[idx]) / distance;
                const target = base + (peak - base) * (reach < 1 ? Math.pow(Math.cos((reach * Math.PI) / 2), 2) : 0);

                if (reduceMotion) {
                    state.size = target;
                    state.velocity = 0;
                } else {
                    for (let i = 0; i < steps; i++) {
                        state.velocity = (state.velocity + h * k * (target - state.size)) / (1 + h * c + h * h * k);
                        state.size += state.velocity * h;
                        if (!state.hopping) continue;
                        state.rise -= state.gravity * h;
                        state.lift += state.rise * h;
                        if (state.lift > 0) continue;
                        state.lift = 0;
                        state.rise *= -0.36;
                        if (state.rise < state.launch * 0.2) {
                            state.rise = 0;
                            state.hopping = false;
                            state.node.removeAttribute('data-hop');
                        }
                    }
                }

                if (Math.abs(state.velocity) < 0.01 && Math.abs(target - state.size) < 0.01) {
                    state.size = target;
                    state.velocity = 0;
                } else {
                    moving = true;
                }

                if (state.hopping) moving = true;

                const size = Math.max(1, state.size);
                state.node.style.width = `${size}px`;
                state.node.style.height = `${size}px`;
                if (state.tile) {
                    state.tile.style.transform = `translate(0, ${-state.lift}px) scale(${size / base})`;
                }
            });

            if (moving) rafId = requestAnimationFrame(tick);
        };

        const wake = () => {
            if (rafId) return;
            lastTime = performance.now();
            rafId = requestAnimationFrame(tick);
        };

        const hopItem = (index) => {
            if (reduceMotion) return;
            const state = states[index];
            if (!state || state.hopping) return;
            const height = state.size * hopHeightRatio;
            state.gravity = (8 * height) / (hopDuration * hopDuration);
            state.launch = (state.gravity * hopDuration) / 2;
            state.rise = state.launch;
            state.hopping = true;
            state.node.setAttribute('data-hop', '');
            wake();
        };

        dockRoot.addEventListener('pointermove', (e) => {
            pointer.x = e.clientX;
            pointer.inside = true;
            wake();
        });

        dockRoot.addEventListener('pointerdown', (e) => {
            pointer.x = e.clientX;
            pointer.inside = true;
            wake();
        });

        dockRoot.addEventListener('pointerleave', () => {
            pointer.inside = false;
            wake();
        });

        dockItems.forEach((btn, idx) => {
            btn.addEventListener('click', () => {
                hopItem(idx);
                const tab = btn.getAttribute('data-admin-tab');
                activateAdminTab(tab);
                history.replaceState(null, '', '#' + tab);
            });

            btn.addEventListener('focus', () => {
                if (btn.matches(':focus-visible')) {
                    focusedIndex = idx;
                    wake();
                }
            });

            btn.addEventListener('blur', () => {
                focusedIndex = -1;
                wake();
            });
        });
    }
</script>