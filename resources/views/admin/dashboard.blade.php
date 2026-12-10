@extends('layout.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan ketersediaan tempat duduk Oh Sure! Coffee & Eatery')

@section('content')
<div class="row g-4 text-start">
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Total Tipe Meja</h6>
                    <h3 class="card-value">{{ $totalTipeMeja }}</h3>
                </div>
                <i class="bi bi-grid-3x3-gap card-icon text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Meja Tersedia</h6>
                    <h3 class="card-value">{{ $mejaTersedia }}</h3>
                </div>
                <i class="bi bi-check-circle card-icon text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Meja Penuh</h6>
                    <h3 class="card-value">{{ $mejaPenuh }}</h3>
                </div>
                <i class="bi bi-x-circle card-icon text-danger"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Total Area</h6>
                    <h3 class="card-value">{{ $totalArea }}</h3>
                </div>
                <i class="bi bi-geo-alt card-icon text-warning"></i>
            </div>
        </div>
    </div>
</div>
@endsection