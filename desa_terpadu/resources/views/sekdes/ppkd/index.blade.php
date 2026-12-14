<x-app-layout>
    <x-slot name="header">Koordinasi Keuangan &amp; PPKD</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('sekdes.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">PPKD (SPP &amp; LPJ)</span>
    </x-slot>

    @php
        $persenRealisasi = $summary['total_pagu'] > 0
            ? (int) min(100, round(($summary['total_realisasi'] / $summary['total_pagu']) * 100))
            : 0;
    @endphp

    <div class="space-y-5 w-full">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        {{-- KPI Strip Real DB --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bento-card p-4">
                <div style="font-size:.72rem;font-weight:600;color:#64748b">Total Pagu APBDes</div>
                <div style="font-size:1.2rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">Rp {{ number_format($summary['total_pagu'], 0, ',', '.') }}</div>
            </div>
            <div class="bento-card p-4">
                <div style="font-size:.72rem;font-weight:600;color:#64748b">Realisasi Tercair ({{ $persenRealisasi }}%)</div>
                <div style="font-size:1.2rem;font-weight:800;color:#0C4D41;margin-top:4px;font-variant-numeric:tabular-nums">Rp {{ number_format($summary['total_realisasi'], 0, ',', '.') }}</div>
            </div>
            <div class="bento-card p-4">
                <div style="font-size:.72rem;font-weight:600;color:#64748b">Perlu Verifikasi Sekdes</div>
                <div style="font-size:1.2rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $summary['spp_sekdes'] }} SPP · {{ $summary['lpj_menunggu'] }} LPJ</div>
            </div>
            <div class="bento-card p-4">
                <div style="font-size:.72rem;font-weight:600;color:#64748b">Siap Dicairkan / di Kades</div>
                <div style="font-size:1.2rem;font-weight:800;color:#1d4ed8;margin-top:4px;font-variant-numeric:tabular-nums">{{ $summary['spp_siap_cair'] }} Siap Cair · {{ $summary['spp_kades'] }} Kades</div>
            </div>
        </div>

        {{-- Tabel SPP (Real DB + Aksi Nyata) --}}
        <div class="g-card">
            <div class="g-card-header" style="background:#07352D;color:#fff">
                <div>
                    <h3 style="color:#fff">Surat Permintaan Pembayaran (SPP)</h3>
                    <p style="color:rgba(255,255,255,.75)">Alur terpadu: Pengajuan → Verifikasi Sekdes → Persetujuan Kades → Pencairan (Transaksi)</p>
                </div>
                <button type="button" onclick="document.getElementById('modal-spp').classList.toggle('hidden')" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">
                    + Buat SPP Baru
                </button>
            </div>

            {{-- Form Buat SPP Collapsible --}}
            <form id="modal-spp" method="POST" action="{{ route('sekdes.ppkd.spp.store') }}" enctype="multipart/form-data" class="hidden" style="padding:18px 20px;background:#F6FBF7;border-bottom:1px solid #e2e8f0">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="f-label">Akun Anggaran APBDes <span style="color:#dc2626">*</span></label>
                        <select name="apbdes_anggaran_id" required class="f-input" style="height:40px;border-radius:8px">
                            @foreach($anggarans as $ag)
                                <option value="{{ $ag->id }}">{{ $ag->kode_rekening }} — {{ $ag->nama_kegiatan }} (Sisa: Rp {{ number_format($ag->sisa_anggaran, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="f-label">Judul Kegiatan <span style="color:#dc2626">*</span></label>
                        <input type="text" name="judul_kegiatan" required class="f-input" style="height:40px;border-radius:8px" placeholder="Contoh: Pengadaan bibit tanaman">
                    </div>
                    <div>
                        <label class="f-label">Nominal (Rp) <span style="color:#dc2626">*</span></label>
                        <input type="number" name="nominal" required min="1000" step="100" class="f-input" style="height:40px;border-radius:8px" placeholder="5000000">
                    </div>
                    <div>
                        <label class="f-label">Pengaju / Unit</label>
                        <input type="text" name="pengaju_label" class="f-input" style="height:40px;border-radius:8px" placeholder="TPK / Kaur / Kasi">
                    </div>
                    <div>
                        <label class="f-label">Daftar Dokumen Pendukung</label>
                        <input type="text" name="uraian_dokumen" class="f-input" style="height:40px;border-radius:8px" placeholder="RAB, Kwitansi, Foto 0%">
                    </div>
                    <div>
                        <label class="f-label">Lampiran RAB / Berkas (opsional)</label>
                        <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" class="f-input" style="height:40px;border-radius:8px;padding:6px 10px">
                    </div>
                </div>
                <div style="margin-top:12px;display:flex;justify-content:flex-end;gap:8px">
                    <button type="button" onclick="document.getElementById('modal-spp').classList.add('hidden')" class="btn btn-sm btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Simpan &amp; Ajukan SPP</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Sumber</th>
                            <th>Kegiatan &amp; Pengaju</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi PPKD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($spps as $spp)
                            <tr>
                                <td>
                                    <div style="font-weight:800;color:#07352D;font-family:monospace;font-size:.82rem">{{ $spp->kode_spp }}</div>
                                    <div style="font-size:.7rem;color:#64748b;margin-top:2px">{{ $spp->anggaran?->sumber_dana ?? '-' }} · {{ $spp->anggaran?->kode_rekening ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:700;color:#0f172a">{{ $spp->judul_kegiatan }}</div>
                                    <div style="font-size:.74rem;color:#64748b;margin-top:2px">{{ $spp->pengaju_label ?: 'Perangkat Desa' }}@if($spp->uraian_dokumen) · {{ $spp->uraian_dokumen }}@endif</div>
                                    @if($spp->catatan_kades)
                                        <div style="font-size:.7rem;color:#1d4ed8;margin-top:3px">Catatan Kades: {{ $spp->catatan_kades }}</div>
                                    @endif
                                </td>
                                <td style="font-weight:800;color:#07352D;white-space:nowrap;font-variant-numeric:tabular-nums">{{ $spp->formatted_nominal }}</td>
                                <td>
                                    @php
                                        $badgeStyle = match($spp->status) {
                                            'dicairkan'       => 'background:#dcfce7;color:#166534',
                                            'disetujui'       => 'background:#dbeafe;color:#1e40af',
                                            'menunggu_kades'  => 'background:#fef3c7;color:#92400e',
                                            'menunggu_sekdes' => 'background:#ffedd5;color:#9a3412',
                                            'revisi','ditolak'=> 'background:#fee2e2;color:#991b1b',
                                            default           => 'background:#f1f5f9;color:#475569',
                                        };
                                    @endphp
                                    <span style="display:inline-flex;padding:4px 10px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $badgeStyle }}">
                                        {{ $spp->status_label }}
                                    </span>
                                </td>
                                <td>
                                    @if(in_array($spp->status, ['menunggu_sekdes', 'revisi', 'draft'], true))
                                        <div style="display:flex;flex-wrap:wrap;gap:6px">
                                            <form method="POST" action="{{ route('sekdes.ppkd.spp.verify', $spp->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="terverifikasi">
                                                <input type="hidden" name="catatan_sekdes" value="Dokumen lengkap, diteruskan ke Kepala Desa.">
                                                <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Verifikasi → Kades</button>
                                            </form>
                                            <form method="POST" action="{{ route('sekdes.ppkd.spp.verify', $spp->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="revisi">
                                                <input type="hidden" name="catatan_sekdes" value="Mohon lengkapi dokumen pendukung SPP.">
                                                <button type="submit" class="btn btn-sm btn-secondary">Revisi</button>
                                            </form>
                                        </div>
                                    @elseif($spp->status === 'disetujui')
                                        <form method="POST" action="{{ route('sekdes.ppkd.spp.cairkan', $spp->id) }}" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:5px;min-width:190px">
                                            @csrf
                                            <div style="display:flex;gap:4px">
                                                <input type="date" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" required class="f-input" style="height:30px;font-size:.72rem;padding:2px 6px">
                                                <select name="metode" class="f-input" style="height:30px;font-size:.72rem;padding:2px 6px">
                                                    <option value="transfer">Transfer</option>
                                                    <option value="tunai">Tunai</option>
                                                </select>
                                            </div>
                                            <input type="text" name="referensi_bukti" placeholder="No. Bukti / Ref Transfer" class="f-input" style="height:30px;font-size:.72rem;padding:2px 8px">
                                            <button type="submit" class="btn btn-sm" style="background:#15803d;color:#fff;font-weight:700">Catat Pencairan</button>
                                        </form>
                                    @elseif($spp->status === 'dicairkan')
                                        <span style="font-size:.74rem;color:#166534;font-weight:600">
                                            {{ $spp->transactions->first()?->nomor_transaksi ?? 'Tercair' }}
                                        </span>
                                    @else
                                        <span style="font-size:.74rem;color:#64748b">Menunggu proses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-6 text-slate-500">Belum ada pengajuan SPP.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel LPJ (Real DB + Verifikasi Nyata) --}}
        <div class="g-card">
            <div class="g-card-header">
                <div>
                    <h3>Laporan Pertanggungjawaban (LPJ)</h3>
                    <p>Pemeriksaan kuitansi &amp; kesesuaian realisasi terhadap SPP yang telah dicairkan</p>
                </div>
                @if($sppsForLpj->isNotEmpty())
                    <button type="button" onclick="document.getElementById('modal-lpj').classList.toggle('hidden')" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">
                        + Ajukan LPJ
                    </button>
                @endif
            </div>

            @if($sppsForLpj->isNotEmpty())
                <form id="modal-lpj" method="POST" action="{{ route('sekdes.ppkd.lpj.store') }}" enctype="multipart/form-data" class="hidden" style="padding:18px 20px;background:#F6FBF7;border-bottom:1px solid #e2e8f0">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="f-label">Pilih SPP Tercair</label>
                            <select name="keuangan_spp_id" required class="f-input" style="height:40px;border-radius:8px">
                                @foreach($sppsForLpj as $s)
                                    <option value="{{ $s->id }}">{{ $s->kode_spp }} — {{ $s->judul_kegiatan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="f-label">Nominal Realisasi (Rp)</label>
                            <input type="number" name="nominal_realisasi" required min="0" step="100" class="f-input" style="height:40px;border-radius:8px">
                        </div>
                        <div>
                            <label class="f-label">Bukti Kuitansi (opsional)</label>
                            <input type="file" name="bukti_file" accept=".pdf,.jpg,.jpeg,.png" class="f-input" style="height:40px;border-radius:8px;padding:6px 10px">
                        </div>
                    </div>
                    <div style="margin-top:10px">
                        <input type="text" name="ringkasan" class="f-input" style="height:40px;border-radius:8px" placeholder="Ringkasan pertanggungjawaban / catatan SILPA...">
                    </div>
                    <div style="margin-top:10px;display:flex;justify-content:flex-end">
                        <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Simpan LPJ</button>
                    </div>
                </form>
            @endif

            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode LPJ &amp; SPP</th>
                            <th>Realisasi / Pagu</th>
                            <th>Status</th>
                            <th>Aksi Pemeriksaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lpjs as $lpj)
                            <tr>
                                <td>
                                    <div style="font-weight:800;color:#07352D;font-family:monospace;font-size:.82rem">{{ $lpj->kode_lpj }}</div>
                                    <div style="font-size:.74rem;color:#64748b">{{ $lpj->spp?->kode_spp ?? '-' }} — {{ $lpj->spp?->judul_kegiatan ?? '-' }}</div>
                                    @if($lpj->ringkasan)
                                        <div style="font-size:.72rem;color:#475569;margin-top:2px">{{ $lpj->ringkasan }}</div>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;font-variant-numeric:tabular-nums">
                                    <div style="font-weight:800;color:#07352D">Rp {{ number_format((float) $lpj->nominal_realisasi, 0, ',', '.') }}</div>
                                    <div style="font-size:.72rem;color:#64748b">Pagu: Rp {{ number_format((float) $lpj->nominal_pagu, 0, ',', '.') }} · Selisih: Rp {{ number_format((float) $lpj->selisih, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    <span class="{{ $lpj->status === 'sesuai' ? 'badge-green' : ($lpj->status === 'revisi' ? 'badge-red' : 'badge-yellow') }}">
                                        {{ $lpj->status_label }}
                                    </span>
                                </td>
                                <td>
                                    @if($lpj->status !== 'sesuai')
                                        <div style="display:flex;gap:6px">
                                            <form method="POST" action="{{ route('sekdes.ppkd.lpj.verify', $lpj->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="sesuai">
                                                <input type="hidden" name="catatan_sekdes" value="Bukti transaksi sesuai dan diarsipkan.">
                                                <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Sesuai &amp; Arsip</button>
                                            </form>
                                            <form method="POST" action="{{ route('sekdes.ppkd.lpj.verify', $lpj->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="revisi">
                                                <input type="hidden" name="catatan_sekdes" value="Bukti transaksi perlu dilengkapi.">
                                                <button type="submit" class="btn btn-sm btn-secondary">Perbaiki</button>
                                            </form>
                                        </div>
                                    @else
                                        <span style="font-size:.74rem;color:#166534;font-weight:600">Diarsipkan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-6 text-slate-500">Belum ada data LPJ.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Histori Transaksi & Log Approval --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>Histori Transaksi Keuangan</h3>
                        <p>Catatan kas keluar / pencairan yang memperbarui realisasi APBDes</p>
                    </div>
                </div>
                <div class="p-4 space-y-2">
                    @forelse($transactions as $trx)
                        <div style="padding:10px 12px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0;display:flex;justify-content:space-between;gap:10px;align-items:center">
                            <div style="min-width:0">
                                <div style="font-family:monospace;font-size:.74rem;font-weight:800;color:#07352D">{{ $trx->nomor_transaksi }} · {{ $trx->tanggal_transaksi?->format('d M Y') }}</div>
                                <div style="font-size:.78rem;color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $trx->keterangan }}</div>
                                @if($trx->referensi_bukti)
                                    <div style="font-size:.68rem;color:#64748b">Ref: {{ $trx->referensi_bukti }} ({{ strtoupper($trx->metode) }})</div>
                                @endif
                            </div>
                            <div style="font-weight:800;color:#0C4D41;font-size:.82rem;white-space:nowrap">Rp {{ number_format((float) $trx->nominal, 0, ',', '.') }}</div>
                        </div>
                    @empty
                        <p style="font-size:.82rem;color:#64748b;text-align:center;padding:12px">Belum ada transaksi pencairan.</p>
                    @endforelse
                </div>
            </div>

            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>Histori Verifikasi &amp; Audit Trail</h3>
                        <p>Jejak aktor, waktu, dan keputusan atas SPP / LPJ</p>
                    </div>
                </div>
                <div class="p-4 space-y-2">
                    @forelse($approvals as $ap)
                        <div style="padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0">
                            <div style="display:flex;justify-content:space-between;gap:8px;font-size:.74rem">
                                <span style="font-weight:800;color:#07352D">{{ strtoupper(str_replace('_', ' ', $ap->tahap)) }} · {{ ucfirst($ap->keputusan) }}</span>
                                <span style="color:#64748b">{{ $ap->acted_at?->format('d M Y H:i') }}</span>
                            </div>
                            <div style="font-size:.75rem;color:#475569;margin-top:2px">{{ $ap->catatan ?: '-' }}</div>
                            <div style="font-size:.68rem;color:#64748b;margin-top:2px">Oleh: {{ $ap->actor_name ?: 'Sistem' }}</div>
                        </div>
                    @empty
                        <p style="font-size:.82rem;color:#64748b;text-align:center;padding:12px">Belum ada histori approval.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
