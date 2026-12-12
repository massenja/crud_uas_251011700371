@extends('layouts.app')

@section('title', 'Layar Kita | Bioskop')

@section('page-styles')
body {
    background: #0F172A;
    color: #fff;
}

.shop-nav {
    background: #0F172A;
    border-bottom: 1px solid rgba(255, 255, 255, .1);
}

.shop-nav .nav-link {
    color: #cbd5e1;
}

.shop-nav .nav-link:hover {
    color: #D4AF37;
}

.home-slide {
    position: relative;
    min-height: 420px;
    overflow: hidden;
    background: #0F172A;
}

.home-slide::after {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, #0F172A 0%, rgba(15, 23, 42, .94) 40%, rgba(15, 23, 42, .25) 76%, rgba(15, 23, 42, .72) 100%);
    content: "";
}

.home-slide-image {
    position: absolute;
    top: 0;
    right: 0;
    width: 55%;
    height: 100%;
    object-fit: cover;
    object-position: center 25%;
    opacity: .8;
}

.home-slide-content {
    position: relative;
    z-index: 2;
    display: flex;
    min-height: 420px;
    align-items: center;
}

.home-slide-copy {
    max-width: 520px;
}

.gold-text {
    color: #D4AF37;
}

.home-section {
    background: #0F172A;
}

.coming-soon-section {
    background: #111b31;
}

.home-promo-section {
    background: #0F172A;
}

.home-card {
    width: 15rem;
    flex-shrink: 0;
    overflow: hidden;
    border: 0;
    border-radius: 9px;
    color: #0F172A;
}

.home-poster {
    width: 100%;
    aspect-ratio: 2 / 3;
    object-fit: cover;
}

.home-row {
    scrollbar-width: thin;
}

.gold-button {
    border-color: #D4AF37;
    background: #D4AF37;
    color: #0F172A;
    font-weight: 700;
}

.gold-button:hover {
    border-color: #F59E0B;
    background: #F59E0B;
    color: #0F172A;
}

.coming-card {
    width: 155px;
    max-width: 205px;
    flex: 1 1 155px;
}

.coming-image {
    display: grid;
    aspect-ratio: 2 / 3;
    place-items: center;
    border: 1px solid rgba(212, 175, 55, .35);
    border-radius: 8px;
    background: linear-gradient(145deg, #1E293B, #0F172A 60%, #4a1f2c);
    color: #D4AF37;
    text-align: center;
}

.promo-placeholder {
    display: grid;
    min-height: 145px;
    place-items: center;
    border: 1px solid rgba(212, 175, 55, .3);
    border-radius: 8px;
    background: linear-gradient(120deg, #1E293B, #334155 55%, #7f1d3f);
    color: #fff;
    text-align: center;
}

.promo-placeholder:nth-child(2) {
    background: linear-gradient(120deg, #1E293B, #374151 55%, #8a6b22);
}

.promo-placeholder:nth-child(3) {
    background: linear-gradient(120deg, #0f3c45, #1E293B 55%, #7f1d3f);
}

.promo-placeholder span {
    padding: 1rem 1.4rem;
    border: 1px dashed rgba(255, 255, 255, .55);
    border-radius: 6px;
    font-size: .8rem;
    letter-spacing: .08em;
}

.shop-choice {
    height: 100%;
    border: 1px solid rgba(255, 255, 255, .1);
    border-radius: 10px;
    background: #1E293B;
}

.shop-choice i {
    color: #D4AF37;
}

.site-footer {
    background: #070B14;
    color: #94A3B8;
}

@media (max-width: 767.98px) {
    .home-slide,
    .home-slide-content {
        min-height: 500px;
    }

    .home-slide-image {
        width: 100%;
        opacity: .36;
    }

    .home-slide::after {
        background: linear-gradient(180deg, rgba(15, 23, 42, .1), rgba(15, 23, 42, .97) 62%, #0F172A);
    }

    .home-slide-content {
        align-items: flex-end;
        padding-bottom: 3rem;
    }
}
@endsection

@section('content')
<nav class="navbar navbar-expand-lg navbar-dark shop-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-film text-danger me-2"></i>Layar Kita</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#shopNav" aria-controls="shopNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="shopNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('tickets.index') }}">Tiket Nonton</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('snacks.index') }}">Jajan Bioskop</a></li>
            </ul>
            <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login Admin</a>
        </div>
    </div>
</nav>

<main>
    <section aria-label="Film unggulan">
        <div id="homeCarousel" class="carousel slide">
            @if ($films->isNotEmpty())
                <div class="carousel-indicators">
                    @foreach ($films->take(4) as $index => $film)
                        <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-label="Film unggulan {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif
            <div class="carousel-inner">
                @forelse ($films->take(4) as $index => $film)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="home-slide">
                            <img class="home-slide-image" src="{{ asset('uploads/films/'.$film->gambar) }}" alt="Poster {{ $film->judul }}">
                            <div class="container home-slide-content">
                                <div class="home-slide-copy">
                                    <p class="gold-text small fw-bold text-uppercase mb-2">LAYAR KITA · SEDANG TAYANG</p>
                                    <h1 class="display-4 fw-bold">{{ $film->judul }}</h1>
                                    <p class="text-white-50">{{ $film->genre }} · {{ $film->tahun_rilis }} · Sutradara {{ $film->sutradara }}</p>
                                    <p class="fw-semibold mb-4">Tiket mulai <span class="gold-text">Rp 40.000</span></p>
                                    <a class="btn gold-button btn-lg" href="{{ route('order.film', $film->getKey()) }}">Pesan Tiket</a>
                                    <a class="btn btn-outline-light btn-lg ms-2" href="{{ route('tickets.index') }}">Lihat Semua Film</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <div class="home-slide">
                            <div class="container home-slide-content">
                                <div class="home-slide-copy">
                                    <p class="gold-text small fw-bold text-uppercase">LAYAR KITA CINEMA</p>
                                    <h1 class="display-4 fw-bold">Siapkan cerita untuk akhir pekanmu.</h1>
                                    <p class="text-white-50">Film pilihan akan tampil di etalase ini.</p>
                                    <a class="btn gold-button btn-lg" href="{{ route('tickets.index') }}">Jelajahi Tiket</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            @if ($films->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Sebelumnya</span></button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Berikutnya</span></button>
            @endif
        </div>
    </section>

    <section id="sedang-tayang" class="home-section py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div><p class="gold-text small fw-bold text-uppercase mb-1">PILIHAN PEKAN INI</p><h2 class="fw-bold mb-0">Sedang Tayang</h2></div>
                <a class="btn btn-outline-light btn-sm" href="{{ route('tickets.index') }}">Semua film <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="d-flex overflow-x-auto gap-3 pb-3 home-row">
                @forelse ($films as $film)
                    <article class="card home-card">
                        <img class="home-poster" src="{{ asset('uploads/films/'.$film->gambar) }}" alt="Poster {{ $film->judul }}">
                        <div class="card-body">
                            <span class="badge rounded-pill bg-danger mb-2">{{ $film->genre }}</span>
                            <h3 class="h5 fw-bold">{{ $film->judul }}</h3>
                            <p class="small text-secondary mb-1">{{ $film->tahun_rilis }} · {{ $film->sutradara }}</p>
                            <a class="btn gold-button w-100 mt-2" href="{{ route('order.film', $film->getKey()) }}">Pesan Tiket · Rp 40.000</a>
                        </div>
                    </article>
                @empty
                    <p class="text-white-50">Belum ada film. Tambahkan film dari halaman admin agar etalase tampil.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="coming-soon-section py-5">
        <div class="container">
            <p class="gold-text small fw-bold text-uppercase mb-1">SEGERA HADIR</p>
            <h2 class="fw-bold mb-1">Akan Tayang</h2>
            <p class="text-white-50 mb-4">Slot poster untuk film mendatang. Ganti placeholder ini dengan materi film pilihan Anda.</p>
            <div class="d-flex flex-wrap gap-3">
                @foreach (range(1, 5) as $placeholder)
                    <div class="coming-card">
                        <div class="coming-image"><div><i class="bi bi-film fs-2 d-block mb-2"></i><span class="small fw-semibold">POSTER AKAN TAYANG</span></div></div>
                        <p class="small text-white-50 mt-2 mb-0">Film segera hadir {{ $placeholder }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="home-promo-section py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div><p class="gold-text small fw-bold text-uppercase mb-1">PILIHAN SPESIAL</p><h2 class="fw-bold mb-0">Promo Menarik Untuk Kamu</h2></div>
                <a class="btn btn-outline-light btn-sm" href="{{ route('snacks.index') }}">Lihat jajan</a>
            </div>
            <div class="row g-3">
                @foreach (range(1, 3) as $placeholder)
                    <div class="col-md-4"><div class="promo-placeholder"><span>AREA FOTO PROMO {{ $placeholder }}</span></div></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-3">
            <div class="col-md-6">
                <a class="shop-choice d-flex align-items-center gap-3 p-4 text-decoration-none text-white" href="{{ route('tickets.index') }}">
                    <i class="bi bi-ticket-perforated fs-1"></i><span><strong class="d-block fs-5">Pilih tiket nonton</strong><small class="text-white-50">Cari film, pilih jam dan kursi.</small></span><i class="bi bi-arrow-right ms-auto"></i>
                </a>
            </div>
            <div class="col-md-6">
                <a class="shop-choice d-flex align-items-center gap-3 p-4 text-decoration-none text-white" href="{{ route('snacks.index') }}">
                    <i class="bi bi-cup-straw fs-1"></i><span><strong class="d-block fs-5">Pesan jajan bioskop</strong><small class="text-white-50">Pilih makanan dan minuman.</small></span><i class="bi bi-arrow-right ms-auto"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span><i class="bi bi-film text-danger me-2"></i>Layar Kita Bioskop</span>
        <span class="small">Pilih film. Ajak teman. Nikmati ceritanya.</span>
    </div>
</footer>
@endsection

@section('page-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carouselElement = document.getElementById('homeCarousel');
        if (carouselElement && carouselElement.querySelectorAll('.carousel-item').length > 1) {
            bootstrap.Carousel.getOrCreateInstance(carouselElement, {
                interval: 4500,
                pause: false,
                ride: 'carousel',
                wrap: true
            }).cycle();
        }
    });
</script>
@endsection
