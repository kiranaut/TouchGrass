@extends('layouts.touchgrass')
@section('title', 'Kunjungan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Catatan Kunjungan</h4>
    <a href="{{ route('visits.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Tempat</th><th>Tanggal</th><th>Rating</th><th>Catatan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($visits as $visit)
        <tr>
            <td>{{ $visit->place->name }}</td>
            <td>{{ $visit->visit_date->format('d M Y') }}</td>
            <td>⭐ {{ $visit->rating }}/5</td>
            <td>{{ $visit->notes ?? '-' }}</td>
            <td class="text-nowrap">
                <a href="{{ route('visits.edit', $visit) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('visits.destroy', $visit) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus catatan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada kunjungan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>

<div class="mt-3">{{ $visits->links('pagination::bootstrap-5') }}</div>
@endsection