{{-- Mading Desa --}}
<style>
    .mading-wall {
        background: linear-gradient(180deg, #f8f6f0 0%, #f3f0e8 100%);
    }
    .mading-panel {
        position: relative;
        background: #fffdf8;
        border: 1px solid #e8e2d5;
        border-radius: 1rem;
        box-shadow: 0 8px 22px rgba(49, 39, 20, 0.06), 0 2px 5px rgba(49, 39, 20, 0.04);
    }
</style>

<section id="mading" class="mading-wall">
    <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-5">
        {{-- Search and publication count --}}
        <div class="mading-panel px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-slate-800">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#07352D]/10 text-[#07352D] flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </span>
                <h2 class="font-bold text-sm sm:text-base text-slate-900">Pengumuman Terbaru</h2>
                <span class="text-xs font-semibold text-green-800 bg-green-100 px-2.5 py-0.5 rounded-full tabular-nums">{{ $madings->count() }} Publikasi</span>
            </div>

            @if($madings->isNotEmpty())
                <div class="w-full sm:w-72 md:w-80">
                    <label for="mading-search" class="sr-only">Cari mading desa</label>
                    <x-portal-search-field
                        id="mading-search"
                        surface="cream"
                        placeholder="Cari informasi..."
                        aria-label="Cari mading desa"
                    />
                </div>
            @endif
        </div>

        @if($madings->isEmpty())
            <div class="mading-panel p-10 text-center">
                <p class="text-slate-900 font-bold text-lg">Belum ada publikasi pada Mading Desa.</p>
                <p class="text-slate-500 text-sm mt-1">Informasi dari Operator Desa akan tampil di papan ini.</p>
            </div>
        @else
            @php
                $items = $madings->values();
                $badgeColorMap = [
                    'Pengumuman'  => 'bg-emerald-100 text-emerald-800',
                    'Pemerintahan'=> 'bg-emerald-100 text-emerald-800',
                    'Berita Desa' => 'bg-sky-100 text-sky-800',
                    'Kegiatan'    => 'bg-sky-100 text-sky-800',
                    'Kesehatan'   => 'bg-teal-100 text-teal-800',
                    'UMKM'        => 'bg-amber-100 text-amber-900',
                    'Layanan'     => 'bg-amber-100 text-amber-900',
                    'Informasi'   => 'bg-violet-100 text-violet-800',
                ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-8 min-w-0 space-y-5">
                    {{-- Latest publications --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                @foreach($items as $idx => $mading)
                    @php
                        $isNew = $idx < 3;
                        $isFeatured = $idx === 0;
                        $katColor = $badgeColorMap[$mading->kategori] ?? 'bg-[#e6efe6] text-[#07352D]';
                    @endphp
                    <article
                        data-mading-item
                        data-search="{{ mb_strtolower($mading->judul . ' ' . $mading->kategori . ' ' . ($mading->ringkasan ?? '')) }}"
                        class="mading-panel min-w-0 p-4 sm:p-5 flex flex-col justify-between transition-shadow duration-200 hover:shadow-md {{ $isFeatured ? 'md:col-span-2 border-t-4 border-t-[#A5CE58]' : 'border-t-2 border-t-[#d8e6c1]' }}"
                    >
                        <span class="absolute -top-1.5 left-1/2 z-20 h-2.5 w-2.5 -translate-x-1/2 rounded-full bg-[#A5CE58] ring-2 ring-[#f8f6f0] shadow-sm" aria-hidden="true"></span>
                        <div class="{{ $isFeatured ? 'grid grid-cols-1 lg:grid-cols-12 items-center' : 'flex flex-col' }} gap-4 sm:gap-5">
                            @php
                                $madingImageExists = !empty($mading->gambar)
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($mading->gambar);
                                $madingImageUrl = $madingImageExists ? asset('storage/' . $mading->gambar) : '';
                            @endphp
                            {{-- Foto di Atas / Kiri Kartu + Badge Kategori & Label Baru --}}
                            <div class="{{ $isFeatured ? 'lg:col-span-5 lg:mb-0' : '' }} relative mb-3.5 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                                @if($mading->kategori)
                                    <span title="{{ $mading->kategori }}" class="absolute top-2.5 left-2.5 z-10 max-w-[65%] truncate whitespace-nowrap px-2.5 py-0.5 rounded-full {{ $katColor }} text-[11px] font-bold shadow">
                                        {{ $mading->kategori }}
                                    </span>
                                @endif
                                @if($isNew)
                                    <span class="absolute top-2.5 right-2.5 z-10 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold uppercase tracking-wide">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                                        Baru
                                    </span>
                                @endif

                                @if($madingImageExists)
                                    <button type="button"
                                            data-lightbox-src="{{ $madingImageUrl }}"
                                            data-lightbox-title="{{ $mading->judul }}"
                                            class="group block w-full cursor-zoom-in">
                                        <img src="{{ $madingImageUrl }}"
                                             alt="{{ $mading->judul }}"
                                             class="w-full {{ $isFeatured ? 'h-52 sm:h-64 lg:h-72' : 'h-40 sm:h-44' }} object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                    </button>
                                @else
                                    <div class="w-full {{ $isFeatured ? 'h-52 sm:h-64 lg:h-72' : 'h-40 sm:h-44' }} bg-gradient-to-br from-[#0C4D41] to-[#07352D] text-white p-4 flex flex-col justify-end">
                                        <p class="text-sm font-bold leading-snug line-clamp-2">{{ $mading->judul }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 {{ $isFeatured ? 'lg:col-span-7' : '' }}">
                                {{-- Tanggal --}}
                                <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-1.5 tabular-nums">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $mading->tanggal_terbit?->format('d M Y') ?? '-' }}</span>
                                </div>

                                {{-- Judul & Deskripsi --}}
                                <h3 class="{{ $isFeatured ? 'text-xl sm:text-2xl' : 'text-base sm:text-lg' }} font-bold text-slate-900 leading-snug mb-2 break-words">
                                    {{ $mading->judul }}
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed break-words">
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) ($mading->ringkasan ?: $mading->konten)), $isFeatured ? 180 : 120) }}
                                </p>
                            </div>
                        </div>

                        {{-- Footer Kartu --}}
                        <div class="mt-4 pt-3 border-t border-slate-200/80 flex items-center justify-end gap-2">
                            <button type="button"
                                    data-mading-detail
                                    data-judul="{{ $mading->judul }}"
                                    data-kategori="{{ $mading->kategori ?: 'Informasi' }}"
                                    data-tanggal="{{ $mading->tanggal_terbit?->format('d F Y') ?? '-' }}"
                                    data-penulis="{{ $mading->penulis ?: 'Pemerintah Desa' }}"
                                    data-ringkasan="{{ $mading->ringkasan ?? '' }}"
                                    data-konten="{{ $mading->konten }}"
                                    data-gambar="{{ $madingImageUrl }}"
                                    class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#07352D] hover:bg-[#04231D] text-white text-xs font-bold cursor-pointer transition-colors shadow-sm">
                                <span>Baca Detail</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </article>
                @endforeach
                    </div>

                    <div id="mading-empty-state" class="hidden mading-panel p-8 text-center">
                        <p class="text-slate-700 font-semibold text-sm">Tidak ada informasi mading yang cocok dengan pencarian tersebut.</p>
                    </div>
                </div>

                <aside class="lg:col-span-4 min-w-0 lg:sticky lg:top-28">
                    {{-- Archive --}}
                <div class="mading-panel overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="bg-[#07352D] text-white px-5 py-3 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 font-bold text-sm sm:text-base">
                                <svg class="w-4 h-4 text-[#A5CE58]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                <span>Arsip Mading</span>
                                <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-bold tabular-nums">{{ $items->count() }}</span>
                            </div>
                            @if($items->count() > 4)
                                <button type="button" id="mading-archive-toggle" class="px-3 py-1 rounded-full bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/25 cursor-pointer transition-colors">
                                    Lihat Semua &rsaquo;
                                </button>
                            @endif
                        </div>
                        <ul class="max-h-[60vh] overflow-y-auto overscroll-contain divide-y divide-[#e8e2d5] bg-[#fffdf8] px-5 py-2">
                            @foreach($items as $idx => $item)
                                <li data-archive-item class="{{ $idx >= 4 ? 'hidden ' : '' }}group -mx-2 flex items-center justify-between gap-3 border-l-2 border-transparent px-2 py-3 transition-colors hover:border-[#A5CE58] hover:bg-[#f8f6f0]">
                                    <button type="button"
                                            data-mading-detail
                                            data-judul="{{ $item->judul }}"
                                            data-kategori="{{ $item->kategori ?: 'Informasi' }}"
                                            data-tanggal="{{ $item->tanggal_terbit?->format('d F Y') ?? '-' }}"
                                            data-penulis="{{ $item->penulis ?: 'Pemerintah Desa' }}"
                                            data-ringkasan="{{ $item->ringkasan ?? '' }}"
                                            data-konten="{{ $item->konten }}"
                                            data-gambar="{{ (!empty($item->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->gambar)) ? asset('storage/' . $item->gambar) : '' }}"
                                            class="inline-flex items-center gap-2 text-left text-xs sm:text-sm font-medium text-slate-800 hover:text-green-800 min-w-0 cursor-pointer">
                                        <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span class="truncate">{{ $item->judul }}</span>
                                    </button>
                                    <span class="text-xs text-slate-500 flex-shrink-0 tabular-nums">{{ $item->tanggal_terbit?->format('d M Y') ?? '-' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                </aside>
            </div>
        @endif
    </div>
</section>

{{-- Floating Rounded Side Drawer Detail Mading (Full Viewport Overlay) --}}
<div id="mading-detail-modal" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-[#07352D]/55 backdrop-blur-sm flex justify-end p-2.5 sm:p-4 transition-opacity duration-200" style="position: fixed; inset: 0; width: 100vw; height: 100dvh; margin: 0;">
    <div id="mading-detail-drawer" role="dialog" aria-modal="true" aria-labelledby="detail-modal-judul" class="relative w-full max-w-lg h-full bg-[#f8f6f0] rounded-2xl border border-[#e8e2d5] shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col overflow-hidden">
        <div id="mading-drawer-resize" role="separator" aria-orientation="vertical" aria-label="Ubah lebar panel detail" aria-valuemin="420" aria-valuemax="960" aria-valuenow="512" tabindex="0" class="group absolute left-0 top-1/2 z-20 hidden h-20 w-5 -translate-x-1/2 -translate-y-1/2 cursor-col-resize items-center justify-center rounded-full bg-[#e8e2d5] hover:bg-[#d8e6c1] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0C4D41] sm:flex">
            <span class="flex flex-col gap-1" aria-hidden="true">
                <span class="h-1 w-1 rounded-full bg-[#0C4D41]/70"></span>
                <span class="h-1 w-1 rounded-full bg-[#0C4D41]/70"></span>
                <span class="h-1 w-1 rounded-full bg-[#0C4D41]/70"></span>
            </span>
        </div>
        <div class="px-5 sm:px-6 py-4 border-b border-[#e8e2d5] flex items-center justify-between gap-3 bg-[#fffdf8] flex-shrink-0">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span id="detail-modal-kategori" class="hidden rounded-full bg-[#e6efe6] px-2.5 py-1 font-bold text-[#0C4D41]"></span>
                <span id="detail-modal-tanggal" class="text-slate-500 font-semibold tabular-nums"></span>
            </div>
            <button type="button" id="mading-detail-close" class="p-1.5 rounded-lg text-slate-500 hover:text-[#07352D] hover:bg-[#f3f0e8] cursor-pointer flex-shrink-0 transition-colors" aria-label="Tutup detail">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div id="mading-detail-body" class="flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6 space-y-5">
            <div id="detail-modal-image-wrap" class="hidden overflow-hidden rounded-xl border border-[#e8e2d5] bg-[#fffdf8] shadow-sm">
                <img id="detail-modal-img" src="" alt="" class="aspect-[16/9] w-full object-cover">
            </div>

            <div>
                <h3 id="detail-modal-judul" class="pd-display text-xl sm:text-2xl font-bold text-[#07352D] leading-snug"></h3>
                <p id="detail-modal-ringkasan" class="hidden mt-3 rounded-xl border border-[#e8e2d5] border-l-4 border-l-[#A5CE58] bg-[#fffdf8] px-4 py-3 text-sm text-slate-700 leading-relaxed"></p>
            </div>

            <div class="pt-1">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="border-l-4 border-[#A5CE58] pl-2.5 text-xs font-bold uppercase tracking-wider text-[#07352D]">
                        Detail Informasi
                    </h4>
                    <span id="detail-modal-penulis" class="text-xs text-slate-500"></span>
                </div>
                <div id="detail-modal-konten" class="rounded-xl border border-[#e8e2d5] bg-[#fffdf8] p-4 text-sm text-slate-700 leading-[1.8] whitespace-pre-line"></div>
            </div>
        </div>

        <div class="px-5 sm:px-6 py-4 border-t border-[#e8e2d5] bg-[#fffdf8] flex items-center justify-end flex-shrink-0">
            <button type="button" id="mading-detail-close-btn" class="px-6 py-2.5 rounded-lg bg-[#07352D] hover:bg-[#0C4D41] text-white text-xs sm:text-sm font-bold cursor-pointer transition-colors shadow-sm">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- Lightbox Preview Foto --}}
<div id="mading-lightbox" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-black/80 p-4 flex items-center justify-center" style="position: fixed; inset: 0; width: 100vw; height: 100dvh; margin: 0;">
    <div class="relative max-w-4xl w-full bg-zinc-900 rounded-xl overflow-hidden shadow-2xl border border-zinc-700">
        <div class="text-white px-4 py-2.5 flex items-center justify-between border-b border-zinc-800">
            <h4 id="mading-lightbox-title" class="font-bold text-sm truncate pr-4"></h4>
            <button type="button" id="mading-lightbox-close" class="p-1 text-zinc-300 hover:text-white cursor-pointer" aria-label="Tutup pratinjau">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="bg-black flex items-center justify-center max-h-[75vh]">
            <img id="mading-lightbox-img" src="" alt="" class="max-h-[75vh] w-auto object-contain">
        </div>
    </div>
</div>

<script>
(function () {
    const searchInput = document.getElementById('mading-search');
    const items = Array.from(document.querySelectorAll('[data-mading-item]'));
    const emptyState = document.getElementById('mading-empty-state');

    function applyFilter() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        items.forEach((el) => {
            const text = el.getAttribute('data-search') || '';
            const show = !query || text.includes(query);
            el.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    searchInput?.addEventListener('input', applyFilter);

    const archiveToggle = document.getElementById('mading-archive-toggle');
    const archiveItems = Array.from(document.querySelectorAll('[data-archive-item]'));
    let archiveExpanded = false;
    archiveToggle?.addEventListener('click', function () {
        archiveExpanded = !archiveExpanded;
        archiveItems.forEach((item, idx) => {
            if (idx >= 4) item.classList.toggle('hidden', !archiveExpanded);
        });
        archiveToggle.textContent = archiveExpanded ? 'Lebih Sedikit' : 'Lihat Semua ›';
    });

    const lightbox = document.getElementById('mading-lightbox');
    const lightboxImg = document.getElementById('mading-lightbox-img');
    const lightboxTitle = document.getElementById('mading-lightbox-title');
    const lightboxClose = document.getElementById('mading-lightbox-close');

    const detailModal = document.getElementById('mading-detail-modal');
    const detailDrawer = document.getElementById('mading-detail-drawer');
    const detailBody = document.getElementById('mading-detail-body');
    const detailJudul = document.getElementById('detail-modal-judul');
    const detailKategori = document.getElementById('detail-modal-kategori');
    const detailTanggal = document.getElementById('detail-modal-tanggal');
    const detailPenulis = document.getElementById('detail-modal-penulis');
    const detailRingkasan = document.getElementById('detail-modal-ringkasan');
    const detailKonten = document.getElementById('detail-modal-konten');
    const detailImgWrap = document.getElementById('detail-modal-image-wrap');
    const detailImg = document.getElementById('detail-modal-img');
    const detailClose = document.getElementById('mading-detail-close');
    const detailCloseBtn = document.getElementById('mading-detail-close-btn');
    const drawerResizeHandle = document.getElementById('mading-drawer-resize');
    let resizeStart = null;
    let previousUserSelect = '';

    function lockBodyScroll(lock) {
        const val = lock ? 'hidden' : '';
        document.documentElement.style.overflow = val;
        document.body.style.overflow = val;
    }

    function getDrawerWidthBounds() {
        const gutter = window.matchMedia('(min-width: 640px)').matches ? 32 : 20;
        const max = Math.min(960, window.innerWidth - gutter);
        return { min: Math.min(420, max), max };
    }

    function setDrawerWidth(width) {
        const { min, max } = getDrawerWidthBounds();
        const nextWidth = Math.round(Math.max(min, Math.min(max, width)));
        detailDrawer.style.maxWidth = `${max}px`;
        detailDrawer.style.width = `${nextWidth}px`;
        drawerResizeHandle?.setAttribute('aria-valuemin', String(min));
        drawerResizeHandle?.setAttribute('aria-valuemax', String(max));
        drawerResizeHandle?.setAttribute('aria-valuenow', String(nextWidth));
    }

    drawerResizeHandle?.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button !== 0) return;
        event.preventDefault();
        resizeStart = {
            pointerX: event.clientX,
            width: detailDrawer.getBoundingClientRect().width,
        };
        previousUserSelect = document.body.style.userSelect;
        document.body.style.userSelect = 'none';
        drawerResizeHandle.setPointerCapture(event.pointerId);
    });

    drawerResizeHandle?.addEventListener('pointermove', (event) => {
        if (!resizeStart) return;
        setDrawerWidth(resizeStart.width - (event.clientX - resizeStart.pointerX));
    });

    function stopDrawerResize() {
        if (!resizeStart) return;
        resizeStart = null;
        document.body.style.userSelect = previousUserSelect;
    }

    drawerResizeHandle?.addEventListener('pointerup', stopDrawerResize);
    drawerResizeHandle?.addEventListener('pointercancel', stopDrawerResize);
    drawerResizeHandle?.addEventListener('keydown', (event) => {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        const { min, max } = getDrawerWidthBounds();
        const currentWidth = detailDrawer.getBoundingClientRect().width;
        const nextWidth = event.key === 'Home'
            ? min
            : event.key === 'End'
                ? max
                : currentWidth + (event.key === 'ArrowLeft' ? 40 : -40);
        setDrawerWidth(nextWidth);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth < 640) {
            detailDrawer.style.width = '';
            detailDrawer.style.maxWidth = '';
            drawerResizeHandle?.setAttribute('aria-valuenow', '512');
            return;
        }
        if (detailDrawer.style.width) {
            setDrawerWidth(Number.parseFloat(detailDrawer.style.width));
        }
    });

    document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
        trigger.addEventListener('click', function () {
            if (!lightbox || !lightboxImg) return;
            lightboxImg.src = trigger.getAttribute('data-lightbox-src') || '';
            lightboxImg.alt = trigger.getAttribute('data-lightbox-title') || '';
            if (lightboxTitle) lightboxTitle.textContent = trigger.getAttribute('data-lightbox-title') || '';
            lightbox.classList.remove('hidden');
            lockBodyScroll(true);
        });
    });

    function closeLightbox() {
        lightbox?.classList.add('hidden');
        if (detailModal?.classList.contains('hidden')) {
            lockBodyScroll(false);
        }
    }

    lightboxClose?.addEventListener('click', closeLightbox);
    lightbox?.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
    });

    document.querySelectorAll('[data-mading-detail]').forEach((btn) => {
        btn.addEventListener('click', function () {
            if (!detailModal) return;
            detailJudul.textContent = btn.getAttribute('data-judul') || '';
            const kategori = btn.getAttribute('data-kategori') || '';
            detailKategori.textContent = kategori;
            detailKategori.classList.toggle('hidden', !kategori);
            detailTanggal.textContent = btn.getAttribute('data-tanggal') || '';
            const penulis = btn.getAttribute('data-penulis') || '';
            detailPenulis.textContent = penulis ? 'Oleh: ' + penulis : '';

            const ringkasan = (btn.getAttribute('data-ringkasan') || '').trim();
            if (ringkasan) {
                detailRingkasan.textContent = ringkasan;
                detailRingkasan.classList.remove('hidden');
            } else {
                detailRingkasan.classList.add('hidden');
            }

            detailKonten.textContent = btn.getAttribute('data-konten') || '';

            const imgSrc = (btn.getAttribute('data-gambar') || '').trim();
            if (imgSrc) {
                detailImg.src = imgSrc;
                detailImg.alt = btn.getAttribute('data-judul') || '';
                detailImgWrap.classList.remove('hidden');
            } else {
                detailImgWrap.classList.add('hidden');
            }

            detailModal.classList.remove('hidden');
            lockBodyScroll(true);
            if (detailBody) detailBody.scrollTop = 0;
            requestAnimationFrame(() => {
                detailDrawer?.classList.remove('translate-x-full');
            });
        });
    });

    function closeDetailModal() {
        detailDrawer?.classList.add('translate-x-full');
        setTimeout(() => {
            detailModal?.classList.add('hidden');
            if (lightbox?.classList.contains('hidden')) {
                lockBodyScroll(false);
            }
        }, 250);
    }

    detailClose?.addEventListener('click', closeDetailModal);
    detailCloseBtn?.addEventListener('click', closeDetailModal);
    detailModal?.addEventListener('click', function (e) {
        if (e.target === detailModal) closeDetailModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeLightbox();
            closeDetailModal();
        }
    });
})();
</script>
