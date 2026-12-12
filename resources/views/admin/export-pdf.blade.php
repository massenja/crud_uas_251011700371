<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px 30px; }
        body { color: #0F172A; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { font-size: 19px; margin: 0 0 5px; }
        h2 { color: #334155; font-size: 14px; margin: 22px 0 10px; }
        p { color: #64748b; margin: 0 0 16px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #e2e8f0; color: #0F172A; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; vertical-align: middle; }
        img { height: 62px; max-width: 48px; object-fit: cover; }
        .section-break { page-break-before: always; }
    </style>
</head>
<body>
    <h1>Laporan Data Film Bioskop</h1>
    <p>Cine man Bioskop · Dicetak {{ now()->format('d-m-Y H:i') }}</p>
    <table>
        <thead><tr><th>No</th><th>Poster</th><th>Judul Film</th><th>Genre</th><th>Sutradara</th><th>Tahun Rilis</th><th>Harga Tiket</th></tr></thead>
        <tbody>
            @forelse ($films as $film)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ public_path('uploads/films/'.$film->gambar) }}"></td>
                    <td>{{ $film->judul }}</td><td>{{ $film->genre }}</td><td>{{ $film->sutradara }}</td><td>{{ $film->tahun_rilis }}</td><td>Rp 40.000</td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data film.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="section-break">Laporan Data Makanan & Minuman Bioskop</h2>
    <table>
        <thead><tr><th>No</th><th>Gambar</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th></tr></thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ public_path('uploads/menus/'.$menu->gambar) }}"></td>
                    <td>{{ $menu->nama_menu }}</td><td>{{ $menu->kategori }}</td><td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data makanan dan minuman.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
