<x-app-layout>
    <x-slot name="header">Dashboard Sekretaris Desa</x-slot>

    @php
        $namaDesa = $portal->nama_desa ?? 'Desa Digital';
        $apbdes = $indeks['apbdes'] ?? ['tahun' => date('Y'), 'realisasi' => 86, 'belanja' => 'Rp 2.38 M'];
    @endphp

    <div class="bento-grid">
        {{-- Hero Banner --}}
        <div class="bento-span-8 bento-hero p-7 flex items-center justify-between flex-wrap gap-4" style="background:#07352D">
            <div>
                <p style="color:#A5CE58;font-size:.72rem;font-weight:700;margin-bottom:6px">Tata Usaha &amp; Koordinator PPKD · {{ $namaDesa }}</p>
                <h1 style="color:#fff;font-size:1.55rem;font-weight:800;letter-spacing:-.02em;margin-bottom:6px">
                    Selamat Datang, {{ Auth::user()->name }}
                </h1>
                <p style="color:rgba(255,255,255,.76);font-size:.85rem;max-width:540px;line-height:1.55">
                    Pusat kerja Sekretaris Desa untuk e-office surat-menyurat, perencanaan &amp; regulasi desa, verifikasi SPP/LPJ, data induk warga, kepegawaian, serta penyusunan LPPD/LKPPD.
                </p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('sekdes.pengajuan_surat.index') }}" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">
                    Verifikasi Surat ({{ $stats['menunggu'] }}) →
                </a>
                <a href="{{ route('sekdes.eoffice.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.2)">
                    E-Office
                </a>
            </div>
        </div>

        {{-- Antrean Verifikasi --}}
        <div class="bento-span-4 bento-card p-6 justify-between" style="background:#F6FBF7;border-color:#d1e5d8">
            <div>
                <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Verifikasi Draf Surat Warga</div>
                <div style="font-size:2.1rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['menunggu'] }} Surat</div>
                <p style="font-size:.78rem;color:#475569;margin-top:4px;line-height:1.5">
                    Hari ini masuk <strong>{{ $stats['hari_ini'] }}</strong> pengajuan baru · Menunggu TTD Kades <strong>{{ $stats['menunggu_kades'] }}</strong> surat.
                </p>
            </div>
            <div style="margin-top:14px">
                <a href="{{ route('sekdes.pengajuan_surat.index') }}" class="btn btn-primary btn-sm" style="width:100%;background:#07352D;border-color:#07352D">Periksa &amp; Verifikasi →</a>
            </div>
        </div>

        {{-- 4 KPI Ringkas --}}
        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Menunggu Verifikasi</div>
            <div style="font-size:1.75rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['menunggu'] }}</div>
            <div style="font-size:.74rem;color:#64748b;margin-top:6px">Perlu cek kelengkapan</div>
        </div>

        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Diteruskan ke Kades</div>
            <div style="font-size:1.75rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['menunggu_kades'] }}</div>
            <div style="font-size:.74rem;color:#64748b;margin-top:6px">Menunggu TTE Kades</div>
        </div>

        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Surat Selesai</div>
            <div style="font-size:1.75rem;font-weight:800;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['disetujui'] }}</div>
            <div style="font-size:.74rem;color:#64748b;margin-top:6px">Sudah disetujui &amp; arsip</div>
        </div>

        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Data Induk Warga</div>
            <div style="font-size:1.75rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">{{ number_format($stats['total_warga']) }}</div>
            <a href="{{ route('sekdes.warga.list') }}" style="display:inline-block;margin-top:6px;font-size:.74rem;font-weight:700;color:#07352D;text-decoration:none">Buka buku induk →</a>
        </div>

        {{-- 6 Modul Tugas Sekretaris Desa --}}
        <div class="bento-span-12">
            <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:10px;padding:0 2px">
                <h2 style="font-size:1rem;font-weight:800;color:#07352D">Ruang Kerja Sekretaris Desa</h2>
                <span style="font-size:.75rem;color:#64748b">6 pilar tugas utama</span>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px">
                <a href="{{ route('sekdes.eoffice.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Tata Usaha (E-Office)</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Penomoran &amp; Disposisi Surat</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Penomoran otomatis arsip surat keluar, verifikasi draf, dan disposisi surat masuk.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $stats['menunggu'] }} draf menunggu</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('sekdes.perencanaan.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Perencanaan &amp; Regulasi</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">RKPDes, APBDes &amp; Perdes</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Draf RPJMDes/RKPDes/APBDes serta dokumentasi Perdes, Perkades, &amp; SK Kades.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>Tahun {{ $apbdes['tahun'] }}</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('sekdes.ppkd.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Koordinator PPKD</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Verifikasi SPP &amp; LPJ</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5"><strong>{{ $stats['spp_sekdes'] ?? 0 }} SPP</strong> verifikasi · <strong>{{ $stats['spp_siap_cair'] ?? 0 }}</strong> siap cair · <strong>{{ $stats['lpj_menunggu'] ?? 0 }} LPJ</strong> cek bukti.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>Realisasi {{ $apbdes['realisasi'] }}%</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('sekdes.warga.list') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Data Induk Warga</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Buku Administrasi &amp; Sinkron</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Buku induk penduduk, mutasi harian, dan sinkronisasi data desa.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ number_format($stats['total_warga']) }} jiwa</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('sekdes.kepegawaian.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Kepegawaian</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Kehadiran, Rapat &amp; Notulensi</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Rekap perangkat desa, jadwal piket, izin/cuti, serta arsip notulensi rapat.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $stats['total_staf'] }} perangkat aktif</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('sekdes.laporan_berkala.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Pelaporan Berkala</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Generator LPPD &amp; LKPPD</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Tarik data lintas seksi untuk draf LPPD, LKPPD, dan informasi publik warga.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $stats['total_mading'] }} publikasi</span>
                        <span>Buka →</span>
                    </div>
                </a>
            </div>
        </div>

        {{-- Tabel Antrean Verifikasi Surat --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Draf Surat Warga Menunggu Verifikasi</h3>
                    <p>Periksa kelengkapan dokumen sebelum diteruskan ke Kepala Desa untuk TTE</p>
                </div>
                <a href="{{ route('sekdes.pengajuan_surat.index') }}" class="btn btn-sm" style="background:#07352D;color:#A5CE58">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Tanggal</th>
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
                                <td style="font-size:.8rem;color:#6b7280;white-space:nowrap">{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d M Y, H:i') }}</td>
                                <td style="font-weight:600;color:#07352D">{{ $pend?->nama ?? ($p->user?->name ?? '-') }}</td>
                                <td style="font-size:.85rem;color:#374151">{{ $p->jenisSurat->nama_surat ?? '-' }}</td>
                                <td style="text-align:center">
                                    <a href="{{ route('sekdes.pengajuan_surat.show', $p->id_pengajuan_surat) }}" class="btn btn-sm btn-primary" style="background:#07352D;border-color:#07352D">
                                        Verifikasi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:42px 0;color:#64748b">
                                    Tidak ada draf surat warga yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
