@extends('layouts.portal')

@section('title', $pariwisata->nama_wisata . ' — Pariwisata Desa')

@section('content')
@php
    $coverUrl = $pariwisata->resolveCoverUrl();
    $galeriItems = $pariwisata->resolveGaleriItems();
    $telHref = preg_replace('/[^0-9+]/', '', (string) $pariwisata->kontak_pengelola);
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-8">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('portal.pariwisata.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-green-800 hover:text-green-950 transition">
            <span>&larr;</span>
            <span>Kembali ke Daftar Pariwisata</span>
        </a>
        <a href="{{ route('portal') }}#pariwisata-desa" class="text-xs sm:text-sm font-medium text-slate-500 hover:text-green-800 transition">
            Beranda Pariwisata
        </a>
    </div>

    {{-- Hero Cover Destinasi --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="relative h-64 sm:h-80 lg:h-96 bg-green-950">
            @if($coverUrl)
                <img src="{{ $coverUrl }}" alt="{{ $pariwisata->nama_wisata }}" class="w-full h-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-green-950/90 via-green-950/35 to-black/20"></div>

            <div class="absolute top-4 left-4 right-4 sm:top-6 sm:left-6 sm:right-6 flex flex-wrap items-center justify-between gap-2">
                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-yellow-400 text-green-950 text-xs font-bold uppercase tracking-wider shadow">
                    {{ $pariwisata->kategori ?: 'Destinasi Wisata' }}
                </span>

                @if($pariwisata->harga_tiket)
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-green-900/90 backdrop-blur-sm text-yellow-300 border border-yellow-400/30 text-xs font-bold shadow">
                        Tiket: {{ $pariwisata->harga_tiket }}
                    </span>
                @endif
            </div>

            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-tight drop-shadow-sm">
                        {{ $pariwisata->nama_wisata }}
                    </h1>
                    <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs sm:text-sm text-green-100/95">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Pengelola: <strong class="text-white">{{ $pariwisata->pengelola_nama }}</strong></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $pariwisata->lokasi }}</span>
                        </span>
                    </div>
                </div>

                @if($pariwisata->kontak_pengelola)
                    <a href="tel:{{ $telHref }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-green-950 font-bold text-sm shadow-lg transition self-start lg:self-auto">
                        <span>&#128222;</span>
                        <span>Info: {{ $pariwisata->kontak_pengelola }}</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 rounded-xl bg-green-50/70 border border-green-100">
                    <div class="text-xs font-bold text-green-800 uppercase tracking-wider">Pengelola</div>
                    <div class="font-semibold text-slate-900 mt-1 text-sm">{{ $pariwisata->pengelola_nama }}</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Lokasi</div>
                    <div class="font-semibold text-slate-900 mt-1 text-sm">{{ $pariwisata->lokasi }}</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jam Buka</div>
                    <div class="font-semibold text-slate-900 mt-1 text-sm">{{ $pariwisata->jam_buka ?: 'Buka setiap hari' }}</div>
                </div>
                <div class="p-4 rounded-xl bg-yellow-50/80 border border-yellow-200/80">
                    <div class="text-xs font-bold text-yellow-900 uppercase tracking-wider">Harga Tiket</div>
                    <div class="font-bold text-slate-900 mt-1 text-sm">{{ $pariwisata->harga_tiket ?: 'Gratis / Sukarela' }}</div>
                </div>
            </div>

            @if($pariwisata->deskripsi)
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-green-800 mb-2">Deskripsi Destinasi</h2>
                    <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $pariwisata->deskripsi }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- Galeri Pariwisata (Bento + Lightbox) --}}
    @include('partials.detail-gallery', [
        'photos' => $galeriItems,
        'sectionTitle' => 'Galeri ' . $pariwisata->nama_wisata,
        'sectionSubtitle' => 'Klik foto untuk melihat panorama destinasi dalam ukuran penuh.',
    ])
</div>
@endsection
