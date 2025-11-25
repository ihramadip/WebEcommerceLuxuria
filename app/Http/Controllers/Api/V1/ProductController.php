<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Menampilkan semua produk lengkap dengan relasinya.
     */
    public function index()
    {
        $products = Product::with(['category', 'brand', 'images', 'variants'])
            ->latest()
            ->get(); // Menggunakan eager loading
        return response()->json($products);
    }

    /**
     * Menyimpan produk baru beserta gambar dan variannya.
     */
    public function store(Request $request)
    {
        // 🧠 2. Input produk harus divalidasi → mencegah data rusak
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validasi setiap file gambar
            'variants' => 'required|array|min:1',
            'variants.*.size' => 'required|string|max:50',
            'variants.*.color' => 'required|string|max:50',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        // 🧠 3. Menyimpan banyak hal sekaligus → butuh Transaction
        DB::beginTransaction();

        try {
            // 🧠 4. Membuat produk utama
            $product = Product::create([
                'name' => $validatedData['name'],
                'slug' => Str::slug($validatedData['name']),
                'description' => $validatedData['description'],
                'price' => $validatedData['price'],
                'category_id' => $validatedData['category_id'],
                'brand_id' => $validatedData['brand_id'],
            ]);

            // 🧠 5. Mengupload banyak gambar + menentukan primary image
            foreach ($request->file('images') as $index => $imageFile) {
                $path = $imageFile->store('public/products'); // Simpan ke storage
                $product->images()->create([
                    'image_url' => Storage::url($path),
                    'is_primary' => $index === 0, // Gambar pertama jadi primary
                ]);
            }

            // 🧠 6. Membuat varian produk & SKU otomatis
            foreach ($validatedData['variants'] as $variantData) {
                $product->variants()->create([
                    'size' => $variantData['size'],
                    'color' => $variantData['color'],
                    'stock' => $variantData['stock'],
                    // Contoh pembuatan SKU: slug-size-color
                    'sku' => $product->slug . '-' . Str::slug($variantData['size']) . '-' . Str::slug($variantData['color']),
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Product created successfully',
                'product' => $product->load(['category', 'brand', 'images', 'variants'])
            ], 201); // 201 Created

        } catch (\Exception $e) {
            DB::rollBack();
            // Log error
            return response()->json(['message' => 'Failed to create product', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan satu produk lengkap dengan relasinya.
     */
    public function show(Product $product)
    {
        // 🧠 7. show(): menampilkan 1 produk lengkap
        return response()->json($product->load(['category', 'brand', 'images', 'variants']));
    }

    /**
     * Memperbarui data utama produk.
     * (Catatan: update gambar/varian dipisahkan karena kompleksitasnya)
     */
    public function update(Request $request, Product $product)
    {
        // 🧠 8. update(): hanya update data utama
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:products,name,' . $product->id,
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'brand_id' => 'sometimes|required|exists:brands,id',
        ]);

        $product->update($validatedData);

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product->load(['category', 'brand', 'images', 'variants'])
        ]);
    }

    /**
     * Menghapus produk beserta semua relasinya (gambar, varian).
     */
    public function destroy(Product $product)
    {
        // 🧠 9. destroy(): hapus produk + relasinya
        // Karena sudah ada onDelete('cascade') di migrasi, relasi akan otomatis terhapus
        // Hapus file gambar dari storage
        foreach ($product->images as $image) {
            Storage::delete(str_replace('/storage', 'public', $image->image_url));
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully'], 204); // 204 No Content
    }

    /**
     * API BARU: Menampilkan produk unggulan (5 produk terbaru).
     */
    public function featured()
    {
        $featuredProducts = Product::with(['category', 'brand', 'images']) // Eager load relasi yang relevan
            ->latest()
            ->take(5)
            ->get();
        return response()->json($featuredProducts);
    }
}