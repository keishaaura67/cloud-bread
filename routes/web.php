<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController;

// Halaman utama BakeStock
Route::view('/', 'home')->name('home');
Route::resource('products', \App\Http\Controllers\ProductController::class)
    ->only(['index', 'show']);

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Kelola produk dan kategori (Anggota 2)
        Route::resource('admin/products', \App\Http\Controllers\Admin\ProductController::class)
            ->except('show')
            ->names('admin.products');
        Route::resource('admin/categories', \App\Http\Controllers\Admin\CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('admin.categories');

        // Verifikasi pembayaran (Anggota 4)
        Route::get('/admin/payments', [PaymentController::class, 'index'])->name('admin.payments.index');
        Route::get('/admin/payments/{order}', [PaymentController::class, 'show'])->name('admin.payments.show');
        Route::get('/admin/payments/{payment}/proof', [PaymentController::class, 'proof'])->name('admin.payments.proof');
        Route::post('/admin/payments/{order}/approve', [PaymentController::class, 'approve'])->name('admin.payments.approve');
        Route::post('/admin/payments/{order}/reject', [PaymentController::class, 'reject'])->name('admin.payments.reject');
        Route::post('/admin/orders/{order}/status', [PaymentController::class, 'updateStatus'])->name('admin.orders.status');
    });

    // Halaman khusus pelanggan
    Route::middleware('role:customer')->group(function () {
        Route::get('/customer/dashboard', function () {
            return view('customer.dashboard');
        })->name('customer.dashboard');

        // Pesanan pelanggan (Anggota 4)
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
        Route::post('/orders/{order}/payment', [OrderController::class, 'uploadProof'])->name('orders.payment.store');
    });

    // Keranjang & Checkout (Anggota 3)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});
