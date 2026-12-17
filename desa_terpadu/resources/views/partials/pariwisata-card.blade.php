@php
    $wysiwygMode = $wysiwygMode ?? false;
    $isFeatured = $isFeatured ?? false;
    $spanClass = $spanClass ?? '';
    $coverUrl = $wisata->resolveCoverUrl();
    $galeriItems = $wisata->resolveGaleriItems();
    $fotoCount = count($galeriItems);
    $waUrl = \App\Models\PortalSetting::formatWhatsAppUrl($wisata->kontak_pengelola, "Halo {$wisata->pengelola_nama}, saya ingin menanyakan informasi kunjungan {$wisata->nama_wisata}.");
    $telHref = preg_replace('/[^0-9+]/', '', (string) $wisata->kontak_pengelola);
@endphp

<x-portal-card tag="article" :interactive="true" padding="p-0" data-wy-card :data-wy-draft="($wysiwygMode && !$wisata->is_published) ? '1' : null"
               class="{{ $spanClass }} group rounded-2xl bg-white border border-[#008035]/12 shadow-[0_6px_24px_-8px_rgba(0,128,53,0.10)] hover:shadow-[0_18px_40px_-12px_rgba(0,128,53,0.22)] hover:-translate-y-1 hover:border-[#008035]/35 transition-all duration-300 overflow-hidden flex {{ $isFeatured ? 'flex-col lg:flex-row' : 'flex-col' }}">
    {{-- Cover Image Area --}}
    <div class="relative overflow-hidden bg-[#008035] flex-shrink-0 {{ $isFeatured ? 'h-64 sm:h-80 lg:h-auto lg:w-[52%]' : 'h-60 w-full' }}">
        @if($coverUrl)
            <img src="{{ $coverUrl }}"
                 alt="{{ $wisata->nama_wisata }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-[#052E16]/85 via-[#052E16]/20 to-black/15"></div>
        @else
            <div class="w-full h-full bg-[linear-gradient(135deg,#005A24_0%,#008035_60%,#006B2C_100%)] flex items-center justify-center text-white/80 font-medium text-sm">
                Foto belum tersedia
            </div>
        @endif

        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider shadow-xs whitespace-nowrap shrink-0 max-w-[68%] truncate {{ $isFeatured ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/95 backdrop-blur-sm text-[#008035]' }}">
                {{ !empty($wisata->kategori) ? $wisata->kategori : 'Destinasi Desa' }}
            </span>

            @if($fotoCount > 1)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/55 backdrop-blur-sm text-white text-[11px] font-semibold whitespace-nowrap shrink-0">
                    <svg class="w-3.5 h-3.5 text-[#FEC700] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ $fotoCount }} Foto</span>
                </span>
            @endif
        </div>

        <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 text-xs text-white/95 font-medium truncate">
                <svg class="w-3.5 h-3.5 text-[#FEC700] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="truncate">{{ $wisata->lokasi }}</span>
            </span>
            @if($isFeatured)
                <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FEC700]/20 border border-[#FEC700]/45 text-[10px] font-extrabold uppercase tracking-wider text-[#FEC700] shrink-0">
                    ★ Destinasi Unggulan
                </span>
            @endif
        </div>
    </div>

    {{-- Content Area --}}
    <div class="p-5 {{ $isFeatured ? 'sm:p-8' : '' }} flex-1 flex flex-col justify-between gap-4">
        <div>
            @if($wysiwygMode && !$wisata->is_published)
                <span data-wy-control class="mb-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                    Disembunyikan di Web Publik
                </span>
            @endif
            <a href="{{ route('portal.pariwisata.show', $wisata->id_pariwisata) }}" target="{{ $wysiwygMode ? '_blank' : '_self' }}" class="block focus:outline-none">
                <h4 class="pd-display {{ $isFeatured ? 'text-2xl sm:text-3xl' : 'text-lg sm:text-xl' }} font-extrabold text-[#008035] group-hover:text-[#006B2C] transition-colors leading-snug mb-2">
                    {{ $wisata->nama_wisata }}
                </h4>
            </a>

            @if($wisata->deskripsi)
                <p class="text-sm text-slate-600 leading-relaxed mb-4 {{ $isFeatured ? '' : 'line-clamp-2' }}">
                    {{ \Illuminate\Support\Str::limit(strip_tags($wisata->deskripsi), $isFeatured ? 210 : 120) }}
                </p>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                <div class="flex items-center gap-2 rounded-xl bg-[#F6FBF7] border border-[#008035]/10 px-3 py-2">
                    <svg class="w-4 h-4 text-[#008035] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jam Buka</p>
                        <p class="font-bold text-[#008035] truncate">{{ $wisata->jam_buka ?: 'Buka setiap hari' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 rounded-xl bg-[#F6FBF7] border border-[#008035]/10 px-3 py-2">
                    <svg class="w-4 h-4 text-[#008035] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pengelola</p>
                        <p class="font-bold text-slate-800 truncate">{{ $wisata->pengelola_nama }}</p>
                    </div>
                </div>
                @if($wisata->harga_tiket)
                    <div class="sm:col-span-2 flex items-center justify-between gap-2 rounded-xl bg-[#F6FBF7] border border-[#008035]/12 px-3 py-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="w-4 h-4 text-[#008035] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                            </svg>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tiket</span>
                        </div>
                        <span class="font-bold text-[#008035] tabular-nums truncate">{{ $wisata->harga_tiket }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2.5">
            @if($waUrl)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F6FBF7] hover:bg-[#E3EFE6] border border-[#008035]/15 text-xs font-mono font-bold text-[#008035] transition-colors truncate max-w-[14rem]">
                    <svg class="w-3.5 h-3.5 text-[#006B2C] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span class="truncate">{{ $wisata->kontak_pengelola }}</span>
                </a>
            @elseif(filled($wisata->kontak_pengelola))
                <a href="tel:{{ $telHref }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F6FBF7] border border-[#008035]/15 text-xs font-mono font-semibold text-[#008035] truncate">
                    {{ $wisata->kontak_pengelola }}
                </a>
            @else
                <span class="text-xs font-medium text-slate-500 truncate">Wisata Resmi Desa</span>
            @endif

            <a href="{{ route('portal.pariwisata.show', $wisata->id_pariwisata) }}"
               target="{{ $wysiwygMode ? '_blank' : '_self' }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition shadow-2xs shrink-0">
                <span>Lihat Detail</span>
                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($wysiwygMode)
            <div data-wy-control-bar class="hidden pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                <div class="text-[11px] font-bold {{ $wisata->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $wisata->is_published ? '● Tayang' : '○ Draft' }} · NIK: {{ $wisata->pengelola_nik }}
                </div>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button"
                            onclick="openPariwisataDrawer(this)"
                            data-action="{{ route('operator.pariwisata.update', $wisata->id_pariwisata) }}"
                            data-wisata="{{ json_encode($wisata->only(['id_pariwisata', 'id_penduduk', 'nama_wisata', 'kategori', 'pengelola_nama', 'pengelola_nik', 'lokasi', 'kontak_pengelola', 'jam_buka', 'harga_tiket', 'deskripsi_singkat', 'deskripsi', 'sejarah', 'daya_tarik', 'fasilitas', 'video_url', 'latitude', 'longitude', 'galeri', 'is_published'])) }}"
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