<div class="sidebar-wrapper" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-cup-hot-fill"></i>
        <span>OhSure Admin</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Navigasi</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.meja.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.meja.*') ? 'active' : '' }}">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <span>Data Tempat Duduk</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.area.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.area.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i>
                        <span>Data Area</span>
                    </a>
                </li>
                <!-- TAMBAHAN MENU DATA PENGGUNA DI SINI -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.pengguna.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Data Pengguna</span>
                    </a>
                </li>
                <!-- data reservasi -->
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.reservasi.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}"
                        id="menu-reservasi" title="Data Reservasi">
                            <i class="bi bi-calendar-check"></i>
                            <span>Data Reservasi</span>
                        </a>
                    </li>
                </ul>
            </ul>
        </div>
    </div>

    <div class="sidebar-profile">
        <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Admin" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>