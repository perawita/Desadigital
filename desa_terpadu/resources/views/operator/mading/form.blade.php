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

    <div class="space-y-5 w-full">
        <div class="g-card">
            <div class="g-card-header">
                <div>
                    <h3>{{ $mading->exists ? 'Edit Mading Desa' : 'Tambah Mading Desa' }}</h3>
                    <p>Isi informasi pengumuman atau berita desa untuk ditampilkan pada portal publik.</p>
                </div>
                <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Mading</span>
            </div>

            <form method="POST"
                  action="{{ $mading->exists ? route('operator.mading.update', $mading->id_mading) : route('operator.mading.store') }}"
                  enctype="multipart/form-data"
                  class="p-6 space-y-4">
                @csrf
                @if($mading->exists) @method('PUT') @endif

                @if($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <div>
                    <label class="f-label">Judul *</label>
                    <input type="text" name="judul" value="{{ old('judul', $mading->judul) }}" required class="f-input" placeholder="Masukkan judul pengumuman atau berita">
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="f-label">Kategori *</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $mading->kategori ?: 'Informasi') }}" required class="f-input">
                    </div>
                    <div>
                        <label class="f-label">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', $mading->tanggal_terbit?->format('Y-m-d')) }}" class="f-input">
                    </div>
                </div>

                <div>
                    <label class="f-label">Ringkasan Singkat</label>
                    <input type="text" name="ringkasan" value="{{ old('ringkasan', $mading->ringkasan) }}" class="f-input" placeholder="Ringkasan satu kalimat untuk kartu pratinjau">
                </div>

                <div>
                    <label class="f-label">Konten *</label>
                    <textarea name="konten" rows="6" required class="f-input" placeholder="Tulis isi lengkap pengumuman atau berita desa...">{{ old('konten', $mading->konten) }}</textarea>
                </div>

                <div>
                    <label class="f-label">Gambar (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="f-input">
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" class="accent-green-700 w-4 h-4" @checked(old('is_published', $mading->is_published ?? true))>
                        Publikasikan ke Portal Publik
                    </label>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('operator.mading.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Mading</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
