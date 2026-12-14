@extends('layouts.portal')

@section('title', 'Galeri Desa — ' . $portal->nama_desa)

@section('content')
    @php
        $galeriItems = collect();
        $pushGaleri = function (string $src, string $title, string $tag, string $desc, ?string $meta = null) use (&$galeriItems) {
            if (!$src || $galeriItems->contains(fn ($g) => $g['src'] === $src)) {
                return;
            }
            $galeriItems->push([
                'src'   => $src,
                'title' => $title,
                'tag'   => $tag,
                'desc'  => $desc,
                'meta'  => $meta,
            ]);
        };

        if (!empty($portal->tentang_gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($portal->tentang_gambar)) {
            $pushGaleri(
                $portal->tentang_gambar_url,
                $portal->tentang_judul ?: ('Balai & Wilayah ' . $portal->nama_desa),
                'Pemerintahan',
                'Pusat pelayanan administrasi dan gambaran lingkungan wilayah ' . $portal->nama_desa . '.',
                'Dokumentasi Resmi'
            );
        }

        if (isset($madings)) {
            foreach ($madings as $m) {
                if (!empty($m->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($m->gambar)) {
                    $pushGaleri(
                        asset('storage/' . $m->gambar),
                        $m->judul,
                        $m->kategori ?: 'Kegiatan',
                        $m->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($m->konten), 110),
                        $m->tanggal_terbit?->translatedFormat('d M Y')
                    );
                }
            }
        }

        if (isset($umkms)) {
            foreach ($umkms as $u) {
                $uImg = method_exists($u, 'resolveCoverUrl') ? $u->resolveCoverUrl() : null;
                if ($uImg) {
                    $pushGaleri(
                        $uImg,
                        $u->nama_usaha,
                        'UMKM Desa',
                        'Usaha produktif warga oleh ' . $u->pemilik_nama . ' di ' . $u->lokasi . '.',
                        $u->lokasi ?: 'UMKM Lokal'
                    );
                }
            }
        }

        if (isset($pariwisatas)) {
            foreach ($pariwisatas as $w) {
                $wImg = method_exists($w, 'resolveCoverUrl') ? $w->resolveCoverUrl() : null;
                if ($wImg) {
                    $pushGaleri(
                        $wImg,
                        $w->nama_wisata,
                        'Pariwisata',
                        'Destinasi wisata desa di ' . $w->lokasi . '.',
                        $w->lokasi ?: 'Wisata Desa'
                    );
                }
            }
        }

        $curatedFallback = [
            [
                'path'  => 'images/hero/kantor-desa-eksterior.jpg',
                'title' => 'Gedung Pelayanan Kantor ' . $portal->nama_desa,
                'tag'   => 'Pemerintahan',
                'desc'  => 'Tampak depan gedung Kantor ' . $portal->nama_desa . ' sebagai pusat administrasi dan layanan publik warga.',
                'meta'  => 'Kantor Desa',
            ],
            [
                'path'  => 'images/hero/pelayanan-kantor.jpg',
                'title' => 'Suasana Pelayanan Administrasi Warga',
                'tag'   => 'Pemerintahan',
                'desc'  => 'Pelayanan administrasi kependudukan dan surat keterangan yang ramah, cepat, dan tertib.',
                'meta'  => 'Loket Pelayanan',
            ],
            [
                'path'  => 'images/galeri/gotong-royong.jpg',
                'title' => 'Gotong Royong & Kebersihan Lingkungan',
                'tag'   => 'Kemasyarakatan',
                'desc'  => 'Semangat kebersamaan warga merawat jalan desa, saluran drainase, dan ruang publik.',
                'meta'  => 'Agenda Warga',
            ],
            [
                'path'  => 'images/galeri/wisata-alam.jpg',
                'title' => 'Pesona Alam & Air Terjun Desa',
                'tag'   => 'Pariwisata',
                'desc'  => 'Keindahan wisata alam pegunungan dan air terjun yang terjaga kelestariannya.',
                'meta'  => 'Wisata Alam',
            ],
            [
                'path'  => 'images/galeri/umkm-desa.jpg',
                'title' => 'Pameran Produk Unggulan UMKM Lokal',
                'tag'   => 'UMKM Desa',
                'desc'  => 'Ragam olahan kopi, madu hutan, camilan, dan kerajinan bambu karya pelaku usaha desa.',
                'meta'  => 'Ekonomi Warga',
            ],
            [
                'path'  => 'images/tentang-desa.jpg',
                'title' => 'Lanskap Asri Wilayah ' . $portal->nama_desa,
                'tag'   => 'Kemasyarakatan',
                'desc'  => 'Hamparan kawasan hijau pertanian dan permukiman warga yang asri.',
                'meta'  => 'Potret Wilayah',
            ],
            [
                'path'  => 'images/potensi/kopi-robusta.jpg',
                'title' => 'Panen & Olahan Kopi Robusta Warga',
                'tag'   => 'UMKM Desa',
                'desc'  => 'Produk kopi lokal hasil perkebunan masyarakat yang diolah menjadi komoditas unggulan.',
                'meta'  => 'Produk Lokal',
            ],
            [
                'path'  => 'images/potensi/tenun-bambu.jpg',
                'title' => 'Kerajinan Anyaman Bambu Tradisional',
                'tag'   => 'UMKM Desa',
                'desc'  => 'Keterampilan kerajinan tangan anyaman bambu warisan turun-temurun warga desa.',
                'meta'  => 'Kriya Desa',
            ],
            [
                'path'  => 'images/potensi/bukit-panorama.jpg',
                'title' => 'Panorama Bukit & Sunrise Pagi',
                'tag'   => 'Pariwisata',
                'desc'  => 'Titik pandang panorama perbukitan desa yang menjadi favorit wisata alam pagi hari.',
                'meta'  => 'Puncak Panorama',
            ],
        ];

        foreach ($curatedFallback as $fb) {
            if ($galeriItems->count() >= 9) {
                break;
            }
            if (file_exists(public_path($fb['path']))) {
                $pushGaleri(
                    asset($fb['path']),
                    $fb['title'],
                    $fb['tag'],
                    $fb['desc'],
                    $fb['meta']
                );
            }
        }

        if ($galeriItems->isEmpty()) {
            $galeriItems = collect([
                ['src' => asset('images/icon-tentang-desa.png'), 'title' => 'Pelayanan Kantor ' . $portal->nama_desa, 'tag' => 'Pemerintahan', 'desc' => 'Pelayanan administrasi masyarakat desa.', 'meta' => 'Dokumentasi'],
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
                <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 border border-[#FEC700]/30 text-xs font-semibold text-white">
                    <span id="galeri-count-visible" class="font-mono font-extrabold text-[#FEC700] tabular-nums">{{ $visibleGaleri->count() }}</span>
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

    <section id="galeri-desa" class="bg-[#F6FBF7] py-10 sm:py-12 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7">

            {{-- Toolbar Filter Kategori & Pencarian Galeri --}}
            <div class="bg-white rounded-2xl border border-[#008035]/15 shadow-xs p-4 sm:p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#008035] text-[#FEC700] flex-shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-extrabold text-base sm:text-lg text-[#008035] leading-tight">Album Dokumentasi Desa</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Klik foto mana saja untuk melihat ukuran penuh, detail deskripsi, dan navigasi album.</p>
                        </div>
                    </div>

                    <div class="w-full sm:w-72 md:w-80">
                        <label for="galeri-search" class="sr-only">Cari dokumentasi galeri</label>
                        <x-portal-search-field
                            id="galeri-search"
                            surface="light"
                            placeholder="Cari judul foto atau kategori..."
                            aria-label="Cari dokumentasi galeri"
                        />
                    </div>
                </div>

                @if($galeriTags->count() > 1)
                    <div class="pt-3 border-t border-slate-100">
                        <nav class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar" role="tablist" aria-label="Filter kategori galeri">
                            <button type="button"
                                    role="tab"
                                    data-galeri-filter="all"
                                    aria-selected="true"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition cursor-pointer bg-[#008035] text-[#FEC700] shadow-xs">
                                <span>Semua</span>
                                <span data-tab-badge class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-black/20 text-white tabular-nums">{{ $visibleGaleri->count() }}</span>
                            </button>
                            @foreach($galeriTags as $tag)
                                @php $tagCount = $visibleGaleri->where('tag', $tag)->count(); @endphp
                                <button type="button"
                                        role="tab"
                                        data-galeri-filter="{{ $tag }}"
                                        aria-selected="false"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition cursor-pointer bg-[#F6FBF7] text-slate-700 border border-slate-200/80 hover:border-[#008035]/30 hover:text-[#008035]">
                                    <span>{{ $tag }}</span>
                                    <span data-tab-badge class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-600 tabular-nums">{{ $tagCount }}</span>
                                </button>
                            @endforeach
                        </nav>
                    </div>
                @endif
            </div>

            {{-- Bento Grid Galeri Foto --}}
            <div id="galeri-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 auto-rows-[230px] sm:auto-rows-[245px] gap-4 sm:gap-5">
                @foreach($visibleGaleri as $idx => $g)
                    @php
                        $isHeroTile = $idx === 0;
                        $isWideTile = $idx === 1 || $idx === 6;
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
                        $searchBlob = mb_strtolower($g['title'] . ' ' . $g['tag'] . ' ' . $g['desc'] . ' ' . ($g['meta'] ?? ''));
                    @endphp
                    <button type="button"
                            data-galeri-card
                            data-galeri-index="{{ $idx }}"
                            data-galeri-tag="{{ $g['tag'] }}"
                            data-galeri-src="{{ $g['src'] }}"
                            data-galeri-title="{{ $g['title'] }}"
                            data-galeri-desc="{{ $g['desc'] }}"
                            data-galeri-meta="{{ $g['meta'] ?? 'Dokumentasi Desa' }}"
                            data-galeri-search="{{ $searchBlob }}"
                            data-bento-class="{{ $bentoTileClass }}"
                            class="group relative w-full h-full {{ $bentoTileClass }} rounded-2xl overflow-hidden bg-[#005A24] text-left border border-[#008035]/15 shadow-xs hover:shadow-xl transition-all duration-300 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#FEC700]">
                        <img src="{{ $g['src'] }}"
                             alt="{{ $g['title'] }}"
                             loading="{{ $idx < 3 ? 'eager' : 'lazy' }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">

                        {{-- Natural Dark Editorial Vignette (Foto tetap jernih & natural) --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-black/10 group-hover:from-black/90 transition-colors duration-300"></div>

                        {{-- Top Badges --}}
                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2 z-10">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-extrabold uppercase tracking-wider shadow-sm {{ $isHeroTile ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/95 text-[#008035]' }}">
                                {{ $g['tag'] }}
                            </span>
                            <span class="w-8 h-8 rounded-lg bg-black/45 backdrop-blur-xs text-white flex items-center justify-center group-hover:bg-[#FEC700] group-hover:text-[#052E16] transition-colors duration-200 border border-white/15" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                </svg>
                            </span>
                        </div>

                        {{-- Bottom Caption --}}
                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 z-10">
                            <div class="flex items-center gap-2 text-[10px] font-mono font-bold uppercase tracking-wider text-[#FEC700] mb-1">
                                <span>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                @if(!empty($g['meta']))
                                    <span class="text-white/40">&middot;</span>
                                    <span class="text-white/85 font-sans normal-case font-medium">{{ $g['meta'] }}</span>
                                @endif
                            </div>

                            <h2 class="pd-display font-bold text-white leading-snug {{ $isHeroTile ? 'text-xl sm:text-2xl' : 'text-sm sm:text-base' }} line-clamp-2 group-hover:text-[#FEC700] transition-colors">
                                {{ $g['title'] }}
                            </h2>

                            @if($isHeroTile || $isWideTile)
                                <p class="text-xs sm:text-sm text-white/85 mt-1.5 line-clamp-2 leading-relaxed">{{ $g['desc'] }}</p>
                            @else
                                <p class="text-xs text-white/80 mt-1 line-clamp-1">{{ $g['desc'] }}</p>
                            @endif

                            <span class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-[#FEC700] opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200" aria-hidden="true">
                                <span>Lihat Foto</span>
                                <span>&rarr;</span>
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>

            <div id="galeri-empty-state" class="hidden bg-white rounded-2xl border border-dashed border-[#008035]/30 p-10 text-center">
                <p class="text-[#008035] font-bold text-base">Tidak ada foto galeri yang cocok.</p>
                <p class="text-slate-500 text-xs mt-1">Coba ubah kata kunci pencarian atau pilih kategori "Semua".</p>
            </div>
        </div>
    </section>

    {{-- Side Drawer Preview & Navigasi Galeri --}}
    <div id="galeri-lightbox"
         class="hidden fixed inset-0 z-[9999] !m-0 flex justify-end bg-[#022610]/60 backdrop-blur-[3px]"
         role="dialog"
         aria-modal="true"
         aria-labelledby="galeri-lightbox-title">
        <div id="galeri-drawer-backdrop" class="flex-1 cursor-pointer" aria-hidden="true"></div>

        <aside id="galeri-drawer-panel"
               style="width: 540px; max-width: 92vw; min-width: min(340px, 100vw);"
               class="relative h-full bg-white shadow-[0_25px_70px_-15px_rgba(2, 38, 16,0.45)] flex flex-col transform transition-transform duration-200 translate-x-full">
            {{-- Left-edge Drag Handle for Resizing --}}
            <div id="galeri-drawer-resize-handle"
                 role="separator"
                 aria-orientation="vertical"
                 aria-label="Seret untuk memperbesar atau memperkecil panel galeri"
                 title="Seret ke kiri/kanan untuk mengubah lebar"
                 style="touch-action: none;"
                 class="hidden sm:flex group absolute inset-y-0 -left-5 w-7 cursor-ew-resize items-center justify-end z-30 select-none">
                <div class="w-1 h-full bg-transparent group-hover:bg-[#FEC700] transition-colors"></div>
                <div class="absolute right-1.5 flex items-center justify-center w-6 h-16 rounded-l-xl bg-[#008035] shadow-lg group-hover:bg-[#006B2C] group-active:scale-95 transition">
                    <div class="flex gap-1" aria-hidden="true">
                        <span class="w-0.5 h-6 rounded-full bg-[#FEC700]"></span>
                        <span class="w-0.5 h-6 rounded-full bg-[#FEC700]/75"></span>
                    </div>
                </div>
            </div>

            {{-- Drawer Header --}}
            <div class="px-5 py-4 bg-gradient-to-r from-[#005A24] to-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span id="galeri-lightbox-tag" class="inline-flex px-2.5 py-0.5 rounded-lg bg-[#FEC700] text-[#052E16] text-[11px] font-extrabold uppercase tracking-wider flex-shrink-0"></span>
                    <span id="galeri-lightbox-counter" class="text-xs font-mono font-bold text-white/90 tabular-nums flex-shrink-0"></span>
                </div>
                <button type="button" id="galeri-lightbox-close" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] flex items-center justify-center transition cursor-pointer shrink-0" aria-label="Tutup galeri">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Drawer Body --}}
            <div class="flex-1 overflow-y-auto p-5 space-y-4 bg-[#F6FBF7]">
                <div class="relative rounded-2xl overflow-hidden bg-[#022610] shadow-[0_12px_32px_-8px_rgba(2, 38, 16,0.28)] flex items-center justify-center min-h-[260px] select-none">
                    <img id="galeri-lightbox-img" src="" alt="" class="w-full max-h-[50vh] object-contain">
                    <button type="button" id="galeri-lightbox-prev" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/55 hover:bg-[#FEC700] text-white hover:text-[#052E16] backdrop-blur-sm flex items-center justify-center transition cursor-pointer" aria-label="Foto sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="galeri-lightbox-next" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/55 hover:bg-[#FEC700] text-white hover:text-[#052E16] backdrop-blur-sm flex items-center justify-center transition cursor-pointer" aria-label="Foto berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="rounded-2xl bg-white p-5 border border-slate-200/80 shadow-2xs space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#006B2C]">Dokumentasi Desa</p>
                        <span id="galeri-lightbox-meta" class="text-[11px] font-mono font-semibold text-slate-500"></span>
                    </div>
                    <h4 id="galeri-lightbox-title" class="text-lg font-extrabold text-[#008035] leading-snug"></h4>
                    <p id="galeri-lightbox-desc" class="text-sm text-slate-600 leading-relaxed"></p>
                </div>

                {{-- Quick Thumbnail Strip --}}
                <div class="rounded-2xl bg-white p-3.5 border border-slate-200/80 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Daftar Foto</p>
                    <div id="galeri-drawer-thumbs" class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar"></div>
                </div>
            </div>

            {{-- Drawer Footer --}}
            <div class="px-5 py-3.5 bg-white border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                <button type="button" id="galeri-drawer-prev-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F6FBF7] hover:bg-[#E8F3EC] border border-slate-200 text-[#008035] text-xs font-bold transition cursor-pointer">
                    <span aria-hidden="true">&larr;</span>
                    <span>Sebelumnya</span>
                </button>
                <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] font-mono text-slate-400">
                    <kbd class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">&larr;</kbd>
                    <kbd class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">&rarr;</kbd>
                </span>
                <button type="button" id="galeri-drawer-next-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition cursor-pointer">
                    <span>Berikutnya</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const filterBtns = Array.from(document.querySelectorAll('[data-galeri-filter]'));
            const searchInput = document.getElementById('galeri-search');
            const cards = Array.from(document.querySelectorAll('[data-galeri-card]'));
            const emptyState = document.getElementById('galeri-empty-state');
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
            const lbMeta = document.getElementById('galeri-lightbox-meta');
            const lbCounter = document.getElementById('galeri-lightbox-counter');
            const lbThumbs = document.getElementById('galeri-drawer-thumbs');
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
                const panelWidth = drawerPanel ? drawerPanel.getBoundingClientRect().width : 540;
                const shiftLeft = Math.min(panelWidth, Math.max(0, window.innerWidth - 190));
                chatWidget.style.transform = `translateX(-${shiftLeft}px)`;
                chatWidget.style.zIndex = '10000';
            }

            if (!cards.length) return;

            let activeTag = 'all';
            let activeList = cards.slice();
            let currentPos = 0;

            function applyFilter(tag) {
                activeTag = tag || 'all';
                const isAll = activeTag === 'all';
                const query = (searchInput?.value || '').trim().toLowerCase();

                filterBtns.forEach((btn) => {
                    const selected = btn.getAttribute('data-galeri-filter') === activeTag;
                    const badge = btn.querySelector('[data-tab-badge]');

                    btn.setAttribute('aria-selected', String(selected));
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

                activeList = [];
                cards.forEach((card) => {
                    const cardTag = card.getAttribute('data-galeri-tag');
                    const cardSearch = card.getAttribute('data-galeri-search') || '';
                    const matchesTag = isAll || cardTag === activeTag;
                    const matchesQuery = !query || cardSearch.includes(query);
                    const show = matchesTag && matchesQuery;
                    const bentoClasses = (card.getAttribute('data-bento-class') || '').split(/\s+/).filter(Boolean);

                    card.classList.toggle('hidden', !show);
                    if (isAll && !query) {
                        card.classList.remove('md:col-span-4', 'md:row-span-1');
                        bentoClasses.forEach((cls) => card.classList.add(cls));
                    } else {
                        bentoClasses.forEach((cls) => card.classList.remove(cls));
                        card.classList.add('md:col-span-4', 'md:row-span-1');
                    }

                    if (show) activeList.push(card);
                });

                if (countEl) countEl.textContent = String(activeList.length);
                if (emptyState) emptyState.classList.toggle('hidden', activeList.length > 0);
            }

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', function () {
                    applyFilter(btn.getAttribute('data-galeri-filter') || 'all');
                });
            });

            searchInput?.addEventListener('input', function () {
                applyFilter(activeTag);
            });

            function renderThumbStrip() {
                if (!lbThumbs) return;
                lbThumbs.innerHTML = '';
                activeList.forEach((card, pos) => {
                    const thumbBtn = document.createElement('button');
                    thumbBtn.type = 'button';
                    thumbBtn.className = 'relative w-14 h-14 rounded-lg overflow-hidden shrink-0 border-2 transition cursor-pointer ' +
                        (pos === currentPos ? 'border-[#FEC700] ring-2 ring-[#008035]/30' : 'border-transparent opacity-70 hover:opacity-100');
                    thumbBtn.setAttribute('aria-label', card.getAttribute('data-galeri-title') || `Foto ${pos + 1}`);
                    const img = document.createElement('img');
                    img.src = card.getAttribute('data-galeri-src') || '';
                    img.alt = card.getAttribute('data-galeri-title') || '';
                    img.className = 'w-full h-full object-cover';
                    thumbBtn.appendChild(img);
                    thumbBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        currentPos = pos;
                        renderLightbox();
                    });
                    lbThumbs.appendChild(thumbBtn);
                });
            }

            function renderLightbox() {
                const card = activeList[currentPos];
                if (!card || !lightbox || !lbImg) return;
                lbImg.src = card.getAttribute('data-galeri-src') || '';
                lbImg.alt = card.getAttribute('data-galeri-title') || '';
                if (lbTitle) lbTitle.textContent = card.getAttribute('data-galeri-title') || '';
                if (lbTag) lbTag.textContent = card.getAttribute('data-galeri-tag') || '';
                if (lbDesc) lbDesc.textContent = card.getAttribute('data-galeri-desc') || '';
                if (lbMeta) lbMeta.textContent = card.getAttribute('data-galeri-meta') || '';
                if (lbCounter) lbCounter.textContent = (currentPos + 1) + ' / ' + activeList.length;

                const single = activeList.length <= 1;
                if (lbPrev) lbPrev.classList.toggle('hidden', single);
                if (lbNext) lbNext.classList.toggle('hidden', single);
                if (lbPrevFooter) lbPrevFooter.classList.toggle('hidden', single);
                if (lbNextFooter) lbNextFooter.classList.toggle('hidden', single);

                renderThumbStrip();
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
                let startWidth = 540;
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
