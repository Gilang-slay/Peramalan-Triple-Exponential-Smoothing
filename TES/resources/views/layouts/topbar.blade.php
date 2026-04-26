<!-- Top Navbar -->
<div class="topbar">
    <div class="topbar-content">
        <div class="topbar-title">
            @if(request()->is('dashboard'))
                <span class="page-name">Dashboard</span>
            @elseif(request()->is('produk*'))
                <span class="page-name"> Data Produk</span>
            @elseif(request()->is('penjualan*'))
                <span class="page-name"> Penjualan</span>
            @elseif(request()->is('laporan-penjualan*'))
                <span class="page-name"> Laporan Penjualan</span>
            @elseif(request()->is('laporan*'))
                <span class="page-name"> Laporan Penjualan</span>
            @elseif(request()->is('forecast*') || request()->is('laporan-peramalan*'))
                <span class="page-name"> Peramalan</span>
            @else
                <span class="page-name">{{ config('app.name', 'Hypo Studio') }}</span>
            @endif
        </div>
        
        <!-- User Profile Dropdown -->
        <div class="topbar-profile">
            <div class="profile-dropdown">
                <button class="profile-toggle" id="profileToggle">
                    <span class="profile-avatar"><i data-lucide="user"></i></span>
                    <span class="profile-name">
                        @if(auth()->user()->role === 'admin')
                            Admin
                        @elseif(auth()->user()->role === 'manager')
                            Manajer
                        @elseif(auth()->user()->role === 'pemilik_toko')
                            Pemilik Toko
                        @else
                            Penjualan
                        @endif
                    </span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                
                <div class="profile-menu" id="profileMenu">
                    <a href="#" class="profile-menu-item">
                        <span class="menu-icon"><i data-lucide="settings"></i></span>
                        Pengaturan
                    </a>
                    <a href="#" class="profile-menu-item">
                        <span class="menu-icon"><i data-lucide="lock"></i></span>
                        Ubah Password
                    </a>
                    <hr class="profile-menu-divider">
                    <a href="{{ route('logout') }}" class="profile-menu-item logout"
                        onclick="event.preventDefault(); confirmLogout();">
                        <span class="menu-icon"><i data-lucide="log-out"></i></span>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .topbar {
        background: #fff;
        border-bottom: 1px solid #ecf0f1;
        padding: 15px 30px;
        position: sticky;
        top: 0;
        z-index: 900;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .topbar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 100%;
    }

    .topbar-title {
        flex: 1;
    }

    .page-name {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
    }

    .topbar-profile {
        position: relative;
    }

    .profile-dropdown {
        position: relative;
    }

    .profile-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        background: none;
        border: 1px solid #ecf0f1;
        padding: 8px 15px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        color: #2c3e50;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .profile-toggle:hover {
        border-color: #FAC900;
        background-color: #fffef0;
    }

    .profile-avatar {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        border-radius: 50%;
        font-size: 16px;
    }

    .profile-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: #fff;
        border: 1px solid #ecf0f1;
        border-radius: 8px;
        min-width: 220px;
        margin-top: 5px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .profile-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .profile-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #2c3e50;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        font-size: 14px;
    }

    .profile-menu-item:hover {
        background-color: #f8f9fa;
        padding-left: 18px;
    }

    .profile-menu-item.logout {
        color: #ff6b6b;
    }

    .profile-menu-item.logout:hover {
        background-color: rgba(255, 107, 107, 0.1);
    }

    .menu-icon {
        font-size: 16px;
    }

    .profile-menu-divider {
        border: none;
        border-top: 1px solid #ecf0f1;
        margin: 0;
    }

    @media (max-width: 768px) {
        .topbar {
            padding: 12px 15px;
        }

        .page-name {
            font-size: 16px;
        }

        .profile-toggle {
            padding: 6px 10px;
            font-size: 13px;
        }

        .profile-name {
            display: none;
        }

        .profile-avatar {
            width: 28px;
            height: 28px;
            font-size: 14px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileToggle = document.getElementById('profileToggle');
        const profileMenu = document.getElementById('profileMenu');

        if (profileToggle) {
            profileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                profileMenu.classList.toggle('show');
            });

            document.addEventListener('click', function(e) {
                if (!e.target.closest('.profile-dropdown')) {
                    profileMenu.classList.remove('show');
                }
            });
        }
    });
</script>
