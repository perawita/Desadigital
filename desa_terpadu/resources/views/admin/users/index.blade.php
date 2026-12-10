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

    {{-- Ringkasan Statistik & Tab Filter Bagian --}}
    <div class="bento-grid" style="margin-bottom:18px">
        <div class="bento-span-3 bento-card p-5" style="cursor:pointer;flex-direction:row;align-items:center;justify-content:space-between;gap:14px" onclick="switchUserSection('kades')">
            <div>
                <div class="stat-title">Kepala Desa</div>
                <div class="stat-value">{{ $userStats['total_kades'] ?? ($kadesUsers ?? collect())->count() }}</div>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
            </div>
        </div>
        <div class="bento-span-3 bento-card p-5" style="cursor:pointer;flex-direction:row;align-items:center;justify-content:space-between;gap:14px" onclick="switchUserSection('staf')">
            <div>
                <div class="stat-title">Staf Desa</div>
                <div class="stat-value">{{ $userStats['total_staf'] ?? ($stafUsers ?? collect())->count() }}</div>
            </div>
            <div class="stat-icon stat-icon-emerald">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <div class="bento-span-3 bento-card p-5" style="cursor:pointer;flex-direction:row;align-items:center;justify-content:space-between;gap:14px" onclick="switchUserSection('warga')">
            <div>
                <div class="stat-title">Akun Masyarakat</div>
                <div class="stat-value">{{ $userStats['total_warga'] ?? $users->total() }}</div>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
        <div class="bento-span-3 bento-card p-5" style="cursor:pointer;flex-direction:row;align-items:center;justify-content:space-between;gap:14px" onclick="switchUserSection('warga')">
            <div>
                <div class="stat-title">Belum Tertaut NIK</div>
                <div class="stat-value" style="color:{{ ($userStats['warga_belum_tertaut'] ?? 0) > 0 ? '#dc2626' : '#166534' }}">{{ $userStats['warga_belum_tertaut'] ?? 0 }}</div>
            </div>
            <div class="stat-icon stat-icon-purple">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            </div>
        </div>
    </div>

    {{-- Tab Navigasi Cepat --}}
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:18px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:8px 12px">
        <div style="display:flex;flex-wrap:wrap;gap:6px" id="user-section-tabs">
            <button type="button" class="btn btn-sm btn-primary user-tab-btn" data-section="all" onclick="switchUserSection('all')">Semua Bagian</button>
            <button type="button" class="btn btn-sm btn-secondary user-tab-btn" data-section="warga" onclick="switchUserSection('warga')">Masyarakat ({{ $userStats['total_warga'] ?? $users->total() }})</button>
            <button type="button" class="btn btn-sm btn-secondary user-tab-btn" data-section="staf" onclick="switchUserSection('staf')">Staf Desa ({{ $userStats['total_staf'] ?? ($stafUsers ?? collect())->count() }})</button>
            <button type="button" class="btn btn-sm btn-secondary user-tab-btn" data-section="kades" onclick="switchUserSection('kades')">Kepala Desa ({{ $userStats['total_kades'] ?? ($kadesUsers ?? collect())->count() }})</button>
        </div>
        <span style="font-size:.73rem;color:#64748b">Gunakan tab atau pencarian untuk navigasi cepat saat jumlah pengguna banyak</span>
    </div>

    <div id="user-sections-wrap" style="display:flex;flex-direction:column;gap:22px">
    {{-- Card Akun Kepala Desa (Pimpinan) --}}
    @if(($kadesUsers ?? collect())->isNotEmpty())
        <div class="g-card user-section-card" data-section="kades" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
            <div class="g-card-header">
                <div>
                    <h3>Akun Kepala Desa (Pimpinan)</h3>
                    <p>Akun pimpinan yang menyetujui dan menandatangani surat secara resmi ber-QR</p>
                </div>
                <a href="{{ route('admin.portal_setting.edit') }}#kelola-perangkat" class="btn btn-sm btn-yellow">
                    Atur Profil Perangkat →
                </a>
            </div>
            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th style="width:58px">Foto</th>
                            <th>Jabatan</th>
                            <th>Nama Pejabat</th>
                            <th>Email Login</th>
                            <th>Akses Panel</th>
                            <th style="text-align:right">Status Portal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kadesUsers as $kd)
                            @php $kp = $kd->perangkat; @endphp
                            <tr>
                                <td>
                                    @if($kp?->foto_url)
                                        <img src="{{ $kp->foto_url }}" alt="{{ $kp->nama_pegawai ?: $kd->name }}" style="width:38px;height:38px;border-radius:999px;object-fit:cover;border:2px solid #fde68a">
                                    @else
                                        <div style="width:38px;height:38px;border-radius:999px;background:#fef9c3;border:1.5px solid #fde68a;display:flex;align-items:center;justify-content:center;color:#92400e;font-weight:800;font-size:.82rem">
                                            {{ strtoupper(substr($kp?->nama_pegawai ?: $kd->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td><span class="badge-yellow">{{ $kp?->jabatan ?? 'Kepala Desa' }}</span></td>
                                <td>
                                    <div style="font-weight:700;color:#111827">{{ $kp?->nama_pegawai ?: $kd->name }}</div>
                                    @if($kp?->nipd)
                                        <div style="font-size:.72rem;color:#6b7280">NIPD. {{ $kp->nipd }}</div>
                                    @endif
                                </td>
                                <td style="color:#475569;font-size:.83rem">{{ $kd->email }}</td>
                                <td><span class="badge-green">Panel Kepala Desa (Persetujuan &amp; TTD Surat)</span></td>
                                <td style="text-align:right">
                                    @if(!$kp || $kp->aktif)
                                        <span class="badge-green">Tampil</span>
                                    @else
                                        <span class="badge-gray">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Card Daftar Akun Staf Desa --}}
    <div class="g-card user-section-card" data-section="staf" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Daftar Akun Staf Desa ({{ ($stafUsers ?? collect())->count() }})</h3>
                <p>Kelola akun petugas staf desa beserta data jabatan, NIPD, hak akses, dan foto profil</p>
            </div>
            <button type="button" class="btn btn-sm btn-yellow" onclick="openAddStafModal()">
                + Tambah Staf Desa
            </button>
        </div>
        <div style="padding:12px 18px;background:#f8fafc;border-bottom:1px solid #e5e7eb">
            <form action="{{ route('admin.users.index') }}" method="GET" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px">
                <input type="hidden" name="q_warga" value="{{ $searchWarga ?? '' }}">
                <input type="hidden" name="status_nik" value="{{ $statusNik ?? 'semua' }}">
                <input type="hidden" name="urutan_warga" value="{{ $urutanWarga ?? 'default' }}">
                <input type="hidden" name="per_page" value="{{ $perPage ?? 15 }}">
                <div class="search-bar-box">
                    <span class="search-bar-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                    </span>
                    <input type="text" name="q_staf" value="{{ $searchStaf ?? '' }}" placeholder="Cari nama staf, jabatan, NIPD, atau email..." class="search-bar-input">
                    @if(!empty($searchStaf))
                        <a href="{{ route('admin.users.index', ['q_warga' => $searchWarga ?? '', 'status_nik' => $statusNik ?? 'semua', 'urutan_warga' => $urutanWarga ?? 'default', 'per_page' => $perPage ?? 15]) }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                    @endif
                    <button type="submit" class="search-bar-btn">Cari Staf</button>
                </div>
            </form>
        </div>
        <div id="staf-table-wrap" class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th style="width:44px">No</th>
                        <th>Pegawai</th>
                        <th>Kelompok &amp; Jabatan</th>
                        <th>Hak Akses</th>
                        <th>Portal</th>
                        <th style="text-align:right;width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stafUsers as $i => $staf)
                        @php
                            $p = $staf->perangkat;
                            $jabatanText = $p?->jabatan ?: 'Staf Desa';
                            $rawNama = trim((string) ($p?->nama_pegawai ?: $staf->name));
                            $isPlaceholderNama = $rawNama === '' || strcasecmp($rawNama, $jabatanText) === 0;
                            $resolvedPerms = $staf->resolvedPermissions();
                            $pageCount = collect($permissionCatalog)->keys()->filter(fn ($mod) => in_array($mod . '.view', $resolvedPerms, true))->count();
                            $actionCount = count($resolvedPerms);
                            $isCustomPerms = $staf->permissions !== null;
                        @endphp
                        <tr>
                            <td style="color:#9ca3af;font-weight:600">{{ $i + 1 }}</td>
                            <td>
                                <div class="flex items-center gap-3 min-w-[200px]">
                                    @if($p?->foto_url)
                                        <img src="{{ $p->foto_url }}" alt="{{ $rawNama }}" style="width:40px;height:40px;border-radius:999px;object-fit:cover;border:2px solid #bbf7d0;flex-shrink:0">
                                    @else
                                        <div style="width:40px;height:40px;border-radius:999px;background:#f0fdf4;border:1.5px solid #bbf7d0;display:flex;align-items:center;justify-content:center;color:#15803d;flex-shrink:0">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        @if($isPlaceholderNama)
                                            <div style="font-weight:600;color:#64748b;font-style:italic">Nama pegawai belum diisi</div>
                                        @else
                                            <div style="font-weight:700;color:#0f172a">{{ $rawNama }}</div>
                                        @endif
                                        <div style="font-size:.76rem;color:#64748b">{{ $staf->email }}</div>
                                        @if($p?->nipd)
                                            <div style="font-size:.7rem;color:#94a3b8">NIPD. {{ $p->nipd }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-green" style="margin-bottom:4px">
                                    {{ $p ? $p->kelompok_label : 'Staf Desa' }}
                                </span>
                                <div style="font-weight:700;color:#111827">{{ $jabatanText }}</div>
                            </td>
                            <td>
                                <div class="flex flex-col items-start gap-1">
                                    @if($pageCount === 0)
                                        <span class="badge-gray" style="background:#fef2f2;color:#b91c1c;border-color:#fecaca">Tidak ada akses</span>
                                    @elseif($isCustomPerms)
                                        <span class="badge-gray" style="background:#f5f3ff;color:#6d28d9;border-color:#ddd6fe">Kustom</span>
                                    @else
                                        <span class="badge-gray" style="background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe">Bawaan</span>
                                    @endif
                                    <span style="font-size:.74rem;color:#475569;font-weight:600">{{ $pageCount }}/{{ count($permissionCatalog) }} halaman &bull; {{ $actionCount }} izin</span>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-col items-start gap-1">
                                    @if(!$p || $p->aktif)
                                        <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Tampil</span>
                                    @else
                                        <span class="badge-gray"><span class="badge-dot" style="background:#9ca3af"></span>Nonaktif</span>
                                    @endif
                                    <span style="font-size:.7rem;color:#94a3b8">Urutan #{{ $p?->urutan ?? 1 }}</span>
                                </div>
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                @php
                                    $stafPayload = [
                                        'id'           => $staf->id_user,
                                        'kelompok'     => $p?->kelompok ?: 'staf',
                                        'urutan'       => $p?->urutan ?? 1,
                                        'jabatan'      => $jabatanText,
                                        'wilayah'      => $p?->wilayah,
                                        'nama_pegawai' => $rawNama,
                                        'nipd'         => $p?->nipd,
                                        'aktif'        => $p ? $p->aktif : true,
                                        'foto_url'     => $p?->foto_url,
                                        'email'        => $staf->email,
                                        'permissions'  => $resolvedPerms,
                                    ];
                                @endphp
                                <div class="tbl-actions">
                                    <button type="button" class="tbl-act-btn tbl-act-edit" onclick="openEditStafModal({{ \Illuminate\Support\Js::from($stafPayload) }})">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.users.destroy', $staf->id_user) }}" method="POST" style="display:inline-flex" onsubmit="return confirm('Hapus akun Staf Desa {{ addslashes($staf->name) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tbl-act-btn tbl-act-delete">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px 0;color:#9ca3af">
                                <p style="font-weight:600;color:#6b7280">Belum ada akun Staf Desa</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Card Daftar Akun Masyarakat --}}
    <div class="g-card user-section-card" data-section="warga" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Daftar Akun Masyarakat ({{ $users->total() }})</h3>
                <p>Cari akun warga, filter status NIK, atau tautkan NIK melalui side drawer</p>
            </div>
        </div>
        <div style="padding:14px 18px;background:#f8fafc;border-bottom:1px solid #e5e7eb">
            <form action="{{ route('admin.users.index') }}" method="GET" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px">
                <input type="hidden" name="q_staf" value="{{ $searchStaf ?? '' }}">
                <div class="search-bar-box">
                    <span class="search-bar-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                    </span>
                    <input type="text" name="q_warga" value="{{ $searchWarga ?? '' }}" placeholder="Cari nama warga atau NIK 16 digit..." class="search-bar-input">
                    @if(!empty($searchWarga))
                        <a href="{{ route('admin.users.index', ['q_staf' => $searchStaf ?? '', 'status_nik' => $statusNik ?? 'semua', 'urutan_warga' => $urutanWarga ?? 'default', 'per_page' => $perPage ?? 15]) }}" class="search-bar-clear" title="Reset pencarian">&times;</a>
                    @endif
                    <button type="submit" class="search-bar-btn">Cari</button>
                </div>
                <select name="status_nik" class="f-input" style="padding:6px 10px;font-size:.78rem;width:auto;background:#fff" onchange="this.form.submit()">
                    <option value="semua" {{ ($statusNik ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Status NIK</option>
                    <option value="belum_tertaut" {{ ($statusNik ?? '') === 'belum_tertaut' ? 'selected' : '' }}>Belum Tertaut NIK</option>
                    <option value="tertaut" {{ ($statusNik ?? '') === 'tertaut' ? 'selected' : '' }}>Sudah Tertaut NIK</option>
                </select>
                <select name="urutan_warga" id="urutan_warga" class="f-input" style="padding:6px 10px;font-size:.78rem;width:auto;min-width:190px;background:#fff" onchange="this.form.submit()">
                    <option value="default" {{ ($urutanWarga ?? 'default') === 'default' ? 'selected' : '' }}>Belum Tertaut &amp; Nama (A-Z)</option>
                    <option value="nama_asc" {{ ($urutanWarga ?? '') === 'nama_asc' ? 'selected' : '' }}>Nama Akun (A-Z)</option>
                    <option value="terlama" {{ ($urutanWarga ?? '') === 'terlama' ? 'selected' : '' }}>Terlama (No. Akun Awal)</option>
                    <option value="terbaru" {{ ($urutanWarga ?? '') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                </select>
                <select name="per_page" class="f-input" style="padding:6px 10px;font-size:.78rem;width:auto;background:#fff" onchange="this.form.submit()">
                    @foreach([10, 15, 25, 50, 100] as $pp)
                        <option value="{{ $pp }}" {{ ($perPage ?? 15) === $pp ? 'selected' : '' }}>{{ $pp }} / hal</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                @if(!empty($searchWarga) || ($statusNik ?? 'semua') !== 'semua' || ($urutanWarga ?? 'default') !== 'default')
                    <a href="{{ route('admin.users.index', ['q_staf' => $searchStaf ?? '']) }}" class="btn btn-sm btn-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div style="overflow-x:auto">
            <table class="g-table">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Nama Warga / Akun</th>
                        <th>Status NIK</th>
                        <th style="width:180px">Tautan NIK</th>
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
                                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                                        <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Tertaut</span>
                                        <span style="font-size:.78rem;color:#374151;font-weight:600">{{ $user->penduduk->nama }}</span>
                                        <span style="font-size:.72rem;color:#6b7280;font-family:monospace">({{ $user->penduduk->no_nik }})</span>
                                    </div>
                                @else
                                    <span class="badge-red"><span class="badge-dot" style="background:#dc2626"></span>Belum Tertaut</span>
                                @endif
                            </td>
                            <td>
                                @if(!$user->penduduk)
                                    <button type="button"
                                            class="btn btn-sm btn-primary"
                                            onclick="openLinkNikDrawer({{ $user->id_user }}, {{ \Illuminate\Support\Js::from($user->name) }})">
                                        Tautkan NIK
                                    </button>
                                @else
                                    <span style="font-size:.76rem;color:#15803d;font-weight:600">Sudah ditautkan</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                <div class="tbl-actions">
                                    <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" style="display:inline-flex" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tbl-act-btn tbl-act-delete">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:50px 0;color:#9ca3af">
                                <p style="font-weight:600;color:#6b7280">Tidak ada akun masyarakat yang cocok dengan filter</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div style="padding:14px 18px;border-top:1px solid #f3f4f6">
                {{ $users->links() }}
            </div>
        @elseif($users->total() > 0)
            <div style="padding:12px 18px;border-top:1px solid #f3f4f6;font-size:.78rem;color:#64748b">
                Menampilkan <strong>{{ $users->firstItem() }}–{{ $users->lastItem() }}</strong> dari <strong>{{ $users->total() }}</strong> data
            </div>
        @endif
    </div>
    </div>

    {{-- Side Drawer Tautkan NIK Masyarakat --}}
    <div id="link-nik-drawer" data-drawer-display="flex" class="side-drawer-backdrop" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0" onclick="if(event.target===this)window.closeSideDrawer(this)">
        <div class="g-card side-drawer-panel" style="width:100%;max-width:440px;height:100vh;max-height:100vh;border-radius:0;overflow-y:auto;display:flex;flex-direction:column">
            <div class="g-card-header">
                <div>
                    <h3>Tautkan NIK Warga</h3>
                    <p id="link-nik-subtitle">Hubungkan akun masyarakat dengan data penduduk</p>
                </div>
                <button type="button" onclick="window.closeSideDrawer('link-nik-drawer')" style="color:#fff;font-size:1.25rem;font-weight:700;background:transparent;border:none;cursor:pointer;line-height:1">&times;</button>
            </div>
            <form id="link-nik-form" method="POST" style="padding:20px;display:flex;flex-direction:column;gap:14px">
                @csrf @method('PATCH')
                <div>
                    <label class="f-label">NIK (16 Digit) <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nik" id="link-nik-input" class="f-input" placeholder="Contoh: 520101..." maxlength="16" style="font-family:monospace" required>
                </div>
                <div>
                    <label class="f-label">Nama Lengkap Warga <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nama" id="link-nama-input" class="f-input" placeholder="Sesuai data penduduk" required>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;padding-top:8px">
                    <button type="button" class="btn btn-secondary" onclick="window.closeSideDrawer('link-nik-drawer')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Tautan NIK</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Side Drawer Tambah / Edit Staf Desa (Mengikuti Field Edit Perangkat Desa + Hak Akses & Akun Login) --}}
    <div id="staf-modal" data-drawer-display="flex" class="side-drawer-backdrop" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0">
        <div class="g-card side-drawer-panel" style="width:100%;max-width:720px;height:100vh;max-height:100vh;border-radius:0;overflow-y:auto;display:flex;flex-direction:column">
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
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 14px">
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                                <span style="font-size:.76rem;font-weight:800;color:#14532d;text-transform:uppercase;letter-spacing:.05em">
                                    Hak Akses Halaman &amp; Aksi Staf
                                </span>
                                <span id="perm-selected-count" style="font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:999px;background:#166534;color:#fff">0 dipilih</span>
                            </div>
                            <p style="font-size:.73rem;color:#475569;margin-top:3px">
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

                    <style>
                        .perm-module-list { display: grid; grid-template-columns: 1fr; gap: 10px; }
                        .perm-module-card { border: 1px solid #e2e8f0; background: #fff; border-radius: 12px; padding: 12px 14px; transition: border-color .15s, box-shadow .15s; }
                        .perm-module-card:hover { border-color: #cbd5e1; box-shadow: 0 2px 6px rgba(15, 23, 42, .04); }
                        .perm-module-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9; }
                        .perm-module-title { font-size: .82rem; font-weight: 700; color: #0f4c2a; line-height: 1.3; }
                        .perm-module-desc { font-size: .71rem; color: #64748b; margin-top: 2px; line-height: 1.35; }
                        .perm-module-toggle { font-size: .68rem; font-weight: 700; color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 3px 8px; cursor: pointer; white-space: nowrap; }
                        .perm-module-toggle:hover { background: #dcfce7; }
                        .perm-actions-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 7px; }
                        .perm-pill { display: flex; align-items: center; gap: 8px; font-size: .75rem; font-weight: 500; color: #334155; cursor: pointer; background: #f8fafc; border: 1px solid #e2e8f0; padding: 7px 10px; border-radius: 8px; transition: all .15s; user-select: none; }
                        .perm-pill:hover { border-color: #94a3b8; background: #f1f5f9; }
                        .perm-pill.is-view { font-weight: 700; }
                        .perm-pill:has(input:checked) { background: #dcfce7; border-color: #4ade80; color: #14532d; font-weight: 600; }
                        .perm-pill input[type="checkbox"] { width: 15px; height: 15px; accent-color: #166534; flex-shrink: 0; cursor: pointer; }
                    </style>

                    <div class="perm-module-list">
                        @foreach($permissionCatalog as $moduleKey => $moduleMeta)
                            <div class="perm-module-card">
                                <div class="perm-module-head">
                                    <div>
                                        <div class="perm-module-title">{{ $moduleMeta['label'] }}</div>
                                        <div class="perm-module-desc">{{ $moduleMeta['description'] }}</div>
                                    </div>
                                    <button type="button" class="perm-module-toggle" onclick="toggleModulePermissions('{{ $moduleKey }}')">
                                        Pilih Semua
                                    </button>
                                </div>
                                <div class="perm-actions-grid">
                                    @foreach($moduleMeta['actions'] as $actionKey => $actionLabel)
                                        @php
                                            $permKey = $moduleKey . '.' . $actionKey;
                                            $isView = $actionKey === 'view';
                                        @endphp
                                        <label class="perm-pill {{ $isView ? 'is-view' : '' }}">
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

        function updatePermCounter() {
            const total = document.querySelectorAll('.perm-checkbox:checked').length;
            const badge = document.getElementById('perm-selected-count');
            if (badge) badge.textContent = total + ' dipilih';
        }

        function toggleModulePermissions(moduleKey) {
            const boxes = Array.from(document.querySelectorAll('.perm-checkbox[data-module="' + moduleKey + '"]'));
            const allChecked = boxes.length > 0 && boxes.every(cb => cb.checked);
            boxes.forEach(cb => { cb.checked = !allChecked; });
            updatePermCounter();
        }

        function setPermissionSelection(keys) {
            const selected = new Set(Array.isArray(keys) ? keys : []);
            document.querySelectorAll('.perm-checkbox').forEach(cb => {
                cb.checked = selected.has(cb.value);
            });
            updatePermCounter();
        }

        function applyPermissionPreset(mode) {
            if (mode === 'all') {
                document.querySelectorAll('.perm-checkbox').forEach(cb => {
                    cb.checked = true;
                });
                updatePermCounter();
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
            updatePermCounter();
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
            window.openSideDrawer(stafModal);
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

            window.openSideDrawer(stafModal);
        }

        function closeStafModal() {
            window.closeSideDrawer(stafModal);
        }

        stafModal.addEventListener('click', function (e) {
            if (e.target === stafModal) {
                closeStafModal();
            }
        });

        const linkNikBaseUrl = @js(url('/admin/users'));
        function openLinkNikDrawer(userId, userName) {
            document.getElementById('link-nik-form').action = linkNikBaseUrl + '/' + userId + '/link';
            document.getElementById('link-nik-subtitle').textContent = 'Akun: ' + userName;
            document.getElementById('link-nik-input').value = '';
            document.getElementById('link-nama-input').value = userName || '';
            window.openSideDrawer('link-nik-drawer');
        }

        function switchUserSection(section) {
            document.querySelectorAll('.user-section-card').forEach(card => {
                card.style.display = (section === 'all' || card.dataset.section === section) ? '' : 'none';
            });
            const stafWrap = document.getElementById('staf-table-wrap');
            if (stafWrap) {
                stafWrap.style.maxHeight = section === 'all' ? '380px' : 'none';
            }
            document.querySelectorAll('.user-tab-btn').forEach(btn => {
                const active = btn.dataset.section === section;
                btn.classList.toggle('btn-primary', active);
                btn.classList.toggle('btn-secondary', !active);
            });
        }
    </script>
</x-app-layout>
