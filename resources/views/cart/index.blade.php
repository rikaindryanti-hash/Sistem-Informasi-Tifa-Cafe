@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Keranjang Belanja</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    @if(empty($cart) || count($cart) == 0)
        <div class="alert alert-info text-center py-5">
            <h4>Keranjang Anda Kosong</h4>
            <p>Yuk, pesan menu favorit Anda!</p>
            <a href="{{ route('menu') }}" class="btn btn-primary mt-3">Lihat Menu</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Daftar Pesanan</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cart as $id => $item)
                        <div class="row mb-3 pb-3 border-bottom">
                            <div class="col-6">
                                <h6 class="mb-1">{{ $item['name'] }}</h6>
                                <small class="text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }}</small>
                            </div>
                            <div class="col-3">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-secondary ms-1">Update</button>
                                </form>
                            </div>
                            <div class="col-3 text-end">
                                <strong>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</strong>
                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline ms-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="row mt-3">
                            <div class="col-6">
                                <form action="{{ route('cart.clear') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-warning">Kosongkan Keranjang</button>
                                </form>
                            </div>
                            <div class="col-6 text-end">
                                <h5>Total: <span class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informasi Pemesan</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="tel" name="customer_phone" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nomor Meja <span class="text-danger">*</span></label>
                                <input type="text" name="table_number" class="form-control" placeholder="Contoh: 01, 02, A1, B2" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-select" required>
                                    <option value="cash">💰 Tunai (Bayar di Tempat)</option>
                                    <option value="card">💳 Kartu Kredit/Debit</option>
                                    <option value="online">🏦 Transfer Bank</option>
                                </select>
                            </div>
                            
                            <!-- Informasi Rekening (muncul jika pilih Transfer Bank) -->
                            <div id="bankInfo" style="display: none;" class="alert alert-info mb-3">
                                <strong>📋 Informasi Transfer Bank:</strong><br>
                                <hr>
                                <strong>Bank BCA</strong><br>
                                No. Rekening: <strong>123 4567 890</strong><br>
                                Atas Nama: <strong>Tifa Cafe</strong><br>
                                <hr>
                                <strong>Bank Mandiri</strong><br>
                                No. Rekening: <strong>987 6543 210</strong><br>
                                Atas Nama: <strong>Tifa Cafe</strong><br>
                                <hr>
                                <small class="text-muted">*Silakan transfer sesuai total pesanan, lalu konfirmasi pesanan.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Catatan (Opsional)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Level kepedasan, request khusus"></textarea>
                            </div>
                            
                            <button type="submit" class="btn w-100 py-2 fw-bold" style="background-color: #6F4E37; color: white; border: none;">
                                BELI SEKARANG
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    // Tampilkan info rekening jika pilih Transfer Bank
    const paymentMethod = document.getElementById('payment_method');
    const bankInfo = document.getElementById('bankInfo');
    
    paymentMethod.addEventListener('change', function() {
        if (this.value === 'online') {
            bankInfo.style.display = 'block';
        } else {
            bankInfo.style.display = 'none';
        }
    });
</script>

@endsection