@extends('layouts.app')

@section('title', 'Pilih Tiket Nonton | Layar Kita')

@section('page-styles')
body {
    background: #0F172A;
    color: #fff;
}

.order-nav {
    background: #0F172A;
    border-bottom: 1px solid rgba(255, 255, 255, .1);
}

.order-hero {
    background: linear-gradient(115deg, #1E293B, #0F172A 72%);
}

.gold-text {
    color: #D4AF37;
}

.order-search {
    max-width: 650px;
}

.order-search .input-group-text,
.order-search .form-control {
    border-color: #475569;
    background: #0F172A;
    color: #fff;
}

.order-search .form-control::placeholder {
    color: #94A3B8;
}

.genre-filter.active {
    border-color: #D4AF37;
    background: #D4AF37;
    color: #0F172A;
}

.film-card {
    width: 16rem;
    flex-shrink: 0;
    overflow: hidden;
    border: 0;
    border-radius: 10px;
    background: #fff;
    color: #0F172A;
}

.film-card img {
    width: 100%;
    aspect-ratio: 2 / 3;
    object-fit: cover;
}

.film-row {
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

.page-footer {
    background: #070B14;
    color: #94A3B8;
}
@endsection

@section('content')
<nav class="navbar navbar-expand-lg navbar-dark order-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-film text-danger me-2"></i>Layar Kita</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ticketNav" aria-controls="ticketNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="ticketNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link active" href="{{ route('tickets.index') }}">Tiket Nonton</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('snacks.index') }}">Jajan Bioskop</a></li>
            </ul>
            <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Kembali ke Etalase</a>
        </div>
    </div>
</nav>

<header class="order-hero py-5">
    <div class="container py-lg-3">
        <p class="gold-text text-uppercase small fw-bold mb-2">TIKET BIOSKOP</p>
        <h1 class="display-5 fw-bold mb-3">Pilih film untuk nonton bareng.</h1>
        <p class="text-white-50 fs-5 mb-4">Cari film, lihat detail, lalu pilih jam tayang dan kursimu.</p>
        <div class="input-group input-group-lg order-search shadow">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <label class="visually-hidden" for="filmSearch">Cari film</label>
            <input id="filmSearch" class="form-control" type="search" placeholder="Cari judul, genre, atau sutradara..." autocomplete="off">
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3" role="group" aria-label="Filter genre">
            @foreach (['Semua', 'Action', 'Horror', 'Drama', 'Sci-Fi'] as $genre)
                <button class="btn btn-sm btn-outline-light genre-filter {{ $loop->first ? 'active' : '' }}" type="button" data-genre="{{ $genre }}">{{ $genre }}</button>
            @endforeach
        </div>
    </div>
</header>

<main class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><p class="gold-text small fw-bold text-uppercase mb-1">SEDANG TAYANG</p><h2 class="fw-bold mb-0">Semua Film</h2></div>
            <span class="small text-white-50">Harga tiket Rp 40.000</span>
        </div>
        <div id="filmCatalog" class="d-flex flex-wrap gap-3">
            @forelse ($films as $film)
                <article class="card film-card film-item" data-title="{{ mb_strtolower($film->judul.' '.$film->genre.' '.$film->sutradara) }}" data-genre="{{ $film->genre }}">
                    <img src="{{ asset('uploads/films/'.$film->gambar) }}" alt="Poster {{ $film->judul }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between gap-2 mb-2"><span class="badge rounded-pill bg-danger">{{ $film->genre }}</span><span class="small text-secondary">{{ $film->tahun_rilis }}</span></div>
                        <h2 class="h5 fw-bold">{{ $film->judul }}</h2>
                        <p class="small text-secondary">Sutradara: {{ $film->sutradara }}</p>
                        <p class="fw-bold text-danger">Rp 40.000 / tiket</p>
                        <div class="mt-auto d-grid gap-2">
                            <a class="btn btn-outline-dark btn-sm" href="{{ route('films.show', $film) }}">Detail Film</a>
                            <a class="btn gold-button" href="{{ route('order.film', $film->getKey()) }}">Pilih Jam & Kursi</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-white-50">Belum ada film. Tambahkan film dari halaman admin.</p>
            @endforelse
        </div>
        <p id="emptyFilmSearch" class="text-white-50 mt-4 d-none">Film yang dicari tidak ditemukan.</p>
    </div>
</main>

<footer class="page-footer py-4">
    <div class="container d-flex justify-content-between flex-column flex-md-row gap-2">
        <a class="text-white text-decoration-none" href="{{ route('home') }}"><i class="bi bi-film text-danger me-2"></i>Layar Kita Bioskop</a>
        <a class="text-white-50" href="{{ route('snacks.index') }}">Lanjut pilih jajan bioskop</a>
    </div>
</footer>
@endsection

@section('page-scripts')
<script>
    $(function () {
        let selectedGenre = 'Semua';
        function filterFilms() {
            const query = $('#filmSearch').val().trim().toLocaleLowerCase('id-ID');
            let visible = 0;
            $('.film-item').each(function () {
                const item = $(this);
                const genreMatch = selectedGenre === 'Semua' || item.data('genre') === selectedGenre;
                const searchMatch = item.data('title').includes(query);
                item.toggle(genreMatch && searchMatch);
                if (genreMatch && searchMatch) visible++;
            });
            $('#emptyFilmSearch').toggleClass('d-none', visible !== 0);
        }
        $('.genre-filter').on('click', function () {
            $('.genre-filter').removeClass('active');
            $(this).addClass('active');
            selectedGenre = $(this).data('genre');
            filterFilms();
        });
        $('#filmSearch').on('input', filterFilms);
    });
</script>
@endsection
