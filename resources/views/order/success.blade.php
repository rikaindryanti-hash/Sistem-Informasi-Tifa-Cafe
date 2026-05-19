@extends('layouts.app')

@section('title', 'Order Sukses')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="2">
                            <path d="M20 6L9 17L4 12" stroke="green" stroke-width="2" fill="none"/>
                            <circle cx="12" cy="12" r="10" stroke="green" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h2 class="card-title text-success">Pesanan Berhasil!</h2>
                    <p class="card-text">Terima kasih {{ $order->customer_name }}, pesanan Anda telah kami terima.</p>
                    
                    <div class="alert alert-info">
                        <strong>Nomor Pesanan:</strong> {{ $order->order_number }}<br>
                        <strong>Nomor Meja:</strong> {{ $order->table_number ?? '-' }}<br>
                        <strong>Metode Pembayaran:</strong> 
                        @if($order->payment_method == 'cash') 
                            💰 Tunai (Bayar di Tempat)
                        @elseif($order->payment_method == 'card') 
                            💳 Kartu Kredit/Debit
                        @else 
                            🏦 Transfer Bank
                        @endif
                        <br>
                        <strong>Status Pembayaran:</strong>
                        @if($order->payment_status == 'paid')
                            <span class="badge bg-success">✅ Lunas</span>
                        @elseif($order->payment_status == 'pending')
                            <span class="badge bg-warning">⏳ Menunggu Konfirmasi</span>
                        @else
                            <span class="badge bg-danger">❌ Belum Dibayar</span>
                        @endif
                    </div>
                    
                    @if($order->payment_method == 'online')
                        @if($order->payment_status != 'paid')
                        <div class="alert alert-warning">
                            <strong>📋 Informasi Pembayaran Transfer:</strong><br>
                            <hr>
                            <strong>Bank BCA</strong><br>
                            No. Rekening: <strong>123 4567 890</strong><br>
                            Atas Nama: <strong>Tifa Cafe</strong><br>
                            <hr>
                            <strong>Bank Mandiri</strong><br>
                            No. Rekening: <strong>987 6543 210</strong><br>
                            Atas Nama: <strong>Tifa Cafe</strong><br>
                            <hr>
                            <strong>Total yang harus ditransfer: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                        </div>
                        
                        <!-- FORM UPLOAD BUKTI TRANSFER -->
                        <div class="card mt-3">
                            <div class="card-header bg-white">
                                <strong>📤 Upload Bukti Transfer</strong>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('order.upload-proof', $order->order_number) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Foto / Screenshot Bukti Transfer</label>
                                        <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                                        <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-upload me-2"></i> Kirim Bukti Transfer
                                    </button>
                                </form>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-success">
                            <strong>✅ Pembayaran Anda sudah dikonfirmasi!</strong><br>
                            Pesanan akan segera diproses.
                        </div>
                        @endif
                    @endif
                    
                    <h5 class="mt-4">Detail Pesanan:</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('menu') }}" class="btn btn-primary">Pesan Lagi</a>
                        <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection