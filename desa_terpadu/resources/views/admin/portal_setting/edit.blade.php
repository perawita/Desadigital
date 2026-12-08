<x-app-layout>
    <x-slot name="header">Konfigurasi Portal</x-slot>

    @if(session('success'))
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ $errors->first() }}
        </div>
    @endif

    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px">
        <div>
            <h2 style="font-size:1.1rem;font-weight:800;color:#111827">Pengaturan Tampilan Portal Publik</h2>
            <p style="font-size:.82rem;color:#6b7280">Sesuaikan seluruh seksi portal: Navbar &amp; Hero, Pengumuman, Tentang Desa, Struktur Organisasi, Jenis Layanan Surat, Cara Pengajuan, dan Footer.</p>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            <a href="#kelola-perangkat" class="btn btn-secondary">
                Kelola Perangkat Desa ({{ $perangkatList->count() }})
            </a>
            <a href="{{ route('portal') }}" target="_blank" class="btn btn-outline">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Portal
            </a>
        </div>
    </div>

    <form action="{{ route('admin.portal_setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- 1. Pengumuman & Identitas Hero --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5" style="margin-bottom:20px">

            {{-- Pengumuman (Running Text) --}}
            <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
                <div class="g-card-header">
                    <div>
                        <h3>Pengumuman Portal</h3>
                        <p>Teks berjalan (marquee) di bawah navbar portal</p>
                    </div>
                    <label style="display:flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;color:#86efac;cursor:pointer">
                        <input type="checkbox" name="pengumuman_aktif" value="1" {{ old('pengumuman_aktif', $portal->pengumuman_aktif) ? 'checked' : '' }}>
                        Tampilkan
                    </label>
                </div>
                <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="f-label">Label Badge Kiri</label>
                        <input type="text" name="pengumuman_label" class="f-input" value="{{ old('pengumuman_label', $portal->pengumuman_label) }}" placeholder="Pengumuman">
                    </div>
                    <div>
                        <label class="f-label">Judul / Pembuka Pengumuman</label>
                        <input type="text" name="pengumuman_judul" class="f-input" value="{{ old('pengumuman_judul', $portal->pengumuman_judul) }}" placeholder="Jam Operasional Pelayanan Kantor Desa Karombo:">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div>
                            <label class="f-label">Hari Layanan (Opsional)</label>
                            <input type="text" name="pengumuman_hari" class="f-input" value="{{ old('pengumuman_hari', $portal->pengumuman_hari) }}" placeholder="Senin - Jumat">
                        </div>
                        <div>
                            <label class="f-label">Jam Layanan (Opsional)</label>
                            <input type="text" name="pengumuman_waktu" class="f-input" value="{{ old('pengumuman_waktu', $portal->pengumuman_waktu) }}" placeholder="08:00 - 15:30 WITA">
                        </div>
                    </div>
                    <div>
                        <label class="f-label">Catatan / Isi Pengumuman Tambahan</label>
                        <textarea name="pengumuman_catatan" rows="3" class="f-input" style="resize:vertical" placeholder="Pengajuan surat online dapat dilakukan 24 jam via portal ini...">{{ old('pengumuman_catatan', $portal->pengumuman_catatan) }}</textarea>
                        <p style="font-size:.72rem;color:#9ca3af;margin-top:4px">Kolom yang dikosongkan tidak akan ditampilkan di teks berjalan.</p>
                    </div>
                </div>
            </div>

            {{-- Identitas Navbar & Hero --}}
            <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
                <div class="g-card-header">
                    <div>
                        <h3>Identitas Navbar &amp; Hero Portal</h3>
                        <p>Nama di navbar serta judul utama bagian atas halaman depan</p>
                    </div>
                </div>
                <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="f-label">Nama Brand Navbar / Desa <span style="color:#dc2626">*</span></label>
                        <input type="text" name="nama_desa" class="f-input" value="{{ old('nama_desa', $portal->nama_desa) }}" required>
                        <p style="font-size:.72rem;color:#9ca3af;margin-top:4px">Ditampilkan di pojok kiri navbar dan judul tab browser.</p>
                    </div>
                    <div>
                        <label class="f-label">Judul Hero <span style="color:#dc2626">*</span></label>
                        <input type="text" name="hero_judul" class="f-input" value="{{ old('hero_judul', $portal->hero_judul) }}" required>
                    </div>
                    <div>
                        <label class="f-label">Deskripsi Hero</label>
                        <textarea name="hero_deskripsi" rows="4" class="f-input" style="resize:vertical">{{ old('hero_deskripsi', $portal->hero_deskripsi) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Tentang Desa --}}
        <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07);margin-bottom:20px">
            <div class="g-card-header">
                <div>
                    <h3>Seksi Tentang Desa</h3>
                    <p>Profil singkat desa beserta gambar/ikon di sisi kiri halaman portal</p>
                </div>
                <label style="display:flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;color:#86efac;cursor:pointer">
                    <input type="hidden" name="tentang_present" value="1">
                    <input type="checkbox" name="tentang_aktif" value="1" {{ old('tentang_aktif', $portal->tentang_aktif) ? 'checked' : '' }}>
                    Tampilkan Seksi Ini
                </label>
            </div>
            <div style="padding:20px;display:flex;flex-direction:column;gap:16px">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="f-label">Label Badge</label>
                        <input type="text" name="tentang_label" class="f-input" value="{{ old('tentang_label', $portal->tentang_label) }}" placeholder="Profil Desa">
                    </div>
                    <div>
                        <label class="f-label">Judul Seksi Tentang Desa</label>
                        <input type="text" name="tentang_judul" class="f-input" value="{{ old('tentang_judul', $portal->tentang_judul) }}" placeholder="Tentang Desa">
                    </div>
                    <div>
                        <label class="f-label">Gambar / Ikon Kiri <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(PNG/JPG/WEBP, maks 2MB)</span></label>
                        <input type="file" name="tentang_gambar" accept="image/png,image/jpeg,image/jpg,image/webp" class="f-input" style="padding:6px 10px">
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;flex-wrap:wrap">
                    <img src="{{ $portal->tentang_gambar_url }}" alt="Preview Tentang Desa" style="width:68px;height:68px;object-fit:{{ $portal->tentang_gambar ? 'cover' : 'contain' }};border-radius:8px;background:#fff;border:1px solid #e5e7eb;padding:4px">
                    <div style="flex:1;min-width:200px">
                        <p style="font-size:.8rem;font-weight:700;color:#111827">
                            {{ $portal->tentang_gambar ? 'Menggunakan gambar kustom' : 'Menggunakan ikon default gedung desa' }}
                        </p>
                        <p style="font-size:.73rem;color:#6b7280;margin-top:2px">Upload gambar baru untuk mengganti tampilan sisi kiri section Tentang Desa.</p>
                        @if($portal->tentang_gambar)
                            <label style="display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-size:.75rem;font-weight:600;color:#b91c1c;cursor:pointer">
                                <input type="checkbox" name="hapus_tentang_gambar" value="1">
                                Hapus gambar kustom dan kembalikan ke ikon default
                            </label>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <label class="f-label">Konten Kolom Kiri</label>
                        <textarea name="tentang_konten_kiri" rows="5" class="f-input" style="resize:vertical">{{ old('tentang_konten_kiri', $portal->tentang_konten_kiri) }}</textarea>
                        <p style="font-size:.72rem;color:#9ca3af;margin-top:4px">Pisahkan antar paragraf dengan satu baris kosong.</p>
                    </div>
                    <div>
                        <label class="f-label">Konten Kolom Kanan</label>
                        <textarea name="tentang_konten_kanan" rows="5" class="f-input" style="resize:vertical">{{ old('tentang_konten_kanan', $portal->tentang_konten_kanan) }}</textarea>
                        <p style="font-size:.72rem;color:#9ca3af;margin-top:4px">Pisahkan antar paragraf dengan satu baris kosong.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Struktur Organisasi Pemerintah Desa (Pengaturan Header Seksi) --}}
        <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07);margin-bottom:20px">
            <div class="g-card-header">
                <div>
                    <h3>Seksi Struktur Organisasi Pemerintah Desa</h3>
                    <p>Pengaturan tampilan judul bagan struktur organisasi (data perangkat dikelola di tabel di bawah)</p>
                </div>
                <div style="display:flex;align-items:center;gap:14px">
                    <label style="display:flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;color:#86efac;cursor:pointer">
                        <input type="hidden" name="struktur_present" value="1">
                        <input type="checkbox" name="struktur_aktif" value="1" {{ old('struktur_aktif', $portal->struktur_aktif) ? 'checked' : '' }}>
                        Tampilkan Seksi Ini
                    </label>
                    <a href="#kelola-perangkat" class="btn btn-sm btn-yellow">Kelola Perangkat ({{ $perangkatList->count() }})</a>
                </div>
            </div>
            <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <label class="f-label">Label Badge</label>
                        <input type="text" name="struktur_label" class="f-input" value="{{ old('struktur_label', $portal->struktur_label) }}" placeholder="Tata Kelola Pemerintahan">
                    </div>
                    <div>
                        <label class="f-label">Judul Seksi Struktur Organisasi</label>
                        <input type="text" name="struktur_judul" class="f-input" value="{{ old('struktur_judul', $portal->struktur_judul) }}" placeholder="Struktur Organisasi Pemerintah Desa">
                    </div>
                </div>
                <div>
                    <label class="f-label">Subjudul Seksi Struktur Organisasi</label>
                    <input type="text" name="struktur_subjudul" class="f-input" value="{{ old('struktur_subjudul', $portal->struktur_subjudul) }}">
                </div>
            </div>
        </div>

        {{-- 4. Jenis Surat (Otomatis dari Template Surat) --}}
        <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07);margin-bottom:20px">
            <div class="g-card-header">
                <div>
                    <h3>Seksi Jenis Layanan Surat (Otomatis dari Template Surat)</h3>
                    <p>Menampilkan 3 kartu pertama saat dibuka + tombol &ldquo;Lihat Lebih Banyak&rdquo; untuk {{ $activeTemplates->count() }} template aktif (dari {{ $totalTemplates }} total)</p>
                </div>
                <div style="display:flex;align-items:center;gap:14px">
                    <label style="display:flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;color:#86efac;cursor:pointer">
                        <input type="checkbox" name="layanan_aktif" value="1" {{ old('layanan_aktif', $portal->layanan_aktif) ? 'checked' : '' }}>
                        Tampilkan Seksi Ini
                    </label>
                    <a href="{{ route('admin.template_surat.index') }}" class="btn btn-sm btn-yellow">Lihat Template Surat</a>
                </div>
            </div>
            <div style="padding:20px">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4" style="margin-bottom:18px">
                    <div>
                        <label class="f-label">Judul Seksi Jenis Surat <span style="color:#dc2626">*</span></label>
                        <input type="text" name="layanan_judul" class="f-input" value="{{ old('layanan_judul', $portal->layanan_judul) }}" required>
                    </div>
                    <div>
                        <label class="f-label">Subjudul Seksi Jenis Surat</label>
                        <input type="text" name="layanan_subjudul" class="f-input" value="{{ old('layanan_subjudul', $portal->layanan_subjudul) }}">
                    </div>
                </div>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px">
                    <p style="font-size:.75rem;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.05em">
                        Preview Kartu Layanan yang Tampil di Portal ({{ $activeTemplates->count() }} Template Aktif)
                    </p>
                    @if($activeTemplates->isEmpty())
                        <p style="font-size:.82rem;color:#94a3b8;font-style:italic">Belum ada Template Surat aktif. Tambahkan template di menu Template Surat agar kartu jenis surat muncul di portal.</p>
                    @else
                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px">
                            @foreach($activeTemplates as $tpl)
                                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px">
                                    <span style="display:inline-block;font-size:.65rem;font-weight:700;color:#15803d;background:#dcfce7;padding:2px 8px;border-radius:99px;text-transform:uppercase">
                                        {{ $tpl->jenisSurat->kode_surat ?? 'SURAT' }}
                                    </span>
                                    <p style="font-size:.82rem;font-weight:700;color:#111827;margin-top:6px">
                                        {{ $tpl->nama_surat ?: ($tpl->jenisSurat->nama_surat ?? $tpl->judul_surat) }}
                                    </p>
                                    <p style="font-size:.72rem;color:#6b7280;margin-top:3px;line-height:1.4">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($tpl->keterangan ?: 'Layanan pembuatan surat desa.'), 75) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- 5. Cara Pengajuan Surat & Footer Portal --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5" style="margin-bottom:20px">
            <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
                <div class="g-card-header">
                    <div>
                        <h3>Seksi Cara Pengajuan Surat</h3>
                        <p>4 langkah alur pengajuan surat di bagian bawah portal</p>
                    </div>
                    <label style="display:flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;color:#86efac;cursor:pointer">
                        <input type="hidden" name="cara_present" value="1">
                        <input type="checkbox" name="cara_aktif" value="1" {{ old('cara_aktif', $portal->cara_aktif) ? 'checked' : '' }}>
                        Tampilkan
                    </label>
                </div>
                <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="f-label">Judul Seksi Cara Pengajuan</label>
                        <input type="text" name="cara_judul" class="f-input" value="{{ old('cara_judul', $portal->cara_judul) }}" placeholder="Cara Pengajuan Surat">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($portal->getCaraLangkahList() as $idx => $stepItem)
                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px;display:flex;flex-direction:column;gap:8px">
                                <span class="badge-green" style="align-self:flex-start">Langkah {{ $idx + 1 }}</span>
                                <div>
                                    <label class="f-label">Judul Langkah</label>
                                    <input type="text" name="cara_langkah[{{ $idx }}][title]" class="f-input" value="{{ old("cara_langkah.{$idx}.title", $stepItem['title']) }}">
                                </div>
                                <div>
                                    <label class="f-label">Deskripsi</label>
                                    <textarea name="cara_langkah[{{ $idx }}][desc]" rows="2" class="f-input" style="resize:vertical">{{ old("cara_langkah.{$idx}.desc", $stepItem['desc']) }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
                <div class="g-card-header">
                    <div>
                        <h3>Footer Portal</h3>
                        <p>Informasi kantor &amp; hak cipta di bagian bawah portal</p>
                    </div>
                    <label style="display:flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;color:#86efac;cursor:pointer">
                        <input type="checkbox" name="footer_aktif" value="1" {{ old('footer_aktif', $portal->footer_aktif) ? 'checked' : '' }}>
                        Tampilkan
                    </label>
                </div>
                <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="f-label">Nama Kantor / Instansi Footer <span style="color:#dc2626">*</span></label>
                        <input type="text" name="footer_nama" class="f-input" value="{{ old('footer_nama', $portal->footer_nama) }}" required>
                    </div>
                    <div>
                        <label class="f-label">Alamat Footer</label>
                        <input type="text" name="footer_alamat" class="f-input" value="{{ old('footer_alamat', $portal->footer_alamat) }}">
                    </div>
                    <div>
                        <label class="f-label">Teks Copyright</label>
                        <input type="text" name="footer_copyright" class="f-input" value="{{ old('footer_copyright', $portal->footer_copyright) }}">
                        <p style="font-size:.72rem;color:#9ca3af;margin-top:4px">Tahun (&copy; {{ date('Y') }}) ditambahkan otomatis di depan teks.</p>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-bottom:28px">
            <button type="submit" class="btn btn-primary" style="padding:11px 24px">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Konfigurasi Portal
            </button>
        </div>
    </form>

    {{-- 6. Kelola Perangkat Desa (Bagan Struktur Organisasi) --}}
    <div id="kelola-perangkat" class="g-card" style="box-shadow:0 1px 4px rgba(0,0,0,.07)">
        <div class="g-card-header">
            <div>
                <h3>Kelola Perangkat Desa (Struktur Organisasi)</h3>
                <p>Atur jabatan, nama pegawai, NIPD, foto profil, urutan, dan status tampil pada bagan organisasi portal</p>
            </div>
            <button type="button" class="btn btn-sm btn-yellow" onclick="openAddPerangkatModal()">
                + Tambah Perangkat Desa
            </button>
        </div>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Kelompok</th>
                        <th>Jabatan &amp; Wilayah</th>
                        <th>Nama Pegawai</th>
                        <th>Akun Login</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perangkatList as $perangkat)
                        <tr>
                            <td>
                                @if($perangkat->foto_url)
                                    <img src="{{ $perangkat->foto_url }}" alt="{{ $perangkat->nama_pegawai ?: $perangkat->jabatan }}" style="width:38px;height:38px;border-radius:999px;object-fit:cover;border:2px solid #bbf7d0">
                                @else
                                    <div style="width:38px;height:38px;border-radius:999px;background:#f0fdf4;border:1.5px solid #bbf7d0;display:flex;align-items:center;justify-content:center;color:#15803d">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $perangkat->kelompok === 'pimpinan' ? 'badge-yellow' : 'badge-green' }}">
                                    {{ $perangkat->kelompok_label }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight:700;color:#111827">{{ $perangkat->jabatan }}</div>
                                @if($perangkat->wilayah)
                                    <div style="font-size:.72rem;color:#6b7280">{{ $perangkat->wilayah }}</div>
                                @endif
                            </td>
                            <td>
                                @if($perangkat->nama_pegawai)
                                    <div style="font-weight:600;color:#166534">{{ $perangkat->nama_pegawai }}</div>
                                    @if($perangkat->nipd)
                                        <div style="font-size:.72rem;color:#6b7280">NIPD. {{ $perangkat->nipd }}</div>
                                    @endif
                                @else
                                    <span style="color:#9ca3af;font-style:italic;font-size:.78rem">Belum diisi</span>
                                @endif
                            </td>
                            <td>
                                @php $akunLogin = $perangkat->users->first(); @endphp
                                @if($akunLogin)
                                    <span style="font-size:.75rem;font-weight:600;color:#0f766e">{{ $akunLogin->email }}</span>
                                @else
                                    <span style="font-size:.74rem;color:#94a3b8">Belum tertaut</span>
                                @endif
                            </td>
                            <td>{{ $perangkat->urutan }}</td>
                            <td>
                                @if($perangkat->aktif)
                                    <span class="badge-green">Aktif</span>
                                @else
                                    <span class="badge-gray">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap">
                                @php
                                    $perangkatPayload = [
                                        'id'           => $perangkat->id_perangkat,
                                        'kelompok'     => $perangkat->kelompok,
                                        'jabatan'      => $perangkat->jabatan,
                                        'wilayah'      => $perangkat->wilayah,
                                        'nama_pegawai' => $perangkat->nama_pegawai,
                                        'nipd'         => $perangkat->nipd,
                                        'urutan'       => $perangkat->urutan,
                                        'aktif'        => $perangkat->aktif,
                                        'foto_url'     => $perangkat->foto_url,
                                    ];
                                @endphp
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline"
                                    onclick="openEditPerangkatModal({{ \Illuminate\Support\Js::from($perangkatPayload) }})"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('admin.portal_setting.perangkat.destroy', $perangkat->id_perangkat) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus jabatan {{ addslashes($perangkat->jabatan) }} dari struktur organisasi?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;color:#9ca3af;padding:24px">
                                Belum ada data perangkat desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah / Edit Perangkat Desa --}}
    <div id="perangkat-modal" style="display:none;position:fixed;inset:0;z-index:80;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:16px">
        <div class="g-card" style="width:100%;max-width:540px;max-height:92vh;overflow-y:auto">
            <div class="g-card-header">
                <div>
                    <h3 id="perangkat-modal-title">Tambah Perangkat Desa</h3>
                    <p>Isi data jabatan dan identitas pegawai untuk ditampilkan di bagan struktur</p>
                </div>
                <button type="button" onclick="closePerangkatModal()" style="color:#fff;font-size:1.25rem;font-weight:700;background:transparent;border:none;cursor:pointer;line-height:1">&times;</button>
            </div>
            <form id="perangkat-modal-form" method="POST" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px">
                @csrf
                <input type="hidden" name="_method" id="perangkat-modal-method" value="POST">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <label class="f-label">Kelompok Jabatan <span style="color:#dc2626">*</span></label>
                        <select name="kelompok" id="perangkat-kelompok" class="f-input" required>
                            <option value="pimpinan">Pimpinan (Kepala Desa)</option>
                            <option value="sekretariat">Sekretariat Desa (Sekdes)</option>
                            <option value="staf">Staf Desa</option>
                        </select>
                    </div>
                    <div>
                        <label class="f-label">Urutan Tampil</label>
                        <input type="number" name="urutan" id="perangkat-urutan" class="f-input" min="0" max="999" value="1">
                    </div>
                </div>

                <div>
                    <label class="f-label">Nama Jabatan <span style="color:#dc2626">*</span></label>
                    <input type="text" name="jabatan" id="perangkat-jabatan" class="f-input" required placeholder="Contoh: Staf Desa">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div>
                        <label class="f-label">Nama Pegawai</label>
                        <input type="text" name="nama_pegawai" id="perangkat-nama" class="f-input" placeholder="Kosongkan jika belum diisi">
                    </div>
                    <div>
                        <label class="f-label">NIPD (Opsional)</label>
                        <input type="text" name="nipd" id="perangkat-nipd" class="f-input" placeholder="Nomor Induk Pegawai Desa">
                    </div>
                </div>

                <div>
                    <label class="f-label">Foto Profil <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(PNG/JPG/WEBP, maks 2MB)</span></label>
                    <div id="perangkat-foto-preview-wrap" style="display:none;margin-bottom:8px;align-items:center;gap:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:8px 10px">
                        <img id="perangkat-foto-preview" src="" alt="Preview Foto" style="width:48px;height:48px;border-radius:999px;object-fit:cover;border:1px solid #86efac">
                        <label style="display:flex;align-items:center;gap:6px;font-size:.75rem;font-weight:600;color:#b91c1c;cursor:pointer">
                            <input type="checkbox" name="hapus_foto" id="perangkat-hapus-foto" value="1">
                            Hapus foto profil saat ini
                        </label>
                    </div>
                    <input type="file" name="foto" id="perangkat-foto" accept="image/png,image/jpeg,image/jpg,image/webp" class="f-input" style="padding:6px 10px">
                </div>

                <label style="display:flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:#166534;cursor:pointer">
                    <input type="checkbox" name="aktif" id="perangkat-aktif" value="1" checked>
                    Tampilkan jabatan ini di portal publik
                </label>

                <div style="display:flex;justify-content:flex-end;gap:8px;padding-top:6px">
                    <button type="button" class="btn btn-secondary" onclick="closePerangkatModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perangkat</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const perangkatModal = document.getElementById('perangkat-modal');
        const perangkatForm = document.getElementById('perangkat-modal-form');
        const perangkatMethod = document.getElementById('perangkat-modal-method');
        const perangkatTitle = document.getElementById('perangkat-modal-title');
        const storeUrl = @json(route('admin.portal_setting.perangkat.store'));
        const updateBaseUrl = @json(url('/admin/portal_setting/perangkat'));

        function openAddPerangkatModal() {
            perangkatTitle.textContent = 'Tambah Perangkat Desa';
            perangkatForm.action = storeUrl;
            perangkatMethod.value = 'POST';
            document.getElementById('perangkat-kelompok').value = 'staf';
            document.getElementById('perangkat-urutan').value = 1;
            document.getElementById('perangkat-jabatan').value = '';
            document.getElementById('perangkat-nama').value = '';
            document.getElementById('perangkat-nipd').value = '';
            document.getElementById('perangkat-foto').value = '';
            document.getElementById('perangkat-hapus-foto').checked = false;
            document.getElementById('perangkat-aktif').checked = true;
            document.getElementById('perangkat-foto-preview-wrap').style.display = 'none';
            perangkatModal.style.display = 'flex';
        }

        function openEditPerangkatModal(item) {
            perangkatTitle.textContent = 'Edit Perangkat Desa';
            perangkatForm.action = updateBaseUrl + '/' + item.id;
            perangkatMethod.value = 'PATCH';
            document.getElementById('perangkat-kelompok').value = item.kelompok || 'staf';
            document.getElementById('perangkat-urutan').value = item.urutan ?? 1;
            document.getElementById('perangkat-jabatan').value = item.jabatan || '';
            document.getElementById('perangkat-nama').value = item.nama_pegawai || '';
            document.getElementById('perangkat-nipd').value = item.nipd || '';
            document.getElementById('perangkat-foto').value = '';
            document.getElementById('perangkat-hapus-foto').checked = false;
            document.getElementById('perangkat-aktif').checked = Boolean(item.aktif);

            const previewWrap = document.getElementById('perangkat-foto-preview-wrap');
            const previewImg = document.getElementById('perangkat-foto-preview');
            if (item.foto_url) {
                previewImg.src = item.foto_url;
                previewWrap.style.display = 'flex';
            } else {
                previewWrap.style.display = 'none';
            }

            perangkatModal.style.display = 'flex';
        }

        function closePerangkatModal() {
            perangkatModal.style.display = 'none';
        }

        perangkatModal.addEventListener('click', function (e) {
            if (e.target === perangkatModal) {
                closePerangkatModal();
            }
        });
    </script>
</x-app-layout>
