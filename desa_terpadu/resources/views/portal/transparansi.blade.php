@extends('layouts.portal')

@section('title', 'Transparansi & Indeks Desa — ' . $portal->nama_desa)

@section('content')
    @include('partials._transparansi_body', ['inEditor' => false])
@endsection
