<x-app-layout>
    <x-slot name="header">Keuangan &amp; Aset Desa (APBDes)</x-slot>

    @php
        $apbdes = $indeks['apbdes'] ?? ['tahun' => date('Y'), 'pendapatan' => 'Rp 2.45 M', 'belanja' => 'Rp 2.38 M', 'realisasi' => 86];
    @endphp

    <div class="bento-grid">
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Pendapatan Desa {{ $apbdes['tahun'] }}</div>
            <div style="font-size:1.75rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $apbdes['pendapatan'] }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Sumber: DD, ADD, PADes &amp; Bantuan</div>
        </div>

        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Belanja Desa Terealisasi</div>
            <div style="font-size:1.75rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ $apbdes['belanja'] }}</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:6px">Terpantau terintegrasi Siskeudes (MVP)</div>
        </div>

        <div class="bento-span-4 bento-card p-6" style="background:#07352D;color:#fff">
            <div style="font-size:.72rem;font-weight:600;color:#A5CE58">Realisasi Anggaran</div>
            <div style="font-size:1.9rem;font-weight:800;color:#fff;margin-top:4px;font-variant-numeric:tabular-nums">{{ $apbdes['realisasi'] }}%</div>
            <div style="margin-top:10px;height:8px;border-radius:999px;background:rgba(255,255,255,.16);overflow:hidden">
                <div style="height:100%;width:{{ min(100, (int) $apbdes['realisasi']) }}%;background:#A5CE58;border-radius:999px"></div>
            </div>
        </div>

        {{-- Antrean Persetujuan Pencairan Dana --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Persetujuan Pencairan Dana (SPP)</h3>
                    <p>Pengajuan pencairan dari Kaur Keuangan / TPK sebelum dana dicairkan (contoh data MVP)</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode SPP</th>
                            <th>Kegiatan</th>
                            <th>Pengaju</th>
                            <th>Sumber Dana</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pencairanQueue as $row)
                            <tr>
                                <td style="font-family:monospace;font-weight:700;color:#07352D">{{ $row['kode'] }}</td>
                                <td style="font-weight:600;color:#0f172a">{{ $row['kegiatan'] }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $row['pengaju'] }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $row['sumber'] }}</td>
                                <td style="font-weight:700;color:#07352D;font-variant-numeric:tabular-nums">{{ $row['nominal'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $row['status'] === 'Disetujui' ? 'background:#dcfce7;color:#166534' : 'background:#fef3c7;color:#92400e' }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td style="text-align:center">
                                    @if($row['status'] === 'Disetujui')
                                        <span style="font-size:.75rem;color:#15803d;font-weight:700">Selesai</span>
                                    @else
                                        <button type="button" onclick="this.textContent='Disetujui';this.disabled=true;this.style.background='#15803d';this.style.color='#fff'" class="btn btn-sm" style="background:#07352D;color:#A5CE58">
                                            Setujui
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Aset Desa & BUMDes --}}
        <div class="bento-span-7 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Inventarisasi Aset &amp; Tanah Kas Desa</h3>
                    <p>Ringkasan status sewa tanah kas desa, bangunan, dan unit usaha</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Nama Aset</th>
                            <th>Skala / Luas</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asetDesa as $aset)
                            <tr>
                                <td style="font-weight:600;color:#07352D">{{ $aset['nama'] }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $aset['luas'] }}</td>
                                <td><span style="font-size:.72rem;font-weight:700;color:#166534;background:#dcfce7;padding:3px 9px;border-radius:999px">{{ $aset['status'] }}</span></td>
                                <td style="font-size:.82rem;color:#475569">{{ $aset['nilai'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ringkasan Ekonomi Desa (UMKM & Pariwisata Nyata dari DB) --}}
        <div class="bento-span-5 bento-card p-6">
            <h3 style="font-size:1rem;font-weight:800;color:#07352D;margin-bottom:4px">Unit Ekonomi: UMKM &amp; Wisata</h3>
            <p style="font-size:.78rem;color:#64748b;margin-bottom:14px">Data sinkron langsung dengan portal publik desa.</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px">
                <div style="background:#F6FBF7;padding:12px;border-radius:10px">
                    <div style="font-size:.72rem;color:#64748b">UMKM Aktif</div>
                    <div style="font-size:1.5rem;font-weight:800;color:#07352D">{{ $umkms->count() }}</div>
                </div>
                <div style="background:#F6FBF7;padding:12px;border-radius:10px">
                    <div style="font-size:.72rem;color:#64748b">Destinasi Wisata</div>
                    <div style="font-size:1.5rem;font-weight:800;color:#07352D">{{ $pariwisatas->count() }}</div>
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('portal.umkm.index') }}" target="_blank" class="btn btn-sm btn-secondary">Lihat Portal UMKM ↗</a>
                <a href="{{ route('portal.pariwisata.index') }}" target="_blank" class="btn btn-sm btn-secondary">Lihat Pariwisata ↗</a>
            </div>
        </div>
    </div>
</x-app-layout>
