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
                <h3>Pariwisata yang Saya Kelola</h3>
                <p>Anda dapat mengajukan destinasi pariwisata baru dan mengelola destinasi yang terdaftar atas nama &amp; NIK Anda.</p>
            </div>
            <a href="{{ route('warga.pariwisata.create') }}" class="btn btn-yellow btn-sm">+ Ajukan Pariwisata Baru</a>
        </div>

        <div class="table-responsive">
            <table class="g-table">
                <thead>
                    <tr>
                        <th>Nama Wisata</th>
                        <th>Lokasi</th>
                        <th>Jam Buka</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pariwisatas as $wisata)
                        <tr>
                            <td class="font-bold text-gray-900">{{ $wisata->nama_wisata }}</td>
                            <td>{{ $wisata->lokasi }}</td>
                            <td>{{ $wisata->jam_buka ?: '-' }}</td>
                            <td>
                                @if($wisata->is_published)
                                    <span class="badge-green">Dipublikasikan</span>
                                @else
                                    <span class="badge-gray">Disembunyikan</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <div class="tbl-actions">
                                    <a href="{{ route('warga.pariwisata.edit', $wisata->id_pariwisata) }}" class="tbl-act-btn tbl-act-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Kelola Pariwisata
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-gray-500 py-6">Belum ada destinasi pariwisata yang terdaftar atas nama &amp; NIK Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
