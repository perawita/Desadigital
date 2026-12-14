@extends('layouts.portal')

@section('title', 'UMKM Desa — ' . $portal->nama_desa)

@section('content')
<style>
    .pd-display { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
    .pd-scroll  { scrollbar-width: thin; scrollbar-color: rgba(0, 128, 53,.25) transparent; }
    .pd-fade    { -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 2rem), transparent); mask-image: linear-gradient(to right, #000 calc(100% - 2rem), transparent); }
</style>

@php
    $adaKategori = $kategoris->isNotEmpty();
    $adaFilter   = filled($search) || filled($kategori);
    $umkmJumlah  = method_exists($umkms, 'total') ? $umkms->total() : $umkms->count();

    // Rail menampilkan beberapa kategori saja. Sisanya ada di panel "Semua kategori".
    $railMax     = 7;
    $perluPanel  = $kategoris->count() > $railMax + 1;
    $rail        = $perluPanel ? $kategoris->take($railMax) : $kategoris;
    if ($perluPanel && filled($kategori) && $kategoris->contains($kategori) && !$rail->contains($kategori)) {
        $rail = $rail->take($railMax - 1)->prepend($kategori);
    }

    $urlSemua    = route('portal.umkm.index', array_filter(['q' => $search]));
    $urlTanpaQ   = route('portal.umkm.index', array_filter(['kategori' => $kategori]));

    $chipBase = 'inline-flex items-center h-10 px-4 rounded-lg text-sm font-semibold whitespace-nowrap transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C]';
    $chipOn   = 'bg-[#008035] text-white';
    $chipOff  = 'bg-[#F6FBF7] text-[#008035] ring-1 ring-inset ring-[#008035]/15 hover:bg-[#E3EFE6]';
@endphp

@php
    $umkmHdr = $portal->getPageHeader('umkm');
@endphp
<x-portal-page-hero
    :eyebrow="e($umkmHdr['eyebrow'])"
    :title="$umkmHdr['title']"
    :description="$umkmHdr['description']"
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('portal')],
        ['label' => 'Potensi Desa'],
        ['label' => 'UMKM'],
    ]"
    :flush-bottom="true"
>
    <x-slot:aside>
        <x-portal-action-card
            :href="route('portal.pariwisata.index')"
            variant="pariwisata"
            :title="$umkmHdr['aside_title'] ?: 'Lihat Pariwisata Desa'"
            :subtitle="$umkmHdr['aside_subtitle'] ?: 'Destinasi & wisata unggulan desa'"
            :compact="true"
            class="w-full sm:w-auto"
        />
    </x-slot:aside>

    <x-slot:bottom>
        <form method="GET" action="{{ route('portal.umkm.index') }}" class="py-5 border-t border-white/10 flex flex-wrap items-center gap-3">
            @if($kategori)
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <div class="w-full sm:w-96">
                <x-portal-search-field
                    id="umkm-search"
                    name="q"
                    :value="$search"
                    placeholder="Cari nama usaha, pemilik, atau lokasi..."
                    aria-label="Cari UMKM"
                    surface="dark"
                />
            </div>
            <button type="submit" class="h-11 px-6 rounded-xl bg-[#FEC700] text-[#052E16] font-extrabold text-sm hover:bg-[#FFD426] active:scale-[0.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition shadow-sm cursor-pointer">Cari</button>
        </form>
    </x-slot:bottom>
</x-portal-page-hero>

{{-- ============ Bar filter kategori: rail ringkas + panel untuk daftar panjang ============ --}}
@if($adaKategori)
<div class="bg-white border-b border-[#008035]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center gap-3">
        <nav id="kat-rail" aria-label="Kategori UMKM" class="pd-scroll pd-fade flex-1 min-w-0 flex items-center gap-2 overflow-x-auto no-scrollbar">
            <a href="{{ $urlSemua }}" @if(!$kategori) aria-current="page" @endif class="{{ $chipBase }} {{ !$kategori ? $chipOn : $chipOff }}">Semua</a>
            @foreach($rail as $kat)
                <a href="{{ route('portal.umkm.index', array_filter(['q' => $search, 'kategori' => $kat])) }}"
                   @if($kategori === $kat) aria-current="page" @endif
                   class="{{ $chipBase }} {{ $kategori === $kat ? $chipOn : $chipOff }}">{{ $kat }}</a>
            @endforeach
        </nav>

        @if($perluPanel)
        <div class="relative shrink-0">
            <button type="button" id="kat-toggle" aria-expanded="false" aria-controls="kat-panel" aria-haspopup="dialog"
                    class="inline-flex items-center gap-2 h-10 pl-4 pr-3 rounded-lg bg-[#FEC700] text-[#052E16] text-sm font-extrabold hover:bg-[#FFD426] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] transition-colors">
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75Zm3 5A.75.75 0 0 1 5.75 9h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 9.75Zm3 5a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Z"/></svg>
                <span>Semua kategori</span>
                <span class="grid h-5 min-w-5 place-items-center rounded bg-[#008035] px-1 text-[11px] font-bold text-[#FEC700]">{{ $kategoris->count() }}</span>
            </button>

            <div id="kat-backdrop" class="hidden fixed inset-0 z-40 bg-[#008035]/50 sm:hidden"></div>

            <div id="kat-panel" role="dialog" aria-label="Pilih kategori"
                 class="hidden z-50 bg-white shadow-2xl ring-1 ring-[#008035]/15
                        fixed inset-x-0 bottom-0 rounded-t-2xl
                        sm:absolute sm:inset-auto sm:right-0 sm:top-full sm:mt-2 sm:w-[28rem] sm:rounded-xl">
                <div class="p-4 border-b border-[#008035]/10">
                    <label for="kat-cari" class="sr-only">Cari kategori</label>
                    <input id="kat-cari" type="search" autocomplete="off" placeholder="Cari di {{ $kategoris->count() }} kategori..."
                           class="w-full h-11 px-4 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-[#006B2C] focus:ring-2 focus:ring-[#FEC700]/50">
                </div>

                <ul id="kat-list" class="pd-scroll max-h-[min(55vh,22rem)] overflow-y-auto p-2 grid grid-cols-1 sm:grid-cols-2 gap-1">
                    @foreach($kategoris as $kat)
                        @php $aktif = $kategori === $kat; @endphp
                        <li data-kat-name="{{ \Illuminate\Support\Str::lower($kat) }}">
                            <a href="{{ route('portal.umkm.index', array_filter(['q' => $search, 'kategori' => $kat])) }}"
                               @if($aktif) aria-current="page" @endif
                               class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C]
                                      {{ $aktif ? 'bg-[#008035] text-white font-bold' : 'text-slate-700 hover:bg-[#E3EFE6] hover:text-[#008035]' }}">
                                <span class="truncate">{{ $kat }}</span>
                                @if($aktif)
                                    <svg class="size-4 shrink-0 text-[#FEC700]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p id="kat-kosong" class="hidden px-5 pb-5 text-sm text-slate-500">Kategori tidak ditemukan.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endif

{{-- ============ Hasil: grid kartu selebar penuh ============ --}}
<div class="bg-[#F6FBF7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 mb-8">
            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <h2 class="pd-display text-3xl sm:text-4xl font-extrabold text-[#008035] leading-none">
                    {{ number_format($umkmJumlah, 0, ',', '.') }} usaha
                </h2>
                @if(filled($kategori))
                    <span class="pd-display text-xl sm:text-2xl font-bold text-[#006B2C]/60">{{ $kategori }}</span>
                @endif
            </div>

            @if($adaFilter)
                <div class="flex flex-wrap items-center gap-3">
                    @if(filled($search))
                        <a href="{{ $urlTanpaQ }}" aria-label="Hapus pencarian {{ $search }}"
                           class="inline-flex items-center gap-2 h-9 pl-3 pr-2.5 rounded-lg bg-[#008035] text-white text-sm font-semibold hover:bg-[#006B2C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700]">
                            <span class="max-w-[14rem] truncate">“{{ $search }}”</span>
                            <svg class="size-4 text-[#FEC700]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </a>
                    @endif
                    <a href="{{ route('portal.umkm.index') }}" class="text-sm font-semibold text-[#006B2C] underline underline-offset-4 decoration-[#FEC700] decoration-2 hover:text-[#008035]">Hapus semua filter</a>
                </div>
            @endif
        </div>

        @if($umkms->isEmpty())
            <div class="max-w-xl py-6 sm:py-12">
                @if($adaFilter)
                    <h3 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] leading-tight">Tidak ada UMKM yang cocok</h3>
                    <p class="mt-3 text-slate-600 leading-relaxed">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                    <a href="{{ route('portal.umkm.index') }}" class="mt-6 inline-flex h-11 items-center px-6 rounded-xl bg-[#008035] text-white text-sm font-bold hover:bg-[#006B2C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700] transition-colors">Tampilkan semua UMKM</a>
                @else
                    <h3 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] leading-tight">Belum ada UMKM yang dipublikasikan</h3>
                    <p class="mt-3 text-slate-600 leading-relaxed">Data usaha masyarakat desa akan tampil di sini setelah dipublikasikan oleh pengelola portal.</p>
                @endif
            </div>
        @else
            @php $umkmTotal = $umkms->count(); @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($umkms as $idx => $umkm)
                    @php
                        $isFeaturedUmkm = $idx === 0 && $umkms->currentPage() === 1 && ($umkmTotal === 1 || $umkmTotal === 4 || $umkmTotal === 5);
                        $umkmSpan = '';
                        if ($isFeaturedUmkm) {
                            $umkmSpan = $umkmTotal === 5 ? 'md:col-span-2 lg:col-span-2' : 'md:col-span-2 lg:col-span-3';
                        }
                    @endphp
                    @include('partials.umkm-card', [
                        'umkm' => $umkm,
                        'isFeatured' => $isFeaturedUmkm,
                        'spanClass' => $umkmSpan,
                    ])
                @endforeach
            </div>

            @if(method_exists($umkms, 'hasPages') && $umkms->hasPages())
                <div class="mt-12 pt-6 border-t border-[#008035]/15">{{ $umkms->links() }}</div>
            @endif
        @endif
    </div>
</div>

@if($adaKategori)
<script>
    (function () {
        // Rail: geser agar kategori aktif terlihat
        const rail = document.getElementById('kat-rail');
        const aktifRail = rail && rail.querySelector('[aria-current="page"]');
        if (rail && aktifRail) {
            rail.scrollLeft = Math.max(0, aktifRail.offsetLeft - rail.clientWidth / 2 + aktifRail.clientWidth / 2);
        }

        // Panel semua kategori
        const toggle   = document.getElementById('kat-toggle');
        const panel    = document.getElementById('kat-panel');
        const backdrop = document.getElementById('kat-backdrop');
        if (!toggle || !panel) return;

        const input = document.getElementById('kat-cari');
        const items = Array.from(panel.querySelectorAll('[data-kat-name]'));
        const empty = document.getElementById('kat-kosong');
        const list  = document.getElementById('kat-list');

        function setOpen(open) {
            panel.classList.toggle('hidden', !open);
            if (backdrop) backdrop.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                const aktif = panel.querySelector('[aria-current="page"]');
                if (aktif && list) list.scrollTop = Math.max(0, aktif.parentElement.offsetTop - list.clientHeight / 2);
                if (input) setTimeout(() => input.focus({ preventScroll: true }), 0);
            } else {
                toggle.focus({ preventScroll: true });
            }
        }

        toggle.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
        if (backdrop) backdrop.addEventListener('click', () => setOpen(false));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !panel.classList.contains('hidden')) setOpen(false);
        });
        document.addEventListener('click', (e) => {
            if (panel.classList.contains('hidden')) return;
            if (!panel.contains(e.target) && !toggle.contains(e.target) && e.target !== backdrop) setOpen(false);
        });

        if (input) {
            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                let shown = 0;
                items.forEach((li) => {
                    const match = !q || li.dataset.katName.includes(q);
                    li.classList.toggle('hidden', !match);
                    if (match) shown++;
                });
                if (empty) empty.classList.toggle('hidden', shown > 0);
            });
        }
    })();
</script>
@endif
@endsection