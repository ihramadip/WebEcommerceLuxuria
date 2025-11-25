<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Order Success') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                    <svg class="mx-auto h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    
                    <h1 class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">Thank You!</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-300">
                        Your order has been placed successfully.
                    </p>
                    
                    <div class="mt-8 bg-white dark:bg-gray-700 shadow overflow-hidden sm:rounded-lg max-w-2xl mx-auto">
                        <div class="px-4 py-5 sm:px-6">
                            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">Order Details</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                                Order #{{ $order->id }} • {{ $order->created_at->format('M d, Y') }}
                            </p>
                        </div>
                        <div class="border-t border-gray-200 dark:border-gray-600 px-4 py-5 sm:p-0">
                            <dl class="sm:divide-y sm:divide-gray-200 dark:sm:divide-gray-600">
                                <div class="py-3 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Status</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="py-3 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Total Amount</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </dd>
                                </div>
                                <div class="py-3 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Shipping Address</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                        {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}, {{ $order->shipping_country }}
                                    </dd>
                                </div>
                                <div class="py-3 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Payment Method</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                        {{ ucfirst(str_replace('_', ' ', $order->payments->first()->method ?? 'Unknown')) }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-block bg-blue-600 border border-transparent rounded-md py-2 px-6 text-base font-medium text-white hover:bg-blue-700">
                            Go to Dashboard
                        </a>
                        <a href="{{ route('products.index') }}" 
                           class="ml-4 inline-block bg-white border border-gray-300 rounded-md py-2 px-6 text-base font-medium text-gray-700 hover:bg-gray-50 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-700">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>