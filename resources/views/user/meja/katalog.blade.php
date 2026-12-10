@extends('layout.user')

@section('title', 'Pilihan Tempat Duduk - Oh Sure! Coffee & Eatery')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Pilihan Tempat Duduk</h2>
        <p class="text-muted">Reservasi meja Indoor, Outdoor (Smoking Area), atau Meeting Room di Oh Sure! Coffee & Eatery</p>
    </div>

    <div class="row g-4">
        @forelse ($meja as $item)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                <img src="{{ $item->foto_url }}" class="card-img-top"
                 style="height: 190px; object-fit: cover;" alt="{{ $item->nama_meja }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-dark">{{ $item->area->nama_area }}</span>
                            @if ($item->stok > 0)
                                <span class="badge bg-success">Tersedia ({{ $item->stok }} Unit)</span>
                            @else
                                <span class="badge bg-danger">Penuh</span>
                            @endif
                        </div>

                        <h5 class="card-title fw-bold mt-1">{{ $item->nama_meja }}</h5>
                        <p class="card-text text-muted small mb-3">
                            <i class="bi bi-people-fill me-1"></i> Kapasitas maksimal: <strong>{{ $item->kapasitas }} Orang</strong>
                        </p>

                        <div class="mt-auto pt-3 border-top">
                            @if ($item->harga_booking == 0)
                                <div class="fw-bold text-success">Gratis Reservasi (Free)</div>
                            @else
                                <div class="fw-bold text-primary">Biaya Booking: Rp {{ number_format($item->harga_booking, 0, ',', '.') }}</div>
                                @if ($item->minimal_order > 0)
                                    <div class="small text-danger fw-semibold">*Minimal Order: Rp {{ number_format($item->minimal_order, 0, ',', '.') }}</div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada pilihan tempat duduk yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection