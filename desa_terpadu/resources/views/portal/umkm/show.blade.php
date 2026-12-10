@extends('layouts.portal')

@section('title', $umkm->nama_usaha . ' — UMKM Desa')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-8">
    <a href="{{ route('portal.umkm.index') }}" class="inline-flex items-center text-sm font-semibold text-green-700 hover:text-green-900">&larr; Kembali ke Daftar UMKM</a>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                @if($umkm->kategori)
                    <span class="inline-block px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold mb-2">{{ $umkm->kategori }}</span>
                @endif
                <h1 class="text-3xl font-bold text-gray-900">{{ $umkm->nama_usaha }}</h1>
                <p class="text-gray-600 mt-1">Pemilik: <span class="font-semibold text-gray-900">{{ $umkm->pemilik_nama }}</span></p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl px-4 py-3 text-sm">
                <div class="text-xs text-green-700 font-semibold uppercase">Kontak Penjual</div>
                <div class="font-bold text-green-900 text-base">{{ $umkm->kontak_penjual }}</div>
            </div>
        </div>

        <div class="mt-4 text-sm text-gray-700">
            <span class="font-semibold">Lokasi:</span> {{ $umkm->lokasi }}
        </div>

        @if($umkm->deskripsi)
            <div class="mt-4 text-gray-700 leading-relaxed whitespace-pre-line">{{ $umkm->deskripsi }}</div>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Produk yang Dijual</h2>
        @if(empty($umkm->produk))
            <p class="text-sm text-gray-500">Belum ada daftar produk yang ditambahkan.</p>
        @else
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach($umkm->produk as $item)
                    <div class="p-4 rounded-xl border border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-gray-900">{{ $item['nama'] ?? '-' }}</h3>
                            @if(!empty($item['harga']))
                                <span class="text-sm font-bold text-green-700">{{ $item['harga'] }}</span>
                            @endif
                        </div>
                        @if(!empty($item['deskripsi']))
                            <p class="text-sm text-gray-600 mt-1">{{ $item['deskripsi'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if(!empty($umkm->galeri))
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Galeri Penjual</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            @foreach($umkm->galeri as $foto)
                <img src="{{ asset('storage/' . $foto) }}" alt="Galeri {{ $umkm->nama_usaha }}" class="w-full h-48 object-cover rounded-xl border border-gray-200">
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
