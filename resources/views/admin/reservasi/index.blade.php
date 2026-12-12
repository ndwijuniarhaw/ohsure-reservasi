@extends('layout.admin')

@section('title', 'Data Reservasi')
@section('subtitle', 'Daftar transaksi pemesanan tempat duduk pengunjung')

@section('content')
@include('admin._alert')

<div class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pemesan</th>
                    <th>Tempat Duduk</th>
                    <th>Jadwal</th>
                    <th>Unit</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th class="text-center">Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservasi as $item)
                    <tr>
                        <td>{{ $reservasi->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="table-product-name">{{ $item->user->name }}</div>
                            <small class="text-muted">{{ $item->user->email }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->meja->nama_meja }}</div>
                            <small class="text-muted">{{ $item->meja->area->nama_area }}</small>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d M Y') }}<br>
                            <small class="text-muted">{{ substr($item->jam_reservasi, 0, 5) }} WIB</small>
                        </td>
                        <td>{{ $item->jumlah_unit }} Unit</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->status === 'Dikonfirmasi')
                                <span class="badge-table success">Dikonfirmasi</span>
                            @elseif ($item->status === 'Selesai')
                                <span class="badge-table warning">Selesai</span>
                            @else
                                <span class="badge-table failed">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.reservasi.status', $item) }}" method="POST" class="d-flex justify-content-center gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <option value="Dikonfirmasi" @selected($item->status === 'Dikonfirmasi')>Dikonfirmasi</option>
                                    <option value="Selesai" @selected($item->status === 'Selesai')>Selesai</option>
                                    <option value="Dibatalkan" @selected($item->status === 'Dibatalkan')>Dibatalkan</option>
                                </select>
                                <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada transaksi reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $reservasi->links() }}
    </div>
</div>
@endsection