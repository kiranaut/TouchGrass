@extends('layouts.touchgrass')
@section('title', 'Barang Bawaan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Barang Bawaan</h4>
    <a href="{{ route('packing-items.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Barang</th><th>Jumlah</th><th>Untuk Tempat</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->place->name }}</td>
            <td>
                <span class="badge text-bg-{{ $item->is_packed ? 'success' : 'secondary' }}">
                    {{ $item->is_packed ? 'Sudah dikemas' : 'Belum' }}
                </span>
            </td>
            <td class="text-nowrap">
                <a href="{{ route('packing-items.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('packing-items.destroy', $item) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus barang ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada barang.</td></tr>
    @endforelse
    </tbody>
</table></div></div>

<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection