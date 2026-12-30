<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderTrackingController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Katalog
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/articles/{article:slug}', [CatalogController::class, 'article'])->name('articles.show');

// Keranjang Belanja (Session + Validasi DB)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
});

// Checkout & Pesanan WhatsApp (Tersimpan ke DB + Bukti Bayar)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order:order_number}', [CheckoutController::class, 'success'])->name('checkout.success');

// Lacak Pesanan & Kurir (Sidebar Drawer)
Route::get('/orders/track', [OrderTrackingController::class, 'show'])->name('orders.track');
