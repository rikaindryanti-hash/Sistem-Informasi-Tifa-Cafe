@extends('layouts.app')

@section('title', 'Menu Cafe')

@section('content')
<div class="container my-5 py-4">
    <div class="section-title text-center mb-5">
        <h2>Menu Kami</h2>
        <p>Nikmati berbagai pilihan makanan dan minuman terbaik dari Tifa Cafe</p>
        <div class="underline"></div>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @foreach($categories as $category)
        @if($category->products->count() > 0)
        <div class="mb-5">
            <div class="category-title mb-4">
                <h3>{{ $category->name }}</h3>
                @if($category->description)
                    <p class="text-muted">{{ $category->description }}</p>
                @endif
            </div>
            
            <div class="row g-4">
                @foreach($category->products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card product-card h-100">
                        @if($product->is_available)
                            <div class="badge-status">Tersedia</div>
                        @else
                            <div class="badge-status" style="background: linear-gradient(135deg, #dc3545, #c82333);">Stok Habis</div>
                        @endif
                        
                        @if($product->image && file_exists(storage_path('app/public/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        @else
                            <div class="card-img-top bg-secondary text-white text-center d-flex align-items-center justify-content-center" style="height: 230px;">
                                <i class="fas fa-coffee fa-4x"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($product->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @if($product->is_available)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-hijau btn-sm rounded-pill px-3">
                                            <i class="fas fa-shopping-cart me-1"></i> Pesan
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm rounded-pill px-3" disabled>
                                        <i class="fas fa-times me-1"></i> Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach
</div>

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Playfair Display', serif;
    }
    
    .section-title h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: #2c3e50;
    }
    
    .section-title p {
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        color: #6c757d;
    }
    
    .section-title .underline {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #6F4E37, #d4a373);
        margin: 15px auto 0;
        border-radius: 2px;
    }
    
    /* KATEGORI - TANPA GARIS, WARNA COKLAT */
    .category-title h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: #6F4E37;  /* WARNA COKLAT */
        padding-left: 0;  /* TANPA GARIS */
        margin-bottom: 5px;
    }
    
    .category-title p {
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        color: #6c757d;
        margin-top: 5px;
    }
    
    .product-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 40px rgba(0,0,0,0.15);
    }
    
    .product-card img {
        transition: all 0.4s ease;
        height: 230px;
        object-fit: cover;
        width: 100%;
    }
    
    .product-card:hover img {
        transform: scale(1.05);
    }
    
    .product-card .card-body {
        padding: 1.5rem;
    }
    
    .product-card .card-title {
        font-size: 1.3rem;
        font-weight: 700;
        font-family: 'Playfair Display', serif;
        color: #2c3e50;
    }
    
    .product-card .card-text {
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        line-height: 1.5;
    }
    
    .btn-hijau {
        background-color: #28a745 !important;
        color: white !important;
        border: none !important;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-hijau:hover {
        background-color: #218838 !important;
        transform: translateY(-2px);
        color: white !important;
    }
    
    .price-tag {
        font-size: 1.3rem;
        font-weight: 700;
        color: #6F4E37;
        font-family: 'Poppins', sans-serif;
    }
    
    .badge-status {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #28a745;
        color: white;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        z-index: 10;
    }
    
    @media (max-width: 768px) {
        .product-card img {
            height: 180px;
        }
        .section-title h2 {
            font-size: 1.8rem;
        }
        .category-title h3 {
            font-size: 1.4rem;
        }
        .product-card .card-title {
            font-size: 1.1rem;
        }
        .price-tag {
            font-size: 1.1rem;
        }
    }
</style>
@endsection