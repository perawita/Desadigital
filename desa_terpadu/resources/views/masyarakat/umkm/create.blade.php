@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>Ajukan UMKM Baru</h3>
                <p>Daftarkan usaha Anda agar dapat diverifikasi dan ditampilkan di Portal UMKM Desa.</p>
            </div>
            <a href="{{ route('warga.umkm.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        </div>

        <form method="POST" action="{{ route('warga.umkm.store') }}" enctype="multipart/form-data" style="padding:22px;display:flex;flex-direction:column;gap:16px">
            @csrf
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;font-size:.82rem;color:#14532d">
                <strong>Pemilik Terdaftar:</strong> {{ $penduduk->nama }} (NIK: {{ $penduduk->no_nik }})
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="f-label">Nama Usaha <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nama_usaha" class="f-input" value="{{ old('nama_usaha') }}" required placeholder="Contoh: Kopi Robusta Karombo">
                </div>
                <div>
                    <label class="f-label">Kategori</label>
                    <input type="text" name="kategori" class="f-input" value="{{ old('kategori') }}" placeholder="Contoh: Kuliner, Kerajinan, Olahan Pangan">
                </div>
                <div>
                    <label class="f-label">Lokasi Usaha <span style="color:#dc2626">*</span></label>
                    <input type="text" name="lokasi" class="f-input" value="{{ old('lokasi', $penduduk->alamat_lengkap !== '-' ? $penduduk->alamat_lengkap : '') }}" required placeholder="Dusun / RT / RW">
                </div>
                <div>
                    <label class="f-label">Kontak Penjual (WhatsApp / Telepon) <span style="color:#dc2626">*</span></label>
                    <input type="text" name="kontak_penjual" class="f-input" value="{{ old('kontak_penjual') }}" required placeholder="0812xxxxxxxx">
                </div>
            </div>

            <div>
                <label class="f-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" rows="3" class="f-input" placeholder="Ceritakan produk unggulan dan keunikan usaha Anda...">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="f-label">Produk Unggulan (Opsional)</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input type="text" name="produk_nama[]" class="f-input" placeholder="Nama Produk">
                    <input type="text" name="produk_harga[]" class="f-input" placeholder="Harga (misal: 25000)">
                    <input type="text" name="produk_deskripsi[]" class="f-input" placeholder="Keterangan singkat">
                </div>
            </div>

            <div>
                <label class="f-label">Foto / Galeri Usaha (Opsional, JPG/PNG/WEBP maks 2MB)</label>
                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input" style="padding:8px">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px">
                <a href="{{ route('warga.umkm.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Pengajuan UMKM</button>
            </div>
        </form>
    </div>
</div>
@endsection
