@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="container my-5 py-4">
    <!-- Section Title seperti di halaman Menu -->
    <div class="section-title text-center mb-5">
        <h2>Kontak Kami</h2>
        <div class="underline"></div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Informasi Kontak -->
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 h-100">
                <div class="card-body p-4">
                    <!-- Informasi Kontak -->
                    <div class="row g-3">
                        <!-- Alamat -->
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="fas fa-map-marker-alt fa-2x" style="color: #6F4E37;"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Alamat</h5>
                                    <p class="text-muted mb-0">
                                        Jl. Setia Budi No. 555, Medan<br>
                                        Sumatera Utara, Indonesia
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- No. HP -->
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="fas fa-phone-alt fa-2x" style="color: #6F4E37;"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">No. Telepon</h5>
                                    <p class="text-muted mb-0">+62 823-6481-4091</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Instagram -->
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="fab fa-instagram fa-2x" style="color: #6F4E37;"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Instagram</h5>
                                    <p class="text-muted mb-0">@tifakafe</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Jam Operasional -->
                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 rounded-3" style="background-color: #f8f9fa;">
                                <div class="me-3">
                                    <i class="fas fa-clock fa-2x" style="color: #6F4E37;"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Jam Operasional</h5>
                                    <p class="text-muted mb-0">
                                        Senin - Minggu<br>
                                        08:00 - 00:00 WIB
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Instagram -->
                    <div class="text-center mt-4">
                        <a href="https://www.instagram.com/tifakafe_?igsh=bDR3dXV0Nnl6bDlk" target="_blank" class="btn btn-coklat rounded-pill px-4 py-2">
                            <i class="fab fa-instagram me-2"></i> Kunjungi Instagram
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kolom Kanan: Google Maps -->
        <div class="col-md-7">
            <div class="card border-0 shadow-lg rounded-4 h-100">
                <div class="card-body p-0 overflow-hidden rounded-4">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.2184724803215!2d98.61975707353693!3d3.5369789964372758!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303125002a996d63%3A0x2e0c94aea6eb61ab!2sTifa%20Kafe!5e0!3m2!1sid!2sid!4v1778483664158!5m2!1sid!2sid" 
                        width="100%" 
                        height="570" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Section Title Style - SAMA DENGAN HALAMAN MENU */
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
        margin-bottom: 0;
    }
    
    .section-title .underline {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #6F4E37, #d4a373);
        margin: 15px auto 0;
        border-radius: 2px;
    }
    
    .btn-coklat {
        background-color: #6F4E37;
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-coklat:hover {
        background-color: #5a3e2a;
        transform: translateY(-2px);
        color: white;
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
        .section-title p {
            font-size: 0.9rem;
        }
        iframe {
            height: 300px;
        }
    }
</style>
@endsection