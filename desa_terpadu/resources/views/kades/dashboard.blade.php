<x-app-layout>
    <x-slot name="header">Dashboard Kepala Desa</x-slot>

    <div class="bento-grid">
        {{-- Bento 1: Welcome Hero (8 cols) --}}
        <div class="bento-span-8 bento-hero p-7 flex items-center justify-between flex-wrap gap-4">
            <div>
                <p style="color:#86efac;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px">Sistem Layanan Surat · Desa Karombo</p>
                <h1 style="color:#fff;font-size:1.55rem;font-weight:800;letter-spacing:-.02em;margin-bottom:6px">
                    Selamat Datang, {{ Auth::user()->name }}
                </h1>
                <p style="color:rgba(255,255,255,.72);font-size:.85rem;max-width:520px;line-height:1.5">
                    Pantau statistik surat dan setujui permohonan surat dari masyarakat dengan cepat dan praktis.
                </p>
            </div>
            <div style="background:#eab308;border-radius:14px;padding:14px;box-shadow:0 4px 12px rgba(234,179,8,.3)">
                <svg width="28" height="28" fill="#15803d" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/></svg>
            </div>
        </div>

        {{-- Bento 2: Aksi Cepat Persetujuan (4 cols) --}}
        <div class="bento-span-4 bento-card p-6 justify-between" style="background:#fffbeb;border-color:#fde68a">
            <div>
                <div style="font-size:.7rem;font-weight:800;color:#b45309;text-transform:uppercase;letter-spacing:.06em">Antrean TTD Kades</div>
                <div style="font-size:2rem;font-weight:900;color:#92400e;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['perlu_ttd'] ?? 0 }} Surat</div>
                <p style="font-size:.76rem;color:#78350f;margin-top:4px">Siap diperiksa dan ditandatangani secara digital.</p>
            </div>
            <div style="margin-top:14px;display:flex;gap:8px">
                <a href="{{ route('kades.persetujuan.index') }}" class="btn btn-yellow btn-sm" style="flex:1">Buka Persetujuan →</a>
                <a href="{{ route('kades.laporan.index') }}" class="btn btn-secondary btn-sm">Laporan</a>
            </div>
        </div>

        {{-- Bento 3..5: 3 Stat Cards (4 cols each) --}}
        <div class="bento-span-4 bento-card p-6" style="border-bottom:3px solid #eab308">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <h3 style="font-size:.75rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Tunggu Persetujuan</h3>
                    <p style="font-size:2rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['perlu_ttd'] ?? 0 }}</p>
                </div>
                <div style="width:42px;height:42px;border-radius:12px;background:#fffbeb;display:flex;align-items:center;justify-content:center;color:#d97706">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </div>
            </div>
            <a href="{{ route('kades.persetujuan.index') }}" style="display:inline-block;margin-top:12px;font-size:.78rem;font-weight:700;color:#166534;text-decoration:none">Lihat Detail &rarr;</a>
        </div>

        <div class="bento-span-4 bento-card p-6" style="border-bottom:3px solid #16a34a">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <h3 style="font-size:.75rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Surat Disetujui</h3>
                    <p style="font-size:2rem;font-weight:800;color:#15803d;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['disetujui'] ?? 0 }}</p>
                </div>
                <div style="width:42px;height:42px;border-radius:12px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;color:#16a34a">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div style="margin-top:12px;font-size:.78rem;color:#64748b">Total surat yang telah Anda TTD</div>
        </div>

        <div class="bento-span-4 bento-card p-6" style="border-bottom:3px solid #dc2626">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <h3 style="font-size:.75rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Surat Ditolak</h3>
                    <p style="font-size:2rem;font-weight:800;color:#b91c1c;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['ditolak'] ?? 0 }}</p>
                </div>
                <div style="width:42px;height:42px;border-radius:12px;background:#fef2f2;display:flex;align-items:center;justify-content:center;color:#ef4444">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div style="margin-top:12px;font-size:.78rem;color:#64748b">Total surat yang Anda tolak</div>
        </div>

        {{-- Bento 6: Tabel Pengajuan Terbaru (12 cols) --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Butuh Persetujuan Anda</h3>
                    <p>Permohonan surat yang diteruskan admin untuk ditandatangani</p>
                </div>
                <a href="{{ route('kades.persetujuan.index') }}" class="btn btn-yellow btn-sm">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Tanggal Pengajuan</th>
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
                                <td style="font-size:.8rem;color:#6b7280;white-space:nowrap">{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d F Y, H:i') }}</td>
                                <td>
                                    <div style="font-weight:600;color:#111827">{{ $pend?->nama ?? ($p->user?->name ?? '-') }}</div>
                                </td>
                                <td style="font-size:.85rem;font-weight:500;color:#374151">{{ $p->jenisSurat->nama_surat ?? '-' }}</td>
                                <td style="text-align:center">
                                    <a href="{{ route('kades.persetujuan.show', $p->id_pengajuan_surat) }}" class="btn btn-sm btn-primary">
                                        Periksa &amp; TTD
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:50px 0;color:#9ca3af">
                                    <p style="font-weight:600;color:#6b7280">Tidak ada permohonan yang menunggu tanda tangan Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
