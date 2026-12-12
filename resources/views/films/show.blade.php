@extends('layouts.app')

@section('title', $film->judul.' | Layar Kita')

@section('content')
<nav class="navbar navbar-dark navbar-cinema">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-film brand-mark me-2"></i>Layar Kita</a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Kembali ke Beranda</a>
    </div>
</nav>
<main class="container py-5">
    <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-md-5 col-lg-4">
            <img class="img-fluid rounded-4 shadow" src="{{ asset('uploads/films/'.$film->gambar) }}" alt="Poster {{ $film->judul }}">
        </div>
        <div class="col-md-7 col-lg-8">
            <span class="badge rounded-pill genre-badge mb-3">{{ $film->genre }}</span>
            <h1 class="display-5 fw-bold">{{ $film->judul }}</h1>
            <p class="text-secondary">Film pilihan untuk menemani waktumu di bioskop.</p>
            <dl class="row mt-4">
                <dt class="col-sm-3">Sutradara</dt><dd class="col-sm-9">{{ $film->sutradara }}</dd>
                <dt class="col-sm-3">Tahun Rilis</dt><dd class="col-sm-9">{{ $film->tahun_rilis }}</dd>
                <dt class="col-sm-3">Harga Tiket</dt><dd class="col-sm-9 fw-bold">Rp 40.000</dd>
            </dl>
            <a class="btn btn-crimson btn-lg mt-3" href="{{ route('home') }}#film">Lihat Jadwal & Pesan</a>
        </div>
    </div>
</main>
@endsection
