<x-app-layout>
    <x-slot name="header">Dashboard Sekretaris Desa</x-slot>

    <div class="bento-grid">
        {{-- Bento 1: Welcome Hero (8 cols) --}}
        <div class="bento-span-8 bento-hero p-7 flex items-center justify-between flex-wrap gap-4">
            <div>
                <p style="color:#86efac;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px">Sekretariat Desa · Desa Karombo</p>
                <h1 style="color:#fff;font-size:1.55rem;font-weight:800;letter-spacing:-.02em;margin-bottom:6px">
                    Selamat Datang, {{ Auth::user()->name }}
                </h1>
                <p style="color:rgba(255,255,255,.72);font-size:.85rem;max-width:560px;line-height:1.5">
                    Periksa kelengkapan berkas permohonan surat warga, teruskan pengajuan ke Kepala Desa, dan pantau laporan surat serta data penduduk.
                </p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a href="{{ route('sekdes.pengajuan_surat.index', ['status' => 'Menunggu']) }}" class="btn btn-yellow">
                    Verifikasi Surat ({{ $stats['menunggu'] ?? 0 }})
                </a>
                @if(Auth::user()->hasStaffPermission('laporan_surat.view'))
                    <a href="{{ route('sekdes.laporan.index') }}" class="btn" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">
                        Laporan Surat
                    </a>
                @endif
            </div>
        </div>

        {{-- Bento 2: Ringkasan Sekdes (4 cols) --}}
        <div class="bento-span-4 bento-card p-6 justify-between" style="background:#f0fdf4;border-color:#bbf7d0">
            <div>
                <div style="font-size:.7rem;font-weight:800;color:#166534;text-transform:uppercase;letter-spacing:.06em">Tanggal Hari Ini</div>
                <div style="font-size:1.35rem;font-weight:900;color:#14532d;margin-top:4px">{{ now()->translatedFormat('d F Y') }}</div>
                <p style="font-size:.77rem;color:#166534;margin-top:6px">Terdapat <strong>{{ $stats['menunggu'] ?? 0 }}</strong> permohonan baru menunggu pemeriksaan Anda.</p>
            </div>
            @if(Auth::user()->hasStaffPermission('warga_data.view'))
                <a href="{{ route('sekdes.warga.list') }}" class="btn btn-primary btn-sm" style="margin-top:12px">Lihat Data Penduduk →</a>
            @endif
        </div>

        {{-- Bento 3..6: 4 KPI Stat Tiles (3 cols each) --}}
        <div class="bento-span-3 bento-card p-5" style="border-bottom:3px solid #eab308">
            <h3 style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Menunggu Verifikasi Sekdes</h3>
            <p style="font-size:2rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['menunggu'] ?? 0 }}</p>
            <a href="{{ route('sekdes.pengajuan_surat.index', ['status' => 'Menunggu']) }}" style="display:inline-block;margin-top:10px;font-size:.78rem;font-weight:700;color:#166534;text-decoration:none">Periksa Sekarang &rarr;</a>
        </div>

        <div class="bento-span-3 bento-card p-5" style="border-bottom:3px solid #2563eb">
            <h3 style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Diteruskan ke Kades</h3>
            <p style="font-size:2rem;font-weight:800;color:#1d4ed8;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['menunggu_kades'] ?? 0 }}</p>
            <div style="margin-top:10px;font-size:.78rem;color:#64748b">Menunggu TTD Kepala Desa</div>
        </div>

        <div class="bento-span-3 bento-card p-5" style="border-bottom:3px solid #16a34a">
            <h3 style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Surat Disetujui</h3>
            <p style="font-size:2rem;font-weight:800;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['disetujui'] ?? 0 }}</p>
            <div style="margin-top:10px;font-size:.78rem;color:#64748b">Sudah diterbitkan PDF ber-QR</div>
        </div>

        <div class="bento-span-3 bento-card p-5" style="border-bottom:3px solid #7c3aed">
            <h3 style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Total Penduduk</h3>
            <p style="font-size:2rem;font-weight:800;color:#6d28d9;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format((int) ($stats['total_warga'] ?? 0)) }}</p>
            @if(Auth::user()->hasStaffPermission('warga_data.view'))
                <a href="{{ route('sekdes.warga.list') }}" style="display:inline-block;margin-top:10px;font-size:.78rem;font-weight:700;color:#166534;text-decoration:none">Lihat Data Penduduk &rarr;</a>
            @endif
        </div>

        {{-- Bento 7: Tabel Antrean (12 cols) --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Antrean Pemeriksaan Sekretaris Desa</h3>
                    <p>Permohonan surat warga berstatus Menunggu yang perlu diperiksa sebelum diteruskan ke Kepala Desa</p>
                </div>
                <a href="{{ route('sekdes.pengajuan_surat.index') }}" class="btn btn-yellow btn-sm">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Pemohon</th>
                            <th>Jenis Surat</th>
                            <th style="text-align:center;width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPengajuan as $i => $p)
                            @php $pend = $p->resolved_penduduk; @endphp
                            <tr>
                                <td style="color:#9ca3af;font-weight:600">{{ $i + 1 }}</td>
                                <td style="font-size:.8rem;color:#6b7280;white-space:nowrap">{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d F Y, H:i') }}</td>
                                <td>
                                    <div style="font-weight:600;color:#111827">{{ $pend?->nama ?? ($p->user?->name ?? '-') }}</div>
                                </td>
                                <td style="font-size:.85rem;font-weight:500;color:#374151">{{ $p->jenisSurat->nama_surat ?? '-' }}</td>
                                <td style="text-align:center">
                                    <a href="{{ route('sekdes.pengajuan_surat.show', $p->id_pengajuan_surat) }}" class="btn btn-sm btn-primary">
                                        Periksa &amp; Teruskan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:50px 0;color:#9ca3af">
                                    <p style="font-weight:600;color:#6b7280">Tidak ada antrean pengajuan surat yang menunggu verifikasi.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
