<x-app-layout>
    <x-slot name="header">Bansos, DTKS &amp; Peta GIS Desa</x-slot>

    <div class="bento-grid">
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Total Penduduk Terdaftar</div>
            <div style="font-size:1.85rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format($totalPenduduk) }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Laki-laki: {{ number_format($totalLaki) }} · Perempuan: {{ number_format($totalPerempuan) }}</div>
        </div>

        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Penerima Bansos (KPM)</div>
            <div style="font-size:1.85rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ $indeks['bansos']['total_kpm'] ?? 128 }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Tersalur {{ $indeks['bansos']['tersalur'] ?? 94 }}% periode berjalan</div>
        </div>

        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Pantauan Stunting</div>
            <div style="font-size:1.85rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $indeks['stunting']['kasus'] ?? 4 }} Balita</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Prevalensi {{ $indeks['stunting']['prevalensi'] ?? '2,8%' }} dari {{ $indeks['stunting']['balita'] ?? 142 }} balita</div>
        </div>

        <div class="bento-span-6 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Validasi Data DTKS &amp; Sasaran Bantuan</h3>
                    <p>Monitoring kelompok penerima bantuan agar tepat sasaran dan tidak tumpang tindih</p>
                </div>
                <a href="{{ route('kades.warga.list') }}" class="btn btn-sm btn-secondary">Data Warga →</a>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kelompok Sasaran</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dtksKelompok as $item)
                            <tr>
                                <td style="font-weight:600;color:#07352D">{{ $item['kategori'] }}</td>
                                <td style="font-weight:700;font-variant-numeric:tabular-nums">{{ number_format($item['jumlah']) }} {{ $item['satuan'] }}</td>
                                <td><span style="font-size:.72rem;font-weight:700;color:#166534;background:#dcfce7;padding:3px 9px;border-radius:999px">{{ $item['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bento-span-6 bento-card" style="overflow:hidden">
            <div class="g-card-header">
                <div>
                    <h3>Peta GIS Wilayah {{ $portal->nama_desa ?? 'Desa' }}</h3>
                    <p>Titik pusat kantor desa dan sebaran kawasan pelayanan warga</p>
                </div>
            </div>
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
            <div id="kades-gis-map" style="height:300px;width:100%;background:#f1f5f9"></div>
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof L === 'undefined') return;
                    const map = L.map('kades-gis-map').setView([{{ $lat }}, {{ $lng }}], 14);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);
                    L.marker([{{ $lat }}, {{ $lng }}]).addTo(map)
                        .bindPopup('<strong>Kantor {{ addslashes($portal->nama_desa ?? 'Desa') }}</strong><br>Pusat Layanan &amp; Pemetaan DTKS').openPopup();
                    L.circle([{{ $lat + 0.0025 }}, {{ $lng - 0.002 }}], { color: '#07352D', fillColor: '#A5CE58', fillOpacity: 0.25, radius: 180 }).addTo(map)
                        .bindPopup('Zona Prioritas Bansos &amp; Posyandu Dusun Utara');
                    L.circle([{{ $lat - 0.0018 }}, {{ $lng + 0.003 }}], { color: '#0C4D41', fillColor: '#38bdf8', fillOpacity: 0.2, radius: 150 }).addTo(map)
                        .bindPopup('Zona Ekonomi UMKM &amp; Potensi Wisata');
                });
            </script>
        </div>
    </div>
</x-app-layout>
