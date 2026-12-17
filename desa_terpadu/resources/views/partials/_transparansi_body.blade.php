@php
    $inEditor = $inEditor ?? false;
    $stats = $indeksDesa ?? [];
    $penduduk = $stats['penduduk'] ?? ['total' => 0, 'kk' => 0, 'laki' => 0, 'perempuan' => 0];
    $apbdes = $stats['apbdes'] ?? ['tahun' => (int) date('Y'), 'pendapatan' => 'Rp 2,45 M', 'belanja' => 'Rp 2,11 M', 'realisasi' => 86];
    $apbdesPerTahun = $stats['apbdes_per_tahun'] ?? [$apbdes['tahun'] => $apbdes];
    $activeApbdesYear = (int) ($apbdes['tahun'] ?? array_key_first($apbdesPerTahun));
    $stunting = $stats['stunting'] ?? ['balita' => 142, 'kasus' => 4, 'prevalensi' => '2,8%', 'cakupan_gizi' => 98];
    $bansos = $stats['bansos'] ?? ['total_kpm' => 128, 'blt_dd' => 42, 'pkh_bpnt' => 86, 'tersalur' => 94];
    $idm = $stats['idm'] ?? ['skor' => '0,8420', 'status' => 'Desa Mandiri', 'iks' => '0,89', 'ike' => '0,82', 'ikl' => '0,81', 'persen' => 84];
    $sdgs = $stats['sdgs'] ?? ['skor' => '78,4', 'target_tercapai' => '15 / 18 Tujuan', 'prioritas' => 'Desa Layak Air & Ekonomi Merata', 'persen' => 78];

    $lakiCount = (int) ($penduduk['laki'] ?? 0);
    $perempuanCount = (int) ($penduduk['perempuan'] ?? 0);
    $genderTotal = max(1, $lakiCount + $perempuanCount);
    $lakiPct = round(($lakiCount / $genderTotal) * 100);
    $perempuanPct = 100 - $lakiPct;

    $balitaTotal = max(1, (int) ($stunting['balita'] ?? 142));
    $balitaKasus = (int) ($stunting['kasus'] ?? 4);
    $balitaSehat = max(0, $balitaTotal - $balitaKasus);
    $balitaSehatPct = round(($balitaSehat / $balitaTotal) * 100, 1);

    $kpmTotal = max(1, (int) ($bansos['total_kpm'] ?? 128));
    $bltCount = (int) ($bansos['blt_dd'] ?? 42);
    $pkhCount = (int) ($bansos['pkh_bpnt'] ?? 86);
    $bltPct = round(($bltCount / $kpmTotal) * 100);
    $pkhPct = 100 - $bltPct;

    $defaultPendapatanItems = [
        ['label' => 'Dana Desa (APBN)', 'ringkas' => 'Rp 1,18 M', 'nominal' => 'Rp 1.180.000.000', 'persen' => 48, 'color' => 'bg-[#008035]'],
        ['label' => 'Alokasi Dana Desa (ADD)', 'ringkas' => 'Rp 640 Jt', 'nominal' => 'Rp 640.000.000', 'persen' => 26, 'color' => 'bg-[#006B2C]'],
        ['label' => 'Pendapatan Asli Desa (BUMDes)', 'ringkas' => 'Rp 450 Jt', 'nominal' => 'Rp 450.000.000', 'persen' => 18, 'color' => 'bg-[#FEC700]'],
        ['label' => 'Bagi Hasil Pajak & Retribusi', 'ringkas' => 'Rp 180 Jt', 'nominal' => 'Rp 180.000.000', 'persen' => 8, 'color' => 'bg-amber-300'],
    ];

    $defaultBelanjaItems = [
        ['label' => 'Pembangunan Infrastruktur & Fasilitas Desa', 'ringkas' => 'Rp 920 Jt', 'persen' => 89],
        ['label' => 'Penyelenggaraan Pemerintahan & Layanan', 'ringkas' => 'Rp 610 Jt', 'persen' => 88],
        ['label' => 'Pemberdayaan Ekonomi & UMKM Warga', 'ringkas' => 'Rp 360 Jt', 'persen' => 82],
        ['label' => 'Pembinaan Kemasyarakatan & Pemuda', 'ringkas' => 'Rp 145 Jt', 'persen' => 79],
        ['label' => 'Tanggap Bencana & Keadaan Mendesak', 'ringkas' => 'Rp 75 Jt', 'persen' => 75],
    ];

    $idmPillars = [
        ['label' => 'Ketahanan Sosial (IKS)', 'arti' => 'Kesehatan, pendidikan & layanan dasar warga', 'skor' => $idm['iks'], 'persen' => 89],
        ['label' => 'Ketahanan Ekonomi (IKE)', 'arti' => 'Pasar, UMKM, akses perbankan & BUMDes', 'skor' => $idm['ike'], 'persen' => 82],
        ['label' => 'Ketahanan Lingkungan (IKL)', 'arti' => 'Kualitas air, sanitasi & kesiapsiagaan bencana', 'skor' => $idm['ikl'], 'persen' => 81],
    ];

    $sdgsGoals = [
        ['kode' => 'SDG 01', 'judul' => 'Desa Tanpa Kemiskinan', 'skor' => 84],
        ['kode' => 'SDG 03', 'judul' => 'Desa Sehat & Sejahtera', 'skor' => 82],
        ['kode' => 'SDG 06', 'judul' => 'Desa Layak Air Bersih & Sanitasi', 'skor' => 88],
        ['kode' => 'SDG 08', 'judul' => 'Pertumbuhan Ekonomi Desa Merata', 'skor' => 81],
        ['kode' => 'SDG 11', 'judul' => 'Kawasan Permukiman Aman & Nyaman', 'skor' => 76],
        ['kode' => 'SDG 17', 'judul' => 'Kemitraan untuk Pembangunan Desa', 'skor' => 79],
    ];

    $sdgsPersen = (int) ($sdgs['persen'] ?? 78);
    $sdgsCircumference = 251.2;
    $sdgsOffset = round($sdgsCircumference - ($sdgsCircumference * $sdgsPersen / 100), 1);
@endphp

<x-portal-page-hero
    :eyebrow="'Transparansi &amp; Capaian &middot; Tahun ' . e($apbdes['tahun'])"
    :title="'Indeks & Statistik ' . $portal->nama_desa"
    description="Informasi terbuka tentang jumlah warga, penggunaan anggaran desa, kesehatan balita, penyaluran bantuan sosial, serta tingkat kemajuan desa dalam bahasa yang mudah dipahami."
    :breadcrumbs="$inEditor
        ? [['label' => 'Portal Publik', 'url' => route('admin.portal_setting.edit')], ['label' => 'Transparansi & Indeks Desa']]
        : [['label' => 'Beranda', 'url' => route('portal')], ['label' => 'Transparansi & Indeks Desa']]"
    :flush-bottom="true"
>
    <x-slot:bottom>
        <nav data-transparansi-nav aria-label="Navigasi bagian transparansi" class="py-3.5 border-t border-white/10 flex items-center gap-2 overflow-x-auto no-scrollbar">
            @foreach([
                ['href' => '#penduduk', 'num' => '01', 'label' => 'Penduduk'],
                ['href' => '#apbdes', 'num' => '02', 'label' => 'APBDes'],
                ['href' => '#stunting', 'num' => '03', 'label' => 'Stunting'],
                ['href' => '#bansos', 'num' => '04', 'label' => 'Bansos'],
                ['href' => '#indeks-desa', 'num' => '05', 'label' => 'Indeks Desa'],
                ['href' => '#sdgs', 'num' => '06', 'label' => 'SDGs Desa'],
            ] as $navItem)
                <a href="{{ $navItem['href'] }}"
                   class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.08] backdrop-blur-sm text-xs sm:text-sm font-semibold text-white/85 hover:bg-white/[0.16] hover:text-white hover:-translate-y-0.5 active:scale-[0.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FEC700] whitespace-nowrap transition-all duration-150">
                    <span data-nav-num class="px-1.5 py-0.5 rounded bg-black/20 font-mono text-[10px] font-bold text-[#FEC700] transition-colors">{{ $navItem['num'] }}</span>
                    <span>{{ $navItem['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </x-slot:bottom>
</x-portal-page-hero>

<div class="bg-[#F6FBF7]/70 py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        {{-- Intisari Kondisi Desa (4 Snapshot Cards) --}}
        <section aria-label="Ringkasan kondisi desa" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-white p-5 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-500">Warga Terdata</span>
                    <span class="text-[11px] font-semibold text-[#006B2C] bg-[#F6FBF7] px-2 py-0.5 rounded-md border border-slate-200/80">Aktif</span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-2 tabular-nums">
                    {{ number_format((int) $penduduk['total'], 0, ',', '.') }} <span class="text-sm font-sans font-semibold text-slate-500">Jiwa</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ number_format((int) $penduduk['kk'], 0, ',', '.') }} Kepala Keluarga tercatat</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-500">Serapan APBDes <span data-apbdes-card-year>{{ $apbdes['tahun'] }}</span></span>
                    <span class="text-[11px] font-semibold text-[#006B2C] bg-[#F6FBF7] px-2 py-0.5 rounded-md border border-slate-200/80">Berjalan Baik</span>
                </div>
                <p data-apbdes-card-pct class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-2 tabular-nums">
                    {{ $apbdes['realisasi'] }}%
                </p>
                <p data-apbdes-card-summary class="text-xs text-slate-500 mt-1">{{ $apbdes['belanja'] }} terpakai dari {{ $apbdes['pendapatan'] }}</p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-500">Status Kemajuan Desa</span>
                    <span class="text-[11px] font-bold text-[#052E16] bg-[#FEC700]/35 px-2 py-0.5 rounded-md">Tertinggi</span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-[#008035] mt-2 tracking-tight">
                    {{ $idm['status'] }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Skor Indeks Desa: <strong class="font-mono text-[#008035]">{{ $idm['skor'] }}</strong></p>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-500">Penyaluran Bansos</span>
                    <span class="text-[11px] font-semibold text-[#006B2C] bg-[#F6FBF7] px-2 py-0.5 rounded-md border border-slate-200/80">Tepat Sasaran</span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-2 tabular-nums">
                    {{ $bansos['tersalur'] }}%
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ $bansos['total_kpm'] }} keluarga penerima manfaat</p>
            </div>
        </section>

        {{-- 01. Kependudukan --}}
        <section id="penduduk" class="scroll-mt-24 space-y-5" @if($inEditor) data-wy-card @endif>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-slate-200">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">01 &middot; Kependudukan</p>
                    <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] mt-0.5">Data Penduduk Terdaftar</h2>
                    <p class="text-sm text-slate-600 mt-1">Gambaran jumlah warga aktif, komposisi laki-laki dan perempuan, serta sebaran per dusun.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="text-xs text-slate-500">Sumber: Database Penduduk Desa</span>
                    @if($inEditor)
                        <a href="{{ route('admin.warga.list') }}" data-wy-control
                           class="hidden items-center gap-1 px-3 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition shadow-2xs">
                            Kelola Data Penduduk ↗
                        </a>
                    @endif
                </div>
            </div>

            {{-- Segmented Proportion Bar (Laki-laki vs Perempuan) --}}
            <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#008035] uppercase tracking-wider">Perbandingan Penduduk Laki-laki &amp; Perempuan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Dari total {{ number_format((int) $penduduk['total'], 0, ',', '.') }} warga dalam {{ number_format((int) $penduduk['kk'], 0, ',', '.') }} Kepala Keluarga.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5 text-[#008035]">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#008035]"></span>
                            Laki-laki: <strong class="font-mono">{{ $lakiCount }}</strong> ({{ $lakiPct }}%)
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-[#008035]">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#FEC700]"></span>
                            Perempuan: <strong class="font-mono">{{ $perempuanCount }}</strong> ({{ $perempuanPct }}%)
                        </span>
                    </div>
                </div>

                <div class="w-full h-4 rounded-full bg-slate-100 overflow-hidden flex" role="img" aria-label="Proporsi laki-laki {{ $lakiPct }} persen dan perempuan {{ $perempuanPct }} persen">
                    <div class="h-full bg-[#008035] transition-all" style="width: {{ $lakiPct }}%"></div>
                    <div class="h-full bg-[#FEC700] transition-all" style="width: {{ $perempuanPct }}%"></div>
                </div>
            </div>

            @if($sebaranDusun->isNotEmpty() || $sebaranPendidikan->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                        <h3 class="text-sm font-extrabold text-[#008035] uppercase tracking-wider">Sebaran Warga per Dusun</h3>
                        <div class="space-y-3">
                            @php $maxDusun = max(1, (int) $sebaranDusun->max('total')); @endphp
                            @foreach($sebaranDusun as $d)
                                <div class="space-y-1 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-slate-700">{{ $d->nama_dusun }}</span>
                                        <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $d->total }} jiwa</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-[#008035]" style="width: {{ round(($d->total / $maxDusun) * 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                        <h3 class="text-sm font-extrabold text-[#008035] uppercase tracking-wider">Latar Belakang Pendidikan</h3>
                        <div class="space-y-3">
                            @php $maxPend = max(1, (int) $sebaranPendidikan->max('total')); @endphp
                            @foreach($sebaranPendidikan as $p)
                                <div class="space-y-1 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-slate-700">{{ $p->tingkat }}</span>
                                        <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $p->total }} jiwa</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-[#FEC700]" style="width: {{ round(($p->total / $maxPend) * 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </section>

        {{-- 02. APBDes (Kategori Per Tahun) --}}
        <section id="apbdes" class="scroll-mt-24 space-y-5" data-apbdes-root @if($inEditor) data-wy-card @endif>
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">02 &middot; Keuangan Desa</p>
                    <h2 class="pd-display text-2xl sm:text-3xl font-extrabold text-[#008035] mt-0.5">
                        Transparansi Anggaran (APBDes <span data-apbdes-heading-year>{{ $activeApbdesYear }}</span>)
                    </h2>
                    <p class="text-sm text-slate-600 mt-1">Sumber dana yang diterima desa dan alokasi penggunaannya untuk pembangunan serta pelayanan masyarakat per tahun anggaran.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Kategori tahun anggaran APBDes">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Kategori Tahun:</span>
                        @foreach($apbdesPerTahun as $yr => $yrData)
                            @php $isYearActive = ((int) $yr === $activeApbdesYear); @endphp
                            <button type="button"
                                    role="tab"
                                    aria-selected="{{ $isYearActive ? 'true' : 'false' }}"
                                    data-apbdes-year-tab="{{ $yr }}"
                                    data-pendapatan="{{ $yrData['pendapatan'] }}"
                                    data-belanja="{{ $yrData['belanja'] }}"
                                    data-realisasi="{{ $yrData['realisasi'] }}"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-mono font-bold transition-all cursor-pointer border {{ $isYearActive ? 'bg-[#008035] text-[#FEC700] border-[#008035] shadow-sm' : 'bg-white text-[#006B2C] border-slate-200 hover:border-[#008035]/40 hover:bg-[#F6FBF7]' }}">
                                Tahun {{ $yr }}
                            </button>
                        @endforeach
                    </div>

                    @if($inEditor)
                        <button type="button"
                                onclick="openApbdesDrawer()"
                                data-wy-control
                                class="hidden items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition shadow-xs cursor-pointer">
                            ✎ Kelola APBDes
                        </button>
                    @endif
                </div>
            </div>

            @foreach($apbdesPerTahun as $yr => $yrData)
                @php
                    $isYearActive = ((int) $yr === $activeApbdesYear);
                    $yrPendapatanItems = $yrData['pendapatan_items'] ?? $defaultPendapatanItems;
                    $yrBelanjaItems = $yrData['belanja_items'] ?? $defaultBelanjaItems;
                @endphp
                <div data-apbdes-year-panel="{{ $yr }}" class="space-y-5 {{ $isYearActive ? '' : 'hidden' }}">
                    {{-- Ringkasan Singkat Tahun Anggaran --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl bg-white p-4 sm:p-5 shadow-[0_4px_20px_-4px_rgba(0,128,53,0.08)] flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pagu {{ $yr }}</p>
                                <p class="text-xl sm:text-2xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">{{ $yrData['pendapatan'] }}</p>
                            </div>
                            <span class="text-[11px] font-mono font-bold px-2.5 py-1 rounded-lg bg-[#F6FBF7] text-[#006B2C] border border-slate-200/80">APBDES {{ $yr }}</span>
                        </div>
                        <div class="rounded-2xl bg-white p-4 sm:p-5 shadow-[0_4px_20px_-4px_rgba(0,128,53,0.08)] flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Realisasi Belanja {{ $yr }}</p>
                                <p class="text-xl sm:text-2xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">{{ $yrData['belanja'] }}</p>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#FEC700]/30 text-[#052E16]">Terserap</span>
                        </div>
                        <div class="rounded-2xl bg-white p-4 sm:p-5 shadow-[0_4px_20px_-4px_rgba(0,128,53,0.08)] flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Persentase Serapan</p>
                                <p class="text-xl sm:text-2xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">{{ $yrData['realisasi'] }}%</p>
                            </div>
                            <div class="w-20 h-2.5 rounded-full bg-slate-100 overflow-hidden shrink-0">
                                <div class="h-full rounded-full bg-[#008035]" style="width: {{ (int) $yrData['realisasi'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Visual Stacked Bar: Proporsi Sumber Dana --}}
                    <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-extrabold text-[#008035] uppercase tracking-wider">Komposisi Sumber Dana Desa ({{ $yr }})</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Total anggaran pendapatan tahun {{ $yr }} sebesar <strong class="text-[#008035]">{{ $yrData['pendapatan'] }}</strong>.</p>
                            </div>
                            <span class="text-xs font-mono font-bold text-[#008035]">Realisasi Belanja: {{ $yrData['realisasi'] }}%</span>
                        </div>
                        <div class="w-full h-4 rounded-full overflow-hidden flex gap-0.5 bg-slate-100">
                            @foreach($yrPendapatanItems as $item)
                                <div class="h-full {{ $item['color'] }}" style="width: {{ $item['persen'] }}%" title="{{ $item['label'] }} ({{ $item['persen'] }}%)"></div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 pt-1 text-xs">
                            @foreach($yrPendapatanItems as $item)
                                <div class="flex items-start gap-2">
                                    <span class="w-2.5 h-2.5 rounded-sm {{ $item['color'] }} shrink-0 mt-1"></span>
                                    <div>
                                        <p class="font-semibold text-slate-700 leading-snug">{{ $item['label'] }}</p>
                                        <p class="font-mono font-bold text-[#008035] mt-0.5">{{ $item['ringkas'] }} <span class="text-slate-400 font-normal">({{ $item['persen'] }}%)</span></p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                            <div class="flex items-baseline justify-between border-b border-slate-100 pb-3">
                                <h3 class="text-sm font-extrabold text-[#008035] uppercase tracking-wider">Rincian Pendapatan ({{ $yr }})</h3>
                                <span class="font-mono font-extrabold text-base text-[#008035]">{{ $yrData['pendapatan'] }}</span>
                            </div>
                            <div class="space-y-3">
                                @foreach($yrPendapatanItems as $item)
                                    <div class="flex items-center justify-between gap-3 text-xs py-1">
                                        <div>
                                            <p class="font-semibold text-slate-700">{{ $item['label'] }}</p>
                                            <p class="text-[11px] font-mono text-slate-400">{{ $item['nominal'] }}</p>
                                        </div>
                                        <span class="font-mono font-bold text-[#008035] shrink-0">{{ $item['persen'] }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                            <div class="flex items-baseline justify-between border-b border-slate-100 pb-3">
                                <h3 class="text-sm font-extrabold text-[#008035] uppercase tracking-wider">Penggunaan Belanja Desa ({{ $yr }})</h3>
                                <span class="font-mono font-extrabold text-base text-[#008035]">{{ $yrData['belanja'] }}</span>
                            </div>
                            <div class="space-y-3">
                                @foreach($yrBelanjaItems as $item)
                                    <div class="space-y-1 text-xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-semibold text-slate-700">{{ $item['label'] }}</span>
                                            <span class="font-mono font-bold text-[#008035] tabular-nums shrink-0">{{ $item['ringkas'] }} ({{ $item['persen'] }}%)</span>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-[#008035]" style="width: {{ $item['persen'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- 03. Stunting & 04. Bansos --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <section id="stunting" class="scroll-mt-24 space-y-4" @if($inEditor) data-wy-card @endif>
                <div class="pb-3 border-b border-slate-200 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">03 &middot; Kesehatan Keluarga</p>
                        <h2 class="pd-display text-2xl font-extrabold text-[#008035] mt-0.5">Pemantauan Stunting Balita</h2>
                        <p class="text-xs text-slate-600 mt-1">Memastikan balita desa tumbuh sehat dengan pendampingan gizi rutin dari Posyandu.</p>
                    </div>
                    @if($inEditor)
                        <button type="button" onclick="openIndeksDrawer('stunting')" data-wy-control
                                class="hidden items-center gap-1 px-3 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer shrink-0">
                            ✎ Edit Stunting
                        </button>
                    @endif
                </div>
                <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                    <div class="flex items-baseline justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Balita Tumbuh Normal</p>
                            <p class="text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">{{ $balitaSehat }} <span class="text-sm font-sans font-semibold text-slate-500">dari {{ $balitaTotal }} anak</span></p>
                        </div>
                        <span class="text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-md shrink-0">
                            Terkendali ({{ $stunting['prevalensi'] }})
                        </span>
                    </div>

                    {{-- Visual Bar: Sehat vs Pendampingan --}}
                    <div class="space-y-1.5">
                        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden flex">
                            <div class="h-full bg-[#008035]" style="width: {{ $balitaSehatPct }}%"></div>
                            <div class="h-full bg-amber-400" style="width: {{ 100 - $balitaSehatPct }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span>Tumbuh normal ({{ $balitaSehatPct }}%)</span>
                            <span>Dalam pendampingan gizi: <strong class="text-[#008035]">{{ $balitaKasus }} anak</strong></span>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100 border-t border-slate-100 text-xs">
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-slate-600">Cakupan Makanan Tambahan (PMT)</span>
                            <span class="font-mono font-bold text-[#008035]">{{ $stunting['cakupan_gizi'] }}%</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-slate-600">Akses Air Bersih &amp; Sanitasi Keluarga</span>
                            <span class="font-mono font-bold text-[#008035]">96%</span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 bg-[#F6FBF7] border border-slate-200/80 rounded-lg px-3.5 py-2.5">
                        <strong class="text-[#008035]">Info Warga:</strong> Pemeriksaan tumbuh kembang &amp; pemberian gizi rutin dilakukan setiap bulan di Posyandu masing-masing dusun.
                    </p>
                </div>
            </section>

            <section id="bansos" class="scroll-mt-24 space-y-4" @if($inEditor) data-wy-card @endif>
                <div class="pb-3 border-b border-slate-200 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">04 &middot; Perlindungan Sosial</p>
                        <h2 class="pd-display text-2xl font-extrabold text-[#008035] mt-0.5">Penyaluran Bantuan Sosial</h2>
                        <p class="text-xs text-slate-600 mt-1">Bantuan tunai dan sembako bagi keluarga kurang mampu yang sudah diverifikasi Musyawarah Desa.</p>
                    </div>
                    @if($inEditor)
                        <button type="button" onclick="openIndeksDrawer('bansos')" data-wy-control
                                class="hidden items-center gap-1 px-3 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer shrink-0">
                            ✎ Edit Bansos
                        </button>
                    @endif
                </div>
                <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-4">
                    <div class="flex items-baseline justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Total Keluarga Dibantu</p>
                            <p class="text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">{{ $bansos['total_kpm'] }} <span class="text-sm font-sans font-semibold text-slate-500">Keluarga</span></p>
                        </div>
                        <span class="text-xs font-mono font-bold text-[#052E16] bg-[#FEC700]/30 px-2.5 py-1 rounded-md shrink-0">
                            {{ $bansos['tersalur'] }}% Tersalur
                        </span>
                    </div>

                    {{-- Visual Bar: BLT vs PKH/BPNT --}}
                    <div class="space-y-1.5">
                        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden flex">
                            <div class="h-full bg-[#008035]" style="width: {{ $pkhPct }}%"></div>
                            <div class="h-full bg-[#FEC700]" style="width: {{ $bltPct }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span>PKH &amp; Sembako: <strong class="text-[#008035]">{{ $pkhCount }} keluarga</strong></span>
                            <span>BLT Dana Desa: <strong class="text-[#008035]">{{ $bltCount }} keluarga</strong></span>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100 border-t border-slate-100 text-xs">
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-slate-600">BLT Dana Desa (Bantuan Langsung Tunai)</span>
                            <span class="font-mono font-bold text-[#008035]">{{ $bltCount }} Keluarga</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-slate-600">PKH &amp; BPNT (Program Keluarga Harapan &amp; Sembako)</span>
                            <span class="font-mono font-bold text-[#008035]">{{ $pkhCount }} Keluarga</span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 bg-[#F6FBF7] border border-slate-200/80 rounded-lg px-3.5 py-2.5">
                        <strong class="text-[#008035]">Info Warga:</strong> Daftar penerima diperbarui secara terbuka melalui Musyawarah Desa agar tepat sasaran.
                    </p>
                </div>
            </section>
        </div>

        {{-- 05. Indeks Desa (IDM) & 06. SDGs Desa --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <section id="indeks-desa" class="lg:col-span-5 scroll-mt-24 space-y-4" @if($inEditor) data-wy-card @endif>
                <div class="pb-3 border-b border-slate-200 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">05 &middot; Indeks Desa</p>
                        <h2 class="pd-display text-2xl font-extrabold text-[#008035] mt-0.5">Tingkat Kemajuan Desa (IDM)</h2>
                        <p class="text-xs text-slate-600 mt-1">Penilaian resmi kemajuan desa dari aspek sosial, ekonomi, dan lingkungan.</p>
                    </div>
                    @if($inEditor)
                        <button type="button" onclick="openIndeksDrawer('idm')" data-wy-control
                                class="hidden items-center gap-1 px-3 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer shrink-0">
                            ✎ Edit IDM
                        </button>
                    @endif
                </div>
                <div class="rounded-2xl bg-gradient-to-br from-white via-white to-[#EEF7F1] p-6 space-y-5 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Skor Kemajuan Desa</p>
                            <p class="text-3xl sm:text-4xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">{{ $idm['skor'] }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-md bg-[#FEC700]/35 border border-[#FEC700]/50 text-[#052E16] text-xs font-extrabold">
                            {{ $idm['status'] }}
                        </span>
                    </div>

                    {{-- 4-Stage Milestone Bar --}}
                    <div class="space-y-2 pt-3 border-t border-slate-100">
                        <div class="grid grid-cols-4 gap-1.5 text-[10px] font-bold text-center">
                            <div class="py-1.5 rounded bg-slate-100 text-slate-400">Tertinggal</div>
                            <div class="py-1.5 rounded bg-slate-100 text-slate-400">Berkembang</div>
                            <div class="py-1.5 rounded bg-slate-100 text-slate-500">Maju</div>
                            <div class="py-1.5 rounded bg-[#008035] text-[#FEC700]">Mandiri</div>
                        </div>
                        <p class="text-[11px] text-slate-600">Status <strong class="text-[#008035]">Mandiri</strong> berarti layanan dasar, ekonomi warga, dan tata kelola desa sudah berjalan kuat.</p>
                    </div>

                    <div class="space-y-3 pt-3 border-t border-slate-100 text-xs">
                        @foreach($idmPillars as $pillar)
                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-slate-800">{{ $pillar['label'] }}</span>
                                    <span class="font-mono font-bold text-[#008035]">{{ $pillar['skor'] }}</span>
                                </div>
                                <p class="text-[11px] text-slate-500">{{ $pillar['arti'] }}</p>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#008035]" style="width: {{ $pillar['persen'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="sdgs" class="lg:col-span-7 scroll-mt-24 space-y-4" @if($inEditor) data-wy-card @endif>
                <div class="pb-3 border-b border-slate-200 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-mono font-bold uppercase tracking-[0.14em] text-[#006B2C]">06 &middot; SDGs Desa</p>
                        <h2 class="pd-display text-2xl font-extrabold text-[#008035] mt-0.5">Target Pembangunan Berkelanjutan</h2>
                        <p class="text-xs text-slate-600 mt-1">Pencapaian desa dalam mewujudkan kesejahteraan warga, air bersih, kesehatan, dan ekonomi merata.</p>
                    </div>
                    @if($inEditor)
                        <button type="button" onclick="openIndeksDrawer('sdgs')" data-wy-control
                                class="hidden items-center gap-1 px-3 py-1.5 rounded-lg bg-[#FEC700] hover:bg-[#FFD426] text-[#052E16] text-xs font-extrabold transition cursor-pointer shrink-0">
                            ✎ Edit SDGs
                        </button>
                    @endif
                </div>

                <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-[0_4px_20px_-4px_rgba(0, 128, 53,0.08)] space-y-6">
                    {{-- Radial Score Ring + Summary --}}
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-5 border-b border-slate-100">
                        <div class="relative w-24 h-24 shrink-0 flex items-center justify-center">
                            <svg class="w-24 h-24 -rotate-90" viewBox="0 0 96 96" aria-hidden="true">
                                <circle cx="48" cy="48" r="40" stroke="#E2E8F0" stroke-width="8" fill="none"></circle>
                                <circle cx="48" cy="48" r="40" stroke="#008035" stroke-width="8" stroke-linecap="round" fill="none"
                                        stroke-dasharray="{{ $sdgsCircumference }}"
                                        stroke-dashoffset="{{ $sdgsOffset }}"></circle>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-lg font-extrabold font-mono text-[#008035] leading-none">{{ $sdgs['skor'] }}</span>
                                <span class="text-[10px] font-semibold text-slate-400 mt-0.5">/ 100</span>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <span class="inline-block text-[11px] font-bold text-[#052E16] bg-[#FEC700]/30 px-2.5 py-0.5 rounded-md">
                                {{ $sdgs['target_tercapai'] }}
                            </span>
                            <h3 class="text-base font-extrabold text-[#008035] pt-1">Capaian SDGs {{ $portal->nama_desa }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Fokus utama tahun ini pada <strong class="text-[#008035]">{{ $sdgs['prioritas'] }}</strong> agar manfaat pembangunan dirasakan merata di seluruh dusun.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3.5">
                        @foreach($sdgsGoals as $goal)
                            <div class="space-y-1 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-slate-700">
                                        <span class="font-mono font-bold text-[#006B2C] mr-1.5">{{ $goal['kode'] }}</span>
                                        {{ $goal['judul'] }}
                                    </span>
                                    <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $goal['skor'] }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#008035]" style="width: {{ $goal['skor'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

    </div>
</div>

<script>
    (function () {
        const nav = document.querySelector('[data-transparansi-nav]');
        if (!nav || nav.dataset.bound === '1') return;
        nav.dataset.bound = '1';

        const links = Array.from(nav.querySelectorAll('a[href^="#"]'));
        const header = document.querySelector('#wy-studio-bar') || document.querySelector('header');
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function getOffset() {
            const h = header ? header.getBoundingClientRect().height : 80;
            return h + 20;
        }

        function setActive(hash) {
            links.forEach((link) => {
                const isActive = link.getAttribute('href') === hash;
                const numBadge = link.querySelector('[data-nav-num]');

                link.classList.toggle('bg-[#FEC700]', isActive);
                link.classList.toggle('text-[#052E16]', isActive);
                link.classList.toggle('shadow-sm', isActive);

                link.classList.toggle('bg-white/[0.08]', !isActive);
                link.classList.toggle('text-white/85', !isActive);

                if (numBadge) {
                    numBadge.classList.toggle('bg-[#008035]/15', isActive);
                    numBadge.classList.toggle('text-[#052E16]', isActive);
                    numBadge.classList.toggle('bg-black/20', !isActive);
                    numBadge.classList.toggle('text-[#FEC700]', !isActive);
                }
            });
        }

        function scrollToTarget(hash, updateUrl = true) {
            const target = document.querySelector(hash);
            if (!target) return;
            const top = target.getBoundingClientRect().top + window.scrollY - getOffset();
            window.scrollTo({
                top: Math.max(0, top),
                behavior: reducedMotion ? 'auto' : 'smooth',
            });
            setActive(hash);
            if (updateUrl && history.replaceState) {
                history.replaceState(null, '', hash);
            }
        }

        links.forEach((link) => {
            link.addEventListener('click', (e) => {
                const hash = link.getAttribute('href');
                if (!hash || !hash.startsWith('#')) return;
                e.preventDefault();
                scrollToTarget(hash, true);
            });
        });

        if (window.location.hash) {
            requestAnimationFrame(() => scrollToTarget(window.location.hash, false));
        }

        const sections = links
            .map((l) => document.querySelector(l.getAttribute('href')))
            .filter(Boolean);

        window.addEventListener('scroll', () => {
            const scrollPos = window.scrollY + getOffset() + 24;
            let activeHash = '';
            sections.forEach((sec) => {
                const top = sec.getBoundingClientRect().top + window.scrollY;
                if (scrollPos >= top) {
                    activeHash = '#' + sec.id;
                }
            });
            setActive(activeHash);
        }, { passive: true });
    })();

    (function () {
        const root = document.querySelector('[data-apbdes-root]');
        if (!root || root.dataset.yearBound === '1') return;
        root.dataset.yearBound = '1';

        const tabs = Array.from(root.querySelectorAll('[data-apbdes-year-tab]'));
        const panels = Array.from(root.querySelectorAll('[data-apbdes-year-panel]'));
        const headingYear = root.querySelector('[data-apbdes-heading-year]');
        const cardYear = document.querySelector('[data-apbdes-card-year]');
        const cardPct = document.querySelector('[data-apbdes-card-pct]');
        const cardSummary = document.querySelector('[data-apbdes-card-summary]');

        function selectYear(year, updateUrl = true) {
            const yrStr = String(year);
            const activeTab = tabs.find((t) => t.dataset.apbdesYearTab === yrStr);
            if (!activeTab) return;

            tabs.forEach((t) => {
                const on = t.dataset.apbdesYearTab === yrStr;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.classList.toggle('bg-[#008035]', on);
                t.classList.toggle('text-[#FEC700]', on);
                t.classList.toggle('border-[#008035]', on);
                t.classList.toggle('shadow-sm', on);
                t.classList.toggle('bg-white', !on);
                t.classList.toggle('text-[#006B2C]', !on);
                t.classList.toggle('border-slate-200', !on);
            });

            panels.forEach((p) => {
                p.classList.toggle('hidden', p.dataset.apbdesYearPanel !== yrStr);
            });

            if (headingYear) headingYear.textContent = yrStr;
            if (cardYear) cardYear.textContent = yrStr;
            if (cardPct && activeTab.dataset.realisasi) {
                cardPct.textContent = activeTab.dataset.realisasi + '%';
            }
            if (cardSummary && activeTab.dataset.belanja && activeTab.dataset.pendapatan) {
                cardSummary.textContent = activeTab.dataset.belanja + ' terpakai dari ' + activeTab.dataset.pendapatan;
            }

            if (updateUrl && history.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.set('tahun', yrStr);
                history.replaceState(null, '', url.toString());
            }
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => selectYear(tab.dataset.apbdesYearTab, true));
        });
    })();
</script>
