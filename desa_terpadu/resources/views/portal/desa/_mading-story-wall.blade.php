{{-- Mading Desa: Portal Berita & Pengumuman Resmi --}}
<section id="mading" class="bg-[#F6FBF7] min-h-[60vh]">
    <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">
        @php
            $wysiwygMode = $wysiwygMode ?? false;
            $madingHdr = isset($portal) && method_exists($portal, 'getPageHeader')
                ? $portal->getPageHeader('mading')
                : ['wall_title' => 'Kabar & Pengumuman Terbaru', 'wall_subtitle' => 'Informasi resmi pemerintah desa, agenda kegiatan, dan layanan warga.'];
            $items = $madings->values();
            $kategoriCounts = $items->groupBy(fn ($m) => $m->kategori ?: 'Informasi')->map->count();
        @endphp

        {{-- Toolbar Pencarian & Filter Kategori --}}
        <div class="bg-white rounded-2xl border border-[#008035]/15 shadow-xs p-4 sm:p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#008035] text-[#FEC700] flex-shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </span>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 data-header-bind="wall_title" class="font-extrabold text-base sm:text-lg text-[#008035] leading-tight">{{ $madingHdr['wall_title'] ?: 'Kabar & Pengumuman Terbaru' }}</h2>
                            <span id="mading-visible-count" class="text-[11px] font-mono font-bold text-[#052E16] bg-[#FEC700] px-2.5 py-0.5 rounded-full tabular-nums">{{ $items->count() }} Publikasi</span>
                        </div>
                        <p data-header-bind="wall_subtitle" class="text-xs text-slate-500 mt-0.5">{{ $madingHdr['wall_subtitle'] ?: 'Informasi resmi pemerintah desa, agenda kegiatan, dan layanan warga.' }}</p>
                    </div>
                </div>

                @if($items->isNotEmpty())
                    <div class="w-full sm:w-72 md:w-80">
                        <label for="mading-search" class="sr-only">Cari mading desa</label>
                        <x-portal-search-field
                            id="mading-search"
                            surface="light"
                            placeholder="Cari judul, topik, atau penulis..."
                            aria-label="Cari mading desa"
                        />
                    </div>
                @endif
            </div>

            @if($kategoriCounts->isNotEmpty())
                <div class="pt-3 border-t border-slate-100 flex items-center gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Filter kategori mading">
                    <button type="button"
                            data-mading-cat=""
                            aria-pressed="true"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition cursor-pointer bg-[#008035] text-[#FEC700] shadow-xs">
                        <span>Semua</span>
                        <span data-cat-badge class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-black/20 text-white tabular-nums">{{ $items->count() }}</span>
                    </button>
                    @foreach($kategoriCounts as $kat => $count)
                        <button type="button"
                                data-mading-cat="{{ mb_strtolower($kat) }}"
                                aria-pressed="false"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition cursor-pointer bg-[#F6FBF7] text-slate-700 border border-slate-200/80 hover:border-[#008035]/30 hover:text-[#008035]">
                            <span>{{ $kat }}</span>
                            <span data-cat-badge class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-600 tabular-nums">{{ $count }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if($items->isEmpty())
            <div class="bg-white rounded-2xl border border-[#008035]/15 p-12 text-center shadow-xs">
                <p class="text-[#008035] font-extrabold text-lg">Belum ada publikasi pada Mading Desa.</p>
                <p class="text-slate-500 text-sm mt-1">Informasi dari Operator Desa akan tampil di papan ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Kolom Utama Berita & Pengumuman --}}
                <div class="lg:col-span-8 min-w-0 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($items as $idx => $mading)
                            @php
                                $isNew = $idx < 3;
                                $isFeatured = $idx === 0;
                                $coverUrl = $mading->resolveCoverUrl();
                                $kategoriLabel = $mading->kategori ?: 'Informasi';
                                $penulisLabel = $mading->penulis ?: 'Pemerintah Desa';
                                $tanggalShort = $mading->tanggal_terbit?->translatedFormat('d M Y') ?? '-';
                                $tanggalLong = $mading->tanggal_terbit?->translatedFormat('d F Y') ?? '-';
                                $wordCount = str_word_count(strip_tags((string) ($mading->konten ?? '')));
                                $readMinutes = max(1, (int) ceil($wordCount / 160));
                                $excerpt = \Illuminate\Support\Str::limit(strip_tags((string) ($mading->ringkasan ?: $mading->konten)), $isFeatured ? 210 : 125);
                            @endphp

                            <article
                                data-mading-item
                                data-wy-card
                                @if($wysiwygMode && !$mading->is_published) data-wy-draft="1" @endif
                                data-kategori="{{ mb_strtolower($kategoriLabel) }}"
                                data-search="{{ mb_strtolower($mading->judul . ' ' . $kategoriLabel . ' ' . $penulisLabel . ' ' . ($mading->ringkasan ?? '')) }}"
                                class="group bg-white rounded-2xl border border-slate-200/90 hover:border-[#008035]/40 shadow-xs hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col {{ $isFeatured ? 'md:col-span-2 border-t-4 border-t-[#FEC700]' : '' }}"
                            >
                                <div class="{{ $isFeatured ? 'grid grid-cols-1 lg:grid-cols-12 h-full' : 'flex flex-col h-full' }}">
                                    {{-- Cover Photo --}}
                                    <div class="{{ $isFeatured ? 'lg:col-span-6 h-60 sm:h-72 lg:h-full lg:min-h-[340px]' : 'h-48 sm:h-52' }} relative overflow-hidden bg-[#005A24] shrink-0">
                                        <img src="{{ $coverUrl }}"
                                             alt="{{ $mading->judul }}"
                                             loading="{{ $idx < 2 ? 'eager' : 'lazy' }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-black/10 pointer-events-none"></div>

                                        {{-- Top Overlay Badges --}}
                                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2 z-10">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-extrabold uppercase tracking-wider shadow-sm {{ $isFeatured ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/95 text-[#008035]' }}">
                                                {{ $kategoriLabel }}
                                            </span>

                                            <div class="flex items-center gap-1.5">
                                                @if($isNew)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#008035]/95 text-[#FEC700] text-[10px] font-extrabold uppercase tracking-wider shadow-sm border border-[#FEC700]/30">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-[#FEC700] animate-pulse" aria-hidden="true"></span>
                                                        Terbaru
                                                    </span>
                                                @endif
                                                <button type="button"
                                                        data-lightbox-src="{{ $coverUrl }}"
                                                        data-lightbox-title="{{ $mading->judul }}"
                                                        aria-label="Perbesar foto {{ $mading->judul }}"
                                                        class="w-8 h-8 rounded-lg bg-black/45 hover:bg-[#FEC700] text-white hover:text-[#052E16] backdrop-blur-xs inline-flex items-center justify-center transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15zM10.5 7.5v6m-3-3h6"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Bottom Overlay Date & Author on Photo --}}
                                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between gap-2 text-[11px] font-medium text-white/95 z-10">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-black/45 backdrop-blur-xs tabular-nums">
                                                <svg class="w-3.5 h-3.5 text-[#FEC700]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ $tanggalShort }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded bg-black/40 backdrop-blur-xs text-[10px] font-mono text-white/90">
                                                ~{{ $readMinutes }} mnt baca
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Content Area --}}
                                    <div class="{{ $isFeatured ? 'lg:col-span-6 p-5 sm:p-7' : 'p-5' }} flex-1 flex flex-col justify-between gap-4">
                                        <div>
                                            @if($wysiwygMode && !$mading->is_published)
                                                <span data-wy-control class="mb-2 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                                                    Disembunyikan di Web Publik
                                                </span>
                                            @endif
                                            @if($isFeatured)
                                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#006B2C] mb-1.5 flex items-center gap-2">
                                                    <span class="w-2 h-2 rounded-full bg-[#FEC700]" aria-hidden="true"></span>
                                                    Sorotan Utama Desa
                                                </p>
                                            @endif

                                            <h3 class="{{ $isFeatured ? 'pd-display text-xl sm:text-2xl font-extrabold' : 'text-base sm:text-lg font-bold' }} text-[#008035] leading-snug mb-2.5 break-words group-hover:text-[#006B2C] transition-colors">
                                                {{ $mading->judul }}
                                            </h3>

                                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed break-words">
                                                {{ $excerpt }}
                                            </p>
                                        </div>

                                        <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="w-7 h-7 rounded-full bg-[#E3EFE6] text-[#008035] font-extrabold text-[11px] inline-flex items-center justify-center shrink-0">
                                                    {{ mb_strtoupper(mb_substr($penulisLabel, 0, 1)) }}
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $penulisLabel }}</p>
                                                    <p class="text-[10px] text-slate-500 truncate">{{ $portal->nama_desa ?? 'Pemerintah Desa' }}</p>
                                                </div>
                                            </div>

                                            <button type="button"
                                                    data-mading-detail
                                                    data-judul="{{ $mading->judul }}"
                                                    data-kategori="{{ $kategoriLabel }}"
                                                    data-tanggal="{{ $tanggalLong }}"
                                                    data-penulis="{{ $penulisLabel }}"
                                                    data-ringkasan="{{ $mading->ringkasan ?? '' }}"
                                                    data-konten="{{ $mading->konten }}"
                                                    data-gambar="{{ $coverUrl }}"
                                                    class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer transition shadow-xs">
                                                <span>{{ $isFeatured ? 'Baca Selengkapnya' : 'Baca Detail' }}</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </button>
                                        </div>
                                        @if($wysiwygMode)
                                            <div data-wy-control-bar class="hidden pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                                                <span class="text-[11px] font-bold {{ $mading->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                                                    {{ $mading->is_published ? '● Tayang di Publik' : '○ Draft / Disembunyikan' }}
                                                </span>
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <button type="button"
                                                            onclick="openMadingDrawer(this)"
                                                            data-action="{{ route('operator.mading.update', $mading->id_mading) }}"
                                                            data-judul="{{ $mading->judul }}"
                                                            data-kategori="{{ $mading->kategori }}"
                                                            data-tanggal="{{ $mading->tanggal_terbit?->format('Y-m-d') ?? '' }}"
                                                            data-ringkasan="{{ $mading->ringkasan }}"
                                                            data-konten="{{ $mading->konten }}"
                                                            data-published="{{ $mading->is_published ? '1' : '0' }}"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer transition">
                                                        ✎ Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('operator.mading.toggle', $mading->id_mading) }}" class="inline-flex">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer transition">
                                                            {{ $mading->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('operator.mading.destroy', $mading->id_mading) }}" class="inline-flex" onsubmit="return confirm('Hapus mading ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer transition">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div id="mading-empty-state" class="hidden bg-white rounded-2xl border border-dashed border-[#008035]/30 p-10 text-center">
                        <p class="text-[#008035] font-bold text-base">Tidak ada informasi mading yang cocok.</p>
                        <p class="text-slate-500 text-xs mt-1">Coba ubah kata kunci pencarian atau pilih kategori "Semua".</p>
                    </div>
                </div>

                {{-- Sidebar Arsip & Akses Cepat --}}
                <aside class="lg:col-span-4 min-w-0 lg:sticky {{ $wysiwygMode ? 'lg:top-[132px]' : 'lg:top-24' }} space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                        <div class="bg-[#008035] text-white px-5 py-3.5 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 font-bold text-sm sm:text-base">
                                <svg class="w-4 h-4 text-[#FEC700]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                                <span>Arsip Mading</span>
                                <span class="rounded-full bg-[#FEC700] text-[#052E16] px-2 py-0.5 text-[10px] font-extrabold tabular-nums">{{ $items->count() }}</span>
                            </div>
                            @if($items->count() > 4)
                                <button type="button" id="mading-archive-toggle" class="px-3 py-1 rounded-full bg-white/10 hover:bg-[#FEC700] hover:text-[#052E16] text-xs font-semibold text-white border border-white/25 cursor-pointer transition-colors">
                                    Lihat Semua &rsaquo;
                                </button>
                            @endif
                        </div>

                        <ul class="max-h-[55vh] overflow-y-auto overscroll-contain divide-y divide-slate-100 px-4 py-1.5">
                            @foreach($items as $idx => $item)
                                @php
                                    $itemCover = $item->resolveCoverUrl();
                                @endphp
                                <li data-archive-item @if($wysiwygMode && !$item->is_published) data-wy-draft="1" @endif class="{{ $idx >= 4 ? 'hidden ' : '' }}group -mx-1 px-2 py-3 rounded-xl border-l-2 border-transparent hover:border-[#FEC700] hover:bg-[#F6FBF7] transition-colors">
                                    <button type="button"
                                            data-mading-detail
                                            data-judul="{{ $item->judul }}"
                                            data-kategori="{{ $item->kategori ?: 'Informasi' }}"
                                            data-tanggal="{{ $item->tanggal_terbit?->translatedFormat('d F Y') ?? '-' }}"
                                            data-penulis="{{ $item->penulis ?: 'Pemerintah Desa' }}"
                                            data-ringkasan="{{ $item->ringkasan ?? '' }}"
                                            data-konten="{{ $item->konten }}"
                                            data-gambar="{{ $itemCover }}"
                                            class="w-full flex items-center gap-3 text-left cursor-pointer">
                                        <img src="{{ $itemCover }}"
                                             alt="{{ $item->judul }}"
                                             class="w-12 h-12 rounded-lg object-cover shrink-0 border border-slate-200/80">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2 text-[10px] font-bold uppercase tracking-wider text-[#006B2C]">
                                                <span class="truncate">{{ $item->kategori ?: 'Informasi' }}</span>
                                                <span class="text-slate-400 font-normal normal-case tabular-nums shrink-0">{{ $item->tanggal_terbit?->translatedFormat('d M') ?? '-' }}</span>
                                            </div>
                                            <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#008035] line-clamp-2 leading-snug mt-0.5 transition-colors">
                                                {{ $item->judul }}
                                            </p>
                                        </div>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Info Layanan & Kontak Cepat --}}
                    <div class="rounded-2xl bg-gradient-to-br from-[#008035] to-[#005A24] text-white p-5 shadow-sm border border-[#FEC700]/25 space-y-3">
                        <div class="flex items-center gap-2 text-[#FEC700]">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-[11px] font-extrabold uppercase tracking-wider">Informasi &amp; Layanan Resmi</span>
                        </div>
                        <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                            Punya pertanyaan tentang pengumuman desa atau butuh surat keterangan? Akses layanan pengajuan surat online 24 jam.
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="{{ auth()->check() ? route('pengajuan.create') : route('login') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition shadow-xs">
                                <span>Ajukan Surat</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('portal.kontak_darurat') }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/20 transition">
                                <span>Kontak Darurat</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</section>

{{-- Floating Rounded Side Drawer Detail Mading (Full Viewport Overlay) --}}
<div id="mading-detail-modal" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-black/55 backdrop-blur-xs flex justify-end p-2.5 sm:p-4 transition-opacity duration-200" style="position: fixed; inset: 0; width: 100vw; height: 100dvh; margin: 0;">
    <div id="mading-detail-drawer" role="dialog" aria-modal="true" aria-labelledby="detail-modal-judul" class="relative w-full max-w-lg h-full bg-white rounded-2xl border border-slate-200 shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col overflow-hidden">
        <div id="mading-drawer-resize" role="separator" aria-orientation="vertical" aria-label="Ubah lebar panel detail" aria-valuemin="420" aria-valuemax="960" aria-valuenow="512" tabindex="0" class="group absolute left-0 top-1/2 z-20 hidden h-20 w-5 -translate-x-1/2 -translate-y-1/2 cursor-col-resize items-center justify-center rounded-full bg-slate-200 hover:bg-[#FEC700] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#008035] sm:flex">
            <span class="flex flex-col gap-1" aria-hidden="true">
                <span class="h-1 w-1 rounded-full bg-[#008035]/80"></span>
                <span class="h-1 w-1 rounded-full bg-[#008035]/80"></span>
                <span class="h-1 w-1 rounded-full bg-[#008035]/80"></span>
            </span>
        </div>

        <div class="px-5 sm:px-6 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 flex-shrink-0">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span id="detail-modal-kategori" class="hidden rounded-lg bg-[#FEC700] px-2.5 py-1 font-extrabold text-[#052E16]"></span>
                <span id="detail-modal-tanggal" class="text-white/90 font-semibold tabular-nums"></span>
            </div>
            <button type="button" id="mading-detail-close" class="p-1.5 rounded-lg text-white/80 hover:text-[#FEC700] hover:bg-white/10 cursor-pointer flex-shrink-0 transition-colors" aria-label="Tutup detail">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div id="mading-detail-body" class="flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6 space-y-5 bg-[#F6FBF7]">
            <div id="detail-modal-image-wrap" class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <img id="detail-modal-img" src="" alt="" class="aspect-[16/9] w-full object-cover">
            </div>

            <div>
                <h3 id="detail-modal-judul" class="pd-display text-xl sm:text-2xl font-extrabold text-[#008035] leading-snug"></h3>
                <p id="detail-modal-ringkasan" class="hidden mt-3 rounded-xl border border-slate-200 border-l-4 border-l-[#FEC700] bg-white px-4 py-3 text-sm text-slate-700 leading-relaxed shadow-2xs"></p>
            </div>

            <div class="pt-1">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="border-l-4 border-[#FEC700] pl-2.5 text-xs font-extrabold uppercase tracking-wider text-[#008035]">
                        Detail Informasi
                    </h4>
                    <span id="detail-modal-penulis" class="text-xs font-semibold text-slate-600"></span>
                </div>
                <div id="detail-modal-konten" class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5 text-sm text-slate-700 leading-[1.85] whitespace-pre-line shadow-2xs"></div>
            </div>
        </div>

        <div class="px-5 sm:px-6 py-3.5 border-t border-slate-200 bg-white flex items-center justify-end flex-shrink-0">
            <button type="button" id="mading-detail-close-btn" class="px-6 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs sm:text-sm font-extrabold cursor-pointer transition-colors shadow-xs">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- Lightbox Preview Foto --}}
<div id="mading-lightbox" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-black/80 backdrop-blur-xs p-4 flex items-center justify-center" style="position: fixed; inset: 0; width: 100vw; height: 100dvh; margin: 0;">
    <div class="relative max-w-4xl w-full bg-[#022610] rounded-2xl overflow-hidden shadow-2xl border border-white/15">
        <div class="bg-[#008035] text-white px-4 py-3 flex items-center justify-between border-b border-white/15">
            <h4 id="mading-lightbox-title" class="font-bold text-sm truncate pr-4"></h4>
            <button type="button" id="mading-lightbox-close" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer shrink-0" aria-label="Tutup pratinjau">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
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
    const catButtons = Array.from(document.querySelectorAll('[data-mading-cat]'));
    const emptyState = document.getElementById('mading-empty-state');
    const visibleCountEl = document.getElementById('mading-visible-count');
    let activeCat = '';

    function updateCatButtons() {
        catButtons.forEach((btn) => {
            const cat = btn.getAttribute('data-mading-cat') || '';
            const selected = cat === activeCat;
            const badge = btn.querySelector('[data-cat-badge]');

            btn.setAttribute('aria-pressed', String(selected));
            btn.classList.toggle('bg-[#008035]', selected);
            btn.classList.toggle('text-[#FEC700]', selected);
            btn.classList.toggle('font-bold', selected);
            btn.classList.toggle('shadow-xs', selected);

            btn.classList.toggle('bg-[#F6FBF7]', !selected);
            btn.classList.toggle('text-slate-700', !selected);
            btn.classList.toggle('font-semibold', !selected);

            if (badge) {
                badge.classList.toggle('bg-black/20', selected);
                badge.classList.toggle('text-white', selected);
                badge.classList.toggle('bg-slate-200/70', !selected);
                badge.classList.toggle('text-slate-600', !selected);
            }
        });
    }

    function applyFilter() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        items.forEach((el) => {
            const text = el.getAttribute('data-search') || '';
            const cat = el.getAttribute('data-kategori') || '';
            const matchesSearch = !query || text.includes(query);
            const matchesCat = !activeCat || cat === activeCat;
            const show = matchesSearch && matchesCat;
            el.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = `${visibleCount} Publikasi`;
        }

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    catButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            activeCat = btn.getAttribute('data-mading-cat') || '';
            updateCatButtons();
            applyFilter();
        });
    });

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