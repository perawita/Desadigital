@php
    $wysiwygMode = $wysiwygMode ?? false;
    $isFeatured = $isFeatured ?? false;
    $spanClass = $spanClass ?? '';
    $coverUrl = $wisata->resolveCoverUrl();
@endphp

<x-portal-card tag="article" :interactive="true" padding="p-0" data-wy-card :data-wy-draft="($wysiwygMode && !$wisata->is_published) ? '1' : null" class="{{ $spanClass }} group overflow-hidden flex {{ $isFeatured ? 'flex-col lg:flex-row' : 'flex-col' }}">
    {{-- Cover Image Area --}}
    <div class="relative overflow-hidden bg-[#008035] flex-shrink-0 {{ $isFeatured ? 'h-64 sm:h-80 lg:h-auto lg:w-[54%]' : 'h-56 w-full' }}">
        @if($coverUrl)
            <img src="{{ $coverUrl }}"
                 alt="{{ $wisata->nama_wisata }}"
                 class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
            <div class="absolute inset-0 bg-gradient-to-t from-[#008035]/80 via-[#008035]/10 to-transparent"></div>
        @else
            <div class="w-full h-full bg-[#008035] flex items-center justify-center text-white/75 font-medium text-sm">
                Foto belum tersedia
            </div>
        @endif

        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $isFeatured ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white text-[#008035]' }}">
                {{ !empty($wisata->kategori) ? $wisata->kategori : 'Destinasi Desa' }}
            </span>

            @if($wisata->harga_tiket)
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-[#008035]/90 text-[#FEC700] text-[11px] font-mono font-bold tabular-nums">
                    {{ $wisata->harga_tiket }}
                </span>
            @endif
        </div>

        <div class="absolute bottom-3.5 left-4 right-4 flex items-center gap-1.5 text-xs text-white/90">
            <svg class="w-3.5 h-3.5 text-[#FEC700] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="truncate">{{ $wisata->lokasi }}</span>
        </div>
    </div>

    {{-- Content Area --}}
    <div class="p-5 {{ $isFeatured ? 'sm:p-8' : '' }} flex-1 flex flex-col justify-between">
        <div>
            @if($wysiwygMode && !$wisata->is_published)
                <span data-wy-control class="mb-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                    Disembunyikan di Web Publik
                </span>
            @endif
            <h4 class="pd-display {{ $isFeatured ? 'text-2xl sm:text-3xl' : 'text-lg sm:text-xl' }} font-extrabold text-[#008035] leading-snug mb-2">
                {{ $wisata->nama_wisata }}
            </h4>

            @if($wisata->deskripsi)
                <p class="text-sm text-slate-600 leading-relaxed mb-5 {{ $isFeatured ? '' : 'line-clamp-2' }}">
                    {{ \Illuminate\Support\Str::limit(strip_tags($wisata->deskripsi), $isFeatured ? 210 : 120) }}
                </p>
            @endif

            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-600 mb-5">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#006B2C] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium text-[#008035]">{{ $wisata->jam_buka ?: 'Buka setiap hari' }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#006B2C] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="font-medium text-[#008035]">{{ $wisata->pengelola_nama }}</span>
                </span>
            </div>
        </div>

        <div class="pt-4 border-t border-[#008035]/10 flex items-center justify-between gap-3">
            <span class="text-xs font-mono text-slate-600 truncate">
                {{ $wisata->kontak_pengelola ?: 'Wisata Desa' }}
            </span>
            <a href="{{ route('portal.pariwisata.show', $wisata->id_pariwisata) }}"
               target="{{ $wysiwygMode ? '_blank' : '_self' }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-bold transition-colors shrink-0">
                <span>Lihat Detail</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($wysiwygMode)
            <div data-wy-control-bar class="hidden mt-3 pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                <div class="text-[11px] font-bold {{ $wisata->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $wisata->is_published ? '● Tayang' : '○ Draft' }} · NIK: {{ $wisata->pengelola_nik }}
                </div>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button"
                            onclick="openPariwisataDrawer(this)"
                            data-action="{{ route('operator.pariwisata.update', $wisata->id_pariwisata) }}"
                            data-wisata="{{ json_encode($wisata->only(['id_pariwisata', 'id_penduduk', 'nama_wisata', 'kategori', 'pengelola_nama', 'pengelola_nik', 'lokasi', 'kontak_pengelola', 'jam_buka', 'harga_tiket', 'deskripsi', 'galeri', 'is_published'])) }}"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer transition">
                        ✎ Edit
                    </button>
                    <form method="POST" action="{{ route('operator.pariwisata.toggle', $wisata->id_pariwisata) }}" class="inline-flex">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer transition">
                            {{ $wisata->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('operator.pariwisata.destroy', $wisata->id_pariwisata) }}" class="inline-flex" onsubmit="return confirm('Hapus destinasi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-portal-card>
