@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container my-5 py-4">
    <!-- Section Title -->
    <div class="section-title text-center mb-5">
        <h2>Tentang Kami</h2>
        
        <div class="underline"></div>
    </div>



    <div class="row g-5 align-items-center">
        <!-- Kolom Kiri: Gambar -->
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <img src="{{ asset('images/poto.jpeg') }}" 
     alt="Tifa Cafe" 
     class="img-fluid" 
     style="height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
        
        <!-- Kolom Kanan: Deskripsi -->
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; color: #6F4E37;">
                        <i class="fas  me-2"></i> Tifa Cafe
                    </h3>
                    <p class="text-muted" style="text-align: justify; line-height: 1.8;">
                        Selamat datang di cafe kami tempat di mana suasana hangat, dan kebersamaan bertemu dalam satu ruang yang nyaman. Kami percaya bahwa setiap cangkir kopi memiliki cerita, dan setiap pelanggan adalah bagian dari perjalanan kami.
                    </p>
                    <p class="text-muted mt-3" style="text-align: justify; line-height: 1.8;">
                        Dengan bahan berkualitas, racikan penuh perhatian, serta pelayanan yang ramah, kami menghadirkan pengalaman yang bukan sekadar menikmati makanan dan minuman, tetapi juga menciptakan momen berharga bersama orang-orang terdekat.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Nilai & Komitmen -->
    <div class="row mt-5 g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 h-100 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-mug-hot fa-3x" style="color: #6F4E37;"></i>
                    </div>
                    <h5 class="fw-bold">Kopi Berkualitas</h5>
                    <p class="text-muted">Biji kopi pilihan dari berbagai daerah, diseduh dengan penuh perhatian.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 h-100 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x" style="color: #6F4E37;"></i>
                    </div>
                    <h5 class="fw-bold">Kebersamaan</h5>
                    <p class="text-muted">Ruang nyaman untuk bekerja, berbincang, atau sekadar menikmati waktu sendiri.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 h-100 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-heart fa-3x" style="color: #6F4E37;"></i>
                    </div>
                    <h5 class="fw-bold">Pelayanan Ramah</h5>
                    <p class="text-muted">Dengan senyum dan keramahan, kami siap melayani Anda sepenuh hati.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Paragraf Penutup -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 text-center">
                    
                 
                    <p class="fw-bold mt-3" style="color: #6F4E37; font-size: 1.2rem;">
                        Terima kasih telah menjadi bagian dari cerita kami. 
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .section-title h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 0.5rem;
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
    
    .card {
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
    
    @media (max-width: 768px) {
        .section-title h2 {
            font-size: 1.8rem;
        }
    }
</style>
@endsection