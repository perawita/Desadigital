<x-app-layout>
    <x-slot name="header">Kelola Pengguna</x-slot>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">
            <ul style="list-style:disc;list-style-position:inside">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Card Akun Kepala Desa (Pimpinan) — Paling Atas --}}
    @if(($kadesUsers ?? collect())->isNotEmpty())
        <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07);margin-bottom:24px">
            <div class="g-card-header">
                <div>
                    <h3>Akun Kepala Desa (Pimpinan)</h3>
                    <p>Akun pimpinan yang menyetujui dan menandatangani surat secara resmi ber-QR</p>
                </div>
                <a href="{{ route('admin.portal_setting.edit') }}#kelola-perangkat" class="btn btn-sm btn-yellow">
                    Atur Profil Perangkat →
                </a>
            </div>
            <div style="overflow-x:auto">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Jabatan</th>
                            <th>Nama Pejabat</th>
                            <th>Email Login</th>
                            <th>Akses Panel</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kadesUsers as $kd)
                            <tr>
                                <td><span class="badge-yellow">{{ $kd->perangkat?->jabatan ?? 'Kepala Desa' }}</span></td>
                                <td style="font-weight:700;color:#111827">{{ $kd->perangkat?->nama_pegawai ?: $kd->name }}</td>
                                <td style="color:#6b7280;font-size:.83rem">{{ $kd->email }}</td>
                                <td><span class="badge-green">Panel Kepala Desa (Persetujuan &amp; TTD Surat)</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Card Daftar Akun Staf Desa --}}
    <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07);margin-bottom:24px">
        <div class="g-card-header">
            <div>
                <h3>Daftar Akun Staf Desa</h3>
                <p>Kelola akun petugas staf desa beserta data jabatan, NIPD, dan foto profil perangkat desa</p>
            </div>
            <button type="button" class="btn btn-sm btn-yellow" onclick="openAddStafModal()">
                + Tambah Staf Desa
            </button>
        </div>
        <div style="overflow-x:auto">
            <table class="g-table">
                <thead>
                    <tr>
                        <th style="width:40px">No</th>
                        <th style="width:58px">Foto</th>
                        <th>Kelompok &amp; Jabatan</th>
                        <th>Nama Pegawai</th>
                        <th>Email</th>
                        <th>Portal</th>
                        <th style="text-align:right;width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stafUsers as $i => $staf)
                        @php
                            $p = $staf->perangkat;
                        @endphp
                        <tr>
                            <td style="color:#9ca3af;font-weight:600">{{ $i + 1 }}</td>
                            <td>
                                @if($p?->foto_url)
                                    <img src="{{ $p->foto_url }}" alt="{{ $p->nama_pegawai ?: $staf->name }}" style="width:38px;height:38px;border-radius:999px;object-fit:cover;border:2px solid #bbf7d0">
                                @else
                                    <div style="width:38px;height:38px;border-radius:999px;background:#f0fdf4;border:1.5px solid #bbf7d0;display:flex;align-items:center;justify-content:center;color:#15803d">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    </div>
                                @endif
                            </td>
                            @php
                                $resolvedPerms = $staf->resolvedPermissions();
                                $pageCount = collect($permissionCatalog)->keys()->filter(fn ($mod) => in_array($mod . '.view', $resolvedPerms, true))->count();
                                $actionCount = count($resolvedPerms);
                                $isCustomPerms = $staf->permissions !== null;
                            @endphp
                            <td>
                                <span class="badge-green" style="margin-bottom:4px">
                                    {{ $p ? $p->kelompok_label : 'Staf Desa' }}
                                </span>
                                <div style="font-weight:700;color:#111827">{{ $p?->jabatan ?: 'Staf Desa' }}</div>
                                <div style="font-size:.71rem;color:{{ $pageCount === 0 ? '#b91c1c' : ($isCustomPerms ? '#7c3aed' : ($p?->kelompok === 'sekretariat' ? '#1d4ed8' : '#15803d')) }};font-weight:600;margin-top:2px">
                                    {{ $pageCount }}/{{ count($permissionCatalog) }} halaman &bull; {{ $actionCount }} izin
                                    @if($isCustomPerms)
                                        (Kustom)
                                    @else
                                        (Bawaan)
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:600;color:#111827">{{ $p?->nama_pegawai ?: $staf->name }}</div>
                                @if($p?->nipd)
                                    <div style="font-size:.72rem;color:#6b7280">NIPD. {{ $p->nipd }}</div>
                                @endif
                            </td>
                            <td style="color:#6b7280;font-size:.83rem">{{ $staf->email }}</td>
                            <td>
                                @if(!$p || $p->aktif)
                                    <span class="badge-green">Tampil</span>
                                @else
                                    <span class="badge-gray">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                @php
                                    $stafPayload = [
                                        'id'           => $staf->id_user,
                                        'kelompok'     => $p?->kelompok ?: 'staf',
                                        'urutan'       => $p?->urutan ?? 1,
                                        'jabatan'      => $p?->jabatan ?: 'Staf Desa',
                                        'wilayah'      => $p?->wilayah,
                                        'nama_pegawai' => $p?->nama_pegawai ?: $staf->name,
                                        'nipd'         => $p?->nipd,
                                        'aktif'        => $p ? $p->aktif : true,
                                        'foto_url'     => $p?->foto_url,
                                        'email'        => $staf->email,
                                        'permissions'  => $resolvedPerms,
                                    ];
                                @endphp
                                <button type="button" class="btn btn-sm btn-outline" onclick="openEditStafModal({{ \Illuminate\Support\Js::from($stafPayload) }})">
                                    Edit
                                </button>
                                <form action="{{ route('admin.users.destroy', $staf->id_user) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus akun Staf Desa {{ addslashes($staf->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:40px 0;color:#9ca3af">
                                <p style="font-weight:600;color:#6b7280">Belum ada akun Staf Desa</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Card Daftar Akun Masyarakat --}}
    <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Daftar Akun Masyarakat</h3>
                <p>Tautkan akun pengguna dengan NIK warga</p>
            </div>
            <form action="{{ route('admin.users.index') }}" method="GET" style="display:flex;align-items:center;gap:8px">
                <label for="urutan_warga" style="font-size:.72rem;font-weight:700;color:#bbf7d0;white-space:nowrap">Urutan:</label>
                <select name="urutan_warga" id="urutan_warga" class="f-input" style="padding:5px 10px;font-size:.75rem;width:auto;min-width:190px;background:#fff" onchange="this.form.submit()">
                    <option value="default" {{ ($urutanWarga ?? 'default') === 'default' ? 'selected' : '' }}>Belum Tertaut &amp; Nama (A-Z)</option>
                    <option value="nama_asc" {{ ($urutanWarga ?? '') === 'nama_asc' ? 'selected' : '' }}>Nama Akun (A-Z)</option>
                    <option value="terlama" {{ ($urutanWarga ?? '') === 'terlama' ? 'selected' : '' }}>Terlama (No. Akun Awal)</option>
                    <option value="terbaru" {{ ($urutanWarga ?? '') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                </select>
            </form>
        </div>
        <div style="overflow-x:auto">
            <table class="g-table">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Nama Warga / Akun</th>
                        <th>Status NIK</th>
                        <th style="width:300px">Tautkan NIK</th>
                        <th style="text-align:right;width:100px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                        <tr>
                            <td style="color:#9ca3af;font-weight:600">{{ $users->firstItem() + $i }}</td>
                            <td style="font-weight:600;color:#111827">{{ $user->name }}</td>
                            <td>
                                @if($user->penduduk)
                                    <div>
                                        <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Tertaut</span>
                                        <p style="font-size:.75rem;color:#374151;margin-top:4px;font-weight:600">{{ $user->penduduk->nama }}</p>
                                        <p style="font-size:.70rem;color:#9ca3af">NIK: {{ $user->penduduk->no_nik }}</p>
                                    </div>
                                @else
                                    <span class="badge-red"><span class="badge-dot" style="background:#dc2626"></span>Belum Tertaut</span>
                                @endif
                            </td>
                            <td>
                                @if(!$user->penduduk)
                                    <form action="{{ route('admin.users.link', $user->id_user) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <div style="display:flex;flex-direction:column;gap:6px">
                                            <input type="text" name="nik" class="f-input" placeholder="NIK (16 digit)" maxlength="16" value="{{ old('nik') }}" style="padding:7px 10px;font-size:.8rem;font-family:monospace" required>
                                            <input type="text" name="nama" class="f-input" placeholder="Nama lengkap warga" value="{{ old('nama') }}" style="padding:7px 10px;font-size:.8rem" required>
                                            <button type="submit" class="btn btn-sm btn-primary" style="width:100%;justify-content:center;padding:8px">Tautkan</button>
                                        </div>
                                    </form>
                                @else
                                    <span style="font-size:.78rem;color:#15803d;font-weight:600">Sudah ditautkan</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:60px 0;color:#9ca3af">
                                <p style="font-weight:600;color:#6b7280">Belum ada akun pengguna masyarakat</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div style="padding:14px 18px;border-top:1px solid #f3f4f6">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- Modal Tambah / Edit Staf Desa (Mengikuti Field Edit Perangkat Desa + Hak Akses & Akun Login) --}}
    <div id="staf-modal" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:16px">
        <div class="g-card" style="width:100%;max-width:720px;max-height:92vh;overflow-y:auto">
            <div class="g-card-header">
                <div>
                    <h3 id="staf-modal-title">Tambah Akun Staf Desa</h3>
                    <p>Isi data jabatan, hak akses halaman &amp; aksi, serta kredensial login staf desa</p>
                </div>
                <button type="button" onclick="closeStafModal()" style="color:#fff;font-size:1.25rem;font-weight:700;background:transparent;border:none;cursor:pointer;line-height:1">&times;</button>
            </div>
            <form id="staf-modal-form" method="POST" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px">
                @csrf
                <input type="hidden" name="_method" id="staf-modal-method" value="POST">
                <input type="hidden" name="perangkat_present" value="1">
                <input type="hidden" name="permissions_present" value="1">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <label class="f-label">Kelompok &amp; Akses Role <span style="color:#dc2626">*</span></label>
                        <select name="kelompok" id="staf-kelompok" class="f-input" required onchange="onKelompokChange(this.value)">
                            <option value="sekretariat">Sekretariat Desa (Sekdes)</option>
                            <option value="staf">Staf Desa</option>
                        </select>
                    </div>
                    <div>
                        <label class="f-label">Urutan Tampil</label>
                        <input type="number" name="urutan" id="staf-urutan" class="f-input" min="0" max="999" value="1">
                    </div>
                </div>

                <div>
                    <label class="f-label">Nama Jabatan <span style="color:#dc2626">*</span></label>
                    <input type="text" name="jabatan" id="staf-jabatan" class="f-input" required placeholder="Contoh: Staf Desa">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <label class="f-label">Nama Pegawai</label>
                        <input type="text" name="nama_pegawai" id="staf-nama-pegawai" class="f-input" placeholder="Kosongkan jika belum diisi">
                    </div>
                    <div>
                        <label class="f-label">NIPD (Opsional)</label>
                        <input type="text" name="nipd" id="staf-nipd" class="f-input" placeholder="Nomor Induk Pegawai Desa">
                    </div>
                </div>

                <div>
                    <label class="f-label">Foto Profil <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(PNG/JPG/WEBP, maks 2MB)</span></label>
                    <div id="staf-foto-preview-wrap" style="display:none;margin-bottom:8px;align-items:center;gap:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:8px 10px">
                        <img id="staf-foto-preview" src="" alt="Preview Foto" style="width:48px;height:48px;border-radius:999px;object-fit:cover;border:1px solid #86efac">
                        <label style="display:flex;align-items:center;gap:6px;font-size:.75rem;font-weight:600;color:#b91c1c;cursor:pointer">
                            <input type="checkbox" name="hapus_foto" id="staf-hapus-foto" value="1">
                            Hapus foto profil saat ini
                        </label>
                    </div>
                    <input type="file" name="foto" id="staf-foto" accept="image/png,image/jpeg,image/jpg,image/webp" class="f-input" style="padding:6px 10px">
                </div>

                <label style="display:flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:#166534;cursor:pointer">
                    <input type="checkbox" name="aktif" id="staf-aktif" value="1" checked>
                    Tampilkan jabatan ini di portal publik
                </label>

                <div style="border-top:1px solid #e5e7eb;padding-top:14px;display:flex;flex-direction:column;gap:10px">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                        <div>
                            <div style="font-size:.75rem;font-weight:800;color:#166534;text-transform:uppercase;letter-spacing:.05em">
                                Hak Akses Halaman &amp; Aksi Staf
                            </div>
                            <p style="font-size:.72rem;color:#6b7280;margin-top:2px">
                                Pilih halaman yang boleh dibuka beserta aksi yang diizinkan untuk akun ini.
                            </p>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:6px">
                            <button type="button" class="btn btn-sm btn-outline" onclick="applyPermissionPreset('staf')">Preset Staf</button>
                            <button type="button" class="btn btn-sm btn-outline" onclick="applyPermissionPreset('sekretariat')">Preset Sekdes</button>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="applyPermissionPreset('all')">Centang Semua</button>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="applyPermissionPreset('none')">Kosongkan</button>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr;gap:8px;max-height:290px;overflow-y:auto;padding-right:2px">
                        @foreach($permissionCatalog as $moduleKey => $moduleMeta)
                            <div style="border:1px solid #d1fae5;background:#f8fafc;border-radius:10px;padding:10px 12px">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap">
                                    <div style="font-size:.8rem;font-weight:700;color:#14532d">
                                        {{ $moduleMeta['label'] }}
                                    </div>
                                    <span style="font-size:.69rem;color:#6b7280">{{ $moduleMeta['description'] }}</span>
                                </div>
                                <div style="display:flex;flex-wrap:wrap;gap:8px 14px;margin-top:8px">
                                    @foreach($moduleMeta['actions'] as $actionKey => $actionLabel)
                                        @php
                                            $permKey = $moduleKey . '.' . $actionKey;
                                            $isView = $actionKey === 'view';
                                        @endphp
                                        <label style="display:inline-flex;align-items:center;gap:6px;font-size:.77rem;font-weight:{{ $isView ? '700' : '500' }};color:{{ $isView ? '#166534' : '#374151' }};cursor:pointer;background:{{ $isView ? '#dcfce7' : '#fff' }};border:1px solid {{ $isView ? '#86efac' : '#e5e7eb' }};padding:4px 9px;border-radius:7px">
                                            <input
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $permKey }}"
                                                class="perm-checkbox"
                                                data-module="{{ $moduleKey }}"
                                                data-action="{{ $actionKey }}"
                                                onchange="handlePermCheckboxChange(this)"
                                            >
                                            <span>{{ $actionLabel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div style="border-top:1px solid #e5e7eb;padding-top:14px;display:flex;flex-direction:column;gap:12px">
                    <div style="font-size:.75rem;font-weight:800;color:#166534;text-transform:uppercase;letter-spacing:.05em">
                        Akun Login Staf Desa
                    </div>
                    <div>
                        <label class="f-label">Email <span style="color:#dc2626">*</span></label>
                        <input type="email" name="email" id="staf-email" class="f-input" required placeholder="staf@desa.com">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div>
                            <label class="f-label" id="staf-password-label">Password <span style="color:#dc2626">*</span></label>
                            <input type="password" name="password" id="staf-password" class="f-input" minlength="6" placeholder="Minimal 6 karakter">
                        </div>
                        <div>
                            <label class="f-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="staf-password-confirmation" class="f-input" minlength="6" placeholder="Ulangi password">
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:8px;padding-top:6px">
                    <button type="button" class="btn btn-secondary" onclick="closeStafModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Staf Desa</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const stafModal = document.getElementById('staf-modal');
        const stafForm = document.getElementById('staf-modal-form');
        const stafMethod = document.getElementById('staf-modal-method');
        const stafTitle = document.getElementById('staf-modal-title');
        const stafPassword = document.getElementById('staf-password');
        const stafPasswordConf = document.getElementById('staf-password-confirmation');
        const stafPasswordLabel = document.getElementById('staf-password-label');
        const storeStafUrl = @json(route('admin.users.staf.store'));
        const updateStafBaseUrl = @json(url('/admin/users/staf'));

        const permissionPresets = @json($permissionPresets);
        let isStafEditMode = false;

        function setPermissionSelection(keys) {
            const selected = new Set(Array.isArray(keys) ? keys : []);
            document.querySelectorAll('.perm-checkbox').forEach(cb => {
                cb.checked = selected.has(cb.value);
            });
        }

        function applyPermissionPreset(mode) {
            if (mode === 'all') {
                document.querySelectorAll('.perm-checkbox').forEach(cb => {
                    cb.checked = true;
                });
                return;
            }
            if (mode === 'none') {
                setPermissionSelection([]);
                return;
            }
            setPermissionSelection(permissionPresets[mode] || []);
        }

        function handlePermCheckboxChange(el) {
            const mod = el.dataset.module;
            const act = el.dataset.action;

            if (act === 'view' && !el.checked) {
                document.querySelectorAll('.perm-checkbox[data-module="' + mod + '"]').forEach(cb => {
                    if (cb !== el) cb.checked = false;
                });
            } else if (act !== 'view' && el.checked) {
                const viewCb = document.querySelector('.perm-checkbox[data-module="' + mod + '"][data-action="view"]');
                if (viewCb) viewCb.checked = true;
            }
        }

        function onKelompokChange(kelompok) {
            syncDefaultJabatan(kelompok);
            if (!isStafEditMode) {
                applyPermissionPreset(kelompok);
            }
        }

        function syncDefaultJabatan(kelompok) {
            const jabatanInput = document.getElementById('staf-jabatan');
            const current = jabatanInput.value.trim();
            if (current === '' || current === 'Staf Desa' || current === 'Sekretaris Desa') {
                jabatanInput.value = kelompok === 'sekretariat' ? 'Sekretaris Desa' : 'Staf Desa';
            }
        }

        function openAddStafModal() {
            isStafEditMode = false;
            stafTitle.textContent = 'Tambah Akun Staf Desa';
            stafForm.action = storeStafUrl;
            stafMethod.value = 'POST';
            document.getElementById('staf-kelompok').value = 'staf';
            document.getElementById('staf-urutan').value = 1;
            document.getElementById('staf-jabatan').value = 'Staf Desa';
            document.getElementById('staf-nama-pegawai').value = '';
            document.getElementById('staf-nipd').value = '';
            document.getElementById('staf-foto').value = '';
            document.getElementById('staf-hapus-foto').checked = false;
            document.getElementById('staf-aktif').checked = true;
            document.getElementById('staf-foto-preview-wrap').style.display = 'none';
            document.getElementById('staf-email').value = '';
            stafPassword.value = '';
            stafPasswordConf.value = '';
            stafPassword.required = true;
            stafPasswordConf.required = true;
            stafPasswordLabel.innerHTML = 'Password <span style="color:#dc2626">*</span>';
            applyPermissionPreset('staf');
            stafModal.style.display = 'flex';
        }

        function openEditStafModal(item) {
            isStafEditMode = true;
            stafTitle.textContent = 'Edit Akun Staf Desa';
            stafForm.action = updateStafBaseUrl + '/' + item.id;
            stafMethod.value = 'PATCH';
            document.getElementById('staf-kelompok').value = item.kelompok || 'staf';
            document.getElementById('staf-urutan').value = item.urutan ?? 1;
            document.getElementById('staf-jabatan').value = item.jabatan || '';
            document.getElementById('staf-nama-pegawai').value = item.nama_pegawai || '';
            document.getElementById('staf-nipd').value = item.nipd || '';
            document.getElementById('staf-foto').value = '';
            document.getElementById('staf-hapus-foto').checked = false;
            document.getElementById('staf-aktif').checked = Boolean(item.aktif);
            document.getElementById('staf-email').value = item.email || '';
            stafPassword.value = '';
            stafPasswordConf.value = '';
            stafPassword.required = false;
            stafPasswordConf.required = false;
            stafPasswordLabel.innerHTML = 'Password Baru <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(kosongkan jika tidak diubah)</span>';
            setPermissionSelection(item.permissions || []);

            const previewWrap = document.getElementById('staf-foto-preview-wrap');
            const previewImg = document.getElementById('staf-foto-preview');
            if (item.foto_url) {
                previewImg.src = item.foto_url;
                previewWrap.style.display = 'flex';
            } else {
                previewWrap.style.display = 'none';
            }

            stafModal.style.display = 'flex';
        }

        function closeStafModal() {
            stafModal.style.display = 'none';
        }

        stafModal.addEventListener('click', function (e) {
            if (e.target === stafModal) {
                closeStafModal();
            }
        });
    </script>
</x-app-layout>
