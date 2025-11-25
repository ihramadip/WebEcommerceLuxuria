<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Checkout</h1>

                    <!-- Tampilkan pesan error jika ada -->
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <div class="bg-white dark:bg-gray-700 shadow overflow-hidden sm:rounded-md p-6">
                                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Shipping Information</h2>
                                
                                <form action="{{ route('checkout.process') }}" method="POST">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-y-6">
                                        <div>
                                            <label for="shipping_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address *</label>
                                            <div class="mt-1">
                                                <input type="text" 
                                                       name="shipping_address" 
                                                       id="shipping_address" 
                                                       required
                                                       value="{{ old('shipping_address', $user->phone ?? '') }}"
                                                       class="py-2 px-3 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md dark:bg-gray-600 dark:text-white">
                                            </div>
                                        </div>

                                        <div>
                                            <label for="shipping_city" class="block text-sm font-medium text-gray-700 dark:text-gray-300">City *</label>
                                            <div class="mt-1">
                                                <input type="text" 
                                                       name="shipping_city" 
                                                       id="shipping_city" 
                                                       required
                                                       value="{{ old('shipping_city') }}"
                                                       class="py-2 px-3 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md dark:bg-gray-600 dark:text-white">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label for="shipping_postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Postal Code *</label>
                                                <div class="mt-1">
                                                    <input type="text" 
                                                           name="shipping_postal_code" 
                                                           id="shipping_postal_code" 
                                                           required
                                                           value="{{ old('shipping_postal_code') }}"
                                                           class="py-2 px-3 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md dark:bg-gray-600 dark:text-white">
                                                </div>
                                            </div>

                                            <div>
                                                <label for="shipping_country" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Country *</label>
                                                <div class="mt-1">
                                                    <input type="text" 
                                                           name="shipping_country" 
                                                           id="shipping_country" 
                                                           required
                                                           value="{{ old('shipping_country', 'Indonesia') }}"
                                                           class="py-2 px-3 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md dark:bg-gray-600 dark:text-white">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label for="payment_method" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Payment Method *</label>
                                            <div class="mt-1">
                                                <select name="payment_method" id="payment_method" required
                                                        class="py-2 px-3 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md dark:bg-gray-600 dark:text-white">
                                                    <option value="">Select Payment Method</option>
                                                    <option value="credit_card">Credit Card</option>
                                                    <option value="bank_transfer">Bank Transfer</option>
                                                    <option value="e_wallet">E-Wallet</option>
                                                    <option value="cod">Cash on Delivery (COD)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="bg-white dark:bg-gray-700 shadow overflow-hidden sm:rounded-md p-6">
                                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Order Summary</h2>
                                
                                <div class="flow-root">
                                    <ul class="divide-y divide-gray-200 dark:divide-gray-600">
                                        @foreach($cartItems as $item)
                                            <li class="py-3">
                                                <div class="flex items-center">
                                                    @if($item->productVariant->product->images->first())
                                                        <img src="{{ $item->productVariant->product->images->first()->image_url }}" 
                                                             alt="{{ $item->productVariant->product->name }}" 
                                                             class="h-8 w-8 object-cover rounded mr-2">
                                                    @endif
                                                    <div class="ml-2">
                                                        <h3 class="text-sm text-gray-700 dark:text-gray-300">
                                                            {{ $item->productVariant->product->name }}
                                                        </h3>
                                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                                            {{ $item->quantity }} x Rp {{ number_format($item->productVariant->product->price, 0, ',', '.') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="mt-6 space-y-3">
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
                                    </div>

                                    <div class="mt-6">
                                        <button type="submit"
                                                class="w-full bg-blue-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Place Order
                                        </button>
                                    </div>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>