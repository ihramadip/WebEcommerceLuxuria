<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // menampilkan halaman katalog produk dengan paginasi
    public function index ()
        {
            $products = Product::with(['category', 'brand','images'])
                ->latest()
                ->paginate(12); // menampilkan 12 produk per halaman
            // kirim data produk ke view
            return view ('products.index', [
                'products' => $products
            ]);
        }

    // menampilkan halaman detail produk
    public function show(Product $product)
    {
        // Ambil produk dengan relasi yang diperlukan
        $product = Product::with(['category', 'brand', 'images', 'variants'])->findOrFail($product->id);

        // Ambil produk-produk terkait berdasarkan kategori
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category', 'brand', 'images'])
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}

