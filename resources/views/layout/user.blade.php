<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OhSure Coffee & Eatery - Reservasi Tempat Duduk')</title>
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('user.beranda') }}">
                <i class="bi bi-cup-hot-fill text-warning me-1"></i> OhSure Coffee & Eatery
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarUser">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active fw-bold' : '' }}" href="{{ route('user.beranda') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.katalog-meja') ? 'active fw-bold' : '' }}" href="{{ route('user.katalog-meja') }}">Pilihan Tempat Duduk</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm">Panel Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white-50 py-4 mt-5">
        <div class="container text-center small">
            &copy; 2026 OhSure Coffee & Eatery. Sistem Reservasi Tempat Duduk Kafe.
        </div>
    </footer>

    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>