@extends('layouts.portal')

@section('title', $mading->judul . ' — Mading Desa')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">
    <a href="{{ route('portal.desa') }}#mading" class="inline-flex items-center text-sm font-semibold text-green-700 hover:text-green-900 mb-6">&larr; Kembali ke Profil &amp; Mading Desa</a>

    <article class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        @if($mading->gambar)
            <img src="{{ asset('storage/' . $mading->gambar) }}" alt="{{ $mading->judul }}" class="w-full max-h-96 object-cover">
        @endif
        <div class="p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 mb-3">
                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 font-semibold">{{ $mading->kategori }}</span>
                <span>{{ $mading->tanggal_terbit?->format('d F Y') }}</span>
                @if($mading->penulis)
                    <span>Oleh: {{ $mading->penulis }}</span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">{{ $mading->judul }}</h1>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $mading->konten }}</div>
        </div>
    </article>
</div>
@endsection
