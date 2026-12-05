@extends('layouts.touchgrass')
@section('title', 'Tambah Kunjungan')

@section('content')
<h4 class="mb-3">Tambah Catatan Kunjungan</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('visits.store') }}" method="POST">
        @csrf
        @include('visits._form')
    </form>
</div></div>
@endsection