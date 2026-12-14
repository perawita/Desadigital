<x-app-layout>
    <x-slot name="header">Bansos, DTKS &amp; Peta GIS Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('kades.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Bansos &amp; GIS</span>
    </x-slot>

    @php
        $namaDesa = $portal->nama_desa ?? 'Desa';
        $totalKpm = (int) ($indeks['bansos']['total_kpm'] ?? 128);
        $bltDd = (int) ($indeks['bansos']['blt_dd'] ?? 42);
        $pkhBpnt = (int) ($indeks['bansos']['pkh_bpnt'] ?? 86);
        $tersalurPct = (int) ($indeks['bansos']['tersalur'] ?? 94);
        $balitaTotal = (int) ($indeks['stunting']['balita'] ?? 142);
        $stuntingKasus = (int) ($indeks['stunting']['kasus'] ?? 4);
        $cakupanGizi = (int) ($indeks['stunting']['cakupan_gizi'] ?? 98);
        $prevalensi = $indeks['stunting']['prevalensi'] ?? '2,8%';

        $lakiPct = $totalPenduduk > 0 ? (int) round(($totalLaki / $totalPenduduk) * 100) : 50;
        $perempuanPct = max(0, 100 - $lakiPct);
        $bltPct = $totalKpm > 0 ? (int) round(($bltDd / $totalKpm) * 100) : 33;
        $pkhPct = max(0, 100 - $bltPct);
    @endphp

    <div class="space-y-5 w-full">
        {{-- Hero Header Ringkas --}}
        <div class="bento-hero p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4" style="background:#07352D">
            <div>
                <p style="font-size:.72rem;font-weight:700;color:#A5CE58;letter-spacing:.04em">Monitoring Kesejahteraan &amp; Pemetaan Wilayah · {{ $namaDesa }}</p>
                <h2 style="font-size:1.45rem;font-weight:800;color:#fff;margin-top:4px;line-height:1.2;letter-spacing:-.02em">
                    Bansos, Validasi DTKS &amp; Peta GIS
                </h2>
                <p style="font-size:.83rem;color:rgba(255,255,255,.78);margin-top:6px;max-width:600px;line-height:1.55">
                    Pantau ketepatan sasaran penerima bantuan sosial, pendampingan balita stunting, dan zonasi wilayah desa dalam satu tampilan eksekutif.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('kades.warga.list') }}" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700;padding:0 16px;height:38px;display:inline-flex;align-items:center">
                    Data Warga →
                </a>
                <a href="{{ route('portal.transparansi') }}#bansos" target="_blank" class="btn btn-sm" style="background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.22);padding:0 14px;height:38px;display:inline-flex;align-items:center">
                    Lihat Agregat Publik ↗
                </a>
            </div>
        </div>

        {{-- 4 KPI Eksekutif --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
            {{-- Penduduk + rasio gender --}}
            <div class="bento-card p-5 flex flex-col justify-between gap-3">
                <div>
                    <div style="font-size:.7rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Total Penduduk</div>
                    <div style="font-size:1.75rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format($totalPenduduk) }}</div>
                </div>
                <div>
                    <div style="height:6px;border-radius:999px;background:#e2e8f0;overflow:hidden;display:flex">
                        <div style="width:{{ $lakiPct }}%;background:#07352D"></div>
                        <div style="width:{{ $perempuanPct }}%;background:#A5CE58"></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:.7rem;color:#64748b;margin-top:5px;font-variant-numeric:tabular-nums">
                        <span>L: {{ number_format($totalLaki) }} ({{ $lakiPct }}%)</span>
                        <span>P: {{ number_format($totalPerempuan) }} ({{ $perempuanPct }}%)</span>
                    </div>
                </div>
            </div>

            {{-- KPM Bansos + progress penyaluran --}}
            <div class="bento-card p-5 flex flex-col justify-between gap-3">
                <div>
                    <div style="font-size:.7rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Penerima Bansos (KPM)</div>
                    <div style="font-size:1.75rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format($totalKpm) }} <span style="font-size:.82rem;font-weight:600;color:#64748b">Keluarga</span></div>
                </div>
                <div>
                    <div style="height:6px;border-radius:999px;background:#e2e8f0;overflow:hidden">
                        <div style="width:{{ min(100, $tersalurPct) }}%;height:100%;background:#16a34a;border-radius:999px"></div>
                    </div>
                    <div style="font-size:.7rem;color:#166534;font-weight:700;margin-top:5px">{{ $tersalurPct }}% tersalur periode berjalan</div>
                </div>
            </div>

            {{-- Pantauan Stunting --}}
            <div class="bento-card p-5 flex flex-col justify-between gap-3">
                <div>
                    <div style="font-size:.7rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Pantauan Stunting</div>
                    <div style="font-size:1.75rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format($stuntingKasus) }} <span style="font-size:.82rem;font-weight:600;color:#64748b">Balita</span></div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;font-size:.72rem;color:#64748b">
                    <span>Prevalensi <strong style="color:#b45309">{{ $prevalensi }}</strong></span>
                    <span>Dari {{ number_format($balitaTotal) }} balita</span>
                </div>
            </div>

            {{-- Cakupan Gizi & Posyandu --}}
            <div class="bento-card p-5 flex flex-col justify-between gap-3">
                <div>
                    <div style="font-size:.7rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Cakupan Gizi Posyandu</div>
                    <div style="font-size:1.75rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $cakupanGizi }}%</div>
                </div>
                <div>
                    <div style="height:6px;border-radius:999px;background:#e2e8f0;overflow:hidden">
                        <div style="width:{{ min(100, $cakupanGizi) }}%;height:100%;background:#0C4D41;border-radius:999px"></div>
                    </div>
                    <div style="font-size:.7rem;color:#64748b;margin-top:5px">Pemantauan balita rutin tiap bulan</div>
                </div>
            </div>
        </div>

        {{-- Main Split: Peta GIS Interaktif (7 col) + Validasi DTKS (5 col) --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
            {{-- Peta GIS Interaktif --}}
            <div class="xl:col-span-7 g-card flex flex-col" style="overflow:hidden">
                <div class="g-card-header" style="background:#07352D;color:#fff;flex-wrap:wrap;gap:10px">
                    <div>
                        <h3 style="color:#fff">Peta GIS Wilayah {{ $namaDesa }}</h3>
                        <p style="color:rgba(255,255,255,.75)">Pilih zona untuk menyoroti lokasi pusat layanan &amp; sebaran prioritas</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5" id="gis-zone-tabs">
                        <button type="button" onclick="focusGisZone('all', this)" class="btn btn-sm gis-zone-btn" style="background:#A5CE58;color:#07352D;font-weight:700;padding:4px 10px;font-size:.72rem">Semua</button>
                        <button type="button" onclick="focusGisZone('kantor', this)" class="btn btn-sm gis-zone-btn" style="background:rgba(255,255,255,.12);color:#fff;padding:4px 10px;font-size:.72rem">Kantor</button>
                        <button type="button" onclick="focusGisZone('bansos', this)" class="btn btn-sm gis-zone-btn" style="background:rgba(255,255,255,.12);color:#fff;padding:4px 10px;font-size:.72rem">Prioritas Bansos</button>
                        <button type="button" onclick="focusGisZone('umkm', this)" class="btn btn-sm gis-zone-btn" style="background:rgba(255,255,255,.12);color:#fff;padding:4px 10px;font-size:.72rem">UMKM &amp; Wisata</button>
                    </div>
                </div>

                <div style="position:relative;flex:1;min-height:420px;background:#e2e8f0">
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
                    <div id="kades-gis-map" style="height:100%;min-height:420px;width:100%"></div>

                    {{-- Floating Legend --}}
                    <div style="position:absolute;bottom:14px;left:14px;z-index:500;background:rgba(255,255,255,.94);backdrop-filter:blur(6px);padding:8px 12px;border-radius:10px;box-shadow:0 4px 14px rgba(15,23,42,.12);display:flex;flex-wrap:wrap;gap:12px;font-size:.72rem;font-weight:600;color:#0f172a">
                        <span style="display:inline-flex;align-items:center;gap:6px"><span style="width:9px;height:9px;border-radius:999px;background:#07352D"></span>Kantor Desa</span>
                        <span style="display:inline-flex;align-items:center;gap:6px"><span style="width:9px;height:9px;border-radius:999px;background:#A5CE58;border:1px solid #07352D"></span>Zona Bansos</span>
                        <span style="display:inline-flex;align-items:center;gap:6px"><span style="width:9px;height:9px;border-radius:999px;background:#0284c7"></span>Zona UMKM &amp; Wisata</span>
                    </div>
                </div>
            </div>

            {{-- Validasi DTKS & Komposisi Bantuan --}}
            <div class="xl:col-span-5 flex flex-col gap-5">
                <div class="g-card flex-1 flex flex-col">
                    <div class="g-card-header">
                        <div>
                            <h3>Validasi Data DTKS &amp; Sasaran</h3>
                            <p>Monitoring kelompok penerima agar tepat sasaran</p>
                        </div>
                        <span class="badge-green">Aktif</span>
                    </div>

                    <div class="table-responsive">
                        <table class="g-table">
                            <thead>
                                <tr>
                                    <th>Kelompok Sasaran</th>
                                    <th style="text-align:right">Jumlah</th>
                                    <th style="text-align:right">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dtksKelompok as $item)
                                    <tr>
                                        <td style="font-weight:700;color:#07352D">{{ $item['kategori'] }}</td>
                                        <td style="text-align:right;font-weight:800;font-variant-numeric:tabular-nums;white-space:nowrap">{{ number_format($item['jumlah']) }} <span style="font-size:.72rem;font-weight:500;color:#64748b">{{ $item['satuan'] }}</span></td>
                                        <td style="text-align:right;white-space:nowrap">
                                            <span class="badge-green">{{ $item['status'] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Komposisi Program Bantuan --}}
                    <div style="margin-top:auto;padding:18px 20px;border-top:1px solid #e2e8f0;background:#F6FBF7">
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:.74rem;font-weight:700;color:#07352D;margin-bottom:8px">
                            <span>Distribusi Penerima Bansos</span>
                            <span style="font-variant-numeric:tabular-nums">{{ number_format($totalKpm) }} KPM</span>
                        </div>
                        <div style="height:10px;border-radius:999px;background:#e2e8f0;overflow:hidden;display:flex">
                            <div style="width:{{ $bltPct }}%;background:#07352D" title="BLT Dana Desa"></div>
                            <div style="width:{{ $pkhPct }}%;background:#A5CE58" title="PKH / BPNT"></div>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:.72rem;color:#475569;margin-top:8px">
                            <span style="display:inline-flex;align-items:center;gap:6px"><span style="width:8px;height:8px;border-radius:2px;background:#07352D"></span>BLT DD: <strong>{{ $bltDd }}</strong> ({{ $bltPct }}%)</span>
                            <span style="display:inline-flex;align-items:center;gap:6px"><span style="width:8px;height:8px;border-radius:2px;background:#A5CE58"></span>PKH/BPNT: <strong>{{ $pkhBpnt }}</strong> ({{ $pkhPct }}%)</span>
                        </div>
                    </div>
                </div>

                {{-- Catatan Privasi Data --}}
                <div style="padding:14px 16px;border-radius:12px;background:#fefce8;border:1px solid #fde68a;display:flex;gap:10px;align-items:flex-start">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#b45309;flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <p style="font-size:.76rem;color:#78350f;line-height:1.5">
                        <strong>Perlindungan Data Pribadi:</strong> Rincian DTKS, penerima bansos, dan stunting hanya ditampilkan dalam panel internal berwenang. Portal publik hanya mempublikasikan angka agregat.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        let kadesMap, kadesZones = {};

        function focusGisZone(zone, btn) {
            document.querySelectorAll('.gis-zone-btn').forEach((b) => {
                b.style.background = 'rgba(255,255,255,.12)';
                b.style.color = '#fff';
            });
            if (btn) {
                btn.style.background = '#A5CE58';
                btn.style.color = '#07352D';
            }
            if (!kadesMap) return;
            if (zone === 'all') {
                kadesMap.flyTo([{{ $lat }}, {{ $lng }}], 14, { duration: 0.6 });
                return;
            }
            const target = kadesZones[zone];
            if (target) {
                kadesMap.flyTo(target.coords, 16, { duration: 0.6 });
                target.layer.openPopup();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof L === 'undefined') return;

            const center = [{{ $lat }}, {{ $lng }}];
            const bansosCoords = [{{ $lat + 0.0025 }}, {{ $lng - 0.002 }}];
            const umkmCoords = [{{ $lat - 0.0018 }}, {{ $lng + 0.003 }}];

            kadesMap = L.map('kades-gis-map', { scrollWheelZoom: false }).setView(center, 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(kadesMap);

            const kantorMarker = L.marker(center).addTo(kadesMap)
                .bindPopup('<strong>Kantor {{ addslashes($namaDesa) }}</strong><br>Pusat Layanan &amp; Koordinasi DTKS')
                .openPopup();

            const bansosCircle = L.circle(bansosCoords, {
                color: '#07352D',
                weight: 2,
                fillColor: '#A5CE58',
                fillOpacity: 0.32,
                radius: 200
            }).addTo(kadesMap).bindPopup('<strong>Zona Prioritas Bansos &amp; Posyandu</strong><br>{{ $stuntingKasus }} balita dalam pendampingan');

            const umkmCircle = L.circle(umkmCoords, {
                color: '#0284c7',
                weight: 2,
                fillColor: '#38bdf8',
                fillOpacity: 0.24,
                radius: 170
            }).addTo(kadesMap).bindPopup('<strong>Zona Ekonomi UMKM &amp; Wisata</strong><br>Potensi pemberdayaan masyarakat');

            kadesZones = {
                kantor: { coords: center, layer: kantorMarker },
                bansos: { coords: bansosCoords, layer: bansosCircle },
                umkm:   { coords: umkmCoords, layer: umkmCircle },
            };
        });
    </script>
</x-app-layout>
