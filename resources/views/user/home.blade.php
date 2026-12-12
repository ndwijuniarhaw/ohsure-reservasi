@extends('layout.user')

@section('title', 'OhSure Coffee & Eatery - Reservasi Tempat Duduk')

@section('content')
<!-- HERO SECTION -->
<section class="bg-dark text-white text-center py-5">
    <div class="container py-4">
        <h1 class="display-5 fw-bold mb-3">Reservasi Tempat Duduk Favoritmu</h1>
        <p class="lead text-secondary mb-4">
            Pilih area Indoor AC, Outdoor Garden, atau VIP Room sebelum datang ke OhSure Coffee & Eatery.
        </p>
        <a href="{{ route('user.katalog-meja') }}" class="btn btn-warning fw-semibold px-4 py-2">
            Lihat Pilihan Meja &rarr;
        </a>
    </div>
</section>

<!-- KEUNGGULAN AREA -->
<section class="container py-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="card-body">
                    <i class="bi bi-snow2 fs-1 text-info mb-3 d-block"></i>
                    <h5 class="fw-bold">Indoor AC</h5>
                    <p class="text-muted small mb-0">
                        Suasana sejuk dan tenang, dilengkapi colokan listrik untuk bekerja atau belajar.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="card-body">
                    <i class="bi bi-tree fs-1 text-success mb-3 d-block"></i>
                    <h5 class="fw-bold">Outdoor Garden</h5>
                    <p class="text-muted small mb-0">
                        Area terbuka hijau yang nyaman untuk bersantai bersama teman.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="card-body">
                    <i class="bi bi-people fs-1 text-warning mb-3 d-block"></i>
                    <h5 class="fw-bold">VIP / Meeting Room</h5>
                    <p class="text-muted small mb-0">
                        Ruang privat berkapasitas besar untuk diskusi kelompok maupun rapat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection