<x-app-layout>
    <x-slot name="header">Dashboard Kepala Desa</x-slot>

    @php
        $namaDesa = $portal->nama_desa ?? 'Desa Digital';
        $apbdes = $indeks['apbdes'] ?? ['tahun' => date('Y'), 'pendapatan' => 'Rp 2.45 M', 'belanja' => 'Rp 2.38 M', 'realisasi' => 86];
        $bansos = $indeks['bansos'] ?? ['total_kpm' => 128, 'blt_dd' => 42, 'pkh_bpnt' => 86, 'tersalur' => 94];
        $stunting = $indeks['stunting'] ?? ['balita' => 142, 'kasus' => 4, 'prevalensi' => '2,8%'];
        $idm = $indeks['idm'] ?? ['skor' => '0,8420', 'status' => 'Desa Mandiri'];
    @endphp

    <div class="bento-grid">
        {{-- Hero Welcome --}}
        <div class="bento-span-8 bento-hero p-7 flex items-center justify-between flex-wrap gap-4" style="background:#07352D">
            <div>
                <p style="color:#A5CE58;font-size:.72rem;font-weight:700;margin-bottom:6px">Panel Eksekutif · {{ $namaDesa }}</p>
                <h1 style="color:#fff;font-size:1.55rem;font-weight:800;letter-spacing:-.02em;margin-bottom:6px">
                    Selamat Datang, {{ Auth::user()->name }}
                </h1>
                <p style="color:rgba(255,255,255,.76);font-size:.85rem;max-width:540px;line-height:1.55">
                    Pusat kendali Kepala Desa untuk pengesahan surat (TTE), pengawasan APBDes, pembangunan fisik, bansos, aduan warga, dan kinerja perangkat desa.
                </p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('kades.persetujuan.index') }}" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">
                    Antrean TTE ({{ $stats['perlu_ttd'] }}) →
                </a>
                <a href="{{ route('kades.laporan.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.2)">
                    Laporan Surat
                </a>
            </div>
        </div>

        {{-- Status Antrean TTE --}}
        <div class="bento-span-4 bento-card p-6 justify-between" style="background:#F6FBF7;border-color:#d1e5d8">
            <div>
                <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Antrean Tanda Tangan Digital</div>
                <div style="font-size:2.1rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['perlu_ttd'] }} Surat</div>
                <p style="font-size:.78rem;color:#475569;margin-top:4px;line-height:1.5">
                    Hari ini masuk <strong>{{ $stats['hari_ini'] }}</strong> pengajuan baru · Sedang diproses staf <strong>{{ $stats['diproses'] }}</strong> surat.
                </p>
            </div>
            <div style="margin-top:14px;display:flex;gap:8px">
                <a href="{{ route('kades.persetujuan.index') }}" class="btn btn-primary btn-sm" style="flex:1;background:#07352D;border-color:#07352D">Periksa Surat →</a>
            </div>
        </div>

        {{-- 4 KPI Ringkas Layanan Surat --}}
        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Masuk / Verifikasi</div>
            <div style="font-size:1.75rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['masuk_baru'] }}</div>
            <div style="font-size:.74rem;color:#64748b;margin-top:6px">Menunggu verifikasi staf</div>
        </div>

        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Menunggu TTD Kades</div>
            <div style="font-size:1.75rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['perlu_ttd'] }}</div>
            <a href="{{ route('kades.persetujuan.index') }}" style="display:inline-block;margin-top:6px;font-size:.74rem;font-weight:700;color:#07352D;text-decoration:none">Buka antrean →</a>
        </div>

        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Surat Disetujui</div>
            <div style="font-size:1.75rem;font-weight:800;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['disetujui'] }}</div>
            <div style="font-size:.74rem;color:#64748b;margin-top:6px">Selesai &amp; terbit TTE</div>
        </div>

        <div class="bento-span-3 bento-card p-5">
            <div style="font-size:.72rem;font-weight:600;color:#64748b">Surat Ditolak</div>
            <div style="font-size:1.75rem;font-weight:800;color:#b91c1c;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['ditolak'] }}</div>
            <div style="font-size:.74rem;color:#64748b;margin-top:6px">Perlu perbaikan pemohon</div>
        </div>

        {{-- 6 Modul Tugas Kepala Desa (MVP Grid) --}}
        <div class="bento-span-12">
            <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:10px;padding:0 2px">
                <h2 style="font-size:1rem;font-weight:800;color:#07352D">Ruang Kerja Kepala Desa</h2>
                <span style="font-size:.75rem;color:#64748b">6 pilar tugas utama</span>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px">
                <a href="{{ route('kades.persetujuan.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Administrasi &amp; TTE</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Pengesahan Surat Digital</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Tanda tangani surat warga jarak jauh dan pantau antrean harian.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $stats['perlu_ttd'] }} menunggu</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('kades.keuangan.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Keuangan &amp; Aset</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">APBDes &amp; Persetujuan SPP</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Realisasi anggaran {{ $apbdes['tahun'] }} ({{ $apbdes['realisasi'] }}%), <strong>{{ $stats['spp_menunggu_kades'] ?? 0 }} SPP</strong> menunggu persetujuan.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $apbdes['belanja'] }}</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('kades.pembangunan.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Infrastruktur</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Proyek &amp; Musrenbang</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Pantau progres proyek fisik, titik GPS, dan usulan warga per dusun.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>3 proyek aktif</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('kades.bansos.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Warga &amp; Bansos</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">DTKS, Stunting &amp; GIS</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Validasi {{ $bansos['total_kpm'] }} KPM bansos, {{ $stunting['kasus'] }} balita stunting, dan peta GIS desa.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ number_format($stats['total_warga']) }} warga</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('kades.komunikasi.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Komunikasi Publik</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Aduan &amp; Pengumuman</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Tindak lanjuti aspirasi cepat warga dan pantau papan mading digital.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $stats['total_chat'] }} sesi · {{ $stats['total_mading'] }} info</span>
                        <span>Buka →</span>
                    </div>
                </a>

                <a href="{{ route('kades.perangkat.index') }}" class="bento-card p-5" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;gap:12px">
                    <div>
                        <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Kinerja Perangkat</div>
                        <div style="font-size:1rem;font-weight:800;color:#07352D;margin-top:4px">Absensi &amp; Log Harian</div>
                        <p style="font-size:.78rem;color:#64748b;margin-top:4px;line-height:1.5">Pantau kehadiran dan aktivitas harian Sekdes, Kaur, Kasi, &amp; Kadus.</p>
                    </div>
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;display:flex;justify-content:space-between">
                        <span>{{ $stats['total_staf'] }} perangkat aktif</span>
                        <span>Buka →</span>
                    </div>
                </a>
            </div>
        </div>

        {{-- Tabel Pengajuan Surat Menunggu TTD --}}
        <div class="bento-span-8 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Butuh Persetujuan &amp; TTD Anda</h3>
                    <p>Permohonan surat yang telah diverifikasi dan siap ditandatangani</p>
                </div>
                <a href="{{ route('kades.persetujuan.index') }}" class="btn btn-sm" style="background:#07352D;color:#A5CE58">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Tanggal</th>
                            <th>Pemohon</th>
                            <th>Jenis Surat</th>
                            <th style="text-align:center;width:130px">Aksi</th>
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
                                    <a href="{{ route('kades.persetujuan.show', $p->id_pengajuan_surat) }}" class="btn btn-sm btn-primary" style="background:#07352D;border-color:#07352D">
                                        Periksa &amp; TTD
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:42px 0;color:#64748b">
                                    Tidak ada permohonan yang menunggu tanda tangan Anda saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ringkasan Kemajuan & Pengumuman Terbaru --}}
        <div class="bento-span-4 bento-card p-6" style="display:flex;flex-direction:column;justify-content:space-between;gap:16px">
            <div>
                <div style="font-size:.72rem;font-weight:700;color:#0C4D41">Indeks Kemajuan Desa</div>
                <div style="font-size:1.35rem;font-weight:800;color:#07352D;margin-top:2px">{{ $idm['status'] }}</div>
                <div style="font-size:.8rem;color:#64748b;margin-top:2px">Skor IDM {{ $idm['skor'] }} · Realisasi APBDes {{ $apbdes['realisasi'] }}%</div>

                <div style="margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0">
                    <div style="font-size:.76rem;font-weight:700;color:#07352D;margin-bottom:10px">Pengumuman Mading Terbaru</div>
                    <div style="display:flex;flex-direction:column;gap:10px">
                        @forelse($recentMading as $m)
                            <a href="{{ route('portal.mading.show', $m->id_mading) }}" target="_blank" style="text-decoration:none;color:inherit;display:block;padding:8px 10px;border-radius:8px;background:#F6FBF7">
                                <div style="font-size:.8rem;font-weight:700;color:#07352D;line-height:1.35">{{ \Illuminate\Support\Str::limit($m->judul, 52) }}</div>
                                <div style="font-size:.7rem;color:#64748b;margin-top:2px">{{ $m->kategori }} · {{ optional($m->tanggal_terbit)->format('d M Y') }}</div>
                            </a>
                        @empty
                            <p style="font-size:.78rem;color:#64748b">Belum ada pengumuman terbaru.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <a href="{{ route('kades.komunikasi.index') }}" style="font-size:.78rem;font-weight:700;color:#07352D;text-decoration:none">Kelola Komunikasi &amp; Pengumuman →</a>
        </div>
    </div>
</x-app-layout>
