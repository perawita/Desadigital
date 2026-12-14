<x-app-layout>
    <x-slot name="header">Penempatan &amp; Histori Jabatan</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Penempatan Jabatan</span>
    </x-slot>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @include('admin.rbac._nav')

    {{-- Form Penempatan Jabatan Baru --}}
    <div class="g-card" style="margin-bottom:20px">
        <div class="g-card-header" style="background:#07352D;color:#fff">
            <div>
                <h3 style="color:#fff">Tetapkan / Ubah Penempatan Jabatan Perangkat</h3>
                <p style="color:rgba(255,255,255,.75)">Perubahan disimpan dalam transaksi DB: penempatan lama ditutup tanpa menghapus histori.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.rbac.penempatan.assign') }}" class="p-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                <div>
                    <label class="f-label">Pilih Perangkat Desa <span style="color:#dc2626">*</span></label>
                    <select name="id_perangkat" required class="f-input" style="height:42px;border-radius:8px">
                        @foreach($perangkats as $p)
                            <option value="{{ $p->id_perangkat }}">
                                {{ $p->nama_pegawai ?: $p->jabatan }} — Saat ini: {{ $p->jabatanMaster?->nama_jabatan ?? $p->jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="f-label">Jabatan Baru <span style="color:#dc2626">*</span></label>
                    <select name="jabatan_id" required class="f-input" style="height:42px;border-radius:8px">
                        @foreach($jabatans as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_jabatan }} ({{ ucfirst($j->kelompok) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="f-label">Jenis Penugasan <span style="color:#dc2626">*</span></label>
                    <select name="jenis_penugasan" required class="f-input" style="height:42px;border-radius:8px">
                        <option value="definitif">Definitif</option>
                        <option value="plt">PLT (Pelaksana Tugas)</option>
                        <option value="plh">PLH (Pelaksana Harian)</option>
                    </select>
                </div>
                <div>
                    <label class="f-label">Tanggal Mulai <span style="color:#dc2626">*</span></label>
                    <input type="date" name="mulai_tanggal" required value="{{ date('Y-m-d') }}" class="f-input" style="height:42px;border-radius:8px">
                </div>
                <div>
                    <label class="f-label">Tanggal Berakhir (Opsional)</label>
                    <input type="date" name="selesai_tanggal" class="f-input" style="height:42px;border-radius:8px">
                </div>
                <div>
                    <label class="f-label">Nomor SK (Opsional)</label>
                    <input type="text" name="sk_nomor" class="f-input" style="height:42px;border-radius:8px" placeholder="SK/2026/001">
                </div>
                <div class="md:col-span-3">
                    <label class="f-label">Catatan Penempatan</label>
                    <input type="text" name="catatan" class="f-input" style="height:42px;border-radius:8px" placeholder="Alasan pergantian / penugasan sementara">
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700;height:42px;padding:0 22px">Simpan Penempatan &amp; Catat Histori</button>
            </div>
        </form>
    </div>

    {{-- Histori Penempatan Terbaru --}}
    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Histori Penempatan Jabatan Terbaru</h3>
                <p>Catatan permanen setiap pergantian jabatan, PLT, dan PLH.</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Perangkat</th>
                        <th>Jabatan</th>
                        <th>Jenis</th>
                        <th>Periode</th>
                        <th>No. SK</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentHistories as $h)
                        <tr>
                            <td style="font-weight:700">{{ $h->perangkat?->nama_pegawai ?: '-' }}</td>
                            <td>{{ $h->jabatan?->nama_jabatan ?: '-' }}</td>
                            <td><span class="badge-gray">{{ strtoupper($h->jenis_penugasan) }}</span></td>
                            <td style="font-size:.82rem">{{ $h->mulai_tanggal?->format('d M Y') ?? '-' }} s.d. {{ $h->selesai_tanggal?->format('d M Y') ?? 'Sekarang' }}</td>
                            <td style="font-size:.82rem">{{ $h->sk_nomor ?: '-' }}</td>
                            <td>
                                @if($h->is_current)
                                    <span class="badge-green">Aktif</span>
                                @else
                                    <span class="badge-gray">Riwayat</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:18px;color:#64748b">Belum ada histori penempatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
