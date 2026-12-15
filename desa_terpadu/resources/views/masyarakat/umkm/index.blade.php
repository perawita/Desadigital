@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="g-card">
        <div class="g-card-header">
            <div>
                <h3>UMKM Milik Saya</h3>
                <p>Anda dapat mengajukan UMKM baru serta mengelola informasi usaha, lokasi, kontak, produk, dan galeri Anda.</p>
            </div>
            <a href="{{ route('warga.umkm.create') }}" class="btn btn-yellow btn-sm">+ Ajukan UMKM Baru</a>
        </div>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Lokasi</th>
                        <th>Kontak Penjual</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                        <tr>
                            <td class="font-bold text-gray-900">{{ $umkm->nama_usaha }}</td>
                            <td>{{ $umkm->lokasi }}</td>
                            <td>{{ $umkm->kontak_penjual }}</td>
                            <td>{{ count($umkm->produk ?? []) }} item</td>
                            <td>
                                @if($umkm->is_published)
                                    <span class="badge-green">Dipublikasikan</span>
                                @else
                                    <span class="badge-gray">Disembunyikan</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div class="tbl-actions">
                                    <a href="{{ route('warga.umkm.edit', $umkm->id_umkm) }}" class="tbl-act-btn tbl-act-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Kelola UMKM
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-gray-500 py-6">Belum ada UMKM yang terdaftar atas nama &amp; NIK Anda. Hubungi Operator Desa untuk pendaftaran UMKM.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
