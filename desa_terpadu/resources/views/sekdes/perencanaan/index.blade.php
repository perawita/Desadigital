<x-app-layout>
    <x-slot name="header">Perencanaan &amp; Regulasi Desa</x-slot>

    @php
        $apbdes = $indeks['apbdes'] ?? ['tahun' => date('Y'), 'pendapatan' => 'Rp 2.45 M', 'belanja' => 'Rp 2.38 M', 'realisasi' => 86];
    @endphp

    <div class="bento-grid">
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Total Pendapatan {{ $apbdes['tahun'] }}</div>
            <div style="font-size:1.75rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $apbdes['pendapatan'] }}</div>
        </div>
        <div class="bento-span-4 bento-card p-6">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Total Belanja {{ $apbdes['tahun'] }}</div>
            <div style="font-size:1.75rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ $apbdes['belanja'] }}</div>
        </div>
        <div class="bento-span-4 bento-card p-6" style="background:#07352D;color:#fff">
            <div style="font-size:.72rem;font-weight:600;color:#A5CE58">Realisasi Anggaran</div>
            <div style="font-size:1.75rem;font-weight:800;margin-top:4px;font-variant-numeric:tabular-nums">{{ $apbdes['realisasi'] }}%</div>
        </div>

        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Penyusunan Draf Perencanaan (RPJMDes, RKPDes &amp; APBDes)</h3>
                    <p>Penggabungan usulan kegiatan Kasi/Kaur sebelum pengesahan bersama Kades dan BPD (MVP)</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Dokumen</th>
                            <th>Periode</th>
                            <th>Uraian</th>
                            <th>Catatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dokumenRencana as $dok)
                            <tr>
                                <td style="font-weight:800;color:#07352D">{{ $dok['jenis'] }}</td>
                                <td style="font-size:.82rem;color:#475569;white-space:nowrap">{{ $dok['periode'] }}</td>
                                <td style="font-size:.84rem;color:#1e293b">{{ $dok['judul'] }}</td>
                                <td style="font-size:.8rem;color:#64748b">{{ $dok['catatan'] }}</td>
                                <td><span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;background:#dcfce7;color:#166534">{{ $dok['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Arsip Produk Hukum Desa</h3>
                    <p>Dokumentasi Peraturan Desa (Perdes), Peraturan Kepala Desa (Perkades), dan SK Kades</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Nomor Regulasi</th>
                            <th>Kategori</th>
                            <th>Tentang</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produkHukum as $ph)
                            <tr>
                                <td style="font-family:monospace;font-size:.8rem;font-weight:700;color:#07352D;white-space:nowrap">{{ $ph['nomor'] }}</td>
                                <td><span style="font-size:.72rem;font-weight:700;color:#0C4D41;background:#F6FBF7;padding:3px 8px;border-radius:6px">{{ $ph['kategori'] }}</span></td>
                                <td style="font-size:.84rem;color:#1e293b">{{ $ph['tentang'] }}</td>
                                <td style="font-size:.78rem;color:#64748b;white-space:nowrap">{{ $ph['tanggal'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $ph['status'] === 'Berlaku' ? 'background:#dcfce7;color:#166534' : 'background:#fef3c7;color:#92400e' }}">
                                        {{ $ph['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
