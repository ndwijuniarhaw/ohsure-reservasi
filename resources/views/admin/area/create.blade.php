@extends('layout.admin')

@section('title', 'Tambah Area')
@section('subtitle', 'Tambahkan area tempat duduk baru di Oh Sure! Coffee & Eatery')

@section('content')
<div class="text-start">
    <form action="{{ route('admin.area.store') }}" method="POST">
        @csrf

        @include('admin.area._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan
            </button>
            <a href="{{ route('admin.area.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection