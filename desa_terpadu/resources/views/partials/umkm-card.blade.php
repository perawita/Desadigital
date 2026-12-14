@php
    $wysiwygMode = $wysiwygMode ?? false;
    $isFeatured = $isFeatured ?? false;
    $spanClass = $spanClass ?? '';
    $coverUrl = $umkm->resolveCoverUrl();
    $produkList = is_array($umkm->produk) ? array_slice($umkm->produk, 0, $isFeatured ? 3 : 2) : [];
@endphp

<x-portal-card tag="article" :interactive="true" padding="p-0" data-wy-card :data-wy-draft="($wysiwygMode && !$umkm->is_published) ? '1' : null" class="{{ $spanClass }} group overflow-hidden flex {{ $isFeatured ? 'flex-col lg:flex-row' : 'flex-col' }}">
    {{-- Cover Image Area --}}
    <div class="relative overflow-hidden bg-[#008035] flex-shrink-0 {{ $isFeatured ? 'h-60 sm:h-72 lg:h-auto lg:w-[44%]' : 'h-52 w-full' }}">
        @if($coverUrl)
            <img src="{{ $coverUrl }}"
                 alt="{{ $umkm->nama_usaha }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-[#005A24]/75 via-[#008035]/15 to-black/15"></div>
        @else
            <div class="w-full h-full bg-[linear-gradient(135deg,#005A24_0%,#008035_60%,#006B2C_100%)] flex items-center justify-center text-white/90 font-semibold text-sm">
                Galeri UMKM
            </div>
        @endif

        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
            @if($umkm->kategori)
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider shadow-xs {{ $isFeatured ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/95 backdrop-blur-xs text-[#008035]' }}">
                    {{ $umkm->kategori }}
                </span>
            @else
                <span></span>
            @endif
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-black/50 backdrop-blur-xs text-white text-[11px] font-mono font-semibold">
                <span>{{ count($umkm->produk ?? []) }} Produk</span>
            </span>
        </div>

        @if($isFeatured)
            <div class="hidden lg:block absolute bottom-4 left-4 right-4">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#FEC700]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FEC700]"></span>
                    <span>UMKM Unggulan Desa</span>
                </span>
            </div>
        @endif
    </div>

    {{-- Content Area --}}
    <div class="p-5 {{ $isFeatured ? 'sm:p-7' : '' }} flex-1 flex flex-col justify-between">
        <div>
            <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                <div>
                    @if($wysiwygMode && !$umkm->is_published)
                        <span data-wy-control class="mb-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                            Disembunyikan di Web Publik
                        </span>
                    @endif
                    <h4 class="{{ $isFeatured ? 'text-xl sm:text-2xl' : 'text-lg' }} font-extrabold text-[#008035] group-hover:text-[#006B2C] transition-colors leading-snug">
                        {{ $umkm->nama_usaha }}
                    </h4>
                </div>
            </div>

            @if($umkm->deskripsi)
                <p class="text-sm text-slate-600 leading-relaxed {{ $isFeatured ? 'mb-4' : 'mb-3 line-clamp-2' }}">
                    {{ \Illuminate\Support\Str::limit(strip_tags($umkm->deskripsi), $isFeatured ? 185 : 105) }}
                </p>
            @endif

            {{-- Meta Info --}}
            <div class="space-y-1.5 text-xs sm:text-sm text-slate-600 mb-4">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#006B2C] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Pemilik: <strong class="font-semibold text-slate-800">{{ $umkm->pemilik_nama }}</strong></span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-[#006B2C] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="line-clamp-1">{{ $umkm->lokasi }}</span>
                </div>
            </div>

            {{-- Product Chips Preview --}}
            @if(!empty($produkList))
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($produkList as $prod)
                        @php
                            $rawHarga = $prod['harga'] ?? '';
                            $hargaLabel = is_numeric($rawHarga) ? ('Rp ' . number_format((int) $rawHarga, 0, ',', '.')) : $rawHarga;
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F6FBF7] border border-slate-200/90 text-xs text-slate-700">
                            <span class="font-medium text-slate-800">{{ $prod['nama'] ?? 'Produk' }}</span>
                            @if($hargaLabel)
                                <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $hargaLabel }}</span>
                            @endif
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F6FBF7] border border-slate-200/80 text-xs font-mono font-semibold text-[#008035]">
                <svg class="w-3.5 h-3.5 text-[#006B2C]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>{{ $umkm->kontak_penjual }}</span>
            </span>

            <a href="{{ route('portal.umkm.show', $umkm->id_umkm) }}" target="{{ $wysiwygMode ? '_blank' : '_self' }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-bold transition shadow-2xs">
                <span>Lihat Detail</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($wysiwygMode)
            <div data-wy-control-bar class="hidden mt-3 pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                <div class="text-[11px] font-bold {{ $umkm->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $umkm->is_published ? '● Tayang' : '○ Draft' }} · NIK: {{ $umkm->pemilik_nik }}
                </div>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button"
                            onclick="openUmkmDrawer(this)"
                            data-action="{{ route('operator.umkm.update', $umkm->id_umkm) }}"
                            data-umkm="{{ json_encode($umkm->only(['id_umkm', 'id_penduduk', 'nama_usaha', 'kategori', 'pemilik_nama', 'pemilik_nik', 'lokasi', 'kontak_penjual', 'deskripsi', 'produk', 'galeri', 'is_published'])) }}"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer transition">
                        ✎ Edit
                    </button>
                    <form method="POST" action="{{ route('operator.umkm.toggle', $umkm->id_umkm) }}" class="inline-flex">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer transition">
                            {{ $umkm->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('operator.umkm.destroy', $umkm->id_umkm) }}" class="inline-flex" onsubmit="return confirm('Hapus UMKM ini?')">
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
