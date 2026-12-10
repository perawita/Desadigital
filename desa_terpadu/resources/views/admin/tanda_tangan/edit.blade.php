<x-app-layout>
    <x-slot name="header">Tanda Tangan</x-slot>

    @if(session('success'))
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bento-grid">
        <div class="bento-span-7 g-card">
            <div class="g-card-header"><div><h3>Data Pejabat Penandatangan</h3><p>Nama, NIPD, dan QR Code kepala desa</p></div></div>
            <form action="{{ route('admin.tanda_tangan.update') }}" method="POST" enctype="multipart/form-data" style="padding:20px">
                @csrf @method('PATCH')
                @if($errors->any())
                    <div class="alert-error">
                        <ul style="list-style:disc;list-style-position:inside">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                <div style="display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="f-label">NIPD <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(opsional)</span></label>
                        <input type="text" name="nipd" class="f-input" value="{{ old('nipd', $tandaTangan->nipd) }}" placeholder="Nomor Induk Pegawai Desa">
                    </div>
                    <div>
                        <label class="f-label">Nama Kepala Desa <span style="color:#dc2626">*</span></label>
                        <input type="text" name="nama" class="f-input" required value="{{ old('nama', $tandaTangan->nama) }}" placeholder="Nama lengkap kepala desa">
                    </div>
                    <div>
                        <label class="f-label">Gambar QR Code TTD <span style="color:#9ca3af;text-transform:none;font-size:.68rem">(PNG/JPG, maks 2MB)</span></label>
                        @if($tandaTangan->gambar_qr)
                            <div style="margin-bottom:10px;padding:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;display:flex;align-items:center;gap:12px">
                                <img src="{{ Storage::url($tandaTangan->gambar_qr) }}" alt="QR Code" style="width:64px;height:64px;object-fit:contain;border:1px solid #d1d5db;border-radius:4px">
                                <div>
                                    <p style="font-size:.8rem;font-weight:600;color:#166534">QR Code sudah diupload ✓</p>
                                    <p style="font-size:.72rem;color:#6b7280">Upload file baru untuk menggantinya</p>
                                </div>
                            </div>
                        @endif
                        <input type="file" name="gambar_qr" accept="image/png,image/jpeg,image/jpg" class="f-input" onchange="previewQR(this)">
                        <div id="qr-preview-wrap" style="display:none;margin-top:10px;text-align:center">
                            <img id="qr-preview-img" src="" alt="Preview" style="width:80px;height:80px;object-fit:contain;border:1px solid #d1d5db;border-radius:4px">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:18px">Simpan Perubahan</button>
            </form>
        </div>

        <div class="bento-span-5 g-card">
            <div class="g-card-header">
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:9px;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;color:#fde047;flex-shrink:0">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h3>Preview Tanda Tangan &amp; QR</h3>
                        <p>Pratinjau blok tanda tangan pada PDF resmi</p>
                    </div>
                </div>
                <span class="badge-green"><span class="badge-dot" style="background:#16a34a"></span>Preview</span>
            </div>
            <div class="bg-slate-200/80 p-6" style="display:flex;align-items:center;justify-content:center;min-height:260px">
                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:6px;padding:28px 36px;box-shadow:0 4px 18px rgba(0,0,0,.08);text-align:center;font-family:'Times New Roman',Times,serif;font-size:.9rem;min-width:240px">
                    <p>Karombo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p style="margin-top:4px">Kepala Desa Karombo,</p>
                    @if($tandaTangan->gambar_qr)
                        <img src="{{ Storage::url($tandaTangan->gambar_qr) }}" alt="QR TTD" style="width:90px;height:90px;object-fit:contain;display:block;margin:10px auto">
                        <p style="font-size:.7rem;color:#6b7280">Tanda Tangan Digital</p>
                    @else
                        <div style="width:90px;height:90px;border:2px dashed #d1d5db;border-radius:4px;display:flex;align-items:center;justify-content:center;margin:10px auto">
                            <span style="font-size:.68rem;color:#9ca3af;text-align:center">QR Verifikasi<br>Otomatis</span>
                        </div>
                    @endif
                    <p style="font-weight:700;text-decoration:underline;margin-top:4px">{{ $tandaTangan->nama ?: '...............................' }}</p>
                    @if($tandaTangan->nipd)
                        <p style="font-size:.8rem;color:#4b5563;margin-top:2px">NIPD. {{ $tandaTangan->nipd }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewQR(input) {
            const wrap = document.getElementById('qr-preview-wrap');
            const img = document.getElementById('qr-preview-img');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>
