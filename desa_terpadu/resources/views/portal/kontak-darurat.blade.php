@extends('layouts.portal')

@section('title', 'Kontak Darurat — ' . $portal->nama_desa)

@section('content')
@php
    $themeMap = [
        'babinsa' => [
            'borderTop' => 'border-t-emerald-700',
            'iconBg'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'badge'     => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'btn'       => 'bg-emerald-700 hover:bg-emerald-800 shadow-emerald-900/10',
        ],
        'bhabinkamtibmas' => [
            'borderTop' => 'border-t-blue-700',
            'iconBg'    => 'bg-blue-50 text-blue-700 border-blue-200',
            'badge'     => 'bg-blue-100 text-blue-800 border-blue-200',
            'btn'       => 'bg-blue-700 hover:bg-blue-800 shadow-blue-900/10',
        ],
        'ambulan' => [
            'borderTop' => 'border-t-rose-600',
            'iconBg'    => 'bg-rose-50 text-rose-600 border-rose-200',
            'badge'     => 'bg-rose-100 text-rose-800 border-rose-200',
            'btn'       => 'bg-rose-600 hover:bg-rose-700 shadow-rose-900/10',
        ],
        'damkar' => [
            'borderTop' => 'border-t-orange-600',
            'iconBg'    => 'bg-orange-50 text-orange-600 border-orange-200',
            'badge'     => 'bg-orange-100 text-orange-800 border-orange-200',
            'btn'       => 'bg-orange-600 hover:bg-orange-700 shadow-orange-900/10',
        ],
        'lainnya' => [
            'borderTop' => 'border-t-slate-700',
            'iconBg'    => 'bg-slate-100 text-slate-700 border-slate-200',
            'badge'     => 'bg-slate-100 text-slate-800 border-slate-200',
            'btn'       => 'bg-slate-800 hover:bg-slate-900 shadow-slate-900/10',
        ],
    ];

    $kategoriKeys = $kontaks->pluck('kategori')->unique()->values();
@endphp

{{-- Hero Banner Darurat --}}
<section class="relative overflow-hidden bg-gradient-to-br from-red-950 via-red-900 to-rose-900 text-white py-12 sm:py-14 border-b border-red-800/60">
    <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-rose-500/15 blur-3xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-yellow-400/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-bold uppercase tracking-wider text-yellow-300 mb-3">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-300 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-400"></span>
                    </span>
                    <span>Layanan Tanggap Darurat &bull; Siaga 24 Jam</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                    Kontak Darurat {{ $portal->nama_desa }}
                </h1>
                <p class="text-red-100/90 mt-2 max-w-2xl text-sm sm:text-base leading-relaxed">
                    Akses cepat nomor telepon resmi petugas keamanan, layanan medis ambulans, dan pemadam kebakaran wilayah {{ $portal->nama_desa }}.
                </p>
            </div>

            {{-- Shortcut Darurat Nasional --}}
            <div class="bg-black/25 backdrop-blur-sm border border-white/15 rounded-2xl p-4 flex-shrink-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-red-200 mb-2">Panggilan Darurat Nasional</p>
                <div class="flex flex-wrap gap-2">
                    <a href="tel:112" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-yellow-400 text-white hover:text-green-950 text-xs font-bold transition">
                        <span>112</span><span class="font-normal opacity-85">Terpadu</span>
                    </a>
                    <a href="tel:110" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-yellow-400 text-white hover:text-green-950 text-xs font-bold transition">
                        <span>110</span><span class="font-normal opacity-85">Polisi</span>
                    </a>
                    <a href="tel:113" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-yellow-400 text-white hover:text-green-950 text-xs font-bold transition">
                        <span>113</span><span class="font-normal opacity-85">Damkar</span>
                    </a>
                    <a href="tel:119" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-yellow-400 text-white hover:text-green-950 text-xs font-bold transition">
                        <span>119</span><span class="font-normal opacity-85">Medis</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    @if($kontaks->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 text-red-600 border border-red-100 flex items-center justify-center mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Belum Ada Kontak Darurat</h2>
            <p class="text-sm text-slate-500 mt-1">Belum ada kontak darurat yang dipublikasikan oleh operator desa.</p>
        </div>
    @else
        {{-- Bar Pencarian & Filter Kategori --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori kontak darurat">
                <button type="button"
                        data-kontak-filter="all"
                        aria-pressed="true"
                        class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-red-700 text-white shadow-sm transition cursor-pointer">
                    Semua ({{ $kontaks->count() }})
                </button>
                @foreach($kategoriKeys as $katKey)
                    @php $katLabel = \App\Models\KontakDarurat::KATEGORI_LIST[$katKey] ?? ucfirst((string) $katKey); @endphp
                    <button type="button"
                            data-kontak-filter="{{ $katKey }}"
                            aria-pressed="false"
                            class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-red-50 hover:text-red-800 transition cursor-pointer">
                        {{ $katLabel }}
                    </button>
                @endforeach
            </div>

            <div class="relative w-full lg:w-80">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                <input type="text"
                       id="kontak-search"
                       placeholder="Cari instansi, petugas, pos, atau nomor..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 focus:bg-white transition">
            </div>
        </div>

        {{-- Grid Kartu Kontak Darurat --}}
        <div id="kontak-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($kontaks as $kontak)
                @php
                    $theme = $themeMap[$kontak->kategori] ?? $themeMap['lainnya'];
                    $cleanPhone = preg_replace('/[^0-9+]/', '', (string) $kontak->nomor_telepon);
                    $searchBlob = mb_strtolower(
                        $kontak->kategori_label . ' ' .
                        $kontak->nama_instansi . ' ' .
                        ($kontak->nama_petugas ?? '') . ' ' .
                        ($kontak->alamat_pos ?? '') . ' ' .
                        ($kontak->keterangan ?? '') . ' ' .
                        $kontak->nomor_telepon
                    );
                @endphp
                <article data-kontak-card
                         data-kategori="{{ $kontak->kategori }}"
                         data-search="{{ $searchBlob }}"
                         class="group bg-white rounded-2xl border border-slate-200 border-t-4 {{ $theme['borderTop'] }} shadow-sm hover:shadow-xl hover:border-slate-300 transition-all duration-300 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-12 h-12 rounded-2xl border flex items-center justify-center flex-shrink-0 {{ $theme['iconBg'] }}">
                                    @if($kontak->kategori === 'babinsa')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    @elseif($kontak->kategori === 'bhabinkamtibmas')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    @elseif($kontak->kategori === 'ambulan')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    @elseif($kontak->kategori === 'damkar')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold uppercase tracking-wider {{ $theme['badge'] }}">
                                        {{ $kontak->kategori_label }}
                                    </span>
                                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 mt-1.5 leading-snug">
                                        {{ $kontak->nama_instansi }}
                                    </h2>
                                </div>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-50 text-green-700 border border-green-200 text-[11px] font-semibold flex-shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                                <span>Aktif</span>
                            </span>
                        </div>

                        <div class="space-y-2 text-sm text-slate-600 bg-slate-50/80 rounded-xl p-4 border border-slate-100">
                            @if($kontak->nama_petugas)
                                <div class="flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>Petugas: <strong class="font-semibold text-slate-800">{{ $kontak->nama_petugas }}</strong></span>
                                </div>
                            @endif
                            @if($kontak->alamat_pos)
                                <div class="flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $kontak->alamat_pos }}</span>
                                </div>
                            @endif
                            @if($kontak->keterangan)
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-1 border-t border-slate-200/70">
                                    {{ $kontak->keterangan }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <a href="tel:{{ $cleanPhone }}"
                           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-white font-bold text-sm shadow-sm transition {{ $theme['btn'] }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span class="tabular-nums">{{ $kontak->nomor_telepon }}</span>
                        </a>
                        <button type="button"
                                data-copy-phone="{{ $kontak->nomor_telepon }}"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span data-copy-label>Salin</span>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="kontak-empty-state" class="hidden bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-600 shadow-sm">
            Tidak ada kontak darurat yang cocok dengan pencarian atau kategori tersebut.
        </div>

        {{-- Panduan Singkat Pelaporan Darurat --}}
        <div class="bg-gradient-to-r from-green-900 to-green-800 rounded-2xl p-6 sm:p-8 text-white shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <span class="inline-block px-3 py-1 rounded-full bg-yellow-400 text-green-950 text-[11px] font-bold uppercase tracking-wider mb-2">Panduan Cepat</span>
                    <h2 class="text-xl font-bold">Saat Menghubungi Layanan Darurat</h2>
                    <p class="text-green-100/90 text-sm mt-1">Agar petugas dapat bergerak lebih cepat dan tepat ke lokasi kejadian, sampaikan 3 hal berikut:</p>
                </div>
                <div class="grid sm:grid-cols-3 gap-3 flex-1">
                    <div class="bg-white/10 border border-white/15 rounded-xl p-3.5">
                        <div class="text-yellow-300 font-bold text-xs mb-1">1. Lokasi Jelas</div>
                        <p class="text-xs text-green-100 leading-relaxed">Sebutkan nama dusun, RT/RW, atau patokan terdekat.</p>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-xl p-3.5">
                        <div class="text-yellow-300 font-bold text-xs mb-1">2. Jenis Kejadian</div>
                        <p class="text-xs text-green-100 leading-relaxed">Jelaskan kondisi darurat, jumlah korban, atau kebutuhan bantuan.</p>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-xl p-3.5">
                        <div class="text-yellow-300 font-bold text-xs mb-1">3. Nomor Aktif</div>
                        <p class="text-xs text-green-100 leading-relaxed">Pastikan nomor ponsel tetap aktif agar petugas dapat menghubungi kembali.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    (function () {
        const filterBtns = Array.from(document.querySelectorAll('[data-kontak-filter]'));
        const searchInput = document.getElementById('kontak-search');
        const cards = Array.from(document.querySelectorAll('[data-kontak-card]'));
        const emptyState = document.getElementById('kontak-empty-state');

        let activeKategori = 'all';

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                const kat = card.getAttribute('data-kategori') || '';
                const text = card.getAttribute('data-search') || '';
                const matchKat = activeKategori === 'all' || kat === activeKategori;
                const matchSearch = !q || text.includes(q);
                const show = matchKat && matchSearch;

                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visible > 0);
            }
        }

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', function () {
                activeKategori = btn.getAttribute('data-kontak-filter') || 'all';
                filterBtns.forEach((b) => {
                    const selected = b === btn;
                    b.setAttribute('aria-pressed', String(selected));
                    b.classList.toggle('bg-red-700', selected);
                    b.classList.toggle('text-white', selected);
                    b.classList.toggle('shadow-sm', selected);
                    b.classList.toggle('bg-slate-100', !selected);
                    b.classList.toggle('text-slate-700', !selected);
                });
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);

        document.querySelectorAll('[data-copy-phone]').forEach((btn) => {
            btn.addEventListener('click', function () {
                const phone = btn.getAttribute('data-copy-phone') || '';
                const label = btn.querySelector('[data-copy-label]');
                if (!phone || !navigator.clipboard) return;
                navigator.clipboard.writeText(phone).then(() => {
                    if (label) {
                        const prev = label.textContent;
                        label.textContent = 'Tersalin!';
                        setTimeout(() => { label.textContent = prev; }, 1500);
                    }
                }).catch(() => {});
            });
        });
    })();
</script>
@endsection
