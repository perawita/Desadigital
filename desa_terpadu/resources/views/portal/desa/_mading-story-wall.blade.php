{{-- Mading Desa — Kertas Sobek Samping Tanpa Garis Pinggir --}}
<style>
    .mading-torn-sheet-wrap {
        position: relative;
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        filter: drop-shadow(0 12px 26px rgba(28, 19, 9, 0.14));
    }
    .mading-torn-sheet {
        position: relative;
        background-color: #efe1c4;
        background-image:
            radial-gradient(circle at 18% 22%, rgba(255, 250, 238, 0.45) 0%, transparent 45%),
            radial-gradient(circle at 82% 78%, rgba(168, 128, 76, 0.18) 0%, transparent 50%),
            repeating-linear-gradient(
                0deg,
                transparent 0px,
                transparent 31px,
                rgba(138, 96, 48, 0.06) 31px,
                rgba(138, 96, 48, 0.06) 32px
            ),
            linear-gradient(165deg, #f5ead3 0%, #ede0c2 52%, #e6d4b0 100%);
    }
    .mading-grain-overlay {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0.11;
        mix-blend-mode: multiply;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        background-repeat: repeat;
        background-size: 180px 180px;
        z-index: 1;
    }
    .mading-torn-sheet::before,
    .mading-torn-sheet::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        width: 13px;
        background-repeat: repeat-y;
        background-size: 13px 220px;
        pointer-events: none;
    }
    .mading-torn-sheet::before {
        left: -12px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 13 220' preserveAspectRatio='none'%3E%3Cpath d='M13,0 L8,9 L11,19 L4,30 L10,41 L5,53 L11,64 L3,76 L9,88 L4,100 L10,112 L5,124 L11,136 L3,148 L9,160 L5,172 L11,184 L4,196 L10,208 L7,220 L13,220 Z' fill='%23f3e6cc'/%3E%3C/svg%3E");
    }
    .mading-torn-sheet::after {
        right: -12px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 13 220' preserveAspectRatio='none'%3E%3Cpath d='M0,0 L5,11 L2,22 L9,33 L3,45 L8,57 L2,69 L10,81 L4,93 L9,105 L3,117 L8,129 L2,141 L10,153 L4,165 L8,177 L2,189 L9,201 L4,212 L0,220 Z' fill='%23e8d8b6'/%3E%3C/svg%3E");
    }
    .mading-cream-panel {
        position: relative;
        background: linear-gradient(180deg, #fcfaf5 0%, #f5f1e6 100%);
        border: 1px solid #dfd7c5;
        border-radius: 12px;
        box-shadow:
            0 8px 18px rgba(28, 19, 9, 0.14),
            0 2px 4px rgba(28, 19, 9, 0.08);
    }
    .mading-bolt {
        position: absolute;
        width: 8px;
        height: 8px;
        border-radius: 9999px;
        background: radial-gradient(circle at 30% 30%, #f1f5f9 0%, #64748b 65%, #1e293b 100%);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.45);
        z-index: 10;
    }
    .mading-bolt-tl { top: 8px; left: 8px; }
    .mading-bolt-tr { top: 8px; right: 8px; }
    .mading-bolt-bl { bottom: 8px; left: 8px; }
    .mading-bolt-br { bottom: 8px; right: 8px; }
</style>

<div class="mading-torn-sheet-wrap">
<section id="mading" class="mading-torn-sheet">
    <div class="mading-grain-overlay" aria-hidden="true"></div>
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-10 pt-8 pb-8 space-y-5">
        {{-- 1. Header Banner Papan Mading --}}
        <div class="mading-cream-panel overflow-hidden">
            <span class="mading-bolt mading-bolt-tl"></span>
            <span class="mading-bolt mading-bolt-tr"></span>
            <span class="mading-bolt mading-bolt-bl"></span>
            <span class="mading-bolt mading-bolt-br"></span>

            <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                <div class="lg:col-span-8 px-6 sm:px-8 py-5 flex items-center gap-4 sm:gap-5">
                    {{-- Emblem Desa --}}
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-green-900 border-2 border-yellow-400 flex items-center justify-center flex-shrink-0 shadow-sm">
                        <svg class="w-8 h-8 text-yellow-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/>
                        </svg>
                    </div>
                    <div class="h-12 w-px bg-slate-300 hidden sm:block" aria-hidden="true"></div>
                    <div>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-green-950 tracking-tight leading-none">
                            Mading Desa
                        </h2>
                        <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-1.5">
                            Informasi Terkini untuk Warga {{ $portal->nama_desa }}
                        </p>
                    </div>
                </div>

                {{-- Panel Slogan Kanan (Hijau Pegunungan) --}}
                <div class="lg:col-span-4 relative bg-gradient-to-br from-green-800 via-green-900 to-emerald-950 text-white px-6 py-5 flex items-center justify-center lg:justify-end overflow-hidden">
                    <svg class="absolute left-0 bottom-0 h-full w-32 text-green-700/35 pointer-events-none" viewBox="0 0 120 100" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
                        <path d="M0,100 Q40,30 85,65 T120,25 L120,100 Z"/>
                    </svg>
                    <div class="relative text-center lg:text-right">
                        <p class="text-base sm:text-lg font-bold italic text-yellow-300 leading-snug">Desa Maju</p>
                        <p class="text-base sm:text-lg font-bold italic text-white leading-snug">Warga Sejahtera</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Strip Pengumuman Terbaru + Pencarian --}}
        <div class="mading-cream-panel px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-slate-800">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-green-900/10 text-green-900 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </span>
                <span class="font-bold text-sm sm:text-base text-slate-900">Pengumuman Terbaru</span>
                <span class="text-xs font-semibold text-green-800 bg-green-100 px-2.5 py-0.5 rounded-full tabular-nums">{{ $madings->count() }} Publikasi</span>
            </div>

            @if($madings->isNotEmpty())
                <div class="flex items-center gap-2">
                    <label for="mading-search" class="sr-only">Cari mading desa</label>
                    <input
                        type="search"
                        id="mading-search"
                        placeholder="Cari informasi..."
                        class="w-full sm:w-56 px-3.5 py-1.5 text-xs sm:text-sm bg-white text-slate-900 placeholder:text-slate-400 rounded-full border border-slate-300 focus:outline-none focus:ring-2 focus:ring-green-700"
                    >
                </div>
            @endif
        </div>

        @if($madings->isEmpty())
            <div class="mading-cream-panel p-10 text-center">
                <p class="text-slate-900 font-bold text-lg">Belum ada publikasi pada Mading Desa.</p>
                <p class="text-slate-500 text-sm mt-1">Informasi dari Operator Desa akan tampil di papan ini.</p>
            </div>
        @else
            @php
                $items = $madings->values();
                $badgeColorMap = [
                    'Pengumuman'  => 'bg-emerald-600 text-white',
                    'Pemerintahan'=> 'bg-emerald-600 text-white',
                    'Berita Desa' => 'bg-sky-600 text-white',
                    'Kegiatan'    => 'bg-sky-600 text-white',
                    'Kesehatan'   => 'bg-teal-600 text-white',
                    'UMKM'        => 'bg-amber-600 text-white',
                    'Layanan'     => 'bg-amber-600 text-white',
                    'Informasi'   => 'bg-violet-600 text-white',
                ];
            @endphp

            {{-- 3. Full-Width Bento Grid Kartu Mading (3 Card Paling Atas = Berita Terbaru dengan Label Baru) --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
                @foreach($items as $idx => $mading)
                    @php
                        $isNew = $idx < 3;
                        $katColor = $badgeColorMap[$mading->kategori] ?? 'bg-green-700 text-white';
                        $isFeaturedBento = $idx === 0;
                        $isWideLast = ($items->count() === 1) || ($idx >= 5 && $loop->last && (($items->count() - 5) % 2 === 1));
                        if ($items->count() === 1) {
                            $bentoSpan = 'md:col-span-12 lg:col-span-12';
                        } elseif ($isFeaturedBento) {
                            $bentoSpan = 'md:col-span-12 lg:col-span-8';
                        } elseif ($idx === 1) {
                            $bentoSpan = 'md:col-span-6 lg:col-span-4';
                        } elseif ($idx >= 2 && $idx <= 4) {
                            $bentoSpan = 'md:col-span-6 lg:col-span-4';
                        } elseif ($isWideLast) {
                            $bentoSpan = 'md:col-span-12 lg:col-span-12';
                        } else {
                            $bentoSpan = 'md:col-span-6 lg:col-span-6';
                        }
                    @endphp
                    <article
                        data-mading-item
                        data-search="{{ mb_strtolower($mading->judul . ' ' . $mading->kategori . ' ' . ($mading->ringkasan ?? '')) }}"
                        class="{{ $bentoSpan }} mading-cream-panel p-4 sm:p-5 flex flex-col justify-between transition-transform duration-200 hover:-translate-y-0.5"
                    >
                        <span class="mading-bolt mading-bolt-tl"></span>
                        <span class="mading-bolt mading-bolt-tr"></span>
                        <span class="mading-bolt mading-bolt-bl"></span>
                        <span class="mading-bolt mading-bolt-br"></span>

                        <div class="{{ $isWideLast ? 'grid grid-cols-1 lg:grid-cols-12 gap-5 items-center' : '' }}">
                            @php
                                $madingImageExists = !empty($mading->gambar)
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($mading->gambar);
                                $madingImageUrl = $madingImageExists ? asset('storage/' . $mading->gambar) : '';
                            @endphp
                            {{-- Foto di Atas / Kiri Kartu + Badge Kategori & Label Baru --}}
                            <div class="{{ $isWideLast ? 'lg:col-span-5 mb-0' : 'mb-3.5' }} relative rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                                @if($mading->kategori)
                                    <span class="absolute top-2.5 left-2.5 z-10 px-2.5 py-0.5 rounded-full {{ $katColor }} text-[11px] font-bold shadow">
                                        {{ $mading->kategori }}
                                    </span>
                                @endif
                                @if($isNew)
                                    <span class="absolute top-2.5 right-2.5 z-10 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-gradient-to-r from-red-600 to-orange-500 text-white text-[11px] font-extrabold shadow-md">
                                        <span aria-hidden="true">&#128293;</span>
                                        <span>Baru</span>
                                    </span>
                                @endif

                                @if($madingImageExists)
                                    <button type="button"
                                            data-lightbox-src="{{ $madingImageUrl }}"
                                            data-lightbox-title="{{ $mading->judul }}"
                                            class="group block w-full cursor-zoom-in">
                                        <img src="{{ $madingImageUrl }}"
                                             alt="{{ $mading->judul }}"
                                             class="w-full {{ $isFeaturedBento ? 'h-52 sm:h-60' : 'h-40 sm:h-44' }} object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                    </button>
                                @else
                                    <div class="w-full {{ $isFeaturedBento ? 'h-52 sm:h-60' : 'h-40 sm:h-44' }} bg-gradient-to-br from-green-800 to-green-950 text-white p-4 flex flex-col justify-end">
                                        <p class="text-sm font-bold leading-snug line-clamp-2">{{ $mading->judul }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="{{ $isWideLast ? 'lg:col-span-7' : '' }}">
                                {{-- Tanggal --}}
                                <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-1.5 tabular-nums">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $mading->tanggal_terbit?->format('d M Y') ?? '-' }}</span>
                                </div>

                                {{-- Judul & Deskripsi --}}
                                <h3 class="{{ $isFeaturedBento ? 'text-lg sm:text-xl' : 'text-base' }} font-bold text-slate-900 leading-snug mb-2">
                                    {{ $mading->judul }}
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    {{ $mading->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($mading->konten), $isFeaturedBento || $isWideLast ? 180 : 115) }}
                                </p>
                            </div>
                        </div>

                        {{-- Footer Kartu --}}
                        <div class="mt-4 pt-3 border-t border-slate-200/80 flex items-center justify-between gap-2">
                            <button type="button"
                                    data-mading-detail
                                    data-judul="{{ $mading->judul }}"
                                    data-tanggal="{{ $mading->tanggal_terbit?->format('d F Y') ?? '-' }}"
                                    data-penulis="{{ $mading->penulis ?: 'Pemerintah Desa' }}"
                                    data-ringkasan="{{ $mading->ringkasan ?? '' }}"
                                    data-konten="{{ $mading->konten }}"
                                    data-gambar="{{ $madingImageUrl }}"
                                    class="text-xs font-semibold text-slate-600 hover:text-green-800 cursor-pointer transition-colors">
                                Lihat Selengkapnya &rarr;
                            </button>

                            <button type="button"
                                    data-mading-detail
                                    data-judul="{{ $mading->judul }}"
                                    data-tanggal="{{ $mading->tanggal_terbit?->format('d F Y') ?? '-' }}"
                                    data-penulis="{{ $mading->penulis ?: 'Pemerintah Desa' }}"
                                    data-ringkasan="{{ $mading->ringkasan ?? '' }}"
                                    data-konten="{{ $mading->konten }}"
                                    data-gambar="{{ $madingImageUrl }}"
                                    class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-green-900 hover:bg-green-950 text-white text-xs font-bold cursor-pointer transition-colors shadow-sm">
                                <span>Baca Detail</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="mading-empty-state" class="hidden mading-cream-panel p-8 text-center">
                <p class="text-slate-700 font-semibold text-sm">Tidak ada informasi mading yang cocok dengan pencarian tersebut.</p>
            </div>

            {{-- 4. Bagian Bawah: Arsip Mading --}}
            <div class="pt-1">
                <div class="mading-cream-panel overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="bg-green-900 text-white px-5 py-3 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 font-bold text-sm sm:text-base">
                                <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                <span>Arsip Mading</span>
                            </div>
                            @if($items->count() > 4)
                                <button type="button" id="mading-archive-toggle" class="px-3 py-1 rounded-full bg-green-800 hover:bg-green-700 text-xs font-semibold text-white border border-green-600 cursor-pointer transition-colors">
                                    Lihat Semua &rsaquo;
                                </button>
                            @endif
                        </div>
                        <ul class="divide-y divide-slate-200/80 px-5 py-2">
                            @foreach($items as $idx => $item)
                                <li data-archive-item class="{{ $idx >= 4 ? 'hidden ' : '' }}py-3 flex items-center justify-between gap-3">
                                    <button type="button"
                                            data-mading-detail
                                            data-judul="{{ $item->judul }}"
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
            </div>
        @endif
    </div>
</section>
</div>

{{-- Floating Rounded Side Drawer Detail Mading (Full Viewport Overlay) --}}
<div id="mading-detail-modal" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-slate-900/50 backdrop-blur-sm flex justify-end p-2.5 sm:p-4 transition-opacity duration-200" style="position: fixed; inset: 0; width: 100vw; height: 100dvh; margin: 0;">
    <div id="mading-detail-drawer" class="relative w-full max-w-lg h-full bg-white rounded-2xl border border-slate-200 shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3 bg-white flex-shrink-0">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span id="detail-modal-tanggal" class="text-slate-500 font-semibold uppercase tracking-wider tabular-nums"></span>
            </div>
            <button type="button" id="mading-detail-close" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 cursor-pointer flex-shrink-0 transition-colors" aria-label="Tutup detail">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div id="mading-detail-body" class="flex-1 overflow-y-auto overscroll-contain p-6 space-y-5">
            <div>
                <h3 id="detail-modal-judul" class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug"></h3>
                <p id="detail-modal-ringkasan" class="hidden text-sm text-slate-600 mt-2.5 leading-relaxed"></p>
            </div>

            <div id="detail-modal-image-wrap" class="hidden rounded-xl overflow-hidden border border-slate-200 bg-slate-50 shadow-sm">
                <img id="detail-modal-img" src="" alt="" class="w-full max-h-64 object-cover">
            </div>

            <div class="pt-1">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="border-l-4 border-green-700 pl-2.5 text-xs font-bold uppercase tracking-wider text-slate-800">
                        Detail Informasi
                    </h4>
                    <span id="detail-modal-penulis" class="text-xs text-slate-500"></span>
                </div>
                <div id="detail-modal-konten" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line"></div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 bg-white flex items-center justify-end flex-shrink-0">
            <button type="button" id="mading-detail-close-btn" class="px-6 py-2.5 rounded-full bg-green-700 hover:bg-green-800 text-white text-xs sm:text-sm font-bold cursor-pointer transition-colors shadow-sm">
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
    const detailTanggal = document.getElementById('detail-modal-tanggal');
    const detailPenulis = document.getElementById('detail-modal-penulis');
    const detailRingkasan = document.getElementById('detail-modal-ringkasan');
    const detailKonten = document.getElementById('detail-modal-konten');
    const detailImgWrap = document.getElementById('detail-modal-image-wrap');
    const detailImg = document.getElementById('detail-modal-img');
    const detailClose = document.getElementById('mading-detail-close');
    const detailCloseBtn = document.getElementById('mading-detail-close-btn');

    function lockBodyScroll(lock) {
        const val = lock ? 'hidden' : '';
        document.documentElement.style.overflow = val;
        document.body.style.overflow = val;
    }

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
