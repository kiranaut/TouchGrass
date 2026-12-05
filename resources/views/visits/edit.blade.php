@extends('layouts.touchgrass')
@section('title', 'Edit Kunjungan')

@section('content')
<h4 class="mb-3">Edit Catatan Kunjungan</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('visits.update', $visit) }}" method="POST">
        @csrf @method('PUT')
        @include('visits._form')
    </form>
</div></div>
@endsection