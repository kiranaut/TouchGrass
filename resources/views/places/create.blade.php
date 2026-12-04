@extends('layouts.touchgrass')
@section('title', 'Tambah Tempat')

@section('content')
<h4 class="mb-3">Tambah Tempat Wisata</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('places.store') }}" method="POST">
        @csrf
        @include('places._form')
    </form>
</div></div>
@endsection