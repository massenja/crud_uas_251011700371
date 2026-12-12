@extends('layouts.app')

@section('title', 'Login Admin | Layar Kita')

@section('content')
<main class="min-vh-100 d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-6 col-lg-4">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <a class="text-decoration-none fw-bold text-dark" href="{{ route('home') }}"><i class="bi bi-film brand-mark me-2"></i>Layar Kita</a>
                        <h1 class="h3 fw-bold mt-4">Login Admin</h1>
                        <p class="text-secondary mb-4">Masuk untuk mengelola katalog bioskop.</p>
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                        @endif
                        <form method="POST" action="{{ route('login.authenticate') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input id="username" class="form-control @error('username') is-invalid @enderror" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
                                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" autocomplete="current-password" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button class="btn btn-crimson w-100" type="submit">Masuk</button>
                        </form>
                        <a href="">user: admin pass: admin</a>
                        <a class="d-block text-center small text-secondary text-decoration-none mt-4" href="{{ route('home') }}">Kembali ke halaman depan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
