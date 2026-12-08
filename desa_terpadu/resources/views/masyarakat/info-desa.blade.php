<x-app-layout>
    <x-slot name="header">Info &amp; Perangkat Desa</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5" style="margin-bottom:20px">
        <div class="g-card">
            <div class="g-card-header">
                <div>
                    <h3>Jam Operasional Kantor Desa</h3>
                    <p>{{ $portal->footer_nama ?: 'Kantor Desa' }}</p>
                </div>
            </div>
            <div style="padding:20px;display:flex;flex-direction:column;gap:10px;font-size:.85rem;color:#334155">
                <div><strong>Hari Kerja:</strong> {{ $portal->pengumuman_hari ?: 'Senin - Jumat' }}</div>
                <div><strong>Jam Pelayanan:</strong> {{ $portal->pengumuman_waktu ?: '08:00 - 15:30 WITA' }}</div>
                @if($portal->footer_alamat)
                    <div><strong>Alamat Kantor:</strong> {{ $portal->footer_alamat }}</div>
                @endif
                @if($portal->pengumuman_catatan)
                    <div style="padding:10px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;color:#166534;font-size:.8rem">
                        {{ $portal->pengumuman_catatan }}
                    </div>
                @endif
            </div>
        </div>

        <div class="g-card">
            <div class="g-card-header">
                <div>
                    <h3>Wilayah Dusun Anda</h3>
                    <p>Informasi domisili warga yang tertaut pada akun</p>
                </div>
            </div>
            <div style="padding:20px;font-size:.85rem;color:#334155">
                @if($warga)
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <div><strong>Nama:</strong> {{ $warga->nama }}</div>
                        <div><strong>NIK:</strong> {{ $warga->no_nik }}</div>
                        <div><strong>Dusun:</strong> <span class="badge-green">{{ $warga->dusun ?: '-' }}</span></div>
                        <div><strong>Alamat:</strong> {{ $warga->alamat_lengkap }}</div>
                    </div>
                @else
                    <p style="color:#94a3b8;font-style:italic">Akun Anda belum tertaut dengan data NIK kependudukan.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Daftar Pimpinan &amp; Perangkat Desa</h3>
                <p>Pejabat dan perangkat desa yang bertugas melayani masyarakat</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Kelompok</th>
                        <th>Jabatan</th>
                        <th>Nama Pegawai</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $allDevices = collect([
                            $struktur['pimpinan'] ?? null,
                            $struktur['sekretaris'] ?? null,
                        ])->filter()
                          ->merge($struktur['urusan'] ?? collect())
                          ->merge($struktur['staf'] ?? collect());
                    @endphp
                    @foreach($allDevices as $item)
                        <tr>
                            <td><span class="badge-green">{{ $item->kelompok_label }}</span></td>
                            <td style="font-weight:700;color:#111827">{{ $item->jabatan }}</td>
                            <td>
                                @if($item->nama_pegawai)
                                    <span style="font-weight:600;color:#166534">{{ $item->nama_pegawai }}</span>
                                @else
                                    <span style="color:#94a3b8;font-style:italic">Belum diisi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
