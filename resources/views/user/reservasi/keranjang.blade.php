@extends('layout.user')

@section('title', 'Keranjang Reservasi - OhSure Coffee & Eatery')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Keranjang Reservasi</h3>
            <p class="text-muted mb-0">Periksa kembali jadwal dan pilihan meja sebelum konfirmasi checkout.</p>
        </div>
        <a href="{{ route('user.katalog-meja') }}" class="btn btn-outline-dark">
            + Tambah Meja Lain
        </a>
    </div>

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

    @if (empty($keranjang))
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <h5 class="text-muted mb-3">Keranjang reservasi kamu masih kosong.</h5>
                <a href="{{ route('user.katalog-meja') }}" class="btn btn-warning fw-semibold px-4">
                    Lihat Pilihan Tempat Duduk
                </a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Tempat Duduk</th>
                            <th>Jadwal Kedatangan</th>
                            <th>Jumlah</th>
                            <th>Subtotal Booking</th>
                            <th>Catatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach ($keranjang as $id => $item)
                            @php $grandTotal += $item['total_harga']; @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item['nama_meja'] }}</div>
                                    <span class="badge bg-secondary">{{ $item['nama_area'] }}</span>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item['tanggal_reservasi'])->format('d M Y') }}<br>
                                    <small class="text-muted">Pukul {{ $item['jam_reservasi'] }} WIB</small>
                                </td>
                                <td>{{ $item['jumlah_unit'] }} Unit</td>
                                <td class="fw-semibold">Rp {{ number_format($item['total_harga'], 0, ',', '.') }}</td>
                                <td>{{ $item['catatan'] }}</td>
                                <td class="text-center">
                                    <form action="{{ route('user.keranjang.hapus', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="text-muted">Total Biaya Booking:</span>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h4>
                </div>
                <form action="{{ route('user.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-lg fw-bold px-5">
                        Konfirmasi &amp; Checkout Reservasi
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection