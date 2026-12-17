@php
    $pimpinan = $strukturOrganisasi['pimpinan'] ?? null;
    $sekretaris = $strukturOrganisasi['sekretaris'] ?? null;
    $urusan = $strukturOrganisasi['urusan'] ?? collect();
    $stafList = $strukturOrganisasi['staf'] ?? collect();

    $totalPerangkat = ($pimpinan ? 1 : 0) + ($sekretaris ? 1 : 0) + $urusan->count() + $stafList->count();
    $showControls = $totalPerangkat >= 5;
    $stafPreviewLimit = 6;
    $urusanPreviewLimit = 6;

    $urusanGridClass = match ($urusan->count()) {
        1 => 'grid grid-cols-1 max-w-md mx-auto gap-3.5',
        2 => 'grid grid-cols-1 sm:grid-cols-2 max-w-3xl mx-auto gap-3.5',
        default => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5',
    };

    $stafGridClass = match ($stafList->count()) {
        1 => 'grid grid-cols-1 max-w-md mx-auto gap-3.5',
        2 => 'grid grid-cols-1 sm:grid-cols-2 max-w-3xl mx-auto gap-3.5',
        default => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5',
    };
@endphp

<section id="struktur-organisasi"
         class="relative overflow-hidden py-24 sm:py-28 bg-[linear-gradient(180deg,#E2EFE7_0%,#EEF6F1_18%,#F8FCF9_50%,#EEF6F1_82%,#E2EFE7_100%)] shadow-[inset_0_28px_52px_-24px_rgba(0, 128, 53,0.18),inset_0_-28px_52px_-24px_rgba(0, 128, 53,0.16)]">
    {{-- Subtle 3D spatial depth dot-matrix plane --}}
    <div class="pointer-events-none absolute inset-0 opacity-45"
         style="background-image: radial-gradient(rgba(0, 128, 53,0.10) 1px, transparent 1px); background-size: 24px 24px; mask-image: linear-gradient(180deg, transparent 0%, black 20%, black 80%, transparent 100%); -webkit-mask-image: linear-gradient(180deg, transparent 0%, black 20%, black 80%, transparent 100%);"
         aria-hidden="true"></div>

    {{-- Top Natural Gradient 3D Wave Break --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 z-[11] leading-none" aria-hidden="true">
        <svg viewBox="0 0 1440 84" preserveAspectRatio="none" class="w-full h-11 sm:h-16">
            <defs>
                <linearGradient id="strukturWaveTopVeil" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#D2E6DA" stop-opacity="0.72"/>
                    <stop offset="65%" stop-color="#E4F1E9" stop-opacity="0.35"/>
                    <stop offset="100%" stop-color="#EEF6F1" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path fill="url(#strukturWaveTopVeil)" d="M0,0 L1440,0 L1440,48 C1160,84 920,30 690,62 C440,86 210,36 0,64 Z"></path>
        </svg>
    </div>
    <div class="pointer-events-none absolute inset-x-0 top-0 z-[12] leading-none" aria-hidden="true">
        <svg viewBox="0 0 1440 84" preserveAspectRatio="none" class="w-full h-10 sm:h-14 text-white drop-shadow-[0_12px_24px_rgba(0, 128, 53,0.14)]">
            <path fill="currentColor" d="M0,0 L1440,0 L1440,28 C1220,72 960,14 720,48 C480,80 220,16 0,48 Z"></path>
        </svg>
    </div>

    {{-- Bottom Natural Gradient 3D Wave Break --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 z-[11] leading-none" aria-hidden="true">
        <svg viewBox="0 0 1440 84" preserveAspectRatio="none" class="w-full h-11 sm:h-16">
            <defs>
                <linearGradient id="strukturWaveBottomVeil" x1="0" y1="1" x2="0" y2="0">
                    <stop offset="0%" stop-color="#D2E6DA" stop-opacity="0.72"/>
                    <stop offset="65%" stop-color="#E4F1E9" stop-opacity="0.35"/>
                    <stop offset="100%" stop-color="#EEF6F1" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path fill="url(#strukturWaveBottomVeil)" d="M0,84 L1440,84 L1440,36 C1160,0 920,54 690,22 C440,-2 210,48 0,20 Z"></path>
        </svg>
    </div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 z-[12] leading-none" aria-hidden="true">
        <svg viewBox="0 0 1440 84" preserveAspectRatio="none" class="w-full h-10 sm:h-14 text-white drop-shadow-[0_-12px_24px_rgba(0, 128, 53,0.12)]">
            <path fill="currentColor" d="M0,84 L1440,84 L1440,56 C1210,12 950,68 720,34 C480,2 220,62 0,34 Z"></path>
        </svg>
    </div>

    {{-- Ambient 3D Lighting Center Highlight --}}
    <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[56rem] h-[28rem] rounded-full bg-white/55 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Editorial Section Header --}}
        <div class="{{ $showControls ? 'mb-6' : 'border-b border-slate-200 pb-6 mb-10' }}">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#008035]/65 mb-2">
                {{ $portal->struktur_label ?: 'Tata Kelola Pemerintahan' }}
            </p>
            <h3 class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">
                {{ $portal->struktur_judul ?: 'Struktur Organisasi Pemerintah Desa' }}
            </h3>
            @if($portal->struktur_subjudul)
                <p class="text-slate-600 mt-1.5 max-w-2xl text-sm sm:text-base leading-relaxed">
                    {{ $portal->struktur_subjudul }}
                </p>
            @endif
        </div>

        {{-- Unified Control Bar: Tabs Left + Search Right (Responsive) --}}
        @if($showControls)
            <div class="mb-10 border-b border-slate-200 pb-3 lg:pb-0 flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 sm:gap-x-6" role="tablist" aria-label="Filter kelompok perangkat desa">
                    <button type="button"
                            data-struktur-filter="all"
                            class="relative pb-2 lg:pb-3 text-xs sm:text-sm font-bold text-[#008035] border-b-2 border-[#008035] whitespace-nowrap transition cursor-pointer">
                        Semua <span class="ml-1 text-[11px] font-mono text-slate-500">{{ $totalPerangkat }}</span>
                    </button>
                    @if($pimpinan || $sekretaris || $urusan->isNotEmpty())
                        <button type="button"
                                data-struktur-filter="pimpinan-sekretariat"
                                class="relative pb-2 lg:pb-3 text-xs sm:text-sm font-semibold text-slate-500 hover:text-[#008035] border-b-2 border-transparent whitespace-nowrap transition cursor-pointer">
                            Pimpinan &amp; Sekretariat <span class="ml-1 text-[11px] font-mono text-slate-500">{{ ($pimpinan ? 1 : 0) + ($sekretaris ? 1 : 0) + $urusan->count() }}</span>
                        </button>
                    @endif
                    @if($stafList->isNotEmpty())
                        <button type="button"
                                data-struktur-filter="staf"
                                class="relative pb-2 lg:pb-3 text-xs sm:text-sm font-semibold text-slate-500 hover:text-[#008035] border-b-2 border-transparent whitespace-nowrap transition cursor-pointer">
                            Pelaksana &amp; Kewilayahan <span class="ml-1 text-[11px] font-mono text-slate-500">{{ $stafList->count() }}</span>
                        </button>
                    @endif
                </div>

                <div class="w-full lg:w-80 lg:mb-2 shrink-0">
                    <x-portal-search-field id="struktur-search-input" placeholder="Cari nama atau jabatan..." shortcut="/" />
                </div>
            </div>
        @endif

        <div id="struktur-empty-state" class="hidden rounded-xl bg-white border border-slate-200 p-8 text-center text-sm text-slate-500 mb-6">
            Tidak ada perangkat desa yang cocok dengan pencarian Anda.
        </div>

        <div class="space-y-0">
            {{-- Tier 1 & 2: Pimpinan & Sekretaris Desa --}}
            @if($pimpinan || $sekretaris)
                <div data-struktur-section="pimpinan-sekretariat" class="flex flex-col items-center">
                    @if($pimpinan)
                        <div class="w-full flex justify-center"
                             data-struktur-card
                             data-group="pimpinan-sekretariat"
                             data-search="{{ mb_strtolower(trim(($pimpinan->jabatan ?? '') . ' ' . ($pimpinan->nama_pegawai ?? '') . ' ' . ($pimpinan->wilayah ?? ''))) }}">
                            @include('partials.struktur-card', [
                                'item' => $pimpinan,
                                'variant' => 'pimpinan',
                                'badgeLabel' => 'Pimpinan Desa',
                            ])
                        </div>
                    @endif

                    @if($pimpinan && $sekretaris)
                        <div class="flex flex-col items-center" aria-hidden="true">
                            <div class="w-0.5 h-6 bg-[#008035]/20"></div>
                            <span class="w-2 h-2 rounded-full bg-[#008035] ring-2 ring-[#F6FBF7] -my-0.5"></span>
                            <div class="w-0.5 h-4 bg-[#008035]/20"></div>
                        </div>
                    @endif

                    @if($sekretaris)
                        <div class="w-full flex justify-center"
                             data-struktur-card
                             data-group="pimpinan-sekretariat"
                             data-search="{{ mb_strtolower(trim(($sekretaris->jabatan ?? '') . ' ' . ($sekretaris->nama_pegawai ?? '') . ' ' . ($sekretaris->wilayah ?? ''))) }}">
                            @include('partials.struktur-card', [
                                'item' => $sekretaris,
                                'variant' => 'sekretaris',
                                'badgeLabel' => 'Sekretariat Desa',
                            ])
                        </div>
                    @endif
                </div>
            @endif

            {{-- Tier 3: Unsur Sekretariat / Kepala Urusan --}}
            @if($urusan->isNotEmpty())
                <div data-struktur-section="pimpinan-sekretariat" class="flex flex-col items-center">
                    <div class="w-0.5 h-7 bg-[#008035]/20" aria-hidden="true"></div>

                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-white border border-slate-300/90 text-[#008035] text-[11px] font-extrabold uppercase tracking-widest shadow-2xs">
                        <span>Sekretariat &amp; Kepala Urusan</span>
                        <span class="font-mono text-slate-500">{{ $urusan->count() }}</span>
                    </div>

                    @if($urusan->count() === 1)
                        <div class="w-0.5 h-5 bg-[#008035]/20" aria-hidden="true"></div>
                    @elseif($urusan->count() === 2)
                        <div class="w-0.5 h-4 bg-[#008035]/20 sm:hidden" aria-hidden="true"></div>
                        <div class="hidden sm:block relative w-full max-w-3xl h-6" aria-hidden="true">
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 h-3 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 left-1/4 right-1/4 h-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 left-1/4 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 right-1/4 w-0.5 bg-[#008035]/20"></div>
                        </div>
                    @else
                        <div class="w-0.5 h-4 bg-[#008035]/20 lg:hidden" aria-hidden="true"></div>
                        <div class="hidden lg:block relative w-full h-6" aria-hidden="true">
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 h-3 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 left-[16.666%] right-[16.666%] h-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 left-[16.666%] w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 left-1/2 -translate-x-1/2 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 right-[16.666%] w-0.5 bg-[#008035]/20"></div>
                        </div>
                    @endif

                    <div class="w-full {{ $urusanGridClass }}">
                        @foreach($urusan as $index => $item)
                            <div data-struktur-card
                                 data-group="pimpinan-sekretariat"
                                 data-overflow-group="urusan"
                                 @if($index >= $urusanPreviewLimit) data-overflow-hidden="1" @endif
                                 data-search="{{ mb_strtolower(trim(($item->jabatan ?? '') . ' ' . ($item->nama_pegawai ?? '') . ' ' . ($item->wilayah ?? ''))) }}"
                                 class="flex flex-col {{ $index >= $urusanPreviewLimit ? 'hidden' : '' }}">
                                <div class="hidden lg:flex flex-col items-center" aria-hidden="true">
                                    @if($index >= 3)
                                        <div class="w-0.5 h-3 bg-[#008035]/15"></div>
                                    @endif
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#008035]/35 -mb-0.5"></span>
                                </div>
                                <div class="flex-1">
                                    @include('partials.struktur-card', [
                                        'item' => $item,
                                        'variant' => 'default',
                                        'badgeLabel' => 'Sekretariat',
                                    ])
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($urusan->count() > $urusanPreviewLimit)
                        <div class="mt-4 text-center">
                            <button type="button"
                                    data-expand-group="urusan"
                                    data-more-label="Tampilkan Semua Urusan (+{{ $urusan->count() - $urusanPreviewLimit }} lainnya)"
                                    data-less-label="Tampilkan Lebih Sedikit"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-300 hover:border-[#008035] text-xs font-bold text-[#008035] transition cursor-pointer">
                                <span>Tampilkan Semua Urusan (+{{ $urusan->count() - $urusanPreviewLimit }} lainnya)</span>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Tier 4: Pelaksana Teknis, Kewilayahan (Kadus) & Staf Desa --}}
            @if($stafList->isNotEmpty())
                <div data-struktur-section="staf" class="flex flex-col items-center">
                    <div class="w-0.5 h-8 bg-[#008035]/20" aria-hidden="true"></div>

                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg bg-white border border-slate-300/90 text-[#008035] text-[11px] font-extrabold uppercase tracking-widest shadow-2xs">
                        <span>Pelaksana Teknis, Kewilayahan &amp; Staf</span>
                        <span class="font-mono text-slate-500">{{ $stafList->count() }}</span>
                    </div>

                    @if($stafList->count() === 1)
                        <div class="w-0.5 h-5 bg-[#008035]/20" aria-hidden="true"></div>
                    @elseif($stafList->count() === 2)
                        <div class="w-0.5 h-4 bg-[#008035]/20 sm:hidden" aria-hidden="true"></div>
                        <div class="hidden sm:block relative w-full max-w-3xl h-6" aria-hidden="true">
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 h-3 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 left-1/4 right-1/4 h-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 left-1/4 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 right-1/4 w-0.5 bg-[#008035]/20"></div>
                        </div>
                    @else
                        <div class="w-0.5 h-4 bg-[#008035]/20 lg:hidden" aria-hidden="true"></div>
                        <div class="hidden lg:block relative w-full h-6" aria-hidden="true">
                            <div class="absolute left-1/2 -translate-x-1/2 top-0 h-3 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 left-[16.666%] right-[16.666%] h-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 left-[16.666%] w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 left-1/2 -translate-x-1/2 w-0.5 bg-[#008035]/20"></div>
                            <div class="absolute top-3 bottom-0 right-[16.666%] w-0.5 bg-[#008035]/20"></div>
                        </div>
                    @endif

                    <div class="w-full {{ $stafGridClass }}">
                        @foreach($stafList as $index => $item)
                            @php
                                $jabLower = mb_strtolower((string) $item->jabatan);
                                $itemBadge = str_contains($jabLower, 'dusun') || !empty($item->wilayah)
                                    ? 'Kewilayahan'
                                    : (str_contains($jabLower, 'kasi') ? 'Pelaksana Teknis' : 'Staf Desa');
                            @endphp
                            <div data-struktur-card
                                 data-group="staf"
                                 data-overflow-group="staf"
                                 @if($index >= $stafPreviewLimit) data-overflow-hidden="1" @endif
                                 data-search="{{ mb_strtolower(trim(($item->jabatan ?? '') . ' ' . ($item->nama_pegawai ?? '') . ' ' . ($item->wilayah ?? ''))) }}"
                                 class="flex flex-col {{ $index >= $stafPreviewLimit ? 'hidden' : '' }}">
                                <div class="hidden lg:flex flex-col items-center" aria-hidden="true">
                                    @if($index >= 3)
                                        <div class="w-0.5 h-3 bg-[#008035]/15"></div>
                                    @endif
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#008035]/35 -mb-0.5"></span>
                                </div>
                                <div class="flex-1">
                                    @include('partials.struktur-card', [
                                        'item' => $item,
                                        'variant' => 'default',
                                        'badgeLabel' => $itemBadge,
                                    ])
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($stafList->count() > $stafPreviewLimit)
                        <div class="mt-5 text-center">
                            <button type="button"
                                    data-expand-group="staf"
                                    data-more-label="Tampilkan Semua Perangkat (+{{ $stafList->count() - $stafPreviewLimit }} lainnya)"
                                    data-less-label="Tampilkan Lebih Sedikit"
                                    class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-white border border-slate-300 hover:border-[#008035] text-xs font-bold text-[#008035] transition cursor-pointer">
                                <span>Tampilkan Semua Perangkat (+{{ $stafList->count() - $stafPreviewLimit }} lainnya)</span>
                            </button>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>

<div id="struktur-foto-drawer"
     class="hidden fixed inset-0 z-[9999] flex justify-end bg-slate-950/55 backdrop-blur-[2px]"
     role="dialog"
     aria-modal="true"
     aria-labelledby="struktur-dr-nama">
    <div id="struktur-drawer-backdrop" class="flex-1 cursor-pointer" aria-hidden="true"></div>

    <aside id="struktur-drawer-panel"
           style="width: 420px; max-width: 92vw; min-width: min(320px, 100vw);"
           class="relative h-full bg-white shadow-2xl border-l border-slate-200 flex flex-col transform transition-transform duration-200 translate-x-full">
        {{-- Left-edge Drag Handle for Resizing (High Contrast & Visible) --}}
        <div id="struktur-drawer-resize-handle"
             role="separator"
             aria-orientation="vertical"
             aria-label="Seret untuk memperbesar atau memperkecil panel"
             title="Seret ke kiri/kanan untuk mengubah lebar"
             style="touch-action: none;"
             class="hidden sm:flex group absolute inset-y-0 -left-5 w-7 cursor-ew-resize items-center justify-end z-30 select-none">
            <div class="w-1 h-full bg-transparent group-hover:bg-[#FEC700] transition-colors"></div>
            <div class="absolute right-1.5 flex items-center justify-center w-6 h-16 rounded-l-xl bg-[#008035] border border-r-0 border-[#FEC700] shadow-lg group-hover:bg-[#006B2C] group-active:scale-95 transition">
                <div class="flex gap-1" aria-hidden="true">
                    <span class="w-0.5 h-6 rounded-full bg-[#FEC700]"></span>
                    <span class="w-0.5 h-6 rounded-full bg-[#FEC700]/75"></span>
                </div>
            </div>
        </div>

        {{-- Drawer Header --}}
        <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <p id="struktur-dr-kelompok" class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700] truncate"></p>
                <h4 id="struktur-dr-nama" class="font-extrabold text-base truncate mt-0.5"></h4>
                <p id="struktur-dr-jabatan" class="text-xs text-white/80 truncate"></p>
            </div>
            <button type="button"
                    id="struktur-dr-close"
                    class="p-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition cursor-pointer shrink-0"
                    aria-label="Tutup panel">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Drawer Body --}}
        <div class="flex-1 overflow-y-auto p-5 space-y-5 bg-[#F6FBF7]/50">
            <div class="rounded-xl overflow-hidden bg-slate-100 border border-slate-200/90 shadow-xs flex items-center justify-center">
                <img id="struktur-dr-img" src="" alt="" class="w-full max-h-[48vh] object-contain">
            </div>

            <div class="rounded-xl bg-white border border-slate-200/90 divide-y divide-slate-100 text-xs">
                <div class="px-4 py-3 flex items-center justify-between gap-3">
                    <span class="text-slate-500 font-medium shrink-0">Jabatan</span>
                    <span id="struktur-dr-detail-jabatan" class="font-bold text-[#008035] text-right"></span>
                </div>
                <div class="px-4 py-3 flex items-center justify-between gap-3">
                    <span class="text-slate-500 font-medium shrink-0">Kelompok</span>
                    <span id="struktur-dr-detail-kelompok" class="font-semibold text-slate-800 text-right"></span>
                </div>
                <div id="struktur-dr-wilayah-wrap" class="hidden px-4 py-3 flex items-center justify-between gap-3">
                    <span class="text-slate-500 font-medium shrink-0">Wilayah / Dusun</span>
                    <span id="struktur-dr-wilayah" class="font-semibold text-slate-800 text-right"></span>
                </div>
                <div id="struktur-dr-nipd-wrap" class="hidden px-4 py-3 flex items-center justify-between gap-3">
                    <span class="text-slate-500 font-medium shrink-0">NIPD</span>
                    <span id="struktur-dr-nipd" class="font-mono font-semibold text-slate-800 tabular-nums text-right"></span>
                </div>
            </div>
        </div>
    </aside>
</div>

<script>
    (function () {
        const drawer = document.getElementById('struktur-foto-drawer');
        if (drawer && drawer.dataset.bound !== '1') {
            drawer.dataset.bound = '1';

            const panel = document.getElementById('struktur-drawer-panel');
            const backdrop = document.getElementById('struktur-drawer-backdrop');
            const resizeHandle = document.getElementById('struktur-drawer-resize-handle');
            const img = document.getElementById('struktur-dr-img');
            const namaEl = document.getElementById('struktur-dr-nama');
            const jabEl = document.getElementById('struktur-dr-jabatan');
            const kelEl = document.getElementById('struktur-dr-kelompok');
            const detailJabEl = document.getElementById('struktur-dr-detail-jabatan');
            const detailKelEl = document.getElementById('struktur-dr-detail-kelompok');
            const wilayahWrap = document.getElementById('struktur-dr-wilayah-wrap');
            const wilayahEl = document.getElementById('struktur-dr-wilayah');
            const nipdWrap = document.getElementById('struktur-dr-nipd-wrap');
            const nipdEl = document.getElementById('struktur-dr-nipd');
            const closeBtn = document.getElementById('struktur-dr-close');
            const chatWidget = document.getElementById('portal-chat-widget');

            function syncChatWidget(isOpen, disableTransition = false) {
                if (!chatWidget) return;
                if (disableTransition) {
                    chatWidget.style.transition = 'none';
                } else {
                    chatWidget.style.transition = '';
                }

                if (!isOpen) {
                    chatWidget.style.transform = '';
                    chatWidget.style.zIndex = '';
                    return;
                }

                const panelWidth = panel ? panel.getBoundingClientRect().width : 420;
                const shiftLeft = Math.min(panelWidth, Math.max(0, window.innerWidth - 190));
                chatWidget.style.transform = `translateX(-${shiftLeft}px)`;
                chatWidget.style.zIndex = '10000';
            }

            function openDrawer() {
                drawer.classList.remove('hidden');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
                requestAnimationFrame(() => {
                    panel?.classList.remove('translate-x-full');
                    syncChatWidget(true);
                });
            }

            function closeDrawer() {
                panel?.classList.add('translate-x-full');
                syncChatWidget(false);
                setTimeout(() => {
                    drawer.classList.add('hidden');
                    document.documentElement.style.overflow = '';
                    document.body.style.overflow = '';
                }, 180);
            }

            document.querySelectorAll('[data-struktur-foto]').forEach((cardBtn) => {
                const triggerOpen = function () {
                    if (document.getElementById('wy-editor-root')?.classList.contains('wy-edit-mode')) return;
                    if (!img) return;
                    const nama = cardBtn.getAttribute('data-struktur-nama') || '';
                    const jabatan = cardBtn.getAttribute('data-struktur-jabatan') || '';
                    const kelompok = cardBtn.getAttribute('data-struktur-kelompok') || 'Perangkat Desa';
                    const wilayah = (cardBtn.getAttribute('data-struktur-wilayah') || '').trim();
                    const nipd = (cardBtn.getAttribute('data-struktur-nipd') || '').trim();

                    img.src = cardBtn.getAttribute('data-struktur-foto') || '';
                    img.alt = nama;
                    if (namaEl) namaEl.textContent = nama;
                    if (jabEl) jabEl.textContent = jabatan;
                    if (kelEl) kelEl.textContent = kelompok;
                    if (detailJabEl) detailJabEl.textContent = jabatan;
                    if (detailKelEl) detailKelEl.textContent = kelompok;

                    if (wilayahWrap && wilayahEl) {
                        wilayahEl.textContent = wilayah;
                        wilayahWrap.classList.toggle('hidden', !wilayah);
                    }
                    if (nipdWrap && nipdEl) {
                        nipdEl.textContent = nipd;
                        nipdWrap.classList.toggle('hidden', !nipd);
                    }
                    openDrawer();
                };

                cardBtn.addEventListener('click', triggerOpen);
                cardBtn.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        triggerOpen();
                    }
                });
            });

            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                    closeDrawer();
                }
            });

            // Resizable left-edge drag handle (clamped safely to avoid empty/overflowing drawer)
            if (resizeHandle && panel) {
                let isResizing = false;
                let startX = 0;
                let startWidth = 420;

                const clampWidth = (w) => {
                    const minW = Math.min(320, window.innerWidth);
                    const maxW = Math.min(760, Math.floor(window.innerWidth * 0.92));
                    return Math.max(minW, Math.min(maxW, w));
                };

                resizeHandle.addEventListener('pointerdown', (e) => {
                    isResizing = true;
                    startX = e.clientX;
                    startWidth = panel.getBoundingClientRect().width;
                    panel.classList.remove('transition-transform', 'duration-200');
                    document.body.style.cursor = 'ew-resize';
                    document.body.style.userSelect = 'none';
                    resizeHandle.setPointerCapture?.(e.pointerId);
                });

                window.addEventListener('pointermove', (e) => {
                    if (!isResizing) return;
                    const deltaX = startX - e.clientX;
                    panel.style.width = clampWidth(startWidth + deltaX) + 'px';
                    syncChatWidget(true, true);
                });

                window.addEventListener('pointerup', () => {
                    if (!isResizing) return;
                    isResizing = false;
                    panel.classList.add('transition-transform', 'duration-200');
                    syncChatWidget(true, false);
                    document.body.style.cursor = '';
                    document.body.style.userSelect = '';
                });

                window.addEventListener('resize', () => {
                    if (!drawer.classList.contains('hidden')) {
                        panel.style.width = clampWidth(panel.getBoundingClientRect().width) + 'px';
                        syncChatWidget(true, true);
                    }
                });
            }
        }

        const root = document.getElementById('struktur-organisasi');
        if (!root || root.dataset.filterBound === '1') return;
        root.dataset.filterBound = '1';

        let activeFilter = 'all';
        const expandedGroups = {};
        const filterBtns = root.querySelectorAll('[data-struktur-filter]');
        const searchInput = document.getElementById('struktur-search-input');
        const searchCount = document.getElementById('struktur-search-input-count');
        const searchClear = document.getElementById('struktur-search-input-clear');
        const searchKbd = document.getElementById('struktur-search-input-kbd');
        const cards = root.querySelectorAll('[data-struktur-card]');
        const sections = root.querySelectorAll('[data-struktur-section]');
        const expandBtns = root.querySelectorAll('[data-expand-group]');
        const emptyState = document.getElementById('struktur-empty-state');

        function applyView() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            const isFiltering = activeFilter !== 'all' || query !== '';
            let totalVisible = 0;

            cards.forEach((card) => {
                const group = card.getAttribute('data-group') || '';
                const overflowGroup = card.getAttribute('data-overflow-group') || '';
                const isOverflowItem = card.getAttribute('data-overflow-hidden') === '1';
                const searchText = card.getAttribute('data-search') || '';

                const matchesFilter = activeFilter === 'all' || group === activeFilter;
                const matchesQuery = query === '' || searchText.includes(query);
                const hiddenByCollapse = !isFiltering && isOverflowItem && !expandedGroups[overflowGroup];

                const visible = matchesFilter && matchesQuery && !hiddenByCollapse;
                card.classList.toggle('hidden', !visible);
                if (visible) totalVisible++;
            });

            if (searchCount && searchClear) {
                const hasQuery = query !== '';
                searchClear.classList.toggle('hidden', !hasQuery);
                searchClear.classList.toggle('inline-flex', hasQuery);
                searchCount.classList.toggle('hidden', !hasQuery);
                if (hasQuery) {
                    searchCount.textContent = totalVisible + ' hasil';
                }
                if (searchKbd) {
                    searchKbd.classList.toggle('sm:inline-flex', !hasQuery);
                    searchKbd.classList.toggle('hidden', hasQuery);
                }
            }

            sections.forEach((sec) => {
                const secCards = sec.querySelectorAll('[data-struktur-card]');
                const hasVisible = Array.from(secCards).some((c) => !c.classList.contains('hidden'));
                sec.classList.toggle('hidden', !hasVisible);
            });

            expandBtns.forEach((btn) => {
                const group = btn.getAttribute('data-expand-group') || '';
                btn.parentElement?.classList.toggle('hidden', isFiltering);
                const labelEl = btn.querySelector('span');
                if (labelEl) {
                    labelEl.textContent = expandedGroups[group]
                        ? (btn.getAttribute('data-less-label') || 'Tampilkan Lebih Sedikit')
                        : (btn.getAttribute('data-more-label') || 'Tampilkan Semua');
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', totalVisible > 0);
            }
        }

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeFilter = btn.getAttribute('data-struktur-filter') || 'all';
                filterBtns.forEach((b) => {
                    const isActive = b === btn;
                    b.classList.toggle('font-bold', isActive);
                    b.classList.toggle('text-[#008035]', isActive);
                    b.classList.toggle('border-[#008035]', isActive);
                    b.classList.toggle('font-semibold', !isActive);
                    b.classList.toggle('text-slate-500', !isActive);
                    b.classList.toggle('border-transparent', !isActive);
                });
                applyView();
            });
        });

        searchInput?.addEventListener('input', applyView);

        searchClear?.addEventListener('click', () => {
            if (!searchInput) return;
            searchInput.value = '';
            searchInput.focus();
            applyView();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && searchInput && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName || '')) {
                e.preventDefault();
                searchInput.focus();
            }
        });

        expandBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const group = btn.getAttribute('data-expand-group') || '';
                expandedGroups[group] = !expandedGroups[group];
                applyView();
            });
        });
    })();
</script>
