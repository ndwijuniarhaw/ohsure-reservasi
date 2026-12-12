<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin OhSure Coffee & Eatery')</title>
    <link rel="icon" type="image/png" href="{{ asset('assetsAdmin/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
    @stack('styles')
</head>
<body>
    @include('layout.sidebar-admin')

    <div class="main-wrapper">
        <header class="navbar-custom">
            <div class="navbar-left">
                <button class="sidebar-toggle-btn" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-bold">OhSure Coffee & Eatery</span>
            </div>
            <div></div>
            <div class="navbar-actions">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" id="profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                        <span class="navbar-profile-name">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile-dropdown">
                        <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('user.beranda') }}">
                                <i class="bi bi-house me-2"></i> Lihat Website
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="page-header">
            <div>
                <h1 class="page-title">@yield('title')</h1>
                <p class="page-subtitle">@yield('subtitle')</p>
            </div>
        </div>

        <main>
            @yield('content')
        </main>

        <footer class="footer-custom mt-5">
            <div class="footer-left">
                <span class="footer-logo"><i class="bi bi-cup-hot"></i> OhSure Coffee & Eatery</span>
                <span>&copy; 2026 UAS Pemrograman Internet</span>
            </div>
        </footer>
    </div>

    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>
    @stack('scripts')
</body>
</html>