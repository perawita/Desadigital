<x-app-layout>
    <x-slot name="header">Laporan Berkala (LPPD &amp; LKPPD)</x-slot>

    <div class="bento-grid">
        <div class="bento-span-12 bento-card p-6" style="background:#07352D;color:#fff">
            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px">
                <div>
                    <div style="font-size:.72rem;font-weight:700;color:#A5CE58">Generator Laporan Otomatis</div>
                    <h2 style="font-size:1.35rem;font-weight:800;margin-top:4px">Rekap Lintas Seksi Tahun {{ date('Y') }}</h2>
                    <p style="font-size:.84rem;color:rgba(255,255,255,.76);margin-top:4px;max-width:600px">
                        Data di bawah ditarik otomatis dari database desa untuk mempercepat penyusunan draf LPPD, LKPPD, dan informasi publik masyarakat.
                    </p>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <a href="{{ route('sekdes.laporan.index') }}" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">Laporan Surat →</a>
                    <a href="{{ route('sekdes.warga.list') }}" class="btn btn-sm" style="background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.2)">Data Penduduk</a>
                </div>
            </div>
        </div>

        {{-- Ringkasan Data Nyata dari DB --}}
        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;color:#64748b">Total Penduduk</div>
            <div style="font-size:1.65rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format($rekap['warga']) }}</div>
        </div>
        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;color:#64748b">Surat Selesai / Total</div>
            <div style="font-size:1.65rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ $rekap['surat_ok'] }} / {{ $rekap['surat_all'] }}</div>
        </div>
        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;color:#64748b">UMKM &amp; Wisata</div>
            <div style="font-size:1.65rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $rekap['umkm'] }} · {{ $rekap['wisata'] }}</div>
        </div>
        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;color:#64748b">Perangkat &amp; Mading</div>
            <div style="font-size:1.65rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $rekap['staf'] }} · {{ $rekap['mading'] }}</div>
        </div>

        {{-- Daftar Draf Laporan Berkala --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Draf Dokumen Laporan Pemerintahan Desa</h3>
                    <p>Progres kompilasi otomatis LPPD, LKPPD, dan IPPD akhir tahun</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Dokumen</th>
                            <th>Periode</th>
                            <th>Tujuan Pelaporan</th>
                            <th style="width:190px">Kelengkapan Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dokumenLaporan as $dok)
                            <tr>
                                <td style="font-family:monospace;font-weight:800;color:#07352D">{{ $dok['kode'] }}</td>
                                <td style="font-weight:600;color:#1e293b">{{ $dok['nama'] }}</td>
                                <td style="font-size:.82rem;color:#475569;white-space:nowrap">{{ $dok['periode'] }}</td>
                                <td style="font-size:.82rem;color:#475569">{{ $dok['tujuan'] }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="flex:1;height:8px;background:#e2e8f0;border-radius:999px;overflow:hidden">
                                            <div style="height:100%;width:{{ $dok['progress'] }}%;background:#07352D;border-radius:999px"></div>
                                        </div>
                                        <span style="font-size:.78rem;font-weight:700;color:#07352D;font-variant-numeric:tabular-nums">{{ $dok['progress'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
