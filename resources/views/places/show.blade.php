@extends('layouts.touchgrass')
@section('title', $place->name)

@section('content')
<a href="{{ route('places.index') }}" class="btn btn-link px-0">&larr; Kembali</a>

<div class="card mb-4"><div class="card-body">
    <h3>{{ $place->name }}</h3>
    <p class="text-muted mb-2">📍 {{ $place->location }} &middot; {{ $place->category->name }}</p>
    <p>{{ $place->description ?? 'Tidak ada deskripsi.' }}</p>
    <span class="badge text-bg-warning">Prioritas: {{ ucfirst($place->priority) }}</span>
    <span class="badge text-bg-success">Status: {{ ucfirst($place->status) }}</span>
    <span class="badge text-bg-dark">Rp {{ number_format($place->estimated_cost, 0, ',', '.') }}</span>
</div></div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <strong>Riwayat Kunjungan</strong>
                <a href="{{ route('visits.create') }}" class="btn btn-sm btn-success">+ Tambah</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($place->visits as $visit)
                    <li class="list-group-item">
                        {{ $visit->visit_date->format('d M Y') }} &middot; ⭐ {{ $visit->rating }}/5
                        <div class="text-muted small">{{ $visit->notes }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada kunjungan.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <strong>Barang Bawaan</strong>
                <a href="{{ route('packing-items.create') }}" class="btn btn-sm btn-success">+ Tambah</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($place->packingItems as $item)
                    <li class="list-group-item">
                        {{ $item->is_packed ? '✅' : '⬜' }} {{ $item->item_name }} (x{{ $item->quantity }})
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada barang.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection