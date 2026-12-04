@extends('layouts.touchgrass')
@section('title', 'Tempat Wisata')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Tempat Wisata</h4>
    <a href="{{ route('places.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="wishlist" @selected(request('status') == 'wishlist')>Wishlist</option>
            <option value="dikunjungi" @selected(request('status') == 'dikunjungi')>Dikunjungi</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-success w-100">Filter</button></div>
</form>

<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Nama</th><th>Kategori</th><th>Lokasi</th><th>Biaya</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($places as $place)
        <tr>
            <td><a href="{{ route('places.show', $place) }}">{{ $place->name }}</a></td>
            <td>{{ $place->category->name }}</td>
            <td>{{ $place->location }}</td>
            <td>Rp {{ number_format($place->estimated_cost, 0, ',', '.') }}</td>
            <td><span class="badge text-bg-{{ $place->priority == 'tinggi' ? 'danger' : ($place->priority == 'sedang' ? 'warning' : 'secondary') }}">{{ ucfirst($place->priority) }}</span></td>
            <td><span class="badge text-bg-{{ $place->status == 'dikunjungi' ? 'primary' : 'success' }}">{{ ucfirst($place->status) }}</span></td>
            <td class="text-nowrap">
                @if ($place->status == 'wishlist')
                    <form action="{{ route('places.visited', $place) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-primary">Tandai Dikunjungi</button>
                    </form>
                @endif
                <a href="{{ route('places.edit', $place) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('places.destroy', $place) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus tempat ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada tempat wisata.</td></tr>
    @endforelse
    </tbody>
</table></div></div>

<div class="mt-3">{{ $places->links('pagination::bootstrap-5') }}</div>
@endsection