@extends('layout.admin')

@section('title', 'Ubah Tempat Duduk')
@section('subtitle', 'Perbarui data tempat duduk yang dipilih')

@section('content')
<div class="text-start">
    <form action="{{ route('admin.meja.update', $meja) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.meja._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.meja.index') }}" class="btn-custom btn-custom-secondary">
                Batal
            </a>
        </div>
    </form>enctype="multipart/form-data"
</div>
@endsection