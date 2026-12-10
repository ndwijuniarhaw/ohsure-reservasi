@extends('layout.admin')

@section('title', 'Tambah Tempat Duduk')
@section('subtitle', 'Isi formulir berikut untuk menambah tipe meja baru')

@section('content')
<div class="text-start">
    <form action="{{ route('admin.meja.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('admin.meja._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan
            </button>
            <a href="{{ route('admin.meja.index') }}" class="btn-custom btn-custom-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection