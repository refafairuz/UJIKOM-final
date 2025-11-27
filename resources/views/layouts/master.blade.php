<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee :3</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/6.5.95/css/materialdesignicons.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2ff, #f4e7ff);
            min-height: 100vh;
            font-family: "Segoe UI", sans-serif;
        }

        .layout-wrapper {
            display: flex;
            min-height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #6a85ff, #8e5bff);
            color: white;
            padding: 20px 0;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.12);
        }

        .sidebar h4 {
            font-weight: 600;
            color: #eef2ff;
        }

        .sidebar a,
        .sidebar button {
            color: #eef2ff;
            padding: 12px 25px;
            display: block;
            text-decoration: none;
            font-size: 15px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar button:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar .active {
            background: rgba(255, 255, 255, 0.28);
            font-weight: bold;
            color: #fff;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;
                width: calc(100% - 200px);
            }
        }
    </style>

    @yield('styles')
</head>

<body>

    <div class="layout-wrapper">

        <div class="sidebar">
            <h4 class="text-center mb-4">Coffee :3</h4>

            <a href="{{ route('home.dashboard') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="mdi mdi-view-dashboard me-2"></i> Dashboard
            </a>

            <a href="{{ route('produk.index') }}" class="{{ request()->is('produk*') ? 'active' : '' }}">
                <i class="mdi mdi-coffee me-2"></i> Produk
            </a>

            <a href="{{ route('pelanggan.index') }}" class="{{ request()->is('pelanggan*') ? 'active' : '' }}">
                <i class="mdi mdi-account-group me-2"></i> Pelanggan
            </a>

            <a href="{{ route('penjualan.index') }}" class="{{ request()->is('penjualan*') ? 'active' : '' }}">
                <i class="mdi mdi-cart-outline me-2"></i> Penjualan
            </a>

            <hr class="text-white my-3">

            @guest
                <a href="{{ route('login') }}">
                    <i class="mdi mdi-login me-2"></i> Login
                </a>
            @endguest

            @auth
                <div class="px-4 text-white my-2" style="font-size: 14px;">
                    <i class="mdi mdi-account-circle-outline me-1"></i>
                    <b>{{ auth()->user()->name }}</b>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="w-100 text-start border-0 bg-transparent text-white px-4 py-2"
                        style="font-size: 15px;">
                        <i class="mdi mdi-logout me-2"></i> Logout
                    </button>
                </form>
            @endauth
        </div>

        <div class="content">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>
