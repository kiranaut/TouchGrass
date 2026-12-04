@extends('layouts.touchgrass')
@section('title', 'Edit Barang')

@section('content')
<h4 class="mb-3">Edit Barang Bawaan</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('packing-items.update', $item) }}" method="POST">
        @csrf @method('PUT')
        @include('packing-items._form')
    </form>
</div></div>
@endsection