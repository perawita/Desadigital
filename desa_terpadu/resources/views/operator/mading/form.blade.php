<x-app-layout>
    <x-slot name="header">{{ $mading->exists ? 'Edit Mading Desa' : 'Tambah Mading Desa' }}</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <a href="{{ route('operator.desa.edit') }}" class="tb-crumb-link">Info &amp; Mading Desa</a>
        <span class="tb-crumb-sep">/</span>
        <a href="{{ route('operator.mading.index') }}" class="tb-crumb-link">Mading Desa</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">{{ $mading->exists ? 'Edit' : 'Tambah' }}</span>
    </x-slot>
    <x-slot name="backUrl">{{ route('operator.mading.index') }}</x-slot>
    <x-slot name="topbarActions">
        <a href="{{ route('portal.mading.index') }}" target="_blank" class="btn btn-secondary btn-sm">Lihat Papan Mading ↗</a>
    </x-slot>

    @php
        $existingImg = (!empty($mading->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($mading->gambar))
            ? asset('storage/' . $mading->gambar)
            : null;
    @endphp

    <div class="bento-grid">
        {{-- Kolom Form Utama (7 col) --}}
        <div class="bento-span-7 g-card">
            <div class="g-card-header" style="background:#07352D;color:#fff">
                <div>
                    <h3 style="color:#fff">{{ $mading->exists ? 'Edit Pengumuman Mading' : 'Buat Pengumuman Mading Baru' }}</h3>
                    <p style="color:rgba(255,255,255,.75)">Perubahan langsung tampil di bagian Mading Beranda &amp; halaman /mading.</p>
                </div>
                <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:rgba(165,206,88,.18);color:#A5CE58;font-size:.72rem;font-weight:700">
                    Mading Portal
                </span>
            </div>

            <form method="POST"
                  action="{{ $mading->exists ? route('operator.mading.update', $mading->id_mading) : route('operator.mading.store') }}"
                  enctype="multipart/form-data"
                  style="padding:22px;display:flex;flex-direction:column;gap:16px">
                @csrf
                @if($mading->exists) @method('PUT') @endif

                @if($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <div>
                    <label class="f-label" for="mading-judul">Judul Pengumuman <span style="color:#dc2626">*</span></label>
                    <input id="mading-judul"
                           type="text"
                           name="judul"
                           value="{{ old('judul', $mading->judul) }}"
                           required
                           oninput="syncMadingPreview()"
                           class="f-input"
                           style="height:44px;border-radius:8px;border-color:#cbd5e1"
                           placeholder="Contoh: Jadwal Posyandu Balita & Lansia Bulan Desember">
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px">
                    <div>
                        <label class="f-label" for="mading-kategori">Kategori <span style="color:#dc2626">*</span></label>
                        <input id="mading-kategori"
                               type="text"
                               name="kategori"
                               list="mading-kategori-list"
                               value="{{ old('kategori', $mading->kategori ?: 'Informasi') }}"
                               required
                               oninput="syncMadingPreview()"
                               class="f-input"
                               style="height:44px;border-radius:8px;border-color:#cbd5e1"
                               placeholder="Informasi / Pengumuman / Agenda">
                        <datalist id="mading-kategori-list">
                            <option value="Pengumuman">
                            <option value="Informasi">
                            <option value="Agenda">
                            <option value="Pemerintahan">
                            <option value="Kesehatan">
                            <option value="Pembangunan">
                        </datalist>
                    </div>
                    <div>
                        <label class="f-label" for="mading-tanggal">Tanggal Terbit</label>
                        <input id="mading-tanggal"
                               type="date"
                               name="tanggal_terbit"
                               value="{{ old('tanggal_terbit', $mading->tanggal_terbit?->format('Y-m-d') ?? date('Y-m-d')) }}"
                               oninput="syncMadingPreview()"
                               class="f-input"
                               style="height:44px;border-radius:8px;border-color:#cbd5e1">
                    </div>
                </div>

                <div>
                    <label class="f-label" for="mading-ringkasan">Ringkasan Singkat</label>
                    <input id="mading-ringkasan"
                           type="text"
                           name="ringkasan"
                           value="{{ old('ringkasan', $mading->ringkasan) }}"
                           oninput="syncMadingPreview()"
                           class="f-input"
                           style="height:44px;border-radius:8px;border-color:#cbd5e1"
                           placeholder="Ringkasan satu kalimat yang tampil pada kartu pratinjau portal">
                </div>

                <div>
                    <label class="f-label" for="mading-konten">Isi Lengkap Pengumuman <span style="color:#dc2626">*</span></label>
                    <textarea id="mading-konten"
                              name="konten"
                              rows="6"
                              required
                              class="f-input"
                              style="border-radius:8px;border-color:#cbd5e1;line-height:1.65"
                              placeholder="Tulis isi lengkap pengumuman atau berita desa...">{{ old('konten', $mading->konten) }}</textarea>
                </div>

                <div>
                    <label class="f-label" for="mading-gambar">Foto Sampul (Opsional)</label>
                    <input id="mading-gambar"
                           type="file"
                           name="gambar"
                           accept="image/*"
                           onchange="previewMadingImage(this)"
                           class="f-input"
                           style="height:44px;border-radius:8px;border-color:#cbd5e1">
                    <p style="font-size:.72rem;color:#64748b;margin-top:5px">Rasio lanskap 16:9 disarankan agar tampil rapi di Beranda dan halaman /mading.</p>
                </div>

                <div style="padding-top:14px;border-top:1px solid #e2e8f0;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px">
                    <label style="display:inline-flex;align-items:center;gap:8px;font-size:.84rem;font-weight:600;color:#07352D;cursor:pointer">
                        <input type="checkbox" name="is_published" value="1" style="accent-color:#07352D;width:16px;height:16px" @checked(old('is_published', $mading->is_published ?? true))>
                        Publikasikan ke Portal Publik
                    </label>

                    <div style="display:flex;gap:8px">
                        <a href="{{ route('operator.mading.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary" style="background:#07352D;border-color:#07352D;color:#A5CE58;font-weight:700">
                            Simpan Mading
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Kolom Live Preview Kartu Portal (5 col) --}}
        <div class="bento-span-5 g-card" style="position:sticky;top:20px">
            <div class="g-card-header">
                <div>
                    <h3>Pratinjau Kartu Portal</h3>
                    <p>Tampilan di Beranda (#mading-beranda) &amp; /mading</p>
                </div>
                <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Live</span>
            </div>

            <div style="padding:20px;background:#F6FBF7">
                <div style="background:#fff;border-radius:10px;overflow:hidden;border:1px solid rgba(7,53,45,.12)">
                    <div id="mp-img-wrap" style="position:relative;aspect-ratio:16/9;background:#07352D;display:flex;align-items:center;justify-content:center;overflow:hidden">
                        @if($existingImg)
                            <img id="mp-img" src="{{ $existingImg }}" alt="Preview" style="width:100%;height:100%;object-fit:cover">
                        @else
                            <span id="mp-img-placeholder" style="font-size:.8rem;color:rgba(255,255,255,.72)">Belum ada foto sampul</span>
                        @endif
                        <span id="mp-kategori" style="position:absolute;top:12px;left:12px;padding:4px 10px;border-radius:999px;background:#A5CE58;color:#07352D;font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:.04em">
                            {{ old('kategori', $mading->kategori ?: 'Informasi') }}
                        </span>
                    </div>

                    <div style="padding:18px">
                        <div id="mp-tanggal" style="font-size:.74rem;color:#64748b;margin-bottom:6px">
                            {{ old('tanggal_terbit', $mading->tanggal_terbit?->format('Y-m-d') ?? date('Y-m-d')) }}
                        </div>
                        <h4 id="mp-judul" style="font-size:1.05rem;font-weight:800;color:#07352D;line-height:1.35">
                            {{ old('judul', $mading->judul ?: 'Judul pengumuman akan tampil di sini') }}
                        </h4>
                        <p id="mp-ringkasan" style="font-size:.82rem;color:#475569;margin-top:8px;line-height:1.55">
                            {{ old('ringkasan', $mading->ringkasan ?: 'Ringkasan singkat membantu warga memahami isi pengumuman sebelum membuka detailnya.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function syncMadingPreview() {
            const judul = document.getElementById('mading-judul')?.value.trim();
            const kat = document.getElementById('mading-kategori')?.value.trim();
            const tgl = document.getElementById('mading-tanggal')?.value.trim();
            const ring = document.getElementById('mading-ringkasan')?.value.trim();

            const jEl = document.getElementById('mp-judul');
            const kEl = document.getElementById('mp-kategori');
            const tEl = document.getElementById('mp-tanggal');
            const rEl = document.getElementById('mp-ringkasan');

            if (jEl) jEl.textContent = judul || 'Judul pengumuman akan tampil di sini';
            if (kEl) kEl.textContent = kat || 'Informasi';
            if (tEl) tEl.textContent = tgl || '-';
            if (rEl) rEl.textContent = ring || 'Ringkasan singkat membantu warga memahami isi pengumuman sebelum membuka detailnya.';
        }

        function previewMadingImage(input) {
            const wrap = document.getElementById('mp-img-wrap');
            if (!wrap || !input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                let img = document.getElementById('mp-img');
                if (!img) {
                    const ph = document.getElementById('mp-img-placeholder');
                    if (ph) ph.remove();
                    img = document.createElement('img');
                    img.id = 'mp-img';
                    img.alt = 'Preview';
                    img.style.cssText = 'width:100%;height:100%;object-fit:cover';
                    wrap.prepend(img);
                }
                img.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
</x-app-layout>
