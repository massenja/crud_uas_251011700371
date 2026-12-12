@extends('layouts.app')

@section('title', 'Pesan Tiket '.$film->judul)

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

.poster-booking {
    width: 100%;
    max-height: 440px;
    aspect-ratio: 2 / 3;
    object-fit: cover;
}

.seat-grid {
    display: grid;
    max-width: 430px;
    grid-template-columns: repeat(6, minmax(44px, 1fr));
    gap: 10px;
}

.seat-button {
    aspect-ratio: 1;
    font-weight: 700;
}

.seat-button.selected {
    border-color: #E11D48;
    background: #E11D48;
    color: #fff;
}

.screen-line {
    height: 7px;
    max-width: 430px;
    border-radius: 50%;
    background: linear-gradient(90deg, transparent, #D4AF37, transparent);
}

.showtime-button.active {
    border-color: #D4AF37;
    background: #D4AF37;
    color: #0F172A;
}
@endsection

@section('content')
<nav class="navbar navbar-dark booking-nav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-film brand-mark me-2"></i>Cine man</a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Kembali</a>
    </div>
</nav>
<main class="booking-shell py-4 py-lg-5">
    <div class="container">
        <div id="bookingFormArea" class="row g-4">
            <div class="col-lg-4">
                <article class="card booking-card h-100">
                    <img class="poster-booking rounded-top" src="{{ asset('uploads/films/'.$film->gambar) }}" alt="Poster {{ $film->judul }}">
                    <div class="card-body">
                        <span class="badge rounded-pill genre-badge mb-2">{{ $film->genre }}</span>
                        <h1 class="h4 fw-bold">{{ $film->judul }}</h1>
                        <dl class="small mb-0">
                            <dt class="text-secondary">Sutradara</dt><dd>{{ $film->sutradara }}</dd>
                            <dt class="text-secondary">Tahun Rilis</dt><dd>{{ $film->tahun_rilis }}</dd>
                            <dt class="text-secondary">Harga Tiket</dt><dd class="fw-bold text-danger">Rp 40.000</dd>
                        </dl>
                    </div>
                </article>
            </div>
            <div class="col-lg-8">
                <div class="card booking-card">
                    <div class="card-body p-4 p-lg-5">
                        <h2 class="h4 fw-bold mb-4">Pesan Tiket</h2>
                        <form id="ticketForm">
                            <div class="mb-4">
                                <label for="customerName" class="form-label fw-semibold">Nama Pemesan</label>
                                <input id="customerName" class="form-control" type="text" required>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="customerCity" class="form-label fw-semibold">Kota / Kabupaten</label>
                                    <select id="customerCity" class="form-select" required>
                                        <option value="" selected disabled>Pilih kota atau kabupaten</option>
                                        @foreach ($cinemas as $city => $branches)
                                            <option value="{{ $city }}">{{ $city }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="cinemaBranch" class="form-label fw-semibold">Cabang Bioskop</label>
                                    <select id="cinemaBranch" class="form-select" required disabled>
                                        <option value="" selected disabled>Pilih kota terlebih dahulu</option>
                                        @foreach ($cinemas as $city => $branches)
                                            <optgroup label="{{ $city }}" data-city="{{ $city }}" hidden>
                                                @foreach ($branches as $branch)
                                                    <option value="{{ $branch }}">{{ $branch }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-4">
                                <span class="form-label fw-semibold d-block">Jam Tayang</span>
                                <div class="d-flex flex-wrap gap-2" id="showtimes">
                                    @foreach (['13:00', '15:30', '18:15', '20:45'] as $showtime)
                                        <button class="btn btn-outline-dark showtime-button" type="button" data-time="{{ $showtime }}" disabled>{{ $showtime }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-4">
                                <span class="form-label fw-semibold d-block">Pemilihan Kursi</span>
                                <div class="screen-line mb-2"></div>
                                <p class="small text-secondary">LAYAR</p>
                                <div class="seat-grid">
                                    @foreach (['A', 'B', 'C'] as $row)
                                        @for ($number = 1; $number <= 6; $number++)
                                            <button class="btn btn-outline-dark seat-button" type="button" data-seat="{{ $row.$number }}">{{ $row.$number }}</button>
                                        @endfor
                                    @endforeach
                                </div>
                            </div>
                            <div class="row g-3 border-top pt-4">
                                <div class="col-sm-4"><span class="text-secondary d-block">Jumlah Tiket</span><strong id="ticketCount">0 tiket</strong></div>
                                <div class="col-sm-4"><span class="text-secondary d-block">Kursi Dipilih</span><strong id="selectedSeats">Belum dipilih</strong></div>
                                <div class="col-sm-4"><span class="text-secondary d-block">Total Harga</span><strong id="ticketTotal" class="text-danger">Rp 0</strong></div>
                            </div>
                            <button class="btn btn-crimson w-100 mt-4" type="submit">Konfirmasi Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="receiptArea" class="d-none">
            <div class="card booking-card receipt-card mx-auto">
                <div class="card-body text-center p-4 p-lg-5">
                    <div class="rounded-circle bg-success-subtle text-success d-inline-flex p-3 mb-3"><i class="bi bi-check-lg fs-3"></i></div>
                    <h2 class="h3 fw-bold">Pesanan berhasil</h2>
                    <p class="text-secondary mb-1">Status pesanan</p>
                    <span class="badge text-bg-success mb-4">Selesai</span>
                    <div id="receiptDetails" class="text-start bg-light rounded p-3"></div>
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
        let selectedTime = '';
        const selectedSeats = new Set();
        const rupiah = (amount) => 'Rp ' + Number(amount).toLocaleString('id-ID');
        const escapeHtml = (value) => $('<div>').text(value).html();

        $('#customerCity').on('change', function () {
            const city = $(this).val();
            const $cinemaBranch = $('#cinemaBranch');

            $cinemaBranch
                .prop('disabled', !city)
                .val('')
                .find('optgroup')
                .prop('hidden', true)
                .filter(function () {
                    return $(this).data('city') === city;
                })
                .prop('hidden', false);

            $cinemaBranch.find('option:disabled').text(city ? 'Pilih cabang bioskop' : 'Pilih kota terlebih dahulu');
            $('.showtime-button').prop('disabled', true).removeClass('active');
            selectedTime = '';
        });

        $('#cinemaBranch').on('change', function () {
            $('.showtime-button').prop('disabled', !$(this).val()).removeClass('active');
            selectedTime = '';
        });

        $('.showtime-button').on('click', function () {
            $('.showtime-button').removeClass('active');
            $(this).addClass('active');
            selectedTime = $(this).data('time');
        });

        $('.seat-button').on('click', function () {
            const seat = $(this).data('seat');
            if (selectedSeats.has(seat)) {
                selectedSeats.delete(seat);
                $(this).removeClass('selected');
            } else {
                selectedSeats.add(seat);
                $(this).addClass('selected');
            }

            const seats = Array.from(selectedSeats);
            $('#ticketCount').text(seats.length + (seats.length === 1 ? ' tiket' : ' tiket'));
            $('#selectedSeats').text(seats.length ? seats.join(', ') : 'Belum dipilih');
            $('#ticketTotal').text(rupiah(seats.length * 40000));
        });

        $('#ticketForm').on('submit', function (event) {
            event.preventDefault();
            if (!selectedTime) {
                alert('Pilih kota, cabang bioskop, dan jam tayang terlebih dahulu.');
                return;
            }

            if (selectedSeats.size === 0) {
                alert('Pilih minimal satu kursi.');
                return;
            }

            const seats = Array.from(selectedSeats).join(', ');
            const quantity = selectedSeats.size;
            const city = $('#customerCity option:selected').text();
            const cinema = $('#cinemaBranch option:selected').text();
            $('#receiptDetails').html(
                '<div class="d-flex justify-content-between mb-2"><span>Nama Pemesan</span><strong>' + escapeHtml($('#customerName').val()) + '</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Film</span><strong>{{ e($film->judul) }}</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Kota</span><strong>' + escapeHtml(city) + '</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Bioskop</span><strong>' + escapeHtml(cinema) + '</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Jam Tayang</span><strong>' + selectedTime + '</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Kursi</span><strong>' + escapeHtml(seats) + '</strong></div>' +
                '<div class="d-flex justify-content-between mb-2"><span>Jumlah Tiket</span><strong>' + quantity + '</strong></div>' +
                '<div class="d-flex justify-content-between border-top pt-2"><span>Total</span><strong>' + rupiah(quantity * 40000) + '</strong></div>'
            );
            $('#bookingFormArea').addClass('d-none');
            $('#receiptArea').removeClass('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
</script>
@endsection
