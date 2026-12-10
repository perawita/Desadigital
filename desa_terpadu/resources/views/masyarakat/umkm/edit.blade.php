@extends('layouts.app')

@section('content')
<div class="space-y-6 w-full">
    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Kelola UMKM: {{ $umkm->nama_usaha }}</h3>
                <p>Pemilik: {{ $umkm->pemilik_nama }}</p>
            </div>
            <a href="{{ route('warga.umkm.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <form method="POST" action="{{ route('warga.umkm.update', $umkm->id_umkm) }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf @method('PUT')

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
                    <input type="text" name="kategori" value="{{ old('kategori', $umkm->kategori) }}" class="f-input">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $umkm->lokasi) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Kontak Penjual *</label>
                    <input type="text" name="kontak_penjual" value="{{ old('kontak_penjual', $umkm->kontak_penjual) }}" required class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" rows="3" class="f-input">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="f-label">Produk yang Dijual</label>
                <div class="space-y-2">
                    @php $produks = $umkm->produk ?? [['nama' => '', 'harga' => '', 'deskripsi' => '']]; @endphp
                    @foreach($produks as $prod)
                        <div class="grid md:grid-cols-3 gap-2">
                            <input type="text" name="produk_nama[]" value="{{ $prod['nama'] ?? '' }}" placeholder="Nama produk" class="f-input">
                            <input type="text" name="produk_harga[]" value="{{ $prod['harga'] ?? '' }}" placeholder="Harga" class="f-input">
                            <input type="text" name="produk_deskripsi[]" value="{{ $prod['deskripsi'] ?? '' }}" placeholder="Keterangan" class="f-input">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Galeri Penjual (Tambah Foto)</label>
                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input">
                @if(!empty($umkm->galeri))
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3">
                        @foreach($umkm->galeri as $foto)
                            <label class="block border rounded-lg p-2 text-xs">
                                <img src="{{ asset('storage/' . $foto) }}" class="w-full h-24 object-cover rounded mb-1">
                                <input type="checkbox" name="hapus_galeri[]" value="{{ $foto }}"> Hapus foto
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
