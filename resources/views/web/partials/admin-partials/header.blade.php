@php
    $currentUser = auth()->user();
    $displayUsername = $currentUser->username ?? $currentUser->name ?? 'Admin';
    $displayName = $currentUser->name ?? 'Pengelola Akai';
    $displayEmail = $currentUser->email ?? 'admin@akairamen.id';
    $displayPhone = $currentUser->no_telp ?? '-';
    $displayAddress = $currentUser->alamat ?? '-';
    $avatarInitial = strtoupper(mb_substr($displayUsername, 0, 1));
@endphp

<header class="sticky top-0 z-50 bg-[#0c0b0a]/95 border-b border-stone-800/90 backdrop-blur-sm shadow-[0_6px_18px_-6px_rgba(0,0,0,0.45)]">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between">
        <a href="{{ url('/admin') }}" class="flex items-center gap-4">
<img src="{{ asset('images/logo-ramen.png') }}" alt="Logo Akai Ramen" class="w-10 h-10 rounded-full object-cover shrink-0">
            <div>
                <div class="font-sora font-black tracking-[0.18em] text-[#f2eae1] text-base uppercase">
                    Akai Ramen
                </div>
                <div class="text-[10px] tracking-[0.3em] uppercase text-stone-500 font-space">
                    Admin Control Panel
                </div>
            </div>
        </a>

        <button type="button" id="openAdminBentoMenu" aria-label="Buka Menu Akun Admin" class="group p-2 focus:outline-none cursor-pointer">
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
    #adminSideOverlay {
        opacity: 0;
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }

    #adminSideOverlay.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    #adminSidePanel {
        transform: translateX(100%);
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #adminSideOverlay.is-open #adminSidePanel {
        transform: translateX(0);
    }

    .spotlight-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border-radius: 1.25rem;
        background-color: #12100e;
        box-shadow: 0 24px 48px -24px rgba(0, 0, 0, 0.75);
    }

    .spotlight-card__light,
    .spotlight-card__border,
    .spotlight-card__edge {
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
    }

    .spotlight-card__light {
        z-index: -1;
        opacity: 0;
    }

    .spotlight-card__border,
    .spotlight-card__edge {
        z-index: 1;
        padding: 1px;
        -webkit-mask:
            linear-gradient(#000 0 0) content-box,
            linear-gradient(#000 0 0);
        -webkit-mask-composite: xor;
        mask:
            linear-gradient(#000 0 0) content-box exclude,
            linear-gradient(#000 0 0);
    }

    .spotlight-card__border {
        background: rgba(242, 234, 225, 0.1);
    }

    .spotlight-card__edge {
        opacity: 0;
    }
</style>

<div id="adminSideOverlay" aria-hidden="true" class="fixed inset-0 z-[100] hidden bg-[#090807]/65 backdrop-blur-[2px] overflow-hidden flex justify-end">
    <aside id="adminSidePanel" class="w-full max-w-sm h-full bg-[#0c0b0a]/95 border-l border-stone-800/90 backdrop-blur-xl p-6 flex flex-col justify-between overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-stone-800/80 shrink-0">
            <div class="flex items-center gap-2.5">
                <span class="font-jp text-base text-[#c81d25] font-extrabold tracking-[0.18em]">管理者</span>
                <span class="text-[11px] font-space uppercase tracking-[0.22em] text-stone-400">Akun Admin</span>
            </div>

            <button type="button" id="closeAdminBentoMenu" aria-label="Tutup Menu" class="p-1.5 text-stone-400 hover:text-[#c81d25] transition focus:outline-none cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="flex-1 flex flex-col justify-center gap-3.5 py-4 min-h-0">
            <div class="spotlight-card js-spotlight p-5" data-spotlight-color="#c81d25" data-intensity="0.18" data-border-glow="0.7" data-size="220">
                <span class="spotlight-card__light" aria-hidden="true"></span>

                <div class="flex items-center gap-3.5 pb-4 border-b border-stone-800/80">
                    <div class="w-12 h-12 rounded-xl border border-[#c81d25]/70 bg-[#0c0b0a] flex items-center justify-center font-dela text-lg text-[#c81d25] shrink-0">
                        {{ $avatarInitial }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-space text-[10px] uppercase tracking-[0.2em] text-[#c81d25] font-semibold">Login Aktif</p>
                        <h3 class="font-sora text-base font-bold text-[#f2eae1] truncate">{{ $displayName }}</h3>
                        <p class="font-space text-[11px] text-stone-400 truncate">{{ '@' . $displayUsername }}</p>
                    </div>
                </div>

                <dl class="pt-4 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="font-space text-[10px] uppercase tracking-[0.14em] text-stone-500">Email</dt>
                        <dd class="text-stone-200 truncate text-right">{{ $displayEmail }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="font-space text-[10px] uppercase tracking-[0.14em] text-stone-500">No. Telp</dt>
                        <dd class="text-stone-300 text-right">{{ $displayPhone }}</dd>
                    </div>
                    <div>
                        <dt class="font-space text-[10px] uppercase tracking-[0.14em] text-stone-500 mb-0.5">Alamat</dt>
                        <dd class="text-stone-400 leading-snug line-clamp-2">{{ $displayAddress }}</dd>
                    </div>
                </dl>

                <span class="spotlight-card__border" aria-hidden="true"></span>
                <span class="spotlight-card__edge" aria-hidden="true"></span>
            </div>

            <a href="{{ url('/') }}" class="spotlight-card js-spotlight admin-bento-link p-4 flex items-center justify-between gap-3 group" data-spotlight-color="#f2eae1" data-intensity="0.1" data-border-glow="0.55" data-size="180">
                <span class="spotlight-card__light" aria-hidden="true"></span>

                <div class="flex items-center gap-3.5 min-w-0">
                    <span class="font-jp text-xl font-extrabold text-[#c81d25] shrink-0">家</span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#f2eae1] truncate">Halaman User</p>
                        <p class="text-[11px] text-stone-400 truncate">Lihat tampilan depan kedai</p>
                    </div>
                </div>
                <span class="text-xs font-space uppercase tracking-wider text-stone-400 group-hover:text-[#c81d25] transition-colors shrink-0">&rarr;</span>

                <span class="spotlight-card__border" aria-hidden="true"></span>
                <span class="spotlight-card__edge" aria-hidden="true"></span>
            </a>

            <div class="spotlight-card js-spotlight p-4" data-spotlight-color="#c81d25" data-intensity="0.2" data-border-glow="0.75" data-size="200">
                <span class="spotlight-card__light" aria-hidden="true"></span>

                <button
                    type="button"
                    id="openLogoutConfirmBtn"
                    class="w-full py-3 rounded-xl bg-[#c81d25] hover:bg-[#a8161d] text-white font-space text-xs font-bold uppercase tracking-[0.18em] transition-colors cursor-pointer flex items-center justify-center gap-2"
                >
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    <span>Logout</span>
                </button>

                <span class="spotlight-card__border" aria-hidden="true"></span>
                <span class="spotlight-card__edge" aria-hidden="true"></span>
            </div>
        </div>

        <div class="pt-4 border-t border-stone-800/80 flex items-center justify-between text-[10px] text-stone-500 font-space uppercase tracking-[0.18em] shrink-0">
            <span>AKAI RAMEN</span>
            <span>SF | Engine</span>
        </div>
    </aside>
</div>
<div id="logoutConfirmModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-[2px]">
    <div class="relative w-full max-w-sm rounded-2xl border border-[#f2eae1]/15 bg-[#141110]/95 backdrop-blur-md p-6 sm:p-7 shadow-2xl text-[#f2eae1]">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl border border-[#c81d25]/40 bg-[#c81d25]/15 flex items-center justify-center text-[#ff6b6b] shrink-0">
                <i class="fa-solid fa-right-from-bracket text-base"></i>
            </div>
            <div class="font-jp text-2xl sm:text-3xl font-extrabold text-[#c81d25] leading-none">ログアウト</div>
        </div>

        <h3 class="font-dela text-xl sm:text-2xl uppercase text-[#f2eae1]">Akhiri Sesi Admin?</h3>
        <p class="text-xs sm:text-sm text-stone-400 mt-2 leading-relaxed">
            Pastikan seluruh data menu, akun user, dan perubahan yang telah Anda ubah sudah sesuai serta tersimpan sebelum keluar dari panel.
        </p>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button
                type="button"
                id="cancelLogoutBtn"
                class="rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a] hover:border-[#f2eae1]/35 px-4 py-2.5 font-space text-[11px] font-semibold tracking-[0.14em] uppercase text-stone-300 transition-colors cursor-pointer"
            >
                Batal
            </button>

            <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}" class="m-0">
                @csrf
                <button
                    type="submit"
                    class="rounded-xl bg-[#c81d25] hover:bg-[#a8161d] px-5 py-2.5 font-space text-[11px] font-bold tracking-[0.14em] uppercase text-white transition-colors cursor-pointer"
                >
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>
<script>
    (function () {
        const openBtn = document.getElementById('openAdminBentoMenu');
        const closeBtn = document.getElementById('closeAdminBentoMenu');
        const overlay = document.getElementById('adminSideOverlay');
        let closeTimer = null;

        if (openBtn && closeBtn && overlay) {
            const openMenu = () => {
                if (closeTimer) {
                    clearTimeout(closeTimer);
                    closeTimer = null;
                }
                overlay.classList.remove('hidden');
                overlay.setAttribute('aria-hidden', 'false');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        overlay.classList.add('is-open');
                    });
                });
            };

            const closeMenu = () => {
                if (!overlay.classList.contains('is-open') && overlay.classList.contains('hidden')) {
                    return;
                }
                overlay.classList.remove('is-open');
                overlay.setAttribute('aria-hidden', 'true');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';

                closeTimer = setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 380);
            };

            openBtn.addEventListener('click', openMenu);
            closeBtn.addEventListener('click', closeMenu);

            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    closeMenu();
                }
            });

            document.querySelectorAll('.admin-bento-link').forEach((link) => {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                    closeMenu();
                }
            });
        }

        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const spotlightCards = document.querySelectorAll('.js-spotlight');

        const buildFalloff = (color, softness) => {
            const soft = Math.min(1, Math.max(0, softness));
            const core = Math.pow(1 - soft, 1.5) * 0.85;
            const stops = [`color-mix(in srgb, ${color} 100%, transparent) 0%`];
            for (let i = 0; i <= 14; i++) {
                const t = core + ((1 - core) * i) / 14;
                const g = (t - core) / (1 - core);
                const smooth = 1 - g * g * (3 - 2 * g);
                const glow = Math.exp(-4.6 * g * g) * (1 - Math.pow(g, 6));
                const alpha = smooth + (glow - smooth) * soft;
                stops.push(`color-mix(in srgb, ${color} ${(alpha * 100).toFixed(2)}%, transparent) ${(t * 100).toFixed(2)}%`);
            }
            return stops.join(', ');
        };

        spotlightCards.forEach((root) => {
            const light = root.querySelector('.spotlight-card__light');
            const edge = root.querySelector('.spotlight-card__edge');
            if (!light || !edge) return;

            const color = root.getAttribute('data-spotlight-color') || '#ffffff';
            const intensity = parseFloat(root.getAttribute('data-intensity') || '0.15');
            const borderGlow = parseFloat(root.getAttribute('data-border-glow') || '0.6');
            const baseSize = parseFloat(root.getAttribute('data-size') || '220');
            const proximity = 80;
            const smoothing = 0.3;

            const fillStops = buildFalloff(color, 0.7);
            const edgeStops = buildFalloff(color, 1);

            const state = { x: 0, y: 0, presence: 0, flare: 0, pressed: false };
            const pointer = { x: 0, y: 0, active: false };
            let rafId = 0;
            let lastTime = 0;

            const paint = () => {
                const size = baseSize * (1 + 0.2 * state.flare);
                const boost = 1 + 0.7 * state.flare;
                light.style.background = `radial-gradient(circle ${size.toFixed(1)}px at ${state.x.toFixed(1)}px ${state.y.toFixed(1)}px, ${fillStops})`;
                edge.style.background = `radial-gradient(circle ${(size * 0.6).toFixed(1)}px at ${state.x.toFixed(1)}px ${state.y.toFixed(1)}px, ${edgeStops})`;
                light.style.opacity = String(Math.min(1, state.presence * intensity * boost));
                edge.style.opacity = String(Math.min(1, state.presence * borderGlow * boost));
            };

            const tick = (now) => {
                rafId = 0;
                const dt = Math.min(0.05, Math.max(0.001, (now - lastTime) / 1000));
                lastTime = now;

                const rect = root.getBoundingClientRect();
                let tx = state.x;
                let ty = state.y;
                let target = 0;

                if (pointer.active && rect.width > 0 && rect.height > 0) {
                    tx = pointer.x - rect.left;
                    ty = pointer.y - rect.top;
                    const gap = Math.hypot(Math.max(0, -tx, tx - rect.width), Math.max(0, -ty, ty - rect.height));
                    if (gap === 0) target = 1;
                    else if (proximity > 0) target = Math.pow(Math.max(0, 1 - gap / proximity), 2);
                }

                if (state.presence < 0.02 && target > 0) {
                    state.x = tx;
                    state.y = ty;
                }

                const follow = reduceMotion ? 1 : 1 - Math.exp(-dt / (0.015 + smoothing * 0.22));
                state.x += (tx - state.x) * follow;
                state.y += (ty - state.y) * follow;

                const fade = reduceMotion ? 1 : 1 - Math.exp(-dt / (target > state.presence ? 0.1 : 0.32));
                state.presence += (target - state.presence) * fade;
                if (Math.abs(target - state.presence) < 0.002) state.presence = target;

                const press = state.pressed && !reduceMotion ? 1 : 0;
                state.flare += (press - state.flare) * (1 - Math.exp(-dt / (press ? 0.05 : 0.28)));
                if (Math.abs(press - state.flare) < 0.002) state.flare = press;

                paint();

                const moving = Math.abs(tx - state.x) > 0.1 || Math.abs(ty - state.y) > 0.1;
                const settled = !moving && state.presence === target && state.flare === press;
                if (!settled) rafId = requestAnimationFrame(tick);
            };

            const wake = () => {
                if (rafId) return;
                lastTime = performance.now();
                rafId = requestAnimationFrame(tick);
            };

            window.addEventListener('pointermove', (e) => {
                pointer.x = e.clientX;
                pointer.y = e.clientY;
                pointer.active = true;
                if (state.presence > 0 || proximity > 0 || root.contains(e.target)) wake();
            });

            document.addEventListener('pointerout', (e) => {
                if (e.relatedTarget) return;
                pointer.active = false;
                wake();
            });

            root.addEventListener('pointerdown', (e) => {
                pointer.x = e.clientX;
                pointer.y = e.clientY;
                pointer.active = true;
                state.pressed = true;
                wake();
            });

            window.addEventListener('pointerup', () => {
                if (!state.pressed) return;
                state.pressed = false;
                wake();
            });

            window.addEventListener('pointercancel', () => {
                if (!state.pressed) return;
                state.pressed = false;
                wake();
            });
        });
        const openLogoutBtn = document.getElementById('openLogoutConfirmBtn');
        const cancelLogoutBtn = document.getElementById('cancelLogoutBtn');
        const logoutModal = document.getElementById('logoutConfirmModal');

        if (openLogoutBtn && cancelLogoutBtn && logoutModal) {
            const openLogoutModal = () => {
                logoutModal.classList.remove('hidden');
                logoutModal.classList.add('flex');
            };

            const closeLogoutModal = () => {
                logoutModal.classList.add('hidden');
                logoutModal.classList.remove('flex');
            };

            openLogoutBtn.addEventListener('click', openLogoutModal);
            cancelLogoutBtn.addEventListener('click', closeLogoutModal);

            logoutModal.addEventListener('click', (e) => {
                if (e.target === logoutModal) closeLogoutModal();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !logoutModal.classList.contains('hidden')) {
                    closeLogoutModal();
                }
            });
        }
    })();
</script>