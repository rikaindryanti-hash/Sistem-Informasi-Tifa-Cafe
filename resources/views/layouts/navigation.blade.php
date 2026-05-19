<nav style="background-color: #6F4E37; padding: 15px 20px;">
    <div style="max-width: 1500px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
        <!-- Logo Kiri -->
        <a href="{{ route('home') }}" style="color: white; text-decoration: none; font-size: 26px; font-weight: bold;">
            Tifa Cafe
        </a>
        
        <!-- Menu Tengah -->
        <div style="display: flex; gap: 80px; margin: 0 auto;">
            <a href="{{ route('home') }}" style="color: white; text-decoration: none; font-size: 16px;">Home</a>
            <a href="{{ route('menu') }}" style="color: white; text-decoration: none; font-size: 16px;">Menu</a>
            <a href="{{ route('about') }}" style="color: white; text-decoration: none; font-size: 16px;">About</a>
            <a href="{{ route('contact') }}" style="color: white; text-decoration: none; font-size: 16px;">Contact</a>
        </div>
        
        <!-- Kanan: Ikon Keranjang + Login/Register -->
        <div style="display: flex; gap: 30px; align-items: center;">
            <!-- Ikon Keranjang BOOTSTRAP ICONS -->
            <a href="{{ route('cart.index') }}" style="color: white; text-decoration: none; font-size: 24px; position: relative;">
                <i class="bi bi-cart"></i>
                @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                @if($cartCount > 0)
                    <span style="position: absolute; top: -8px; right: -12px; background-color: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 11px;">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
            
            @auth
                <!-- Dropdown untuk User yang sudah login -->
                <div style="position: relative;" class="dropdown">
                    <span style="color: white; cursor: pointer; font-size: 18px;">
                        {{ Auth::user()->is_admin ? 'Admin' : (Auth::user()->username ?? Auth::user()->name) }}
                    </span>
                    <!-- DROPDOWN WARNA COKLAT -->
                    <div style="position: absolute; top: 30px; right: 0; background-color: #6F4E37; border-radius: 8px; min-width: 160px; z-index: 999; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: none;" class="dropdown-menu-custom">
                        @if(Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" style="color: white; text-decoration: none; display: block; padding: 10px 15px; border-bottom: 1px solid #8B6914;">
                                <i class="fas fa-tachometer-alt"></i> Admin Panel
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" style="background: none; border: none; color: white; padding: 10px 15px; width: 100%; text-align: left; cursor: pointer;">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" style="color: white; text-decoration: none; font-size: 16px;">Login</a>
                <a href="{{ route('register') }}" style="color: white; text-decoration: none; font-size: 16px;">Register</a>
            @endauth
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var dropdowns = document.querySelectorAll('.dropdown');
        dropdowns.forEach(function(dropdown) {
            var toggle = dropdown.querySelector('span');
            var menu = dropdown.querySelector('.dropdown-menu-custom');
            if (toggle && menu) {
                menu.style.display = 'none';
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var isVisible = menu.style.display === 'block';
                    document.querySelectorAll('.dropdown-menu-custom').forEach(function(m) {
                        m.style.display = 'none';
                    });
                    menu.style.display = isVisible ? 'none' : 'block';
                });
            }
        });
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu-custom').forEach(function(menu) {
                menu.style.display = 'none';
            });
        });
    });
</script>

<style>
    .dropdown-menu-custom a:hover, .dropdown-menu-custom button:hover {
        background-color: #5a3e2a !important;
        color: #f0e6d2 !important;
    }
</style>