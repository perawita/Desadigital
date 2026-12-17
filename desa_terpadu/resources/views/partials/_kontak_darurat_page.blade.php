@php
    $inEditor = $inEditor ?? false;
    $kdHdr = $kdHdr ?? $portal->getPageHeader('kontak_darurat');
    $kategoriList = $kategoriList ?? \App\Models\KontakDarurat::KATEGORI_LIST;

    $nationalHotlines = [
        [
            'number' => '112',
            'title'  => 'Darurat Terpadu',
            'desc'   => 'Layanan panggilan darurat terpadu bebas pulsa 24 jam',
            'accent' => 'bg-emerald-50 text-[#008035] border-emerald-200 group-hover:bg-[#008035] group-hover:text-[#FEC700]',
            'tag'    => 'Terpadu 24 Jam',
            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>',
        ],
        [
            'number' => '110',
            'title'  => 'Polisi',
            'desc'   => 'Gangguan keamanan, ketertiban, dan tindak kriminalitas',
            'accent' => 'bg-blue-50 text-blue-700 border-blue-200 group-hover:bg-blue-700 group-hover:text-white',
            'tag'    => 'Keamanan',
            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
        ],
        [
            'number' => '113',
            'title'  => 'Pemadam Kebakaran',
            'desc'   => 'Penanganan kebakaran, evakuasi, dan penyelamatan',
            'accent' => 'bg-orange-50 text-orange-600 border-orange-200 group-hover:bg-orange-600 group-hover:text-white',
            'tag'    => 'Damkar',
            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z"/>',
        ],
        [
            'number' => '119',
            'title'  => 'Layanan Medis',
            'desc'   => 'Ambulans gawat darurat dan pertolongan medis cepat',
            'accent' => 'bg-rose-50 text-rose-600 border-rose-200 group-hover:bg-rose-600 group-hover:text-white',
            'tag'    => 'Medis / PSC',
            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>',
        ],
    ];

    $themeMap = [
        'babinsa' => [
            'label'   => 'Babinsa',
            'strip'   => 'bg-[#008035]',
            'iconBg'  => 'bg-emerald-50 text-[#008035] border-emerald-200/80',
            'badge'   => 'bg-emerald-50 text-[#006B2C] border-emerald-200',
            'svg'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
        ],
        'bhabinkamtibmas' => [
            'label'   => 'Bhabinkamtibmas',
            'strip'   => 'bg-blue-700',
            'iconBg'  => 'bg-blue-50 text-blue-700 border-blue-200/80',
            'badge'   => 'bg-blue-50 text-blue-800 border-blue-200',
            'svg'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/>',
        ],
        'ambulan' => [
            'label'   => 'Ambulans',
            'strip'   => 'bg-rose-600',
            'iconBg'  => 'bg-rose-50 text-rose-600 border-rose-200/80',
            'badge'   => 'bg-rose-50 text-rose-700 border-rose-200',
            'svg'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>',
        ],
        'damkar' => [
            'label'   => 'Damkar',
            'strip'   => 'bg-orange-600',
            'iconBg'  => 'bg-orange-50 text-orange-600 border-orange-200/80',
            'badge'   => 'bg-orange-50 text-orange-700 border-orange-200',
            'svg'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z"/>',
        ],
        'lainnya' => [
            'label'   => 'Layanan Desa',
            'strip'   => 'bg-[#006B2C]',
            'iconBg'  => 'bg-slate-100 text-slate-700 border-slate-200',
            'badge'   => 'bg-slate-100 text-slate-700 border-slate-200',
            'svg'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>',
        ],
    ];

    $orderedCats = ['babinsa', 'bhabinkamtibmas', 'ambulan', 'damkar'];
    $availableCats = $kontaks->pluck('kategori')->unique()->values()->all();
    $filterCats = collect($orderedCats)
        ->merge(collect($availableCats)->diff($orderedCats))
        ->filter(fn ($k) => in_array($k, $availableCats, true) || in_array($k, $orderedCats, true))
        ->values();

    $guideSteps = [
        [
            'num'   => '01',
            'title' => 'Lokasi Kejadian',
            'desc'  => 'Sebutkan nama dusun, RT/RW, atau patokan terdekat dengan jelas agar petugas cepat menjangkau titik lokasi.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>',
        ],
        [
            'num'   => '02',
            'title' => 'Jenis Kejadian',
            'desc'  => 'Jelaskan situasi secara ringkas dan akurat (medis, kebakaran, keamanan, atau bencana) serta kondisi terkini.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>',
        ],
        [
            'num'   => '03',
            'title' => 'Nomor yang Bisa Dihubungi',
            'desc'  => 'Pastikan nomor telepon Anda aktif agar petugas piket dapat menghubungi kembali untuk koordinasi lanjutan.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>',
        ],
    ];
@endphp

{{-- 1. HERO SECTION (Ringkas & Akses Cepat) --}}
<div @if($inEditor) data-wy-card data-wy-hero-section @endif class="relative">
    @if($inEditor)
        <button type="button" data-wy-control onclick="openPageHeaderDrawer()"
                class="hidden absolute top-3 right-4 z-20 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-extrabold hover:bg-[#FEC700] hover:text-[#052E16] transition cursor-pointer">
            ✎ Edit Banner Kontak Darurat
        </button>
    @endif

    <x-portal-page-hero
        :flush-bottom="true"
        :eyebrow="'<span class=&quot;inline-flex items-center gap-2&quot;><span class=&quot;relative flex h-2 w-2&quot;><span class=&quot;animate-ping absolute inline-flex h-full w-full rounded-full bg-[#FEC700] opacity-75&quot;></span><span class=&quot;relative inline-flex rounded-full h-2 w-2 bg-[#FEC700]&quot;></span></span><span data-header-bind=&quot;eyebrow_text&quot;>' . e($kdHdr['eyebrow'] ?: 'Layanan Darurat Desa') . '</span></span>'"
        :title="$kdHdr['title']"
        :description="$kdHdr['description']"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('portal')],
            ['label' => 'Kontak Darurat'],
        ]"
    >
        <x-slot:aside>
            <div class="w-full lg:w-[340px] bg-white/[0.09] backdrop-blur-md rounded-2xl p-4 border border-white/15 shadow-[0_12px_30px_-10px_rgba(0,0,0,0.3)]">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <p data-header-bind="aside_title" class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#FEC700]">
                        {{ $kdHdr['aside_title'] ?: 'Nomor Darurat Nasional' }}
                    </p>
                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-white/80">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FEC700]"></span> 24 Jam
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-2">
                    @foreach($nationalHotlines as $hotline)
                        <a href="tel:{{ $hotline['number'] }}"
                           class="group flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] border border-white/15 hover:border-[#FEC700] transition">
                            <span class="text-sm font-extrabold tabular-nums">{{ $hotline['number'] }}</span>
                            <span class="text-[11px] font-semibold text-white/85 group-hover:text-[#052E16] truncate">{{ $hotline['title'] === 'Pemadam Kebakaran' ? 'Damkar' : ($hotline['title'] === 'Darurat Terpadu' ? 'Terpadu' : ($hotline['title'] === 'Layanan Medis' ? 'Medis' : $hotline['title'])) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </x-slot:aside>
    </x-portal-page-hero>
</div>

{{-- 2. NOMOR DARURAT NASIONAL (Compact Service Cards) --}}
<section aria-labelledby="hotline-nasional-heading" class="bg-white border-b border-slate-200/80 py-7 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
            <div>
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#008035]">Hotline Nasional · Bebas Pulsa</span>
                <h2 id="hotline-nasional-heading" class="pd-display text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">
                    Nomor Darurat Nasional
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-500">
                Ketuk kartu untuk langsung melakukan panggilan darurat (<code class="font-semibold text-[#006B2C]">tel:</code>).
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            @foreach($nationalHotlines as $hotline)
                <a href="tel:{{ $hotline['number'] }}"
                   class="group flex items-start gap-3.5 p-4 rounded-2xl bg-[#F6FBF7]/75 hover:bg-white border border-slate-200/90 hover:border-[#008035]/40 shadow-xs hover:shadow-md transition-all">
                    <div class="w-11 h-11 rounded-xl border flex items-center justify-center shrink-0 transition-colors {{ $hotline['accent'] }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            {!! $hotline['icon'] !!}
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="pd-display text-2xl font-extrabold text-slate-900 group-hover:text-[#008035] tabular-nums leading-none transition-colors">
                                {{ $hotline['number'] }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-[#008035] opacity-80 group-hover:opacity-100">
                                Panggil &rarr;
                            </span>
                        </div>
                        <p class="text-sm font-bold text-slate-800 mt-1.5 leading-snug">{{ $hotline['title'] }}</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed line-clamp-2">{{ $hotline['desc'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 3 & 4. DIREKTORI KONTAK DARURAT DESA + PENCARIAN & FILTER --}}
<section aria-labelledby="direktori-kontak-heading" class="bg-[#F6FBF7] py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-100/80 text-[#006B2C] text-[10px] font-extrabold uppercase tracking-[0.16em]">
                    Direktori Layanan Desa
                </span>
                <h2 id="direktori-kontak-heading" class="pd-display text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">
                    Daftar Kontak Darurat Desa
                </h2>
                <p class="text-sm text-slate-600 mt-1">
                    Hubungi posko keamanan, layanan medis, dan tim penanggulangan darurat wilayah Desa Karombo.
                </p>
            </div>
            <div class="inline-flex items-center gap-2 self-start sm:self-end px-3.5 py-1.5 rounded-full bg-white border border-slate-200/90 text-xs font-bold text-slate-700 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-[#008035]"></span>
                <span id="kontak-visible-count">{{ $kontaks->count() }}</span>
                <span>Layanan Terdaftar</span>
            </div>
        </div>

        {{-- Search & Filter Toolbar --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4 sm:p-5 mb-7 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z"/>
                        </svg>
                    </span>
                    <input type="search"
                           id="kontak-search"
                           autocomplete="off"
                           placeholder="Cari nama instansi, nama petugas, atau lokasi pos..."
                           class="w-full pl-10 pr-9 py-2.5 rounded-xl border border-slate-200 bg-[#F6FBF7]/60 focus:bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#008035]/25 focus:border-[#008035] transition">
                    <button type="button" id="kontak-search-clear" aria-label="Bersihkan pencarian"
                            class="hidden absolute inset-y-0 right-2.5 my-auto w-6 h-6 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 items-center justify-center text-xs font-bold cursor-pointer">
                        &times;
                    </button>
                </div>

                @if($inEditor)
                    <button type="button" data-wy-control onclick="openKontakDrawer()"
                            class="hidden items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shrink-0 transition shadow-xs">
                        + Tambah Kontak
                    </button>
                @endif
            </div>

            {{-- Category Filter Pills --}}
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter kategori layanan darurat">
                <button type="button"
                        data-kontak-filter="all"
                        role="tab"
                        aria-selected="true"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#008035] text-[#FEC700] border border-[#008035] shadow-xs transition cursor-pointer">
                    <span>Semua Kategori</span>
                    <span class="px-1.5 py-0.2 rounded-full bg-white/15 text-[10px] font-extrabold">{{ $kontaks->count() }}</span>
                </button>
                @foreach($filterCats as $kat)
                    @php
                        $katTheme = $themeMap[$kat] ?? $themeMap['lainnya'];
                        $katLabel = $katTheme['label'] ?? ($kategoriList[$kat] ?? ucfirst($kat));
                        $katCount = $kontaks->where('kategori', $kat)->count();
                    @endphp
                    @if($katCount > 0 || in_array($kat, $orderedCats, true))
                        <button type="button"
                                data-kontak-filter="{{ $kat }}"
                                role="tab"
                                aria-selected="false"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-slate-50 hover:bg-emerald-50/70 text-slate-600 hover:text-[#008035] border border-slate-200 transition cursor-pointer">
                            <span>{{ $katLabel }}</span>
                            <span class="text-[10px] font-bold text-slate-400">{{ $katCount }}</span>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- 2-Column Directory Grid --}}
        <div id="kontak-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 {{ $kontaks->isEmpty() ? 'hidden' : '' }}">
            @foreach($kontaks as $kontak)
                @php
                    $theme = $themeMap[$kontak->kategori] ?? $themeMap['lainnya'];
                    $katDisplay = $theme['label'] ?? $kontak->kategori_label;
                    $cleanPhone = preg_replace('/[^0-9+]/', '', (string) $kontak->nomor_telepon);
                    $searchBlob = strtolower(trim(implode(' ', [
                        $kontak->nama_instansi,
                        $kontak->nama_petugas,
                        $kontak->alamat_pos,
                        $kontak->keterangan,
                        $kontak->nomor_telepon,
                        $katDisplay,
                    ])));
                @endphp

                <article data-kontak-card
                         @if($inEditor) data-wy-card @if(!$kontak->is_published) data-wy-draft @endif @endif
                         data-kategori="{{ $kontak->kategori }}"
                         data-search="{{ $searchBlob }}"
                         class="group relative flex flex-col justify-between bg-white rounded-2xl border border-slate-200/90 hover:border-[#008035]/40 shadow-xs hover:shadow-md transition-all overflow-hidden {{ ($inEditor && !$kontak->is_published) ? 'opacity-70 ring-1 ring-amber-300' : '' }}">
                    <div class="h-1 w-full {{ $theme['strip'] }}"></div>

                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                        <div>
                            {{-- Top Row: Icon + Category + Status --}}
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-2xl border flex items-center justify-center shrink-0 {{ $theme['iconBg'] }}">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            {!! $theme['svg'] !!}
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold tracking-wide {{ $theme['badge'] }}">
                                                {{ $katDisplay }}
                                            </span>
                                            @if($inEditor && !$kontak->is_published)
                                                <span data-wy-control class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-extrabold uppercase tracking-wider">
                                                    Disembunyikan
                                                </span>
                                            @endif
                                        </div>
                                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-1.5 leading-snug">
                                            {{ $kontak->nama_instansi }}
                                        </h3>
                                    </div>
                                </div>

                                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $kontak->is_published ? 'bg-emerald-50 text-[#008035] border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }} border text-[11px] font-bold shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $kontak->is_published ? 'bg-[#008035]' : 'bg-slate-400' }}"></span>
                                    {{ $kontak->is_published ? 'Siaga' : 'Draft' }}
                                </span>
                            </div>

                            {{-- Details --}}
                            <div class="mt-4 space-y-2.5 text-sm text-slate-600 bg-[#F6FBF7]/80 rounded-xl p-4 border border-emerald-950/[0.06]">
                                <div class="flex items-center gap-2.5 text-slate-800">
                                    <svg class="w-4 h-4 text-[#008035] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                                    </svg>
                                    <span class="font-extrabold tabular-nums tracking-wide text-slate-900">{{ $kontak->nomor_telepon }}</span>
                                </div>

                                @if($kontak->nama_petugas)
                                    <div class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>Petugas: <strong class="font-semibold text-slate-800">{{ $kontak->nama_petugas }}</strong></span>
                                    </div>
                                @endif

                                @if($kontak->alamat_pos)
                                    <div class="flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>{{ $kontak->alamat_pos }}</span>
                                    </div>
                                @endif

                                @if($kontak->keterangan)
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-2 border-t border-slate-200/70">
                                        {{ $kontak->keterangan }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div>
                            {{-- CTA Actions --}}
                            <div class="mt-5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                <a href="tel:{{ $cleanPhone }}"
                                   class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-white font-bold text-sm shadow-xs transition">
                                    <svg class="w-4 h-4 text-[#FEC700] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>Hubungi Sekarang</span>
                                </a>

                                <button type="button"
                                        data-copy-phone="{{ $kontak->nomor_telepon }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl bg-[#F6FBF7] hover:bg-emerald-50 text-[#006B2C] border border-[#008035]/20 font-bold text-xs sm:text-sm transition cursor-pointer shrink-0">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <span data-copy-label>Salin Nomor</span>
                                </button>
                            </div>

                            @if($inEditor)
                                {{-- Toolbar Admin Inline (Otomatis Hilang saat Mode Preview) --}}
                                <div data-wy-control-bar class="hidden mt-4 pt-3 border-t border-dashed border-amber-300/80 flex-wrap items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold {{ $kontak->is_published ? 'text-emerald-700' : 'text-amber-700' }}">
                                        Urutan #{{ $kontak->urutan }} · {{ $kontak->is_published ? 'Tayang' : 'Draft' }}
                                    </span>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <button type="button"
                                                onclick="openKontakDrawer(this)"
                                                data-action="{{ route('operator.kontak_darurat.update', $kontak->id_kontak_darurat) }}"
                                                data-kontak="{{ json_encode($kontak->only(['kategori', 'nama_instansi', 'nama_petugas', 'nomor_telepon', 'alamat_pos', 'keterangan', 'urutan', 'is_published'])) }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-[11px] font-extrabold cursor-pointer transition">
                                            ✎ Edit
                                        </button>
                                        <form method="POST" action="{{ route('operator.kontak_darurat.toggle', $kontak->id_kontak_darurat) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer transition">
                                                {{ $kontak->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('operator.kontak_darurat.destroy', $kontak->id_kontak_darurat) }}" class="inline-flex" onsubmit="return confirm('Hapus kontak darurat ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Empty State --}}
        <div id="kontak-empty-state"
             class="{{ $kontaks->isEmpty() ? '' : 'hidden' }} bg-white rounded-2xl border border-slate-200/90 p-10 text-center max-w-xl mx-auto">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#008035] border border-emerald-200 flex items-center justify-center mx-auto mb-3.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z"/>
                </svg>
            </div>
            <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Kontak Darurat Tidak Ditemukan</h3>
            <p class="text-sm text-slate-500 mt-1">
                Tidak ada layanan atau petugas yang cocok dengan kata kunci maupun kategori yang dipilih.
            </p>
            @if($kontaks->isNotEmpty())
                <button type="button" id="kontak-reset-filter"
                        class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer transition">
                    Tampilkan Semua Kontak
                </button>
            @endif
        </div>
    </div>
</section>

{{-- 5. PANDUAN DARURAT (Ringkas & Mudah Dibaca) --}}
<section aria-labelledby="panduan-darurat-heading" class="bg-white border-t border-slate-200/80 py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-6">
            <span class="inline-block text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#008035]">Panduan Darurat</span>
            <h2 id="panduan-darurat-heading" class="pd-display text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">
                3 Informasi Penting Saat Melapor
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Siapkan tiga hal berikut agar petugas layanan darurat dapat merespons dengan cepat dan tepat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            @foreach($guideSteps as $step)
                <div class="flex items-start gap-3.5 p-4 sm:p-5 rounded-2xl bg-[#F6FBF7]/75 border border-slate-200/80">
                    <div class="w-10 h-10 rounded-xl bg-[#008035] text-[#FEC700] flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            {!! $step['icon'] !!}
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#008035]">Langkah {{ $step['num'] }}</span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5">{{ $step['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    (function () {
        let activeCat = 'all';
        const tabs = Array.from(document.querySelectorAll('[data-kontak-filter]'));
        const cards = Array.from(document.querySelectorAll('[data-kontak-card]'));
        const grid = document.getElementById('kontak-grid');
        const emptyState = document.getElementById('kontak-empty-state');
        const searchInput = document.getElementById('kontak-search');
        const clearBtn = document.getElementById('kontak-search-clear');
        const resetBtn = document.getElementById('kontak-reset-filter');
        const visibleCountEl = document.getElementById('kontak-visible-count');

        function setActiveTabUI(selectedTab) {
            tabs.forEach((tab) => {
                const on = tab === selectedTab;
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
                tab.classList.toggle('bg-[#008035]', on);
                tab.classList.toggle('text-[#FEC700]', on);
                tab.classList.toggle('border-[#008035]', on);
                tab.classList.toggle('font-bold', on);
                tab.classList.toggle('shadow-xs', on);

                tab.classList.toggle('bg-slate-50', !on);
                tab.classList.toggle('text-slate-600', !on);
                tab.classList.toggle('border-slate-200', !on);
                tab.classList.toggle('font-semibold', !on);
            });
        }

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', q.length === 0);
                clearBtn.classList.toggle('inline-flex', q.length > 0);
            }

            let visible = 0;
            cards.forEach((card) => {
                const catOk = activeCat === 'all' || card.dataset.kategori === activeCat;
                const qOk = !q || (card.dataset.search || '').includes(q);
                const show = catOk && qOk;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (visibleCountEl) visibleCountEl.textContent = String(visible);
            if (grid) grid.classList.toggle('hidden', visible === 0);
            if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeCat = tab.dataset.kontakFilter || 'all';
                setActiveTabUI(tab);
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);

        clearBtn?.addEventListener('click', () => {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            applyFilters();
        });

        resetBtn?.addEventListener('click', () => {
            activeCat = 'all';
            if (searchInput) searchInput.value = '';
            const allTab = tabs.find((t) => t.dataset.kontakFilter === 'all');
            if (allTab) setActiveTabUI(allTab);
            applyFilters();
        });

        document.querySelectorAll('[data-copy-phone]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const num = btn.getAttribute('data-copy-phone') || '';
                const label = btn.querySelector('[data-copy-label]');
                if (!num) return;

                const onCopied = () => {
                    if (!label) return;
                    label.textContent = 'Tersalin!';
                    setTimeout(() => { label.textContent = 'Salin Nomor'; }, 1600);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(num).then(onCopied).catch(() => {});
                } else {
                    const tmp = document.createElement('input');
                    tmp.value = num;
                    document.body.appendChild(tmp);
                    tmp.select();
                    try { document.execCommand('copy'); onCopied(); } catch (_) {}
                    tmp.remove();
                }
            });
        });
    })();
</script>
