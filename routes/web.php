
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Halaman utama BakeStock
Route::view('/', 'home')->name('home');
Route::resource('products', \App\Http\Controllers\ProductController::class)
    ->only(['index', 'show']);

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Halaman khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Kelola produk
        Route::resource('admin/products', \App\Http\Controllers\Admin\ProductController::class)
            ->except('show')
            ->names('admin.products');

        // Kelola kategori
        Route::resource('admin/categories', \App\Http\Controllers\Admin\CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('admin.categories');
    });

    // Halaman khusus pelanggan
    Route::middleware('role:customer')->group(function () {
        Route::get('/customer/dashboard', function () {
            return view('customer.dashboard');
        })->name('customer.dashboard');
    });
    // Route Keranjang & Checkout (Anggota 3)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});
