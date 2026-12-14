<x-app-layout>
    <x-slot name="header">Koordinasi Keuangan (PPKD)</x-slot>

    <div class="bento-grid">
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Verifikasi SPP (Surat Permintaan Pembayaran)</h3>
                    <p>Pemeriksaan kelengkapan dokumen pengajuan pencairan dana dari Kasi/Kaur sebelum diteruskan ke Kades (MVP)</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode SPP</th>
                            <th>Kegiatan</th>
                            <th>Pengaju</th>
                            <th>Kelengkapan Dokumen</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($verifikasiSpp as $row)
                            <tr>
                                <td style="font-family:monospace;font-weight:700;color:#07352D;white-space:nowrap">{{ $row['kode'] }}</td>
                                <td style="font-weight:600;color:#0f172a">{{ $row['kegiatan'] }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $row['pengaju'] }}</td>
                                <td style="font-size:.8rem;color:#64748b">{{ $row['dokumen'] }}</td>
                                <td style="font-weight:700;color:#07352D;font-variant-numeric:tabular-nums;white-space:nowrap">{{ $row['nominal'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $row['status'] === 'Terverifikasi' ? 'background:#dcfce7;color:#166534' : 'background:#fef3c7;color:#92400e' }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td style="text-align:center">
                                    @if($row['status'] === 'Terverifikasi')
                                        <span style="font-size:.75rem;color:#15803d;font-weight:700">Lengkap</span>
                                    @else
                                        <button type="button" onclick="this.textContent='Terverifikasi';this.disabled=true;this.style.background='#15803d';this.style.color='#fff'" class="btn btn-sm" style="background:#07352D;color:#A5CE58">
                                            Verifikasi
                                        </button>
                                    @endif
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
                    <h3>Verifikasi LPJ (Laporan Pertanggungjawaban)</h3>
                    <p>Cek kesesuaian bukti transaksi/kuitansi kegiatan dengan pagu anggaran yang ditetapkan</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode LPJ</th>
                            <th>Kegiatan</th>
                            <th>Pagu Anggaran</th>
                            <th>Realisasi Bukti</th>
                            <th>Status</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($verifikasiLpj as $lpj)
                            <tr>
                                <td style="font-family:monospace;font-weight:700;color:#07352D;white-space:nowrap">{{ $lpj['kode'] }}</td>
                                <td style="font-weight:600;color:#0f172a">{{ $lpj['kegiatan'] }}</td>
                                <td style="font-size:.82rem;color:#475569;font-variant-numeric:tabular-nums">{{ $lpj['pagu'] }}</td>
                                <td style="font-weight:700;color:#07352D;font-variant-numeric:tabular-nums">{{ $lpj['realisasi'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $lpj['status'] === 'Sesuai & Arsip' ? 'background:#dcfce7;color:#166534' : 'background:#fef3c7;color:#92400e' }}">
                                        {{ $lpj['status'] }}
                                    </span>
                                </td>
                                <td style="text-align:center">
                                    @if($lpj['status'] === 'Sesuai & Arsip')
                                        <span style="font-size:.75rem;color:#15803d;font-weight:700">Arsip</span>
                                    @else
                                        <button type="button" onclick="this.textContent='Sesuai';this.disabled=true;this.style.background='#15803d';this.style.color='#fff'" class="btn btn-sm" style="background:#07352D;color:#A5CE58">
                                            Cek Bukti
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
