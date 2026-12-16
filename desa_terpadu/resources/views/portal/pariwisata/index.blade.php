@extends('layouts.portal')

@section('title', 'Pariwisata Desa — ' . $portal->nama_desa)

@section('content')
@php
    $wisataHdr         = $portal->getPageHeader('pariwisata');
    $heroDestinations  = ($heroDestinations ?? collect())->values();
    $kategoris         = $kategoris ?? collect();
    $kategori          = $kategori ?? '';
    $sort              = $sort ?? 'terbaru';
    $adaFilter         = filled($search) || filled($kategori);
    $wisataJumlah      = method_exists($pariwisatas, 'total') ? $pariwisatas->total() : $pariwisatas->count();
    $rawNamaDesa       = trim((string) ($portal->nama_desa ?? ''));
    $displayNamaDesa   = ($rawNamaDesa === '' || strcasecmp($rawNamaDesa, 'Desa Digital') === 0) ? 'Desa Karombo' : $rawNamaDesa;
@endphp

@include('partials._pariwisata_hero_showcase', [
    'portal'           => $portal,
    'heroDestinations' => $heroDestinations,
    'wisataHdr'        => $wisataHdr,
    'inEditor'         => false,
])

<section id="daftar-wisata" class="bg-white border-b border-[#008035]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="pd-display text-xl sm:text-2xl font-extrabold text-[#008035]">{{ $wisataHdr['title'] ?: ('Pariwisata ' . $displayNamaDesa) }}</h2>
                @if(filled($wisataHdr['description']))
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5">{{ $wisataHdr['description'] }}</p>
                @endif
            </div>
            <a href="{{ route('portal.umkm.index') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#008035] hover:underline">
                <span>{{ $wisataHdr['aside_title'] ?: 'Lihat UMKM Desa' }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
        <form method="GET" action="{{ route('portal.pariwisata.index') }}#daftar-wisata" class="flex flex-wrap items-center gap-3">
            @if(filled($kategori))
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <div class="w-full sm:w-96">
                <x-portal-search-field
                    id="pariwisata-search"
                    name="q"
                    :value="$search"
                    placeholder="Cari nama wisata, pengelola, atau lokasi..."
                    aria-label="Cari destinasi pariwisata"
                    surface="light"
                />
            </div>
            <button type="submit" class="h-11 px-6 rounded-xl bg-[#008035] text-[#FEC700] font-extrabold text-sm hover:bg-[#006B2C] transition cursor-pointer">
                Cari Wisata
            </button>
            @if($adaFilter)
                <a href="{{ route('portal.pariwisata.index') }}#daftar-wisata"
                   class="text-xs sm:text-sm font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035]">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>
</section>

@include('partials.potensi-filter-bar', [
    'kategoris'  => $kategoris,
    'kategori'   => $kategori,
    'search'     => $search,
    'sort'       => $sort,
    'routeName'  => 'portal.pariwisata.index',
    'labelSemua' => 'Semua Destinasi',
    'navAria'    => 'Kategori Pariwisata',
])

<div class="bg-[#F6FBF7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 mb-8">
            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] leading-none">
                    {{ number_format($wisataJumlah, 0, ',', '.') }} destinasi wisata
                </h2>
                @if(filled($kategori))
                    <span class="px-3 py-1 rounded-full bg-[#008035]/10 text-[#006B2C] text-xs font-extrabold">{{ $kategori }}</span>
                @endif
            </div>
        </div>

        @if($pariwisatas->isEmpty())
            <div class="bg-white rounded-2xl border border-[#008035]/12 p-10 sm:p-14 text-center max-w-2xl mx-auto shadow-xs space-y-3">
                <h3 class="pd-display text-2xl font-extrabold text-[#008035]">
                    {{ $adaFilter ? 'Tidak ada destinasi yang cocok' : 'Belum ada destinasi pariwisata' }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $adaFilter ? 'Coba kata kunci lain atau pilih kategori wisata lainnya.' : 'Destinasi wisata desa akan tampil di sini setelah dipublikasikan oleh pengelola.' }}
                </p>
                @if($adaFilter)
                    <div class="pt-2">
                        <a href="{{ route('portal.pariwisata.index') }}" class="inline-flex h-10 items-center px-5 rounded-xl bg-[#008035] text-[#FEC700] text-xs font-extrabold hover:bg-[#006B2C] transition">
                            Tampilkan semua destinasi
                        </a>
                    </div>
                @endif
            </div>
        @else
            @php $wisataTotal = $pariwisatas->count(); @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
                @foreach($pariwisatas as $idx => $wisata)
                    @php
                        $isFeaturedWisata = $idx === 0 && $pariwisatas->currentPage() === 1 && ($wisataTotal === 1 || $wisataTotal === 3 || $wisataTotal === 4 || $wisataTotal === 5);
                        if ($isFeaturedWisata) {
                            $wisataSpan = 'md:col-span-2 lg:col-span-12';
                        } elseif ($wisataTotal === 2 || ($wisataTotal === 3 && $idx > 0)) {
                            $wisataSpan = 'lg:col-span-6';
                        } else {
                            $wisataSpan = 'lg:col-span-4';
                        }
                    @endphp
                    @include('partials.pariwisata-card', [
                        'wisata' => $wisata,
                        'isFeatured' => $isFeaturedWisata,
                        'spanClass' => $wisataSpan,
                    ])
                @endforeach
            </div>
            @if(method_exists($pariwisatas, 'hasPages') && $pariwisatas->hasPages())
                <div class="mt-10 pt-6 border-t border-[#008035]/15">{{ $pariwisatas->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
