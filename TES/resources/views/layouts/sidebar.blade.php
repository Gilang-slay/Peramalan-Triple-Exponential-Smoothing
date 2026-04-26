<!-- Sidebar -->
<div class="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <img src="{{ asset('img/logo hypo.jpeg') }}" alt="Hypo Studio Logo" class="sidebar-logo">
        <h4 class="sidebar-title">Hypo Studio</h4>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Data Produk -->
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'penjualan')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('produk*') ? 'active' : '' }}" href="produk">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line>
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>Data Produk</span>
                </a>
            </li>
            @endif

            <!-- Penjualan -->
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'penjualan')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('penjualan*') ? 'active' : '' }}" href="penjualan">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Penjualan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'admin')
            <!-- Laporan Penjualan -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}" href="laporan">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3z"></path>
                        <path d="M3 9h18M3 15h18M9 3v18M15 3v18"></path>
                    </svg>
                    <span>Laporan Penjualan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'pemilik_toko')
            <!-- Laporan Penjualan for Pemilik Toko -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('laporan-penjualan*') ? 'active' : '' }}" href="{{ route('pemilik.laporan-penjualan') }}">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3z"></path>
                        <path d="M3 9h18M3 15h18M9 3v18M15 3v18"></path>
                    </svg>
                    <span>Laporan Penjualan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'manager')
            <!-- Peramalan -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('forecast') && !request()->is('forecast/laporan*') ? 'active' : '' }}" href="{{ route('forecast.index') }}">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 17"></polyline>
                        <polyline points="17 6 23 6 23 12"></polyline>
                    </svg>
                    <span>Peramalan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'admin')
            <!-- Laporan Peramalan -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('forecast/laporan*') ? 'active' : '' }}" href="{{ route('forecast.laporan') }}">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3z"></path>
                        <path d="M3 9h18M3 15h18M9 3v18M15 3v18"></path>
                    </svg>
                    <span>Laporan Peramalan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'pemilik_toko')
            <!-- Laporan Peramalan for Pemilik Toko -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('laporan-peramalan*') ? 'active' : '' }}" href="{{ route('pemilik.laporan-peramalan') }}">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3z"></path>
                        <path d="M3 9h18M3 15h18M9 3v18M15 3v18"></path>
                    </svg>
                    <span>Laporan Peramalan</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'admin')
            <!-- Kelola User -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('user*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>Kelola User</span>
                </a>
            </li>
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link logout-link" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); confirmLogout();">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- User Profile -->
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <i data-lucide="user" class="avatar-icon"></i>
            </div>
            <div class="user-details">
                <p class="user-name">{{ auth()->user()->nama }}</p>
                <p class="user-role">
                    @if(auth()->user()->role === 'admin')
                        Administrator
                    @elseif(auth()->user()->role === 'manager')
                        Manager
                    @elseif(auth()->user()->role === 'pemilik_toko')
                        Pemilik Toko
                    @else
                        Bagian Penjualan
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Sidebar Toggler Button (for mobile) -->
<button class="sidebar-toggler" id="sidebarToggler">
    <i data-lucide="menu" class="toggler-icon"></i>
</button>

<!-- Logout Form -->
<form class="d-none" id="logout-form" action="{{ route('logout') }}" method="POST">
    @csrf
    @method('POST')
    <button type="submit" class="btn btn-danger">Logout</button>
</form>
