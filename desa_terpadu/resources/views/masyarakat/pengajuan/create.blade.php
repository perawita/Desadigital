<x-app-layout>
    <x-slot name="header">Pengajuan Surat</x-slot>

    <div class="pengajuan-page">
    {{-- Page header --}}
    <header class="pengajuan-hero">
        <div class="pengajuan-hero-content">
            <div>
                <h2 style="color:#fff;font-size:1.3rem;font-weight:800;display:flex;align-items:center;gap:8px">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Pengajuan Surat
                </h2>
                <p class="pengajuan-hero-description">Pilih jenis surat, periksa data, lalu lengkapi persyaratannya.</p>
            </div>
            <nav aria-label="Breadcrumb" class="pengajuan-breadcrumb">
                <ol>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page">Pengajuan</li>
                </ol>
            </nav>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('error'))
        <div role="alert" aria-live="assertive" style="background:#fef2f2;border:1.5px solid #fca5a5;border-radius:10px;padding:14px 18px;margin-bottom:16px;display:flex;align-items:flex-start;gap:12px">
            <svg width="18" height="18" fill="none" stroke="#dc2626" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <p style="font-weight:700;color:#b91c1c;font-size:.82rem">Pengajuan Ditolak</p>
                <p style="color:#dc2626;font-size:.78rem;margin-top:2px">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if(!Auth::user()->id_penduduk)
        <div class="g-card" role="status" style="padding:40px;text-align:center">
            <svg width="48" height="48" fill="none" stroke="#d1d5db" stroke-width="1.2" viewBox="0 0 24 24" style="margin:0 auto 12px;display:block" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            <p style="font-weight:700;color:#6b7280;margin-bottom:4px">Akses terbatas</p>
            <p style="font-size:.82rem;color:#9ca3af">Hubungi Admin Desa untuk menautkan akun Anda dengan NIK</p>
        </div>
    @else

    @php
        $p = Auth::user()->penduduk;
        $pAlamat = $p->alamat ?: ($p->alamat_lengkap !== '-' ? $p->alamat_lengkap : '');
        $pTgl = $p->tgl_lahir ? $p->tgl_lahir->format('Y-m-d') : '';
    @endphp

    {{-- BENTO GRID LAYOUT --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- BENTO ROW 1: STATUS KELENGKAPAN & ANGGOTA KELUARGA (1 KK) --}}
        @if(isset($kelengkapan))
            <section class="lg:col-span-12" aria-labelledby="resident-summary-title">
                <header class="pengajuan-section-heading">
                    <div>
                        <h3 id="resident-summary-title">Ringkasan Data Warga</h3>
                        <p>Status kelengkapan data dan anggota keluarga yang terhubung dengan akun Anda.</p>
                    </div>
                </header>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                    <div class="lg:col-span-7 g-card" style="border:1.5px solid {{ $kelengkapan['is_complete'] ? '#86efac' : '#fcd34d' }};background:{{ $kelengkapan['is_complete'] ? '#f0fdf4' : '#fffbeb' }}">
                        <div style="padding:16px 20px">
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                                <div style="display:flex;align-items:center;gap:10px">
                                    <span style="width:28px;height:28px;border-radius:999px;background:{{ $kelengkapan['is_complete'] ? '#16a34a' : '#d97706' }};color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:.82rem" aria-hidden="true">
                                        {{ $kelengkapan['is_complete'] ? '✓' : '!' }}
                                    </span>
                                    <div>
                                        <p style="font-size:.86rem;font-weight:800;color:{{ $kelengkapan['is_complete'] ? '#14532d' : '#92400e' }}">
                                            {{ $kelengkapan['is_complete'] ? 'Data Diri & Keluarga Lengkap' : 'Ada ' . count($kelengkapan['missing_fields']) . ' Data yang Kurang — Periksa Form Konfirmasi' }}
                                        </p>
                                        <p style="font-size:.74rem;color:{{ $kelengkapan['is_complete'] ? '#166534' : '#78350f' }}">
                                            No. KK: <strong style="font-family:monospace">{{ $kelengkapan['no_kk'] ?: 'Belum diisi' }}</strong>
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('warga.profil.index') }}" class="btn btn-secondary btn-sm">Lihat Profil &amp; KK &rarr;</a>
                            </div>
                            @if(!$kelengkapan['is_complete'] && !empty($kelengkapan['missing_fields']))
                                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px">
                                    @foreach($kelengkapan['missing_fields'] as $mf)
                                        <span style="font-size:.7rem;font-weight:700;padding:3px 9px;border-radius:999px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca">
                                            {{ $mf['label'] }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-5 g-card">
                        <div style="padding:12px 16px;background:#0f4c2a;display:flex;align-items:center;justify-content:space-between">
                            <h4 style="color:#fff;font-size:.78rem;font-weight:700">Anggota Keluarga</h4>
                            <span class="badge-yellow" style="font-size:.68rem">{{ $kelengkapan['family_members']->count() }} Orang</span>
                        </div>
                        <div style="padding:12px 16px;max-height:160px;overflow-y:auto">
                            @if($kelengkapan['family_members']->isEmpty())
                                <p style="font-size:.75rem;color:#991b1b">Belum ada anggota keluarga terdaftar dengan No. KK tersebut.</p>
                            @else
                                <ul style="display:flex;flex-wrap:wrap;gap:6px;list-style:none;padding:0;margin:0">
                                    @foreach($kelengkapan['family_members'] as $anggota)
                                        <li style="font-size:.72rem;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:4px 9px;color:#1e293b">
                                            <strong>{{ $anggota->nama }}</strong>
                                            <span>{{ $anggota->status_dalam_keluarga ?: 'Status belum diisi' }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- BENTO KOLOM KIRI: FORM PENGAJUAN --}}
        <div class="lg:col-span-5 flex flex-col gap-4">
            {{-- Pilih Jenis Surat --}}
            <div class="g-card">
                <div style="padding:12px 16px;background:#0f4c2a;border-radius:14px 14px 0 0">
                    <label for="jenis-surat-select" style="color:#fff;font-size:.78rem;font-weight:700">(1) Pilih Jenis Surat</label>
                </div>
                <div style="padding:14px">
                    <select id="jenis-surat-select" class="f-input" style="font-size:.82rem" required aria-describedby="jenis-surat-help">
                        <option value="">&mdash; Pilih Surat &mdash;</option>
                        @foreach($jenisSurats as $j)
                            <option value="{{ $j->id_jenis_surat }}" data-kode="{{ strtoupper($j->kode_surat) }}" {{ old('id_jenis_surat', $selectedJenisSuratId) == $j->id_jenis_surat ? 'selected' : '' }}>
                                {{ $j->nama_surat }}
                            </option>
                        @endforeach
                    </select>
                    <p id="jenis-surat-help" class="pengajuan-help">Pilih jenis surat untuk melihat formulir dan persyaratannya.</p>
                </div>
            </div>

            {{-- Edit Data Surat --}}
            <div class="g-card" id="panel-data" aria-disabled="true" style="opacity:.5;transition:opacity .2s ease">
                <div style="padding:12px 16px;background:#0f4c2a;border-radius:14px 14px 0 0">
                    <h3 id="label-data-utama" style="color:#fff;font-size:.84rem;font-weight:700">(2) Konfirmasi Data KTP/KK</h3>
                </div>
                <fieldset id="data-fields" disabled style="border:0;min-width:0;margin:0;padding:14px;display:flex;flex-direction:column;gap:12px">
                    <legend class="pengajuan-visually-hidden">Data yang akan dicantumkan pada pengajuan</legend>
                    <p id="data-fields-help" class="pengajuan-help">Data diambil dari database warga. Koreksi bila perlu; perubahan hanya tersimpan pada pengajuan ini untuk diverifikasi petugas.</p>

                    <div>
                        <label for="f-nama" class="f-label">Nama</label>
                        <input id="f-nama" class="f-input" type="text" autocomplete="name" value="{{ old('nama', $p->nama) }}" placeholder="Nama lengkap">
                    </div>
                    <div>
                        <label for="f-nik" class="f-label">NIK</label>
                        <input id="f-nik" class="f-input" type="text" inputmode="numeric" maxlength="16" pattern="\d{16}" required aria-describedby="nik-help" value="{{ old('nik', $p->no_nik) }}" placeholder="16 digit NIK">
                        <p id="nik-help" class="pengajuan-help">Masukkan tepat 16 angka.</p>
                    </div>
                    <div>
                        <label for="f-no-kk" class="f-label">Nomor KK <span aria-hidden="true" style="color:#dc2626">*</span></label>
                        <input id="f-no-kk" class="f-input" type="text" inputmode="numeric" maxlength="16" pattern="\d{16}" required aria-describedby="no-kk-help" value="{{ old('no_kk', $p->no_kk) }}" placeholder="16 digit Nomor KK">
                        <p id="no-kk-help" class="pengajuan-help">Masukkan tepat 16 angka.</p>
                    </div>
                    @php $wargaFieldOptions = \App\Models\Penduduk::fieldOptions(); @endphp
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                        <div>
                            <label id="label-f-tempat" for="f-tempat_select" class="f-label">Tempat Lahir</label>
                            <x-warga-select-field id="f-tempat" label-id="label-f-tempat" :value="old('tempat_lahir', $p->tempat_lahir)" :options="$wargaFieldOptions['tempat_lahir']" placeholder="Pilih tempat lahir" custom-placeholder="Ketik kota..." />
                        </div>
                        <div>
                            <label for="f-tgl" class="f-label">Tanggal Lahir</label>
                            <input id="f-tgl" class="f-input" type="date" value="{{ old('tanggal_lahir', $pTgl) }}">
                        </div>
                    </div>
                    <div>
                        <label for="f-gender" class="f-label">Jenis Kelamin</label>
                        <select id="f-gender" class="f-input">
                            <option value="Laki-laki" {{ $p->jenis_kelamin === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $p->jenis_kelamin === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label id="label-f-status-kawin" for="f-status-kawin_select" class="f-label">Status Perkawinan</label>
                        <x-warga-select-field id="f-status-kawin" label-id="label-f-status-kawin" :value="old('status_perkawinan', $p->status_perkawinan ?? 'Belum Kawin')" :options="$wargaFieldOptions['status_perkawinan']" placeholder="Pilih status perkawinan" custom-placeholder="Ketik status perkawinan..." />
                    </div>
                    <div>
                        <label id="label-f-kwn" for="f-kwn_select" class="f-label">Kewarganegaraan</label>
                        <x-warga-select-field id="f-kwn" label-id="label-f-kwn" :value="old('kewarganegaraan', $p->kewarganegaraan ?? 'WNI')" :options="$wargaFieldOptions['kewarganegaraan']" placeholder="Pilih kewarganegaraan" custom-placeholder="Ketik kewarganegaraan..." />
                    </div>
                    <div>
                        <label id="label-f-agama" for="f-agama_select" class="f-label">Agama</label>
                        <x-warga-select-field id="f-agama" label-id="label-f-agama" :value="old('agama', $p->agama)" :options="$wargaFieldOptions['agama']" placeholder="Pilih agama" custom-placeholder="Ketik agama..." />
                    </div>
                    <div>
                        <label id="label-f-pekerjaan" for="f-pekerjaan_select" class="f-label">Pekerjaan</label>
                        <x-warga-select-field id="f-pekerjaan" label-id="label-f-pekerjaan" :value="old('pekerjaan', $p->pekerjaan)" :options="$wargaFieldOptions['pekerjaan']" placeholder="Pilih pekerjaan" custom-placeholder="Ketik pekerjaan..." />
                    </div>
                    <div>
                        <label for="f-alamat" class="f-label">Alamat</label>
                        <textarea id="f-alamat" class="f-input" rows="2" placeholder="Alamat lengkap">{{ old('alamat', $pAlamat) }}</textarea>
                    </div>
                    <div>
                        <label for="f-keperluan" class="f-label">Keperluan / Tujuan <span aria-hidden="true" style="color:#dc2626">*</span></label>
                        <textarea id="f-keperluan" class="f-input" rows="3" placeholder="Jelaskan tujuan pengajuan" minlength="5" required aria-describedby="kep-help kep-counter">{{ old('keperluan') }}</textarea>
                        <div style="display:flex;justify-content:space-between;gap:8px;margin-top:4px">
                            <span id="kep-help" class="pengajuan-help">Minimal 5 karakter.</span>
                            <span id="kep-counter" class="pengajuan-help" aria-live="polite">0 karakter</span>
                        </div>
                    </div>

                    {{-- DATA KEMATIAN KHUSUS SKM --}}
                    <div id="panel-kematian" style="display:none;margin-top:20px;border-top:1px dashed #d1d5db;padding-top:14px">
                        <h4 style="font-size:.82rem;font-weight:700;color:#374151;margin-bottom:10px">Data Kematian</h4>
                        <div style="margin-bottom:8px">
                            <label for="f-kem-nama" class="f-label">Nama Almarhum/ah</label>
                            <input id="f-kem-nama" class="f-input" type="text" placeholder="Nama lengkap">
                        </div>
                        <div style="margin-bottom:8px">
                            <label for="f-kem-tgl-lahir" class="f-label">Tanggal Lahir Almarhum/ah</label>
                            <input id="f-kem-tgl-lahir" class="f-input" type="date">
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px">
                            <div>
                                <label for="f-kem-hari" class="f-label">Hari Meninggal</label>
                                <input id="f-kem-hari" class="f-input" type="text" placeholder="Contoh: Senin">
                            </div>
                            <div>
                                <label for="f-kem-tgl" class="f-label">Tanggal Meninggal</label>
                                <input id="f-kem-tgl" class="f-input" type="date">
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px">
                            <div>
                                <label for="f-kem-jam" class="f-label">Jam Kematian</label>
                                <input id="f-kem-jam" class="f-input" type="text" placeholder="Contoh: 14:30 WITA">
                            </div>
                            <div>
                                <label for="f-kem-tempat" class="f-label">Tempat Meninggal</label>
                                <input id="f-kem-tempat" class="f-input" type="text" placeholder="Contoh: RSUD Dompu">
                            </div>
                        </div>
                        <div style="margin-bottom:8px">
                            <label for="f-kem-sebab" class="f-label">Penyebab Kematian</label>
                            <input id="f-kem-sebab" class="f-input" type="text" placeholder="Contoh: Sakit">
                        </div>
                        <div>
                            <label for="f-pel-hub" class="f-label">Hubungan dengan Pelapor</label>
                            <input id="f-pel-hub" class="f-input" type="text" placeholder="Contoh: Anak / Istri / Suami">
                        </div>
                    </div>
                </fieldset>
            </div>

            {{-- Submit --}}
            <div id="panel-submit" aria-disabled="true" style="opacity:.5;transition:opacity .2s ease">

                <header class="pengajuan-section-heading">
                    <div>
                        <h3 id="upload-step-title">3. Lampiran dan kirim</h3>
                        <p>Periksa persyaratan, tambahkan dokumen bila diminta, lalu kirim pengajuan.</p>
                    </div>
                </header>

                <div id="validation-banner" role="status" aria-live="polite" aria-atomic="true" style="display:none;margin-bottom:12px;border-radius:12px;overflow:hidden;font-size:.84rem"></div>

                <form action="{{ route('pengajuan.store') }}" method="POST" id="form-pengajuan" enctype="multipart/form-data">
                    @csrf

                    <fieldset id="submit-fields" disabled style="border:0;min-width:0;margin:0;padding:0">
                    <legend class="pengajuan-visually-hidden">Lampiran dan kirim pengajuan</legend>
                    <input type="hidden" name="id_jenis_surat"    id="hidden-jenis">
                    <input type="hidden" name="keperluan"         id="hidden-keperluan">
                    <input type="hidden" name="nama"              id="hidden-nama">
                    <input type="hidden" name="nik"               id="hidden-nik">
                    <input type="hidden" name="no_kk"             id="hidden-no-kk">
                    <input type="hidden" name="tempat_lahir"      id="hidden-tempat">
                    <input type="hidden" name="tanggal_lahir"     id="hidden-tgl">
                    <input type="hidden" name="jenis_kelamin"     id="hidden-gender">
                    <input type="hidden" name="status_perkawinan" id="hidden-status-kawin">
                    <input type="hidden" name="kewarganegaraan"   id="hidden-kwn">
                    <input type="hidden" name="agama"             id="hidden-agama">
                    <input type="hidden" name="pekerjaan"         id="hidden-pekerjaan">
                    <input type="hidden" name="alamat"            id="hidden-alamat">

                    <input type="hidden" name="kematian_hari"     id="h-kem-hari">
                    <input type="hidden" name="kematian_tanggal"  id="h-kem-tgl">
                    <input type="hidden" name="kematian_tempat"   id="h-kem-tempat">
                    <input type="hidden" name="kematian_penyebab" id="h-kem-sebab">
                    <input type="hidden" name="kematian_jam"      id="h-kem-jam">
                    <input type="hidden" name="pelapor_hubungan"  id="h-pel-hub">

                    @if($errors->any())
                        <div class="alert-error" role="alert" style="margin-bottom:10px;font-size:.84rem">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div id="client-validation-message" class="pengajuan-feedback pengajuan-feedback--error" role="alert" aria-live="assertive" style="display:none"></div>

                    {{-- Catatan Pelengkapan Data jika ada data kurang --}}
                    @if(isset($kelengkapan) && !$kelengkapan['is_complete'])
                        <div class="g-card" style="margin-bottom:14px;padding:14px;border:1.5px solid #fcd34d;background:#fffbeb">
                            <p style="font-size:.76rem;font-weight:800;color:#92400e;margin-bottom:6px">Laporan Data Kurang (Otomatis Tercatat)</p>
                            <label for="catatan-pelengkapan" class="f-label" style="color:#78350f">Catatan Pelengkapan Data (Opsional)</label>
                            <textarea id="catatan-pelengkapan" name="catatan_pelengkapan" rows="2" class="f-input" placeholder="Tulis keterangan perbaikan data / anggota keluarga...">{{ old('catatan_pelengkapan') }}</textarea>
                        </div>
                    @endif

                    <section class="g-card" aria-labelledby="saved-documents-heading" style="margin-bottom:14px">
                        <div class="g-card-header">
                            <div>
                                <h3 id="saved-documents-heading">Preview Dokumen Tersimpan</h3>
                                <p>Dokumen sebelumnya dimuat otomatis dari pengajuan atau laporan data Anda</p>
                            </div>
                        </div>
                        <div style="padding:14px">
                            @if($previousDocuments->isNotEmpty())
                                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px">
                                    @foreach($previousDocuments as $document)
                                        @if($document['is_image'])
                                            <button type="button" data-existing-image-preview data-image-url="{{ $document['url'] }}" data-image-name="{{ $document['name'] }}" aria-label="Lihat {{ $document['name'] }}" style="border:1px solid #e5e7eb;border-radius:8px;padding:8px;background:#f9fafb;text-align:left;cursor:zoom-in">
                                                <img src="{{ $document['url'] }}" alt="{{ $document['name'] }}" style="width:100%;height:90px;object-fit:cover;border-radius:5px;background:#fff">
                                                <span style="display:block;font-size:.66rem;color:#374151;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:5px">{{ $document['name'] }}</span>
                                            </button>
                                        @else
                                            <a href="{{ $document['url'] }}" target="_blank" rel="noopener noreferrer" style="border:1px solid #e5e7eb;border-radius:8px;padding:10px;background:#f9fafb;text-align:center;text-decoration:none;color:#374151">
                                                <span style="display:block;font-size:1.5rem;color:#15803d">{{ $document['extension'] === 'zip' ? 'ZIP' : 'PDF' }}</span>
                                                <span style="display:block;font-size:.66rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $document['name'] }}</span>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                                <p style="font-size:.66rem;color:#6b7280;margin-top:7px">Klik gambar untuk melihat lebih besar.</p>
                            @else
                                <p style="font-size:.72rem;color:#9ca3af">Belum ada dokumen gambar atau lampiran yang tersimpan sebelumnya.</p>
                            @endif

                            <div id="selected-documents-section" aria-live="polite" style="display:none;margin-top:14px;padding-top:12px;border-top:1px solid #e5e7eb">
                                <p style="font-size:.76rem;font-weight:700;color:#374151;margin-bottom:8px">Dokumen yang Akan Diunggah</p>
                                <div id="file-list" role="list" aria-label="Dokumen yang dipilih" style="display:flex;flex-direction:column;gap:6px"></div>
                            </div>
                        </div>
                    </section>

                    <section class="g-card" aria-labelledby="upload-heading" style="margin-bottom:16px;padding:14px;background:#f9fafb">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:6px">
                            <h3 id="upload-heading" style="font-size:.9rem;font-weight:700;color:#1f2937">Lampiran Persyaratan</h3>
                            <span id="upload-requirement-status" class="badge-gray" role="status" aria-live="polite">Pilih jenis surat</span>
                        </div>
                        <p id="upload-help" class="pengajuan-help">KTP/KK dikonfirmasi melalui data di atas. Unggah lampiran lain jika menjadi persyaratan surat.</p>
                        <div id="syarat-container" role="status" aria-live="polite" style="font-size:.82rem;color:#4b5563;margin-bottom:12px;line-height:1.5">
                            Pilih jenis surat untuk melihat persyaratan.
                        </div>

                        <div id="upload-area" role="button" tabindex="-1" aria-disabled="true" aria-labelledby="upload-action-title" aria-describedby="upload-guidance upload-help upload-requirement-status syarat-container file-errors" style="border:2px dashed #9ca3af;border-radius:12px;padding:20px;background:#fff;transition:border-color .15s,background-color .15s;text-align:center">
                            <div style="pointer-events:none;margin-bottom:10px">
                                <svg width="32" height="32" fill="none" stroke="#6b7280" viewBox="0 0 24 24" style="margin:0 auto 6px;display:block" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p id="upload-action-title" style="font-size:.88rem;font-weight:700;color:#1f2937;margin:0">Pilih atau seret berkas ke sini</p>
                                <p id="upload-guidance" class="pengajuan-help">
                                    Format: <strong>PDF, JPG, JPEG, PNG</strong> &bull; Maks. <strong>5MB</strong> per berkas &bull; Maks. <strong>5 berkas</strong>
                                </p>
                                <p class="pengajuan-help">Pilih gambar untuk melihat pratinjau sebelum dikirim.</p>
                            </div>

                            <div style="pointer-events:none">
                                <span style="display:inline-flex;align-items:center;gap:6px;background:#15803d;color:#fff;border-radius:8px;padding:6px 14px;font-size:.72rem;font-weight:700">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                    Pilih Berkas
                                </span>
                            </div>
                            <input type="file" id="f-file-syarat-trigger" accept=".pdf,.jpg,.jpeg,.png" style="display:none" multiple>
                            <input type="file" id="f-file-syarat" name="file_persyaratan[]" accept=".pdf,.jpg,.jpeg,.png" style="display:none" multiple>

                            <p id="file-counter" role="status" aria-live="polite" style="font-size:.72rem;color:#4b5563;margin-top:10px;display:none">
                                <span id="file-count">0</span> berkas dipilih &bull; Total: <span id="file-size-total">0 KB</span>
                            </p>
                        </div>
                    </section>

                    <dialog id="upload-image-preview-dialog" aria-labelledby="upload-image-preview-title" style="border:0;padding:0;background:transparent;max-width:92vw;max-height:92vh;overflow:visible">
                        <div style="background:#111827;border-radius:12px;padding:12px;box-shadow:0 20px 50px rgba(0,0,0,.4)">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px">
                                <p id="upload-image-preview-title" style="color:#fff;font-size:.9rem;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">Preview gambar</p>
                                <button type="button" id="upload-image-preview-close" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;flex-shrink:0" aria-label="Tutup pratinjau gambar">Tutup</button>
                            </div>
                            <img id="upload-image-preview-img" src="" alt="" style="display:block;max-width:88vw;max-height:78vh;object-fit:contain;margin:0 auto;border-radius:6px">
                        </div>
                    </dialog>

                    <button type="submit" class="btn btn-primary" disabled style="width:100%;justify-content:center;padding:11px">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Kirim Permohonan
                    </button>
                    </fieldset>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:8px">Batal</a>
                </form>
            </div>

        </div>

        {{-- BENTO KOLOM KANAN: LIVE PREVIEW SURAT --}}
        <div class="lg:col-span-7 lg:sticky lg:top-6">
            <div style="max-width:460px;margin:0 auto 16px">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 4px;border-bottom:1px solid #c2c7d1">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:38px;height:38px;border-radius:10px;background:#0f4c2a;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 11H8a4 4 0 100-8h6z"/></svg>
                        </div>
                        <div>
                            <h3 style="font-size:.92rem;font-weight:700;color:#191c1f">Data Warga</h3>
                            <p style="font-size:.68rem;color:#42474f">Preview pengajuan • simulasi</p>
                        </div>
                    </div>
                    <span style="display:inline-flex;align-items:center;gap:5px;padding:5px 9px;border-radius:999px;background:#ffdad6;color:#93000a;font-size:.62rem;font-weight:700;white-space:nowrap">
                        Bukan Dokumen Resmi
                    </span>
                </div>

                <div style="padding:14px 0">
                    <section id="preview-panel-ktp" role="tabpanel" aria-labelledby="preview-tab-ktp">
                        <div style="margin-bottom:12px">
                            <h4 style="font-size:1rem;font-weight:700;color:#191c1f">Preview Data Diri</h4>
                            <p style="font-size:.7rem;color:#42474f">Ringkasan data yang digunakan dalam pengajuan</p>
                        </div>

                        <article style="padding:16px;border-radius:20px;background:linear-gradient(135deg,#0f4c2a 0%,#15803d 100%);color:#fff;display:flex;flex-direction:column;gap:12px;box-shadow:0 4px 14px rgba(15,76,42,.16)">
                            <header style="display:flex;align-items:center;gap:12px">
                                <div style="width:54px;height:54px;border:1px solid #dcfce7;border-radius:10px;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <svg width="28" height="28" fill="none" stroke="#dcfce7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/></svg>
                                </div>
                                <div style="min-width:0">
                                    <p style="font-size:.65rem;font-weight:700;letter-spacing:.06em;color:#dcfce7">PREVIEW DATA WARGA</p>
                                    <p id="preview-data-nama" style="font-size:1.08rem;font-weight:700;overflow-wrap:anywhere">{{ old('nama', $p->nama) ?: '—' }}</p>
                                    <p style="font-size:.72rem;color:#dcfce7;overflow-wrap:anywhere">
                                        <span id="preview-data-tempat">{{ old('tempat_lahir', $p->tempat_lahir) ?: '—' }}</span>,
                                        <span id="preview-data-tanggal">{{ old('tanggal_lahir', $pTgl) ? \Carbon\Carbon::parse(old('tanggal_lahir', $pTgl))->translatedFormat('d F Y') : '—' }}</span>
                                    </p>
                                </div>
                            </header>

                            <div style="padding:12px 14px;border-radius:12px;background:#14532d;display:flex;flex-direction:column;gap:4px">
                                <p style="font-size:.68rem;font-weight:600;color:#dcfce7">NIK</p>
                                <p id="preview-data-nik" style="font-family:monospace;font-size:1rem;font-weight:600;letter-spacing:.04em;overflow-wrap:anywhere">{{ old('nik', $p->no_nik) ?: '—' }}</p>
                            </div>

                        </article>

                        <section style="margin-top:12px;padding:16px;border:1px solid #c2c7d1;border-radius:16px;background:#fff;display:flex;flex-direction:column;gap:14px">
                            <header style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                                <h4 style="font-size:.86rem;font-weight:700;color:#191c1f">Data Pribadi</h4>
                                <svg width="20" height="20" fill="none" stroke="#15803d" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/></svg>
                            </header>
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
                                @foreach([
                                    'Nomor KK' => ['id' => 'preview-data-no-kk', 'value' => old('no_kk', $p->no_kk)],
                                    'Jenis Kelamin' => ['id' => 'preview-data-gender', 'value' => old('jenis_kelamin', $p->jenis_kelamin)],
                                    'Gol. Darah' => ['id' => null, 'value' => $p->golongan_darah],
                                    'Status Kawin' => ['id' => 'preview-data-status-kawin', 'value' => old('status_perkawinan', $p->status_perkawinan)],
                                    'Agama' => ['id' => 'preview-data-agama', 'value' => old('agama', $p->agama)],
                                    'Kewarganegaraan' => ['id' => 'preview-data-kewarganegaraan', 'value' => old('kewarganegaraan', $p->kewarganegaraan ?? 'WNI')],
                                    'Pekerjaan' => ['id' => 'preview-data-pekerjaan', 'value' => old('pekerjaan', $p->pekerjaan)],
                                ] as $label => $field)
                                    <div style="min-width:0;display:flex;flex-direction:column;gap:4px">
                                        <p style="font-size:.67rem;font-weight:600;color:#42474f">{{ $label }}</p>
                                        <p @if($field['id']) id="{{ $field['id'] }}" @endif style="font-size:.78rem;color:#191c1f;overflow-wrap:anywhere">{{ $field['value'] ?: '—' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <section style="margin-top:12px;padding:16px;border:1px solid #c2c7d1;border-radius:16px;background:#fff;display:flex;flex-direction:column;gap:14px">
                            <header style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                                <h4 style="font-size:.86rem;font-weight:700;color:#191c1f">Alamat Domisili</h4>
                                <svg width="20" height="20" fill="none" stroke="#15803d" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            </header>
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
                                <div style="grid-column:1 / -1;min-width:0">
                                    <p style="font-size:.67rem;font-weight:600;color:#42474f">Alamat Lengkap</p>
                                    <p id="preview-data-alamat" style="font-size:.78rem;color:#191c1f;overflow-wrap:anywhere">{{ old('alamat', $pAlamat) ?: '—' }}</p>
                                </div>
                                @foreach([
                                    'Dusun' => $p->dusun,
                                    'Desa' => $p->desa,
                                    'Kecamatan' => $p->kecamatan,
                                ] as $label => $value)
                                    <div style="min-width:0">
                                        <p style="font-size:.67rem;font-weight:600;color:#42474f">{{ $label }}</p>
                                        <p style="font-size:.78rem;color:#191c1f;overflow-wrap:anywhere">{{ $value ?: '—' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    </section>

                    @php
                        $kkHead = $kelengkapan['family_members']->first(
                            fn ($anggota) => strtolower(trim((string) $anggota->status_dalam_keluarga)) === 'kepala keluarga'
                        ) ?? $p;
                    @endphp
                    <section id="preview-panel-kk" role="tabpanel" aria-labelledby="preview-tab-kk" hidden>
                        <div style="margin-bottom:12px">
                            <h4 style="font-size:1rem;font-weight:700;color:#191c1f">Kartu Keluarga</h4>
                            <p style="font-size:.7rem;color:#42474f">Ringkasan anggota keluarga dari data yang tersimpan</p>
                        </div>

                        <article style="padding:16px;border-radius:20px;background:linear-gradient(135deg,#0f4c2a 0%,#15803d 100%);color:#fff;display:flex;flex-direction:column;gap:10px;box-shadow:0 4px 14px rgba(15,76,42,.16)">
                            <header style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                                <div>
                                    <p style="font-size:.65rem;font-weight:700;color:#dcfce7">NOMOR KARTU KELUARGA</p>
                                    <p style="font-family:monospace;font-size:1rem;font-weight:700;letter-spacing:.04em;overflow-wrap:anywhere">{{ $kelengkapan['no_kk'] ?: '—' }}</p>
                                </div>
                                <span style="padding:5px 8px;border-radius:999px;background:#14532d;color:#fff;font-size:.65rem;font-weight:700;white-space:nowrap">
                                    {{ $kelengkapan['family_members']->count() }} Jiwa
                                </span>
                            </header>
                            <div style="height:1px;background:rgba(210,228,255,.25)"></div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                                <div>
                                    <p style="font-size:.65rem;font-weight:600;color:#dcfce7">Warga Terdaftar</p>
                                    <p style="font-size:.76rem;font-weight:700;overflow-wrap:anywhere">{{ $kkHead->nama ?: '—' }}</p>
                                </div>
                                <div>
                                    <p style="font-size:.65rem;font-weight:600;color:#dcfce7">NIK</p>
                                    <p style="font-family:monospace;font-size:.72rem;overflow-wrap:anywhere">{{ $kkHead->no_nik ?: '—' }}</p>
                                </div>
                                <div style="grid-column:1 / -1">
                                    <p style="font-size:.65rem;font-weight:600;color:#dcfce7">Alamat Terdaftar</p>
                                    <p style="font-size:.72rem;overflow-wrap:anywhere">{{ $kkHead->alamat_lengkap !== '-' ? $kkHead->alamat_lengkap : '—' }}</p>
                                </div>

                            </div>
                        </article>

                        <section style="margin-top:12px">
                            <header style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px">
                                <h4 style="font-size:.86rem;font-weight:700;color:#191c1f">Anggota Keluarga</h4>
                                <span style="font-size:.66rem;color:#42474f">Ketuk untuk detail</span>
                            </header>
                            @forelse($kelengkapan['family_members'] as $anggota)
                                @php
                                    $orangTua = collect([$anggota->ayah, $anggota->ibu])->filter()->implode(' / ') ?: '—';
                                @endphp
                                <details @if($loop->first) open @endif style="margin-bottom:8px;border:1px solid #c2c7d1;border-radius:14px;background:#fff;overflow:hidden">
                                    <summary style="padding:12px 14px;cursor:pointer;list-style-position:inside">
                                        <span style="font-size:.8rem;font-weight:600;color:#191c1f">{{ $anggota->nama ?: 'Nama belum diisi' }}</span>
                                        <span style="display:inline-block;margin-left:4px;padding:3px 7px;border-radius:999px;background:#dcfce7;color:#14532d;font-size:.6rem;font-weight:700">{{ $anggota->status_dalam_keluarga ?: 'Status belum diisi' }}</span>
                                        <span style="display:block;margin:5px 0 0 15px;font-family:monospace;font-size:.67rem;color:#42474f">{{ $anggota->no_nik ?: 'NIK belum diisi' }}</span>
                                    </summary>
                                    <div style="padding:10px 14px;background:#f3f3f8;border-top:1px solid #c2c7d1;display:grid;grid-template-columns:1fr 1fr;gap:10px">
                                        @foreach([
                                            'Tempat, Tgl Lahir' => trim(($anggota->tempat_lahir ?: '—') . ', ' . ($anggota->tgl_lahir ? $anggota->tgl_lahir->format('d-m-Y') : '—')),
                                            'Jenis Kelamin' => $anggota->jenis_kelamin,
                                            'Gol. Darah' => $anggota->golongan_darah,
                                            'Pendidikan' => $anggota->pendidikan,
                                            'Pekerjaan' => $anggota->pekerjaan,
                                            'Status Kawin' => $anggota->status_perkawinan,
                                            'Orang Tua' => $orangTua,
                                        ] as $label => $value)
                                            <div style="min-width:0">
                                                <p style="font-size:.63rem;font-weight:600;color:#42474f">{{ $label }}</p>
                                                <p style="font-size:.69rem;color:#191c1f;overflow-wrap:anywhere">{{ $value ?: '—' }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            @empty
                                <div style="padding:14px;border:1px solid #c2c7d1;border-radius:14px;background:#fff">
                                    <p style="font-size:.74rem;color:#42474f">Belum ada anggota keluarga yang tercatat untuk nomor KK ini.</p>
                                </div>
                            @endforelse
                        </section>
                    </section>
                </div>

                <nav aria-label="Pilih preview data" role="tablist" style="display:grid;grid-template-columns:1fr 1fr;gap:6px;padding:6px;border:1px solid #c2c7d1;border-radius:12px;background:#fff">
                    <button id="preview-tab-ktp" type="button" role="tab" aria-controls="preview-panel-ktp" aria-selected="true" data-preview-tab="ktp" style="padding:9px 8px;border:0;border-radius:8px;background:#dcfce7;color:#14532d;font-size:.7rem;font-weight:700;cursor:pointer">
                        Data Diri (KTP)
                    </button>
                    <button id="preview-tab-kk" type="button" role="tab" aria-controls="preview-panel-kk" aria-selected="false" data-preview-tab="kk" style="padding:9px 8px;border:0;border-radius:8px;background:transparent;color:#42474f;font-size:.7rem;font-weight:700;cursor:pointer">
                        Kartu Keluarga
                    </button>
                </nav>

                <p style="margin-top:8px;text-align:center;font-size:.66rem;color:#42474f">
                    Data koreksi hanya tersimpan pada pengajuan ini sampai diverifikasi petugas.
                </p>
            </div>

            <div class="g-card">
                <div class="g-card-header">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div id="live-dot" style="width:9px;height:9px;border-radius:50%;background:#d1d5db;flex-shrink:0"></div>
                        <div>
                            <h3>Preview Surat</h3>
                            <p id="live-label">Pilih jenis surat dahulu</p>
                        </div>
                    </div>
                    <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Live Preview</span>
                </div>
                <div style="padding:10px 18px;background:#f8fafc;border-bottom:1px solid #e2e8f0">
                    <p style="font-size:.72rem;color:#64748b">Data yang diedit di form kiri hanya untuk preview. Pengajuan tetap diverifikasi admin berdasarkan data NIK Anda.</p>
                </div>

            <div class="bg-slate-200/80 p-5 sm:p-7" style="position:relative">
                <div id="preview-paper" style="background:#fff;border:1px solid #e2e8f0;border-radius:4px;padding:48px 56px;box-shadow:0 4px 24px rgba(0,0,0,.12);font-family:'Times New Roman',serif;min-height:600px;position:relative">

                    <div id="preview-placeholder" style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px">
                        <svg width="60" height="60" fill="none" stroke="#e5e7eb" stroke-width="1" viewBox="0 0 24 24" style="margin-bottom:16px"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <p style="font-weight:700;color:#9ca3af;font-size:.95rem;font-family:'Poppins',sans-serif">Preview akan muncul di sini</p>
                        <p style="font-size:.78rem;color:#c0cad7;margin-top:6px;font-family:'Poppins',sans-serif">Pilih jenis surat untuk memulai</p>
                    </div>

                    <div id="preview-content" style="display:none">

                        {{-- KOP --}}
                        <div style="text-align:center;border-bottom:3px solid #000;padding-bottom:12px;margin-bottom:16px">
                            <p style="font-size:11.5pt;font-weight:bold;letter-spacing:.04em">{{ $kop->baris_1 }}</p>
                            <p style="font-size:11pt;font-weight:bold">{{ $kop->baris_2 }}</p>
                            <p style="font-size:14pt;font-weight:bold;text-transform:uppercase;margin-top:2px">{{ $kop->baris_3 }}</p>
                            <p style="font-size:8pt;color:#333;margin-top:5px">{{ $kop->baris_4 }}</p>
                        </div>

                        {{-- Judul --}}
                        <div style="text-align:center;margin:16px 0 20px">
                            <p id="preview-judul" style="font-size:12pt;font-weight:bold;text-decoration:underline;text-transform:uppercase"></p>
                            <div style="font-size:9pt;color:#555;margin-top:5px">
                                Nomor :&nbsp;
                                <span style="border-bottom:1px solid #666;display:inline-block;min-width:140px">&nbsp;</span>
                            </div>
                        </div>

                        {{-- Pembuka --}}
                        <div id="preview-pembuka" style="font-size:10pt;line-height:1.85;color:#111;margin-bottom:10px;text-align:justify"></div>

                        {{-- Tabel Data Masyarakat --}}
                        <table id="preview-data-table" style="display:none;width:100%;font-size:10pt;line-height:1.85;margin:10px 0 10px 16px;border-collapse:collapse">
                            <colgroup><col style="width:200px"><col style="width:16px"><col></colgroup>
                            <tbody>
                                <tr><td style="padding:3px 0;vertical-align:top">Nama</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-nama" style="padding:3px 0;vertical-align:top;font-weight:bold">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">NIK</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-nik" style="padding:3px 0;vertical-align:top">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Tempat / Tanggal Lahir</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-ttl" style="padding:3px 0;vertical-align:top">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Jenis Kelamin</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-jk" style="padding:3px 0;vertical-align:top">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Kewarganegaraan</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-kwn" style="padding:3px 0;vertical-align:top">Indonesia</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Agama</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-agama" style="padding:3px 0;vertical-align:top">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Status Perkawinan</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-status-kawin" style="padding:3px 0;vertical-align:top">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Pekerjaan</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-pekerjaan" style="padding:3px 0;vertical-align:top">-</td></tr>
                                <tr><td style="padding:3px 0;vertical-align:top">Alamat</td><td style="padding:3px 6px;vertical-align:top">:</td><td id="td-alamat" style="padding:3px 0;vertical-align:top">-</td></tr>
                            </tbody>
                        </table>

                        {{-- Penutup --}}
                        <div id="preview-penutup" style="font-size:10pt;line-height:1.85;color:#111;margin-top:10px;text-align:justify"></div>

                        {{-- Tanda Tangan --}}
                        <div style="display:flex;justify-content:flex-end;margin-top:20px">
                            <div style="text-align:center;min-width:200px">
                                <p style="font-size:9.5pt">Karombo, <span id="preview-tanggal"></span></p>
                                <p style="font-size:9.5pt">{{ $ttd->jabatan ?? 'Kepala Desa Karombo' }},</p>
                                <div style="height:70px"></div>
                                <p style="font-size:9.5pt;font-weight:bold;border-bottom:1px solid #000;display:inline-block;padding-bottom:1px">{{ $ttd->nama }}</p>
                                @if($ttd->nipd)
                                    <p style="font-size:8.5pt;margin-top:3px">NIP. {{ $ttd->nipd }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Loading --}}
                    <div id="preview-loading" role="status" aria-live="polite" style="display:none;position:absolute;inset:0;align-items:center;justify-content:center;background:rgba(255,255,255,.9);border-radius:12px">
                        <span class="pengajuan-visually-hidden">Memuat pratinjau surat</span>
                        <svg style="animation:spin 1s linear infinite;color:#166534" width="36" height="36" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle style="opacity:.25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path style="opacity:.75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </div>
                </div>

                {{-- Not found notice --}}
                <div id="preview-notfound" role="status" aria-live="polite" style="display:none;background:#fef9c3;border:1.5px solid #fde68a;border-radius:10px;padding:11px 16px;margin-top:12px;font-size:.82rem;color:#713f12;align-items:center;gap:8px">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20" style="flex-shrink:0" aria-hidden="true"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span id="preview-notfound-message">Template belum tersedia untuk jenis surat ini. Pengajuan tetap bisa dikirim.</span>
                </div>
            </div>
        </div>

    </div>
    @endif
    </div>

    <style>
        .pengajuan-page {
            --pengajuan-green: #0f4c2a;
            max-width: 1440px;
            margin-inline: auto;
        }
        .pengajuan-hero {
            margin-bottom: 20px;
            padding: 22px 24px;
            border-radius: 12px;
            background: var(--pengajuan-green);
            color: #fff;
        }
        .pengajuan-section-heading {
            display: flex;
            align-items: center;
            min-height: 48px;
            margin-bottom: 12px;
            padding-left: 12px;
            border-left: 3px solid #166534;
        }
        .pengajuan-section-heading h3 {
            color: #14532d;
            font-size: .94rem;
            font-weight: 750;
            line-height: 1.35;
        }
        .pengajuan-section-heading p {
            margin-top: 3px;
            color: #475569;
            font-size: .78rem;
            line-height: 1.45;
        }
        .pengajuan-hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .pengajuan-hero-description {
            margin-top: 4px;
            color: #e5f4e9;
            font-size: .88rem;
            line-height: 1.5;
        }
        .pengajuan-breadcrumb ol {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
            color: #e5f4e9;
            font-size: .78rem;
        }
        .pengajuan-breadcrumb a {
            color: #fff;
            text-underline-offset: 3px;
        }
        .pengajuan-help {
            margin-top: 5px;
            color: #475569;
            font-size: .78rem;
            line-height: 1.5;
        }
        .pengajuan-visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .pengajuan-page :focus-visible {
            outline: 3px solid #166534;
            outline-offset: 3px;
        }
        .pengajuan-hero :focus-visible {
            outline-color: #fff;
        }
        .pengajuan-page .f-label {
            margin-bottom: 5px;
            color: #334155;
            font-size: .76rem !important;
            letter-spacing: .01em;
            text-transform: none;
        }
        .pengajuan-page .f-input {
            min-height: 44px;
            font-size: .9rem !important;
        }
        .pengajuan-page textarea.f-input {
            min-height: 88px;
        }
        .pengajuan-page input[aria-invalid="true"],
        .pengajuan-page textarea[aria-invalid="true"],
        .pengajuan-page select[aria-invalid="true"] {
            border-color: #b91c1c;
        }
        #upload-area {
            cursor: pointer;
        }
        #upload-area:focus-visible {
            border-color: #166534 !important;
            background: #f0fdf4 !important;
        }
        #upload-area[aria-disabled="true"] {
            cursor: not-allowed;
        }
        .pengajuan-feedback {
            margin-top: 8px;
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 10px;
        }
        .pengajuan-feedback h4 {
            margin-bottom: 4px;
            font-size: .84rem;
            font-weight: 700;
        }
        .pengajuan-feedback ul {
            margin: 0;
            padding-left: 20px;
        }
        .pengajuan-feedback--error { border-color: #fca5a5; background: #fef2f2; color: #991b1b; }
        .pengajuan-feedback--warning { border-color: #fde68a; background: #fffbeb; color: #92400e; }
        .pengajuan-feedback--info { border-color: #bfdbfe; background: #eff6ff; color: #1e40af; }
        .pengajuan-feedback--success { border-color: #86efac; background: #f0fdf4; color: #166534; }
        #preview-paper {
            box-sizing: border-box;
            width: 100%;
            overflow-wrap: anywhere;
        }
        #preview-data-table {
            table-layout: fixed;
        }
        @media (max-width: 640px) {
            .pengajuan-hero { padding: 18px; }
            .pengajuan-section-heading { min-height: 44px; margin-bottom: 10px; }
            #preview-paper { min-height: 420px !important; padding: 24px 18px !important; }
            #preview-data-table { margin-left: 0 !important; font-size: .78rem !important; }
            #preview-data-table col:first-child { width: 38% !important; }
            #data-fields > div[style*="grid-template-columns:1fr 1fr"],
            #panel-kematian div[style*="grid-template-columns:1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .pengajuan-page *,
            .pengajuan-page *::before,
            .pengajuan-page *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        #upload-image-preview-dialog::backdrop { background: rgba(15, 23, 42, .82); }
        @media (max-width: 1100px) {
            div[style*="grid-template-columns:280px 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
            div[style*="grid-column: 2 / 4"] {
                grid-column: 1 !important;
            }
        }
    </style>

    @if(Auth::user()->id_penduduk)
    <script>
        const TEMPLATE_URL = '{{ url("/pengajuan/template") }}';
        const CHECK_URL    = '{{ url("/pengajuan/check") }}';
        const DEFAULT_NIK  = '{{ $p->no_nik }}';
        const TODAY = new Date().toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });

        const selEl     = document.getElementById('jenis-surat-select');
        const panelData = document.getElementById('panel-data');
        const panelSub  = document.getElementById('panel-submit');
        const dataFields = document.getElementById('data-fields');
        const submitFields = document.getElementById('submit-fields');
        const uploadAreaControl = document.getElementById('upload-area');
        const liveDot   = document.getElementById('live-dot');
        const liveLabel = document.getElementById('live-label');
        const placeholder  = document.getElementById('preview-placeholder');
        const content      = document.getElementById('preview-content');
        const loadingEl    = document.getElementById('preview-loading');
        const notfoundEl   = document.getElementById('preview-notfound');
        const notfoundMessage = document.getElementById('preview-notfound-message');
        const judulEl      = document.getElementById('preview-judul');
        const tanggalEl    = document.getElementById('preview-tanggal');
        const hiddenJenis  = document.getElementById('hidden-jenis');
        const hiddenKep    = document.getElementById('hidden-keperluan');
        const validBanner  = document.getElementById('validation-banner');
        const clientValidationMessage = document.getElementById('client-validation-message');
        const submitBtn    = document.querySelector('#form-pengajuan button[type="submit"]');
        const uploadRequirementStatus = document.getElementById('upload-requirement-status');
        const previewTabButtons = Array.from(document.querySelectorAll('[data-preview-tab]'));

        function activatePreviewTab(tab) {
            previewTabButtons.forEach(function(button) {
                const isActive = button.dataset.previewTab === tab;
                const panel = document.getElementById(`preview-panel-${button.dataset.previewTab}`);
                panel.hidden = !isActive;
                button.setAttribute('aria-selected', isActive ? 'true' : 'false');
                button.style.background = isActive ? '#dcfce7' : 'transparent';
                button.style.color = isActive ? '#14532d' : '#42474f';
            });
        }

        previewTabButtons.forEach(function(button, index) {
            button.addEventListener('click', function() {
                activatePreviewTab(button.dataset.previewTab);
            });
            button.addEventListener('keydown', function(event) {
                let nextIndex = null;
                if (event.key === 'ArrowRight') nextIndex = (index + 1) % previewTabButtons.length;
                if (event.key === 'ArrowLeft') nextIndex = (index - 1 + previewTabButtons.length) % previewTabButtons.length;
                if (event.key === 'Home') nextIndex = 0;
                if (event.key === 'End') nextIndex = previewTabButtons.length - 1;
                if (nextIndex === null) return;

                event.preventDefault();
                const nextButton = previewTabButtons[nextIndex];
                nextButton.focus();
                activatePreviewTab(nextButton.dataset.previewTab);
            });
        });

        let eligibilityValid = false;
        let templateLoaded = false;
        let manualPersyaratanRequired = false;
        let previousWasSkm = false;
        let templateRequestId = 0;
        let eligibilityRequestId = 0;

        const fNama      = document.getElementById('f-nama');
        const fNik       = document.getElementById('f-nik');
        const fTempat    = document.getElementById('f-tempat');
        const fTgl       = document.getElementById('f-tgl');
        const fGender    = document.getElementById('f-gender');
        const fStatusKawin = document.getElementById('f-status-kawin');
        const fKwn       = document.getElementById('f-kwn');
        const fAgama     = document.getElementById('f-agama');
        const fPekerjaan = document.getElementById('f-pekerjaan');
        const fAlamat    = document.getElementById('f-alamat');
        const fNoKk      = document.getElementById('f-no-kk');
        const fKeperluan = document.getElementById('f-keperluan');

        document.getElementById('hidden-status-kawin').value = fStatusKawin?.value || '{{ $p->status_perkawinan ?? "Belum Kawin" }}';
        document.getElementById('hidden-kwn').value = fKwn?.value || '{{ $p->kewarganegaraan ?? "WNI" }}';

        let rawPembuka = '';
        let rawPenutup = '';

        function isSkmSelected() {
            const opt = selEl.options[selEl.selectedIndex];
            return selEl.value == '4' || (opt && opt.dataset.kode === 'SKM');
        }

        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        }

        function replacePlaceholders(html) {
            if (!html) return '';
            const isKematian = isSkmSelected();
            const namaVal = isKematian ? (document.getElementById('f-kem-nama')?.value || '-') : (fNama.value || '-');
            const tglVal = isKematian ? (document.getElementById('f-kem-tgl-lahir')?.value || '') : (fTgl.value || '');
            const replacements = {
                '{$nama}': namaVal,
                '{$nik}': fNik.value || '-',
                '{$tempat_lahir}': fTempat.value || '-',
                '{$tanggal_lahir}': formatDate(tglVal),
                '{$jenis_kelamin}': fGender.value || '-',
                '{$status_perkawinan}': fStatusKawin?.value || '-',
                '{$agama}': fAgama.value || '-',
                '{$pekerjaan}': fPekerjaan.value || '-',
                '{$alamat}': fAlamat.value || '-',
                '{$keperluan}': fKeperluan.value.trim(),
            };

            return Object.entries(replacements).reduce(function(result, entry) {
                const placeholder = entry[0];
                const value = entry[1];
                const safeValue = placeholder === '{$keperluan}' && !value
                    ? '<em style="color:#9ca3af">[Isi keperluan]</em>'
                    : escapeHtml(value || '-');
                return result.replaceAll(placeholder, function() { return safeValue; });
            }, html);
        }

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = String(value);
            return element.innerHTML;
        }

        function renderPreview() {
            const isKematian = isSkmSelected();
            const namaVal = isKematian ? (document.getElementById('f-kem-nama')?.value || '-') : (fNama.value || '-');
            const tglVal = isKematian ? (document.getElementById('f-kem-tgl-lahir')?.value || '') : (fTgl.value || '');

            document.getElementById('preview-data-nama').textContent = fNama.value || '—';
            document.getElementById('preview-data-nik').textContent = fNik.value || '—';
            document.getElementById('preview-data-no-kk').textContent = fNoKk.value || '—';
            document.getElementById('preview-data-tempat').textContent = fTempat.value || '—';
            document.getElementById('preview-data-tanggal').textContent = fTgl.value ? formatDate(fTgl.value) : '—';
            document.getElementById('preview-data-gender').textContent = fGender.value || '—';
            document.getElementById('preview-data-status-kawin').textContent = fStatusKawin?.value || '—';
            document.getElementById('preview-data-kewarganegaraan').textContent = fKwn?.value || '—';
            document.getElementById('preview-data-agama').textContent = fAgama.value || '—';
            document.getElementById('preview-data-pekerjaan').textContent = fPekerjaan.value || '—';
            document.getElementById('preview-data-alamat').textContent = fAlamat.value || '—';

            document.getElementById('td-nama').textContent         = namaVal;
            document.getElementById('td-nik').textContent          = fNik.value || '-';
            document.getElementById('td-ttl').textContent          = (fTempat.value || '-') + ' / ' + (formatDate(tglVal) || '-');
            document.getElementById('td-jk').textContent           = fGender.value || '-';
            document.getElementById('td-kwn').textContent          = (fKwn?.value || 'WNI') === 'WNI' ? 'Indonesia' : fKwn.value;
            document.getElementById('td-agama').textContent        = fAgama.value || '-';
            document.getElementById('td-status-kawin').textContent = fStatusKawin?.value || '-';
            document.getElementById('td-pekerjaan').textContent    = fPekerjaan.value || '-';
            document.getElementById('td-alamat').textContent       = fAlamat.value || '-';

            document.getElementById('preview-pembuka').innerHTML = replacePlaceholders(rawPembuka);
            document.getElementById('preview-penutup').innerHTML = replacePlaceholders(rawPenutup);

            hiddenKep.value = fKeperluan.value;
        }

        function setLoading(on) {
            loadingEl.style.display = on ? 'flex' : 'none';
            document.getElementById('preview-paper').setAttribute('aria-busy', on ? 'true' : 'false');
        }

        function showPlaceholder() {
            placeholder.style.display = 'flex';
            content.style.display = 'none';
            notfoundEl.style.display = 'none';
            liveDot.style.background = '#d1d5db';
            liveLabel.textContent = '— Pilih jenis surat dahulu';
        }

        function enablePanels(on) {
            panelData.style.opacity = on ? '1' : '.4';
            panelSub.style.opacity = on ? '1' : '.4';
            panelData.setAttribute('aria-disabled', on ? 'false' : 'true');
            panelSub.setAttribute('aria-disabled', on ? 'false' : 'true');
            dataFields.disabled = !on;
            submitFields.disabled = !on;
            uploadAreaControl.tabIndex = on ? 0 : -1;
            uploadAreaControl.setAttribute('aria-disabled', on ? 'false' : 'true');
        }

        function setUploadRequirementStatus(required) {
            if (required === null) {
                uploadRequirementStatus.textContent = 'Pilih jenis surat';
                uploadRequirementStatus.className = 'badge-gray';
                return;
            }

            uploadRequirementStatus.textContent = required ? 'Lampiran wajib' : 'Tidak perlu lampiran';
            uploadRequirementStatus.className = required ? 'badge-yellow' : 'badge-green';
        }

        async function fetchTemplate(jenisSuratId) {
            const requestId = ++templateRequestId;
            setLoading(true);
            try {
                const res = await fetch(`${TEMPLATE_URL}/${jenisSuratId}`);
                if (!res.ok) throw new Error(`Template request failed (${res.status})`);
                const data = await res.json();
                if (requestId !== templateRequestId || String(selEl.value) !== String(jenisSuratId)) return;

                if (!data.found) {
                    showPlaceholder();
                    notfoundEl.style.display = 'flex';
                    notfoundMessage.textContent = 'Template surat belum tersedia. Anda tetap dapat melanjutkan pengajuan.';
                    rawPembuka = ''; rawPenutup = '';
                    manualPersyaratanRequired = false;
                    setUploadRequirementStatus(false);
                    enablePanels(true);
                    liveLabel.textContent = '— Template belum tersedia';
                    document.getElementById('syarat-container').textContent = 'Tidak ada persyaratan khusus.';
                    templateLoaded = true;
                    updateSubmitButton(eligibilityValid);
                    return;
                }

                placeholder.style.display = 'none';
                content.style.display = 'block';
                notfoundEl.style.display = 'none';

                judulEl.textContent = data.judul_surat || '';
                tanggalEl.textContent = TODAY;

                rawPembuka = data.isi_pembuka || '';
                rawPenutup = data.isi_penutup || '';

                document.getElementById('preview-data-table').style.display =
                    (rawPembuka || rawPenutup) ? 'table' : 'none';

                const items = typeof data.persyaratan === 'string'
                    ? data.persyaratan.split(/\r?\n/).map(item => item.trim()).filter(Boolean)
                    : [];
                manualPersyaratanRequired = items.length > 0;
                setUploadRequirementStatus(manualPersyaratanRequired);
                const syaratContainer = document.getElementById('syarat-container');
                syaratContainer.replaceChildren();
                if (manualPersyaratanRequired) {
                    const list = document.createElement('ul');
                    list.style.cssText = 'margin:0;padding-left:20px;list-style-type:disc';
                    items.forEach(function(item) {
                        const listItem = document.createElement('li');
                        listItem.textContent = item;
                        list.appendChild(listItem);
                    });
                    syaratContainer.appendChild(list);
                } else {
                    syaratContainer.textContent = 'Tidak ada persyaratan selain KTP/KK.';
                }

                liveDot.style.background = '#22c55e';
                liveLabel.textContent = '— Update otomatis saat Anda mengetik';

                enablePanels(true);
                templateLoaded = true;
                updateSubmitButton(eligibilityValid);
                renderPreview();
            } catch(error) {
                if (requestId !== templateRequestId || String(selEl.value) !== String(jenisSuratId)) return;
                console.error('Gagal memuat template surat.', error);
                showPlaceholder();
                notfoundEl.style.display = 'flex';
                notfoundMessage.textContent = 'Persyaratan surat gagal dimuat. Pilih ulang jenis surat untuk mencoba lagi.';
                templateLoaded = false;
                manualPersyaratanRequired = true;
                setUploadRequirementStatus(null);
                document.getElementById('syarat-container').textContent = 'Persyaratan gagal dimuat.';
                enablePanels(false);
                updateSubmitButton(false);
            } finally {
                if (requestId === templateRequestId) setLoading(false);
            }
        }

        function renderBanner(result) {
            if (!validBanner) return;
            validBanner.replaceChildren();
            validBanner.style.display = 'none';

            const errors = Array.isArray(result.errors) ? result.errors : [];
            const warnings = Array.isArray(result.warnings) ? result.warnings : [];
            const info = Array.isArray(result.info) ? result.info : [];
            const hasErrors = errors.length > 0;
            const hasWarnings = warnings.length > 0;
            const hasInfo = info.length > 0;

            function appendGroup(title, messages, variant) {
                if (!messages.length) return;
                const section = document.createElement('section');
                section.className = `pengajuan-feedback pengajuan-feedback--${variant}`;
                const heading = document.createElement('h4');
                heading.textContent = title;
                const list = document.createElement('ul');
                messages.forEach(function(message) {
                    const item = document.createElement('li');
                    item.textContent = String(message);
                    list.appendChild(item);
                });
                section.append(heading, list);
                validBanner.appendChild(section);
            }

            if (!hasErrors && result.valid) {
                appendGroup('Memenuhi syarat', ['Data Anda memenuhi syarat untuk surat ini.'], 'success');
            }
            appendGroup('Tidak memenuhi syarat', errors, 'error');
            appendGroup('Perlu perhatian', warnings, 'warning');
            appendGroup('Informasi', info, 'info');
            if (!result.valid && !hasErrors) {
                appendGroup('Belum dapat diverifikasi', ['Periksa data Anda atau coba pilih ulang jenis surat.'], 'error');
            }
            validBanner.style.display = 'block';
        }

        function updateSubmitButton(valid) {
            eligibilityValid = Boolean(valid);
            const canSubmit = eligibilityValid && templateLoaded && Boolean(selEl.value);
            if (!submitBtn) return;
            submitBtn.disabled = !canSubmit;
            submitBtn.style.opacity = canSubmit ? '1' : '.55';
            submitBtn.style.cursor  = canSubmit ? 'pointer' : 'not-allowed';
            submitBtn.title = canSubmit ? '' : 'Pilih jenis surat dan pastikan data memenuhi syarat.';
        }

        async function fetchEligibility(jenisSuratId) {
            const requestId = ++eligibilityRequestId;
            try {
                const res = await fetch(`${CHECK_URL}/${jenisSuratId}`);
                if (!res.ok) throw new Error(`Eligibility request failed (${res.status})`);
                const result = await res.json();
                if (requestId !== eligibilityRequestId || String(selEl.value) !== String(jenisSuratId)) return;
                if (!result || typeof result.valid !== 'boolean') {
                    throw new Error('Eligibility response is missing a boolean valid field.');
                }
                renderBanner(result);
                updateSubmitButton(result.valid);
            } catch(error) {
                if (requestId !== eligibilityRequestId || String(selEl.value) !== String(jenisSuratId)) return;
                console.error('Gagal memeriksa kelayakan pengajuan.', error);
                renderBanner({
                    valid: false,
                    errors: ['Status kelayakan gagal diperiksa. Coba pilih ulang jenis surat.'],
                    warnings: [],
                    info: [],
                });
                updateSubmitButton(false);
            }
        }

        selEl.addEventListener('change', function () {
            hiddenJenis.value = this.value;
            if (validBanner) { validBanner.replaceChildren(); validBanner.style.display = 'none'; }
            templateLoaded = false;
            updateSubmitButton(false);
            enablePanels(false);
            setUploadRequirementStatus(null);

            const skmSelected = isSkmSelected();
            if (skmSelected) {
                document.getElementById('label-data-utama').textContent = '(2) Data Almarhum / Orang Yang Meninggal';
                document.getElementById('panel-kematian').style.display = 'block';
                fNik.style.background = '#fff';
                fNik.style.color = '#374151';
                fNik.style.cursor = 'text';
            } else {
                document.getElementById('label-data-utama').textContent = '(2) Konfirmasi Data KTP/KK';
                document.getElementById('panel-kematian').style.display = 'none';
                fNik.style.background = '#fff';
                fNik.style.color = '#374151';
                fNik.style.cursor = 'text';
                if (previousWasSkm) fNik.value = DEFAULT_NIK;
            }
            previousWasSkm = skmSelected;

            if (!this.value) {
                templateRequestId++;
                eligibilityRequestId++;
                setLoading(false);
                manualPersyaratanRequired = false;
                document.getElementById('syarat-container').textContent = 'Pilih jenis surat untuk melihat persyaratan.';
                showPlaceholder();
                return;
            }

            showPlaceholder();
            fetchTemplate(this.value);
            fetchEligibility(this.value);
        });

        [fNama, fNik, fTempat, fTgl, fGender, fStatusKawin, fKwn, fAgama, fPekerjaan, fAlamat, fNoKk].forEach(el => {
            if (el) {
                el.addEventListener('input', renderPreview);
                el.addEventListener('change', renderPreview);
            }
        });
        document.getElementById('f-kem-nama')?.addEventListener('input', renderPreview);
        document.getElementById('f-kem-tgl-lahir')?.addEventListener('input', renderPreview);
        renderPreview();

        const kepCounter = document.getElementById('kep-counter');
        const kepHelp    = document.getElementById('kep-help');
        function updateKepCounter() {
            const len = fKeperluan.value.trim().length;
            kepCounter.textContent = len + ' karakter';
            if (len > 0 && len < 5) {
                kepCounter.style.color = '#dc2626';
                kepHelp.textContent = `Tambahkan ${5 - len} karakter lagi.`;
                fKeperluan.setAttribute('aria-invalid', 'true');
            } else {
                kepCounter.style.color = len >= 5 ? '#16a34a' : '#9ca3af';
                kepHelp.textContent = 'Minimal 5 karakter.';
                if (len >= 5) fKeperluan.removeAttribute('aria-invalid');
            }
            hiddenKep.value = fKeperluan.value;
            renderPreview();
        }
        fKeperluan.addEventListener('input', updateKepCounter);
        updateKepCounter();

        (function() {
            const trigger    = document.getElementById('f-file-syarat-trigger');
            const realInput  = document.getElementById('f-file-syarat');
            const fileList   = document.getElementById('file-list');
            const counter    = document.getElementById('file-counter');
            const countSpan  = document.getElementById('file-count');
            const sizeSpan   = document.getElementById('file-size-total');
            const uploadArea = document.getElementById('upload-area');
            const selectedDocumentsSection = document.getElementById('selected-documents-section');
            const imageDialog = document.getElementById('upload-image-preview-dialog');
            const imageDialogImg = document.getElementById('upload-image-preview-img');
            const imageDialogTitle = document.getElementById('upload-image-preview-title');
            const imageDialogClose = document.getElementById('upload-image-preview-close');

            const errorBanner = document.createElement('div');
            errorBanner.id = 'file-errors';
            errorBanner.className = 'pengajuan-feedback pengajuan-feedback--error';
            errorBanner.setAttribute('role', 'alert');
            errorBanner.setAttribute('aria-live', 'assertive');
            errorBanner.style.display = 'none';
            uploadArea.insertAdjacentElement('afterend', errorBanner);

            const MAX_FILES  = 5;
            const MAX_BYTES  = 5 * 1024 * 1024;
            let selectedFiles = [];
            const previewUrls = new Set();

            function openImagePreview(src, name) {
                imageDialogImg.src = src;
                imageDialogImg.alt = name;
                imageDialogTitle.textContent = name;
                imageDialog.showModal();
            }

            function closeImagePreview() {
                if (imageDialog.open) imageDialog.close();
            }

            imageDialogClose.addEventListener('click', closeImagePreview);
            imageDialog.addEventListener('click', function(e) {
                if (e.target === imageDialog) closeImagePreview();
            });
            imageDialog.addEventListener('close', function() {
                imageDialogImg.removeAttribute('src');
            });

            document.querySelectorAll('[data-existing-image-preview]').forEach(button => {
                button.addEventListener('click', function() {
                    openImagePreview(this.dataset.imageUrl, this.dataset.imageName);
                });
            });

            function formatSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            function revokePreviewUrls() {
                previewUrls.forEach(url => URL.revokeObjectURL(url));
                previewUrls.clear();
            }

            function showError(message) {
                errorBanner.textContent = message;
                errorBanner.style.display = 'block';
                uploadArea.style.borderColor = '#dc2626';
                uploadArea.setAttribute('aria-invalid', 'true');
            }

            function renderList() {
                revokePreviewUrls();
                fileList.replaceChildren();
                const dt = new DataTransfer();

                if (selectedFiles.length === 0) {
                    selectedDocumentsSection.style.display = 'none';
                    counter.style.display = 'none';
                    uploadArea.style.borderColor = '';
                    realInput.files = dt.files;
                    return;
                }

                selectedDocumentsSection.style.display = 'block';
                uploadArea.style.borderColor = '#166534';
                counter.style.display = 'block';
                countSpan.textContent = selectedFiles.length;
                sizeSpan.textContent = formatSize(selectedFiles.reduce((s, f) => s + f.size, 0));

                selectedFiles.forEach((file, idx) => {
                    dt.items.add(file);
                    const row = document.createElement('div');
                    row.setAttribute('role', 'listitem');
                    row.style.cssText = 'display:flex;align-items:center;gap:10px;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:8px;padding:7px 10px;font-size:.72rem;margin-top:6px;';

                    const extension = file.name.split('.').pop().toLowerCase();
                    if (['jpg', 'jpeg', 'png'].includes(extension)) {
                        const preview = document.createElement('img');
                        preview.src = URL.createObjectURL(file);
                        previewUrls.add(preview.src);
                        preview.alt = `Preview ${file.name}`;
                        preview.style.cssText = 'width:56px;height:56px;object-fit:cover;border-radius:6px;border:1px solid #d1d5db;flex-shrink:0;background:#fff;';
                        const previewButton = document.createElement('button');
                        previewButton.type = 'button';
                        previewButton.setAttribute('aria-label', `Lihat preview gambar ${file.name}`);
                        previewButton.title = 'Klik untuk memperbesar gambar';
                        previewButton.style.cssText = 'padding:0;border:0;background:transparent;cursor:zoom-in;flex-shrink:0;';
                        previewButton.appendChild(preview);
                        previewButton.addEventListener('click', function(e) {
                            e.stopPropagation();
                            openImagePreview(preview.src, file.name);
                        });
                        row.appendChild(previewButton);
                    } else {
                        const badge = document.createElement('span');
                        badge.textContent = 'PDF';
                        badge.style.cssText = 'background:#fee2e2;color:#b91c1c;border-radius:6px;padding:3px 8px;font-size:.65rem;font-weight:700;flex-shrink:0;';
                        row.appendChild(badge);
                    }

                    const details = document.createElement('div');
                    details.style.cssText = 'flex:1;min-width:0;';

                    const name = document.createElement('span');
                    name.style.cssText = 'display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#374151;';
                    name.title = file.name;
                    name.textContent = file.name;
                    details.appendChild(name);

                    const size = document.createElement('span');
                    size.style.cssText = 'display:block;color:#6b7280;margin-top:3px;';
                    size.textContent = formatSize(file.size);
                    details.appendChild(size);
                    row.appendChild(details);

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.dataset.idx = idx;
                    remove.setAttribute('aria-label', `Hapus berkas ${file.name}`);
                    remove.textContent = 'Hapus';
                    remove.style.cssText = 'background:#fee2e2;color:#b91c1c;border:none;border-radius:6px;padding:4px 8px;cursor:pointer;font-size:.7rem;font-weight:700;flex-shrink:0;';
                    row.appendChild(remove);

                    fileList.appendChild(row);
                });

                realInput.files = dt.files;

                fileList.querySelectorAll('button[data-idx]').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        selectedFiles.splice(parseInt(this.dataset.idx), 1);
                        renderList();
                    });
                });
            }

            function handleFiles(files) {
                const rejected = [];
                const allowed = ['pdf', 'jpg', 'jpeg', 'png'];

                Array.from(files).forEach(file => {
                    const ext = file.name.split('.').pop().toLowerCase();
                    if (!allowed.includes(ext)) { rejected.push(`"${file.name}" ditolak: Format harus PDF/JPG/PNG.`); return; }
                    if (file.size > MAX_BYTES) { rejected.push(`"${file.name}" ditolak: Maksimal 5MB.`); return; }
                    if (selectedFiles.some(f => f.name === file.name && f.size === file.size)) { rejected.push(`"${file.name}" sudah dipilih.`); return; }
                    if (selectedFiles.length >= MAX_FILES) { rejected.push(`Maksimal ${MAX_FILES} berkas.`); return; }
                    selectedFiles.push(file);
                });

                if (rejected.length > 0) showError(rejected.join(' '));
                else {
                    errorBanner.style.display = 'none';
                    uploadArea.removeAttribute('aria-invalid');
                    if (selectedFiles.length > 0) clearClientValidation(uploadArea);
                }
                renderList();
            }

            ['dragenter', 'dragover'].forEach(ev => {
                uploadArea.addEventListener(ev, e => {
                    if (uploadArea.getAttribute('aria-disabled') === 'true') return;
                    e.preventDefault();
                    e.stopPropagation();
                    uploadArea.style.borderColor = '#166534';
                    uploadArea.style.background = '#f0fdf4';
                });
            });
            ['dragleave', 'drop'].forEach(ev => {
                uploadArea.addEventListener(ev, e => {
                    e.preventDefault();
                    e.stopPropagation();
                    uploadArea.style.borderColor = selectedFiles.length > 0 ? '#166534' : '';
                    uploadArea.style.background = '#fff';
                });
            });
            uploadArea.addEventListener('drop', e => {
                if (uploadArea.getAttribute('aria-disabled') !== 'true') handleFiles(e.dataTransfer.files);
            });
            uploadArea.addEventListener('click', e => {
                if (uploadArea.getAttribute('aria-disabled') === 'true') return;
                if (e.target.tagName.toLowerCase() === 'button' || e.target.closest('button') || e.target.closest('#file-list')) return;
                trigger.click();
            });
            uploadArea.addEventListener('keydown', function(event) {
                if (uploadArea.getAttribute('aria-disabled') === 'true') return;
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    trigger.click();
                }
            });
            trigger.addEventListener('change', function() { handleFiles(this.files); this.value = ''; });
        })();

        function showClientValidation(message, target) {
            clientValidationMessage.textContent = message;
            clientValidationMessage.style.display = 'block';
            clientValidationMessage.dataset.field = target ? target.id : '';
            if (target) {
                target.setAttribute('aria-invalid', 'true');
                if (typeof target.focus === 'function') target.focus();
            }
            clientValidationMessage.scrollIntoView({ behavior: 'auto', block: 'center' });
        }

        function clearClientValidation(source) {
            if (clientValidationMessage.dataset.field !== source.id) return;
            clientValidationMessage.style.display = 'none';
            clientValidationMessage.textContent = '';
            clientValidationMessage.dataset.field = '';
            source.removeAttribute('aria-invalid');
        }

        [selEl, fNik, fKeperluan, fNoKk].forEach(function(field) {
            field.addEventListener('input', function() { clearClientValidation(field); });
            field.addEventListener('change', function() { clearClientValidation(field); });
        });

        document.getElementById('form-pengajuan').addEventListener('submit', function(e) {
            if (!selEl.value) {
                e.preventDefault();
                showClientValidation('Pilih jenis surat terlebih dahulu.', selEl);
                return;
            }
            if (fKeperluan.value.trim().length < 5) {
                e.preventDefault();
                showClientValidation('Keperluan minimal 5 karakter.', fKeperluan);
                return;
            }
            if (!/^\d{16}$/.test(fNik.value.trim())) {
                e.preventDefault();
                showClientValidation('NIK harus terdiri dari tepat 16 digit angka.', fNik);
                return;
            }

            if (!eligibilityValid || !templateLoaded) {
                e.preventDefault();
                showClientValidation('Kelayakan atau persyaratan surat belum berhasil diverifikasi.', selEl);
                if (validBanner) validBanner.scrollIntoView({ behavior: 'auto', block: 'center' });
                return;
            }

            const noKkVal = (fNoKk?.value || '').replace(/\D/g, '');
            if (noKkVal.length !== 16) {
                e.preventDefault();
                showClientValidation('Nomor KK harus terdiri dari tepat 16 digit angka.', fNoKk);
                return;
            }

            const fileInput = document.getElementById('f-file-syarat');
            if (manualPersyaratanRequired && (!fileInput.files || fileInput.files.length === 0)) {
                e.preventDefault();
                showClientValidation('Surat ini mewajibkan lampiran selain KTP/KK. Unggah minimal satu berkas.', uploadAreaControl);
                uploadAreaControl.style.borderColor = '#b91c1c';
                return;
            }

            clientValidationMessage.style.display = 'none';
            hiddenJenis.value = selEl.value;
            hiddenKep.value   = fKeperluan.value;
            document.getElementById('hidden-tempat').value       = fTempat.value;
            document.getElementById('hidden-gender').value       = fGender.value;
            document.getElementById('hidden-status-kawin').value = fStatusKawin?.value || 'Belum Kawin';
            document.getElementById('hidden-kwn').value          = fKwn?.value || 'WNI';
            document.getElementById('hidden-agama').value        = fAgama.value;
            document.getElementById('hidden-pekerjaan').value    = fPekerjaan.value;
            document.getElementById('hidden-alamat').value    = fAlamat.value;
            document.getElementById('hidden-nik').value       = fNik.value;
            document.getElementById('hidden-no-kk').value     = noKkVal;

            if (isSkmSelected()) {
                document.getElementById('hidden-nama').value     = document.getElementById('f-kem-nama').value;
                document.getElementById('hidden-tgl').value      = document.getElementById('f-kem-tgl-lahir').value;
                document.getElementById('h-kem-hari').value      = document.getElementById('f-kem-hari').value;
                document.getElementById('h-kem-tgl').value       = document.getElementById('f-kem-tgl').value;
                document.getElementById('h-kem-tempat').value    = document.getElementById('f-kem-tempat').value;
                document.getElementById('h-kem-sebab').value     = document.getElementById('f-kem-sebab').value;
                document.getElementById('h-kem-jam').value       = document.getElementById('f-kem-jam').value;
                document.getElementById('h-pel-hub').value       = document.getElementById('f-pel-hub').value;
            } else {
                document.getElementById('hidden-nama').value = fNama.value;
                document.getElementById('hidden-tgl').value  = fTgl.value;
            }
        });

        if (selEl.value) {
            hiddenJenis.value = selEl.value;
            fetchTemplate(selEl.value);
            fetchEligibility(selEl.value);
        }
    </script>
    @endif
</x-app-layout>
