@extends('layouts.app')

@section('content')
<div class="space-y-6 w-full">
    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>{{ $umkm->exists ? 'Edit UMKM' : 'Tambah UMKM Baru' }}</h3>
                <p>Lengkapi informasi pemilik (nama &amp; NIK), lokasi, kontak penjual, produk, dan galeri.</p>
            </div>
            <a href="{{ route('operator.umkm.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <form method="POST"
              action="{{ $umkm->exists ? route('operator.umkm.update', $umkm->id_umkm) : route('operator.umkm.store') }}"
              enctype="multipart/form-data"
              class="p-6 space-y-5">
            @csrf
            @if($umkm->exists) @method('PUT') @endif

            @if($errors->any())
                <div class="alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Nama Usaha *</label>
                    <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $umkm->kategori) }}" placeholder="Kuliner, Kerajinan, Pertanian..." class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Pilih dari Data Penduduk (Opsional — otomatis mengisi Nama &amp; NIK Pemilik)</label>
                <select name="id_penduduk" class="f-input" onchange="const opt=this.options[this.selectedIndex]; if(opt.dataset.nama){ document.getElementById('pemilik_nama').value=opt.dataset.nama; document.getElementById('pemilik_nik').value=opt.dataset.nik; }">
                    <option value="">-- Isi Manual / Tidak Ditautkan --</option>
                    @foreach($penduduks as $p)
                        <option value="{{ $p->id_penduduk }}" data-nama="{{ $p->nama }}" data-nik="{{ $p->no_nik }}"
                                @selected((string) old('id_penduduk', $umkm->id_penduduk) === (string) $p->id_penduduk)>
                            {{ $p->nama }} ({{ $p->no_nik }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Nama Pemilik *</label>
                    <input type="text" id="pemilik_nama" name="pemilik_nama" value="{{ old('pemilik_nama', $umkm->pemilik_nama) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">NIK Pemilik *</label>
                    <input type="text" id="pemilik_nik" name="pemilik_nik" value="{{ old('pemilik_nik', $umkm->pemilik_nik) }}" required class="f-input">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $umkm->lokasi) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Kontak Penjual *</label>
                    <input type="text" name="kontak_penjual" value="{{ old('kontak_penjual', $umkm->kontak_penjual) }}" required placeholder="0812..." class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" rows="3" class="f-input">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="f-label mb-0">Produk yang Dijual</label>
                    <button type="button" onclick="addProdukRow()" class="btn btn-secondary btn-sm">+ Tambah Produk</button>
                </div>
                <div id="produk-rows" class="space-y-2">
                    @php $produks = old('produk_nama') ? collect(old('produk_nama'))->map(fn($n, $i) => ['nama' => $n, 'harga' => old("produk_harga.$i"), 'deskripsi' => old("produk_deskripsi.$i")])->all() : ($umkm->produk ?? [['nama' => '', 'harga' => '', 'deskripsi' => '']]); @endphp
                    @foreach($produks as $prod)
                        <div class="grid md:grid-cols-3 gap-2">
                            <input type="text" name="produk_nama[]" value="{{ $prod['nama'] ?? '' }}" placeholder="Nama produk" class="f-input">
                            <input type="text" name="produk_harga[]" value="{{ $prod['harga'] ?? '' }}" placeholder="Harga (mis. Rp 15.000)" class="f-input">
                            <input type="text" name="produk_deskripsi[]" value="{{ $prod['deskripsi'] ?? '' }}" placeholder="Keterangan singkat" class="f-input">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Galeri Penjual (Unggah Foto)</label>
                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input">
                @if(!empty($umkm->galeri))
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3">
                        @foreach($umkm->galeri as $foto)
                            <label class="block border rounded-lg p-2 text-xs">
                                <img src="{{ asset('storage/' . $foto) }}" class="w-full h-24 object-cover rounded mb-1">
                                <input type="checkbox" name="hapus_galeri[]" value="{{ $foto }}"> Hapus foto ini
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-6">
                <label class="inline-flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $umkm->is_published ?? true))>
                    Publikasikan ke Portal Publik (jika tidak dicentang, data disembunyikan)
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#008035]">
                    <input type="checkbox" name="is_unggulan" value="1" @checked(old('is_unggulan', $umkm->is_unggulan ?? true))>
                    Tandai sebagai UMKM Unggulan
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn btn-primary">Simpan Data UMKM</button>
            </div>
        </form>
    </div>
</div>
<script>
function addProdukRow() {
    const wrap = document.getElementById('produk-rows');
    const row = document.createElement('div');
    row.className = 'grid md:grid-cols-3 gap-2';
    row.innerHTML = '<input type="text" name="produk_nama[]" placeholder="Nama produk" class="f-input">'
        + '<input type="text" name="produk_harga[]" placeholder="Harga" class="f-input">'
        + '<input type="text" name="produk_deskripsi[]" placeholder="Keterangan singkat" class="f-input">';
    wrap.appendChild(row);
}
</script>
@endsection
