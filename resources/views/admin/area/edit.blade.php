@extends('layout.admin')

@section('title', 'Ubah Area')
@section('subtitle', 'Perbarui nama area tempat duduk yang dipilih')

@section('content')
<div class="text-start">
    <form action="{{ route('admin.area.update', $area) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin.area._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.area.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection