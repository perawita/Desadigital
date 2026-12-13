@extends('layouts.portal')

@section('title', 'Galeri Desa — ' . $portal->nama_desa)

@section('content')
    @php
        $galeriItems = collect();
        if (!empty($portal->tentang_gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($portal->tentang_gambar)) {
            $galeriItems->push([
                'src'   => $portal->tentang_gambar_url,
                'title' => $portal->tentang_judul ?: ('Balai & Wilayah ' . $portal->nama_desa),
                'tag'   => 'Pemerintahan',
                'desc'  => 'Pusat pelayanan administrasi dan gambaran lingkungan wilayah ' . $portal->nama_desa . '.',
            ]);
        }
        if (isset($madings)) {
            foreach ($madings as $m) {
                if (!empty($m->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($m->gambar)) {
                    $galeriItems->push([
                        'src'   => asset('storage/' . $m->gambar),
                        'title' => $m->judul,
                        'tag'   => $m->kategori ?: 'Kegiatan',
                        'desc'  => $m->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($m->konten), 110),
                    ]);
                }
            }
        }
        if (isset($umkms)) {
            foreach ($umkms as $u) {
                $uImg = ($u->galeri ?? [])[0] ?? null;
                if ($uImg && \Illuminate\Support\Facades\Storage::disk('public')->exists($uImg)) {
                    $galeriItems->push([
                        'src'   => asset('storage/' . $uImg),
                        'title' => $u->nama_usaha,
                        'tag'   => 'UMKM Desa',
                        'desc'  => 'Usaha produktif warga oleh ' . $u->pemilik_nama . ' di ' . $u->lokasi . '.',
                    ]);
                }
            }
        }
        if (isset($pariwisatas)) {
            foreach ($pariwisatas as $w) {
                $wImg = ($w->galeri ?? [])[0] ?? null;
                if ($wImg && \Illuminate\Support\Facades\Storage::disk('public')->exists($wImg)) {
                    $galeriItems->push([
                        'src'   => asset('storage/' . $wImg),
                        'title' => $w->nama_wisata,
                        'tag'   => 'Pariwisata',
                        'desc'  => 'Destinasi wisata desa di ' . $w->lokasi . '.',
                    ]);
                }
            }
        }

        $curatedFallback = [
            [
                'path'  => 'images/tentang-desa.jpg',
                'title' => 'Lanskap & Balai ' . $portal->nama_desa,
                'tag'   => 'Pemerintahan',
                'desc'  => 'Suasana asri lingkungan desa dan pusat aktivitas pelayanan masyarakat.',
            ],
            [
                'path'  => 'images/galeri/gotong-royong.jpg',
                'title' => 'Gotong Royong & Kebersihan Lingkungan',
                'tag'   => 'Kemasyarakatan',
                'desc'  => 'Semangat kebersamaan warga merawat jalan desa dan ruang publik.',
            ],
            [
                'path'  => 'images/galeri/umkm-desa.jpg',
                'title' => 'Produk Unggulan UMKM Lokal',
                'tag'   => 'UMKM Desa',
                'desc'  => 'Ragam olahan kopi, madu hutan, camilan, dan kerajinan bambu karya warga.',
            ],
            [
                'path'  => 'images/galeri/wisata-alam.jpg',
                'title' => 'Pesona Alam & Wisata Desa',
                'tag'   => 'Pariwisata',
                'desc'  => 'Keindahan wisata alam pegunungan dan air terjun yang terjaga kelestariannya.',
            ],
        ];
        foreach ($curatedFallback as $fb) {
            if ($galeriItems->count() >= 4) {
                break;
            }
            if (file_exists(public_path($fb['path'])) && !$galeriItems->contains(fn ($g) => $g['tag'] === $fb['tag'])) {
                $galeriItems->push([
                    'src'   => asset($fb['path']),
                    'title' => $fb['title'],
                    'tag'   => $fb['tag'],
                    'desc'  => $fb['desc'],
                ]);
            }
        }
        if ($galeriItems->isEmpty()) {
            $galeriItems = collect([
                ['src' => asset('images/icon-tentang-desa.png'), 'title' => 'Pelayanan Kantor ' . $portal->nama_desa, 'tag' => 'Pemerintahan', 'desc' => 'Pelayanan administrasi masyarakat desa.'],
            ]);
        }

        $visibleGaleri = $galeriItems->take(12)->values();
        $galeriTags = $visibleGaleri->pluck('tag')->unique()->values();
    @endphp

    <x-portal-page-hero
        eyebrow="Informasi &bull; Dokumentasi Visual"
        :title="'Galeri ' . $portal->nama_desa"
        description="Potret kebersamaan warga, suasana pelayanan balai desa, karya UMKM unggulan, dan pesona alam daerah."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('portal')],
            ['label' => 'Informasi'],
            ['label' => 'Galeri Desa'],
        ]"
    >
        <x-slot:aside>
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white/[0.08] text-xs font-semibold text-white/90">
                    <span id="galeri-count-visible" class="font-mono font-bold text-[#A5CE58] tabular-nums">{{ $visibleGaleri->count() }}</span>
                    <span>Dokumentasi</span>
                </span>
                <x-portal-action-card
                    :href="route('portal.pariwisata.index')"
                    variant="pariwisata"
                    title="Wisata & UMKM"
                    subtitle="Jelajahi potensi desa"
                    :compact="true"
                    class="w-full sm:w-auto"
                />
            </div>
        </x-slot:aside>
    </x-portal-page-hero>

    <section id="galeri-desa" class="bg-[#F6FBF7]/50 py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($galeriTags->count() > 1)
                <div class="border-b border-slate-200/90 pb-3 mb-7">
                    <nav class="flex items-center gap-5 sm:gap-7 overflow-x-auto pb-1 -mb-1 no-scrollbar" role="tablist" aria-label="Filter kategori galeri">
                        <button type="button"
                                role="tab"
                                data-galeri-filter="all"
                                aria-selected="true"
                                class="group relative pb-3 inline-flex items-center gap-2 text-sm font-bold text-[#07352D] whitespace-nowrap transition cursor-pointer">
                            <span>Semua</span>
                            <span data-tab-badge class="text-xs font-mono font-bold text-[#0C4D41] tabular-nums">{{ $visibleGaleri->count() }}</span>
                            <span data-tab-line class="absolute inset-x-0 -bottom-px h-[2.5px] rounded-full bg-[#07352D] transition-all duration-200"></span>
                        </button>
                        @foreach($galeriTags as $tag)
                            @php $tagCount = $visibleGaleri->where('tag', $tag)->count(); @endphp
                            <button type="button"
                                    role="tab"
                                    data-galeri-filter="{{ $tag }}"
                                    aria-selected="false"
                                    class="group relative pb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-[#07352D] whitespace-nowrap transition cursor-pointer">
                                <span>{{ $tag }}</span>
                                <span data-tab-badge class="text-xs font-mono font-semibold text-slate-400 group-hover:text-[#0C4D41] tabular-nums">{{ $tagCount }}</span>
                                <span data-tab-line class="absolute inset-x-0 -bottom-px h-[2.5px] rounded-full bg-[#07352D] opacity-0 scale-x-75 transition-all duration-200"></span>
                            </button>
                        @endforeach
                    </nav>
                </div>
            @endif

            <div id="galeri-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 auto-rows-[220px] sm:auto-rows-[235px] gap-4">
                @foreach($visibleGaleri as $idx => $g)
                    @php
                        $isHeroTile = $idx === 0;
                        $isWideTile = $idx === 1;
                        if ($visibleGaleri->count() === 1) {
                            $bentoTileClass = 'sm:col-span-2 md:col-span-12 md:row-span-2';
                        } elseif ($visibleGaleri->count() === 2) {
                            $bentoTileClass = 'md:col-span-6 md:row-span-2';
                        } elseif ($visibleGaleri->count() === 3) {
                            $bentoTileClass = $isHeroTile ? 'sm:col-span-2 md:col-span-7 md:row-span-2' : 'md:col-span-5 md:row-span-1';
                        } elseif ($isHeroTile) {
                            $bentoTileClass = 'sm:col-span-2 md:col-span-6 md:row-span-2';
                        } elseif ($isWideTile) {
                            $bentoTileClass = 'sm:col-span-2 md:col-span-6 md:row-span-1';
                        } else {
                            $bentoTileClass = 'md:col-span-3 md:row-span-1';
                        }
                    @endphp
                    <button type="button"
                            data-galeri-card
                            data-galeri-index="{{ $idx }}"
                            data-galeri-tag="{{ $g['tag'] }}"
                            data-galeri-src="{{ $g['src'] }}"
                            data-galeri-title="{{ $g['title'] }}"
                            data-galeri-desc="{{ $g['desc'] }}"
                            data-bento-class="{{ $bentoTileClass }}"
                            class="group relative w-full h-full {{ $bentoTileClass }} rounded-lg overflow-hidden bg-[#07352D] text-left ring-1 ring-inset ring-[#07352D]/10 transition-colors duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#A5CE58]">
                        <img src="{{ $g['src'] }}"
                             alt="{{ $g['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">

                        <div class="absolute inset-0 bg-gradient-to-t from-[#07352D]/85 via-[#07352D]/20 to-transparent"></div>

                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $isHeroTile ? 'bg-[#A5CE58] text-[#07352D]' : 'bg-white text-[#07352D]' }}">
                                {{ $g['tag'] }}
                            </span>
                            <span class="w-8 h-8 rounded-md bg-[#07352D]/80 text-white flex items-center justify-center group-hover:bg-[#A5CE58] group-hover:text-[#07352D] transition-colors duration-150" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                </svg>
                            </span>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                            <h2 class="pd-display font-bold text-white leading-snug {{ $isHeroTile ? 'text-xl sm:text-2xl' : 'text-sm sm:text-base' }} line-clamp-2">
                                {{ $g['title'] }}
                            </h2>
                            @if($isHeroTile || $isWideTile)
                                <p class="text-xs sm:text-sm text-white/80 mt-1.5 line-clamp-2">{{ $g['desc'] }}</p>
                            @else
                                <p class="text-xs text-white/75 mt-1 line-clamp-1">{{ $g['desc'] }}</p>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <div id="galeri-lightbox"
         class="hidden fixed inset-0 z-[9999] !m-0 flex justify-end bg-[#03120F]/55 backdrop-blur-[3px]"
         role="dialog"
         aria-modal="true"
         aria-labelledby="galeri-lightbox-title">
        <div id="galeri-drawer-backdrop" class="flex-1 cursor-pointer" aria-hidden="true"></div>

        <aside id="galeri-drawer-panel"
               style="width: 520px; max-width: 92vw; min-width: min(340px, 100vw);"
               class="relative h-full bg-white shadow-[0_25px_70px_-15px_rgba(3,18,15,0.45)] flex flex-col transform transition-transform duration-200 translate-x-full">
            {{-- Left-edge Drag Handle for Resizing --}}
            <div id="galeri-drawer-resize-handle"
                 role="separator"
                 aria-orientation="vertical"
                 aria-label="Seret untuk memperbesar atau memperkecil panel galeri"
                 title="Seret ke kiri/kanan untuk mengubah lebar"
                 style="touch-action: none;"
                 class="hidden sm:flex group absolute inset-y-0 -left-5 w-7 cursor-ew-resize items-center justify-end z-30 select-none">
                <div class="w-1 h-full bg-transparent group-hover:bg-[#A5CE58] transition-colors"></div>
                <div class="absolute right-1.5 flex items-center justify-center w-6 h-16 rounded-l-xl bg-[#07352D] shadow-lg group-hover:bg-[#0B4A3E] group-active:scale-95 transition">
                    <div class="flex gap-1" aria-hidden="true">
                        <span class="w-0.5 h-6 rounded-full bg-[#A5CE58]"></span>
                        <span class="w-0.5 h-6 rounded-full bg-[#A5CE58]/75"></span>
                    </div>
                </div>
            </div>

            {{-- Drawer Header --}}
            <div class="px-5 py-4 bg-gradient-to-r from-[#04231D] to-[#07352D] text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span id="galeri-lightbox-tag" class="inline-flex px-2.5 py-0.5 rounded-full bg-[#A5CE58] text-[#07352D] text-[11px] font-bold uppercase tracking-wider flex-shrink-0"></span>
                    <span id="galeri-lightbox-counter" class="text-xs font-mono font-semibold text-emerald-100/80 tabular-nums flex-shrink-0"></span>
                </div>
                <button type="button" id="galeri-lightbox-close" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#A5CE58] text-white hover:text-[#07352D] flex items-center justify-center transition cursor-pointer shrink-0" aria-label="Tutup galeri">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Drawer Body --}}
            <div class="flex-1 overflow-y-auto p-5 space-y-5 bg-[#F6FBF7]">
                <div class="relative rounded-2xl overflow-hidden bg-[#03120F] shadow-[0_12px_32px_-8px_rgba(3,18,15,0.28)] flex items-center justify-center min-h-[260px] select-none">
                    <img id="galeri-lightbox-img" src="" alt="" class="w-full max-h-[52vh] object-contain">
                    <button type="button" id="galeri-lightbox-prev" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/50 hover:bg-[#A5CE58] text-white hover:text-[#07352D] backdrop-blur-sm flex items-center justify-center transition cursor-pointer" aria-label="Foto sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="galeri-lightbox-next" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/50 hover:bg-[#A5CE58] text-white hover:text-[#07352D] backdrop-blur-sm flex items-center justify-center transition cursor-pointer" aria-label="Foto berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-[0_4px_20px_-4px_rgba(7,53,45,0.08)] space-y-2">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#0C4D41]">Dokumentasi Desa</p>
                    <h4 id="galeri-lightbox-title" class="text-lg font-extrabold text-[#07352D] leading-snug"></h4>
                    <p id="galeri-lightbox-desc" class="text-sm text-slate-600 leading-relaxed"></p>
                </div>
            </div>

            {{-- Drawer Footer --}}
            <div class="px-5 py-3.5 bg-white border-t border-slate-100 flex items-center justify-between gap-3 shrink-0">
                <button type="button" id="galeri-drawer-prev-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F6FBF7] hover:bg-[#E8F3EC] text-[#07352D] text-xs font-bold transition cursor-pointer">
                    <span aria-hidden="true">&larr;</span>
                    <span>Sebelumnya</span>
                </button>
                <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] font-mono text-slate-400">
                    <kbd class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">&larr;</kbd>
                    <kbd class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">&rarr;</kbd>
                </span>
                <button type="button" id="galeri-drawer-next-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#07352D] hover:bg-[#0B4A3E] text-[#A5CE58] text-xs font-bold transition cursor-pointer">
                    <span>Berikutnya</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const filterBtns = Array.from(document.querySelectorAll('[data-galeri-filter]'));
            const cards = Array.from(document.querySelectorAll('[data-galeri-card]'));
            const countEl = document.getElementById('galeri-count-visible');
            const lightbox = document.getElementById('galeri-lightbox');
            const drawerPanel = document.getElementById('galeri-drawer-panel');
            const drawerBackdrop = document.getElementById('galeri-drawer-backdrop');
            const resizeHandle = document.getElementById('galeri-drawer-resize-handle');
            const chatWidget = document.getElementById('portal-chat-widget');
            const lbImg = document.getElementById('galeri-lightbox-img');
            const lbTitle = document.getElementById('galeri-lightbox-title');
            const lbTag = document.getElementById('galeri-lightbox-tag');
            const lbDesc = document.getElementById('galeri-lightbox-desc');
            const lbCounter = document.getElementById('galeri-lightbox-counter');
            const lbPrev = document.getElementById('galeri-lightbox-prev');
            const lbNext = document.getElementById('galeri-lightbox-next');
            const lbPrevFooter = document.getElementById('galeri-drawer-prev-btn');
            const lbNextFooter = document.getElementById('galeri-drawer-next-btn');
            const lbClose = document.getElementById('galeri-lightbox-close');

            function syncChatWidget(isOpen, disableTransition = false) {
                if (!chatWidget) return;
                chatWidget.style.transition = disableTransition ? 'none' : '';
                if (!isOpen) {
                    chatWidget.style.transform = '';
                    chatWidget.style.zIndex = '';
                    return;
                }
                const panelWidth = drawerPanel ? drawerPanel.getBoundingClientRect().width : 520;
                const shiftLeft = Math.min(panelWidth, Math.max(0, window.innerWidth - 190));
                chatWidget.style.transform = `translateX(-${shiftLeft}px)`;
                chatWidget.style.zIndex = '10000';
            }

            if (!cards.length) return;

            let activeList = cards.slice();
            let currentPos = 0;

            function applyFilter(tag) {
                const isAll = tag === 'all';
                filterBtns.forEach((btn) => {
                    const selected = btn.getAttribute('data-galeri-filter') === tag;
                    const badge = btn.querySelector('[data-tab-badge]');
                    const line = btn.querySelector('[data-tab-line]');

                    btn.setAttribute('aria-selected', String(selected));
                    btn.classList.toggle('font-bold', selected);
                    btn.classList.toggle('text-[#07352D]', selected);
                    btn.classList.toggle('font-semibold', !selected);
                    btn.classList.toggle('text-slate-500', !selected);

                    if (badge) {
                        badge.classList.toggle('font-bold', selected);
                        badge.classList.toggle('text-[#0C4D41]', selected);
                        badge.classList.toggle('font-semibold', !selected);
                        badge.classList.toggle('text-slate-400', !selected);
                    }

                    if (line) {
                        line.classList.toggle('opacity-0', !selected);
                        line.classList.toggle('scale-x-75', !selected);
                    }
                });

                activeList = [];
                cards.forEach((card) => {
                    const cardTag = card.getAttribute('data-galeri-tag');
                    const show = isAll || cardTag === tag;
                    const bentoClasses = (card.getAttribute('data-bento-class') || '').split(/\s+/).filter(Boolean);

                    card.classList.toggle('hidden', !show);
                    if (isAll) {
                        card.classList.remove('md:col-span-4', 'md:row-span-1');
                        bentoClasses.forEach((cls) => card.classList.add(cls));
                    } else {
                        bentoClasses.forEach((cls) => card.classList.remove(cls));
                        card.classList.add('md:col-span-4', 'md:row-span-1');
                    }

                    if (show) activeList.push(card);
                });

                if (countEl) countEl.textContent = String(activeList.length);
            }

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', function () {
                    applyFilter(btn.getAttribute('data-galeri-filter') || 'all');
                });
            });

            function renderLightbox() {
                const card = activeList[currentPos];
                if (!card || !lightbox || !lbImg) return;
                lbImg.src = card.getAttribute('data-galeri-src') || '';
                lbImg.alt = card.getAttribute('data-galeri-title') || '';
                if (lbTitle) lbTitle.textContent = card.getAttribute('data-galeri-title') || '';
                if (lbTag) lbTag.textContent = card.getAttribute('data-galeri-tag') || '';
                if (lbDesc) lbDesc.textContent = card.getAttribute('data-galeri-desc') || '';
                if (lbCounter) lbCounter.textContent = (currentPos + 1) + ' / ' + activeList.length;

                const single = activeList.length <= 1;
                if (lbPrev) lbPrev.classList.toggle('hidden', single);
                if (lbNext) lbNext.classList.toggle('hidden', single);
                if (lbPrevFooter) lbPrevFooter.classList.toggle('hidden', single);
                if (lbNextFooter) lbNextFooter.classList.toggle('hidden', single);
            }

            function openLightbox() {
                if (!lightbox) return;
                lightbox.classList.remove('hidden');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                requestAnimationFrame(() => {
                    drawerPanel?.classList.remove('translate-x-full');
                    syncChatWidget(true);
                });
            }

            function closeLightbox() {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                drawerPanel?.classList.add('translate-x-full');
                syncChatWidget(false);
                setTimeout(() => {
                    lightbox.classList.add('hidden');
                    document.documentElement.style.overflow = '';
                    document.body.style.overflow = '';
                }, 180);
            }

            cards.forEach((card) => {
                card.addEventListener('click', function () {
                    const idx = activeList.indexOf(card);
                    currentPos = idx >= 0 ? idx : 0;
                    renderLightbox();
                    openLightbox();
                });
            });

            function goPrev(e) {
                e?.stopPropagation();
                if (!activeList.length) return;
                currentPos = (currentPos - 1 + activeList.length) % activeList.length;
                renderLightbox();
            }

            function goNext(e) {
                e?.stopPropagation();
                if (!activeList.length) return;
                currentPos = (currentPos + 1) % activeList.length;
                renderLightbox();
            }

            lbPrev?.addEventListener('click', goPrev);
            lbPrevFooter?.addEventListener('click', goPrev);
            lbNext?.addEventListener('click', goNext);
            lbNextFooter?.addEventListener('click', goNext);
            lbClose?.addEventListener('click', closeLightbox);
            drawerBackdrop?.addEventListener('click', closeLightbox);
            lightbox?.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });

            if (resizeHandle && drawerPanel) {
                let isResizing = false;
                let startX = 0;
                let startWidth = 520;
                const clampWidth = (w) => {
                    const minW = Math.min(340, window.innerWidth);
                    const maxW = Math.min(860, Math.floor(window.innerWidth * 0.92));
                    return Math.max(minW, Math.min(maxW, w));
                };
                resizeHandle.addEventListener('pointerdown', (e) => {
                    isResizing = true;
                    startX = e.clientX;
                    startWidth = drawerPanel.getBoundingClientRect().width;
                    drawerPanel.classList.remove('transition-transform', 'duration-200');
                    document.body.style.cursor = 'ew-resize';
                    document.body.style.userSelect = 'none';
                    resizeHandle.setPointerCapture?.(e.pointerId);
                });
                window.addEventListener('pointermove', (e) => {
                    if (!isResizing) return;
                    drawerPanel.style.width = clampWidth(startWidth + (startX - e.clientX)) + 'px';
                    syncChatWidget(true, true);
                });
                window.addEventListener('pointerup', () => {
                    if (!isResizing) return;
                    isResizing = false;
                    drawerPanel.classList.add('transition-transform', 'duration-200');
                    syncChatWidget(true, false);
                    document.body.style.cursor = '';
                    document.body.style.userSelect = '';
                });
                window.addEventListener('resize', () => {
                    if (lightbox && !lightbox.classList.contains('hidden')) {
                        drawerPanel.style.width = clampWidth(drawerPanel.getBoundingClientRect().width) + 'px';
                        syncChatWidget(true, true);
                    }
                });
            }
            document.addEventListener('keydown', function (e) {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft' && activeList.length > 1) {
                    currentPos = (currentPos - 1 + activeList.length) % activeList.length;
                    renderLightbox();
                }
                if (e.key === 'ArrowRight' && activeList.length > 1) {
                    currentPos = (currentPos + 1) % activeList.length;
                    renderLightbox();
                }
            });
        })();
    </script>
@endsection
