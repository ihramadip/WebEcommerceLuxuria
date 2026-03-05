<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carts;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Menampilkan halaman keranjang belanja
     * Method: GET
     * Route: /cart
     */
    public function index()
    {
        // Gabungkan cart session dengan database jika pengguna login
        if (Auth::check()) {
            $this->cartService->mergeCartWithDatabase();
        }

        // Ambil item-item di keranjang
        $cartItems = $this->cartService->getCartItems();

        // Hitung total harga
        $total = $this->cartService->getTotal();

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Mendapatkan jumlah item di keranjang
     * Method: GET
     * Route: /cart/count
     */
    public function count()
    {
        $cartItems = $this->cartService->getCartItems();
        $count = $cartItems->sum('quantity'); // Jika dari database, jumlahkan quantity

        // Jika dari session, hitung jumlah quantity
        if (!Auth::check()) {
            $count = collect($cartItems)->sum('quantity');
        }

        return response()->json(['count' => $count]);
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

        try {
            // Tambahkan item ke keranjang (bisa session atau database tergantung login status)
            $this->cartService->add($request->product_variant_id, $request->quantity);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Produk berhasil ditambahkan ke keranjang.',
                    'success' => true
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Gagal menambahkan produk ke keranjang: ' . $e->getMessage(),
                    'success' => false
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menambahkan produk ke keranjang.');
        }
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

        // Update item di keranjang
        $this->cartService->update($id, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    /**
     * Menghapus item dari keranjang
     * Method: DELETE
     * Route: /cart/remove/{id}
     */
    public function remove($id)
    {
        // Hapus item dari keranjang
        $this->cartService->remove($id);

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}