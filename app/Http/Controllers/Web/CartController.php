<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carts;
use App\Models\CartItems;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja
     * Method: GET
     * Route: /cart
     */
    public function index()
    {
        // Ambil keranjang pengguna yang sedang login
        $cart = Carts::firstOrCreate(['user_id' => Auth::id()]);
        
        // Ambil item-item di keranjang beserta relasi produknya
        $cartItems = CartItems::where('cart_id', $cart->id)
            ->with(['productVariant.product', 'productVariant.product.images'])
            ->get();
        
        // Hitung total harga
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->productVariant->product->price * $item->quantity;
        }
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Menambahkan produk ke keranjang
     * Method: POST
     * Route: /cart/add
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = Auth::user();
        
        // Pastikan pengguna memiliki cart
        $cart = Carts::firstOrCreate(['user_id' => $user->id]);

        // Cek apakah item sudah ada di keranjang
        $existingItem = CartItems::where('cart_id', $cart->id)
            ->where('product_variant_id', $request->product_variant_id)
            ->first();

        if ($existingItem) {
            // Jika sudah ada, tambahkan kuantitasnya
            $existingItem->update([
                'quantity' => $existingItem->quantity + $request->quantity
            ]);
        } else {
            // Jika belum ada, buat item baru
            CartItems::create([
                'cart_id' => $cart->id,
                'product_variant_id' => $request->product_variant_id,
                'quantity' => $request->quantity
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully.');
    }

    /**
     * Mengupdate jumlah produk di keranjang
     * Method: PUT
     * Route: /cart/update/{id}
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItems::findOrFail($id);

        // Pastikan item ini milik pengguna yang sedang login
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    /**
     * Menghapus item dari keranjang
     * Method: DELETE
     * Route: /cart/remove/{id}
     */
    public function remove($id)
    {
        $cartItem = CartItems::findOrFail($id);

        // Pastikan item ini milik pengguna yang sedang login
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart successfully.');
    }
}