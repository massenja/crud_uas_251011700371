@extends('admin.layout')

@section('title', 'Dashboard Admin | Cine man')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <p class="text-secondary mb-1">Ringkasan pengelolaan bioskop</p>
        <h1 class="h2 fw-bold mb-0">Dashboard</h1>
    </div>
</div>
<div class="row g-4">
    <div class="col-sm-6">
        <div class="card content-card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div><p class="text-secondary mb-1">Total Film</p><p class="display-5 fw-bold mb-3">{{ $filmCount }}</p></div>
                    <span class="rounded-circle bg-danger-subtle text-crimson p-3"><i class="bi bi-camera-reels fs-4"></i></span>
                </div>
                <a class="btn btn-crimson" href="{{ route('admin.films.index') }}">Kelola Data Film</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card content-card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div><p class="text-secondary mb-1">Total Menu</p><p class="display-5 fw-bold mb-3">{{ $menuCount }}</p></div>
                    <span class="rounded-circle bg-warning-subtle text-warning p-3"><i class="bi bi-cup-straw fs-4"></i></span>
                </div>
                <a class="btn btn-outline-warning text-dark" href="{{ route('admin.menus.index') }}">Kelola Jajan Bioskop</a>
            </div>
        </div>
    </div>
</div>
<div class="card content-card mt-4">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div><h2 class="h5 fw-bold">Laporan katalog</h2><p class="text-secondary mb-0">Buka pratinjau PDF di browser, lalu unduh jika diperlukan.</p></div>
        <a class="btn btn-dark" href="{{ route('admin.export-pdf') }}"><i class="bi bi-eye me-2"></i>Pratinjau Laporan PDF</a>
    </div>
</div>
@endsection
