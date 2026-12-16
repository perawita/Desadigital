@extends('layouts.portal')

@section('title', (filled($kategori ?? null) ? 'UMKM ' . $kategori : 'UMKM Desa') . ' — ' . $portal->nama_desa)

@section('content')
<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    .pd-no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
    .pd-no-scrollbar::-webkit-scrollbar { display: none; }
</style>

@php
    $umkmHdr         = $portal->getPageHeader('umkm');
    $rawNamaDesa     = trim((string) ($portal->nama_desa ?? ''));
    $displayNamaDesa = ($rawNamaDesa === '' || strcasecmp($rawNamaDesa, 'Desa Digital') === 0) ? 'Desa Karombo' : $rawNamaDesa;
    $featuredUmkms   = $featuredUmkms ?? collect();
    $kategoriCards   = $kategoriCards ?? collect();
    $umkms           = $umkms ?? collect();
    $kategori        = $kategori ?? '';
    $search          = $search ?? '';
    $isCategoryView  = filled($kategori);
    $katUmkmCount    = method_exists($umkms, 'total') ? $umkms->total() : $umkms->count();
@endphp

{{-- =====================================================================
     1. SECTION WELCOME / CATEGORY HERO FULL-WIDTH
     ===================================================================== --}}
<section class="w-full bg-[#008035] text-white pt-8 sm:pt-11 pb-12 sm:pb-16 border-b border-[#FEC700]/25">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-white/80 mb-6">
            <a href="{{ route('portal') }}" class="hover:text-[#FEC700] transition-colors">Beranda</a>
            <span class="text-white/45" aria-hidden="true">/</span>
            <span class="text-white/80">Potensi Desa</span>
            <span class="text-white/45" aria-hidden="true">/</span>
            @if($isCategoryView)
                <a href="{{ route('portal.umkm.index') }}" class="hover:text-[#FEC700] transition-colors">UMKM</a>
                <span class="text-white/45" aria-hidden="true">/</span>
                <span class="font-semibold text-[#FEC700]">{{ $kategori }}</span>
            @else
                <span class="font-semibold text-[#FEC700]">UMKM</span>
            @endif
        </nav>

        <div class="max-w-3xl text-left py-2 sm:py-4">
            @if($isCategoryView)
                <div class="flex flex-wrap items-center gap-2.5 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-mono font-extrabold uppercase tracking-[0.14em]">
                        KATEGORI UMKM
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/20 text-white text-xs font-bold tabular-nums">
                        {{ $katUmkmCount }} Usaha Aktif
                    </span>
                </div>

                <h1 class="pd-display text-3xl sm:text-5xl font-extrabold text-white leading-[1.06]">
                    {{ $kategori }} {{ $displayNamaDesa }}
                </h1>

                <p class="mt-4 text-sm sm:text-base text-white/90 leading-relaxed max-w-2xl">
                    Temukan pelaku usaha dan ragam produk kategori <strong class="text-[#FEC700] font-bold">{{ $kategori }}</strong> terbaik karya masyarakat {{ $displayNamaDesa }}.
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-start gap-4 sm:gap-5">
                    <a href="#produk-unggulan"
                       class="inline-flex items-center gap-2 h-11 sm:h-12 px-7 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                        <span>Jelajahi {{ $kategori }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>

                    <a href="{{ route('portal.umkm.index') }}"
                       class="inline-flex items-center gap-1.5 h-11 sm:h-12 px-5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white text-sm font-bold transition">
                        <span aria-hidden="true">&larr;</span>
                        <span>Semua UMKM</span>
                    </a>
                </div>
            @else
                @if(filled($umkmHdr['title']))
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.18em] text-[#FEC700] mb-2.5">
                        {{ $umkmHdr['title'] }}
                    </p>
                @endif

                <h1 class="pd-display text-3xl sm:text-5xl font-extrabold text-white leading-[1.06]">
                    Selamat Datang di UMKM {{ $displayNamaDesa }}
                </h1>

                <p class="mt-4 text-sm sm:text-base text-white/90 leading-relaxed max-w-2xl">
                    {{ $umkmHdr['description'] ?: 'Temukan produk unggulan, kuliner lokal, dan kerajinan tangan asli karya masyarakat ' . $displayNamaDesa . '.' }}
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-start gap-5">
                    <a href="#produk-unggulan"
                       class="inline-flex items-center gap-2 h-11 sm:h-12 px-7 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-sm font-extrabold shadow-sm active:scale-[0.98] transition">
                        <span>Jelajahi Produk UMKM</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>

                    <a href="{{ route('portal.pariwisata.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-bold text-white/90 hover:text-[#FEC700] transition-colors">
                        <span>{{ $umkmHdr['aside_title'] ?: 'Lihat Pariwisata Desa' }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- =====================================================================
     2. SECTION UMKM UNGGULAN / KATALOG KATEGORI
     ===================================================================== --}}
<section id="produk-unggulan" class="relative overflow-hidden bg-[#F6FBF7] pt-10 sm:pt-14 pb-16 sm:pb-24">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-6">
            <div class="text-left max-w-2xl space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <p class="text-[11px] font-mono font-extrabold uppercase tracking-[0.2em] text-[#006B2C]">
                        {{ $isCategoryView ? 'KATALOG KATEGORI' : 'EKONOMI DESA' }}
                    </p>
                    @php $badgeCount = $isCategoryView ? $katUmkmCount : $featuredUmkms->count(); @endphp
                    @if($badgeCount > 0)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E3EFE6] text-[#008035] text-xs font-extrabold border border-[#008035]/15 tabular-nums">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#008035]"></span>
                            <span>{{ $badgeCount }} {{ $isCategoryView ? 'Usaha ' . $kategori : 'UMKM Unggulan' }}</span>
                        </span>
                    @endif
                </div>

                <h2 class="pd-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#008035] leading-[1.12]">
                    {{ $isCategoryView ? 'Pilihan UMKM ' . $kategori : 'UMKM Unggulan ' . $displayNamaDesa }}
                </h2>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                    {{ $isCategoryView
                        ? 'Jelajahi pelaku usaha kategori ' . $kategori . ' beserta katalog produk unggulan yang bisa langsung Anda hubungi.'
                        : 'Mengenal berbagai usaha kreatif dan produk unggulan dari masyarakat ' . $displayNamaDesa . '.' }}
                </p>
            </div>

            {{-- Search UMKM --}}
            <form method="GET" action="{{ route('portal.umkm.index') }}#produk-unggulan" class="w-full lg:w-auto lg:min-w-[360px] max-w-md flex items-center gap-2 shrink-0">
                @if($isCategoryView)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <div class="relative flex-1">
                    <label for="umkm-unggulan-search" class="sr-only">Cari UMKM</label>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#008035]/60" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input id="umkm-unggulan-search"
                           type="search"
                           name="q"
                           value="{{ $search }}"
                           data-fc-search
                           autocomplete="off"
                           placeholder="{{ $isCategoryView ? 'Cari di kategori ' . $kategori . '...' : 'Cari nama UMKM, pemilik, atau kategori...' }}"
                           class="w-full h-11 pl-10 pr-4 rounded-xl border border-[#008035]/20 bg-white text-sm text-slate-800 placeholder:text-slate-400 shadow-xs focus:outline-none focus:border-[#008035] focus:ring-2 focus:ring-[#FEC700]/50">
                </div>
                <button type="submit"
                        class="h-11 px-5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-sm font-extrabold transition shadow-xs cursor-pointer shrink-0">
                    Cari
                </button>
                @if(filled($search))
                    <a href="{{ route('portal.umkm.index', $isCategoryView ? ['kategori' => $kategori] : []) }}#produk-unggulan"
                       class="h-11 px-4 rounded-xl border border-[#008035]/20 bg-white hover:bg-[#E3EFE6] text-[#008035] text-xs font-bold inline-flex items-center transition shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Interactive Category Filter Pills --}}
        @if($kategoriCards->isNotEmpty())
            <div class="mb-8 flex items-center gap-2.5 overflow-x-auto pd-no-scrollbar pb-1" role="navigation" aria-label="Filter kategori UMKM">
                <a href="{{ route('portal.umkm.index', array_filter(['q' => $search])) }}#produk-unggulan"
                   class="inline-flex items-center gap-2 h-10 px-4 rounded-full text-xs sm:text-sm font-extrabold transition shrink-0 {{ !$isCategoryView ? 'bg-[#008035] text-[#FEC700] shadow-xs' : 'bg-white text-[#008035] border border-[#008035]/15 hover:bg-[#E3EFE6]' }}">
                    <span>Semua UMKM</span>
                </a>
                @foreach($kategoriCards as $kat)
                    @php $katActive = strcasecmp($kategori, $kat['nama']) === 0; @endphp
                    <a href="{{ route('portal.umkm.index', array_filter(['kategori' => $kat['nama'], 'q' => $search])) }}#produk-unggulan"
                       class="inline-flex items-center gap-2 h-10 px-4 rounded-full text-xs sm:text-sm font-extrabold transition shrink-0 {{ $katActive ? 'bg-[#008035] text-[#FEC700] shadow-xs ring-2 ring-[#FEC700]/50' : 'bg-white text-[#008035] border border-[#008035]/15 hover:bg-[#E3EFE6]' }}">
                        <span>{{ $kat['nama'] }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-mono tabular-nums {{ $katActive ? 'bg-[#FEC700] text-[#052E16]' : 'bg-[#F6FBF7] text-[#006B2C]' }}">
                            {{ $kat['umkm_count'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif

        @if($isCategoryView)
            {{-- =========================================================
                 REDESIGNED CATEGORY VIEW (/umkm?kategori=Kuliner, dst.)
                 ========================================================= --}}
            @if($umkms->isEmpty())
                <div class="rounded-3xl bg-white border border-[#008035]/12 px-6 py-14 text-center max-w-2xl mx-auto shadow-xs space-y-3">
                    <h3 class="pd-display text-2xl font-extrabold text-[#008035]">
                        Belum ada UMKM di kategori "{{ $kategori }}"
                    </h3>
                    <p class="text-sm text-slate-600 max-w-md mx-auto">
                        {{ filled($search) ? 'Tidak ditemukan UMKM dengan kata kunci "' . $search . '" pada kategori ini.' : 'Belum ada pelaku usaha yang terdaftar pada kategori ini.' }}
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('portal.umkm.index') }}" class="inline-flex h-10 items-center px-5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold hover:bg-[#006B2C] transition">
                            Lihat semua UMKM
                        </a>
                    </div>
                </div>
            @else
                @php
                    $katGridClass = match (true) {
                        $umkms->count() === 1 => 'grid-cols-1 max-w-4xl mx-auto',
                        $umkms->count() === 2, $umkms->count() === 4 => 'grid-cols-1 md:grid-cols-2',
                        default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
                    };
                @endphp

                <div data-kat-grid class="grid {{ $katGridClass }} gap-6 sm:gap-8">
                    @foreach($umkms as $kIdx => $umkmModel)
                        @php
                            $payload = $umkmModel->toShowcasePayload($kIdx);
                            $kOrder = str_pad((string) ($kIdx + 1), 2, '0', STR_PAD_LEFT);
                            $topProds = array_slice($payload['produk_items'] ?? [], 0, 3);
                            $extraProdsCount = max(0, count($payload['produk_items'] ?? []) - count($topProds));
                        @endphp
                        <article data-kat-card
                                 data-kat-search-text="{{ $payload['search_text'] }}"
                                 class="group rounded-3xl overflow-hidden bg-white border border-[#008035]/12 shadow-[0_14px_40px_-14px_rgba(0,128,53,0.16)] hover:shadow-[0_26px_60px_-16px_rgba(0,128,53,0.26)] hover:-translate-y-1 transition-all duration-300 flex flex-col">
                            {{-- Photo Header (16:10) --}}
                            <a href="{{ $payload['url'] }}" class="relative block aspect-[16/10] overflow-hidden bg-[#052E16]">
                                @if($payload['gambar'])
                                    <img src="{{ $payload['gambar'] }}"
                                         alt="{{ $payload['nama'] }}"
                                         loading="{{ $kIdx < 2 ? 'eager' : 'lazy' }}"
                                         decoding="async"
                                         class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-[1.05]">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#008035] via-[#006B2C] to-[#052E16]"></div>
                                @endif

                                <div class="absolute inset-x-0 bottom-0 h-[55%] bg-gradient-to-t from-[#052E16]/88 via-[#052E16]/35 to-transparent pointer-events-none"></div>

                                {{-- Top Badges --}}
                                <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-black/40 backdrop-blur-md border border-white/20 text-[#FEC700] font-mono text-[11px] font-extrabold">
                                            {{ $kOrder }}
                                        </span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                            {{ $payload['kategori'] }}
                                        </span>
                                    </div>
                                    @if(!empty($payload['is_unggulan']))
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-[11px] font-bold">
                                            <span class="text-[#FEC700]">★</span>
                                            <span>Unggulan</span>
                                        </span>
                                    @endif
                                </div>

                                {{-- Bottom Photo Overlay: UMKM Name & Owner/Location --}}
                                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 space-y-1.5">
                                    <h3 class="pd-display text-xl sm:text-2xl lg:text-[26px] font-extrabold text-white leading-tight drop-shadow-xs">
                                        {{ $payload['nama'] }}
                                    </h3>
                                    @if(!empty($payload['pemilik']) || !empty($payload['lokasi']))
                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold text-[#FEC700]">
                                            @if(!empty($payload['pemilik']))
                                                <span class="inline-flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                    </svg>
                                                    <span>{{ $payload['pemilik'] }}</span>
                                                </span>
                                            @endif
                                            @if(!empty($payload['lokasi']))
                                                <span class="text-white/85 font-medium truncate max-w-[240px]">{{ $payload['lokasi'] }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </a>

                            {{-- Card Body: Product Tags + Price + CTA --}}
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    @if(!empty($topProds))
                                        <p class="text-[11px] font-mono font-bold uppercase tracking-wider text-slate-400 mb-2">
                                            Menu &amp; Produk
                                        </p>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @foreach($topProds as $prodItem)
                                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-[#F6FBF7] border border-[#008035]/12 text-[#006B2C] text-xs font-bold">
                                                    {{ $prodItem['nama'] }}
                                                </span>
                                            @endforeach
                                            @if($extraProdsCount > 0)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold">
                                                    +{{ $extraProdsCount }} lagi
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        @if(!empty($payload['harga_mulai']))
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Kisaran Harga</span>
                                            <span class="font-mono text-sm sm:text-base font-extrabold text-[#008035] tabular-nums block truncate">
                                                {{ $payload['harga_mulai'] }}
                                            </span>
                                        @else
                                            <span class="text-xs sm:text-sm font-bold text-[#006B2C]">
                                                {{ $payload['produk_count'] }} Produk Katalog
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ $payload['url'] }}"
                                       class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs sm:text-sm font-extrabold transition shadow-xs shrink-0">
                                        <span>Lihat Selengkapnya</span>
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Empty State for Live Client Search in Category View --}}
                <div data-kat-empty class="hidden rounded-2xl bg-white border border-[#008035]/12 p-10 text-center max-w-xl mx-auto my-6 shadow-xs space-y-2">
                    <h3 class="pd-display text-xl font-extrabold text-[#008035]">UMKM tidak ditemukan</h3>
                    <p class="text-sm text-slate-600">Tidak ada UMKM kategori {{ $kategori }} yang cocok dengan kata kunci tersebut.</p>
                </div>

                @if(method_exists($umkms, 'hasPages') && $umkms->hasPages())
                    <div class="mt-10">
                        {{ $umkms->links() }}
                    </div>
                @endif
            @endif
        @elseif($featuredUmkms->isEmpty())
            <div class="rounded-3xl bg-white border border-[#008035]/12 px-6 py-14 text-center max-w-2xl mx-auto shadow-xs space-y-3">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[#E3EFE6] text-[#008035] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="pd-display text-2xl font-extrabold text-[#008035]">
                    {{ filled($search) ? 'UMKM tidak ditemukan' : 'Belum ada UMKM unggulan' }}
                </h3>
                <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                    {{ filled($search) ? 'Tidak ada UMKM unggulan yang sesuai dengan pencarian "' . $search . '".' : 'Data UMKM kreatif yang ditandai sebagai unggulan oleh admin desa akan tampil di sini.' }}
                </p>
                @if(filled($search))
                    <div class="pt-1">
                        <a href="{{ route('portal.umkm.index') }}#produk-unggulan" class="inline-flex h-10 items-center px-5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold hover:bg-[#006B2C] transition">
                            Tampilkan semua UMKM
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div data-featured-carousel class="relative">
                <div data-fc-viewport class="relative w-full overflow-hidden py-2">
                    <div data-fc-track class="flex items-stretch gap-4 sm:gap-6 will-change-transform transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]">
                        @foreach($featuredUmkms as $idx => $item)
                            @php $orderStr = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT); @endphp
                            <article data-fc-item="{{ $idx }}"
                                     data-fc-url="{{ $item['url'] }}"
                                     data-fc-search-text="{{ $item['search_text'] }}"
                                     class="{{ $featuredUmkms->count() > 1 ? 'w-full md:w-[88%] lg:w-[84%]' : 'w-full' }} shrink-0 relative rounded-2xl sm:rounded-3xl overflow-hidden bg-[#052E16] aspect-[16/11] sm:aspect-[16/9] max-h-[540px] flex flex-col justify-between cursor-pointer group select-none transition-all duration-500 {{ $idx === 0 ? 'scale-100 opacity-100 shadow-[0_24px_60px_-16px_rgba(5,46,22,0.32)]' : 'scale-[0.95] opacity-85 shadow-[0_14px_36px_-14px_rgba(5,46,22,0.2)]' }}">
                                {{-- Full Card Landscape Photo --}}
                                @if($item['gambar'])
                                    <img src="{{ $item['gambar'] }}"
                                         alt="{{ $item['nama'] }}"
                                         loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                         decoding="async"
                                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-[1.03]">
                                @else
                                    <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#008035] via-[#006B2C] to-[#052E16]"></div>
                                @endif

                                {{-- Soft Lower Readability Overlay (Foto tetap dominan & natural) --}}
                                <div class="absolute inset-x-0 bottom-0 h-[50%] bg-gradient-to-t from-[#052E16]/85 via-[#052E16]/35 to-transparent pointer-events-none"></div>
                                <div class="absolute inset-y-0 left-0 w-2/3 bg-gradient-to-r from-[#052E16]/35 via-[#052E16]/10 to-transparent pointer-events-none"></div>

                                {{-- Top Corner: Subtle Slide Number Badge --}}
                                <div class="relative z-10 px-5 sm:px-9 lg:px-12 pt-5 sm:pt-7 flex items-center justify-between">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-black/35 backdrop-blur-md border border-white/20 text-[#FEC700] font-mono text-xs font-extrabold tracking-widest">
                                        {{ $orderStr }}
                                    </span>
                                </div>

                                {{-- Bottom-Left Composition: Kategori -> Nama UMKM & Pemilik -> Tombol Lihat Selengkapnya --}}
                                <div class="relative z-10 px-5 sm:px-9 lg:px-12 pb-6 sm:pb-9 lg:pb-11 pt-12">
                                    <div class="max-w-xl space-y-2.5">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                            {{ $item['kategori'] }}
                                        </span>

                                        <h3 class="pd-display text-2xl sm:text-3xl lg:text-[40px] font-extrabold text-white leading-[1.12] drop-shadow-sm">
                                            {{ $item['nama'] }}
                                        </h3>

                                        @if(!empty($item['pemilik']))
                                            <p class="text-xs sm:text-sm font-semibold text-[#FEC700] inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                <span>{{ $item['pemilik'] }}</span>
                                            </p>
                                        @endif

                                        <div class="pt-1.5">
                                            <a href="{{ $item['url'] }}"
                                               data-fc-cta
                                               aria-label="Lihat UMKM {{ $item['nama'] }}"
                                               onclick="event.stopPropagation()"
                                               class="inline-flex items-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs sm:text-sm font-extrabold transition shadow-lg active:scale-[0.98]">
                                                <span>Lihat Selengkapnya</span>
                                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($featuredUmkms->count() > 1)
                        <button type="button" data-fc-prev aria-label="UMKM sebelumnya"
                                class="hidden sm:inline-flex absolute left-3 lg:left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 lg:w-11 lg:h-11 rounded-full bg-white/90 backdrop-blur-md text-[#008035] border border-[#008035]/15 hover:bg-[#FEC700] hover:text-[#052E16] items-center justify-center transition shadow-md cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <button type="button" data-fc-next aria-label="UMKM berikutnya"
                                class="hidden sm:inline-flex absolute right-3 lg:right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 lg:w-11 lg:h-11 rounded-full bg-white/90 backdrop-blur-md text-[#008035] border border-[#008035]/15 hover:bg-[#FEC700] hover:text-[#052E16] items-center justify-center transition shadow-md cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    @endif
                </div>

                {{-- Empty State for Live Client Search --}}
                <div data-fc-empty class="hidden rounded-2xl bg-white border border-[#008035]/12 p-10 text-center max-w-xl mx-auto my-6 shadow-xs space-y-2">
                    <h3 class="pd-display text-xl font-extrabold text-[#008035]">UMKM tidak ditemukan</h3>
                    <p class="text-sm text-slate-600">Tidak ada UMKM unggulan yang cocok dengan kata kunci tersebut.</p>
                </div>

                {{-- Bottom Minimalist Progress Indicator & Numbering (e.g. 01 / 04) --}}
                @if($featuredUmkms->count() > 1)
                    <div data-fc-controls-bar class="mt-5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <span data-fc-counter-wrap class="font-mono text-xs sm:text-sm font-extrabold text-[#008035] tabular-nums shrink-0">
                                <span data-fc-counter-current>01</span>
                                <span class="text-slate-400 mx-0.5">/</span>
                                <span data-fc-counter-total>{{ str_pad((string) $featuredUmkms->count(), 2, '0', STR_PAD_LEFT) }}</span>
                            </span>

                            <div class="flex-1 max-w-xs h-1.5 rounded-full bg-[#008035]/15 overflow-hidden" aria-hidden="true">
                                <div data-fc-progress class="h-full rounded-full bg-[#008035] transition-all duration-500" style="width: {{ round(100 / $featuredUmkms->count(), 2) }}%;"></div>
                            </div>

                            <div data-fc-dots-wrap class="hidden sm:flex items-center gap-1.5" role="tablist" aria-label="Indikator slide UMKM unggulan">
                                @foreach($featuredUmkms as $idx => $item)
                                    <button type="button"
                                            data-fc-dot="{{ $idx }}"
                                            aria-label="Pilih slide {{ $idx + 1 }}: {{ $item['nama'] }}"
                                            class="h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-7 bg-[#008035]' : 'w-2 bg-[#008035]/25 hover:bg-[#008035]/50' }}">
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex sm:hidden items-center gap-2 shrink-0">
                            <button type="button" data-fc-prev-mobile aria-label="UMKM sebelumnya"
                                    class="w-9 h-9 rounded-full bg-white text-[#008035] border border-[#008035]/20 inline-flex items-center justify-center shadow-xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button type="button" data-fc-next-mobile aria-label="UMKM berikutnya"
                                    class="w-9 h-9 rounded-full bg-white text-[#008035] border border-[#008035]/20 inline-flex items-center justify-center shadow-xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>

<script>
    (function () {
        const section = document.getElementById('produk-unggulan');
        const searchInput = section ? section.querySelector('[data-fc-search]') : null;

        // Live filter for redesigned Category Grid (/umkm?kategori=...)
        const katGrid = document.querySelector('[data-kat-grid]');
        if (katGrid && searchInput) {
            const katCards = Array.from(katGrid.querySelectorAll('[data-kat-card]'));
            const katEmpty = section.querySelector('[data-kat-empty]');
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;
                katCards.forEach((card) => {
                    const match = !q || (card.dataset.katSearchText || '').includes(q);
                    card.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });
                if (katEmpty) katEmpty.classList.toggle('hidden', visibleCount > 0);
            });
        }

        const root = document.querySelector('[data-featured-carousel]');
        if (!root || root.dataset.bound === '1') return;
        root.dataset.bound = '1';

        const viewport = root.querySelector('[data-fc-viewport]');
        const track = root.querySelector('[data-fc-track]');
        const controlsBar = root.querySelector('[data-fc-controls-bar]');
        const allDots = Array.from(root.querySelectorAll('[data-fc-dot]'));
        const prevBtn = root.querySelector('[data-fc-prev]');
        const nextBtn = root.querySelector('[data-fc-next]');
        const prevMobile = root.querySelector('[data-fc-prev-mobile]');
        const nextMobile = root.querySelector('[data-fc-next-mobile]');
        const counterCurrent = root.querySelector('[data-fc-counter-current]');
        const counterTotal = root.querySelector('[data-fc-counter-total]');
        const progressEl = root.querySelector('[data-fc-progress]');
        const emptyEl = root.querySelector('[data-fc-empty]');
        if (!viewport || !track) return;

        const allSlides = Array.from(track.querySelectorAll('[data-fc-item]'));
        if (!allSlides.length) return;

        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let filteredSlides = allSlides.slice();
        let activeIndex = 0;
        let autoplayTimer = null;
        let interactionPauseTimer = null;
        let isHoverPaused = false;
        let isInteractionPaused = false;
        let draggedRecently = false;

        function applyLayout() {
            const total = filteredSlides.length;

            allSlides.forEach((slide) => {
                const visible = filteredSlides.includes(slide);
                slide.classList.toggle('hidden', !visible);
                slide.classList.toggle('md:w-[88%]', total > 1);
                slide.classList.toggle('lg:w-[84%]', total > 1);
                slide.classList.toggle('w-full', true);
            });

            viewport.classList.toggle('hidden', total === 0);
            if (emptyEl) emptyEl.classList.toggle('hidden', total > 0);
            if (prevBtn) prevBtn.classList.toggle('hidden', total <= 1);
            if (nextBtn) nextBtn.classList.toggle('hidden', total <= 1);
            if (controlsBar) controlsBar.classList.toggle('hidden', total <= 1);

            if (total === 0) return;
            if (activeIndex >= total) activeIndex = 0;

            filteredSlides.forEach((slide, idx) => {
                const isActive = idx === activeIndex;
                slide.classList.toggle('scale-100', isActive);
                slide.classList.toggle('opacity-100', isActive);
                slide.classList.toggle('shadow-[0_24px_60px_-16px_rgba(5,46,22,0.32)]', isActive);
                slide.classList.toggle('scale-[0.95]', !isActive);
                slide.classList.toggle('opacity-85', !isActive);
                slide.classList.toggle('shadow-[0_14px_36px_-14px_rgba(5,46,22,0.2)]', !isActive);
            });

            // Horizontal slide positioning: keep active slide focused left, next slide peeking right, no empty trailing gap on last slide
            const targetSlide = filteredSlides[activeIndex];
            const maxScroll = Math.max(0, track.scrollWidth - viewport.clientWidth);
            const rawOffset = Math.min(targetSlide.offsetLeft, maxScroll);
            track.style.transform = `translate3d(-${rawOffset}px, 0, 0)`;

            if (counterCurrent) {
                counterCurrent.textContent = String(activeIndex + 1).padStart(2, '0');
            }
            if (counterTotal) {
                counterTotal.textContent = String(total).padStart(2, '0');
            }
            if (progressEl && total > 0) {
                progressEl.style.width = `${((activeIndex + 1) / total) * 100}%`;
            }

            allDots.forEach((dot, rawIdx) => {
                const matchPos = filteredSlides.indexOf(allSlides[rawIdx]);
                dot.classList.toggle('hidden', matchPos === -1);
                if (matchPos === -1) return;
                const on = matchPos === activeIndex;
                dot.classList.toggle('w-7', on);
                dot.classList.toggle('bg-[#008035]', on);
                dot.classList.toggle('w-2', !on);
                dot.classList.toggle('bg-[#008035]/25', !on);
                dot.setAttribute('aria-selected', on ? 'true' : 'false');
            });
        }

        function goTo(index) {
            const total = filteredSlides.length;
            if (!total) return;
            activeIndex = ((index % total) + total) % total;
            applyLayout();
        }

        function stopAutoplay() {
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        function restartAutoplay() {
            stopAutoplay();
            if (prefersReducedMotion || filteredSlides.length <= 1) return;
            if (isHoverPaused || isInteractionPaused) return;
            autoplayTimer = setInterval(() => {
                goTo(activeIndex + 1);
            }, 5200);
        }

        function pauseTemporarily(ms = 7500) {
            isInteractionPaused = true;
            stopAutoplay();
            if (interactionPauseTimer) clearTimeout(interactionPauseTimer);
            interactionPauseTimer = setTimeout(() => {
                isInteractionPaused = false;
                restartAutoplay();
            }, ms);
        }

        allSlides.forEach((slide) => {
            slide.addEventListener('click', (e) => {
                if (draggedRecently) return;
                if (e.target && e.target.closest('a, button')) return;
                const pos = filteredSlides.indexOf(slide);
                if (pos !== -1 && pos !== activeIndex) {
                    pauseTemporarily();
                    goTo(pos);
                    return;
                }
                const url = slide.dataset.fcUrl;
                if (url) window.location.href = url;
            });
        });

        [prevBtn, prevMobile].forEach((btn) => {
            if (!btn) return;
            btn.addEventListener('click', () => {
                pauseTemporarily();
                goTo(activeIndex - 1);
            });
        });

        [nextBtn, nextMobile].forEach((btn) => {
            if (!btn) return;
            btn.addEventListener('click', () => {
                pauseTemporarily();
                goTo(activeIndex + 1);
            });
        });

        allDots.forEach((dot, rawIdx) => {
            dot.addEventListener('click', () => {
                pauseTemporarily();
                const pos = filteredSlides.indexOf(allSlides[rawIdx]);
                if (pos !== -1) goTo(pos);
            });
        });

        root.addEventListener('mouseenter', () => {
            isHoverPaused = true;
            stopAutoplay();
        });
        root.addEventListener('mouseleave', () => {
            isHoverPaused = false;
            restartAutoplay();
        });
        root.addEventListener('focusin', () => {
            isHoverPaused = true;
            stopAutoplay();
        });
        root.addEventListener('focusout', () => {
            isHoverPaused = false;
            restartAutoplay();
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else {
                restartAutoplay();
            }
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                filteredSlides = allSlides.filter((slide) => {
                    if (!q) return true;
                    return (slide.dataset.fcSearchText || '').includes(q);
                });
                activeIndex = 0;
                pauseTemporarily(6000);
                applyLayout();
                restartAutoplay();
            });
        }

        let startX = null;
        viewport.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            pauseTemporarily();
        }, { passive: true });
        viewport.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) {
                draggedRecently = true;
                setTimeout(() => { draggedRecently = false; }, 120);
                goTo(activeIndex + (dx < 0 ? 1 : -1));
            }
            startX = null;
        }, { passive: true });

        window.addEventListener('resize', applyLayout);
        applyLayout();
        restartAutoplay();
    })();
</script>

@endsection
