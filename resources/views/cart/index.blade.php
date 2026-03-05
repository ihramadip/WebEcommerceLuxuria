<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Keranjang Belanja - {{ config('app.name', 'Ecommerce') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-100">
    <div class="relative overflow-hidden min-h-screen bg-gradient-to-b from-[#03040f] via-[#120b30] to-[#050916]">
        <div class="absolute inset-0 pointer-events-none">
            <div class="blur-3xl opacity-40 w-[28rem] h-[28rem] bg-purple-600 rounded-full absolute -top-32 -left-20 mix-blend-screen"></div>
            <div class="blur-3xl opacity-30 w-[32rem] h-[32rem] bg-pink-500 rounded-full absolute top-20 right-0 mix-blend-screen"></div>
            <div class="blur-3xl opacity-20 w-[42rem] h-[42rem] bg-emerald-500 rounded-full absolute -bottom-48 left-1/4 mix-blend-screen"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/asfalt-dark.png')] opacity-10"></div>
        </div>

        <!-- Header Navigation -->
        <nav class="relative z-10 py-6 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center">
                    <a href="{{ url('/') }}" class="text-2xl font-black tracking-normal text-white">
                        LUX<span class="text-amber-400">ARIA</span>
                    </a>
                    <a href="{{ route('products.index') }}" class="text-slate-200 hover:text-white transition">
                        ← Kembali Belanja
                    </a>
                </div>
            </div>
        </nav>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-white mb-2">Keranjang Belanja Anda</h1>
                <p class="text-slate-300">Review item yang ingin Anda beli</p>
            </div>

            <!-- Tampilkan pesan sukses jika ada -->
            @if(session('success'))
                <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-500/20 border border-emerald-500/30 text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2">
                        <div class="bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-[28px] p-6 shadow-2xl shadow-slate-900/40">
                            <ul class="space-y-6">
                                @foreach($cartItems as $item)
                                    <li class="border-b border-white/10 pb-6 last:border-0 last:pb-0">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                @if($item->productVariant->product->images->first())
                                                    <img src="{{ $item->productVariant->product->images->first()->image_url }}"
                                                         alt="{{ $item->productVariant->product->name }}"
                                                         class="h-24 w-24 object-cover rounded-xl mr-6 border border-white/10">
                                                @else
                                                    <div class="h-24 w-24 bg-slate-800 rounded-xl mr-6 border border-white/10 flex items-center justify-center">
                                                        <span class="text-slate-400 text-sm">No Image</span>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h3 class="text-xl font-semibold text-white">
                                                        {{ $item->productVariant->product->name }}
                                                    </h3>
                                                    <p class="text-slate-400 mt-1">
                                                        Ukuran: {{ $item->productVariant->size }} | Warna: {{ $item->productVariant->color }}
                                                    </p>
                                                    <p class="text-amber-200 font-semibold mt-1">
                                                        Rp {{ number_format($item->productVariant->product->price, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center bg-slate-800/50 rounded-full">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" class="px-3 py-2 text-white hover:bg-slate-700/50 rounded-l-full transition">
                                                        -
                                                    </button>
                                                    <input type="number"
                                                           name="quantity"
                                                           value="{{ $item->quantity }}"
                                                           min="1"
                                                           class="w-12 px-2 py-2 text-center bg-transparent text-white border-0 focus:ring-0">
                                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="px-3 py-2 text-white hover:bg-slate-700/50 rounded-r-full transition">
                                                        +
                                                    </button>
                                                </form>
                                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-500 hover:text-rose-400 transition"
                                                            onclick="return confirm('Yakin ingin menghapus item ini dari keranjang?')">
                                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="mt-3 pl-36">
                                            <p class="text-lg font-semibold text-white">
                                                Subtotal: Rp {{ number_format($item->productVariant->product->price * $item->quantity, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-[28px] p-6 shadow-2xl shadow-slate-900/40 sticky top-6">
                            <h3 class="text-2xl font-bold text-white mb-6">Ringkasan Pesanan</h3>

                            <div class="space-y-4">
                                <div class="flex justify-between py-2">
                                    <span class="text-slate-300">Subtotal</span>
                                    <span class="text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>

                                <div class="flex justify-between py-2">
                                    <span class="text-slate-300">Biaya Pengiriman</span>
                                    <span class="text-white">Rp 0</span>
                                </div>

                                <div class="border-t border-white/10 my-2"></div>

                                <div class="flex justify-between py-3">
                                    <span class="text-xl font-bold text-white">Total</span>
                                    <span class="text-xl font-bold text-amber-200">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout.index') }}"
                               class="mt-8 w-full px-6 py-4 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-bold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 hover:translate-y-[-2px] transition transform text-center block">
                                Lanjut ke Pembayaran
                            </a>

                            @guest
                            <p class="mt-4 text-center text-slate-400 text-sm">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold">
                                    Masuk di sini
                                </a>
                            </p>
                            @endguest
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-20">
                    <div class="mx-auto w-24 h-24 bg-slate-800/50 rounded-full flex items-center justify-center mb-6 border border-white/10">
                        <svg class="w-12 h-12 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 11-4 0v-6m4 0V9a2 2 0 10-4 0v4.01" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Keranjang Anda Kosong</h3>
                    <p class="text-slate-400 mb-8">Mulai tambahkan beberapa produk ke keranjang Anda</p>
                    <a href="{{ route('products.index') }}"
                       class="px-8 py-4 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 hover:translate-y-[-2px] transition transform">
                        Jelajahi Produk
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>