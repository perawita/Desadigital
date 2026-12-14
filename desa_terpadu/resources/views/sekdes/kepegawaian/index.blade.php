<x-app-layout>
    <x-slot name="header">Kepegawaian, Rapat &amp; Notulensi</x-slot>

    <div class="bento-grid">
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Total Perangkat Desa</div>
            <div style="font-size:1.85rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $perangkats->count() }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Kaur, Kasi &amp; Kepala Dusun</div>
        </div>
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Perangkat Aktif / Piket</div>
            <div style="font-size:1.85rem;font-weight:800;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums">{{ $perangkats->where('aktif', true)->count() }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Siap pelayanan harian</div>
        </div>
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Agenda Rapat &amp; Notulensi</div>
            <div style="font-size:1.85rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ count($rapats) }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Terjadwal &amp; terarsip digital</div>
        </div>

        {{-- Agenda Rapat & Notulensi --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Manajemen Rapat &amp; Arsip Notulensi Digital</h3>
                    <p>Undangan rapat internal perangkat desa serta musyawarah desa (MVP)</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Waktu</th>
                            <th>Agenda Rapat</th>
                            <th>Peserta</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rapats as $r)
                            <tr>
                                <td style="font-size:.8rem;color:#07352D;font-weight:700;white-space:nowrap">{{ $r['tanggal'] }} · {{ $r['waktu'] }}</td>
                                <td style="font-weight:600;color:#1e293b">{{ $r['agenda'] }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $r['peserta'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $r['status'] === 'Terjadwal' ? 'background:#e0f2fe;color:#075985' : 'background:#dcfce7;color:#166534' }}">
                                        {{ $r['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rekapitulasi Kehadiran & Kinerja Perangkat (Nyata dari PerangkatDesa) --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Rekapitulasi Kehadiran &amp; Perangkat Desa</h3>
                    <p>Data perangkat desa aktif untuk jadwal piket dan laporan harian ke Kepala Desa</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perangkat</th>
                            <th>Jabatan</th>
                            <th>NIPD</th>
                            <th>Wilayah / Dusun</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perangkats as $i => $item)
                            <tr>
                                <td style="color:#94a3b8;font-weight:600">{{ $i + 1 }}</td>
                                <td style="font-weight:700;color:#07352D">{{ $item->nama_pegawai }}</td>
                                <td style="font-size:.84rem;color:#334155">{{ $item->jabatan }}</td>
                                <td style="font-family:monospace;font-size:.78rem;color:#64748b">{{ $item->nipd ?: '-' }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $item->wilayah ?: 'Kantor Desa' }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $item->aktif ? 'background:#dcfce7;color:#166534' : 'background:#f1f5f9;color:#475569' }}">
                                        {{ $item->aktif ? 'Aktif / Piket' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;padding:36px 0;color:#64748b">Belum ada data perangkat desa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
