<?php

use App\Http\Controllers\Frontend\OrderController as FrontendOrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;

// Frontend routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Order routes
Route::post('/order', [FrontendOrderController::class, 'store'])->name('order.store');
Route::get('/order/success/{orderNumber}', [FrontendOrderController::class, 'success'])->name('order.success');
Route::post('/order/upload-proof/{orderNumber}', [FrontendOrderController::class, 'uploadProof'])->name('order.upload-proof');

// Admin routes - PERBAIKI DENGAN CONTROLLER
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard - menggunakan CONTROLLER (bukan closure)
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Produk
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    
    // Manajemen Kategori
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    
    // Manajemen Pesanan
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::put('orders/{order}/confirm-payment', [\App\Http\Controllers\Admin\OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::get('orders/{order}/print-struk', [\App\Http\Controllers\Admin\OrderController::class, 'printStruk'])->name('orders.print-struk');
});

// Auth routes
require __DIR__.'/auth.php';