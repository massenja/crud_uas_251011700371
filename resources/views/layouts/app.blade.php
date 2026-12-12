<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Layar Kita Bioskop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #0F172A;
            --slate: #1E293B;
            --crimson: #E11D48;
            --gold: #F59E0B;
        }

        body {
            background: #f5f6f8;
            color: var(--navy);
            font-family: Arial, sans-serif;
        }

        .navbar-cinema {
            background: var(--navy);
        }

        .brand-mark {
            color: var(--crimson);
        }

        .btn-crimson {
            border-color: var(--crimson);
            background: var(--crimson);
            color: #fff;
        }

        .btn-crimson:hover {
            border-color: #be123c;
            background: #be123c;
            color: #fff;
        }

        .text-crimson {
            color: var(--crimson) !important;
        }

        .text-gold {
            color: #b77900 !important;
        }

        .section-heading {
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .poster-card,
        .snack-card {
            overflow: hidden;
            border: 0;
            box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
        }

        .poster-image {
            width: 100%;
            aspect-ratio: 2 / 3;
            background: #1e293b;
            object-fit: cover;
        }

        .snack-image {
            width: 100%;
            aspect-ratio: 4 / 3;
            background: #1e293b;
            object-fit: cover;
        }

        .genre-badge {
            background: #ffe4e9;
            color: #be123c;
        }

        .hero-panel {
            border-radius: 1.25rem;
            background: var(--slate);
            color: #fff;
        }

        .hero-accent {
            color: var(--gold);
        }

        .filter-button.active {
            border-color: var(--crimson);
            background: var(--crimson);
            color: #fff;
        }

        footer {
            background: var(--navy);
            color: #cbd5e1;
        }

        .cinema-hero {
            position: relative;
            min-height: 420px;
            overflow: hidden;
            background: var(--navy);
        }

        .cinema-hero::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(15, 23, 42, .98) 0%, rgba(15, 23, 42, .88) 48%, rgba(15, 23, 42, .18) 100%);
            content: "";
        }

        .cinema-hero-content {
            position: relative;
            z-index: 2;
            min-height: 420px;
        }

        .cinema-hero-image {
            position: absolute;
            inset: 0 0 0 auto;
            width: 48%;
            height: 100%;
            object-fit: cover;
            object-position: center 25%;
            opacity: .82;
        }

        .quick-order-bar {
            position: relative;
            z-index: 5;
            margin-top: -34px;
        }

        .poster-card {
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .poster-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, .16);
        }

        .snack-card {
            transition: transform .18s ease;
        }

        .snack-card:hover {
            transform: translateY(-4px);
        }

        .hero-kicker {
            color: var(--gold);
        }

        @media (max-width: 767.98px) {
            .cinema-hero,
            .cinema-hero-content {
                min-height: 500px;
            }

            .cinema-hero-image {
                width: 100%;
                height: 58%;
                opacity: .42;
            }

            .cinema-hero::after {
                background: linear-gradient(180deg, rgba(15, 23, 42, .18) 0%, rgba(15, 23, 42, .96) 48%, var(--navy) 100%);
            }

            .cinema-hero-content {
                align-items: flex-end !important;
                padding-bottom: 2.5rem;
            }
        }
        @yield('page-styles')
    </style>
</head>
<body>
    @yield('content')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('page-scripts')
</body>
</html>
