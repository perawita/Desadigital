@php
    $kades = $strukturOrganisasi['pimpinan'] ?? null;
    $kadesNama = trim((string) ($kades?->nama_pegawai ?? '')) ?: 'Kepala Desa ' . ($portal->nama_desa ?? '');
    $kadesJabatan = $kades?->jabatan ?: 'Kepala Desa';
    $kadesFoto = $kades?->display_foto_url ?: asset('images/perangkat/kades.jpg');
    if (!empty($portal->sambutan_foto) && \Illuminate\Support\Facades\Storage::disk('public')->exists($portal->sambutan_foto)) {
        $kadesFoto = asset('storage/' . ltrim($portal->sambutan_foto, '/'));
    }
    $kadesNipd = $kades?->nipd ?? null;

    $stats = $indeksDesa ?? [];
    $penduduk = $stats['penduduk'] ?? ['total' => 0, 'kk' => 0, 'laki' => 0, 'perempuan' => 0];
    $apbdes = $stats['apbdes'] ?? ['tahun' => (int) date('Y'), 'pendapatan' => 'Rp 2.45 M', 'belanja' => 'Rp 2.38 M', 'realisasi' => 86];
    $apbdesPerTahun = $stats['apbdes_per_tahun'] ?? [$apbdes['tahun'] => $apbdes];
    $stunting = $stats['stunting'] ?? ['balita' => 142, 'kasus' => 4, 'prevalensi' => '2,8%', 'cakupan_gizi' => 98];
    $bansos = $stats['bansos'] ?? ['total_kpm' => 128, 'blt_dd' => 42, 'pkh_bpnt' => 86, 'tersalur' => 94];
    $idm = $stats['idm'] ?? ['skor' => '0,8420', 'status' => 'Desa Mandiri', 'iks' => '0,89', 'ike' => '0,82', 'ikl' => '0,81', 'persen' => 84];
    $sdgs = $stats['sdgs'] ?? ['skor' => '78,4', 'target_tercapai' => '15 / 18 Tujuan', 'prioritas' => 'Desa Layak Air & Ekonomi Merata', 'persen' => 78];
    $sambutanAktif = $portal->sambutan_aktif ?? true;
    $sambutanJudul = $portal->sambutan_judul ?: ('Kata Sambutan Kepala ' . ($portal->nama_desa ?? 'Desa'));
    $sambutanKutipan = $portal->sambutan_kutipan ?: ('Transparansi data, kemudahan layanan administrasi dari rumah, dan penguatan ekonomi warga adalah fondasi utama membangun ' . ($portal->nama_desa ?? 'desa') . ' yang mandiri dan berdaya saing.');
    $sambutanParagraf = !empty(trim((string) ($portal->sambutan_isi ?? '')))
        ? array_values(array_filter(array_map('trim', preg_split("/\r?\n\r?\n/", (string) $portal->sambutan_isi))))
        : [
            'Selamat datang di Portal Resmi ' . ($portal->nama_desa ?? 'Desa') . '. Kehadiran portal digital terpadu ini merupakan komitmen Pemerintah Desa untuk menghadirkan pelayanan publik yang cepat, terbuka, dan dapat diakses warga kapan saja tanpa harus mengantre di kantor desa.',
            'Melalui portal ini, masyarakat dapat memantau informasi kependudukan, realisasi APBDes, program penurunan stunting, penyaluran bantuan sosial, capaian Indeks Desa dan SDGs, hingga mengajukan surat keterangan secara daring serta mempromosikan UMKM dan potensi wisata desa.',
        ];
@endphp

@if($sambutanAktif)
<section id="sambutan-indeks" class="bg-[#F6FBF7] py-16 sm:py-24 border-t border-[#008035]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
        {{-- 1. Kata Sambutan Kepala Desa --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5 flex justify-center lg:justify-start">
                <div class="relative w-full max-w-[380px] sm:max-w-[420px] lg:max-w-[440px] aspect-[4/5]">
                    <img src="{{ $kadesFoto }}"
                         alt="{{ $kadesNama }}"
                         class="w-full h-full object-cover object-top">
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#F6FBF7] via-[#F6FBF7]/45 to-transparent" aria-hidden="true"></div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <h2 class="pd-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#008035] leading-[1.04]">
                            {{ $sambutanJudul }}
                        </h2>
                    </div>
                </div>

                <blockquote class="pd-display border-l-4 border-[#FEC700] pl-4 sm:pl-5 py-1 text-lg sm:text-xl font-bold text-[#008035] leading-snug">
                    &ldquo;{{ $sambutanKutipan }}&rdquo;
                </blockquote>

                <div class="space-y-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                    @foreach($sambutanParagraf as $sp)
                        <p>{{ $sp }}</p>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-slate-200/80 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
                    <span class="font-extrabold text-sm text-[#008035]">{{ $kadesNama }}</span>
                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                    <span class="font-semibold text-slate-600">{{ $kadesJabatan }} {{ $portal->nama_desa ?? '' }}</span>
                    @if($kadesNipd)
                        <span class="text-slate-300" aria-hidden="true">&bull;</span>
                        <span class="font-mono text-slate-500 tabular-nums">NIPD. {{ $kadesNipd }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if($showIndeks ?? true)
        {{-- 2. Indeks & Data Transparansi Desa --}}
        <div class="border-t border-slate-200 pt-12 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#006B2C] mb-1.5">
                        Transparansi &amp; Capaian
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#008035] tracking-tight">
                        Indeks &amp; Statistik Desa
                    </h2>
                    <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                        Ringkasan data kependudukan, pengelolaan anggaran APBDes, kesehatan keluarga, bantuan sosial, serta capaian pembangunan desa.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-4 shrink-0">
                    <span class="text-xs font-mono font-semibold text-slate-500">
                        Tahun {{ $apbdes['tahun'] }}
                    </span>
                    <a href="{{ route('portal.transparansi') }}"
                       class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#008035] hover:underline whitespace-nowrap">
                        <span>Lihat Laporan Lengkap</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                {{-- 1. Penduduk --}}
                <div class="rounded-xl bg-white border border-slate-200/90 p-5 hover:border-[#008035]/40 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#006B2C]">01 &middot; Kependudukan</span>
                            <span class="text-[11px] font-semibold text-slate-400">Data Terkini</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-600">Jumlah Penduduk Terdata</h3>
                        <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">
                            {{ number_format((int) $penduduk['total'], 0, ',', '.') }} <span class="text-sm font-sans font-semibold text-slate-500">Jiwa</span>
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Kepala Keluarga (KK)</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums">{{ number_format((int) $penduduk['kk'], 0, ',', '.') }} KK</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Laki-laki / Perempuan</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $penduduk['laki'] }} / {{ $penduduk['perempuan'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- 2. APBDes (Kategori Per Tahun) --}}
                <div class="rounded-xl bg-white border border-slate-200/90 p-5 hover:border-[#008035]/40 transition flex flex-col justify-between" data-home-apbdes-card>
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#006B2C]">02 &middot; APBDes <span data-home-apbdes-year>{{ $apbdes['tahun'] }}</span></span>
                            <span class="text-[11px] font-mono font-bold text-[#008035]" data-home-apbdes-pct>{{ $apbdes['realisasi'] }}%</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 mb-2.5" role="tablist" aria-label="Pilih tahun APBDes">
                            @foreach($apbdesPerTahun as $yr => $yrData)
                                @php $isYr = ((int) $yr === (int) $apbdes['tahun']); @endphp
                                <button type="button"
                                        data-home-apbdes-tab="{{ $yr }}"
                                        data-pendapatan="{{ $yrData['pendapatan'] }}"
                                        data-belanja="{{ $yrData['belanja'] }}"
                                        data-realisasi="{{ $yrData['realisasi'] }}"
                                        class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold border transition cursor-pointer {{ $isYr ? 'bg-[#008035] text-[#FEC700] border-[#008035]' : 'bg-[#F6FBF7] text-[#006B2C] border-slate-200 hover:border-[#008035]/40' }}">
                                    {{ $yr }}
                                </button>
                            @endforeach
                        </div>
                        <h3 class="text-sm font-bold text-slate-600">Anggaran Pendapatan &amp; Belanja</h3>
                        <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums" data-home-apbdes-pendapatan>
                            {{ $apbdes['pendapatan'] }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Realisasi Belanja</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums" data-home-apbdes-belanja>{{ $apbdes['belanja'] }}</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden" aria-hidden="true">
                            <div class="h-full rounded-full bg-[#008035] transition-all duration-300" data-home-apbdes-bar style="width: {{ (int) $apbdes['realisasi'] }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- 3. Stunting --}}
                <div class="rounded-xl bg-white border border-slate-200/90 p-5 hover:border-[#008035]/40 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#006B2C]">03 &middot; Stunting</span>
                            <span class="text-[11px] font-semibold text-emerald-700">Terkendali</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-600">Prevalensi Stunting Balita</h3>
                        <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">
                            {{ $stunting['prevalensi'] }} <span class="text-sm font-sans font-semibold text-slate-500">({{ $stunting['kasus'] }} anak)</span>
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Balita Dipantau Posyandu</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $stunting['balita'] }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Cakupan Intervensi Gizi</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $stunting['cakupan_gizi'] }}%</span>
                        </div>
                    </div>
                </div>

                {{-- 4. Bansos --}}
                <div class="rounded-xl bg-white border border-slate-200/90 p-5 hover:border-[#008035]/40 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#006B2C]">04 &middot; Bansos</span>
                            <span class="text-[11px] font-mono font-bold text-[#008035]">{{ $bansos['tersalur'] }}% Tersalur</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-600">Keluarga Penerima Manfaat</h3>
                        <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">
                            {{ $bansos['total_kpm'] }} <span class="text-sm font-sans font-semibold text-slate-500">KPM</span>
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>BLT Dana Desa</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $bansos['blt_dd'] }} KPM</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>PKH &amp; BPNT Reguler</span>
                            <span class="font-mono font-bold text-[#008035] tabular-nums">{{ $bansos['pkh_bpnt'] }} KPM</span>
                        </div>
                    </div>
                </div>

                {{-- 5. Indeks Desa (IDM) --}}
                <div class="rounded-xl bg-white border border-slate-200/90 p-5 hover:border-[#008035]/40 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#006B2C]">05 &middot; Indeks Desa</span>
                            <span class="text-[11px] font-bold text-[#052E16] bg-[#FEC700]/35 px-2 py-0.5 rounded-md">{{ $idm['status'] }}</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-600">Skor Indeks Desa Membangun</h3>
                        <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">
                            {{ $idm['skor'] }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between text-slate-600 font-mono tabular-nums">
                            <span>IKS {{ $idm['iks'] }}</span>
                            <span>IKE {{ $idm['ike'] }}</span>
                            <span>IKL {{ $idm['ikl'] }}</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden" aria-hidden="true">
                            <div class="h-full rounded-full bg-[#FEC700]" style="width: {{ (int) $idm['persen'] }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- 6. SDGs Desa --}}
                <div class="rounded-xl bg-white border border-slate-200/90 p-5 hover:border-[#008035]/40 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#006B2C]">06 &middot; SDGs Desa</span>
                            <span class="text-[11px] font-mono font-bold text-[#008035]">{{ $sdgs['target_tercapai'] }}</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-600">Skor Pencapaian SDGs Desa</h3>
                        <p class="text-2xl sm:text-3xl font-extrabold font-mono text-[#008035] mt-1 tabular-nums">
                            {{ $sdgs['skor'] }} <span class="text-sm font-sans font-semibold text-slate-500">/ 100</span>
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <p class="text-slate-600 truncate" title="{{ $sdgs['prioritas'] }}">
                            Fokus: <strong class="text-[#008035]">{{ $sdgs['prioritas'] }}</strong>
                        </p>
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden" aria-hidden="true">
                            <div class="h-full rounded-full bg-[#008035]" style="width: {{ (int) $sdgs['persen'] }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            (function () {
                const card = document.querySelector('[data-home-apbdes-card]');
                if (!card || card.dataset.bound === '1') return;
                card.dataset.bound = '1';

                const tabs = Array.from(card.querySelectorAll('[data-home-apbdes-tab]'));
                const yrEl = card.querySelector('[data-home-apbdes-year]');
                const pctEl = card.querySelector('[data-home-apbdes-pct]');
                const penEl = card.querySelector('[data-home-apbdes-pendapatan]');
                const belEl = card.querySelector('[data-home-apbdes-belanja]');
                const barEl = card.querySelector('[data-home-apbdes-bar]');

                tabs.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const yr = btn.dataset.homeApbdesTab;
                        tabs.forEach((b) => {
                            const on = b.dataset.homeApbdesTab === yr;
                            b.classList.toggle('bg-[#008035]', on);
                            b.classList.toggle('text-[#FEC700]', on);
                            b.classList.toggle('border-[#008035]', on);
                            b.classList.toggle('bg-[#F6FBF7]', !on);
                            b.classList.toggle('text-[#006B2C]', !on);
                            b.classList.toggle('border-slate-200', !on);
                        });
                        if (yrEl) yrEl.textContent = yr;
                        if (pctEl) pctEl.textContent = (btn.dataset.realisasi || '0') + '%';
                        if (penEl) penEl.textContent = btn.dataset.pendapatan || '';
                        if (belEl) belEl.textContent = btn.dataset.belanja || '';
                        if (barEl) barEl.style.width = (btn.dataset.realisasi || '0') + '%';
                    });
                });
            })();
        </script>
        @endif
    </div>
</section>
@endif
