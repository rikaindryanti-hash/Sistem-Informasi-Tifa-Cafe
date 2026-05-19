<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }
    
    public function index()
    {
        $orders = Order::with('items.product')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate!');
    }
    
    public function confirmPayment(Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing'
        ]);
        
        return redirect()->back()->with('success', 'Pembayaran dikonfirmasi! Pesanan siap diproses.');
    }
    
    // METHOD CETAK STRUK PER PESANAN
    public function printStruk(Order $order)
    {
        $pdf = Pdf::loadView('admin.orders.struk-pdf', compact('order'));
        return $pdf->download('struk_' . $order->order_number . '.pdf');
    }
}