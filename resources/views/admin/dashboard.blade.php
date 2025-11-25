<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Admin Dashboard</h1>
                    
                    <!-- Statistik Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                        <!-- Total Products -->
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm opacity-75">Products</p>
                                    <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Categories -->
                        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm opacity-75">Categories</p>
                                    <p class="text-2xl font-bold">{{ $totalCategories }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Brands -->
                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-purple-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm opacity-75">Brands</p>
                                    <p class="text-2xl font-bold">{{ $totalBrands }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Orders -->
                        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-yellow-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm opacity-75">Orders</p>
                                    <p class="text-2xl font-bold">{{ $totalOrders }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Users -->
                        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg shadow-lg p-6 text-white">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-red-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm opacity-75">Users</p>
                                    <p class="text-2xl font-bold">{{ $totalUsers }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Produk Terbaru -->
                        <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Latest Products</h2>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full leading-normal">
                                    <thead>
                                        <tr>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Product
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Category
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Brand
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Price
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($latestProducts as $product)
                                            <tr>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <div class="flex items-center">
                                                        @if($product->images->first())
                                                            <img src="{{ $product->images->first()->image_url }}" 
                                                                 alt="{{ $product->name }}" 
                                                                 class="h-10 w-10 object-cover rounded mr-3">
                                                        @endif
                                                        <div>
                                                            <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                                {{ $product->name }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        {{ $product->category->name }}
                                                    </p>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        {{ $product->brand->name }}
                                                    </p>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                                    </p>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center dark:bg-gray-800 dark:text-white">
                                                    No products found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Pesanan Terbaru -->
                        <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-6">
                            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Latest Orders</h2>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full leading-normal">
                                    <thead>
                                        <tr>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Order ID
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Customer
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Date
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Status
                                            </th>
                                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider dark:bg-gray-600 dark:text-gray-200">
                                                Total
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($latestOrders as $order)
                                            <tr>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        #{{ $order->id }}
                                                    </p>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        {{ $order->user->name }}
                                                    </p>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        {{ $order->created_at->format('M d, Y') }}
                                                    </p>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                                        <span class="relative px-2 inline-block bg-blue-100 text-blue-800 rounded-full text-xs">
                                                            {{ ucfirst($order->status) }}
                                                        </span>
                                                    </span>
                                                </td>
                                                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm dark:bg-gray-800 dark:text-white">
                                                    <p class="text-gray-900 dark:text-white whitespace-no-wrap">
                                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                                    </p>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center dark:bg-gray-800 dark:text-white">
                                                    No orders found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tautan ke fitur admin lainnya -->
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('products.index') }}" 
                           class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow duration-300">
                            <div class="text-blue-500 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <h3 class="font-medium text-gray-900 dark:text-white">Manage Products</h3>
                        </a>
                        
                        <a href="{{ route('categories.index') }}" 
                           class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow duration-300">
                            <div class="text-green-500 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <h3 class="font-medium text-gray-900 dark:text-white">Manage Categories</h3>
                        </a>
                        
                        <a href="{{ route('brands.index') }}" 
                           class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow duration-300">
                            <div class="text-purple-500 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <h3 class="font-medium text-gray-900 dark:text-white">Manage Brands</h3>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>