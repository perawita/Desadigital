<x-app-layout>
    <x-slot name="header">Pembangunan &amp; Infrastruktur</x-slot>

    <div class="bento-grid">
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Pelacakan Proyek Fisik Desa</h3>
                    <p>Progres pengerjaan infrastruktur, anggaran, target selesai, dan titik koordinat GPS (MVP)</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Nama Proyek</th>
                            <th>Lokasi &amp; GPS</th>
                            <th>Anggaran</th>
                            <th style="width:180px">Progres</th>
                            <th>Target</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proyeks as $p)
                            <tr>
                                <td style="font-weight:700;color:#07352D">{{ $p['nama'] }}</td>
                                <td style="font-size:.8rem;color:#475569">
                                    <div>{{ $p['lokasi'] }}</div>
                                    <div style="font-family:monospace;font-size:.72rem;color:#64748b">{{ $p['koordinat'] }}</div>
                                </td>
                                <td style="font-weight:600;color:#07352D;font-variant-numeric:tabular-nums">
                                    <div>{{ $p['anggaran'] }}</div>
                                    <div style="font-size:.72rem;color:#64748b">{{ $p['sumber'] }}</div>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="flex:1;height:8px;background:#e2e8f0;border-radius:999px;overflow:hidden">
                                            <div style="height:100%;width:{{ $p['progres'] }}%;background:{{ $p['progres'] === 100 ? '#16a34a' : '#07352D' }};border-radius:999px"></div>
                                        </div>
                                        <span style="font-size:.78rem;font-weight:700;color:#07352D;font-variant-numeric:tabular-nums">{{ $p['progres'] }}%</span>
                                    </div>
                                </td>
                                <td style="font-size:.82rem;color:#475569;white-space:nowrap">{{ $p['target'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $p['status'] === 'Selesai' ? 'background:#dcfce7;color:#166534' : 'background:#e0f2fe;color:#075985' }}">
                                        {{ $p['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Usulan Musrenbang Digital</h3>
                    <p>Daftar aspirasi pembangunan dari tiap dusun yang siap dibahas pada musyawarah desa</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Dusun</th>
                            <th>Usulan Kegiatan</th>
                            <th>Prioritas</th>
                            <th>Status Pembahasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($musrenbang as $m)
                            <tr>
                                <td style="font-weight:700;color:#07352D;white-space:nowrap">{{ $m['dusun'] }}</td>
                                <td style="font-size:.86rem;color:#1e293b">{{ $m['usulan'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $m['prioritas'] === 'Tinggi' ? 'background:#fee2e2;color:#991b1b' : 'background:#fef3c7;color:#92400e' }}">
                                        {{ $m['prioritas'] }}
                                    </span>
                                </td>
                                <td style="font-size:.82rem;font-weight:600;color:#0C4D41">{{ $m['status'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
