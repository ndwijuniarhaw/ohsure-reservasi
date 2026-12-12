@extends('layout.user')

@section('title', 'Buat Reservasi - OhSure Coffee & Eatery')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('user.katalog-meja') }}" class="btn btn-outline-secondary btn-sm mb-3">
                &larr; Kembali ke Pilihan Tempat Duduk
            </a>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0">Form Reservasi Tempat Duduk</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-light border d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="badge bg-warning text-dark mb-1">{{ $meja->area->nama_area }}</span>
                            <h5 class="mb-1 fw-bold">{{ $meja->nama_meja }}</h5>
                            <small class="text-muted">
                                Kapasitas {{ $meja->kapasitas }} Orang &bull;
                                Biaya Booking: Rp {{ number_format($meja->harga_booking, 0, ',', '.') }}/unit &bull;
                                Min. Order: Rp {{ number_format($meja->minimal_order, 0, ',', '.') }}
                            </small>
                        </div>
                        <span class="badge bg-success fs-6">Sisa Stok: {{ $meja->stok }}</span>
                    </div>

                    <form action="{{ route('user.reservasi.tambah', $meja) }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal_reservasi" class="form-label fw-semibold">Tanggal Kedatangan</label>
                                <input type="date" id="tanggal_reservasi" name="tanggal_reservasi"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old('tanggal_reservasi', date('Y-m-d')) }}"
                                       class="form-control @error('tanggal_reservasi') is-invalid @enderror" required>
                                @error('tanggal_reservasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="jam_reservasi" class="form-label fw-semibold">Jam Kedatangan</label>
                                <input type="time" id="jam_reservasi" name="jam_reservasi"
                                       value="{{ old('jam_reservasi', '19:00') }}"
                                       class="form-control @error('jam_reservasi') is-invalid @enderror" required>
                                @error('jam_reservasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="jumlah_unit" class="form-label fw-semibold">Jumlah Unit Meja</label>
                                <input type="number" id="jumlah_unit" name="jumlah_unit"
                                       min="1" max="{{ $meja->stok }}"
                                       value="{{ old('jumlah_unit', 1) }}"
                                       class="form-control @error('jumlah_unit') is-invalid @enderror" required>
                                @error('jumlah_unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="catatan" class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                                <input type="text" id="catatan" name="catatan"
                                       value="{{ old('catatan') }}"
                                       placeholder="Contoh: Dekat colokan / bawa anak kecil"
                                       class="form-control @error('catatan') is-invalid @enderror">
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('user.katalog-meja') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-warning fw-semibold px-4">
                                Masukkan ke Keranjang &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection