<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Main website routes
Route::get('/', [HomepageController::class, 'index'])->name('home');

Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products');
Route::get('/products/{product}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Appointment booking route
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

// Dashboard route (authenticated users)
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/dashboard', [ProfileController::class, 'dashboard'])->name('profile.dashboard');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cart and Checkout routes
Route::middleware('auth')->group(function () {
    // Cart management
    Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::put('/cart/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout process
    Route::post('/checkout/direct', [App\Http\Controllers\CheckoutController::class, 'direct'])->name('checkout.direct');
    Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
    
    // eSewa payment routes
    Route::get('/esewa/payment/{order_number}', [App\Http\Controllers\EsewaController::class, 'payment'])->name('esewa.payment');
    Route::match(['get', 'post'], '/esewa/success', [App\Http\Controllers\EsewaController::class, 'success'])->name('esewa.success');
    Route::match(['get', 'post'], '/esewa/failure', [App\Http\Controllers\EsewaController::class, 'failure'])->name('esewa.failure');
});

require __DIR__.'/auth.php';

// Include admin routes
require __DIR__.'/admin.php';
