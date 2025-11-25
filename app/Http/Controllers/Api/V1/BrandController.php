<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Brand; // 1. Import model Brand
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Menampilkan semua data merek.
     */
    public function index()
    {
        // 2. Ambil semua data dari model Brand, urutkan dari yang terbaru
        $brands = Brand::latest()->get();

        // 3. Kembalikan response dalam format JSON
        return response()->json([
            'message' => 'Brands retrieved successfully',
            'data' => $brands
        ], 200); // 200 OK
    }

    /**
     * Menyimpan data merek baru.
     */
    public function store(Request $request)
    {
        // 4. Validasi input dari user
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:brands',
        ]);

        // 5. Buat merek baru menggunakan data yang sudah divalidasi
        $brand = Brand::create($validatedData);

        // 6. Kembalikan response JSON dengan data merek yang baru dibuat
        return response()->json([
            'message' => 'Brand created successfully',
            'data' => $brand
        ], 201); // 201 Created
    }

    /**
     * Menampilkan detail satu merek.
     * Laravel akan otomatis mencari Brand berdasarkan {brand} di URL.
     */
    public function show(Brand $brand)
    {
        // 7. Kembalikan response JSON dari data merek yang ditemukan
        return response()->json([
            'message' => 'Brand retrieved successfully',
            'data' => $brand
        ], 200);
    }

    /**
     * Memperbarui data merek.
     */
    public function update(Request $request, Brand $brand)
    {
        // 8. Validasi input, pastikan nama unik tapi abaikan nama merek saat ini
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
        ]);

        // 9. Update data merek
        $brand->update($validatedData);

        // 10. Kembalikan response JSON dengan data yang sudah diupdate
        return response()->json([
            'message' => 'Brand updated successfully',
            'data' => $brand
        ], 200);
    }

    /**
     * Menghapus data merek.
     */
    public function destroy(Brand $brand)
    {
        // 11. Hapus data dari database
        $brand->delete();

        // 12. Kembalikan response kosong dengan status 204 No Content
        return response()->json([
            'message' => 'Brand deleted successfully'
        ], 204);
    }
}
