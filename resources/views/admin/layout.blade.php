<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin | Cine man')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy: #0F172A; --slate: #1E293B; --crimson: #E11D48; --gold: #F59E0B; }
        body { background: #f1f5f9; color: var(--navy); font-family: Arial, sans-serif; }
        .admin-sidebar { background: var(--navy); color: #fff; min-height: 100vh; }
        .admin-sidebar .nav-link { color: #cbd5e1; border-radius: .6rem; padding: .7rem .8rem; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { background: var(--slate); color: #fff; }
        .admin-main { min-width: 0; }
        .admin-brand-icon { color: var(--crimson); }
        .btn-crimson { color: #fff; background: var(--crimson); border-color: var(--crimson); }
        .btn-crimson:hover { color: #fff; background: #be123c; border-color: #be123c; }
        .content-card { border: 0; box-shadow: 0 8px 24px rgba(15, 23, 42, .06); }
        .thumb-small { width: 52px; height: 68px; object-fit: cover; border-radius: .35rem; }
    </style>
    @yield('head')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 col-md-3 admin-sidebar p-3 p-lg-4">
            <a class="d-flex align-items-center text-white text-decoration-none fw-bold fs-5 mb-4" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-film admin-brand-icon me-2"></i>Cine man
            </a>
            <p class="small text-uppercase text-secondary fw-bold mb-2">Menu Admin</p>
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('admin.films.*') ? 'active' : '' }}" href="{{ route('admin.films.index') }}"><i class="bi bi-camera-reels me-2"></i>Data Film</a>
                <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}"><i class="bi bi-cup-straw me-2"></i>Data Makanan & Minuman</a>
                <a class="nav-link {{ request()->routeIs('admin.export-pdf') ? 'active' : '' }}" href="{{ route('admin.export-pdf') }}"><i class="bi bi-file-earmark-pdf me-2"></i>Pratinjau PDF</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button class="nav-link border-0 bg-transparent w-100 text-start" type="submit"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                </form>
            </nav>
            <div class="small text-secondary mt-4">Login sebagai {{ session('admin_username') }}</div>
        </aside>
        <main class="col-lg-10 col-md-9 admin-main px-3 px-lg-5 py-4 py-lg-5">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
