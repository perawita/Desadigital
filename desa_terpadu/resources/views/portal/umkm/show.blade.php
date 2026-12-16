@extends('layouts.portal')

@section('title', $umkm->nama_usaha . ' — UMKM Desa')

@section('content')
<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    .pd-clamp { max-height: 17rem; overflow: hidden; position: relative; }
    .pd-clamp::after { content: ''; position: absolute; inset: auto 0 0 0; height: 5rem; background: linear-gradient(to top, #ffffff, rgba(255,255,255,0)); pointer-events: none; }
    .pd-lightbox::backdrop { background: rgba(0, 90, 36, 0.95); }
</style>

@php
    $coverUrl    = $umkm->resolveCoverUrl();
    $galeriItems = $umkm->resolveGaleriItems();
    $telHref     = preg_replace('/[^0-9+]/', '', (string) $umkm->kontak_penjual);
    $waUrl       = \App\Models\PortalSetting::formatWhatsAppUrl($umkm->kontak_penjual, "Halo {$umkm->pemilik_nama}, saya tertarik dengan produk dari {$umkm->nama_usaha}.");
    $produkCount = count($umkm->produk ?? []);
    $adaKontak   = filled($umkm->kontak_penjual);
    $inisial     = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($umkm->nama_usaha, 0, 1));
    $iconTelp    = 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z';

    $paragraf         = $umkm->deskripsi ? preg_split('/\R{2,}/', trim($umkm->deskripsi)) : [];
    $deskripsiPanjang = $umkm->deskripsi && mb_strlen($umkm->deskripsi) > 900;

    $fotos = collect($galeriItems ?? [])->map(function ($it) {
        if (is_string($it)) return ['url' => $it, 'caption' => null];
        $a   = (array) $it;
        $url = $a['url'] ?? $a['src'] ?? $a['path'] ?? $a['foto'] ?? null;
        $cap = $a['caption'] ?? $a['keterangan'] ?? $a['alt'] ?? $a['judul'] ?? $a['title'] ?? null;
        return $url ? ['url' => $url, 'caption' => $cap] : null;
    })->filter()->values();
    $jmlFoto    = $fotos->count();
    $fotoUnggul = $jmlFoto >= 5;
@endphp

{{-- Emerald Header --}}
<section class="bg-[#008035] text-white pt-8 sm:pt-11 pb-12 sm:pb-14 border-b border-[#FEC700]/25">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <nav aria-label="Jejak halaman" class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-white/80 mb-5">
            <a href="{{ route('portal') }}" class="hover:text-[#FEC700] transition-colors">Beranda</a>
            <span class="text-white/45" aria-hidden="true">/</span>
            <a href="{{ route('portal.umkm.index') }}" class="hover:text-[#FEC700] transition-colors">UMKM Desa</a>
            @if($umkm->kategori)
                <span class="text-white/45" aria-hidden="true">/</span>
                <a href="{{ route('portal.umkm.index', ['kategori' => $umkm->kategori]) }}" class="text-[#FEC700] font-semibold hover:underline">{{ $umkm->kategori }}</a>
            @endif
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="min-w-0 max-w-3xl">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FEC700] text-[#052E16] text-[11px] font-extrabold uppercase tracking-wider">
                        {{ $umkm->kategori ?: 'UMKM Desa' }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white text-[11px] font-mono font-bold">
                        {{ $produkCount }} Produk Katalog
                    </span>
                </div>
                <h1 class="pd-display text-3xl sm:text-5xl font-extrabold text-white leading-[1.05]">
                    {{ $umkm->nama_usaha }}
                </h1>
                <p class="text-white/90 mt-3 text-sm sm:text-base leading-relaxed">
                    Dikelola oleh <strong class="text-[#FEC700] font-bold">{{ $umkm->pemilik_nama }}</strong> &middot; {{ $umkm->lokasi }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-[#FEC700] text-[#052E16] text-xs sm:text-sm font-extrabold hover:bg-[#FFD426] transition shadow-sm">
                        <span>Chat WhatsApp</span>
                    </a>
                @elseif($adaKontak)
                    <a href="tel:{{ $telHref }}"
                       class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-[#FEC700] text-[#052E16] text-xs sm:text-sm font-extrabold hover:bg-[#FFD426] transition shadow-sm">
                        <span>Telepon Penjual</span>
                    </a>
                @endif
                <button type="button" data-share-url="{{ url()->current() }}" data-share-title="{{ $umkm->nama_usaha }}"
                        class="inline-flex items-center gap-2 h-11 px-4 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-bold transition cursor-pointer">
                    <span data-share-label>Bagikan</span>
                </button>
            </div>
        </div>
    </div>
</section>

<div class="bg-[#F6FBF7]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10 pb-14 sm:pb-20">

        {{-- Hero Mosaic Gallery --}}
        @if($jmlFoto > 1 && $coverUrl)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
                <a href="{{ $fotos[0]['url'] }}" data-foto data-index="0" data-caption="{{ $fotos[0]['caption'] ?: $umkm->nama_usaha }}"
                   class="lg:col-span-8 relative group rounded-2xl overflow-hidden bg-[#006B2C] aspect-[16/10] shadow-md block">
                    <img src="{{ $fotos[0]['url'] }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <span class="absolute bottom-3.5 left-4 px-3 py-1 rounded-full bg-black/55 backdrop-blur-sm text-white text-xs font-semibold">
                        Ketuk untuk perbesar
                    </span>
                </a>
                <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3">
                    @foreach($fotos->slice(1, 2) as $thumbIdx => $thumb)
                        <a href="{{ $thumb['url'] }}" data-foto data-index="{{ $thumbIdx }}" data-caption="{{ $thumb['caption'] ?: $umkm->nama_usaha }}"
                           class="relative group rounded-2xl overflow-hidden bg-[#006B2C] aspect-[16/10] lg:aspect-auto lg:h-full shadow-sm block">
                            <img src="{{ $thumb['url'] }}" alt="{{ $thumb['caption'] ?: $umkm->nama_usaha }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @if($loop->last && $jmlFoto > 3)
                                <div class="absolute inset-0 bg-[#052E16]/55 flex items-center justify-center">
                                    <span class="px-3.5 py-1.5 rounded-full bg-[#FEC700] text-[#052E16] text-xs font-extrabold">+{{ $jmlFoto - 3 }} Foto Lainnya</span>
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <figure class="rounded-2xl overflow-hidden bg-[#006B2C] aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9] shadow-md">
                @if($coverUrl)
                    <img src="{{ $coverUrl }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full grid place-items-center">
                        <span class="pd-display text-[7rem] sm:text-[10rem] font-extrabold leading-none text-[#FEC700]/30" aria-hidden="true">{{ $inisial }}</span>
                    </div>
                @endif
            </figure>
        @endif

        <div class="mt-8 sm:mt-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            {{-- Kolom utama --}}
            <div class="lg:col-span-8 space-y-8 min-w-0">

                @if($umkm->deskripsi)
                <section aria-labelledby="tentang-usaha" class="rounded-2xl bg-white border border-[#008035]/12 p-6 sm:p-8 shadow-xs">
                    <h2 id="tentang-usaha" class="pd-display text-2xl font-extrabold text-[#008035]">Tentang usaha</h2>
                    <div id="deskripsi-isi" data-panjang="{{ $deskripsiPanjang ? '1' : '0' }}" class="mt-4 space-y-4 text-[15px] sm:text-base text-slate-700 leading-[1.85]">
                        @foreach($paragraf as $p)
                            <p class="whitespace-pre-line">{{ $p }}</p>
                        @endforeach
                    </div>
                    @if($deskripsiPanjang)
                        <button type="button" id="deskripsi-toggle" hidden aria-expanded="false" aria-controls="deskripsi-isi"
                                class="mt-3 text-sm font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035] rounded-sm cursor-pointer">
                            Baca selengkapnya
                        </button>
                    @endif
                </section>
                @endif

                <section aria-labelledby="produk-dijual" class="space-y-4">
                    <div class="flex items-baseline justify-between gap-4 pb-3 border-b-2 border-[#008035]">
                        <div>
                            <h2 id="produk-dijual" class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035]">Produk yang dijual</h2>
                            <p class="text-xs text-slate-500 mt-1">Pilih produk atau hubungi penjual untuk pemesanan langsung.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#008035]/10 text-xs font-extrabold text-[#008035] tabular-nums shrink-0">{{ $produkCount }} item</span>
                    </div>

                    @if(empty($umkm->produk))
                        <div class="rounded-2xl bg-white border border-[#008035]/12 p-8 text-center">
                            <p class="text-slate-600">Belum ada daftar produk yang ditambahkan.</p>
                            @if($adaKontak)
                                <a href="{{ $waUrl ?: 'tel:' . $telHref }}" target="{{ $waUrl ? '_blank' : '_self' }}" rel="noopener"
                                   class="mt-3 inline-block text-sm font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035]">
                                    Hubungi penjual untuk menanyakan produk
                                </a>
                            @endif
                        </div>
                    @else
                        <ul id="produk-list" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($umkm->produk as $item)
                                @php
                                    $rawHarga   = $item['harga'] ?? '';
                                    $hargaLabel = is_numeric($rawHarga) ? ('Rp ' . number_format((int) $rawHarga, 0, ',', '.')) : $rawHarga;
                                    $itemNama   = $item['nama'] ?? '-';
                                    $itemWaUrl  = \App\Models\PortalSetting::formatWhatsAppUrl($umkm->kontak_penjual, "Halo {$umkm->pemilik_nama}, saya ingin memesan {$itemNama} dari {$umkm->nama_usaha}.");
                                @endphp
                                <li data-produk class="rounded-2xl bg-white border border-[#008035]/12 p-5 hover:border-[#008035]/35 hover:shadow-md transition flex flex-col justify-between gap-3">
                                    <div>
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="text-base font-extrabold text-slate-900 leading-snug">{{ $itemNama }}</h3>
                                            @if($hargaLabel)
                                                <span class="px-2.5 py-1 rounded-lg bg-[#FEC700]/25 text-[#052E16] font-mono text-xs font-extrabold tabular-nums whitespace-nowrap shrink-0">{{ $hargaLabel }}</span>
                                            @endif
                                        </div>
                                        @if(!empty($item['deskripsi']))
                                            <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $item['deskripsi'] }}</p>
                                        @endif
                                    </div>
                                    @if($itemWaUrl)
                                        <div class="pt-3 border-t border-slate-100">
                                            <a href="{{ $itemWaUrl }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#008035] hover:text-[#006B2C] hover:underline">
                                                <span>Pesan via WhatsApp</span>
                                                <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <button type="button" id="produk-toggle" hidden aria-expanded="false" aria-controls="produk-list"
                                class="w-full h-11 rounded-xl border border-[#008035]/25 bg-white text-sm font-bold text-[#008035] hover:bg-[#E3EFE6] transition-colors cursor-pointer"></button>
                    @endif
                </section>
            </div>

            {{-- Panel kontak --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24" aria-label="Kontak dan informasi usaha">
                <div class="rounded-2xl bg-gradient-to-br from-[#008035] to-[#005A24] text-white p-6 sm:p-7 shadow-lg">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white/10 text-[#FEC700] text-[10px] font-extrabold uppercase tracking-wider mb-2">Kontak Resmi Pelaku Usaha</span>
                    <h2 class="pd-display text-xl font-bold text-white">Hubungi penjual</h2>

                    @if($adaKontak)
                        <p class="mt-2 pd-display text-2xl font-bold text-[#FEC700] tabular-nums break-all">{{ $umkm->kontak_penjual }}</p>
                        <div class="mt-5 space-y-2.5">
                            @if($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-center gap-2 h-11 rounded-xl bg-[#FEC700] text-[#052E16] font-extrabold text-sm hover:bg-[#FFD426] active:scale-[0.98] transition shadow-sm">
                                    <span>Chat WhatsApp</span>
                                </a>
                            @endif
                            <a href="tel:{{ $telHref }}"
                               class="flex items-center justify-center gap-2 h-11 rounded-xl {{ $waUrl ? 'bg-white/12 hover:bg-white/20 text-white border border-white/20' : 'bg-[#FEC700] text-[#052E16] hover:bg-[#FFD426]' }} font-extrabold text-sm active:scale-[0.98] transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconTelp }}"/></svg>
                                Telepon sekarang
                            </a>
                        </div>
                    @else
                        <p class="mt-3 text-sm text-white/75 leading-relaxed">Kontak penjual belum tersedia. Silakan datang langsung ke lokasi usaha.</p>
                    @endif

                    <dl class="mt-6 border-t border-white/15 divide-y divide-white/10 text-sm">
                        <div class="py-3"><dt class="text-white/65 text-xs">Pemilik</dt><dd class="mt-0.5 font-semibold">{{ $umkm->pemilik_nama }}</dd></div>
                        <div class="py-3"><dt class="text-white/65 text-xs">Lokasi</dt><dd class="mt-0.5 font-semibold">{{ $umkm->lokasi }}</dd></div>
                        <div class="py-3"><dt class="text-white/65 text-xs">Kategori</dt><dd class="mt-0.5 font-semibold">{{ $umkm->kategori ?: 'UMKM Desa' }}</dd></div>
                        <div class="py-3"><dt class="text-white/65 text-xs">Katalog</dt><dd class="mt-0.5 font-semibold tabular-nums">{{ $produkCount }} produk</dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</div>

{{-- ============ Galeri ============ --}}
@if($jmlFoto > 0)
<section id="galeri" aria-labelledby="galeri-judul" class="bg-[#008035] py-14 sm:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between gap-4 mb-8">
            <div>
                <h2 id="galeri-judul" class="pd-display text-3xl sm:text-4xl font-extrabold text-white">Galeri foto</h2>
                <p class="mt-2 text-sm text-white/70">Ketuk foto untuk melihat ukuran penuh.</p>
            </div>
            <span class="text-sm font-semibold text-[#FEC700] tabular-nums">{{ $jmlFoto }} foto</span>
        </div>

        <ul id="galeri-grid" class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach($fotos as $i => $foto)
                <li data-foto-item @class(['col-span-2 row-span-2' => $fotoUnggul && $i === 0])>
                    <a href="{{ $foto['url'] }}" target="_blank" rel="noopener"
                       data-foto data-index="{{ $i }}" data-caption="{{ $foto['caption'] }}"
                       aria-label="Buka foto {{ $i + 1 }} dari {{ $jmlFoto }}"
                       class="relative block aspect-square overflow-hidden rounded-xl bg-[#006B2C] hover:opacity-90 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">
                        <img src="{{ $foto['url'] }}" alt="{{ $foto['caption'] ?: $umkm->nama_usaha . ' foto ' . ($i + 1) }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    </a>
                </li>
            @endforeach
        </ul>

        <button type="button" id="galeri-toggle" hidden aria-expanded="false" aria-controls="galeri-grid"
                class="mt-6 w-full sm:w-auto h-12 px-8 rounded-xl bg-[#FEC700] text-[#052E16] text-sm font-extrabold hover:bg-[#FFD426] transition-colors cursor-pointer"></button>
    </div>
</section>

<dialog id="lightbox" class="pd-lightbox m-0 p-0 w-screen h-screen max-w-none max-h-none bg-transparent text-white" aria-label="Penampil foto">
    <div class="relative w-full h-full flex flex-col">
        <div class="flex items-center justify-between gap-4 px-4 sm:px-6 py-4">
            <p id="lb-counter" class="text-sm font-semibold tabular-nums text-white/80"></p>
            <button type="button" id="lb-close" class="h-10 px-4 rounded-lg bg-white/10 hover:bg-white/20 text-sm font-bold">Tutup</button>
        </div>
        <div class="relative flex-1 min-h-0 flex items-center justify-center px-4 sm:px-20">
            <button type="button" id="lb-prev" aria-label="Foto sebelumnya" class="absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 size-11 grid place-items-center rounded-full bg-white/10 hover:bg-white/20">
                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L9.06 10l3.71 3.71a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.08.02Z" clip-rule="evenodd"/></svg>
            </button>
            <img id="lb-img" src="" alt="" class="max-w-full max-h-full object-contain rounded-md">
            <button type="button" id="lb-next" aria-label="Foto berikutnya" class="absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 size-11 grid place-items-center rounded-full bg-white/10 hover:bg-white/20">
                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.08-.02Z" clip-rule="evenodd"/></svg>
            </button>
        </div>
        <p id="lb-caption" class="px-4 sm:px-6 py-4 text-center text-sm text-white/80 min-h-[3.25rem]"></p>
    </div>
</dialog>
@elseif(!empty($galeriItems))
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-10">
        @include('partials.detail-gallery', [
            'photos' => $galeriItems,
            'sectionTitle' => 'Galeri ' . $umkm->nama_usaha,
            'sectionSubtitle' => 'Klik foto untuk melihat tampilan penuh produk dan tempat usaha.',
        ])
    </div>
@endif

{{-- Navigasi lanjutan --}}
<div class="bg-[#F6FBF7]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 pb-28 lg:pb-14 grid sm:grid-cols-2 gap-4">
        <x-portal-action-card
            :href="route('portal.umkm.index')"
            variant="umkm"
            title="Semua UMKM Desa"
            subtitle="Kembali melihat seluruh katalog usaha warga"
        />
        <x-portal-action-card
            :href="route('portal.pariwisata.index')"
            variant="pariwisata"
            tone="dark"
            title="Jelajahi Pariwisata Desa"
            subtitle="Temukan destinasi wisata unggulan desa"
        />
    </div>
</div>

@if($adaKontak)
<div class="lg:hidden fixed inset-x-0 bottom-0 z-30 bg-white/95 backdrop-blur border-t border-[#008035]/10 px-4 py-3 flex items-center gap-3">
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-bold text-[#008035]">{{ $umkm->nama_usaha }}</p>
        <p class="truncate text-xs text-slate-500 tabular-nums">{{ $umkm->kontak_penjual }}</p>
    </div>
    <a href="{{ $waUrl ?: 'tel:' . $telHref }}" target="{{ $waUrl ? '_blank' : '_self' }}" rel="noopener"
       class="shrink-0 inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-[#008035] text-[#FEC700] text-sm font-extrabold hover:bg-[#006B2C] transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconTelp }}"/></svg>
        Hubungi
    </a>
</div>
@endif

@include('partials._detail_lightbox_script')
@endsection
