@extends('layouts.portal')

@section('title', 'Mading Desa — ' . $portal->nama_desa)

@section('content')
<style>
    .mading-page-wrapper .mading-torn-sheet-wrap {
        width: 100%;
        margin-left: 0;
        margin-right: 0;
    }
</style>
<div class="mading-page-wrapper w-full" style="overflow-x: clip;">
    @include('portal.desa._mading-story-wall')
</div>
@endsection
