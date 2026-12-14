<x-app-layout>
    <x-slot name="header">RBAC &amp; Akun Perangkat Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Akun Perangkat Desa</span>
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

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <div class="bento-card p-4 sm:p-5">
            <div style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Total Akun Internal</div>
            <div style="font-size:1.6rem;font-weight:800;color:#07352D;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['total_akun'] }}</div>
        </div>
        <div class="bento-card p-4 sm:p-5">
            <div style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Akun Aktif</div>
            <div style="font-size:1.6rem;font-weight:800;color:#166534;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['akun_aktif'] }}</div>
        </div>
        <div class="bento-card p-4 sm:p-5">
            <div style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Akun Nonaktif</div>
            <div style="font-size:1.6rem;font-weight:800;color:{{ $stats['akun_nonaktif'] > 0 ? '#dc2626' : '#475569' }};margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['akun_nonaktif'] }}</div>
        </div>
        <div class="bento-card p-4 sm:p-5">
            <div style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Belum Berakun</div>
            <div style="font-size:1.6rem;font-weight:800;color:#b45309;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['perangkat_belum'] }} <span style="font-size:.82rem;font-weight:600;color:#94a3b8">/ {{ $stats['total_perangkat'] }}</span></div>
        </div>
    </div>

    {{-- Daftar Akun --}}
    <div class="g-card mb-5">
        <div class="g-card-header" style="background:#07352D;color:#fff">
            <div>
                <h3 style="color:#fff">Daftar Akun Perangkat Desa &amp; Non-Perangkat</h3>
                <p style="color:rgba(255,255,255,.75)">Satu perangkat maksimal terhubung ke satu akun aktif. Akun non-perangkat tetap didukung.</p>
            </div>
            <button type="button" onclick="document.getElementById('form-create-account').classList.toggle('hidden')" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">
                + Buat Akun Baru
            </button>
        </div>

        {{-- Form Buat Akun (Collapsible) --}}
        <form id="form-create-account" method="POST" action="{{ route('admin.rbac.accounts.store') }}" class="hidden" style="padding:20px;background:#f8fafc;border-bottom:1px solid #e2e8f0">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="f-label">Nama Lengkap <span style="color:#dc2626">*</span></label>
                    <input type="text" name="name" required class="f-input" placeholder="Nama pemilik akun" value="{{ old('name') }}">
                </div>
                <div>
                    <label class="f-label">Email Login <span style="color:#dc2626">*</span></label>
                    <input type="email" name="email" required class="f-input" placeholder="nama@desa.com" value="{{ old('email') }}">
                </div>
                <div>
                    <label class="f-label">Role Akun <span style="color:#dc2626">*</span></label>
                    <select name="role" required class="f-input">
                        <option value="staf_desa" @selected(old('role') === 'staf_desa')>staf_desa (Perangkat / Staf)</option>
                        <option value="kepala_desa" @selected(old('role') === 'kepala_desa')>kepala_desa (Pimpinan)</option>
                    </select>
                </div>
                <div>
                    <label class="f-label">Hubungkan ke Perangkat Desa (Opsional)</label>
                    <select name="id_perangkat" class="f-input">
                        <option value="">— Tanpa perangkat (Akun Non-Perangkat) —</option>
                        @foreach($availablePerangkat as $p)
                            <option value="{{ $p->id_perangkat }}" @selected((string) old('id_perangkat') === (string) $p->id_perangkat)>
                                {{ $p->nama_pegawai ?: $p->jabatan }} ({{ $p->jabatanMaster?->nama_jabatan ?? $p->jabatan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="f-label">Kata Sandi <span style="color:#dc2626">*</span></label>
                    <input type="password" name="password" required minlength="8" class="f-input" placeholder="Minimal 8 karakter">
                </div>
                <div>
                    <label class="f-label">Konfirmasi Kata Sandi <span style="color:#dc2626">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8" class="f-input" placeholder="Ulangi kata sandi">
                </div>
            </div>
            <div style="margin-top:12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:.8rem;font-weight:600;color:#07352D">
                    <input type="checkbox" name="is_active" value="1" checked> Aktifkan akun segera
                </label>
                <div style="display:flex;gap:8px">
                    <button type="button" onclick="document.getElementById('form-create-account').classList.add('hidden')" class="btn btn-sm btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Akun</button>
                </div>
            </div>
        </form>

        {{-- Filter & Pencarian --}}
        <form method="GET" action="{{ route('admin.rbac.accounts.index') }}" class="flex flex-wrap items-center gap-2.5 px-5 py-3.5 border-b border-slate-200 bg-slate-50/70">
            <input type="text" name="q" value="{{ $search }}" class="f-input" style="max-width:300px;height:40px;border-radius:8px;background:#fff" placeholder="Cari nama, email, NIPD, jabatan...">
            <select name="status" class="f-input" style="max-width:190px;height:40px;border-radius:8px;background:#fff">
                <option value="all" @selected($statusFilter === 'all')>Semua Status</option>
                <option value="active" @selected($statusFilter === 'active')>Aktif</option>
                <option value="inactive" @selected($statusFilter === 'inactive')>Nonaktif</option>
                <option value="unlinked" @selected($statusFilter === 'unlinked')>Non-Perangkat</option>
            </select>
            <button type="submit" class="btn btn-sm btn-secondary" style="height:40px;padding:0 16px">Filter</button>
            @if($search !== '' || $statusFilter !== 'all')
                <a href="{{ route('admin.rbac.accounts.index') }}" class="btn btn-sm btn-outline" style="height:40px;display:inline-flex;align-items:center">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Nama &amp; Identitas</th>
                        <th>Jabatan Resmi</th>
                        <th>Role &amp; Email</th>
                        <th>Status Akun</th>
                        <th>Kepemilikan</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $acc)
                        @php $p = $acc->perangkat; @endphp
                        <tr>
                            <td>
                                <div style="font-weight:700;color:#0f172a">{{ $p?->nama_pegawai ?: $acc->name }}</div>
                                <div style="font-size:.72rem;color:#64748b">
                                    @if($p?->nipd)
                                        NIPD. {{ $p->nipd }}
                                    @else
                                        ID Akun #{{ $acc->id_user }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($p?->jabatanMaster)
                                    <span class="badge-green">{{ $p->jabatanMaster->nama_jabatan }}</span>
                                @elseif($p)
                                    <span class="badge-gray">{{ $p->jabatan }}</span>
                                @else
                                    <span class="badge-gray">Belum ada jabatan</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size:.82rem;color:#0f172a;font-weight:600">{{ $acc->email }}</div>
                                <div style="font-size:.7rem;color:#64748b">Role: <code>{{ $acc->role }}</code>
                                    @if($acc->permissionOverrides->isNotEmpty())
                                        · {{ $acc->permissionOverrides->count() }} override
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($acc->is_active)
                                    <span class="badge-green">Aktif</span>
                                @else
                                    <span class="badge-gray" style="background:#fee2e2;color:#991b1b">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @if($p)
                                    <span class="badge-yellow">Tertaut #{{ $p->id_perangkat }}</span>
                                @else
                                    <span class="badge-gray">Non-Perangkat</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                <a href="{{ route('admin.rbac.accounts.show', $acc->id_user) }}" class="btn btn-sm btn-primary">Detail / Akses</a>
                                <form method="POST" action="{{ route('admin.rbac.accounts.toggle', $acc->id_user) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-secondary">
                                        {{ $acc->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:24px;color:#64748b">Tidak ada akun yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Informasi Perangkat yang Belum Memiliki Akun --}}
    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Perangkat Desa Belum Memiliki Akun ({{ $availablePerangkat->count() }})</h3>
                <p>Admin dapat membuat akun secara eksplisit melalui tombol <strong>+ Buat Akun Baru</strong> di atas.</p>
            </div>
        </div>
        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
            @forelse($availablePerangkat as $up)
                <div style="padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0">
                    <div style="font-size:.82rem;font-weight:700;color:#0f172a">{{ $up->nama_pegawai ?: '-' }}</div>
                    <div style="font-size:.72rem;color:#64748b">{{ $up->jabatanMaster?->nama_jabatan ?? $up->jabatan }} @if($up->nipd)· {{ $up->nipd }}@endif</div>
                </div>
            @empty
                <p style="font-size:.82rem;color:#166534">Seluruh perangkat desa aktif sudah memiliki akun.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
