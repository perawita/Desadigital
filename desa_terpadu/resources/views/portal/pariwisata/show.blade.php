@extends('layouts.portal')

@section('title', $pariwisata->nama_wisata . ' — Pariwisata Desa')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer crossorigin=""></script>

<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    .pd-clamp { max-height: 18rem; overflow: hidden; position: relative; }
    .pd-clamp::after { content: ''; position: absolute; inset: auto 0 0 0; height: 5rem; background: linear-gradient(to top, #ffffff, rgba(255,255,255,0)); pointer-events: none; }
    .pd-lightbox::backdrop { background: rgba(5, 46, 22, 0.95); }
    @keyframes wisataDetailHeroIn {
        0%   { transform: scale(1.08); }
        100% { transform: scale(1.0); }
    }
    .wisata-detail-hero-img {
        animation: wisataDetailHeroIn 1.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @media (prefers-reduced-motion: reduce) {
        .wisata-detail-hero-img { animation: none !important; }
    }
</style>

@php
    $coverUrl    = $pariwisata->resolveCoverUrl();
    $videoUrl    = $pariwisata->resolveVideoUrl();
    $galeriItems = $pariwisata->resolveGaleriItems();
    $telHref     = preg_replace('/[^0-9+]/', '', (string) $pariwisata->kontak_pengelola);
    $waUrl       = \App\Models\PortalSetting::formatWhatsAppUrl(
        $pariwisata->kontak_pengelola,
        "Halo {$pariwisata->pengelola_nama}, saya ingin menanyakan informasi kunjungan {$pariwisata->nama_wisata}."
    );
    $adaKontak   = filled($pariwisata->kontak_pengelola);
    $iconTelp    = 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z';

    $jamBuka       = $pariwisata->jam_buka ?: 'Buka setiap hari';
    $hargaTiket    = $pariwisata->harga_tiket ?: 'Gratis / Sukarela';
    $shortDesc     = $pariwisata->getShortDescription();
    $dayaTarikList = $pariwisata->getDayaTarikList();
    $fasilitasList = $pariwisata->getFasilitasList();
    $coords        = $pariwisata->getCoordinates();

    $mapsDirectionUrl = 'https://www.google.com/maps/dir/?api=1&destination=' . $coords['lat'] . ',' . $coords['lng'];

    $paragraf         = $pariwisata->deskripsi ? preg_split('/\R{2,}/', trim($pariwisata->deskripsi)) : [];
    $deskripsiPanjang = $pariwisata->deskripsi && mb_strlen($pariwisata->deskripsi) > 900;

    $fotos = collect($galeriItems ?? [])->map(function ($it) {
        if (is_string($it)) return ['url' => $it, 'caption' => null];
        $a   = (array) $it;
        $url = $a['url'] ?? $a['src'] ?? $a['path'] ?? $a['foto'] ?? null;
        $cap = $a['caption'] ?? $a['keterangan'] ?? $a['alt'] ?? $a['judul'] ?? $a['title'] ?? null;
        return $url ? ['url' => $url, 'caption' => $cap] : null;
    })->filter()->values();
    $jmlFoto = $fotos->count();
@endphp

{{-- =====================================================================
     HERO FULL-SCREEN DESTINASI WISATA (Cinematic Zoom)
     ===================================================================== --}}
<section class="relative w-full min-h-[calc(100vh-72px)] flex flex-col justify-between overflow-hidden bg-[#052E16] text-white">
    {{-- Full-Screen Photo / Video Background --}}
    <div class="absolute inset-0 z-0 overflow-hidden bg-[#005A24]">
        <img src="{{ $coverUrl ?: asset('images/tentang-desa.jpg') }}"
             alt="{{ $pariwisata->nama_wisata }}"
             onerror="this.src='{{ asset('images/tentang-desa.jpg') }}'"
             class="w-full h-full object-cover wisata-detail-hero-img">

        @if($videoUrl)
            <video autoplay muted loop playsinline poster="{{ $coverUrl ?: asset('images/tentang-desa.jpg') }}"
                   onerror="this.classList.add('hidden')"
                   class="absolute inset-0 w-full h-full object-cover">
                <source src="{{ $videoUrl }}" type="video/mp4">
            </video>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-[#052E16]/95 via-[#052E16]/45 to-[#052E16]/55" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#052E16]/85 via-[#052E16]/35 to-transparent" aria-hidden="true"></div>
    </div>

    {{-- Top Navigation inside Hero: Kembali ke Daftar Wisata + Share --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('portal.pariwisata.index') }}"
                   class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-white/12 hover:bg-[#FEC700] text-white hover:text-[#052E16] backdrop-blur-md border border-white/20 text-xs sm:text-sm font-extrabold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Daftar Wisata</span>
                </a>

                <nav aria-label="Breadcrumb" class="hidden md:flex items-center gap-2 text-xs text-white/80">
                    <a href="{{ route('portal') }}" class="hover:text-[#FEC700] transition-colors">Beranda</a>
                    <span class="text-white/40">/</span>
                    <a href="{{ route('portal.pariwisata.index') }}" class="hover:text-[#FEC700] transition-colors">Pariwisata</a>
                    <span class="text-white/40">/</span>
                    <span class="text-[#FEC700] font-semibold">{{ $pariwisata->nama_wisata }}</span>
                </nav>
            </div>

            <button type="button" data-share-url="{{ url()->current() }}" data-share-title="{{ $pariwisata->nama_wisata }}"
                    class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-white/12 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white text-xs font-bold transition cursor-pointer">
                <span data-share-label>Bagikan Destinasi</span>
            </button>
        </div>
    </div>

    {{-- Bottom Destination Typography + Quick Scroll Anchors --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 sm:pb-12 pt-16 space-y-6">
        <div class="max-w-3xl space-y-4">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#FEC700] text-[#052E16] text-xs font-extrabold uppercase tracking-wider shadow-xs">
                    {{ $pariwisata->kategori ?: 'Destinasi Desa' }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/12 backdrop-blur-sm border border-white/20 text-white text-xs font-mono font-bold">
                    Tiket: {{ $hargaTiket }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-black/25 backdrop-blur-sm text-white/90 text-xs font-medium">
                    Jam Buka: {{ $jamBuka }}
                </span>
            </div>

            <h1 class="pd-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.03]">
                {{ $pariwisata->nama_wisata }}
            </h1>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-white/95 font-medium">
                <span class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#FEC700] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ $pariwisata->lokasi }}</span>
                </span>
                <span class="text-white/45" aria-hidden="true">&bull;</span>
                <span>Pengelola: <strong class="text-[#FEC700] font-bold">{{ $pariwisata->pengelola_nama }}</strong></span>
            </div>

            @if($shortDesc)
                <p class="text-sm sm:text-base text-white/85 leading-relaxed max-w-2xl">
                    {{ $shortDesc }}
                </p>
            @endif
        </div>

        <div class="pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="#tentang-wisata" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">A. Tentang Wisata</a>
                <a href="#galeri-wisata" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">B. Galeri ({{ $jmlFoto }})</a>
                <a href="#daya-tarik" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">C. Daya Tarik &amp; Fasilitas</a>
                <a href="#lokasi-wisata" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition">D. Lokasi Peta</a>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="#tentang-wisata"
                   class="inline-flex items-center gap-2 h-11 px-6 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs sm:text-sm font-extrabold transition shadow-sm">
                    <span>Jelajahi Detail</span>
                    <span aria-hidden="true">&darr;</span>
                </a>
                <a href="{{ $mapsDirectionUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-white/12 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-bold transition">
                    <span>Petunjuk Arah</span>
                    <span aria-hidden="true">&nearr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     DETAIL WISATA DI BAWAH HERO (A, B, C, D)
     ===================================================================== --}}
<div class="bg-[#F6FBF7] py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

        {{-- ===============================================================
             A. TENTANG WISATA
             =============================================================== --}}
        <section id="tentang-wisata" class="scroll-mt-24 space-y-6">
            <div class="pb-4 border-b border-slate-200">
                <p class="text-[11px] font-mono font-extrabold uppercase tracking-[0.16em] text-[#006B2C]">Bagian A &middot; Profil Destinasi</p>
                <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] mt-0.5">
                    Tentang {{ $pariwisata->nama_wisata }}
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-6">
                    {{-- Deskripsi Lengkap --}}
                    <div class="rounded-2xl bg-white border border-[#008035]/12 p-6 sm:p-8 shadow-xs">
                        <h3 class="pd-display text-xl font-extrabold text-[#008035] mb-3">Deskripsi &amp; Keunikan Wisata</h3>
                        <div id="deskripsi-isi" data-panjang="{{ $deskripsiPanjang ? '1' : '0' }}" class="space-y-4 text-[15px] sm:text-base text-slate-700 leading-[1.85]">
                            @forelse($paragraf as $p)
                                <p class="whitespace-pre-line">{{ $p }}</p>
                            @empty
                                <p class="text-slate-600">{{ $shortDesc ?: ($pariwisata->nama_wisata . ' merupakan destinasi unggulan di ' . $pariwisata->lokasi . ' yang dikelola bersama masyarakat desa.') }}</p>
                            @endforelse
                        </div>
                        @if($deskripsiPanjang)
                            <button type="button" id="deskripsi-toggle" hidden aria-expanded="false" aria-controls="deskripsi-isi"
                                    class="mt-3 text-sm font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035] cursor-pointer">
                                Baca selengkapnya
                            </button>
                        @endif
                    </div>

                    {{-- Sejarah & Latar Belakang --}}
                    @if(filled($pariwisata->sejarah))
                        <div class="rounded-2xl bg-white border border-[#008035]/12 p-6 sm:p-8 shadow-xs border-l-4 border-l-[#FEC700]">
                            <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">Latar Belakang</p>
                            <h3 class="pd-display text-xl font-extrabold text-[#008035] mt-1 mb-3">Sejarah Singkat</h3>
                            <p class="text-[15px] text-slate-700 leading-[1.85] whitespace-pre-line">{{ $pariwisata->sejarah }}</p>
                        </div>
                    @endif
                </div>

                {{-- Ringkasan Kunjungan & Kontak Pengelola --}}
                <aside class="lg:col-span-4 rounded-2xl bg-gradient-to-br from-[#008035] to-[#005A24] text-white p-6 sm:p-7 shadow-lg space-y-5">
                    <div>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-white/10 text-[#FEC700] text-[10px] font-extrabold uppercase tracking-wider">Informasi Kunjungan</span>
                        <h3 class="pd-display text-xl font-bold text-white mt-2">Pengelola Resmi</h3>
                        <p class="text-sm font-semibold text-[#FEC700] mt-1">{{ $pariwisata->pengelola_nama }}</p>
                    </div>

                    <dl class="border-t border-white/15 divide-y divide-white/10 text-sm">
                        <div class="py-3 flex items-center justify-between gap-2">
                            <dt class="text-white/70 text-xs">Jam Buka</dt>
                            <dd class="font-bold text-right">{{ $jamBuka }}</dd>
                        </div>
                        <div class="py-3 flex items-center justify-between gap-2">
                            <dt class="text-white/70 text-xs">Harga Tiket</dt>
                            <dd class="font-bold text-[#FEC700] text-right">{{ $hargaTiket }}</dd>
                        </div>
                        <div class="py-3 flex items-start justify-between gap-3">
                            <dt class="text-white/70 text-xs shrink-0">Lokasi</dt>
                            <dd class="font-medium text-right text-xs sm:text-sm">{{ $pariwisata->lokasi }}</dd>
                        </div>
                        @if($adaKontak)
                            <div class="py-3 flex items-center justify-between gap-2">
                                <dt class="text-white/70 text-xs">Kontak</dt>
                                <dd class="font-mono font-bold text-[#FEC700]">{{ $pariwisata->kontak_pengelola }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if($adaKontak)
                        <div class="space-y-2.5 pt-1">
                            @if($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-center gap-2 h-11 rounded-xl bg-[#FEC700] text-[#052E16] font-extrabold text-sm hover:bg-[#FFD426] transition shadow-sm">
                                    <span>Chat Pengelola (WA)</span>
                                </a>
                            @endif
                            <a href="tel:{{ $telHref }}"
                               class="flex items-center justify-center gap-2 h-11 rounded-xl {{ $waUrl ? 'bg-white/12 hover:bg-white/20 text-white border border-white/20' : 'bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426]' }} font-extrabold text-sm transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconTelp }}"/></svg>
                                Telepon Sekarang
                            </a>
                        </div>
                    @endif
                </aside>
            </div>
        </section>

        {{-- ===============================================================
             B. GALERI WISATA (Editorial Varied Grid + Lightbox)
             =============================================================== --}}
        @if($jmlFoto > 0)
        <section id="galeri-wisata" class="scroll-mt-24 space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <p class="text-[11px] font-mono font-extrabold uppercase tracking-[0.16em] text-[#006B2C]">Bagian B &middot; Dokumentasi Panorama</p>
                    <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] mt-0.5">Galeri Wisata</h2>
                    <p class="text-sm text-slate-600 mt-1">Ketuk foto mana saja untuk melihat ukuran penuh secara imersif.</p>
                </div>
                <span class="px-3.5 py-1 rounded-full bg-[#008035] text-[#FEC700] text-xs font-mono font-bold">{{ $jmlFoto }} Foto</span>
            </div>

            <ul id="galeri-grid" class="grid grid-cols-2 md:grid-cols-4 auto-rows-[170px] sm:auto-rows-[210px] gap-3 sm:gap-4">
                @foreach($fotos as $i => $foto)
                    @php
                        $spanClass = '';
                        if ($i === 0 && $jmlFoto >= 3) {
                            $spanClass = 'col-span-2 row-span-2';
                        } elseif ($i === 3 && $jmlFoto >= 4) {
                            $spanClass = 'md:col-span-2';
                        }
                    @endphp
                    <li data-foto-item class="{{ $spanClass }}">
                        <a href="{{ $foto['url'] }}"
                           data-foto data-index="{{ $i }}" data-caption="{{ $foto['caption'] ?: ($pariwisata->nama_wisata . ' — Foto ' . ($i + 1)) }}"
                           aria-label="Perbesar foto {{ $i + 1 }}"
                           class="group relative block w-full h-full overflow-hidden rounded-2xl bg-[#006B2C] border border-[#008035]/10 shadow-xs focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">
                            <img src="{{ $foto['url'] }}"
                                 alt="{{ $foto['caption'] ?: $pariwisata->nama_wisata . ' foto ' . ($i + 1) }}"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.src='{{ asset('images/tentang-desa.jpg') }}'"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#052E16]/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3.5">
                                <span class="text-xs font-bold text-white line-clamp-1">{{ $foto['caption'] ?: $pariwisata->nama_wisata }}</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>

            <button type="button" id="galeri-toggle" hidden aria-expanded="false" aria-controls="galeri-grid"
                    class="w-full sm:w-auto h-11 px-7 rounded-xl bg-[#008035] text-[#FEC700] text-sm font-extrabold hover:bg-[#006B2C] transition cursor-pointer"></button>
        </section>

        <dialog id="lightbox" class="pd-lightbox m-0 p-0 w-screen h-screen max-w-none max-h-none bg-transparent text-white" aria-label="Penampil foto">
            <div class="relative w-full h-full flex flex-col">
                <div class="flex items-center justify-between gap-4 px-4 sm:px-6 py-4">
                    <p id="lb-counter" class="text-sm font-semibold tabular-nums text-white/80"></p>
                    <button type="button" id="lb-close" class="h-10 px-4 rounded-lg bg-white/10 hover:bg-white/20 text-sm font-bold cursor-pointer">Tutup</button>
                </div>
                <div class="relative flex-1 min-h-0 flex items-center justify-center px-4 sm:px-20">
                    <button type="button" id="lb-prev" aria-label="Foto sebelumnya" class="absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 size-11 grid place-items-center rounded-full bg-white/10 hover:bg-white/20 cursor-pointer">
                        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L9.06 10l3.71 3.71a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.08.02Z" clip-rule="evenodd"/></svg>
                    </button>
                    <img id="lb-img" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
                    <button type="button" id="lb-next" aria-label="Foto berikutnya" class="absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 size-11 grid place-items-center rounded-full bg-white/10 hover:bg-white/20 cursor-pointer">
                        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.08-.02Z" clip-rule="evenodd"/></svg>
                    </button>
                </div>
                <p id="lb-caption" class="px-4 sm:px-6 py-4 text-center text-sm text-white/85 min-h-[3.25rem]"></p>
            </div>
        </dialog>
        @endif

        {{-- ===============================================================
             C. DAYA TARIK DAN AKTIVITAS + FASILITAS
             =============================================================== --}}
        <section id="daya-tarik" class="scroll-mt-24 space-y-6">
            <div class="pb-4 border-b border-slate-200">
                <p class="text-[11px] font-mono font-extrabold uppercase tracking-[0.16em] text-[#006B2C]">Bagian C &middot; Pengalaman Pengunjung</p>
                <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] mt-0.5">Daya Tarik, Aktivitas &amp; Fasilitas</h2>
                <p class="text-sm text-slate-600 mt-1">Aktivitas unggulan yang dapat dilakukan serta fasilitas pendukung kenyamanan pengunjung.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Daya Tarik & Aktivitas --}}
                <div class="lg:col-span-7 rounded-2xl bg-white border border-[#008035]/12 p-6 sm:p-7 shadow-xs space-y-4">
                    <h3 class="pd-display text-lg font-extrabold text-[#008035]">Daya Tarik &amp; Aktivitas Wisata</h3>
                    @if(!empty($dayaTarikList))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($dayaTarikList as $idx => $item)
                                <div class="rounded-xl bg-[#F6FBF7] border border-[#008035]/12 p-4 flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-[#008035] text-[#FEC700] text-xs font-mono font-extrabold inline-flex items-center justify-center shrink-0">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="text-sm font-semibold text-slate-800 leading-snug">{{ $item }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pengunjung dapat menikmati suasana alami {{ $pariwisata->nama_wisata }}, berfoto di titik pemandangan utama, serta berinteraksi dengan pengelola setempat.
                        </p>
                    @endif
                </div>

                {{-- Fasilitas Tersedia --}}
                <div class="lg:col-span-5 rounded-2xl bg-white border border-[#008035]/12 p-6 sm:p-7 shadow-xs space-y-4">
                    <h3 class="pd-display text-lg font-extrabold text-[#008035]">Fasilitas Tersedia</h3>
                    @if(!empty($fasilitasList))
                        <ul class="space-y-2.5">
                            @foreach($fasilitasList as $fas)
                                <li class="flex items-center gap-3 text-sm text-slate-700 py-1.5 border-b border-slate-100 last:border-b-0">
                                    <span class="w-6 h-6 rounded-full bg-[#FEC700]/30 text-[#052E16] inline-flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                    <span class="font-medium">{{ $fas }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Tersedia area parkir pengunjung, tempat beristirahat, serta layanan informasi oleh {{ $pariwisata->pengelola_nama }}.
                        </p>
                    @endif
                </div>
            </div>
        </section>

        {{-- ===============================================================
             D. LOKASI WISATA (Peta Interaktif + Alamat + Petunjuk Arah)
             =============================================================== --}}
        <section id="lokasi-wisata" class="scroll-mt-24 space-y-6">
            <div class="pb-4 border-b border-slate-200">
                <p class="text-[11px] font-mono font-extrabold uppercase tracking-[0.16em] text-[#006B2C]">Bagian D &middot; Peta &amp; Akses Rute</p>
                <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] mt-0.5">Lokasi Wisata</h2>
                <p class="text-sm text-slate-600 mt-1">Gunakan peta interaktif atau buka rute navigasi langsung di Google Maps.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Interactive Map Container --}}
                <div class="lg:col-span-8 rounded-2xl overflow-hidden border border-[#008035]/15 bg-white shadow-xs relative min-h-[340px] sm:min-h-[400px]">
                    <div id="wisata-detail-map"
                         data-lat="{{ $coords['lat'] }}"
                         data-lng="{{ $coords['lng'] }}"
                         data-nama="{{ $pariwisata->nama_wisata }}"
                         data-lokasi="{{ $pariwisata->lokasi }}"
                         class="w-full h-full min-h-[340px] sm:min-h-[400px] z-10"></div>

                    <div class="absolute top-3 right-3 z-20 inline-flex rounded-xl bg-white/95 backdrop-blur-sm border border-[#008035]/20 p-1 shadow-sm text-xs font-bold">
                        <button type="button" data-map-layer="satelit" class="px-3 py-1 rounded-lg bg-[#008035] text-[#FEC700] cursor-pointer transition">Satelit</button>
                        <button type="button" data-map-layer="jalan" class="px-3 py-1 rounded-lg text-[#008035] hover:bg-[#F6FBF7] cursor-pointer transition">Peta Jalan</button>
                    </div>
                </div>

                {{-- Address & Directions Card --}}
                <div class="lg:col-span-4 rounded-2xl bg-white border border-[#008035]/12 p-6 sm:p-7 shadow-xs flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <div>
                            <p class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#006B2C]">Alamat Destinasi</p>
                            <h3 class="pd-display text-xl font-extrabold text-[#008035] mt-1">{{ $pariwisata->nama_wisata }}</h3>
                            <p class="text-sm text-slate-700 leading-relaxed mt-2">{{ $pariwisata->lokasi }}</p>
                        </div>

                        <div class="rounded-xl bg-[#F6FBF7] border border-[#008035]/12 p-3.5 text-xs space-y-1">
                            <p class="text-slate-500 font-semibold">Koordinat Lokasi</p>
                            <p class="font-mono font-bold text-[#008035] tabular-nums">
                                {{ number_format($coords['lat'], 6) }}, {{ number_format($coords['lng'], 6) }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <a href="{{ $mapsDirectionUrl }}" target="_blank" rel="noopener"
                           class="w-full flex items-center justify-center gap-2 h-12 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-sm font-extrabold shadow-xs transition">
                            <span>Petunjuk Arah (Google Maps)</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>

                        <a href="{{ route('portal.pariwisata.index') }}"
                           class="w-full flex items-center justify-center gap-2 h-11 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-white text-xs sm:text-sm font-bold transition">
                            <span>&larr; Kembali ke Daftar Wisata</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===============================================================
             DESTINASI LAINNYA & NAVIGASI LANJUTAN
             =============================================================== --}}
        @if(isset($otherDestinations) && $otherDestinations->isNotEmpty())
            <section class="pt-4 space-y-5 border-t border-slate-200">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="pd-display text-2xl font-extrabold text-[#008035]">Jelajahi Destinasi Lainnya</h2>
                    <a href="{{ route('portal.pariwisata.index') }}" class="text-xs sm:text-sm font-bold text-[#008035] hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($otherDestinations as $other)
                        @include('partials.pariwisata-card', ['wisata' => $other])
                    @endforeach
                </div>
            </section>
        @endif

        <div class="grid sm:grid-cols-2 gap-4 pb-16 lg:pb-0">
            <x-portal-action-card
                :href="route('portal.pariwisata.index')"
                variant="pariwisata"
                tone="dark"
                title="Semua Pariwisata Desa"
                subtitle="Kembali melihat seluruh destinasi wisata desa"
            />
            <x-portal-action-card
                :href="route('portal.umkm.index')"
                variant="umkm"
                title="Lihat UMKM Desa"
                subtitle="Produk & pelaku usaha warga setempat"
            />
        </div>
    </div>
</div>

@if($adaKontak)
<div class="lg:hidden fixed inset-x-0 bottom-0 z-30 bg-white/95 backdrop-blur border-t border-[#008035]/10 px-4 py-3 flex items-center gap-3">
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-bold text-[#008035]">{{ $pariwisata->nama_wisata }}</p>
        <p class="truncate text-xs text-slate-500 tabular-nums">{{ $pariwisata->kontak_pengelola }}</p>
    </div>
    <a href="{{ $waUrl ?: 'tel:' . $telHref }}" target="{{ $waUrl ? '_blank' : '_self' }}" rel="noopener"
       class="shrink-0 inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-[#008035] text-[#FEC700] text-sm font-extrabold hover:bg-[#006B2C] transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconTelp }}"/></svg>
        Hubungi
    </a>
</div>
@endif

@include('partials._detail_lightbox_script')

<script>
    (function () {
        function initWisataMap() {
            const el = document.getElementById('wisata-detail-map');
            if (!el || el.dataset.bound === '1' || typeof window.L === 'undefined') return;
            el.dataset.bound = '1';

            const lat = parseFloat(el.dataset.lat || '-8.1813375');
            const lng = parseFloat(el.dataset.lng || '117.7172656');
            const nama = el.dataset.nama || 'Destinasi Wisata';
            const lokasi = el.dataset.lokasi || 'Desa Karombo';

            const map = window.L.map(el, { scrollWheelZoom: false }).setView([lat, lng], 15);

            const satLayer = window.L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: 'Esri World Imagery'
            });
            const osmLayer = window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            });

            satLayer.addTo(map);

            const markerIcon = window.L.divIcon({
                className: 'wisata-map-pin',
                html: '<div style="width:32px;height:32px;border-radius:9999px;background:#FEC700;border:3px solid #008035;box-shadow:0 6px 16px rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;font-weight:900;color:#052E16;font-size:13px;">★</div>',
                iconSize: [32, 32],
                iconAnchor: [16, 16],
            });

            const marker = window.L.marker([lat, lng], { icon: markerIcon }).addTo(map);
            marker.bindPopup('<strong style="color:#008035">' + nama + '</strong><br><span style="font-size:12px">' + lokasi + '</span>').openPopup();

            document.querySelectorAll('[data-map-layer]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const mode = btn.dataset.mapLayer;
                    document.querySelectorAll('[data-map-layer]').forEach((b) => {
                        const on = b.dataset.mapLayer === mode;
                        b.classList.toggle('bg-[#008035]', on);
                        b.classList.toggle('text-[#FEC700]', on);
                        b.classList.toggle('text-[#008035]', !on);
                    });
                    if (mode === 'jalan') {
                        if (map.hasLayer(satLayer)) map.removeLayer(satLayer);
                        osmLayer.addTo(map);
                    } else {
                        if (map.hasLayer(osmLayer)) map.removeLayer(osmLayer);
                        satLayer.addTo(map);
                    }
                });
            });
        }

        if (document.readyState === 'complete') {
            initWisataMap();
        } else {
            window.addEventListener('load', initWisataMap);
        }
    })();
</script>
@endsection
