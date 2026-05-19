<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Lihat keranjang
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }
    
    // Tambah ke keranjang
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $quantity = $request->quantity ?? 1;
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image,
            ];
        }
        
        Session::put('cart', $cart);
        
        return redirect()->back()->with('success', $product->name . ' ditambahkan ke keranjang!');
    }
    
    // Update quantity
    public function update(Request $request, $productId)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            
            if ($cart[$productId]['quantity'] <= 0) {
                unset($cart[$productId]);
            }
            
            Session::put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diupdate!');
    }
    
    // Hapus item dari keranjang
    public function remove($productId)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang!');
    }
    
    // Kosongkan keranjang
    public function clear()
    {
        Session::forget('cart');
        
        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan!');
    }
    
    // BELI SEKARANG (langsung checkout tanpa keranjang)
    public function checkoutNow(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $quantity = $request->quantity ?? 1;
        
        // Kosongkan keranjang dulu
        Session::forget('cart');
        
        // Langsung tambahkan produk ke keranjang
        $cart = Session::get('cart', []);
        
        $cart[$productId] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $quantity,
            'image' => $product->image,
        ];
        
        Session::put('cart', $cart);
        
        // Redirect ke halaman checkout (cart)
        return redirect()->route('cart.index')->with('success', 'Silakan lengkapi data pemesan!');
    }
}