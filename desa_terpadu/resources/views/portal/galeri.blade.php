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

    <section id="galeri-desa" class="bg-gradient-to-b from-slate-50 via-white to-green-50/40 py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                <div>
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                        <span>Informasi &bull; Dokumentasi Visual</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight">Galeri {{ $portal->nama_desa }}</h1>
                    <p class="text-slate-600 text-sm sm:text-base mt-1.5 max-w-2xl">Potret kebersamaan warga, suasana pelayanan balai desa, karya UMKM unggulan, dan pesona alam daerah.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm">
                        <svg class="w-4 h-4 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span><span id="galeri-count-visible">{{ $visibleGaleri->count() }}</span> Dokumentasi</span>
                    </span>
                    <a href="{{ route('portal.pariwisata.index') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-green-800 hover:bg-green-900 text-white text-xs sm:text-sm font-semibold transition shadow-sm whitespace-nowrap">
                        <span>Jelajahi Wisata &amp; UMKM</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            @if($galeriTags->count() > 1)
                <div class="flex flex-wrap items-center gap-2 mb-7" role="group" aria-label="Filter kategori galeri">
                    <button type="button"
                            data-galeri-filter="all"
                            aria-pressed="true"
                            class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold bg-green-800 text-white shadow-sm transition cursor-pointer">
                        Semua ({{ $visibleGaleri->count() }})
                    </button>
                    @foreach($galeriTags as $tag)
                        <button type="button"
                                data-galeri-filter="{{ $tag }}"
                                aria-pressed="false"
                                class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-green-400 hover:text-green-800 transition cursor-pointer">
                            {{ $tag }}
                        </button>
                    @endforeach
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
                            class="group relative w-full h-full {{ $bentoTileClass }} rounded-2xl overflow-hidden bg-green-950 text-left shadow-sm hover:shadow-xl ring-1 ring-black/5 transition-all duration-300 cursor-pointer focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <img src="{{ $g['src'] }}"
                             alt="{{ $g['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">

                        <div class="absolute inset-0 bg-gradient-to-t from-green-950/90 via-green-950/30 to-black/15 group-hover:from-green-950/95 transition-colors duration-300"></div>

                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider shadow-sm {{ $isHeroTile ? 'bg-yellow-400 text-green-950' : 'bg-white/90 backdrop-blur-sm text-green-900' }}">
                                {{ $g['tag'] }}
                            </span>
                            <span class="w-8 h-8 rounded-full bg-black/35 backdrop-blur-sm text-white/90 flex items-center justify-center group-hover:bg-yellow-400 group-hover:text-green-950 transition-colors duration-200" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                </svg>
                            </span>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                            <h2 class="font-bold text-white leading-snug {{ $isHeroTile ? 'text-lg sm:text-2xl' : 'text-sm sm:text-base' }} drop-shadow-sm line-clamp-2">
                                {{ $g['title'] }}
                            </h2>
                            @if($isHeroTile || $isWideTile)
                                <p class="text-xs sm:text-sm text-green-100/90 mt-1.5 line-clamp-2">{{ $g['desc'] }}</p>
                            @else
                                <p class="text-xs text-green-100/85 mt-1 line-clamp-1 opacity-90 group-hover:opacity-100 transition-opacity">{{ $g['desc'] }}</p>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <div id="galeri-lightbox" class="hidden fixed inset-0 w-screen h-dvh z-[9999] !m-0 bg-slate-950/90 backdrop-blur-sm p-3 sm:p-6 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="galeri-lightbox-title">
        <div class="relative max-w-5xl w-full bg-slate-900 rounded-2xl overflow-hidden shadow-2xl border border-white/10 flex flex-col">
            <div class="px-4 sm:px-6 py-3.5 bg-slate-900/95 border-b border-white/10 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span id="galeri-lightbox-tag" class="inline-flex px-2.5 py-0.5 rounded-full bg-yellow-400 text-green-950 text-[11px] font-bold uppercase tracking-wider flex-shrink-0"></span>
                    <span id="galeri-lightbox-counter" class="text-xs font-semibold text-slate-400 tabular-nums flex-shrink-0"></span>
                </div>
                <button type="button" id="galeri-lightbox-close" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer" aria-label="Tutup galeri">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="relative bg-black flex items-center justify-center h-[58vh] sm:h-[68vh] select-none">
                <img id="galeri-lightbox-img" src="" alt="" class="max-h-full max-w-full object-contain">
                <button type="button" id="galeri-lightbox-prev" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/55 hover:bg-yellow-400 text-white hover:text-green-950 border border-white/15 flex items-center justify-center transition cursor-pointer" aria-label="Foto sebelumnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" id="galeri-lightbox-next" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/55 hover:bg-yellow-400 text-white hover:text-green-950 border border-white/15 flex items-center justify-center transition cursor-pointer" aria-label="Foto berikutnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-slate-900 border-t border-white/10">
                <h4 id="galeri-lightbox-title" class="text-base sm:text-lg font-bold text-white"></h4>
                <p id="galeri-lightbox-desc" class="text-xs sm:text-sm text-slate-300 mt-1"></p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const filterBtns = Array.from(document.querySelectorAll('[data-galeri-filter]'));
            const cards = Array.from(document.querySelectorAll('[data-galeri-card]'));
            const countEl = document.getElementById('galeri-count-visible');
            const lightbox = document.getElementById('galeri-lightbox');
            const lbImg = document.getElementById('galeri-lightbox-img');
            const lbTitle = document.getElementById('galeri-lightbox-title');
            const lbTag = document.getElementById('galeri-lightbox-tag');
            const lbDesc = document.getElementById('galeri-lightbox-desc');
            const lbCounter = document.getElementById('galeri-lightbox-counter');
            const lbPrev = document.getElementById('galeri-lightbox-prev');
            const lbNext = document.getElementById('galeri-lightbox-next');
            const lbClose = document.getElementById('galeri-lightbox-close');

            if (!cards.length) return;

            let activeList = cards.slice();
            let currentPos = 0;

            function applyFilter(tag) {
                const isAll = tag === 'all';
                filterBtns.forEach((btn) => {
                    const selected = btn.getAttribute('data-galeri-filter') === tag;
                    btn.setAttribute('aria-pressed', String(selected));
                    btn.classList.toggle('bg-green-800', selected);
                    btn.classList.toggle('text-white', selected);
                    btn.classList.toggle('shadow-sm', selected);
                    btn.classList.toggle('bg-white', !selected);
                    btn.classList.toggle('text-slate-700', !selected);
                    btn.classList.toggle('border', !selected);
                    btn.classList.toggle('border-slate-200', !selected);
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
            }

            function closeLightbox() {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                lightbox.classList.add('hidden');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            }

            cards.forEach((card) => {
                card.addEventListener('click', function () {
                    const idx = activeList.indexOf(card);
                    currentPos = idx >= 0 ? idx : 0;
                    renderLightbox();
                    lightbox?.classList.remove('hidden');
                    document.documentElement.style.overflow = 'hidden';
                    document.body.style.overflow = 'hidden';
                });
            });

            lbPrev?.addEventListener('click', function (e) {
                e.stopPropagation();
                if (!activeList.length) return;
                currentPos = (currentPos - 1 + activeList.length) % activeList.length;
                renderLightbox();
            });
            lbNext?.addEventListener('click', function (e) {
                e.stopPropagation();
                if (!activeList.length) return;
                currentPos = (currentPos + 1) % activeList.length;
                renderLightbox();
            });
            lbClose?.addEventListener('click', closeLightbox);
            lightbox?.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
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
