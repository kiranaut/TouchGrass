@extends('layouts.touchgrass')
@section('title', 'Edit Tempat')

@section('content')
<h4 class="mb-3">Edit Tempat Wisata</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('places.update', $place) }}" method="POST">
        @csrf @method('PUT')
        @include('places._form')
    </form>
</div></div>
@endsection