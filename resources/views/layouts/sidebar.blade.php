<aside class="coffee-sidebar">
    <div class="sidebar-top">
        <div class="brand">
            <i class="mdi mdi-coffee-outline brand-icon"></i>
            <h2 class="brand-name"><i class="mdi-equal-box"></i>Coffee </h2>
        </div>

        @auth
            <div class="user-box">
                <i class="mdi mdi-account-circle user-icon"></i>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <p class="user-role">User</p>
                </div>
            </div>
        @endauth
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('home.dashboard') }}" class="menu-item {{ request()->is('/') ? 'active' : '' }}">
            <i class="mdi mdi-view-dashboard-outline"></i> Dashboard
        </a>

        <a href="{{ route('pelanggan.index') }}" class="menu-item {{ request()->is('pelanggan*') ? 'active' : '' }}">
            <i class="mdi mdi-account-group me-2"></i> Pelanggan
        </a>

        <a href="{{ route('produk.index') }}" class="menu-item {{ request()->is('produk*') ? 'active' : '' }}">
            <i class="mdi mdi-coffee"></i> Produk
        </a>

        <a href="{{ route('penjualan.index') }}" class="menu-item {{ request()->is('penjualan') ? 'active' : '' }}">
            <i class="mdi mdi-cart-outline"></i> Penjualan
        </a>

        <a href="{{ route('penjualan.index') }}" class="menu-item">
            <i class="mdi mdi-receipt-text-outline"></i> Detail Penjualan
        </a>

        @guest
            <a href="{{ route('login') }}" class="menu-item login-btn">
                <i class="mdi mdi-login"></i> Login
            </a>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item logout-btn">
                    <i class="mdi mdi-logout"></i> Logout
                </button>
            </form>
        @endauth
    </nav>
</aside>

<style>
    .coffee-sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        background: linear-gradient(160deg, rgba(90, 120, 255, 0.85), rgba(140, 85, 255, 0.78));
        backdrop-filter: blur(18px);
        border-right: 1px solid rgba(255, 255, 255, 0.15);
        padding: 25px 18px;
        box-shadow: 8px 0 35px rgba(0, 0, 0, 0.25);
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 35px;
    }

    .brand-icon {
        font-size: 38px;
        color: #dce4ff;
    }

    .brand-name {
        font-size: 20px;
        font-weight: 700;
        color: #eef2ff;
    }

    .user-box {
        background: rgba(255, 255, 255, 0.12);
        padding: 14px 15px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 30px;
    }

    .user-icon {
        font-size: 32px;
        color: #fff;
    }

    .user-role {
        margin: 0;
        font-size: 12px;
        opacity: 0.8;
        color: #eef;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.10);
        color: #f3f7ff;
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        border: 1px solid transparent;
        transition: 0.25s ease;
    }

    .menu-item.active {
        background: rgba(200, 180, 255, 0.45);
        border-color: rgba(210, 200, 255, 0.70);
        color: white;
        font-weight: 600;
        transform: translateX(6px);
        box-shadow: 0px 4px 15px rgba(180, 160, 255, 0.25);
    }

    .menu-item i {
        font-size: 20px;
    }

    .menu-item:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateX(6px);
        box-shadow: 0px 4px 18px rgba(255, 255, 255, 0.16);
    }

    .login-btn {
        background: rgba(110, 165, 255, 0.25);
        color: #cfe2ff;
    }

    .login-btn:hover {
        background: rgba(110, 165, 255, 0.40);
        color: #fff;
    }

    .logout-btn {
        width: 100%;
        background: rgba(255, 90, 90, 0.25);
        color: #ffb3b3;
        border: none;
    }

    .logout-btn:hover {
        background: rgba(255, 90, 90, 0.40);
        color: #fff;
    }

    body {
        margin-left: 250px;
    }
</style>
