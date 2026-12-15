@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Ajukan Destinasi Pariwisata Baru</h3>
                <p>Daftarkan potensi wisata yang Anda kelola untuk diverifikasi dan dipublikasikan di Portal Desa.</p>
            </div>
            <a href="{{ route('warga.pariwisata.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        </div>

        <form method="POST" action="{{ route('warga.pariwisata.store') }}" enctype="multipart/form-data" style="padding:22px;display:flex;flex-direction:column;gap:16px">
            @csrf
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;font-size:.82rem;color:#14532d">
                <strong>Pengelola Terdaftar:</strong> {{ $penduduk->nama }} (NIK: {{ $penduduk->no_nik }})
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="f-label">Nama Destinasi Wisata <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nama_wisata" class="f-input" value="{{ old('nama_wisata') }}" required placeholder="Contoh: Bukit Panorama Karombo">
                </div>
                <div>
                    <label class="f-label">Kategori</label>
                    <input type="text" name="kategori" class="f-input" value="{{ old('kategori') }}" placeholder="Contoh: Wisata Alam, Wisata Air, Wisata Edukasi">
                </div>
                <div>
                    <label class="f-label">Lokasi Wisata <span style="color:#dc2626">*</span></label>
                    <input type="text" name="lokasi" class="f-input" value="{{ old('lokasi') }}" required placeholder="Dusun / Kawasan Desa">
                </div>
                <div>
                    <label class="f-label">Kontak Pengelola</label>
                    <input type="text" name="kontak_pengelola" class="f-input" value="{{ old('kontak_pengelola') }}" placeholder="0812xxxxxxxx">
                </div>
                <div>
                    <label class="f-label">Jam Buka</label>
                    <input type="text" name="jam_buka" class="f-input" value="{{ old('jam_buka') }}" placeholder="07:00 - 17:00 WITA">
                </div>
                <div>
                    <label class="f-label">Harga Tiket</label>
                    <input type="text" name="harga_tiket" class="f-input" value="{{ old('harga_tiket') }}" placeholder="Rp 10.000 / orang">
                </div>
            </div>

            <div>
                <label class="f-label">Deskripsi Destinasi</label>
                <textarea name="deskripsi" rows="3" class="f-input" placeholder="Jelaskan daya tarik, fasilitas, dan akses menuju lokasi...">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="f-label">Foto / Galeri Wisata (Opsional, JPG/PNG/WEBP maks 2MB)</label>
                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input" style="padding:8px">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px">
                <a href="{{ route('warga.pariwisata.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Pengajuan Pariwisata</button>
            </div>
        </form>
    </div>
</div>
@endsection
