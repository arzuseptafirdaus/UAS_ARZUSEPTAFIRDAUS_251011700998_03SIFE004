<style>
    #orderPopup {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #orderPopup.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    #orderPopup .order-popup-card {
        background: linear-gradient(145deg, rgba(24, 20, 18, 0.78), rgba(12, 11, 10, 0.72));
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(242, 234, 225, 0.14);
        box-shadow: 0 32px 80px -20px rgba(0, 0, 0, 0.9), inset 0 1px 0 0 rgba(242, 234, 225, 0.08);
        opacity: 0;
        transform: scale(0.95) translateY(14px);
        transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1), transform 0.36s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #orderPopup.is-open .order-popup-card {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
</style>

<div id="orderPopup" aria-hidden="true" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-md p-4 sm:p-6">
    <div class="order-popup-card relative max-w-3xl w-full rounded-2xl overflow-hidden">
        <button type="button" id="closeOrderPopup" aria-label="Tutup" class="absolute top-4 right-4 z-30 w-9 h-9 rounded-xl bg-[#0c0b0a]/75 backdrop-blur-md border border-[#f2eae1]/15 text-stone-300 hover:border-[#c81d25] hover:text-[#c81d25] transition flex items-center justify-center text-base">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div id="orderDetailView" class="grid md:grid-cols-12 items-stretch">
            <div class="md:col-span-5 relative min-h-[240px] md:min-h-[420px] bg-[#12100e] overflow-hidden">
                <div id="orderImageWrap" class="absolute inset-0"></div>
                <div class="hidden md:block absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-[#141110]/80 to-transparent pointer-events-none"></div>
                <div class="md:hidden absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#141110]/85 to-transparent pointer-events-none"></div>
            </div>

            <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-[11px] font-space uppercase tracking-[0.2em]">
                        <span id="orderKategori" class="font-bold text-stone-400"></span>
                        <span class="w-1 h-1 rounded-full bg-stone-700"></span>
                        <span id="orderLevel" class="font-bold text-[#c81d25]"></span>
                    </div>

                    <h3 id="orderTitle" class="text-2xl sm:text-3xl font-black uppercase tracking-[0.03em] text-[#f2eae1] leading-tight pr-8"></h3>

                    <p id="orderDeskripsi" class="text-sm text-stone-300 font-fredoka leading-relaxed"></p>
                </div>

                <div class="space-y-5 pt-5 border-t border-[#f2eae1]/10">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-[10px] font-space uppercase tracking-[0.2em] text-stone-500">Jumlah Pesanan</div>
                            <div class="mt-2 inline-flex items-center rounded-xl border border-[#f2eae1]/12 bg-[#0c0b0a]/60 p-1">
                                <button type="button" id="qtyMinus" aria-label="Kurangi jumlah" class="w-8 h-8 rounded-lg text-stone-300 hover:bg-[#1a1614] hover:text-[#f2eae1] transition flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <span id="qtyValue" class="w-10 text-center text-sm font-space font-bold text-[#f2eae1]">1</span>
                                <button type="button" id="qtyPlus" aria-label="Tambah jumlah" class="w-8 h-8 rounded-lg text-stone-300 hover:bg-[#1a1614] hover:text-[#f2eae1] transition flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="text-right">
                            <div class="text-[10px] font-space uppercase tracking-[0.2em] text-stone-500">Total Harga</div>
                            <div id="orderTotalHarga" class="text-2xl font-space font-black text-[#c81d25] mt-1"></div>
                        </div>
                    </div>

                    <button type="button" id="btnPesanSekarang" class="w-full py-3.5 px-6 rounded-xl bg-[#c81d25] hover:bg-[#a6161d] text-[#f2eae1] text-xs font-space uppercase tracking-[0.22em] font-bold transition flex items-center justify-center gap-3 shadow-lg shadow-[#c81d25]/25">
                        <span>Pesan Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="orderSuccessView" class="hidden p-8 sm:p-12 text-center space-y-6">
            <div class="mx-auto w-16 h-16 rounded-2xl border border-[#c81d25]/50 bg-[#c81d25]/15 flex items-center justify-center text-[#c81d25] text-2xl">
                <i class="fa-solid fa-check"></i>
            </div>

            <div class="space-y-2 max-w-md mx-auto">
                <div class="text-xs font-space uppercase tracking-[0.25em] text-[#c81d25] font-bold">
                    注文完了 • Pesanan Diterima
                </div>
                <h3 class="text-2xl sm:text-3xl font-black uppercase tracking-[0.03em] text-[#f2eae1]">
                    Pesanan Berhasil
                </h3>
                <p id="orderSuccessText" class="text-sm sm:text-base text-stone-300 font-fredoka leading-relaxed"></p>
            </div>

            <button type="button" id="btnDoneOrder" class="px-8 py-3 rounded-xl border border-[#f2eae1]/15 bg-[#0c0b0a]/70 hover:border-[#c81d25]/60 text-xs font-space uppercase tracking-[0.2em] font-bold text-[#f2eae1] transition">
                Kembali ke Katalog
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const popup = document.getElementById('orderPopup');
        if (!popup) return;

        const detailView = document.getElementById('orderDetailView');
        const successView = document.getElementById('orderSuccessView');
        const imageWrap = document.getElementById('orderImageWrap');
        const titleEl = document.getElementById('orderTitle');
        const kategoriEl = document.getElementById('orderKategori');
        const levelEl = document.getElementById('orderLevel');
        const deskripsiEl = document.getElementById('orderDeskripsi');
        const qtyValueEl = document.getElementById('qtyValue');
        const totalHargaEl = document.getElementById('orderTotalHarga');
        const successTextEl = document.getElementById('orderSuccessText');

        const qtyMinus = document.getElementById('qtyMinus');
        const qtyPlus = document.getElementById('qtyPlus');
        const btnPesan = document.getElementById('btnPesanSekarang');
        const btnClose = document.getElementById('closeOrderPopup');
        const btnDone = document.getElementById('btnDoneOrder');

        let unitPrice = 0;
        let qty = 1;
        let currentTitle = '';
        let closeTimer = null;

        const formatRupiah = amount => 'Rp ' + amount.toLocaleString('id-ID');

        const updateTotal = () => {
            qtyValueEl.textContent = qty;
            totalHargaEl.textContent = formatRupiah(unitPrice * qty);
        };

        const openPopup = item => {
            if (closeTimer) {
                clearTimeout(closeTimer);
                closeTimer = null;
            }

            currentTitle = item.dataset.title || '';
            const rawHarga = item.dataset.harga || '0';
            unitPrice = parseInt(rawHarga.replace(/[^0-9]/g, ''), 10) || 0;
            qty = 1;

            titleEl.textContent = currentTitle;
            kategoriEl.textContent = item.dataset.kategori || '';
            levelEl.textContent = 'Level ' + (item.dataset.level || '1');
            deskripsiEl.textContent = item.dataset.deskripsi || '';

            if (item.dataset.gambar) {
                imageWrap.innerHTML = `<img src="${item.dataset.gambar}" alt="${currentTitle}" class="w-full h-full object-cover">`;
            } else {
                imageWrap.innerHTML = `<div class="w-full h-full bg-gradient-to-br from-[#1a1513] via-[#120f0e] to-[#0c0b0a] flex flex-col items-center justify-center"><span class="font-jp text-7xl font-extrabold text-[#f2eae1]/10">麺</span><span class="text-[10px] font-space uppercase tracking-[0.25em] text-stone-500 mt-2">${item.dataset.kategori || ''}</span></div>`;
            }

            detailView.classList.remove('hidden');
            successView.classList.add('hidden');
            updateTotal();

            popup.classList.remove('hidden');
            popup.classList.add('flex');
            popup.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    popup.classList.add('is-open');
                });
            });
        };

        const closePopup = () => {
            if (!popup.classList.contains('is-open') && popup.classList.contains('hidden')) return;
            popup.classList.remove('is-open');
            popup.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            closeTimer = setTimeout(() => {
                popup.classList.add('hidden');
                popup.classList.remove('flex');
            }, 340);
        };

        document.querySelectorAll('#fullMenuGrid .full-menu-item').forEach(item => {
            item.addEventListener('click', () => openPopup(item));
        });

        qtyMinus?.addEventListener('click', () => {
            if (qty > 1) {
                qty--;
                updateTotal();
            }
        });

        qtyPlus?.addEventListener('click', () => {
            if (qty < 99) {
                qty++;
                updateTotal();
            }
        });

        btnPesan?.addEventListener('click', () => {
            successTextEl.textContent = `Pesanan ${currentTitle} (${qty}x) berhasil dibuat dan sedang dalam perjalanan (On The Way).`;
            detailView.classList.add('hidden');
            successView.classList.remove('hidden');
        });

        btnClose?.addEventListener('click', closePopup);
        btnDone?.addEventListener('click', closePopup);

        popup.addEventListener('click', e => {
            if (e.target === popup) closePopup();
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && popup.classList.contains('is-open')) closePopup();
        });
    });
</script>
@endpush