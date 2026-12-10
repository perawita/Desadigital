@php
    $prefix = $routePrefix ?? 'admin';
    $canCreate = $canCreate ?? ($prefix === 'admin');
@endphp

<x-app-layout>
    <x-slot name="header">Daftar Pengajuan Surat</x-slot>

    @if(session('success'))
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @php
        $jumlahMenunggu = \App\Models\PengajuanSurat::where('status', 'Menunggu')->count();
    @endphp
    @if($jumlahMenunggu > 0)
        <div style="display:flex;align-items:center;gap:12px;background:#fffbeb;border:1.5px solid #fde68a;color:#92400e;padding:12px 16px;border-radius:10px;font-size:.83rem;font-weight:500;margin-bottom:20px">
            <span style="flex-shrink:0;width:36px;height:36px;background:#fef3c7;border-radius:50%;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </span>
            <div style="flex:1">
                <span style="font-weight:700">Perhatian!</span>
                Terdapat <strong style="color:#b45309">{{ $jumlahMenunggu }} pengajuan surat</strong> yang menunggu verifikasi Anda.
            </div>
            <a href="{{ route($prefix . '.pengajuan_surat.index', ['status' => 'Menunggu']) }}"
               style="flex-shrink:0;padding:6px 14px;background:#d97706;color:#fff;border-radius:7px;font-size:.78rem;font-weight:700;text-decoration:none;white-space:nowrap">
                Lihat Sekarang →
            </a>
        </div>
    @endif

    <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Daftar Pengajuan Masuk</h3>
                <p>Verifikasi, kelola, dan proses pengajuan surat warga</p>
            </div>
            @if($canCreate)
                <a href="{{ route($prefix . '.pengajuan_surat.create') }}" class="btn btn-yellow">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat / Terbitkan Surat
                </a>
            @endif
        </div>

        <div style="padding:14px 18px;border-bottom:1px solid #f3f4f6">
            <form method="GET" action="{{ route($prefix . '.pengajuan_surat.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <div class="search-bar-box">
                    <span class="search-bar-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIK pemohon atau jenis surat..." class="search-bar-input">
                    @if($search)
                        <a href="{{ route($prefix . '.pengajuan_surat.index') }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                    @endif
                    <button type="submit" class="search-bar-btn">Cari</button>
                </div>

                <select name="status" class="f-input" style="width:auto;min-width:170px;font-size:.82rem" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ $status == 'Menunggu' ? 'selected' : '' }}>Menunggu Proses</option>
                    <option value="Menunggu Kades" {{ $status == 'Menunggu Kades' ? 'selected' : '' }}>Menunggu TTD Kades</option>
                    <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Selesai / Disetujui</option>
                    <option value="Perbaikan" {{ $status == 'Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>

                @if($status && !$search)
                    <a href="{{ route($prefix . '.pengajuan_surat.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>

        <div style="overflow-x:auto">
            <table class="g-table">
                <thead>
                    <tr>
                        <th style="width:40px">No</th>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th style="text-align:right;width:170px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $i => $p)
                        @php
                            $penduduk = $p->resolved_penduduk;
                            $dp = $p->data_pemohon ?? [];
                            $namaPemohon = $dp['nama'] ?? ($penduduk?->nama ?? ($p->user?->name ?? '-'));
                            $nikPemohon = $dp['nik'] ?? ($penduduk?->no_nik ?? null);
                        @endphp
                        <tr>
                            <td style="color:#9ca3af;font-weight:600">{{ $pengajuans->firstItem() + $i }}</td>
                            <td style="font-size:.78rem;white-space:nowrap">{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d F Y, H:i') }}</td>
                            <td>
                                <div style="font-weight:600;color:#111827">{{ $namaPemohon }}</div>
                                @if($nikPemohon)
                                    <div style="font-size:.73rem;color:#9ca3af;margin-top:2px;font-family:monospace;letter-spacing:.03em">NIK: {{ $nikPemohon }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="font-size:.78rem;color:#6b7280;margin-top:2px">{{ $p->jenisSurat->nama_surat }}</div>
                                @if($p->surat)
                                    <div style="font-size:.7rem;color:#16a34a;font-weight:600;margin-top:2px">{{ $p->surat->nomor_surat }}</div>
                                @endif
                            </td>
                            <td>
                                @if($p->status == 'Menunggu')
                                    <span class="badge-yellow"><span class="badge-dot" style="background:#d97706"></span>Menunggu Proses</span>
                                @elseif($p->status == 'Menunggu Kades')
                                    <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:99px;font-size:.7rem;font-weight:700"><span class="badge-dot" style="background:#2563eb"></span>Menunggu TTD Kades</span>
                                @elseif($p->status == 'Disetujui')
                                    <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Selesai / Disetujui</span>
                                @elseif($p->status == 'Perbaikan')
                                    <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;border-radius:99px;font-size:.7rem;font-weight:700"><span class="badge-dot" style="background:#f97316"></span>Perlu Perbaikan</span>
                                @else
                                    <span class="badge-red"><span class="badge-dot" style="background:#dc2626"></span>Ditolak</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div class="tbl-actions">
                                    <a href="{{ route($prefix . '.pengajuan_surat.show', $p->id_pengajuan_surat) }}" class="tbl-act-btn tbl-act-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Detail
                                    </a>
                                    @if($p->status === 'Disetujui' && $p->surat)
                                        <a href="{{ asset('storage/' . $p->surat->file_pdf) }}" target="_blank" class="tbl-act-btn tbl-act-neutral">PDF</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:60px 0;color:#9ca3af">
                                <p style="font-weight:600;color:#6b7280">Belum ada pengajuan surat</p>
                                @if($canCreate)
                                    <a href="{{ route($prefix . '.pengajuan_surat.create') }}" style="font-size:.82rem;color:#15803d;font-weight:600;margin-top:6px;display:inline-block">+ Buat Surat Baru</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuans->hasPages())
            <div style="padding:14px 18px;border-top:1px solid #f3f4f6">{{ $pengajuans->links() }}</div>
        @endif
    </div>
</x-app-layout>
