<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Your Shopping Cart</h1>
                    
                    <!-- Tampilkan pesan sukses jika ada -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($cartItems->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-2">
                                <div class="bg-white dark:bg-gray-700 shadow overflow-hidden sm:rounded-md">
                                    <ul class="divide-y divide-gray-200 dark:divide-gray-600">
                                        @foreach($cartItems as $item)
                                            <li>
                                                <div class="px-4 py-4 sm:px-6">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            @if($item->productVariant->product->images->first())
                                                                <img src="{{ $item->productVariant->product->images->first()->image_url }}" 
                                                                     alt="{{ $item->productVariant->product->name }}" 
                                                                     class="h-16 w-16 object-cover rounded mr-4">
                                                            @endif
                                                            <div>
                                                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                                                    {{ $item->productVariant->product->name }}
                                                                </h3>
                                                                <p class="text-sm text-gray-500 dark:text-gray-300">
                                                                    Variant: {{ $item->productVariant->size }} / {{ $item->productVariant->color }}
                                                                </p>
                                                                <p class="text-sm text-gray-500 dark:text-gray-300">
                                                                    Price: Rp {{ number_format($item->productVariant->product->price, 0, ',', '.') }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center space-x-4">
                                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="number" 
                                                                       name="quantity" 
                                                                       value="{{ $item->quantity }}" 
                                                                       min="1" 
                                                                       class="w-16 px-2 py-1 border rounded dark:bg-gray-600 dark:text-white">
                                                                <button type="submit" class="ml-2 bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-sm">
                                                                    Update
                                                                </button>
                                                            </form>
                                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded text-sm"
                                                                        onclick="return confirm('Are you sure you want to remove this item from cart?')">
                                                                    Remove
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2">
                                                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                                            Subtotal: Rp {{ number_format($item->productVariant->product->price * $item->quantity, 0, ',', '.') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="md:col-span-1">
                                <div class="bg-white dark:bg-gray-700 shadow overflow-hidden sm:rounded-md p-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Order Summary</h3>
                                    
                                    <div class="flex justify-between py-2">
                                        <span class="text-gray-700 dark:text-gray-300">Subtotal</span>
                                        <span class="text-gray-900 dark:text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between py-2">
                                        <span class="text-gray-700 dark:text-gray-300">Shipping</span>
                                        <span class="text-gray-900 dark:text-white">Rp 0</span>
                                    </div>
                                    
                                    <div class="border-t border-gray-200 dark:border-gray-600 my-2"></div>
                                    
                                    <div class="flex justify-between py-2">
                                        <span class="text-lg font-medium text-gray-900 dark:text-white">Total</span>
                                        <span class="text-lg font-medium text-gray-900 dark:text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    
                                    <a href="{{ route('checkout.index') }}" 
                                       class="mt-4 w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-block text-center">
                                        Proceed to Checkout
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 11-4 0v-6m4 0V9a2 2 0 10-4 0v4.01" />
                            </svg>
                            <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-white">Your cart is empty</h3>
                            <p class="mt-1 text-gray-500 dark:text-gray-300">Start adding some products to your cart</p>
                            <div class="mt-6">
                                <a href="{{ route('products.index') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Browse Products
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>