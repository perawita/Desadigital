<x-app-layout>
    <x-slot name="header">Evaluasi Kinerja Perangkat Desa</x-slot>

    <div class="bento-grid">
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Total Perangkat Desa</div>
            <div style="font-size:1.85rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $perangkats->count() }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Sekdes, Kaur, Kasi &amp; Kepala Dusun</div>
        </div>

        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Status Aktif</div>
            <div style="font-size:1.85rem;font-weight:800;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums">{{ $perangkats->where('aktif', true)->count() }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Terdata aktif di struktur organisasi</div>
        </div>

        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Kehadiran Hari Ini (MVP)</div>
            <div style="font-size:1.85rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ $perangkats->where('aktif', true)->count() }} / {{ $perangkats->count() }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Rekap presensi &amp; log kerja harian</div>
        </div>

        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Daftar Perangkat Desa &amp; Status Harian</h3>
                    <p>Monitoring kehadiran dan tugas pokok Sekdes, Kaur, Kasi, serta Kepala Dusun</p>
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
                                    @if($item->aktif)
                                        <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;background:#dcfce7;color:#166534">Hadir / Aktif</span>
                                    @else
                                        <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;background:#f1f5f9;color:#475569">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:40px 0;color:#64748b">Belum ada data perangkat desa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
