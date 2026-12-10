<x-app-layout>
    <x-slot name="header">Info &amp; Mading Desa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tb-crumb-link">Dashboard</a>
        <span class="tb-crumb-sep">/</span>
        <span class="tb-crumb-current">Info &amp; Mading Desa</span>
    </x-slot>
    <x-slot name="topbarActions">
        <a href="{{ route('operator.mading.index') }}" class="btn btn-yellow btn-sm">Kelola Mading Desa</a>
    </x-slot>

    <div class="space-y-5 w-full">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        {{-- Bento Header / Identitas Utama --}}
        <div class="bento-hero p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#86efac">Operator Portal Desa</p>
                <h2 style="font-size:1.45rem;font-weight:800;color:#fff;margin-top:4px;line-height:1.2">{{ $portal->nama_desa ?: 'Kelola Informasi & Mading Desa' }}</h2>
                <p style="font-size:.83rem;color:rgba(255,255,255,.78);margin-top:6px">Klik tombol <strong>Edit</strong> pada masing-masing kartu untuk mengubah data melalui panel samping tanpa memenuhi layar.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button type="button" onclick="openDesaSection('identitas', 'Edit Nama Desa')" class="btn btn-secondary">Edit Nama Desa</button>
                <a href="{{ route('operator.mading.index') }}" class="btn btn-yellow">Buka Mading Desa</a>
            </div>
        </div>

        @include('operator.desa._sections', ['portal' => $portal, 'perangkatList' => $perangkatList, 'redirectTo' => route('operator.desa.edit')])
    </div>
</x-app-layout>
