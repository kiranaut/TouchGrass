@extends('layouts.touchgrass')
@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Kategori</h4>
    <a href="{{ route('categories.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Jumlah Tempat</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($categories as $category)
        <tr>
            <td>{{ $categories->firstItem() + $loop->index }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description ?? '-' }}</td>
            <td>{{ $category->places_count }}</td>
            <td>
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada kategori.</td></tr>
    @endforelse
    </tbody>
</table></div></div>

<div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection