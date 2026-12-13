@extends('layouts.portal')

@section('title', $mading->judul . ' — Mading Desa')

@section('content')
<div class="bg-slate-50 py-12 sm:py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
        <a href="{{ route('portal.mading.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#07352D] hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0C4D41] focus-visible:ring-offset-2 rounded-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Mading Desa</span>
        </a>

        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @if(!empty($mading->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($mading->gambar))
                <img src="{{ asset('storage/' . $mading->gambar) }}" alt="{{ $mading->judul }}" class="w-full aspect-[16/7] object-cover">
            @endif
            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs text-slate-500 mb-5 pb-4 border-b border-[#07352D]/10">
                    @if($mading->kategori)
                        <span class="rounded-full bg-emerald-50 px-3 py-1 font-bold text-[#0C4D41]">{{ $mading->kategori }}</span>
                    @endif
                    @if($mading->tanggal_terbit)
                        <span class="tabular-nums">{{ $mading->tanggal_terbit->format('d F Y') }}</span>
                    @endif
                    @if($mading->penulis)
                        <span class="text-slate-300" aria-hidden="true">&middot;</span>
                        <span>{{ $mading->penulis }}</span>
                    @endif
                </div>

                <h1 class="pd-display text-3xl sm:text-4xl font-extrabold text-[#07352D] leading-[1.08] mb-6">{{ $mading->judul }}</h1>

                @if($mading->ringkasan)
                    <p class="border-l-4 border-[#A5CE58] pl-5 py-1 text-base sm:text-lg font-medium text-[#07352D] leading-relaxed mb-7">
                        {{ $mading->ringkasan }}
                    </p>
                @endif

                <div class="text-[15px] text-slate-700 leading-[1.8] whitespace-pre-line">{{ $mading->konten }}</div>
            </div>
        </article>
    </div>
</div>
@endsection
