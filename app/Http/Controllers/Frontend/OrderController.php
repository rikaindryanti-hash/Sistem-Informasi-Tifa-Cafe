<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'table_number' => 'required|string|max:10',
            'payment_method' => 'required|in:cash,card,online',
        ]);
        
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        
        DB::beginTransaction();
        
        try {
            $total = 0;
            $items = [];
            
            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan: ' . $id);
                }
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;
                $items[] = [
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
            }
            
            $order = Order::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => null,
                'customer_address' => null,
                'table_number' => $request->table_number,
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method == 'online' ? 'unpaid' : 'paid',
                'notes' => $request->notes,
                'status' => 'pending'
            ]);
            
            foreach ($items as $item) {
                $order->items()->create($item);
            }
            
            Session::forget('cart');
            
            DB::commit();
            
            return redirect()->route('order.success', $order->order_number)
                           ->with('success', 'Pesanan berhasil dibuat!');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat order: ' . $e->getMessage());
        }
    }
    
    public function success($orderNumber)
    {
        $order = Order::with('items.product')->where('order_number', $orderNumber)->firstOrFail();
        return view('order.success', compact('order'));
    }
    
    public function uploadProof(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('payment_proofs', $filename, 'public');
            
            $order->update([
                'payment_proof' => $path,
                'payment_status' => 'pending'
            ]);
        }
        
        return redirect()->route('order.success', $order->order_number)
                         ->with('success', 'Bukti transfer berhasil diupload! Menunggu konfirmasi admin.');
    }
}