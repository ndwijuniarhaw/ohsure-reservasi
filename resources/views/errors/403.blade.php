@extends('layout.user')

@section('title', 'Akses Ditolak - Oh Sure! Coffee & Eatery')

@section('content')
<div class="container py-5 text-center" style="min-height: 60vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h3 class="mb-3">Akses Ditolak</h3>
    <p class="text-muted mb-4">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
    </p>
    <a href="{{ route('user.beranda') }}" class="btn btn-warning fw-semibold">Kembali ke Beranda</a>
</div>
@endsection