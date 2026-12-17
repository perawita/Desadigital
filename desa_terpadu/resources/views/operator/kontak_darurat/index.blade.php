@php
    $publishedCount = $kontaks->where('is_published', true)->count();
    $hdr = $portal->getPageHeader('kontak_darurat');
@endphp

<x-operator-visual-editor
    title="Kontak Darurat"
    :portal="$portal"
    :public-url="route('portal.kontak_darurat')"
    :total-count="$kontaks->count()"
    :published-count="$publishedCount"
    add-label="+ Tambah Kontak Darurat"
    add-onclick="openKontakDrawer()"
>
    @include('partials._kontak_darurat_page', [
        'inEditor'     => true,
        'portal'       => $portal,
        'kontaks'      => $kontaks,
        'kdHdr'        => $hdr,
        'kategoriList' => $kategoriList,
    ])

    <x-slot:drawers>
        @include('operator._page_header_drawer', [
            'module' => 'kontak_darurat',
            'pageTitle' => 'Kontak Darurat',
            'headerData' => $hdr,
        ])
        {{-- Slide-Over Drawer Tambah / Edit Kontak Darurat --}}
        <div id="kontak-darurat-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="kontak-drawer-title"
             style="display:none;position:fixed;inset:0;z-index:140;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);align-items:stretch;justify-content:flex-end;padding:0"
             onclick="if(event.target===this) window.closeSideDrawer(this)">
            <div class="bg-white side-drawer-panel shadow-2xl" style="width:100%;max-width:480px;height:100vh;max-height:100vh;overflow-y:auto;display:flex;flex-direction:column">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Editor Kontak Darurat</p>
                        <h3 id="kontak-drawer-title" class="text-base font-extrabold">Tambah Kontak Darurat</h3>
                    </div>
                    <button type="button" onclick="window.closeSideDrawer('kontak-darurat-drawer')"
                            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
                </div>

                <form id="kontak-drawer-form" method="POST" action="{{ route('operator.kontak_darurat.store') }}" class="p-5 sm:p-6 space-y-4 flex-1 flex flex-col justify-between bg-[#F6FBF7]">
                    <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="kontak-drawer-method" value="POST">

                        <div>
                            <label class="f-label">Kategori *</label>
                            <select name="kategori" id="kontak-kategori" required class="f-input">
                                @foreach($kategoriList as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="f-label">Nama Instansi / Pos *</label>
                            <input type="text" name="nama_instansi" id="kontak-instansi" required placeholder="Contoh: Pos Babinsa Desa" class="f-input">
                        </div>
                        <div>
                            <label class="f-label">Nomor Telepon *</label>
                            <input type="text" name="nomor_telepon" id="kontak-telepon" required placeholder="Contoh: 08123456789" class="f-input">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="f-label">Nama Petugas</label>
                                <input type="text" name="nama_petugas" id="kontak-petugas" class="f-input">
                            </div>
                            <div>
                                <label class="f-label">Urutan Tampil</label>
                                <input type="number" name="urutan" id="kontak-urutan" min="1" max="999" class="f-input">
                            </div>
                        </div>
                        <div>
                            <label class="f-label">Alamat Pos</label>
                            <input type="text" name="alamat_pos" id="kontak-alamat" class="f-input">
                        </div>
                        <div>
                            <label class="f-label">Keterangan</label>
                            <input type="text" name="keterangan" id="kontak-keterangan" placeholder="Siaga 24 Jam" class="f-input">
                        </div>
                        <label class="text-sm font-semibold flex items-center gap-2 pt-1 cursor-pointer">
                            <input type="checkbox" name="is_published" id="kontak-published" value="1" class="accent-green-700 w-4 h-4" checked> Publikasikan ke Portal Publik
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-slate-200">
                        <button type="button" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer" onclick="window.closeSideDrawer('kontak-darurat-drawer')">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">Simpan Kontak</button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot:drawers>

    @push('dw_scripts')
    <script>
        function openKontakDrawer(btn) {
            const drawer = document.getElementById('kontak-darurat-drawer');
            const form = document.getElementById('kontak-drawer-form');
            const methodInput = document.getElementById('kontak-drawer-method');
            const titleEl = document.getElementById('kontak-drawer-title');

            if (btn && btn.dataset && btn.dataset.action) {
                const d = JSON.parse(btn.dataset.kontak || '{}');
                titleEl.textContent = 'Edit Kontak Darurat';
                form.action = btn.dataset.action;
                methodInput.value = 'PUT';
                document.getElementById('kontak-kategori').value = d.kategori || 'babinsa';
                document.getElementById('kontak-instansi').value = d.nama_instansi || '';
                document.getElementById('kontak-telepon').value = d.nomor_telepon || '';
                document.getElementById('kontak-petugas').value = d.nama_petugas || '';
                document.getElementById('kontak-urutan').value = d.urutan || '';
                document.getElementById('kontak-alamat').value = d.alamat_pos || '';
                document.getElementById('kontak-keterangan').value = d.keterangan || '';
                document.getElementById('kontak-published').checked = !!d.is_published;
            } else {
                titleEl.textContent = 'Tambah Kontak Darurat';
                form.action = @json(route('operator.kontak_darurat.store'));
                methodInput.value = 'POST';
                document.getElementById('kontak-kategori').value = 'babinsa';
                document.getElementById('kontak-instansi').value = '';
                document.getElementById('kontak-telepon').value = '';
                document.getElementById('kontak-petugas').value = '';
                document.getElementById('kontak-urutan').value = '';
                document.getElementById('kontak-alamat').value = '';
                document.getElementById('kontak-keterangan').value = '';
                document.getElementById('kontak-published').checked = true;
            }

            if (window.openSideDrawer) window.openSideDrawer(drawer);
        }
    </script>
    @endpush
</x-operator-visual-editor>
