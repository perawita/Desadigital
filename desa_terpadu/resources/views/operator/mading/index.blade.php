<x-app-layout>
    <x-slot name="header">Kelola Mading Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <a href="{{ route('operator.desa.edit') }}" class="tb-crumb-link">Info &amp; Mading Desa</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Mading Desa</span>
    </x-slot>
    <x-slot name="backUrl">{{ route('operator.desa.edit') }}</x-slot>
    <x-slot name="topbarActions">
        <button type="button" onclick="openMadingDrawer()" class="btn btn-yellow btn-sm">+ Tambah Mading</button>
    </x-slot>

    <div class="space-y-5 w-full">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        @php
            $totalMading = $madings->total();
            $publishedCount = $madings->getCollection()->where('is_published', true)->count();
            $hiddenCount = $madings->getCollection()->where('is_published', false)->count();
        @endphp

        {{-- Bento Ringkasan --}}
        <div class="bento-grid">
            <div class="bento-card bento-span-4 p-5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Mading</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalMading }}</p>
                <p class="text-xs text-slate-500 mt-1">Artikel &amp; pengumuman tersimpan</p>
            </div>
            <div class="bento-card bento-span-4 p-5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-green-700">Dipublikasikan (Halaman Ini)</p>
                <p class="text-2xl font-extrabold text-green-800 mt-1">{{ $publishedCount }}</p>
                <p class="text-xs text-slate-500 mt-1">Tampil di portal publik desa</p>
            </div>
            <div class="bento-card bento-span-4 p-5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Disembunyikan (Halaman Ini)</p>
                <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $hiddenCount }}</p>
                <p class="text-xs text-slate-500 mt-1">Draft atau arsip internal</p>
            </div>
        </div>

        <div class="g-card">
            <div class="g-card-header">
                <div>
                    <h3>Daftar Mading Desa</h3>
                    <p>Publikasikan pengumuman, berita kegiatan, atau informasi penting desa.</p>
                </div>
                <div class="hdr-action-group">
                    <a href="{{ route('operator.desa.edit') }}" class="btn btn-secondary btn-sm">Profil Desa</a>
                    <button type="button" onclick="openMadingDrawer()" class="hdr-edit-btn">+ Tambah Mading</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="g-table">
                    <thead>
                        <tr>
                            <th>Judul Mading</th>
                            <th>Kategori</th>
                            <th>Tanggal Terbit</th>
                            <th>Status</th>
                            <th style="text-align:right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($madings as $mading)
                            <tr>
                                <td>
                                    <div class="font-bold text-slate-900">{{ $mading->judul }}</div>
                                    @if($mading->ringkasan)
                                        <div class="text-xs text-slate-500 mt-0.5">{{ Str::limit($mading->ringkasan, 85) }}</div>
                                    @endif
                                </td>
                                <td><span class="badge-gray">{{ $mading->kategori }}</span></td>
                                <td class="whitespace-nowrap">{{ $mading->tanggal_terbit?->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    @if($mading->is_published)
                                        <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Dipublikasikan</span>
                                    @else
                                        <span class="badge-gray"><span class="badge-dot" style="background:#9ca3af"></span>Disembunyikan</span>
                                    @endif
                                </td>
                                <td style="text-align:right">
                                    <div class="tbl-actions">
                                        <button type="button"
                                                onclick="openMadingDrawer(this)"
                                                data-action="{{ route('operator.mading.update', $mading->id_mading) }}"
                                                data-judul="{{ $mading->judul }}"
                                                data-kategori="{{ $mading->kategori }}"
                                                data-tanggal="{{ $mading->tanggal_terbit?->format('Y-m-d') ?? '' }}"
                                                data-ringkasan="{{ $mading->ringkasan }}"
                                                data-konten="{{ $mading->konten }}"
                                                data-published="{{ $mading->is_published ? '1' : '0' }}"
                                                class="tbl-act-btn tbl-act-edit">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('operator.mading.toggle', $mading->id_mading) }}" style="display:inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="tbl-act-btn tbl-act-neutral">{{ $mading->is_published ? 'Sembunyikan' : 'Publikasikan' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('operator.mading.destroy', $mading->id_mading) }}" style="display:inline-flex" onsubmit="return confirm('Hapus mading ini?')">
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
                                <td colspan="5" class="text-center text-slate-500 py-8">Belum ada mading desa. Klik <strong>+ Tambah Mading</strong> untuk membuat pengumuman pertama.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($madings->hasPages())
                <div class="p-4 border-t border-slate-100">{{ $madings->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Side Drawer Tambah / Edit Mading --}}
    <div id="mading-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="mading-drawer-title"
         style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);justify-content:flex-end;align-items:stretch;padding:0"
         onclick="if(event.target===this) window.closeSideDrawer(this)">
        <div class="g-card side-drawer-panel" style="width:100%;max-width:580px;height:100vh;max-height:100vh;border-radius:0;overflow-y:auto;display:flex;flex-direction:column">
            <div class="g-card-header" style="border-radius:0;flex-shrink:0">
                <div>
                    <h3 id="mading-drawer-title">Tambah Mading Desa</h3>
                    <p>Isi informasi pengumuman atau berita desa untuk portal publik.</p>
                </div>
                <button type="button" onclick="window.closeSideDrawer('mading-drawer')" class="btn btn-outline btn-sm" style="background:rgba(255,255,255,.14);color:#fff;border-color:rgba(255,255,255,.25)">Tutup</button>
            </div>

            <form id="mading-drawer-form" method="POST" action="{{ route('operator.mading.store') }}" enctype="multipart/form-data" class="p-6 flex-1 flex flex-col justify-between gap-5">
                @csrf
                <input type="hidden" name="_method" id="mading-drawer-method" value="POST">

                <div class="space-y-4">
                    <div>
                        <label class="f-label">Judul *</label>
                        <input type="text" name="judul" id="mading-judul" required class="f-input" placeholder="Masukkan judul pengumuman atau berita">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="f-label">Kategori *</label>
                            <input type="text" name="kategori" id="mading-kategori" value="Informasi" required class="f-input">
                        </div>
                        <div>
                            <label class="f-label">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" id="mading-tanggal" class="f-input">
                        </div>
                    </div>

                    <div>
                        <label class="f-label">Ringkasan Singkat</label>
                        <input type="text" name="ringkasan" id="mading-ringkasan" class="f-input" placeholder="Ringkasan satu kalimat untuk kartu pratinjau">
                    </div>

                    <div>
                        <label class="f-label">Konten *</label>
                        <textarea name="konten" id="mading-konten" rows="6" required class="f-input" placeholder="Tulis isi lengkap pengumuman atau berita desa..."></textarea>
                    </div>

                    <div>
                        <label class="f-label">Gambar (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="f-input">
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_published" id="mading-published" value="1" class="accent-green-700 w-4 h-4" checked>
                        Publikasikan ke Portal Publik
                    </label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="window.closeSideDrawer('mading-drawer')" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Mading</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openMadingDrawer(btn) {
            var drawer = document.getElementById('mading-drawer');
            var form = document.getElementById('mading-drawer-form');
            var methodInput = document.getElementById('mading-drawer-method');
            var titleEl = document.getElementById('mading-drawer-title');

            if (btn && btn.dataset && btn.dataset.action) {
                titleEl.textContent = 'Edit Mading Desa';
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                document.getElementById('mading-judul').value = btn.dataset.judul || '';
                document.getElementById('mading-kategori').value = btn.dataset.kategori || 'Informasi';
                document.getElementById('mading-tanggal').value = btn.dataset.tanggal || '';
                document.getElementById('mading-ringkasan').value = btn.dataset.ringkasan || '';
                document.getElementById('mading-konten').value = btn.dataset.konten || '';
                document.getElementById('mading-published').checked = btn.dataset.published === '1';
            } else {
                titleEl.textContent = 'Tambah Mading Desa';
                form.action = "{{ route('operator.mading.store') }}";
                methodInput.value = 'POST';
                document.getElementById('mading-judul').value = '';
                document.getElementById('mading-kategori').value = 'Informasi';
                document.getElementById('mading-tanggal').value = '';
                document.getElementById('mading-ringkasan').value = '';
                document.getElementById('mading-konten').value = '';
                document.getElementById('mading-published').checked = true;
            }

            if (window.openSideDrawer) {
                window.openSideDrawer(drawer);
            }
            if (window.syncCustomTextareas) {
                window.syncCustomTextareas(drawer);
            }
        }
    </script>
</x-app-layout>
