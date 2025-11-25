<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category; // 1. Import model Category
use Illuminate\Http\Request;
use Illuminate\Support\Str; // 2. Import Str untuk membuat slug

class CategoryController extends Controller
{
    /**
     * Menampilkan semua data kategori.
     */
    public function index()
    {
        // 3. Ambil semua data dari model Category, urutkan dari yang terbaru
        $categories = Category::latest()->get();

        // 4. Kembalikan response dalam format JSON
        return response()->json([
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ], 200); // 200 OK
    }

    /**
     * Menyimpan data kategori baru.
     */
    public function store(Request $request)
    {
        // 5. Validasi input dari user
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
        ]);

        // 6. Buat kategori baru menggunakan data yang sudah divalidasi
        $category = Category::create([
            'name' => $validatedData['name'],
            'slug' => Str::slug($validatedData['name']) // 7. Buat slug otomatis dari nama
        ]);

        // 8. Kembalikan response JSON dengan data kategori yang baru dibuat
        return response()->json([
            'message' => 'Category created successfully',
            'data' => $category
        ], 201); // 201 Created
    }

    /**
     * Menampilkan detail satu kategori.
     * Laravel akan otomatis mencari Category berdasarkan {category} di URL.
     */
    public function show(Category $category)
    {
        // 9. Kembalikan response JSON dari data kategori yang ditemukan
        return response()->json([
            'message' => 'Category retrieved successfully',
            'data' => $category
        ], 200);
    }

    /**
     * Memperbarui data kategori.
     */
    public function update(Request $request, Category $category)
    {
        // 10. Validasi input, pastikan nama unik tapi abaikan nama kategori saat ini
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        // 11. Update data kategori
        $category->update([
            'name' => $validatedData['name'],
            'slug' => Str::slug($validatedData['name'])
        ]);

        // 12. Kembalikan response JSON dengan data yang sudah diupdate
        return response()->json([
            'message' => 'Category updated successfully',
            'data' => $category
        ], 200);
    }

    /**
     * Menghapus data kategori.
     */
    public function destroy(Category $category)
    {
        // 13. Hapus data dari database
        $category->delete();

        // 14. Kembalikan response kosong dengan status 204 No Content
        return response()->json([
            'message' => 'Category deleted successfully'
        ], 204);
    }
}

