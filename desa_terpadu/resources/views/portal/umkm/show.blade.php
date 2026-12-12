@extends('layouts.portal')

@section('title', $umkm->nama_usaha . ' — UMKM Desa')

@section('content')
@php
    $coverUrl = $umkm->resolveCoverUrl();
    $galeriItems = $umkm->resolveGaleriItems();
    $telHref = preg_replace('/[^0-9+]/', '', (string) $umkm->kontak_penjual);
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-8">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('portal.umkm.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-green-800 hover:text-green-950 transition">
            <span>&larr;</span>
            <span>Kembali ke Daftar UMKM</span>
        </a>
        <a href="{{ route('portal') }}#umkm-desa" class="text-xs sm:text-sm font-medium text-slate-500 hover:text-green-800 transition">
            Beranda UMKM
        </a>
    </div>

    {{-- Hero Cover Card --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="relative h-64 sm:h-80 lg:h-96 bg-green-950">
            @if($coverUrl)
                <img src="{{ $coverUrl }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-green-950/90 via-green-950/35 to-black/20"></div>

            <div class="absolute top-4 left-4 right-4 sm:top-6 sm:left-6 sm:right-6 flex flex-wrap items-center justify-between gap-2">
                @if($umkm->kategori)
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-yellow-400 text-green-950 text-xs font-bold uppercase tracking-wider shadow">
                        {{ $umkm->kategori }}
                    </span>
                @else
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-yellow-400 text-green-950 text-xs font-bold uppercase tracking-wider shadow">
                        UMKM Desa
                    </span>
                @endif

                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/45 backdrop-blur-sm text-white text-xs font-semibold">
                    <span>{{ count($umkm->produk ?? []) }} Produk Tersedia</span>
                </span>
            </div>

            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-tight drop-shadow-sm">
                        {{ $umkm->nama_usaha }}
                    </h1>
                    <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs sm:text-sm text-green-100/95">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Pemilik: <strong class="text-white">{{ $umkm->pemilik_nama }}</strong></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $umkm->lokasi }}</span>
                        </span>
                    </div>
                </div>

                @if($umkm->kontak_penjual)
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="tel:{{ $telHref }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-green-950 font-bold text-sm shadow-lg transition">
                            <span>&#128222;</span>
                            <span>Hubungi: {{ $umkm->kontak_penjual }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($umkm->deskripsi)
            <div class="p-6 sm:p-8 bg-white">
                <h2 class="text-xs font-bold uppercase tracking-wider text-green-800 mb-2">Tentang Usaha</h2>
                <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $umkm->deskripsi }}</div>
            </div>
        @endif
    </div>

    {{-- Produk yang Dijual --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6 pb-4 border-b border-slate-100">
            <div>
                <span class="inline-block bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full border border-green-200 mb-2">Katalog</span>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Produk yang Dijual</h2>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ count($umkm->produk ?? []) }} Item</span>
        </div>

        @if(empty($umkm->produk))
            <p class="text-sm text-slate-500">Belum ada daftar produk yang ditambahkan.</p>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($umkm->produk as $item)
                    @php
                        $rawHarga = $item['harga'] ?? '';
                        $hargaLabel = is_numeric($rawHarga) ? ('Rp ' . number_format((int) $rawHarga, 0, ',', '.')) : $rawHarga;
                    @endphp
                    <div class="p-5 rounded-2xl border border-slate-200/80 bg-gradient-to-br from-slate-50 to-green-50/40 hover:border-green-300 hover:shadow-sm transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $item['nama'] ?? '-' }}</h3>
                                @if($hargaLabel)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-bold whitespace-nowrap tabular-nums">
                                        {{ $hargaLabel }}
                                    </span>
                                @endif
                            </div>
                            @if(!empty($item['deskripsi']))
                                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $item['deskripsi'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Galeri Penjual (Bento + Lightbox) --}}
    @include('partials.detail-gallery', [
        'photos' => $galeriItems,
        'sectionTitle' => 'Galeri ' . $umkm->nama_usaha,
        'sectionSubtitle' => 'Klik foto untuk melihat tampilan penuh produk dan tempat usaha.',
    ])
</div>
@endsection
