<x-app-layout>
    <x-slot name="header">E-Office &amp; Tata Usaha Surat</x-slot>

    <div class="bento-grid">
        <div class="bento-span-5 bento-card p-6" style="background:#07352D;color:#fff">
            <div style="font-size:.72rem;font-weight:700;color:#A5CE58">Nomor Surat Keluar Berikutnya (Otomatis)</div>
            <div style="font-family:monospace;font-size:1.45rem;font-weight:800;margin-top:6px;letter-spacing:.02em">{{ $previewNomor }}</div>
            <p style="font-size:.78rem;color:rgba(255,255,255,.72);margin-top:8px;line-height:1.5">
                Format mengikuti kode klasifikasi arsip desa, nomor urut otomatis, kode desa, dan tahun berjalan.
            </p>
        </div>

        <div class="bento-span-7 bento-card p-6">
            <h3 style="font-size:.95rem;font-weight:800;color:#07352D;margin-bottom:10px">Kode Klasifikasi Arsip Desa</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px">
                @foreach($klasifikasi as $k)
                    <div style="background:#F6FBF7;padding:10px 12px;border-radius:8px">
                        <div style="font-family:monospace;font-weight:800;color:#07352D;font-size:.9rem">{{ $k['kode'] }}</div>
                        <div style="font-size:.76rem;color:#475569;margin-top:2px">{{ $k['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Disposisi Surat Masuk --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Surat Masuk &amp; Disposisi Digital</h3>
                    <p>Distribusi surat masuk dari kecamatan/kabupaten ke Kaur atau Kasi terkait (MVP)</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Nomor Surat</th>
                            <th>Asal Instansi</th>
                            <th>Perihal</th>
                            <th>Tanggal</th>
                            <th>Tujuan Disposisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suratMasuk as $sm)
                            <tr>
                                <td style="font-family:monospace;font-size:.78rem;font-weight:700;color:#07352D;white-space:nowrap">{{ $sm['nomor'] }}</td>
                                <td style="font-size:.82rem;font-weight:600;color:#1e293b">{{ $sm['asal'] }}</td>
                                <td style="font-size:.84rem;color:#334155">{{ $sm['perihal'] }}</td>
                                <td style="font-size:.78rem;color:#64748b;white-space:nowrap">{{ $sm['tanggal'] }}</td>
                                <td style="font-size:.8rem;color:#0C4D41;font-weight:600">{{ $sm['disposisi'] }}</td>
                                <td>
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:.72rem;font-weight:700;{{ $sm['status'] === 'Didisposisikan' ? 'background:#dcfce7;color:#166534' : 'background:#fef3c7;color:#92400e' }}">
                                        {{ $sm['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Arsip Digital Surat Keluar (Nyata dari PengajuanSurat) --}}
        <div class="bento-span-12 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Arsip Digital Surat Keluar &amp; Permohonan Warga</h3>
                    <p>Rekam jejak surat terbaru yang tercatat di sistem desa</p>
                </div>
                <a href="{{ route('sekdes.pengajuan_surat.index') }}" class="btn btn-sm" style="background:#07352D;color:#A5CE58">Kelola Verifikasi →</a>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Pemohon</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratKeluar as $s)
                            @php $pend = $s->resolved_penduduk; @endphp
                            <tr>
                                <td style="font-weight:600;color:#07352D">{{ $pend?->nama ?? ($s->user?->name ?? '-') }}</td>
                                <td style="font-size:.84rem;color:#334155">{{ $s->jenisSurat->nama_surat ?? '-' }}</td>
                                <td style="font-size:.78rem;color:#64748b;white-space:nowrap">{{ optional($s->tanggal_pengajuan ? \Carbon\Carbon::parse($s->tanggal_pengajuan) : $s->created_at)->format('d M Y') }}</td>
                                <td><span style="font-size:.72rem;font-weight:700;padding:3px 9px;border-radius:999px;background:#F6FBF7;color:#07352D">{{ $s->status }}</span></td>
                                <td style="text-align:center">
                                    <a href="{{ route('sekdes.pengajuan_surat.show', $s->id_pengajuan_surat) }}" class="btn btn-sm btn-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;padding:36px 0;color:#64748b">Belum ada arsip surat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
