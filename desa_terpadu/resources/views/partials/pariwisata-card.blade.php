@php
    $isFeatured = $isFeatured ?? false;
    $spanClass = $spanClass ?? '';
    $coverUrl = $wisata->resolveCoverUrl();
@endphp

<article class="{{ $spanClass }} group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-green-300 transition-all duration-300 flex {{ $isFeatured ? 'flex-col lg:flex-row' : 'flex-col' }}">
    {{-- Cover Image Area --}}
    <div class="relative overflow-hidden bg-green-950 flex-shrink-0 {{ $isFeatured ? 'h-64 sm:h-80 lg:h-auto lg:w-[54%]' : 'h-56 w-full' }}">
        @if($coverUrl)
            <img src="{{ $coverUrl }}"
                 alt="{{ $wisata->nama_wisata }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-green-950/85 via-green-950/20 to-black/15"></div>
        @else
            <div class="w-full h-full bg-gradient-to-br from-green-800 to-green-950 flex items-center justify-center text-white/90 font-semibold text-sm">
                Galeri Pariwisata
            </div>
        @endif

        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
            @if(!empty($wisata->kategori))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider shadow-sm {{ $isFeatured ? 'bg-yellow-400 text-green-950' : 'bg-white/95 backdrop-blur-sm text-green-900' }}">
                    {{ $wisata->kategori }}
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider shadow-sm bg-yellow-400 text-green-950">
                    Destinasi Desa
                </span>
            @endif

            @if($wisata->harga_tiket)
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-900/90 backdrop-blur-sm text-yellow-300 border border-yellow-400/30 text-[11px] font-bold shadow-sm">
                    {{ $wisata->harga_tiket }}
                </span>
            @endif
        </div>

        <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-2 text-xs text-white/90">
            <span class="inline-flex items-center gap-1.5 font-medium truncate">
                <svg class="w-3.5 h-3.5 text-yellow-300 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="truncate">{{ $wisata->lokasi }}</span>
            </span>
        </div>
    </div>

    {{-- Content Area --}}
    <div class="p-5 {{ $isFeatured ? 'sm:p-7' : '' }} flex-1 flex flex-col justify-between">
        <div>
            @if($isFeatured)
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-green-800 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                    <span>Destinasi Pilihan</span>
                </span>
            @endif

            <h4 class="{{ $isFeatured ? 'text-xl sm:text-2xl' : 'text-lg sm:text-xl' }} font-bold text-slate-900 group-hover:text-green-800 transition-colors leading-snug mb-2">
                {{ $wisata->nama_wisata }}
            </h4>

            @if($wisata->deskripsi)
                <p class="text-sm text-slate-600 leading-relaxed mb-4 {{ $isFeatured ? '' : 'line-clamp-2' }}">
                    {{ \Illuminate\Support\Str::limit(strip_tags($wisata->deskripsi), $isFeatured ? 210 : 120) }}
                </p>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs text-slate-600 mb-4">
                <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                    <svg class="w-4 h-4 text-green-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium text-slate-800 truncate">{{ $wisata->jam_buka ?: 'Buka setiap hari' }}</span>
                </div>
                <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                    <svg class="w-4 h-4 text-green-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="font-medium text-slate-800 truncate">{{ $wisata->pengelola_nama }}</span>
                </div>
            </div>
        </div>

        <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
            <span class="text-xs font-semibold text-green-800">
                {{ $wisata->kontak_pengelola ? ('Info: ' . $wisata->kontak_pengelola) : 'Wisata Terkelola Desa' }}
            </span>
            <a href="{{ route('portal.pariwisata.show', $wisata->id_pariwisata) }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-green-800 hover:bg-green-900 text-white text-xs font-bold transition shadow-sm">
                <span>Lihat Detail</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</article>
