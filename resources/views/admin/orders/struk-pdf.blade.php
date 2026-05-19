<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            width: 300px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 10px;
        }
        .info {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }
        .info p {
            margin: 3px 0;
        }
        .items {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        .items th, .items td {
            text-align: left;
            padding: 4px 0;
        }
        .items th {
            border-bottom: 1px solid #000;
        }
        .items td:last-child {
            text-align: right;
        }
        .total {
            text-align: right;
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 10px;
        }
        .thankyou {
            text-align: center;
            margin-top: 10px;
            font-size: 11px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1> TIFA CAFE</h1>
        <p>Jl. Setia Budi No. 555, Medan Sumatera Utara, Indonesia</p>
        <p>Telp: +62 823-6481-4091</p>
        <p>========================</p>
    </div>

    <div class="info">
        <p><strong>No. Pesanan:</strong> {{ $order->order_number }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
        <p><strong>Meja:</strong> {{ $order->table_number ?? '-' }}</p>
        <p><strong>Pelanggan:</strong> {{ $order->customer_name }}</p>
        <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
        <p>========================</p>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p><strong>Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
        <p>Pembayaran: 
            @if($order->payment_method == 'cash') Tunai
            @elseif($order->payment_method == 'card') Kartu Kredit/Debit
            @else Transfer Bank
            @endif
        </p>
        <p>Status: 
            @if($order->payment_status == 'paid') Lunas
            @elseif($order->payment_status == 'pending') Menunggu Konfirmasi
            @else Belum Dibayar
            @endif
        </p>
    </div>

    <div class="footer">
        <p>========================</p>
        <p>Terima Kasih!</p>
        <p>Silahkan tunggu pesanan diantar</p>
        <p>========================</p>
    </div>

    <div class="thankyou">
        ~ Selamat Menikmati ~
    </div>
</body>
</html>