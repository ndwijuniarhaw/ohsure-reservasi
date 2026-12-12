@extends('layout.user')

@section('title', 'Pilihan Tempat Duduk - OhSure Coffee & Eatery')

@section('content')
<section class="bg-dark text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Pilihan Tempat Duduk</h1>
        <p class="text-white-50 mb-0">Pilih area dan tipe meja favoritmu sebelum datang ke OhSure Coffee &amp; Eatery.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            @forelse ($meja as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}"
                                 class="card-img-top"
                                 alt="{{ $item->nama_meja }}"
                                 style="height: 210px; object-fit: cover;"
                                 onerror="this.style.display='none'">
                        @endif

                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-warning text-dark">
                                    {{ $item->area->nama_area ?? 'Umum' }}
                                </span>
                                @if ($item->stok > 0)
                                    <span class="badge bg-success">Tersedia ({{ $item->stok }} unit)</span>
                                @else
                                    <span class="badge bg-danger">Stok Penuh</span>
                                @endif
                            </div>

                            <h5 class="card-title fw-bold mb-2">{{ $item->nama_meja }}</h5>

                            <ul class="list-unstyled text-muted small mb-4">
                                <li class="mb-1"><strong>Kapasitas:</strong> {{ $item->kapasitas }} Orang</li>
                                <li class="mb-1"><strong>Biaya Booking:</strong> Rp {{ number_format($item->harga_booking, 0, ',', '.') }} / unit</li>
                                <li><strong>Minimal Order:</strong> Rp {{ number_format($item->minimal_order, 0, ',', '.') }}</li>
                            </ul>

                            <div class="mt-auto">
                                @if ($item->stok > 0)
                                    @auth
                                        @if (!Auth::user()->isAdmin())
                                            <a href="{{ route('user.reservasi.create', $item) }}" class="btn btn-warning w-100 fw-semibold">
                                                Reservasi Meja
                                            </a>
                                        @else
                                            <span class="badge bg-secondary w-100 py-2">Login sebagai User untuk Reservasi</span>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-dark w-100">
                                            Login untuk Reservasi
                                        </a>
                                    @endauth
                                @else
                                    <button class="btn btn-secondary w-100" disabled>Stok Penuh</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted mb-0">Belum ada data tempat duduk tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection