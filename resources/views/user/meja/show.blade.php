@extends('layout.admin')

@section('title', 'Detail Tempat Duduk')
@section('subtitle', 'Informasi lengkap tipe tempat duduk')

@section('content')
<div class="text-start">
    <h4 class="mb-3">{{ $meja->nama_meja }}</h4>

    <img src="{{ $meja->foto_url }}" alt="Foto {{ $meja->nama_meja }}"
     class="img-thumbnail mb-3" style="max-height: 220px;">

    <table class="table table-borderless" style="max-width: 560px;">
        <tr>
            <th style="width: 180px;">Area</th>
            <td>{{ $meja->area->nama_area }}</td>
        </tr>
        <tr>
            <th>Kapasitas</th>
            <td>{{ $meja->kapasitas }} Orang</td>
        </tr>
        <tr>
            <th>Biaya Booking</th>
            <td>
                @if ($meja->harga_booking == 0)
                    <span class="badge-table success">Gratis (Free)</span>
                @else
                    Rp {{ number_format($meja->harga_booking, 0, ',', '.') }}
                @endif
            </td>
        </tr>
        <tr>
            <th>Minimal Order</th>
            <td>
                @if ($meja->minimal_order == 0)
                    Tidak ada minimal order
                @else
                    Rp {{ number_format($meja->minimal_order, 0, ',', '.') }}
                @endif
            </td>
        </tr>
        <tr>
            <th>Unit Tersedia</th>
            <td>{{ $meja->stok }} Unit</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if ($meja->stok > 0)
                    <span class="badge-table success">Tersedia</span>
                @else
                    <span class="badge-table failed">Penuh</span>
                @endif
            </td>
        </tr>
    </table>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.meja.edit', $meja) }}" class="btn-custom btn-custom-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.meja.index') }}" class="btn-custom btn-custom-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection