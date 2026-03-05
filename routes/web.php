<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CategoryController; // Tambahkan import ini

Route::get('/', function () {
    return view('landing-page.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// rute untuk halaman katalog produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Rute untuk manajemen kategori - hanya untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('brands', \App\Http\Controllers\Web\BrandController::class);

    // Rute untuk checkout
    Route::get('/checkout', [\App\Http\Controllers\Web\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [\App\Http\Controllers\Web\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/order/success/{order}', [\App\Http\Controllers\Web\CheckoutController::class, 'success'])->name('order.success');
});

// Rute untuk keranjang belanja
Route::get('/cart', [\App\Http\Controllers\Web\CartController::class, 'index'])->name('cart.index');
Route::get('/cart/count', [\App\Http\Controllers\Web\CartController::class, 'count'])->name('cart.count');
Route::post('/cart/add', [\App\Http\Controllers\Web\CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{id}', [\App\Http\Controllers\Web\CartController::class, 'update'])->middleware('auth')->name('cart.update');
Route::delete('/cart/remove/{id}', [\App\Http\Controllers\Web\CartController::class, 'remove'])->middleware('auth')->name('cart.remove');

// Rute untuk admin dashboard - hanya untuk user dengan role admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\Web\AdminDashboardController::class, 'index'])
        ->middleware('CheckAdminRole')
        ->name('admin.dashboard');
});

require __DIR__.'/auth.php';
