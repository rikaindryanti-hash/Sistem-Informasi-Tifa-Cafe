<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();
        $featuredProducts = Product::where('is_available', true)->limit(6)->get();
        
        return view('menu.index', compact('categories', 'featuredProducts'));
    }
}