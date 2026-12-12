@extends('layouts.portal')

@section('title', $mading->judul . ' — Mading Desa')

@section('content')
<div class="py-10" style="background: linear-gradient(180deg, #faf6ee 0%, #f4ede0 100%);">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <a href="{{ route('portal.mading.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-green-800 hover:text-green-950 mb-6 transition-colors duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Story Wall Mading Desa</span>
        </a>

        <article class="relative bg-white rounded-xl border border-amber-200/90 overflow-hidden shadow-md">
            <span class="hidden sm:block absolute -top-2.5 left-1/2 -translate-x-1/2 w-5 h-5 rounded-full bg-yellow-400 border-2 border-green-900 shadow" aria-hidden="true"></span>
            @if(!empty($mading->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($mading->gambar))
                <img src="{{ asset('storage/' . $mading->gambar) }}" alt="{{ $mading->judul }}" class="w-full max-h-96 object-cover border-b border-amber-200/80">
            @endif
            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2.5 text-xs text-slate-500 mb-4 pb-4 border-b border-slate-100">
                    <span class="px-2.5 py-0.5 rounded-md bg-green-50 text-green-800 border border-green-200 font-semibold">{{ $mading->kategori }}</span>
                    <span class="tabular-nums">{{ $mading->tanggal_terbit?->format('d F Y') }}</span>
                    @if($mading->penulis)
                        <span>&middot; Oleh <strong class="font-medium text-slate-700">{{ $mading->penulis }}</strong></span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight mb-5">{{ $mading->judul }}</h1>
                @if($mading->ringkasan)
                    <p class="text-sm sm:text-base text-slate-700 bg-amber-50/70 border border-amber-200/80 rounded-lg p-4 mb-6 leading-relaxed">
                        {{ $mading->ringkasan }}
                    </p>
                @endif
                <div class="text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $mading->konten }}</div>
            </div>
        </article>
    </div>
</div>
@endsection
