@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">  <!-- DIPERLEBAR -->
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                     
                        <h2 class="mt-3 fw-bold" style="font-family: 'Playfair Display', serif;">Daftar Akun</h2>
                        <p class="text-muted">Buat akun baru untuk memesan</p>
                    </div>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill py-3">
                                    <i class="fas fa-user text-muted fa-lg"></i>
                                </span>
                                <input type="text" name="name" class="form-control form-control-lg border-start-0 rounded-end-pill py-3 @error('name') is-invalid @enderror" 
                                    placeholder="Masukkan nama lengkap" required autofocus>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block ps-3">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill py-3">
                                    <i class="fas fa-at text-muted fa-lg"></i>
                                </span>
                                <input type="text" name="username" class="form-control form-control-lg border-start-0 rounded-end-pill py-3 @error('username') is-invalid @enderror" 
                                    placeholder="Masukkan username" required>
                            </div>
                            @error('username')
                                <div class="invalid-feedback d-block ps-3">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill py-3">
                                    <i class="fas fa-envelope text-muted fa-lg"></i>
                                </span>
                                <input type="email" name="email" class="form-control form-control-lg border-start-0 rounded-end-pill py-3 @error('email') is-invalid @enderror" 
                                    placeholder="Masukkan email" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block ps-3">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill py-3">
                                    <i class="fas fa-lock text-muted fa-lg"></i>
                                </span>
                                <input type="password" name="password" class="form-control form-control-lg border-start-0 rounded-end-pill py-3 @error('password') is-invalid @enderror" 
                                    placeholder="Minimal 4 karakter" required>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block ps-3">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill py-3">
                                    <i class="fas fa-lock text-muted fa-lg"></i>
                                </span>
                                <input type="password" name="password_confirmation" class="form-control form-control-lg border-start-0 rounded-end-pill py-3" 
                                    placeholder="Konfirmasi password" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn w-100 py-3 fw-bold rounded-pill fs-5" style="background-color: #6F4E37; color: white;">
                            <i class="fas fa-user-plus me-2"></i> Daftar
                        </button>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted">Sudah punya akun? 
                                <a href="{{ route('login') }}" style="color: #6F4E37; text-decoration: none;">
                                    Login Sekarang
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection