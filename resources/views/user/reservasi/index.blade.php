@extends('layout.user')

@section('title', 'Reservasi Saya - OhSure Coffee & Eatery')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Reservasi Saya</h3>
            <p class="text-muted mb-0">Daftar riwayat pemesanan tempat duduk atas nama {{ Auth::user()->name }}.</p>
        </div>
        <a href="{{ route('user.katalog-meja') }}" class="btn btn-warning fw-semibold">
            + Buat Reservasi Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tempat Duduk</th>
                        <th>Jadwal Kedatangan</th>
                        <th>Jumlah</th>
                        <th>Total Biaya</th>
                        <th>Catatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $item->meja->nama_meja }}</div>
                                <small class="text-muted">{{ $item->meja->area->nama_area }}</small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d M Y') }}<br>
                                <small class="text-muted">Pukul {{ substr($item->jam_reservasi, 0, 5) }} WIB</small>
                            </td>
                            <td>{{ $item->jumlah_unit }} Unit</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                            <td>
                                @if ($item->status === 'Dikonfirmasi')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @elseif ($item->status === 'Selesai')
                                    <span class="badge bg-primary">Selesai</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Kamu belum memiliki riwayat reservasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection