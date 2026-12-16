@extends('layouts.app')

@section('content')
<div class="space-y-6 w-full">
    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>{{ $pariwisata->exists ? 'Edit Pariwisata' : 'Tambah Pariwisata Baru' }}</h3>
                <p>Lengkapi informasi pengelola (nama &amp; NIK), lokasi, dan galeri pariwisata.</p>
            </div>
            <a href="{{ route('operator.pariwisata.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <form method="POST"
              action="{{ $pariwisata->exists ? route('operator.pariwisata.update', $pariwisata->id_pariwisata) : route('operator.pariwisata.store') }}"
              enctype="multipart/form-data"
              class="p-6 space-y-5">
            @csrf
            @if($pariwisata->exists) @method('PUT') @endif

            @if($errors->any())
                <div class="alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Nama Destinasi Wisata *</label>
                    <input type="text" name="nama_wisata" value="{{ old('nama_wisata', $pariwisata->nama_wisata) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $pariwisata->kategori) }}" placeholder="Wisata Alam, Budaya, Edukasi..." class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Pilih dari Data Penduduk (Opsional)</label>
                <select name="id_penduduk" class="f-input" onchange="const opt=this.options[this.selectedIndex]; if(opt.dataset.nama){ document.getElementById('pengelola_nama').value=opt.dataset.nama; document.getElementById('pengelola_nik').value=opt.dataset.nik; }">
                    <option value="">-- Isi Manual / Tidak Ditautkan --</option>
                    @foreach($penduduks as $p)
                        <option value="{{ $p->id_penduduk }}" data-nama="{{ $p->nama }}" data-nik="{{ $p->no_nik }}"
                                @selected((string) old('id_penduduk', $pariwisata->id_penduduk) === (string) $p->id_penduduk)>
                            {{ $p->nama }} ({{ $p->no_nik }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Nama Pengelola *</label>
                    <input type="text" id="pengelola_nama" name="pengelola_nama" value="{{ old('pengelola_nama', $pariwisata->pengelola_nama) }}" required class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">NIK Pengelola *</label>
                    <input type="text" id="pengelola_nik" name="pengelola_nik" value="{{ old('pengelola_nik', $pariwisata->pengelola_nik) }}" required class="f-input">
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
                    <input type="text" name="jam_buka" value="{{ old('jam_buka', $pariwisata->jam_buka) }}" placeholder="08:00 - 17:00" class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Harga Tiket</label>
                    <input type="text" name="harga_tiket" value="{{ old('harga_tiket', $pariwisata->harga_tiket) }}" placeholder="Gratis / Rp 10.000" class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Deskripsi Singkat (Hero)</label>
                <input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat', $pariwisata->deskripsi_singkat) }}" maxlength="400" placeholder="Ringkasan singkat yang tampil pada hero destinasi" class="f-input">
            </div>

            <div class="form-group">
                <label class="f-label">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="4" class="f-input">{{ old('deskripsi', $pariwisata->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="f-label">Sejarah / Latar Belakang Destinasi</label>
                <textarea name="sejarah" rows="3" placeholder="Cerita singkat sejarah atau latar belakang wisata..." class="f-input">{{ old('sejarah', $pariwisata->sejarah) }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Daya Tarik &amp; Aktivitas (pisahkan per baris)</label>
                    <textarea name="daya_tarik" rows="4" placeholder="Spot Foto Sunrise&#10;Trekking Bukit&#10;Camping Keluarga" class="f-input">{{ old('daya_tarik', $pariwisata->daya_tarik) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="f-label">Fasilitas Tersedia (pisahkan per baris)</label>
                    <textarea name="fasilitas" rows="4" placeholder="Area Parkir Luas&#10;Gazebo Istirahat&#10;Toilet &amp; Mushola" class="f-input">{{ old('fasilitas', $pariwisata->fasilitas) }}</textarea>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">Koordinat Latitude (Peta)</label>
                    <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $pariwisata->latitude) }}" placeholder="-8.1813375" class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Koordinat Longitude (Peta)</label>
                    <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $pariwisata->longitude) }}" placeholder="117.7172656" class="f-input">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="f-label">URL Video Background (Opsional)</label>
                    <input type="text" name="video_url" value="{{ old('video_url', $pariwisata->video_url) }}" placeholder="https://.../video.mp4" class="f-input">
                </div>
                <div class="form-group">
                    <label class="f-label">Atau Unggah File Video MP4/WebM</label>
                    <input type="file" name="video_file" accept="video/mp4,video/webm" class="f-input">
                </div>
            </div>

            <div class="form-group">
                <label class="f-label">Galeri Pariwisata (Unggah Foto)</label>
                <input type="file" name="galeri_baru[]" multiple accept="image/*" class="f-input">
                @if(!empty($pariwisata->galeri))
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3">
                        @foreach($pariwisata->galeri as $foto)
                            <label class="block border rounded-lg p-2 text-xs">
                                <img src="{{ asset('storage/' . $foto) }}" class="w-full h-24 object-cover rounded mb-1">
                                <input type="checkbox" name="hapus_galeri[]" value="{{ $foto }}"> Hapus foto ini
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $pariwisata->is_published ?? true))>
                Publikasikan ke Portal Publik
            </label>

            <div class="pt-2">
                <button type="submit" class="btn btn-primary">Simpan Data Pariwisata</button>
            </div>
        </form>
    </div>
</div>
@endsection
