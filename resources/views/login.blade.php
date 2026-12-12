@extends('layouts.app')

@section('title', 'Login Admin | Cine man')

@section('content')
<main class="min-vh-100 d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-6 col-lg-4">
                <div class="card border-0 shadow rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <a class="text-decoration-none fw-bold text-dark" href="{{ route('home') }}"><i class="bi bi-film brand-mark me-2"></i>Cine man</a>
                        <h1 class="h3 fw-bold mt-4">Login Admin</h1>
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
                        <p class="text-center small text-secondary mt-3">user: admin pass: admin</p>
                        <a class="d-block text-center small text-secondary text-decoration-none mt-4" href="{{ route('home') }}">Kembali ke halaman depan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
