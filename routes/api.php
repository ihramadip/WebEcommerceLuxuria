<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import semua controller yang akan kita gunakan
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CartController;


// Rute ini sudah dibuat oleh Laravel Breeze untuk login/register
Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Grup untuk API versi 1
Route::prefix('v1')->group(function () {
    
    // Rute Publik
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::get('/brands', [BrandController::class, 'index']);
    Route::get('/brands/{brand}', [BrandController::class, 'show']);
    Route::get('/products/featured', [ProductController::class, 'featured']); // Rute baru untuk produk unggulan
    Route::apiResource('products', ProductController::class)
        ->only(['index', 'show'])
        ->names('api.products'); // Publik hanya bisa lihat

    // Rute yang butuh Autentikasi
    Route::middleware('auth:sanctum')->group(function () {
        // Kategori (CRUD)
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // Brand (CRUD)
        Route::post('/brands', [BrandController::class, 'store']);
        Route::put('/brands/{brand}', [BrandController::class, 'update']);
        Route::delete('/brands/{brand}', [BrandController::class, 'destroy']);

        // Produk (Hanya store, update, destroy yang butuh auth)
        Route::apiResource('products', ProductController::class)
            ->except(['index', 'show'])
            ->names('api.products');

        // Rute rambah item keranjang
        Route::post('/cart/items', [CartController::class, 'store']);

        // Logout
        Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy']);
    });
});