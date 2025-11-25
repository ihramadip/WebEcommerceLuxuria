<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin
     * Method: GET
     * Route: /admin/dashboard
     */
    public function index()
    {
        // Pastikan user memiliki role admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        // Ambil statistik untuk ditampilkan di dashboard
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalBrands = Brand::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        
        // Ambil 5 produk terbaru
        $latestProducts = Product::with(['category', 'brand'])
            ->latest()
            ->limit(5)
            ->get();
            
        // Ambil 5 pesanan terbaru
        $latestOrders = Order::with(['user'])
            ->latest()
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalCategories', 
            'totalBrands',
            'totalOrders',
            'totalUsers',
            'latestProducts',
            'latestOrders'
        ));
    }
}