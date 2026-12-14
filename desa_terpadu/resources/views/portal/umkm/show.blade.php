@extends('layouts.portal')

@section('title', $umkm->nama_usaha . ' — UMKM Desa')

@section('content')
<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    /* Deskripsi panjang: dipotong dengan pudar di bawah, hanya aktif bila JS berjalan */
    .pd-clamp { max-height: 17rem; overflow: hidden; position: relative; }
    .pd-clamp::after { content: ''; position: absolute; inset: auto 0 0 0; height: 5rem; background: linear-gradient(to top, #F6FBF7, rgba(246,251,247,0)); pointer-events: none; }
    .pd-lightbox::backdrop { background: rgba(0, 90, 36, 0.95); }
</style>

@php
    $coverUrl    = $umkm->resolveCoverUrl();
    $galeriItems = $umkm->resolveGaleriItems();
    $telHref     = preg_replace('/[^0-9+]/', '', (string) $umkm->kontak_penjual);
    $produkCount = count($umkm->produk ?? []);
    $adaKontak   = filled($umkm->kontak_penjual);
    $inisial     = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($umkm->nama_usaha, 0, 1));
    $iconTelp    = 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z';

    // Deskripsi: pecah per paragraf agar nyaman dibaca, tandai bila panjang
    $paragraf         = $umkm->deskripsi ? preg_split('/\R{2,}/', trim($umkm->deskripsi)) : [];
    $deskripsiPanjang = $umkm->deskripsi && mb_strlen($umkm->deskripsi) > 900;

    // Galeri: samakan bentuk data (string URL atau array/objek dengan url + keterangan)
    $fotos = collect($galeriItems ?? [])->map(function ($it) {
        if (is_string($it)) return ['url' => $it, 'caption' => null];
        $a   = (array) $it;
        $url = $a['url'] ?? $a['src'] ?? $a['path'] ?? $a['foto'] ?? null;
        $cap = $a['caption'] ?? $a['keterangan'] ?? $a['alt'] ?? $a['judul'] ?? null;
        return $url ? ['url' => $url, 'caption' => $cap] : null;
    })->filter()->values();
    $jmlFoto   = $fotos->count();
    $fotoUnggul = $jmlFoto >= 5;   // foto pertama dibuat besar bila cukup banyak
@endphp

<div class="bg-[#F6FBF7]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6 sm:pt-8 pb-14 sm:pb-20">

        {{-- Jejak halaman --}}
        <nav aria-label="Jejak halaman" class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500">
            <a href="{{ route('portal') }}" class="hover:text-[#008035] transition-colors">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('portal.umkm.index') }}" class="font-semibold text-[#008035] hover:underline underline-offset-4">Daftar UMKM</a>
            @if($umkm->kategori)
                <span aria-hidden="true">/</span>
                <a href="{{ route('portal.umkm.index', ['kategori' => $umkm->kategori]) }}" class="hover:text-[#008035] transition-colors">{{ $umkm->kategori }}</a>
            @endif
        </nav>

        {{-- Judul usaha --}}
        <header class="mt-6 sm:mt-8 max-w-4xl">
            <h1 class="pd-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#008035] leading-[1.02]">
                {{ $umkm->nama_usaha }}
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                Usaha {{ $umkm->kategori ? \Illuminate\Support\Str::lower($umkm->kategori) . ' ' : '' }}milik
                <strong class="font-semibold text-[#008035]">{{ $umkm->pemilik_nama }}</strong>,
                berlokasi di <strong class="font-semibold text-[#008035]">{{ $umkm->lokasi }}</strong>.
            </p>
        </header>

        {{-- Foto sampul --}}
        <figure class="mt-8 sm:mt-10 rounded-lg overflow-hidden bg-[#006B2C] aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9]">
            @if($coverUrl)
                <img src="{{ $coverUrl }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full grid place-items-center">
                    <span class="pd-display text-[7rem] sm:text-[10rem] font-extrabold leading-none text-[#FEC700]/30" aria-hidden="true">{{ $inisial }}</span>
                </div>
            @endif
        </figure>

        <div class="mt-10 sm:mt-14 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            {{-- Kolom utama --}}
            <div class="lg:col-span-8 space-y-12 sm:space-y-16 min-w-0">

                @if($umkm->deskripsi)
                <section aria-labelledby="tentang-usaha">
                    <h2 id="tentang-usaha" class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035]">Tentang usaha</h2>
                    <div id="deskripsi-isi" data-panjang="{{ $deskripsiPanjang ? '1' : '0' }}" class="mt-4 max-w-2xl space-y-4 text-[15px] sm:text-base text-slate-700 leading-[1.85]">
                        @foreach($paragraf as $p)
                            <p class="whitespace-pre-line">{{ $p }}</p>
                        @endforeach
                    </div>
                    @if($deskripsiPanjang)
                        <button type="button" id="deskripsi-toggle" hidden aria-expanded="false" aria-controls="deskripsi-isi"
                                class="mt-3 text-sm font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] rounded-sm">
                            Baca selengkapnya
                        </button>
                    @endif
                </section>
                @endif

                <section aria-labelledby="produk-dijual">
                    <div class="flex items-baseline justify-between gap-4 pb-4 border-b-2 border-[#008035]">
                        <h2 id="produk-dijual" class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035]">Produk yang dijual</h2>
                        <span class="text-sm font-semibold text-[#006B2C] tabular-nums">{{ $produkCount }} item</span>
                    </div>

                    @if(empty($umkm->produk))
                        <div class="py-8">
                            <p class="text-slate-600">Belum ada daftar produk yang ditambahkan.</p>
                            @if($adaKontak)
                                <a href="tel:{{ $telHref }}" class="mt-3 inline-block text-sm font-bold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035]">Hubungi penjual untuk menanyakan produk</a>
                            @endif
                        </div>
                    @else
                        <ul id="produk-list" class="divide-y divide-[#008035]/10">
                            @foreach($umkm->produk as $item)
                                @php
                                    $rawHarga   = $item['harga'] ?? '';
                                    $hargaLabel = is_numeric($rawHarga) ? ('Rp ' . number_format((int) $rawHarga, 0, ',', '.')) : $rawHarga;
                                @endphp
                                <li data-produk class="py-5 grid grid-cols-[minmax(0,1fr)_auto] gap-x-6 gap-y-1 items-baseline">
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">{{ $item['nama'] ?? '-' }}</h3>
                                    @if($hargaLabel)
                                        <span class="pd-display text-base sm:text-lg font-bold text-[#006B2C] tabular-nums whitespace-nowrap text-right">{{ $hargaLabel }}</span>
                                    @endif
                                    @if(!empty($item['deskripsi']))
                                        <p class="col-span-2 sm:col-span-1 text-sm text-slate-600 leading-relaxed max-w-xl">{{ $item['deskripsi'] }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <button type="button" id="produk-toggle" hidden aria-expanded="false" aria-controls="produk-list"
                                class="mt-4 w-full h-12 rounded-lg border border-[#008035]/25 text-sm font-bold text-[#008035] hover:bg-[#E3EFE6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] transition-colors"></button>
                    @endif
                </section>
            </div>

            {{-- Panel kontak --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24" aria-label="Kontak dan informasi usaha">
                <div class="rounded-lg bg-[#008035] text-white p-6 sm:p-7">
                    <h2 class="pd-display text-xl font-bold text-[#FEC700]">Hubungi penjual</h2>

                    @if($adaKontak)
                        <p class="mt-3 pd-display text-2xl font-bold tabular-nums break-all">{{ $umkm->kontak_penjual }}</p>
                        <a href="tel:{{ $telHref }}"
                           class="mt-5 flex items-center justify-center gap-2 h-12 rounded-lg bg-[#FEC700] text-[#052E16] font-extrabold text-sm hover:bg-[#FFD426] active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconTelp }}"/></svg>
                            Telepon sekarang
                        </a>
                    @else
                        <p class="mt-3 text-sm text-white/70 leading-relaxed">Kontak penjual belum tersedia. Silakan datang langsung ke lokasi usaha.</p>
                    @endif

                    <dl class="mt-6 border-t border-white/15 divide-y divide-white/10 text-sm">
                        <div class="py-3"><dt class="text-white/60">Pemilik</dt><dd class="mt-0.5 font-semibold">{{ $umkm->pemilik_nama }}</dd></div>
                        <div class="py-3"><dt class="text-white/60">Lokasi</dt><dd class="mt-0.5 font-semibold">{{ $umkm->lokasi }}</dd></div>
                        <div class="py-3"><dt class="text-white/60">Kategori</dt><dd class="mt-0.5 font-semibold">{{ $umkm->kategori ?: 'UMKM Desa' }}</dd></div>
                        <div class="py-3"><dt class="text-white/60">Katalog</dt><dd class="mt-0.5 font-semibold tabular-nums">{{ $produkCount }} produk</dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</div>

{{-- ============ Galeri: pita hijau penuh lebar, foto langsung di atas latar, tanpa kartu ============ --}}
@if($jmlFoto > 0)
<section id="galeri" aria-labelledby="galeri-judul" class="bg-[#008035] py-14 sm:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between gap-4 mb-8">
            <div>
                <h2 id="galeri-judul" class="pd-display text-3xl sm:text-4xl font-extrabold text-white">Galeri foto</h2>
                <p class="mt-2 text-sm text-white/65">Ketuk foto untuk melihat ukuran penuh.</p>
            </div>
            <span class="text-sm font-semibold text-[#FEC700] tabular-nums">{{ $jmlFoto }} foto</span>
        </div>

        <ul id="galeri-grid" class="grid grid-cols-2 md:grid-cols-4 gap-2 sm:gap-3">
            @foreach($fotos as $i => $foto)
                <li data-foto-item @class(['col-span-2 row-span-2' => $fotoUnggul && $i === 0])>
                    <a href="{{ $foto['url'] }}" target="_blank" rel="noopener"
                       data-foto data-index="{{ $i }}" data-caption="{{ $foto['caption'] }}"
                       aria-label="Buka foto {{ $i + 1 }} dari {{ $jmlFoto }}"
                       class="relative block aspect-square overflow-hidden rounded-md bg-[#006B2C] hover:opacity-90 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">
                        <img src="{{ $foto['url'] }}" alt="{{ $foto['caption'] ?: $umkm->nama_usaha . ' foto ' . ($i + 1) }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    </a>
                </li>
            @endforeach
        </ul>

        <button type="button" id="galeri-toggle" hidden aria-expanded="false" aria-controls="galeri-grid"
                class="mt-6 w-full sm:w-auto h-12 px-8 rounded-lg bg-[#FEC700] text-[#052E16] text-sm font-extrabold hover:bg-[#FFD426] focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition-colors"></button>
    </div>
</section>

<dialog id="lightbox" class="pd-lightbox m-0 p-0 w-screen h-screen max-w-none max-h-none bg-transparent text-white" aria-label="Penampil foto">
    <div class="relative w-full h-full flex flex-col">
        <div class="flex items-center justify-between gap-4 px-4 sm:px-6 py-4">
            <p id="lb-counter" class="text-sm font-semibold tabular-nums text-white/80"></p>
            <button type="button" id="lb-close" class="h-10 px-4 rounded-lg bg-white/10 hover:bg-white/20 text-sm font-bold focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">Tutup</button>
        </div>
        <div class="relative flex-1 min-h-0 flex items-center justify-center px-4 sm:px-20">
            <button type="button" id="lb-prev" aria-label="Foto sebelumnya" class="absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 size-11 grid place-items-center rounded-full bg-white/10 hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">
                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L9.06 10l3.71 3.71a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.08.02Z" clip-rule="evenodd"/></svg>
            </button>
            <img id="lb-img" src="" alt="" class="max-w-full max-h-full object-contain rounded-md">
            <button type="button" id="lb-next" aria-label="Foto berikutnya" class="absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 size-11 grid place-items-center rounded-full bg-white/10 hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">
                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.08-.02Z" clip-rule="evenodd"/></svg>
            </button>
        </div>
        <p id="lb-caption" class="px-4 sm:px-6 py-4 text-center text-sm text-white/80 min-h-[3.25rem]"></p>
    </div>
</dialog>
@elseif(!empty($galeriItems))
    {{-- Bentuk data galeri tidak dikenali: pakai komponen lama sebagai cadangan --}}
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

{{-- Bar kontak tetap di layar kecil --}}
@if($adaKontak)
<div class="lg:hidden fixed inset-x-0 bottom-0 z-30 bg-white/95 backdrop-blur border-t border-[#008035]/10 px-4 py-3 flex items-center gap-3">
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-bold text-[#008035]">{{ $umkm->nama_usaha }}</p>
        <p class="truncate text-xs text-slate-500 tabular-nums">{{ $umkm->kontak_penjual }}</p>
    </div>
    <a href="tel:{{ $telHref }}" class="shrink-0 inline-flex items-center gap-2 h-11 px-5 rounded-lg bg-[#008035] text-white text-sm font-bold hover:bg-[#006B2C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700] transition-colors">
        <svg class="w-4 h-4 shrink-0 text-[#FEC700]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconTelp }}"/></svg>
        Hubungi
    </a>
</div>
@endif

<script>
    (function () {
        /* Deskripsi panjang: potong lalu buka dengan tombol */
        const isi = document.getElementById('deskripsi-isi');
        const tDesk = document.getElementById('deskripsi-toggle');
        if (isi && tDesk && isi.dataset.panjang === '1') {
            isi.classList.add('pd-clamp');
            tDesk.hidden = false;
            tDesk.addEventListener('click', () => {
                const buka = isi.classList.toggle('pd-clamp') === false;
                tDesk.setAttribute('aria-expanded', buka ? 'true' : 'false');
                tDesk.textContent = buka ? 'Tampilkan lebih sedikit' : 'Baca selengkapnya';
                if (!buka) isi.scrollIntoView({ block: 'nearest' });
            });
        }

        /* Daftar yang panjang: tampilkan sebagian dulu */
        function batasi(itemSel, tombolId, batas, satuan) {
            const items = Array.from(document.querySelectorAll(itemSel));
            const tombol = document.getElementById(tombolId);
            if (!tombol || items.length <= batas) return;
            const sisa = items.length - batas;
            let terbuka = false;
            function render() {
                items.forEach((el, i) => el.classList.toggle('hidden', !terbuka && i >= batas));
                tombol.textContent = terbuka ? 'Tampilkan lebih sedikit' : 'Tampilkan ' + sisa + ' ' + satuan + ' lainnya';
                tombol.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
            }
            tombol.hidden = false;
            tombol.addEventListener('click', () => { terbuka = !terbuka; render(); });
            render();
        }
        batasi('[data-produk]', 'produk-toggle', 10, 'produk');
        batasi('[data-foto-item]', 'galeri-toggle', 9, 'foto');

        /* Lightbox galeri */
        const dlg = document.getElementById('lightbox');
        if (!dlg || typeof dlg.showModal !== 'function') return;
        const links = Array.from(document.querySelectorAll('[data-foto]'));
        const img = document.getElementById('lb-img');
        const cap = document.getElementById('lb-caption');
        const cnt = document.getElementById('lb-counter');
        let cur = 0;

        function tampil(i) {
            cur = (i + links.length) % links.length;
            const a = links[cur];
            img.src = a.getAttribute('href');
            img.alt = a.dataset.caption || '';
            cap.textContent = a.dataset.caption || '';
            cnt.textContent = (cur + 1) + ' / ' + links.length;
        }
        links.forEach((a, i) => a.addEventListener('click', (e) => {
            e.preventDefault();
            tampil(i);
            dlg.showModal();
        }));
        document.getElementById('lb-close').addEventListener('click', () => dlg.close());
        document.getElementById('lb-prev').addEventListener('click', () => tampil(cur - 1));
        document.getElementById('lb-next').addEventListener('click', () => tampil(cur + 1));
        dlg.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') tampil(cur - 1);
            if (e.key === 'ArrowRight') tampil(cur + 1);
        });
        dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
        let x0 = null;
        dlg.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
        dlg.addEventListener('touchend', (e) => {
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 50) tampil(cur + (dx < 0 ? 1 : -1));
            x0 = null;
        });
    })();
</script>
@endsection