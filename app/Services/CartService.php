<?php

namespace App\Services;

use App\Models\Carts;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartService
{
    /**
     * Mendapatkan ID keranjang untuk pengguna (login atau guest)
     */
    public function getCartId()
    {
        if (Auth::check()) {
            // Untuk pengguna yang login, gunakan ID cart dari database
            $cart = Carts::firstOrCreate(['user_id' => Auth::id()]);
            return $cart->id;
        } else {
            // Untuk pengguna guest, gunakan session ID
            if (!session()->has('cart_id')) {
                session()->put('cart_id', Str::uuid());
            }
            return session('cart_id');
        }
    }

    /**
     * Mendapatkan item-item di keranjang
     */
    public function getCartItems()
    {
        if (Auth::check()) {
            // Ambil dari database
            $cart = Carts::firstOrCreate(['user_id' => Auth::id()]);
            return CartItem::where('cart_id', $cart->id)
                ->with(['productVariant.product', 'productVariant.product.images'])
                ->get();
        } else {
            // Ambil dari session
            return collect(session()->get('cart_items', []));
        }
    }

    /**
     * Menambahkan item ke keranjang
     */
    public function add($productVariantId, $quantity = 1)
    {
        if (Auth::check()) {
            // Tambahkan ke database
            $cart = Carts::firstOrCreate(['user_id' => Auth::id()]);
            
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_variant_id', $productVariantId)
                ->first();

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $existingItem->quantity + $quantity
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_variant_id' => $productVariantId,
                    'quantity' => $quantity
                ]);
            }
        } else {
            // Tambahkan ke session
            $cartItems = session()->get('cart_items', []);
            
            $existingItemKey = null;
            foreach ($cartItems as $key => $item) {
                if ($item['product_variant_id'] == $productVariantId) {
                    $existingItemKey = $key;
                    break;
                }
            }

            if ($existingItemKey !== null) {
                $cartItems[$existingItemKey]['quantity'] += $quantity;
            } else {
                $cartItems[] = [
                    'product_variant_id' => $productVariantId,
                    'quantity' => $quantity,
                    'added_at' => now()
                ];
            }
            
            session()->put('cart_items', $cartItems);
        }
    }

    /**
     * Memperbarui jumlah item di keranjang
     */
    public function update($itemId, $quantity)
    {
        if (Auth::check()) {
            // Update di database
            $cartItem = CartItem::findOrFail($itemId);
            
            if ($cartItem->cart->user_id !== Auth::id()) {
                abort(403, 'Unauthorized');
            }

            if ($quantity <= 0) {
                $cartItem->delete();
            } else {
                $cartItem->update(['quantity' => $quantity]);
            }
        } else {
            // Update di session
            $cartItems = session()->get('cart_items', []);
            
            if (isset($cartItems[$itemId])) {
                if ($quantity <= 0) {
                    unset($cartItems[$itemId]);
                } else {
                    $cartItems[$itemId]['quantity'] = $quantity;
                }
                session()->put('cart_items', $cartItems);
            }
        }
    }

    /**
     * Menghapus item dari keranjang
     */
    public function remove($itemId)
    {
        if (Auth::check()) {
            // Hapus dari database
            $cartItem = CartItem::findOrFail($itemId);
            
            if ($cartItem->cart->user_id !== Auth::id()) {
                abort(403, 'Unauthorized');
            }

            $cartItem->delete();
        } else {
            // Hapus dari session
            $cartItems = session()->get('cart_items', []);
            
            if (isset($cartItems[$itemId])) {
                unset($cartItems[$itemId]);
                session()->put('cart_items', $cartItems);
            }
        }
    }

    /**
     * Menghitung total harga keranjang
     */
    public function getTotal()
    {
        $total = 0;
        
        if (Auth::check()) {
            // Hitung dari database
            $cart = Carts::firstOrCreate(['user_id' => Auth::id()]);
            $cartItems = CartItem::where('cart_id', $cart->id)
                ->with(['productVariant.product'])
                ->get();

            foreach ($cartItems as $item) {
                $total += $item->productVariant->product->price * $item->quantity;
            }
        } else {
            // Hitung dari session
            $cartItems = session()->get('cart_items', []);
            
            foreach ($cartItems as $item) {
                // Kita perlu mengambil data produk dari database untuk menghitung harga
                $productVariant = \App\Models\ProductVariant::with('product')->find($item['product_variant_id']);
                if ($productVariant) {
                    $total += $productVariant->product->price * $item['quantity'];
                }
            }
        }

        return $total;
    }

    /**
     * Menggabungkan session cart ke database saat login
     */
    public function mergeCartWithDatabase()
    {
        if (!Auth::check()) {
            return;
        }

        // Ambil item dari session
        $sessionCartItems = session()->get('cart_items', []);
        
        if (empty($sessionCartItems)) {
            return;
        }

        // Gabungkan ke database
        $cart = Carts::firstOrCreate(['user_id' => Auth::id()]);
        
        foreach ($sessionCartItems as $item) {
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_variant_id', $item['product_variant_id'])
                ->first();

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $existingItem->quantity + $item['quantity']
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_variant_id' => $item['product_variant_id'],
                    'quantity' => $item['quantity']
                ]);
            }
        }

        // Hapus session cart setelah digabungkan
        session()->forget('cart_items');
    }
}