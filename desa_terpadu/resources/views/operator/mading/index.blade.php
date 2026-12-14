@php
    $publishedCount = $madings->getCollection()->where('is_published', true)->count();
    $hdr = $portal->getPageHeader('mading');
@endphp

<x-operator-visual-editor
    title="Mading Desa"
    :portal="$portal"
    :public-url="route('portal.mading.index')"
    :total-count="$madings->total()"
    :published-count="$publishedCount"
    add-label="+ Tambah Mading"
    add-onclick="openMadingDrawer()"
>
    {{-- Tampilan Persis Portal Publik: Hero Mading + Bento Story Wall --}}
    <div data-wy-card data-wy-hero-section class="relative">
        <button type="button" data-wy-control onclick="openPageHeaderDrawer()"
                class="hidden absolute top-3 right-4 z-30 items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#005A24]/95 text-[#FEC700] border border-[#FEC700]/45 shadow-lg text-xs font-extrabold hover:bg-[#FEC700] hover:text-[#052E16] transition cursor-pointer">
            ✎ Edit Banner Mading
        </button>
        <x-portal-page-hero
            :eyebrow="e($hdr['eyebrow'])"
            :title="$hdr['title']"
            :description="$hdr['description']"
            :breadcrumbs="[
                ['label' => 'Beranda', 'url' => route('portal')],
                ['label' => 'Informasi'],
                ['label' => 'Mading Desa'],
            ]"
        >
            <x-slot:aside>
                <x-portal-action-card
                    :href="route('portal.galeri.index')"
                    variant="galeri"
                    :title="$hdr['aside_title'] ?: 'Lihat Galeri Desa'"
                    :subtitle="$hdr['aside_subtitle'] ?: 'Dokumentasi kegiatan & foto desa'"
                    :compact="true"
                    class="w-full sm:w-auto"
                />
            </x-slot:aside>
        </x-portal-page-hero>
    </div>

    <div class="mading-page-wrapper w-full overflow-x-clip">
        @include('portal.desa._mading-story-wall', [
            'madings' => $madings->getCollection(),
            'wysiwygMode' => true,
        ])

        @if($madings->hasPages())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">
                <div class="bg-white rounded-2xl border border-[#008035]/15 p-4">{{ $madings->links() }}</div>
            </div>
        @endif
    </div>

    <x-slot:drawers>
        @include('operator._page_header_drawer', [
            'module' => 'mading',
            'pageTitle' => 'Mading Desa',
            'headerData' => $hdr,
        ])
        {{-- Slide-Over Drawer Tambah / Edit Mading --}}
        <div id="mading-drawer" data-drawer-display="flex" class="side-drawer-backdrop" role="dialog" aria-modal="true" aria-labelledby="mading-drawer-title"
             style="display:none;position:fixed;inset:0;z-index:140;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);justify-content:flex-end;align-items:stretch;padding:0"
             onclick="if(event.target===this) window.closeSideDrawer(this)">
            <div class="bg-white side-drawer-panel shadow-2xl" style="width:100%;max-width:560px;height:100vh;max-height:100vh;overflow-y:auto;display:flex;flex-direction:column">
                <div class="px-5 py-4 bg-[#008035] text-white flex items-center justify-between gap-3 shrink-0 border-b border-[#FEC700]/25">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#FEC700]">Editor Mading Desa</p>
                        <h3 id="mading-drawer-title" class="text-base font-extrabold">Tambah Mading Desa</h3>
                    </div>
                    <button type="button" onclick="window.closeSideDrawer('mading-drawer')"
                            class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#FEC700] text-white hover:text-[#052E16] inline-flex items-center justify-center transition cursor-pointer font-bold">&times;</button>
                </div>

                <form id="mading-drawer-form" method="POST" action="{{ route('operator.mading.store') }}" enctype="multipart/form-data" class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5 bg-[#F6FBF7]">
                    <div>
                        @csrf
                        <input type="hidden" name="_method" id="mading-drawer-method" value="POST">

                        <div class="bg-white rounded-xl p-4 border border-slate-200 space-y-4">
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
                                <label class="f-label">Gambar Sampul (Opsional)</label>
                                <input type="file" name="gambar" accept="image/*" class="f-input">
                            </div>

                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer pt-1">
                                <input type="checkbox" name="is_published" id="mading-published" value="1" class="accent-green-700 w-4 h-4" checked>
                                Publikasikan ke Portal Publik
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-2">
                        <button type="button" onclick="window.closeSideDrawer('mading-drawer')" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-lg bg-[#008035] hover:bg-[#006B2C] text-[#FEC700] text-xs font-extrabold cursor-pointer shadow-xs">Simpan Mading</button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot:drawers>

    @push('dw_scripts')
    <script>
        function openMadingDrawer(btn) {
            const drawer = document.getElementById('mading-drawer');
            const form = document.getElementById('mading-drawer-form');
            const methodInput = document.getElementById('mading-drawer-method');
            const titleEl = document.getElementById('mading-drawer-title');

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
                document.getElementById('mading-tanggal').value = '{{ now()->toDateString() }}';
                document.getElementById('mading-ringkasan').value = '';
                document.getElementById('mading-konten').value = '';
                document.getElementById('mading-published').checked = true;
            }

            if (window.openSideDrawer) window.openSideDrawer(drawer);
            if (window.syncCustomTextareas) window.syncCustomTextareas(drawer);
        }
    </script>
    @endpush
</x-operator-visual-editor>
