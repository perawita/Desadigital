<x-app-layout>
    <x-slot name="header">Permission Jabatan: {{ $jabatan->nama_jabatan }}</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <a href="{{ route('admin.rbac.jabatans.index') }}" class="tb-crumb-link">Master Jabatan</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">{{ $jabatan->nama_jabatan }}</span>
    </x-slot>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @include('admin.rbac._nav')

    <form method="POST" action="{{ route('admin.rbac.jabatans.permissions.update', $jabatan->id) }}" class="space-y-4">
        @csrf @method('PUT')

        <div class="g-card">
            <div class="g-card-header" style="background:#07352D;color:#fff">
                <div>
                    <h3 style="color:#fff">Permission Default — {{ $jabatan->nama_jabatan }}</h3>
                    <p style="color:rgba(255,255,255,.75)">Kode: <code style="color:#A5CE58">{{ $jabatan->kode_jabatan }}</code> · Kelompok: {{ ucfirst($jabatan->kelompok) }} · Aktif: <strong>{{ count($assignedIds) }}</strong> izin</p>
                </div>
                <div style="display:flex;gap:8px">
                    <a href="{{ route('admin.rbac.jabatans.index') }}" class="btn btn-sm btn-secondary">← Kembali</a>
                    <button type="submit" class="btn btn-sm" style="background:#A5CE58;color:#07352D;font-weight:700">Simpan Permission</button>
                </div>
            </div>

            <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($groupedPermissions as $modul => $perms)
                    <div style="border:1px solid #e2e8f0;border-radius:12px;padding:14px;background:#f8fafc">
                        <div style="font-size:.76rem;font-weight:800;color:#07352D;text-transform:uppercase;letter-spacing:.08em;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid #e2e8f0">
                            {{ strtoupper($modul) }}
                        </div>
                        <div class="space-y-2.5">
                            @foreach($perms as $perm)
                                <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:.82rem">
                                    <input type="checkbox"
                                           name="permission_ids[]"
                                           value="{{ $perm->id }}"
                                           style="margin-top:3px;accent-color:#07352D;width:15px;height:15px"
                                           @checked(in_array($perm->id, $assignedIds, true))>
                                    <span>
                                        <span style="font-weight:700;color:#0f172a;display:block">{{ $perm->nama }}</span>
                                        <code style="font-size:.7rem;color:#64748b">{{ $perm->kode }}</code>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end">
            <button type="submit" class="btn btn-primary">Simpan Perubahan Permission</button>
        </div>
    </form>
</x-app-layout>
