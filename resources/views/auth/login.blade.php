@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">  <!-- DIPERLEBAR dari col-md-5 col-lg-4 -->
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        
                        <h2 class="mt-3 fw-bold" style="font-family: 'Playfair Display', serif;">Selamat Datang</h2>
                        <p class="text-muted">Silakan login untuk melanjutkan</p>
                    </div>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill py-3">
                                    <i class="fas fa-user text-muted fa-lg"></i>
                                </span>
                                <input type="text" name="username" class="form-control form-control-lg border-start-0 rounded-end-pill py-3 @error('username') is-invalid @enderror" 
                                    placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                            </div>
                            @error('username')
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
                                    placeholder="Masukkan password" required>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block ps-3">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4 form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-muted" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        
                        <button type="submit" class="btn w-100 py-3 fw-bold rounded-pill fs-5" style="background-color: #6F4E37; color: white;">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </button>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted">Belum punya akun? 
                                <a href="{{ route('register') }}" style="color: #6F4E37; text-decoration: none;">
                                    Daftar Sekarang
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