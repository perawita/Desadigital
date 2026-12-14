<x-app-layout>
    <x-slot name="header">Detail Akun &amp; Permission Override</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <a href="{{ route('admin.rbac.accounts.index') }}" class="tb-crumb-link">Akun Perangkat Desa</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">{{ $account->name }}</span>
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

    {{-- Ringkasan Identitas & Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5" style="margin-bottom:20px">
        <div class="lg:col-span-7 g-card">
            <div class="g-card-header">
                <div>
                    <h3>Informasi &amp; Edit Akun</h3>
                    <p>ID #{{ $account->id_user }} · Role: <code>{{ $account->role }}</code></p>
                </div>
                <form method="POST" action="{{ route('admin.rbac.accounts.toggle', $account->id_user) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm {{ $account->is_active ? 'btn-secondary' : 'btn-yellow' }}">
                        {{ $account->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>
            </div>
            <form method="POST" action="{{ route('admin.rbac.accounts.update', $account->id_user) }}" class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @csrf @method('PATCH')
                <div>
                    <label class="f-label">Nama Akun</label>
                    <input type="text" name="name" value="{{ old('name', $account->name) }}" required class="f-input" style="height:42px;border-radius:8px">
                </div>
                <div>
                    <label class="f-label">Email Login</label>
                    <input type="email" name="email" value="{{ old('email', $account->email) }}" required class="f-input" style="height:42px;border-radius:8px">
                </div>
                <div>
                    <label class="f-label">Role</label>
                    <select name="role" class="f-input" style="height:42px;border-radius:8px">
                        <option value="staf_desa" @selected($account->role === 'staf_desa')>staf_desa</option>
                        <option value="kepala_desa" @selected($account->role === 'kepala_desa')>kepala_desa</option>
                    </select>
                </div>
                <div>
                    <label class="f-label">Perangkat Desa Tertaut</label>
                    <select name="id_perangkat" class="f-input" style="height:42px;border-radius:8px">
                        <option value="">— Tanpa perangkat (Non-Perangkat) —</option>
                        @foreach($selectablePerangkat as $p)
                            <option value="{{ $p->id_perangkat }}" @selected((int) $account->id_perangkat === (int) $p->id_perangkat)>
                                {{ $p->nama_pegawai ?: $p->jabatan }} ({{ $p->jabatanMaster?->nama_jabatan ?? $p->jabatan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex justify-end pt-1">
                    <button type="submit" class="btn btn-sm" style="background:#07352D;color:#A5CE58;font-weight:700;padding:0 18px;height:40px">Simpan Perubahan Akun</button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5 space-y-4">
            {{-- Ringkasan Jabatan & Status --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>Ringkasan Akses</h3>
                        <p>Dihitung langsung dengan <code>User::hasJabatanPermission()</code></p>
                    </div>
                    @if($account->is_active)
                        <span class="badge-green">Aktif</span>
                    @else
                        <span class="badge-gray" style="background:#fee2e2;color:#991b1b">Nonaktif</span>
                    @endif
                </div>
                <div class="p-4 grid grid-cols-2 gap-2.5 text-sm">
                    <div style="padding:10px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0">
                        <div style="font-size:.68rem;color:#64748b;font-weight:700">JABATAN AKTIF</div>
                        <div style="font-weight:700;color:#0f172a;margin-top:2px">{{ $account->perangkat?->jabatanMaster?->nama_jabatan ?? '—' }}</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:#f0fdf4;border:1px solid #bbf7d0">
                        <div style="font-size:.68rem;color:#166534;font-weight:700">EFFECTIVE PERMISSIONS</div>
                        <div style="font-weight:800;color:#166534;margin-top:2px">{{ count($effectiveCodes) }} Izin</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0">
                        <div style="font-size:.68rem;color:#64748b;font-weight:700">DEFAULT JABATAN</div>
                        <div style="font-weight:700;color:#0f172a;margin-top:2px">{{ count($defaultCodes) }} Izin</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:#fefce8;border:1px solid #fde68a">
                        <div style="font-size:.68rem;color:#92400e;font-weight:700">OVERRIDE KHUSUS</div>
                        <div style="font-weight:700;color:#92400e;margin-top:2px">+{{ count($grantedOverrideCodes) }} / -{{ count($revokedOverrideCodes) }}</div>
                    </div>
                </div>
            </div>

            {{-- Reset Password --}}
            <div class="g-card">
                <div class="g-card-header">
                    <div>
                        <h3>Reset Kata Sandi</h3>
                        <p>Minimal 8 karakter dengan konfirmasi</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.rbac.accounts.reset_password', $account->id_user) }}" style="padding:16px;display:flex;flex-direction:column;gap:10px">
                    @csrf @method('PATCH')
                    <input type="password" name="password" required minlength="8" class="f-input" placeholder="Kata sandi baru">
                    <input type="password" name="password_confirmation" required minlength="8" class="f-input" placeholder="Konfirmasi kata sandi baru">
                    <button type="submit" class="btn btn-sm btn-secondary" style="align-self:flex-end">Reset Password</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Histori Penempatan Jabatan --}}
    @if($account->perangkat)
        <div class="g-card" style="margin-bottom:20px">
            <div class="g-card-header">
                <div>
                    <h3>Riwayat Jabatan Perangkat</h3>
                    <p>{{ $account->perangkat->nama_pegawai }} · NIPD: {{ $account->perangkat->nipd ?: '-' }}</p>
                </div>
                <a href="{{ route('admin.rbac.penempatan.index') }}" class="btn btn-sm btn-secondary">Ubah Penempatan →</a>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Jabatan</th>
                            <th>Jenis</th>
                            <th>Periode</th>
                            <th>No. SK</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($account->perangkat->jabatanHistories as $h)
                            <tr>
                                <td style="font-weight:700">{{ $h->jabatan?->nama_jabatan ?? '-' }}</td>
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
                            <tr><td colspan="5" style="text-align:center;padding:16px;color:#64748b">Belum ada histori penempatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Modul 5: Permission Override Per Akun --}}
    <div class="g-card">
        <div class="g-card-header" style="background:#07352D;color:#fff">
            <div>
                <h3 style="color:#fff">Permission Override &amp; Perbandingan Akses Efektif</h3>
                <p style="color:rgba(255,255,255,.75)">Prioritas: <strong>Akun Nonaktif</strong> (semua ditolak) &gt; <strong>Override Akun</strong> &gt; <strong>Permission Default Jabatan</strong></p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.rbac.accounts.override.save', $account->id_user) }}" class="p-4 sm:p-5 bg-slate-50 border-b border-slate-200 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="md:col-span-5">
                <label class="f-label">Pilih Permission</label>
                <select name="permission_id" required class="f-input" style="height:42px;border-radius:8px;background:#fff">
                    @foreach($groupedPermissions as $modul => $perms)
                        <optgroup label="{{ strtoupper($modul) }}">
                            @foreach($perms as $perm)
                                <option value="{{ $perm->id }}">{{ $perm->kode }} — {{ $perm->nama }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="f-label">Tindakan</label>
                <select name="granted" required class="f-input" style="height:42px;border-radius:8px;background:#fff">
                    <option value="1">+ Berikan</option>
                    <option value="0">− Cabut</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="f-label">Alasan / Catatan</label>
                <input type="text" name="catatan" class="f-input" style="height:42px;border-radius:8px;background:#fff" placeholder="Misal: Plt sementara">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="btn btn-sm w-full" style="background:#07352D;color:#A5CE58;font-weight:700;height:42px">Simpan Override</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Modul &amp; Permission</th>
                        <th>Bawaan Jabatan</th>
                        <th>Override Akun</th>
                        <th>Efektif</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allPermissions as $perm)
                        @php
                            $isDefault = in_array($perm->kode, $defaultCodes, true);
                            $ov = $overridesByPermId->get($perm->id);
                            $isEffective = in_array($perm->kode, $effectiveCodes, true);
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:700;font-size:.82rem;color:#0f172a">{{ $perm->nama }}</div>
                                <div style="font-size:.7rem;color:#64748b"><code>{{ $perm->kode }}</code> · {{ strtoupper($perm->modul) }}</div>
                            </td>
                            <td>
                                @if($isDefault)
                                    <span class="badge-green">Ya</span>
                                @else
                                    <span class="badge-gray">Tidak</span>
                                @endif
                            </td>
                            <td>
                                @if($ov)
                                    <span class="{{ $ov->granted ? 'badge-yellow' : 'badge-gray' }}" @if(!$ov->granted) style="background:#fee2e2;color:#991b1b" @endif>
                                        {{ $ov->granted ? '+ Diberikan' : '− Dicabut' }}
                                    </span>
                                    @if($ov->catatan)
                                        <div style="font-size:.7rem;color:#64748b;margin-top:2px">{{ $ov->catatan }}</div>
                                    @endif
                                @else
                                    <span style="font-size:.74rem;color:#94a3b8">—</span>
                                @endif
                            </td>
                            <td>
                                @if($isEffective)
                                    <span class="badge-green">Diizinkan</span>
                                @else
                                    <span class="badge-gray">Ditolak</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                @if($ov)
                                    <form method="POST" action="{{ route('admin.rbac.accounts.override.delete', [$account->id_user, $ov->id]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-secondary">Hapus Override</button>
                                    </form>
                                @else
                                    <span style="font-size:.72rem;color:#94a3b8">Default</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
