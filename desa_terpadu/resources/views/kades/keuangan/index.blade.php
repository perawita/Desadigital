<x-app-layout>
    <x-slot name="header">Pengawasan Keuangan &amp; Aset Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('kades.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Keuangan &amp; APBDes</span>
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

        {{-- KPI Real DB --}}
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
                <div style="font-size:.72rem;font-weight:600;color:#64748b">Menunggu Persetujuan Anda</div>
                <div style="font-size:1.2rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $summary['menunggu_kades'] }} SPP</div>
            </div>
            <div class="bento-card p-4">
                <div style="font-size:.72rem;font-weight:600;color:#64748b">Disetujui / Tercairkan</div>
                <div style="font-size:1.2rem;font-weight:800;color:#166534;margin-top:4px;font-variant-numeric:tabular-nums">{{ $summary['siap_cair'] }} Siap Cair · {{ $summary['dicairkan'] }} Cair</div>
            </div>
        </div>

        {{-- Antrean Persetujuan Pencairan (SPP) --}}
        <div class="g-card">
            <div class="g-card-header" style="background:#07352D;color:#fff">
                <div>
                    <h3 style="color:#fff">Persetujuan Pencairan Dana (SPP)</h3>
                    <p style="color:rgba(255,255,255,.75)">Persetujuan Anda mengizinkan bendahara mencairkan dana; realisasi APBDes berubah saat pencairan dicatat.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Sumber</th>
                            <th>Kegiatan &amp; Catatan Sekdes</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Keputusan Kades</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($spps as $spp)
                            <tr>
                                <td>
                                    <div style="font-weight:800;color:#07352D;font-family:monospace;font-size:.82rem">{{ $spp->kode_spp }}</div>
                                    <div style="font-size:.7rem;color:#64748b">{{ $spp->anggaran?->sumber_dana ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:700;color:#0f172a">{{ $spp->judul_kegiatan }}</div>
                                    <div style="font-size:.72rem;color:#64748b">{{ $spp->pengaju_label ?: 'Perangkat Desa' }}</div>
                                    @if($spp->catatan_sekdes)
                                        <div style="font-size:.72rem;color:#0C4D41;margin-top:2px">Sekdes: {{ $spp->catatan_sekdes }}</div>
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
                                    @if($spp->status === 'menunggu_kades')
                                        <div style="display:flex;flex-wrap:wrap;gap:6px">
                                            <form method="POST" action="{{ route('kades.keuangan.spp.decision', $spp->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="disetujui">
                                                <input type="hidden" name="catatan_kades" value="Disetujui untuk segera diproses pencairan.">
                                                <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700">Setujui</button>
                                            </form>
                                            <form method="POST" action="{{ route('kades.keuangan.spp.decision', $spp->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="revisi">
                                                <input type="hidden" name="catatan_kades" value="Perlu penyesuaian rincian anggaran.">
                                                <button type="submit" class="btn btn-sm btn-secondary">Revisi</button>
                                            </form>
                                            <form method="POST" action="{{ route('kades.keuangan.spp.decision', $spp->id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="ditolak">
                                                <input type="hidden" name="catatan_kades" value="Pengajuan ditolak.">
                                                <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#991b1b">Tolak</button>
                                            </form>
                                        </div>
                                    @elseif($spp->status === 'disetujui')
                                        <span style="font-size:.74rem;color:#1e40af;font-weight:600">Menunggu pencairan PPKD</span>
                                    @elseif($spp->status === 'dicairkan')
                                        <span style="font-size:.74rem;color:#166534;font-weight:600">{{ $spp->transactions->first()?->nomor_transaksi ?? 'Tercairkan' }}</span>
                                    @else
                                        <span style="font-size:.74rem;color:#64748b">Tahap {{ $spp->status_label }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-6 text-slate-500">Belum ada data pengajuan SPP.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Realisasi per Akun APBDes & Aset Desa --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 g-card">
                <div class="g-card-header">
                    <div>
                        <h3>Realisasi APBDes per Kegiatan</h3>
                        <p>Dihitung otomatis dari catatan transaksi pencairan nyata</p>
                    </div>
                </div>
                <div class="p-5 space-y-4">
                    @foreach($anggarans as $ag)
                        <div>
                            <div style="display:flex;justify-content:space-between;gap:10px;font-size:.82rem">
                                <div>
                                    <span style="font-family:monospace;font-weight:700;color:#0C4D41">{{ $ag->kode_rekening }}</span>
                                    <span style="font-weight:700;color:#07352D;margin-left:4px">{{ $ag->nama_kegiatan }}</span>
                                    <span class="badge-gray" style="margin-left:6px">{{ $ag->sumber_dana }}</span>
                                </div>
                                <span style="font-weight:800;color:#07352D;white-space:nowrap">{{ $ag->persen_realisasi }}%</span>
                            </div>
                            <div style="height:8px;border-radius:999px;background:#e2e8f0;margin-top:6px;overflow:hidden">
                                <div style="height:100%;width:{{ $ag->persen_realisasi }}%;background:#008035;border-radius:999px"></div>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:.72rem;color:#64748b;margin-top:4px;font-variant-numeric:tabular-nums">
                                <span>Realisasi: Rp {{ number_format((float) $ag->realisasi_anggaran, 0, ',', '.') }}</span>
                                <span>Pagu: Rp {{ number_format((float) $ag->pagu_anggaran, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 g-card">
                <div class="g-card-header">
                    <div>
                        <h3>Inventarisasi Aset Desa</h3>
                        <p>Data dari tabel <code>aset_desas</code></p>
                    </div>
                </div>
                <div class="p-4 space-y-2.5">
                    @forelse($asetDesa as $aset)
                        <div style="padding:12px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0;display:flex;justify-content:space-between;gap:10px;align-items:center">
                            <div>
                                <div style="font-size:.82rem;font-weight:700;color:#07352D">{{ $aset->nama_aset }}</div>
                                <div style="font-size:.72rem;color:#64748b">{{ $aset->kode_aset }} · {{ $aset->luas_atau_jumlah ?: '-' }}</div>
                            </div>
                            <div style="text-align:right">
                                <span class="badge-green">{{ $aset->status }}</span>
                                <div style="font-size:.7rem;color:#475569;margin-top:3px">{{ $aset->nilai_keterangan ?: '-' }}</div>
                            </div>
                        </div>
                    @empty
                        <p style="font-size:.82rem;color:#64748b;text-align:center;padding:14px">Belum ada data aset desa.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
