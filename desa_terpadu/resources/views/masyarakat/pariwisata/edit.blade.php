@extends('layouts.app')

@section('content')
<div class="space-y-6 w-full">
    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Kelola Pariwisata: {{ $pariwisata->nama_wisata }}</h3>
                <p>Pengelola: {{ $pariwisata->pengelola_nama }}</p>
            </div>
            <a href="{{ route('warga.pariwisata.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <form method="POST" action="{{ route('warga.pariwisata.update', $pariwisata->id_pariwisata) }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf @method('PUT')

            @if($errors->any())
                <div class="alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Nama Wisata *</label>
                    <input type="text" name="nama_wisata" value="{{ old('nama_wisata', $pariwisata->nama_wisata) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $pariwisata->kategori) }}" class="f-input">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $pariwisata->lokasi) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Kontak Pengelola</label>
                    <input type="text" name="kontak_pengelola" value="{{ old('kontak_pengelola', $pariwisata->kontak_pengelola) }}" class="f-input">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Jam Buka</label>
                    <input type="text" name="jam_buka" value="{{ old('jam_buka', $pariwisata->jam_buka) }}" class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Harga Tiket</label>
                    <input type="text" name="harga_tiket" value="{{ old('harga_tiket', $pariwisata->harga_tiket) }}" class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="f-input">{{ old('deskripsi', $pariwisata->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="f-label">Galeri Pariwisata (Tambah Foto)</label>
                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input">
                @if(!empty($pariwisata->galeri))
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3">
                        @foreach($pariwisata->galeri as $foto)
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
