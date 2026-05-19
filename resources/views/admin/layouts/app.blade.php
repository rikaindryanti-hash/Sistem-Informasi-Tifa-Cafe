<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Tifa Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* NAVBAR WARNA COKLAT SAMA KAYA HOME */
        .navbar-admin {
            background-color: #6F4E37;
            padding: 15px 20px;
        }
        
        .navbar-admin a, .navbar-admin span {
            color: white !important;
            text-decoration: none;
        }
        
        .navbar-admin a:hover {
            color: #f0e6d2 !important;
        }
        
        .dropdown-menu-custom {
            background-color: white !important;
            border: 1px solid #ddd !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
        }
        
        .dropdown-menu-custom a, .dropdown-menu-custom button {
            color: #333 !important;
        }
        
        .dropdown-menu-custom a:hover, .dropdown-menu-custom button:hover {
            background-color: #f8f9fa !important;
            color: #6F4E37 !important;
        }
        
        /* SIDEBAR */
        .sidebar {
            min-height: calc(100vh - 65px);
            background-color: #f8f9fa;
        }
        
        .sidebar .list-group-item {
            border: none;
            padding: 12px 20px;
        }
        
        .sidebar .list-group-item:hover {
            background-color: #e9ecef;
        }
        
        .sidebar .list-group-item.active {
            background-color: #6F4E37;
            color: white;
        }
        
        .sidebar .list-group-item i {
            width: 25px;
            margin-right: 10px;
        }
        
        .badge-cart {
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            margin-left: 5px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                height: auto;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR WARNA COKLAT (SAMA KAYA HOME) - TANPA MENU PRODUK DLL -->
    <div class="navbar-admin" style="display: flex; justify-content: space-between; align-items: center;">
        <!-- Logo Kiri -->
        <a href="{{ route('admin.dashboard') }}" style="font-size: 26px; font-weight: bold;">
            ☕ Tifa Cafe
        </a>
        
        <!-- Kanan: Ikon Keranjang + Admin Dropdown -->
        <div style="display: flex; gap: 30px; align-items: center;">
           
            <!-- Dropdown Admin -->
            <div style="position: relative; display: inline-block;">
                <span style="cursor: pointer; font-size: 16px; padding: 5px 10px; border-radius: 5px; background-color: #5a3e2a;">
                    {{ Auth::user()->username ?? Auth::user()->name }}
                </span>
                <div style="position: absolute; top: 35px; right: 0; background-color: white; border-radius: 8px; min-width: 160px; z-index: 999; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: none;" class="dropdown-menu-custom">
                    <a href="{{ route('home') }}" style="text-decoration: none; display: block; padding: 10px 15px; border-bottom: 1px solid #eee;">
                        <i class="fas fa-globe"></i> Lihat Website
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: none; border: none; padding: 10px 15px; width: 100%; text-align: left; cursor: pointer;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SIDEBAR (SEMUA MENU ADA DI SINI) -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-coffee"></i> Produk
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-tags"></i> Kategori
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-cart"></i> Pesanan
                    </a>
                    <hr class="my-2">
                    <a href="{{ route('home') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-globe"></i> Lihat Website
                    </a>
                </div>
            </div>

            <div class="col-md-10 p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        // Toggle dropdown saat klik
        document.addEventListener('DOMContentLoaded', function() {
            var dropdown = document.querySelector('[style*="position: relative; display: inline-block;"]');
            if (dropdown) {
                var toggle = dropdown.querySelector('span');
                var menu = dropdown.querySelector('.dropdown-menu-custom');
                if (toggle && menu) {
                    menu.style.display = 'none';
                    toggle.addEventListener('click', function(e) {
                        e.stopPropagation();
                        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
                    });
                }
            }
            document.addEventListener('click', function() {
                var menus = document.querySelectorAll('.dropdown-menu-custom');
                menus.forEach(function(menu) {
                    menu.style.display = 'none';
                });
            });
        });
    </script>
</body>
</html>