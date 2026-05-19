<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pendapatan dari pesanan yang sudah lunas (paid)
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        
        // Total pendapatan hari ini
        $todayRevenue = Order::where('payment_status', 'paid')
            ->whereDate('created_at', today())
            ->sum('total_amount');
        
        // Total pendapatan bulan ini
        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
        
        // Jumlah pesanan
        $totalOrders = Order::count();
        
        // Jumlah pesanan berdasarkan status
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        
        // Total produk dan kategori
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        
        return view('admin.dashboard', compact(
            'totalRevenue',
            'todayRevenue',
            'monthlyRevenue',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'cancelledOrders',
            'totalProducts',
            'totalCategories'
        ));
    }
}