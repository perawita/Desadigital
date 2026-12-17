@extends('layouts.portal')

@section('title', 'Kontak Darurat — ' . $portal->nama_desa)

@section('content')
    @include('partials._kontak_darurat_page', [
        'inEditor' => false,
        'portal'   => $portal,
        'kontaks'  => $kontaks,
    ])
@endsection
