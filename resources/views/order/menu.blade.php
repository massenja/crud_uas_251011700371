@extends('layouts.app')

@section('title', 'Pesan '.$menu->nama_menu)

@section('page-styles')
.booking-shell {
    min-height: 100vh;
    background: #0F172A;
}

.booking-nav {
    background: #0F172A;
}

.booking-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(0, 0, 0, .18);
}

.receipt-card {
    max-width: 560px;
}

.menu-booking {
    width: 100%;
    height: 330px;
    object-fit: cover;
}
@endsection

@section('content')
<nav class="navbar navbar-dark booking-nav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-film brand-mark me-2"></i>Layar Kita</a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Kembali</a>
    </div>
</nav>
<main class="booking-shell py-4 py-lg-5">
    <div class="container">
        <div id="menuBookingArea" class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="card booking-card">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img class="menu-booking rounded-start" src="{{ asset('uploads/menus/'.$menu->gambar) }}" alt="{{ $menu->nama_menu }}">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4 p-lg-5">
                                <span class="badge text-bg-warning mb-2">{{ $menu->kategori }}</span>
                                <h1 class="h3 fw-bold">{{ $menu->nama_menu }}</h1>
                                <p class="fw-bold text-warning fs-5">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                <form id="menuForm" class="mt-4">
                                    <div class="mb-3">
                                        <label for="customerName" class="form-label fw-semibold">Nama Pemesan</label>
                                        <input id="customerName" class="form-control" type="text" required>
                                    </div>
                                    <div class="mb-4">
                                        <label for="menuQuantity" class="form-label fw-semibold">Jumlah Item</label>
                                        <input id="menuQuantity" class="form-control" type="number" min="1" value="1" required>
                                    </div>
                                    <div class="d-flex justify-content-between border-top pt-3">
                                        <span class="fw-semibold">Total Harga</span>
                                        <strong id="menuTotal" class="text-warning">Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong>
                                    </div>
                                    <button class="btn btn-crimson w-100 mt-4" type="submit">Konfirmasi Pesanan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="menuReceiptArea" class="d-none">
            <div class="card booking-card receipt-card mx-auto">
                <div class="card-body text-center p-4 p-lg-5">
                    <div class="rounded-circle bg-success-subtle text-success d-inline-flex p-3 mb-3"><i class="bi bi-check-lg fs-3"></i></div>
                    <h2 class="h3 fw-bold">Pesanan berhasil</h2>
                    <p class="text-secondary mb-1">Status pesanan</p>
                    <span class="badge text-bg-success mb-4">Selesai</span>
                    <div id="menuReceiptDetails" class="text-start bg-light rounded p-3"></div>
                    <a class="btn btn-crimson w-100 mt-4" href="{{ route('home') }}">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-scripts')
<script>
    $(function () {
        const price = {{ $menu->harga }};
        const rupiah = (amount) => 'Rp ' + Number(amount).toLocaleString('id-ID');

        $('#menuQuantity').on('input', function () {
            const quantity = Math.max(1, Number($(this).val()) || 1);
            $('#menuTotal').text(rupiah(price * quantity));
        });

        $('#menuForm').on('submit', function (event) {
            event.preventDefault();
            const quantity = Math.max(1, Number($('#menuQuantity').val()) || 1);
            $('#menuReceiptDetails').html(
                '<div class="d-flex justify-content-between mb-2"><span>Nama Pemesan</span><strong>' + $('<div>').text($('#customerName').val()).html() + '</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Menu</span><strong>{{ e($menu->nama_menu) }}</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Jumlah Item</span><strong>' + quantity + '</strong></div>' +
                '<div class="d-flex justify-content-between border-top pt-2"><span>Total</span><strong>' + rupiah(price * quantity) + '</strong></div>'
            );
            $('#menuBookingArea').addClass('d-none');
            $('#menuReceiptArea').removeClass('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
</script>
@endsection
