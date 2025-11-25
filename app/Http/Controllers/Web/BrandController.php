<?php

namespace App\Http\Controllers\Web;

// Import kelas-kelas yang dibutuhkan
use App\Http\Controllers\Controller; // Kelas dasar untuk semua controller
use App\Models\Brand; // Model Brand yang terhubung dengan tabel 'brands'
use Illuminate\Http\Request; // Kelas untuk menangani request HTTP

class BrandController extends Controller
{
    /**
     * Menampilkan daftar semua brand
     * Method: GET
     * Route: /brands
     */
    public function index()
    {
        // Ambil semua data brand dari database
        $brands = Brand::all();
        
        // Tampilkan view 'brands.index' dan kirimkan data brand ke view tersebut
        return view('brands.index', compact('brands'));
    }

    /**
     * Menampilkan form untuk membuat brand baru
     * Method: GET
     * Route: /brands/create
     */
    public function create()
    {
        // Tampilkan form untuk membuat brand baru
        return view('brands.create');
    }

    /**
     * Menyimpan brand baru ke database
     * Method: POST
     * Route: /brands
     */
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form
        // 'name' wajib diisi, string, maksimal 255 karakter, dan harus unik di tabel brands
        // 'description' opsional dan harus berupa string
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:brands',
            'description' => 'nullable|string',
        ]);

        // Simpan data brand baru ke database
        Brand::create($validatedData);

        // Redirect ke halaman daftar brand dengan pesan sukses
        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }

    /**
     * Menampilkan form untuk mengedit brand tertentu
     * Method: GET
     * Route: /brands/{brand}/edit
     */
    public function edit(Brand $brand)
    {
        // Tampilkan form edit dan kirimkan data brand yang akan diedit
        return view('brands.edit', compact('brand'));
    }

    /**
     * Memperbarui data brand di database
     * Method: PUT/PATCH
     * Route: /brands/{brand}
     */
    public function update(Request $request, Brand $brand)
    {
        // Validasi data yang dikirim dari form edit
        // unique:brands,name,3 artinya field name harus unik di tabel brands, 
        // kecuali untuk record dengan id 3 (id dari brand yang sedang diedit)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'description' => 'nullable|string',
        ]);

        // Update data brand dengan data yang divalidasi
        $brand->update($validatedData);

        // Redirect ke halaman daftar brand dengan pesan sukses
        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    /**
     * Menghapus brand dari database
     * Method: DELETE
     * Route: /brands/{brand}
     */
    public function destroy(Brand $brand)
    {
        // Hapus brand dari database
        $brand->delete();

        // Redirect ke halaman daftar brand dengan pesan sukses
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}