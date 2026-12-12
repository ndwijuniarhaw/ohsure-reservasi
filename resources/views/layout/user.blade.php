<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OhSure Coffee & Eatery - Reservasi Tempat Duduk')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('user.beranda') }}">
                <i class="bi bi-cup-hot-fill text-warning"></i>
                <span>OhSure Coffee & Eatery</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser"
                    aria-controls="navbarUser" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarUser">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active fw-semibold text-white' : '' }}"
                           href="{{ route('user.beranda') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.katalog-meja') ? 'active fw-semibold text-white' : '' }}"
                           href="{{ route('user.katalog-meja') }}">Pilihan Tempat Duduk</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-warning btn-sm px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm text-dark fw-semibold px-3">Register</a>
                    @endguest

                    @auth
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm px-3">Panel Admin</a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm px-3">
                                Halo, {{ Str::before(Auth::user()->name, ' ') }}
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm px-3">Logout</button>
                        </form>
                        @if (!Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.keranjang') }}">
                                    Keranjang ({{ count(session('keranjang_reservasi', [])) }})
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.reservasi.index') }}">Reservasi Saya</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}">Profil</a>
                        </li>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-secondary py-4 mt-auto">
        <div class="container text-center small">
            &copy; 2026 OhSure Coffee & Eatery. Sistem Reservasi Tempat Duduk Kafe.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>