@extends('layouts.touchgrass')
@section('title', 'Tambah Barang')

@section('content')
<h4 class="mb-3">Tambah Barang Bawaan</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('packing-items.store') }}" method="POST">
        @csrf
        @include('packing-items._form')
    </form>
</div></div>
@endsection