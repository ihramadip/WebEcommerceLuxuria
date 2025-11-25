<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carts;
use App\Models\CartItems;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout
     * Method: GET
     * Route: /checkout
     */
    public function index()
    {
        $user = Auth::user();
        
        // Ambil keranjang pengguna
        $cart = Carts::firstOrCreate(['user_id' => $user->id]);
        $cartItems = CartItems::where('cart_id', $cart->id)
            ->with(['productVariant.product', 'productVariant.product.images'])
            ->get();
        
        // Hitung total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->productVariant->product->price * $item->quantity;
        }
        
        return view('checkout.index', compact('cartItems', 'total', 'user'));
    }

    /**
     * Memproses checkout dan membuat pesanan
     * Method: POST
     * Route: /checkout/process
     */
    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
            'shipping_postal_code' => 'required|string',
            'shipping_country' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();
        $cart = Carts::firstOrCreate(['user_id' => $user->id]);
        $cartItems = CartItems::where('cart_id', $cart->id)
            ->with(['productVariant'])
            ->get();

        if ($cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        DB::beginTransaction();

        try {
            // Buat pesanan
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => 0, // Akan diupdate setelah order items dibuat
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'shipping_country' => $request->shipping_country,
            ]);

            $totalAmount = 0;

            // Buat order items dan kurangi stok
            foreach ($cartItems as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->productVariant->product->price,
                ]);

                // Kurangi stok produk
                $productVariant = $item->productVariant;
                $productVariant->decrement('stock', $item->quantity);

                $totalAmount += $orderItem->price * $orderItem->quantity;
            }

            // Update total amount
            $order->update(['total_amount' => $totalAmount]);

            // Buat data pembayaran
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $totalAmount,
                'method' => $request->payment_method,
                'status' => 'pending', // Akan diupdate setelah pembayaran diproses
            ]);

            // Buat data pengiriman
            Shipment::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'shipping_country' => $request->shipping_country,
            ]);

            // Kosongkan keranjang
            $cartItems->each->delete();

            DB::commit();

            return redirect()->route('order.success', $order->id)
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('checkout.index')
                ->with('error', 'Failed to process order: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman konfirmasi pesanan berhasil
     * Method: GET
     * Route: /order/success/{order}
     */
    public function success(Order $order)
    {
        // Pastikan pesanan milik pengguna yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('checkout.success', compact('order'));
    }
}