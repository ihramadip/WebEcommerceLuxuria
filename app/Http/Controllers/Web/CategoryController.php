<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // ambil semua data kategori dari database
    public function index () {
        $categories = Category::all();
        return view ('categories.index', compact('categories'));    
    }

    public function create () {
        // menampilkan form untuk membuat kategori baru
        return view('categories.create');
    }

    public function store (request $request) {
        //validasi data yang dikirim dari form
        $validatedData = $request->validate ([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        //simpan data kategori baru ke database
        Category::create($validatedData);

        //redirec ke halaman kategori dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit (Category $category) {
        //menampilkan form untuk mengedit kategori
        return view('categories.edit', compact('category'));
    }

    public function update (Request $request, Category $category){
        //validasi data yang dikirim dari form edit
        $validatedData = $request->validate ([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        //update data kategori di database
        $category-> update($validatedData);
        //redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }
}