<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    @if(session('error'))
        <div class="alert-error" style="margin-bottom:20px">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="bento-grid">
        {{-- Bento 1: Welcome Hero (8 cols) --}}
        <div class="bento-span-8 bento-hero p-7 flex flex-col justify-between">
            <div>
                <p style="color:#86efac;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px">Sistem Layanan Surat · Desa Karombo</p>
                <h2 style="color:#fff;font-size:1.6rem;font-weight:800;line-height:1.2;margin-bottom:6px">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p style="color:rgba(255,255,255,.72);font-size:.85rem">Silakan ajukan surat, pantau status pengajuan, dan kelola layanan warga Anda di sini.</p>
            </div>
            <div style="margin-top:14px;display:flex;flex-wrap:wrap;gap:10px">
                @if(Auth::user()->id_penduduk)
                    <a href="{{ route('pengajuan.create') }}" class="btn btn-yellow">+ Ajukan Surat Baru</a>
                    <a href="{{ route('pengajuan.index') }}" class="btn" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">Riwayat Pengajuan</a>
                @endif
            </div>
        </div>

        {{-- Bento 2: Informasi Akun / Status NIK (4 cols) --}}
        <div class="bento-span-4 bento-card p-6 justify-between">
            @if(!Auth::user()->id_penduduk)
                <div style="display:flex;gap:12px;align-items:flex-start">
                    <div style="width:40px;height:40px;background:#fffbeb;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="20" height="20" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <p style="font-weight:700;color:#92400e;margin-bottom:4px">Akun Belum Ditautkan</p>
                        <p style="font-size:.82rem;color:#78350f;line-height:1.5">Hubungi <strong>Admin Desa</strong> untuk menautkan akun dengan NIK Anda.</p>
                    </div>
                </div>
            @else
                <div>
                    <p style="font-size:.7rem;font-weight:800;color:#166534;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px">Informasi Akun Warga</p>
                    <p style="font-size:.95rem;font-weight:800;color:#0f172a">{{ Auth::user()->penduduk->nama }}</p>
                    <p style="font-size:.82rem;color:#64748b;font-family:monospace;margin-top:2px">NIK: {{ Auth::user()->penduduk->no_nik }}</p>
                </div>
                <div style="margin-top:12px;padding-top:10px;border-top:1px solid #f1f5f9">
                    <span class="badge-green">Akun Terverifikasi</span>
                </div>
            @endif
        </div>

        {{-- Bento 3..5: 3 Stat Cards (4 cols each) --}}
        <div class="bento-span-4 bento-card p-5" style="flex-direction:row;align-items:center;gap:16px">
            <div style="width:48px;height:48px;background:#eff6ff;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="22" height="22" fill="none" stroke="#2563eb" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.06em">Total Pengajuan</p>
                <p style="font-size:1.8rem;font-weight:900;color:#0f172a;line-height:1.1;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['total'] }}</p>
            </div>
        </div>

        <div class="bento-span-4 bento-card p-5" style="flex-direction:row;align-items:center;gap:16px">
            <div style="width:48px;height:48px;background:#f0fdf4;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="22" height="22" fill="none" stroke="#16a34a" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.06em">Disetujui</p>
                <p style="font-size:1.8rem;font-weight:900;color:#15803d;line-height:1.1;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['disetujui'] }}</p>
            </div>
        </div>

        <div class="bento-span-4 bento-card p-5" style="flex-direction:row;align-items:center;gap:16px">
            <div style="width:48px;height:48px;background:#fffbeb;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="22" height="22" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.06em">Menunggu</p>
                <p style="font-size:1.8rem;font-weight:900;color:#d97706;line-height:1.1;margin-top:4px;font-variant-numeric:tabular-nums">{{ $stats['menunggu'] }}</p>
            </div>
        </div>

        {{-- Bento 6: Akses Cepat Warga (12 cols) --}}
        <div class="bento-span-12 bento-card p-5">
            <div style="font-size:.72rem;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px">Layanan Warga</div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary justify-center">Pengajuan Surat Saya</a>
                <a href="{{ route('warga.info-desa') }}" class="btn btn-secondary justify-center">Info &amp; Perangkat Desa</a>
                <a href="{{ route('warga.umkm.index') }}" class="btn btn-secondary justify-center">UMKM Saya</a>
                <a href="{{ route('warga.pariwisata.index') }}" class="btn btn-secondary justify-center">Pariwisata Saya</a>
            </div>
        </div>
    </div>
</x-app-layout>
