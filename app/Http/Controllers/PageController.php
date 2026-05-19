<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        // Tampilkan produk yang di-centang sebagai Best Seller
        $featuredProducts = Product::where('is_bestseller', true)
            ->where('is_available', true)
            ->limit(6)
            ->get();
        
        return view('home', compact('featuredProducts'));
    }
    
    public function about()
    {
        // Tanpa review
        return view('about');
    }
    
    public function contact()
    {
        return view('contact');
    }
}