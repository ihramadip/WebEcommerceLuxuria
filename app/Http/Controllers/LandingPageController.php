<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Ambil beberapa produk untuk ditampilkan di landing page
        $featuredProducts = Product::with(['images', 'category', 'variants'])
            ->whereHas('images') // Hanya produk dengan gambar
            ->latest()
            ->take(8)
            ->get();

        // Ambil kategori beserta produknya yang memiliki gambar
        $categories = Category::withCount('products')
            ->with(['products' => function($query) {
                $query->whereHas('images') // Hanya produk yang memiliki gambar
                     ->with('images')
                     ->latest(); // Urutkan dari terbaru
            }])
            ->get();

        // Stats untuk hero section
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        return view('landing-page.index', compact('featuredProducts', 'categories', 'totalProducts', 'totalCategories'));
    }
}