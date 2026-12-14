<x-app-layout>
    <x-slot name="header">Pengaturan TTE (Tanda Tangan Elektronik)</x-slot>

    @php
        $namaDesa = $portal->nama_desa ?? 'Desa Digital';
        $namaShort = preg_replace('/^Desa\s+/i', '', $namaDesa);
    @endphp

    @if(session('success'))
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bento-grid">
        <div class="bento-span-7 g-card">
            <div class="g-card-header">
                <div>
                    <h3>Data Pejabat Penandatangan (TTE)</h3>
                    <p>Perbarui nama, NIPD, dan gambar QR/TTE resmi yang tampil pada setiap surat</p>
                </div>
            </div>

            <form action="{{ route('kades.tanda_tangan.update') }}" method="POST" enctype="multipart/form-data" style="padding:22px">
                @csrf
                @method('PATCH')

                @if($errors->any())
                    <div class="alert-error" style="margin-bottom:16px">
                        <ul style="list-style:disc;list-style-position:inside">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div style="display:flex;flex-direction:column;gap:16px">
                    <div>
                        <label class="f-label" for="tte-nama">Nama Kepala Desa <span style="color:#dc2626">*</span></label>
                        <input id="tte-nama"
                               type="text"
                               name="nama"
                               class="f-input"
                               required
                               value="{{ old('nama', $tandaTangan->nama) }}"
                               placeholder="Nama lengkap kepala desa"
                               oninput="syncPreviewText()">
                    </div>

                    <div>
                        <label class="f-label" for="tte-nipd">NIPD <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(opsional)</span></label>
                        <input id="tte-nipd"
                               type="text"
                               name="nipd"
                               class="f-input"
                               value="{{ old('nipd', $tandaTangan->nipd) }}"
                               placeholder="Contoh: 19780412 201901 1 001"
                               oninput="syncPreviewText()">
                    </div>

                    <div>
                        <label class="f-label" for="tte-qr">Gambar QR / Tanda Tangan Digital <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(PNG/JPG, maks 2MB)</span></label>

                        @if($tandaTangan->gambar_qr)
                            <div style="margin-bottom:10px;padding:12px;background:#F6FBF7;border:1px solid #cce3d4;border-radius:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                                <div style="display:flex;align-items:center;gap:12px">
                                    <img src="{{ Storage::url($tandaTangan->gambar_qr) }}" alt="QR Code TTE" style="width:60px;height:60px;object-fit:contain;border:1px solid #d1d5db;border-radius:6px;background:#fff">
                                    <div>
                                        <p style="font-size:.82rem;font-weight:700;color:#07352D">QR / TTE saat ini aktif</p>
                                        <p style="font-size:.72rem;color:#64748b">Unggah file baru untuk mengganti gambar</p>
                                    </div>
                                </div>
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:.76rem;color:#b91c1c;font-weight:600;cursor:pointer">
                                    <input type="checkbox" name="hapus_qr" value="1" style="accent-color:#b91c1c">
                                    Hapus QR
                                </label>
                            </div>
                        @endif

                        <input id="tte-qr" type="file" name="gambar_qr" accept="image/png,image/jpeg,image/jpg" class="f-input" onchange="previewQR(this)">
                        <p style="font-size:.72rem;color:#64748b;margin-top:6px">
                            Disarankan menggunakan gambar PNG berlatar transparan atau putih bersih.
                        </p>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;background:#07352D;border-color:#07352D">
                        Simpan Pengaturan TTE
                    </button>
                    <a href="{{ route('kades.persetujuan.index') }}" class="btn btn-secondary">
                        Buka Antrean Surat
                    </a>
                </div>
            </form>
        </div>

        <div class="bento-span-5 g-card">
            <div class="g-card-header">
                <div>
                    <h3>Preview Blok TTE pada Surat</h3>
                    <p>Tampilan langsung di dokumen PDF resmi</p>
                </div>
                <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Live</span>
            </div>

            <div class="bg-slate-200/80 p-6" style="display:flex;align-items:center;justify-content:center;min-height:300px">
                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:28px 36px;box-shadow:0 4px 18px rgba(0,0,0,.08);text-align:center;font-family:'Times New Roman',Times,serif;font-size:.92rem;min-width:250px">
                    <p>{{ $namaShort }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p style="margin-top:4px">Kepala {{ $namaDesa }},</p>

                    <div id="qr-preview-box" style="margin:12px auto;display:flex;align-items:center;justify-content:center">
                        @if($tandaTangan->gambar_qr)
                            <img id="qr-live-img" src="{{ Storage::url($tandaTangan->gambar_qr) }}" alt="QR TTD" style="width:94px;height:94px;object-fit:contain;display:block">
                        @else
                            <div id="qr-placeholder" style="width:94px;height:94px;border:2px dashed #cbd5e1;border-radius:6px;display:flex;align-items:center;justify-content:center">
                                <span style="font-size:.7rem;color:#94a3b8;text-align:center">QR Verifikasi<br>Otomatis</span>
                            </div>
                        @endif
                    </div>
                    <p style="font-size:.72rem;color:#64748b;margin-bottom:6px">Tanda Tangan Elektronik</p>

                    <p id="tte-preview-nama" style="font-weight:700;text-decoration:underline;margin-top:4px">{{ $tandaTangan->nama ?: '...............................' }}</p>
                    <p id="tte-preview-nipd" style="font-size:.82rem;color:#475569;margin-top:2px;{{ $tandaTangan->nipd ? '' : 'display:none' }}">
                        NIPD. {{ $tandaTangan->nipd }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function syncPreviewText() {
            const nama = document.getElementById('tte-nama')?.value.trim() || '...............................';
            const nipd = document.getElementById('tte-nipd')?.value.trim() || '';
            const namaEl = document.getElementById('tte-preview-nama');
            const nipdEl = document.getElementById('tte-preview-nipd');
            if (namaEl) namaEl.textContent = nama;
            if (nipdEl) {
                nipdEl.textContent = nipd ? 'NIPD. ' + nipd : '';
                nipdEl.style.display = nipd ? '' : 'none';
            }
        }

        function previewQR(input) {
            const box = document.getElementById('qr-preview-box');
            if (!box || !input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                let img = document.getElementById('qr-live-img');
                if (!img) {
                    box.innerHTML = '<img id="qr-live-img" alt="QR TTD" style="width:94px;height:94px;object-fit:contain;display:block">';
                    img = document.getElementById('qr-live-img');
                }
                img.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
</x-app-layout>
