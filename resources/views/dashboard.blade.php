
@extends('layouts.touchgrass')

@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Halo, {{ auth()->user()->name }}!</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <div>Total Tempat</div>
                <h2>{{ $totalPlaces }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <div>Masih Wishlist</div>
                <h2>{{ $totalWishlist }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <div>Sudah Dikunjungi</div>
                <h2>{{ $totalVisited }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-dark">
            <div class="card-body">
                <div>Estimasi Biaya Wishlist</div>
                <h5 class="mt-2">
                    Rp {{ number_format($totalCost, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <strong>Tempat Terbaru</strong>
        <a href="{{ route('places.create') }}" class="btn btn-success btn-sm">
            + Tambah Tempat
        </a>
    </div>

    <ul class="list-group list-group-flush">
        @forelse ($latestPlaces as $place)
            <li class="list-group-item d-flex justify-content-between">
                <a href="{{ route('places.show', $place) }}">
                    {{ $place->name }}
                </a>

                <span class="badge text-bg-secondary">
                    {{ $place->category->name }}
                </span>
            </li>
        @empty
            <li class="list-group-item text-muted">
                Belum ada data.
            </li>
        @endforelse
    </ul>
</div>
@endsection
