<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tifa Cafe - @yield('title', 'Home')</title>

    <!-- Google Fonts - Poppins & Playfair Display -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* ========================================
           GLOBAL STYLE
        ======================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
        
        /* ========================================
           HERO SECTION
        ======================================== */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 80vh;
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .hero-section h1 {
            font-size: 3.8rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            letter-spacing: -0.5px;
        }
        
        .hero-section .lead {
            font-size: 1.3rem;
            font-weight: 400;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        
        /* ========================================
           PRODUCT CARD
        ======================================== */
        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.12);
        }
        
        .product-card img {
            transition: all 0.4s ease;
            height: 220px;
            object-fit: cover;
            width: 100%;
        }
        
        .product-card:hover img {
            transform: scale(1.05);
        }
        
        .product-card .card-body {
            padding: 1.25rem;
        }
        
        .product-card .card-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-family: 'Playfair Display', serif;
        }
        
        .product-card .card-text {
            color: #6c757d;
            font-size: 0.85rem;
            line-height: 1.4;
            font-family: 'Poppins', sans-serif;
        }
        
        /* ========================================
           CUSTOM BUTTONS
        ======================================== */
        .btn-custom-primary {
            background-color: #6F4E37;
            color: white;
            border: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .btn-custom-primary:hover {
            background-color: #5a3e2a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(111,78,55,0.3);
        }
        
        .btn-custom-primary:active {
            transform: translateY(0);
        }
        
        .btn-custom-success {
            background-color: #28a745;
            color: white;
            transition: all 0.3s ease;
            border-radius: 40px;
        }
        
        .btn-custom-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        /* ========================================
           CATEGORY TITLE
        ======================================== */
        .category-title {
            position: relative;
            display: inline-block;
        }
        
        .category-title h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #6F4E37;
        }
        
        .category-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #6F4E37, #d4a373);
            border-radius: 2px;
        }
        
        /* ========================================
           PRICE TAG
        ======================================== */
        .price-tag {
            font-size: 1.3rem;
            font-weight: 700;
            color: #6F4E37;
            font-family: 'Poppins', sans-serif;
        }
        
        /* ========================================
           BADGE STATUS
        ======================================== */
        .badge-status {
            position: absolute;
            top: 12px;
            right: 12px;
            background-color: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            font-family: 'Poppins', sans-serif;
        }
        
        /* ========================================
           ALERT STYLE
        ======================================== */
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 50px;
        }
        
        /* ========================================
           NAVBAR STYLE (COKLAT)
        ======================================== */
        nav {
            background-color: #6F4E37 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        nav .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.6rem;
        }
        
        nav a, nav button, nav div, nav span {
            color: white !important;
            font-family: 'Poppins', sans-serif;
        }
        
        nav a:hover {
            color: #e0e0e0 !important;
        }
        
        /* Dropdown menu */
        .dropdown-menu {
            background-color: white !important;
            border: 1px solid #ddd !important;
            border-radius: 8px !important;
        }
        
        .dropdown-item {
            color: #333 !important;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa !important;
            color: #6F4E37 !important;
        }
        
        /* ========================================
           FOOTER STYLE
        ======================================== */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        footer h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            font-family: 'Playfair Display', serif;
        }
        
        footer p {
            font-size: 0.85rem;
            opacity: 0.8;
            font-family: 'Poppins', sans-serif;
        }
        
        footer hr {
            background-color: rgba(255,255,255,0.1);
        }
        
        /* ========================================
           RESPONSIVE
        ======================================== */
        @media (max-width: 768px) {
            .hero-section {
                height: 60vh;
            }
            
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .hero-section .lead {
                font-size: 1rem;
            }
            
            .product-card img {
                height: 180px;
            }
            
            .category-title h3 {
                font-size: 1.4rem;
            }
        }
        
        @media (min-width: 1200px) {
            .hero-section h1 {
                font-size: 4.5rem;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <h5>☕ Tifa Cafe</h5>
                        <p>Tempat terbaik untuk menikmati kopi dan hidangan lezat dengan suasana yang nyaman dan pelayanan ramah.</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h5><i class="fas fa-clock"></i> Jam Operasional</h5>
                        <p>Senin - Minggu<br>08:00 - 00:00 WIB</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h5><i class="fas fa-map-marker-alt"></i> Kontak</h5>
                        <p>📞 +62 813-6181-6181<br>📍 Jl. Setia Budi no.555</p>
                    </div>
                </div>
                <hr>
                
            </div>
        </footer>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>