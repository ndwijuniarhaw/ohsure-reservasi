@extends('layout.admin')

@section('title', 'Data Area')
@section('subtitle', 'Area tempat duduk yang tersedia di Oh Sure! Coffee & Eatery')

@section('content')
@include('admin._alert')

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.area.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Area
    </a>
</div>

<div class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Area</th>
                    <th>Jumlah Tipe Meja</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($area as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="table-product-name">{{ $item->nama_area }}</td>
                        <td>{{ $item->meja_count }} Tipe Meja</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.area.edit', $item) }}"
                                   class="btn-custom btn-custom-warning btn-custom-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.area.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Area ini memiliki {{ $item->meja_count }} tipe meja. Semua meja di area ini akan ikut terhapus. Lanjutkan?')">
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
                        <td colspan="4" class="text-center">Belum ada data area.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
