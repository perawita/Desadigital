<x-app-layout>
    <x-slot name="header">Master Jabatan Perangkat Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Master Jabatan</span>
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

    <div class="g-card" style="margin-bottom:20px">
        <div class="g-card-header" style="background:#07352D;color:#fff">
            <div>
                <h3 style="color:#fff">Daftar Master Jabatan ({{ $jabatans->count() }})</h3>
                <p style="color:rgba(255,255,255,.75)">Menampilkan jabatan resmi yang sudah ada di database beserta jumlah perangkat &amp; permission default.</p>
            </div>
            <button type="button" onclick="document.getElementById('form-create-jabatan').classList.toggle('hidden')" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">
                + Tambah Jabatan
            </button>
        </div>

        <form id="form-create-jabatan" method="POST" action="{{ route('admin.rbac.jabatans.store') }}" class="hidden" style="padding:18px 20px;background:#f8fafc;border-bottom:1px solid #e2e8f0">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="f-label">Kode Jabatan <span style="color:#dc2626">*</span></label>
                    <input type="text" name="kode_jabatan" required class="f-input" placeholder="mis: kaur_aset">
                </div>
                <div>
                    <label class="f-label">Nama Jabatan <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nama_jabatan" required class="f-input" placeholder="mis: Kaur Aset">
                </div>
                <div>
                    <label class="f-label">Kelompok</label>
                    <select name="kelompok" required class="f-input">
                        <option value="staf">Staf</option>
                        <option value="sekretariat">Sekretariat</option>
                        <option value="pimpinan">Pimpinan</option>
                    </select>
                </div>
                <div>
                    <label class="f-label">Deskripsi</label>
                    <input type="text" name="deskripsi" class="f-input" placeholder="Ringkasan tugas jabatan">
                </div>
            </div>
            <div style="margin-top:12px;display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="document.getElementById('form-create-jabatan').classList.add('hidden')" class="btn btn-sm btn-secondary">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan Jabatan</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Jabatan &amp; Kode</th>
                        <th>Kelompok</th>
                        <th>Perangkat Menjabat</th>
                        <th>Permission Default</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jabatans as $jab)
                        <tr>
                            <td>
                                <div style="font-weight:700;color:#0f172a">{{ $jab->nama_jabatan }}</div>
                                <div style="font-size:.72rem;color:#64748b"><code>{{ $jab->kode_jabatan }}</code> @if($jab->deskripsi)· {{ $jab->deskripsi }}@endif</div>
                            </td>
                            <td><span class="badge-gray">{{ ucfirst($jab->kelompok) }}</span></td>
                            <td style="font-weight:700">{{ $jab->perangkat_desas_count }} perangkat</td>
                            <td>
                                <span class="badge-green">{{ $jab->permissions_count }} izin</span>
                            </td>
                            <td>
                                @if($jab->is_active)
                                    <span class="badge-green">Aktif</span>
                                @else
                                    <span class="badge-gray" style="background:#fee2e2;color:#991b1b">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                <a href="{{ route('admin.rbac.jabatans.permissions', $jab->id) }}" class="btn btn-sm btn-primary">Atur Permission</a>
                                <form method="POST" action="{{ route('admin.rbac.jabatans.update', $jab->id) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="nama_jabatan" value="{{ $jab->nama_jabatan }}">
                                    <input type="hidden" name="kelompok" value="{{ $jab->kelompok }}">
                                    <input type="hidden" name="deskripsi" value="{{ $jab->deskripsi }}">
                                    <input type="hidden" name="is_active" value="{{ $jab->is_active ? '0' : '1' }}">
                                    <button type="submit" class="btn btn-sm btn-secondary">
                                        {{ $jab->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
