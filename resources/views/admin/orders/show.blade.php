@extends('admin.layouts.app')

@section('content')
<div class="mb-3 d-flex justify-content-between">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">← Kembali</a>
    <a href="{{ route('admin.orders.print-struk', $order) }}" class="btn btn-primary" target="_blank">
        🖨️ Cetak Struk PDF
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Informasi Pemesan</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">No. Order</th>
                        <td>{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $order->customer_name }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $order->customer_phone }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Meja</th>
                        <td>{{ $order->table_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status Pesanan</th>
                        <td>
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm mt-2">Update Status</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <th>Status Pembayaran</th>
                        <td>
                            @if($order->payment_status == 'paid')
                                <span class="badge bg-success">✅ Lunas</span>
                            @elseif($order->payment_status == 'pending')
                                <span class="badge bg-warning">⏳ Menunggu Konfirmasi</span>
                            @else
                                <span class="badge bg-danger">❌ Belum Dibayar</span>
                            @endif
                            
                            @if($order->payment_method == 'online' && $order->payment_status == 'pending')
                                <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST" class="mt-2">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-success btn-sm">Konfirmasi Pembayaran</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Pembayaran</th>
                        <td>{{ $order->payment_method }}</td>
                    </tr>
                    @if($order->payment_proof)
                    <tr>
                        <th>Bukti Transfer</th>
                        <td>
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" width="200" class="img-thumbnail">
                            </a>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $order->notes ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $order->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Detail Pesanan</h5>
            </div>
            <div class="card-body">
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
        </div>
    </div>
</div>
@endsection