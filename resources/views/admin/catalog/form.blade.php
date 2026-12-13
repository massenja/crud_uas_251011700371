@extends('admin.layout')

@php
    $isFilm = $kind === 'film';
    $isEdit = $item !== null;
    $action = $isFilm
        ? ($isEdit ? route('admin.films.update', $item->getKey()) : route('admin.films.store'))
        : ($isEdit ? route('admin.menus.update', $item->getKey()) : route('admin.menus.store'));
@endphp

@section('title', $title.' | Admin')

@section('content')
<div class="mb-4">
    <a class="small text-secondary text-decoration-none" href="{{ $isFilm ? route('admin.films.index') : route('admin.menus.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke data</a>
    <h1 class="h2 fw-bold mt-2 mb-0">{{ $title }}</h1>
</div>
<div class="card content-card">
    <div class="card-body p-4 p-lg-5">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="mb-4">
                <label for="gambar" class="form-label fw-semibold">Gambar {{ $isFilm ? 'Poster Film' : 'Menu' }}</label>
                @if ($isEdit)
                    <div class="mb-2"><img class="thumb-small" src="{{ asset('uploads/'.($isFilm ? 'films' : 'menus').'/'.$item->gambar) }}" alt="Gambar saat ini"></div>
                @endif
                <input id="gambar" class="form-control @error('gambar') is-invalid @enderror" type="file" name="gambar" accept=".jpg,.jpeg,.png" {{ $isEdit ? '' : 'required' }}>
                @error('gambar')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div class="form-text">JPG, JPEG, atau PNG, maksimal 2 MB. {{ $isEdit ? 'Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
            </div>

            @if ($isFilm)
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Film</label>
                    <input id="judul" class="form-control @error('judul') is-invalid @enderror" type="text" name="judul" value="{{ old('judul', $item?->judul) }}" required>
                    @error('judul')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="genre" class="form-label fw-semibold">Genre</label>
                    <select id="genre" class="form-select @error('genre') is-invalid @enderror" name="genre" required>
                        <option value="Action" @selected(old('genre', $item?->genre) === 'Action')>Action</option>
                        <option value="Horror" @selected(old('genre', $item?->genre) === 'Horror')>Horror</option>
                        <option value="Drama" @selected(old('genre', $item?->genre) === 'Drama')>Drama</option>
                        <option value="Sci-Fi" @selected(old('genre', $item?->genre) === 'Sci-Fi')>Sci-Fi</option>
                        <option value="Animation" @selected(old('genre', $item?->genre) === 'Animation')>Animation</option>
                    </select>
                    @error('genre')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="sutradara" class="form-label fw-semibold">Sutradara</label>
                    <input id="sutradara" class="form-control @error('sutradara') is-invalid @enderror" type="text" name="sutradara" value="{{ old('sutradara', $item?->sutradara) }}" required>
                    @error('sutradara')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label for="tahun_rilis" class="form-label fw-semibold">Tahun Rilis</label>
                    <input id="tahun_rilis" class="form-control @error('tahun_rilis') is-invalid @enderror" type="number" name="tahun_rilis" min="1888" max="{{ now()->year }}" value="{{ old('tahun_rilis', $item?->tahun_rilis) }}" required>
                    @error('tahun_rilis')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            @else
                <div class="mb-3">
                    <label for="nama_menu" class="form-label fw-semibold">Nama Menu</label>
                    <input id="nama_menu" class="form-control @error('nama_menu') is-invalid @enderror" type="text" name="nama_menu" value="{{ old('nama_menu', $item?->nama_menu) }}" required>
                    @error('nama_menu')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>
                    <select id="kategori" class="form-select @error('kategori') is-invalid @enderror" name="kategori" required>
                        <option value="Makanan" @selected(old('kategori', $item?->kategori) === 'Makanan')>Makanan</option>
                        <option value="Minuman" @selected(old('kategori', $item?->kategori) === 'Minuman')>Minuman</option>
                        <option value="Combo" @selected(old('kategori', $item?->kategori) === 'Combo')>Combo</option>
                    </select>
                    @error('kategori')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                    <input id="harga" class="form-control @error('harga') is-invalid @enderror" type="number" name="harga" min="1" value="{{ old('harga', $item?->harga) }}" required>
                    @error('harga')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            @endif

            <div class="d-flex gap-2">
                <button class="btn btn-crimson" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
                <a class="btn btn-light" href="{{ $isFilm ? route('admin.films.index') : route('admin.menus.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
