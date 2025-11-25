<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant ;
use Illuminate\Http\Request;
use illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store (Request $request)
    {
        //1. validasi input
        $validated = $request -> validate ([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $productVariant = ProductVariant::find($validated['product_variant_id']);
    

    // pastikan stock mencukupi

    if ($productVariant-> stock < $validated ['quantity']) {
        return response ()->json ([
            'message' => 'Stok tidak mencukupi'
        ], 422);
    }

    // 2. dapatkan keranjang milik user 

    $cart = $user-> cart()->firstOrCreate([]);

    // 3. Cek apakah item sudah ada di keranjang

    $cartItem = $cart -> items () -> where ('product_variant_id',
    $validated ['product_variant_id'])-> first();

    // 4. jika sudah ada, update jumlahnya

    if($cartItem) {
        $cartItem -> increment ('quantity', $validated ['quantity']);
        $message = 'Item keranjang diperbarui';
        $statusCode = 200;
    } else {
        // 5. jika belum ada, buat item keranjang baru
        $cart -> items () -> create ($validated);
        $message = 'Item ditambahkan ke keranjang';
        $statusCode = 201;
    }

    // 6. muat relasi untuk respons

    $cartItem -> load ('productVariant');
    return response ()-> json ([
        'message' => $message,
        'cart_item' => $cartItem,
    ], $statusCode);


}}