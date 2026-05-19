@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
    <span class="text-muted">{{ now()->format('d F Y') }}</span>
</div>

<!-- Kartu Pendapatan -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Total Pendapatan</h6>
                        <h2 class="card-title mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                        <small class="text-white-50">Semua waktu</small>
                    </div>
                    <div>
                        <i class="fas fa-money-bill-wave fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Pendapatan Hari Ini</h6>
                        <h2 class="card-title mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h2>
                        <small class="text-white-50">{{ now()->format('d/m/Y') }}</small>
                    </div>
                    <div>
                        <i class="fas fa-calendar-day fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Pendapatan Bulan Ini</h6>
                        <h2 class="card-title mb-0">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h2>
                        <small class="text-white-50">{{ now()->format('F Y') }}</small>
                    </div>
                    <div>
                        <i class="fas fa-calendar-alt fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Statistik -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Total Pesanan</h6>
                        <h2 class="card-title mb-0">{{ $totalOrders }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-shopping-cart fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-secondary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Total Produk</h6>
                        <h2 class="card-title mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-coffee fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Total Kategori</h6>
                        <h2 class="card-title mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-tags fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50 mb-1">Pending</h6>
                        <h2 class="card-title mb-0">{{ $pendingOrders }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-clock fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Pesanan -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Status Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Pending</span>
                    <span class="fw-bold">{{ $pendingOrders }}</span>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar bg-warning" style="width: {{ $totalOrders > 0 ? ($pendingOrders / $totalOrders) * 100 : 0 }}%"></div>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Processing</span>
                    <span class="fw-bold">{{ $processingOrders }}</span>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar bg-info" style="width: {{ $totalOrders > 0 ? ($processingOrders / $totalOrders) * 100 : 0 }}%"></div>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Completed</span>
                    <span class="fw-bold">{{ $completedOrders }}</span>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar bg-success" style="width: {{ $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0 }}%"></div>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Cancelled</span>
                    <span class="fw-bold">{{ $cancelledOrders }}</span>
                </div>
                <div class="progress">
                    <div class="progress-bar bg-danger" style="width: {{ $totalOrders > 0 ? ($cancelledOrders / $totalOrders) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Grafik Sederhana (Opsional) -->
    <div class="col-md-8 mb-3">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik Pendapatan</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="border rounded p-3">
                            <small class="text-muted">Hari Ini</small>
                            <h4 class="mb-0 text-info">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-3">
                            <small class="text-muted">Bulan Ini</small>
                            <h4 class="mb-0 text-warning">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-3">
                            <small class="text-muted">Total</small>
                            <h4 class="mb-0 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .progress {
        height: 8px;
    }
</style>
@endsection