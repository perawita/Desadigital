{{-- Kelola Perangkat Desa (Admin Inline CRUD) --}}
<div id="kelola-perangkat" class="g-card">
    <div class="g-card-header" style="background:#008035;color:#fff;padding:16px 20px;border-radius:12px 12px 0 0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div>
            <h3 style="color:#fff;font-weight:800;font-size:1rem">Kelola Perangkat Desa (Struktur Organisasi)</h3>
            <p style="color:rgba(255,255,255,.85);font-size:.78rem">Tambah, ubah jabatan, foto profil, urutan bagan, dan status tampil di portal publik</p>
        </div>
        <div class="hdr-action-group" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
            <span class="hdr-status-pill" style="background:rgba(255,255,255,.15);padding:4px 10px;border-radius:999px;font-size:.72rem;font-weight:700"><span class="hdr-dot"></span>{{ $perangkatList->count() }} Terdaftar</span>
            <button type="button" onclick="openAddPerangkatModal()" class="btn btn-sm" style="background:#FEC700;color:#052E16;font-weight:800;padding:7px 14px;border-radius:8px;border:none;cursor:pointer">+ Tambah Perangkat</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary" style="background:#fff;color:#008035;font-weight:700;padding:7px 12px;border-radius:8px;text-decoration:none;font-size:.75rem">Kelola Pengguna →</a>
        </div>
    </div>
    <div style="padding:20px">
        @if($perangkatList->isNotEmpty())
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px">
                @foreach($perangkatList as $perangkat)
                    @php
                        $perangkatPayload = [
                            'id'           => $perangkat->id_perangkat,
                            'kelompok'     => $perangkat->kelompok,
                            'urutan'       => $perangkat->urutan,
                            'jabatan'      => $perangkat->jabatan,
                            'nama_pegawai' => $perangkat->nama_pegawai,
                            'nipd'         => $perangkat->nipd,
                            'foto_url'     => $perangkat->foto_url,
                            'aktif'        => (bool) $perangkat->aktif,
                        ];
                    @endphp
                    <div style="padding:14px;border-radius:10px;background:#F6FBF7;border:1px solid #e2e8f0;display:flex;align-items:center;gap:12px">
                        @if($perangkat->display_foto_url)
                            <img src="{{ $perangkat->display_foto_url }}" alt="{{ $perangkat->nama_pegawai ?: $perangkat->jabatan }}" style="width:46px;height:46px;border-radius:10px;object-fit:cover;object-position:top;border:1.5px solid #bbf7d0;flex-shrink:0">
                        @else
                            <div style="width:46px;height:46px;border-radius:10px;background:#ecfdf5;border:1.5px solid #bbf7d0;display:flex;align-items:center;justify-content:center;color:#0C4D41;flex-shrink:0">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </div>
                        @endif
                        <div style="min-width:0;flex:1">
                            <p style="font-size:.82rem;font-weight:700;color:#07352D;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $perangkat->nama_pegawai ?: $perangkat->jabatan }}</p>
                            <p style="font-size:.72rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $perangkat->jabatan }}</p>
                            <div style="margin-top:4px;display:flex;align-items:center;gap:6px">
                                @if($perangkat->aktif)
                                    <span class="badge-green">Tampil</span>
                                @else
                                    <span class="badge-gray">Nonaktif</span>
                                @endif
                                <span class="badge-gray">{{ $perangkat->foto_url ? 'Foto Asli' : 'Default' }}</span>
                            </div>
                        </div>
                        <button type="button"
                                onclick='openEditPerangkatModal(@json($perangkatPayload))'
                                class="btn btn-sm btn-secondary"
                                style="flex-shrink:0">
                            Edit
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <p style="font-size:.84rem;color:#64748b;text-align:center;padding:20px 0">Belum ada data perangkat desa. Tambahkan perangkat melalui tombol <strong>+ Tambah Perangkat</strong> atau menu <strong>Kelola Pengguna</strong>.</p>
        @endif
    </div>
</div>

{{-- Side Drawer Tambah / Edit Perangkat Desa --}}
<div id="perangkat-modal" data-drawer-display="flex" class="side-drawer-backdrop" style="display:none;position:fixed;inset:0;z-index:160;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0">
    <div class="g-card side-drawer-panel" style="width:100%;max-width:540px;height:100vh;max-height:100vh;border-radius:0;overflow-y:auto;display:flex;flex-direction:column;background:#fff">
        <div class="g-card-header" style="background:#008035;color:#fff;padding:16px 20px;display:flex;align-items:center;justify-content:space-between">
            <div>
                <h3 id="perangkat-modal-title" style="color:#fff;font-weight:800;font-size:1rem">Tambah Perangkat Desa</h3>
                <p style="color:rgba(255,255,255,.85);font-size:.76rem">Isi data jabatan dan identitas pegawai untuk ditampilkan di bagan struktur</p>
            </div>
            <button type="button" onclick="closePerangkatModal()" style="color:#fff;font-size:1.35rem;font-weight:700;background:transparent;border:none;cursor:pointer;line-height:1">&times;</button>
        </div>
        <form id="perangkat-modal-form" method="POST" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px">
            @csrf
            <input type="hidden" name="_method" id="perangkat-modal-method" value="POST">
            @if(!empty($wysiwygRedirect))
                <input type="hidden" name="_redirect_to" value="{{ $wysiwygRedirect }}">
            @endif

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div>
                    <label class="f-label">Kelompok Jabatan <span style="color:#dc2626">*</span></label>
                    <select name="kelompok" id="perangkat-kelompok" class="f-input" style="height:44px;border-radius:8px" required>
                        <option value="pimpinan">Pimpinan (Kepala Desa)</option>
                        <option value="sekretariat">Sekretariat Desa (Sekdes)</option>
                        <option value="staf">Staf Desa</option>
                    </select>
                </div>
                <div>
                    <label class="f-label">Urutan Tampil</label>
                    <input type="number" name="urutan" id="perangkat-urutan" class="f-input" style="height:44px;border-radius:8px" min="0" max="999" value="1">
                </div>
            </div>

            <div>
                <label class="f-label">Nama Jabatan <span style="color:#dc2626">*</span></label>
                <input type="text" name="jabatan" id="perangkat-jabatan" class="f-input" style="height:44px;border-radius:8px" required placeholder="Contoh: Staf Desa">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div>
                    <label class="f-label">Nama Pegawai</label>
                    <input type="text" name="nama_pegawai" id="perangkat-nama" class="f-input" style="height:44px;border-radius:8px" placeholder="Kosongkan jika belum diisi">
                </div>
                <div>
                    <label class="f-label">NIPD (Opsional)</label>
                    <input type="text" name="nipd" id="perangkat-nipd" class="f-input" style="height:44px;border-radius:8px" placeholder="Nomor Induk Pegawai Desa">
                </div>
            </div>

            <div>
                <label class="f-label">Foto Profil <span style="color:#64748b;text-transform:none;font-size:.68rem">(PNG/JPG/WEBP, maks 2MB)</span></label>
                <div id="perangkat-foto-preview-wrap" style="display:none;margin-bottom:8px;align-items:center;gap:10px;background:#F6FBF7;border:1px solid #bbf7d0;border-radius:8px;padding:8px 10px">
                    <img id="perangkat-foto-preview" src="" alt="Preview Foto" style="width:48px;height:48px;border-radius:999px;object-fit:cover;border:1px solid #86efac">
                    <label style="display:flex;align-items:center;gap:6px;font-size:.75rem;font-weight:600;color:#b91c1c;cursor:pointer">
                        <input type="checkbox" name="hapus_foto" id="perangkat-hapus-foto" value="1">
                        Hapus foto profil saat ini
                    </label>
                </div>
                <input type="file" name="foto" id="perangkat-foto" accept="image/png,image/jpeg,image/jpg,image/webp" class="f-input" style="padding:8px 10px;border-radius:8px">
            </div>

            <label style="display:flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:#07352D;cursor:pointer">
                <input type="checkbox" name="aktif" id="perangkat-aktif" value="1" style="accent-color:#07352D;width:16px;height:16px" checked>
                Tampilkan jabatan ini di portal publik
            </label>

            <div style="display:flex;justify-content:flex-end;gap:8px;padding-top:6px">
                <button type="button" class="btn btn-secondary" onclick="closePerangkatModal()" style="padding:8px 14px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:700;cursor:pointer">Batal</button>
                <button type="submit" class="btn btn-primary" style="background:#008035;border:1px solid #008035;color:#FEC700;font-weight:800;padding:8px 16px;border-radius:8px;cursor:pointer">Simpan Perangkat</button>
            </div>
        </form>
    </div>
</div>

<script>
    if (typeof window.openSideDrawer !== 'function') {
        window.openSideDrawer = function (el) {
            if (!el) return;
            el.style.display = el.getAttribute('data-drawer-display') || 'flex';
        };
    }
    if (typeof window.closeSideDrawer !== 'function') {
        window.closeSideDrawer = function (el) {
            if (!el) return;
            el.style.display = 'none';
        };
    }
    const perangkatModal = document.getElementById('perangkat-modal');
    const perangkatForm = document.getElementById('perangkat-modal-form');
    const perangkatMethod = document.getElementById('perangkat-modal-method');
    const perangkatTitle = document.getElementById('perangkat-modal-title');
    const storeUrl = @json(route('admin.portal_setting.perangkat.store'));
    const updateBaseUrl = @json(url('/admin/portal_setting/perangkat'));

    function openAddPerangkatModal() {
        perangkatTitle.textContent = 'Tambah Perangkat Desa';
        perangkatForm.action = storeUrl;
        perangkatMethod.value = 'POST';
        document.getElementById('perangkat-kelompok').value = 'staf';
        document.getElementById('perangkat-urutan').value = 1;
        document.getElementById('perangkat-jabatan').value = '';
        document.getElementById('perangkat-nama').value = '';
        document.getElementById('perangkat-nipd').value = '';
        document.getElementById('perangkat-foto').value = '';
        document.getElementById('perangkat-hapus-foto').checked = false;
        document.getElementById('perangkat-aktif').checked = true;
        document.getElementById('perangkat-foto-preview-wrap').style.display = 'none';
        window.openSideDrawer(perangkatModal);
    }

    function openEditPerangkatModal(item) {
        perangkatTitle.textContent = 'Edit Perangkat Desa';
        perangkatForm.action = updateBaseUrl + '/' + item.id;
        perangkatMethod.value = 'PATCH';
        document.getElementById('perangkat-kelompok').value = item.kelompok || 'staf';
        document.getElementById('perangkat-urutan').value = item.urutan ?? 1;
        document.getElementById('perangkat-jabatan').value = item.jabatan || '';
        document.getElementById('perangkat-nama').value = item.nama_pegawai || '';
        document.getElementById('perangkat-nipd').value = item.nipd || '';
        document.getElementById('perangkat-foto').value = '';
        document.getElementById('perangkat-hapus-foto').checked = false;
        document.getElementById('perangkat-aktif').checked = Boolean(item.aktif);

        const previewWrap = document.getElementById('perangkat-foto-preview-wrap');
        const previewImg = document.getElementById('perangkat-foto-preview');
        if (item.foto_url) {
            previewImg.src = item.foto_url;
            previewWrap.style.display = 'flex';
        } else {
            previewWrap.style.display = 'none';
        }

        window.openSideDrawer(perangkatModal);
    }

    function closePerangkatModal() {
        window.closeSideDrawer(perangkatModal);
    }

    perangkatModal?.addEventListener('click', function (e) {
        if (e.target === perangkatModal) {
            closePerangkatModal();
        }
    });

    document.getElementById('perangkat-foto')?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        const previewWrap = document.getElementById('perangkat-foto-preview-wrap');
        const previewImg = document.getElementById('perangkat-foto-preview');
        if (previewImg && previewWrap) {
            previewImg.src = URL.createObjectURL(file);
            previewWrap.style.display = 'flex';
            document.getElementById('perangkat-hapus-foto').checked = false;
        }
    });
</script>
