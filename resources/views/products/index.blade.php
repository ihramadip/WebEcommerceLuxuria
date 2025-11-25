<x-app-layout>
    @php
        $categories = $products->pluck('category.name')->filter()->unique()->values();
        $brands = $products->pluck('brand.name')->filter()->unique()->values();
        $fallbackImages = [
            'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=80'
        ];
    @endphp

    <div class="-mt-16 bg-slate-950 text-slate-100">
        <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-950">
            <div class="absolute inset-0 opacity-30">
                <div class="w-80 h-80 bg-emerald-400 rounded-full blur-3xl absolute -top-20 -left-10"></div>
                <div class="w-[32rem] h-[32rem] bg-pink-500 rounded-full blur-3xl absolute top-10 right-0"></div>
                <div class="w-96 h-96 bg-blue-500 rounded-full blur-3xl absolute bottom-0 left-1/2"></div>
            </div>

            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-20 grid lg:grid-cols-[1.1fr,0.9fr] gap-10 items-center">
                <div class="space-y-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-white/70">Koleksi Luxaria</p>
                    <h1 class="text-4xl sm:text-5xl font-black leading-tight">Belanja banyak barang dengan kurasi yang siap dikirim.</h1>
                    <p class="text-slate-200">
                        Semua produk memiliki bahan premium dengan pengiriman kilat 48 jam. Pilih kategori favoritmu, bandingkan harga, dan simpan ke wishlist untuk dibeli kapan saja.
                    </p>
                    <div class="flex flex-wrap gap-3 text-sm">
                        <span class="px-4 py-2 rounded-full border border-white/20">Gratis retur 7 hari</span>
                        <span class="px-4 py-2 rounded-full border border-white/20">Pembayaran cicilan</span>
                        <span class="px-4 py-2 rounded-full border border-white/20">Kurasi mingguan</span>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute -inset-1 rounded-[32px] bg-gradient-to-r from-emerald-400 via-amber-200 to-pink-500 blur-2xl opacity-50"></div>
                    <div class="relative rounded-[32px] bg-white/5 border border-white/10 backdrop-blur-3xl p-6 space-y-4 shadow-2xl">
                        <p class="text-sm uppercase text-white/60 tracking-[0.4em]">Snapshot stok</p>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <p class="text-3xl font-bold text-white">{{ $products->total() }}</p>
                                <p class="text-xs text-slate-300">Produk terdaftar</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-white">{{ $categories->count() }}</p>
                                <p class="text-xs text-slate-300">Kategori</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-white">{{ $brands->count() }}</p>
                                <p class="text-xs text-slate-300">Brand</p>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 space-y-3">
                            <div class="flex items-center justify-between text-sm text-slate-200">
                                <span>Stok siap kirim</span>
                                <span>92%</span>
                            </div>
                            <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                                <div class="h-full w-[92%] bg-gradient-to-r from-emerald-400 to-blue-500"></div>
                            </div>
                            <button class="w-full px-4 py-3 rounded-full bg-gradient-to-r from-emerald-400 via-amber-200 to-pink-500 text-slate-950 font-semibold">
                                Lihat katalog lengkap
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12">
            <div class="rounded-[32px] bg-white/5 border border-white/10 backdrop-blur-2xl p-6 sm:p-10 grid gap-8 lg:grid-cols-[0.8fr,2fr]">
                <div class="space-y-6">
                    <h2 class="text-xl font-semibold text-white">Filter cepat</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-white/70 uppercase tracking-[0.3em] mb-2">Kategori</p>
                            <div class="flex flex-wrap gap-2">
                                <button class="px-4 py-2 rounded-full bg-white/10 border border-white/10">Semua</button>
                                @foreach ($categories as $category)
                                    <button class="px-4 py-2 rounded-full border border-white/10 text-white/80 hover:bg-white/10">{{ $category }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <p class="text-white/70 uppercase tracking-[0.3em] mb-2">Brand</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($brands as $brand)
                                    <span class="px-3 py-1 rounded-full border border-white/10 text-xs">{{ $brand }}</span>
                                @endforeach
                                @if($brands->isEmpty())
                                    <span class="px-3 py-1 rounded-full border border-white/10 text-xs text-white/60">Brand belum tersedia</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <p class="text-white/70 uppercase tracking-[0.3em] mb-2">Rentang harga</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-sm">
                                    <p class="text-white/60">Mulai</p>
                                    <p class="font-semibold">Rp 150.000</p>
                                </div>
                                <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-sm">
                                    <p class="text-white/60">Sampai</p>
                                    <p class="font-semibold">Rp 5.000.000</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex flex-wrap gap-4 items-center justify-between">
                        <div>
                            <p class="text-white/70 text-sm">Menampilkan {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk</p>
                            <h2 class="text-2xl font-bold">Daftar Produk</h2>
                        </div>
                        <div class="flex gap-2 text-sm">
                            <button class="px-4 py-2 rounded-full bg-white/10 border border-white/10">Terbaru</button>
                            <button class="px-4 py-2 rounded-full border border-white/10 text-white/70">Termurah</button>
                            <button class="px-4 py-2 rounded-full border border-white/10 text-white/70">Terlaris</button>
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($products as $product)
                            @php
                                $image = optional($product->images->first())->image_url ?? $fallbackImages[$loop->index % count($fallbackImages)];
                                $categoryName = optional($product->category)->name ?? 'Tanpa kategori';
                                $brandName = optional($product->brand)->name ?? 'Brand independen';
                            @endphp
                            <div class="group rounded-[28px] bg-white/5 border border-white/10 backdrop-blur-2xl overflow-hidden flex flex-col">
                                <div class="relative">
                                    <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-64 object-cover transition duration-500 group-hover:scale-[1.03]">
                                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs uppercase tracking-[0.3em] bg-black/40 border border-white/10">
                                        {{ $categoryName }}
                                    </div>
                                </div>
                                <div class="p-5 flex-1 flex flex-col gap-4">
                                    <div>
                                        <div class="flex items-center justify-between text-sm text-white/70">
                                            <span>{{ $brandName }}</span>
                                            <span>Stok siap</span>
                                        </div>
                                        <h3 class="text-xl font-semibold mt-1 text-white">{{ $product->name }}</h3>
                                        <p class="text-sm text-white/60 min-h-[3rem]">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs text-white/60">Mulai dari</p>
                                            <p class="text-2xl font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        </div>
                                        <a href="{{ route('products.show', $product) }}" class="px-4 py-2 rounded-full bg-white text-slate-900 text-sm font-semibold hover:bg-amber-200">Detail</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12 text-white/70">
                                Produk belum tersedia. Silakan tambah data melalui dashboard admin.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-6 text-center">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.35em] text-white/60">Kapsul rekomendasi</p>
                    <h2 class="text-3xl font-bold">Paket bundel untuk tampilan utuh.</h2>
                </div>
                <a href="{{ route('products.index') }}" class="px-5 py-2 rounded-full border border-white/20 text-sm">View Full Catalog</a>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['title' => 'City Glare Set', 'items' => 'Jaket struktural + turtle neck rajut + celana panel', 'price' => 'Rp 2.450.000', 'img' => 'https://images.unsplash.com/photo-1497339100210-9e87df79c218?auto=format&fit=crop&w=800&q=80'],
                    ['title' => 'Weekend Knit Pack', 'items' => 'Cardigan oversized + midi skirt pleats + sepatu slip-on', 'price' => 'Rp 1.380.000', 'img' => 'https://images.unsplash.com/photo-1475180098004-ca77a66827be?auto=format&fit=crop&w=800&q=80'],
                    ['title' => 'Solar Bloom Capsule', 'items' => 'Dress satin gradient + clutch kulit + cuff metal', 'price' => 'Rp 1.990.000', 'img' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80']
                ] as $bundle)
                    <div class="rounded-[28px] border border-white/10 bg-white/5 overflow-hidden">
                        <img src="{{ $bundle['img'] }}" alt="{{ $bundle['title'] }}" class="w-full h-60 object-cover">
                        <div class="p-6 space-y-3">
                            <h3 class="text-xl font-semibold">{{ $bundle['title'] }}</h3>
                            <p class="text-white/70 text-sm">{{ $bundle['items'] }}</p>
                            <div class="flex items-center justify-between">
                                <p class="text-lg font-semibold">{{ $bundle['price'] }}</p>
                                <a href="{{ route('products.index') }}" class="text-sm px-4 py-2 rounded-full border border-white/20">View Full Catalog</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 mb-24">
            <div class="rounded-[36px] bg-gradient-to-r from-emerald-400/20 via-cyan-400/20 to-pink-400/20 border border-white/10 p-10 md:p-14 flex flex-col lg:flex-row gap-10 items-center">
                <div class="lg:w-2/3 space-y-3">
                    <p class="text-sm uppercase tracking-[0.35em] text-white/70">Masih ingin jelajah?</p>
                    <h2 class="text-3xl font-bold text-white">Tekan View Full Catalog untuk eksplor semua kategori Luxaria.</h2>
                    <p class="text-slate-200">Halaman katalog menampilkan filter lanjutan, stok real-time, dan rekomendasi ukuran sehingga kamu bisa checkout tanpa ragu.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
                    <a href="{{ route('products.index') }}" class="flex-1 px-6 py-3 rounded-full border border-white/30 text-white text-center">View Full Catalog</a>
                    <a href="{{ route('cart.index') }}" class="flex-1 px-6 py-3 rounded-full bg-white text-slate-900 font-semibold text-center">Lihat Keranjang</a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
