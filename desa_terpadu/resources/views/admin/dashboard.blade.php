<x-app-layout>
    <x-slot name="header">Dashboard Admin</x-slot>

    @php
        $jumlahMenunggu = \App\Models\PengajuanSurat::where('status', 'Menunggu')->count();
        $statsCards = [
            ['label'=>'Total Warga / Pengguna','value'=>$stats['total_penduduk'],'color'=>'#2563eb','bg'=>'#eff6ff','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'],
            ['label'=>'Total Pengajuan','value'=>$stats['total_pengajuan'],'color'=>'#7c3aed','bg'=>'#f5f3ff','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ['label'=>'Disetujui','value'=>$stats['pengajuan_disetujui'],'color'=>'#16a34a','bg'=>'#f0fdf4','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ['label'=>'Menunggu','value'=>$stats['pengajuan_menunggu'],'color'=>'#d97706','bg'=>'#fffbeb','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
        ];
        $menus = [
            ['href'=>route('admin.pengajuan_surat.index'),'label'=>'Pengajuan Surat','color'=>'#7c3aed','bg'=>'#f5f3ff','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ['href'=>route('admin.pengajuan_surat.create'),'label'=>'Buat Surat Baru','color'=>'#059669','bg'=>'#ecfdf5','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>'],
            ['href'=>route('admin.template_surat.index'),'label'=>'Template Surat','color'=>'#15803d','bg'=>'#f0fdf4','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>'],
            ['href'=>route('admin.jenis_surat.index'),'label'=>'Jenis Surat','color'=>'#b45309','bg'=>'#fffbeb','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5l4.586 4.586A2 2 0 0117 8.914V19a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>'],
            ['href'=>route('admin.warga.dashboard'),'label'=>'Data Warga','color'=>'#0369a1','bg'=>'#f0f9ff','icon'=>'<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>'],
        ];
    @endphp

    <div class="bento-grid">
        {{-- Bento 1: Welcome Hero (8 cols) --}}
        <div class="bento-span-8 bento-hero p-7 flex items-center justify-between flex-wrap gap-4">
            <div>
                <div style="color:#86efac;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px">Sistem Layanan Surat Digital &amp; Data Warga</div>
                <h2 style="color:#fff;font-size:1.5rem;font-weight:800;line-height:1.2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p style="color:rgba(255,255,255,.72);font-size:.83rem;margin-top:6px;max-width:540px">Kelola pengajuan surat desa, template, laporan, portal desa, serta manajemen data warga dalam satu panel.</p>
            </div>
            <div style="display:flex;align-items:center;gap:12px;flex-shrink:0">
                <div style="text-align:right">
                    <div style="color:rgba(255,255,255,.6);font-size:.68rem;font-weight:600;text-transform:uppercase">Hari ini</div>
                    <div style="color:#fff;font-size:.86rem;font-weight:700;margin-top:2px">{{ now()->translatedFormat('d F Y') }}</div>
                </div>
                <div style="background:#eab308;border-radius:14px;padding:13px;box-shadow:0 4px 12px rgba(234,179,8,.3)">
                    <svg width="26" height="26" fill="#15803d" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/></svg>
                </div>
            </div>
        </div>

        {{-- Bento 2: Antrean Verifikasi Cepat (4 cols) --}}
        <div class="bento-span-4 bento-card p-6 justify-between" style="background:{{ $jumlahMenunggu > 0 ? '#fffbeb' : '#f0fdf4' }};border-color:{{ $jumlahMenunggu > 0 ? '#fde68a' : '#bbf7d0' }}">
            <div>
                <div style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:{{ $jumlahMenunggu > 0 ? '#b45309' : '#166534' }}">
                    {{ $jumlahMenunggu > 0 ? 'Perlu Verifikasi' : 'Status Antrean' }}
                </div>
                <div style="font-size:1.75rem;font-weight:900;color:{{ $jumlahMenunggu > 0 ? '#92400e' : '#14532d' }};margin-top:4px">
                    {{ $jumlahMenunggu }} Pengajuan
                </div>
                <p style="font-size:.77rem;color:{{ $jumlahMenunggu > 0 ? '#92400e' : '#166534' }};margin-top:4px">
                    {{ $jumlahMenunggu > 0 ? 'Menunggu verifikasi berkas Anda.' : 'Semua pengajuan surat sudah tertangani.' }}
                </p>
            </div>
            <div style="margin-top:14px">
                <a href="{{ route('admin.pengajuan_surat.index', $jumlahMenunggu > 0 ? ['status' => 'Menunggu'] : []) }}"
                   class="btn btn-sm {{ $jumlahMenunggu > 0 ? 'btn-yellow' : 'btn-primary' }}" style="width:100%">
                    {{ $jumlahMenunggu > 0 ? 'Verifikasi Sekarang →' : 'Lihat Daftar Surat →' }}
                </a>
            </div>
        </div>

        {{-- Bento 3..6: 4 KPI Stat Tiles (3 cols each) --}}
        @foreach($statsCards as $s)
            <div class="bento-span-3 bento-card p-5" style="flex-direction:row;align-items:center;gap:14px">
                <div style="width:48px;height:48px;background:{{$s['bg']}};border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <svg width="22" height="22" fill="none" stroke="{{$s['color']}}" viewBox="0 0 24 24">{!! $s['icon'] !!}</svg>
                </div>
                <div>
                    <p style="font-size:.68rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.06em">{{ $s['label'] }}</p>
                    <p style="font-size:1.75rem;font-weight:900;color:#0f172a;line-height:1.1;margin-top:4px;font-variant-numeric:tabular-nums">{{ $s['value'] }}</p>
                </div>
            </div>
        @endforeach

        {{-- Bento 7: Menu Cepat Layanan Surat & Warga (7 cols) --}}
        <div class="bento-span-7 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Menu Cepat Layanan</h3>
                    <p>Akses langsung fitur utama administrasi surat dan penduduk</p>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 p-4">
                @foreach($menus as $m)
                    <a href="{{ $m['href'] }}" style="display:flex;flex-direction:column;align-items:center;gap:10px;padding:16px 10px;border-radius:14px;text-decoration:none;border:1px solid transparent;transition:all .15s" onmouseover="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'" onmouseout="this.style.background='transparent';this.style.borderColor='transparent'">
                        <div style="width:48px;height:48px;background:{{$m['bg']}};border-radius:14px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
                            <svg width="22" height="22" fill="none" stroke="{{ $m['color'] }}" viewBox="0 0 24 24">{!! $m['icon'] !!}</svg>
                        </div>
                        <span style="font-size:.75rem;font-weight:700;color:#334155;text-align:center">{{ $m['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Bento 8: Operator Portal Desa (5 cols) --}}
        <div class="bento-span-5 bento-card">
            <div class="g-card-header">
                <div>
                    <h3>Operator Portal Desa</h3>
                    <p>Kelola UMKM, Pariwisata, Mading, Kontak Darurat &amp; Chat</p>
                </div>
            </div>
            <div class="p-4 grid grid-cols-2 gap-2.5">
                <a href="{{ route('operator.desa.edit') }}" class="btn btn-secondary btn-sm justify-start">Info &amp; Mading Desa</a>
                <a href="{{ route('operator.umkm.index') }}" class="btn btn-secondary btn-sm justify-start">UMKM Desa</a>
                <a href="{{ route('operator.pariwisata.index') }}" class="btn btn-secondary btn-sm justify-start">Pariwisata Desa</a>
                <a href="{{ route('operator.kontak_darurat.index') }}" class="btn btn-secondary btn-sm justify-start">Kontak Darurat</a>
                <a href="{{ route('operator.chat.index') }}" class="btn btn-primary btn-sm col-span-2 justify-center">Buka Halaman Chat Operator</a>
            </div>
        </div>
    </div>
</x-app-layout>
