<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Auth::routes();

// Public / Customer Routes
Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/search', [BookController::class, 'search'])->name('books.search');

Route::middleware(['auth'])->group(function () {
    // Cart & Checkout
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    
    // Checkout & OTP
    Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout');
    Route::post('/send-otp', [OrderController::class, 'sendOtp'])->name('otp.send');
    Route::post('/verify-otp', [OrderController::class, 'verifyOtpAndOrder'])->name('otp.verify');
});

// Admin Only Routes
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::resource('books', BookController::class)->except(['index', 'show']);
    Route::get('/admin/orders', [OrderController::class, 'history'])->name('admin.orders');
});
