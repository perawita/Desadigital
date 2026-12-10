@extends('layouts.portal')

@section('title', $pariwisata->nama_wisata . ' — Pariwisata Desa')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-8">
    <a href="{{ route('portal.pariwisata.index') }}" class="inline-flex items-center text-sm font-semibold text-green-700 hover:text-green-900">&larr; Kembali ke Daftar Pariwisata</a>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-3xl font-bold text-gray-900">{{ $pariwisata->nama_wisata }}</h1>
        <div class="grid sm:grid-cols-2 gap-4 mt-4 text-sm text-gray-700">
            <div><span class="font-semibold">Pengelola:</span> {{ $pariwisata->pengelola_nama }}</div>
            <div><span class="font-semibold">Lokasi:</span> {{ $pariwisata->lokasi }}</div>
            @if($pariwisata->kontak_pengelola)
                <div><span class="font-semibold">Kontak Pengelola:</span> {{ $pariwisata->kontak_pengelola }}</div>
            @endif
            @if($pariwisata->jam_buka)
                <div><span class="font-semibold">Jam Buka:</span> {{ $pariwisata->jam_buka }}</div>
            @endif
            @if($pariwisata->harga_tiket)
                <div><span class="font-semibold">Harga Tiket:</span> {{ $pariwisata->harga_tiket }}</div>
            @endif
        </div>
        @if($pariwisata->deskripsi)
            <div class="mt-4 text-gray-700 leading-relaxed whitespace-pre-line">{{ $pariwisata->deskripsi }}</div>
        @endif
    </div>

    @if(!empty($pariwisata->galeri))
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Galeri Pariwisata</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            @foreach($pariwisata->galeri as $foto)
                <img src="{{ asset('storage/' . $foto) }}" alt="Galeri {{ $pariwisata->nama_wisata }}" class="w-full h-48 object-cover rounded-xl border border-gray-200">
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
