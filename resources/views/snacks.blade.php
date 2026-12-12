@extends('layouts.app')

@section('title', 'Jajan Bioskop | Layar Kita')

@section('page-styles')
body {
    background: #0F172A;
    color: #fff;
}

.snack-nav {
    background: #0F172A;
    border-bottom: 1px solid rgba(255, 255, 255, .1);
}

.snack-hero {
    background: linear-gradient(115deg, #1E293B, #0F172A 72%);
}

.gold-text {
    color: #D4AF37;
}

.snack-search {
    max-width: 650px;
}

.snack-search .input-group-text,
.snack-search .form-control {
    border-color: #475569;
    background: #0F172A;
    color: #fff;
}

.snack-search .form-control::placeholder {
    color: #94A3B8;
}

.snack-filter.active {
    border-color: #D4AF37;
    background: #D4AF37;
    color: #0F172A;
}

.snack-card {
    width: 17rem;
    flex-shrink: 0;
    overflow: hidden;
    border: 0;
    border-radius: 10px;
    background: #fff;
    color: #0F172A;
}

.snack-card img {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
}

.menu-price {
    color: #9A6B00;
}

.snack-footer {
    background: #070B14;
    color: #94A3B8;
}
@endsection

@section('content')
<nav class="navbar navbar-expand-lg navbar-dark snack-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-film text-danger me-2"></i>Layar Kita</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#snackNav" aria-controls="snackNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="snackNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('tickets.index') }}">Tiket Nonton</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('snacks.index') }}">Jajan Bioskop</a></li>
            </ul>
            <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Kembali ke Etalase</a>
        </div>
    </div>
</nav>

<header class="snack-hero py-5">
    <div class="container py-lg-3">
        <p class="gold-text text-uppercase small fw-bold mb-2">JAJAN BIOSKOP</p>
        <h1 class="display-5 fw-bold mb-3">Teman nonton favoritmu.</h1>
        <p class="text-white-50 fs-5 mb-4">Pilih makanan atau minuman yang siap menemani film.</p>
        <div class="input-group input-group-lg snack-search shadow">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <label class="visually-hidden" for="snackSearch">Cari makanan dan minuman</label>
            <input id="snackSearch" class="form-control" type="search" placeholder="Cari popcorn, minuman, combo..." autocomplete="off">
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3" role="group" aria-label="Filter menu">
            @foreach (['Semua', 'Makanan', 'Minuman', 'Combo'] as $category)
                <button class="btn btn-sm btn-outline-light snack-filter {{ $loop->first ? 'active' : '' }}" type="button" data-category="{{ $category }}">{{ $category }}</button>
            @endforeach
        </div>
    </div>
</header>

<main class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><p class="gold-text small fw-bold text-uppercase mb-1">MENU BIOSKOP</p><h2 class="fw-bold mb-0">Semua Jajanan</h2></div>
            <a class="text-white-50" href="{{ route('tickets.index') }}">Pilih tiket nonton</a>
        </div>
        <div id="snackCatalog" class="d-flex flex-wrap gap-3">
            @forelse ($menus as $menu)
                <article class="card snack-card snack-item" data-search="{{ mb_strtolower($menu->nama_menu.' '.$menu->kategori) }}" data-category="{{ $menu->kategori }}">
                    <img src="{{ asset('uploads/menus/'.$menu->gambar) }}" alt="{{ $menu->nama_menu }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-warning align-self-start mb-2">{{ $menu->kategori }}</span>
                        <h2 class="h5 fw-bold">{{ $menu->nama_menu }}</h2>
                        <p class="menu-price fw-bold mb-3">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        <a class="btn btn-outline-dark mt-auto" href="{{ route('order.menu', $menu->getKey()) }}">Pesan Camilan</a>
                    </div>
                </article>
            @empty
                <p class="text-white-50">Belum ada menu. Tambahkan makanan dan minuman dari halaman admin.</p>
            @endforelse
        </div>
        <p id="emptySnackSearch" class="text-white-50 mt-4 d-none">Menu yang dicari tidak ditemukan.</p>
    </div>
</main>

<footer class="snack-footer py-4">
    <div class="container d-flex justify-content-between flex-column flex-md-row gap-2">
        <a class="text-white text-decoration-none" href="{{ route('home') }}"><i class="bi bi-film text-danger me-2"></i>Layar Kita Bioskop</a>
        <span class="small">Jajan enak, film makin seru.</span>
    </div>
</footer>
@endsection

@section('page-scripts')
<script>
    $(function () {
        let selectedCategory = 'Semua';
        function filterSnacks() {
            const query = $('#snackSearch').val().trim().toLocaleLowerCase('id-ID');
            let visible = 0;
            $('.snack-item').each(function () {
                const item = $(this);
                const categoryMatch = selectedCategory === 'Semua' || item.data('category') === selectedCategory;
                const searchMatch = item.data('search').includes(query);
                item.toggle(categoryMatch && searchMatch);
                if (categoryMatch && searchMatch) visible++;
            });
            $('#emptySnackSearch').toggleClass('d-none', visible !== 0);
        }
        $('.snack-filter').on('click', function () {
            $('.snack-filter').removeClass('active');
            $(this).addClass('active');
            selectedCategory = $(this).data('category');
            filterSnacks();
        });
        $('#snackSearch').on('input', filterSnacks);
    });
</script>
@endsection
