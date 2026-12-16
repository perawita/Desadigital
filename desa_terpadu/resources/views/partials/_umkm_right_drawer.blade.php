{{-- =====================================================================
     RIGHT SLIDE-OVER POPUP DETAIL UMKM (Bisa Di-adjust Ukurannya)
     ===================================================================== --}}
<div id="umkm-right-drawer-backdrop"
     aria-hidden="true"
     class="fixed inset-0 z-[70] hidden bg-[#052E16]/55 backdrop-blur-[2px] transition-opacity duration-200">
    <aside id="umkm-right-drawer"
           role="dialog"
           aria-modal="true"
           aria-labelledby="umkm-drawer-title"
           style="width: min(560px, 95vw);"
           class="fixed inset-y-0 right-0 z-[75] flex flex-col bg-[#F6FBF7] shadow-[-16px_0_48px_-10px_rgba(0,0,0,0.35)] border-l border-[#008035]/20 translate-x-full transition-transform duration-300 ease-out max-w-[96vw] min-w-[300px]">

        {{-- Drawer Header + Size Adjust Controls --}}
        <div class="bg-[#008035] text-white px-5 py-4 border-b border-[#FEC700]/25 shrink-0">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span id="umkm-drawer-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FEC700] text-[#052E16] text-[10px] font-extrabold uppercase tracking-wider">UMKM</span>
                        <span id="umkm-drawer-kategori" class="text-[11px] font-semibold text-white/85"></span>
                    </div>
                    <h2 id="umkm-drawer-title" class="pd-display text-lg sm:text-xl font-extrabold text-white leading-snug truncate">
                        Detail UMKM
                    </h2>
                </div>

                <button type="button" id="umkm-drawer-close" aria-label="Tutup detail UMKM"
                        class="w-9 h-9 rounded-xl bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center font-extrabold text-lg transition cursor-pointer shrink-0">
                    &times;
                </button>
            </div>

            {{-- Adjust Ukuran Panel (Preset + Info Width) --}}
            <div class="mt-3 pt-2.5 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                <div class="flex items-center gap-1.5">
                    <span class="text-white/75 font-semibold mr-1">Ukuran:</span>
                    <button type="button" data-drawer-size="420" class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold transition cursor-pointer">Kecil</button>
                    <button type="button" data-drawer-size="560" class="px-2.5 py-1 rounded-lg bg-[#FEC700] text-[#052E16] font-extrabold transition cursor-pointer">Sedang</button>
                    <button type="button" data-drawer-size="780" class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold transition cursor-pointer">Lebar</button>
                    <button type="button" data-drawer-size="full" class="hidden sm:inline-flex px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold transition cursor-pointer">Penuh</button>
                </div>
                <span id="umkm-drawer-width-indicator" class="font-mono text-white/75 hidden sm:inline">560px · Geser tepi kiri</span>
            </div>
        </div>

        {{-- Scrollable Body --}}
        <div class="flex-1 overflow-y-auto p-5 space-y-5">
            <div class="space-y-2.5">
                <div class="relative rounded-2xl overflow-hidden bg-[#006B2C] aspect-[16/10] shadow-xs border border-[#008035]/10">
                    <img id="umkm-drawer-cover" src="" alt="" class="w-full h-full object-cover">
                </div>
                <div id="umkm-drawer-thumbs" class="flex items-center gap-2 overflow-x-auto pb-1"></div>
            </div>

            <div class="rounded-2xl bg-white border border-[#008035]/12 p-4 space-y-2.5 text-sm shadow-2xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs text-slate-500">Pemilik Usaha</span>
                    <strong id="umkm-drawer-pemilik" class="font-bold text-[#008035] text-right"></strong>
                </div>
                <div class="flex items-start justify-between gap-4 pt-2 border-t border-slate-100">
                    <span class="text-xs text-slate-500 shrink-0">Lokasi</span>
                    <span id="umkm-drawer-lokasi" class="text-xs sm:text-sm font-medium text-slate-700 text-right"></span>
                </div>
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                    <span class="text-xs text-slate-500">Kontak</span>
                    <span id="umkm-drawer-kontak" class="font-mono text-xs sm:text-sm font-bold text-[#008035]"></span>
                </div>
            </div>

            <div id="umkm-drawer-desc-wrap" class="rounded-2xl bg-white border border-[#008035]/12 p-4 shadow-2xs">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#006B2C] mb-1.5">Tentang UMKM</h3>
                <p id="umkm-drawer-desc" class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line"></p>
            </div>

            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#006B2C]">Daftar Produk</h3>
                    <span id="umkm-drawer-prod-count" class="px-2.5 py-0.5 rounded-full bg-[#008035]/10 text-[#008035] text-[11px] font-mono font-bold">0 item</span>
                </div>
                <div id="umkm-drawer-products" class="space-y-2.5"></div>
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="bg-white border-t border-[#008035]/12 px-5 py-3.5 flex flex-wrap items-center gap-2.5 shrink-0">
            <a id="umkm-drawer-wa" href="#" target="_blank" rel="noopener"
               class="hidden flex-1 min-w-[140px] h-11 px-4 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs sm:text-sm font-extrabold items-center justify-center gap-1.5 transition shadow-xs">
                <span>Chat WhatsApp</span>
            </a>
            <a id="umkm-drawer-tel" href="#"
               class="hidden h-11 px-4 rounded-xl bg-[#F6FBF7] hover:bg-[#E3EFE6] border border-[#008035]/20 text-[#008035] text-xs font-bold items-center justify-center transition">
                Telepon
            </a>
            <a id="umkm-drawer-full-link" href="#"
               class="h-11 px-4 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold inline-flex items-center justify-center gap-1 transition ml-auto">
                <span>Halaman Penuh</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        {{-- Drag Resize Handle along Left Edge --}}
        <div id="umkm-drawer-resizer"
             role="separator"
             aria-orientation="vertical"
             aria-label="Geser untuk mengatur lebar popup"
             title="Geser kiri / kanan untuk ubah ukuran"
             class="hidden sm:flex absolute inset-y-0 left-0 w-3 -translate-x-1/2 cursor-ew-resize items-center justify-center group z-20 select-none touch-none">
            <div class="w-1.5 h-16 rounded-full bg-[#008035]/30 group-hover:bg-[#FEC700] group-active:bg-[#FEC700] border border-white/60 shadow transition-colors"></div>
        </div>
    </aside>
</div>

<script>
    (function () {
        const backdrop = document.getElementById('umkm-right-drawer-backdrop');
        const drawer = document.getElementById('umkm-right-drawer');
        if (!backdrop || !drawer || drawer.dataset.bound === '1') return;
        drawer.dataset.bound = '1';

        const closeBtn = document.getElementById('umkm-drawer-close');
        const resizer = document.getElementById('umkm-drawer-resizer');
        const widthLabel = document.getElementById('umkm-drawer-width-indicator');
        const sizeBtns = Array.from(document.querySelectorAll('[data-drawer-size]'));

        const elBadge = document.getElementById('umkm-drawer-badge');
        const elKat = document.getElementById('umkm-drawer-kategori');
        const elTitle = document.getElementById('umkm-drawer-title');
        const elCover = document.getElementById('umkm-drawer-cover');
        const elThumbs = document.getElementById('umkm-drawer-thumbs');
        const elPemilik = document.getElementById('umkm-drawer-pemilik');
        const elLokasi = document.getElementById('umkm-drawer-lokasi');
        const elKontak = document.getElementById('umkm-drawer-kontak');
        const elDescWrap = document.getElementById('umkm-drawer-desc-wrap');
        const elDesc = document.getElementById('umkm-drawer-desc');
        const elProdCnt = document.getElementById('umkm-drawer-prod-count');
        const elProds = document.getElementById('umkm-drawer-products');
        const elWa = document.getElementById('umkm-drawer-wa');
        const elTel = document.getElementById('umkm-drawer-tel');
        const elFullLink = document.getElementById('umkm-drawer-full-link');

        const STORAGE_KEY = 'umkm_right_drawer_width';
        const MIN_WIDTH = 340;

        function maxAllowedWidth() {
            return Math.max(MIN_WIDTH, Math.round(window.innerWidth * 0.94));
        }

        function updateSizeButtons(activeKey, currentPx) {
            sizeBtns.forEach((btn) => {
                const key = btn.dataset.drawerSize;
                const on = activeKey ? key === activeKey : (key !== 'full' && Math.abs(parseInt(key, 10) - currentPx) < 35);
                btn.classList.toggle('bg-[#FEC700]', on);
                btn.classList.toggle('text-[#052E16]', on);
                btn.classList.toggle('font-extrabold', on);
                btn.classList.toggle('bg-white/10', !on);
                btn.classList.toggle('text-white', !on);
                btn.classList.toggle('font-bold', !on);
            });
        }

        function applyDrawerWidth(val, activePreset = null, persist = true) {
            const maxW = maxAllowedWidth();
            let px;
            if (val === 'full') {
                px = maxW;
                activePreset = 'full';
            } else {
                px = Math.max(MIN_WIDTH, Math.min(maxW, parseInt(val, 10) || 560));
            }
            drawer.style.width = px + 'px';
            if (widthLabel) {
                widthLabel.textContent = px + 'px · Geser tepi kiri';
            }
            updateSizeButtons(activePreset, px);
            if (persist) {
                try { localStorage.setItem(STORAGE_KEY, activePreset === 'full' ? 'full' : String(px)); } catch (_) {}
            }
        }

        try {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) applyDrawerWidth(saved, saved === 'full' ? 'full' : null, false);
        } catch (_) {}

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[ch]);
        }

        function openRightDrawer(data) {
            if (!data) return;

            if (elBadge) elBadge.textContent = data.label || 'UMKM';
            if (elKat) elKat.textContent = data.kategori || '';
            if (elTitle) elTitle.textContent = data.nama || 'Detail UMKM';
            if (elPemilik) elPemilik.textContent = data.pemilik || '-';
            if (elLokasi) elLokasi.textContent = data.lokasi || '-';
            if (elKontak) elKontak.textContent = data.kontak || 'Tidak tersedia';
            if (elFullLink) elFullLink.href = data.url || '#';

            if (elDescWrap && elDesc) {
                if (data.deskripsi) {
                    elDescWrap.classList.remove('hidden');
                    elDesc.textContent = data.deskripsi;
                } else {
                    elDescWrap.classList.add('hidden');
                }
            }

            const galeri = Array.isArray(data.galeri_items) && data.galeri_items.length
                ? data.galeri_items
                : (data.gambar ? [{ src: data.gambar, title: data.nama }] : []);
            if (elCover) {
                elCover.src = (galeri[0] && galeri[0].src) ? galeri[0].src : '';
                elCover.alt = data.nama || '';
                elCover.parentElement.classList.toggle('hidden', !galeri.length);
            }
            if (elThumbs) {
                elThumbs.innerHTML = '';
                if (galeri.length > 1) {
                    elThumbs.classList.remove('hidden');
                    galeri.forEach((g, gIdx) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'w-16 h-12 rounded-lg overflow-hidden border-2 shrink-0 cursor-pointer transition '
                            + (gIdx === 0 ? 'border-[#008035]' : 'border-transparent opacity-75 hover:opacity-100');
                        btn.innerHTML = '<img src="' + escapeHtml(g.src) + '" alt="' + escapeHtml(g.title) + '" class="w-full h-full object-cover">';
                        btn.addEventListener('click', () => {
                            if (elCover) elCover.src = g.src;
                            Array.from(elThumbs.children).forEach((c, cIdx) => {
                                c.classList.toggle('border-[#008035]', cIdx === gIdx);
                                c.classList.toggle('border-transparent', cIdx !== gIdx);
                                c.classList.toggle('opacity-75', cIdx !== gIdx);
                            });
                        });
                        elThumbs.appendChild(btn);
                    });
                } else {
                    elThumbs.classList.add('hidden');
                }
            }

            const prods = Array.isArray(data.produk_items) ? data.produk_items : [];
            if (elProdCnt) elProdCnt.textContent = prods.length + ' item';
            if (elProds) {
                if (!prods.length) {
                    elProds.innerHTML = '<div class="rounded-xl bg-white border border-slate-200 p-4 text-xs text-slate-500 text-center">Belum ada daftar produk yang ditambahkan.</div>';
                } else {
                    elProds.innerHTML = prods.map((p) => {
                        const hargaHtml = p.harga
                            ? '<span class="px-2.5 py-0.5 rounded-lg bg-[#FEC700]/30 text-[#052E16] font-mono text-xs font-extrabold whitespace-nowrap">' + escapeHtml(p.harga) + '</span>'
                            : '';
                        const descHtml = p.deskripsi
                            ? '<p class="text-xs text-slate-600 mt-1.5 leading-relaxed">' + escapeHtml(p.deskripsi) + '</p>'
                            : '';
                        const waHtml = p.wa_url
                            ? '<a href="' + escapeHtml(p.wa_url) + '" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1 text-[11px] font-extrabold text-[#008035] hover:underline">Pesan Produk via WA &rarr;</a>'
                            : '';
                        return '<div class="rounded-xl bg-white border border-[#008035]/12 p-3.5 shadow-2xs">'
                            + '<div class="flex items-start justify-between gap-2">'
                            + '<h4 class="text-sm font-bold text-slate-900">' + escapeHtml(p.nama) + '</h4>'
                            + hargaHtml
                            + '</div>'
                            + descHtml
                            + waHtml
                            + '</div>';
                    }).join('');
                }
            }

            if (elWa) {
                if (data.wa_url) {
                    elWa.href = data.wa_url;
                    elWa.classList.remove('hidden');
                    elWa.classList.add('inline-flex');
                } else {
                    elWa.classList.add('hidden');
                    elWa.classList.remove('inline-flex');
                }
            }
            if (elTel) {
                if (data.tel_href) {
                    elTel.href = 'tel:' + data.tel_href;
                    elTel.classList.remove('hidden');
                    elTel.classList.add('inline-flex');
                } else {
                    elTel.classList.add('hidden');
                    elTel.classList.remove('inline-flex');
                }
            }

            backdrop.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(() => {
                drawer.classList.remove('translate-x-full');
                drawer.classList.add('translate-x-0');
            });
        }

        function closeRightDrawer() {
            drawer.classList.remove('translate-x-0');
            drawer.classList.add('translate-x-full');
            document.body.style.overflow = '';
            setTimeout(() => {
                if (drawer.classList.contains('translate-x-full')) {
                    backdrop.classList.add('hidden');
                }
            }, 280);
        }

        document.querySelectorAll('[data-fc-detail-btn]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;
                e.preventDefault();
                e.stopPropagation();
                try {
                    const payload = JSON.parse(btn.dataset.umkmDetail || '{}');
                    openRightDrawer(payload);
                } catch (_) {
                    window.location.href = btn.getAttribute('href');
                }
            });
        });

        sizeBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.drawerSize;
                applyDrawerWidth(key, key, true);
            });
        });

        if (resizer) {
            let dragging = false;
            resizer.addEventListener('pointerdown', (e) => {
                dragging = true;
                resizer.setPointerCapture(e.pointerId);
                drawer.classList.remove('transition-transform', 'duration-300');
                document.body.style.cursor = 'ew-resize';
                document.body.style.userSelect = 'none';
            });
            window.addEventListener('pointermove', (e) => {
                if (!dragging) return;
                applyDrawerWidth(window.innerWidth - e.clientX, null, false);
            });
            window.addEventListener('pointerup', () => {
                if (!dragging) return;
                dragging = false;
                drawer.classList.add('transition-transform', 'duration-300');
                document.body.style.cursor = '';
                document.body.style.userSelect = '';
                const curW = Math.round(drawer.getBoundingClientRect().width);
                applyDrawerWidth(curW, null, true);
            });
        }

        if (closeBtn) closeBtn.addEventListener('click', closeRightDrawer);
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeRightDrawer();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !backdrop.classList.contains('hidden')) {
                closeRightDrawer();
            }
        });
    })();
</script>
