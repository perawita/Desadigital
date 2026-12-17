@php
    $wysiwygMode = $wysiwygMode ?? false;
    $isFeatured = $isFeatured ?? false;
    $spanClass = $spanClass ?? '';
    $coverUrl = $umkm->resolveCoverUrl();
    $galeriItems = $umkm->resolveGaleriItems();
    $fotoCount = count($galeriItems);
    $allProduk = is_array($umkm->produk) ? $umkm->produk : [];
    $produkTotal = count($allProduk);
    $produkList = array_slice($allProduk, 0, $isFeatured ? 3 : 2);
    $produkSisa = max(0, $produkTotal - count($produkList));
    $waUrl = \App\Models\PortalSetting::formatWhatsAppUrl($umkm->kontak_penjual, "Halo {$umkm->pemilik_nama}, saya ingin bertanya tentang produk dari {$umkm->nama_usaha}.");
    $telHref = preg_replace('/[^0-9+]/', '', (string) $umkm->kontak_penjual);
    $pemilikInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim((string) $umkm->pemilik_nama), 0, 1)) ?: 'U';
@endphp

<x-portal-card tag="article" :interactive="true" padding="p-0" data-wy-card :data-wy-draft="($wysiwygMode && !$umkm->is_published) ? '1' : null"
               class="{{ $spanClass }} group rounded-2xl bg-white border border-[#008035]/12 shadow-[0_6px_24px_-8px_rgba(0,128,53,0.10)] hover:shadow-[0_18px_40px_-12px_rgba(0,128,53,0.22)] hover:-translate-y-1 hover:border-[#008035]/35 transition-all duration-300 overflow-hidden flex {{ $isFeatured ? 'flex-col lg:flex-row' : 'flex-col' }}">
    {{-- Cover Image Area --}}
    <div class="relative overflow-hidden bg-[#008035] flex-shrink-0 {{ $isFeatured ? 'h-64 sm:h-72 lg:h-auto lg:w-[46%]' : 'h-56 w-full' }}">
        @if($coverUrl)
            <img src="{{ $coverUrl }}"
                 alt="{{ $umkm->nama_usaha }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
            <div class="absolute inset-0 bg-gradient-to-t from-[#052E16]/85 via-[#052E16]/20 to-black/15"></div>
        @else
            <div class="w-full h-full bg-[linear-gradient(135deg,#005A24_0%,#008035_60%,#006B2C_100%)] flex items-center justify-center text-white/90 font-semibold text-sm">
                Galeri UMKM
            </div>
        @endif

        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
            @if($umkm->kategori)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider shadow-xs whitespace-nowrap shrink-0 max-w-[55%] truncate {{ $isFeatured ? 'bg-[#FEC700] text-[#052E16]' : 'bg-white/95 backdrop-blur-sm text-[#008035]' }}">
                    {{ $umkm->kategori }}
                </span>
            @else
                <span></span>
            @endif
            <div class="inline-flex items-center gap-1.5 shrink-0">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/55 backdrop-blur-sm text-white text-[11px] font-mono font-semibold whitespace-nowrap">
                    <span>{{ $produkTotal }} Produk</span>
                </span>
                @if($fotoCount > 1)
                    <span class="hidden sm:inline-flex items-center gap-1 px-2 py-1 rounded-full bg-white/15 backdrop-blur-sm text-white text-[11px] font-mono font-semibold whitespace-nowrap">
                        {{ $fotoCount }} Foto
                    </span>
                @endif
            </div>
        </div>

        <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 text-xs text-white/95 font-medium truncate">
                <svg class="w-3.5 h-3.5 text-[#FEC700] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="truncate">{{ $umkm->lokasi }}</span>
            </span>
            @if($isFeatured)
                <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FEC700]/20 border border-[#FEC700]/45 text-[10px] font-extrabold uppercase tracking-wider text-[#FEC700] shrink-0">
                    ★ Unggulan
                </span>
            @endif
        </div>
    </div>

    {{-- Content Area --}}
    <div class="p-5 {{ $isFeatured ? 'sm:p-7' : '' }} flex-1 flex flex-col justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                <div>
                    @if($wysiwygMode && !$umkm->is_published)
                        <span data-wy-control class="mb-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                            Disembunyikan di Web Publik
                        </span>
                    @endif
                    <a href="{{ route('portal.umkm.show', $umkm->id_umkm) }}" target="{{ $wysiwygMode ? '_blank' : '_self' }}" class="block focus:outline-none">
                        <h4 class="pd-display {{ $isFeatured ? 'text-xl sm:text-2xl' : 'text-lg' }} font-extrabold text-[#008035] group-hover:text-[#006B2C] transition-colors leading-snug">
                            {{ $umkm->nama_usaha }}
                        </h4>
                    </a>
                </div>
            </div>

            @if($umkm->deskripsi)
                <p class="text-sm text-slate-600 leading-relaxed {{ $isFeatured ? 'mb-4' : 'mb-3.5 line-clamp-2' }}">
                    {{ \Illuminate\Support\Str::limit(strip_tags($umkm->deskripsi), $isFeatured ? 190 : 105) }}
                </p>
            @endif

            {{-- Seller Pill --}}
            <div class="flex items-center gap-2.5 py-2 px-3 rounded-xl bg-[#F6FBF7] border border-[#008035]/10 mb-3.5">
                <span class="w-7 h-7 rounded-full bg-[#008035] text-[#FEC700] text-xs font-extrabold inline-flex items-center justify-center shrink-0">
                    {{ $pemilikInitial }}
                </span>
                <div class="min-w-0 text-xs">
                    <span class="text-slate-400">Pelaku Usaha:</span>
                    <strong class="font-bold text-slate-800 truncate">{{ $umkm->pemilik_nama }}</strong>
                </div>
            </div>

            {{-- Product Chips Preview --}}
            @if(!empty($produkList))
                <div class="flex flex-wrap gap-1.5">
                    @foreach($produkList as $prod)
                        @php
                            $rawHarga = $prod['harga'] ?? '';
                            $hargaLabel = is_numeric($rawHarga) ? ('Rp ' . number_format((int) $rawHarga, 0, ',', '.')) : $rawHarga;
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-[#008035]/15 text-xs text-slate-700 shadow-2xs">
                            <span class="font-semibold text-slate-800">{{ $prod['nama'] ?? 'Produk' }}</span>
                            @if($hargaLabel)
                                <span class="font-mono font-extrabold text-[#008035] tabular-nums">{{ $hargaLabel }}</span>
                            @endif
                        </span>
                    @endforeach
                    @if($produkSisa > 0)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FEC700]/25 text-[#052E16] text-xs font-bold">
                            +{{ $produkSisa }} lainnya
                        </span>
                    @endif
                </div>
            @endif
        </div>

        <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2.5">
            @if($waUrl)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F6FBF7] hover:bg-[#E3EFE6] border border-[#008035]/15 text-xs font-mono font-bold text-[#008035] transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#006B2C]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>{{ $umkm->kontak_penjual }}</span>
                </a>
            @else
                <a href="tel:{{ $telHref }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F6FBF7] border border-[#008035]/15 text-xs font-mono font-semibold text-[#008035]">
                    <span>{{ $umkm->kontak_penjual }}</span>
                </a>
            @endif

            <a href="{{ route('portal.umkm.show', $umkm->id_umkm) }}" target="{{ $wysiwygMode ? '_blank' : '_self' }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold transition shadow-2xs">
                <span>Lihat Detail</span>
                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($wysiwygMode)
            <div data-wy-control-bar class="hidden pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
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
