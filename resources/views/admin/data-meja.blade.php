@extends('layout.admin')

@section('title', 'Data Tempat Duduk')
@section('subtitle', 'Daftar meja dan area duduk Oh Sure! Coffee & Eatery')

@section('content')
@include('admin._alert')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form action="{{ route('admin.meja.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control" placeholder="Cari nama meja...">
        <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-search"></i> Cari
        </button>
    </form>

    <a href="{{ route('admin.meja.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Tempat Duduk
    </a>
</div>

<div class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tipe / Nama Meja</th>
                    <th>Area</th>
                    <th>Kapasitas</th>
                    <th>Biaya & Ketentuan</th>
                    <th>Unit</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($meja as $item)
                    <tr>
                        <td>{{ $meja->firstItem() + $loop->index }}</td>
                        <td class="table-product-name">{{ $item->nama_meja }}</td>
                        <td>{{ $item->area->nama_area }}</td>
                        <td>{{ $item->kapasitas }} Orang</td>
                        <td>
                            @if ($item->harga_booking == 0)
                                <span class="badge-table success">Gratis (Free)</span>
                            @else
                                <strong>Rp {{ number_format($item->harga_booking, 0, ',', '.') }}</strong>
                                @if ($item->minimal_order > 0)
                                    <div class="small text-muted">Min. Order Rp {{ number_format($item->minimal_order, 0, ',', '.') }}</div>
                                @endif
                            @endif
                        </td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            @if ($item->stok > 0)
                                <span class="badge-table success">Tersedia</span>
                            @else
                                <span class="badge-table failed">Penuh</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.meja.show', $item) }}"
                                   class="btn-custom btn-custom-primary btn-custom-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('admin.meja.edit', $item) }}"
                                   class="btn-custom btn-custom-warning btn-custom-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.meja.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus tempat duduk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data tempat duduk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

   <div class="mt-3 px-3">
            {{ $meja->links() }}
        </div>
</div>
@endsection